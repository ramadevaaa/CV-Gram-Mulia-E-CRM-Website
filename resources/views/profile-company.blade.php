<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Perusahaan - CV Griya Alam Mulia</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        h1, h2, h3, .font-heading { font-family: 'Outfit', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-slate-800 antialiased min-h-screen flex flex-col">

    <!-- Header Navbar -->
    <header class="bg-white border-b border-slate-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <a href="/" class="flex items-center gap-3">
                <span class="w-10 h-10 rounded-xl bg-[#004B87] flex items-center justify-center text-white font-extrabold text-xl">G</span>
                <div>
                    <span class="font-heading font-extrabold text-lg text-slate-900 tracking-tight block leading-none">CV Griya Alam Mulia</span>
                    <span class="text-[10px] text-[#004B87] font-semibold uppercase tracking-wider block mt-1">E-CRM Manufacturing Portal</span>
                </div>
            </a>
            <div class="flex items-center gap-4">
                <a href="/" class="text-slate-600 hover:text-[#004B87] text-sm font-semibold transition inline-flex items-center gap-1">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </header>

    <!-- Content -->
    <main class="flex-grow py-16 px-6 max-w-4xl mx-auto space-y-12">
        <div class="space-y-4">
            <span class="text-xs font-bold text-[#004B87] uppercase tracking-wider block">TENTANG KAMI</span>
            <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight">Profil Resmi CV Griya Alam Mulia</h1>
            <p class="text-slate-500 text-sm">Menyediakan solusi manufaktur cetakan logam dan permesinan presisi tinggi sejak 2018.</p>
        </div>

        <hr class="border-slate-200">

        <!-- History -->
        <section class="space-y-4">
            <h2 class="text-2xl font-bold text-slate-900">Sejarah & Filosofi Perusahaan</h2>
            <p class="text-slate-600 leading-relaxed text-sm">
                CV Griya Alam Mulia didirikan dengan tujuan memberikan pelayanan fabrikasi metal forming, dies, jig, dan fixture terbaik bagi sektor industri manufaktur komponen di Indonesia. Berlokasi di Cileungsi, Bogor, kami telah dipercaya oleh berbagai perusahaan tier-1 dan tier-2 otomotif serta manufaktur umum dalam menyuplai kebutuhan suku cadang cetakan logam presisi.
            </p>
            <p class="text-slate-600 leading-relaxed text-sm">
                Kami menjunjung tinggi integritas, ketepatan waktu pengiriman (*On-Time Delivery*), serta standar kualitas ketat yang diuji melalui sistem penyaringan QC berlapis untuk memastikan setiap suku cadang bebas dari cacat produksi.
            </p>
        </section>

        <!-- Vision Mission -->
        <section class="grid md:grid-cols-2 gap-8 pt-4">
            <div class="bg-white border p-6 rounded-2xl space-y-3 shadow-sm">
                <h3 class="font-heading font-bold text-lg text-[#004B87]">Visi Kami</h3>
                <p class="text-slate-600 text-xs leading-relaxed">
                    Menjadi mitra strategis industri manufaktur logam nasional yang unggul dalam hal inovasi digital, kecepatan pengiriman, dan keakuratan dimensi produk.
                </p>
            </div>
            <div class="bg-white border p-6 rounded-2xl space-y-3 shadow-sm">
                <h3 class="font-heading font-bold text-lg text-[#004B87]">Misi Kami</h3>
                <ul class="list-disc pl-4 text-slate-600 text-xs space-y-1">
                    <li>Menggunakan permesinan stamping dan pembentukan logam termutakhir.</li>
                    <li>Meningkatkan kepuasan mitra bisnis melalui layanan E-CRM transparan.</li>
                    <li>Menyediakan ekosistem logistik rantai pasok material yang sehat bersama supplier lokal.</li>
                </ul>
            </div>
        </section>

        <!-- Company Legal Info -->
        <section class="space-y-4">
            <h2 class="text-2xl font-bold text-slate-900">Legalitas & Informasi Badan Usaha</h2>
            <div class="bg-white border rounded-2xl p-6 shadow-sm overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <tbody>
                        <tr class="border-b"><th class="py-3 font-semibold text-slate-500 w-1/3">Nama Badan Usaha</th><td class="py-3 text-slate-900 font-semibold">CV Griya Alam Mulia</td></tr>
                        <tr class="border-b"><th class="py-3 font-semibold text-slate-500">Bentuk Hukum</th><td class="py-3 text-slate-900">Commanditaire Vennootschap (CV)</td></tr>
                        <tr class="border-b"><th class="py-3 font-semibold text-slate-500">Sektor Industri</th><td class="py-3 text-slate-900">Fabrikasi Komponen Logam & Metal Stamping</td></tr>
                        <tr class="border-b"><th class="py-3 font-semibold text-slate-500">Lokasi Kantor & Workshop</th><td class="py-3 text-slate-900">Perumahan Griya Alam Sentosa, Jl. Durian V Blok I 15 No. 20, Cileungsi, Bogor, Jawa Barat.</td></tr>
                        <tr><th class="py-3 font-semibold text-slate-500">Hubungan Kontak Resmi</th><td class="py-3 text-slate-900">info@griyaalammulia.test / +62 812-3456-7890</td></tr>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-slate-950 text-slate-400 py-8 px-6 text-center text-xs border-t border-slate-900 mt-12">
        <p>&copy; 2026 CV Griya Alam Mulia. All Rights Reserved.</p>
    </footer>

</body>
</html>
