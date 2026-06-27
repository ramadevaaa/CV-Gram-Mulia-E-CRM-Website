<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            {{ __('Supplier Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Welcome/Header Card -->
            <div class="bg-slate-900 text-white rounded-2xl p-8 shadow-md relative overflow-hidden">
                <div class="absolute top-0 right-0 w-64 h-64 bg-emerald-500/10 rounded-full blur-3xl"></div>
                <div class="relative z-10 space-y-4">
                    <h3 class="font-heading font-extrabold text-2xl">Halo Supplier Partner, {{ Auth::user()->name }}!</h3>
                    <p class="text-slate-300 text-sm max-w-2xl leading-relaxed">
                        Selamat datang di portal pengadaan material CV Griya Alam Mulia. Anda dapat memantau tender pengadaan bahan baku/material logam dari pabrik secara transparan, mengajukan penawaran harga (*bidding*), dan melacak histori penawaran Anda.
                    </p>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Stat 1: Tender Terbuka -->
                <div class="bg-white border p-6 rounded-2xl shadow-sm flex items-center justify-between transition hover:shadow-md">
                    <div>
                        <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Tender Pengadaan Aktif</span>
                        <div class="text-3xl font-extrabold text-[#004B87] font-heading mt-1">{{ $openTendersCount }}</div>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-blue-500/10 flex items-center justify-center text-[#004B87] font-bold text-lg font-heading">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    </div>
                </div>

                <!-- Stat 2: Penawaran Saya -->
                <div class="bg-white border p-6 rounded-2xl shadow-sm flex items-center justify-between transition hover:shadow-md">
                    <div>
                        <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Jumlah Penawaran Diajukan</span>
                        <div class="text-3xl font-extrabold text-emerald-700 font-heading mt-1">{{ $myBidsCount }}</div>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-emerald-500/10 flex items-center justify-center text-emerald-700 font-bold text-lg font-heading">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                    </div>
                </div>
            </div>

            <!-- Main Content Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                
                <!-- Open Tenders (Material Procurement) -->
                <div class="bg-white border rounded-2xl shadow-sm p-6 space-y-4">
                    <div class="flex items-center justify-between border-b pb-3">
                        <h4 class="font-bold text-slate-900 text-sm">Tender Bahan Baku Terbuka</h4>
                        <a href="{{ route('supplier.tenders') }}" class="text-xs text-[#004B87] hover:underline font-bold">Lihat Semua</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead>
                                <tr class="text-slate-400 font-semibold border-b">
                                    <th class="py-2">Material</th>
                                    <th class="py-2">Kebutuhan Qty</th>
                                    <th class="py-2">Batas Akhir</th>
                                    <th class="py-2 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y text-slate-700">
                                @forelse($tenders as $tender)
                                    <tr>
                                        <td class="py-3 font-semibold text-slate-800">
                                            {{ $tender->material_name }}
                                        </td>
                                        <td class="py-3 font-medium">
                                            {{ number_format($tender->required_quantity) }} unit
                                        </td>
                                        <td class="py-3 text-red-600 font-semibold">
                                            {{ \Carbon\Carbon::parse($tender->due_date)->format('d M Y') }}
                                        </td>
                                        <td class="py-3 text-right">
                                            <a href="{{ route('supplier.tenders') }}" class="inline-flex items-center px-3 py-1 bg-[#004B87] text-white rounded-lg text-[10px] font-bold hover:bg-blue-600 transition">
                                                Ajukan Bid
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-6 text-slate-400">Tidak ada tender material yang aktif saat ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- My Bids List -->
                <div class="bg-white border rounded-2xl shadow-sm p-6 space-y-4">
                    <div class="flex items-center justify-between border-b pb-3">
                        <h4 class="font-bold text-slate-900 text-sm">Status Penawaran Saya</h4>
                        <a href="{{ route('supplier.bids') }}" class="text-xs text-[#004B87] hover:underline font-bold">Lihat Semua</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead>
                                <tr class="text-slate-400 font-semibold border-b">
                                    <th class="py-2">No Bid / Material</th>
                                    <th class="py-2">Penawaran Harga</th>
                                    <th class="py-2">Estimasi Pengiriman</th>
                                    <th class="py-2 text-right">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y text-slate-700">
                                @forelse($myBids as $bid)
                                    <tr>
                                        <td class="py-3">
                                            <span class="font-semibold text-slate-800">#BID-{{ $bid->id }}</span>
                                            <span class="block text-[10px] text-slate-400">{{ $bid->tender->material_name }}</span>
                                        </td>
                                        <td class="py-3 font-semibold text-slate-800">
                                            Rp {{ number_format($bid->offered_price_per_unit) }} /unit
                                        </td>
                                        <td class="py-3">
                                            {{ $bid->delivery_estimation_days }} Hari
                                        </td>
                                        <td class="py-3 text-right">
                                            @if($bid->status === 'pending')
                                                <span class="px-2 py-0.5 rounded bg-yellow-100 text-yellow-800 text-[10px] font-semibold uppercase">Pending</span>
                                            @elseif($bid->status === 'accepted')
                                                <span class="px-2 py-0.5 rounded bg-green-100 text-green-800 text-[10px] font-semibold uppercase">Diterima</span>
                                            @else
                                                <span class="px-2 py-0.5 rounded bg-red-100 text-red-800 text-[10px] font-semibold uppercase">Ditolak</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-6 text-slate-400">Belum ada penawaran (*bid*) yang Anda ajukan.</td>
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
