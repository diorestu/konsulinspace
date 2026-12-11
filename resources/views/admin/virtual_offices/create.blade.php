@extends('layouts.admin')

@section('title', 'Tambah Paket Virtual Office')
@section('page_title', 'Tambah Paket Virtual Office Baru')
@section('page_subtitle', 'Masukkan detail paket, harga sewa domisili, dan fasilitas yang didapatkan pelanggan')

@section('topbar_actions')
<a href="{{ route('admin.virtual-offices.index') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl border border-slate-200 text-slate-700 text-xs font-semibold hover:bg-slate-50 transition">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
    <span>Kembali</span>
</a>
@endsection

@section('content')
<form action="{{ route('admin.virtual-offices.store') }}" method="POST" class="max-w-4xl space-y-6">
    @csrf

    <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/80 shadow-xs space-y-6">
        <div class="border-b border-slate-100 pb-4">
            <h2 class="text-base font-bold text-slate-900">Informasi Dasar Paket</h2>
            <p class="text-xs text-slate-400 mt-0.5">Nama paket dan deskripsi singkat yang akan tampil di halaman depan.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <!-- Nama Paket -->
            <div class="sm:col-span-2">
                <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                    Nama Paket <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="Contoh: Gold Business, Platinum Corporate" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#d49f4a]/40 focus:border-[#001845] outline-none">
                @error('name')
                <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tagline / Ringkasan -->
            <div class="sm:col-span-2">
                <label for="tagline" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                    Tagline / Deskripsi Singkat
                </label>
                <input type="text" name="tagline" id="tagline" value="{{ old('tagline') }}" placeholder="Contoh: Solusi alamat legalitas resmi untuk PT & CV berkembang" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#d49f4a]/40 focus:border-[#001845] outline-none">
                @error('tagline')
                <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <!-- Harga Paket -->
            <div>
                <label for="price_monthly" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                    Nominal Harga (Rp) <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute left-3.5 top-2.5 text-xs font-bold text-slate-400">Rp</span>
                    <input type="number" step="1000" min="0" name="price_monthly" id="price_monthly" value="{{ old('price_monthly', 2600000) }}" placeholder="2600000" required class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#d49f4a]/40 focus:border-[#001845] outline-none">
                </div>
                @error('price_monthly')
                <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <!-- Periode & Keterangan Pajak (PPn) -->
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="billing_period" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Periode Penagihan
                    </label>
                    <input type="text" name="billing_period" id="billing_period" value="{{ old('billing_period', 'tahun') }}" placeholder="tahun" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#d49f4a]/40 focus:border-[#001845] outline-none">
                </div>
                <div>
                    <label for="price_note" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Keterangan Pajak (PPn)
                    </label>
                    <input type="text" name="price_note" id="price_note" value="{{ old('price_note', 'exclude PPn') }}" placeholder="exclude PPn" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#d49f4a]/40 focus:border-[#001845] outline-none">
                </div>
            </div>
        </div>

        <div class="border-t border-slate-100 pt-6">
            <label for="features_text" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                Fasilitas yang Didapat <span class="text-rose-500">*</span>
            </label>
            <textarea name="features_text" id="features_text" rows="6" placeholder="Meeting Room Facility 4 hours/month&#10;PT. Address & Mail&#10;Layanan Resepsionis & Penerimaan Tamu Profesional&#10;Zonasi Perkantoran Komersial untuk Pengurusan PKP" class="w-full p-4 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#d49f4a]/40 focus:border-[#001845] outline-none font-mono text-xs leading-relaxed">{{ old('features_text') }}</textarea>
            <p class="text-[11px] text-slate-400 mt-1.5 flex items-center gap-1.5">
                <svg class="w-4 h-4 text-[#001845] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Tuliskan <strong>satu fasilitas per baris</strong>. Format bullet / strip otomatis dirapikan oleh sistem.</span>
            </p>
            @error('features_text')
            <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <div class="border-t border-slate-100 pt-6">
            <label for="bonus" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                Bonus / Fasilitas Tambahan
            </label>
            <textarea name="bonus" id="bonus" rows="3" placeholder="Contoh: Gratis domisili 1 bulan, Diskon meeting room 10%" class="w-full p-4 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#d49f4a]/40 focus:border-[#001845] outline-none font-mono text-xs leading-relaxed">{{ old('bonus') }}</textarea>
            <p class="text-[11px] text-slate-400 mt-1.5 flex items-center gap-1.5">
                <svg class="w-4 h-4 text-[#001845] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Bonus tambahan yang diberikan kepada pelanggan paket ini (opsional).</span>
            </p>
            @error('bonus')
            <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <div class="border-t border-slate-100 pt-6 grid grid-cols-1 sm:grid-cols-3 gap-6">
            <!-- Status -->
            <div>
                <label for="status" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                    Status Publikasi <span class="text-rose-500">*</span>
                </label>
                <select name="status" id="status" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#d49f4a]/40 focus:border-[#001845] outline-none bg-white">
                    <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Aktif (Ditampilkan)</option>
                    <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Nonaktif (Draft)</option>
                </select>
                @error('status')
                <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <!-- Order Position -->
            <div>
                <label for="order_position" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                    Urutan Tampilan
                </label>
                <input type="number" min="0" name="order_position" id="order_position" value="{{ old('order_position', 1) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#d49f4a]/40 focus:border-[#001845] outline-none">
                <p class="text-[10px] text-slate-400 mt-1">Nilai lebih kecil tampil paling kiri/pertama.</p>
                @error('order_position')
                <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <!-- Is Popular Toggle -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                    Badge & Penekanan
                </label>
                <label class="flex items-center gap-3 p-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer">
                    <input type="checkbox" name="is_popular" value="1" {{ old('is_popular') ? 'checked' : '' }} class="w-4 h-4 text-[#001845] rounded focus:ring-[#d49f4a]/40 border-slate-300">
                    <span class="text-xs font-semibold text-slate-800">Paket Paling Populer</span>
                </label>
                <p class="text-[10px] text-slate-400 mt-1">Akan diberi bingkai aksen dan badge 'Paling Populer'.</p>
            </div>
        </div>

        <div class="border-t border-slate-100 pt-6 grid grid-cols-1 sm:grid-cols-2 gap-6">
            <!-- CTA Text -->
            <div>
                <label for="cta_text" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                    Teks Tombol Aksi (CTA)
                </label>
                <input type="text" name="cta_text" id="cta_text" value="{{ old('cta_text', 'Pilih Paket') }}" placeholder="Contoh: Pilih Gold / Hubungi Sales" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#d49f4a]/40 focus:border-[#001845] outline-none">
            </div>

            <!-- CTA Link -->
            <div>
                <label for="cta_link" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                    Link Tujuan Tombol (Opsional)
                </label>
                <input type="text" name="cta_link" id="cta_link" value="{{ old('cta_link') }}" placeholder="Kosongkan untuk otomatis mengarah ke kontak" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#d49f4a]/40 focus:border-[#001845] outline-none">
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('admin.virtual-offices.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 font-semibold text-xs hover:bg-slate-50 transition">
            Batal
        </a>
        <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#001845] hover:bg-[#050820] border border-[#d49f4a]/50 text-white font-semibold text-xs transition shadow-sm shadow-[#050820]/20">
            Simpan Paket Virtual Office
        </button>
    </div>
</form>
@endsection
