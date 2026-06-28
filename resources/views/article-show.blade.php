<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $article->title }} - CV Griya Alam Mulia</title>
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
                <a href="{{ route('news') }}" class="text-gray-600 hover:text-blue-600 text-sm font-semibold transition inline-flex items-center gap-1">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Kembali ke Berita
                </a>
            </div>
        </div>
    </header>

    <!-- Content -->
    <main class="flex-grow py-16 px-6 max-w-3xl mx-auto space-y-8">
        <div class="space-y-4">
            <div class="flex items-center gap-3">
                <span class="px-2.5 py-1 rounded-md bg-blue-100 text-blue-800 text-[10px] font-bold uppercase tracking-wider">
                    {{ $article->category }}
                </span>
                <span class="text-xs text-gray-400 font-medium">{{ $article->created_at->format('d F Y') }}</span>
            </div>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 tracking-tight leading-tight">
                {{ $article->title }}
            </h1>
        </div>

        @if($article->image_path)
            <div class="w-full">
                <img src="{{ Storage::url($article->image_path) }}" alt="{{ $article->title }}" class="w-full rounded-2xl object-cover border border-gray-200">
            </div>
        @endif

        <hr class="border-gray-200">

        <!-- Article content -->
        <article class="prose prose-gray max-w-none text-gray-600 leading-relaxed text-sm space-y-6">
            {!! nl2br(e($article->content)) !!}
        </article>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-950 text-gray-400 py-8 px-6 text-center text-xs border-t border-gray-900 mt-12">
        <p>&copy; 2026 CV Griya Alam Mulia. All Rights Reserved.</p>
    </footer>

</body>
</html>
