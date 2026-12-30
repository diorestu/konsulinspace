@extends('layouts.admin')

@section('title', 'SEO Manager - KonsulinSpace Admin')
@section('page_title', 'SEO Manager')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-extrabold text-[#050820]">SEO Manager Per Halaman</h1>
            <p class="text-xs text-slate-500 mt-1">Kelola Meta Title, Meta Description, Focus Keyword, Open Graph, dan Robots untuk setiap halaman publik.</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="px-6 py-3.5">Halaman</th>
                        <th class="px-6 py-3.5">Focus Keyword</th>
                        <th class="px-6 py-3.5">Meta Title</th>
                        <th class="px-6 py-3.5">Robots</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @foreach($pages as $page)
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="px-6 py-4">
                            <div class="font-bold text-[#050820]">{{ $page->page_label }}</div>
                            <div class="text-xs text-slate-400 font-mono mt-0.5">{{ $page->route_path }}</div>
                        </td>
                        <td class="px-6 py-4">
                            @if($page->focus_keyword)
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-[#fdf8ee] border border-[#e8d09e] text-[#9a6922] text-xs font-semibold">
                                {{ $page->focus_keyword }}
                            </span>
                            @else
                            <span class="text-xs text-slate-400 italic">Belum diatur</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 max-w-xs">
                            <div class="text-xs text-slate-700 truncate">{{ $page->meta_title ?: 'Menggunakan default layout' }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold {{ str_contains($page->robots, 'noindex') ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' }}">
                                {{ $page->robots }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.seo.edit', $page) }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#050820] hover:bg-[#001845] text-[#f7c666] text-xs font-bold transition">
                                <span>Atur SEO</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
