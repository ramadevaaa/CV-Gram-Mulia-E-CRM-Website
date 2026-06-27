<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            {{ __('Pesanan & Order Saya') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white border rounded-2xl shadow-sm overflow-hidden">
                <div class="p-6 border-b">
                    <h3 class="font-bold text-slate-800 text-sm">Pelacakan Transaksi & Produksi Komponen</h3>
                    <p class="text-xs text-slate-400 mt-1">Gunakan halaman ini untuk memantau status pembayaran serta 5 tahapan pengerjaan komponen Anda di lantai produksi.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="bg-slate-50 text-slate-400 font-semibold border-b uppercase tracking-wider">
                                <th class="p-4">No Order</th>
                                <th class="p-4">Referensi RFQ</th>
                                <th class="p-4">Nomor PO Resmi</th>
                                <th class="p-4">Termin Pembayaran</th>
                                <th class="p-4">Status Pembayaran</th>
                                <th class="p-4">Tahapan Produksi</th>
                                <th class="p-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y text-slate-700">
                            @forelse($orders as $order)
                                <tr class="hover:bg-slate-50/50 transition">
                                    <!-- No Order -->
                                    <td class="p-4 font-bold text-slate-800">
                                        #ORD-{{ $order->id }}
                                    </td>
                                    <!-- Rujukan RFQ -->
                                    <td class="p-4 font-semibold text-[#004B87]">
                                        #RFQ-{{ $order->rfq_id }}
                                    </td>
                                    <!-- Nomor PO -->
                                    <td class="p-4 font-medium text-slate-700">
                                        {{ $order->po_internal_number ?? 'Belum Diunggah' }}
                                    </td>
                                    <!-- Termin Pembayaran -->
                                    <td class="p-4 capitalize">
                                        {{ $order->term_of_payment === 'net30' ? 'Net 30 Hari' : 'Lunas Di Awal' }}
                                    </td>
                                    <!-- Status Pembayaran -->
                                    <td class="p-4">
                                        @if($order->payment_status === 'paid_off')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded bg-green-100 text-green-800 text-[10px] font-semibold border border-green-200">
                                                Lunas / PO Disetujui
                                            </span>
                                        @elseif($order->payment_status === 'down_payment')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded bg-amber-100 text-amber-800 text-[10px] font-semibold border border-amber-200">
                                                DP / Menunggu Verifikasi
                                            </span>
                                        @elseif($order->po_document_path && $order->payment_status === 'unpaid')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded bg-blue-100 text-blue-800 text-[10px] font-semibold border border-blue-200">
                                                PO Menunggu Verifikasi
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded bg-red-100 text-red-800 text-[10px] font-semibold border border-red-200">
                                                Belum Bayar
                                            </span>
                                        @endif
                                    </td>
                                    <!-- Status Produksi -->
                                    <td class="p-4">
                                        <span class="px-2 py-0.5 rounded bg-indigo-50 text-indigo-700 border border-indigo-100 text-[10px] font-bold uppercase">
                                            {{ $order->production_status }}
                                        </span>
                                    </td>
                                    <!-- Aksi -->
                                    <td class="p-4 text-center">
                                        <a href="{{ route('client.orders.show', $order->id) }}" class="inline-flex items-center justify-center px-4 py-1.5 bg-[#004B87] hover:bg-blue-600 text-white text-xs font-bold rounded-lg transition shadow-md shadow-blue-500/10">
                                            Lacak Produksi
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                 <tr>
                                    <td colspan="7" class="text-center py-12 text-slate-400 space-y-2">
                                        <div class="flex justify-center">
                                            <svg class="h-8 w-8 text-slate-300 animate-spin-slow" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            </svg>
                                        </div>
                                        <div class="text-sm font-semibold text-slate-500">Belum Ada Pesanan Aktif</div>
                                        <div class="text-xs max-w-xs mx-auto">Setelah Anda menyetujui penawaran harga resmi (Quotation), pesanan Anda akan terdaftar di sini.</div>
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
