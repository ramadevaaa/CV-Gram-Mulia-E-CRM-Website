<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-slate-800 leading-tight">
                {{ __('Edit Artikel') }}
            </h2>
            <a href="{{ route('admin.articles') }}" class="text-xs text-slate-500 hover:text-slate-700 font-bold inline-flex items-center gap-1">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke Daftar
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white border rounded-2xl shadow-sm p-6">
                <form action="{{ route('admin.articles.update', $article->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase">Judul Artikel / Pengumuman</label>
                        <input type="text" name="title" required value="{{ $article->title }}" class="mt-1 block w-full rounded-xl border-slate-200 text-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase">Gambar Cover</label>
                        @if($article->image_path)
                            <div class="mt-2 mb-2">
                                <img src="{{ Storage::url($article->image_path) }}" alt="Cover" class="h-32 w-auto rounded-lg object-cover">
                            </div>
                        @endif
                        <input type="file" name="image" accept="image/*" class="mt-1 block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        <p class="text-[10px] text-slate-500 mt-1">Biarkan kosong jika tidak ingin mengubah gambar.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 uppercase">Kategori</label>
                            <select name="category" required class="mt-1 block w-full rounded-xl border-slate-200 text-sm focus:ring-blue-500 focus:border-blue-500">
                                <option value="News" {{ $article->category === 'News' ? 'selected' : '' }}>News (Berita)</option>
                                <option value="Article" {{ $article->category === 'Article' ? 'selected' : '' }}>Article (Edukasi / Artikel Teknik)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 uppercase">Status Publikasi</label>
                            <select name="is_published" required class="mt-1 block w-full rounded-xl border-slate-200 text-sm focus:ring-blue-500 focus:border-blue-500">
                                <option value="1" {{ $article->is_published ? 'selected' : '' }}>Publish Langsung (Dapat dilihat publik)</option>
                                <option value="0" {{ !$article->is_published ? 'selected' : '' }}>Draft (Simpan internal)</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase">Konten Artikel</label>
                        <textarea name="content" rows="8" required class="mt-1 block w-full rounded-xl border-slate-200 text-sm focus:ring-blue-500 focus:border-blue-500">{{ $article->content }}</textarea>
                    </div>

                    <button type="submit" class="w-full py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-bold rounded-xl text-xs uppercase tracking-wider transition">
                        Perbarui Artikel
                    </button>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>
