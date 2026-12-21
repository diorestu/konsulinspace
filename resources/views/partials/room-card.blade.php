@php
    $videoMedia = $room->media->firstWhere('file_type', 'video');
    $isMeeting = $room->category === 'meeting_room';
    $isUnavailable = $room->status !== 'available';
    $ctaPrefix = $ctaPrefix ?? 'popular_room';

    if ($isUnavailable) {
        $waMessage = rawurlencode("Halo Admin K-Space, saya melihat unit '{$room->name}' sedang tidak tersedia. Mohon info jika ada unit serupa atau kapan tersedia kembali. [KSW-RM]");
    } elseif ($isMeeting) {
        $waMessage = rawurlencode("Halo Admin K-Space, saya tertarik ingin menanyakan fasilitas Meeting Room '{$room->name}' di KonsulinSpace. [KSW-RM]");
    } else {
        $waMessage = rawurlencode("Halo Admin K-Space, saya tertarik ingin memesan ruangan '{$room->name}' ({$room->formatted_price}) di KonsulinSpace. [KSW-RM]");
    }
@endphp
<div class="bg-white rounded-2xl overflow-hidden border {{ $isUnavailable ? 'border-slate-200/80 opacity-90' : 'border-slate-200/90 hover:border-[#d49f4a]/70 hover:shadow-lg' }} shadow-xs transition-all duration-200 flex flex-col group">
    <!-- Thumbnail -->
    <div class="relative aspect-[16/10] overflow-hidden bg-slate-900">
        <img src="{{ $room->thumbnail_url }}" alt="{{ $room->name }}" class="w-full h-full object-cover {{ $isUnavailable ? 'opacity-70 grayscale-[30%]' : 'group-hover:scale-102' }} transition-transform duration-300">
        
        @if($videoMedia)
        <span class="absolute bottom-2.5 left-2.5 px-2 py-0.5 rounded text-[10px] font-bold bg-rose-600 text-white">
            Video
        </span>
        @endif

        @if($isUnavailable)
        <span class="absolute top-2.5 right-2.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-600 text-white shadow-xs">
            Tidak Tersedia
        </span>
        @elseif($isMeeting)
        <span class="absolute top-2.5 right-2.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#001845] border border-[#d49f4a]/50 text-white shadow-xs">
            Fasilitas Tambahan
        </span>
        @elseif($room->is_featured)
        <span class="absolute top-2.5 right-2.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#001845] border border-[#d49f4a]/60 text-[#f7c666] shadow-xs">
            Terpopuler
        </span>
        @endif
    </div>

    <!-- Card Body -->
    <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
        <div>
            <div class="text-[11px] font-medium text-slate-400 mb-1">
                {{ $room->category_label }} @if($room->capacity) &bull; {{ $room->capacity }} @endif
            </div>
            <h3 class="text-base font-bold text-[#050820] group-hover:text-[#9a6922] transition">
                <a href="{{ route('rooms.show', $room->slug) }}">
                    {{ $room->name }}
                </a>
            </h3>
            
            <!-- Rating Star -->
            <div class="flex items-center gap-1.5 mt-2.5">
                <div class="flex items-center text-[#e7af52]">
                    @for($i = 0; $i < 5; $i++)
                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    @endfor
                </div>
                <span class="text-xs font-semibold text-slate-700">4.9</span>
                <span class="text-[11px] text-slate-400">(48)</span>
            </div>
        </div>

        <!-- Pricing & Buttons -->
        <div class="pt-3 border-t border-slate-100 space-y-2.5">
            @if($isUnavailable)
            <div class="flex items-center justify-between">
                <span class="text-xs text-slate-400">Status</span>
                <span class="text-xs font-bold text-rose-700 bg-rose-50 border border-rose-200 px-2.5 py-0.5 rounded-md">Tidak Tersedia</span>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <a href="{{ route('rooms.show', $room->slug) }}" class="inline-flex items-center justify-center py-2 px-3 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50 text-xs font-semibold transition">
                    <span>Detail</span>
                </a>
                <a href="https://wa.me/{{ config('services.whatsapp.number', '6285183440300') }}?text={{ $waMessage }}" target="_blank" rel="noopener noreferrer" data-track-cta="whatsapp" data-cta-label="{{ $ctaPrefix }}_unavailable_{{ $room->slug }}" class="inline-flex items-center justify-center gap-1.5 py-2 px-3 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-semibold transition">
                    <svg class="w-3.5 h-3.5 shrink-0 fill-none stroke-current" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                    <span>Tanya</span>
                </a>
            </div>
            @elseif($isMeeting)
            <!-- Meeting Room: Tanpa harga, hanya sebagai fasilitas tambahan -->
            <div class="flex items-center justify-between">
                <span class="text-xs text-slate-400">Status</span>
                <span class="text-xs font-bold text-[#9a6922] bg-[#fdf8ee] border border-[#e8d09e] px-2 py-0.5 rounded-md">Fasilitas Tambahan</span>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <a href="{{ route('rooms.show', $room->slug) }}" class="inline-flex items-center justify-center py-2 px-3 rounded-xl border border-slate-200 text-[#050820] hover:border-[#d49f4a] hover:bg-[#fdf8ee] text-xs font-semibold transition">
                    <span>Detail</span>
                </a>
                <a href="https://wa.me/{{ config('services.whatsapp.number', '6285183440300') }}?text={{ $waMessage }}" target="_blank" rel="noopener noreferrer" data-track-cta="whatsapp" data-cta-label="{{ $ctaPrefix }}_tanya_{{ $room->slug }}" class="inline-flex items-center justify-center gap-1.5 py-2 px-3 rounded-xl bg-[#001845] hover:bg-[#050820] border border-[#d49f4a]/40 text-white text-xs font-semibold transition shadow-xs">
                    <svg class="w-3.5 h-3.5 shrink-0 fill-none stroke-current text-[#e7af52]" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                    <span>Tanya</span>
                </a>
            </div>
            @else
            <!-- Private Office: Menampilkan tarif sewa -->
            <div class="flex items-center justify-between">
                <span class="text-xs text-slate-400">Harga</span>
                <span class="text-sm font-bold text-[#050820]">{{ $room->formatted_price }}</span>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <a href="{{ route('rooms.show', $room->slug) }}" class="inline-flex items-center justify-center py-2 px-3 rounded-xl border border-slate-200 text-[#050820] hover:border-[#d49f4a] hover:bg-[#fdf8ee] text-xs font-semibold transition">
                    <span>Detail</span>
                </a>
                <a href="https://wa.me/{{ config('services.whatsapp.number', '6285183440300') }}?text={{ $waMessage }}" target="_blank" rel="noopener noreferrer" data-track-cta="whatsapp" data-cta-label="{{ $ctaPrefix }}_pesan_{{ $room->slug }}" class="inline-flex items-center justify-center gap-1.5 py-2 px-3 rounded-xl bg-[#001845] hover:bg-[#050820] border border-[#d49f4a]/40 text-white text-xs font-semibold transition shadow-xs">
                    <svg class="w-3.5 h-3.5 shrink-0 fill-none stroke-current text-[#e7af52]" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                    <span>Pesan</span>
                </a>
            </div>
            @endif
        </div>
    </div>
</div>
