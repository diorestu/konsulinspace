@php
    $priceNote = $package->price_note ?: 'exclude PPn';
    $isIncludePpn = str_contains(strtolower($priceNote), 'inc');
    $haystack = strtolower(($package->slug ?? '') . ' ' . ($package->name ?? ''));
    $isLegalBundling = $isLegalBundling ?? (str_contains($haystack, 'penerbitan') || str_contains($haystack, 'pendirian'));
    $isVoPlatinum = !$isLegalBundling && (strtolower($package->slug ?? '') === 'vo-platinum' || str_contains($haystack, 'platinum'));
@endphp
<div class="{{ $package->is_popular ? 'relative rounded-3xl p-8 border-2 border-[#d49f4a] bg-gradient-to-b from-white to-[#fdf8ee]/70 flex flex-col justify-between shadow-lg' : 'rounded-3xl p-8 border border-slate-200 bg-white flex flex-col justify-between hover:border-[#d49f4a] transition shadow-xs' }}">
    @if($package->is_popular)
    <span class="absolute -top-3.5 right-8 bg-[#001845] border border-[#d49f4a] text-[#f7c666] text-[11px] font-bold uppercase tracking-wider px-3.5 py-1 rounded-full shadow-sm">
        Paling Populer &amp; Hemat
    </span>
    @endif
    <div>
        <div class="flex items-start justify-between gap-4">
            <div>
                <h3 class="text-xl sm:text-2xl font-extrabold text-[#050820]">{{ $package->name }}</h3>
                @if($package->tagline)
                <p class="text-xs sm:text-sm text-slate-500 mt-1 leading-relaxed">{{ $package->tagline }}</p>
                @endif
            </div>
        </div>

        <div class="mt-6 mb-6 p-4 rounded-2xl bg-slate-50 border border-slate-200/80 flex flex-col items-start gap-2">
            @if($isLegalBundling)
            <span class="text-xs font-semibold text-slate-500">Mulai dari</span>
            @endif
            <span class="text-3xl sm:text-4xl font-extrabold text-[#050820] tracking-tight leading-none">{{ $package->formatted_price_monthly }}</span>
            @if(!$isLegalBundling)
            <span class="text-xs font-semibold text-slate-500">per tahun</span>
            @endif
            @if($isVoPlatinum)
            <span class="text-xs font-bold text-[#9a6922]">+ 2 Bulan Gratis</span>
            @endif
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $isIncludePpn ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200' }}">
                {{ $priceNote }}
            </span>
        </div>

        <div class="border-t border-slate-200/80 pt-5">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-3">Fasilitas Termasuk:</p>
            <ul class="space-y-3 text-sm text-slate-700">
                @if(!empty($package->features) && is_array($package->features))
                    @foreach($package->features as $feature)
                    <li class="flex items-start gap-2.5">
                        <div class="w-5 h-5 rounded-full bg-[#fdf8ee] border border-[#e8d09e] text-[#9a6922] flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-3 h-3 fill-none stroke-current" viewBox="0 0 24 24" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <span class="font-normal">{{ $feature }}</span>
                    </li>
                    @endforeach
                @endif
            </ul>
            @if(!empty($package->bonus))
            <div class="border-t border-slate-200/80 pt-5 mt-4">
                <p class="font-bold mb-3">Bonus:</p>
                <ul class="space-y-2 text-xs text-slate-700 leading-relaxed">
                    @php
                        $bonusLines = array_filter(explode("\n", trim((string) $package->bonus)));
                    @endphp
                    @foreach($bonusLines as $line)
                    <li class="flex items-start gap-2.5">
                        <div class="w-4 h-4 rounded-full bg-[#001845] text-[#f7c666] flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-2.5 h-2.5 fill-current" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                        </div>
                        <div class="whitespace-pre-wrap">{!! nl2br(e($line)) !!}</div>
                    </li>
                    @endforeach
                </ul>
            </div>
            @endif
        </div>
    </div>

    <div class="pt-8">
        @php
            $rawCtaLink = trim((string) ($package->cta_link ?? ''));
            $isSafeCtaLink = $rawCtaLink !== '' && preg_match('/^(https?:\/\/|\/|#|tel:|mailto:)/i', $rawCtaLink);
            $targetLink = $isSafeCtaLink
                ? $rawCtaLink
                : ('https://wa.me/' . config('services.whatsapp.number', '6285183440300') . '?text=' . urlencode('Halo Admin K-Space, saya tertarik dengan paket ' . $package->name . ' (' . $package->formatted_price_monthly . ' ' . $priceNote . '). [KSW-VO]'));
            $isExternal = str_starts_with(strtolower($targetLink), 'http://') || str_starts_with(strtolower($targetLink), 'https://');
            $isWa = str_contains(strtolower($targetLink), 'wa.me') || str_contains(strtolower($targetLink), 'whatsapp.com');
            $ctaLabelText = trim((string) ($package->cta_text ?? '')) !== '' ? trim((string) $package->cta_text) : 'Pilih Paket VO';
        @endphp
        <a href="{{ $targetLink }}" 
           @if($isExternal) target="_blank" rel="noopener noreferrer" @endif
           @if($isWa) data-track-cta="whatsapp" data-cta-label="virtual_office_{{ $package->slug }}" @endif 
           class="group w-full inline-flex items-center justify-center gap-2 py-3.5 px-6 rounded-2xl font-bold text-sm text-center {{ $package->is_popular ? 'bg-[#d49f4a] hover:bg-[#e7af52] text-[#050820] shadow-md shadow-[#d49f4a]/25 hover:shadow-lg hover:shadow-[#d49f4a]/35' : 'bg-[#001845] hover:bg-[#050820] border border-[#d49f4a]/50 text-white shadow-md shadow-[#050820]/20 hover:shadow-lg hover:shadow-[#050820]/30' }} transition-all duration-200 ease-out motion-safe:hover:-translate-y-0.5 active:scale-[0.98] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#001845]">
            <span>{{ $ctaLabelText }}</span>
            <svg class="w-4 h-4 shrink-0 {{ $package->is_popular ? 'text-[#050820]' : 'text-[#e7af52]' }} transition-transform duration-200 ease-out motion-safe:group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
            </svg>
        </a>
    </div>
</div>
