<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $selectedCategory = $request->query('category', 'all');

        $query = Article::published();

        if ($selectedCategory !== 'all' && $selectedCategory !== '') {
            $query->where('category', $selectedCategory);
        }

        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $articles = $query->paginate(9)->withQueryString();

        $categories = Article::where('status', 'published')
            ->distinct()
            ->pluck('category')
            ->filter()
            ->values();

        return view('blog.index', compact('articles', 'categories', 'selectedCategory'));
    }

    public function show(string $slug)
    {
        $query = Article::where('slug', $slug);
        if (! auth()->check()) {
            $query->where('status', 'published');
        }

        $article = $query->firstOrFail();

        if ($article->status === 'published') {
            $article->increment('views_count');
        }

        $relatedArticles = Article::published()
            ->where('id', '!=', $article->id)
            ->take(3)
            ->get();

        return view('blog.show', compact('article', 'relatedArticles'));
    }
}
