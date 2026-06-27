<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artikel & Berita - CV Griya Alam Mulia</title>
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
    <main class="flex-grow py-16 px-6 max-w-7xl mx-auto space-y-12">
        <div class="space-y-4 text-center max-w-2xl mx-auto">
            <span class="text-xs font-bold text-[#004B87] uppercase tracking-wider block">BERITA & EDUKASI PABRIK</span>
            <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight">Kanal Artikel & Informasi</h1>
            <p class="text-slate-500 text-sm">Informasi terbaru seputar teknologi permesinan, info stok bahan baku, dan pengumuman operasional pabrik.</p>
        </div>

        <hr class="border-slate-200">

        <!-- Articles Grid -->
        <div class="grid md:grid-cols-3 gap-10">
            @foreach ($articles as $article)
                <article class="bg-white border border-slate-200/60 rounded-2xl overflow-hidden hover:shadow-xl transition duration-300 flex flex-col justify-between hover:-translate-y-1">
                    <div class="p-6 space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="px-2.5 py-1 rounded-md bg-blue-100 text-blue-800 text-[10px] font-bold uppercase tracking-wider">
                                {{ $article->category }}
                            </span>
                            <span class="text-xs text-slate-400 font-medium">{{ $article->created_at->format('d M Y') }}</span>
                        </div>
                        <h3 class="font-heading font-bold text-lg text-slate-900 hover:text-[#004B87] transition">
                            <a href="{{ route('article.show', $article->slug) }}">{{ $article->title }}</a>
                        </h3>
                        <p class="text-slate-500 text-xs leading-relaxed line-clamp-4">
                            {{ Str::limit(strip_tags($article->content), 150) }}
                        </p>
                    </div>
                    <div class="px-6 pb-6 pt-2 border-t border-slate-50 flex items-center">
                        <a href="{{ route('article.show', $article->slug) }}" class="text-xs font-bold text-[#004B87] hover:underline">Baca Selengkapnya</a>
                    </div>
                </article>
            @endforeach
            @if ($articles->isEmpty())
                <div class="col-span-3 text-center py-20 bg-slate-50 border border-dashed rounded-2xl text-slate-400">
                    Belum ada artikel berita yang dipublikasikan.
                </div>
            @endif
        </div>

        <!-- Pagination -->
        <div class="pt-6">
            {{ $articles->links() }}
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-slate-950 text-slate-400 py-8 px-6 text-center text-xs border-t border-slate-900 mt-12">
        <p>&copy; 2026 CV Griya Alam Mulia. All Rights Reserved.</p>
    </footer>

</body>
</html>
