@extends('layouts.app')

@section('title', 'Direktori Event Voting Online — e-Voters.id')
@section('meta_description', 'Temukan daftar event voting online dan kompetisi resmi yang sedang berlangsung di e-Voters.id. Dukung kandidat favorit Anda secara cepat dan transparan.')

@section('content')
<div class="space-y-10 pb-12">

    <!-- ==================== EXECUTIVE MIDNIGHT NAVY DIRECTORY HERO ==================== -->
    <section class="surface-dark rounded-3xl px-6 py-7 sm:px-9 sm:py-9 relative overflow-hidden">
        <div class="absolute inset-x-0 top-0 h-[3px] rgb-hairline"></div>
        <div class="absolute -top-24 -right-20 w-72 h-72 rounded-full bg-gold-400/15 blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-28 -left-16 w-72 h-72 rounded-full bg-sapphire-500/20 blur-3xl pointer-events-none"></div>

        <div class="max-w-3xl mx-auto text-center space-y-3.5 relative z-10">
            <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-[11px] font-bold bg-white/10 text-gold-200 border border-gold-300/30">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <span>Direktori Pemilihan Resmi e-Voters.id</span>
            </div>

            <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight text-white leading-tight">
                Jelajahi Event <span class="text-gold-300">Voting Online</span>
            </h1>

            <p class="text-xs sm:text-sm text-slate-300 max-w-xl mx-auto leading-relaxed">
                Temukan event kompetisi yang sedang berlangsung untuk menyalurkan suara dukungan, atau lihat arsip hasil &amp; Juara Terfavorit.
            </p>

            <!-- Search & Filter Bar inside Hero -->
            <div class="pt-2 space-y-4 max-w-2xl mx-auto">
                <form action="{{ route('events.list') }}" method="GET" class="p-1.5 rounded-2xl bg-white shadow-2xl shadow-black/25 flex flex-col sm:flex-row gap-2 focus-within:ring-4 focus-within:ring-gold-400/30 transition-all">
                    @if(request('status'))
                        <input type="hidden" name="status" value="{{ request('status') }}">
                    @endif
                    <div class="relative flex-grow flex items-center">
                        <i class="fa-solid fa-magnifying-glass text-slate-400 pl-3.5 text-sm pointer-events-none"></i>
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari nama event, lomba, atau sekolah..."
                            class="w-full pl-3 pr-3 py-2.5 bg-transparent text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none"
                        >
                        @if(request('search'))
                            <a href="{{ route('events.list', array_filter(['status' => request('status')])) }}" class="text-slate-400 hover:text-slate-600 px-2" title="Hapus pencarian">
                                <i class="fa-solid fa-circle-xmark"></i>
                            </a>
                        @endif
                    </div>
                    <button type="submit" class="btn-gold font-bold text-sm px-6 py-2.5 rounded-xl flex items-center justify-center gap-2 cursor-pointer whitespace-nowrap">
                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                        <span>Cari Event</span>
                    </button>
                </form>

                <!-- Glass Status Filter Tabs -->
                <div class="inline-flex items-center flex-wrap justify-center gap-1.5 p-1 rounded-2xl bg-white/10 border border-white/15 backdrop-blur-sm">
                    <a
                        href="{{ route('events.list', array_filter(['search' => request('search')])) }}"
                        class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ !request('status') ? 'bg-white text-[#0d1833] shadow-sm' : 'text-slate-200 hover:text-white hover:bg-white/10' }}"
                    >
                        Semua Event
                    </a>
                    <a
                        href="{{ route('events.list', array_filter(['status' => 'active', 'search' => request('search')])) }}"
                        class="px-4 py-2 rounded-xl text-xs font-bold transition-all inline-flex items-center gap-1.5 {{ request('status') === 'active' ? 'bg-white text-emerald-700 shadow-sm' : 'text-slate-200 hover:text-white hover:bg-white/10' }}"
                    >
                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                        <span>Sedang Aktif</span>
                    </a>
                    <a
                        href="{{ route('events.list', array_filter(['status' => 'completed', 'search' => request('search')])) }}"
                        class="px-4 py-2 rounded-xl text-xs font-bold transition-all inline-flex items-center gap-1.5 {{ request('status') === 'completed' ? 'bg-white text-[#0d1833] shadow-sm' : 'text-slate-200 hover:text-white hover:bg-white/10' }}"
                    >
                        <i class="fa-solid fa-trophy text-[10px] {{ request('status') === 'completed' ? 'text-gold-600' : 'text-gold-300' }}"></i>
                        <span>Selesai</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Results Meta Strip -->
    <div class="flex items-center justify-between pb-3 border-b border-slate-200/70 text-xs">
        <div class="flex items-center gap-2 font-bold uppercase tracking-wider text-slate-700">
            <span class="w-2 h-2 rounded-full {{ request('status') === 'completed' ? 'bg-slate-400' : 'bg-gold-600' }}"></span>
            <span>
                @if(request('status') === 'active') Event Aktif
                @elseif(request('status') === 'completed') Event Selesai
                @else Seluruh Event Terdaftar
                @endif
            </span>
        </div>
        <div class="text-slate-500 font-medium">
            Menampilkan <strong class="text-slate-900 font-extrabold">{{ $events->total() }}</strong> event
        </div>
    </div>

    <!-- Events Cards Grid -->
    <section>
        @if($events->isEmpty())
            <div class="surface-card rounded-3xl p-14 text-center max-w-md mx-auto space-y-4">
                <div class="w-16 h-16 rounded-2xl bg-slate-50 border border-slate-200 text-slate-400 flex items-center justify-center mx-auto text-2xl">
                    <i class="fa-regular fa-calendar-xmark"></i>
                </div>
                <div class="space-y-1.5">
                    <h3 class="text-lg font-extrabold text-slate-900">Event Tidak Ditemukan</h3>
                    <p class="text-sm text-slate-500 leading-relaxed">
                        @if(request('search'))
                            Tidak ada event yang cocok dengan kata kunci <strong class="text-slate-800">"{{ request('search') }}"</strong>.
                        @else
                            Belum ada event pemungutan suara pada kategori filter ini.
                        @endif
                    </p>
                </div>
                @if(request('search') || request('status'))
                    <a href="{{ route('events.list') }}" class="btn-soft inline-flex items-center gap-2 py-2.5 px-5 rounded-xl text-xs font-bold">
                        <i class="fa-solid fa-rotate-left"></i>
                        <span>Tampilkan Semua Event</span>
                    </a>
                @endif
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                @foreach($events as $idx => $event)
                    <div class="rgb-glow-card rounded-3xl overflow-hidden flex flex-col group" data-reveal data-reveal-delay="{{ ($idx % 3) * 70 }}">
                        <!-- Banner -->
                        <a href="{{ route('event.show', $event->slug) }}" class="relative h-52 w-full bg-slate-50 border-b border-slate-100 overflow-hidden flex items-center justify-center flex-shrink-0">
                            @if($event->banner_image)
                                <img
                                    src="{{ asset($event->banner_image) }}"
                                    alt="{{ $event->title }}"
                                    loading="lazy"
                                    decoding="async"
                                    class="w-full h-full object-contain p-4 transition-transform duration-500 ease-out group-hover:scale-105 {{ $event->status !== 'active' ? 'grayscale-[25%]' : '' }}"
                                >
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-slate-900 via-slate-800 to-gold-900 flex items-center justify-center relative">
                                    <div class="absolute inset-0 opacity-20 bg-[radial-gradient(#e0af50_1px,transparent_1px)] [background-size:18px_18px]"></div>
                                    <i class="fa-solid fa-check-to-slot text-4xl text-gold-400/50"></i>
                                </div>
                            @endif
                            <div class="absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-slate-900/20 via-transparent to-transparent pointer-events-none"></div>

                            <!-- Status Badge -->
                            <div class="absolute top-3.5 right-3.5">
                                @if($event->isOpen())
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-white/95 text-emerald-700 shadow-sm">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                        Aktif
                                    </span>
                                @elseif($event->hasEnded())
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-[#162750]/95 text-gold-300 shadow-sm">
                                        <i class="fa-solid fa-trophy text-[9px]"></i>
                                        Selesai
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-amber-50 text-amber-800 shadow-sm">
                                        Segera Mulai
                                    </span>
                                @endif
                            </div>

                            <!-- Price Badge -->
                            <div class="absolute bottom-3.5 left-3.5">
                                @if($event->price > 0)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-extrabold bg-white/95 text-slate-900 shadow-md">
                                        <i class="fa-solid fa-coins text-gold-600 text-[11px]"></i>
                                        <span>Rp {{ number_format($event->price, 0, ',', '.') }}</span>
                                        <span class="text-[10px] font-medium text-slate-500">/ suara</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-extrabold bg-emerald-600 text-white shadow-md">
                                        <i class="fa-solid fa-shield-halved text-[11px]"></i>
                                        <span>Gratis / Token</span>
                                    </span>
                                @endif
                            </div>
                        </a>

                        <!-- Body -->
                        <div class="p-6 flex-grow flex flex-col justify-between space-y-5">
                            <div class="space-y-2">
                                <h3 class="text-lg font-extrabold text-slate-900 line-clamp-2 leading-snug group-hover:text-gold-700 transition-colors">
                                    <a href="{{ route('event.show', $event->slug) }}">{{ $event->title }}</a>
                                </h3>
                                <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed">
                                    {{ $event->description ?: 'Pilih kandidat terbaik Anda dalam pelaksanaan event pemungutan suara ini.' }}
                                </p>
                            </div>

                            <div class="space-y-4">
                                <!-- Stats -->
                                <div class="grid grid-cols-2 gap-2 p-3 rounded-2xl bg-slate-50/90 border border-slate-100 text-xs">
                                    <div class="flex items-center gap-2">
                                        <span class="w-7 h-7 rounded-lg bg-white border border-slate-200/80 text-gold-700 flex items-center justify-center text-[11px] shadow-2xs">
                                            <i class="fa-solid fa-user-tie"></i>
                                        </span>
                                        <div class="leading-tight">
                                            <span class="font-extrabold text-slate-900 block">{{ $event->candidates_count ?? $event->candidates->count() }}</span>
                                            <span class="text-[10px] text-slate-500">Kandidat</span>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span class="w-7 h-7 rounded-lg bg-white border border-slate-200/80 text-emerald-600 flex items-center justify-center text-[11px] shadow-2xs">
                                            <i class="fa-solid fa-check-double"></i>
                                        </span>
                                        <div class="leading-tight">
                                            <span class="font-extrabold text-slate-900 block">{{ number_format($event->votes_sum_quantity ?? $event->total_votes_sum ?? 0, 0, ',', '.') }}</span>
                                            <span class="text-[10px] text-slate-500">Suara Sah</span>
                                        </div>
                                    </div>
                                </div>

                                @if($event->start_time || $event->end_time)
                                    <!-- Live Countdown Timer -->
                                    <div
                                        data-event-countdown
                                        data-start="{{ $event->start_time ? $event->start_time->toIso8601String() : '' }}"
                                        data-end="{{ $event->end_time ? $event->end_time->toIso8601String() : '' }}"
                                        class="flex items-center justify-between gap-2 px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200/80 text-xs"
                                    >
                                        <span class="inline-flex items-center gap-1.5 font-bold text-slate-700">
                                            <span data-cd-dot class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                            <span data-cd-label>Memuat timer...</span>
                                        </span>
                                        <span data-cd-time class="font-mono font-extrabold text-slate-950">--j --m --d</span>
                                    </div>
                                @endif

                                <!-- Actions -->
                                <div class="flex items-center gap-2.5">
                                    @if($event->isOpen())
                                        <a href="{{ route('event.show', $event->slug) }}" class="btn-gold flex-grow py-3 px-4 rounded-xl text-xs font-bold text-center flex items-center justify-center gap-2">
                                            <i class="fa-solid fa-check-to-slot"></i>
                                            <span>Vote Sekarang</span>
                                        </a>
                                        <a
                                            href="{{ route('event.results', $event->slug) }}"
                                            class="btn-soft py-3 px-3.5 rounded-xl flex items-center justify-center gap-1.5 flex-shrink-0 text-xs font-bold text-slate-800 hover:text-gold-700 whitespace-nowrap"
                                        >
                                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                            <span>Hasil Live</span>
                                        </a>
                                    @else
                                        <a href="{{ route('event.results', $event->slug) }}" class="btn-navy flex-grow py-3 px-4 rounded-xl text-xs font-bold text-center flex items-center justify-center gap-2">
                                            <i class="fa-solid fa-trophy text-gold-300"></i>
                                            <span>Lihat Hasil &amp; Juara</span>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if($events->hasPages())
                <div class="mt-10">
                    {{ $events->appends(request()->query())->links() }}
                </div>
            @endif
        @endif
    </section>

</div>
@endsection
