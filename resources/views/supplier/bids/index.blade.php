<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            {{ __('Histori Penawaran (Bids) Saya') }}
        </h2>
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
                    <h3 class="font-bold text-slate-800 text-sm">Daftar Penawaran Harga Diajukan</h3>
                    <p class="text-xs text-slate-400 mt-1">Gunakan halaman ini untuk memantau status persetujuan dari tim logistik pabrik atas penawaran material logam yang Anda ajukan.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="bg-slate-50 text-slate-400 font-semibold border-b uppercase tracking-wider">
                                <th class="p-4">No Bid</th>
                                <th class="p-4">Material Terkait</th>
                                <th class="p-4">Kebutuhan Pabrik</th>
                                <th class="p-4">Harga Penawaran Anda</th>
                                <th class="p-4">Estimasi Pengiriman</th>
                                <th class="p-4">Tanggal Diajukan</th>
                                <th class="p-4 text-center">Status Bid</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y text-slate-700">
                            @forelse($bids as $bid)
                                <tr class="hover:bg-slate-50/50 transition">
                                    <td class="p-4 font-bold text-[#004B87]">
                                        #BID-{{ $bid->id }}
                                    </td>
                                    <td class="p-4 font-bold text-slate-800">
                                        {{ $bid->tender->material_name }}
                                    </td>
                                    <td class="p-4 font-medium text-slate-600">
                                        {{ number_format($bid->tender->required_quantity) }} unit
                                    </td>
                                    <td class="p-4 font-bold text-slate-800">
                                        Rp {{ number_format($bid->offered_price_per_unit) }} /unit
                                    </td>
                                    <td class="p-4">
                                        {{ $bid->delivery_estimation_days }} Hari
                                    </td>
                                    <td class="p-4 text-slate-500">
                                        {{ $bid->created_at->format('d M Y, H:i') }}
                                    </td>
                                    <td class="p-4 text-center">
                                        @if($bid->status === 'accepted')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-green-100 text-green-800 text-[10px] font-bold uppercase border border-green-200">
                                                Diterima (Menang)
                                            </span>
                                        @elseif($bid->status === 'rejected')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-red-100 text-red-800 text-[10px] font-bold uppercase border border-red-200">
                                                Ditolak
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-yellow-100 text-yellow-800 text-[10px] font-bold uppercase border border-yellow-200">
                                                Pending Review
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-12 text-slate-400">Belum ada penawaran (*bid*) diajukan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
