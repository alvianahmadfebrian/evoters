@extends('layouts.app')

@section('title', (isset($selectedCategory) && $selectedCategory ? 'Hasil ' . $selectedCategory->name . ' — ' : 'Hasil & Klasemen: ') . $event->title . ' — e-Voters.id')
@section('meta_description', 'Pantau hasil live, grafik perolehan suara, klasemen, dan Juara Terfavorit ' . $event->title . (isset($selectedCategory) && $selectedCategory ? ' kategori ' . $selectedCategory->name : '') . ' secara real-time di e-Voters.id.')
@section('og_image', $event->banner_image ? asset($event->banner_image) : asset('images/logo2.png'))

@section('content')
@php
    $chartPalette = ['#162750', '#ce922c', '#10b981', '#2554eb', '#6366f1', '#f59e0b', '#ec4899', '#14b8a6'];
@endphp

<div class="space-y-8 pb-14">

    <!-- Top Bar: Breadcrumb & Live Controls -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <nav class="flex items-center gap-2 text-xs text-slate-500 font-medium flex-wrap">
            <a href="{{ route('home') }}" class="hover:text-gold-700 transition-colors">Beranda</a>
            <i class="fa-solid fa-chevron-right text-[9px] text-slate-300"></i>
            <a href="{{ route('event.show', $event->slug) }}" class="hover:text-gold-700 transition-colors truncate max-w-[160px] sm:max-w-xs">{{ $event->title }}</a>
            <i class="fa-solid fa-chevron-right text-[9px] text-slate-300"></i>
            @if(isset($selectedCategory) && $selectedCategory)
                <a href="{{ route('event.results', $event->slug) }}" class="hover:text-gold-700 transition-colors">Hasil &amp; Klasemen</a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-300"></i>
                <span class="font-bold text-gold-700">{{ $selectedCategory->name }}</span>
            @else
                <span class="font-bold text-gold-700">Hasil &amp; Klasemen</span>
            @endif
        </nav>

        <div class="flex flex-wrap items-center gap-2">
            <button
                id="auto-refresh-btn"
                type="button"
                onclick="toggleAutoRefresh()"
                class="btn-soft px-3.5 py-2 rounded-xl text-xs font-bold inline-flex items-center gap-2 cursor-pointer"
            >
                <span id="refresh-dot" class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                <span id="refresh-label">Live Sync: 15s</span>
            </button>

            <button
                type="button"
                onclick="window.location.reload()"
                title="Muat Ulang Sekarang"
                class="btn-soft w-9 h-9 rounded-xl flex items-center justify-center cursor-pointer"
            >
                <i class="fa-solid fa-rotate-right text-xs"></i>
            </button>

            <button
                type="button"
                onclick="copyShareLink()"
                class="btn-gold px-4 py-2 rounded-xl text-xs font-bold inline-flex items-center gap-1.5 cursor-pointer"
            >
                <i class="fa-solid fa-share-nodes text-xs"></i>
                <span>Bagikan</span>
            </button>
        </div>
    </div>

    @if(isset($error))
        <!-- Restricted Results State -->
        <div class="bg-white border border-slate-200/90 rounded-3xl p-10 sm:p-14 text-center max-w-xl mx-auto space-y-5 shadow-xs">
            <div class="w-16 h-16 rounded-2xl bg-gold-50 border border-gold-200/80 text-gold-700 flex items-center justify-center mx-auto text-2xl">
                <i class="fa-solid fa-lock"></i>
            </div>
            <div class="space-y-2">
                <h2 class="text-2xl font-extrabold text-slate-950">Hasil Pemungutan Suara Dikunci</h2>
                <p class="text-sm text-slate-600 leading-relaxed">{{ $error }}</p>
            </div>
            <div class="pt-2 flex flex-wrap justify-center gap-3">
                <a href="{{ route('event.show', $event->slug) }}" class="btn-gold py-3 px-6 rounded-xl text-xs font-bold inline-flex items-center gap-2">
                    <i class="fa-solid fa-arrow-left"></i>
                    <span>Kembali ke Kertas Suara</span>
                </a>
                <a href="{{ route('events.list') }}" class="btn-soft py-3 px-6 rounded-xl text-xs font-bold">
                    Lihat Event Lainnya
                </a>
            </div>
        </div>
    @else
        @php
            $leader = $candidates->first();
            $leaderVotes = $leader ? (int) ($leader->votes_sum_quantity ?? 0) : 0;
            $leaderPercent = $totalVotes > 0 ? round(($leaderVotes / $totalVotes) * 100, 1) : 0;
        @endphp

        <!-- Clean Event Title Header -->
        <section class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="space-y-1.5 max-w-3xl">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/80">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span>Real-Time Leaderboard</span>
                    </span>
                    @if(isset($selectedCategory) && $selectedCategory)
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-gold-50 text-gold-800 border border-gold-200/80">
                            <i class="fa-solid fa-layer-group text-[10px] text-gold-600"></i>
                            <span>Kategori: {{ $selectedCategory->name }}</span>
                        </span>
                    @endif
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-950 tracking-tight leading-tight">
                    {{ $event->title }}
                </h1>
                <p class="text-xs sm:text-sm text-slate-500">
                    Data perolehan suara resmi yang diperbarui otomatis setiap transaksi suara terverifikasi.
                </p>
            </div>

            <div class="flex-shrink-0">
                @if($event->isOpen())
                    <a href="{{ route('event.show', array_filter(['slug' => $event->slug, 'category' => ($selectedCategory ?? null)?->slug])) }}" class="btn-gold px-5 py-3 rounded-xl text-xs sm:text-sm font-bold inline-flex items-center gap-2">
                        <i class="fa-solid fa-check-to-slot"></i>
                        <span>Tambah Dukungan Suara</span>
                    </a>
                @else
                    <span class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-100 border border-slate-200 text-slate-600 text-xs font-bold">
                        <i class="fa-solid fa-flag-checkered"></i>
                        <span>Pemilihan Telah Selesai</span>
                    </span>
                @endif
            </div>
        </section>

        <!-- Category Switcher Tabs -->
        @if(isset($categories) && $categories->isNotEmpty())
            <section class="bg-white border border-slate-200/90 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-2xs">
                <div class="flex items-center gap-2 text-xs font-bold text-slate-700 flex-shrink-0">
                    <i class="fa-solid fa-layer-group text-gold-600"></i>
                    <span>Filter Kategori:</span>
                </div>
                <div class="flex items-center flex-wrap gap-1.5">
                    <a
                        href="{{ route('event.results', $event->slug) }}"
                        class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-colors {{ empty($selectedCategory) ? 'bg-[#162750] text-white' : 'bg-slate-100 hover:bg-slate-200/80 text-slate-700' }}"
                    >
                        Semua Kategori
                    </a>
                    @foreach($categories as $cat)
                        <a
                            href="{{ route('event.results.category', ['slug' => $event->slug, 'categorySlug' => $cat->slug]) }}"
                            class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-colors inline-flex items-center gap-1.5 {{ isset($selectedCategory) && $selectedCategory && $selectedCategory->id === $cat->id ? 'bg-gold-600 text-white' : 'bg-slate-100 hover:bg-gold-50 hover:text-gold-800 text-slate-700' }}"
                        >
                            <span>{{ $cat->name }}</span>
                            <span class="text-[10px] opacity-80 font-mono">({{ $cat->candidates_count }})</span>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

        <!-- Official Winners & Juara Terfavorit per Kategori (auto-shown once event ends) -->
        @if($event->hasEnded() && $totalVotes > 0)
            <section class="rounded-3xl bg-gradient-to-br from-[#0f1c3b] via-[#162750] to-[#1d346b] text-white p-6 sm:p-8 relative overflow-hidden shadow-xl border border-gold-400/30 space-y-6">
                <div class="absolute -top-20 -right-20 w-72 h-72 rounded-full bg-gold-400/10 blur-3xl pointer-events-none"></div>
                <div class="absolute -bottom-24 -left-16 w-72 h-72 rounded-full bg-white/[0.04] blur-2xl pointer-events-none"></div>

                <!-- Header Banner -->
                <div class="relative z-10 text-center max-w-2xl mx-auto space-y-2">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-gold-400/20 border border-gold-300/40 text-gold-200 text-[11px] font-extrabold uppercase tracking-widest">
                        <i class="fa-solid fa-trophy text-gold-300"></i>
                        <span>Hasil Resmi Pemilihan</span>
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white">
                        {{ isset($selectedCategory) && $selectedCategory ? 'Juara Terfavorit & Podium — ' . $selectedCategory->name : 'Juara Terfavorit & Podium 1, 2, 3 per Kategori' }}
                    </h2>
                    <p class="text-xs sm:text-sm text-white/75">
                        Pemungutan suara telah resmi ditutup. Selamat kepada para pemenang dengan perolehan suara terverifikasi tertinggi!
                    </p>
                </div>

                @if(isset($categorySummaries) && $categorySummaries->isNotEmpty() && empty($selectedCategory))
                    <!-- All Categories Mode: Each Category shows Juara Terfavorit (#1) + Juara 2 & 3 -->
                    <div class="relative z-10 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                        @foreach($categorySummaries as $catSum)
                            @php
                                $top3 = $catSum['top3'] ?? [];
                                $fav = $top3[0] ?? null;
                                $runners = array_slice($top3, 1, 2);
                            @endphp
                            <div class="bg-white text-slate-900 rounded-2xl p-5 shadow-lg border border-gold-300/40 flex flex-col justify-between gap-4">
                                <div class="space-y-4">
                                    <!-- Category Header -->
                                    <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-100">
                                        <div class="min-w-0">
                                            <span class="text-[10px] font-extrabold uppercase tracking-widest text-gold-700 block">Kategori</span>
                                            <h3 class="text-base font-extrabold text-slate-950 truncate">{{ $catSum['name'] }}</h3>
                                        </div>
                                        <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 font-mono text-[11px] font-bold flex-shrink-0">
                                            {{ number_format($catSum['total_votes'], 0, ',', '.') }} suara
                                        </span>
                                    </div>

                                    <!-- Juara Terfavorit (#1) Highlight -->
                                    @if($fav && $fav['votes'] > 0)
                                        <div class="rounded-2xl bg-gradient-to-br from-amber-50 via-gold-50 to-amber-100/70 border border-gold-300/80 p-4 space-y-2.5">
                                            <div class="flex items-center justify-between gap-2">
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-gold-500 text-slate-950 text-[10px] font-extrabold uppercase tracking-wider">
                                                    <i class="fa-solid fa-crown text-[9px]"></i>
                                                    <span>Juara Terfavorit &bull; #1</span>
                                                </span>
                                                <span class="font-mono text-xs font-extrabold text-gold-800">{{ $fav['percent'] }}%</span>
                                            </div>
                                            <div class="flex items-center gap-3">
                                                @if(!empty($fav['photo']))
                                                    <img src="{{ asset($fav['photo']) }}" alt="{{ $fav['name'] }}" class="w-12 h-12 rounded-xl object-cover border-2 border-gold-400 flex-shrink-0">
                                                @elseif($event->banner_image)
                                                    <div class="w-12 h-12 rounded-xl bg-white border-2 border-gold-400 p-1 flex items-center justify-center flex-shrink-0">
                                                        <img src="{{ asset($event->banner_image) }}" alt="{{ $event->title }}" class="w-full h-full object-contain">
                                                    </div>
                                                @else
                                                    <div class="w-12 h-12 rounded-xl bg-[#162750] text-gold-300 font-mono font-extrabold text-sm flex items-center justify-center flex-shrink-0">
                                                        #{{ $fav['candidate_number'] }}
                                                    </div>
                                                @endif
                                                <div class="min-w-0">
                                                    <p class="text-sm font-extrabold text-slate-950 leading-snug">
                                                        <span class="font-mono text-gold-800">#{{ $fav['candidate_number'] }}</span> {{ $fav['name'] }}
                                                    </p>
                                                    <p class="text-xs font-mono font-bold text-emerald-700 mt-0.5">
                                                        {{ number_format($fav['votes'], 0, ',', '.') }} suara sah
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <p class="text-xs text-slate-400 italic">Belum ada suara masuk pada kategori ini.</p>
                                    @endif

                                    <!-- Juara 2 & Juara 3 -->
                                    @if(!empty($runners))
                                        <div class="space-y-2">
                                            @foreach($runners as $r)
                                                @php
                                                    $isSecond = $r['rank'] === 2;
                                                    $rankBg = $isSecond ? 'bg-slate-200 text-slate-700' : 'bg-orange-100 text-orange-800';
                                                    $rankLabel = $isSecond ? 'Juara 2' : 'Juara 3';
                                                @endphp
                                                <div class="flex items-center justify-between gap-2.5 px-3 py-2.5 rounded-xl bg-slate-50 border border-slate-200/70">
                                                    <div class="flex items-center gap-2.5 min-w-0">
                                                        <span class="px-2 py-0.5 rounded-md {{ $rankBg }} text-[10px] font-extrabold flex-shrink-0">
                                                            {{ $rankLabel }}
                                                        </span>
                                                        <p class="text-xs font-bold text-slate-900 truncate">
                                                            <span class="font-mono text-slate-500">#{{ $r['candidate_number'] }}</span> {{ $r['name'] }}
                                                        </p>
                                                    </div>
                                                    <div class="text-right flex-shrink-0 font-mono">
                                                        <span class="text-xs font-extrabold text-slate-900 block">{{ number_format($r['votes'], 0, ',', '.') }}</span>
                                                        <span class="text-[10px] text-slate-400">{{ $r['percent'] }}%</span>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>

                                <a href="{{ route('event.results.category', ['slug' => $event->slug, 'categorySlug' => $catSum['slug']]) }}" class="w-full py-2 px-3 rounded-xl bg-slate-100 hover:bg-[#162750] text-slate-700 hover:text-white text-xs font-bold text-center transition-colors">
                                    Lihat Podium &amp; Grafik {{ $catSum['name'] }} &rarr;
                                </a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <!-- Single Category or Uncategorized Event: Executive 3-Column Podium (2nd - 1st Juara Terfavorit - 3rd) -->
                    @php
                        $podiumTop = $candidates->take(3)->values();
                        $p1 = $podiumTop->get(0);
                        $p2 = $podiumTop->get(1);
                        $p3 = $podiumTop->get(2);
                        $orderedPodium = collect([
                            $p2 ? ['rank' => 2, 'item' => $p2] : null,
                            $p1 ? ['rank' => 1, 'item' => $p1] : null,
                            $p3 ? ['rank' => 3, 'item' => $p3] : null,
                        ])->filter();
                    @endphp
                    <div class="relative z-10 grid grid-cols-1 md:grid-cols-3 gap-4 items-end max-w-4xl mx-auto">
                        @foreach($orderedPodium as $slot)
                            @php
                                $c = $slot['item'];
                                $rk = $slot['rank'];
                                $cv = (int) ($c->votes_sum_quantity ?? 0);
                                $cp = $totalVotes > 0 ? round(($cv / $totalVotes) * 100, 1) : 0;
                                $isGold = $rk === 1;
                                $isSilver = $rk === 2;
                            @endphp
                            <div class="rounded-2xl p-5 text-center space-y-3 {{ $isGold ? 'bg-gradient-to-b from-amber-50 to-white text-slate-950 border-2 border-gold-400 shadow-2xl md:-translate-y-3 order-1 md:order-2' : ($isSilver ? 'bg-white/95 text-slate-900 border border-slate-200 order-2 md:order-1' : 'bg-white/95 text-slate-900 border border-orange-200/80 order-3') }}">
                                <div>
                                    @if($isGold)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-gold-500 text-slate-950 text-[11px] font-extrabold uppercase tracking-wider shadow-xs">
                                            <i class="fa-solid fa-crown text-[10px]"></i>
                                            <span>Juara Terfavorit &bull; Juara 1</span>
                                        </span>
                                    @elseif($isSilver)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-200 text-slate-800 text-[11px] font-extrabold uppercase tracking-wider">
                                            <i class="fa-solid fa-medal text-[10px] text-slate-500"></i>
                                            <span>Juara 2</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-orange-100 text-orange-800 text-[11px] font-extrabold uppercase tracking-wider">
                                            <i class="fa-solid fa-award text-[10px] text-orange-600"></i>
                                            <span>Juara 3</span>
                                        </span>
                                    @endif
                                </div>

                                <div class="flex justify-center">
                                    @if($c->photo)
                                        <img src="{{ asset($c->photo) }}" alt="{{ $c->name }}" class="{{ $isGold ? 'w-20 h-20 border-4 border-gold-400' : 'w-16 h-16 border-2 border-slate-200' }} rounded-2xl object-cover shadow-md">
                                    @elseif($event->banner_image)
                                        <div class="{{ $isGold ? 'w-20 h-20 border-4 border-gold-400' : 'w-16 h-16 border-2 border-slate-200' }} rounded-2xl bg-white p-1.5 flex items-center justify-center shadow-md">
                                            <img src="{{ asset($event->banner_image) }}" alt="{{ $event->title }}" class="w-full h-full object-contain">
                                        </div>
                                    @else
                                        <div class="{{ $isGold ? 'w-20 h-20 bg-[#162750] text-gold-300 text-xl' : 'w-16 h-16 bg-slate-800 text-white text-base' }} rounded-2xl font-mono font-extrabold flex items-center justify-center shadow-md">
                                            #{{ sprintf('%02d', $c->candidate_number) }}
                                        </div>
                                    @endif
                                </div>

                                <div>
                                    <span class="text-[11px] font-mono font-bold text-gold-700">NO. {{ sprintf('%02d', $c->candidate_number) }}</span>
                                    <h3 class="{{ $isGold ? 'text-lg' : 'text-sm' }} font-extrabold text-slate-950 leading-snug mt-0.5">{{ $c->name }}</h3>
                                </div>

                                <div class="pt-2 border-t border-slate-100 flex items-center justify-center gap-3 font-mono">
                                    <span class="{{ $isGold ? 'text-base text-emerald-700' : 'text-sm text-slate-800' }} font-extrabold">
                                        {{ number_format($cv, 0, ',', '.') }} suara
                                    </span>
                                    <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 text-xs font-bold">{{ $cp }}%</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        @endif

        <!-- Top Row: Hero Navy Leader Card + 3 KPI Cards -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-4">
            <!-- Hero Leader Card -->
            <div class="lg:col-span-5 rounded-2xl bg-gradient-to-br from-[#1a2e5c] via-[#15254d] to-[#0f1c3b] text-white p-6 relative overflow-hidden flex flex-col justify-between min-h-[168px] shadow-sm">
                <div class="absolute -right-10 -bottom-12 w-44 h-44 rounded-full bg-white/[0.06] pointer-events-none"></div>
                <div class="absolute -right-2 -bottom-4 w-28 h-28 rounded-full bg-gold-400/[0.12] pointer-events-none"></div>

                <div class="relative z-10 flex items-center justify-between gap-2">
                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-gold-300">
                        <i class="fa-solid fa-crown text-[11px]"></i>
                        <span>{{ $event->hasEnded() ? 'Juara Terfavorit (#1)' : 'Peringkat #1 Saat Ini' }}</span>
                    </span>
                    <span id="kpi-leader-percent" class="px-2.5 py-0.5 rounded-full bg-white/15 text-white font-mono font-bold text-xs">
                        {{ $leaderPercent }}%
                    </span>
                </div>

                <div class="relative z-10 flex items-center gap-4 pt-3">
                    @if($leader && $totalVotes > 0 && $leader->photo)
                        <img src="{{ asset($leader->photo) }}" alt="{{ $leader->name }}" class="w-14 h-14 rounded-2xl object-cover object-center border-2 border-gold-400/70 flex-shrink-0">
                    @elseif($event->banner_image)
                        <div class="w-14 h-14 rounded-2xl bg-white/95 border-2 border-gold-400/70 p-1.5 flex items-center justify-center flex-shrink-0">
                            <img src="{{ asset($event->banner_image) }}" alt="{{ $event->title }}" class="w-full h-full object-contain">
                        </div>
                    @else
                        <div class="w-14 h-14 rounded-2xl bg-white/10 border border-white/15 text-gold-300 flex items-center justify-center text-xl flex-shrink-0">
                            <i class="fa-solid fa-trophy"></i>
                        </div>
                    @endif
                    <div class="min-w-0">
                        <h2 id="kpi-leader-name" class="text-lg sm:text-xl font-extrabold text-white truncate">
                            {{ $leader && $totalVotes > 0 ? $leader->name : 'Belum ada suara' }}
                        </h2>
                        <p id="kpi-leader-votes" class="text-xs text-white/75 font-mono mt-0.5">
                            {{ number_format($leaderVotes, 0, ',', '.') }} suara terkumpul
                        </p>
                    </div>
                </div>
            </div>

            <!-- 3 Compact Metric Cards -->
            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white border border-slate-200/90 rounded-2xl p-5 flex flex-col justify-between shadow-2xs">
                    <div class="space-y-1.5">
                        <p class="text-xs font-medium text-slate-500">Total suara sah</p>
                        <p id="kpi-total-votes" class="text-2xl font-extrabold text-[#162750] font-mono">
                            {{ number_format($totalVotes, 0, ',', '.') }}
                        </p>
                    </div>
                    <div class="space-y-2 pt-5">
                        <div class="h-0.5 w-full rounded-full bg-[#162750]/80"></div>
                        <p class="text-[11px] text-slate-400 font-medium">Akumulasi seluruh kandidat</p>
                    </div>
                </div>

                <div class="bg-white border border-slate-200/90 rounded-2xl p-5 flex flex-col justify-between shadow-2xs">
                    <div class="space-y-1.5">
                        <p class="text-xs font-medium text-slate-500">Partisipasi pemilih</p>
                        <p id="kpi-total-voters" class="text-2xl font-extrabold text-emerald-600 font-mono">
                            {{ number_format($totalVoters, 0, ',', '.') }}
                        </p>
                    </div>
                    <div class="space-y-2 pt-5">
                        <div class="border-t-2 border-dashed border-emerald-500/60 w-full"></div>
                        <p class="text-[11px] text-slate-400 font-medium">Transaksi suara tercatat</p>
                    </div>
                </div>

                <div class="bg-white border border-slate-200/90 rounded-2xl p-5 flex flex-col justify-between shadow-2xs">
                    <div class="space-y-1.5">
                        <p class="text-xs font-medium text-slate-500">Status pemilihan</p>
                        <p class="text-lg font-extrabold {{ $event->isOpen() ? 'text-emerald-600' : 'text-slate-700' }}">
                            @if($event->hasEnded())
                                Telah Selesai
                            @elseif($event->isOpen())
                                Berlangsung
                            @else
                                {{ ucfirst($event->status) }}
                            @endif
                        </p>
                    </div>
                    <div class="space-y-2 pt-5">
                        <div class="h-0.5 w-full rounded-full bg-gold-500/85"></div>
                        <p class="text-[11px] text-slate-400 font-medium truncate">
                            {{ $event->end_time ? 'Tutup: ' . $event->end_time->format('d M Y, H:i') : 'Waktu fleksibel' }}
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Visual Charts Row: Bar Chart + Doughnut Chart -->
        @if($candidates->isNotEmpty())
            <section class="grid grid-cols-1 lg:grid-cols-12 gap-5">
                <!-- Bar Chart (7 cols) -->
                <div class="lg:col-span-7 bg-white border border-slate-200/90 rounded-2xl p-6 shadow-2xs space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h3 class="text-sm sm:text-base font-bold text-slate-900">Grafik Perbandingan Kandidat</h3>
                            <p class="text-xs text-slate-400 mt-0.5">Perbandingan jumlah suara sah antar kandidat.</p>
                        </div>
                        <div class="inline-flex items-center p-0.5 rounded-lg bg-slate-100 text-[11px] font-semibold">
                            <button type="button" id="btn-pub-bar-v" onclick="setPubBarOrientation('x')" class="px-2.5 py-1 rounded-md bg-white text-[#162750] shadow-2xs cursor-pointer transition">
                                Batang
                            </button>
                            <button type="button" id="btn-pub-bar-h" onclick="setPubBarOrientation('y')" class="px-2.5 py-1 rounded-md text-slate-500 hover:text-slate-800 cursor-pointer transition">
                                Horizontal
                            </button>
                        </div>
                    </div>

                    <div class="relative h-64 w-full">
                        <canvas id="resultsChart"></canvas>
                    </div>
                </div>

                <!-- Doughnut Proportion Chart (5 cols) -->
                <div class="lg:col-span-5 bg-white border border-slate-200/90 rounded-2xl p-6 shadow-2xs flex flex-col justify-between space-y-4">
                    <div class="flex items-center justify-between gap-2">
                        <div>
                            <h3 class="text-sm sm:text-base font-bold text-slate-900">Proporsi Suara (%)</h3>
                            <p class="text-xs text-slate-400 mt-0.5">Persentase pangsa suara tiap kandidat.</p>
                        </div>
                        <span id="chart-total-badge" class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-[11px] font-bold font-mono">
                            Total {{ number_format($totalVotes, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="relative h-52 w-full flex items-center justify-center">
                        <canvas id="resultsDoughnutChart"></canvas>
                        <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                            <span id="doughnut-center-total" class="text-xl font-extrabold text-slate-900 font-mono">{{ number_format($totalVotes, 0, ',', '.') }}</span>
                            <span class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Suara Sah</span>
                        </div>
                    </div>

                    <div id="doughnut-legend" class="grid grid-cols-2 gap-x-3 gap-y-2 pt-2 border-t border-slate-100">
                        @foreach($candidates->take(6) as $idx => $c)
                            @php
                                $cV = (int) ($c->votes_sum_quantity ?? 0);
                                $cP = $totalVotes > 0 ? round(($cV / $totalVotes) * 100, 1) : 0;
                                $dotColor = $chartPalette[$idx % count($chartPalette)];
                            @endphp
                            <div class="flex items-center justify-between gap-1.5 text-[11px] min-w-0">
                                <span class="flex items-center gap-2 min-w-0">
                                    @if($c->photo)
                                        <img src="{{ asset($c->photo) }}" alt="{{ $c->name }}" loading="lazy" decoding="async" class="w-5 h-5 rounded-full object-cover flex-shrink-0 border-2" style="border-color: {{ $dotColor }}">
                                    @elseif($event->banner_image)
                                        <img src="{{ asset($event->banner_image) }}" alt="{{ $c->name }}" loading="lazy" decoding="async" class="w-5 h-5 rounded-full object-contain bg-white flex-shrink-0 border-2 p-0.5" style="border-color: {{ $dotColor }}">
                                    @else
                                        <span class="w-5 h-5 rounded-full flex items-center justify-center text-[9px] font-bold text-white flex-shrink-0" style="background-color: {{ $dotColor }}">
                                            {{ sprintf('%02d', $c->candidate_number) }}
                                        </span>
                                    @endif
                                    <span class="text-slate-700 font-semibold truncate">{{ $c->name }}</span>
                                </span>
                                <span class="font-mono font-bold text-slate-800 flex-shrink-0">{{ $cP }}%</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <!-- Daily Vote Trend Area Chart -->
            <section class="bg-white border border-slate-200/90 rounded-2xl p-6 shadow-2xs space-y-4">
                <div class="flex items-center justify-between gap-2">
                    <div>
                        <h3 class="text-sm sm:text-base font-bold text-slate-900">Tren Suara Masuk Harian</h3>
                        <p class="text-xs text-slate-400 mt-0.5">Perkembangan suara terverifikasi dari hari ke hari.</p>
                    </div>
                    <div class="inline-flex items-center p-0.5 rounded-lg bg-slate-100 text-[11px] font-semibold">
                        <button type="button" id="btn-pub-trend-7d" onclick="switchPubTrend('7d')" class="px-2.5 py-1 rounded-md bg-white text-[#162750] shadow-2xs cursor-pointer transition">
                            7 Hari
                        </button>
                        <button type="button" id="btn-pub-trend-30d" onclick="switchPubTrend('30d')" class="px-2.5 py-1 rounded-md text-slate-500 hover:text-slate-800 cursor-pointer transition">
                            30 Hari
                        </button>
                    </div>
                </div>
                <div class="relative h-52 w-full">
                    <canvas id="resultsTrendChart"></canvas>
                </div>
            </section>
        @endif

        <!-- AdSense Slot: Live Results Page -->
        <x-ad-slot slot="results" />

        <!-- Category Leaders Summary (shown on "Semua Kategori" when event has categories) -->
        @if(isset($categorySummaries) && $categorySummaries->isNotEmpty())
            <section class="space-y-4">
                <div>
                    <h2 class="text-lg sm:text-xl font-extrabold text-slate-950 flex items-center gap-2">
                        <i class="fa-solid fa-layer-group text-gold-600"></i>
                        <span>Ringkasan Hasil per Kategori</span>
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">Klik salah satu kategori untuk melihat grafik dan klasemen khusus kategori tersebut.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($categorySummaries as $summary)
                        <a href="{{ route('event.results.category', ['slug' => $event->slug, 'categorySlug' => $summary['slug']]) }}" class="bg-white border border-slate-200/90 hover:border-gold-300 rounded-2xl p-5 flex flex-col justify-between gap-4 shadow-2xs transition-colors group">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-gold-700 block">Kategori</span>
                                    <h3 class="text-base font-extrabold text-slate-950 group-hover:text-gold-700 transition-colors truncate mt-0.5">
                                        {{ $summary['name'] }}
                                    </h3>
                                </div>
                                <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-[11px] font-bold font-mono flex-shrink-0">
                                    {{ number_format($summary['total_votes'], 0, ',', '.') }} suara
                                </span>
                            </div>

                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between gap-2 text-xs">
                                <div class="min-w-0">
                                    <span class="text-[10px] font-bold uppercase text-slate-400 block">Memimpin (#1)</span>
                                    <span class="font-bold text-slate-900 truncate block">{{ $summary['leader_name'] }}</span>
                                </div>
                                <span class="px-2 py-0.5 rounded-md bg-gold-100 text-gold-800 font-mono font-bold text-[11px] flex-shrink-0">
                                    {{ $summary['leader_percent'] }}%
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

        <!-- Candidate Standings Grid (Smart Centered!) -->
        <section class="space-y-5 pt-2">
            <div class="text-center max-w-xl mx-auto space-y-1">
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-950">
                    {{ isset($selectedCategory) && $selectedCategory ? 'Klasemen Kategori: ' . $selectedCategory->name : 'Klasemen Perolehan Kandidat' }}
                </h2>
                <p class="text-xs sm:text-sm text-slate-500">Diurutkan otomatis berdasarkan jumlah perolehan suara tertinggi.</p>
            </div>

            @if($candidates->isEmpty())
                <div class="bg-white border border-slate-200/90 rounded-3xl p-12 text-center space-y-2">
                    <i class="fa-solid fa-users-slash text-3xl text-slate-300 block"></i>
                    <p class="text-sm font-extrabold text-slate-900">Belum Ada Kandidat di Kategori Ini</p>
                    <p class="text-xs text-slate-500">Panitia belum menambahkan kandidat untuk kategori ini.</p>
                </div>
            @else
                @php
                    $candCount = $candidates->count();
                    $gridClasses = $candCount === 1
                        ? 'max-w-sm mx-auto grid-cols-1'
                        : ($candCount === 2
                            ? 'max-w-3xl mx-auto grid-cols-1 sm:grid-cols-2'
                            : ($candCount === 3
                                ? 'max-w-5xl mx-auto grid-cols-1 sm:grid-cols-2 lg:grid-cols-3'
                                : 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4'));
                @endphp

                <div id="candidates-grid" class="grid {{ $gridClasses }} gap-5">
                    @foreach($candidates as $index => $candidate)
                        @php
                            $votes = (int) ($candidate->votes_sum_quantity ?? 0);
                            $pct = $totalVotes > 0 ? round(($votes / $totalVotes) * 100, 1) : 0;
                            $rank = $index + 1;
                            $barColor = $chartPalette[$index % count($chartPalette)];
                        @endphp

                        <div data-candidate-card="{{ $candidate->id }}" class="bg-white border border-slate-200/90 hover:border-gold-300 rounded-3xl overflow-hidden flex flex-col justify-between shadow-sm hover:shadow-lg transition-all duration-300 group {{ $rank === 1 && $votes > 0 ? 'ring-2 ring-gold-400/70' : '' }}">
                            <!-- Photo / Auto Event Logo + Team Name Cover -->
                            <div class="relative aspect-square w-full bg-slate-100 overflow-hidden flex-shrink-0">
                                @if($candidate->photo)
                                    <img
                                        src="{{ asset($candidate->photo) }}"
                                        alt="{{ $candidate->name }}"
                                        loading="lazy"
                                        decoding="async"
                                        class="w-full h-full object-cover object-center transition-transform duration-700 group-hover:scale-105"
                                    >
                                @else
                                    @php $theme = $candidate->card_theme; @endphp
                                    <div
                                        class="w-full h-full relative flex flex-col items-center justify-center text-center px-4 pt-12 pb-5 overflow-hidden transition-transform duration-500 group-hover:scale-[1.02]"
                                        style="background: linear-gradient(135deg, {{ $theme['from'] }} 0%, {{ $theme['to'] }} 100%);"
                                    >
                                        <div class="absolute -top-12 -right-12 w-40 h-40 rounded-full border border-white/15 pointer-events-none"></div>
                                        <div class="absolute -bottom-14 -left-10 w-44 h-44 rounded-full bg-white/[0.06] pointer-events-none"></div>
                                        <div class="absolute inset-0 opacity-15 pointer-events-none" style="background-image: radial-gradient(rgba(255,255,255,0.65) 1px, transparent 1px); background-size: 16px 16px;"></div>

                                        @if($event->banner_image)
                                            <div class="relative z-10 w-full flex items-center justify-center mb-3 px-2">
                                                <div class="bg-white/95 rounded-2xl px-3 py-2 shadow-md border border-white/60 max-w-[88%]">
                                                    <img
                                                        src="{{ asset($event->banner_image) }}"
                                                        alt="{{ $event->title }}"
                                                        loading="lazy"
                                                        decoding="async"
                                                        class="max-h-20 sm:max-h-24 w-auto mx-auto object-contain"
                                                    >
                                                </div>
                                            </div>
                                            <div class="relative z-10 w-full max-w-[92%] px-3 py-1.5 rounded-xl bg-slate-950/35 border border-white/25">
                                                <p class="text-white font-extrabold text-xs sm:text-sm leading-snug tracking-tight line-clamp-2">
                                                    {{ $candidate->name }}
                                                </p>
                                            </div>
                                        @else
                                            <span class="w-10 h-1 rounded-full mb-3 relative z-10" style="background-color: {{ $theme['accent'] }};"></span>
                                            <p class="relative z-10 text-white font-extrabold text-base sm:text-lg leading-tight tracking-tight line-clamp-3">
                                                {{ $candidate->name }}
                                            </p>
                                        @endif
                                    </div>
                                @endif

                                <div class="absolute top-3.5 left-3.5" data-rank-badge>
                                    @if($rank === 1)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-[11px] font-extrabold bg-gold-600 text-white shadow-md">
                                            <i class="fa-solid fa-crown text-[10px]"></i>
                                            <span>Peringkat #1</span>
                                        </span>
                                    @elseif($rank === 2)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-[11px] font-extrabold bg-[#162750] text-white shadow-md">
                                            <span>Peringkat #2</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-xl text-[11px] font-bold bg-slate-800/90 text-white">
                                            Posisi #{{ $rank }}
                                        </span>
                                    @endif
                                </div>

                                <div class="absolute top-3.5 right-3.5">
                                    <span class="px-2.5 py-1 rounded-lg bg-white/95 text-slate-900 font-mono font-extrabold text-xs shadow-sm">
                                        #{{ sprintf('%02d', $candidate->candidate_number) }}
                                    </span>
                                </div>
                            </div>

                            <!-- Details & Progress -->
                            <div class="p-6 flex-grow flex flex-col justify-between space-y-4">
                                <div>
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-[11px] font-bold uppercase tracking-wider text-gold-700">
                                            Kandidat No. {{ sprintf('%02d', $candidate->candidate_number) }}
                                        </span>
                                        @if($candidate->category)
                                            <span class="px-2 py-0.5 rounded-md bg-gold-50 text-gold-800 border border-gold-200/80 text-[10px] font-bold truncate max-w-[140px]">
                                                {{ $candidate->category->name }}
                                            </span>
                                        @endif
                                    </div>
                                    <h3 class="text-lg font-extrabold text-slate-950 truncate mt-0.5">
                                        {{ $candidate->name }}
                                    </h3>
                                </div>

                                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/70 space-y-2.5">
                                    <div class="flex items-end justify-between">
                                        <div>
                                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Perolehan</span>
                                            <span data-cand-votes class="text-2xl font-extrabold text-slate-950 font-mono">{{ number_format($votes, 0, ',', '.') }}</span>
                                            <span class="text-xs text-slate-500 font-semibold ml-0.5">suara</span>
                                        </div>
                                        <div class="text-right">
                                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Porsi</span>
                                            <span data-cand-pct class="text-xl font-extrabold text-gold-700 font-mono">{{ $pct }}%</span>
                                        </div>
                                    </div>

                                    <div class="w-full h-2.5 rounded-full bg-slate-200/80 overflow-hidden">
                                        <div
                                            data-cand-bar
                                            class="h-full rounded-full transition-all duration-700 ease-out"
                                            style="width: {{ $pct }}%; background-color: {{ $barColor }};"
                                        ></div>
                                    </div>
                                </div>

                                @if($event->isOpen())
                                    <a href="{{ route('event.show', array_filter(['slug' => $event->slug, 'category' => $candidate->category?->slug])) }}" class="btn-gold w-full py-3 px-4 rounded-xl text-xs font-bold text-center flex items-center justify-center gap-2">
                                        <i class="fa-solid fa-check-to-slot"></i>
                                        <span>Dukung No. {{ sprintf('%02d', $candidate->candidate_number) }}</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <!-- Bottom Split: Top Supporters + Live Recent Activity Feed -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
            <!-- Top Supporters (5 cols) -->
            <div class="lg:col-span-5 bg-white border border-slate-200/90 rounded-2xl p-6 shadow-2xs space-y-4">
                <div class="pb-3 border-b border-slate-100">
                    <h3 class="text-sm sm:text-base font-bold text-slate-900">Top Pendukung</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Partisipan dengan kontribusi suara terbesar.</p>
                </div>

                <div id="top-voters-list" class="space-y-2.5">
                    @forelse($topVoters as $idx => $voter)
                        <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-100">
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="w-7 h-7 rounded-lg flex items-center justify-center font-bold text-xs flex-shrink-0 {{ $idx === 0 ? 'bg-gold-500 text-white' : 'bg-white border border-slate-200 text-slate-700' }}">
                                    {{ $idx + 1 }}
                                </span>
                                <div class="min-w-0">
                                    <p class="text-xs font-bold text-slate-900 truncate">{{ $voter->voter_display_name ?: 'Pendukung Anonim' }}</p>
                                    <p class="text-[11px] text-slate-500 truncate">Untuk <strong class="text-gold-700">{{ $voter->candidate ? $voter->candidate->name : '-' }}</strong></p>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 rounded-lg bg-gold-50 text-gold-800 text-xs font-bold font-mono ml-2 flex-shrink-0">
                                +{{ number_format($voter->total_qty, 0, ',', '.') }}
                            </span>
                        </div>
                    @empty
                        <div class="py-10 text-center text-slate-400 text-xs">Belum ada kontribusi tercatat.</div>
                    @endforelse
                </div>
            </div>

            <!-- Live Recent Activity Feed (7 cols) -->
            <div class="lg:col-span-7 bg-white border border-slate-200/90 rounded-2xl p-6 shadow-2xs space-y-4">
                <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-100">
                    <div>
                        <h3 class="text-sm sm:text-base font-bold text-slate-900">Aktivitas Suara Masuk Terkini</h3>
                        <p class="text-xs text-slate-400 mt-0.5">15 dukungan suara terakhir yang berhasil diverifikasi.</p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full border border-emerald-200/70">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        Live
                    </span>
                </div>

                @if($recentVotes->isEmpty())
                    <div id="recent-votes-list" class="py-10 text-center text-xs text-slate-400">
                        Belum ada suara tercatat. Jadilah pendukung pertama!
                    </div>
                @else
                    <div id="recent-votes-list" class="divide-y divide-slate-100">
                        @foreach($recentVotes as $vote)
                            @php
                                $displayName = $vote->voter_name ?: 'Voter #' . substr($vote->voter_identifier, 0, 6);
                                $initial = strtoupper(substr($displayName, 0, 1));
                            @endphp
                            <div class="py-3 flex items-center justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-9 h-9 rounded-full bg-slate-100 text-[#162750] font-bold text-xs flex items-center justify-center flex-shrink-0">
                                        {{ $initial }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-bold text-slate-900 text-xs sm:text-sm truncate">{{ $displayName }}</p>
                                        <p class="text-[11px] text-slate-500 truncate">
                                            Memilih
                                            @if($vote->candidate)
                                                <strong class="text-slate-700">#{{ sprintf('%02d', $vote->candidate->candidate_number) }} {{ $vote->candidate->name }}</strong>
                                            @else
                                                <span>Kandidat</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>

                                <div class="text-right flex-shrink-0">
                                    <span class="px-2.5 py-0.5 rounded-lg bg-emerald-50 text-emerald-700 text-xs font-bold font-mono">
                                        +{{ number_format($vote->quantity, 0, ',', '.') }}
                                    </span>
                                    <span class="text-[10px] text-slate-400 block mt-0.5">
                                        {{ $vote->voted_at ? $vote->voted_at->diffForHumans() : $vote->created_at->diffForHumans() }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    @endif

</div>
@endsection

@section('scripts')
@if(!isset($error) && $candidates->isNotEmpty())
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const pubPalette = @json($chartPalette);
        let pubCandLabels = @json($candidates->map(fn($c) => '#' . sprintf('%02d', $c->candidate_number) . ' ' . $c->name)->values());
        let pubCandNums = @json($candidates->map(fn($c) => sprintf('%02d', $c->candidate_number))->values());
        let pubCandPhotos = @json($candidates->map(fn($c) => $c->photo ? asset($c->photo) : ($event->banner_image ? asset($event->banner_image) : null))->values());
        let pubCandData = @json($candidates->map(fn($c) => (int) ($c->votes_sum_quantity ?? 0))->values());
        let pubTotalVotes = {{ (int) $totalVotes }};
        const pubTrend7d = @json($chart7d);
        const pubTrend30d = @json($chart30d);

        let resultsChart = null;
        let doughnutChart = null;
        let trendChart = null;
        let currentBarAxis = 'x';
        const avatarImgCache = {};

        function getAvatarImage(url) {
            if (!url) return null;
            if (!avatarImgCache[url]) {
                const img = new Image();
                img.onload = () => { if (resultsChart) resultsChart.draw(); };
                img.src = url;
                avatarImgCache[url] = img;
            }
            return avatarImgCache[url];
        }

        const pubBarAvatarPlugin = {
            id: 'pubBarAvatars',
            afterDatasetsDraw(chart) {
                const { ctx, chartArea } = chart;
                const meta = chart.getDatasetMeta(0);
                if (!meta || !meta.data) return;
                const isHorizontal = chart.options.indexAxis === 'y';
                const r = 14;

                meta.data.forEach((bar, i) => {
                    const color = pubPalette[i % pubPalette.length];
                    const cx = isHorizontal ? Math.min(chartArea.right - r - 2, bar.x + r + 8) : bar.x;
                    const cy = isHorizontal ? bar.y : Math.max(chartArea.top + r + 2, bar.y - r - 8);
                    const img = getAvatarImage(pubCandPhotos[i]);

                    ctx.save();
                    // Soft shadow + white halo
                    ctx.beginPath();
                    ctx.arc(cx, cy, r + 1.5, 0, Math.PI * 2);
                    ctx.fillStyle = '#ffffff';
                    ctx.fill();

                    if (img && img.complete && img.naturalWidth > 0) {
                        ctx.beginPath();
                        ctx.arc(cx, cy, r, 0, Math.PI * 2);
                        ctx.clip();
                        const s = Math.min(img.naturalWidth, img.naturalHeight);
                        const sx = (img.naturalWidth - s) / 2;
                        const sy = (img.naturalHeight - s) / 2;
                        ctx.drawImage(img, sx, sy, s, s, cx - r, cy - r, r * 2, r * 2);
                        ctx.restore();
                        ctx.save();
                    } else {
                        ctx.beginPath();
                        ctx.arc(cx, cy, r, 0, Math.PI * 2);
                        ctx.fillStyle = color;
                        ctx.fill();
                        ctx.fillStyle = '#ffffff';
                        ctx.font = '700 10px "Plus Jakarta Sans", sans-serif';
                        ctx.textAlign = 'center';
                        ctx.textBaseline = 'middle';
                        ctx.fillText(pubCandNums[i] || String(i + 1), cx, cy + 0.5);
                    }

                    // Colored outer ring
                    ctx.beginPath();
                    ctx.arc(cx, cy, r, 0, Math.PI * 2);
                    ctx.lineWidth = 2;
                    ctx.strokeStyle = color;
                    ctx.stroke();
                    ctx.restore();
                });
            }
        };

        function buildPubBarChart(axis = 'x') {
            const canvas = document.getElementById('resultsChart');
            if (!canvas || typeof Chart === 'undefined') return;
            currentBarAxis = axis;
            if (resultsChart) resultsChart.destroy();

            pubCandPhotos.forEach((u) => getAvatarImage(u));

            resultsChart = new Chart(canvas.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: pubCandLabels,
                    datasets: [{
                        label: 'Perolehan Suara',
                        data: pubCandData,
                        backgroundColor: pubCandLabels.map((_, i) => pubPalette[i % pubPalette.length]),
                        borderRadius: 10,
                        maxBarThickness: 44,
                    }]
                },
                plugins: [pubBarAvatarPlugin],
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    indexAxis: axis,
                    layout: {
                        padding: axis === 'y' ? { right: 44 } : { top: 40 }
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#162750',
                            padding: 10,
                            cornerRadius: 8,
                            displayColors: false,
                            callbacks: {
                                label: (ctx) => {
                                    const val = axis === 'x' ? ctx.parsed.y : ctx.parsed.x;
                                    return `${Number(val).toLocaleString('id-ID')} suara sah`;
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            grid: { display: axis === 'y', color: 'rgba(15, 23, 42, 0.05)' },
                            ticks: { color: '#64748b', font: { size: 11 }, precision: 0 }
                        },
                        y: {
                            beginAtZero: true,
                            grid: { display: axis === 'x', color: 'rgba(15, 23, 42, 0.05)' },
                            ticks: { color: '#0f172a', font: { size: 11, weight: '600' }, precision: 0 }
                        }
                    }
                }
            });
        }

        function setPubBarOrientation(axis) {
            buildPubBarChart(axis);
            const btnV = document.getElementById('btn-pub-bar-v');
            const btnH = document.getElementById('btn-pub-bar-h');
            if (axis === 'y') {
                btnH.className = 'px-2.5 py-1 rounded-md bg-white text-[#162750] shadow-2xs cursor-pointer transition';
                btnV.className = 'px-2.5 py-1 rounded-md text-slate-500 hover:text-slate-800 cursor-pointer transition';
            } else {
                btnV.className = 'px-2.5 py-1 rounded-md bg-white text-[#162750] shadow-2xs cursor-pointer transition';
                btnH.className = 'px-2.5 py-1 rounded-md text-slate-500 hover:text-slate-800 cursor-pointer transition';
            }
        }

        function switchPubTrend(range) {
            if (!trendChart) return;
            const src = range === '30d' ? pubTrend30d : pubTrend7d;
            trendChart.data.labels = src.labels;
            trendChart.data.datasets[0].data = src.data;
            trendChart.update();

            const btn7 = document.getElementById('btn-pub-trend-7d');
            const btn30 = document.getElementById('btn-pub-trend-30d');
            if (range === '30d') {
                btn30.className = 'px-2.5 py-1 rounded-md bg-white text-[#162750] shadow-2xs cursor-pointer transition';
                btn7.className = 'px-2.5 py-1 rounded-md text-slate-500 hover:text-slate-800 cursor-pointer transition';
            } else {
                btn7.className = 'px-2.5 py-1 rounded-md bg-white text-[#162750] shadow-2xs cursor-pointer transition';
                btn30.className = 'px-2.5 py-1 rounded-md text-slate-500 hover:text-slate-800 cursor-pointer transition';
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            if (typeof Chart === 'undefined') return;

            buildPubBarChart('x');

            const dCanvas = document.getElementById('resultsDoughnutChart');
            if (dCanvas) {
                const hasVotes = pubTotalVotes > 0;
                doughnutChart = new Chart(dCanvas.getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels: hasVotes ? pubCandLabels : ['Belum ada suara'],
                        datasets: [{
                            data: hasVotes ? pubCandData : [1],
                            backgroundColor: hasVotes ? pubCandLabels.map((_, i) => pubPalette[i % pubPalette.length]) : ['#e2e8f0'],
                            borderWidth: 2,
                            borderColor: '#ffffff',
                            hoverOffset: hasVotes ? 6 : 0,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '72%',
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                enabled: hasVotes,
                                backgroundColor: '#162750',
                                padding: 10,
                                cornerRadius: 8,
                                callbacks: {
                                    label: (ctx) => {
                                        const val = ctx.parsed;
                                        const pct = pubTotalVotes > 0 ? ((val / pubTotalVotes) * 100).toFixed(1) : 0;
                                        return ` ${val.toLocaleString('id-ID')} suara (${pct}%)`;
                                    }
                                }
                            }
                        }
                    }
                });
            }

            const tCanvas = document.getElementById('resultsTrendChart');
            if (tCanvas) {
                trendChart = new Chart(tCanvas.getContext('2d'), {
                    type: 'line',
                    data: {
                        labels: pubTrend7d.labels,
                        datasets: [{
                            label: 'Suara Sah',
                            data: pubTrend7d.data,
                            borderColor: '#162750',
                            backgroundColor: 'rgba(206, 146, 44, 0.14)',
                            borderWidth: 2.5,
                            pointRadius: 3,
                            pointBackgroundColor: '#b8791e',
                            fill: true,
                            tension: 0.35,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: '#162750',
                                padding: 10,
                                cornerRadius: 8,
                                displayColors: false,
                                callbacks: {
                                    label: (ctx) => `${ctx.parsed.y.toLocaleString('id-ID')} suara`
                                }
                            }
                        },
                        scales: {
                            x: { grid: { display: false }, ticks: { color: '#94a3b8', font: { size: 11 }, maxTicksLimit: 10 } },
                            y: { beginAtZero: true, grid: { color: 'rgba(15, 23, 42, 0.05)' }, ticks: { color: '#94a3b8', font: { size: 11 }, precision: 0 } }
                        }
                    }
                });
            }
        });

        const resultsDataUrl = '{{ isset($selectedCategory) && $selectedCategory ? route("event.results.category.data", ["slug" => $event->slug, "categorySlug" => $selectedCategory->slug]) : route("event.results.data", $event->slug) }}';
        let autoRefreshInterval = null;
        const refreshSeconds = 15;
        let isRefreshing = true;
        let isFetchingResults = false;

        function escapeHtml(str) {
            return String(str ?? '').replace(/[&<>"']/g, (m) => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
            }[m]));
        }

        function rankBadgeHtml(rank) {
            if (rank === 1) return '<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-[11px] font-extrabold bg-gold-600 text-white shadow-md"><i class="fa-solid fa-crown text-[10px]"></i><span>Peringkat #1</span></span>';
            if (rank === 2) return '<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-[11px] font-extrabold bg-[#162750] text-white shadow-md"><span>Peringkat #2</span></span>';
            return `<span class="inline-flex items-center px-3 py-1 rounded-xl text-[11px] font-bold bg-slate-800/90 text-white">Posisi #${rank}</span>`;
        }

        async function fetchLiveResults() {
            if (isFetchingResults || document.hidden) return;
            isFetchingResults = true;
            try {
                const res = await fetch(resultsDataUrl, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                });
                if (!res.ok) return;
                const payload = await res.json();
                if (!payload.authorized) return;

                pubTotalVotes = Number(payload.total_votes || 0);
                const totalVotesFmt = pubTotalVotes.toLocaleString('id-ID');
                const totalVotersFmt = Number(payload.total_voters || 0).toLocaleString('id-ID');

                const elVotes = document.getElementById('kpi-total-votes');
                const elVoters = document.getElementById('kpi-total-voters');
                const elChartBadge = document.getElementById('chart-total-badge');
                const elDoughnutCenter = document.getElementById('doughnut-center-total');
                if (elVotes) elVotes.textContent = totalVotesFmt;
                if (elVoters) elVoters.textContent = totalVotersFmt;
                if (elChartBadge) elChartBadge.textContent = `Total ${totalVotesFmt}`;
                if (elDoughnutCenter) elDoughnutCenter.textContent = totalVotesFmt;

                const leader = payload.candidates && payload.candidates[0];
                if (leader) {
                    const elLeaderPct = document.getElementById('kpi-leader-percent');
                    const elLeaderName = document.getElementById('kpi-leader-name');
                    const elLeaderVotes = document.getElementById('kpi-leader-votes');
                    if (elLeaderPct) elLeaderPct.textContent = `${leader.percent}%`;
                    if (elLeaderName) elLeaderName.textContent = pubTotalVotes > 0 ? leader.name : 'Belum ada suara';
                    if (elLeaderVotes) elLeaderVotes.textContent = `${Number(leader.votes).toLocaleString('id-ID')} suara terkumpul`;
                }

                const grid = document.getElementById('candidates-grid');
                if (grid && Array.isArray(payload.candidates)) {
                    payload.candidates.forEach((cand) => {
                        const card = grid.querySelector(`[data-candidate-card="${cand.id}"]`);
                        if (!card) return;
                        const votesEl = card.querySelector('[data-cand-votes]');
                        const pctEl = card.querySelector('[data-cand-pct]');
                        const barEl = card.querySelector('[data-cand-bar]');
                        const badgeEl = card.querySelector('[data-rank-badge]');
                        if (votesEl) votesEl.textContent = Number(cand.votes).toLocaleString('id-ID');
                        if (pctEl) pctEl.textContent = `${cand.percent}%`;
                        if (barEl) barEl.style.width = `${cand.percent}%`;
                        if (badgeEl) badgeEl.innerHTML = rankBadgeHtml(cand.rank);
                        if (cand.rank === 1 && cand.votes > 0) card.classList.add('ring-2', 'ring-gold-400/70');
                        else card.classList.remove('ring-2', 'ring-gold-400/70');
                        grid.appendChild(card);
                    });

                    pubCandLabels = payload.candidates.map((c) => `#${c.candidate_number} ${c.name}`);
                    pubCandNums = payload.candidates.map((c) => c.candidate_number);
                    pubCandPhotos = payload.candidates.map((c) => c.photo || null);
                    pubCandData = payload.candidates.map((c) => c.votes);

                    if (resultsChart) {
                        resultsChart.data.labels = pubCandLabels;
                        resultsChart.data.datasets[0].data = pubCandData;
                        resultsChart.update('none');
                    }
                    if (doughnutChart && pubTotalVotes > 0) {
                        doughnutChart.data.labels = pubCandLabels;
                        doughnutChart.data.datasets[0].data = pubCandData;
                        doughnutChart.data.datasets[0].backgroundColor = pubCandLabels.map((_, i) => pubPalette[i % pubPalette.length]);
                        doughnutChart.options.plugins.tooltip.enabled = true;
                        doughnutChart.update('none');
                    }
                }
            } catch (err) {
                console.warn('Live sync gagal sementara:', err);
            } finally {
                isFetchingResults = false;
            }
        }

        function startAutoRefresh() {
            if (autoRefreshInterval) clearInterval(autoRefreshInterval);
            autoRefreshInterval = setInterval(fetchLiveResults, refreshSeconds * 1000);
        }

        function toggleAutoRefresh() {
            const dot = document.getElementById('refresh-dot');
            const label = document.getElementById('refresh-label');
            if (isRefreshing) {
                clearInterval(autoRefreshInterval);
                autoRefreshInterval = null;
                isRefreshing = false;
                dot.className = 'w-2 h-2 rounded-full bg-slate-400';
                label.innerText = 'Live Sync: Off';
            } else {
                startAutoRefresh();
                isRefreshing = true;
                dot.className = 'w-2 h-2 rounded-full bg-emerald-500 animate-ping';
                label.innerText = 'Live Sync: 15s';
                fetchLiveResults();
            }
        }

        document.addEventListener('visibilitychange', () => {
            if (!document.hidden && isRefreshing) fetchLiveResults();
        });

        startAutoRefresh();

        function copyShareLink() {
            navigator.clipboard.writeText(window.location.href).then(() => {
                if (window.showAppToast) window.showAppToast('Tautan klasemen berhasil disalin!', 'success');
            });
        }
    </script>
@endif
@endsection
