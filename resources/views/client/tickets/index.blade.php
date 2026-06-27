<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-slate-800 leading-tight">
                {{ __('Komplain & Tiket Bantuan (E-CRM)') }}
            </h2>
            <a href="{{ route('client.tickets.create') }}" class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-500 text-white text-xs font-bold rounded-xl transition shadow-lg shadow-red-500/20">
                + Buka Komplain Baru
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
                    <h3 class="font-bold text-slate-800 text-sm">Layanan Tiket Pengaduan Kualitas</h3>
                    <p class="text-xs text-slate-400 mt-1">Kami berkomitmen menjaga kualitas presisi cetakan Anda. Jika ada komponen cacat atau ketidaksesuaian toleransi, laporkan di bawah ini untuk ditindaklanjuti.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="bg-slate-50 text-slate-400 font-semibold border-b uppercase tracking-wider">
                                <th class="p-4">No Tiket</th>
                                <th class="p-4">Pesanan Terkait</th>
                                <th class="p-4">Subjek Masalah</th>
                                <th class="p-4">Tanggal Laporan</th>
                                <th class="p-4">Status Keluhan</th>
                                <th class="p-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y text-slate-700">
                            @forelse($tickets as $ticket)
                                <tr class="hover:bg-slate-50/50 transition">
                                    <td class="p-4 font-bold text-red-600">
                                        #TCK-{{ $ticket->id }}
                                    </td>
                                    <td class="p-4 font-semibold text-[#004B87]">
                                        #ORD-{{ $ticket->order_id }}
                                    </td>
                                    <td class="p-4">
                                        <div class="font-bold text-slate-800 text-xs">{{ $ticket->subject }}</div>
                                        <div class="text-[10px] text-slate-400 font-normal truncate max-w-[200px]">{{ $ticket->description }}</div>
                                    </td>
                                    <td class="p-4 text-slate-500">
                                        {{ $ticket->created_at->format('d M Y, H:i') }}
                                    </td>
                                    <td class="p-4">
                                        @if($ticket->status === 'open')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-red-100 text-red-800 text-[10px] font-bold uppercase border border-red-200">
                                                Open Chat
                                            </span>
                                        @elseif($ticket->status === 'in_progress')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-yellow-100 text-yellow-800 text-[10px] font-bold uppercase border border-yellow-200">
                                                Direspon Pabrik
                                            </span>
                                        @elseif($ticket->status === 'resolved')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-green-100 text-green-800 text-[10px] font-bold uppercase border border-green-200">
                                                Selesai (Resolved)
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-slate-100 text-slate-800 text-[10px] font-bold uppercase border border-slate-200">
                                                Closed
                                            </span>
                                        @endif
                                    </td>
                                    <td class="p-4 text-center">
                                        <a href="{{ route('client.tickets.show', $ticket->id) }}" class="inline-flex items-center justify-center px-4 py-1.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-lg transition shadow-md shadow-slate-950/15">
                                            Masuk Obrolan Chat
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-12 text-slate-400 space-y-2">
                                        <div class="flex justify-center"><svg class="h-8 w-8 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg></div>
                                        <div class="text-sm font-semibold">Tidak Ada Keluhan Aktif</div>
                                        <div class="text-xs">Terima kasih telah bekerja sama dengan kami. Kualitas cetakan Anda adalah prioritas utama kami.</div>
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
