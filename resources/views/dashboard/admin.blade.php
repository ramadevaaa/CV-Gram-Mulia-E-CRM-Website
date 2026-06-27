<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <!-- Stat 1: Pending Verifikasi -->
                <div class="bg-white border p-6 rounded-2xl shadow-sm flex items-center justify-between transition hover:shadow-md">
                    <div>
                        <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Verifikasi Pelanggan</span>
                        <div class="text-3xl font-extrabold text-slate-800 font-heading mt-1">{{ $pendingUsersCount }}</div>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-amber-500/10 flex items-center justify-center text-amber-600">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                </div>

                <!-- Stat 2: Review RFQ -->
                <div class="bg-white border p-6 rounded-2xl shadow-sm flex items-center justify-between transition hover:shadow-md">
                    <div>
                        <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Review RFQ Baru</span>
                        <div class="text-3xl font-extrabold text-[#004B87] font-heading mt-1">{{ $pendingRfqsCount }}</div>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-blue-500/10 flex items-center justify-center text-[#004B87]">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                </div>

                <!-- Stat 3: Pesanan Aktif -->
                <div class="bg-white border p-6 rounded-2xl shadow-sm flex items-center justify-between transition hover:shadow-md">
                    <div>
                        <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Pesanan Aktif</span>
                        <div class="text-3xl font-extrabold text-green-700 font-heading mt-1">{{ $activeOrdersCount }}</div>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-green-500/10 flex items-center justify-center text-green-700">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                </div>

                <!-- Stat 4: Tiket Komplain -->
                <div class="bg-white border p-6 rounded-2xl shadow-sm flex items-center justify-between transition hover:shadow-md">
                    <div>
                        <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Tiket Komplain Aktif</span>
                        <div class="text-3xl font-extrabold text-red-600 font-heading mt-1">{{ $openTicketsCount }}</div>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-red-500/10 flex items-center justify-center text-red-600">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    </div>
                </div>
            </div>

            <!-- Quick Links / Actions -->
            <div class="bg-slate-900 text-white rounded-2xl p-6 shadow-md relative overflow-hidden flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="absolute top-0 right-0 w-64 h-64 bg-blue-500/10 rounded-full blur-3xl"></div>
                <div class="relative z-10">
                    <h3 class="font-heading font-extrabold text-lg">Pintasan Panel Admin</h3>
                    <p class="text-slate-300 text-xs mt-1">Kelola tender material logistik ke supplier luar atau buat pengumuman berita baru.</p>
                </div>
                <div class="relative z-10 flex flex-wrap gap-3">
                    <a href="{{ route('admin.tenders') }}" class="inline-flex items-center px-4 py-2.5 bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold rounded-xl transition">
                        Kelola Tender Bahan Baku
                    </a>
                    <a href="{{ route('admin.articles') }}" class="inline-flex items-center px-4 py-2.5 bg-slate-800 hover:bg-slate-700 border border-slate-700 text-white text-xs font-bold rounded-xl transition">
                        Tulis Artikel & Berita
                    </a>
                </div>
            </div>

            <!-- Main Tables Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                
                <!-- B2B Account Verification -->
                <div class="bg-white border rounded-2xl shadow-sm p-6 space-y-4">
                    <div class="flex items-center justify-between border-b pb-3">
                        <h4 class="font-bold text-slate-900 text-sm">Persetujuan Akun B2B Baru</h4>
                        <a href="{{ route('admin.users') }}" class="text-xs text-[#004B87] hover:underline font-bold">Lihat Semua</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead>
                                <tr class="text-slate-400 font-semibold border-b">
                                    <th class="py-2">Nama</th>
                                    <th class="py-2">Perusahaan & NPWP</th>
                                    <th class="py-2">Status</th>
                                    <th class="py-2 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y text-slate-700">
                                @forelse($pendingUsers as $pUser)
                                    <tr>
                                        <td class="py-3 font-semibold">
                                            {{ $pUser->name }}
                                            <span class="block text-[10px] text-slate-400 font-normal">{{ $pUser->email }}</span>
                                        </td>
                                        <td class="py-3">
                                            {{ $pUser->company_name ?? '-' }}
                                            <span class="block text-[10px] text-slate-400 font-normal">NPWP: {{ $pUser->company_npwp ?? '-' }}</span>
                                        </td>
                                        <td class="py-3">
                                            <span class="px-2 py-0.5 rounded bg-yellow-100 text-yellow-800 text-[10px] font-semibold uppercase">Pending</span>
                                        </td>
                                        <td class="py-3 text-right">
                                            <a href="{{ route('admin.users') }}" class="inline-flex items-center px-3 py-1 bg-[#004B87] text-white rounded-lg text-[10px] font-bold hover:bg-blue-600 transition">
                                                Tinjau
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-6 text-slate-400">Tidak ada pengajuan verifikasi akun baru.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- RFQs Pending Review -->
                <div class="bg-white border rounded-2xl shadow-sm p-6 space-y-4">
                    <div class="flex items-center justify-between border-b pb-3">
                        <h4 class="font-bold text-slate-900 text-sm">Permintaan Penawaran (RFQ) Terbaru</h4>
                        <a href="{{ route('admin.rfqs') }}" class="text-xs text-[#004B87] hover:underline font-bold">Lihat Semua</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead>
                                <tr class="text-slate-400 font-semibold border-b">
                                    <th class="py-2">No RFQ</th>
                                    <th class="py-2">Pelanggan</th>
                                    <th class="py-2">Spesifikasi Komponen</th>
                                    <th class="py-2 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y text-slate-700">
                                @forelse($rfqs as $rfq)
                                    <tr>
                                        <td class="py-3 font-semibold">#RFQ-{{ $rfq->id }}</td>
                                        <td class="py-3">
                                            {{ $rfq->user->name }}
                                            <span class="block text-[10px] text-slate-400 font-normal capitalize">Tipe: {{ $rfq->user->user_type }}</span>
                                        </td>
                                        <td class="py-3">
                                            @foreach($rfq->items as $item)
                                                <span class="block text-[11px] font-semibold text-slate-800">- {{ $item->component_name }} ({{ $item->quantity }} pcs)</span>
                                                <span class="block text-[10px] text-slate-400">{{ $item->manufacturing_process }} | {{ $item->material_type }}</span>
                                            @endforeach
                                        </td>
                                        <td class="py-3 text-right">
                                            <a href="{{ route('admin.rfqs.show', $rfq->id) }}" class="inline-flex items-center px-3 py-1 bg-slate-900 text-white rounded-lg text-[10px] font-bold hover:bg-slate-800 transition">
                                                Review
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-6 text-slate-400">Belum ada pengajuan RFQ dari pelanggan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Orders Tracking -->
                <div class="bg-white border rounded-2xl shadow-sm p-6 space-y-4">
                    <div class="flex items-center justify-between border-b pb-3">
                        <h4 class="font-bold text-slate-900 text-sm">Pesanan & Pelacakan Produksi</h4>
                        <a href="{{ route('admin.orders') }}" class="text-xs text-[#004B87] hover:underline font-bold">Lihat Semua</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead>
                                <tr class="text-slate-400 font-semibold border-b">
                                    <th class="py-2">No Order</th>
                                    <th class="py-2">Pelanggan</th>
                                    <th class="py-2">Nomor PO</th>
                                    <th class="py-2">Status Produksi</th>
                                    <th class="py-2 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y text-slate-700">
                                @forelse($orders as $order)
                                    <tr>
                                        <td class="py-3 font-semibold">#ORD-{{ $order->id }}</td>
                                        <td class="py-3">
                                            {{ $order->user->name }}
                                        </td>
                                        <td class="py-3">
                                            {{ $order->po_internal_number ?? 'PO Belum Diunggah' }}
                                        </td>
                                        <td class="py-3">
                                            <span class="px-2 py-0.5 rounded bg-indigo-50 text-indigo-700 border border-indigo-100 text-[10px] font-semibold uppercase">
                                                {{ $order->production_status }}
                                            </span>
                                        </td>
                                        <td class="py-3 text-right">
                                            <a href="{{ route('admin.orders.show', $order->id) }}" class="inline-flex items-center px-3 py-1 bg-green-700 text-white rounded-lg text-[10px] font-bold hover:bg-green-600 transition">
                                                Kelola
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-6 text-slate-400">Belum ada transaksi atau PO masuk.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Complaint Tickets -->
                <div class="bg-white border rounded-2xl shadow-sm p-6 space-y-4">
                    <div class="flex items-center justify-between border-b pb-3">
                        <h4 class="font-bold text-slate-900 text-sm">Keluhan & Tiket Komplain (E-CRM)</h4>
                        <a href="{{ route('admin.tickets') }}" class="text-xs text-[#004B87] hover:underline font-bold">Lihat Semua</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead>
                                <tr class="text-slate-400 font-semibold border-b">
                                    <th class="py-2">Pelanggan</th>
                                    <th class="py-2">No Order / Subjek</th>
                                    <th class="py-2">Status</th>
                                    <th class="py-2 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y text-slate-700">
                                @forelse($tickets as $ticket)
                                    <tr>
                                        <td class="py-3 font-semibold">
                                            {{ $ticket->user->name }}
                                        </td>
                                        <td class="py-3">
                                            <span class="font-semibold text-slate-800">#ORD-{{ $ticket->order_id }}</span>
                                            <span class="block text-[11px] text-slate-500 font-normal truncate max-w-[150px]">{{ $ticket->subject }}</span>
                                        </td>
                                        <td class="py-3">
                                            @if($ticket->status === 'open')
                                                <span class="px-2 py-0.5 rounded bg-red-100 text-red-800 text-[10px] font-semibold uppercase">Open</span>
                                            @elseif($ticket->status === 'in_progress')
                                                <span class="px-2 py-0.5 rounded bg-yellow-100 text-yellow-800 text-[10px] font-semibold uppercase">In Progress</span>
                                            @elseif($ticket->status === 'resolved')
                                                <span class="px-2 py-0.5 rounded bg-green-100 text-green-800 text-[10px] font-semibold uppercase">Resolved</span>
                                            @else
                                                <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-800 text-[10px] font-semibold uppercase">Closed</span>
                                            @endif
                                        </td>
                                        <td class="py-3 text-right">
                                            <a href="{{ route('admin.tickets.show', $ticket->id) }}" class="inline-flex items-center px-3 py-1 bg-red-600 text-white rounded-lg text-[10px] font-bold hover:bg-red-500 transition">
                                                Balas Chat
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-6 text-slate-400">Tidak ada tiket komplain aktif.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
