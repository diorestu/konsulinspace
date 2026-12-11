@extends('layouts.admin')

@section('title', 'Tulis Artikel Blog Baru')
@section('page_title', 'Tulis Artikel Blog Baru')
@section('page_subtitle', 'Publikasikan panduan, berita, atau artikel informatif di KonsulinSpace')

@section('topbar_actions')
<a href="{{ route('admin.articles.index') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl border border-slate-200 text-slate-700 text-xs font-semibold hover:bg-slate-50 transition">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
    <span>Kembali</span>
</a>
@endsection

@section('content')
<form action="{{ route('admin.articles.store') }}" method="POST" enctype="multipart/form-data" class="max-w-5xl space-y-6">
    @csrf

    @include('admin.articles._form')

    <!-- Actions -->
    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('admin.articles.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 font-semibold text-xs hover:bg-slate-50 transition">
            Batal
        </a>
        <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#001845] hover:bg-[#050820] border border-[#d49f4a]/50 text-white font-semibold text-xs transition shadow-sm shadow-[#050820]/20">
            Simpan &amp; Terbitkan Artikel
        </button>
    </div>
</form>
@endsection
