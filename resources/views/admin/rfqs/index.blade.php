<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            {{ __('Review & Kelola Permintaan Penawaran (RFQ)') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white border rounded-2xl shadow-sm overflow-hidden">
                <div class="p-6 border-b">
                    <h3 class="font-bold text-slate-800 text-sm">Daftar Pengajuan RFQ Masuk</h3>
                    <p class="text-xs text-slate-400 mt-1">Ulas geometri file CAD, toleransi pengerjaan, dan berikan penawaran harga penyiapan molding serta harga per unit komponen.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="bg-slate-50 text-slate-400 font-semibold border-b uppercase tracking-wider">
                                <th class="p-4">No RFQ</th>
                                <th class="p-4">Pelanggan / Perusahaan</th>
                                <th class="p-4">Tanggal Masuk</th>
                                <th class="p-4">Batas Pengiriman</th>
                                <th class="p-4">Komponen & Qty</th>
                                <th class="p-4">Estimasi / Final Harga</th>
                                <th class="p-4">Status</th>
                                <th class="p-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y text-slate-700">
                            @forelse($rfqs as $rfq)
                                <tr class="hover:bg-slate-50/50 transition">
                                    <td class="p-4 font-bold text-[#004B87]">
                                        #RFQ-{{ $rfq->id }}
                                    </td>
                                    <td class="p-4">
                                        <div class="font-semibold text-slate-800">{{ $rfq->user->name }}</div>
                                        <div class="text-[10px] text-slate-400 font-normal">
                                            {{ $rfq->user->company_name ?? 'Perorangan' }} 
                                            @if($rfq->user->user_type === 'perusahaan')
                                                <span class="px-1.5 py-0.2 bg-indigo-50 text-indigo-600 rounded text-[9px] font-bold">B2B</span>
                                            @else
                                                <span class="px-1.5 py-0.2 bg-emerald-50 text-emerald-600 rounded text-[9px] font-bold">B2C</span>
                                            @endif
                                        </div>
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
                                                    - <span class="font-semibold text-slate-800">{{ $item->component_name }}</span> 
                                                    <span class="text-slate-400">({{ $item->quantity }} pcs)</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="p-4 font-bold text-slate-800">
                                        Rp {{ number_format($rfq->grand_total_price) }}
                                        @if($rfq->status === 'pending_review')
                                            <span class="block text-[9px] text-amber-600 font-normal mt-0.5">(Belum Direview)</span>
                                        @else
                                            <span class="block text-[9px] text-green-600 font-normal mt-0.5">(Telah Direview)</span>
                                        @endif
                                    </td>
                                    <td class="p-4">
                                        @if($rfq->status === 'pending_review')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded bg-yellow-100 text-yellow-800 text-[10px] font-semibold uppercase">
                                                Review
                                            </span>
                                        @elseif($rfq->status === 'quotation_ready')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded bg-blue-100 text-blue-800 text-[10px] font-semibold uppercase">
                                                Quoted
                                            </span>
                                        @elseif($rfq->status === 'approved')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded bg-green-100 text-green-800 text-[10px] font-semibold uppercase">
                                                Order Created
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded bg-red-100 text-red-800 text-[10px] font-semibold uppercase">
                                                Rejected
                                            </span>
                                        @endif
                                    </td>
                                    <td class="p-4 text-center">
                                        <a href="{{ route('admin.rfqs.show', $rfq->id) }}" class="inline-flex items-center justify-center px-3 py-1 bg-slate-900 hover:bg-slate-800 text-white text-[10px] font-bold rounded-lg transition">
                                            Ulas & Hitung Harga
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-12 text-slate-400">Belum ada pengajuan RFQ dari pelanggan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
