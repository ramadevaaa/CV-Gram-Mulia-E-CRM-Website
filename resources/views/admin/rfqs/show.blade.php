<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-slate-800 leading-tight">
                Review RFQ #RFQ-{{ $rfq->id }}
            </h2>
            <a href="{{ route('admin.rfqs') }}" class="text-xs text-slate-500 hover:text-slate-700 font-bold">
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

            <!-- Customer Details Header Card -->
            <div class="bg-slate-900 text-white rounded-2xl p-6 shadow-sm flex flex-col md:flex-row justify-between gap-4">
                <div>
                    <h3 class="font-heading font-extrabold text-sm text-slate-400 uppercase">Informasi Pelanggan</h3>
                    <div class="text-lg font-bold mt-1">{{ $rfq->user->name }}</div>
                    <div class="text-xs text-slate-300 mt-0.5">
                        Tipe: <span class="capitalize font-semibold text-white">{{ $rfq->user->user_type }}</span> 
                        @if($rfq->user->company_name)
                            | Perusahaan: <span class="font-semibold text-white">{{ $rfq->user->company_name }}</span> (NPWP: {{ $rfq->user->company_npwp }})
                        @endif
                    </div>
                </div>
                <div class="text-left md:text-right">
                    <h3 class="font-heading font-extrabold text-sm text-slate-400 uppercase">Batas Waktu Pengiriman</h3>
                    <div class="text-base font-bold mt-1 text-blue-400">{{ \Carbon\Carbon::parse($rfq->desired_delivery_date)->format('d F Y') }}</div>
                </div>
            </div>

            <!-- Pricing Review Form -->
            <form action="{{ route('admin.rfqs.update-price', $rfq->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PATCH')

                <!-- Component Specifications -->
                <div class="bg-white border rounded-2xl shadow-sm overflow-hidden">
                    <div class="p-6 border-b bg-slate-50 font-bold text-slate-800 text-sm">
                        Review Komponen & Input Harga Fabrikasi
                    </div>

                    <div class="divide-y">
                        @foreach($rfq->items as $index => $item)
                            <div class="p-6 space-y-4">
                                <input type="hidden" name="items[{{ $index }}][id]" value="{{ $item->id }}">

                                <div class="flex items-start justify-between">
                                    <div>
                                        <h4 class="font-bold text-[#004B87] text-sm">#{{ $index + 1 }}. {{ $item->component_name }}</h4>
                                        <div class="text-[10px] text-slate-400 uppercase mt-1 font-bold">
                                            Proses: <span class="text-slate-700">{{ $item->manufacturing_process }}</span>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-[10px] text-slate-400 block font-semibold uppercase">Kuantitas</span>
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
                                        <span class="text-slate-400 text-[10px] block uppercase font-semibold">Gambar CAD / PDF</span>
                                        @if($item->design_file_path)
                                            <a href="{{ asset('storage/' . $item->design_file_path) }}" target="_blank" class="font-bold text-[#004B87] hover:underline flex items-center gap-1">
                                                Unduh CAD File
                                            </a>
                                        @else
                                            <span class="font-semibold text-red-500">Tidak Terlampir</span>
                                        @endif
                                    </div>
                                </div>

                                @if($item->additional_notes)
                                    <div class="bg-amber-50/50 p-3 rounded-lg border border-amber-100 text-xs">
                                        <span class="font-bold text-amber-800 block text-[10px] uppercase">Catatan Klien:</span>
                                        <p class="text-slate-700 mt-1 italic">"{{ $item->additional_notes }}"</p>
                                    </div>
                                @endif

                                <!-- Admin Input for Price per pcs -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-center">
                                    <div>
                                        <p class="text-[10px] text-slate-400">Estimasi sistem awal per pcs: <strong>Rp {{ number_format($item->price_per_pcs) }}</strong></p>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-500 uppercase text-right md:text-left">Harga Final Per PCS (IDR)</label>
                                        <div class="mt-1 relative rounded-xl shadow-sm">
                                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                                <span class="text-slate-400 text-xs">Rp</span>
                                            </div>
                                            <input type="number" name="items[{{ $index }}][price_per_pcs]" required min="0" value="{{ $item->price_per_pcs }}" {{ $rfq->status !== 'pending_review' ? 'disabled' : '' }} class="block w-full pl-8 rounded-xl border-slate-200 text-sm font-bold text-slate-800 focus:ring-blue-500 focus:border-blue-500 bg-slate-50 disabled:opacity-75">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Global Fees Card -->
                <div class="bg-white border rounded-2xl shadow-sm p-6 space-y-4">
                    <h3 class="font-bold text-slate-800 text-sm">Biaya Tambahan & Overhead</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Setup / Molding Fee -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 uppercase">Biaya Penyiapan Cetakan / Mesin (Setup/Molding Fee)</label>
                            <div class="mt-1 relative rounded-xl shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-slate-400 text-xs">Rp</span>
                                </div>
                                <input type="number" name="setup_molding_fee" required min="0" value="{{ $rfq->setup_molding_fee }}" {{ $rfq->status !== 'pending_review' ? 'disabled' : '' }} class="block w-full pl-8 rounded-xl border-slate-200 text-sm font-bold text-slate-800 focus:ring-blue-500 focus:border-blue-500 bg-slate-50 disabled:opacity-75">
                            </div>
                            <p class="text-[10px] text-slate-400 mt-1">Biaya satu kali pemrograman mesin CNC atau pembuatan molding injeksi.</p>
                        </div>

                        <!-- Shipping Fee -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 uppercase">Biaya Pengiriman Ekspedisi (Shipping Fee)</label>
                            <div class="mt-1 relative rounded-xl shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-slate-400 text-xs">Rp</span>
                                </div>
                                <input type="number" name="shipping_fee" required min="0" value="{{ $rfq->shipping_fee }}" {{ $rfq->status !== 'pending_review' ? 'disabled' : '' }} class="block w-full pl-8 rounded-xl border-slate-200 text-sm font-bold text-slate-800 focus:ring-blue-500 focus:border-blue-500 bg-slate-50 disabled:opacity-75">
                            </div>
                            <p class="text-[10px] text-slate-400 mt-1">Biaya pengiriman kargo logam aman rekanan.</p>
                        </div>
                    </div>
                </div>

                <!-- Action Bar -->
                @if($rfq->status === 'pending_review')
                    <div class="flex items-center justify-between bg-slate-50 p-6 rounded-2xl border">
                        <div>
                            <h4 class="font-bold text-slate-700 text-xs uppercase">Aksi Finalisasi</h4>
                            <p class="text-[10px] text-slate-400 mt-0.5">Setelah dikirim, status RFQ klien akan menjadi 'Quotation Ready' dan dokumen penawaran PDF akan otomatis digenerate.</p>
                        </div>
                        <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-500 text-white font-bold rounded-xl text-xs transition uppercase tracking-wider">
                            Kirim Penawaran (Quotation)
                        </button>
                    </div>
                @else
                    <div class="flex items-center justify-between bg-slate-50 p-6 rounded-2xl border">
                        <div>
                            <h4 class="font-bold text-slate-700 text-xs uppercase">RFQ Telah Difinalisasi</h4>
                            <p class="text-[10px] text-slate-400 mt-0.5 font-semibold text-blue-800">
                                Penawaran harga resmi telah terkirim ke klien. Status RFQ saat ini: <span class="capitalize px-2 py-0.5 rounded bg-blue-100 border border-blue-200 text-blue-800 text-[10px] font-bold">{{ str_replace('_', ' ', $rfq->status) }}</span>
                            </p>
                        </div>
                        <div class="px-4 py-2 bg-slate-200 text-slate-500 font-bold rounded-xl text-xs uppercase">
                            Selesai & Terkirim
                        </div>
                    </div>
                @endif
            </form>

        </div>
    </div>
</x-app-layout>
