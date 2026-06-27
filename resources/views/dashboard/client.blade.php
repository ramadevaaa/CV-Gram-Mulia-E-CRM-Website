<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg text-slate-800 leading-tight">
            {{ __('Dashboard Klien') }}
        </h2>
    </x-slot>

    <div class="py-8 min-h-screen bg-slate-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Verification Notice for B2B / Supplier Pending -->
            @if(Auth::user()->user_type === 'perusahaan' && Auth::user()->verification_status === 'pending')
                <div class="bg-amber-50 border border-amber-200 p-4 rounded-2xl shadow-sm flex items-start gap-4">
                    <div class="bg-amber-100 p-2 rounded-xl text-amber-600">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-amber-900 text-sm">Akun Perusahaan B2B Sedang Ditinjau</h4>
                        <p class="text-xs text-amber-700 mt-1 max-w-3xl leading-relaxed">
                            Akun Anda sedang diverifikasi oleh admin pabrik (NPWP & data legalitas). Anda tetap dapat membuat penawaran (RFQ), namun pengunggahan Purchase Order (PO) resmi serta termin pembayaran Net 30 baru dapat digunakan setelah akun Anda disetujui.
                        </p>
                    </div>
                </div>
            @endif

            <!-- Welcome Header Card -->
            <div class="bg-[#004B87] rounded-3xl p-8 shadow-xl relative overflow-hidden border border-[#003566]">
                <div class="absolute top-0 right-0 w-[500px] h-[500px] rounded-full blur-[80px] bg-blue-500/20 translate-x-1/3 -translate-y-1/3"></div>
                <div class="absolute bottom-0 left-0 w-[300px] h-[300px] rounded-full blur-[60px] bg-amber-400/10 -translate-x-1/2 translate-y-1/2"></div>
                
                <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-8">
                    <div class="space-y-4">
                        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 border border-white/20 backdrop-blur-sm">
                            <span class="relative flex h-2.5 w-2.5">
                              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                              <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-amber-500"></span>
                            </span>
                            <span class="text-[10px] text-blue-50 font-bold uppercase tracking-wider">Portal E-CRM Resmi</span>
                        </div>
                        <h3 class="font-extrabold text-3xl tracking-tight text-white">Selamat Datang, {{ Auth::user()->name }}</h3>
                        <p class="text-sm text-blue-50 max-w-2xl leading-relaxed">
                            Kelola proyek manufaktur Anda dalam satu dashboard terpadu. Ajukan RFQ instan, lacak status produksi komponen presisi secara real-time, dan berkomunikasi langsung dengan tim pabrik.
                        </p>
                        <div class="pt-2 flex flex-wrap gap-4">
                            <a href="{{ route('client.rfqs.create') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-amber-500 hover:bg-amber-400 text-amber-950 text-sm font-bold rounded-xl transition shadow-lg hover:shadow-amber-500/20">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                Buat RFQ Baru
                            </a>
                            <a href="{{ route('client.orders') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-white/10 hover:bg-white/20 border border-white/20 text-white text-sm font-bold rounded-xl transition backdrop-blur-sm">
                                Pantau Pesanan
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </div>
                    
                    <!-- Account Mini Card -->
                    <div class="bg-white/10 border border-white/20 backdrop-blur-md rounded-2xl p-5 min-w-[260px] shadow-2xl">
                        <h4 class="text-[10px] text-white uppercase font-bold tracking-widest mb-4">Profil Klien</h4>
                        <div class="space-y-3 text-sm">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-blue-900/50 flex items-center justify-center text-blue-300">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                </div>
                                <span class="text-white font-semibold">{{ Auth::user()->name }}</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-blue-900/50 flex items-center justify-center text-blue-300">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                </div>
                                <span class="text-blue-50 text-xs">{{ Auth::user()->email }}</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-blue-900/50 flex items-center justify-center text-blue-300">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                </div>
                                <div class="flex flex-col">
                                    <span class="text-white text-xs font-bold capitalize">{{ Auth::user()->user_type === 'perusahaan' ? 'B2B Corporate' : 'B2C Personal' }}</span>
                                    @if(Auth::user()->user_type === 'perusahaan')
                                        @if(Auth::user()->verification_status === 'verified')
                                            <span class="text-[10px] text-emerald-400 font-bold">Terverifikasi</span>
                                        @elseif(Auth::user()->verification_status === 'pending')
                                            <span class="text-[10px] text-amber-400 font-bold">Menunggu Verifikasi</span>
                                        @else
                                            <span class="text-[10px] text-red-400 font-bold">Belum Diverifikasi</span>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Overview (4 cards) -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <!-- RFQ Stat -->
                <div class="bg-white border border-slate-200 p-6 rounded-3xl shadow-sm hover:shadow-md transition flex flex-col justify-center">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <span class="text-[10px] font-bold text-blue-600 bg-blue-50 px-2 py-1 rounded-lg">Quotation</span>
                    </div>
                    <div class="text-3xl font-extrabold text-slate-800">{{ $myRfqsCount }}</div>
                    <span class="text-xs font-semibold text-slate-500 mt-1">Total Pengajuan RFQ</span>
                </div>
                
                <!-- Active Orders Stat -->
                <div class="bg-white border border-slate-200 p-6 rounded-3xl shadow-sm hover:shadow-md transition flex flex-col justify-center">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                        </div>
                        <span class="text-[10px] font-bold text-amber-600 bg-amber-50 px-2 py-1 rounded-lg">Produksi</span>
                    </div>
                    <div class="text-3xl font-extrabold text-slate-800">{{ $myOrdersCount }}</div>
                    <span class="text-xs font-semibold text-slate-500 mt-1">Pesanan Aktif Diproses</span>
                </div>

                <!-- Completed Stat -->
                <div class="bg-white border border-slate-200 p-6 rounded-3xl shadow-sm hover:shadow-md transition flex flex-col justify-center">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2 py-1 rounded-lg">Berhasil</span>
                    </div>
                    <div class="text-3xl font-extrabold text-slate-800">{{ $completedOrdersCount }}</div>
                    <span class="text-xs font-semibold text-slate-500 mt-1">Pesanan Selesai & Terkirim</span>
                </div>

                <!-- Tickets Stat -->
                <div class="bg-white border border-slate-200 p-6 rounded-3xl shadow-sm hover:shadow-md transition flex flex-col justify-center">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 rounded-2xl bg-red-50 text-red-600 flex items-center justify-center">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/></svg>
                        </div>
                        <span class="text-[10px] font-bold text-red-600 bg-red-50 px-2 py-1 rounded-lg">Dukungan</span>
                    </div>
                    <div class="text-3xl font-extrabold text-slate-800">{{ $myTicketsCount }}</div>
                    <span class="text-xs font-semibold text-slate-500 mt-1">Tiket Keluhan Terbuka</span>
                </div>
            </div>

            <div class="grid lg:grid-cols-3 gap-6">
                <!-- Left Column: RFQs & Orders (Cards instead of tables) -->
                <div class="lg:col-span-2 space-y-6">
                    
                    <!-- Recent Active Orders Section -->
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <h3 class="font-extrabold text-lg text-slate-800 flex items-center gap-2">
                                <svg class="h-5 w-5 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                                Status Produksi Berjalan
                            </h3>
                            <a href="{{ route('client.orders') }}" class="text-sm font-bold text-blue-600 hover:text-blue-800 flex items-center gap-1">
                                Lihat Semua 
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                        
                        <div class="space-y-3">
                            @forelse($orders->take(3) as $order)
                                <div class="bg-white border border-slate-200 p-5 rounded-2xl shadow-sm hover:shadow-md transition">
                                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                                        <div class="flex items-center gap-4">
                                            <div class="w-12 h-12 rounded-xl bg-slate-50 border border-slate-100 flex flex-col items-center justify-center text-slate-600">
                                                <span class="text-[10px] uppercase font-bold text-slate-400">Order</span>
                                                <span class="font-extrabold text-sm">#{{ $order->id }}</span>
                                            </div>
                                            <div>
                                                <h4 class="font-bold text-slate-800">{{ $order->po_internal_number ?? 'Pesanan Personal (B2C)' }}</h4>
                                                <p class="text-xs text-slate-500 mt-0.5">Dibuat pada {{ $order->created_at->format('d M Y') }}</p>
                                            </div>
                                        </div>
                                        
                                        <!-- Progress Indicator -->
                                        <div class="flex-1 max-w-xs w-full">
                                            <div class="flex justify-between text-[10px] font-bold mb-1.5 uppercase tracking-wider">
                                                <span class="text-slate-500">Status: 
                                                    @if($order->production_status === 'validated')<span class="text-slate-700">Validasi</span>
                                                    @elseif($order->production_status === 'molding')<span class="text-amber-600">Molding</span>
                                                    @elseif($order->production_status === 'mass_production')<span class="text-blue-600">Produksi Massal</span>
                                                    @elseif($order->production_status === 'quality_control')<span class="text-indigo-600">Quality Control</span>
                                                    @elseif($order->production_status === 'shipped')<span class="text-purple-600">Dikirim</span>
                                                    @elseif($order->production_status === 'completed')<span class="text-emerald-600">Selesai</span>@endif
                                                </span>
                                                <span class="text-slate-400">
                                                    @if($order->production_status === 'validated') 15%
                                                    @elseif($order->production_status === 'molding') 40%
                                                    @elseif($order->production_status === 'mass_production') 65%
                                                    @elseif($order->production_status === 'quality_control') 85%
                                                    @elseif($order->production_status === 'shipped') 95%
                                                    @elseif($order->production_status === 'completed') 100%
                                                    @else 0% @endif
                                                </span>
                                            </div>
                                            <div class="w-full bg-slate-100 rounded-full h-2">
                                                <div class="h-2 rounded-full @if($order->production_status === 'completed') bg-emerald-500 @else bg-blue-600 @endif" style="width: 
                                                    @if($order->production_status === 'validated') 15%
                                                    @elseif($order->production_status === 'molding') 40%
                                                    @elseif($order->production_status === 'mass_production') 65%
                                                    @elseif($order->production_status === 'quality_control') 85%
                                                    @elseif($order->production_status === 'shipped') 95%
                                                    @elseif($order->production_status === 'completed') 100%
                                                    @else 0% @endif"></div>
                                            </div>
                                        </div>
                                        
                                        <a href="{{ route('client.orders.show', $order->id) }}" class="px-4 py-2 bg-slate-50 hover:bg-slate-100 border border-slate-200 text-slate-700 text-xs font-bold rounded-xl transition text-center shrink-0 whitespace-nowrap">
                                            Lacak Pesanan
                                        </a>
                                    </div>
                                </div>
                            @empty
                                <div class="bg-white border border-slate-200 border-dashed rounded-2xl p-8 text-center text-slate-400">
                                    <svg class="h-10 w-10 mx-auto mb-3 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                    <p class="font-semibold text-sm text-slate-600">Belum ada pesanan aktif</p>
                                    <p class="text-xs mt-1">Pesanan akan muncul di sini setelah Quotation Anda disetujui.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Recent RFQs Section -->
                    <div class="space-y-4 pt-4">
                        <div class="flex items-center justify-between">
                            <h3 class="font-extrabold text-lg text-slate-800 flex items-center gap-2">
                                <svg class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                Pengajuan RFQ Terbaru
                            </h3>
                            <a href="{{ route('client.rfqs') }}" class="text-sm font-bold text-blue-600 hover:text-blue-800 flex items-center gap-1">
                                Lihat Semua 
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                        
                        <div class="grid md:grid-cols-2 gap-4">
                            @forelse($rfqs->take(4) as $rfq)
                                <div class="bg-white border border-slate-200 p-5 rounded-2xl shadow-sm hover:shadow-md transition flex flex-col justify-between">
                                    <div>
                                        <div class="flex justify-between items-start mb-3">
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[10px] font-bold uppercase tracking-wider
                                                @if($rfq->status === 'pending_review') bg-yellow-100 text-yellow-800 
                                                @elseif($rfq->status === 'quotation_ready') bg-blue-100 text-blue-800 
                                                @elseif($rfq->status === 'approved') bg-emerald-100 text-emerald-800 
                                                @else bg-red-100 text-red-800 @endif">
                                                @if($rfq->status === 'pending_review') Review Admin
                                                @elseif($rfq->status === 'quotation_ready') Quotation Ready
                                                @elseif($rfq->status === 'approved') Disetujui
                                                @else Ditolak @endif
                                            </span>
                                            <span class="text-xs font-bold text-slate-400">#RFQ-{{ $rfq->id }}</span>
                                        </div>
                                        <div class="space-y-1 mb-4">
                                            @foreach($rfq->items->take(2) as $item)
                                                <div class="text-sm font-bold text-slate-800 truncate">{{ $item->component_name }}</div>
                                                <div class="text-xs text-slate-500">{{ $item->quantity }} pcs</div>
                                            @endforeach
                                            @if($rfq->items->count() > 2)
                                                <div class="text-xs text-slate-400 font-semibold italic">+ {{ $rfq->items->count() - 2 }} komponen lainnya</div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                                        <span class="text-[10px] text-slate-400 font-semibold">{{ $rfq->created_at->diffForHumans() }}</span>
                                        <a href="{{ route('client.rfqs.show', $rfq->id) }}" class="text-xs font-bold text-blue-600 hover:text-blue-800">Lihat Detail &rarr;</a>
                                    </div>
                                </div>
                            @empty
                                <div class="md:col-span-2 bg-white border border-slate-200 border-dashed rounded-2xl p-8 text-center text-slate-400">
                                    <svg class="h-10 w-10 mx-auto mb-3 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    <p class="font-semibold text-sm text-slate-600">Belum ada RFQ diajukan</p>
                                    <p class="text-xs mt-1 mb-4">Mulai ajukan RFQ untuk mendapatkan penawaran harga.</p>
                                    <a href="{{ route('client.rfqs.create') }}" class="inline-flex px-4 py-2 bg-blue-50 text-blue-700 hover:bg-blue-100 text-xs font-bold rounded-xl transition">
                                        Buat RFQ Sekarang
                                    </a>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Right Column: CRM & Info -->
                <div class="space-y-6">
                    <!-- CRM Chat Card -->
                    <div class="bg-white border border-slate-200 rounded-3xl shadow-sm overflow-hidden flex flex-col h-[420px]">
                        <!-- Chat Header -->
                        <div class="bg-[#004B87] p-4 flex items-center gap-3 shrink-0">
                            <div class="relative">
                                <div class="w-10 h-10 rounded-full bg-blue-800 border-2 border-blue-400 flex items-center justify-center text-white">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"/></svg>
                                </div>
                                <span class="absolute bottom-0 right-0 w-3 h-3 rounded-full bg-emerald-400 border-2 border-[#004B87]"></span>
                            </div>
                            <div>
                                <h4 class="font-bold text-white text-sm">CRM Support Desk</h4>
                                <p class="text-[10px] text-blue-200">Online &bull; Siap membantu Anda</p>
                            </div>
                        </div>
                        
                        <!-- Chat Body / Recent Ticket -->
                        <div class="flex-1 p-5 bg-slate-50 overflow-y-auto">
                            @if($latestTicket)
                                <div class="text-[10px] text-center text-slate-400 font-bold mb-4 uppercase tracking-wider">
                                    Tiket Aktif: #TCK-{{ $latestTicket->id }}
                                </div>
                                
                                <!-- Ticket Subject Bubble -->
                                <div class="flex flex-col gap-1 mb-4">
                                    <span class="text-[10px] font-bold text-slate-500 ml-2">Subjek Keluhan</span>
                                    <div class="bg-white border border-slate-200 rounded-2xl rounded-tl-none p-3 shadow-sm inline-block max-w-[85%]">
                                        <p class="text-xs text-slate-700 font-semibold">{{ $latestTicket->subject }}</p>
                                    </div>
                                </div>

                                @if($latestTicket->messages->first())
                                    @php $lastMsg = $latestTicket->messages->first(); @endphp
                                    @if($lastMsg->sender_id === Auth::id())
                                        <!-- User Message Bubble -->
                                        <div class="flex flex-col gap-1 mb-4 items-end">
                                            <span class="text-[10px] font-bold text-slate-500 mr-2">Anda</span>
                                            <div class="bg-[#004B87] text-white rounded-2xl rounded-tr-none p-3 shadow-sm inline-block max-w-[85%] text-left">
                                                <p class="text-xs line-clamp-3">{{ $lastMsg->message }}</p>
                                            </div>
                                        </div>
                                    @else
                                        <!-- Admin Message Bubble -->
                                        <div class="flex flex-col gap-1 mb-4 items-start">
                                            <span class="text-[10px] font-bold text-slate-500 ml-2">Admin QC</span>
                                            <div class="bg-white border border-slate-200 rounded-2xl rounded-tl-none p-3 shadow-sm inline-block max-w-[85%]">
                                                <p class="text-xs text-slate-700 line-clamp-3">{{ $lastMsg->message }}</p>
                                            </div>
                                        </div>
                                    @endif
                                @endif
                                
                            @else
                                <div class="h-full flex flex-col items-center justify-center text-center space-y-3">
                                    <div class="w-16 h-16 rounded-full bg-blue-100 flex items-center justify-center text-blue-500">
                                        <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                                    </div>
                                    <div>
                                        <p class="font-bold text-sm text-slate-700">Tidak ada percakapan aktif</p>
                                        <p class="text-xs text-slate-500 mt-1 max-w-[200px] mx-auto">Ajukan keluhan atau tiket bantuan melalui menu Komplain jika Anda membutuhkan bantuan.</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                        
                        <!-- Chat Footer / Actions -->
                        <div class="p-4 bg-white border-t border-slate-100 shrink-0">
                            @if($latestTicket)
                                <a href="{{ route('client.tickets.show', $latestTicket->id) }}" class="flex items-center justify-center gap-2 w-full py-3 bg-[#004B87] hover:bg-blue-800 text-white text-xs font-bold rounded-xl transition shadow-md">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                    Buka Percakapan
                                </a>
                            @else
                                <a href="{{ route('client.tickets.create') }}" class="flex items-center justify-center gap-2 w-full py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition border border-slate-200">
                                    Buat Tiket Baru
                                </a>
                            @endif
                        </div>
                    </div>

                    <!-- Factory Contact Details Card -->
                    <div class="bg-white border border-slate-200 p-6 rounded-3xl shadow-sm">
                        <h4 class="font-extrabold text-sm text-slate-800 mb-5 flex items-center gap-2">
                            <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            Hubungi Pabrik Kami
                        </h4>
                        <div class="space-y-4">
                            <div class="flex items-start gap-4">
                                <div class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-500 shrink-0">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                </div>
                                <div>
                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Telepon</span>
                                    <a href="tel:02112345678" class="text-sm font-bold text-slate-800 hover:text-blue-600">(021) 1234-5678</a>
                                </div>
                            </div>
                            <div class="flex items-start gap-4">
                                <div class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-500 shrink-0">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                </div>
                                <div>
                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Email Support</span>
                                    <a href="mailto:cs@griyaalammulia.co.id" class="text-sm font-bold text-slate-800 hover:text-blue-600">cs@griyaalammulia.co.id</a>
                                </div>
                            </div>
                            <div class="flex items-start gap-4">
                                <div class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-500 shrink-0">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </div>
                                <div>
                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Lokasi Pabrik</span>
                                    <span class="text-sm font-semibold text-slate-700 leading-snug block">Kawasan Industri Jababeka, Cikarang, Jawa Barat</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
