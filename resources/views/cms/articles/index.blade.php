@extends('layouts.cms')

@section('title', 'Kelola Berita & Artikel — eVoters CMS')
@section('page_title', 'Manajemen Berita & Artikel')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-lg font-extrabold text-slate-950">Publikasi Berita & Edukasi</h2>
            <p class="text-xs text-slate-500 mt-0.5">Kelola artikel berita, liputan kegiatan, dan panduan informasi untuk pemilih.</p>
        </div>
        <a href="{{ route('cms.articles.create') }}" class="btn-gold px-4 py-2.5 rounded-xl text-xs font-bold inline-flex items-center justify-center gap-2 self-start sm:self-auto">
            <i class="fa-solid fa-pen-nib"></i>
            <span>Tulis Artikel Baru</span>
        </a>
    </div>

    <!-- Filter Bar -->
    <div class="surface-card p-4 rounded-2xl">
        <form action="{{ route('cms.articles.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-center">
            <div class="relative flex-grow">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none"></i>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari berdasarkan judul artikel..."
                    class="input-modern w-full pl-9 pr-4 py-2.5 rounded-xl text-xs font-medium"
                >
            </div>

            <select name="status" class="input-modern px-3.5 py-2.5 rounded-xl text-xs font-semibold">
                <option value="">Semua Status</option>
                <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Terbit (Published)</option>
                <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
            </select>

            <button type="submit" class="btn-navy px-4 py-2.5 rounded-xl text-xs font-bold cursor-pointer">
                Terapkan Filter
            </button>

            @if(request('search') || request('status') || request('category'))
                <a href="{{ route('cms.articles.index') }}" class="btn-soft px-3.5 py-2.5 rounded-xl text-xs font-bold text-center">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Articles Table -->
    <div class="surface-card rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="text-[11px] text-slate-400 uppercase tracking-wider bg-slate-50/90 border-b border-slate-100 font-extrabold">
                    <tr>
                        <th class="px-6 py-4">Artikel</th>
                        <th class="px-6 py-4">Topik</th>
                        <th class="px-6 py-4">Penulis</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-center">Dibaca</th>
                        <th class="px-6 py-4">Tanggal</th>
                        <th class="px-6 py-4 text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($articles as $article)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3.5">
                                    <div class="w-12 h-12 rounded-xl bg-slate-100 border border-slate-200/80 overflow-hidden flex-shrink-0 flex items-center justify-center">
                                        @if($article->image)
                                            <img src="{{ asset($article->image) }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
                                        @else
                                            <i class="fa-regular fa-newspaper text-slate-400"></i>
                                        @endif
                                    </div>
                                    <div class="max-w-md min-w-0">
                                        <a href="{{ route('news.show', $article->slug) }}" target="_blank" class="font-extrabold text-slate-900 hover:text-gold-700 transition-colors block text-sm truncate">
                                            {{ $article->title }}
                                        </a>
                                        <p class="text-[11px] text-slate-500 truncate mt-0.5">{{ $article->excerpt }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-0.5 rounded-md text-[10px] font-extrabold bg-gold-50 text-gold-800 border border-gold-200">
                                    {{ $article->category }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs font-semibold text-slate-700">
                                {{ $article->author_name }}
                            </td>
                            <td class="px-6 py-4">
                                @if($article->status === 'published')
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200">TERBIT</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-slate-100 text-slate-600">DRAFT</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center text-xs font-mono font-bold text-slate-700">
                                {{ number_format($article->views_count, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-500 whitespace-nowrap">
                                {{ $article->published_at ? $article->published_at->format('d M Y') : $article->created_at->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('news.show', $article->slug) }}" target="_blank" title="Lihat Artikel" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center transition-colors">
                                        <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                                    </a>
                                    <a href="{{ route('cms.articles.edit', $article->id) }}" title="Edit Artikel" class="w-8 h-8 rounded-lg bg-gold-50 hover:bg-gold-100 text-gold-800 flex items-center justify-center transition-colors">
                                        <i class="fa-solid fa-pen-to-square text-xs"></i>
                                    </a>
                                    <form action="{{ route('cms.articles.destroy', $article->id) }}" method="POST" onsubmit="return confirm('Hapus artikel berita ini?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Hapus Artikel" class="w-8 h-8 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center transition-colors cursor-pointer">
                                            <i class="fa-solid fa-trash-can text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-14 text-center space-y-2">
                                <i class="fa-regular fa-newspaper text-3xl text-slate-300 block"></i>
                                <p class="text-sm font-bold text-slate-800">Belum Ada Artikel Berita</p>
                                <a href="{{ route('cms.articles.create') }}" class="inline-block text-xs font-bold text-gold-700 hover:underline">Tulis artikel pertama &rarr;</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($articles->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $articles->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
