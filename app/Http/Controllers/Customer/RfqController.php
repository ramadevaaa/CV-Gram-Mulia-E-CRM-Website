<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Rfq;
use App\Models\RfqItem;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;

class RfqController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $rfqs = Rfq::with('items')->where('user_id', $user->id)->latest()->get();
        return view('client.rfqs.index', compact('rfqs'));
    }

    public function create()
    {
        return view('client.rfqs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'desired_delivery_date' => 'required|date|after:today',
            // Validasi array item RFQ
            'items' => 'required|array|min:1',
            'items.*.component_name' => 'required|string|max:255',
            'items.*.manufacturing_process' => 'required|string',
            'items.*.material_type' => 'required|string',
            'items.*.dimension_length' => 'required|numeric|min:0.1',
            'items.*.dimension_width' => 'required|numeric|min:0.1',
            'items.*.dimension_height' => 'required|numeric|min:0.1',
            'items.*.tolerance_level' => 'required|string',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.design_file' => 'required|file|mimes:pdf,zip,rar,step,iges,dwg|max:20480', // Max 20MB
            'items.*.additional_notes' => 'nullable|string',
        ]);

        $user = Auth::user();

        // 1. Simpan RFQ Induk terlebih dahulu (harga awal diset 0 sebelum kalkulasi)
        $rfq = Rfq::create([
            'user_id' => $user->id,
            'status' => 'pending_review',
            'setup_molding_fee' => 0,
            'total_components_price' => 0,
            'shipping_fee' => 50000, // Flat shipping fee awal
            'grand_total_price' => 0,
            'desired_delivery_date' => $request->desired_delivery_date,
        ]);

        $totalComponentsPrice = 0;
        $maxSetupFee = 0;

        // 2. Loop & Simpan setiap item RFQ serta lakukan estimasi harga otomatis kasar
        foreach ($request->items as $itemData) {
            // Upload file desain CAD / Gambar
            $filePath = null;
            if (isset($itemData['design_file'])) {
                $filePath = $itemData['design_file']->store('designs', 'public');
            }

            // HITUNG INSTANT PRICING (ESTIMASI KASAR)
            $process = $itemData['manufacturing_process'];
            $material = $itemData['material_type'];
            $length = floatval($itemData['dimension_length']);
            $width = floatval($itemData['dimension_width']);
            $height = floatval($itemData['dimension_height']);
            $tolerance = $itemData['tolerance_level'];
            $qty = intval($itemData['quantity']);

            // Setup molding fee berdasarkan proses
            $setupFee = 200000; // default
            $baseUnitCost = 15000; // default

            if ($process === 'CNC Machining') {
                $setupFee = 500000;
                $baseUnitCost = 50000;
            } elseif ($process === 'Injection Molding') {
                $setupFee = 2500000;
                $baseUnitCost = 5000;
            } elseif ($process === '3D Printing') {
                $setupFee = 100000;
                $baseUnitCost = 20000;
            } elseif ($process === 'Sheet Metal') {
                $setupFee = 300000;
                $baseUnitCost = 35000;
            }

            if ($setupFee > $maxSetupFee) {
                $maxSetupFee = $setupFee; // Ambil setup fee tertinggi sebagai setup fee total RFQ
            }

            // Pengali material per mm³
            $materialMultiplier = 100; // default
            if (stripos($material, 'Steel') !== false) {
                $materialMultiplier = 200;
            } elseif (stripos($material, 'Aluminum') !== false) {
                $materialMultiplier = 150;
            } elseif (stripos($material, 'Stainless') !== false) {
                $materialMultiplier = 250;
            } elseif (stripos($material, 'Plastic') !== false || stripos($material, 'ABS') !== false || stripos($material, 'Nylon') !== false) {
                $materialMultiplier = 80;
            } elseif (stripos($material, 'Titanium') !== false) {
                $materialMultiplier = 400;
            }

            // Pengali toleransi
            $toleranceFactor = 1.0;
            if ($tolerance === 'High Precision (±0.05 mm)') {
                $toleranceFactor = 1.5;
            } elseif ($tolerance === 'Ultra Precision (±0.01 mm)') {
                $toleranceFactor = 2.0;
            }

            // Rumus volume
            $volume = $length * $width * $height; // mm³
            
            // Hitung harga per unit
            $pricePerPcs = $baseUnitCost + (($volume * $materialMultiplier * $toleranceFactor) / 1000);
            $pricePerPcs = round($pricePerPcs, -2); // Bulatkan ke ratusan terdekat
            
            $itemSubtotal = $pricePerPcs * $qty;
            $totalComponentsPrice += $itemSubtotal;

            RfqItem::create([
                'rfq_id' => $rfq->id,
                'component_name' => $itemData['component_name'],
                'manufacturing_process' => $process,
                'material_type' => $material,
                'dimension_length' => $length,
                'dimension_width' => $width,
                'dimension_height' => $height,
                'tolerance_level' => $tolerance,
                'quantity' => $qty,
                'design_file_path' => $filePath,
                'price_per_pcs' => $pricePerPcs,
                'additional_notes' => $itemData['additional_notes'] ?? null,
            ]);
        }

        // 3. Update total di RFQ
        $shippingFee = 50000;
        $grandTotal = $maxSetupFee + $totalComponentsPrice + $shippingFee;

        $rfq->update([
            'setup_molding_fee' => $maxSetupFee,
            'total_components_price' => $totalComponentsPrice,
            'shipping_fee' => $shippingFee,
            'grand_total_price' => $grandTotal,
        ]);

        return redirect()->route('client.rfqs.show', $rfq->id)
            ->with('success', 'RFQ berhasil diajukan! Sistem telah menghitung estimasi instan kasar. Admin kami akan meninjau file desain Anda dalam waktu dekat.');
    }

    public function show($id)
    {
        $user = Auth::user();
        $rfq = Rfq::with('items')->where('user_id', $user->id)->findOrFail($id);
        return view('client.rfqs.show', compact('rfq'));
    }

    public function downloadPdf($id)
    {
        $user = Auth::user();
        // Hanya izinkan download jika sudah quotation_ready
        $rfq = Rfq::with('items', 'user')->where('user_id', $user->id)->findOrFail($id);

        if ($rfq->status !== 'quotation_ready' && $rfq->status !== 'approved') {
            return redirect()->back()->with('error', 'Surat penawaran harga (Quotation PDF) belum diterbitkan oleh Admin.');
        }

        $pdf = Pdf::loadView('pdf.quotation', compact('rfq'));
        
        // Simpan path ke RFQ jika belum ada
        $pdfPath = 'quotations/Quotation_RFQ_' . $rfq->id . '.pdf';
        Storage::disk('public')->put($pdfPath, $pdf->output());
        $rfq->update(['quotation_pdf_path' => 'storage/' . $pdfPath]);

        return $pdf->download('Quotation_RFQ_' . $rfq->id . '.pdf');
    }

    public function approve(Request $request, $id)
    {
        $user = Auth::user();
        $rfq = Rfq::findOrFail($id);

        if ($rfq->user_id !== $user->id) {
            abort(403);
        }

        if ($rfq->status !== 'quotation_ready') {
            return redirect()->back()->with('error', 'Status RFQ tidak valid untuk disetujui.');
        }

        // 1. Update status RFQ
        $rfq->update(['status' => 'approved']);

        // 2. Buat Order (Pesanan) baru secara otomatis
        // B2B term of payment default 'net30' (jika sudah diverifikasi), B2C 'cash'
        $termOfPayment = 'cash';
        if ($user->user_type === 'perusahaan' && $user->verification_status === 'verified') {
            $termOfPayment = $request->input('term_of_payment', 'net30');
        }

        $order = Order::create([
            'rfq_id' => $rfq->id,
            'user_id' => $user->id,
            'payment_status' => 'unpaid',
            'term_of_payment' => $termOfPayment,
            'production_status' => 'validated', // Tahap awal dari 5 tahapan produksi
        ]);

        return redirect()->route('client.orders.show', $order->id)
            ->with('success', 'Quotation disetujui! Pesanan Anda telah dibuat. Silakan selesaikan proses pembayaran / pengunggahan PO.');
    }

    public function reject($id)
    {
        $user = Auth::user();
        $rfq = Rfq::findOrFail($id);

        if ($rfq->user_id !== $user->id) {
            abort(403);
        }

        $rfq->update(['status' => 'rejected']);

        return redirect()->route('client.rfqs.show', $rfq->id)
            ->with('success', 'Penawaran harga ditolak.');
    }
}
