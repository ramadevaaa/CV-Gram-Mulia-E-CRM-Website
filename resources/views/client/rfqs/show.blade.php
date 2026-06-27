<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-slate-800 leading-tight">
                RFQ #RFQ-{{ $rfq->id }} Detail
            </h2>
            <a href="{{ route('client.rfqs') }}" class="text-xs text-slate-500 hover:text-slate-700 font-bold flex items-center gap-1">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke Daftar RFQ
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-r-xl shadow-sm">
                    <p class="text-sm text-green-700 font-medium">{{ session('success') }}</p>
                </div>
            @endif
            @if(session('error'))
                <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-r-xl shadow-sm">
                    <p class="text-sm text-red-700 font-medium">{{ session('error') }}</p>
                </div>
            @endif

            <!-- RFQ Status banner -->
            @if($rfq->status === 'pending_review')
                <div class="bg-amber-50 border-l-4 border-amber-500 p-6 rounded-r-xl shadow-sm space-y-2">
                    <div class="flex items-center gap-2">
                        <svg class="h-5 w-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <h4 class="font-bold text-amber-800 text-sm">Menunggu Tinjauan Teknis Pabrik</h4>
                    </div>
                    <p class="text-xs text-amber-700 leading-relaxed">
                        Sistem telah menghitung estimasi instan otomatis kasar sebesar <strong>Rp {{ number_format($rfq->grand_total_price) }}</strong>. Tim teknik kami saat ini sedang meninjau kelayakan geometri gambar desain CAD/PDF Anda untuk menerbitkan penawaran harga (Quotation) resmi dan final. Estimasi waktu tinjauan: 1-3 jam kerja.
                    </p>
                </div>
            @elseif($rfq->status === 'quotation_ready')
                <div class="bg-blue-50 border border-blue-200 p-6 rounded-2xl shadow-sm space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <svg class="h-5 w-5 text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <h4 class="font-bold text-blue-900 text-sm">Surat Penawaran Resmi (Quotation) Tersedia!</h4>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full bg-blue-100 text-blue-800 text-[10px] font-bold uppercase border border-blue-200">READY</span>
                    </div>
                    <p class="text-xs text-blue-800 leading-relaxed">
                        Surat Penawaran Harga resmi (Quotation PDF) telah diterbitkan oleh Admin Pabrik dengan total harga penawaran final <strong>Rp {{ number_format($rfq->grand_total_price) }}</strong>. Silakan unduh dokumen PDF resmi dan lakukan konfirmasi pesanan di bawah ini.
                    </p>
                    <div class="pt-2 flex flex-wrap gap-3">
                        <!-- PDF Download Link -->
                        <a href="{{ route('client.rfqs.pdf', $rfq->id) }}" class="inline-flex items-center px-4 py-2.5 bg-[#004B87] hover:bg-blue-600 text-white text-xs font-bold rounded-xl transition shadow">
                            Unduh Surat Penawaran (PDF)
                        </a>

                        <!-- Accept / Convert to Order Form -->
                        <form action="{{ route('client.rfqs.approve', $rfq->id) }}" method="POST" class="inline-block">
                            @csrf
                            @if(Auth::user()->user_type === 'perusahaan' && Auth::user()->verification_status === 'verified')
                                <!-- B2B Payment Term Option -->
                                <input type="hidden" name="term_of_payment" value="net30">
                                <button type="submit" class="inline-flex items-center px-4 py-2.5 bg-green-700 hover:bg-green-600 text-white text-xs font-bold rounded-xl transition shadow">
                                    ✓ Setujui Penawaran (Termin Net 30)
                                </button>
                            @else
                                <button type="submit" class="inline-flex items-center px-4 py-2.5 bg-green-700 hover:bg-green-600 text-white text-xs font-bold rounded-xl transition shadow">
                                    ✓ Setujui & Lanjutkan Pembayaran (Transfer Bank)
                                </button>
                            @endif
                        </form>

                        <a href="{{ route('client.rfqs.reject', $rfq->id) }}" class="inline-flex items-center px-4 py-2.5 bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-bold rounded-xl transition">
                            ✕ Tolak Penawaran
                        </a>
                    </div>
                </div>
            @elseif($rfq->status === 'approved')
                <div class="bg-green-50 border-l-4 border-green-500 p-6 rounded-r-xl shadow-sm space-y-2">
                    <div class="flex items-center gap-2">
                        <svg class="h-5 w-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <h4 class="font-bold text-green-800 text-sm">Penawaran Telah Disetujui</h4>
                    </div>
                    <p class="text-xs text-green-700 leading-relaxed">
                        RFQ ini telah disetujui dan dikonversi menjadi pesanan resmi. Silakan buka halaman "Order Saya" atau klik link pelacakan produksi untuk melihat perkembangan pengerjaan komponen Anda.
                    </p>
                    <div class="pt-1">
                        <a href="{{ route('client.orders') }}" class="inline-flex items-center px-4 py-2 bg-green-700 hover:bg-green-600 text-white text-xs font-bold rounded-xl transition">
                            Lihat Pesanan & PO Saya
                        </a>
                    </div>
                </div>
            @else
                <div class="bg-red-50 border-l-4 border-red-500 p-6 rounded-r-xl shadow-sm">
                    <div class="flex items-center gap-2">
                        <svg class="h-5 w-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <h4 class="font-bold text-red-800 text-sm">Penawaran Ditolak</h4>
                    </div>
                    <p class="text-xs text-red-700 mt-1 leading-relaxed">
                        Penawaran ini telah ditolak oleh Anda. Jika Anda ingin melakukan revisi spesifikasi atau merancang komponen baru, silakan ajukan RFQ baru.
                    </p>
                </div>
            @endif

            <!-- RFQ Specifications -->
            <div class="bg-white border rounded-2xl shadow-sm overflow-hidden">
                <div class="p-6 border-b bg-slate-50 flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-slate-800 text-sm">Detail Kebutuhan Komponen</h3>
                        <p class="text-[10px] text-slate-400 mt-0.5">Dibuat pada {{ $rfq->created_at->format('d M Y, H:i') }}</p>
                    </div>
                    <div class="text-right">
                        <span class="text-[10px] text-slate-400 font-semibold block uppercase">Target Pengiriman</span>
                        <span class="text-xs font-bold text-slate-700">{{ \Carbon\Carbon::parse($rfq->desired_delivery_date)->format('d F Y') }}</span>
                    </div>
                </div>

                <div class="divide-y">
                    @foreach($rfq->items as $index => $item)
                        <div class="p-6 space-y-4">
                            <div class="flex items-start justify-between">
                                <div>
                                    <h4 class="font-bold text-[#004B87] text-sm">#{{ $index + 1 }}. {{ $item->component_name }}</h4>
                                    <span class="inline-block px-2 py-0.5 mt-1 bg-slate-100 text-slate-800 text-[10px] font-bold rounded-md uppercase">
                                        {{ $item->manufacturing_process }}
                                    </span>
                                </div>
                                <div class="text-right">
                                    <span class="text-[10px] text-slate-400 block font-semibold uppercase">Jumlah Kebutuhan</span>
                                    <span class="text-sm font-extrabold text-slate-800">{{ $item->quantity }} pcs</span>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 bg-slate-50 p-4 rounded-xl text-xs">
                                <div>
                                    <span class="text-slate-400 text-[10px] block uppercase font-semibold">Bahan Baku</span>
                                    <span class="font-bold text-slate-700">{{ $item->material_type }}</span>
                                </div>
                                <div>
                                    <span class="text-slate-400 text-[10px] block uppercase font-semibold">Ukuran (L x W x H)</span>
                                    <span class="font-bold text-slate-700">{{ $item->dimension_length }}x{{ $item->dimension_width }}x{{ $item->dimension_height }} mm</span>
                                </div>
                                <div>
                                    <span class="text-slate-400 text-[10px] block uppercase font-semibold">Toleransi</span>
                                    <span class="font-bold text-slate-700">{{ $item->tolerance_level }}</span>
                                </div>
                                <div>
                                    <span class="text-slate-400 text-[10px] block uppercase font-semibold">Berkas Gambar Teknis</span>
                                    @if($item->design_file_path)
                                        <a href="{{ asset('storage/' . $item->design_file_path) }}" target="_blank" class="font-bold text-[#004B87] hover:underline flex items-center gap-1">
                                            Unduh Berkas
                                        </a>
                                    @else
                                        <span class="font-semibold text-red-500">Tidak ada</span>
                                    @endif
                                </div>
                            </div>

                            @if($item->additional_notes)
                                <div class="bg-amber-50/50 p-3 rounded-lg border border-amber-100 text-xs">
                                    <span class="font-bold text-amber-800 block text-[10px] uppercase">Catatan Khusus Pelanggan:</span>
                                    <p class="text-slate-700 mt-1 italic">"{{ $item->additional_notes }}"</p>
                                </div>
                            @endif

                            <div class="flex justify-between items-center text-xs">
                                <span class="text-slate-400">Harga Per PCS</span>
                                <div class="text-right">
                                    <span class="font-bold text-slate-700">Rp {{ number_format($item->price_per_pcs) }}</span>
                                    <span class="text-slate-400 block text-[10px]">Subtotal: Rp {{ number_format($item->price_per_pcs * $item->quantity) }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Price breakdown cards -->
            <div class="bg-white border rounded-2xl shadow-sm p-6 space-y-4">
                <h3 class="font-bold text-slate-900 text-sm">Rincian Estimasi Biaya Fabrikasi</h3>
                <div class="divide-y text-xs text-slate-700">
                    <div class="py-3 flex justify-between">
                        <span>Setup Molding & Programming Fee</span>
                        <span class="font-semibold text-slate-800">Rp {{ number_format($rfq->setup_molding_fee) }}</span>
                    </div>
                    <div class="py-3 flex justify-between">
                        <span>Harga Gabungan Seluruh Komponen</span>
                        <span class="font-semibold text-slate-800">Rp {{ number_format($rfq->total_components_price) }}</span>
                    </div>
                    <div class="py-3 flex justify-between">
                        <span>Biaya Pengiriman Ekspedisi</span>
                        <span class="font-semibold text-slate-800">Rp {{ number_format($rfq->shipping_fee) }}</span>
                    </div>
                    <div class="py-4 flex justify-between items-center text-sm font-bold text-slate-900 bg-slate-50 px-4 rounded-xl mt-2 border">
                        <span class="text-xs uppercase text-slate-500">Total Penawaran Resmi</span>
                        <span class="text-lg text-[#004B87]">Rp {{ number_format($rfq->grand_total_price) }}</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
