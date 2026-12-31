@extends('layouts.app')

@section('title', 'Virtual Office BSD City Resmi PT/CV & PKP - KonsulinSpace')
@section('meta_description', 'Sewa Virtual Office resmi di Greenwich Business Park, BSD City. Lolos zonasi komersial untuk pendirian PT, CV, dan pengukuhan PKP. Hemat hingga 80% biaya kantor!')
@section('meta_keywords', 'virtual office bsd, virtual office bsd city, sewa virtual office tangerang, alamat domisili pt bsd, virtual office pkp bsd')

@section('content')

<!-- Hero Hard-Selling -->
<section class="relative bg-[#050820] text-white py-16 sm:py-24 border-b-2 border-[#d49f4a] overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="max-w-3xl space-y-6">
            <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-extrabold bg-[#d49f4a] text-[#050820] tracking-wide uppercase shadow-sm">
                <span>Promo Terbatas</span>
                <span>&bull;</span>
                <span>Resmi PT / CV &amp; PKP BSD City</span>
            </span>

            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight">
                Alamat Kantor Bergengsi di <span class="text-[#f7c666]">BSD City</span> — Mulai Usaha Legal Tanpa Sewa Kantor Mahal!
            </h1>

            <p class="text-sm sm:text-lg text-slate-300 leading-relaxed">
                Dapatkan alamat domisili bisnis resmi di <strong class="text-white">Greenwich Business Park, BSD City</strong> yang lolos zonasi komersial untuk pendirian PT, CV, hingga pengukuhan <strong class="text-white">PKP</strong>. Hemat hingga <strong class="text-[#f7c666]">80% biaya operasional</strong> sekarang juga.
            </p>

            <div class="flex flex-wrap items-center gap-4 pt-2">
                <a href="https://wa.me/{{ config('services.whatsapp.number', '6285183440300') }}?text={{ rawurlencode('Halo Admin K-Space, saya mau ambil promo Virtual Office BSD City dan konsultasi syarat PT/CV/PKP. [KSW-VOBSD]') }}" target="_blank" rel="noopener noreferrer" data-track-cta="whatsapp" data-cta-label="lp_vobsd_hero_wa" class="inline-flex items-center gap-2.5 px-6 py-4 rounded-xl bg-[#d49f4a] hover:bg-[#e7af52] text-[#050820] text-sm sm:text-base font-extrabold transition shadow-lg">
                    <span>Ambil Promo &amp; Konsultasi Gratis via WA</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
                <a href="#paket-vo" class="inline-flex items-center gap-2 px-6 py-4 rounded-xl border border-[#d49f4a]/60 hover:bg-[#001845] text-[#f7c666] text-sm sm:text-base font-bold transition">
                    <span>Lihat Paket &amp; Harga</span>
                </a>
            </div>

            <div class="pt-4 flex flex-wrap items-center gap-6 text-xs text-slate-300">
                <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-emerald-400"></span> Aktif dalam 1 Hari Kerja</span>
                <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-emerald-400"></span> Dokumen Gedung Lengkap (IMB &amp; Domisili)</span>
                <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-emerald-400"></span> Gratis Kuota Meeting Room</span>
            </div>
        </div>
    </div>
</section>

<!-- Kenapa Harus Sekarang (Value Props) -->
<section class="py-14 bg-slate-50 border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white rounded-2xl p-6 border border-slate-200/90 shadow-xs">
                <div class="text-2xl font-extrabold text-[#9a6922] mb-2">Hemat 80%</div>
                <h3 class="text-sm font-extrabold text-[#050820] mb-1">Tanpa Beban Sewa Tahunan</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Bayar hanya untuk alamat &amp; fasilitas yang Anda butuhkan, tanpa biaya maintenance gedung yang membengkak.</p>
            </div>
            <div class="bg-white rounded-2xl p-6 border border-slate-200/90 shadow-xs">
                <div class="text-2xl font-extrabold text-[#9a6922] mb-2">100% Legal</div>
                <h3 class="text-sm font-extrabold text-[#050820] mb-1">Zonasi Komersial PKP</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Berada di kawasan perkantoran resmi BSD City, siap untuk survei PKP, NIB OSS, dan rekening bank perusahaan.</p>
            </div>
            <div class="bg-white rounded-2xl p-6 border border-slate-200/90 shadow-xs">
                <div class="text-2xl font-extrabold text-[#9a6922] mb-2">Real-Time</div>
                <h3 class="text-sm font-extrabold text-[#050820] mb-1">Notifikasi Surat via WA</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Setiap surat pajak, bank, atau paket masuk langsung difoto dan dikirim notifikasinya ke WhatsApp Anda.</p>
            </div>
            <div class="bg-white rounded-2xl p-6 border border-slate-200/90 shadow-xs">
                <div class="text-2xl font-extrabold text-[#9a6922] mb-2">Siap Pakai</div>
                <h3 class="text-sm font-extrabold text-[#050820] mb-1">Akses Meeting Room 4K</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Butuh ketemu klien penting? Gunakan kuota Meeting Room representatif di Greenwich Business Park BSD.</p>
            </div>
        </div>
    </div>
</section>

<!-- Paket Virtual Office -->
<section id="paket-vo" class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <div class="w-12 h-1 bg-[#d49f4a] mx-auto mb-3"></div>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#050820] tracking-tight">Pilih Paket Virtual Office BSD</h2>
            <p class="text-xs sm:text-sm text-slate-600 mt-2">Harga transparan, tanpa biaya tersembunyi. Konsultasikan kebutuhan PT/CV Anda sekarang.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($virtualOfficePackages as $package)
                @include('partials.virtual-office-card', ['package' => $package])
            @endforeach
        </div>
    </div>
</section>

<!-- 3 Langkah Cepat -->
<section class="py-16 bg-slate-50 border-t border-slate-200">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="w-12 h-1 bg-[#d49f4a] mx-auto mb-3"></div>
        <h2 class="text-2xl sm:text-3xl font-extrabold text-[#050820] mb-10">Aktif dalam 3 Langkah Mudah</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-left">
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
                <span class="inline-flex w-9 h-9 rounded-xl bg-[#050820] text-[#f7c666] font-extrabold text-sm items-center justify-center mb-4">1</span>
                <h3 class="font-extrabold text-[#050820] text-base mb-1.5">Pilih Paket &amp; Konsultasi</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Hubungi Admin K-Space via WhatsApp untuk memilih paket dan cek kesesuaian KBLI / kebutuhan PKP Anda.</p>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
                <span class="inline-flex w-9 h-9 rounded-xl bg-[#050820] text-[#f7c666] font-extrabold text-sm items-center justify-center mb-4">2</span>
                <h3 class="font-extrabold text-[#050820] text-base mb-1.5">Kirim Dokumen &amp; Pembayaran</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Lengkapi data KTP/NPWP direktur dan selesaikan pembayaran secara aman dan transparan.</p>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
                <span class="inline-flex w-9 h-9 rounded-xl bg-[#050820] text-[#f7c666] font-extrabold text-sm items-center justify-center mb-4">3</span>
                <h3 class="font-extrabold text-[#050820] text-base mb-1.5">Domisili Siap Digunakan</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Perjanjian sewa &amp; surat keterangan domisili gedung terbit dalam 1 hari kerja, siap untuk akta notaris &amp; OSS.</p>
            </div>
        </div>
    </div>
</section>

<!-- Final Hard-Selling CTA -->
<section class="py-16 bg-[#050820] text-white border-t-2 border-[#d49f4a]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6">
        <h2 class="text-2xl sm:text-4xl font-extrabold tracking-tight">
            Jangan Tunda Legalitas Bisnis Anda — Amankan Alamat Kantor BSD Sekarang!
        </h2>
        <p class="text-xs sm:text-base text-slate-300 max-w-2xl mx-auto">
            Slot promo Virtual Office bulan ini terbatas. Klik tombol di bawah untuk langsung terhubung dengan tim konsultan kami.
        </p>
        <div class="flex flex-wrap items-center justify-center gap-4 pt-2">
            <a href="https://wa.me/{{ config('services.whatsapp.number', '6285183440300') }}?text={{ rawurlencode('Halo Admin K-Space, saya ingin booking Virtual Office BSD City sekarang. [KSW-VOBSD]') }}" target="_blank" rel="noopener noreferrer" data-track-cta="whatsapp" data-cta-label="lp_vobsd_bottom_wa" class="inline-flex items-center gap-2 px-7 py-4 rounded-xl bg-[#d49f4a] hover:bg-[#e7af52] text-[#050820] text-sm sm:text-base font-extrabold transition shadow-lg">
                <span>Chat WhatsApp Sekarang</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
            <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 px-6 py-4 rounded-xl border border-slate-600 hover:border-[#d49f4a] text-white text-sm font-bold transition">
                <span>Jadwalkan Survei Lokasi</span>
            </a>
        </div>
    </div>
</section>

@endsection
