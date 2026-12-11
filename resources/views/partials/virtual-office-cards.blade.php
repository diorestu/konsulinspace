@php
    $allPackages = collect($packages ?? []);
    [$pendirianPackages, $voPackages] = $allPackages->partition(function ($pkg) {
        $haystack = strtolower(($pkg->slug ?? '') . ' ' . ($pkg->name ?? ''));
        return str_contains($haystack, 'penerbitan') || str_contains($haystack, 'pendirian');
    });

    $gridClass = function ($items) {
        $count = $items->count();
        if ($count === 1) {
            return 'max-w-xl mx-auto';
        }
        if ($count === 2) {
            return 'grid grid-cols-1 md:grid-cols-2 gap-6 max-w-4xl mx-auto';
        }
        return 'grid grid-cols-1 md:grid-cols-3 gap-6';
    };
@endphp

@if($allPackages->isEmpty())
    <div class="py-12 text-center bg-slate-50 rounded-2xl border border-slate-200">
        <p class="text-sm font-semibold text-slate-600">Belum ada paket Virtual Office yang tersedia.</p>
    </div>
@else
    @if($voPackages->isNotEmpty())
    <div class="{{ $gridClass($voPackages) }}">
        @foreach($voPackages as $package)
            @include('partials.virtual-office-card', ['package' => $package, 'isLegalBundling' => false])
        @endforeach
    </div>
    @endif

    @if($pendirianPackages->isNotEmpty())
    <div class="{{ $voPackages->isNotEmpty() ? 'mt-14 pt-12 border-t border-slate-200/80' : '' }}">
        @if($voPackages->isNotEmpty())
        <div class="mb-8 text-center max-w-xl mx-auto">
            <span class="inline-block px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-[#fdf8ee] text-[#9a6922] border border-[#e8d09e] mb-2">
                Bundling Legalitas Usaha
            </span>
            <h3 class="text-xl sm:text-2xl font-extrabold text-[#050820] tracking-tight">Paket Pendirian Perusahaan + Virtual Office</h3>
            <p class="text-xs sm:text-sm text-slate-500 mt-1.5">Solusi satu atap pendirian badan usaha resmi beserta alamat domisili komersial 1 tahun di BSD City.</p>
        </div>
        @endif

        <div class="{{ $gridClass($pendirianPackages) }}">
            @foreach($pendirianPackages as $package)
                @include('partials.virtual-office-card', ['package' => $package, 'isLegalBundling' => true])
            @endforeach
        </div>
    </div>
    @endif
@endif
