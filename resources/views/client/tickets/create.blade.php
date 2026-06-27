<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-slate-800 leading-tight">
                {{ __('Laporkan Keluhan Baru (E-CRM)') }}
            </h2>
            <a href="{{ route('client.tickets') }}" class="text-xs text-slate-500 hover:text-slate-700 font-bold inline-flex items-center gap-1">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke Daftar Komplain
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Instruction Alert -->
            <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-r-xl shadow-sm text-xs text-red-800 space-y-1">
                <span class="font-bold block text-sm">Ketentuan Garansi Manufaktur:</span>
                <p>CV Griya Alam Mulia menjamin setiap produk presisi yang dicetak sesuai dengan toleransi yang telah disetujui pada Surat Penawaran resmi. Silakan sertakan foto cacat barang untuk mempermudah investigasi tim QC kami.</p>
            </div>

            <!-- Complaint Form Card -->
            <div class="bg-white border rounded-2xl shadow-sm p-6">
                <form action="{{ route('client.tickets.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    
                    <!-- Select Order -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase">Pilih Transaksi / Nomor Pesanan</label>
                        <select name="order_id" required class="mt-1 block w-full rounded-xl border-slate-200 text-sm focus:ring-red-500 focus:border-red-500">
                            <option value="">-- Pilih Nomor Order --</option>
                            @foreach($orders as $order)
                                <option value="{{ $order->id }}" {{ $orderId == $order->id ? 'selected' : '' }}>
                                    #ORD-{{ $order->id }} (PO: {{ $order->po_internal_number ?? 'B2C Transfer' }} - Total: Rp {{ number_format($order->rfq->grand_total_price) }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Subject -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase">Subjek Keluhan / Masalah</label>
                        <input type="text" name="subject" required placeholder="Contoh: Ukuran diameter lubang menyusut / Retak mold" class="mt-1 block w-full rounded-xl border-slate-200 text-sm focus:ring-red-500 focus:border-red-500">
                    </div>

                    <!-- Description -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase">Deskripsi Detail Masalah Geometris</label>
                        <textarea name="description" rows="4" required placeholder="Jelaskan secara rinci bagian komponen yang tidak presisi, ketidaksesuaian ukuran (dalam mm), atau cacat permukaan lainnya." class="mt-1 block w-full rounded-xl border-slate-200 text-sm focus:ring-red-500 focus:border-red-500"></textarea>
                    </div>

                    <!-- Attachment Proof -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase">Unggah Bukti Foto Cacat (JPG/PNG)</label>
                        <input type="file" name="attachment_proof" class="mt-1 block w-full text-xs text-slate-500 file:mr-4 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-[10px] file:font-semibold file:bg-red-50 file:text-red-700 hover:file:bg-red-100">
                        <p class="text-[9px] text-slate-400 mt-1">Ukuran berkas maksimal 5MB. Format gambar yang diizinkan: JPEG, JPG, PNG.</p>
                    </div>

                    <button type="submit" class="w-full py-2.5 bg-red-600 hover:bg-red-500 text-white font-bold rounded-xl text-xs uppercase tracking-wider transition">
                        Kirim Tiket & Buka Chat
                    </button>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>
