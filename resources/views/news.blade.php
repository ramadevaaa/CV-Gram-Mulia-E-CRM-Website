<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artikel & Berita - CV Griya Alam Mulia</title>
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
    <main class="flex-grow py-16 px-6 max-w-7xl mx-auto space-y-12">
        <div class="space-y-4 text-center max-w-2xl mx-auto">
            <span class="text-xs font-bold text-[blue-600] uppercase tracking-wider block">BERITA & EDUKASI PABRIK</span>
            <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight">Kanal Artikel & Informasi</h1>
            <p class="text-gray-500 text-sm">Informasi terbaru seputar teknologi permesinan, info stok bahan baku, dan pengumuman operasional pabrik.</p>
        </div>

        <hr class="border-gray-200">

        <!-- Articles Grid -->
        <div class="grid md:grid-cols-3 gap-10">
            @foreach ($articles as $article)
                <article class="bg-white border border-gray-200/60 rounded-2xl overflow-hidden hover:shadow-xl transition duration-300 flex flex-col justify-between hover:-trangray-y-1">
                    @if($article->image_path)
                        <a href="{{ route('article.show', $article->slug) }}">
                            <img src="{{ Storage::url($article->image_path) }}" alt="{{ $article->title }}" class="w-full h-48 object-cover">
                        </a>
                    @else
                        <div class="h-2 bg-gray-100"></div>
                    @endif
                    <div class="p-6 space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="px-2.5 py-1 rounded-md bg-blue-100 text-blue-800 text-[10px] font-bold uppercase tracking-wider">
                                {{ $article->category }}
                            </span>
                            <span class="text-xs text-gray-400 font-medium">{{ $article->created_at->format('d M Y') }}</span>
                        </div>
                        <h3 class=" font-bold text-lg text-gray-900 hover:text-[blue-600] transition">
                            <a href="{{ route('article.show', $article->slug) }}">{{ $article->title }}</a>
                        </h3>
                        <p class="text-gray-500 text-xs leading-relaxed line-clamp-4">
                            {{ Str::limit(strip_tags($article->content), 150) }}
                        </p>
                    </div>
                    <div class="px-6 pb-6 pt-2 border-t border-gray-50 flex items-center">
                        <a href="{{ route('article.show', $article->slug) }}" class="text-xs font-bold text-[blue-600] hover:underline">Baca Selengkapnya</a>
                    </div>
                </article>
            @endforeach
            @if ($articles->isEmpty())
                <div class="col-span-3 text-center py-20 bg-gray-50 border border-dashed rounded-2xl text-gray-400">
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
    <footer class="bg-gray-950 text-gray-400 py-8 px-6 text-center text-xs border-t border-gray-900 mt-12">
        <p>&copy; 2026 CV Griya Alam Mulia. All Rights Reserved.</p>
    </footer>

</body>
</html>
