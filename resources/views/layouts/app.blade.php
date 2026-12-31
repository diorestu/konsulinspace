<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="scroll-smooth">
<head>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-5R57NP33"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
    </script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $currentPageSeo = \App\Models\PageSeo::forKey(request()->route()?->getName());
        $defaultTitle = $currentPageSeo?->meta_title ?: 'KonsulinSpace - Co-Working Space & Virtual Office BSD, Tangerang';
        $defaultDesc = $currentPageSeo?->meta_description ?: 'KonsulinSpace menyediakan ruang kerja fleksibel, private office, meeting room 4K, dan virtual office legalitas resmi di Greenwich Business Park, BSD City, Tangerang.';
        $defaultKeywords = $currentPageSeo?->meta_keywords ?: 'co-working space BSD, virtual office BSD, sewa kantor Tangerang, private office BSD City, meeting room BSD, alamat domisili PT Tangerang, izin PKP BSD, Greenwich Business Park, KonsulinSpace';
        $defaultRobots = $currentPageSeo?->robots ?: 'index, follow';
        $defaultCanonical = $currentPageSeo?->canonical_url ?: url()->current();
        $defaultOgTitle = $currentPageSeo?->og_title ?: $defaultTitle;
        $defaultOgDesc = $currentPageSeo?->og_description ?: $defaultDesc;
        $defaultOgImage = $currentPageSeo?->og_image ?: asset('images/og-image.png');
    @endphp
    <title>@yield('title', $defaultTitle)</title>
    <meta name="description" content="@yield('meta_description', $defaultDesc)">
    <meta name="keywords" content="@yield('meta_keywords', $defaultKeywords)">
    <meta name="author" content="KonsulinSpace">
    <meta name="robots" content="@yield('meta_robots', $defaultRobots)">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="canonical" href="@yield('canonical_url', $defaultCanonical)">

    <!-- Open Graph / Facebook / LinkedIn / WhatsApp -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', $defaultOgTitle)">
    <meta property="og:description" content="@yield('meta_description', $defaultOgDesc)">
    <meta property="og:image" content="@yield('og_image', $defaultOgImage)">
    <meta property="og:image:width" content="982">
    <meta property="og:image:height" content="972">
    <meta property="og:site_name" content="KonsulinSpace">
    <meta property="og:locale" content="id_ID">

    <!-- Twitter / X Cards -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ url()->current() }}">
    <meta name="twitter:title" content="@yield('title', $defaultOgTitle)">
    <meta name="twitter:description" content="@yield('meta_description', $defaultOgDesc)">
    <meta name="twitter:image" content="@yield('og_image', $defaultOgImage)">

    <!-- Favicon & App Icons -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <meta name="theme-color" content="#050820">

    <!-- Google Search Console Verification -->
    @if(config('services.google.site_verification'))
    <meta name="google-site-verification" content="{{ config('services.google.site_verification') }}">
    @endif

    <!-- Meta / Facebook Domain Verification -->
    @if($fbDomainVerification = config('services.meta.domain_verification', 'ffbs9yjsgaa6aha53grk41b4j0y6eq'))
    <meta name="facebook-domain-verification" content="{{ $fbDomainVerification }}" />
    @endif

    <!-- Google Tag Manager -->
    @if(config('services.google.gtm_id'))
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','{{ config('services.google.gtm_id') }}');</script>
    @endif
    <!-- End Google Tag Manager -->

    <!-- Google Analytics 4 (GA4 / gtag.js) -->
    @if(config('services.google.ga4_id'))
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ config('services.google.ga4_id') }}"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', '{{ config('services.google.ga4_id') }}');
    </script>
    @endif

    @if($metaPixelId = config('services.meta.pixel_id', '1174770498382697'))
    <!-- Meta Pixel Code -->
    <script>
    !function(f,b,e,v,n,t,s)
    {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
    n.callMethod.apply(n,arguments):n.queue.push(arguments)};
    if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
    n.queue=[];t=b.createElement(e);t.async=!0;
    t.src=v;s=b.getElementsByTagName(e)[0];
    s.parentNode.insertBefore(t,s)}(window, document,'script',
    'https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', '{{ $metaPixelId }}');
    fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
    src="https://www.facebook.com/tr?id={{ $metaPixelId }}&ev=PageView&noscript=1"
    /></noscript>
    <!-- End Meta Pixel Code -->
    @endif

    <!-- Google Fonts: Geist -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Geist', system-ui, -apple-system, sans-serif;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen overflow-x-hidden">

    <!-- Google Tag Manager (noscript) -->
    @if(config('services.google.gtm_id'))
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ config('services.google.gtm_id') }}"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    @endif
    <!-- End Google Tag Manager (noscript) -->

    <!-- Navigation Header -->
    <header class="relative md:sticky md:top-0 z-40 bg-white/95 backdrop-blur-md border-b border-[#d49f4a]/30 transition-all shadow-xs">
        <div class="h-1 w-full bg-gradient-to-r from-[#050820] via-[#d49f4a] to-[#050820]"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 md:h-[88px]">
                <!-- Brand Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <img src="{{ asset('images/konsulinspace-logo.png') }}" alt="KonsulinSpace Logo" class="h-11 sm:h-[60px] md:h-[70px] w-auto object-contain group-hover:opacity-90 transition">
                </a>

                <!-- Desktop Nav Items: Beranda, Virtual Office, Our Space, Blog, Kontak -->
                <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-600">
                    <a href="{{ route('home') }}" class="hover:text-[#001845] transition py-1 {{ request()->routeIs('home') && !request('category') ? 'text-[#001845] font-semibold border-b-2 border-[#d49f4a]' : '' }}">
                        {{ __('Beranda') }}
                    </a>
                    <a href="{{ route('home') }}#virtual-office" class="hover:text-[#001845] transition py-1">
                        {{ __('Virtual Office') }}
                    </a>
                    <a href="{{ route('rooms.catalog') }}" class="hover:text-[#001845] transition py-1 {{ request()->routeIs('rooms.catalog') ? 'text-[#001845] font-semibold border-b-2 border-[#d49f4a]' : '' }}">
                        {{ __('Our Space') }}
                    </a>
                    <a href="{{ route('blog.index') }}" class="hover:text-[#001845] transition py-1 {{ request()->routeIs('blog.*') ? 'text-[#001845] font-semibold border-b-2 border-[#d49f4a]' : '' }}">
                        {{ __('Blog') }}
                    </a>
                    <a href="{{ route('contact') }}" class="hover:text-[#001845] transition py-1 {{ request()->routeIs('contact') ? 'text-[#001845] font-semibold border-b-2 border-[#d49f4a]' : '' }}">
                        {{ __('Kontak') }}
                    </a>
                </nav>

                <!-- Action Button & Language Switcher -->
                <div class="hidden md:flex items-center gap-3">
                    @php($currentLocale = app()->getLocale())
                    <div class="relative" id="langSwitcher">
                        <button type="button" id="langSwitcherBtn" aria-expanded="false" aria-haspopup="true" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl border border-slate-200 bg-white text-[#050820] hover:border-[#d49f4a] hover:bg-[#fdf8ee] transition font-semibold text-sm tracking-wide cursor-pointer shadow-2xs">
                            <svg class="w-4 h-4 shrink-0 text-[#050820]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M3.6 9h16.8M3.6 15h16.8"/>
                                <path d="M12 3a13.5 13.5 0 0 0 0 18M12 3a13.5 13.5 0 0 1 0 18"/>
                            </svg>
                            <span>{{ strtoupper($currentLocale) }}</span>
                            <svg id="langChevron" class="w-3.5 h-3.5 text-slate-400 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div id="langSwitcherMenu" class="hidden absolute right-0 mt-2 w-40 rounded-xl bg-white border border-slate-200 shadow-lg py-1.5 z-50">
                            <a href="{{ route('lang.switch', 'id') }}" class="flex items-center justify-between px-3.5 py-2.5 text-sm hover:bg-[#fdf8ee] transition {{ $currentLocale === 'id' ? 'font-bold text-[#001845] bg-[#fdf8ee]/70' : 'text-slate-700' }}">
                                <span>Indonesia</span>
                                <span class="text-xs font-bold {{ $currentLocale === 'id' ? 'text-[#9a6922]' : 'text-slate-400' }}">ID</span>
                            </a>
                            <a href="{{ route('lang.switch', 'en') }}" class="flex items-center justify-between px-3.5 py-2.5 text-sm hover:bg-[#fdf8ee] transition {{ $currentLocale === 'en' ? 'font-bold text-[#001845] bg-[#fdf8ee]/70' : 'text-slate-700' }}">
                                <span>English</span>
                                <span class="text-xs font-bold {{ $currentLocale === 'en' ? 'text-[#9a6922]' : 'text-slate-400' }}">EN</span>
                            </a>
                        </div>
                    </div>

                    <a href="{{ route('contact') }}" data-track-cta="whatsapp" data-cta-label="header_pesan_ruangan" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#001845] hover:bg-[#050820] border border-[#d49f4a]/50 text-white font-semibold text-sm active:scale-95 transition shadow-xs">
                        <svg class="w-4 h-4 shrink-0 fill-none stroke-current text-[#e7af52]" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        <span>{{ __('Pesan Ruangan') }}</span>
                    </a>
                </div>

                <!-- Mobile Language Quick Switch & Menu Button -->
                <div class="md:hidden flex items-center gap-2">
                    <div class="inline-flex items-center p-0.5 rounded-lg bg-slate-100 border border-slate-200/80 text-[11px] font-bold">
                        <a href="{{ route('lang.switch', 'id') }}" class="px-2 py-1.5 rounded-md transition {{ $currentLocale === 'id' ? 'bg-[#001845] text-[#f7c666] shadow-2xs' : 'text-slate-600' }}">ID</a>
                        <a href="{{ route('lang.switch', 'en') }}" class="px-2 py-1.5 rounded-md transition {{ $currentLocale === 'en' ? 'bg-[#001845] text-[#f7c666] shadow-2xs' : 'text-slate-600' }}">EN</a>
                    </div>
                    <button id="mobileMenuBtn" type="button" aria-label="Toggle Menu" aria-expanded="false" aria-controls="mobileMenu" class="relative w-11 h-11 flex items-center justify-center rounded-lg text-[#001845] hover:text-[#050820] hover:bg-[#fdf8ee] active:scale-95 transition-all duration-200 focus:outline-none">
                        <svg id="hamburgerIcon" class="w-6 h-6 absolute transition-all duration-300 ease-out opacity-100 rotate-0 scale-100" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        <svg id="closeIcon" class="w-6 h-6 absolute transition-all duration-300 ease-out opacity-0 -rotate-90 scale-75 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Dropdown: Beranda, Virtual Office, Our Space, Blog, Kontak -->
            <div id="mobileMenu" class="md:hidden overflow-hidden max-h-0 opacity-0 -translate-y-2 pointer-events-none transition-all duration-300 ease-out border-t border-transparent flex flex-col gap-1 text-sm font-medium text-slate-700">
                <a href="{{ route('home') }}" class="py-3 hover:text-[#9a6922]">{{ __('Beranda') }}</a>
                <a href="{{ route('home') }}#virtual-office" class="py-3 hover:text-[#9a6922]">{{ __('Virtual Office') }}</a>
                <a href="{{ route('rooms.catalog') }}" class="py-3 hover:text-[#9a6922]">{{ __('Our Space') }}</a>
                <a href="{{ route('blog.index') }}" class="py-3 hover:text-[#9a6922]">{{ __('Blog') }}</a>
                <a href="{{ route('contact') }}" class="py-3 hover:text-[#9a6922]">{{ __('Kontak') }}</a>
                <div class="flex items-center justify-between py-2 border-t border-[#d49f4a]/15 mt-1 pt-3">
                    <span class="inline-flex items-center gap-2 text-slate-600">
                        <svg class="w-4 h-4 shrink-0 text-[#050820]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="M3.6 9h16.8M3.6 15h16.8"/>
                            <path d="M12 3a13.5 13.5 0 0 0 0 18M12 3a13.5 13.5 0 0 1 0 18"/>
                        </svg>
                        <span>{{ __('Bahasa') }}</span>
                    </span>
                    <div class="inline-flex items-center gap-1.5">
                        <a href="{{ route('lang.switch', 'id') }}" class="px-2.5 py-1 rounded-lg text-xs font-bold {{ $currentLocale === 'id' ? 'bg-[#001845] text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">ID</a>
                        <a href="{{ route('lang.switch', 'en') }}" class="px-2.5 py-1 rounded-lg text-xs font-bold {{ $currentLocale === 'en' ? 'bg-[#001845] text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">EN</a>
                    </div>
                </div>
                <div class="pt-2">
                    <a href="{{ route('contact') }}" data-track-cta="whatsapp" data-cta-label="mobile_pesan_ruangan" class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl bg-[#001845] border border-[#d49f4a]/50 text-white font-semibold">
                        <svg class="w-4 h-4 shrink-0 fill-none stroke-current text-[#e7af52]" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        <span>{{ __('Pesan Ruangan') }}</span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Global Alert / Flash Messages -->
    @if(session('success'))
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
        <div class="bg-[#fdf8ee] border border-[#e8d09e] text-[#050820] px-5 py-4 rounded-xl shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-[#001845] flex items-center justify-center text-[#e7af52] shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </div>
                <div>
                    <p class="font-semibold text-[#050820]">{{ session('success') }}</p>
                    <p class="text-xs text-[#9a6922]">Reservasi Anda telah tersimpan ke sistem kami.</p>
                </div>
            </div>
            @if(session('wa_url'))
            <a href="{{ session('wa_url') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#001845] hover:bg-[#050820] border border-[#d49f4a]/50 text-white font-semibold text-xs transition shrink-0">
                <svg class="w-4 h-4 fill-current text-[#e7af52]" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                Chat WhatsApp Sekarang
            </a>
            @endif
        </div>
    </div>
    @endif

    <!-- Main Content -->
    <main class="flex-grow overflow-x-hidden">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-[#050820] text-slate-400 pt-16 pb-12 border-t-2 border-[#d49f4a]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10 mb-12">
                <!-- Brand Info -->
                <div class="lg:col-span-2 space-y-4">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/konsulinspace-logo-white.png') }}" alt="KonsulinSpace Logo" class="h-[70px] w-auto object-contain">
                    </div>
                    <p class="text-xs text-slate-400 leading-relaxed max-w-sm">
                        {{ __('Penyedia private office siap huni, virtual office legalitas resmi PT/CV, dan fasilitas meeting room di BSD, Tangerang.') }}
                    </p>
                    <div class="pt-2 flex items-center gap-2.5 text-slate-400">
                        <span class="w-2 h-2 rounded-full bg-[#e7af52]"></span>
                        <span class="text-xs text-slate-300">{{ __('Jam Operasional: 08:00 - 20:00 WIB') }}</span>
                    </div>
                    <div class="pt-1 flex items-center gap-3">
                        <a href="https://www.instagram.com/konsulinspace" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="text-slate-400 hover:text-[#e7af52] transition">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                            </svg>
                        </a>
                        <a href="https://www.threads.net/@konsulinspace" target="_blank" rel="noopener noreferrer" aria-label="Threads" class="text-slate-400 hover:text-[#e7af52] transition">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12.186 24h-.007c-3.581-.024-6.334-1.205-8.184-3.509C2.35 18.44 1.5 15.586 1.472 12.01v-.017c.03-3.579.879-6.43 2.525-8.482C5.845 1.205 8.6.024 12.18 0h.014c2.746.02 5.043.725 6.826 2.098 1.677 1.29 2.858 3.13 3.509 5.467l-2.04.569c-1.104-3.96-3.898-5.984-8.304-6.015-2.91.022-5.11.936-6.54 2.717C4.307 6.504 3.616 8.914 3.589 12c.027 3.086.718 5.496 2.057 7.164 1.43 1.783 3.631 2.698 6.54 2.717 2.623-.02 4.358-.631 5.8-2.045 1.647-1.613 1.618-3.593 1.09-4.798-.31-.71-.873-1.3-1.634-1.75-.192 1.352-.622 2.446-1.284 3.272-.886 1.102-2.14 1.704-3.73 1.79-1.202.065-2.361-.218-3.259-.801-1.063-.689-1.685-1.74-1.752-2.964-.065-1.19.408-2.285 1.33-3.082.88-.76 2.119-1.207 3.583-1.291a13.853 13.853 0 0 1 3.02.142c-.126-.742-.375-1.332-.75-1.757-.513-.586-1.308-.883-2.359-.89h-.029c-.844 0-1.992.232-2.721 1.32l-1.757-1.18c.98-1.454 2.568-2.256 4.478-2.256h.044c3.194.02 5.097 1.975 5.287 5.388.108.046.216.094.321.142 1.49.7 2.58 1.761 3.154 3.07.797 1.82.871 4.79-1.548 7.158-1.85 1.81-4.094 2.628-7.277 2.65Zm1.003-11.69c-.242 0-.487.007-.739.021-1.836.103-2.98.946-2.916 2.143.067 1.256 1.452 1.839 2.784 1.767 1.224-.065 2.818-.543 3.086-3.71a10.5 10.5 0 0 0-2.215-.221Z"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Nav Column 1 -->
                <div>
                    <h4 class="text-white text-sm font-semibold tracking-wider uppercase mb-4 flex items-center gap-2">
                        <span class="w-1.5 h-3.5 bg-[#d49f4a] inline-block"></span>
                        <span>{{ __('Layanan') }}</span>
                    </h4>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="{{ route('rooms.catalog', ['category' => 'virtual_office']) }}" class="hover:text-[#e7af52] transition">{{ __('Virtual Office') }}</a></li>
                        <li><a href="{{ route('rooms.catalog', ['category' => 'private_office']) }}" class="hover:text-[#e7af52] transition">{{ __('Private Office') }}</a></li>
                        <li><a href="{{ route('rooms.catalog', ['category' => 'meeting_room']) }}" class="hover:text-[#e7af52] transition">{{ __('Meeting Room') }}</a></li>
                        <li><a href="https://legalbykonsulin.id/" target="_blank" rel="noopener noreferrer" class="hover:text-[#e7af52] transition">{{ __('Pendirian CV') }}</a></li>
                        <li><a href="https://legalbykonsulin.id/" target="_blank" rel="noopener noreferrer" class="hover:text-[#e7af52] transition">{{ __('Pendirian PT') }}</a></li>
                        <li><a href="https://legalbykonsulin.id/" target="_blank" rel="noopener noreferrer" class="hover:text-[#e7af52] transition">{{ __('Bundling Produk') }}</a></li>
                    </ul>
                </div>

                <!-- Nav Column 2 -->
                <div>
                    <h4 class="text-white text-sm font-semibold tracking-wider uppercase mb-4 flex items-center gap-2">
                        <span class="w-1.5 h-3.5 bg-[#d49f4a] inline-block"></span>
                        <span>{{ __('Company') }}</span>
                    </h4>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="{{ route('home') }}" class="hover:text-[#e7af52] transition">{{ __('Tentang Kami') }}</a></li>
                        <li><a href="https://wa.me/{{ config('services.whatsapp.number', '6285183440300') }}?text={{ rawurlencode('Halo Admin K-Space, saya tertarik untuk menjalin kemitraan dengan KonsulinSpace. [KSW-FTR-PARTNER]') }}" target="_blank" rel="noopener noreferrer" data-track-cta="whatsapp" data-cta-label="footer_kemitraan_whatsapp" class="hover:text-[#e7af52] transition">{{ __('Kemitraan') }}</a></li>
                        <li><a href="https://www.instagram.com/konsulinspace" target="_blank" rel="noopener noreferrer" class="hover:text-[#e7af52] transition">{{ __('Promo') }}</a></li>
                        <li><a href="{{ route('blog.index') }}" class="hover:text-[#e7af52] transition">{{ __('Blog & Artikel Bisnis') }}</a></li>
                    </ul>
                </div>

                <!-- Contact & Office -->
                <div>
                    <h4 class="text-white text-sm font-semibold tracking-wider uppercase mb-4 flex items-center gap-2">
                        <span class="w-1.5 h-3.5 bg-[#d49f4a] inline-block"></span>
                        <span>{{ __('Hubungi Kami') }}</span>
                    </h4>
                    <p class="text-sm text-slate-300 mb-2"><strong>KonsulinSpace Hub:</strong></p>
                    <p class="text-xs text-slate-400 leading-relaxed mb-4">
                        Greenwich Business Park, Blok B1<br>
                        Kec. Pagedangan, Kabupaten Tangerang, Banten 15331
                    </p>
                    <div class="space-y-1.5 text-xs">
                        <p class="flex items-center gap-2 text-slate-300">
                            <span class="text-[#e7af52] font-semibold">WA:</span> <a href="https://wa.me/{{ config('services.whatsapp.number', '6285183440300') }}?text={{ rawurlencode('Halo Admin K-Space, saya ingin bertanya mengenai layanan KonsulinSpace. [KSW-FTR]') }}" target="_blank" rel="noopener noreferrer" data-track-cta="whatsapp" data-cta-label="footer_whatsapp_admin_kspace" class="hover:text-[#f7c666] transition">Admin K-Space: {{ config('services.whatsapp.display', '085183440300') }}</a>
                        </p>
                        <p class="flex items-center gap-2 text-slate-300">
                            <span class="text-[#e7af52] font-semibold">Email:</span> info@konsulin.id
                        </p>
                    </div>
                </div>
            </div>

            <div class="pt-8 border-t border-[#d49f4a]/20 text-xs text-slate-500 flex flex-col sm:flex-row items-center justify-between gap-4">
                <p>&copy; {{ date('Y') }} KonsulinSpace. {{ __('Hak Cipta Dilindungi Undang-Undang.') }}</p>
                <div class="flex items-center gap-6">
                    <a href="{{ route('home') }}#faq" class="hover:text-[#e7af52] transition">FAQ</a>
                    <a href="{{ route('contact') }}" class="hover:text-[#e7af52] transition">{{ __('Kontak & Reservasi') }}</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Floating Action Container (Scroll to Top & WhatsApp) -->
    <div class="fixed bottom-4 right-4 sm:bottom-6 sm:right-6 z-50 flex flex-col items-end gap-3 select-none">
        
        <!-- Scroll to Top Button (Diatas Button WhatsApp) -->
        <button type="button" id="scrollToTopBtn" aria-label="Scroll ke Atas" title="Kembali ke atas" class="opacity-0 pointer-events-none translate-y-3 transition-all duration-300 w-11 h-11 rounded-full bg-white text-[#001845] hover:text-[#9a6922] hover:bg-[#fdf8ee] border border-[#d49f4a]/40 shadow-md flex items-center justify-center active:scale-95 group focus:outline-none cursor-pointer">
            <svg class="w-5 h-5 transform group-hover:-translate-y-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7"/>
            </svg>
        </button>

        <!-- Floating WhatsApp CTA Button -->
        <a href="https://wa.me/{{ config('services.whatsapp.number', '6285183440300') }}?text={{ rawurlencode('Halo Admin K-Space, saya tertarik dengan layanan Private Office / Virtual Office. [KSW-FLT]') }}" target="_blank" rel="noopener noreferrer" data-track-cta="whatsapp" data-cta-label="floating_whatsapp_admin_kspace" class="flex items-center gap-2.5 bg-[#001845] hover:bg-[#050820] border border-[#d49f4a]/60 text-white px-4 py-3 rounded-full shadow-lg shadow-[#050820]/30 hover:scale-105 active:scale-95 transition">
            <svg class="w-6 h-6 fill-current text-[#e7af52]" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
            <span class="text-sm font-semibold hidden sm:inline">WhatsApp Admin K-Space</span>
        </a>
    </div>

    <!-- Universal WhatsApp CTA & Analytics Tracking -->
    <script>
        window.dataLayer = window.dataLayer || [];
        // Persist UTM parameters across navigation for GA4/GTM attribution
        (function () {
            const params = new URLSearchParams(window.location.search);
            ['utm_source', 'utm_medium', 'utm_campaign'].forEach(function (key) {
                const val = params.get(key);
                if (val) {
                    sessionStorage.setItem('ks_' + key, val);
                }
            });
        })();

        window.getKsUtmParams = function () {
            return {
                utm_source: sessionStorage.getItem('ks_utm_source') || '',
                utm_medium: sessionStorage.getItem('ks_utm_medium') || '',
                utm_campaign: sessionStorage.getItem('ks_utm_campaign') || ''
            };
        };

        window.trackWhatsAppClick = function(label, href) {
            const utms = window.getKsUtmParams();
            const eventData = {
                'event': 'click_whatsapp',
                'event_category': 'Conversion',
                'event_action': 'Click WhatsApp CTA',
                'event_label': label || 'WhatsApp CTA',
                'link_url': href || '',
                'target_url': href || '',
                'page_location': window.location.href,
                'page_path': window.location.pathname,
                'utm_source': utms.utm_source,
                'utm_medium': utms.utm_medium,
                'utm_campaign': utms.utm_campaign
            };
            window.dataLayer.push(eventData);
            if (typeof window.gtag === 'function') {
                window.gtag('event', 'click_whatsapp', {
                    'event_category': 'Engagement',
                    'event_label': label,
                    'link_url': href || '',
                    'page_path': window.location.pathname,
                    'utm_source': utms.utm_source,
                    'utm_medium': utms.utm_medium,
                    'utm_campaign': utms.utm_campaign,
                    'value': 1
                });
            }
            if (typeof window.fbq === 'function') {
                window.fbq('track', 'Contact', {
                    'content_name': label
                });
            }
        };

        document.addEventListener('DOMContentLoaded', function() {
            document.addEventListener('click', function(e) {
                const cta = e.target.closest('a[href*="wa.me"], a[href*="api.whatsapp.com"], a[href*="085183440300"], [data-track-cta="whatsapp"]');
                if (cta) {
                    const label = cta.getAttribute('data-cta-label') || cta.innerText.trim() || 'WhatsApp CTA';
                    const href = cta.getAttribute('href') || '';
                    window.trackWhatsAppClick(label, href);
                }
            });

            @if(session('success'))
            const successKey = 'ks_form_tracked_' + window.location.pathname;
            if (!sessionStorage.getItem(successKey)) {
                const utms = window.getKsUtmParams();
                window.dataLayer.push({
                    'event': 'booking_visit_success',
                    'page_path': window.location.pathname,
                    'utm_source': utms.utm_source,
                    'utm_medium': utms.utm_medium,
                    'utm_campaign': utms.utm_campaign
                });
                if (typeof window.gtag === 'function') {
                    window.gtag('event', 'booking_visit_success', {
                        'page_path': window.location.pathname,
                        'utm_source': utms.utm_source,
                        'utm_medium': utms.utm_medium,
                        'utm_campaign': utms.utm_campaign
                    });
                }
                sessionStorage.setItem(successKey, '1');
            }
            @endif
        });
    </script>

    <!-- Mobile menu toggle script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const btn = document.getElementById('mobileMenuBtn');
            const menu = document.getElementById('mobileMenu');
            const hamburger = document.getElementById('hamburgerIcon');
            const close = document.getElementById('closeIcon');

            if (btn && menu) {
                btn.addEventListener('click', function() {
                    const isExpanded = btn.getAttribute('aria-expanded') === 'true';
                    if (isExpanded) {
                        btn.setAttribute('aria-expanded', 'false');
                        menu.classList.remove('max-h-[500px]', 'opacity-100', 'translate-y-0', 'pb-6', 'pt-2', 'border-[#d49f4a]/20');
                        menu.classList.add('max-h-0', 'opacity-0', '-translate-y-2', 'pointer-events-none', 'border-transparent');
                        hamburger.classList.remove('opacity-0', 'rotate-90', 'scale-75', 'pointer-events-none');
                        hamburger.classList.add('opacity-100', 'rotate-0', 'scale-100');
                        close.classList.remove('opacity-100', 'rotate-0', 'scale-100');
                        close.classList.add('opacity-0', '-rotate-90', 'scale-75', 'pointer-events-none');
                    } else {
                        btn.setAttribute('aria-expanded', 'true');
                        menu.classList.remove('max-h-0', 'opacity-0', '-translate-y-2', 'pointer-events-none', 'border-transparent');
                        menu.classList.add('max-h-[500px]', 'opacity-100', 'translate-y-0', 'pb-6', 'pt-2', 'border-[#d49f4a]/20');
                        hamburger.classList.remove('opacity-100', 'rotate-0', 'scale-100');
                        hamburger.classList.add('opacity-0', 'rotate-90', 'scale-75', 'pointer-events-none');
                        close.classList.remove('opacity-0', '-rotate-90', 'scale-75', 'pointer-events-none');
                        close.classList.add('opacity-100', 'rotate-0', 'scale-100');
                    }
                });
            }

            const langBtn = document.getElementById('langSwitcherBtn');
            const langMenu = document.getElementById('langSwitcherMenu');
            const langSwitcher = document.getElementById('langSwitcher');
            const langChevron = document.getElementById('langChevron');

            const closeLangMenu = function() {
                if (!langMenu || !langBtn) return;
                langMenu.classList.add('hidden');
                langBtn.setAttribute('aria-expanded', 'false');
                if (langChevron) langChevron.classList.remove('rotate-180');
            };

            if (langBtn && langMenu) {
                langBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const willOpen = langMenu.classList.contains('hidden');
                    langMenu.classList.toggle('hidden', !willOpen);
                    langBtn.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
                    if (langChevron) langChevron.classList.toggle('rotate-180', willOpen);
                });

                document.addEventListener('click', function(e) {
                    if (langSwitcher && !langSwitcher.contains(e.target)) {
                        closeLangMenu();
                    }
                });

                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape') {
                        closeLangMenu();
                    }
                });
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
