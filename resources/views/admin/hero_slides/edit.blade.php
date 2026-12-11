@extends('layouts.admin')

@section('title', 'Edit Slide Hero Carousel')
@section('page_title', 'Edit Slide Hero Carousel')
@section('page_subtitle', 'Perbarui gambar banner, opsi teks, urutan, atau status slide')

@section('topbar_actions')
<a href="{{ route('admin.hero-slides.index') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl border border-slate-200 text-slate-700 text-xs font-semibold hover:bg-slate-50 transition">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
    <span>Kembali</span>
</a>
@endsection

@section('content')
<form action="{{ route('admin.hero-slides.update', $slide->id) }}" method="POST" enctype="multipart/form-data" class="max-w-4xl space-y-6">
    @csrf
    @method('PUT')

    <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/80 shadow-xs space-y-6">
        
        <!-- Opsi Tampilan: Text vs Images Only -->
        <div class="border-b border-slate-100 pb-6">
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-3">
                Opsi Tampilan Carousel <span class="text-rose-500">*</span>
            </label>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <label class="relative flex items-start p-4 rounded-xl border-2 cursor-pointer transition has-[:checked]:border-[#d49f4a] has-[:checked]:bg-[#fdf8ee]/60 border-slate-200 hover:border-slate-300">
                    <input type="radio" name="slide_type" value="with_text" id="typeWithText" {{ old('slide_type', $slide->slide_type) === 'with_text' ? 'checked' : '' }} class="mt-1 text-[#001845] focus:ring-[#d49f4a]/40">
                    <div class="ml-3">
                        <span class="block text-sm font-bold text-slate-900">Dengan Teks & Tombol CTA</span>
                        <span class="block text-xs text-slate-500 mt-0.5">Menampilkan gradient overlay elegan, badge lokasi, judul, deskripsi, dan tombol aksi di atas gambar.</span>
                    </div>
                </label>

                <label class="relative flex items-start p-4 rounded-xl border-2 cursor-pointer transition has-[:checked]:border-[#d49f4a] has-[:checked]:bg-[#fdf8ee]/60 border-slate-200 hover:border-slate-300">
                    <input type="radio" name="slide_type" value="image_only" id="typeImageOnly" {{ old('slide_type', $slide->slide_type) === 'image_only' ? 'checked' : '' }} class="mt-1 text-[#001845] focus:ring-[#d49f4a]/40">
                    <div class="ml-3">
                        <span class="block text-sm font-bold text-slate-900">Images Only (Banner Bersih)</span>
                        <span class="block text-xs text-slate-500 mt-0.5">Hanya menampilkan gambar banner penuh (tanpa teks dan tombol overlay) dalam rasio 21:9.</span>
                    </div>
                </label>
            </div>
            @error('slide_type')
            <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <!-- Preview & Ganti Gambar -->
        <div class="border-b border-slate-100 pb-6 space-y-4">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Gambar Banner Saat Ini</h3>
                <div class="mt-2 w-full max-w-lg aspect-[21/9] rounded-2xl overflow-hidden bg-slate-900 border border-slate-200 shadow-xs">
                    <img src="{{ $slide->image_url }}" alt="{{ $slide->title ?: 'Slide Banner' }}" class="w-full h-full object-cover">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                <div>
                    <label for="image_file" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Ganti dengan File Gambar Baru (Opsional)
                    </label>
                    <input type="file" name="image_file" id="image_file" accept="image/*" class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#fdf8ee] file:text-[#001845] hover:file:bg-[#fbf1da] file:cursor-pointer border border-slate-200 rounded-xl p-2">
                    @error('image_file')
                    <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="image_url_input" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Atau Ganti Link / URL Gambar Eksternal
                    </label>
                    <input type="url" name="image_url_input" id="image_url_input" value="{{ old('image_url_input', str_starts_with($slide->image_path, 'http') ? $slide->image_path : '') }}" placeholder="https://images.unsplash.com/photo-..." class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#d49f4a]/40 focus:border-[#001845] outline-none">
                    @error('image_url_input')
                    <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Kolom Teks & CTA (Hanya untuk 'with_text') -->
        <div id="textContentSection" class="space-y-6">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Konten Teks & Tombol Overlay</h3>
                <p class="text-xs text-slate-400 mt-0.5">Informasi yang akan tampil di atas slide carousel.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Badge Text -->
                <div>
                    <label for="badge_text" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Label / Badge Atas
                    </label>
                    <input type="text" name="badge_text" id="badge_text" value="{{ old('badge_text', $slide->badge_text) }}" placeholder="Contoh: Greenwich Business Park, BSD City" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#d49f4a]/40 focus:border-[#001845] outline-none">
                </div>

                <!-- Title -->
                <div>
                    <label for="title" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Judul Utama Slide
                    </label>
                    <input type="text" name="title" id="title" value="{{ old('title', $slide->title) }}" placeholder="Contoh: Ruang Kerja & Virtual Office di BSD" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#d49f4a]/40 focus:border-[#001845] outline-none">
                </div>

                <!-- Subtitle / Deskripsi -->
                <div class="sm:col-span-2">
                    <label for="subtitle" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Deskripsi / Subtitle Slide
                    </label>
                    <textarea name="subtitle" id="subtitle" rows="3" placeholder="Deskripsi ringkas yang menarik perhatian pengunjung..." class="w-full p-4 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#d49f4a]/40 focus:border-[#001845] outline-none">{{ old('subtitle', $slide->subtitle) }}</textarea>
                </div>

                <!-- CTA Primary -->
                <div>
                    <label for="cta_primary_text" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Tombol Utama (CTA 1)
                    </label>
                    <div class="space-y-2">
                        <input type="text" name="cta_primary_text" id="cta_primary_text" value="{{ old('cta_primary_text', $slide->cta_primary_text) }}" placeholder="Teks tombol (e.g. Lihat Ruangan)" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#d49f4a]/40 focus:border-[#001845] outline-none">
                        <input type="text" name="cta_primary_link" id="cta_primary_link" value="{{ old('cta_primary_link', $slide->cta_primary_link) }}" placeholder="Link tujuan (e.g. #ruangan atau /rooms)" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-xs font-mono focus:ring-2 focus:ring-[#d49f4a]/40 focus:border-[#001845] outline-none">
                    </div>
                </div>

                <!-- CTA Secondary -->
                <div>
                    <label for="cta_secondary_text" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Tombol Kedua (CTA 2)
                    </label>
                    <div class="space-y-2">
                        <input type="text" name="cta_secondary_text" id="cta_secondary_text" value="{{ old('cta_secondary_text', $slide->cta_secondary_text) }}" placeholder="Teks tombol kedua (e.g. Reservasi Sekarang)" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#d49f4a]/40 focus:border-[#001845] outline-none">
                        <input type="text" name="cta_secondary_link" id="cta_secondary_link" value="{{ old('cta_secondary_link', $slide->cta_secondary_link) }}" placeholder="Link tujuan kedua (e.g. /kontak atau wa.me/...)" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-xs font-mono focus:ring-2 focus:ring-[#d49f4a]/40 focus:border-[#001845] outline-none">
                    </div>
                </div>
            </div>
        </div>

        <!-- Pengaturan Status & Urutan -->
        <div class="border-t border-slate-100 pt-6 grid grid-cols-1 sm:grid-cols-2 gap-6">
            <!-- Status -->
            <div>
                <label for="status" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                    Status Slide <span class="text-rose-500">*</span>
                </label>
                <select name="status" id="status" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#d49f4a]/40 focus:border-[#001845] outline-none bg-white">
                    <option value="active" {{ old('status', $slide->status) === 'active' ? 'selected' : '' }}>Aktif (Ditampilkan dalam Carousel)</option>
                    <option value="inactive" {{ old('status', $slide->status) === 'inactive' ? 'selected' : '' }}>Nonaktif (Draft)</option>
                </select>
            </div>

            <!-- Urutan -->
            <div>
                <label for="order_position" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                    Urutan Slide
                </label>
                <input type="number" min="0" name="order_position" id="order_position" value="{{ old('order_position', $slide->order_position) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#d49f4a]/40 focus:border-[#001845] outline-none">
                <p class="text-[10px] text-slate-400 mt-1">Nilai lebih kecil tampil lebih awal (slide pertama).</p>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="flex items-center justify-between">
        <button type="button" onclick="if(confirm('Apakah Anda yakin ingin menghapus slide carousel ini?')) { document.getElementById('deleteSlideForm').submit(); }" class="px-4 py-2 rounded-xl text-rose-600 hover:text-rose-700 hover:bg-rose-50 text-xs font-semibold transition">
            Hapus Slide Ini
        </button>

        <div class="flex items-center gap-3">
            <a href="{{ route('admin.hero-slides.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 font-semibold text-xs hover:bg-slate-50 transition">
                Batal
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#001845] hover:bg-[#050820] border border-[#d49f4a]/50 text-white font-semibold text-xs transition shadow-sm shadow-[#050820]/20">
                Simpan Perubahan Slide
            </button>
        </div>
    </div>
</form>

<form id="deleteSlideForm" action="{{ route('admin.hero-slides.destroy', $slide->id) }}" method="POST" class="hidden">
    @csrf
    @method('DELETE')
</form>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const textSection = document.getElementById('textContentSection');
        const radioWithText = document.getElementById('typeWithText');
        const radioImageOnly = document.getElementById('typeImageOnly');

        function toggleTextSection() {
            if (radioImageOnly.checked) {
                textSection.classList.add('opacity-40', 'pointer-events-none');
            } else {
                textSection.classList.remove('opacity-40', 'pointer-events-none');
            }
        }

        radioWithText.addEventListener('change', toggleTextSection);
        radioImageOnly.addEventListener('change', toggleTextSection);
        toggleTextSection();
    });
</script>
@endsection
