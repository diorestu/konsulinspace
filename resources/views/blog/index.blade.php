@extends('layouts.app')

@section('title', 'Blog & Artikel Bisnis - KonsulinSpace BSD, Tangerang')
@section('meta_description', 'Baca artikel, panduan pendirian PT/CV, tips Virtual Office resmi PKP, dan wawasan produktivitas kerja dari KonsulinSpace di Greenwich Business Park, BSD City.')
@section('meta_keywords', 'blog konsulinspace, artikel virtual office BSD, panduan pendirian PT Tangerang, tips bisnis BSD City, private office artikel')

@section('content')

<!-- Header Banner -->
<section class="bg-[#050820] text-white py-14 sm:py-16 border-b-2 border-[#d49f4a]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-[#001845] border border-[#d49f4a]/50 text-[#f7c666] tracking-wide mb-3">
                Wawasan &amp; Panduan Bisnis
            </span>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">
                Blog &amp; Artikel KonsulinSpace
            </h1>
            <p class="text-sm sm:text-base text-slate-300 mt-3 leading-relaxed">
                Panduan legalitas perusahaan, strategi pemilihan Virtual Office &amp; Private Office, serta inspirasi produktivitas tim modern di BSD City.
            </p>
        </div>
    </div>
</section>

<!-- Filter & Search Toolbar -->
<section class="py-4 md:py-6 bg-white border-b border-slate-200 md:sticky md:top-[88px] z-30 shadow-xs">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <!-- Category Filter -->
            <div class="flex items-center gap-1.5 overflow-x-auto pb-1 md:pb-0 scrollbar-none text-xs">
                <a href="{{ route('blog.index', ['category' => 'all']) }}" class="px-3.5 py-2 rounded-xl font-medium transition shrink-0 {{ ($selectedCategory ?? 'all') === 'all' ? 'bg-[#001845] text-[#f7c666] border border-[#d49f4a]/50 shadow-xs' : 'bg-slate-100 text-slate-600 hover:text-[#050820] hover:bg-[#fdf8ee]' }}">
                    Semua Artikel
                </a>
                @foreach($categories as $category)
                <a href="{{ route('blog.index', ['category' => $category]) }}" class="px-3.5 py-2 rounded-xl font-medium transition shrink-0 {{ ($selectedCategory ?? '') === $category ? 'bg-[#001845] text-[#f7c666] border border-[#d49f4a]/50 shadow-xs' : 'bg-slate-100 text-slate-600 hover:text-[#050820] hover:bg-[#fdf8ee]' }}">
                    {{ $category }}
                </a>
                @endforeach
            </div>

            <!-- Search Input -->
            <form action="{{ route('blog.index') }}" method="GET" class="w-full md:w-72 relative">
                @if(($selectedCategory ?? 'all') !== 'all')
                <input type="hidden" name="category" value="{{ $selectedCategory }}">
                @endif
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari artikel..." class="w-full pl-9 pr-4 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#d49f4a]/40 focus:border-[#d49f4a] outline-none">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </form>
        </div>
    </div>
</section>

<!-- Articles Grid -->
<section class="py-16 bg-slate-50 min-h-[60vh]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
            @forelse($articles as $article)
            <article class="bg-white rounded-2xl overflow-hidden border border-slate-200/90 hover:border-[#d49f4a]/70 shadow-xs hover:shadow-lg transition-all duration-200 flex flex-col group">
                <a href="{{ route('blog.show', $article->slug) }}" class="relative aspect-[16/10] overflow-hidden bg-slate-900 block">
                    <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="w-full h-full object-cover group-hover:scale-102 transition-transform duration-300">
                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[11px] font-bold bg-[#050820]/85 border border-[#d49f4a]/40 backdrop-blur-xs text-[#f7c666]">
                        {{ $article->category }}
                    </span>
                    @if($article->is_featured)
                    <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full text-[10px] font-bold bg-[#d49f4a] text-[#050820] shadow-xs">
                        Pilihan
                    </span>
                    @endif
                </a>

                <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
                    <div>
                        <div class="flex items-center gap-2 text-[11px] text-slate-400 font-medium mb-2">
                            <span>{{ $article->formatted_published_date }}</span>
                            <span>&bull;</span>
                            <span>{{ $article->reading_time }} mnt baca</span>
                        </div>
                        <h2 class="text-lg font-bold text-[#050820] leading-snug group-hover:text-[#9a6922] transition line-clamp-2">
                            <a href="{{ route('blog.show', $article->slug) }}">
                                {{ $article->title }}
                            </a>
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-500 mt-2.5 leading-relaxed text-justify line-clamp-3">
                            {{ $article->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($article->content), 140) }}
                        </p>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="font-medium text-slate-600 truncate">{{ $article->author_name }}</span>
                        <a href="{{ route('blog.show', $article->slug) }}" class="inline-flex items-center gap-1 font-bold text-[#001845] hover:text-[#9a6922] transition shrink-0">
                            <span>Baca Selengkapnya</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>
            </article>
            @empty
            <div class="col-span-full py-16 text-center bg-white rounded-3xl border border-slate-200">
                <svg class="w-12 h-12 mx-auto text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                <p class="text-base font-bold text-slate-800 mt-3">Belum ada artikel yang ditemukan</p>
                <p class="text-xs text-slate-500 mt-1">Coba ubah kata kunci pencarian atau pilih kategori artikel lainnya.</p>
                @if(request('search') || ($selectedCategory ?? 'all') !== 'all')
                <a href="{{ route('blog.index') }}" class="inline-block mt-4 px-4 py-2 rounded-xl bg-[#001845] hover:bg-[#050820] border border-[#d49f4a]/50 text-white text-xs font-semibold">
                    Tampilkan Semua Artikel
                </a>
                @endif
            </div>
            @endforelse
        </div>

        @if($articles->hasPages())
        <div class="mt-10">
            {{ $articles->links() }}
        </div>
        @endif
    </div>
</section>

@endsection
