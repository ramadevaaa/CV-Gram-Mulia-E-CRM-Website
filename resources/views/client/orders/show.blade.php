@php
    $status = $order->production_status;
    $activeStep = 1;
    if ($status === 'molding') {
        $activeStep = 2;
    } elseif ($status === 'mass_production') {
        $activeStep = 3;
    } elseif ($status === 'quality_control') {
        $activeStep = 4;
    } elseif ($status === 'shipped' || $status === 'completed') {
        $activeStep = 5;
    }
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-slate-800 leading-tight">
                Lacak Pesanan #ORD-{{ $order->id }}
            </h2>
            <a href="{{ route('client.orders') }}" class="inline-flex items-center gap-1 text-xs text-slate-500 hover:text-slate-700 font-bold">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke Daftar Pesanan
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

            <!-- 5-Stage Visual Stepper -->
            <div class="bg-white border rounded-2xl shadow-sm p-8 space-y-8">
                <h3 class="font-bold text-slate-900 text-sm text-center">Status Pengerjaan Komponen Anda</h3>
                
                <div class="relative flex items-center justify-between">
                    <!-- Progress Bar Line -->
                    <div class="absolute left-0 right-0 top-1/2 -translate-y-1/2 h-1 bg-slate-100 -z-10 rounded"></div>
                    <div class="absolute left-0 top-1/2 -translate-y-1/2 h-1 bg-blue-600 -z-10 rounded transition-all duration-500" style="width: {{ (($activeStep - 1) / 4) * 100 }}%"></div>

                    <!-- Step 1 -->
                    <div class="flex flex-col items-center space-y-2 text-center w-1/5">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center text-xs font-bold transition {{ $activeStep >= 1 ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/20' : 'bg-slate-200 text-slate-500' }}">
                            @if($activeStep > 1) <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg> @else 1 @endif
                        </div>
                        <span class="text-[10px] font-bold {{ $activeStep >= 1 ? 'text-blue-600' : 'text-slate-400' }}">Validasi PO</span>
                    </div>

                    <!-- Step 2 -->
                    <div class="flex flex-col items-center space-y-2 text-center w-1/5">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center text-xs font-bold transition {{ $activeStep >= 2 ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/20' : 'bg-slate-200 text-slate-500' }} {{ $activeStep == 2 ? 'ring-4 ring-blue-100 animate-pulse' : '' }}">
                            @if($activeStep > 2) <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg> @else 2 @endif
                        </div>
                        <span class="text-[10px] font-bold {{ $activeStep >= 2 ? 'text-blue-600' : 'text-slate-400' }}">Molding</span>
                    </div>

                    <!-- Step 3 -->
                    <div class="flex flex-col items-center space-y-2 text-center w-1/5">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center text-xs font-bold transition {{ $activeStep >= 3 ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/20' : 'bg-slate-200 text-slate-500' }} {{ $activeStep == 3 ? 'ring-4 ring-blue-100 animate-pulse' : '' }}">
                            @if($activeStep > 3) <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg> @else 3 @endif
                        </div>
                        <span class="text-[10px] font-bold {{ $activeStep >= 3 ? 'text-blue-600' : 'text-slate-400' }}">Produksi</span>
                    </div>

                    <!-- Step 4 -->
                    <div class="flex flex-col items-center space-y-2 text-center w-1/5">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center text-xs font-bold transition {{ $activeStep >= 4 ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/20' : 'bg-slate-200 text-slate-500' }} {{ $activeStep == 4 ? 'ring-4 ring-blue-100 animate-pulse' : '' }}">
                            @if($activeStep > 4) <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg> @else 4 @endif
                        </div>
                        <span class="text-[10px] font-bold {{ $activeStep >= 4 ? 'text-blue-600' : 'text-slate-400' }}">QC Inspeksi</span>
                    </div>

                    <!-- Step 5 -->
                    <div class="flex flex-col items-center space-y-2 text-center w-1/5">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center text-xs font-bold transition {{ $activeStep >= 5 ? 'bg-green-600 text-white shadow-lg shadow-green-500/20' : 'bg-slate-200 text-slate-500' }}">
                            @if($activeStep > 5) <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg> @else 5 @endif
                        </div>
                        <span class="text-[10px] font-bold {{ $activeStep >= 5 ? 'text-green-600' : 'text-slate-400' }}">Selesai / Kirim</span>
                    </div>
                </div>

                <!-- Step Description Details -->
                <div class="bg-slate-50 p-4 rounded-xl text-center text-xs text-slate-600">
                    @if($activeStep == 1)
                        <span class="font-bold text-slate-800">Tahap 1: Validasi Berkas PO & Pembayaran</span>
                        <p class="mt-1">Pabrik sedang menunggu berkas Purchase Order (PO) resmi atau bukti transfer Anda sebelum memulai desain cetakan molding.</p>
                    @elseif($activeStep == 2)
                        <span class="font-bold text-slate-800">Tahap 2: Desain & Pembuatan Cetakan (Molding/Dies)</span>
                        <p class="mt-1">Dokumen transaksi telah divalidasi. Tim engineering pabrik sedang membuat gambar cetakan molding serta pemotongan baja dies utama.</p>
                    @elseif($activeStep == 3)
                        <span class="font-bold text-slate-800">Tahap 3: Produksi Massal (Stamping/CNC Machining)</span>
                        <p class="mt-1">Dies cetakan telah siap di mesin press. Komponen Anda sedang dalam proses pencetakan massal di lantai produksi pabrik.</p>
                    @elseif($activeStep == 4)
                        <span class="font-bold text-slate-800">Tahap 4: Quality Control (QC) & Uji Coba Produk</span>
                        <p class="mt-1">Tahap manufaktur selesai. Seluruh hasil cetakan suku cadang sedang diuji presisinya menggunakan mesin CMM untuk memastikan toleransi geometris terpenuhi.</p>
                    @elseif($activeStep == 5)
                        <span class="font-bold text-green-700">Tahap 5: Komponen Selesai & Dalam Pengiriman</span>
                        <p class="mt-1 text-green-800">Pesanan Anda telah lolos QC dan sedang diserahkan ke kurir pengiriman. @if($order->shipping_tracking_number) Nomor Resi Pengiriman: <strong>{{ $order->shipping_tracking_number }}</strong> @endif</p>
                    @endif
                </div>
            </div>

            <!-- Main Order Info & Actions -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <!-- Actions card (PO/Payment Proof Upload) -->
                <div class="bg-white border rounded-2xl shadow-sm p-6 space-y-4 md:col-span-2">
                    <h3 class="font-bold text-slate-800 text-sm">Pembayaran & Administrasi</h3>
                    
                    @if(Auth::user()->user_type === 'perusahaan' && $order->term_of_payment === 'net30')
                        <!-- B2B: PO Upload -->
                        @if(!$order->po_document_path)
                            <div class="bg-blue-50/50 p-4 rounded-xl border border-blue-100 space-y-3">
                                <h4 class="font-bold text-xs text-blue-900">Wajib: Unggah Purchase Order (PO) Resmi</h4>
                                <p class="text-[10px] text-blue-700">Sebagai akun perusahaan berstatus terverifikasi, Anda dapat melakukan pembayaran mundur dengan mengunggah lembar PO perusahaan Anda.</p>
                                
                                <form action="{{ route('client.orders.upload-po', $order->id) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                                    @csrf
                                    <div>
                                        <label class="block text-[10px] font-semibold text-slate-500 uppercase">Nomor PO Internal Perusahaan</label>
                                        <input type="text" name="po_internal_number" required placeholder="Contoh: PO/2026/06/001" class="mt-1 block w-full rounded-xl border-slate-200 text-xs focus:ring-blue-500 focus:border-blue-500">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-semibold text-slate-500 uppercase">File Lembar PO (PDF/ZIP/IMG)</label>
                                        <input type="file" name="po_document" required class="mt-1 block w-full text-xs text-slate-500 file:mr-4 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-[10px] file:font-semibold file:bg-blue-50 file:text-[#004B87] hover:file:bg-blue-100">
                                    </div>
                                    <button type="submit" class="w-full py-2 bg-blue-600 hover:bg-blue-500 text-white font-bold rounded-xl text-xs transition">
                                        Unggah & Konfirmasi PO
                                    </button>
                                </form>
                            </div>
                        @else
                            @if($order->payment_status === 'paid_off')
                                <div class="bg-green-50 p-4 rounded-xl border border-green-100 space-y-2 text-xs">
                                    <h4 class="font-bold text-green-900">PO Resmi Terverifikasi & Disetujui</h4>
                                    <p class="text-[10px] text-green-700">Nomor PO: <strong>{{ $order->po_internal_number }}</strong>. Transaksi B2B Anda telah dikonfirmasi dan disetujui untuk diproduksi dengan jangka waktu pembayaran (Term of Payment) yang disepakati.</p>
                                    <a href="{{ asset('storage/' . $order->po_document_path) }}" target="_blank" class="inline-flex items-center text-xs font-bold text-[#004B87] hover:underline">
                                        Lihat Dokumen PO
                                    </a>
                                </div>
                            @elseif($order->payment_status === 'down_payment')
                                @if(in_array($order->production_status, ['quality_control', 'shipped', 'completed']))
                                    @if($order->payment_proof_path && Str::contains($order->payment_proof_path, 'pelunasan_'))
                                        <div class="bg-amber-50 p-4 rounded-xl border border-amber-200 space-y-2 text-xs">
                                            <h4 class="font-bold text-amber-900">Bukti Transfer Pelunasan Menunggu Verifikasi</h4>
                                            <p class="text-[10px] text-amber-700">Bukti transfer pelunasan perusahaan Anda sedang diverifikasi oleh admin keuangan pabrik.</p>
                                            <a href="{{ asset('storage/' . $order->payment_proof_path) }}" target="_blank" class="inline-flex items-center text-xs font-bold text-slate-700 hover:underline">
                                                Lihat Bukti Transfer Pelunasan Anda
                                            </a>
                                            <div class="pt-2 border-t text-[10px]">
                                                <a href="{{ asset('storage/' . $order->po_document_path) }}" target="_blank" class="inline-flex items-center font-bold text-[#004B87] hover:underline">
                                                    Lihat Lembar PO Perusahaan
                                                </a>
                                            </div>
                                        </div>
                                    @else
                                        <div class="bg-amber-50/50 p-4 rounded-xl border border-amber-100 space-y-3 text-xs">
                                            <h4 class="font-bold text-amber-955">Wajib: Pelunasan Sisa Pembayaran (50%)</h4>
                                            <p class="text-[10px] text-amber-700 leading-relaxed">
                                                Purchase Order (PO) Anda telah diverifikasi oleh admin. Karena pengerjaan komponen Anda telah mendekati selesai / masuk tahap Quality Control, silakan lakukan pelunasan sisa kontrak sebesar <strong>Rp {{ number_format($order->rfq->grand_total_price * 0.5) }}</strong> (50% dari total kontrak) ke rekening bank pabrik:<br>
                                                <strong>Bank Mandiri: 133-00-1234567-8</strong> a/n <strong>CV Griya Alam Mulia</strong>
                                            </p>
                                            
                                            <form action="{{ route('client.orders.upload-payment', $order->id) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                                                @csrf
                                                <div>
                                                    <label class="block text-[10px] font-semibold text-slate-500 uppercase">Unggah Bukti Transfer Pelunasan (JPG/PNG)</label>
                                                    <input type="file" name="payment_proof" required class="mt-1 block w-full text-xs text-slate-500 file:mr-4 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-[10px] file:font-semibold file:bg-blue-50 file:text-[#004B87] hover:file:bg-blue-100">
                                                </div>
                                                <button type="submit" class="w-full py-2 bg-[#004B87] hover:bg-blue-600 text-white font-bold rounded-xl text-xs transition">
                                                    Kirim Bukti Pelunasan
                                                </button>
                                            </form>
                                            <div class="pt-2 border-t text-[10px] text-slate-500 flex flex-col gap-1">
                                                <a href="{{ asset('storage/' . $order->po_document_path) }}" target="_blank" class="inline-flex items-center font-bold text-[#004B87] hover:underline">
                                                    Lihat Lembar PO Perusahaan
                                                </a>
                                            </div>
                                        </div>
                                    @endif
                                @else
                                    <div class="bg-blue-50 p-4 rounded-xl border border-blue-100 space-y-2 text-xs">
                                        <h4 class="font-bold text-blue-900">PO Resmi & DP Terverifikasi</h4>
                                        <p class="text-[10px] text-blue-700">Nomor PO: <strong>{{ $order->po_internal_number }}</strong>. PO dan Pembayaran DP Anda telah disetujui. Komponen saat ini sedang diproduksi di lantai pabrik.</p>
                                        <a href="{{ asset('storage/' . $order->po_document_path) }}" target="_blank" class="inline-flex items-center text-xs font-bold text-[#004B87] hover:underline">
                                            Lihat Dokumen PO
                                        </a>
                                    </div>
                                @endif
                            @else
                                <div class="bg-amber-50 p-4 rounded-xl border border-amber-200 space-y-2 text-xs">
                                    <h4 class="font-bold text-amber-900">PO Berhasil Diunggah (Menunggu Verifikasi Admin)</h4>
                                    <p class="text-[10px] text-amber-700">Nomor PO: <strong>{{ $order->po_internal_number }}</strong>. Dokumen Purchase Order Anda sedang ditinjau oleh pihak administrasi pabrik untuk validasi sebelum proses cetakan molding dimulai.</p>
                                    <a href="{{ asset('storage/' . $order->po_document_path) }}" target="_blank" class="inline-flex items-center text-xs font-bold text-slate-700 hover:underline">
                                        Lihat Dokumen PO
                                    </a>
                                </div>
                            @endif
                        @endif
                    @else
                        <!-- B2C: Payment Proof Upload -->
                        @if($order->payment_status === 'unpaid' && !$order->payment_proof_path)
                            @if(Auth::user()->user_type === 'perusahaan')
                                <div class="bg-red-50 border border-red-200 p-4 rounded-xl text-red-700 text-[10px] leading-relaxed mb-3">
                                    Pemberitahuan B2B: Akun Perusahaan Anda belum diverifikasi oleh Admin. Anda tidak dapat menggunakan opsi pembayaran Purchase Order (PO / Net 30) untuk pesanan ini dan wajib melakukan pembayaran tunai via Transfer Bank.
                                </div>
                            @endif
                            <div class="bg-amber-50/50 p-4 rounded-xl border border-amber-100 space-y-3 text-xs">
                                <h4 class="font-bold text-amber-900">Instruksi Pembayaran Transfer Bank</h4>
                                <p class="text-[10px] text-amber-700 leading-relaxed">
                                    Silakan lakukan pembayaran Down Payment (DP) minimal 50% atau Pelunasan sebesar <strong>Rp {{ number_format($order->rfq->grand_total_price) }}</strong> ke rekening pabrik:<br>
                                    <strong>Bank Mandiri: 133-00-1234567-8</strong> a/n <strong>CV Griya Alam Mulia</strong>
                                </p>
                                
                                <form action="{{ route('client.orders.upload-payment', $order->id) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                                    @csrf
                                    <div>
                                        <label class="block text-[10px] font-semibold text-slate-500 uppercase">Unggah Bukti Transfer DP (JPG/PNG)</label>
                                        <input type="file" name="payment_proof" required class="mt-1 block w-full text-xs text-slate-500 file:mr-4 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-[10px] file:font-semibold file:bg-blue-50 file:text-[#004B87] hover:file:bg-blue-100">
                                    </div>
                                    <button type="submit" class="w-full py-2 bg-[#004B87] hover:bg-blue-600 text-white font-bold rounded-xl text-xs transition">
                                        Kirim Bukti Pembayaran 
                                    </button>
                                </form>
                            </div>
                        @elseif($order->payment_status === 'unpaid' && $order->payment_proof_path)
                            <!-- DP Uploaded, Waiting Admin Verification -->
                            <div class="bg-amber-50 p-4 rounded-xl border border-amber-200 space-y-2 text-xs">
                                <h4 class="font-bold text-amber-900">Bukti Transfer DP Menunggu Verifikasi</h4>
                                <p class="text-[10px] text-amber-700">Bukti transfer uang muka (DP) Anda sedang diverifikasi oleh admin pabrik sebelum produksi dimulai.</p>
                                <a href="{{ asset('storage/' . $order->payment_proof_path) }}" target="_blank" class="inline-flex items-center text-xs font-bold text-slate-700 hover:underline">
                                    Lihat Bukti Transfer DP Anda
                                </a>
                            </div>
                        @elseif($order->payment_status === 'down_payment')
                            @if(in_array($order->production_status, ['quality_control', 'shipped', 'completed']))
                                @if(Str::contains($order->payment_proof_path, 'pelunasan_'))
                                    <!-- Pelunasan Uploaded, Waiting Admin Verification -->
                                    <div class="bg-amber-50 p-4 rounded-xl border border-amber-200 space-y-2 text-xs">
                                        <h4 class="font-bold text-amber-900">Bukti Transfer Pelunasan Menunggu Verifikasi</h4>
                                        <p class="text-[10px] text-amber-700">Bukti transfer pelunasan Anda sedang diverifikasi oleh admin keuangan pabrik.</p>
                                        <a href="{{ asset('storage/' . $order->payment_proof_path) }}" target="_blank" class="inline-flex items-center text-xs font-bold text-slate-700 hover:underline">
                                            Lihat Bukti Transfer Pelunasan Anda
                                        </a>
                                    </div>
                                @else
                                    <!-- Show Pelunasan Upload Form -->
                                    <div class="bg-amber-50/50 p-4 rounded-xl border border-amber-100 space-y-3 text-xs">
                                        <h4 class="font-bold text-amber-955">Wajib: Pelunasan Sisa Pembayaran (50%)</h4>
                                        <p class="text-[10px] text-amber-700 leading-relaxed">
                                            Uang Muka (DP) minimal Anda telah terverifikasi. Karena pengerjaan komponen Anda telah mendekati selesai / masuk tahap Quality Control, silakan lakukan pelunasan sisa kontrak sebesar <strong>Rp {{ number_format($order->rfq->grand_total_price * 0.5) }}</strong> (50% dari total kontrak) ke rekening bank pabrik:<br>
                                            <strong>Bank Mandiri: 133-00-1234567-8</strong> a/n <strong>CV Griya Alam Mulia</strong>
                                        </p>
                                        
                                        <form action="{{ route('client.orders.upload-payment', $order->id) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                                            @csrf
                                            <div>
                                                <label class="block text-[10px] font-semibold text-slate-500 uppercase">Unggah Bukti Transfer Pelunasan (JPG/PNG)</label>
                                                <input type="file" name="payment_proof" required class="mt-1 block w-full text-xs text-slate-500 file:mr-4 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-[10px] file:font-semibold file:bg-blue-50 file:text-[#004B87] hover:file:bg-blue-100">
                                            </div>
                                            <button type="submit" class="w-full py-2 bg-[#004B87] hover:bg-blue-600 text-white font-bold rounded-xl text-xs transition">
                                                Kirim Bukti Pelunasan
                                            </button>
                                        </form>
                                        <div class="pt-2 border-t text-[10px] text-slate-500">
                                            <a href="{{ asset('storage/' . $order->payment_proof_path) }}" target="_blank" class="inline-flex items-center font-bold text-[#004B87] hover:underline">
                                                Lihat Bukti Pembayaran Sebelumnya (DP)
                                            </a>
                                        </div>
                                    </div>
                                @endif
                            @else
                                <div class="bg-blue-50 p-4 rounded-xl border border-blue-100 space-y-1 text-xs">
                                    <h4 class="font-bold text-blue-900">Uang Muka (DP) Terverifikasi</h4>
                                    <p class="text-[10px] text-blue-700">Bukti transfer DP Anda telah diterima & disetujui. Komponen saat ini sedang dikerjakan di lantai produksi pabrik.</p>
                                    <a href="{{ asset('storage/' . $order->payment_proof_path) }}" target="_blank" class="inline-flex items-center text-xs font-bold text-[#004B87] hover:underline">
                                        Lihat Bukti Transfer DP
                                    </a>
                                </div>
                            @endif
                        @else
                            <div class="bg-green-50 p-4 rounded-xl border border-green-100 space-y-1 text-xs text-green-900">
                                <h4 class="font-bold">Pembayaran Terverifikasi (Lunas)</h4>
                                <p class="text-[10px] text-green-700">Pesanan telah lunas. Selamat memantau proses produksi.</p>
                                @if($order->payment_proof_path)
                                    <a href="{{ asset('storage/' . $order->payment_proof_path) }}" target="_blank" class="inline-flex items-center text-xs font-bold text-green-800 hover:underline mt-1">
                                        Lihat Bukti Transfer Pelunasan
                                    </a>
                                @endif
                            </div>
                        @endif
                    @endif

                    <!-- Component list details -->
                    <div class="border-t pt-4">
                        <h4 class="font-bold text-slate-800 text-xs mb-3">Daftar Komponen Pesanan</h4>
                        <div class="space-y-3">
                            @foreach($order->rfq->items as $item)
                                <div class="bg-slate-50 p-3 rounded-xl flex items-center justify-between text-xs">
                                    <div>
                                        <div class="font-semibold text-slate-800">{{ $item->component_name }}</div>
                                        <div class="text-[10px] text-slate-400 mt-0.5">{{ $item->manufacturing_process }} | {{ $item->material_type }}</div>
                                    </div>
                                    <div class="text-right">
                                        <div class="font-bold text-slate-700">{{ $item->quantity }} pcs</div>
                                        <div class="text-[10px] text-slate-400 mt-0.5">Rp {{ number_format($item->price_per_pcs) }} /pcs</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Sidebar Summary & CRM Complaint portal -->
                <div class="space-y-6">
                    <!-- Total price card -->
                    <div class="bg-slate-900 text-white rounded-2xl p-6 shadow-sm space-y-4">
                        <h3 class="font-heading font-extrabold text-xs text-slate-400 uppercase">Rangkuman Nilai Kontrak</h3>
                        <div class="space-y-2 text-xs">
                            <div class="flex justify-between text-slate-300">
                                <span>Setup Fee:</span>
                                <span>Rp {{ number_format($order->rfq->setup_molding_fee) }}</span>
                            </div>
                            <div class="flex justify-between text-slate-300">
                                <span>Komponen:</span>
                                <span>Rp {{ number_format($order->rfq->total_components_price) }}</span>
                            </div>
                            <div class="flex justify-between text-slate-300">
                                <span>Shipping:</span>
                                <span>Rp {{ number_format($order->rfq->shipping_fee) }}</span>
                            </div>
                            <div class="border-t border-slate-700 pt-2 flex justify-between font-bold text-sm text-white">
                                <span>Total:</span>
                                <span class="text-[#38bdf8]">Rp {{ number_format($order->rfq->grand_total_price) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- E-CRM Ticket portal card -->
                    @if(in_array($order->production_status, ['shipped', 'completed']))
                        <div class="bg-red-50 border border-red-200 rounded-2xl p-6 shadow-sm space-y-3">
                            <h4 class="font-bold text-red-900 text-xs flex items-center gap-1">
                                E-CRM Layanan Purnajual
                            </h4>
                            <p class="text-[10px] text-red-700 leading-relaxed">
                                Apakah komponen yang Anda terima mengalami cacat geometri, tidak presisi, atau retak? Silakan ajukan komplain terikat nomor pesanan ini untuk mendapatkan layanan garansi pengerjaan ulang.
                            </p>
                            <a href="{{ route('client.tickets.create', ['order_id' => $order->id]) }}" class="block w-full text-center py-2 bg-red-600 hover:bg-red-500 text-white font-bold rounded-xl text-[10px] transition uppercase tracking-wider">
                                Ajukan Komplain Cacat
                            </a>
                        </div>
                    @else
                        <!-- Pending arrival info card -->
                        <div class="bg-slate-50 border border-slate-200 rounded-2xl p-6 shadow-sm space-y-2">
                            <h4 class="font-bold text-slate-700 text-xs flex items-center gap-1">
                                Garansi Purnajual
                            </h4>
                            <p class="text-[10px] text-slate-500 leading-relaxed">
                                Formulir garansi dan klaim pengerjaan ulang akan diaktifkan secara otomatis setelah komponen Anda selesai diproduksi dan diserahkan ke kurir pengiriman.
                            </p>
                        </div>
                    @endif
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
