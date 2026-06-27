<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-slate-800 leading-tight">
                Kelola Tiket #TCK-{{ $ticket->id }}
            </h2>
            <a href="{{ route('admin.tickets') }}" class="text-xs text-slate-500 hover:text-slate-700 font-bold">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke Daftar Komplain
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

            <!-- Ticket details header -->
            <div class="bg-white border rounded-2xl p-6 shadow-sm flex flex-col md:flex-row justify-between items-start gap-4">
                <div class="space-y-1">
                    <span class="text-[10px] font-semibold text-slate-400 uppercase">Pelanggan: {{ $ticket->user->name }}</span>
                    <h3 class="font-bold text-slate-800 text-base">{{ $ticket->subject }}</h3>
                    <div class="text-xs text-slate-500">
                        Order Terkait: <a href="{{ route('admin.orders.show', $ticket->order_id) }}" class="font-bold text-[#004B87] hover:underline">#ORD-{{ $ticket->order_id }}</a> | 
                        Tipe Pelanggan: <span class="capitalize font-semibold">{{ $ticket->user->user_type }}</span>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    @if($ticket->status !== 'resolved' && $ticket->status !== 'closed')
                        <form action="{{ route('admin.tickets.resolve', $ticket->id) }}" method="POST" class="inline-block">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-3 py-1.5 bg-green-700 hover:bg-green-600 text-white text-[10px] font-bold rounded-lg transition uppercase">
                                Tandai Selesai (Resolve)
                            </button>
                        </form>
                    @endif
                    <div class="text-right">
                        @if($ticket->status === 'open')
                            <span class="px-2 py-1 rounded bg-red-100 text-red-800 text-[10px] font-bold uppercase border border-red-200">
                                Open Chat
                            </span>
                        @elseif($ticket->status === 'in_progress')
                            <span class="px-2 py-1 rounded bg-yellow-100 text-yellow-800 text-[10px] font-bold uppercase border border-yellow-200">
                                In Progress
                            </span>
                        @elseif($ticket->status === 'resolved')
                            <span class="px-2 py-1 rounded bg-green-100 text-green-800 text-[10px] font-bold uppercase border border-green-200">
                                Resolved
                            </span>
                        @else
                            <span class="px-2 py-1 rounded bg-slate-100 text-slate-800 text-[10px] font-bold uppercase border border-slate-200">
                                Closed
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Chat Grid Layout -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
                
                <!-- Chat Dialogue -->
                <div class="md:col-span-2 bg-white border rounded-2xl shadow-sm overflow-hidden flex flex-col h-[500px]">
                    <div class="p-4 border-b bg-slate-50">
                        <h4 class="font-bold text-slate-800 text-xs">Pesan Komplain & Negosiasi</h4>
                    </div>

                    <!-- Messages -->
                    <div class="p-6 flex-1 overflow-y-auto space-y-4 bg-slate-50/50">
                        @foreach($ticket->messages as $msg)
                            @if($msg->sender_id !== $ticket->user_id)
                                <!-- Admin Response (Right aligned, Charcoal) -->
                                <div class="flex justify-end">
                                    <div class="max-w-[75%] space-y-1">
                                        <div class="bg-slate-800 text-white p-3.5 rounded-2xl rounded-tr-none text-xs leading-relaxed shadow-sm whitespace-pre-line">
                                            {{ $msg->message }}
                                        </div>
                                        <div class="text-[9px] text-slate-400 text-right">Anda • {{ $msg->created_at->format('H:i') }}</div>
                                    </div>
                                </div>
                            @else
                                <!-- Customer Message (Left aligned, Blue) -->
                                <div class="flex justify-start">
                                    <div class="max-w-[75%] space-y-1">
                                        <div class="bg-[#004B87] text-white p-3.5 rounded-2xl rounded-tl-none text-xs leading-relaxed shadow-sm whitespace-pre-line">
                                            {{ $msg->message }}
                                        </div>
                                        <div class="text-[9px] text-slate-400">Pelanggan ({{ $ticket->user->name }}) • {{ $msg->created_at->format('H:i') }}</div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>

                    <!-- Input Reply Box -->
                    <div class="p-4 border-t bg-white">
                        <form action="{{ route('admin.tickets.message', $ticket->id) }}" method="POST" class="flex items-center gap-3">
                            @csrf
                            <input type="text" name="message" required placeholder="Balas keluhan pelanggan..." class="flex-1 rounded-xl border-slate-200 text-xs focus:ring-blue-500 focus:border-blue-500" {{ $ticket->status === 'resolved' ? 'disabled' : '' }}>
                            <button type="submit" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-xl transition shadow" {{ $ticket->status === 'resolved' ? 'disabled' : '' }}>
                                Kirim Balasan
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Proof Attachment -->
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
