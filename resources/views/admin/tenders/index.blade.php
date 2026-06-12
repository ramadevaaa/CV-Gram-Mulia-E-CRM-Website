<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            {{ __('Pengadaan Bahan Baku (Tender Supplier)') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-r-xl shadow-sm">
                    <p class="text-sm text-green-700 font-medium">{{ session('success') }}</p>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Post New Tender Form -->
                <div class="bg-white border rounded-2xl shadow-sm p-6 space-y-4">
                    <h3 class="font-bold text-slate-800 text-sm">Post Kebutuhan Material Baru</h3>
                    <p class="text-xs text-slate-400">Post pengadaan bahan baku logam pabrik ke portal eksternal agar seluruh supplier terdaftar dapat bersaing memberikan harga termurah.</p>
                    
                    <form action="{{ route('admin.tenders.store') }}" method="POST" class="space-y-4 border-t pt-4">
                        @csrf
                        
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 uppercase">Nama Bahan Mentah / Material</label>
                            <input type="text" name="material_name" required placeholder="Contoh: Plat Baja S50C 10mm" class="mt-1 block w-full rounded-xl border-slate-200 text-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-500 uppercase">Volume yang Dibutuhkan</label>
                            <input type="number" name="required_quantity" required min="1" placeholder="Contoh: 150" class="mt-1 block w-full rounded-xl border-slate-200 text-sm focus:ring-blue-500 focus:border-blue-500 font-bold">
                            <p class="text-[10px] text-slate-400 mt-1">Jumlah unit material yang dipesan (cth: lembar/batang/ton).</p>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-500 uppercase">Batas Akhir Penawaran</label>
                            <input type="date" name="due_date" required min="{{ date('Y-m-d', strtotime('+1 day')) }}" class="mt-1 block w-full rounded-xl border-slate-200 text-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <button type="submit" class="w-full py-2.5 bg-blue-600 hover:bg-blue-500 text-white font-bold rounded-xl text-xs uppercase tracking-wider transition">
                            Publish Tender Pengadaan
                        </button>
                    </form>
                </div>

                <!-- Existing Tenders List -->
                <div class="bg-white border rounded-2xl shadow-sm p-6 space-y-4 lg:col-span-2">
                    <h3 class="font-bold text-slate-800 text-sm">Daftar Tender Aktif & Selesai</h3>
                    
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead>
                                <tr class="bg-slate-50 text-slate-400 font-semibold border-b uppercase tracking-wider">
                                    <th class="p-3">Material</th>
                                    <th class="p-3">Kuantitas</th>
                                    <th class="p-3">Batas Akhir</th>
                                    <th class="p-3">Jumlah Bid</th>
                                    <th class="p-3">Status</th>
                                    <th class="p-3 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y text-slate-700">
                                @forelse($tenders as $tender)
                                    <tr class="hover:bg-slate-50/50 transition">
                                        <td class="p-3 font-bold text-slate-800">
                                            {{ $tender->material_name }}
                                        </td>
                                        <td class="p-3 font-semibold text-slate-600">
                                            {{ number_format($tender->required_quantity) }} unit
                                        </td>
                                        <td class="p-3 font-medium text-slate-500">
                                            {{ \Carbon\Carbon::parse($tender->due_date)->format('d M Y') }}
                                        </td>
                                        <td class="p-3">
                                            <span class="px-2 py-0.5 rounded bg-blue-50 text-blue-600 font-bold border border-blue-100">
                                                {{ $tender->bids->count() }} Penawaran
                                            </span>
                                        </td>
                                        <td class="p-3">
                                            @if($tender->status === 'open')
                                                <span class="px-2 py-0.5 rounded bg-green-100 text-green-800 text-[10px] font-semibold uppercase">Open</span>
                                            @else
                                                <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-800 text-[10px] font-semibold uppercase">Closed</span>
                                            @endif
                                        </td>
                                        <td class="p-3 text-center">
                                            <a href="{{ route('admin.tenders.show', $tender->id) }}" class="inline-flex items-center justify-center px-3 py-1 bg-slate-900 hover:bg-slate-800 text-white text-[10px] font-bold rounded-lg transition">
                                                Lihat Bids
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-12 text-slate-400">Belum ada pengadaan bahan baku yang dibuat.</td>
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
