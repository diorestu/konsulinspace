@extends('layouts.app')

@section('title', 'Our Space & Virtual Office - KonsulinSpace BSD')
@section('meta_description', 'Lihat katalog pilihan private office siap huni, fasilitas meeting room, dan paket legalitas domisili virtual office resmi di Greenwich Business Park, BSD City, Tangerang.')
@section('meta_keywords', 'private office BSD, virtual office BSD, meeting room BSD Tangerang, sewa kantor BSD City, pendirian PT BSD, KonsulinSpace')

@section('content')

<!-- Header Banner -->
<section class="bg-[#050820] text-white py-14 sm:py-16 border-b-2 border-[#d49f4a]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-[#001845] border border-[#d49f4a]/50 text-[#f7c666] tracking-wide mb-3">
                Our Space &amp; Virtual Office
            </span>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">
                Pilihan Ruang Kantor &amp; Virtual Office di BSD
            </h1>
            <p class="text-sm sm:text-base text-slate-300 mt-3 leading-relaxed">
                Temukan unit Private Office siap huni, fasilitas Meeting Room representatif, dan paket legalitas domisili Virtual Office resmi di Greenwich Business Park, BSD City.
            </p>
        </div>
    </div>
</section>

<!-- Filter & Search Toolbar -->
<section class="py-4 md:py-6 bg-white border-b border-slate-200 md:sticky md:top-[88px] z-30 shadow-xs">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            
            <!-- Category Tabs: Hanya Private Office & Virtual Office (+ Meeting Room sebagai fasilitas) -->
            <div class="flex items-center gap-1.5 overflow-x-auto pb-1 md:pb-0 scrollbar-none text-xs">
                <a href="{{ route('rooms.catalog', ['category' => 'all']) }}" class="px-3.5 py-2 rounded-xl font-medium transition shrink-0 {{ ($selectedCategory ?? 'all') === 'all' ? 'bg-[#001845] text-[#f7c666] border border-[#d49f4a]/50 shadow-xs' : 'bg-slate-100 text-slate-600 hover:text-[#050820] hover:bg-[#fdf8ee]' }}">
                    Semua Space
                </a>
                <a href="{{ route('rooms.catalog', ['category' => 'private_office']) }}" class="px-3.5 py-2 rounded-xl font-medium transition shrink-0 {{ ($selectedCategory ?? '') === 'private_office' ? 'bg-[#001845] text-[#f7c666] border border-[#d49f4a]/50 shadow-xs' : 'bg-slate-100 text-slate-600 hover:text-[#050820] hover:bg-[#fdf8ee]' }}">
                    Private Office
                </a>
                <a href="{{ route('rooms.catalog', ['category' => 'virtual_office']) }}" class="px-3.5 py-2 rounded-xl font-medium transition shrink-0 {{ ($selectedCategory ?? '') === 'virtual_office' ? 'bg-[#001845] text-[#f7c666] border border-[#d49f4a]/50 shadow-xs' : 'bg-slate-100 text-slate-600 hover:text-[#050820] hover:bg-[#fdf8ee]' }}">
                    Virtual Office
                </a>
                <a href="{{ route('rooms.catalog', ['category' => 'meeting_room']) }}" class="px-3.5 py-2 rounded-xl font-medium transition shrink-0 {{ ($selectedCategory ?? '') === 'meeting_room' ? 'bg-[#001845] text-[#f7c666] border border-[#d49f4a]/50 shadow-xs' : 'bg-slate-100 text-slate-600 hover:text-[#050820] hover:bg-[#fdf8ee]' }}">
                    Meeting Room (Fasilitas)
                </a>
            </div>

            <!-- Search Input -->
            <form action="{{ route('rooms.catalog') }}" method="GET" class="w-full md:w-72 relative">
                @if(($selectedCategory ?? 'all') !== 'all')
                <input type="hidden" name="category" value="{{ $selectedCategory }}">
                @endif
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama ruangan..." class="w-full pl-9 pr-4 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#d49f4a]/40 focus:border-[#d49f4a] outline-none">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </form>
        </div>
    </div>
</section>

<!-- Content Catalog Section -->
<section class="py-16 bg-slate-50 min-h-[60vh]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        @if(($selectedCategory ?? 'all') === 'virtual_office')
            <!-- Virtual Office View Only -->
            <div class="mb-10 text-center max-w-xl mx-auto">
                <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-[#fdf8ee] text-[#9a6922] border border-[#e8d09e] mb-2">Legalitas &amp; Domisili</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#050820] tracking-tight">Paket Virtual Office &amp; Penerbitan Usaha</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-2">Alamat domisili komersial resmi dan pengurusan legalitas pendirian usaha di Greenwich Business Park, BSD City.</p>
            </div>

            @include('partials.virtual-office-cards', ['packages' => $virtualOfficePackages])

        @else
            <!-- Rooms Grid (Private Office & Meeting Room) -->
            @if(($selectedCategory ?? 'all') === 'all')
            <div class="mb-8 flex items-center justify-between">
                <div>
                    <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">Pilihan Ruang Kantor &amp; Fasilitas</h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Unit Private Office siap pakai dan fasilitas ruang rapat representatif.</p>
                </div>
            </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($rooms as $room)
                    @include('partials.room-card', ['room' => $room, 'ctaPrefix' => 'catalog'])
                @empty
                <div class="col-span-full py-16 text-center bg-white rounded-3xl border border-slate-200">
                    <svg class="w-12 h-12 mx-auto text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    <p class="text-base font-bold text-slate-800 mt-3">Tidak ada ruangan yang ditemukan</p>
                    <p class="text-xs text-slate-500 mt-1">Coba gunakan kata kunci pencarian lain atau pilih kategori berbeda.</p>
                    <a href="{{ route('rooms.catalog') }}" class="inline-block mt-4 px-4 py-2 rounded-xl bg-[#001845] hover:bg-[#050820] border border-[#d49f4a]/50 text-white text-xs font-semibold">
                        Reset Filter
                    </a>
                </div>
                @endforelse
            </div>

            @if($rooms->hasPages())
            <div class="mt-10">
                {{ $rooms->links() }}
            </div>
            @endif

            @if(($selectedCategory ?? 'all') === 'all')
            <!-- Virtual Office Section (Ambil dari Paket Beranda) -->
            <div class="mt-20 pt-16 border-t border-slate-200">
                <div class="mb-10 text-center max-w-xl mx-auto">
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-[#fdf8ee] text-[#9a6922] border border-[#e8d09e] mb-2">Legalitas &amp; Domisili</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-[#050820] tracking-tight">Paket Virtual Office &amp; Penerbitan Usaha</h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-2">Alamat domisili komersial resmi dan pengurusan legalitas pendirian usaha di Greenwich Business Park, BSD City.</p>
                </div>

                @include('partials.virtual-office-cards', ['packages' => $virtualOfficePackages])
            </div>
            @endif

        @endif

    </div>
</section>

@endsection
