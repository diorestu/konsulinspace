@php
    $isEdit = isset($article);
@endphp

<div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/80 shadow-xs space-y-6">
    <div class="border-b border-slate-100 pb-4">
        <h2 class="text-base font-bold text-slate-900">Informasi Utama Artikel</h2>
        <p class="text-xs text-slate-400 mt-0.5">Judul, kategori, ringkasan, dan isi konten artikel blog.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        <!-- Title -->
        <div class="sm:col-span-2">
            <label for="title" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                Judul Artikel <span class="text-rose-500">*</span>
            </label>
            <input type="text" name="title" id="title" value="{{ old('title', $isEdit ? $article->title : '') }}" placeholder="Contoh: Panduan Memilih Virtual Office Resmi untuk PT di BSD City" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#d49f4a]/40 focus:border-[#001845] outline-none">
            @error('title')
            <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <!-- Slug (Optional) -->
        <div>
            <label for="slug" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                Slug URL (Opsional)
            </label>
            <input type="text" name="slug" id="slug" value="{{ old('slug', $isEdit ? $article->slug : '') }}" placeholder="otomatis-dari-judul-artikel" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-mono focus:ring-2 focus:ring-[#d49f4a]/40 focus:border-[#001845] outline-none">
            <p class="text-[11px] text-slate-400 mt-1">Biarkan kosong agar otomatis dibuat dari judul.</p>
            @error('slug')
            <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <!-- Category -->
        <div>
            <label for="category" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                Kategori <span class="text-rose-500">*</span>
            </label>
            <select name="category" id="category" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#d49f4a]/40 focus:border-[#001845] outline-none bg-white">
                @foreach(\App\Models\Article::CATEGORIES as $cat)
                <option value="{{ $cat }}" {{ old('category', $isEdit ? $article->category : 'Tips Bisnis') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>
            @error('category')
            <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <!-- Author -->
        <div>
            <label for="author_name" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                Nama Penulis
            </label>
            <input type="text" name="author_name" id="author_name" value="{{ old('author_name', $isEdit ? $article->author_name : 'Admin K-Space') }}" placeholder="Admin K-Space" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#d49f4a]/40 focus:border-[#001845] outline-none">
            @error('author_name')
            <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <!-- Status & Publish Date -->
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label for="status" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                    Status <span class="text-rose-500">*</span>
                </label>
                <select name="status" id="status" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#d49f4a]/40 focus:border-[#001845] outline-none bg-white">
                    <option value="published" {{ old('status', $isEdit ? $article->status : 'published') === 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ old('status', $isEdit ? $article->status : 'published') === 'draft' ? 'selected' : '' }}>Draft</option>
                </select>
            </div>
            <div>
                <label for="published_at" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                    Tanggal Publish
                </label>
                <input type="date" name="published_at" id="published_at" value="{{ old('published_at', ($isEdit && $article->published_at) ? $article->published_at->format('Y-m-d') : now()->format('Y-m-d')) }}" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#d49f4a]/40 focus:border-[#001845] outline-none">
            </div>
        </div>

        <!-- Excerpt -->
        <div class="sm:col-span-2">
            <label for="excerpt" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                Ringkasan Singkat (Excerpt)
            </label>
            <textarea name="excerpt" id="excerpt" rows="2" placeholder="Ringkasan singkat isi artikel yang muncul pada kartu blog (otomatis dipotong jika kosong)..." class="w-full p-3.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#d49f4a]/40 focus:border-[#001845] outline-none">{{ old('excerpt', $isEdit ? $article->excerpt : '') }}</textarea>
            @error('excerpt')
            <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <!-- Content Editor -->
        <div class="sm:col-span-2">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                <label for="articleContent" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                    Isi Artikel <span class="text-rose-500">*</span>
                </label>
                <div class="flex items-center gap-1.5 text-xs">
                    <button type="button" onclick="insertBlogTag('<h2>', '</h2>')" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold transition" title="Subjudul H2">H2</button>
                    <button type="button" onclick="insertBlogTag('<h3>', '</h3>')" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold transition" title="Subjudul H3">H3</button>
                    <button type="button" onclick="insertBlogTag('<strong>', '</strong>')" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold transition" title="Tebal">B</button>
                    <button type="button" onclick="insertBlogTag('<p>', '</p>')" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium transition" title="Paragraf">P</button>
                    <button type="button" onclick="insertBlogTag('<ul>\n  <li>', '</li>\n</ul>')" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium transition" title="Daftar Poin">List</button>
                    <button type="button" onclick="insertBlogTag('<a href=&quot;https://&quot;>', '</a>')" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium transition" title="Link">Link</button>
                </div>
            </div>
            <textarea name="content" id="articleContent" rows="12" required placeholder="Tuliskan isi artikel di sini. Anda dapat menulis paragraf biasa atau menggunakan tag HTML (&lt;h2&gt;, &lt;p&gt;, &lt;ul&gt;, &lt;strong&gt;)..." class="w-full p-4 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#d49f4a]/40 focus:border-[#001845] outline-none leading-relaxed font-mono text-xs">{{ old('content', $isEdit ? $article->content : '') }}</textarea>
            <p class="text-[11px] text-slate-400 mt-1.5">Mendukung paragraf teks biasa maupun HTML sederhana (&lt;h2&gt;, &lt;p&gt;, &lt;strong&gt;, &lt;ul&gt;, &lt;blockquote&gt;).</p>
            @error('content')
            <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <!-- Gambar Utama / Cover -->
    <div class="border-t border-slate-100 pt-6 space-y-4">
        <div>
            <h3 class="text-sm font-bold text-slate-900">Gambar Sampul Artikel (Thumbnail)</h3>
            <p class="text-xs text-slate-400 mt-0.5">Upload gambar dari komputer atau masukkan URL gambar eksternal (rasio ideal 16:9 / 1200x675 px).</p>
        </div>

        @if($isEdit && $article->featured_image)
        <div class="flex items-center gap-4 p-3 rounded-xl bg-slate-50 border border-slate-200">
            <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="w-24 h-16 rounded-lg object-cover border border-slate-200">
            <div class="text-xs">
                <p class="font-semibold text-slate-800">Gambar Saat Ini</p>
                <p class="text-slate-400 truncate max-w-md mt-0.5">{{ $article->featured_image }}</p>
            </div>
        </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="image_file" class="block text-xs font-semibold text-slate-700 mb-1.5">Upload Gambar Baru</label>
                <input type="file" name="image_file" id="image_file" accept="image/*" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#fdf8ee] file:text-[#001845] hover:file:bg-[#fbf1da] file:cursor-pointer border border-slate-200 rounded-xl p-2">
                @error('image_file')
                <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="image_url_input" class="block text-xs font-semibold text-slate-700 mb-1.5">Atau URL Gambar Eksternal</label>
                <input type="url" name="image_url_input" id="image_url_input" value="{{ old('image_url_input', ($isEdit && str_starts_with((string) $article->featured_image, 'http')) ? $article->featured_image : '') }}" placeholder="https://images.unsplash.com/photo-..." class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#d49f4a]/40 focus:border-[#001845] outline-none">
                @error('image_url_input')
                <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <label class="inline-flex items-center gap-2.5 cursor-pointer pt-2">
            <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $isEdit ? $article->is_featured : false) ? 'checked' : '' }} class="rounded border-slate-300 text-[#001845] focus:ring-[#d49f4a]/40">
            <span class="text-xs font-semibold text-slate-700">Tandai sebagai Artikel Pilihan (Featured)</span>
        </label>
    </div>

    <!-- SEO Settings -->
    <div class="border-t border-slate-100 pt-6 space-y-4">
        <div>
            <h3 class="text-sm font-bold text-slate-900">Pengaturan SEO (Opsional)</h3>
            <p class="text-xs text-slate-400 mt-0.5">Meta tags khusus untuk mesin pencari Google dan share link media sosial.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label for="meta_title" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Meta Title</label>
                <input type="text" name="meta_title" id="meta_title" value="{{ old('meta_title', $isEdit ? $article->meta_title : '') }}" placeholder="Kosongkan untuk memakai judul artikel utama" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#d49f4a]/40 focus:border-[#001845] outline-none">
            </div>
            <div>
                <label for="meta_keywords" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Meta Keywords</label>
                <input type="text" name="meta_keywords" id="meta_keywords" value="{{ old('meta_keywords', $isEdit ? $article->meta_keywords : '') }}" placeholder="virtual office BSD, tips bisnis, legalitas PT" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#d49f4a]/40 focus:border-[#001845] outline-none">
            </div>
            <div>
                <label for="meta_description" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Meta Description</label>
                <input type="text" name="meta_description" id="meta_description" value="{{ old('meta_description', $isEdit ? $article->meta_description : '') }}" placeholder="Deskripsi singkat untuk hasil pencarian Google..." class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#d49f4a]/40 focus:border-[#001845] outline-none">
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function insertBlogTag(openTag, closeTag) {
        const textarea = document.getElementById('articleContent');
        if (!textarea) return;
        const start = textarea.selectionStart;
        const end = textarea.selectionEnd;
        const selectedText = textarea.value.substring(start, end) || 'teks di sini';
        const replacement = openTag + selectedText + closeTag;
        textarea.setRangeText(replacement, start, end, 'select');
        textarea.focus();
    }
</script>
@endpush
