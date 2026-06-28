<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Perusahaan - CV Griya Alam Mulia</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', system-ui, -apple-system, sans-serif; }
    </style>
</head>
<body class="bg-white text-gray-900 antialiased min-h-screen flex flex-col">

    <!-- Header Navbar -->
    <header class="sticky top-0 z-40 bg-white border-b border-gray-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
            <a href="/" class="flex items-center gap-1 shrink-0">
                <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
            </a>
            <div class="flex items-center gap-4">
                <a href="/" class="text-gray-600 hover:text-blue-600 text-sm font-semibold transition inline-flex items-center gap-1">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </header>

    <!-- Content -->
    <main class="flex-grow py-16 px-6 max-w-4xl mx-auto space-y-12">
        <div class="space-y-4">
            <span class="text-xs font-bold text-blue-600 uppercase tracking-wider block">TENTANG KAMI</span>
            <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight">Profil Resmi CV Griya Alam Mulia</h1>
            <p class="text-gray-500 text-sm">Menyediakan solusi manufaktur cetakan logam dan permesinan presisi tinggi sejak 2018.</p>
        </div>

        <hr class="border-gray-200">

        <!-- History -->
        <section class="space-y-4">
            <h2 class="text-2xl font-bold text-gray-900">Sejarah & Filosofi Perusahaan</h2>
            <p class="text-gray-600 leading-relaxed text-sm">
                CV Griya Alam Mulia didirikan dengan tujuan memberikan pelayanan fabrikasi metal forming, dies, jig, dan fixture terbaik bagi sektor industri manufaktur komponen di Indonesia. Berlokasi di Cileungsi, Bogor, kami telah dipercaya oleh berbagai perusahaan tier-1 dan tier-2 otomotif serta manufaktur umum dalam menyuplai kebutuhan suku cadang cetakan logam presisi.
            </p>
            <p class="text-gray-600 leading-relaxed text-sm">
                Kami menjunjung tinggi integritas, ketepatan waktu pengiriman (*On-Time Delivery*), serta standar kualitas ketat yang diuji melalui sistem penyaringan QC berlapis untuk memastikan setiap suku cadang bebas dari cacat produksi.
            </p>
        </section>

        <!-- Vision Mission -->
        <section class="grid md:grid-cols-2 gap-8 pt-4">
            <div class="bg-blue-50 border border-blue-100 p-6 rounded-2xl space-y-3 shadow-sm">
                <h3 class="font-bold text-lg text-blue-600">Visi Kami</h3>
                <p class="text-gray-600 text-sm leading-relaxed">
                    Menjadi mitra strategis industri manufaktur logam nasional yang unggul dalam hal inovasi digital, kecepatan pengiriman, dan keakuratan dimensi produk.
                </p>
            </div>
            <div class="bg-blue-50 border border-blue-100 p-6 rounded-2xl space-y-3 shadow-sm">
                <h3 class="font-bold text-lg text-blue-600">Misi Kami</h3>
                <ul class="list-disc pl-4 text-gray-600 text-sm space-y-1">
                    <li>Menggunakan permesinan stamping dan pembentukan logam termutakhir.</li>
                    <li>Meningkatkan kepuasan mitra bisnis melalui layanan E-CRM transparan.</li>
                    <li>Menyediakan ekosistem logistik rantai pasok material yang sehat bersama supplier lokal.</li>
                </ul>
            </div>
        </section>

        <!-- Company Legal Info -->
        <section class="space-y-4">
            <h2 class="text-2xl font-bold text-gray-900">Legalitas & Informasi Badan Usaha</h2>
            <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <tbody>
                        <tr class="border-b border-gray-100"><th class="py-3 font-semibold text-gray-500 w-1/3">Nama Badan Usaha</th><td class="py-3 text-gray-900 font-semibold">CV Griya Alam Mulia</td></tr>
                        <tr class="border-b border-gray-100"><th class="py-3 font-semibold text-gray-500">Bentuk Hukum</th><td class="py-3 text-gray-900">Commanditaire Vennootschap (CV)</td></tr>
                        <tr class="border-b border-gray-100"><th class="py-3 font-semibold text-gray-500">Sektor Industri</th><td class="py-3 text-gray-900">Fabrikasi Komponen Logam & Metal Stamping</td></tr>
                        <tr class="border-b border-gray-100"><th class="py-3 font-semibold text-gray-500">Lokasi Kantor & Workshop</th><td class="py-3 text-gray-900">Perumahan Griya Alam Sentosa, Jl. Durian V Blok I 15 No. 20, Cileungsi, Bogor, Jawa Barat.</td></tr>
                        <tr><th class="py-3 font-semibold text-gray-500">Hubungan Kontak Resmi</th><td class="py-3 text-gray-900">info@griyaalammulia.test / +62 812-3456-7890</td></tr>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-50 text-gray-500 py-8 px-6 text-center text-sm border-t border-gray-200 mt-12">
        <p>&copy; 2026 CV Griya Alam Mulia. All Rights Reserved.</p>
    </footer>

</body>
</html>
