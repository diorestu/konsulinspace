@extends('layouts.admin')

@section('title', 'Edit SEO: ' . $pageSeo->page_label . ' - KonsulinSpace Admin')
@section('page_title', 'Edit SEO: ' . $pageSeo->page_label)

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between gap-4">
        <a href="{{ route('admin.seo.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-600 hover:text-[#050820] transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            <span>Kembali ke Daftar Halaman</span>
        </a>
        <span class="text-xs font-mono px-3 py-1 rounded-lg bg-slate-100 text-slate-600">{{ $pageSeo->route_path }}</span>
    </div>

    @if(session('success'))
    <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold">
        {{ session('success') }}
    </div>
    @endif

    <form action="{{ route('admin.seo.update', $pageSeo) }}" method="POST" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        @csrf
        @method('PUT')

        <!-- Left Column: Main SEO Form -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Google SERP Preview -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
                <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-4">Preview Google Search (SERP)</h2>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80 space-y-1">
                    <div class="text-xs text-emerald-700 font-medium truncate">
                        {{ url($pageSeo->route_path) }}
                    </div>
                    <div id="serpTitle" class="text-lg font-semibold text-[#1a0dab] leading-snug line-clamp-1">
                        {{ old('meta_title', $pageSeo->meta_title) ?: 'KonsulinSpace - Co-Working Space & Virtual Office BSD, Tangerang' }}
                    </div>
                    <div id="serpDesc" class="text-xs text-slate-600 leading-relaxed line-clamp-2">
                        {{ old('meta_description', $pageSeo->meta_description) ?: 'KonsulinSpace menyediakan ruang kerja fleksibel, private office, meeting room 4K, dan virtual office legalitas resmi di Greenwich Business Park, BSD City, Tangerang.' }}
                    </div>
                </div>
            </div>

            <!-- Basic SEO -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-5">
                <h2 class="text-sm font-extrabold text-[#050820] border-b border-slate-100 pb-3">Pengaturan SEO Utama</h2>

                <div>
                    <label for="focus_keyword" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Focus Keyword</label>
                    <input type="text" name="focus_keyword" id="focus_keyword" value="{{ old('focus_keyword', $pageSeo->focus_keyword) }}" placeholder="Contoh: virtual office bsd" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#d49f4a]/40 focus:border-[#001845] outline-none">
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="meta_title" class="block text-xs font-bold uppercase tracking-wider text-slate-700">Meta Title</label>
                        <span id="titleCount" class="text-[11px] font-mono text-slate-400">0 / 60</span>
                    </div>
                    <input type="text" name="meta_title" id="meta_title" value="{{ old('meta_title', $pageSeo->meta_title) }}" placeholder="Judul halaman di hasil pencarian Google (ideal 50-60 karakter)" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#d49f4a]/40 focus:border-[#001845] outline-none">
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="meta_description" class="block text-xs font-bold uppercase tracking-wider text-slate-700">Meta Description</label>
                        <span id="descCount" class="text-[11px] font-mono text-slate-400">0 / 160</span>
                    </div>
                    <textarea name="meta_description" id="meta_description" rows="3" placeholder="Ringkasan halaman yang tampil di bawah judul pada hasil pencarian Google (ideal 120-160 karakter)" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#d49f4a]/40 focus:border-[#001845] outline-none">{{ old('meta_description', $pageSeo->meta_description) }}</textarea>
                </div>

                <div>
                    <label for="meta_keywords" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Meta Keywords</label>
                    <input type="text" name="meta_keywords" id="meta_keywords" value="{{ old('meta_keywords', $pageSeo->meta_keywords) }}" placeholder="Pisahkan dengan koma, misal: virtual office bsd, private office tangerang" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#d49f4a]/40 focus:border-[#001845] outline-none">
                </div>
            </div>

            <!-- Social / Open Graph -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-5">
                <h2 class="text-sm font-extrabold text-[#050820] border-b border-slate-100 pb-3">Social Media (Open Graph)</h2>

                <div>
                    <label for="og_title" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">OG Title (Opsional)</label>
                    <input type="text" name="og_title" id="og_title" value="{{ old('og_title', $pageSeo->og_title) }}" placeholder="Kosongkan untuk mengikuti Meta Title" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#d49f4a]/40 focus:border-[#001845] outline-none">
                </div>

                <div>
                    <label for="og_description" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">OG Description (Opsional)</label>
                    <textarea name="og_description" id="og_description" rows="2" placeholder="Kosongkan untuk mengikuti Meta Description" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#d49f4a]/40 focus:border-[#001845] outline-none">{{ old('og_description', $pageSeo->og_description) }}</textarea>
                </div>

                <div>
                    <label for="og_image" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">OG Image URL (Opsional)</label>
                    <input type="url" name="og_image" id="og_image" value="{{ old('og_image', $pageSeo->og_image) }}" placeholder="https://..." class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#d49f4a]/40 focus:border-[#001845] outline-none">
                </div>
            </div>

            <!-- Advanced -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-5">
                <h2 class="text-sm font-extrabold text-[#050820] border-b border-slate-100 pb-3">Pengaturan Lanjutan</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="robots" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Robots Meta</label>
                        <select name="robots" id="robots" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#d49f4a]/40 focus:border-[#001845] outline-none bg-white">
                            @foreach(['index, follow', 'noindex, follow', 'index, nofollow', 'noindex, nofollow'] as $robotOpt)
                            <option value="{{ $robotOpt }}" {{ old('robots', $pageSeo->robots) === $robotOpt ? 'selected' : '' }}>{{ $robotOpt }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="canonical_url" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Canonical URL (Opsional)</label>
                        <input type="url" name="canonical_url" id="canonical_url" value="{{ old('canonical_url', $pageSeo->canonical_url) }}" placeholder="Kosongkan untuk URL saat ini" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#d49f4a]/40 focus:border-[#001845] outline-none">
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Live SEO Analyzer (Yoast / RankMath style) -->
        <div class="space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs sticky top-24 space-y-5">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h2 class="text-sm font-extrabold text-[#050820]">Skor Analisis SEO</h2>
                    <span id="seoScoreBadge" class="px-3 py-1 rounded-full text-xs font-extrabold bg-slate-100 text-slate-700">0 / 100</span>
                </div>

                <ul id="seoChecklist" class="space-y-3 text-xs text-slate-600"></ul>

                <button type="submit" class="w-full py-3 px-4 rounded-xl bg-[#050820] hover:bg-[#001845] text-[#f7c666] text-xs font-bold transition shadow-xs">
                    Simpan Pengaturan SEO
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const kwInput = document.getElementById('focus_keyword');
        const titleInput = document.getElementById('meta_title');
        const descInput = document.getElementById('meta_description');
        const ogTitleInput = document.getElementById('og_title');
        const ogImageInput = document.getElementById('og_image');
        const robotsSelect = document.getElementById('robots');
        const serpTitle = document.getElementById('serpTitle');
        const serpDesc = document.getElementById('serpDesc');
        const titleCount = document.getElementById('titleCount');
        const descCount = document.getElementById('descCount');
        const scoreBadge = document.getElementById('seoScoreBadge');
        const checklist = document.getElementById('seoChecklist');

        function analyze() {
            const kw = (kwInput.value || '').trim().toLowerCase();
            const title = (titleInput.value || '').trim();
            const desc = (descInput.value || '').trim();
            const ogTitle = (ogTitleInput.value || '').trim();
            const ogImage = (ogImageInput.value || '').trim();
            const robots = robotsSelect.value || 'index, follow';

            serpTitle.textContent = title || 'KonsulinSpace - Co-Working Space & Virtual Office BSD, Tangerang';
            serpDesc.textContent = desc || 'KonsulinSpace menyediakan ruang kerja fleksibel, private office, meeting room 4K, dan virtual office legalitas resmi di Greenwich Business Park, BSD City, Tangerang.';

            titleCount.textContent = `${title.length} / 60`;
            descCount.textContent = `${desc.length} / 160`;

            const problems = [];
            const improvements = [];
            const goods = [];
            let score = 0;

            // 1. Focus Keyword
            if (!kw) {
                problems.push('Focus Keyword belum diisi. Tentukan kata kunci utama halaman ini.');
            } else {
                goods.push(`Focus Keyword "${kw}" sudah ditetapkan.`);
                score += 15;
            }

            // 2. Meta Title length
            if (title.length === 0) {
                problems.push('Meta Title masih kosong. Tambahkan judul SEO yang menarik.');
            } else if (title.length < 30) {
                improvements.push(`Meta Title terlalu pendek (${title.length} karakter). Usahakan 50–60 karakter.`);
                score += 10;
            } else if (title.length > 65) {
                improvements.push(`Meta Title terlalu panjang (${title.length} karakter) dan berisiko terpotong di Google. Idealnya 50–60 karakter.`);
                score += 15;
            } else {
                goods.push(`Panjang Meta Title ideal (${title.length} karakter).`);
                score += 25;
            }

            // 3. Keyphrase in Title
            if (kw) {
                const titleLower = title.toLowerCase();
                if (!titleLower.includes(kw)) {
                    problems.push('Focus Keyword belum muncul di Meta Title.');
                } else if (titleLower.startsWith(kw)) {
                    goods.push('Focus Keyword berada tepat di awal Meta Title (sangat baik).');
                    score += 15;
                } else {
                    goods.push('Focus Keyword sudah ada di dalam Meta Title.');
                    score += 12;
                }
            }

            // 4. Meta Description length
            if (desc.length === 0) {
                problems.push('Meta Description masih kosong. Tambahkan ringkasan agar CTR di Google lebih tinggi.');
            } else if (desc.length < 100) {
                improvements.push(`Meta Description terlalu pendek (${desc.length} karakter). Idealnya 120–160 karakter.`);
                score += 10;
            } else if (desc.length > 165) {
                improvements.push(`Meta Description terlalu panjang (${desc.length} karakter) dan berisiko terpotong. Idealnya 120–160 karakter.`);
                score += 15;
            } else {
                goods.push(`Panjang Meta Description ideal (${desc.length} karakter).`);
                score += 25;
            }

            // 5. Keyphrase in Meta Description
            if (kw) {
                if (desc.toLowerCase().includes(kw)) {
                    goods.push('Focus Keyword muncul di dalam Meta Description.');
                    score += 10;
                } else {
                    improvements.push('Sertakan Focus Keyword di dalam Meta Description.');
                }
            }

            // 6. Social / Open Graph
            if (!ogImage && !ogTitle) {
                improvements.push('OG Title & OG Image belum diisi (akan memakai default saat dibagikan ke WhatsApp/Sosmed).');
            } else {
                goods.push('Pengaturan Open Graph (Social Share) sudah dikustomisasi.');
                score += 5;
            }

            // 7. Robots
            if (robots.includes('noindex')) {
                problems.push('Halaman disetel noindex — tidak akan muncul di hasil pencarian Google.');
            } else {
                goods.push('Halaman dapat diindeks oleh mesin pencari (index).');
                score += 5;
            }

            scoreBadge.textContent = `${score} / 100`;
            scoreBadge.className = 'px-3 py-1 rounded-full text-xs font-extrabold ' + (
                score >= 80 ? 'bg-emerald-100 text-emerald-800' :
                score >= 50 ? 'bg-amber-100 text-amber-800' :
                'bg-rose-100 text-rose-800'
            );

            const renderGroup = (label, dotClass, items) => {
                if (!items.length) return '';
                return `
                    <li class="pt-2 first:pt-0">
                        <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2">${label} (${items.length})</div>
                        <ul class="space-y-2">
                            ${items.map(text => `
                                <li class="flex items-start gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full mt-1 shrink-0 ${dotClass}"></span>
                                    <span class="text-slate-700 leading-relaxed">${text}</span>
                                </li>
                            `).join('')}
                        </ul>
                    </li>
                `;
            };

            checklist.innerHTML =
                renderGroup('Perlu Diperbaiki', 'bg-rose-500', problems) +
                renderGroup('Saran Peningkatan', 'bg-amber-400', improvements) +
                renderGroup('Sudah Bagus', 'bg-emerald-500', goods);
        }

        [kwInput, titleInput, descInput, ogTitleInput, ogImageInput, robotsSelect].forEach(el => {
            if (!el) return;
            el.addEventListener('input', analyze);
            el.addEventListener('change', analyze);
        });

        analyze();
    });
</script>
@endpush
