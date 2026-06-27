<?php

namespace App\Http\Controllers\Supplier;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\SupplierTender;
use App\Models\SupplierBid;

class SupplierTenderController extends Controller
{
    public function tenders()
    {
        $tenders = SupplierTender::where('status', 'open')->latest()->get();
        return view('supplier.tenders.index', compact('tenders'));
    }

    public function bids()
    {
        $user = Auth::user();
        $bids = SupplierBid::with('tender')->where('supplier_id', $user->id)->latest()->get();
        return view('supplier.bids.index', compact('bids'));
    }

    public function storeBid(Request $request)
    {
        $request->validate([
            'tender_id' => 'required|exists:supplier_tenders,id',
            'offered_price_per_unit' => 'required|numeric|min:1',
            'delivery_estimation_days' => 'required|integer|min:1',
        ]);

        $tender = SupplierTender::findOrFail($request->tender_id);

        if (Auth::user()->verification_status !== 'verified') {
            return redirect()->back()->with('error', 'Akun supplier Anda belum diverifikasi oleh Admin. Anda tidak dapat mengajukan penawaran.');
        }

        if ($tender->status !== 'open') {
            return redirect()->back()->with('error', 'Tender ini sudah ditutup atau tidak menerima penawaran lagi.');
        }

        // Cek jika supplier sudah pernah bid di tender ini
        $existingBid = SupplierBid::where('tender_id', $tender->id)
            ->where('supplier_id', Auth::id())
            ->first();

        if ($existingBid) {
            return redirect()->back()->with('error', 'Anda sudah mengajukan penawaran untuk tender ini sebelumnya.');
        }

        SupplierBid::create([
            'tender_id' => $tender->id,
            'supplier_id' => Auth::id(),
            'offered_price_per_unit' => $request->offered_price_per_unit,
            'delivery_estimation_days' => $request->delivery_estimation_days,
            'status' => 'pending',
        ]);

        return redirect()->route('supplier.bids')
            ->with('success', 'Penawaran Anda (bid) berhasil diajukan. Silakan tunggu review tim logistik pabrik.');
    }
}
