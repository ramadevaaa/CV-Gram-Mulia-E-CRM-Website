<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class AdminOrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('user', 'rfq')->latest()->get();
        return view('admin.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::with('user', 'rfq.items')->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'payment_status' => 'required|in:unpaid,down_payment,paid_off',
            'production_status' => 'required|in:validated,molding,mass_production,quality_control,shipped,completed',
            'shipping_tracking_number' => 'nullable|string|max:100',
        ]);

        $order = Order::findOrFail($id);
        $newStatus = $request->production_status;

        // Validasi: Cegah lanjut ke molding/tahap setelahnya jika dokumen administrasi belum diunggah klien
        if ($newStatus !== 'validated') {
            if ($order->term_of_payment === 'net30') {
                if (empty($order->po_document_path)) {
                    return redirect()->back()->with('error', 'Gagal memperbarui status. Klien perusahaan (B2B) wajib mengunggah dokumen Purchase Order (PO) resmi sebelum produksi dimulai.');
                }
            } else { // cash (B2C / B2B Pending)
                if (empty($order->payment_proof_path)) {
                    return redirect()->back()->with('error', 'Gagal memperbarui status. Klien wajib mengunggah bukti transfer pembayaran DP sebelum produksi dimulai.');
                }
            }

            // Berlaku untuk perusahaan maupun perorangan: Awal produksi bisa jalan jika minimal sudah berstatus DP (down_payment) atau Lunas (paid_off)
            if ($request->payment_status === 'unpaid') {
                return redirect()->back()->with('error', 'Gagal memperbarui status. Admin wajib mengonfirmasi bukti transfer DP atau dokumen PO (Ubah status pembayaran ke Uang Muka atau Lunas) sebelum produksi dimulai.');
            }
        }

        // Validasi tambahan: Pesanan hanya bisa masuk tahap QC, dikirim (shipped), atau diselesaikan (completed) jika status pembayaran sudah lunas (paid_off)
        if (in_array($newStatus, ['quality_control', 'shipped', 'completed']) && $request->payment_status !== 'paid_off') {
            return redirect()->back()->with('error', 'Gagal memperbarui status. Tahap Quality Control dan seterusnya memerlukan pelunasan. Pesanan hanya dapat dilanjutkan jika status pembayaran sudah Lunas / Pelunasan 50% kedua sudah terverifikasi.');
        }

        $order->update([
            'payment_status' => $request->payment_status,
            'production_status' => $request->production_status,
            'shipping_tracking_number' => $request->shipping_tracking_number,
        ]);

        return redirect()->route('admin.orders.show', $order->id)
            ->with('success', 'Status pesanan dan pelacakan produksi berhasil diperbarui.');
    }
}
