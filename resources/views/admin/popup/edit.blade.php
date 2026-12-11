@extends('layouts.admin')

@section('title', 'Kelola Popup Landing Page')
@section('page_title', 'Popup Landing Page')
@section('page_subtitle', 'Atur konten, gambar, status aktif, dan link tujuan popup yang muncul 1 detik setelah halaman dibuka')

@section('topbar_actions')
<a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl border border-slate-200 text-slate-700 text-xs font-semibold hover:bg-slate-50 transition">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
    <span>Preview Landing Page</span>
</a>
@endsection

@section('content')
<form id="landingPopupForm" action="{{ route('admin.popup.update') }}" method="POST" enctype="multipart/form-data" class="max-w-4xl space-y-6">
    @csrf
    @method('PUT')

    <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/80 shadow-xs space-y-6">

        <!-- Status Popup -->
        <div class="border-b border-slate-100 pb-6">
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-3">
                Status Tampil Popup <span class="text-rose-500">*</span>
            </label>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <label class="relative flex items-start p-4 rounded-xl border-2 cursor-pointer transition has-[:checked]:border-[#d49f4a] has-[:checked]:bg-[#fdf8ee]/60 border-slate-200 hover:border-slate-300">
                    <input type="radio" name="status" value="active" {{ old('status', $popup->status) === 'active' ? 'checked' : '' }} class="mt-1 text-[#001845] focus:ring-[#d49f4a]/40">
                    <div class="ml-3">
                        <span class="block text-sm font-bold text-slate-900">Aktif (Tampilkan)</span>
                        <span class="block text-xs text-slate-500 mt-0.5">Popup muncul otomatis di tengah layar 1 detik setelah pengunjung membuka landing page.</span>
                    </div>
                </label>

                <label class="relative flex items-start p-4 rounded-xl border-2 cursor-pointer transition has-[:checked]:border-[#d49f4a] has-[:checked]:bg-[#fdf8ee]/60 border-slate-200 hover:border-slate-300">
                    <input type="radio" name="status" value="inactive" {{ old('status', $popup->status) === 'inactive' ? 'checked' : '' }} class="mt-1 text-[#001845] focus:ring-[#d49f4a]/40">
                    <div class="ml-3">
                        <span class="block text-sm font-bold text-slate-900">Nonaktif (Sembunyikan)</span>
                        <span class="block text-xs text-slate-500 mt-0.5">Popup tidak akan ditampilkan di landing page sementara waktu.</span>
                    </div>
                </label>
            </div>
            @error('status')
            <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <!-- Gambar Popup -->
        <div class="border-b border-slate-100 pb-6 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Gambar Popup (Opsional)</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Bisa diisi banner promo saja, atau dikombinasikan dengan teks di bawah.</p>
                </div>
                @if($popup->image_url)
                <label class="inline-flex items-center gap-2 text-xs font-semibold text-rose-600 cursor-pointer select-none">
                    <input type="checkbox" name="remove_image" value="1" {{ old('remove_image') ? 'checked' : '' }} class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                    <span>Hapus gambar saat ini</span>
                </label>
                @endif
            </div>

            <div id="popupImagePreviewContainer" class="w-full max-w-md aspect-[4/2] rounded-none overflow-hidden bg-slate-100 border border-slate-200 shadow-xs {{ $popup->image_url ? '' : 'hidden' }}">
                <img id="popupImagePreview" src="{{ $popup->image_url ?? '' }}" alt="{{ $popup->title ?: 'Preview Popup' }}" class="w-full h-full object-cover rounded-none">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1">
                <div>
                    <label for="image_file" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Upload File Gambar Baru
                    </label>
                    <input type="file" name="image_file" id="image_file" accept="image/jpeg,image/png,image/webp,image/gif,image/*" class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#fdf8ee] file:text-[#001845] hover:file:bg-[#fbf1da] file:cursor-pointer border border-slate-200 rounded-xl p-2">
                    <p id="imageFileHint" class="text-[11px] text-slate-400 mt-1">Format: JPG, PNG, WebP, GIF (rasio ideal 4:2, otomatis dikompres jika &gt; 1,5 MB).</p>
                    @error('image_file')
                    <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="image_url_input" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Atau URL Gambar Eksternal
                    </label>
                    <input type="url" name="image_url_input" id="image_url_input" value="{{ old('image_url_input', str_starts_with((string) $popup->image_path, 'http') ? $popup->image_path : '') }}" placeholder="https://images.unsplash.com/photo-..." class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#d49f4a]/40 focus:border-[#001845] outline-none">
                    @error('image_url_input')
                    <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Konten Teks & Link Tujuan -->
        <div class="space-y-6">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Konten &amp; Link Klik Popup</h3>
                <p class="text-xs text-slate-400 mt-0.5">Kosongkan kolom teks jika ingin menampilkan popup gambar penuh saja.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Badge Text -->
                <div>
                    <label for="badge_text" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Label / Badge Atas (Opsional)
                    </label>
                    <input type="text" name="badge_text" id="badge_text" value="{{ old('badge_text', $popup->badge_text) }}" placeholder="Contoh: Promo Spesial BSD" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#d49f4a]/40 focus:border-[#001845] outline-none">
                    @error('badge_text')
                    <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Title -->
                <div>
                    <label for="title" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Judul Popup (Opsional)
                    </label>
                    <input type="text" name="title" id="title" value="{{ old('title', $popup->title) }}" placeholder="Contoh: Diskon Sewa Virtual Office" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#d49f4a]/40 focus:border-[#001845] outline-none">
                    @error('title')
                    <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Description (Rich Text Editor) -->
                <div class="sm:col-span-2">
                    <label for="popupDescriptionEditor" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Deskripsi / Isi Pesan Popup (Opsional)
                    </label>
                    <div class="popup-quill-wrapper">
                        <div id="popupDescriptionEditor"></div>
                    </div>
                    <textarea name="description" id="description" class="hidden" aria-hidden="true">{{ old('description', $popup->description) }}</textarea>
                    <p class="text-[11px] text-slate-400 mt-1.5">Atur gaya teks (tebal, miring, warna teks, sorotan warna, <strong>Badge UI</strong>, perataan, ukuran, atau daftar poin) langsung pada editor.</p>
                    @error('description')
                    <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Link Tujuan ketika popup diklik -->
                <div>
                    <label for="link_url" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Link Tujuan Saat Popup Diklik
                    </label>
                    <input type="text" name="link_url" id="link_url" value="{{ old('link_url', $popup->link_url) }}" placeholder="Contoh: #virtual-office, /rooms, atau https://wa.me/6285183440300" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-mono focus:ring-2 focus:ring-[#d49f4a]/40 focus:border-[#001845] outline-none">
                    <p class="text-[11px] text-slate-400 mt-1">Seluruh area konten popup akan mengarah ke link ini saat diklik.</p>
                    @error('link_url')
                    <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <!-- CTA Button Text -->
                <div>
                    <label for="cta_text" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Teks Tombol CTA (Opsional)
                    </label>
                    <input type="text" name="cta_text" id="cta_text" value="{{ old('cta_text', $popup->cta_text) }}" placeholder="Contoh: Lihat Penawaran" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#d49f4a]/40 focus:border-[#001845] outline-none">
                    <p class="text-[11px] text-slate-400 mt-1">Tombol tampil jika teks CTA dan link tujuan diisi.</p>
                    @error('cta_text')
                    <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    <div class="flex items-center justify-end gap-3">
        <button id="popupSubmitBtn" type="submit" class="px-6 py-2.5 rounded-xl bg-[#001845] hover:bg-[#050820] border border-[#d49f4a]/50 text-white font-semibold text-xs transition shadow-sm shadow-[#050820]/20">
            Simpan Pengaturan Popup
        </button>
    </div>
</form>

@push('scripts')
@vite(['resources/js/popup-editor.js'])
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('landingPopupForm');
        const fileInput = document.getElementById('image_file');
        const previewContainer = document.getElementById('popupImagePreviewContainer');
        const previewImg = document.getElementById('popupImagePreview');
        const hintEl = document.getElementById('imageFileHint');
        const submitBtn = document.getElementById('popupSubmitBtn');
        const removeCheckbox = document.querySelector('input[name="remove_image"]');

        if (!form || !fileInput) return;

        const MAX_DIRECT_BYTES = 1.5 * 1024 * 1024;
        const SUPPORTED_TYPES = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
        let pendingOptimization = null;

        async function optimizeImageFile(file) {
            const bitmap = await createImageBitmap(file).catch(() => null);
            if (!bitmap) return file;

            const maxDim = 1600;
            const scale = Math.min(1, maxDim / Math.max(bitmap.width, bitmap.height));
            const targetW = Math.max(1, Math.round(bitmap.width * scale));
            const targetH = Math.max(1, Math.round(bitmap.height * scale));

            const canvas = document.createElement('canvas');
            canvas.width = targetW;
            canvas.height = targetH;
            const ctx = canvas.getContext('2d');
            if (!ctx) {
                bitmap.close();
                return file;
            }
            ctx.drawImage(bitmap, 0, 0, targetW, targetH);
            bitmap.close();

            const outType = 'image/webp';
            let blob = null;
            for (const quality of [0.88, 0.78, 0.65, 0.5]) {
                blob = await new Promise((resolve) => canvas.toBlob(resolve, outType, quality));
                if (blob && blob.size <= MAX_DIRECT_BYTES) break;
            }

            if (!blob || blob.size === 0) {
                blob = await new Promise((resolve) => canvas.toBlob(resolve, 'image/jpeg', 0.8));
            }
            if (!blob || blob.size >= file.size && SUPPORTED_TYPES.includes(file.type)) {
                return file;
            }

            const ext = blob.type === 'image/webp' ? 'webp' : 'jpg';
            const baseName = (file.name || 'popup').replace(/\.[^.]+$/, '');
            return new File([blob], `${baseName}.${ext}`, {
                type: blob.type,
                lastModified: Date.now(),
            });
        }

        fileInput.addEventListener('change', function () {
            const file = fileInput.files && fileInput.files[0];
            if (!file) return;

            if (removeCheckbox) {
                removeCheckbox.checked = false;
            }

            if (previewContainer && previewImg) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    previewImg.src = e.target.result;
                    previewContainer.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            }

            const needsOptimize = file.size > MAX_DIRECT_BYTES || !SUPPORTED_TYPES.includes(file.type);
            if (!needsOptimize || typeof DataTransfer === 'undefined') {
                return;
            }

            if (submitBtn) submitBtn.disabled = true;
            if (hintEl) hintEl.textContent = 'Mengoptimalkan ukuran gambar agar siap diunggah...';

            pendingOptimization = optimizeImageFile(file)
                .then((optimized) => {
                    const dt = new DataTransfer();
                    dt.items.add(optimized);
                    fileInput.files = dt.files;

                    if (hintEl) {
                        const kb = Math.round(optimized.size / 1024);
                        hintEl.textContent = `Gambar siap diunggah (${kb} KB).`;
                    }
                })
                .catch(() => {
                    if (hintEl) {
                        hintEl.textContent = 'Format: JPG, PNG, WebP, GIF (rasio ideal 4:2, otomatis dikompres jika > 1,5 MB).';
                    }
                })
                .finally(() => {
                    if (submitBtn) submitBtn.disabled = false;
                    pendingOptimization = null;
                });
        });

        form.addEventListener('submit', async function (e) {
            if (pendingOptimization) {
                e.preventDefault();
                await pendingOptimization;
                form.submit();
            }
        });
    });
</script>
@endpush
@endsection
