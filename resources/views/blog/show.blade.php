@extends('layouts.app')

@section('title', ($article->meta_title ?: $article->title) . ' - Blog KonsulinSpace')
@section('meta_description', $article->meta_description ?: $article->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($article->content), 155))
@section('meta_keywords', $article->meta_keywords ?: 'blog konsulinspace, virtual office BSD, private office Tangerang, legalitas bisnis')
@section('og_image', $article->image_url)

@section('content')

<!-- Article Header -->
<section class="bg-[#050820] text-white py-12 sm:py-16 border-b-2 border-[#d49f4a]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center gap-2 text-xs text-[#e7af52] font-semibold mb-4">
            <a href="{{ route('blog.index') }}" class="hover:underline inline-flex items-center gap-1">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Blog KonsulinSpace
            </a>
            <span class="text-slate-500">/</span>
            <a href="{{ route('blog.index', ['category' => $article->category]) }}" class="px-2.5 py-0.5 rounded-full bg-[#001845] border border-[#d49f4a]/50 text-[#f7c666]">
                {{ $article->category }}
            </a>
            @if($article->status === 'draft')
            <span class="px-2.5 py-0.5 rounded-full bg-amber-500/20 border border-amber-400 text-amber-300">
                Draft Preview
            </span>
            @endif
        </div>

        <h1 class="text-2xl sm:text-4xl font-extrabold tracking-tight leading-tight">
            {{ $article->title }}
        </h1>

        <div class="mt-5 flex flex-wrap items-center gap-4 text-xs sm:text-sm text-slate-300">
            <div class="flex items-center gap-2">
                <div class="w-7 h-7 rounded-full bg-[#d49f4a] flex items-center justify-center text-[#050820] font-bold text-xs">
                    {{ strtoupper(substr($article->author_name, 0, 1)) }}
                </div>
                <span class="font-medium text-white">{{ $article->author_name }}</span>
            </div>
            <span class="text-slate-500">&bull;</span>
            <span>{{ $article->formatted_published_date }}</span>
            <span class="text-slate-500">&bull;</span>
            <span>{{ $article->reading_time }} menit membaca</span>
        </div>
    </div>
</section>

<!-- Main Article Body -->
<section class="py-12 sm:py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Featured Image -->
        <div class="rounded-3xl overflow-hidden aspect-[16/9] bg-slate-100 border border-slate-200 mb-10 shadow-sm">
            <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
        </div>

        @if($article->excerpt)
        <div class="p-5 sm:p-6 rounded-2xl bg-[#fdf8ee] border border-[#e8d09e] border-l-4 border-l-[#d49f4a] text-slate-700 text-sm sm:text-base font-medium leading-relaxed text-justify mb-8">
            {{ $article->excerpt }}
        </div>
        @endif

        <!-- Rich Article Content -->
        <article class="blog-content">
            {!! $article->formatted_content !!}
        </article>

        <!-- Consultation CTA Box -->
        <div class="mt-14 p-6 sm:p-8 rounded-3xl bg-[#050820] border border-[#d49f4a]/40 text-white flex flex-col md:flex-row items-start md:items-center justify-between gap-6 shadow-lg">
            <div class="space-y-2 max-w-xl">
                <span class="inline-block px-3 py-0.5 rounded-full text-[11px] font-bold bg-[#d49f4a] text-[#050820]">
                    Konsultasi Gratis
                </span>
                <h3 class="text-xl font-extrabold tracking-tight">Butuh Virtual Office atau Private Office di BSD City?</h3>
                <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                    Konsultasikan kebutuhan legalitas PT/CV maupun survei unit kantor di Greenwich Business Park bersama tim kami.
                </p>
            </div>
            <div class="flex flex-wrap gap-3 shrink-0">
                @php
                    $waBlogMsg = rawurlencode("Halo Admin K-Space, saya membaca artikel '{$article->title}' dan ingin berkonsultasi mengenai layanan KonsulinSpace. [KSW-BLG]");
                @endphp
                <a href="https://wa.me/{{ config('services.whatsapp.number', '6285183440300') }}?text={{ $waBlogMsg }}" target="_blank" rel="noopener noreferrer" data-track-cta="whatsapp" data-cta-label="blog_detail_whatsapp_{{ $article->slug }}" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-[#d49f4a] hover:bg-[#e7af52] text-[#050820] text-xs sm:text-sm font-bold transition shadow-sm">
                    <svg class="w-4 h-4 shrink-0 fill-none stroke-current" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                    <span>Chat Admin K-Space</span>
                </a>
                <a href="{{ route('home') }}#virtual-office" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl border border-[#d49f4a]/50 hover:bg-[#001845] text-white text-xs sm:text-sm font-semibold transition">
                    <span>Lihat Paket VO</span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Related Articles -->
@if($relatedArticles->count() > 0)
<section class="py-14 bg-slate-50 border-t border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-xl sm:text-2xl font-extrabold text-[#050820] tracking-tight">Artikel Lainnya</h2>
            <a href="{{ route('blog.index') }}" class="text-xs font-bold text-[#001845] hover:text-[#9a6922]">Lihat Semua &rarr;</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($relatedArticles as $rel)
            <article class="bg-white rounded-2xl overflow-hidden border border-slate-200 hover:border-[#d49f4a]/70 shadow-xs hover:shadow-md transition flex flex-col group">
                <a href="{{ route('blog.show', $rel->slug) }}" class="aspect-[16/10] overflow-hidden bg-slate-900 block">
                    <img src="{{ $rel->image_url }}" alt="{{ $rel->title }}" class="w-full h-full object-cover group-hover:scale-102 transition-transform duration-300">
                </a>
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div>
                        <span class="text-[11px] font-bold text-[#9a6922]">{{ $rel->category }}</span>
                        <h3 class="text-base font-bold text-[#050820] mt-1 line-clamp-2 group-hover:text-[#9a6922] transition">
                            <a href="{{ route('blog.show', $rel->slug) }}">{{ $rel->title }}</a>
                        </h3>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400">
                        <span>{{ $rel->formatted_published_date }}</span>
                        <a href="{{ route('blog.show', $rel->slug) }}" class="font-bold text-[#001845] hover:text-[#9a6922]">Baca &rarr;</a>
                    </div>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection
