<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            {{ __('Client Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Verification Notice for B2B / Supplier Pending -->
            @if(Auth::user()->user_type === 'perusahaan' && Auth::user()->verification_status === 'pending')
                <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 rounded-r-xl shadow-sm">
                    <div class="flex items-start gap-3">
                        <span class="text-xl">⚠️</span>
                        <div>
                            <h4 class="font-bold text-yellow-800 text-sm">Akun Perusahaan (B2B) Sedang Ditinjau</h4>
                            <p class="text-xs text-yellow-700 mt-1">
                                Akun Anda sedang diverifikasi oleh admin pabrik (NPWP & data legalitas). Anda tetap dapat membuat penawaran (RFQ), namun pengunggahan Purchase Order (PO) resmi serta termin pembayaran Net 30 baru dapat digunakan setelah akun Anda disetujui.
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Welcome Header Card -->
            <div class="bg-slate-900 text-white rounded-2xl p-8 shadow-md relative overflow-hidden">
                <div class="absolute top-0 right-0 w-64 h-64 bg-blue-500/15 rounded-full blur-3xl"></div>
                <div class="relative z-10 space-y-4">
                    <h3 class="font-heading font-extrabold text-2xl">Selamat Datang, {{ Auth::user()->name }}!</h3>
                    <p class="text-slate-300 text-sm max-w-2xl leading-relaxed">
                        Di portal E-CRM CV Griya Alam Mulia ini, Anda dapat mengajukan Request for Quotation (RFQ) instan dengan mengunggah gambar teknik CAD, melacak status pengerjaan komponen di lantai produksi, serta menyampaikan keluhan kualitas produk langsung via live chat.
                    </p>
                    <div class="pt-2">
                        <a href="{{ route('client.rfqs.create') }}" class="inline-flex items-center px-5 h-11 bg-[#004B87] hover:bg-blue-600 text-white text-xs font-bold rounded-xl transition shadow-lg shadow-blue-500/20">
                            + Muli RFQ Baru (Instant Quoting)
                        </a>
                    </div>
                </div>
            </div>

            <!-- Stats Overview -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- RFQs Stat -->
                <div class="bg-white border p-6 rounded-2xl shadow-sm flex items-center justify-between">
                    <div>
                        <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total RFQ Diajukan</span>
                        <div class="text-3xl font-extrabold text-slate-800 font-heading mt-1">{{ $myRfqsCount }}</div>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-blue-500/10 flex items-center justify-center text-[#004B87] font-bold text-lg">RFQ</div>
                </div>
                <!-- Orders Stat -->
                <div class="bg-white border p-6 rounded-2xl shadow-sm flex items-center justify-between">
                    <div>
                        <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total PO & Transaksi</span>
                        <div class="text-3xl font-extrabold text-slate-800 font-heading mt-1">{{ $myOrdersCount }}</div>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-green-500/10 flex items-center justify-center text-green-700 font-bold text-lg">PO</div>
                </div>
                <!-- Tickets Stat -->
                <div class="bg-white border p-6 rounded-2xl shadow-sm flex items-center justify-between">
                    <div>
                        <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Tiket Keluhan Aktif</span>
                        <div class="text-3xl font-extrabold text-slate-800 font-heading mt-1">{{ $myTicketsCount }}</div>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-red-500/10 flex items-center justify-center text-red-600 font-bold text-lg">CS</div>
                </div>
            </div>

            <!-- Main Tables Grid -->
            <div class="grid md:grid-cols-2 gap-8">
                
                <!-- RFQ List -->
                <div class="bg-white border rounded-2xl shadow-sm p-6 space-y-4">
                    <div class="flex items-center justify-between border-b pb-3">
                        <h4 class="font-bold text-slate-900 text-sm">Pengajuan RFQ Terbaru</h4>
                        <a href="{{ route('client.rfqs') }}" class="text-xs text-[#004B87] hover:underline font-bold">Lihat Semua</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead>
                                <tr class="text-slate-400 font-semibold border-b"><th class="py-2">No RFQ</th><th class="py-2">Komponen</th><th class="py-2">Status</th><th class="py-2">Aksi</th></tr>
                            </thead>
                            <tbody class="divide-y text-slate-700">
                                @forelse($rfqs->take(5) as $rfq)
                                    <tr>
                                        <td class="py-3 font-semibold">#RFQ-{{ $rfq->id }}</td>
                                        <td class="py-3">
                                            @foreach($rfq->items as $item)
                                                <span class="block text-[11px]">- {{ $item->component_name }} ({{ $item->quantity }} pcs)</span>
                                            @endforeach
                                        </td>
                                        <td class="py-3">
                                            @if($rfq->status === 'pending_review')
                                                <span class="px-2 py-0.5 rounded bg-yellow-100 text-yellow-800 text-[10px] font-semibold uppercase">Pending Review</span>
                                            @elseif($rfq->status === 'quotation_ready')
                                                <span class="px-2 py-0.5 rounded bg-blue-100 text-blue-800 text-[10px] font-semibold uppercase">Quotation Ready</span>
                                            @elseif($rfq->status === 'approved')
                                                <span class="px-2 py-0.5 rounded bg-green-100 text-green-800 text-[10px] font-semibold uppercase">Disetujui</span>
                                            @else
                                                <span class="px-2 py-0.5 rounded bg-red-100 text-red-800 text-[10px] font-semibold uppercase">Ditolak</span>
                                            @endif
                                        </td>
                                        <td class="py-3">
                                            <a href="{{ route('client.rfqs.show', $rfq->id) }}" class="text-[#004B87] hover:underline font-bold">Detail</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center py-6 text-slate-400">Belum ada pengajuan RFQ.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Active Orders -->
                <div class="bg-white border rounded-2xl shadow-sm p-6 space-y-4">
                    <div class="flex items-center justify-between border-b pb-3">
                        <h4 class="font-bold text-slate-900 text-sm">Pesanan & Status Produksi</h4>
                        <a href="{{ route('client.orders') }}" class="text-xs text-[#004B87] hover:underline font-bold">Lihat Semua</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead>
                                <tr class="text-slate-400 font-semibold border-b"><th class="py-2">No Order</th><th class="py-2">Nomor PO</th><th class="py-2">Status Produksi</th><th class="py-2">Aksi</th></tr>
                            </thead>
                            <tbody class="divide-y text-slate-700">
                                @forelse($orders->take(5) as $order)
                                    <tr>
                                        <td class="py-3 font-semibold">#ORD-{{ $order->id }}</td>
                                        <td class="py-3">{{ $order->po_internal_number ?? 'PO Belum Diunggah' }}</td>
                                        <td class="py-3">
                                            <span class="px-2 py-0.5 rounded bg-indigo-50 text-indigo-700 border border-indigo-100 text-[10px] font-semibold uppercase">
                                                {{ $order->production_status }}
                                            </span>
                                        </td>
                                        <td class="py-3">
                                            <a href="{{ route('client.orders.show', $order->id) }}" class="text-[#004B87] hover:underline font-bold">Lacak</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center py-6 text-slate-400">Belum ada pesanan aktif.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
