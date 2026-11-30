<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReportController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'target_type' => ['required', Rule::in(['product', 'user'])],
            'reason_option' => ['required', 'string', 'max:150'],
            'custom_reason' => [
                'nullable',
                'string',
                'max:500',
                Rule::requiredIf(fn () => ($request->input('reason_option') === 'Lainnya')),
            ],
        ], [
            'target_type.required' => 'Silakan pilih jenis laporan terlebih dahulu.',
            'reason_option.required' => 'Silakan pilih alasan laporan terlebih dahulu.',
            'custom_reason.required' => 'Silakan tuliskan alasan pada opsi Lainnya.',
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $reporterId = $request->user()->id;

        if ((int) $product->user_id === (int) $reporterId) {
            return back()->with('warning', 'Anda tidak dapat melaporkan barang atau akun milik Anda sendiri.');
        }

        $isOther = $validated['reason_option'] === 'Lainnya';

        Report::create([
            'reporter_id' => $reporterId,
            'product_id' => $product->id,
            'reported_user_id' => $product->user_id,
            'target_type' => $validated['target_type'],
            'reason_option' => $validated['reason_option'],
            'custom_reason' => $isOther ? trim((string) ($validated['custom_reason'] ?? '')) : null,
            'status' => 'pending',
        ]);

        $labelTarget = $validated['target_type'] === 'product' ? 'barang' : 'pengguna';

        return back()->with('success', "Laporan {$labelTarget} berhasil dikirim dan akan ditinjau oleh admin.");
    }
}