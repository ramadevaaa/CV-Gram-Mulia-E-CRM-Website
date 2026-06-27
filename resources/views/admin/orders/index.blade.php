<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            {{ __('Kelola Pesanan & Pelacakan Produksi') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white border rounded-2xl shadow-sm overflow-hidden">
                <div class="p-6 border-b">
                    <h3 class="font-bold text-slate-800 text-sm">Daftar Seluruh Pesanan Aktif</h3>
                    <p class="text-xs text-slate-400 mt-1">Ulas status bukti pembayaran transfer bank klien perorangan, persetujuan PO klien B2B, serta ubah langkah pengerjaan mesin pres/molding secara real-time.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="bg-slate-50 text-slate-400 font-semibold border-b uppercase tracking-wider">
                                <th class="p-4">No Order</th>
                                <th class="p-4">Pelanggan</th>
                                <th class="p-4">No PO / Tipe</th>
                                <th class="p-4">Total Kontrak</th>
                                <th class="p-4">Termin</th>
                                <th class="p-4">Status Bayar</th>
                                <th class="p-4">Status Produksi</th>
                                <th class="p-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y text-slate-700">
                            @forelse($orders as $order)
                                <tr class="hover:bg-slate-50/50 transition">
                                    <td class="p-4 font-bold text-slate-800">
                                        #ORD-{{ $order->id }}
                                    </td>
                                    <td class="p-4">
                                        <div class="font-semibold text-slate-800">{{ $order->user->name }}</div>
                                        <div class="text-[10px] text-slate-400 font-normal">
                                            {{ $order->user->company_name ?? 'Perorangan' }}
                                        </div>
                                    </td>
                                    <td class="p-4">
                                        <div class="font-medium text-slate-700">{{ $order->po_internal_number ?? 'Belum Diunggah' }}</div>
                                        <div class="text-[10px] text-slate-400 font-normal capitalize">Akun: {{ $order->user->user_type }}</div>
                                    </td>
                                    <td class="p-4 font-bold text-slate-800">
                                        Rp {{ number_format($order->rfq->grand_total_price) }}
                                    </td>
                                    <td class="p-4 capitalize">
                                        {{ $order->term_of_payment === 'net30' ? 'Net 30 Hari' : 'Lunas Di Awal' }}
                                    </td>
                                    <td class="p-4">
                                        @if($order->payment_status === 'paid_off')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded bg-green-100 text-green-800 text-[10px] font-semibold border border-green-200">
                                                Lunas / PO Disetujui
                                            </span>
                                        @elseif($order->payment_status === 'down_payment')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded bg-amber-100 text-amber-800 text-[10px] font-semibold border border-amber-200">
                                                DP / Review
                                            </span>
                                        @elseif($order->po_document_path && $order->payment_status === 'unpaid')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded bg-blue-100 text-blue-800 text-[10px] font-semibold border border-blue-200 animate-pulse">
                                                PO Menunggu Verifikasi
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded bg-red-100 text-red-800 text-[10px] font-semibold border border-red-200">
                                                Unpaid
                                            </span>
                                        @endif
                                    </td>
                                    <td class="p-4">
                                        <span class="px-2 py-0.5 rounded bg-indigo-50 text-indigo-700 border border-indigo-100 text-[10px] font-bold uppercase">
                                            {{ $order->production_status }}
                                        </span>
                                    </td>
                                    <td class="p-4 text-center">
                                        <a href="{{ route('admin.orders.show', $order->id) }}" class="inline-flex items-center justify-center px-3 py-1 bg-slate-900 hover:bg-slate-800 text-white text-[10px] font-bold rounded-lg transition">
                                            Kelola & Update
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-12 text-slate-400">Belum ada pesanan masuk.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
