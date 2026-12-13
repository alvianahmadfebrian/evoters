@extends('layouts.app')

@section('title', 'Berita & Liputan Terkini — e-Voters.id')
@section('meta_description', 'Baca berita terbaru, liputan event kompetisi, pengumuman pemenang, dan panduan voting digital resmi di portal berita e-Voters.id.')

@section('content')
@php
    $isFiltered = request()->filled('search') || request()->filled('category');
    $showHeadline = !$isFiltered && $articles->currentPage() === 1 && isset($featuredArticle) && $featuredArticle;
    $feedArticles = ($showHeadline && $articles->count() > 1)
        ? $articles->getCollection()->reject(fn($item) => $item->id === $featuredArticle->id)->values()
        : $articles->getCollection();
@endphp

<div class="max-w-7xl mx-auto space-y-6 pb-14">

    <!-- Editorial Masthead & Search -->
    <header class="bg-white border border-slate-200/90 rounded-xl overflow-hidden shadow-xs">
        <div class="px-5 sm:px-7 py-5 flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-slate-200/80">
            <div>
                <div class="flex items-center gap-2 text-[11px] font-semibold text-slate-500 mb-1">
                    <span class="inline-block w-2 h-2 rounded-full bg-gold-600"></span>
                    <span>Portal Berita &amp; Liputan Resmi</span>
                    <span class="text-slate-300">&bull;</span>
                    <span>{{ now()->translatedFormat('l, d F Y') }}</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-950">
                    Berita <span class="text-gold-600">eVoters</span>
                </h1>
            </div>

            <!-- Compact News Search -->
            <form action="{{ route('news.index') }}" method="GET" class="w-full md:w-80 lg:w-96 flex items-center bg-slate-50 border border-slate-200 rounded-lg overflow-hidden focus-within:bg-white focus-within:border-slate-900 transition-colors">
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                <i class="fa-solid fa-magnifying-glass text-slate-400 pl-3.5 text-xs pointer-events-none"></i>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari berita, liputan, atau topik..."
                    class="w-full px-3 py-2.5 bg-transparent text-xs sm:text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none"
                >
                @if(request('search'))
                    <a href="{{ route('news.index', array_filter(['category' => request('category')])) }}" class="text-slate-400 hover:text-slate-700 px-2 text-xs" title="Hapus pencarian">
                        <i class="fa-solid fa-xmark"></i>
                    </a>
                @endif
                <button type="submit" class="px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition-colors cursor-pointer whitespace-nowrap">
                    Cari
                </button>
            </form>
        </div>

        <!-- Horizontal Rubrik / Category Bar -->
        <nav class="px-5 sm:px-7 bg-slate-50/70 overflow-x-auto" aria-label="Kategori Berita">
            <div class="flex items-center gap-6 min-w-max text-xs sm:text-[13px] font-bold">
                <a
                    href="{{ route('news.index', array_filter(['search' => request('search')])) }}"
                    class="py-3 border-b-2 transition-colors whitespace-nowrap {{ !request('category') ? 'border-gold-600 text-slate-950' : 'border-transparent text-slate-500 hover:text-slate-900' }}"
                >
                    Berita Utama
                </a>
                @foreach($categories as $cat)
                    <a
                        href="{{ route('news.index', array_filter(['category' => $cat, 'search' => request('search')])) }}"
                        class="py-3 border-b-2 transition-colors whitespace-nowrap {{ request('category') === $cat ? 'border-gold-600 text-slate-950' : 'border-transparent text-slate-500 hover:text-slate-900' }}"
                    >
                        {{ $cat }}
                    </a>
                @endforeach
            </div>
        </nav>
    </header>

    <!-- Main 2-Column News Portal Body -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        <!-- LEFT MAIN COLUMN (8 cols): Headline + News Feed -->
        <div class="lg:col-span-8 space-y-8">

            <!-- Headline Utama (Page 1 Unfiltered) -->
            @if($showHeadline)
                <article class="bg-white border border-slate-200/90 rounded-xl overflow-hidden group">
                    <a href="{{ route('news.show', $featuredArticle->slug) }}" class="block relative aspect-[16/9] bg-slate-100 overflow-hidden">
                        @if($featuredArticle->image)
                            <img
                                src="{{ asset($featuredArticle->image) }}"
                                alt="{{ $featuredArticle->title }}"
                                decoding="async"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-[1.03]"
                            >
                        @else
                            <div class="w-full h-full bg-slate-900 flex items-center justify-center">
                                <i class="fa-regular fa-newspaper text-5xl text-slate-600"></i>
                            </div>
                        @endif
                        <div class="absolute inset-x-0 bottom-0 h-28 bg-gradient-to-t from-slate-950/80 via-slate-950/30 to-transparent pointer-events-none"></div>
                        <div class="absolute top-4 left-4">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded bg-gold-600 text-white text-[10px] font-extrabold uppercase tracking-wider shadow-sm">
                                Headline
                            </span>
                        </div>
                    </a>

                    <div class="p-5 sm:p-7 space-y-3">
                        <div class="flex flex-wrap items-center gap-2 text-xs text-slate-500 font-medium">
                            <a href="{{ route('news.index', ['category' => $featuredArticle->category]) }}" class="text-gold-700 font-extrabold uppercase tracking-wider hover:underline">
                                {{ $featuredArticle->category }}
                            </a>
                            <span class="text-slate-300">&bull;</span>
                            <time>{{ $featuredArticle->published_at ? $featuredArticle->published_at->format('d M Y, H:i') : $featuredArticle->created_at->format('d M Y') }} WIB</time>
                            <span class="text-slate-300">&bull;</span>
                            <span>{{ $featuredArticle->author_name }}</span>
                        </div>

                        <h2 class="text-xl sm:text-2xl lg:text-[28px] font-extrabold text-slate-950 leading-snug group-hover:text-gold-700 transition-colors">
                            <a href="{{ route('news.show', $featuredArticle->slug) }}">{{ $featuredArticle->title }}</a>
                        </h2>

                        @if($featuredArticle->excerpt)
                            <p class="text-sm text-slate-600 leading-relaxed line-clamp-3">
                                {{ $featuredArticle->excerpt }}
                            </p>
                        @endif
                    </div>
                </article>
            @endif

            <!-- Berita Terbaru / Hasil Filter List -->
            <section class="bg-white border border-slate-200/90 rounded-xl p-5 sm:p-7">
                <div class="flex items-center justify-between pb-4 mb-2 border-b-2 border-slate-900">
                    <div class="flex items-center gap-2.5">
                        <span class="w-1.5 h-5 bg-gold-600 rounded-xs"></span>
                        <h2 class="text-base sm:text-lg font-extrabold text-slate-950 tracking-tight">
                            @if(request('search'))
                                Hasil Pencarian: &ldquo;{{ request('search') }}&rdquo;
                            @elseif(request('category'))
                                Rubrik {{ request('category') }}
                            @else
                                Berita Terbaru
                            @endif
                        </h2>
                    </div>
                    <span class="text-xs font-semibold text-slate-500">
                        {{ $articles->total() }} berita
                    </span>
                </div>

                @if($articles->isEmpty())
                    <div class="py-14 text-center space-y-3">
                        <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto text-xl">
                            <i class="fa-regular fa-newspaper"></i>
                        </div>
                        <h3 class="text-base font-extrabold text-slate-900">Belum Ada Berita Ditemukan</h3>
                        <p class="text-xs sm:text-sm text-slate-500 max-w-sm mx-auto">
                            @if(request('search'))
                                Tidak ditemukan berita dengan kata kunci <strong class="text-slate-800">&ldquo;{{ request('search') }}&rdquo;</strong>.
                            @else
                                Belum ada berita yang diterbitkan pada rubrik ini.
                            @endif
                        </p>
                        @if($isFiltered)
                            <div class="pt-2">
                                <a href="{{ route('news.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-slate-900 text-white text-xs font-bold hover:bg-slate-800 transition-colors">
                                    <i class="fa-solid fa-rotate-left text-[11px]"></i>
                                    <span>Lihat Semua Berita</span>
                                </a>
                            </div>
                        @endif
                    </div>
                @else
                    <div class="divide-y divide-slate-200/80">
                        @foreach($feedArticles as $article)
                            <article class="py-5 first:pt-3 last:pb-1 flex flex-col sm:flex-row gap-4 sm:gap-5 group">
                                <!-- Thumbnail -->
                                <a href="{{ route('news.show', $article->slug) }}" class="w-full sm:w-52 h-44 sm:h-32 rounded-lg bg-slate-100 overflow-hidden flex-shrink-0 block relative">
                                    @if($article->image)
                                        <img
                                            src="{{ asset($article->image) }}"
                                            alt="{{ $article->title }}"
                                            loading="lazy"
                                            decoding="async"
                                            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                                        >
                                    @else
                                        <div class="w-full h-full bg-slate-100 flex items-center justify-center">
                                            <i class="fa-regular fa-newspaper text-2xl text-slate-400"></i>
                                        </div>
                                    @endif
                                </a>

                                <!-- Content -->
                                <div class="flex-1 min-w-0 flex flex-col justify-between gap-2">
                                    <div class="space-y-1.5">
                                        <div class="flex items-center gap-2 text-[11px] font-semibold text-slate-500">
                                            <a href="{{ route('news.index', ['category' => $article->category]) }}" class="text-gold-700 font-extrabold uppercase tracking-wider hover:underline">
                                                {{ $article->category }}
                                            </a>
                                            <span class="text-slate-300">&bull;</span>
                                            <time>{{ $article->published_at ? $article->published_at->format('d M Y') : $article->created_at->format('d M Y') }}</time>
                                        </div>

                                        <h3 class="text-base sm:text-lg font-extrabold text-slate-950 leading-snug line-clamp-2 group-hover:text-gold-700 transition-colors">
                                            <a href="{{ route('news.show', $article->slug) }}">{{ $article->title }}</a>
                                        </h3>

                                        @if($article->excerpt)
                                            <p class="text-xs sm:text-[13px] text-slate-600 line-clamp-2 leading-relaxed">
                                                {{ $article->excerpt }}
                                            </p>
                                        @endif
                                    </div>

                                    <div class="flex items-center gap-3 text-[11px] text-slate-400 font-medium pt-1">
                                        <span class="truncate">{{ $article->author_name }}</span>
                                        <span>&bull;</span>
                                        <span><i class="fa-regular fa-eye mr-1"></i>{{ number_format($article->views_count) }}</span>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    @if($articles->hasPages())
                        <div class="pt-6 mt-4 border-t border-slate-200/80">
                            {{ $articles->appends(request()->query())->links() }}
                        </div>
                    @endif
                @endif
            </section>
        </div>

        <!-- RIGHT SIDEBAR (4 cols): Terpopuler + Topik -->
        <aside class="lg:col-span-4 space-y-6 lg:sticky lg:top-24">

            <!-- Berita Terpopuler -->
            @if(isset($popularArticles) && $popularArticles->isNotEmpty())
                <div class="bg-white border border-slate-200/90 rounded-xl p-5">
                    <div class="flex items-center gap-2.5 pb-3.5 mb-2 border-b-2 border-slate-900">
                        <span class="w-1.5 h-5 bg-gold-600 rounded-xs"></span>
                        <h2 class="text-sm sm:text-base font-extrabold text-slate-950 uppercase tracking-wide">
                            Terpopuler
                        </h2>
                    </div>

                    <ol class="divide-y divide-slate-100">
                        @foreach($popularArticles as $idx => $pop)
                            <li class="py-3.5 first:pt-2 last:pb-1">
                                <a href="{{ route('news.show', $pop->slug) }}" class="flex items-start gap-3.5 group">
                                    <span class="text-2xl font-black font-mono leading-none {{ $idx === 0 ? 'text-gold-600' : 'text-slate-300' }} w-7 flex-shrink-0 pt-0.5">
                                        {{ sprintf('%02d', $idx + 1) }}
                                    </span>
                                    <div class="min-w-0 space-y-1">
                                        <h3 class="text-[13px] font-bold text-slate-900 leading-snug line-clamp-2 group-hover:text-gold-700 transition-colors">
                                            {{ $pop->title }}
                                        </h3>
                                        <div class="flex items-center gap-2 text-[11px] text-slate-400 font-medium">
                                            <span class="text-gold-700 font-bold uppercase">{{ $pop->category }}</span>
                                            <span>&bull;</span>
                                            <span>{{ number_format($pop->views_count) }} dibaca</span>
                                        </div>
                                    </div>
                                </a>
                            </li>
                        @endforeach
                    </ol>
                </div>
            @endif

            <!-- Daftar Rubrik / Topik -->
            @if($categories->isNotEmpty())
                <div class="bg-white border border-slate-200/90 rounded-xl p-5">
                    <div class="flex items-center gap-2.5 pb-3 mb-4 border-b border-slate-200">
                        <span class="w-1.5 h-4 bg-slate-900 rounded-xs"></span>
                        <h2 class="text-sm font-extrabold text-slate-950 uppercase tracking-wide">
                            Rubrik Berita
                        </h2>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <a
                            href="{{ route('news.index') }}"
                            class="px-3 py-1.5 rounded-md text-xs font-bold border transition-colors {{ !request('category') ? 'bg-slate-900 text-white border-slate-900' : 'bg-slate-50 text-slate-700 border-slate-200 hover:border-slate-400' }}"
                        >
                            Semua
                        </a>
                        @foreach($categories as $cat)
                            <a
                                href="{{ route('news.index', ['category' => $cat]) }}"
                                class="px-3 py-1.5 rounded-md text-xs font-bold border transition-colors {{ request('category') === $cat ? 'bg-gold-600 text-white border-gold-600' : 'bg-slate-50 text-slate-700 border-slate-200 hover:border-slate-400' }}"
                            >
                                {{ $cat }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Compact Event CTA -->
            <div class="bg-slate-900 text-white rounded-xl p-5 space-y-3">
                <span class="text-[10px] font-extrabold uppercase tracking-widest text-gold-400 block">
                    Voting Digital Resmi
                </span>
                <h3 class="text-base font-extrabold leading-snug">
                    Dukung Kandidat Favorit Anda di Event Aktif
                </h3>
                <p class="text-xs text-slate-300 leading-relaxed">
                    Pantau klasemen real-time dan berikan suara secara transparan melalui sistem eVoters.id.
                </p>
                <a href="{{ route('events.list') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-gold-600 hover:bg-gold-500 text-white text-xs font-bold transition-colors">
                    <span>Lihat Daftar Event</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>
        </aside>

    </div>
</div>
@endsection
