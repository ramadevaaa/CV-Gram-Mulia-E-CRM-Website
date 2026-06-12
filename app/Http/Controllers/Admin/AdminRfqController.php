<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Rfq;
use App\Models\RfqItem;

class AdminRfqController extends Controller
{
    public function index()
    {
        $rfqs = Rfq::with('user', 'items')->latest()->get();
        return view('admin.rfqs.index', compact('rfqs'));
    }

    public function show($id)
    {
        $rfq = Rfq::with('user', 'items')->findOrFail($id);
        return view('admin.rfqs.show', compact('rfq'));
    }

    public function updatePrices(Request $request, $id)
    {
        $request->validate([
            'setup_molding_fee' => 'required|numeric|min:0',
            'shipping_fee' => 'required|numeric|min:0',
            'items' => 'required|array',
            'items.*.id' => 'required|exists:rfq_items,id',
            'items.*.price_per_pcs' => 'required|numeric|min:0',
        ]);

        $rfq = Rfq::findOrFail($id);

        $totalComponentsPrice = 0;

        // 1. Update harga tiap item komponen
        foreach ($request->items as $itemData) {
            $item = RfqItem::findOrFail($itemData['id']);
            $item->update([
                'price_per_pcs' => $itemData['price_per_pcs']
            ]);
            $totalComponentsPrice += $itemData['price_per_pcs'] * $item->quantity;
        }

        // 2. Hitung total akhir
        $setupFee = $request->setup_molding_fee;
        $shippingFee = $request->shipping_fee;
        $grandTotal = $setupFee + $totalComponentsPrice + $shippingFee;

        // 3. Update data RFQ induk & ubah status menjadi quotation_ready
        $rfq->update([
            'setup_molding_fee' => $setupFee,
            'total_components_price' => $totalComponentsPrice,
            'shipping_fee' => $shippingFee,
            'grand_total_price' => $grandTotal,
            'status' => 'quotation_ready'
        ]);

        return redirect()->route('admin.rfqs.show', $rfq->id)
            ->with('success', 'Harga penawaran resmi (Quotation) berhasil diperbarui dan dikirimkan ke pelanggan.');
    }
}
