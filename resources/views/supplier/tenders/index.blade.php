<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            {{ __('Daftar Tender Bahan Baku Aktif') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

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

            <div class="bg-white border rounded-2xl shadow-sm overflow-hidden">
                <div class="p-6 border-b">
                    <h3 class="font-bold text-slate-800 text-sm">Papan Pengadaan Logistik Pabrik</h3>
                    <p class="text-xs text-slate-400 mt-1">Ulas daftar kebutuhan material logam mentah dari pabrik di bawah ini, dan masukkan harga unit penawaran Anda untuk bersaing secara transparan.</p>
                </div>

                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                    @forelse($tenders as $tender)
                        <div class="border rounded-2xl p-6 space-y-4 hover:border-blue-300 transition">
                            <div class="flex items-start justify-between border-b pb-2">
                                <div>
                                    <h4 class="font-extrabold text-slate-800 text-sm">{{ $tender->material_name }}</h4>
                                    <span class="text-[10px] text-red-600 font-semibold block mt-0.5">Batas Akhir: {{ \Carbon\Carbon::parse($tender->due_date)->format('d F Y') }}</span>
                                </div>
                                <span class="px-2 py-0.5 rounded bg-blue-100 text-blue-800 text-[10px] font-bold uppercase border border-blue-200">OPEN</span>
                            </div>

                            <div class="grid grid-cols-2 gap-4 text-xs text-slate-600">
                                <div>
                                    <span class="text-slate-400 block text-[10px] uppercase font-semibold">Volume Kebutuhan</span>
                                    <span class="font-bold text-slate-800 text-sm">{{ number_format($tender->required_quantity) }} unit</span>
                                </div>
                                <div>
                                    <span class="text-slate-400 block text-[10px] uppercase font-semibold">Tipe Penawaran</span>
                                    <span class="font-bold text-slate-800">Harga Per Unit</span>
                                </div>
                            </div>

                            <!-- Bid Form -->
                            <form action="{{ route('supplier.tenders.bid') }}" method="POST" class="bg-slate-50 p-4 rounded-xl space-y-3 border">
                                @csrf
                                <input type="hidden" name="tender_id" value="{{ $tender->id }}">
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-[10px] font-semibold text-slate-500 uppercase">Harga Per Unit (IDR)</label>
                                        <div class="mt-1 relative rounded-lg shadow-sm">
                                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none">
                                                <span class="text-slate-400 text-[10px]">Rp</span>
                                            </div>
                                            <input type="number" name="offered_price_per_unit" required min="1" placeholder="Contoh: 75000" class="block w-full pl-7 rounded-lg border-slate-200 text-xs font-bold text-slate-800 focus:ring-blue-500 focus:border-blue-500">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-semibold text-slate-500 uppercase">Estimasi Kirim (Hari)</label>
                                        <input type="number" name="delivery_estimation_days" required min="1" placeholder="Contoh: 3" class="mt-1 block w-full rounded-lg border-slate-200 text-xs focus:ring-blue-500 focus:border-blue-500">
                                    </div>
                                </div>

                                <button type="submit" class="w-full py-2 bg-[#004B87] hover:bg-blue-600 text-white font-bold rounded-lg text-xs transition uppercase">
                                    Kirim Penawaran (Bid)
                                </button>
                            </form>
                        </div>
                    @empty
                        <div class="col-span-2 text-center py-12 text-slate-400 space-y-2">
                            <div class="text-2xl">📦</div>
                            <div class="text-sm font-semibold">Belum Ada Tender Aktif</div>
                            <div class="text-xs">Pihak pabrik belum memposting kebutuhan pengadaan logistik logam saat ini.</div>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
