<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $query = Article::orderByDesc('published_at')->latest('id');

        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%")
                    ->orWhere('author_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status') && $request->query('status') !== 'all') {
            $query->where('status', $request->query('status'));
        }

        if ($request->filled('category') && $request->query('category') !== 'all') {
            $query->where('category', $request->query('category'));
        }

        $articles = $query->paginate(10)->withQueryString();

        return view('admin.articles.index', compact('articles'));
    }

    public function create()
    {
        return view('admin.articles.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateArticle($request);

        $article = new Article;
        $this->fillAndSaveArticle($article, $request, $validated);

        return redirect()->route('admin.articles.index')
            ->with('success', "Artikel '{$article->title}' berhasil ditambahkan.");
    }

    public function edit(Article $article)
    {
        return view('admin.articles.edit', compact('article'));
    }

    public function update(Request $request, Article $article)
    {
        $validated = $this->validateArticle($request, $article->id);

        $this->fillAndSaveArticle($article, $request, $validated);

        return redirect()->route('admin.articles.index')
            ->with('success', "Artikel '{$article->title}' berhasil diperbarui.");
    }

    public function destroy(Article $article)
    {
        if (
            ! empty($article->featured_image)
            && ! str_starts_with($article->featured_image, 'http')
            && Storage::disk('public')->exists($article->featured_image)
        ) {
            Storage::disk('public')->delete($article->featured_image);
        }

        $title = $article->title;
        $article->delete();

        return redirect()->route('admin.articles.index')
            ->with('success', "Artikel '{$title}' telah dihapus.");
    }

    private function validateArticle(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:articles,slug'.($ignoreId ? ','.$ignoreId : ''),
            'category' => 'required|string|max:100',
            'author_name' => 'nullable|string|max:100',
            'excerpt' => 'nullable|string|max:600',
            'content' => 'required|string',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'image_url_input' => 'nullable|url|max:500',
            'status' => 'required|in:published,draft',
            'published_at' => 'nullable|date',
            'is_featured' => 'nullable|boolean',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:500',
        ]);
    }

    private function fillAndSaveArticle(Article $article, Request $request, array $validated): void
    {
        if ($request->hasFile('image_file')) {
            if (
                ! empty($article->featured_image)
                && ! str_starts_with($article->featured_image, 'http')
                && Storage::disk('public')->exists($article->featured_image)
            ) {
                Storage::disk('public')->delete($article->featured_image);
            }
            $article->featured_image = $request->file('image_file')->store('blog-images', 'public');
        } elseif (! empty($validated['image_url_input'])) {
            $article->featured_image = $validated['image_url_input'];
        }

        $article->title = $validated['title'];
        $article->slug = ! empty($validated['slug'])
            ? Str::slug($validated['slug'])
            : ($article->exists ? $article->slug : Article::generateUniqueSlug($validated['title']));

        $article->category = $validated['category'];
        $article->author_name = ! empty($validated['author_name']) ? $validated['author_name'] : 'Admin K-Space';
        $article->excerpt = ! empty($validated['excerpt'])
            ? $validated['excerpt']
            : Str::limit(trim(strip_tags($validated['content'])), 180);
        $article->content = $validated['content'];
        $article->status = $validated['status'];
        $article->is_featured = $request->boolean('is_featured');

        if (! empty($validated['published_at'])) {
            $article->published_at = $validated['published_at'];
        } elseif ($validated['status'] === 'published' && empty($article->published_at)) {
            $article->published_at = now();
        }

        $article->meta_title = $validated['meta_title'] ?? null;
        $article->meta_description = $validated['meta_description'] ?? null;
        $article->meta_keywords = $validated['meta_keywords'] ?? null;

        $article->save();
    }
}
