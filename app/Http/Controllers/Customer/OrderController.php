<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;

class OrderController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $orders = Order::with('rfq.items')->where('user_id', $user->id)->latest()->get();
        return view('client.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $user = Auth::user();
        $order = Order::with('rfq.items')->where('user_id', $user->id)->findOrFail($id);
        return view('client.orders.show', compact('order'));
    }

    public function uploadPo(Request $request, $id)
    {
        $request->validate([
            'po_internal_number' => 'required|string|max:100',
            'po_document' => 'required|file|mimes:pdf,zip,jpg,png|max:10240', // Max 10MB
        ]);

        $user = Auth::user();
        $order = Order::where('user_id', $user->id)->findOrFail($id);

        if ($user->user_type !== 'perusahaan') {
            abort(403, 'Hanya akun B2B Perusahaan yang dapat mengunggah dokumen PO.');
        }

        // Upload file PO
        $filePath = $request->file('po_document')->store('orders/pos', 'public');

        $order->update([
            'po_internal_number' => $request->po_internal_number,
            'po_document_path' => $filePath,
            // Saat PO diunggah oleh klien B2B, status pembayaran tetap unpaid / menunggu verifikasi admin
            'payment_status' => 'unpaid',
        ]);

        return redirect()->route('client.orders.show', $order->id)
            ->with('success', 'Dokumen Purchase Order (PO) resmi berhasil diunggah. Menunggu verifikasi admin untuk memproses pesanan dan memulai pengerjaan.');
    }

    public function uploadPaymentProof(Request $request, $id)
    {
        $request->validate([
            'payment_proof' => 'required|file|image|mimes:jpg,png,jpeg|max:5120', // Max 5MB
        ]);

        $user = Auth::user();
        $order = Order::where('user_id', $user->id)->findOrFail($id);

        $isPelunasan = ($order->payment_status === 'down_payment');

        // Gunakan nama file unik dengan prefix dp_ atau pelunasan_ untuk membedakan di UI
        $filename = ($isPelunasan ? 'pelunasan_' : 'dp_') . time() . '_' . $request->file('payment_proof')->getClientOriginalName();
        $filePath = $request->file('payment_proof')->storeAs('orders/payments', $filename, 'public');

        // Update database: biarkan status pembayaran tetap untuk diverifikasi manual oleh Admin
        $order->update([
            'payment_proof_path' => $filePath,
        ]);

        $message = $isPelunasan 
            ? 'Bukti transfer pelunasan berhasil diunggah. Tim keuangan kami akan memverifikasi pelunasan Anda segera.' 
            : 'Bukti pembayaran transfer bank berhasil diunggah. Kami akan memverifikasi pembayaran Anda dalam waktu 1x24 jam.';

        return redirect()->route('client.orders.show', $order->id)->with('success', $message);
    }
}
