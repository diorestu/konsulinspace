<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageSeo;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PageSeoController extends Controller
{
    public function index()
    {
        PageSeo::ensureDefaults();
        $pages = PageSeo::orderBy('id')->get();

        return view('admin.seo.index', compact('pages'));
    }

    public function edit(PageSeo $pageSeo)
    {
        return view('admin.seo.edit', compact('pageSeo'));
    }

    public function update(Request $request, PageSeo $pageSeo)
    {
        $validated = $request->validate([
            'focus_keyword' => 'nullable|string|max:255',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:500',
            'og_title' => 'nullable|string|max:255',
            'og_description' => 'nullable|string|max:500',
            'og_image' => 'nullable|url|max:500',
            'robots' => ['required', Rule::in(['index, follow', 'noindex, follow', 'index, nofollow', 'noindex, nofollow'])],
            'canonical_url' => 'nullable|url|max:500',
        ]);

        $pageSeo->update($validated);

        return redirect()
            ->route('admin.seo.edit', $pageSeo)
            ->with('success', "Pengaturan SEO untuk halaman '{$pageSeo->page_label}' berhasil diperbarui.");
    }
}
