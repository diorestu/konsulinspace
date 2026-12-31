@extends('layouts.app')

@section('title', 'KonsulinSpace - Co-Working Space & Virtual Office BSD, Tangerang')
@section('meta_description', 'KonsulinSpace menyediakan co-working space fleksibel, private office fully-furnished, meeting room 4K, dan virtual office resmi di Greenwich Business Park, BSD City, Tangerang.')
@section('meta_keywords', 'co-working space BSD, virtual office BSD, sewa kantor BSD City, private office Tangerang, meeting room BSD, alamat domisili PT Tangerang, izin PKP BSD, Greenwich Business Park, sewa ruangan BSD, KonsulinSpace')
@section('og_image', asset('images/og-image.png'))

@section('content')

<!-- Hero Carousel Section (Full-Width 21:9, Auto-Sliding 6s) -->
<section id="heroCarousel" class="relative w-full overflow-hidden bg-[#050820] select-none h-[560px] sm:h-[520px] md:h-auto md:aspect-[21/9]" aria-label="Hero Carousel">
    
    <!-- Slides Container -->
    <div class="relative w-full h-full">
        @forelse($heroSlides ?? [] as $index => $slide)
        <div class="carousel-slide absolute inset-0 transition-opacity duration-700 ease-in-out {{ $index === 0 ? 'opacity-100 z-10' : 'opacity-0 z-0 pointer-events-none' }}" data-slide-index="{{ $index }}">
            <img src="{{ $slide->random_product_image_url ?? $slide->image_url }}" alt="{{ $slide->title ?: 'Banner KonsulinSpace' }}" class="w-full h-full object-cover">
            
            @if($slide->slide_type === 'with_text')
            <div class="absolute inset-0 bg-gradient-to-r from-[#050820]/95 via-[#001845]/80 to-transparent"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-[#050820]/80 via-transparent to-transparent"></div>
            
            <div class="absolute inset-0 flex items-center">
                <div class="max-w-7xl w-full mx-auto px-5 sm:px-6 lg:px-12 py-12 sm:py-10">
                    <div class="max-w-2xl space-y-3.5 sm:space-y-5 text-white">
                        @if($slide->badge_text)
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-[#050820]/75 border border-[#e7af52]/60 text-[#f7c666] tracking-wide">
                            {{ $slide->badge_text }}
                        </span>
                        @endif

                        @if($slide->title)
                        <h1 class="text-xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight">
                            {{ $slide->title }}
                        </h1>
                        @endif

                        @if($slide->subtitle)
                        <p class="text-xs sm:text-base text-slate-300 leading-relaxed max-w-xl">
                            {{ $slide->subtitle }}
                        </p>
                        @endif

                        <div class="pt-2 flex flex-wrap items-center gap-3">
                            @if($slide->cta_primary_text)
                            @php
                                $isPrimaryWa = str_contains($slide->cta_primary_link ?? '', 'wa.me');
                                $isPrimaryCall = str_contains(strtolower($slide->cta_primary_text), 'pesan');
                            @endphp
                            <a href="{{ $slide->cta_primary_link ?: '#ruangan' }}" @if($isPrimaryWa) target="_blank" rel="noopener noreferrer" data-track-cta="whatsapp" data-cta-label="hero_slide_{{ $index }}_cta_primary" @endif class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-[#d49f4a] hover:bg-[#e7af52] text-[#050820] font-bold text-xs sm:text-sm text-center shadow-md shadow-[#d49f4a]/25 transition">
                                @if($isPrimaryCall)
                                <svg class="w-4 h-4 shrink-0 fill-none stroke-current" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                                @endif
                                <span>{{ $slide->cta_primary_text }}</span>
                            </a>
                            @endif

                            @if($slide->cta_secondary_text)
                            @php
                                $isSecondaryWa = str_contains($slide->cta_secondary_link ?? '', 'wa.me');
                                $isSecondaryCall = str_contains(strtolower($slide->cta_secondary_text), 'pesan');
                            @endphp
                            <a href="{{ $slide->cta_secondary_link ?: route('contact') }}" @if($isSecondaryWa) target="_blank" rel="noopener noreferrer" data-track-cta="whatsapp" data-cta-label="hero_slide_{{ $index }}_cta_secondary" @endif class="inline-flex items-center gap-2 px-6 py-3 rounded-xl border border-[#e7af52]/55 hover:border-[#f7c666] hover:bg-[#e7af52]/10 text-white font-semibold text-xs sm:text-sm text-center backdrop-blur-sm transition">
                                @if($isSecondaryCall)
                                <svg class="w-4 h-4 shrink-0 fill-none stroke-current text-[#e7af52]" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                                @endif
                                <span>{{ $slide->cta_secondary_text }}</span>
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @elseif($slide->cta_primary_link)
            <a href="{{ $slide->cta_primary_link }}" class="absolute inset-0" aria-label="Lihat Informasi Slide"></a>
            @endif
        </div>
        @empty
        <!-- Fallback if empty -->
        <div class="carousel-slide absolute inset-0 opacity-100 z-10" data-slide-index="0">
            <img src="{{ $fallbackHeroImage ?? 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=2100&q=80' }}" alt="Ruang Kerja KonsulinSpace Greenwich BSD" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-[#050820]/95 via-[#001845]/80 to-transparent"></div>
            <div class="absolute inset-0 flex items-center">
                <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-12 py-10 text-white">
                    <h1 class="text-3xl sm:text-5xl font-extrabold">{{ __('Ruang Kerja & Virtual Office BSD') }}</h1>
                </div>
            </div>
        </div>
        @endforelse
    </div>

    <!-- Navigation Arrows -->
    <button type="button" id="carouselPrevBtn" class="hidden sm:flex absolute left-3 sm:left-6 top-1/2 -translate-y-1/2 z-20 w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-[#050820]/50 hover:bg-[#001845] text-white hover:text-[#f7c666] border border-white/20 hover:border-[#d49f4a] backdrop-blur-md items-center justify-center transition shadow-lg focus:outline-none" aria-label="Slide Sebelumnya">
        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
    </button>
    <button type="button" id="carouselNextBtn" class="hidden sm:flex absolute right-3 sm:right-6 top-1/2 -translate-y-1/2 z-20 w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-[#050820]/50 hover:bg-[#001845] text-white hover:text-[#f7c666] border border-white/20 hover:border-[#d49f4a] backdrop-blur-md items-center justify-center transition shadow-lg focus:outline-none" aria-label="Slide Selanjutnya">
        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
    </button>

    <!-- Indicators (Dots / Pills) -->
    <div id="carouselIndicators" class="absolute bottom-5 sm:bottom-7 left-1/2 -translate-x-1/2 z-20 flex items-center gap-2">
        @foreach($heroSlides ?? [] as $index => $slide)
        <button type="button" data-slide-to="{{ $index }}" class="carousel-dot h-2 {{ $index === 0 ? 'w-8 bg-[#e7af52]' : 'w-2.5 bg-white/40 hover:bg-white/70' }} rounded-full transition-all duration-300 focus:outline-none" aria-label="Ke Slide {{ $index + 1 }}"></button>
        @endforeach
    </div>
</section>

<!-- Stats Bar below Carousel -->
<div class="bg-[#050820] border-b-2 border-[#d49f4a]/50 py-6 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
            <div>
                <p class="text-xl sm:text-2xl font-extrabold text-[#e7af52]">Greenwich</p>
                <p class="text-xs text-slate-400 mt-0.5">Business Park BSD</p>
            </div>
            <div>
                <p class="text-xl sm:text-2xl font-extrabold text-white">{{ __('3 Lantai') }}</p>
                <p class="text-xs text-slate-400 mt-0.5">{{ __('Fasilitas Lengkap') }}</p>
            </div>
            <div>
                <p class="text-xl sm:text-2xl font-extrabold text-white">300 Mbps</p>
                <p class="text-xs text-slate-400 mt-0.5">{{ __('Internet Fiber') }}</p>
            </div>
            <div>
                <p class="text-xl sm:text-2xl font-extrabold text-[#e7af52]">24/7</p>
                <p class="text-xs text-slate-400 mt-0.5">{{ __('Akses Member') }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Layanan -->
<section id="layanan" class="py-16 bg-white border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-10 max-w-2xl">
            <div class="w-10 h-1 bg-[#d49f4a] mb-3"></div>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#050820] tracking-tight">{{ __('Layanan Kami') }}</h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-1.5">{{ __('Layanan kantor privat dan domisili usaha resmi yang siap digunakan di Greenwich Business Park, BSD City.') }}</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- 1. Private Office -->
            <div class="p-6 sm:p-8 rounded-2xl bg-slate-50 border border-slate-200/70 hover:border-[#d49f4a] transition group flex flex-col justify-between">
                <div>
                    <div class="w-11 h-11 rounded-xl bg-[#001845] text-[#e7af52] border border-[#d49f4a]/40 flex items-center justify-center mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-[#050820] group-hover:text-[#001845] transition">Private Office</h3>
                    <p class="text-xs sm:text-sm text-slate-500 mt-2 leading-relaxed">
                        {{ __('Ruang kantor privat siap pakai (fully-furnished) dengan akses kunci mandiri 24/7, internet fiber berkecepatan tinggi, serta akses fasilitas tambahan Meeting Room.') }}
                    </p>
                </div>
                <a href="{{ route('rooms.catalog', ['category' => 'private_office']) }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#001845] hover:text-[#9a6922] mt-5 transition">
                    <span>{{ __('Lihat Unit Private Office') }}</span>
                    <svg class="w-3.5 h-3.5 text-[#d49f4a]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>

            <!-- 2. Virtual Office -->
            <div class="p-6 sm:p-8 rounded-2xl bg-slate-50 border border-slate-200/70 hover:border-[#d49f4a] transition group flex flex-col justify-between">
                <div>
                    <div class="w-11 h-11 rounded-xl bg-[#001845] text-[#e7af52] border border-[#d49f4a]/40 flex items-center justify-center mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-[#050820] group-hover:text-[#001845] transition">Virtual Office</h3>
                    <p class="text-xs sm:text-sm text-slate-500 mt-2 leading-relaxed">
                        {{ __('Alamat komersial resmi PT. Address & Mail di zonasi perkantoran BSD untuk legalitas PT/CV dan pengurusan PKP, lengkap dengan fasilitas Meeting Room 4 jam/bulan.') }}
                    </p>
                </div>
                <a href="#virtual-office" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#001845] hover:text-[#9a6922] mt-5 transition">
                    <span>{{ __('Pilih Paket Virtual Office') }}</span>
                    <svg class="w-3.5 h-3.5 text-[#d49f4a]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Kenapa Memilih KONSULIN SPACE -->
<section id="kenapa-kami" class="py-16 bg-slate-50 border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-12">
            <div class="w-12 h-1 bg-[#d49f4a] mx-auto mb-3"></div>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#050820] tracking-tight">{{ __('Kenapa Memilih KONSULIN SPACE') }}</h2>
            <p class="text-xs sm:text-sm text-slate-600 mt-3 leading-relaxed">
                {{ __('Kami menyediakan solusi ruang kerja fleksibel dan pendampingan setup usaha yang terarah, efisien, dan selaras dengan kebutuhan operasional bisnis.') }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="bg-white rounded-2xl border border-slate-200/90 hover:border-[#d49f4a]/70 p-6 shadow-xs hover:shadow-md transition-all duration-200">
                <div class="w-10 h-10 rounded-xl bg-[#fdf8ee] border border-[#e8d09e] text-[#9a6922] flex items-center justify-center font-extrabold text-sm mb-4">01</div>
                <h3 class="text-base font-extrabold text-[#050820] mb-2">{{ __('Fleksibel Sesuai Tahap') }}</h3>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    {{ __('Pilihan ruang harian, private office, meeting room, hingga virtual office tanpa beban sewa tahunan yang kaku.') }}
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/90 hover:border-[#d49f4a]/70 p-6 shadow-xs hover:shadow-md transition-all duration-200">
                <div class="w-10 h-10 rounded-xl bg-[#fdf8ee] border border-[#e8d09e] text-[#9a6922] flex items-center justify-center font-extrabold text-sm mb-4">02</div>
                <h3 class="text-base font-extrabold text-[#050820] mb-2">{{ __('Alur Terintegrasi') }}</h3>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    {{ __('Satu pintu untuk diskusi kebutuhan ruang dan pendampingan setup badan usaha (PT/CV) agar tidak gonta-ganti vendor.') }}
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/90 hover:border-[#d49f4a]/70 p-6 shadow-xs hover:shadow-md transition-all duration-200">
                <div class="w-10 h-10 rounded-xl bg-[#fdf8ee] border border-[#e8d09e] text-[#9a6922] flex items-center justify-center font-extrabold text-sm mb-4">03</div>
                <h3 class="text-base font-extrabold text-[#050820] mb-2">{{ __('Kepatuhan Terukur') }}</h3>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    {{ __('Pendampingan domisili dan dokumen mengacu pada kesesuaian zonasi, KBLI, serta ketentuan yang berlaku.') }}
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/90 hover:border-[#d49f4a]/70 p-6 shadow-xs hover:shadow-md transition-all duration-200">
                <div class="w-10 h-10 rounded-xl bg-[#fdf8ee] border border-[#e8d09e] text-[#9a6922] flex items-center justify-center font-extrabold text-sm mb-4">04</div>
                <h3 class="text-base font-extrabold text-[#050820] mb-2">{{ __('Siap Produktif') }}</h3>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    {{ __('Lingkungan kerja tertata dengan dukungan operasional harian agar tim bisa langsung fokus ke klien dan eksekusi.') }}
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/90 hover:border-[#d49f4a]/70 p-6 shadow-xs hover:shadow-md transition-all duration-200">
                <div class="w-10 h-10 rounded-xl bg-[#fdf8ee] border border-[#e8d09e] text-[#9a6922] flex items-center justify-center font-extrabold text-sm mb-4">05</div>
                <h3 class="text-base font-extrabold text-[#050820] mb-2">{{ __('Privasi & Kerahasiaan') }}</h3>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    {{ __('Penanganan surat/dokumen masuk serta ruang diskusi yang lebih terjaga dibanding mengandalkan ruang publik.') }}
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/90 hover:border-[#d49f4a]/70 p-6 shadow-xs hover:shadow-md transition-all duration-200">
                <div class="w-10 h-10 rounded-xl bg-[#fdf8ee] border border-[#e8d09e] text-[#9a6922] flex items-center justify-center font-extrabold text-sm mb-4">06</div>
                <h3 class="text-base font-extrabold text-[#050820] mb-2">{{ __('Pendampingan Responsif') }}</h3>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    {{ __('Tim konsultan dan operasional yang membantu dari pemilihan paket, klarifikasi syarat, hingga onboarding.') }}
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Pilihan Ruangan Terpopuler (Hanya 4 Terpopuler di Landing Page) -->
<section id="ruangan" class="py-16 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
                <span class="text-xs font-bold text-[#9a6922] uppercase tracking-wider block mb-1">{{ __('Rekomendasi Utama') }}</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#050820] tracking-tight">{{ __('Pilihan Ruangan Terpopuler') }}</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">{{ __('4 Ruangan favorit profesional & tim berkembang di BSD City.') }}</p>
            </div>

            <div>
                <a href="{{ route('rooms.catalog') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#001845] hover:text-[#9a6922] transition group">
                    <span>{{ __('Lihat Seluruh Ruangan (Katalog Lengkap)') }}</span>
                    <svg class="w-4 h-4 text-[#d49f4a] transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </a>
            </div>
        </div>

        <!-- 4 Popular Rooms Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($popularRooms as $room)
                @include('partials.room-card', ['room' => $room, 'ctaPrefix' => 'popular_room'])
            @empty
            <div class="col-span-full py-12 text-center bg-white rounded-2xl border border-slate-200">
                <p class="text-sm font-semibold text-slate-600">{{ __('Tidak Tersedia') }}</p>
            </div>
            @endforelse
        </div>

        <!-- Banner Arahkan ke Halaman Khusus Ruangan -->
        <div class="mt-12 p-8 rounded-3xl bg-white border border-[#d49f4a]/35 text-center shadow-xs">
            <h3 class="text-lg font-bold text-[#050820]">{{ __('Mencari Ruangan Lain?') }}</h3>
            <p class="text-xs text-slate-500 mt-1 max-w-lg mx-auto">{{ __('Lihat pilihan lengkap unit Private Office dan fasilitas tambahan Meeting Room di KonsulinSpace BSD City.') }}</p>
            <div class="mt-5">
                <a href="{{ route('rooms.catalog') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-[#001845] hover:bg-[#050820] border border-[#d49f4a]/50 text-white text-xs sm:text-sm font-semibold transition shadow-sm group">
                    <span>{{ __('Buka Katalog Lengkap Seluruh Ruangan') }}</span>
                    <svg class="w-4 h-4 text-[#e7af52] transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Paket Virtual Office -->
<section id="virtual-office" class="py-16 bg-white border-t border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-10 text-center max-w-xl mx-auto">
            <div class="w-12 h-1 bg-[#d49f4a] mx-auto mb-3"></div>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#050820] tracking-tight">{{ __('Paket Virtual Office') }}</h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-2">{{ __('Alamat domisili komersial resmi untuk legalitas perusahaan Anda di Greenwich Business Park, BSD City.') }}</p>
        </div>

        @include('partials.virtual-office-cards', ['packages' => $virtualOfficePackages])
    </div>
</section>

<!-- Fasilitas -->
<section id="fasilitas" class="py-16 bg-[#050820] text-white border-t border-b border-[#d49f4a]/35">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-10 text-center">
            <div class="w-12 h-1 bg-[#d49f4a] mx-auto mb-3"></div>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">{{ __('Fasilitas Termasuk') }}</h2>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
            <div class="p-4 rounded-xl bg-[#001845] border border-[#d49f4a]/25 hover:border-[#e7af52]/60 transition text-center">
                <div class="w-9 h-9 rounded-lg bg-[#d49f4a]/15 text-[#e7af52] flex items-center justify-center mx-auto mb-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <h4 class="text-xs font-bold">WiFi 300 Mbps</h4>
            </div>

            <div class="p-4 rounded-xl bg-[#001845] border border-[#d49f4a]/25 hover:border-[#e7af52]/60 transition text-center">
                <div class="w-9 h-9 rounded-lg bg-[#d49f4a]/15 text-[#e7af52] flex items-center justify-center mx-auto mb-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h4 class="text-xs font-bold">{{ __('Akses 24 Jam') }}</h4>
            </div>

            <div class="p-4 rounded-xl bg-[#001845] border border-[#d49f4a]/25 hover:border-[#e7af52]/60 transition text-center">
                <div class="w-9 h-9 rounded-lg bg-[#d49f4a]/15 text-[#e7af52] flex items-center justify-center mx-auto mb-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <h4 class="text-xs font-bold">{{ __('Kopi & Teh Gratis') }}</h4>
            </div>

            <div class="p-4 rounded-xl bg-[#001845] border border-[#d49f4a]/25 hover:border-[#e7af52]/60 transition text-center">
                <div class="w-9 h-9 rounded-lg bg-[#d49f4a]/15 text-[#e7af52] flex items-center justify-center mx-auto mb-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                </div>
                <h4 class="text-xs font-bold">Print & Scan</h4>
            </div>

            <div class="p-4 rounded-xl bg-[#001845] border border-[#d49f4a]/25 hover:border-[#e7af52]/60 transition text-center">
                <div class="w-9 h-9 rounded-lg bg-[#d49f4a]/15 text-[#e7af52] flex items-center justify-center mx-auto mb-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                </div>
                <h4 class="text-xs font-bold">Musholla</h4>
            </div>
        </div>
    </div>
</section>

<!-- Our Brands -->
<section id="our-brands" class="py-14 bg-slate-50 border-t border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
            <div class="w-12 h-1 bg-[#d49f4a] mx-auto mb-3"></div>
            <h2 class="text-xl sm:text-2xl font-extrabold text-[#050820] tracking-tight">{{ __('Our Brands') }}</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Brand 1: Konsulin Group -->
            <div class="bg-white rounded-2xl border border-slate-200/90 hover:border-[#d49f4a]/70 p-6 shadow-xs hover:shadow-md transition-all duration-200 flex flex-col justify-between">
                <div class="space-y-4">
                    <div class="h-20 flex items-center justify-center">
                        <img src="{{ asset('images/konsulingroup-logo.jpg') }}" alt="Konsulin Group" class="h-20 w-20 rounded-xl object-cover shadow-xs">
                    </div>
                    <h3 class="text-lg font-extrabold text-[#050820] text-center">Konsulin Group</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed text-center">
                        Konsulin Group mengintegrasikan solusi finansial, pajak, hukum, dan teknologi bisnis untuk merestrukturisasi serta mengakselerasi profitabilitas korporasi. Menuntaskan akar masalah bisnis, meningkatkan profitabilitas, dan merancang roadmap pertumbuhan korporasi berkelanjutan.
                    </p>
                </div>

                <div class="pt-5 mt-5 border-t border-slate-100 flex items-center justify-center gap-3">
                    <a href="https://konsulingroup.com/" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#050820] hover:bg-[#001845] text-[#f7c666] text-xs font-bold transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9"/></svg>
                        <span>Website</span>
                    </a>
                    <a href="https://instagram.com/konsulingroup" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl border border-slate-200 hover:border-[#d49f4a] text-[#050820] hover:text-[#9a6922] text-xs font-bold transition">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                            <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                        </svg>
                        <span>Instagram</span>
                    </a>
                </div>
            </div>

            <!-- Brand 2: Konsulin.id -->
            <div class="bg-white rounded-2xl border border-slate-200/90 hover:border-[#d49f4a]/70 p-6 shadow-xs hover:shadow-md transition-all duration-200 flex flex-col justify-between">
                <div class="space-y-4">
                    <div class="h-20 flex items-center justify-center">
                        <img src="{{ asset('images/konsulinid-logo.webp') }}" alt="Konsulin.id" class="h-20 w-20 rounded-xl object-cover shadow-xs">
                    </div>
                    <h3 class="text-lg font-extrabold text-[#050820] text-center">Konsulin.id</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed text-center">
                        Konsulin.id — Adi Putra &amp; Partners adalah Kantor Jasa Akuntan &amp; Konsultan Hukum Perpajakan yang mendampingi kebutuhan akuntansi, perpajakan, dan pengelolaan usaha Anda. Bidang layanan kami meliputi Accounting, Tax Consulting, Internal Audit, dan Business Advisory.
                    </p>
                </div>

                <div class="pt-5 mt-5 border-t border-slate-100 flex items-center justify-center gap-3">
                    <a href="https://konsulin.id" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#050820] hover:bg-[#001845] text-[#f7c666] text-xs font-bold transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9"/></svg>
                        <span>Website</span>
                    </a>
                    <a href="https://instagram.com/konsulinn.id" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl border border-slate-200 hover:border-[#d49f4a] text-[#050820] hover:text-[#9a6922] text-xs font-bold transition">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                            <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                        </svg>
                        <span>Instagram</span>
                    </a>
                </div>
            </div>

            <!-- Brand 3: Legal by Konsulin -->
            <div class="bg-white rounded-2xl border border-slate-200/90 hover:border-[#d49f4a]/70 p-6 shadow-xs hover:shadow-md transition-all duration-200 flex flex-col justify-between">
                <div class="space-y-4">
                    <div class="h-20 flex items-center justify-center">
                        <img src="{{ asset('images/legalbykonsulin-logo.jpg') }}" alt="Legal by Konsulin" class="h-20 w-20 rounded-xl object-cover shadow-xs">
                    </div>
                    <h3 class="text-lg font-extrabold text-[#050820] text-center">Legal by Konsulin</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed text-center">
                        Pendampingan profesional pengurusan PT Badan, PT Perorangan, CV, PMA, hingga izin operasional OSS dengan proses cepat, transparan, dan resmi KEMENKUM. Dapatkan bundling layanan dengan pengerjaan website untuk bisnis Anda.
                    </p>
                </div>

                <div class="pt-5 mt-5 border-t border-slate-100 flex items-center justify-center gap-3">
                    <a href="https://legalbykonsulin.id/" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#050820] hover:bg-[#001845] text-[#f7c666] text-xs font-bold transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9"/></svg>
                        <span>Website</span>
                    </a>
                    <a href="https://www.instagram.com/legalbykonsulin" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl border border-slate-200 hover:border-[#d49f4a] text-[#050820] hover:text-[#9a6922] text-xs font-bold transition">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                            <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                        </svg>
                        <span>Instagram</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@if($recommendedArticles->isNotEmpty())
<!-- Recommended Articles -->
<section id="artikel" class="py-16 bg-white border-t border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
            <div>
                <div class="w-12 h-1 bg-[#d49f4a] mb-3"></div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#050820] tracking-tight">{{ __('Artikel Rekomendasi') }}</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-2">{{ __('Wawasan seputar bisnis, legalitas usaha, dan produktivitas ruang kerja.') }}</p>
            </div>
            <a href="{{ route('blog.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#050820] hover:bg-[#001845] text-[#f7c666] text-xs sm:text-sm font-bold transition shadow-xs shrink-0 self-start sm:self-auto">
                <span>{{ __('Lihat Selengkapnya') }}</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
            @foreach($recommendedArticles as $article)
            <article class="bg-slate-50 rounded-2xl overflow-hidden border border-slate-200/90 hover:border-[#d49f4a]/70 shadow-xs hover:shadow-lg transition-all duration-200 flex flex-col group">
                <a href="{{ route('blog.show', $article->slug) }}" class="relative aspect-[16/10] overflow-hidden bg-slate-900 block">
                    <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="w-full h-full object-cover group-hover:scale-102 transition-transform duration-300">
                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[11px] font-bold bg-[#050820]/85 border border-[#d49f4a]/40 backdrop-blur-xs text-[#f7c666]">
                        {{ $article->category }}
                    </span>
                    @if($article->is_featured)
                    <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full text-[10px] font-bold bg-[#d49f4a] text-[#050820] shadow-xs">
                        {{ __('Pilihan') }}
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
                        <h3 class="text-lg font-bold text-[#050820] leading-snug group-hover:text-[#9a6922] transition line-clamp-2">
                            <a href="{{ route('blog.show', $article->slug) }}">
                                {{ $article->title }}
                            </a>
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-500 mt-2.5 leading-relaxed line-clamp-3">
                            {{ $article->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($article->content), 140) }}
                        </p>
                    </div>

                    <div class="pt-4 border-t border-slate-200/70 flex items-center justify-between text-xs">
                        <span class="font-medium text-slate-600 truncate">{{ $article->author_name }}</span>
                        <a href="{{ route('blog.show', $article->slug) }}" class="inline-flex items-center gap-1 font-bold text-[#001845] hover:text-[#9a6922] transition shrink-0">
                            <span>{{ __('Baca Selengkapnya') }}</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- FAQ (Accordion) -->
<section id="faq" class="py-16 bg-slate-50 border-t border-slate-200">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-8">
            <div class="w-12 h-1 bg-[#d49f4a] mx-auto mb-3"></div>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#050820] tracking-tight">{{ __('Pertanyaan Umum') }}</h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-2">{{ __('Jawaban seputar layanan sewa ruangan dan virtual office kami.') }}</p>
        </div>

        <div class="space-y-3" id="faqAccordion">
            <!-- Item 1 -->
            <details class="group bg-white rounded-2xl border border-slate-200/90 hover:border-[#d49f4a]/60 overflow-hidden shadow-xs transition-all duration-200" open>
                <summary class="flex items-center justify-between p-5 cursor-pointer list-none select-none hover:bg-[#fdf8ee]/50 transition font-bold text-[#050820] text-sm">
                    <span>{{ __('Apakah alamat Virtual Office bisa digunakan untuk PKP dan izin resmi?') }}</span>
                    <span class="w-7 h-7 rounded-lg bg-[#fdf8ee] text-[#9a6922] border border-[#e8d09e] flex items-center justify-center shrink-0 ml-3 transition-transform duration-200 group-open:rotate-180">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </span>
                </summary>
                <div class="px-5 pb-5 pt-1 text-xs text-slate-600 leading-relaxed border-t border-slate-100">
                    {{ __('Bisa. Gedung kami berlokasi di zonasi komersial perkantoran BSD, Tangerang yang memenuhi seluruh persyaratan domisili hukum untuk pendirian PT, CV, serta pengukuhan PKP (Pengusaha Kena Pajak). Kami juga menyediakan dokumen kelengkapan gedung seperti Surat Keterangan Domisili Gedung dan IMB.') }}
                </div>
            </details>

            <!-- Item 2 -->
            <details class="group bg-white rounded-2xl border border-slate-200/90 hover:border-[#d49f4a]/60 overflow-hidden shadow-xs transition-all duration-200">
                <summary class="flex items-center justify-between p-5 cursor-pointer list-none select-none hover:bg-[#fdf8ee]/50 transition font-bold text-[#050820] text-sm">
                    <span>{{ __('Apakah member Private Office & Virtual Office mendapatkan akses Meeting Room?') }}</span>
                    <span class="w-7 h-7 rounded-lg bg-[#fdf8ee] text-[#9a6922] border border-[#e8d09e] flex items-center justify-center shrink-0 ml-3 transition-transform duration-200 group-open:rotate-180">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </span>
                </summary>
                <div class="px-5 pb-5 pt-1 text-xs text-slate-600 leading-relaxed border-t border-slate-100">
                    {{ __('Ya. Meeting Room disediakan sebagai fasilitas tambahan bagi penyewa Private Office dan pengguna paket Virtual Office (kuota Meeting Room Facility 4 hours/month) dengan jadwal reservasi melalui Admin K-Space.') }}
                </div>
            </details>

            <!-- Item 3 -->
            <details class="group bg-white rounded-2xl border border-slate-200/90 hover:border-[#d49f4a]/60 overflow-hidden shadow-xs transition-all duration-200">
                <summary class="flex items-center justify-between p-5 cursor-pointer list-none select-none hover:bg-[#fdf8ee]/50 transition font-bold text-[#050820] text-sm">
                    <span>{{ __('Bagaimana penanganan surat dan paket untuk pelanggan Virtual Office?') }}</span>
                    <span class="w-7 h-7 rounded-lg bg-[#fdf8ee] text-[#9a6922] border border-[#e8d09e] flex items-center justify-center shrink-0 ml-3 transition-transform duration-200 group-open:rotate-180">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </span>
                </summary>
                <div class="px-5 pb-5 pt-1 text-xs text-slate-600 leading-relaxed border-t border-slate-100">
                    {{ __('Setiap surat atau paket yang tiba di alamat kantor Anda akan dicatat oleh resepsionis kami. Anda akan menerima notifikasi real-time via WhatsApp beserta foto resi, dan dapat meminta opsi scan dokumen atau pengambilan fisik.') }}
                </div>
            </details>

            <!-- Item 4 -->
            <details class="group bg-white rounded-2xl border border-slate-200/90 hover:border-[#d49f4a]/60 overflow-hidden shadow-xs transition-all duration-200">
                <summary class="flex items-center justify-between p-5 cursor-pointer list-none select-none hover:bg-[#fdf8ee]/50 transition font-bold text-[#050820] text-sm">
                    <span>{{ __('Bagaimana cara melakukan pemesanan ruangan dan jadwal survei lokasi?') }}</span>
                    <span class="w-7 h-7 rounded-lg bg-[#fdf8ee] text-[#9a6922] border border-[#e8d09e] flex items-center justify-center shrink-0 ml-3 transition-transform duration-200 group-open:rotate-180">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </span>
                </summary>
                <div class="px-5 pb-5 pt-1 text-xs text-slate-600 leading-relaxed border-t border-slate-100">
                    {!! __('Anda dapat mengisi formulir reservasi di :link atau menghubungi WhatsApp resmi KonsulinSpace. Tim kami siap mengatur jadwal survei fisik gedung pada jam operasional kerja.', ['link' => '<a href="'.route('contact').'" class="text-[#001845] font-semibold underline decoration-[#d49f4a] hover:text-[#9a6922]">'.__('halaman kontak kami').'</a>']) !!}
                </div>
            </details>
        </div>
    </div>
</section>

@if(isset($landingPopup) && $landingPopup->has_content)
@php
    $popupLink = $landingPopup->safe_link_url;
    $isPopupWa = $popupLink && (str_contains($popupLink, 'wa.me') || str_contains($popupLink, 'whatsapp.com'));
    $isPopupExternal = $landingPopup->is_external_link;
    $hasTextContent = !empty(trim((string) $landingPopup->badge_text))
        || !empty(trim((string) $landingPopup->title))
        || $landingPopup->has_description
        || (!empty(trim((string) $landingPopup->cta_text)) && $popupLink);
@endphp
<dialog id="landingPopupDialog"
        closedby="any"
        data-lenis-prevent
        @if($landingPopup->title) aria-labelledby="landingPopupTitle" @else aria-label="Informasi Promo KonsulinSpace" @endif
        class="w-[calc(100%-2rem)] max-w-lg max-h-[90vh] overflow-y-auto p-0 rounded-none bg-white text-slate-800 shadow-2xl border border-[#d49f4a]/50 border-t-4 border-t-[#d49f4a] m-auto">
    <div class="relative rounded-none">
        <button type="button"
                id="landingPopupCloseBtn"
                autofocus
                aria-label="Tutup popup"
                class="absolute top-3 right-3 z-20 w-9 h-9 rounded-none bg-[#050820]/85 hover:bg-[#050820] text-[#e7af52] border border-[#d49f4a]/50 backdrop-blur-sm flex items-center justify-center transition shadow-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#d49f4a]">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>

        @if($popupLink)
        <a href="{{ $popupLink }}"
           id="landingPopupLink"
           @if($isPopupExternal) target="_blank" rel="noopener noreferrer" @endif
           @if($isPopupWa) data-track-cta="whatsapp" data-cta-label="landing_popup" @endif
           class="group block rounded-none focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-[#001845]">
        @else
        <div class="block rounded-none">
        @endif

            @if($landingPopup->image_url)
            <div class="relative w-full aspect-[4/2] rounded-none bg-slate-100 overflow-hidden">
                <img src="{{ $landingPopup->image_url }}"
                     alt="{{ $landingPopup->title ?: 'Promo KonsulinSpace' }}"
                     class="w-full h-full object-cover rounded-none {{ $popupLink ? 'transition-transform duration-300 ease-out motion-safe:group-hover:scale-[1.02]' : '' }}">
            </div>
            @endif

            @if($hasTextContent)
            <div class="p-5 sm:p-6 space-y-2.5 rounded-none">
                @if($landingPopup->badge_text)
                <span class="inline-block px-3 py-1 rounded-none text-[11px] font-bold uppercase tracking-wider bg-[#fdf8ee] text-[#9a6922] border border-[#e8d09e]">
                    {{ $landingPopup->badge_text }}
                </span>
                @endif

                @if($landingPopup->title)
                <h1 id="landingPopupTitle" class="text-xl sm:text-2xl font-extrabold text-[#050820] tracking-tight leading-snug">
                    {{ $landingPopup->title }}
                </h1>
                @endif

                @if($landingPopup->has_description)
                <div class="popup-rich-content text-xs sm:text-sm text-slate-600 leading-relaxed">
                    {!! $landingPopup->renderDescription((bool) $popupLink) !!}
                </div>
                @endif

                @if($popupLink && !empty(trim((string) $landingPopup->cta_text)))
                <div class="pt-2">
                    <span class="w-full inline-flex items-center justify-center gap-2 py-3 px-5 rounded-none font-bold text-sm bg-[#001845] group-hover:bg-[#050820] border-b-2 border-[#d49f4a] text-white shadow-md shadow-[#050820]/20 transition-colors">
                        <span>{{ $landingPopup->cta_text }}</span>
                        <svg class="w-4 h-4 shrink-0 text-[#e7af52] transition-transform duration-200 ease-out motion-safe:group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </span>
                </div>
                @endif
            </div>
            @endif

        @if($popupLink)
        </a>
        @else
        </div>
        @endif
    </div>
</dialog>
@endif

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const carousel = document.getElementById('heroCarousel');
        if (!carousel) return;

        const slides = carousel.querySelectorAll('.carousel-slide');
        const dots = carousel.querySelectorAll('.carousel-dot');
        const prevBtn = document.getElementById('carouselPrevBtn');
        const nextBtn = document.getElementById('carouselNextBtn');
        const totalSlides = slides.length;
        let currentIndex = 0;
        let slideTimer = null;
        const SLIDE_INTERVAL = 6000; // Auto-sliding every 6 seconds (between 5 and 10 seconds)

        function goToSlide(index) {
            currentIndex = (index + totalSlides) % totalSlides;

            slides.forEach((slide, i) => {
                if (i === currentIndex) {
                    slide.classList.remove('opacity-0', 'pointer-events-none', 'z-0');
                    slide.classList.add('opacity-100', 'z-10');
                } else {
                    slide.classList.remove('opacity-100', 'z-10');
                    slide.classList.add('opacity-0', 'pointer-events-none', 'z-0');
                }
            });

            dots.forEach((dot, i) => {
                if (i === currentIndex) {
                    dot.classList.remove('w-2.5', 'bg-white/40');
                    dot.classList.add('w-8', 'bg-[#e7af52]');
                } else {
                    dot.classList.remove('w-8', 'bg-[#e7af52]');
                    dot.classList.add('w-2.5', 'bg-white/40');
                }
            });
        }

        function nextSlide() {
            goToSlide(currentIndex + 1);
        }

        function prevSlide() {
            goToSlide(currentIndex - 1);
        }

        function startAutoSlide() {
            stopAutoSlide();
            slideTimer = setInterval(nextSlide, SLIDE_INTERVAL);
        }

        function stopAutoSlide() {
            if (slideTimer) {
                clearInterval(slideTimer);
                slideTimer = null;
            }
        }

        function resetTimer() {
            stopAutoSlide();
            startAutoSlide();
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', function () {
                nextSlide();
                resetTimer();
            });
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', function () {
                prevSlide();
                resetTimer();
            });
        }

        dots.forEach((dot) => {
            dot.addEventListener('click', function () {
                const targetIndex = parseInt(this.getAttribute('data-slide-to'), 10);
                goToSlide(targetIndex);
                resetTimer();
            });
        });

        // Pause on hover
        carousel.addEventListener('mouseenter', stopAutoSlide);
        carousel.addEventListener('mouseleave', startAutoSlide);

        // Touch swipe support for mobile
        let touchStartX = 0;
        let touchEndX = 0;
        carousel.addEventListener('touchstart', function (e) {
            touchStartX = e.changedTouches[0].screenX;
        }, { passive: true });

        carousel.addEventListener('touchend', function (e) {
            touchEndX = e.changedTouches[0].screenX;
            const diff = touchEndX - touchStartX;
            if (Math.abs(diff) > 40) {
                if (diff < 0) nextSlide();
                else prevSlide();
                resetTimer();
            }
        }, { passive: true });

        // Keyboard arrow navigation
        window.addEventListener('keydown', function (e) {
            if (e.key === 'ArrowRight') {
                nextSlide();
                resetTimer();
            } else if (e.key === 'ArrowLeft') {
                prevSlide();
                resetTimer();
            }
        });

        // Start auto slide
        startAutoSlide();
    });

    document.addEventListener('DOMContentLoaded', function () {
        const popupDialog = document.getElementById('landingPopupDialog');
        if (!popupDialog || typeof popupDialog.showModal !== 'function') return;

        const closeBtn = document.getElementById('landingPopupCloseBtn');
        const popupLink = document.getElementById('landingPopupLink');

        let supportsDisplayTransition;
        function canTransitionDisplay() {
            if (supportsDisplayTransition !== undefined) return supportsDisplayTransition;
            if (!window.CSS?.supports?.('transition-behavior', 'allow-discrete') || !document.body) {
                return false;
            }
            const probe = document.createElement('div');
            probe.style.cssText = 'transition: display 1s allow-discrete !important; display: block;';
            document.body.appendChild(probe);
            getComputedStyle(probe).display;
            probe.style.display = 'none';
            supportsDisplayTransition = getComputedStyle(probe).display === 'block';
            probe.remove();
            return supportsDisplayTransition;
        }

        function supportsTopLayerExit() {
            return window.CSS?.supports?.('overlay', 'auto') && canTransitionDisplay();
        }

        async function closeLandingPopup() {
            if (!popupDialog.open) return;
            if (!supportsTopLayerExit()) {
                popupDialog.setAttribute('data-closing', '');
                const animations = popupDialog.getAnimations({ subtree: true });
                if (animations.length > 0) {
                    await Promise.race([
                        Promise.allSettled(animations.map((a) => a.finished)),
                        new Promise((r) => setTimeout(r, 1000)),
                    ]);
                }
                if (!popupDialog.hasAttribute('data-closing')) return;
                popupDialog.removeAttribute('data-closing');
            }
            popupDialog.close();
        }

        if (closeBtn) {
            closeBtn.addEventListener('click', function () {
                closeLandingPopup();
            });
        }

        if (popupLink) {
            popupLink.addEventListener('click', function () {
                closeLandingPopup();
            });
        }

        popupDialog.addEventListener('cancel', function (event) {
            event.preventDefault();
            closeLandingPopup();
        });

        if (!('closedBy' in HTMLDialogElement.prototype)) {
            const isOutside = (e) => {
                const r = popupDialog.getBoundingClientRect();
                return e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
            };
            let pressedOutside = false;
            popupDialog.addEventListener('pointerdown', (e) => {
                pressedOutside = isOutside(e);
            });
            popupDialog.addEventListener('pointerup', (e) => {
                if (pressedOutside && isOutside(e)) {
                    closeLandingPopup();
                }
            });
        }

        setTimeout(function () {
            if (!popupDialog.open) {
                popupDialog.showModal();
            }
        }, 1000);
    });
</script>
@endpush

@endsection
