<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="CV Griya Alam Mulia - Mitra manufaktur presisi untuk CNC Machining, Stamping, dan Injection Molding. Dapatkan penawaran harga instan.">
    <title>CV Griya Alam Mulia - Custom Manufacturing On Demand</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        * { font-family: 'Inter', system-ui, -apple-system, sans-serif; }
    </style>
</head>
<body class="bg-white text-gray-900 antialiased min-h-screen flex flex-col">

    {{-- ===================== TOP PROMO BANNER ===================== --}}
    <div class="bg-blue-600 text-white text-center text-sm py-2.5 px-4 font-medium">
        Pelanggan Baru Hemat hingga 50% — <a href="{{ route('register') }}" class="underline font-bold hover:text-blue-100">Dapatkan Penawaran Instan</a>
    </div>

    {{-- ===================== NAVBAR ===================== --}}
    <header class="sticky top-0 z-40 bg-white border-b border-gray-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
            {{-- Logo --}}
            <a href="/" class="flex items-center gap-1 shrink-0">
                <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
            </a>

            {{-- Navigation --}}
            <nav class="hidden lg:flex items-center gap-8 text-sm font-medium text-gray-700">
                <div class="relative group cursor-pointer py-4">
                    <span class="hover:text-blue-600 transition flex items-center gap-1">
                        Layanan
                        <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </span>
                </div>
                <div class="relative group cursor-pointer py-4">
                    <span class="hover:text-blue-600 transition flex items-center gap-1">
                        Industri
                        <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </span>
                </div>
                <a href="{{ route('news') }}" class="hover:text-blue-600 transition py-4">
                    Berita & Artikel
                </a>
                <a href="{{ route('profile.company') }}" class="hover:text-blue-600 transition flex items-center gap-1">
                    Profil Perusahaan
                    <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </a>
                <a href="{{ route('register') }}" class="hover:text-blue-600 transition">Jadi Supplier</a>
            </nav>

            {{-- Actions --}}
            <div class="flex items-center gap-4">
                @auth
                    <a href="{{ route('dashboard') }}" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-md transition">
                        Ke Dashboard
                    </a>
                @else
                    <a href="{{ route('register') }}" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-md transition">
                        Ajukan Penawaran
                    </a>
                    <a href="{{ route('login') }}" class="text-gray-600 hover:text-blue-600 text-sm font-medium transition hidden sm:inline">Masuk / Daftar</a>
                @endauth
            </div>
        </div>
    </header>

    {{-- ===================== HERO SECTION ===================== --}}
    <section class="relative bg-white py-20 px-6 overflow-hidden">
        {{-- Faded machined parts on sides --}}
        <div class="absolute left-0 top-1/2 -translate-y-1/2 w-60 lg:w-80 opacity-10 pointer-events-none select-none">
            <img src="{{ asset('images/machined_parts.png') }}" alt="" aria-hidden="true">
        </div>
        <div class="absolute right-0 top-1/2 -translate-y-1/2 w-60 lg:w-80 opacity-10 pointer-events-none select-none">
            <img src="{{ asset('images/machined_parts.png') }}" alt="" aria-hidden="true">
        </div>

        <div class="max-w-3xl mx-auto text-center relative z-10 space-y-8">
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-gray-900 leading-tight tracking-tight">
                Custom Manufacturing<br>On Demand
            </h1>

            <p class="text-gray-500 text-lg">
                The <span class="font-bold text-blue-600">platform</span> for everyone from <span class="font-bold text-gray-900">startups to global enterprises</span>
            </p>

            {{-- CTA Upload Box --}}
            <div class="bg-blue-50 border border-blue-100 rounded-2xl p-8 max-w-lg mx-auto space-y-5">
                <a href="{{ route('register') }}" class="inline-flex items-center justify-center gap-2 px-8 py-3.5 bg-blue-600 hover:bg-blue-700 text-white text-base font-bold rounded-lg transition shadow-md">
                    {{-- Upload icon --}}
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                    Ajukan Penawaran Instan
                </a>

                <p class="text-gray-400 text-sm">
                    STEP &bull; STP &bull; SLDPRT &bull; STL &bull; DXF &bull; IPT &bull; X_T &bull; PDF &bull; DWG &bull; CAD files
                </p>

                <p class="text-gray-500 text-sm font-medium flex items-center justify-center gap-1.5">
                    {{-- Lock icon --}}
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    Semua file upload aman dan rahasia.
                </p>
            </div>

            {{-- Certification Badges --}}
            <div class="flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-sm text-gray-400 font-medium pt-2">
                <span class="flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    ISO 9001:2015
                </span>
                <span class="flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    Material Tersertifikasi
                </span>
                <span class="flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    QC Multi-Stage
                </span>
                <span class="flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    IATF 16949:2016
                </span>
            </div>

            <p class="text-gray-400 text-xs max-w-lg mx-auto">
                CV Griya Alam Mulia Instant Quoting Engine dilindungi hak cipta. Kami menjaga privasi dan keamanan data Anda.
                <a href="#" class="text-blue-600 font-semibold hover:underline">Pelajari lebih lanjut.</a>
            </p>
        </div>
    </section>

    {{-- ===================== STATISTICS COUNTER ===================== --}}
    <section class="bg-gray-50 py-10 border-y border-gray-200">
        <div class="max-w-5xl mx-auto px-6 grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div>
                <div class="text-3xl font-extrabold text-blue-600">500+</div>
                <div class="text-sm text-gray-500 font-medium mt-1">Klien Aktif</div>
            </div>
            <div>
                <div class="text-3xl font-extrabold text-blue-600">25,000+</div>
                <div class="text-sm text-gray-500 font-medium mt-1">Komponen Diproduksi</div>
            </div>
            <div>
                <div class="text-3xl font-extrabold text-blue-600">4.9/5</div>
                <div class="text-sm text-gray-500 font-medium mt-1">Rating Kepuasan</div>
            </div>
            <div>
                <div class="text-3xl font-extrabold text-blue-600">15+</div>
                <div class="text-sm text-gray-500 font-medium mt-1">Mesin CNC Aktif</div>
            </div>
        </div>
    </section>

    {{-- ===================== SERVICES TABBED SECTION ===================== --}}
    <section id="services" class="py-20 bg-white px-6" x-data="{ activeTab: 'cnc' }">
        <div class="max-w-6xl mx-auto space-y-12">

            {{-- Tab Pills --}}
            <div class="flex justify-center">
                <div class="bg-gray-100 p-1 rounded-full flex items-center gap-1">
                    <button @click="activeTab = 'cnc'" class="px-6 py-2 text-sm font-bold rounded-full transition" :class="activeTab !== 'cases' ? 'bg-blue-600 text-white shadow' : 'text-gray-600 hover:text-gray-900'">
                        Layanan
                    </button>
                    <button @click="activeTab = 'cases'" class="px-6 py-2 text-sm font-bold rounded-full transition" :class="activeTab === 'cases' ? 'bg-blue-600 text-white shadow' : 'text-gray-600 hover:text-gray-900'">
                        Keunggulan
                    </button>
                </div>
            </div>

            {{-- Services Tab Content --}}
            <div x-show="activeTab !== 'cases'" class="grid grid-cols-1 md:grid-cols-3 gap-10 items-stretch">
                {{-- Left: Service List --}}
                <div class="space-y-1">
                    <button @click="activeTab = 'cnc'" class="w-full text-left px-5 py-4 text-base font-semibold rounded-xl flex items-center justify-between border transition" :class="activeTab === 'cnc' ? 'bg-blue-50 border-blue-200 text-blue-600' : 'border-transparent text-gray-700 hover:bg-gray-50'">
                        CNC Machining
                        <svg class="w-4 h-4" :class="activeTab === 'cnc' ? 'text-blue-400' : 'text-gray-300'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                    <button @click="activeTab = '3d'" class="w-full text-left px-5 py-4 text-base font-semibold rounded-xl flex items-center justify-between border transition" :class="activeTab === '3d' ? 'bg-blue-50 border-blue-200 text-blue-600' : 'border-transparent text-gray-700 hover:bg-gray-50'">
                        3D Printing
                        <svg class="w-4 h-4" :class="activeTab === '3d' ? 'text-blue-400' : 'text-gray-300'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                    <button @click="activeTab = 'sheet'" class="w-full text-left px-5 py-4 text-base font-semibold rounded-xl flex items-center justify-between border transition" :class="activeTab === 'sheet' ? 'bg-blue-50 border-blue-200 text-blue-600' : 'border-transparent text-gray-700 hover:bg-gray-50'">
                        Sheet &amp; Tube Fabrication
                        <svg class="w-4 h-4" :class="activeTab === 'sheet' ? 'text-blue-400' : 'text-gray-300'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                    <button @click="activeTab = 'molding'" class="w-full text-left px-5 py-4 text-base font-semibold rounded-xl flex items-center justify-between border transition" :class="activeTab === 'molding' ? 'bg-blue-50 border-blue-200 text-blue-600' : 'border-transparent text-gray-700 hover:bg-gray-50'">
                        Injection Molding
                        <svg class="w-4 h-4" :class="activeTab === 'molding' ? 'text-blue-400' : 'text-gray-300'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                    <button @click="activeTab = 'highvol'" class="w-full text-left px-5 py-4 text-base font-semibold rounded-xl flex items-center justify-between border transition" :class="activeTab === 'highvol' ? 'bg-blue-50 border-blue-200 text-blue-600' : 'border-transparent text-gray-700 hover:bg-gray-50'">
                        High-Volume Metal Production
                        <svg class="w-4 h-4" :class="activeTab === 'highvol' ? 'text-blue-400' : 'text-gray-300'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>

                {{-- Right: Service Detail Card --}}
                <div class="md:col-span-2 bg-gray-50 border border-gray-200 rounded-2xl p-8 flex flex-col md:flex-row gap-8 items-center">

                    {{-- CNC Content --}}
                    <div class="flex-1 space-y-4" x-show="activeTab === 'cnc'">
                        <div class="flex items-center justify-between gap-4">
                            <h3 class="text-xl font-bold text-blue-600">Presisi Terpercaya: Akurasi Sub &plusmn;0.001&quot;, Tanpa Kompromi</h3>
                        </div>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            Pilihan terpercaya untuk komponen presisi, menghadirkan akurasi luar biasa dari prototipe hingga produksi volume tinggi.
                        </p>
                        <ul class="space-y-2.5 text-sm text-gray-700">
                            <li class="flex items-start gap-2.5">
                                <svg class="w-5 h-5 text-green-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                Material logam dan plastik, finishing sesuai kebutuhan
                            </li>
                            <li class="flex items-start gap-2.5">
                                <svg class="w-5 h-5 text-green-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                Kapasitas skalabel: satuan hingga produksi massal
                            </li>
                            <li class="flex items-start gap-2.5">
                                <svg class="w-5 h-5 text-green-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                CNC milling (3/4/5-axis), CNC turning, CNC drilling, dan wire EDM
                            </li>
                        </ul>
                        <div class="flex items-center gap-3 pt-2">
                            <a href="{{ route('profile.company') }}" class="px-5 py-2.5 border border-gray-300 rounded-lg text-sm font-bold text-gray-700 bg-white hover:bg-gray-50 transition flex items-center gap-2">
                                Selengkapnya
                                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                            <a href="{{ route('register') }}" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-lg transition flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                Ajukan Penawaran
                            </a>
                        </div>
                    </div>

                    {{-- 3D Printing Content --}}
                    <div class="flex-1 space-y-4" x-show="activeTab === '3d'" style="display:none">
                        <h3 class="text-xl font-bold text-blue-600">Prototipe Aditif: Cepat, Geometri Kompleks</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">Wujudkan ide kompleks dalam hitungan jam. Cocok untuk model verifikasi, fixture, dan komponen ringan.</p>
                        <ul class="space-y-2.5 text-sm text-gray-700">
                            <li class="flex items-start gap-2.5"><svg class="w-5 h-5 text-green-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg> Mendukung SLS, SLA, FDM, dan DMLS (Metal 3D Printing)</li>
                            <li class="flex items-start gap-2.5"><svg class="w-5 h-5 text-green-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg> Akurasi tinggi dengan resin polimer industrial</li>
                            <li class="flex items-start gap-2.5"><svg class="w-5 h-5 text-green-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg> Turnaround tercepat 24 jam</li>
                        </ul>
                        <div class="flex items-center gap-3 pt-2">
                            <a href="{{ route('profile.company') }}" class="px-5 py-2.5 border border-gray-300 rounded-lg text-sm font-bold text-gray-700 bg-white hover:bg-gray-50 transition flex items-center gap-2">
                                Selengkapnya
                                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                            <a href="{{ route('register') }}" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-lg transition flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                Ajukan Penawaran
                            </a>
                        </div>
                    </div>

                    {{-- Sheet Metal Content --}}
                    <div class="flex-1 space-y-4" x-show="activeTab === 'sheet'" style="display:none">
                        <h3 class="text-xl font-bold text-blue-600">Stamping & Sheet Metal: Bracket Custom Tahan Lama</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">Layanan stamping, bending, dan laser cutting presisi tinggi. Ideal untuk bracket, panel, dan housing enclosure.</p>
                        <ul class="space-y-2.5 text-sm text-gray-700">
                            <li class="flex items-start gap-2.5"><svg class="w-5 h-5 text-green-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg> Precision bending, press brake, stamping dies</li>
                            <li class="flex items-start gap-2.5"><svg class="w-5 h-5 text-green-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg> Aluminium, baja, tembaga, dan stainless steel</li>
                            <li class="flex items-start gap-2.5"><svg class="w-5 h-5 text-green-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg> Toleransi terjaga dalam &plusmn;0.1mm</li>
                        </ul>
                        <div class="flex items-center gap-3 pt-2">
                            <a href="{{ route('profile.company') }}" class="px-5 py-2.5 border border-gray-300 rounded-lg text-sm font-bold text-gray-700 bg-white hover:bg-gray-50 transition flex items-center gap-2">
                                Selengkapnya
                                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                            <a href="{{ route('register') }}" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-lg transition flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                Ajukan Penawaran
                            </a>
                        </div>
                    </div>

                    {{-- Injection Molding Content --}}
                    <div class="flex-1 space-y-4" x-show="activeTab === 'molding'" style="display:none">
                        <h3 class="text-xl font-bold text-blue-600">Injection Molding: Biaya Tooling Rendah, Hasil Massal</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">Ideal untuk produksi massal komponen plastik. Kami membangun tooling aluminium/baja untuk menekan biaya setup.</p>
                        <ul class="space-y-2.5 text-sm text-gray-700">
                            <li class="flex items-start gap-2.5"><svg class="w-5 h-5 text-green-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg> Quick-turn aluminium mold untuk batch prototipe</li>
                            <li class="flex items-start gap-2.5"><svg class="w-5 h-5 text-green-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg> Production steel mold untuk jutaan siklus</li>
                            <li class="flex items-start gap-2.5"><svg class="w-5 h-5 text-green-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg> Ratusan jenis polimer termoplastik dan elastomer</li>
                        </ul>
                        <div class="flex items-center gap-3 pt-2">
                            <a href="{{ route('profile.company') }}" class="px-5 py-2.5 border border-gray-300 rounded-lg text-sm font-bold text-gray-700 bg-white hover:bg-gray-50 transition flex items-center gap-2">
                                Selengkapnya
                                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                            <a href="{{ route('register') }}" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-lg transition flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                Ajukan Penawaran
                            </a>
                        </div>
                    </div>

                    {{-- High-Volume Metal Content --}}
                    <div class="flex-1 space-y-4" x-show="activeTab === 'highvol'" style="display:none">
                        <h3 class="text-xl font-bold text-blue-600">Produksi Metal Volume Tinggi: Stamping Dies & Lini Milling</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">Lini machining khusus untuk pengadaan komponen volume tinggi, menurunkan biaya per unit secara drastis.</p>
                        <ul class="space-y-2.5 text-sm text-gray-700">
                            <li class="flex items-start gap-2.5"><svg class="w-5 h-5 text-green-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg> Mesin stamping kapasitas hingga 200 ton</li>
                            <li class="flex items-start gap-2.5"><svg class="w-5 h-5 text-green-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg> Automatic feeder dan optimasi material</li>
                            <li class="flex items-start gap-2.5"><svg class="w-5 h-5 text-green-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg> Quality Control ketat dengan mesin CMM otomatis</li>
                        </ul>
                        <div class="flex items-center gap-3 pt-2">
                            <a href="{{ route('profile.company') }}" class="px-5 py-2.5 border border-gray-300 rounded-lg text-sm font-bold text-gray-700 bg-white hover:bg-gray-50 transition flex items-center gap-2">
                                Selengkapnya
                                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                            <a href="{{ route('register') }}" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-lg transition flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                Ajukan Penawaran
                            </a>
                        </div>
                    </div>

                    {{-- Product Image --}}
                    <div class="w-64 h-52 rounded-xl overflow-hidden border bg-white flex items-center justify-center shrink-0 shadow-sm">
                        <img src="{{ asset('images/machined_parts.png') }}" alt="Custom machined parts" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>

            {{-- Use Cases Tab Content --}}
            <div x-show="activeTab === 'cases'" style="display:none" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 text-center">
                {{-- Feature 1 --}}
                <div class="space-y-4">
                    <div class="mx-auto w-16 h-16 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center shadow-sm">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <h4 class="font-bold text-lg text-gray-900">Percepat Sourcing</h4>
                    <p class="text-gray-500 text-sm leading-relaxed">Platform penawaran harga instan dan otomatis untuk kebutuhan komponen Anda.</p>
                </div>
                {{-- Feature 2 --}}
                <div class="space-y-4">
                    <div class="mx-auto w-16 h-16 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center shadow-sm">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h4 class="font-bold text-lg text-gray-900">Skalabilitas Tanpa Batas</h4>
                    <p class="text-gray-500 text-sm leading-relaxed">Kapasitas on-demand untuk volume apapun, dari 1 pcs hingga ribuan unit.</p>
                </div>
                {{-- Feature 3 --}}
                <div class="space-y-4">
                    <div class="mx-auto w-16 h-16 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center shadow-sm">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <h4 class="font-bold text-lg text-gray-900">Optimasi Produksi</h4>
                    <p class="text-gray-500 text-sm leading-relaxed">Jaringan manufaktur tersertifikasi untuk memastikan kualitas dan ketepatan waktu.</p>
                </div>
                {{-- Feature 4 --}}
                <div class="space-y-4">
                    <div class="mx-auto w-16 h-16 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center shadow-sm">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <h4 class="font-bold text-lg text-gray-900">Pengiriman Terjamin</h4>
                    <p class="text-gray-500 text-sm leading-relaxed">Tracking digital terintegrasi untuk memantau setiap tahap produksi sampai pengiriman.</p>
                </div>
            </div>

        </div>
    </section>

    {{-- ===================== CASE STUDIES (Blue Section) ===================== --}}
    <section class="py-20 bg-blue-600 text-white px-6">
        <div class="max-w-6xl mx-auto space-y-12">
            <h2 class="text-3xl sm:text-4xl font-extrabold text-center tracking-tight italic">Real Stories, Real Impact</h2>

            {{-- Case Study Grid --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="relative rounded-2xl overflow-hidden h-64 group cursor-pointer">
                    <img src="{{ asset('images/smart_factory.png') }}" class="absolute inset-0 w-full h-full object-cover brightness-50 group-hover:scale-105 transition duration-500" alt="Case study">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
                    <div class="absolute bottom-0 p-6 text-left">
                        <p class="font-bold text-base text-white leading-snug">Klien Otomotif Mengatasi Hambatan Supply Chain dengan Prototipe Presisi</p>
                    </div>
                </div>
                <div class="relative rounded-2xl overflow-hidden h-64 group cursor-pointer">
                    <img src="{{ asset('images/hero_factory.png') }}" class="absolute inset-0 w-full h-full object-cover brightness-50 group-hover:scale-105 transition duration-500" alt="Case study">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
                    <div class="absolute bottom-0 p-6 text-left">
                        <p class="font-bold text-base text-white leading-snug">Perusahaan Elektronik Skalakan Produksi dengan Komponen CNC Custom</p>
                    </div>
                </div>
                <div class="relative rounded-2xl overflow-hidden h-64 group cursor-pointer">
                    <img src="{{ asset('images/quality_inspection.png') }}" class="absolute inset-0 w-full h-full object-cover brightness-50 group-hover:scale-105 transition duration-500" alt="Case study">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
                    <div class="absolute bottom-0 p-6 text-left">
                        <p class="font-bold text-base text-white leading-snug">Laser Tube Cutting Bantu Proyek Besar Pertahanan Nasional</p>
                    </div>
                </div>
            </div>

            {{-- Testimonial Slider --}}
            <div class="bg-white text-gray-800 rounded-2xl p-8 max-w-3xl mx-auto shadow-lg">
                <div class="flex items-center justify-center gap-0.5 text-green-500 text-2xl mb-4">
                    <svg class="w-7 h-7 fill-current" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    <svg class="w-7 h-7 fill-current" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    <svg class="w-7 h-7 fill-current" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    <svg class="w-7 h-7 fill-current" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    <svg class="w-7 h-7 fill-current" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                </div>
                <p class="text-center text-base text-gray-600 leading-relaxed italic">
                    "Griya Alam Mulia secara konsisten menghasilkan komponen aluminium presisi tinggi ke lini perakitan kami tepat waktu. Sistem tracking digital mereka membantu kami mengoordinasikan produksi dengan visibilitas sempurna."
                </p>
                <div class="text-center mt-6">
                    <span class="block font-bold text-gray-900 text-base">Devananda M.</span>
                    <span class="block text-sm text-gray-400 font-medium mt-0.5">Procurement Manager, PT Sinar Presisi</span>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================== FEATURE CARDS (3 columns) ===================== --}}
    <section class="py-16 bg-gray-50 px-6 border-b">
        <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="relative rounded-2xl overflow-hidden h-52 group cursor-pointer">
                <img src="{{ asset('images/machined_components.png') }}" class="absolute inset-0 w-full h-full object-cover brightness-50 group-hover:brightness-[0.35] transition" alt="Partner Network">
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                <div class="absolute bottom-0 p-6 text-left text-white">
                    <h4 class="font-bold text-lg">Partner Network</h4>
                    <p class="text-sm text-gray-200 mt-1">Bergabunglah dengan jaringan supplier kami dan akses permintaan manufaktur baru setiap hari.</p>
                </div>
            </div>
            <div class="relative rounded-2xl overflow-hidden h-52 group cursor-pointer">
                <img src="{{ asset('images/hero_factory.png') }}" class="absolute inset-0 w-full h-full object-cover brightness-50 group-hover:brightness-[0.35] transition" alt="Enterprise Solutions">
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                <div class="absolute bottom-0 p-6 text-left text-white">
                    <h4 class="font-bold text-lg">Enterprise Solutions</h4>
                    <p class="text-sm text-gray-200 mt-1">Akselerasi produksi dan skalakan kapasitas dengan dukungan tim engineering khusus.</p>
                </div>
            </div>
            <div class="relative rounded-2xl overflow-hidden h-52 group cursor-pointer">
                <img src="{{ asset('images/machined_parts.png') }}" class="absolute inset-0 w-full h-full object-cover brightness-50 group-hover:brightness-[0.35] transition" alt="Injection Molding Services">
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                <div class="absolute bottom-0 p-6 text-left text-white">
                    <h4 class="font-bold text-lg">Injection Molding Services</h4>
                    <p class="text-sm text-gray-200 mt-1">Validasi dan skalakan desain Anda dengan laporan analisis validasi tooling.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================== NEWS AND VIEWS ===================== --}}
    <section class="py-20 bg-white px-6 border-b">
        <div class="max-w-6xl mx-auto space-y-12">
            <h2 class="text-3xl font-extrabold text-center text-gray-900 tracking-tight">News and Views</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @forelse($articles as $article)
                    <article class="bg-white border border-gray-200 rounded-xl overflow-hidden hover:shadow-lg transition flex flex-col h-full">
                        @if($article->image_path)
                            <div class="h-48 overflow-hidden bg-gray-100">
                                <img src="{{ asset('storage/'.$article->image_path) }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
                            </div>
                        @else
                            <div class="h-48 bg-blue-600 flex items-center justify-center">
                                <span class="text-white font-bold text-lg uppercase tracking-wider">{{ $article->category ?? 'ARTIKEL' }}</span>
                            </div>
                        @endif
                        <div class="p-6 flex-1 flex flex-col">
                            <h4 class="font-bold text-gray-900 text-base leading-snug line-clamp-2 hover:text-blue-600 transition">
                                <a href="{{ route('article.show', $article->slug) }}">{{ $article->title }}</a>
                            </h4>
                            <p class="text-gray-400 text-sm mt-2">{{ $article->created_at->format('M Y') }}</p>
                        </div>
                    </article>
                @empty
                    <div class="col-span-3 text-center py-16 text-gray-400 text-base">
                        Tidak ada artikel rilis saat ini.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- ===================== GET IN TOUCH ===================== --}}
    <section id="contact" class="py-20 bg-gray-900 text-white px-6">
        <div class="max-w-6xl mx-auto">
            <h2 class="text-3xl sm:text-4xl font-extrabold text-center mb-3 tracking-tight">Get In Touch</h2>
            <p class="text-gray-400 text-base text-center max-w-xl mx-auto mb-12">
                Siap memulai proyek manufaktur berikutnya? Tim kami siap membantu penawaran harga, pertanyaan teknis, dan solusi custom.
            </p>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
                {{-- Left: Contact Info --}}
                <div class="space-y-8">
                    <div class="flex items-center gap-5">
                        <div class="w-14 h-14 rounded-full bg-gray-800 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-lg text-white">Phone</h4>
                            <p class="text-blue-400 text-base">+62 812-3456-7890</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-5">
                        <div class="w-14 h-14 rounded-full bg-gray-800 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-lg text-white">Email</h4>
                            <p class="text-blue-400 text-base">hello@griyaalammulia.co.id</p>
                        </div>
                    </div>
                </div>

                {{-- Right: Contact Form --}}
                <div class="bg-white text-gray-800 rounded-xl p-8 shadow-lg">
                    <form action="#" class="space-y-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">* Company Email Address</label>
                            <input type="email" required class="block w-full rounded-md border-gray-300 text-base focus:ring-blue-500 focus:border-blue-500 py-2.5" placeholder="name@company.com">
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1"><span class="text-red-500">*</span> First Name</label>
                                <input type="text" required class="block w-full rounded-md border-gray-300 text-base focus:ring-blue-500 focus:border-blue-500 py-2.5">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1"><span class="text-red-500">*</span> Last Name</label>
                                <input type="text" required class="block w-full rounded-md border-gray-300 text-base focus:ring-blue-500 focus:border-blue-500 py-2.5">
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">* Company Name</label>
                                <input type="text" required class="block w-full rounded-md border-gray-300 text-base focus:ring-blue-500 focus:border-blue-500 py-2.5">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Job Title <span class="text-gray-400">(optional)</span></label>
                                <input type="text" class="block w-full rounded-md border-gray-300 text-base focus:ring-blue-500 focus:border-blue-500 py-2.5">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">* Phone Number</label>
                            <input type="text" required class="block w-full rounded-md border-gray-300 text-base focus:ring-blue-500 focus:border-blue-500 py-2.5" placeholder="+62">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">* Message</label>
                            <textarea rows="4" required class="block w-full rounded-md border-gray-300 text-base focus:ring-blue-500 focus:border-blue-500" placeholder="Jelaskan kebutuhan manufaktur Anda..."></textarea>
                        </div>
                        <button type="submit" class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-md text-base transition">
                            Submit
                        </button>
                        <p class="text-xs text-gray-400 leading-relaxed">
                            Dengan memasukkan informasi kontak Anda, Anda menyetujui untuk menerima komunikasi email tentang produk dan layanan CV Griya Alam Mulia.
                            <a href="#" class="text-blue-600 font-semibold hover:underline">Privacy Policy</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================== FOOTER ===================== --}}
    <footer class="bg-gray-950 text-gray-400 py-12 px-6 border-t border-gray-800">
        <div class="max-w-6xl mx-auto grid grid-cols-2 md:grid-cols-4 gap-8">
            <div class="space-y-4 col-span-2 md:col-span-1">
                <div class="flex items-center gap-1">
                    <span class="text-blue-500 text-xl font-black">G</span>
                    <span class="text-white text-lg font-bold">riya Alam Mulia</span>
                </div>
                <p class="text-sm text-gray-500 leading-relaxed">
                    E-CRM & Portal Manufaktur Presisi B2B/B2C. Powered by CV Griya Alam Mulia.
                </p>
            </div>
            <div>
                <h4 class="text-white font-bold text-sm mb-4">Layanan</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="#services" class="hover:text-white transition">CNC Machining</a></li>
                    <li><a href="#services" class="hover:text-white transition">3D Printing</a></li>
                    <li><a href="#services" class="hover:text-white transition">Sheet Metal</a></li>
                    <li><a href="#services" class="hover:text-white transition">Injection Molding</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-bold text-sm mb-4">Akses Portal</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('register') }}" class="hover:text-white transition">Daftar Perusahaan (B2B)</a></li>
                    <li><a href="{{ route('register') }}" class="hover:text-white transition">Daftar Perorangan (B2C)</a></li>
                    <li><a href="{{ route('register') }}" class="hover:text-white transition">Jadi Supplier</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-white transition">Login</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-bold text-sm mb-4">Kontak</h4>
                <p class="text-sm text-gray-500 leading-relaxed">
                    Griya Alam Sentosa, Cileungsi, Bogor, Jawa Barat, Indonesia.
                </p>
                <p class="text-blue-400 text-sm mt-2">hello@griyaalammulia.co.id</p>
            </div>
        </div>
        <div class="max-w-6xl mx-auto pt-8 mt-8 border-t border-gray-800 text-center text-sm text-gray-600">
            &copy; {{ date('Y') }} CV Griya Alam Mulia. All Rights Reserved. Universitas Udayana Project.
        </div>
    </footer>

    {{-- ===================== FLOATING CHAT WIDGET ===================== --}}
    <div x-data="{ 
            chatOpen: false, 
            waNumber: '+6281234567890',
            messages: [
                { sender: 'bot', text: 'Halo! Terima kasih telah mengunjungi portal E-CRM CV Griya Alam Mulia. Ada yang bisa kami bantu?' }
            ],
            faqs: [
                { q: 'Bagaimana cara mendaftar akun B2B?', a: 'Untuk mendaftar, Anda bisa klik tombol <b>Ajukan Penawaran</b> atau menu <b>Daftar</b> di pojok kanan atas, lalu pilih opsi <b>Perusahaan (B2B)</b>.' },
                { q: 'Format file desain apa saja yang didukung?', a: 'Kami mendukung format desain 2D dan 3D standar industri seperti <b>PDF, DWG, DXF, IGES, dan STEP</b>.' },
                { q: 'Berapa lama proses review gambar RFQ?', a: 'Proses review engineering dan pembuatan penawaran harga (Quotation) maksimal memakan waktu <b>24 Jam kerja</b>.' }
            ],
            isTyping: false,
            askFaq(faq) {
                this.messages.push({ sender: 'user', text: faq.q });
                this.isTyping = true;
                this.scrollToBottom();
                
                setTimeout(() => {
                    this.isTyping = false;
                    this.messages.push({ 
                        sender: 'bot', 
                        text: faq.a + '<br><br><span class=\'block mt-2 pt-2 border-t border-gray-200 text-xs text-gray-500\'>Untuk bantuan lebih lanjut, hubungi WA kami: <br><strong class=\'text-blue-700\'>' + this.waNumber + '</strong></span>' 
                    });
                    this.scrollToBottom();
                }, 800);
            },
            scrollToBottom() {
                this.$nextTick(() => {
                    let chatBody = document.getElementById('chatBody');
                    if (chatBody) {
                        chatBody.scrollTop = chatBody.scrollHeight;
                    }
                });
            }
        }" 
        class="fixed bottom-6 right-6 z-[9999]">
        {{-- Chat Panel --}}
        <div
            x-show="chatOpen"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-4 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 scale-95"
            @click.outside="chatOpen = false"
            style="display: none; position: absolute; bottom: 72px; right: 0; width: 380px; max-width: calc(100vw - 2rem);"
            class="bg-white rounded-2xl shadow-2xl border border-gray-200 overflow-hidden"
        >
            {{-- Chat Header --}}
            <div class="bg-blue-600 text-white px-5 py-4 flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center font-bold text-base">CS</div>
                <div class="flex-1">
                    <h4 class="font-bold text-base">Customer Services</h4>
                    <p class="text-blue-200 text-sm flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-green-400 inline-block animate-pulse"></span>
                        Online &mdash; Respon rata-rata 5 menit
                    </p>
                </div>
                <button @click="chatOpen = false" class="text-white/60 hover:text-white transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            {{-- Chat Body --}}
            <div id="chatBody" class="p-5 space-y-4 max-h-80 overflow-y-auto bg-gray-50 flex flex-col scroll-smooth">
                <template x-for="(msg, index) in messages" :key="index">
                    <div :class="msg.sender === 'user' ? 'self-end bg-blue-600 text-white rounded-br-none' : 'self-start bg-white border border-gray-200 text-gray-700 rounded-bl-none'"
                         class="max-w-[85%] p-3 rounded-2xl shadow-sm text-sm leading-relaxed"
                         x-html="msg.text">
                    </div>
                </template>
                
                <div x-show="isTyping" class="self-start bg-white border border-gray-200 text-gray-400 p-3 rounded-2xl rounded-bl-none shadow-sm flex items-center gap-1">
                    <span class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-pulse"></span>
                    <span class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-pulse" style="animation-delay: 0.2s"></span>
                    <span class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-pulse" style="animation-delay: 0.4s"></span>
                </div>

                <div class="bg-blue-50/50 border border-blue-100 p-3 rounded-xl w-full mt-4">
                    <span class="font-bold text-blue-800 block mb-2 text-[11px] uppercase tracking-wider">Pertanyaan Populer (FAQ)</span>
                    <div class="space-y-2 flex flex-col items-start w-full">
                        <template x-for="(faq, i) in faqs" :key="i">
                            <button @click="askFaq(faq)" class="text-left w-full text-xs bg-white border border-blue-200 hover:border-blue-500 hover:bg-blue-50 text-blue-700 rounded-lg px-3 py-2 shadow-sm transition flex justify-between items-center gap-2">
                                <span x-text="faq.q"></span>
                                <svg class="w-3 h-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </button>
                        </template>
                    </div>
                </div>
            </div>
            {{-- Chat Footer --}}
            <div class="p-4 bg-white border-t border-gray-100">
                <a href="{{ route('register') }}" class="block w-full text-center py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-lg transition">
                    Daftar Untuk Live Chat
                </a>
            </div>
        </div>

        {{-- Chat Bubble Button --}}
        <button
            @click="chatOpen = !chatOpen"
            class="w-14 h-14 bg-gray-800 hover:bg-gray-700 text-white rounded-full flex items-center justify-center shadow-xl transition-all duration-200 relative"
        >
            <svg x-show="!chatOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
            <svg x-show="chatOpen" style="display:none" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

</body>
</html>
