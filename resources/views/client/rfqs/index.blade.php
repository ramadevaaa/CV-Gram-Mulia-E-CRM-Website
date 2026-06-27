<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-slate-800 leading-tight">
                {{ __('RFQ Saya (Request For Quotations)') }}
            </h2>
            <a href="{{ route('client.rfqs.create') }}" class="inline-flex items-center px-4 py-2 bg-[#004B87] hover:bg-blue-600 text-white text-xs font-bold rounded-xl transition shadow-lg shadow-blue-500/20">
                + Ajukan RFQ Baru
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-r-xl shadow-sm">
                    <p class="text-sm text-green-700 font-medium">{{ session('success') }}</p>
                </div>
            @endif

            <div class="bg-white border rounded-2xl shadow-sm overflow-hidden">
                <div class="p-6 border-b">
                    <h3 class="font-bold text-slate-800 text-sm">Daftar Penawaran Harga Aktif & Arsip</h3>
                    <p class="text-xs text-slate-400 mt-1">Sistem menampilkan estimasi instan untuk membantu Anda mengestimasi anggaran. Harga final diterbitkan oleh admin pabrik setelah memverifikasi gambar teknis.</p>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="bg-slate-50 text-slate-400 font-semibold border-b uppercase tracking-wider">
                                <th class="p-4">No RFQ</th>
                                <th class="p-4">Tanggal Pengajuan</th>
                                <th class="p-4">Estimasi Pengiriman</th>
                                <th class="p-4">Daftar Komponen</th>
                                <th class="p-4">Total Penawaran</th>
                                <th class="p-4">Status RFQ</th>
                                <th class="p-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y text-slate-700">
                            @forelse($rfqs as $rfq)
                                <tr class="hover:bg-slate-50/50 transition">
                                    <td class="p-4 font-bold text-[#004B87]">
                                        #RFQ-{{ $rfq->id }}
                                    </td>
                                    <td class="p-4 text-slate-500">
                                        {{ $rfq->created_at->format('d M Y, H:i') }}
                                    </td>
                                    <td class="p-4 text-slate-600 font-medium">
                                        {{ \Carbon\Carbon::parse($rfq->desired_delivery_date)->format('d M Y') }}
                                    </td>
                                    <td class="p-4">
                                        <div class="space-y-1">
                                            @foreach($rfq->items as $item)
                                                <div class="text-[11px]">
                                                    <span class="font-semibold text-slate-800">{{ $item->component_name }}</span>
                                                    <span class="text-slate-400">({{ $item->quantity }} pcs)</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="p-4 font-bold text-slate-800 text-sm">
                                        @if($rfq->grand_total_price > 0)
                                            Rp {{ number_format($rfq->grand_total_price) }}
                                            @if($rfq->status === 'pending_review')
                                                <span class="block text-[9px] text-amber-600 font-normal mt-0.5">(Estimasi Instan)</span>
                                            @else
                                                <span class="block text-[9px] text-green-600 font-normal mt-0.5">(Harga Final)</span>
                                            @endif
                                        @else
                                            <span class="text-slate-400 font-normal">Menghitung...</span>
                                        @endif
                                    </td>
                                    <td class="p-4">
                                        @if($rfq->status === 'pending_review')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-yellow-100 text-yellow-800 text-[10px] font-bold uppercase border border-yellow-200">
                                                Review Admin
                                            </span>
                                        @elseif($rfq->status === 'quotation_ready')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-blue-100 text-blue-800 text-[10px] font-bold uppercase border border-blue-200">
                                                Quotation Ready
                                            </span>
                                        @elseif($rfq->status === 'approved')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-green-100 text-green-800 text-[10px] font-bold uppercase border border-green-200">
                                                Disetujui (PO)
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-red-100 text-red-800 text-[10px] font-bold uppercase border border-red-200">
                                                Ditolak
                                            </span>
                                        @endif
                                    </td>
                                    <td class="p-4 text-center">
                                        <a href="{{ route('client.rfqs.show', $rfq->id) }}" class="inline-flex items-center justify-center px-4 py-1.5 border border-slate-300 hover:border-slate-400 text-slate-700 text-xs font-bold rounded-lg transition hover:bg-slate-50">
                                            Detail RFQ
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-12 text-slate-400 space-y-2">
                                        <div class="flex justify-center"><svg class="h-8 w-8 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg></div>
                                        <div class="text-sm font-semibold">Belum Ada Pengajuan RFQ</div>
                                        <div class="text-xs max-w-xs mx-auto">Mulai unggah gambar CAD/PDF komponen Anda untuk mendapatkan penawaran harga instan dari tim kami.</div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
