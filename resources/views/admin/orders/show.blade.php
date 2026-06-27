@php
    $statusRanks = [
        'validated' => 1,
        'molding' => 2,
        'mass_production' => 3,
        'quality_control' => 4,
        'shipped' => 5,
        'completed' => 6,
    ];
    $currentRank = $statusRanks[$order->production_status] ?? 1;

    // Cek apakah dokumen PO atau bukti transfer belum diunggah klien
    $isDocMissing = false;
    if ($order->term_of_payment === 'net30') {
        $isDocMissing = empty($order->po_document_path);
    } else {
        $isDocMissing = empty($order->payment_proof_path);
    }

    // Cek apakah pembayaran awal belum dikonfirmasi oleh admin (berlaku untuk tunai maupun PO/perusahaan)
    $isPaymentPending = ($order->payment_status === 'unpaid');

    // Mengunci tahap 2 (molding) s/d 4 (QC) jika dokumen/DP belum masuk
    $isLockedInitial = $isDocMissing || $isPaymentPending;

    // Mengunci tahap 4 (QC) s/d 6 (completed) jika belum lunas (paid_off)
    $isLockedQC = $isLockedInitial || ($order->payment_status !== 'paid_off');

    // Tampilkan dropdown pembayaran jika belum lunas, sembunyikan jika sudah lunas
    $showPaymentDropdown = ($order->payment_status !== 'paid_off');
