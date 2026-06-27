<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-slate-800 leading-tight">
                Detail Tender: {{ $tender->material_name }}
            </h2>
            <a href="{{ route('admin.tenders') }}" class="text-xs text-slate-500 hover:text-slate-700 font-bold inline-flex items-center gap-1">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke Daftar Tender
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

            <!-- Tender overview card -->
            <div class="bg-slate-900 text-white rounded-2xl p-6 shadow-sm flex flex-col md:flex-row justify-between items-center gap-4">
                <div>
                    <h3 class="font-heading font-extrabold text-xs text-slate-400 uppercase">Spesifikasi Kebutuhan Bahan Baku</h3>
                    <div class="text-lg font-bold mt-1">{{ $tender->material_name }}</div>
                    <div class="text-xs text-slate-300 mt-1">
                        Volume Terkunci: <span class="font-semibold text-white">{{ number_format($tender->required_quantity) }} unit</span> | 
                        Batas Akhir: <span class="font-semibold text-white">{{ \Carbon\Carbon::parse($tender->due_date)->format('d F Y') }}</span>
                    </div>
                </div>
                <div>
                    @if($tender->status === 'open')
                        <span class="inline-flex items-center px-4 py-1.5 rounded-full bg-green-500 text-white text-xs font-bold uppercase tracking-wider animate-pulse shadow-md shadow-green-500/20">
                            Tender Aktif (Menerima Bid)
                        </span>
                    @else
                        <span class="inline-flex items-center px-4 py-1.5 rounded-full bg-slate-700 text-slate-300 text-xs font-bold uppercase tracking-wider">
                            Tender Ditutup (Selesai)
                        </span>
                    @endif
                </div>
            </div>

            <!-- Bids Comparison Card -->
            <div class="bg-white border rounded-2xl shadow-sm overflow-hidden">
                <div class="p-6 border-b">
                    <h3 class="font-bold text-slate-800 text-sm">Penawaran Masuk Dari Supplier Mitra</h3>
                    <p class="text-xs text-slate-400 mt-1">Tinjau penawaran harga per unit serta komitmen waktu pengiriman untuk menyetujui supplier logistik terbaik.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="bg-slate-50 text-slate-400 font-semibold border-b uppercase tracking-wider">
                                <th class="p-4">Supplier / Perusahaan</th>
                                <th class="p-4">Harga Unit Ditawarkan</th>
                                <th class="p-4">Total Nilai Kontrak</th>
                                <th class="p-4">Komitmen Kirim</th>
                                <th class="p-4">Tanggal Penawaran</th>
                                <th class="p-4">Status Penawaran</th>
                                @if($tender->status === 'open')
                                    <th class="p-4 text-center">Keputusan</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody class="divide-y text-slate-700">
                            @forelse($tender->bids as $bid)
                                <tr class="hover:bg-slate-50/50 transition {{ $bid->status === 'accepted' ? 'bg-green-50/40' : '' }}">
                                    <!-- Supplier Name -->
                                    <td class="p-4">
                                        <div class="font-bold text-slate-800">{{ $bid->supplier->name }}</div>
                                        <div class="text-[10px] text-slate-400">{{ $bid->supplier->company_name ?? 'CV Metal Supply' }}</div>
                                    </td>
                                    <!-- Price Offered -->
                                    <td class="p-4 font-semibold text-slate-800">
                                        Rp {{ number_format($bid->offered_price_per_unit) }} /unit
                                    </td>
                                    <!-- Total Contract -->
                                    <td class="p-4 font-bold text-slate-800 text-sm">
                                        Rp {{ number_format($bid->offered_price_per_unit * $tender->required_quantity) }}
                                    </td>
                                    <!-- Delivery Estimation -->
                                    <td class="p-4 font-medium text-slate-700">
                                        {{ $bid->delivery_estimation_days }} Hari Kerja
                                    </td>
                                    <!-- Submitted Date -->
                                    <td class="p-4 text-slate-500">
                                        {{ $bid->created_at->format('d M Y, H:i') }}
                                    </td>
                                    <!-- Status -->
                                    <td class="p-4">
                                        @if($bid->status === 'accepted')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded bg-green-100 text-green-800 text-[10px] font-bold uppercase border border-green-200">
                                                Diterima
                                            </span>
                                        @elseif($bid->status === 'rejected')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded bg-red-100 text-red-800 text-[10px] font-semibold border border-red-200">
                                                Gagal
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded bg-yellow-100 text-yellow-800 text-[10px] font-semibold border border-yellow-200">
                                                Review
                                            </span>
                                        @endif
                                    </td>
                                    <!-- Actions (Decision) -->
                                    @if($tender->status === 'open')
                                        <td class="p-4 text-center">
                                            <form action="{{ route('admin.tenders.accept-bid', $bid->id) }}" method="POST" class="inline-block">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="px-3 py-1 bg-green-700 hover:bg-green-600 text-white rounded text-[10px] font-bold transition shadow shadow-green-500/10">
                                                    Pilih Supplier
                                                </button>
                                            </form>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-12 text-slate-400">Belum ada penawaran masuk dari mitra supplier.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
