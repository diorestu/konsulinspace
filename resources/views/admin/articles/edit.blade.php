@extends('layouts.admin')

@section('title', 'Edit Artikel Blog')
@section('page_title', 'Edit Artikel Blog')
@section('page_subtitle', 'Perbarui isi artikel, gambar sampul, atau status publikasi: ' . $article->title)

@section('topbar_actions')
<div class="flex items-center gap-2">
    <a href="{{ route('blog.show', $article->slug) }}" target="_blank" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition">
        <span>Lihat Artikel</span>
    </a>
    <a href="{{ route('admin.articles.index') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl border border-slate-200 text-slate-700 text-xs font-semibold hover:bg-slate-50 transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        <span>Kembali</span>
    </a>
</div>
@endsection

@section('content')
<form action="{{ route('admin.articles.update', $article->id) }}" method="POST" enctype="multipart/form-data" class="max-w-5xl space-y-6">
    @csrf
    @method('PUT')

    @include('admin.articles._form', ['article' => $article])

    <!-- Actions -->
    <div class="flex items-center justify-between">
        <button type="button" onclick="if(confirm('Apakah Anda yakin ingin menghapus artikel ini?')) { document.getElementById('deleteArticleForm').submit(); }" class="px-4 py-2 rounded-xl text-rose-600 hover:text-rose-700 hover:bg-rose-50 text-xs font-semibold transition">
            Hapus Artikel Ini
        </button>

        <div class="flex items-center gap-3">
            <a href="{{ route('admin.articles.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 font-semibold text-xs hover:bg-slate-50 transition">
                Batal
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#001845] hover:bg-[#050820] border border-[#d49f4a]/50 text-white font-semibold text-xs transition shadow-sm shadow-[#050820]/20">
                Simpan Perubahan
            </button>
        </div>
    </div>
</form>

<form id="deleteArticleForm" action="{{ route('admin.articles.destroy', $article->id) }}" method="POST" class="hidden">
    @csrf
    @method('DELETE')
</form>
@endsection
