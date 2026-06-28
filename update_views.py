import re

def update_file(filepath, is_show=False):
    with open(filepath, 'r', encoding='utf-8') as f:
        content = f.read()
    
    # 1. Update fonts
    content = re.sub(
        r'<link href="https://fonts\.googleapis\.com/css2\?family=Outfit.*?rel="stylesheet">',
        '<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">\n    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>',
        content,
        flags=re.DOTALL
    )
    
    # 2. Update styles
    content = re.sub(
        r'<style>.*?</style>',
        "<style>\n        * { font-family: 'Inter', system-ui, -apple-system, sans-serif; }\n    </style>",
        content,
        flags=re.DOTALL
    )
    
    # 3. Update body classes
    content = content.replace('bg-gray-50 text-slate-800 antialiased', 'bg-white text-gray-900 antialiased')
    
    # 4. Update Header
    old_header_pattern = r'<!-- Header Navbar -->.*?</header>'
    
    if is_show:
        new_header = '''<!-- Header Navbar -->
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
    </header>'''
    else:
        new_header = '''<!-- Header Navbar -->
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
    </header>'''

    content = re.sub(old_header_pattern, new_header, content, flags=re.DOTALL)
    
    # 5. Global replacements
    content = content.replace('slate', 'gray')
    content = content.replace('font-heading', '')
    content = content.replace('#004B87', 'blue-600')
    
    with open(filepath, 'w', encoding='utf-8') as f:
        f.write(content)

update_file('c:/Users/ramad/CV_GRAM_MULIA/laravel/resources/views/news.blade.php', False)
update_file('c:/Users/ramad/CV_GRAM_MULIA/laravel/resources/views/article-show.blade.php', True)

print("Updated both files.")
