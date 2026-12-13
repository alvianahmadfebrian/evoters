@extends('layouts.app')

@section('title', (isset($preselectedCandidate) && $preselectedCandidate ? 'Vote ' . $preselectedCandidate->name . ' — ' : '') . $event->title . ' — e-Voters.id')
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags((string) ($event->description ?: 'Berikan suara dukungan Anda untuk kandidat favorit pada ' . $event->title . ' secara online, cepat, dan transparan di e-Voters.id.')), 158))
@section('og_image', $event->banner_image ? asset($event->banner_image) : asset('images/logo2.png'))

@push('structured_data')
<script type="application/ld+json">
    {!! json_encode(array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'Event',
        'name' => $event->title,
        'description' => \Illuminate\Support\Str::limit(strip_tags((string) ($event->description ?: 'Voting digital resmi ' . $event->title . ' di e-Voters.id')), 250),
        'startDate' => $event->start_time ? $event->start_time->toIso8601String() : null,
        'endDate' => $event->end_time ? $event->end_time->toIso8601String() : null,
        'eventAttendanceMode' => 'https://schema.org/OnlineEventAttendanceMode',
        'eventStatus' => 'https://schema.org/EventScheduled',
        'image' => [$event->banner_image ? asset($event->banner_image) : asset('images/logo2.png')],
        'url' => route('event.show', $event->slug),
        'organizer' => [
            '@type' => 'Organization',
            'name' => 'e-Voters.id',
            'url' => 'https://e-voters.id',
        ],
    ]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush

@section('content')
<div class="space-y-10 pb-14">

    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs text-slate-500 font-medium">
        <a href="{{ route('home') }}" class="hover:text-gold-700 transition-colors">Beranda</a>
        <i class="fa-solid fa-chevron-right text-[9px] text-slate-300"></i>
        <a href="{{ route('events.list') }}" class="hover:text-gold-700 transition-colors">Event Voting</a>
        <i class="fa-solid fa-chevron-right text-[9px] text-slate-300"></i>
        <span class="text-slate-900 font-bold truncate max-w-xs sm:max-w-md">{{ $event->title }}</span>
    </nav>

    <!-- Event Hero Showcase Card -->
    <section class="bg-white border border-slate-200/90 rounded-3xl overflow-hidden shadow-sm">
        <div class="grid grid-cols-1 lg:grid-cols-12">
            <!-- Left Banner -->
            <div class="lg:col-span-5 min-h-[240px] lg:min-h-[300px] relative bg-slate-50/90 border-b lg:border-b-0 lg:border-r border-slate-100 flex items-center justify-center p-5 sm:p-7 overflow-hidden">
                @if($event->banner_image)
                    <img src="{{ asset($event->banner_image) }}" alt="{{ $event->title }}" decoding="async" class="w-full h-full max-h-[320px] object-contain">
                @else
                    <div class="w-full h-full rounded-2xl bg-gradient-to-br from-[#162750] to-[#0f1b38] flex items-center justify-center relative min-h-[220px]">
                        <i class="fa-solid fa-check-to-slot text-5xl text-gold-400/50"></i>
                    </div>
                @endif

                <div class="absolute top-4 left-4">
                    @if($event->isOpen())
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-white/95 text-emerald-700 shadow-sm">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            Voting Dibuka
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-slate-900/90 text-slate-200 shadow-sm">
                            <i class="fa-solid fa-lock text-[10px]"></i>
                            Voting Ditutup
                        </span>
                    @endif
                </div>
            </div>

            <!-- Right Event Info -->
            <div class="lg:col-span-7 p-6 sm:p-8 lg:p-9 flex flex-col justify-between gap-6">
                <div class="space-y-3.5">
                    <div class="flex flex-wrap items-center gap-2">
                        @if($event->price > 0)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-bold bg-gold-50 text-gold-800 border border-gold-200/80">
                                <i class="fa-solid fa-coins text-gold-600 text-[11px]"></i>
                                <span>Rp {{ number_format($event->price, 0, ',', '.') }} / suara</span>
                            </span>
                        @elseif($event->voting_type === 'public_email')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/80">
                                <i class="fa-solid fa-envelope-circle-check text-[11px]"></i>
                                <span>Verifikasi OTP Email</span>
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-bold bg-sapphire-50 text-sapphire-700 border border-sapphire-200/80">
                                <i class="fa-solid fa-ticket text-[11px]"></i>
                                <span>Verifikasi Token Khusus</span>
                            </span>
                        @endif

                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-semibold bg-slate-100 text-slate-700">
                            <i class="fa-solid fa-users text-[10px] text-slate-500"></i>
                            <span>{{ $event->candidates->count() }} Kandidat</span>
                        </span>

                        @if($event->categories->isNotEmpty())
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-semibold bg-slate-100 text-slate-700">
                                <i class="fa-solid fa-layer-group text-[10px] text-slate-500"></i>
                                <span>{{ $event->categories->count() }} Kategori</span>
                            </span>
                        @endif
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-950 tracking-tight leading-snug">
                        {{ $event->title }}
                    </h1>

                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        {{ $event->description ?: 'Pilih tim atau peserta favorit Anda di bawah ini dan salurkan dukungan suara Anda.' }}
                    </p>

                    @if($event->start_time || $event->end_time)
                        <div
                            data-event-countdown
                            data-start="{{ $event->start_time ? $event->start_time->toIso8601String() : '' }}"
                            data-end="{{ $event->end_time ? $event->end_time->toIso8601String() : '' }}"
                            class="flex items-center justify-between gap-2 px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200/80 text-xs max-w-md"
                        >
                            <span class="inline-flex items-center gap-1.5 font-bold text-slate-700">
                                <span data-cd-dot class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                <span data-cd-label>Memuat timer...</span>
                            </span>
                            <span data-cd-time class="font-mono font-extrabold text-slate-950">--j --m --d</span>
                        </div>
                    @endif
                </div>

                <!-- Schedule & Results Link -->
                <div class="pt-5 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-3 text-xs text-slate-600">
                        <div class="w-9 h-9 rounded-xl bg-slate-50 border border-slate-200/80 text-gold-600 flex items-center justify-center flex-shrink-0">
                            <i class="fa-regular fa-calendar-check"></i>
                        </div>
                        <div>
                            <span class="text-[11px] text-slate-400 font-semibold block">Jadwal Pelaksanaan</span>
                            <span class="font-bold text-slate-900">
                                {{ $event->start_time ? $event->start_time->format('d M Y') : 'Dibuka Sekarang' }}
                                &mdash;
                                {{ $event->end_time ? $event->end_time->format('d M Y, H:i') . ' WIB' : 'Selesai' }}
                            </span>
                        </div>
                    </div>

                    <a href="{{ route('event.results', $event->slug) }}" class="px-4 py-2.5 rounded-xl bg-[#162750] hover:bg-[#1e3468] text-white text-xs font-bold inline-flex items-center justify-center gap-2 self-start sm:self-auto transition-colors">
                        <i class="fa-solid fa-chart-simple text-gold-300"></i>
                        <span>Lihat Hasil Real-Time</span>
                        <i class="fa-solid fa-arrow-right text-[10px] opacity-75"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Official Winners Banner (auto-shown once event ends) -->
    @if($event->hasEnded() && isset($endedCategoryWinners) && $endedCategoryWinners->isNotEmpty())
        <section class="rounded-3xl bg-gradient-to-br from-[#0f1c3b] via-[#162750] to-[#1d346b] text-white p-6 sm:p-8 shadow-xl border border-gold-400/30 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-white/10">
                <div class="space-y-1">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-gold-400/20 border border-gold-300/40 text-gold-200 text-[10px] font-extrabold uppercase tracking-widest">
                        <i class="fa-solid fa-trophy text-gold-300"></i>
                        <span>Pemungutan Suara Telah Selesai</span>
                    </span>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-white tracking-tight">
                        Juara Terfavorit &amp; Podium 1, 2, 3 per Kategori
                    </h2>
                </div>
                <a href="{{ route('event.results', $event->slug) }}" class="px-4 py-2.5 rounded-xl bg-gold-500 hover:bg-gold-400 text-slate-950 text-xs font-extrabold inline-flex items-center justify-center gap-2 self-start sm:self-auto transition-colors">
                    <i class="fa-solid fa-chart-simple"></i>
                    <span>Lihat Hasil Lengkap &amp; Grafik</span>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($endedCategoryWinners as $catWin)
                    @php
                        $top3 = $catWin['top3'] ?? [];
                        $fav = $top3[0] ?? null;
                        $runners = array_slice($top3, 1, 2);
                    @endphp
                    <div class="bg-white text-slate-900 rounded-2xl p-5 shadow-md space-y-3.5">
                        <div class="flex items-center justify-between gap-2 pb-2.5 border-b border-slate-100">
                            <h3 class="text-sm font-extrabold text-slate-950 truncate">{{ $catWin['name'] }}</h3>
                            <span class="text-[11px] font-mono font-bold text-slate-500 flex-shrink-0">{{ number_format($catWin['total_votes'], 0, ',', '.') }} suara</span>
                        </div>

                        @if($fav && $fav['votes'] > 0)
                            <div class="rounded-xl bg-gradient-to-br from-amber-50 to-gold-50 border border-gold-300/80 p-3.5 space-y-1.5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-gold-500 text-slate-950 text-[10px] font-extrabold uppercase">
                                        <i class="fa-solid fa-crown text-[9px]"></i>
                                        <span>Juara Terfavorit &bull; #1</span>
                                    </span>
                                    <span class="font-mono text-xs font-extrabold text-gold-800">{{ $fav['percent'] }}%</span>
                                </div>
                                <p class="text-sm font-extrabold text-slate-950 leading-snug">
                                    <span class="font-mono text-gold-800">#{{ $fav['candidate_number'] }}</span> {{ $fav['name'] }}
                                </p>
                                <p class="text-xs font-mono font-bold text-emerald-700">
                                    {{ number_format($fav['votes'], 0, ',', '.') }} suara sah
                                </p>
                            </div>
                        @else
                            <p class="text-xs text-slate-400 italic">Belum ada suara masuk.</p>
                        @endif

                        @if(!empty($runners))
                            <div class="space-y-1.5">
                                @foreach($runners as $r)
                                    <div class="flex items-center justify-between gap-2 px-3 py-2 rounded-xl bg-slate-50 border border-slate-200/70 text-xs">
                                        <div class="flex items-center gap-2 min-w-0">
                                            <span class="px-2 py-0.5 rounded-md {{ $r['rank'] === 2 ? 'bg-slate-200 text-slate-700' : 'bg-orange-100 text-orange-800' }} text-[10px] font-extrabold flex-shrink-0">
                                                Juara {{ $r['rank'] }}
                                            </span>
                                            <span class="font-bold text-slate-900 truncate">#{{ $r['candidate_number'] }} {{ $r['name'] }}</span>
                                        </div>
                                        <span class="font-mono font-bold text-slate-700 flex-shrink-0">{{ number_format($r['votes'], 0, ',', '.') }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <!-- Ballot Candidates Section -->
    <section class="space-y-8">
        <div class="text-center max-w-xl mx-auto space-y-2">
            <span class="inline-block px-3 py-1 rounded-full bg-gold-50 border border-gold-200/80 text-[11px] font-bold uppercase tracking-widest text-gold-800">
                Surat Suara Digital
            </span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-950 tracking-tight">Pilih Tim Favorit Anda</h2>
            <p class="text-xs sm:text-sm text-slate-500">Pilih kategori atau cari nama tim, lalu klik tombol pilih untuk menyalurkan dukungan suara Anda.</p>
        </div>

        @if($event->categories->isNotEmpty() || $event->candidates->count() > 3)
            <div class="flex flex-col items-center gap-3.5">
                @if($event->categories->isNotEmpty())
                    <div id="event-category-tabs" class="inline-flex flex-wrap items-center justify-center gap-1.5 p-1.5 rounded-2xl bg-slate-100/90 border border-slate-200/70">
                        <button
                            type="button"
                            data-cat-tab="all"
                            onclick="filterEventCategory('all', '')"
                            class="cat-tab-btn px-4 py-2 rounded-xl text-xs font-bold transition-all cursor-pointer bg-white text-slate-950 shadow-xs"
                        >
                            Semua Kategori ({{ $event->candidates->count() }})
                        </button>
                        @foreach($event->categories as $category)
                            @php $catCount = $event->candidates->where('category_id', $category->id)->count(); @endphp
                            <button
                                type="button"
                                data-cat-tab="{{ $category->slug }}"
                                onclick="filterEventCategory('{{ $category->slug }}', '{{ route('event.results.category', ['slug' => $event->slug, 'categorySlug' => $category->slug]) }}')"
                                class="cat-tab-btn px-4 py-2 rounded-xl text-xs font-bold transition-all cursor-pointer text-slate-600 hover:text-slate-900"
                            >
                                {{ $category->name }} ({{ $catCount }})
                            </button>
                        @endforeach
                    </div>

                    <a
                        id="category-results-shortcut"
                        href="{{ route('event.results', $event->slug) }}"
                        class="hidden text-xs font-bold text-gold-700 hover:text-gold-800 inline-flex items-center gap-1.5 transition-colors"
                    >
                        <i class="fa-solid fa-chart-simple text-[11px]"></i>
                        <span id="category-results-shortcut-label">Lihat Hasil Kategori Ini</span>
                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </a>
                @endif

                @if($event->candidates->count() > 3)
                    <div class="relative w-full max-w-sm">
                        <i class="fa-solid fa-magnifying-glass text-slate-400 text-xs absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        <input
                            type="text"
                            id="candidate-search-input"
                            oninput="filterCandidateSearch(this.value)"
                            placeholder="Cari nama atau nomor urut kandidat..."
                            class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-white border border-slate-200 text-xs sm:text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-gold-500 focus:ring-2 focus:ring-gold-500/15 transition"
                        >
                    </div>
                @endif
            </div>
        @endif

        @if($event->candidates->isEmpty())
            <div class="bg-white border border-slate-200/90 rounded-3xl p-14 text-center max-w-md mx-auto space-y-3 shadow-xs">
                <div class="w-14 h-14 rounded-2xl bg-slate-50 border border-slate-200 text-slate-400 flex items-center justify-center mx-auto text-2xl">
                    <i class="fa-solid fa-users-slash"></i>
                </div>
                <h3 class="text-base font-extrabold text-slate-900">Belum Ada Kandidat</h3>
                <p class="text-xs text-slate-500">Panitia penyelenggara belum menambahkan daftar kandidat pada event ini.</p>
            </div>
        @else
            @php
                $candCount = $event->candidates->count();
                $gridClasses = $candCount === 1
                    ? 'max-w-sm mx-auto grid-cols-1'
                    : ($candCount === 2
                        ? 'max-w-3xl mx-auto grid-cols-1 sm:grid-cols-2'
                        : ($candCount === 3
                            ? 'max-w-5xl mx-auto grid-cols-1 sm:grid-cols-2 lg:grid-cols-3'
                            : 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4'));
            @endphp

            <div id="event-candidates-grid" class="grid {{ $gridClasses }} gap-5">
                @foreach($event->candidates as $idx => $candidate)
                    <article
                        data-candidate-category="{{ $candidate->category ? $candidate->category->slug : 'uncategorized' }}"
                        data-candidate-search="{{ strtolower($candidate->name . ' ' . sprintf('%02d', $candidate->candidate_number) . ' ' . $candidate->candidate_number) }}"
                        class="candidate-ballot-card bg-white border border-slate-200/90 hover:border-gold-300 rounded-3xl overflow-hidden flex flex-col justify-between shadow-sm hover:shadow-lg hover:-translate-y-0.5 transition-transform duration-200 group"
                    >
                        <!-- Candidate Photo / Auto Typographic Cover -->
                        <div class="relative aspect-square w-full bg-slate-100 overflow-hidden flex-shrink-0">
                            @if($candidate->photo)
                                <img
                                    src="{{ asset($candidate->photo) }}"
                                    alt="{{ $candidate->name }}"
                                    loading="lazy"
                                    decoding="async"
                                    class="w-full h-full object-cover object-center transition-transform duration-700 ease-out group-hover:scale-105"
                                >
                                <div class="absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-slate-950/60 via-slate-950/15 to-transparent pointer-events-none"></div>
                            @else
                                @php $theme = $candidate->card_theme; @endphp
                                <div
                                    class="w-full h-full relative flex flex-col items-center justify-center text-center px-4 pt-12 pb-5 overflow-hidden transition-transform duration-500 group-hover:scale-[1.02]"
                                    style="background: linear-gradient(135deg, {{ $theme['from'] }} 0%, {{ $theme['to'] }} 100%);"
                                >
                                    <!-- Subtle geometric rings & texture -->
                                    <div class="absolute -top-12 -right-12 w-40 h-40 rounded-full border border-white/15 pointer-events-none"></div>
                                    <div class="absolute -bottom-14 -left-10 w-44 h-44 rounded-full bg-white/[0.06] pointer-events-none"></div>
                                    <div class="absolute inset-0 opacity-15 pointer-events-none" style="background-image: radial-gradient(rgba(255,255,255,0.65) 1px, transparent 1px); background-size: 16px 16px;"></div>

                                    @if($event->banner_image)
                                        <!-- Event Logo -->
                                        <div class="relative z-10 w-full flex items-center justify-center mb-3.5 px-2">
                                            <div class="bg-white/95 rounded-2xl px-3.5 py-2 shadow-md border border-white/60 max-w-[88%]">
                                                <img
                                                    src="{{ asset($event->banner_image) }}"
                                                    alt="{{ $event->title }}"
                                                    loading="lazy"
                                                    decoding="async"
                                                    class="max-h-24 sm:max-h-28 w-auto mx-auto object-contain"
                                                >
                                            </div>
                                        </div>

                                        <!-- Team / School Name Pill -->
                                        <div class="relative z-10 w-full max-w-[92%] px-3 py-2 rounded-xl bg-slate-950/35 border border-white/25 shadow-xs">
                                            <p class="text-white font-extrabold text-sm sm:text-[15px] leading-snug tracking-tight line-clamp-2">
                                                {{ $candidate->name }}
                                            </p>
                                        </div>
                                    @else
                                        <!-- Accent Bar -->
                                        <span class="w-10 h-1 rounded-full mb-3 relative z-10" style="background-color: {{ $theme['accent'] }};"></span>

                                        <!-- Bold School / Team Name -->
                                        <p class="relative z-10 text-white font-extrabold text-lg sm:text-xl leading-tight tracking-tight drop-shadow-xs line-clamp-3">
                                            {{ $candidate->name }}
                                        </p>
                                    @endif
                                </div>
                            @endif

                            <!-- Ballot Number Emblem -->
                            <div class="absolute top-4 left-4">
                                <div class="px-3 py-1.5 rounded-xl bg-[#162750]/95 text-white border border-white/15 shadow-md flex items-center gap-1.5">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-gold-300">No.</span>
                                    <span class="text-sm font-extrabold font-mono leading-none">{{ sprintf('%02d', $candidate->candidate_number) }}</span>
                                </div>
                            </div>

                            @if($candidate->category)
                                <div class="absolute top-4 right-4">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-xl bg-white/95 text-gold-800 text-[10px] font-extrabold shadow-sm max-w-[160px] truncate">
                                        <i class="fa-solid fa-tag text-[9px] text-gold-600"></i>
                                        <span class="truncate">{{ $candidate->category->name }}</span>
                                    </span>
                                </div>
                            @endif
                        </div>

                        <!-- Candidate Details -->
                        <div class="p-4 flex-grow flex flex-col justify-between gap-3">
                            <div class="space-y-1">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-gold-700 block">
                                    Nomor Urut {{ sprintf('%02d', $candidate->candidate_number) }}
                                </span>

                                <h3 class="text-sm sm:text-base font-extrabold text-slate-950 leading-snug group-hover:text-[#162750] transition-colors">
                                    {{ $candidate->name }}
                                </h3>
                            </div>

                            <div class="pt-3 border-t border-slate-100">
                                @if($event->isOpen())
                                    <button
                                        type="button"
                                        onclick="openVotingModal({{ $candidate->id }}, '{{ addslashes($candidate->name) }}', '{{ sprintf('%02d', $candidate->candidate_number) }}', '{{ $candidate->photo ? asset($candidate->photo) : '' }}', '{{ addslashes($candidate->category->name ?? '') }}')"
                                        class="btn-gold w-full py-2.5 px-3.5 rounded-xl text-xs font-bold flex items-center justify-center gap-1.5 cursor-pointer"
                                    >
                                        <i class="fa-solid fa-check-to-slot"></i>
                                        <span>Pilih No. {{ sprintf('%02d', $candidate->candidate_number) }}</span>
                                    </button>
                                @else
                                    <button
                                        type="button"
                                        disabled
                                        class="w-full py-2.5 px-3.5 rounded-xl bg-slate-100 border border-slate-200 text-slate-400 text-xs font-bold cursor-not-allowed"
                                    >
                                        Pemungutan Suara Ditutup
                                    </button>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    <!-- AdSense Slot: Event Ballot Page (below candidates so voting stays distraction-free) -->
    <x-ad-slot slot="ballot" />

</div>
@endsection

@push('modals')
<!-- ==================== SMOOTH VOTING CONFIRMATION MODAL ==================== -->
<div
    id="voting-modal"
    class="modal-backdrop fixed inset-0 z-[100] overflow-y-auto bg-slate-950/65"
>
    <div class="min-h-full flex items-center justify-center p-4" onclick="if(event.target === this) closeVotingModal()">
        <div class="modal-panel w-full max-w-[440px] bg-white rounded-[26px] overflow-hidden shadow-2xl border border-slate-200/80 relative">

            <!-- Navy Championship Header Banner -->
            <div class="bg-gradient-to-br from-[#0f1b38] via-[#162750] to-[#1e3468] px-6 pt-5 pb-5 text-white relative">
                <button
                    type="button"
                    onclick="closeVotingModal()"
                    aria-label="Tutup dialog"
                    class="absolute top-4 right-4 w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white/80 hover:text-white flex items-center justify-center transition-colors cursor-pointer"
                >
                    <i class="fa-solid fa-xmark text-xs"></i>
                </button>

                <span class="inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-widest text-gold-300/95">
                    <i class="fa-solid fa-shield-halved text-[10px]"></i>
                    <span>Konfirmasi Dukungan Suara</span>
                </span>

                <!-- Selected Team Row -->
                <div class="flex items-center gap-3.5 mt-3.5 pr-6">
                    <div class="w-16 h-14 rounded-2xl overflow-hidden border-2 border-gold-400/70 bg-white/95 flex-shrink-0 flex items-center justify-center shadow-md">
                        <img id="modal-candidate-img" src="" alt="Foto Tim" class="w-full h-full object-cover hidden">
                        @if($event->banner_image)
                            <div id="modal-candidate-placeholder" class="w-full h-full flex items-center justify-center p-1.5 bg-white">
                                <img src="{{ asset($event->banner_image) }}" alt="{{ $event->title }}" class="w-full h-full object-contain">
                                <span id="modal-candidate-initials" class="hidden"></span>
                            </div>
                        @else
                            <div id="modal-candidate-placeholder" class="w-full h-full flex items-center justify-center text-center px-1.5 bg-gradient-to-br from-[#162750] to-[#1e3a8a] text-white font-extrabold text-[9px] leading-tight">
                                <span id="modal-candidate-initials" class="line-clamp-3">Tim</span>
                            </div>
                        @endif
                    </div>
                    <div class="min-w-0 flex-grow">
                        <div class="flex items-center gap-1.5 mb-1 flex-wrap">
                            <span class="px-2 py-0.5 rounded-md bg-gold-500 text-slate-950 text-[10px] font-extrabold font-mono leading-none">
                                NO. <span id="modal-candidate-num">01</span>
                            </span>
                            <span id="modal-candidate-category" class="hidden px-2 py-0.5 rounded-md bg-white/15 text-white text-[10px] font-bold leading-none"></span>
                        </div>
                        <h4 id="modal-candidate-name" class="text-base sm:text-lg font-extrabold text-white leading-tight truncate">Nama Tim</h4>
                        <p class="text-[11px] text-slate-300/85 truncate mt-0.5">{{ $event->title }}</p>
                    </div>
                </div>
            </div>

            <!-- Voting Form Body -->
            <form action="{{ route('event.vote', $event->slug) }}" method="POST" id="main-vote-form" class="p-5 sm:p-6 space-y-4">
                @csrf
                <input type="hidden" name="candidate_id" id="hidden-candidate-id" value="">
                <input type="hidden" name="voting_type" value="{{ $event->voting_type }}">

                @if($event->price > 0)
                    <!-- Voter Name (Optional) -->
                    <div class="space-y-1.5">
                        <label for="voter-name" class="block text-xs font-bold text-slate-700">
                            Nama Pendukung <span class="font-normal text-slate-400">(Opsional)</span>
                        </label>
                        <div class="relative">
                            <i class="fa-regular fa-user absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none"></i>
                            <input
                                type="text"
                                name="name"
                                id="voter-name"
                                value="{{ auth()->check() ? auth()->user()->name : old('name') }}"
                                placeholder="Opsional — boleh dikosongkan"
                                class="input-modern w-full pl-9 pr-3.5 py-2.5 rounded-xl text-sm font-semibold text-slate-900"
                            >
                        </div>
                    </div>

                    <!-- Unified Quantity Row -->
                    <div class="flex items-center justify-between gap-3 p-3 rounded-2xl bg-slate-50 border border-slate-200/80">
                        <div>
                            <span class="block text-xs font-bold text-slate-800">Jumlah Suara</span>
                            <span class="text-[11px] font-semibold text-slate-500">Rp {{ number_format($event->price, 0, ',', '.') }} / suara</span>
                        </div>

                        <div class="flex items-center gap-1.5 bg-white p-1 rounded-xl border border-slate-200 shadow-2xs">
                            <button
                                type="button"
                                onclick="decrementVotes()"
                                aria-label="Kurangi suara"
                                class="w-8 h-8 rounded-lg bg-slate-50 hover:bg-slate-100 active:scale-95 text-slate-700 flex items-center justify-center transition cursor-pointer"
                            >
                                <i class="fa-solid fa-minus text-xs"></i>
                            </button>
                            <input
                                type="number"
                                name="quantity"
                                id="vote-quantity"
                                required
                                min="1"
                                max="10000"
                                value="1"
                                onchange="updateTotalPayment()"
                                oninput="updateTotalPayment()"
                                class="w-12 text-center font-extrabold text-sm text-slate-950 bg-transparent focus:outline-none font-mono"
                            >
                            <button
                                type="button"
                                onclick="incrementVotes()"
                                aria-label="Tambah suara"
                                class="w-8 h-8 rounded-lg bg-[#162750] hover:bg-[#1e3468] active:scale-95 text-white flex items-center justify-center transition cursor-pointer"
                            >
                                <i class="fa-solid fa-plus text-xs"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Quick Multipliers -->
                    @php $multipliers = [1, 2, 5, 10, 20, 50]; @endphp
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-700">Pilih Cepat Paket Suara</span>
                            <span class="text-[11px] text-slate-400 font-medium">Klik untuk pilih</span>
                        </div>
                        <div class="grid grid-cols-3 gap-2">
                            @foreach($multipliers as $mult)
                                <button
                                    type="button"
                                    onclick="setVotes({{ $mult }})"
                                    data-qty="{{ $mult }}"
                                    class="quick-vote-btn py-2.5 px-2 rounded-xl border border-slate-200 bg-white hover:border-[#162750]/40 text-center transition-all cursor-pointer flex flex-col items-center justify-center gap-0.5"
                                >
                                    <span class="quick-qty-title text-xs font-extrabold text-slate-900 leading-tight">{{ $mult }} Suara</span>
                                    <span class="quick-qty-tag text-[11px] font-semibold text-slate-500 font-mono">
                                        Rp {{ number_format($event->price * $mult, 0, ',', '.') }}
                                    </span>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <!-- Clean Invoice Total Strip -->
                    <div class="px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200/90 flex items-center justify-between">
                        <div>
                            <span class="text-[11px] font-semibold text-slate-500 block">Total Pembayaran QRIS</span>
                            <span id="summary-qty-text" class="text-xs font-bold text-[#162750]">1 Suara &times; Rp {{ number_format($event->price, 0, ',', '.') }}</span>
                        </div>
                        <span id="total-payment-display" class="text-xl font-extrabold text-slate-950 font-mono tracking-tight">
                            Rp {{ number_format($event->price, 0, ',', '.') }}
                        </span>
                    </div>

                @elseif($event->voting_type === 'public_email')
                    <!-- Email + OTP -->
                    <div class="space-y-1">
                        <label for="voter-email" class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-600">Alamat Email Aktif</label>
                        <div class="flex gap-2">
                            <div class="relative flex-grow">
                                <i class="fa-regular fa-envelope absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none"></i>
                                <input
                                    type="email"
                                    name="email"
                                    id="voter-email"
                                    required
                                    value="{{ auth()->check() ? auth()->user()->email : old('email') }}"
                                    placeholder="nama@email.com"
                                    class="input-modern w-full pl-9 pr-3 py-2.5 rounded-xl text-sm font-medium"
                                >
                            </div>
                            <button
                                type="button"
                                id="otp-btn"
                                onclick="requestOTP()"
                                class="btn-navy px-4 rounded-xl text-xs font-bold whitespace-nowrap cursor-pointer"
                            >
                                Kirim OTP
                            </button>
                        </div>
                    </div>

                    <!-- Dev Mode OTP Helper -->
                    <div id="debug-otp-toast" class="hidden p-2.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs">
                        <span class="font-bold">Mode Lokal OTP:</span>
                        <code id="debug-otp-code" class="font-mono font-extrabold text-sm ml-1 px-2 py-0.5 rounded bg-white border border-amber-300"></code>
                    </div>

                    <div class="space-y-1">
                        <label for="voter-otp" class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-600">6 Digit Kode OTP</label>
                        <input
                            type="text"
                            name="otp"
                            id="voter-otp"
                            required
                            maxlength="6"
                            placeholder="••••••"
                            class="input-modern w-full py-2.5 px-4 rounded-xl text-center font-mono font-extrabold tracking-[0.4em] text-base"
                        >
                    </div>

                @else
                    <!-- Private Token Input -->
                    <div class="space-y-1">
                        <label for="voter-token" class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-600">Kode Token Pemilih</label>
                        <div class="relative">
                            <i class="fa-solid fa-ticket absolute left-3.5 top-1/2 -translate-y-1/2 text-gold-600 text-xs pointer-events-none"></i>
                            <input
                                type="text"
                                name="token"
                                id="voter-token"
                                required
                                placeholder="VT-XXXXXX"
                                class="input-modern w-full pl-9 pr-4 py-2.5 rounded-xl text-center font-mono font-extrabold uppercase tracking-widest text-sm"
                            >
                        </div>
                        <p class="text-[11px] text-slate-400">Masukkan kode token sekali pakai yang diberikan oleh panitia pemilihan.</p>
                    </div>
                @endif

                <div id="modal-error" class="hidden p-2.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold text-center"></div>

                <!-- Submit CTA -->
                <button
                    type="submit"
                    id="vote-submit-btn"
                    class="btn-gold w-full py-3.5 px-6 rounded-xl text-sm font-bold flex items-center justify-center gap-2 cursor-pointer"
                >
                    @if($event->price > 0)
                        <i class="fa-solid fa-qrcode"></i>
                        <span>Lanjutkan Bayar QRIS</span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    @else
                        <i class="fa-solid fa-check-to-slot"></i>
                        <span>Kirim Suara Sekarang</span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    @endif
                </button>

                <div class="text-center pt-0.5">
                    <span class="inline-flex items-center gap-1.5 text-[11px] font-medium text-slate-400">
                        <i class="fa-solid fa-lock text-emerald-600 text-[10px]"></i>
                        <span>QRIS Resmi &bull; Terverifikasi otomatis oleh eVoters.id</span>
                    </span>
                </div>
            </form>
        </div>
    </div>
</div>
@endpush

@section('scripts')
<script>
    let activeCategorySlug = 'all';
    let activeSearchQuery = '';

    function applyCandidateFilters() {
        const cards = document.querySelectorAll('.candidate-ballot-card');
        cards.forEach((card) => {
            const cat = card.getAttribute('data-candidate-category');
            const searchStr = card.getAttribute('data-candidate-search') || '';
            const matchCat = activeCategorySlug === 'all' || cat === activeCategorySlug;
            const matchSearch = !activeSearchQuery || searchStr.includes(activeSearchQuery);
            if (matchCat && matchSearch) {
                card.classList.remove('hidden');
            } else {
                card.classList.add('hidden');
            }
        });
    }

    function filterCandidateSearch(q) {
        activeSearchQuery = (q || '').trim().toLowerCase();
        applyCandidateFilters();
    }

    function filterEventCategory(slug, resultsUrl) {
        activeCategorySlug = slug;
        applyCandidateFilters();

        const tabs = document.querySelectorAll('.cat-tab-btn');
        tabs.forEach((btn) => {
            const isActive = btn.getAttribute('data-cat-tab') === slug;
            btn.className = isActive
                ? 'cat-tab-btn px-4 py-2 rounded-xl text-xs font-bold transition-all cursor-pointer bg-white text-slate-950 shadow-xs'
                : 'cat-tab-btn px-4 py-2 rounded-xl text-xs font-bold transition-all cursor-pointer text-slate-600 hover:text-slate-900';
        });

        const shortcut = document.getElementById('category-results-shortcut');
        if (shortcut) {
            if (slug !== 'all' && resultsUrl) {
                shortcut.href = resultsUrl;
                shortcut.classList.remove('hidden');
            } else {
                shortcut.classList.add('hidden');
            }
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        const initialCat = new URLSearchParams(window.location.search).get('category');
        if (initialCat) {
            const matchingBtn = document.querySelector(`.cat-tab-btn[data-cat-tab="${CSS.escape(initialCat)}"]`);
            if (matchingBtn) matchingBtn.click();
        }

        @if(isset($preselectedCandidate) && $preselectedCandidate)
            @if($preselectedCandidate->category)
                const preCatBtn = document.querySelector(`.cat-tab-btn[data-cat-tab="{{ $preselectedCandidate->category->slug }}"]`);
                if (preCatBtn) preCatBtn.click();
            @endif

            @if($event->isOpen())
                openVotingModal(
                    {{ $preselectedCandidate->id }},
                    @json($preselectedCandidate->name),
                    @json(sprintf('%02d', $preselectedCandidate->candidate_number)),
                    @json($preselectedCandidate->photo ? asset($preselectedCandidate->photo) : ''),
                    @json($preselectedCandidate->category->name ?? '')
                );
            @endif
        @endif
    });

    function openVotingModal(candidateId, candidateName, candidateNum, candidatePhoto, candidateCategory = '') {
        document.getElementById('hidden-candidate-id').value = candidateId;
        document.getElementById('modal-candidate-name').innerText = candidateName;
        document.getElementById('modal-candidate-num').innerText = candidateNum;

        const catBadge = document.getElementById('modal-candidate-category');
        if (catBadge) {
            if (candidateCategory && candidateCategory.trim() !== '') {
                catBadge.innerText = candidateCategory;
                catBadge.classList.remove('hidden');
            } else {
                catBadge.innerText = '';
                catBadge.classList.add('hidden');
            }
        }

        const imgEl = document.getElementById('modal-candidate-img');
        const placeholderEl = document.getElementById('modal-candidate-placeholder');
        const initialsEl = document.getElementById('modal-candidate-initials');
        if (initialsEl) {
            initialsEl.textContent = (candidateName || '').trim() || candidateNum;
        }
        if (candidatePhoto && candidatePhoto.trim() !== '') {
            imgEl.src = candidatePhoto;
            imgEl.classList.remove('hidden');
            if (placeholderEl) placeholderEl.classList.add('hidden');
        } else {
            imgEl.src = '';
            imgEl.classList.add('hidden');
            if (placeholderEl) placeholderEl.classList.remove('hidden');
        }

        const modal = document.getElementById('voting-modal');
        modal.classList.add('is-open');
        document.body.style.overflow = 'hidden';

        updateTotalPayment();
    }

    function closeVotingModal() {
        const modal = document.getElementById('voting-modal');
        modal.classList.remove('is-open');
        document.body.style.overflow = '';

        const errorDiv = document.getElementById('modal-error');
        if (errorDiv) errorDiv.classList.add('hidden');

        const otpInput = document.getElementById('voter-otp');
        if (otpInput) otpInput.value = '';

        const tokenInput = document.getElementById('voter-token');
        if (tokenInput) tokenInput.value = '';

        const qtyInput = document.getElementById('vote-quantity');
        if (qtyInput) {
            qtyInput.value = '1';
            updateTotalPayment();
        }

        const debugToast = document.getElementById('debug-otp-toast');
        if (debugToast) debugToast.classList.add('hidden');
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeVotingModal();
        }
    });

    function incrementVotes() {
        const input = document.getElementById('vote-quantity');
        if (input) {
            input.value = parseInt(input.value || 0) + 1;
            updateTotalPayment();
        }
    }

    function decrementVotes() {
        const input = document.getElementById('vote-quantity');
        if (input) {
            const val = parseInt(input.value || 0);
            if (val > 1) {
                input.value = val - 1;
                updateTotalPayment();
            }
        }
    }

    function updateQuickVotePills(qty) {
        const pills = document.querySelectorAll('.quick-vote-btn');
        pills.forEach(pill => {
            const pillQty = parseInt(pill.getAttribute('data-qty'));
            const title = pill.querySelector('.quick-qty-title');
            const tag = pill.querySelector('.quick-qty-tag');
            if (pillQty === qty) {
                pill.className = 'quick-vote-btn py-2.5 px-2 rounded-xl border-2 border-[#162750] bg-[#162750] text-center transition-all cursor-pointer flex flex-col items-center justify-center gap-0.5 shadow-sm';
                if (title) title.className = 'quick-qty-title text-xs font-extrabold text-white leading-tight';
                if (tag) tag.className = 'quick-qty-tag text-[11px] font-bold text-gold-300 font-mono';
            } else {
                pill.className = 'quick-vote-btn py-2.5 px-2 rounded-xl border border-slate-200 bg-white hover:border-[#162750]/40 text-center transition-all cursor-pointer flex flex-col items-center justify-center gap-0.5';
                if (title) title.className = 'quick-qty-title text-xs font-extrabold text-slate-900 leading-tight';
                if (tag) tag.className = 'quick-qty-tag text-[11px] font-semibold text-slate-500 font-mono';
            }
        });
    }

    function setVotes(qty) {
        const input = document.getElementById('vote-quantity');
        if (input) {
            input.value = qty;
            updateTotalPayment();
        }
    }

    function updateTotalPayment() {
        const input = document.getElementById('vote-quantity');
        if (!input) return;
        const val = Math.max(1, parseInt(input.value || 1));
        input.value = val;
        const price = {{ $event->price ?? 0 }};
        const total = val * price;

        const formattedTotal = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
        const formattedPrice = 'Rp ' + new Intl.NumberFormat('id-ID').format(price);
        const totalEl = document.getElementById('total-payment-display');
        if (totalEl) totalEl.textContent = formattedTotal;

        const summaryQty = document.getElementById('summary-qty-text');
        if (summaryQty) summaryQty.textContent = `${val} Suara × ${formattedPrice}`;

        updateQuickVotePills(val);
    }

    function requestOTP() {
        const email = document.getElementById('voter-email').value.trim();
        const errorDiv = document.getElementById('modal-error');
        const otpBtn = document.getElementById('otp-btn');

        if (!email) {
            errorDiv.innerText = 'Masukkan alamat email aktif terlebih dahulu.';
            errorDiv.classList.remove('hidden');
            return;
        }

        errorDiv.classList.add('hidden');
        otpBtn.disabled = true;
        otpBtn.innerText = 'Mengirim...';

        fetch(`{{ url('/event/' . $event->slug . '/otp') }}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ email: email })
        })
        .then(response => response.json())
        .then(data => {
            otpBtn.disabled = false;
            otpBtn.innerText = 'Kirim OTP';

            if (data.success) {
                if (window.showAppToast) {
                    window.showAppToast(data.message, 'success');
                }
                if (data.mock) {
                    const debugToast = document.getElementById('debug-otp-toast');
                    const debugCode = document.getElementById('debug-otp-code');
                    if (debugToast && debugCode) {
                        debugCode.innerText = data.mock;
                        debugToast.classList.remove('hidden');
                    }
                }
            } else {
                errorDiv.innerText = data.message;
                errorDiv.classList.remove('hidden');
            }
        })
        .catch(() => {
            otpBtn.disabled = false;
            otpBtn.innerText = 'Kirim OTP';
            errorDiv.innerText = 'Gagal menghubungi server untuk mengirim OTP.';
            errorDiv.classList.remove('hidden');
        });
    }

    const voteForm = document.getElementById('main-vote-form');
    if (voteForm) {
        voteForm.addEventListener('submit', function () {
            const submitBtn = document.getElementById('vote-submit-btn');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i><span>Memproses Suara...</span>';
            }
        });
    }
</script>
@endsection
