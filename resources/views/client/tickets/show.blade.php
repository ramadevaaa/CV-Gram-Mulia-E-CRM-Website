<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-slate-800 leading-tight">
                Tiket Keluhan #TCK-{{ $ticket->id }}
            </h2>
            <a href="{{ route('client.tickets') }}" class="text-xs text-slate-500 hover:text-slate-700 font-bold inline-flex items-center gap-1">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke Daftar Komplain
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Ticket details header -->
            <div class="bg-white border rounded-2xl p-6 shadow-sm flex flex-col md:flex-row justify-between items-start gap-4">
                <div class="space-y-1">
                    <span class="text-[10px] font-semibold text-slate-400 uppercase">Subjek Komplain</span>
                    <h3 class="font-bold text-slate-800 text-base">{{ $ticket->subject }}</h3>
                    <div class="text-xs text-slate-500">
                        Referensi Pesanan: <a href="{{ route('client.orders.show', $ticket->order_id) }}" class="font-bold text-[#004B87] hover:underline">#ORD-{{ $ticket->order_id }}</a> | 
                        Dilaporkan: <span class="font-semibold">{{ $ticket->created_at->format('d M Y, H:i') }}</span>
                    </div>
                </div>
                <div class="text-left md:text-right">
                    <span class="text-[10px] font-semibold text-slate-400 uppercase block">Status Tiket</span>
                    <div class="mt-1">
                        @if($ticket->status === 'open')
                            <span class="px-2.5 py-1 rounded bg-red-100 text-red-800 text-[10px] font-bold uppercase border border-red-200">
                                Open Chat
                            </span>
                        @elseif($ticket->status === 'in_progress')
                            <span class="px-2.5 py-1 rounded bg-yellow-100 text-yellow-800 text-[10px] font-bold uppercase border border-yellow-200">
                                Ditinjau Admin
                            </span>
                        @elseif($ticket->status === 'resolved')
                            <span class="px-2.5 py-1 rounded bg-green-100 text-green-800 text-[10px] font-bold uppercase border border-green-200">
                                Selesai
                            </span>
                        @else
                            <span class="px-2.5 py-1 rounded bg-slate-100 text-slate-800 text-[10px] font-bold uppercase border border-slate-200">
                                Closed
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Two Column Grid for Chat and Proof Attachment -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
                
                <!-- Chat Window (col-span-2) -->
                <div class="md:col-span-2 bg-white border rounded-2xl shadow-sm overflow-hidden flex flex-col h-[500px]">
                    <div class="p-4 border-b bg-slate-50">
                        <h4 class="font-bold text-slate-800 text-xs">Obrolan Langsung Dengan Admin QC</h4>
                    </div>

                    <!-- Conversation History -->
                    <div class="p-6 flex-1 overflow-y-auto space-y-4 bg-slate-50/50">
                        @foreach($ticket->messages as $msg)
                            @if($msg->sender_id === Auth::id())
                                <!-- Client Message (Right aligned, Blue) -->
                                <div class="flex justify-end">
                                    <div class="max-w-[75%] space-y-1">
                                        <div class="bg-[#004B87] text-white p-3.5 rounded-2xl rounded-tr-none text-xs leading-relaxed shadow-sm whitespace-pre-line">
                                            {{ $msg->message }}
                                        </div>
                                        <div class="text-[9px] text-slate-400 text-right">Anda • {{ $msg->created_at->format('H:i') }}</div>
                                    </div>
                                </div>
                            @else
                                <!-- Admin Response Message (Left aligned, Charcoal/Gray) -->
                                <div class="flex justify-start">
                                    <div class="max-w-[75%] space-y-1">
                                        <div class="bg-slate-800 text-white p-3.5 rounded-2xl rounded-tl-none text-xs leading-relaxed shadow-sm whitespace-pre-line">
                                            {{ $msg->message }}
                                        </div>
                                        <div class="text-[9px] text-slate-400">Admin Pabrik ({{ $msg->sender->name }}) • {{ $msg->created_at->format('H:i') }}</div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>

                    <!-- Message Input Form -->
                    <div class="p-4 border-t bg-white">
                        <form action="{{ route('client.tickets.message', $ticket->id) }}" method="POST" class="flex items-center gap-3">
                            @csrf
                            <input type="text" name="message" required placeholder="Ketik balasan Anda ke admin QC..." class="flex-1 rounded-xl border-slate-200 text-xs focus:ring-red-500 focus:border-red-500" {{ $ticket->status === 'closed' ? 'disabled' : '' }}>
                            <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-500 text-white text-xs font-bold rounded-xl transition shadow" {{ $ticket->status === 'closed' ? 'disabled' : '' }}>
                                Kirim
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Proof Attachment (col-span-1) -->
                <div class="bg-white border rounded-2xl shadow-sm p-6 space-y-4">
                    <h4 class="font-bold text-slate-800 text-xs uppercase border-b pb-2">Bukti Cacat Barang</h4>
                    @if($ticket->attachment_proof_path)
                        <div class="rounded-xl overflow-hidden border">
                            <img src="{{ asset('storage/' . $ticket->attachment_proof_path) }}" alt="Bukti cacat produk" class="w-full h-auto object-cover">
                        </div>
                        <a href="{{ asset('storage/' . $ticket->attachment_proof_path) }}" target="_blank" class="block text-center text-xs font-bold text-[#004B87] hover:underline">
                            Perbesar Gambar
                        </a>
                    @else
                        <div class="text-center py-6 text-slate-400 text-xs">
                            Tidak ada foto bukti cacat barang terlampir.
                        </div>
                    @endif
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
