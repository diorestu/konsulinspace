@extends('layouts.admin')

@section('title', 'Kelola Artikel Blog')
@section('page_title', 'Kelola Artikel Blog')
@section('page_subtitle', 'Tulis, edit, dan publikasikan artikel bisnis, panduan legalitas, dan berita KonsulinSpace')

@section('topbar_actions')
<a href="{{ route('admin.articles.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#001845] border border-[#d49f4a]/50 text-white text-xs font-semibold hover:bg-[#050820] transition shadow-sm shadow-[#050820]/20">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
    <span>Tulis Artikel Baru</span>
</a>
@endsection

@section('content')
<div class="space-y-6">

    <!-- Filters & Search Toolbar -->
    <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 shadow-xs">
        <form method="GET" action="{{ route('admin.articles.index') }}" class="flex flex-col md:flex-row gap-3 items-center justify-between">
            <div class="w-full md:w-80 relative">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul, ringkasan, atau penulis..." class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#d49f4a]/40 focus:border-[#001845] outline-none">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>

            <div class="w-full md:w-auto flex flex-wrap items-center gap-3">
                <div class="w-44">
                    <x-select name="category" onchange="this.form.submit()">
                        <option value="all">Semua Kategori</option>
                        @foreach(\App\Models\Article::CATEGORIES as $cat)
                        <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </x-select>
                </div>

                <div class="w-40">
                    <x-select name="status" onchange="this.form.submit()">
                        <option value="all">Semua Status</option>
                        <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                        <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                    </x-select>
                </div>

                @if(request('search') || request('status') || request('category'))
                <a href="{{ route('admin.articles.index') }}" class="px-3 py-2 rounded-xl text-xs font-medium text-slate-500 hover:text-slate-800 transition">
                    Reset
                </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Articles Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="py-3.5 px-4 sm:px-6">Artikel</th>
                        <th class="py-3.5 px-4">Kategori</th>
                        <th class="py-3.5 px-4">Penulis</th>
                        <th class="py-3.5 px-4">Tgl Publikasi</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4">Pembaca</th>
                        <th class="py-3.5 px-4 sm:px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($articles as $article)
                    <tr class="hover:bg-slate-50/75 transition">
                        <td class="py-4 px-4 sm:px-6">
                            <div class="flex items-center gap-3.5">
                                <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="w-14 h-10 rounded-lg object-cover bg-slate-100 shrink-0 border border-slate-200">
                                <div class="min-w-0 max-w-sm">
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('admin.articles.edit', $article->id) }}" class="font-bold text-slate-900 hover:text-[#9a6922] transition truncate block">
                                            {{ $article->title }}
                                        </a>
                                        @if($article->is_featured)
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#001845] border border-[#d49f4a]/50 text-white shrink-0">Pilihan</span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-slate-400 truncate mt-0.5">/blog/{{ $article->slug }}</p>
                                </div>
                            </div>
                        </td>

                        <td class="py-4 px-4">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-slate-100 text-slate-700">
                                {{ $article->category }}
                            </span>
                        </td>

                        <td class="py-4 px-4 text-xs text-slate-600 font-medium">
                            {{ $article->author_name }}
                        </td>

                        <td class="py-4 px-4 text-xs text-slate-500">
                            {{ $article->formatted_published_date }}
                        </td>

                        <td class="py-4 px-4">
                            @if($article->status === 'published')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                Published
                            </span>
                            @else
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                Draft
                            </span>
                            @endif
                        </td>

                        <td class="py-4 px-4 text-xs font-semibold text-slate-700">
                            {{ number_format($article->views_count) }}x
                        </td>

                        <td class="py-4 px-4 sm:px-6 text-right">
                            <div class="flex items-center justify-end gap-1.5">
                                <a href="{{ route('blog.show', $article->slug) }}" target="_blank" class="p-2 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition" title="Lihat Artikel">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                </a>
                                <a href="{{ route('admin.articles.edit', $article->id) }}" class="p-2 rounded-lg text-slate-500 hover:text-[#9a6922] hover:bg-[#fdf8ee] transition" title="Edit Artikel">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                                <form action="{{ route('admin.articles.destroy', $article->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus artikel ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition" title="Hapus Artikel">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center text-slate-500">
                            <p class="font-semibold">Belum ada artikel blog yang dibuat.</p>
                            <p class="text-xs text-slate-400 mt-1">Klik tombol "Tulis Artikel Baru" untuk mulai membuat konten blog.</p>
                            <div class="mt-4">
                                <a href="{{ route('admin.articles.create') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#001845] border border-[#d49f4a]/50 text-white text-xs font-semibold hover:bg-[#050820] transition">
                                    + Tulis Artikel Baru
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($articles->hasPages())
        <div class="px-6 py-4 border-t border-slate-100">
            {{ $articles->links() }}
        </div>
        @endif
    </div>

</div>
@endsection