@endphp
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-slate-800 leading-tight">
                Kelola Pesanan #ORD-{{ $order->id }}
            </h2>
            <a href="{{ route('admin.orders') }}" class="text-xs text-slate-500 hover:text-slate-700 font-bold inline-flex items-center gap-1">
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

            @if(session('error'))
                <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-r-xl shadow-sm">
                    <p class="text-sm text-red-700 font-medium">{{ session('error') }}</p>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                <!-- Main update status panel -->
                <div class="bg-white border rounded-2xl shadow-sm p-6 space-y-4 md:col-span-2">
                    <h3 class="font-bold text-slate-800 text-sm">Status & Dokumen Administrasi</h3>

                    <!-- Administrative files uploaded -->
                    <div class="grid grid-cols-1 gap-4">
                        @if($order->term_of_payment === 'net30')
                            <!-- PO Document block -->
                            <div class="bg-slate-50 p-4 rounded-xl border space-y-1">
                                <span class="text-[10px] font-semibold text-slate-400 uppercase">Dokumen PO Resmi (B2B Perusahaan)</span>
                                @if($order->po_document_path)
                                    <div class="text-xs font-bold text-slate-700">Nomor PO: {{ $order->po_internal_number }}</div>
                                    <a href="{{ asset('storage/' . $order->po_document_path) }}" target="_blank" class="inline-flex items-center text-xs font-bold text-[#004B87] hover:underline mt-1">
                                        Unduh PO Document
                                    </a>
                                @else
                                    <div class="text-xs text-red-500 font-semibold mt-1">Belum Diunggah Klien</div>
                                @endif
                            </div>

                            @if($order->payment_proof_path)
                                <!-- Payment Proof block (B2B Pelunasan) -->
                                <div class="bg-slate-50 p-4 rounded-xl border space-y-1">
                                    <span class="text-[10px] font-semibold text-slate-400 uppercase">Bukti Pelunasan Transfer Bank (B2B Perusahaan)</span>
                                    <div class="text-xs text-green-600 font-semibold">Bukti Transfer Terlampir</div>
                                    <a href="{{ asset('storage/' . $order->payment_proof_path) }}" target="_blank" class="inline-flex items-center text-xs font-bold text-[#004B87] hover:underline mt-1">
                                        Unduh Bukti Pelunasan
                                    </a>
                                </div>
                            @endif
                        @else
                            <!-- Payment Proof block -->
                            <div class="bg-slate-50 p-4 rounded-xl border space-y-1">
                                <span class="text-[10px] font-semibold text-slate-400 uppercase">Bukti Transfer Manual (B2C / Cash)</span>
                                @if($order->payment_proof_path)
                                    <div class="text-xs text-green-600 font-semibold">Bukti Transfer Terlampir</div>
                                    <a href="{{ asset('storage/' . $order->payment_proof_path) }}" target="_blank" class="inline-flex items-center text-xs font-bold text-[#004B87] hover:underline mt-1">
                                        Unduh Bukti Pembayaran
                                    </a>
                                @else
                                    <div class="text-xs text-slate-400 font-semibold mt-1">Belum Diunggah Klien</div>
                                @endif
                            </div>
                        @endif
                    </div>

                    <!-- Update Status Form -->
                    <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST" class="space-y-4 pt-4 border-t">
                        @csrf
                        @method('PATCH')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Payment Status -->
                            @if($showPaymentDropdown)
                                <div>
                                    <label class="block text-xs font-semibold text-slate-500 uppercase">Verifikasi Status Pembayaran</label>
                                    <select name="payment_status" class="mt-1 block w-full rounded-xl border-slate-200 text-sm focus:ring-blue-500 focus:border-blue-500">
                                        <option value="unpaid" {{ $order->payment_status === 'unpaid' ? 'selected' : '' }}>Belum Bayar (Unpaid)</option>
                                        <option value="down_payment" {{ $order->payment_status === 'down_payment' ? 'selected' : '' }}>Uang Muka (Down Payment)</option>
                                        <option value="paid_off" {{ $order->payment_status === 'paid_off' ? 'selected' : '' }}>Lunas / PO Disetujui (Paid)</option>
                                    </select>
                                </div>
                            @else
                                <div>
                                    <label class="block text-xs font-semibold text-slate-500 uppercase">Status Pembayaran</label>
                                    <input type="hidden" name="payment_status" value="{{ $order->payment_status }}">
                                    <div class="mt-1.5">
                                        @if($order->payment_status === 'down_payment')
                                            <span class="px-2.5 py-1 text-xs font-bold bg-blue-100 border border-blue-200 text-blue-800 rounded-lg">Uang Muka (Down Payment)</span>
                                        @elseif($order->payment_status === 'paid_off')
                                            <span class="px-2.5 py-1 text-xs font-bold bg-green-100 border border-green-200 text-green-800 rounded-lg">Lunas / PO Disetujui (Paid)</span>
                                        @else
                                            <span class="px-2.5 py-1 text-xs font-bold bg-slate-100 border border-slate-200 text-slate-800 rounded-lg">Belum Bayar (Unpaid)</span>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            <!-- Production Status -->
                            <div>
                                <label class="block text-xs font-semibold text-slate-500 uppercase">Langkah Produksi (5-Stage Stepper)</label>
                                <select name="production_status" id="production_status" class="mt-1 block w-full rounded-xl border-slate-200 text-sm focus:ring-blue-500 focus:border-blue-500">
                                    <option value="validated" {{ $order->production_status === 'validated' ? 'selected' : '' }} {{ $currentRank > 1 ? 'disabled class=text-slate-400 bg-slate-50' : '' }}>
                                        1. Validasi PO & Transaksi (validated) @if($currentRank > 1) (Selesai) @endif
                                    </option>
                                    <option value="molding" {{ $order->production_status === 'molding' ? 'selected' : '' }} {{ $currentRank > 2 || $isLockedInitial ? 'disabled class=text-slate-400 bg-slate-50' : '' }}>
                                        2. Pembuatan Molding (molding) @if($currentRank > 2) (Selesai) @endif @if($isDocMissing) (Butuh Dokumen) @endif @if(!$isDocMissing && $isPaymentPending) (Butuh Konfirmasi Pembayaran) @endif
                                    </option>
                                    <option value="mass_production" {{ $order->production_status === 'mass_production' ? 'selected' : '' }} {{ $currentRank > 3 || $isLockedInitial ? 'disabled class=text-slate-400 bg-slate-50' : '' }}>
                                        3. Produksi Massal (mass_production) @if($currentRank > 3) (Selesai) @endif @if($isDocMissing) (Butuh Dokumen) @endif @if(!$isDocMissing && $isPaymentPending) (Butuh Konfirmasi Pembayaran) @endif
                                    </option>
                                    <option value="quality_control" {{ $order->production_status === 'quality_control' ? 'selected' : '' }} {{ $currentRank > 4 || $isLockedQC ? 'disabled class=text-slate-400 bg-slate-50' : '' }}>
                                        4. Quality Control Inspeksi (quality_control) @if($currentRank > 4) (Selesai) @endif @if($isDocMissing) (Butuh Dokumen) @endif @if(!$isDocMissing && $isPaymentPending) (Butuh Konfirmasi Pembayaran) @endif @if($order->payment_status !== 'paid_off' && !$isLockedInitial) (Belum Lunas) @endif
                                    </option>
                                    <option value="shipped" {{ $order->production_status === 'shipped' ? 'selected' : '' }} {{ $currentRank > 5 || $isLockedQC ? 'disabled class=text-slate-400 bg-slate-50' : '' }}>
                                        5. Barang Dikirim (shipped) @if($currentRank > 5) (Selesai) @endif @if($isDocMissing) (Butuh Dokumen) @endif @if(!$isDocMissing && $isPaymentPending) (Butuh Konfirmasi Pembayaran) @endif @if($order->payment_status !== 'paid_off' && !$isLockedInitial) (Belum Lunas) @endif
                                    </option>
                                    <option value="completed" {{ $order->production_status === 'completed' ? 'selected' : '' }} {{ $isLockedQC ? 'disabled class=text-slate-400 bg-slate-50' : '' }}>
                                        6. Pesanan Selesai (completed) @if($isDocMissing) (Butuh Dokumen) @endif @if(!$isDocMissing && $isPaymentPending) (Butuh Konfirmasi Pembayaran) @endif @if($order->payment_status !== 'paid_off' && !$isLockedInitial) (Belum Lunas) @endif
                                    </option>
                                </select>
                                @if($isDocMissing)
                                    <div class="text-[10px] text-red-600 font-bold mt-1.5 flex items-center gap-1">
                                        <svg class="h-3.5 w-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                        Klien belum mengunggah dokumen wajib (PO/Bukti Transfer). Tahap pengerjaan terkunci di Validasi PO.
                                    </div>
                                @elseif($isPaymentPending)
                                    <div class="text-[10px] text-red-600 font-bold mt-1.5 flex items-center gap-1">
                                        <svg class="h-3.5 w-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                        Verifikasi Pembayaran awal (DP/Persetujuan PO) tertunda. Konfirmasikan pembayaran terlebih dahulu untuk memajukan langkah pengerjaan.
                                    </div>
                                @elseif($order->payment_status !== 'paid_off')
                                    <div class="text-[10px] text-red-600 font-bold mt-1.5 flex items-center gap-1">
                                        <svg class="h-3.5 w-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                        Sisa pembayaran (Pelunasan 50% kedua) belum dikonfirmasi lunas oleh Admin Keuangan. Barang tidak dapat dikirim (Shipped) atau diselesaikan (Completed).
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Shipping Tracking ID -->
                        <div id="shipping-tracking-wrapper" class="transition-all duration-300">
                            <label class="block text-xs font-semibold text-slate-500 uppercase">Nomor Resi / Surat Jalan Pengiriman</label>
                            <input type="text" name="shipping_tracking_number" id="shipping_tracking_number" value="{{ $order->shipping_tracking_number }}" placeholder="Contoh: JNE-KRG-882910" class="mt-1 block w-full rounded-xl border-slate-200 text-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <button type="submit" class="w-full py-2.5 bg-blue-600 hover:bg-blue-500 text-white font-bold rounded-xl text-xs uppercase tracking-wider transition">
                            Perbarui Status Pesanan
                        </button>
                    </form>

                    <!-- Component specs view -->
                    <div class="border-t pt-4">
                        <h4 class="font-bold text-slate-800 text-xs mb-3">Item Komponen Fabrikasi</h4>
                        <div class="space-y-3">
                            @foreach($order->rfq->items as $item)
                                <div class="bg-slate-50 p-3 rounded-xl flex items-center justify-between text-xs border">
                                    <div>
                                        <div class="font-semibold text-slate-800">{{ $item->component_name }}</div>
                                        <div class="text-[10px] text-slate-400 mt-0.5">{{ $item->manufacturing_process }} | {{ $item->material_type }}</div>
                                    </div>
                                    <div class="text-right">
                                        <div class="font-bold text-slate-700">{{ $item->quantity }} pcs</div>
                                        <div class="text-[10px] text-[#004B87] mt-0.5">Final: Rp {{ number_format($item->price_per_pcs) }} /pcs</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Sidebar info card -->
                <div class="space-y-6">
                    <div class="bg-slate-900 text-white rounded-2xl p-6 shadow-sm space-y-4">
                        <h3 class="font-heading font-extrabold text-xs text-slate-400 uppercase">Informasi Pembeli</h3>
                        <div class="text-xs space-y-2">
                            <div>Nama: <strong>{{ $order->user->name }}</strong></div>
                            @if($order->user->company_name)
                                <div>Perusahaan: <strong>{{ $order->user->company_name }}</strong></div>
                                <div>NPWP: <strong>{{ $order->user->company_npwp }}</strong></div>
                            @endif
                            <div>HP: <strong>{{ $order->user->phone_number }}</strong></div>
                            <div class="border-t border-slate-800 pt-2 text-slate-400">
                                Alamat: <p class="text-[10px] text-white mt-1 leading-relaxed">{{ $order->user->address }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Contract value breakdown -->
                    <div class="bg-white border rounded-2xl p-6 shadow-sm space-y-4">
                        <h3 class="font-bold text-slate-800 text-xs uppercase border-b pb-2">Nilai Transaksi</h3>
                        <div class="space-y-2 text-xs text-slate-600">
                            <div class="flex justify-between">
                                <span>Setup Fee:</span>
                                <span>Rp {{ number_format($order->rfq->setup_molding_fee) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Komponen:</span>
                                <span>Rp {{ number_format($order->rfq->total_components_price) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Pengiriman:</span>
                                <span>Rp {{ number_format($order->rfq->shipping_fee) }}</span>
                            </div>
                            <div class="border-t pt-2 flex justify-between font-bold text-slate-900">
                                <span>Grand Total:</span>
                                <span>Rp {{ number_format($order->rfq->grand_total_price) }}</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const paymentSelect = document.querySelector('select[name="payment_status"]');
            const productionSelect = document.getElementById('production_status');
            const trackingWrapper = document.getElementById('shipping-tracking-wrapper');
            const trackingInput = document.getElementById('shipping_tracking_number');

            const isDocMissing = @json($isDocMissing);
            const currentRank = @json($currentRank);

            function updateProductionStatusOptions() {
                if (!productionSelect) return;

                // Baca status pembayaran terpilih (jika ada dropdown, jika tidak pakai nilai hidden)
                let paymentVal = '{{ $order->payment_status }}';
                if (paymentSelect) {
                    paymentVal = paymentSelect.value;
                }

                const paymentPending = (paymentVal === 'unpaid');
                const paymentPendingPelunasan = (paymentVal !== 'paid_off');

                const lockedInitial = isDocMissing || paymentPending;
                const lockedShipped = lockedInitial || paymentPendingPelunasan;

                // Loop opsi dropdown produksi untuk mengaktifkan/menonaktifkan secara dinamis
                for (let option of productionSelect.options) {
                    const optVal = option.value;
                    let shouldDisable = false;

                    if (optVal === 'validated') {
                        shouldDisable = (currentRank > 1);
                    } else if (optVal === 'molding') {
                        shouldDisable = (currentRank > 2 || lockedInitial);
                    } else if (optVal === 'mass_production') {
                        shouldDisable = (currentRank > 3 || lockedInitial);
                    } else if (optVal === 'quality_control') {
                        shouldDisable = (currentRank > 4 || lockedInitial);
                    } else if (optVal === 'shipped') {
                        shouldDisable = (currentRank > 5 || lockedShipped);
                    } else if (optVal === 'completed') {
                        shouldDisable = (lockedShipped);
                    }

                    if (shouldDisable) {
                        option.setAttribute('disabled', 'disabled');
                        option.classList.add('text-slate-400', 'bg-slate-50');
                    } else {
                        option.removeAttribute('disabled');
                        option.classList.remove('text-slate-400', 'bg-slate-50');
                    }
                }

                toggleTrackingField();
            }

            function toggleTrackingField() {
                if (!productionSelect || !trackingWrapper || !trackingInput) return;
                const val = productionSelect.value;
                if (val === 'shipped' || val === 'completed') {
                    trackingWrapper.style.display = 'block';
                    trackingInput.setAttribute('required', 'required');
                } else {
                    trackingWrapper.style.display = 'none';
                    trackingInput.removeAttribute('required');
                }
            }

            if (productionSelect) {
                productionSelect.addEventListener('change', toggleTrackingField);
            }

            if (paymentSelect) {
                paymentSelect.addEventListener('change', updateProductionStatusOptions);
            }

            // Jalankan inisialisasi awal
            updateProductionStatusOptions();
        });
    </script>
</x-app-layout>
