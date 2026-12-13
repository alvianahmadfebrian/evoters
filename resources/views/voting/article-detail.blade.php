@extends('layouts.app')

@section('title', $article->title . ' — Berita e-Voters.id')
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags((string) $article->content), 158))
@section('og_type', 'article')
@section('og_image', $article->image ? asset($article->image) : asset('images/logo2.png'))

@push('structured_data')
<script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'NewsArticle',
        'headline' => $article->title,
        'description' => \Illuminate\Support\Str::limit(strip_tags((string) $article->content), 200),
        'image' => [$article->image ? asset($article->image) : asset('images/logo2.png')],
        'datePublished' => $article->created_at ? $article->created_at->toIso8601String() : now()->toIso8601String(),
        'dateModified' => $article->updated_at ? $article->updated_at->toIso8601String() : now()->toIso8601String(),
        'author' => [
            '@type' => 'Organization',
            'name' => 'Redaksi e-Voters.id',
            'url' => 'https://e-voters.id',
        ],
        'publisher' => [
            '@type' => 'Organization',
            'name' => 'e-Voters.id',
            'logo' => [
                '@type' => 'ImageObject',
                'url' => asset('images/logo2.png'),
            ],
        ],
        'mainEntityOfPage' => [
            '@type' => 'WebPage',
            '@id' => route('news.show', $article->slug),
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush

@section('content')
@php
    $wordCount = str_word_count(strip_tags((string) $article->content));
    $readMinutes = max(1, (int) ceil($wordCount / 200));
@endphp

<div class="max-w-7xl mx-auto space-y-6 pb-16">

    <!-- Editorial Breadcrumb -->
    <nav class="flex items-center flex-wrap gap-2 text-xs text-slate-500 font-medium" aria-label="Breadcrumb">
        <a href="{{ route('home') }}" class="hover:text-slate-900 transition-colors">Beranda</a>
        <i class="fa-solid fa-chevron-right text-[9px] text-slate-300"></i>
        <a href="{{ route('news.index') }}" class="hover:text-slate-900 transition-colors">Berita</a>
        <i class="fa-solid fa-chevron-right text-[9px] text-slate-300"></i>
        <a href="{{ route('news.index', ['category' => $article->category]) }}" class="text-gold-700 font-bold hover:underline">{{ $article->category }}</a>
    </nav>

    <!-- 2-Column News Reader Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        <!-- LEFT MAIN ARTICLE (8 cols) -->
        <div class="lg:col-span-8 space-y-8">
            <article class="bg-white border border-slate-200/90 rounded-xl p-5 sm:p-8 lg:p-10 space-y-6">

                <!-- Article Header -->
                <header class="space-y-4 pb-6 border-b border-slate-200/80">
                    <div class="flex items-center gap-2 text-xs font-extrabold uppercase tracking-wider text-gold-700">
                        <a href="{{ route('news.index', ['category' => $article->category]) }}" class="hover:underline">
                            {{ $article->category }}
                        </a>
                    </div>

                    <h1 class="text-2xl sm:text-3xl lg:text-[34px] font-extrabold text-slate-950 tracking-tight leading-[1.22]">
                        {{ $article->title }}
                    </h1>

                    @if($article->excerpt)
                        <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                            {{ $article->excerpt }}
                        </p>
                    @endif

                    <!-- Byline & Share Strip -->
                    <div class="pt-2 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-slate-900 text-white font-extrabold text-xs flex items-center justify-center flex-shrink-0">
                                {{ strtoupper(substr($article->author_name, 0, 1)) }}
                            </div>
                            <div class="text-xs leading-tight space-y-0.5">
                                <p class="font-extrabold text-slate-900">{{ $article->author_name }} <span class="font-normal text-slate-400">&mdash; Redaksi eVoters.id</span></p>
                                <p class="text-[11px] text-slate-500">
                                    {{ $article->published_at ? $article->published_at->format('d F Y, H:i') : $article->created_at->format('d F Y') }} WIB
                                    &bull; {{ $readMinutes }} menit baca
                                    &bull; {{ number_format($article->views_count) }} dibaca
                                </p>
                            </div>
                        </div>

                        <!-- Compact Share Icons -->
                        <div class="flex items-center gap-1.5">
                            <a
                                href="https://api.whatsapp.com/send?text={{ urlencode($article->title . ' - ' . url()->current()) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                title="Bagikan ke WhatsApp"
                                class="w-8 h-8 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200/70 flex items-center justify-center text-sm transition-colors"
                            >
                                <i class="fa-brands fa-whatsapp"></i>
                            </a>
                            <a
                                href="https://twitter.com/intent/tweet?text={{ urlencode($article->title) }}&url={{ urlencode(url()->current()) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                title="Bagikan ke X"
                                class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-800 flex items-center justify-center text-xs transition-colors"
                            >
                                <i class="fa-brands fa-x-twitter"></i>
                            </a>
                            <button
                                type="button"
                                onclick="copyArticleUrl()"
                                title="Salin Tautan"
                                class="h-8 px-2.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold inline-flex items-center gap-1.5 transition-colors cursor-pointer"
                            >
                                <i class="fa-solid fa-link text-[11px]"></i>
                                <span id="copy-text">Salin</span>
                            </button>
                        </div>
                    </div>
                </header>

                <!-- Featured News Photo -->
                @if($article->image)
                    <figure class="space-y-2">
                        <div class="rounded-lg overflow-hidden bg-slate-100 border border-slate-200/70">
                            <img
                                src="{{ asset($article->image) }}"
                                alt="{{ $article->title }}"
                                decoding="async"
                                class="w-full max-h-[460px] object-cover"
                            >
                        </div>
                        <figcaption class="text-[11px] text-slate-500 italic">
                            {{ $article->title }} &mdash; Dokumentasi eVoters.id
                        </figcaption>
                    </figure>
                @endif

                <!-- Editorial Body Copy -->
                <div class="text-slate-800 text-[15px] sm:text-[16px] leading-[1.9] space-y-4 font-normal">
                    {!! nl2br(e($article->content)) !!}
                </div>

                <!-- AdSense Slot: Article Detail -->
                <x-ad-slot slot="article" />

                <!-- Article Footer -->
                <footer class="pt-6 mt-6 border-t border-slate-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-2 text-xs">
                        <span class="font-bold text-slate-500">Topik:</span>
                        <a href="{{ route('news.index', ['category' => $article->category]) }}" class="px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold transition-colors">
                            #{{ $article->category }}
                        </a>
                    </div>

                    <a href="{{ route('news.index') }}" class="text-xs font-bold text-slate-600 hover:text-slate-950 inline-flex items-center gap-1.5 transition-colors">
                        <i class="fa-solid fa-arrow-left text-[10px]"></i>
                        <span>Kembali ke Indeks Berita</span>
                    </a>
                </footer>
            </article>

            <!-- Baca Juga (Bottom Related Strip) -->
            @if(isset($recentArticles) && $recentArticles->isNotEmpty())
                <section class="bg-white border border-slate-200/90 rounded-xl p-5 sm:p-7">
                    <div class="flex items-center justify-between pb-3.5 mb-4 border-b-2 border-slate-900">
                        <div class="flex items-center gap-2.5">
                            <span class="w-1.5 h-5 bg-gold-600 rounded-xs"></span>
                            <h2 class="text-base font-extrabold text-slate-950 uppercase tracking-wide">Baca Juga</h2>
                        </div>
                        <a href="{{ route('news.index') }}" class="text-xs font-bold text-gold-700 hover:underline">
                            Indeks Berita &rarr;
                        </a>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        @foreach($recentArticles->take(4) as $recent)
                            <a href="{{ route('news.show', $recent->slug) }}" class="flex items-start gap-3.5 group">
                                <div class="w-24 h-20 rounded-lg bg-slate-100 overflow-hidden flex-shrink-0">
                                    @if($recent->image)
                                        <img src="{{ asset($recent->image) }}" alt="{{ $recent->title }}" loading="lazy" decoding="async" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-slate-400">
                                            <i class="fa-regular fa-newspaper text-lg"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="min-w-0 space-y-1">
                                    <span class="text-[10px] font-extrabold text-gold-700 uppercase tracking-wider block">{{ $recent->category }}</span>
                                    <h3 class="text-xs sm:text-[13px] font-extrabold text-slate-900 group-hover:text-gold-700 transition-colors line-clamp-2 leading-snug">
                                        {{ $recent->title }}
                                    </h3>
                                    <p class="text-[11px] text-slate-400">
                                        {{ $recent->published_at ? $recent->published_at->format('d M Y') : $recent->created_at->format('d M Y') }}
                                    </p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>

        <!-- RIGHT SIDEBAR (4 cols) -->
        <aside class="lg:col-span-4 space-y-6 lg:sticky lg:top-24">

            <!-- Terpopuler -->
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

            <!-- Berita Terbaru Sidebar -->
            @if(isset($recentArticles) && $recentArticles->isNotEmpty())
                <div class="bg-white border border-slate-200/90 rounded-xl p-5">
                    <div class="flex items-center gap-2.5 pb-3 mb-2 border-b border-slate-200">
                        <span class="w-1.5 h-4 bg-slate-900 rounded-xs"></span>
                        <h2 class="text-sm font-extrabold text-slate-950 uppercase tracking-wide">
                            Berita Terbaru
                        </h2>
                    </div>
                    <div class="divide-y divide-slate-100">
                        @foreach($recentArticles as $rec)
                            <a href="{{ route('news.show', $rec->slug) }}" class="py-3 first:pt-1 last:pb-0 flex items-start gap-3 group">
                                <div class="w-16 h-12 rounded bg-slate-100 overflow-hidden flex-shrink-0">
                                    @if($rec->image)
                                        <img src="{{ asset($rec->image) }}" alt="{{ $rec->title }}" loading="lazy" decoding="async" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-slate-400">
                                            <i class="fa-regular fa-newspaper text-xs"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="min-w-0 space-y-0.5">
                                    <h3 class="text-xs font-bold text-slate-900 line-clamp-2 leading-snug group-hover:text-gold-700 transition-colors">
                                        {{ $rec->title }}
                                    </h3>
                                    <p class="text-[10px] text-slate-400">
                                        {{ $rec->published_at ? $rec->published_at->format('d M Y') : $rec->created_at->format('d M Y') }}
                                    </p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

        </aside>
    </div>

</div>
@endsection

@section('scripts')
<script>
function copyArticleUrl() {
    navigator.clipboard.writeText(window.location.href).then(() => {
        if (window.showAppToast) {
            window.showAppToast('Tautan berita berhasil disalin!', 'success');
        }
        const textSpan = document.getElementById('copy-text');
        if (textSpan) {
            const original = textSpan.textContent;
            textSpan.textContent = 'Tersalin!';
            setTimeout(() => { textSpan.textContent = original; }, 2000);
        }
    });
}
</script>
@endsection
