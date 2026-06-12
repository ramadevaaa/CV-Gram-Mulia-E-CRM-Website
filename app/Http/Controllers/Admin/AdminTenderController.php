<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SupplierTender;
use App\Models\SupplierBid;

class AdminTenderController extends Controller
{
    public function index()
    {
        $tenders = SupplierTender::with('bids')->latest()->get();
        return view('admin.tenders.index', compact('tenders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'material_name' => 'required|string|max:255',
            'required_quantity' => 'required|numeric|min:1',
            'due_date' => 'required|date|after:today',
        ]);

        SupplierTender::create([
            'material_name' => $request->material_name,
            'required_quantity' => $request->required_quantity,
            'due_date' => $request->due_date,
            'status' => 'open',
        ]);

        return redirect()->route('admin.tenders')
            ->with('success', 'Tender pengadaan material baru berhasil diposting ke seluruh mitra supplier.');
    }

    public function show($id)
    {
        $tender = SupplierTender::with('bids.supplier')->findOrFail($id);
        return view('admin.tenders.show', compact('tender'));
    }

    public function acceptBid($id)
    {
        $bid = SupplierBid::findOrFail($id);
        $tender = SupplierTender::findOrFail($bid->tender_id);

        if ($tender->status !== 'open') {
            return redirect()->back()->with('error', 'Tender ini sudah ditutup sebelumnya.');
        }

        // 1. Terima bid terpilih
        $bid->update(['status' => 'accepted']);

        // 2. Tolak seluruh bid lain di tender yang sama
        SupplierBid::where('tender_id', $tender->id)
            ->where('id', '!=', $bid->id)
            ->update(['status' => 'rejected']);

        // 3. Tutup tender pengadaan
        $tender->update(['status' => 'closed']);

        return redirect()->route('admin.tenders.show', $tender->id)
            ->with('success', "Penawaran dari supplier {$bid->supplier->name} berhasil diterima. Tender resmi ditutup.");
    }
}
