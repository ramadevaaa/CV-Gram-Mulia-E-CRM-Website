<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            {{ __('Mulai RFQ Baru - Manufacturing Instant Quote') }}
        </h2>
    </x-slot>

    <div class="py-12" x-data="rfqBuilder()">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Error Alerts -->
            @if($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-r-xl shadow-sm">
                    <h4 class="font-bold text-red-800 text-sm">Ada kesalahan input:</h4>
                    <ul class="list-disc list-inside text-xs text-red-700 mt-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Main Form -->
            <form action="{{ route('client.rfqs.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- Desired Delivery Date -->
                <div class="bg-white border rounded-2xl shadow-sm p-6 space-y-4">
                    <h3 class="font-bold text-slate-900 text-sm flex items-center gap-2">
                        <svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Tanggal Pengiriman & Pengiriman
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 uppercase">Target Tanggal Pengiriman</label>
                            <input type="date" name="desired_delivery_date" required class="mt-1 block w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500 text-sm" min="{{ date('Y-m-d', strtotime('+3 days')) }}" value="{{ date('Y-m-d', strtotime('+14 days')) }}">
                            <p class="text-[10px] text-slate-400 mt-1">Standar pengerjaan presisi membutuhkan waktu minimal 3-5 hari kerja.</p>
                        </div>
                        <div class="bg-slate-50 p-4 rounded-xl flex items-center gap-3">
                            <svg class="h-6 w-6 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/></svg>
                            <div>
                                <h4 class="font-bold text-xs text-slate-700">Flat Shipping Rates</h4>
                                <p class="text-[10px] text-slate-500 mt-0.5">Pengiriman menggunakan ekspedisi rekanan pabrik bergaransi aman dengan asuransi penuh untuk menjamin presisi dies Anda.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Parts List Container -->
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="font-bold text-slate-900 text-sm">Daftar Komponen Manufaktur</h3>
                        <button type="button" @click="addItem()" class="inline-flex items-center px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-xl transition shadow">
                            + Tambah Komponen
                        </button>
                    </div>

                    <!-- Alpine Loop for Items -->
                    <template x-for="(item, index) in items" :key="item.id">
                        <div class="bg-white border rounded-2xl shadow-sm p-6 relative space-y-4 transition hover:border-blue-200">
                            <!-- Remove Button -->
                            <div class="absolute top-4 right-4" x-show="items.length > 1">
                                <button type="button" @click="removeItem(index)" class="text-red-500 hover:text-red-700 text-xs font-bold flex items-center gap-1">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    Hapus
                                </button>
                            </div>

                            <div class="border-b pb-2">
                                <span class="text-xs font-extrabold text-[#004B87] uppercase" x-text="'Komponen #' + (index + 1)"></span>
                            </div>

                            <!-- Row 1: Part Name & Process -->
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-500 uppercase">Nama Komponen / Part</label>
                                    <input type="text" :name="'items['+index+'][component_name]'" required placeholder="Contoh: Gear Presisi, Bracket Motor" class="mt-1 block w-full rounded-xl border-slate-200 text-sm focus:ring-blue-500 focus:border-blue-500" x-model="item.component_name">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-500 uppercase">Proses Manufaktur</label>
                                    <select :name="'items['+index+'][manufacturing_process]'" required class="mt-1 block w-full rounded-xl border-slate-200 text-sm focus:ring-blue-500 focus:border-blue-500" x-model="item.process" @change="calculatePrice()">
                                        <option value="CNC Machining">CNC Machining (Bubut/Milling)</option>
                                        <option value="Injection Molding">Injection Molding (Mass Plastics)</option>
                                        <option value="3D Printing">3D Printing (Additive Prototype)</option>
                                        <option value="Sheet Metal">Sheet Metal Fabrication (Stamping/Bending)</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-500 uppercase">Tipe Material</label>
                                    <select :name="'items['+index+'][material_type]'" required class="mt-1 block w-full rounded-xl border-slate-200 text-sm focus:ring-blue-500 focus:border-blue-500" x-model="item.material" @change="calculatePrice()">
                                        <option value="Steel S50C (Baja Karbon)">Baja - Steel S50C</option>
                                        <option value="Aluminum 6061-T6 (Aluminium)">Aluminium - Al 6061-T6</option>
                                        <option value="Stainless Steel 304">Stainless Steel - SS 304</option>
                                        <option value="ABS Plastic (Plastik)">Plastik - ABS</option>
                                        <option value="Nylon PA6 (Plastik)">Plastik - Nylon</option>
                                        <option value="Titanium Gr. 5">Titanium - Ti-6Al-4V</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Row 2: Dimensions & Quantity -->
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-500 uppercase">Panjang (mm)</label>
                                    <input type="number" step="0.1" :name="'items['+index+'][dimension_length]'" required min="0.1" placeholder="mm" class="mt-1 block w-full rounded-xl border-slate-200 text-sm focus:ring-blue-500 focus:border-blue-500" x-model.number="item.length" @input="calculatePrice()">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-500 uppercase">Lebar (mm)</label>
                                    <input type="number" step="0.1" :name="'items['+index+'][dimension_width]'" required min="0.1" placeholder="mm" class="mt-1 block w-full rounded-xl border-slate-200 text-sm focus:ring-blue-500 focus:border-blue-500" x-model.number="item.width" @input="calculatePrice()">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-500 uppercase">Tinggi (mm)</label>
                                    <input type="number" step="0.1" :name="'items['+index+'][dimension_height]'" required min="0.1" placeholder="mm" class="mt-1 block w-full rounded-xl border-slate-200 text-sm focus:ring-blue-500 focus:border-blue-500" x-model.number="item.height" @input="calculatePrice()">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-500 uppercase">Jumlah (Quantity)</label>
                                    <input type="number" :name="'items['+index+'][quantity]'" required min="1" placeholder="pcs" class="mt-1 block w-full rounded-xl border-slate-200 text-sm focus:ring-blue-500 focus:border-blue-500 font-bold" x-model.number="item.qty" @input="calculatePrice()">
                                </div>
                            </div>

                            <!-- Row 3: Tolerance & CAD Upload -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-500 uppercase">Tingkat Toleransi</label>
                                    <select :name="'items['+index+'][tolerance_level]'" required class="mt-1 block w-full rounded-xl border-slate-200 text-sm focus:ring-blue-500 focus:border-blue-500" x-model="item.tolerance" @change="calculatePrice()">
                                        <option value="Standard (±0.1 mm)">Standard (±0.1 mm)</option>
                                        <option value="High Precision (±0.05 mm)">High Precision (±0.05 mm) (+50%)</option>
                                        <option value="Ultra Precision (±0.01 mm)">Ultra Precision (±0.01 mm) (+100%)</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-500 uppercase">Unggah Desain Teknik (CAD/PDF/ZIP)</label>
                                    <input type="file" :name="'items['+index+'][design_file]'" required class="mt-1 block w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-[#004B87] hover:file:bg-blue-100">
                                    <p class="text-[9px] text-slate-400 mt-1">Format didukung: .pdf, .zip, .rar, .step, .iges, .dwg (Max. 20MB)</p>
                                </div>
                            </div>

                            <!-- Row 4: Custom Notes & Instant Estimate Preview -->
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                                <div class="md:col-span-2">
                                    <label class="block text-xs font-semibold text-slate-500 uppercase">Catatan / Instruksi Tambahan (Opsional)</label>
                                    <textarea :name="'items['+index+'][additional_notes]'" rows="2" placeholder="Masukkan instruksi khusus terkait finishing permukaan, ketebalan coating, dll." class="mt-1 block w-full rounded-xl border-slate-200 text-sm focus:ring-blue-500 focus:border-blue-500" x-model="item.notes"></textarea>
                                </div>
                                <div class="bg-blue-50/50 p-4 rounded-xl border border-blue-100 text-right">
                                    <span class="text-[10px] text-slate-400 font-semibold block uppercase">Estimasi Instan Komponen</span>
                                    <div class="text-sm font-extrabold text-[#004B87] mt-0.5" x-text="formatRupiah(item.calculatedSubtotal)"></div>
                                    <span class="text-[9px] text-slate-400 block font-normal mt-0.5">Per unit: <span x-text="formatRupiah(item.calculatedPricePerPcs)"></span></span>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Live Price Estimator Sticky Summary Bar -->
                <div class="bg-slate-900 text-white rounded-2xl p-6 shadow-xl sticky bottom-4 z-20 flex flex-col md:flex-row md:items-center justify-between gap-6 border border-slate-800">
                    <div>
                        <h4 class="font-heading font-extrabold text-sm text-slate-200">Ringkasan Estimasi Penawaran (Instant RFQ)</h4>
                        <div class="flex flex-wrap gap-x-4 gap-y-1 text-slate-400 text-[10px] mt-1">
                            <div>Setup/Molding Fee: <span class="font-semibold text-white" x-text="formatRupiah(totals.setupFee)"></span></div>
                            <div>Komponen: <span class="font-semibold text-white" x-text="formatRupiah(totals.componentsPrice)"></span></div>
                            <div>Shipping: <span class="font-semibold text-white">Rp 50.000</span></div>
                        </div>
                    </div>
                    <div class="flex items-center gap-6 justify-between md:justify-end">
                        <div class="text-right">
                            <span class="text-[10px] text-slate-400 font-semibold uppercase block">Grand Total Estimasi</span>
                            <div class="text-2xl font-extrabold text-white" x-text="formatRupiah(totals.grandTotal)"></div>
                        </div>
                        <button type="submit" class="px-6 h-12 bg-blue-600 hover:bg-blue-500 text-white font-bold rounded-xl transition text-xs shadow-lg shadow-blue-500/25 uppercase tracking-wider">
                            Kirim RFQ & Review Admin
                        </button>
                    </div>
                </div>
            </form>

        </div>
    </div>

    <!-- Alpine.js Application Script -->
    <script>
        function rfqBuilder() {
            return {
                items: [
                    {
                        id: Date.now(),
                        component_name: '',
                        process: 'CNC Machining',
                        material: 'Steel S50C (Baja Karbon)',
                        length: 100,
                        width: 50,
                        height: 10,
                        qty: 10,
                        tolerance: 'Standard (±0.1 mm)',
                        notes: '',
                        calculatedPricePerPcs: 0,
                        calculatedSubtotal: 0
                    }
                ],
                totals: {
                    setupFee: 0,
                    componentsPrice: 0,
                    grandTotal: 0
                },
                init() {
                    this.calculatePrice();
                },
                addItem() {
                    this.items.push({
                        id: Date.now() + Math.random(),
                        component_name: '',
                        process: 'CNC Machining',
                        material: 'Steel S50C (Baja Karbon)',
                        length: 100,
                        width: 50,
                        height: 10,
                        qty: 10,
                        tolerance: 'Standard (±0.1 mm)',
                        notes: '',
                        calculatedPricePerPcs: 0,
                        calculatedSubtotal: 0
                    });
                    this.calculatePrice();
                },
                removeItem(index) {
                    if (this.items.length > 1) {
                        this.items.splice(index, 1);
                        this.calculatePrice();
                    }
                },
                calculatePrice() {
                    let totalComponentsPrice = 0;
                    let maxSetupFee = 0;

                    this.items.forEach(item => {
                        let setupFee = 200000;
                        let baseUnitCost = 15000;

                        if (item.process === 'CNC Machining') {
                            setupFee = 500000;
                            baseUnitCost = 50000;
                        } else if (item.process === 'Injection Molding') {
                            setupFee = 2500000;
                            baseUnitCost = 5000;
                        } else if (item.process === '3D Printing') {
                            setupFee = 100000;
                            baseUnitCost = 20000;
                        } else if (item.process === 'Sheet Metal') {
                            setupFee = 300000;
                            baseUnitCost = 35000;
                        }

                        if (setupFee > maxSetupFee) {
                            maxSetupFee = setupFee;
                        }

                        let materialMultiplier = 100;
                        if (item.material.includes('Steel') && !item.material.includes('Stainless')) {
                            materialMultiplier = 200;
                        } else if (item.material.includes('Aluminum')) {
                            materialMultiplier = 150;
                        } else if (item.material.includes('Stainless')) {
                            materialMultiplier = 250;
                        } else if (item.material.includes('Plastic') || item.material.includes('ABS') || item.material.includes('Nylon')) {
                            materialMultiplier = 80;
                        } else if (item.material.includes('Titanium')) {
                            materialMultiplier = 400;
                        }

                        let toleranceFactor = 1.0;
                        if (item.tolerance.includes('±0.05')) {
                            toleranceFactor = 1.5;
                        } else if (item.tolerance.includes('±0.01')) {
                            toleranceFactor = 2.0;
                        }

                        let l = item.length || 0.1;
                        let w = item.width || 0.1;
                        let h = item.height || 0.1;
                        let qty = item.qty || 1;

                        let volume = l * w * h;
                        let pricePerPcs = baseUnitCost + ((volume * materialMultiplier * toleranceFactor) / 1000);
                        
                        // Round to nearest 100 IDR
                        pricePerPcs = Math.round(pricePerPcs / 100) * 100;
                        if (pricePerPcs < 0) pricePerPcs = 0;

                        item.calculatedPricePerPcs = pricePerPcs;
                        item.calculatedSubtotal = pricePerPcs * qty;

                        totalComponentsPrice += item.calculatedSubtotal;
                    });

                    this.totals.setupFee = maxSetupFee;
                    this.totals.componentsPrice = totalComponentsPrice;
                    this.totals.grandTotal = maxSetupFee + totalComponentsPrice + 50000; // include 50k flat shipping fee
                },
                formatRupiah(value) {
                    return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                }
            }
        }
    </script>
</x-app-layout>
