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
        $order->update([
            'payment_status' => $request->payment_status,
            'production_status' => $request->production_status,
            'shipping_tracking_number' => $request->shipping_tracking_number,
        ]);

        return redirect()->route('admin.orders.show', $order->id)
            ->with('success', 'Status pesanan dan pelacakan produksi berhasil diperbarui.');
    }
}
