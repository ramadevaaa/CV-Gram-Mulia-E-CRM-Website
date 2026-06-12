<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil 3 artikel/berita terbaru yang dipublikasikan
        $articles = Article::where('is_published', true)
                            ->orderBy('created_at', 'desc')
                            ->take(3)
                            ->get();

        return view('home', compact('articles'));
    }

    public function profile()
    {
        return view('profile-company');
    }

    public function news()
    {
        $articles = Article::where('is_published', true)
                            ->orderBy('created_at', 'desc')
                            ->paginate(6);

        return view('news', compact('articles'));
    }

    public function showArticle($slug)
    {
        $article = Article::where('slug', $slug)
                          ->where('is_published', true)
                          ->firstOrFail();

        return view('article-show', compact('article'));
    }
}
