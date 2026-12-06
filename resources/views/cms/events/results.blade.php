@extends('layouts.cms')

@section('title', 'Hasil Voting — ' . $event->title)
@section('page_title', 'Hasil Voting')

@section('topbar_extra')
    <div class="hidden sm:inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-50 border border-slate-200/80 text-xs font-bold text-[#162750] font-mono">
        <i class="fa-solid fa-check-double text-emerald-600 text-[11px]"></i>
        <span>{{ number_format($totalVotes, 0, ',', '.') }} suara</span>
    </div>
@endsection

@section('content')
@php
    $leader = $candidates->first();
    $leaderVotes = $leader ? (int) ($leader->votes_sum_quantity ?? 0) : 0;
    $leaderPercent = $totalVotes > 0 ? round(($leaderVotes / $totalVotes) * 100, 1) : 0;
    $chartPalette = ['#162750', '#ce922c', '#10b981', '#2554eb', '#6366f1', '#f59e0b', '#ec4899', '#14b8a6'];
@endphp

<div class="space-y-6">

    <!-- Header Row -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="min-w-0">
            <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight truncate">
                {{ $event->title }}
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                @if($selectedCategory)
                    Analitik &amp; klasemen suara khusus kategori <strong class="text-slate-800">{{ $selectedCategory->name }}</strong>.
                @else
                    Analitik visual, grafik perolehan, dan klasemen suara sah secara langsung.
                @endif
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 flex-shrink-0">
            <a
                href="{{ route('cms.events.results.excel', array_filter(['event' => $event->id, 'category' => $selectedCategory?->slug])) }}"
                class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold inline-flex items-center gap-1.5 transition-colors"
            >
                <i class="fa-solid fa-file-excel text-[11px]"></i>
                <span>Export Excel</span>
            </a>
            <a
                href="{{ route('cms.events.results.pdf', array_filter(['event' => $event->id, 'category' => $selectedCategory?->slug, 'autoprint' => 1])) }}"
                target="_blank"
                class="px-3.5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold inline-flex items-center gap-1.5 transition-colors"
            >
                <i class="fa-solid fa-file-pdf text-[11px]"></i>
                <span>Cetak / PDF</span>
            </a>
            <button type="button" onclick="window.location.reload()" class="px-3.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold inline-flex items-center gap-1.5 cursor-pointer transition-colors">
                <i class="fa-solid fa-rotate-right text-[11px] text-slate-500"></i>
                <span>Muat Ulang</span>
            </button>
            <a href="{{ route('cms.events.show', $event->id) }}" class="px-3.5 py-2 rounded-xl bg-[#162750] hover:bg-[#1e3468] text-white text-xs font-bold inline-flex items-center gap-1.5 transition-colors">
                <i class="fa-solid {{ auth()->user()->isEventAdmin() ? 'fa-house' : 'fa-sliders' }} text-[11px] text-gold-300"></i>
                <span>{{ auth()->user()->isEventAdmin() ? 'Dashboard Event' : 'Kelola Event' }}</span>
            </a>
        </div>
    </div>

    <!-- Category Filter Bar -->
    @if($categories->isNotEmpty())
        <div class="bg-white border border-slate-200/80 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-2xs">
            <span class="text-xs font-bold text-slate-700 flex items-center gap-2 flex-shrink-0">
                <i class="fa-solid fa-layer-group text-gold-600"></i>
                <span>Filter Kategori:</span>
            </span>
            <div class="flex items-center flex-wrap gap-1.5">
                <a
                    href="{{ route('cms.events.results', $event->id) }}"
                    class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-colors {{ !$selectedCategory ? 'bg-[#162750] text-white' : 'bg-slate-100 hover:bg-slate-200/80 text-slate-700' }}"
                >
                    Semua Kategori
                </a>
                @foreach($categories as $cat)
                    <a
                        href="{{ route('cms.events.results.category', ['event' => $event->id, 'categorySlug' => $cat->slug]) }}"
                        class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-colors inline-flex items-center gap-1.5 {{ $selectedCategory && $selectedCategory->id === $cat->id ? 'bg-gold-600 text-white' : 'bg-slate-100 hover:bg-gold-50 hover:text-gold-800 text-slate-700' }}"
                    >
                        <span>{{ $cat->name }}</span>
                        <span class="text-[10px] opacity-80 font-mono">({{ $cat->candidates_count }})</span>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Top Row: Hero Leader Card + 3 Metric Cards -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
        <!-- Hero Leader Card -->
        <div class="lg:col-span-5 rounded-2xl bg-gradient-to-br from-[#1a2e5c] via-[#15254d] to-[#0f1c3b] text-white p-6 relative overflow-hidden flex flex-col justify-between min-h-[168px] shadow-sm">
            <div class="absolute -right-10 -bottom-12 w-44 h-44 rounded-full bg-white/[0.06] pointer-events-none"></div>
            <div class="absolute -right-2 -bottom-4 w-28 h-28 rounded-full bg-gold-400/[0.12] pointer-events-none"></div>

            <div class="relative z-10 flex items-center justify-between gap-2">
                <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-gold-300">
                    <i class="fa-solid fa-crown text-[11px]"></i>
                    <span>Pemimpin Sementara (#1)</span>
                </span>
                <span class="px-2.5 py-0.5 rounded-full bg-white/15 text-white font-mono font-bold text-xs">
                    {{ $leaderPercent }}%
                </span>
            </div>

            <div class="relative z-10 flex items-center gap-4 pt-3">
                @if($leader && $totalVotes > 0 && $leader->photo)
                    <img src="{{ asset($leader->photo) }}" alt="{{ $leader->name }}" class="w-14 h-14 rounded-2xl object-cover object-top border-2 border-gold-400/70 flex-shrink-0">
                @else
                    <div class="w-14 h-14 rounded-2xl bg-white/10 border border-white/15 text-gold-300 flex items-center justify-center text-xl flex-shrink-0">
                        <i class="fa-solid fa-trophy"></i>
                    </div>
                @endif

                <div class="min-w-0">
                    <h3 class="text-lg sm:text-xl font-extrabold text-white truncate">
                        {{ $leader && $totalVotes > 0 ? $leader->name : 'Menunggu Suara Pertama' }}
                    </h3>
                    <p class="text-xs text-white/70 mt-0.5 font-mono">
                        @if($leader && $totalVotes > 0)
                            No. {{ sprintf('%02d', $leader->candidate_number) }} &bull; {{ number_format($leaderVotes, 0, ',', '.') }} suara sah
                        @else
                            Belum ada suara masuk pada {{ $selectedCategory ? 'kategori ini' : 'event ini' }}
                        @endif
                    </p>
                </div>
            </div>
        </div>

        <!-- 3 Compact Metric Cards -->
        <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white border border-slate-200/80 rounded-2xl p-5 flex flex-col justify-between shadow-2xs">
                <div class="space-y-1.5">
                    <p class="text-xs font-medium text-slate-500">Total suara sah</p>
                    <p class="text-2xl font-extrabold text-[#162750] font-mono">{{ number_format($totalVotes, 0, ',', '.') }}</p>
                </div>
                <div class="space-y-2 pt-5">
                    <div class="h-0.5 w-full rounded-full bg-[#162750]/80"></div>
                    <p class="text-[11px] text-slate-400 font-medium">{{ $candidates->count() }} kandidat bersaing</p>
                </div>
            </div>

            <div class="bg-white border border-slate-200/80 rounded-2xl p-5 flex flex-col justify-between shadow-2xs">
                <div class="space-y-1.5">
                    <p class="text-xs font-medium text-slate-500">Transaksi / pemilih</p>
                    <p class="text-2xl font-extrabold text-emerald-600 font-mono">{{ number_format($totalVoters, 0, ',', '.') }}</p>
                </div>
                <div class="space-y-2 pt-5">
                    <div class="border-t-2 border-dashed border-emerald-500/60 w-full"></div>
                    <p class="text-[11px] text-slate-400 font-medium">Suara tervalidasi</p>
                </div>
            </div>

            <div class="bg-white border border-slate-200/80 rounded-2xl p-5 flex flex-col justify-between shadow-2xs">
                <div class="space-y-1.5">
                    <p class="text-xs font-medium text-slate-500">{{ $event->price > 0 ? 'Total uang masuk' : 'Status pemilihan' }}</p>
                    @if($event->price > 0)
                        <p class="text-xl font-extrabold text-gold-700 font-mono truncate">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
                    @else
                        <p class="text-xl font-extrabold text-emerald-600 capitalize">{{ $event->status === 'active' ? 'Aktif' : $event->status }}</p>
                    @endif
                </div>
                <div class="space-y-2 pt-5">
                    <div class="h-0.5 w-full rounded-full bg-gold-500/85"></div>
                    <p class="text-[11px] text-slate-400 font-medium">
                        {{ $event->price > 0 ? 'Rp ' . number_format($event->price, 0, ',', '.') . ' / suara' : 'Voting gratis' }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Visual Charts Row: Bar Chart + Doughnut Proportion Chart -->
    @if($candidates->isNotEmpty())
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            <!-- Bar Chart (7 cols) -->
            <div class="lg:col-span-7 bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs space-y-4">
                <div class="flex items-center justify-between gap-2">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Grafik Perbandingan Kandidat</h3>
                        <p class="text-[11px] text-slate-400 mt-0.5">Perbandingan jumlah suara sah antar kandidat.</p>
                    </div>
                    <div class="inline-flex items-center p-0.5 rounded-lg bg-slate-100 text-[11px] font-semibold">
                        <button type="button" id="btn-bar-vertical" onclick="setBarOrientation('x')" class="px-2.5 py-1 rounded-md bg-white text-[#162750] shadow-2xs cursor-pointer transition">
                            Batang
                        </button>
                        <button type="button" id="btn-bar-horizontal" onclick="setBarOrientation('y')" class="px-2.5 py-1 rounded-md text-slate-500 hover:text-slate-800 cursor-pointer transition">
                            Horizontal
                        </button>
                    </div>
                </div>
                <div class="relative h-64 w-full">
                    <canvas id="cmsResultsBarChart"></canvas>
                </div>
            </div>

            <!-- Doughnut Chart (5 cols) -->
            <div class="lg:col-span-5 bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs flex flex-col justify-between space-y-4">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Proporsi Suara (%)</h3>
                    <p class="text-[11px] text-slate-400 mt-0.5">Persentase pangsa suara masing-masing kandidat.</p>
                </div>

                <div class="relative h-52 w-full flex items-center justify-center">
                    <canvas id="cmsResultsDoughnutChart"></canvas>
                    <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                        <span class="text-xl font-extrabold text-slate-900 font-mono">{{ number_format($totalVotes, 0, ',', '.') }}</span>
                        <span class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Suara Sah</span>
                    </div>
                </div>

                <!-- Compact Color Legend -->
                <div class="grid grid-cols-2 gap-x-3 gap-y-2 pt-2 border-t border-slate-100">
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
        </div>
    @endif

    <!-- Daily Vote Trend Area Chart -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-2xs space-y-4">
        <div class="flex items-center justify-between gap-2">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Tren Suara Masuk Harian</h3>
                <p class="text-[11px] text-slate-400 mt-0.5">Perkembangan suara tervalidasi dari hari ke hari.</p>
            </div>
            <div class="inline-flex items-center p-0.5 rounded-lg bg-slate-100 text-[11px] font-semibold">
                <button type="button" id="btn-trend-7d" onclick="switchTrendChart('7d')" class="px-2.5 py-1 rounded-md bg-white text-[#162750] shadow-2xs cursor-pointer transition">
                    7 Hari
                </button>
                <button type="button" id="btn-trend-30d" onclick="switchTrendChart('30d')" class="px-2.5 py-1 rounded-md text-slate-500 hover:text-slate-800 cursor-pointer transition">
                    30 Hari
                </button>
            </div>
        </div>
        <div class="relative h-52 w-full">
            <canvas id="cmsTrendChart"></canvas>
        </div>
    </div>

    <!-- Category Summary Cards (when viewing Semua Kategori) -->
    @if($categorySummaries->isNotEmpty())
        <div class="space-y-3">
            <h3 class="text-sm font-bold text-slate-900">Ringkasan per Kategori</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($categorySummaries as $summary)
                    <a href="{{ route('cms.events.results.category', ['event' => $event->id, 'categorySlug' => $summary['slug']]) }}" class="bg-white border border-slate-200/80 hover:border-gold-300 rounded-2xl p-4 flex flex-col justify-between gap-3 transition-colors shadow-2xs">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-gold-700 block">Kategori</span>
                                <h4 class="text-sm font-extrabold text-slate-900 truncate">{{ $summary['name'] }}</h4>
                            </div>
                            <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 text-[11px] font-bold font-mono flex-shrink-0">
                                {{ number_format($summary['total_votes'], 0, ',', '.') }} suara
                            </span>
                        </div>
                        <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between gap-2 text-xs">
                            <span class="font-bold text-slate-800 truncate">#1 {{ $summary['leader_name'] }}</span>
                            <span class="text-gold-700 font-mono font-bold flex-shrink-0">{{ $summary['leader_percent'] }}%</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Standings + Top Supporters & Recent Votes -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        <!-- Ranked Candidate Standings (7 cols) -->
        <div class="lg:col-span-7 bg-white border border-slate-200/80 rounded-2xl overflow-hidden shadow-2xs">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-900">
                    {{ $selectedCategory ? 'Klasemen Kategori: ' . $selectedCategory->name : 'Klasemen Perolehan Kandidat' }}
                </h3>
                <span class="text-xs text-slate-400 font-medium">{{ $candidates->count() }} kandidat</span>
            </div>

            @if($candidates->isEmpty())
                <div class="p-10 text-center text-xs text-slate-400">
                    Belum ada kandidat pada {{ $selectedCategory ? 'kategori ini' : 'event ini' }}.
                </div>
            @else
                <div class="divide-y divide-slate-100">
                    @foreach($candidates as $index => $candidate)
                        @php
                            $votes = (int) ($candidate->votes_sum_quantity ?? 0);
                            $pct = $totalVotes > 0 ? round(($votes / $totalVotes) * 100, 1) : 0;
                            $rank = $index + 1;
                            $barColor = $chartPalette[$index % count($chartPalette)];
                        @endphp
                        <div class="px-6 py-4 space-y-2.5 hover:bg-slate-50/70 transition-colors">
                            <div class="flex items-center justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <span class="w-7 h-7 rounded-lg flex items-center justify-center text-xs font-extrabold font-mono flex-shrink-0 {{ $rank === 1 && $votes > 0 ? 'bg-gold-500 text-white' : 'bg-slate-100 text-slate-700' }}">
                                        {{ $rank }}
                                    </span>
                                    <div class="w-11 h-11 rounded-xl border border-slate-200/80 overflow-hidden flex-shrink-0 flex items-center justify-center bg-white">
                                        @if($candidate->photo)
                                            <img src="{{ asset($candidate->photo) }}" alt="{{ $candidate->name }}" loading="lazy" decoding="async" class="w-full h-full object-cover object-center">
                                        @elseif($event->banner_image)
                                            <img src="{{ asset($event->banner_image) }}" alt="{{ $candidate->name }}" loading="lazy" decoding="async" class="w-full h-full object-contain p-1">
                                        @else
                                            @php $theme = $candidate->card_theme; @endphp
                                            <div class="w-full h-full flex items-center justify-center text-center px-1" style="background: linear-gradient(135deg, {{ $theme['from'] }}, {{ $theme['to'] }});">
                                                <span class="text-[8px] font-extrabold text-white leading-tight line-clamp-2">{{ $candidate->name }}</span>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span class="text-[11px] font-mono font-bold text-slate-400">#{{ sprintf('%02d', $candidate->candidate_number) }}</span>
                                            <p class="text-sm font-bold text-slate-900 truncate">{{ $candidate->name }}</p>
                                            @if($candidate->category)
                                                <span class="px-2 py-0.5 rounded-md bg-gold-50 text-gold-800 border border-gold-200/70 text-[10px] font-bold">
                                                    {{ $candidate->category->name }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="text-right flex-shrink-0 font-mono">
                                    <p class="text-sm font-extrabold text-slate-900">{{ number_format($votes, 0, ',', '.') }}</p>
                                    <p class="text-[11px] font-bold text-gold-700">{{ $pct }}%</p>
                                </div>
                            </div>

                            <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                                <div class="h-full rounded-full transition-all duration-700" style="width: {{ $pct }}%; background-color: {{ $barColor }};"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Top Supporters & Recent Votes (5 cols) -->
        <div class="lg:col-span-5 space-y-5">
            <div class="bg-white border border-slate-200/80 rounded-2xl overflow-hidden shadow-2xs">
                <div class="px-5 py-3.5 border-b border-slate-100">
                    <h3 class="text-sm font-bold text-slate-900">Top Pendukung</h3>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse($topVoters as $idx => $voter)
                        <div class="px-5 py-3 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="w-6 h-6 rounded-md flex items-center justify-center text-[11px] font-bold flex-shrink-0 {{ $idx === 0 ? 'bg-gold-100 text-gold-800' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $idx + 1 }}
                                </span>
                                <div class="min-w-0">
                                    <p class="text-xs font-bold text-slate-900 truncate">{{ $voter->voter_display_name }}</p>
                                    <p class="text-[11px] text-slate-400 truncate">{{ $voter->candidate ? $voter->candidate->name : '-' }}</p>
                                </div>
                            </div>
                            <span class="px-2 py-0.5 rounded-md bg-gold-50 text-gold-800 text-xs font-mono font-bold flex-shrink-0">
                                +{{ number_format($voter->total_qty, 0, ',', '.') }}
                            </span>
                        </div>
                    @empty
                        <div class="p-8 text-center text-xs text-slate-400">Belum ada pendukung tercatat.</div>
                    @endforelse
                </div>
            </div>

            <div class="bg-white border border-slate-200/80 rounded-2xl overflow-hidden shadow-2xs">
                <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between">
                    <h3 class="text-sm font-bold text-slate-900">Suara Masuk Terkini</h3>
                    <span class="text-[11px] text-slate-400">20 terakhir</span>
                </div>
                <div class="divide-y divide-slate-100 max-h-[340px] overflow-y-auto">
                    @forelse($recentVotes as $vote)
                        @php
                            $vName = $vote->voter_name ?: 'Voter #' . substr($vote->voter_identifier, 0, 6);
                        @endphp
                        <div class="px-5 py-3 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-slate-900 truncate">{{ $vName }}</p>
                                <p class="text-[11px] text-slate-500 truncate">
                                    {{ $vote->candidate ? '#' . sprintf('%02d', $vote->candidate->candidate_number) . ' ' . $vote->candidate->name : '-' }}
                                </p>
                            </div>
                            <div class="text-right flex-shrink-0">
                                <span class="px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 font-mono font-bold text-[11px]">
                                    +{{ number_format($vote->quantity, 0, ',', '.') }}
                                </span>
                                <span class="text-[10px] text-slate-400 block mt-0.5">
                                    {{ ($vote->voted_at ?? $vote->created_at)->diffForHumans() }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="p-8 text-center text-xs text-slate-400">Belum ada suara masuk.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const palette = @json($chartPalette);
    const candLabels = @json($candidates->map(fn($c) => '#' . sprintf('%02d', $c->candidate_number) . ' ' . $c->name)->values());
    const candNums = @json($candidates->map(fn($c) => sprintf('%02d', $c->candidate_number))->values());
    const candPhotos = @json($candidates->map(fn($c) => $c->photo ? asset($c->photo) : ($event->banner_image ? asset($event->banner_image) : null))->values());
    const candData = @json($candidates->map(fn($c) => (int) ($c->votes_sum_quantity ?? 0))->values());
    const totalVotesCount = {{ (int) $totalVotes }};
    const trend7d = @json($chart7d);
    const trend30d = @json($chart30d);

    let barChart = null;
    let trendChart = null;
    const cmsAvatarCache = {};

    function getCmsAvatar(url) {
        if (!url) return null;
        if (!cmsAvatarCache[url]) {
            const img = new Image();
            img.onload = () => { if (barChart) barChart.draw(); };
            img.src = url;
            cmsAvatarCache[url] = img;
        }
        return cmsAvatarCache[url];
    }

    const cmsBarAvatarPlugin = {
        id: 'cmsBarAvatars',
        afterDatasetsDraw(chart) {
            const { ctx, chartArea } = chart;
            const meta = chart.getDatasetMeta(0);
            if (!meta || !meta.data) return;
            const isHorizontal = chart.options.indexAxis === 'y';
            const r = 14;

            meta.data.forEach((bar, i) => {
                const color = palette[i % palette.length];
                const cx = isHorizontal ? Math.min(chartArea.right - r - 2, bar.x + r + 8) : bar.x;
                const cy = isHorizontal ? bar.y : Math.max(chartArea.top + r + 2, bar.y - r - 8);
                const img = getCmsAvatar(candPhotos[i]);

                ctx.save();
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
                    ctx.fillText(candNums[i] || String(i + 1), cx, cy + 0.5);
                }

                ctx.beginPath();
                ctx.arc(cx, cy, r, 0, Math.PI * 2);
                ctx.lineWidth = 2;
                ctx.strokeStyle = color;
                ctx.stroke();
                ctx.restore();
            });
        }
    };

    function buildBarChart(axis = 'x') {
        const canvas = document.getElementById('cmsResultsBarChart');
        if (!canvas || typeof Chart === 'undefined') return;
        if (barChart) barChart.destroy();

        candPhotos.forEach((u) => getCmsAvatar(u));
        const bgColors = candLabels.map((_, i) => palette[i % palette.length]);

        barChart = new Chart(canvas.getContext('2d'), {
            type: 'bar',
            data: {
                labels: candLabels,
                datasets: [{
                    label: 'Suara Sah',
                    data: candData,
                    backgroundColor: bgColors,
                    borderRadius: 10,
                    maxBarThickness: 44,
                }]
            },
            plugins: [cmsBarAvatarPlugin],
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

    function setBarOrientation(axis) {
        buildBarChart(axis);
        const btnV = document.getElementById('btn-bar-vertical');
        const btnH = document.getElementById('btn-bar-horizontal');
        if (axis === 'y') {
            btnH.className = 'px-2.5 py-1 rounded-md bg-white text-[#162750] shadow-2xs cursor-pointer transition';
            btnV.className = 'px-2.5 py-1 rounded-md text-slate-500 hover:text-slate-800 cursor-pointer transition';
        } else {
            btnV.className = 'px-2.5 py-1 rounded-md bg-white text-[#162750] shadow-2xs cursor-pointer transition';
            btnH.className = 'px-2.5 py-1 rounded-md text-slate-500 hover:text-slate-800 cursor-pointer transition';
        }
    }

    function switchTrendChart(range) {
        if (!trendChart) return;
        const src = range === '30d' ? trend30d : trend7d;
        trendChart.data.labels = src.labels;
        trendChart.data.datasets[0].data = src.data;
        trendChart.update();

        const btn7 = document.getElementById('btn-trend-7d');
        const btn30 = document.getElementById('btn-trend-30d');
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

        // 1. Bar Chart
        if (candLabels.length > 0) {
            buildBarChart('x');
        }

        // 2. Doughnut Proportion Chart
        const doughnutCanvas = document.getElementById('cmsResultsDoughnutChart');
        if (doughnutCanvas) {
            const hasVotes = totalVotesCount > 0;
            new Chart(doughnutCanvas.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: hasVotes ? candLabels : ['Belum ada suara'],
                    datasets: [{
                        data: hasVotes ? candData : [1],
                        backgroundColor: hasVotes ? candLabels.map((_, i) => palette[i % palette.length]) : ['#e2e8f0'],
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
                                    const pct = totalVotesCount > 0 ? ((val / totalVotesCount) * 100).toFixed(1) : 0;
                                    return ` ${val.toLocaleString('id-ID')} suara (${pct}%)`;
                                }
                            }
                        }
                    }
                }
            });
        }

        // 3. Daily Trend Area Chart
        const trendCanvas = document.getElementById('cmsTrendChart');
        if (trendCanvas) {
            trendChart = new Chart(trendCanvas.getContext('2d'), {
                type: 'line',
                data: {
                    labels: trend7d.labels,
                    datasets: [{
                        label: 'Suara Sah',
                        data: trend7d.data,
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
                        x: {
                            grid: { display: false },
                            ticks: { color: '#94a3b8', font: { size: 11 }, maxTicksLimit: 10 }
                        },
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(15, 23, 42, 0.05)' },
                            ticks: { color: '#94a3b8', font: { size: 11 }, precision: 0 }
                        }
                    }
                }
            });
        }
    });
</script>
@endsection
