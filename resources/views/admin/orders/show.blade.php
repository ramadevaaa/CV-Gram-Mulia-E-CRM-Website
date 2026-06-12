<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-slate-800 leading-tight">
                Kelola Pesanan #ORD-{{ $order->id }}
            </h2>
            <a href="{{ route('admin.orders') }}" class="text-xs text-slate-500 hover:text-slate-700 font-bold">
                ← Kembali ke Daftar Pesanan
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

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                <!-- Main update status panel -->
                <div class="bg-white border rounded-2xl shadow-sm p-6 space-y-4 md:col-span-2">
                    <h3 class="font-bold text-slate-800 text-sm">Status & Dokumen Administrasi</h3>

                    <!-- Administrative files uploaded -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- PO Document block -->
                        <div class="bg-slate-50 p-4 rounded-xl border space-y-1">
                            <span class="text-[10px] font-semibold text-slate-400 uppercase">Dokumen PO Resmi (B2B)</span>
                            @if($order->po_document_path)
                                <div class="text-xs font-bold text-slate-700">Nomor PO: {{ $order->po_internal_number }}</div>
                                <a href="{{ asset('storage/' . $order->po_document_path) }}" target="_blank" class="inline-flex items-center text-xs font-bold text-[#004B87] hover:underline mt-1">
                                    📎 Unduh PO Document
                                </a>
                            @else
                                <div class="text-xs text-red-500 font-semibold mt-1">Belum Diunggah Klien</div>
                            @endif
                        </div>

                        <!-- Payment Proof block -->
                        <div class="bg-slate-50 p-4 rounded-xl border space-y-1">
                            <span class="text-[10px] font-semibold text-slate-400 uppercase">Bukti Transfer Manual (B2C)</span>
                            @if($order->payment_proof_path)
                                <div class="text-xs text-green-600 font-semibold">Bukti Transfer Terlampir</div>
                                <a href="{{ asset('storage/' . $order->payment_proof_path) }}" target="_blank" class="inline-flex items-center text-xs font-bold text-[#004B87] hover:underline mt-1">
                                    📎 Unduh Bukti Pembayaran
                                </a>
                            @else
                                <div class="text-xs text-slate-400 font-semibold mt-1">Belum Diunggah Klien</div>
                            @endif
                        </div>
                    </div>

                    <!-- Update Status Form -->
                    <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST" class="space-y-4 pt-4 border-t">
                        @csrf
                        @method('PATCH')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Payment Status -->
                            <div>
                                <label class="block text-xs font-semibold text-slate-500 uppercase">Verifikasi Status Pembayaran</label>
                                <select name="payment_status" class="mt-1 block w-full rounded-xl border-slate-200 text-sm focus:ring-blue-500 focus:border-blue-500">
                                    <option value="unpaid" {{ $order->payment_status === 'unpaid' ? 'selected' : '' }}>Belum Bayar (Unpaid)</option>
                                    <option value="down_payment" {{ $order->payment_status === 'down_payment' ? 'selected' : '' }}>Uang Muka (Down Payment)</option>
                                    <option value="paid_off" {{ $order->payment_status === 'paid_off' ? 'selected' : '' }}>Lunas / PO Disetujui (Paid)</option>
                                </select>
                            </div>

                            <!-- Production Status -->
                            <div>
                                <label class="block text-xs font-semibold text-slate-500 uppercase">Langkah Produksi (5-Stage Stepper)</label>
                                <select name="production_status" class="mt-1 block w-full rounded-xl border-slate-200 text-sm focus:ring-blue-500 focus:border-blue-500">
                                    <option value="validated" {{ $order->production_status === 'validated' ? 'selected' : '' }}>1. Validasi PO & Transaksi (validated)</option>
                                    <option value="molding" {{ $order->production_status === 'molding' ? 'selected' : '' }}>2. Pembuatan Molding (molding)</option>
                                    <option value="mass_production" {{ $order->production_status === 'mass_production' ? 'selected' : '' }}>3. Produksi Massal (mass_production)</option>
                                    <option value="quality_control" {{ $order->production_status === 'quality_control' ? 'selected' : '' }}>4. Quality Control Inspeksi (quality_control)</option>
                                    <option value="shipped" {{ $order->production_status === 'shipped' ? 'selected' : '' }}>5. Barang Dikirim (shipped)</option>
                                    <option value="completed" {{ $order->production_status === 'completed' ? 'selected' : '' }}>6. Pesanan Selesai (completed)</option>
                                </select>
                            </div>
                        </div>

                        <!-- Shipping Tracking ID -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 uppercase">Nomor Resi / Surat Jalan Pengiriman</label>
                            <input type="text" name="shipping_tracking_number" value="{{ $order->shipping_tracking_number }}" placeholder="Contoh: JNE-KRG-882910" class="mt-1 block w-full rounded-xl border-slate-200 text-sm focus:ring-blue-500 focus:border-blue-500">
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
</x-app-layout>
