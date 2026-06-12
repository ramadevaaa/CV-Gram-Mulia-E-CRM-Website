<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            {{ __('Tiket Keluhan Pelanggan (E-CRM)') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white border rounded-2xl shadow-sm overflow-hidden">
                <div class="p-6 border-b">
                    <h3 class="font-bold text-slate-800 text-sm">Keluhan Purnajual Aktif & Selesai</h3>
                    <p class="text-xs text-slate-400 mt-1">Gunakan dashboard ini untuk merespons chat pelanggan, melihat gambar bukti cacat fisik, dan menyetujui komplain.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="bg-slate-50 text-slate-400 font-semibold border-b uppercase tracking-wider">
                                <th class="p-4">No Tiket</th>
                                <th class="p-4">Pelanggan</th>
                                <th class="p-4">No Order Terkait</th>
                                <th class="p-4">Subjek Keluhan</th>
                                <th class="p-4">Tanggal Masuk</th>
                                <th class="p-4">Status</th>
                                <th class="p-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y text-slate-700">
                            @forelse($tickets as $ticket)
                                <tr class="hover:bg-slate-50/50 transition">
                                    <!-- No Tiket -->
                                    <td class="p-4 font-bold text-red-600">
                                        #TCK-{{ $ticket->id }}
                                    </td>
                                    <!-- Pelanggan -->
                                    <td class="p-4">
                                        <div class="font-bold text-slate-800">{{ $ticket->user->name }}</div>
                                        <div class="text-[10px] text-slate-400 font-normal">
                                            {{ $ticket->user->company_name ?? 'Perorangan' }}
                                        </div>
                                    </td>
                                    <!-- No Order -->
                                    <td class="p-4 font-semibold text-[#004B87]">
                                        #ORD-{{ $ticket->order_id }}
                                    </td>
                                    <!-- Subjek -->
                                    <td class="p-4">
                                        <div class="font-semibold text-slate-800">{{ $ticket->subject }}</div>
                                        <div class="text-[10px] text-slate-400 font-normal truncate max-w-[200px]">{{ $ticket->description }}</div>
                                    </td>
                                    <!-- Tanggal -->
                                    <td class="p-4 text-slate-500 font-medium">
                                        {{ $ticket->created_at->format('d M Y, H:i') }}
                                    </td>
                                    <!-- Status -->
                                    <td class="p-4">
                                        @if($ticket->status === 'open')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded bg-red-100 text-red-800 text-[10px] font-bold border border-red-200">
                                                Open Chat
                                            </span>
                                        @elseif($ticket->status === 'in_progress')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded bg-yellow-100 text-yellow-800 text-[10px] font-bold border border-yellow-200">
                                                In Progress
                                            </span>
                                        @elseif($ticket->status === 'resolved')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded bg-green-100 text-green-800 text-[10px] font-bold border border-green-200">
                                                Selesai (Resolved)
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded bg-slate-100 text-slate-800 text-[10px] font-bold border border-slate-200">
                                                Closed
                                            </span>
                                        @endif
                                    </td>
                                    <!-- Aksi -->
                                    <td class="p-4 text-center">
                                        <a href="{{ route('admin.tickets.show', $ticket->id) }}" class="inline-flex items-center justify-center px-3 py-1 bg-slate-900 hover:bg-slate-800 text-white text-[10px] font-bold rounded-lg transition">
                                            Buka Chat & Review
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-12 text-slate-400">Tidak ada tiket komplain aktif saat ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
