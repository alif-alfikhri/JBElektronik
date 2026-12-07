<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Product;
use App\Models\Report;
use App\Models\User;
use App\Models\UserWarning;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SuperAdminController extends Controller
{
    public function index()
    {
        $users = User::where('role', '!=', 'admin')
            ->withCount('products')
            ->latest()
            ->get();

        $pendingProducts = Product::with(['user', 'category', 'photos'])
            ->where('status', 'pending')
            ->latest()
            ->get();

        $allProducts = Product::with(['user', 'category', 'photos'])
            ->latest()
            ->get();

        $reports = Report::with(['reporter', 'product', 'reportedUser'])
            ->latest()
            ->get();

        $pendingReportsCount = $reports->where('status', 'pending')->count();

        return view('admin.dashboard', compact('users', 'pendingProducts', 'allProducts', 'reports', 'pendingReportsCount'));
    }

    public function approve(Product $product)
    {
        $product->update([
            'status' => 'tersedia',
            'moderation_status' => 'approved',
            'rejection_reason' => null,
            'moderated_at' => now(),
        ]);

        return back()->with('success', 'Barang "' . $product->nama_barang . '" telah dikonfirmasi dan tampil di katalog.');
    }

    public function reject(Request $request, Product $product)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        $product->update([
            'status' => 'rejected',
            'moderation_status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
            'moderated_at' => now(),
        ]);

        return back()->with('success', 'Barang "' . $product->nama_barang . '" ditolak dengan alasan yang dicatat.');
    }

    public function warnUser(Request $request, User $user)
    {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:1000'],
            'suspend_duration' => ['nullable', 'in:none,1_day,1_week,1_month'],
        ], [
            'reason.required' => 'Alasan pelanggaran wajib diisi.',
        ]);

        UserWarning::create([
            'user_id'  => $user->id,
            'admin_id' => Auth::id(),
            'reason'   => $validated['reason'],
            'is_read'  => false,
        ]);

        $duration = $validated['suspend_duration'] ?? 'none';

        if ($duration !== 'none') {
            $suspendedUntil = match ($duration) {
                '1_day' => now()->addDay(),
                '1_week' => now()->addWeek(),
                '1_month' => now()->addMonth(),
                default => null,
            };

            if ($suspendedUntil !== null) {
                $user->forceFill([
                    'suspended_until' => $suspendedUntil,
                    'suspend_reason' => $validated['reason'],
                ])->save();

                $label = match ($duration) {
                    '1_day' => 'sehari',
                    '1_week' => 'seminggu',
                    '1_month' => 'sebulan',
                    default => '',
                };

                return back()->with('success', "Peringatan dikirim dan akun {$user->name} berhasil disuspend selama {$label}.");
            }
        }

        return back()->with('success', "Peringatan berhasil dikirim ke {$user->name}.");
    }

    public function unsuspendUser(User $user)
    {
        $user->forceFill([
            'suspended_until' => null,
            'suspend_reason' => null,
        ])->save();

        return back()->with('success', "Suspend untuk akun {$user->name} berhasil dibatalkan.");
    }

    public function sendAdminMessage(Request $request, User $user)
    {
        $request->validate([
            'body' => ['required', 'string', 'max:1000'],
        ], [
            'body.required' => 'Isi pesan wajib diisi.',
        ]);

        Message::create([
            'sender_id'     => Auth::id(),
            'receiver_id'   => $user->id,
            'body'          => $request->body,
            'is_from_admin' => true,
        ]);

        return back()->with('success', "Pesan dari admin berhasil dikirim ke {$user->name}.");
    }

    public function resolveReport(Report $report)
    {
        $report->update([
            'status' => 'resolved',
        ]);

        return back()->with('success', 'Status laporan berhasil diperbarui menjadi selesai.');
    }

    public function liveReports()
    {
        $tz = config('app.timezone', 'Asia/Jakarta');
        $bulanIndoShort = [1=>'Jan',2=>'Feb',3=>'Mar',4=>'Apr',5=>'Mei',6=>'Jun',7=>'Jul',8=>'Agu',9=>'Sep',10=>'Okt',11=>'Nov',12=>'Des'];

        $reports = Report::with(['reporter', 'product', 'reportedUser'])
            ->latest()
            ->get();

        $payload = $reports->map(function ($report) use ($tz, $bulanIndoShort) {
            $repDt = $report->created_at ? \Carbon\Carbon::parse($report->created_at)->timezone($tz) : null;
            $repTimeFormatted = $repDt
                ? ($repDt->day . ' ' . ($bulanIndoShort[$repDt->month] ?? $repDt->format('M')) . ' ' . $repDt->year . ' • ' . $repDt->format('H:i'))
                : '-';

            $reportedUser = $report->reportedUser;
            $isSuspended = $reportedUser ? $reportedUser->isSuspended() : false;
            $suspendedLabel = ($isSuspended && $reportedUser->suspended_until)
                ? \Carbon\Carbon::parse($reportedUser->suspended_until)->timezone($tz)->format('d M Y H:i')
                : '';

            $reporterReasonText = trim(
                ($report->reason_option ?? '') .
                (!empty($report->custom_reason) ? ' — ' . trim($report->custom_reason) : '')
            );

            return [
                'id' => $report->id,
                'target_type' => $report->target_type,
                'status' => $report->status,
                'product_name' => $report->product->nama_barang ?? 'Barang telah dihapus',
                'reporter_name' => $report->reporter->name ?? '-',
                'time_formatted' => $repTimeFormatted,
                'reason_option' => $report->reason_option ?? '',
                'custom_reason' => $report->custom_reason ?? '',
                'reporter_reason_text' => $reporterReasonText,
                'reported_user' => $reportedUser ? [
                    'name' => $reportedUser->name,
                    'email' => $reportedUser->email,
                    'is_suspended' => $isSuspended,
                    'suspended_label' => $suspendedLabel,
                    'warn_url' => route('admin.users.warn', $reportedUser->id),
                    'unsuspend_url' => route('admin.users.unsuspend', $reportedUser->id),
                ] : null,
                'resolve_url' => route('admin.reports.resolve', $report->id),
            ];
        })->values();

        return response()->json([
            'pending_count' => $reports->where('status', 'pending')->count(),
            'total_count' => $reports->count(),
            'reports' => $payload,
        ]);
    }
}