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
}