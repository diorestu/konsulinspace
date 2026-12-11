@props([
    'type' => 'submit',
    'variant' => 'primary', // 'primary', 'secondary', 'outline', 'outline-primary', 'danger', 'dark'
    'size' => 'md', // 'sm', 'md', 'lg'
    'href' => null,
])

@php
    $baseClasses = 'inline-flex items-center justify-center font-semibold rounded-xl transition duration-150 active:scale-95 cursor-pointer disabled:opacity-50 disabled:pointer-events-none';

    $sizeClasses = match($size) {
        'sm' => 'px-3.5 py-1.5 text-xs',
        'lg' => 'px-8 py-3 text-sm',
        default => 'px-5 py-2.5 text-xs sm:text-sm',
    };

    $variantClasses = match($variant) {
        'primary' => 'bg-[#001845] hover:bg-[#050820] border border-[#d49f4a]/50 text-white shadow-xs',
        'secondary' => 'bg-[#d49f4a] hover:bg-[#e7af52] text-[#050820] font-bold shadow-xs',
        'outline' => 'border border-slate-300 hover:border-[#d49f4a] text-[#050820] hover:bg-[#fdf8ee]',
        'outline-primary' => 'border border-[#001845] text-[#001845] hover:bg-[#fdf8ee] hover:border-[#d49f4a]',
        'dark' => 'bg-[#050820] hover:bg-[#001845] border border-[#d49f4a]/40 text-white',
        'danger' => 'bg-rose-600 hover:bg-rose-700 text-white shadow-xs',
        default => 'bg-[#001845] hover:bg-[#050820] border border-[#d49f4a]/50 text-white',
    };
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => "$baseClasses $sizeClasses $variantClasses"]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => "$baseClasses $sizeClasses $variantClasses"]) }}>
        {{ $slot }}
    </button>
@endif
