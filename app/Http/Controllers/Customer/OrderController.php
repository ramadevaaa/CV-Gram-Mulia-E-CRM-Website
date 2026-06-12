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
            // Jika user B2B mengunggah PO, kami anggap pembayaran tervalidasi menggunakan Net 30
            'payment_status' => 'paid_off', // Dianggap tervalidasi PO
        ]);

        return redirect()->route('client.orders.show', $order->id)
            ->with('success', 'Dokumen Purchase Order (PO) resmi berhasil diunggah. Tim produksi kami akan segera memulai pembuatan molding.');
    }

    public function uploadPaymentProof(Request $request, $id)
    {
        $request->validate([
            'payment_proof' => 'required|file|image|mimes:jpg,png,jpeg|max:5120', // Max 5MB
        ]);

        $user = Auth::user();
        $order = Order::where('user_id', $user->id)->findOrFail($id);

        // Upload bukti transfer
        $filePath = $request->file('payment_proof')->store('orders/payments', 'public');

        $order->update([
            'payment_proof_path' => $filePath,
            'payment_status' => 'down_payment', // Set status menjadi DP / Menunggu Verifikasi Admin
        ]);

        return redirect()->route('client.orders.show', $order->id)
            ->with('success', 'Bukti pembayaran transfer bank berhasil diunggah. Kami akan memverifikasi pembayaran Anda dalam waktu 1x24 jam.');
    }
}
