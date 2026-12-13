@extends('layouts.app')

@section('title', 'e-Voters.id (eVoters) — Platform E-Voting & Voting Online Terpercaya #1')
@section('meta_description', 'e-Voters.id (eVoters) adalah platform e-voting dan voting online terpercaya di Indonesia untuk kompetisi, marching band, sekolah, kampus, dan event resmi dengan hasil real-time dan QRIS otomatis.')
@section('canonical', url('/'))

@section('content')
<div class="space-y-24 pb-12">

    <!-- ==================== HERO SECTION ==================== -->
    <section class="relative pt-2 lg:pt-8">
        <!-- Subtle Ambient Glows -->
        <div class="absolute -top-20 -left-24 w-96 h-96 bg-gold-300/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute top-12 right-0 w-96 h-96 bg-sapphire-300/15 rounded-full blur-3xl pointer-events-none"></div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-10 items-center relative z-10">
            <!-- Left Column: Copy, Search & Trust Indicators -->
            <div class="lg:col-span-7 space-y-7 text-left">
                <!-- Executive Pill -->
                <div class="inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-full bg-white border border-gold-200/90 shadow-2xs">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-gold-500 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-gold-600"></span>
                    </span>
                    <span class="text-xs font-bold text-gold-800 tracking-wide">Ekosistem E-Voting #1 Terenkripsi & Real-Time</span>
                </div>

                <!-- Headline -->
                <h1 class="text-4xl sm:text-5xl lg:text-[3.5rem] font-extrabold tracking-tight text-slate-950 leading-[1.12]">
                    Wujudkan Pemilihan yang
                    <span class="text-gradient-gold block mt-1">Akurat, Modern & Transparan</span>
                </h1>

                <!-- Subtitle -->
                <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-2xl">
                    Solusi pemungutan suara digital berstandar profesional untuk institusi pendidikan, kompetisi, asosiasi, hingga korporasi. Dilengkapi penghitungan suara instan, verifikasi token unik, dan gerbang QRIS resmi otomatis.
                </p>

                <!-- Command Search Bar -->
                <div class="max-w-xl pt-1">
                    <form action="{{ route('home') }}" method="GET" class="p-1.5 rounded-2xl bg-white border border-slate-200/90 shadow-lg shadow-slate-900/[0.04] flex flex-col sm:flex-row gap-2 focus-within:border-gold-400 focus-within:ring-4 focus-within:ring-gold-500/10 transition-all">
                        <div class="relative flex-grow flex items-center">
                            <i class="fa-solid fa-magnifying-glass text-slate-400 pl-3.5 text-sm pointer-events-none"></i>
                            <input
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Cari event pemilihan yang sedang berlangsung..."
                                class="w-full pl-3 pr-3 py-2.5 bg-transparent text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none"
                            >
                            @if(request('search'))
                                <a href="{{ route('home') }}" title="Bersihkan pencarian" class="text-slate-400 hover:text-slate-600 px-2">
                                    <i class="fa-solid fa-circle-xmark"></i>
                                </a>
                            @endif
                        </div>
                        <button type="submit" class="btn-gold font-bold text-sm px-6 py-3 rounded-xl flex items-center justify-center gap-2 whitespace-nowrap cursor-pointer">
                            <span>Cari Event</span>
                            <i class="fa-solid fa-arrow-right text-xs"></i>
                        </button>
                    </form>
                </div>

                <!-- Key Trust Metrics Strip -->
                <div class="pt-2 grid grid-cols-2 sm:grid-cols-4 gap-4 max-w-2xl">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-xl bg-gold-50 border border-gold-200/70 text-gold-700 flex items-center justify-center text-xs flex-shrink-0">
                            <i class="fa-solid fa-bolt"></i>
                        </div>
                        <div class="leading-tight">
                            <p class="text-xs font-extrabold text-slate-900">Real-Time</p>
                            <p class="text-[11px] text-slate-500">Live Klasemen</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-xl bg-sapphire-50 border border-sapphire-200/70 text-sapphire-700 flex items-center justify-center text-xs flex-shrink-0">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                        <div class="leading-tight">
                            <p class="text-xs font-extrabold text-slate-900">Anti-Bot</p>
                            <p class="text-[11px] text-slate-500">Validasi Ketat</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-xl bg-emerald-50 border border-emerald-200/70 text-emerald-700 flex items-center justify-center text-xs flex-shrink-0">
                            <i class="fa-solid fa-qrcode"></i>
                        </div>
                        <div class="leading-tight">
                            <p class="text-xs font-extrabold text-slate-900">QRIS Instan</p>
                            <p class="text-[11px] text-slate-500">Verifikasi Otomatis</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-xl bg-slate-100 border border-slate-200/80 text-slate-700 flex items-center justify-center text-xs flex-shrink-0">
                            <i class="fa-solid fa-server"></i>
                        </div>
                        <div class="leading-tight">
                            <p class="text-xs font-extrabold text-slate-900">99.9% Uptime</p>
                            <p class="text-[11px] text-slate-500">Akses 24/7</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Frameless Floating 3D WebGL Hand + Smartphone -->
            <div class="lg:col-span-5 relative flex items-center justify-center">
                <div class="relative w-full h-[460px] sm:h-[540px] flex items-center justify-center select-none">
                    <!-- Soft Ambient Glow Behind 3D Phone -->
                    <div class="absolute w-72 h-72 sm:w-88 sm:h-88 bg-gradient-to-tr from-gold-300/30 via-amber-200/15 to-sapphire-300/25 rounded-full blur-3xl pointer-events-none"></div>

                    <!-- Transparent Frameless Three.js WebGL Canvas -->
                    <canvas
                        id="hero-voting-webgl"
                        aria-label="Animasi 3D Tangan dan Smartphone Voting"
                        class="relative z-10 w-full h-full block cursor-pointer"
                    ></canvas>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== ACTIVE EVENTS SECTION ==================== -->
    <section id="active-events" class="space-y-8" data-reveal>
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-4 border-b border-slate-200/70">
            <div class="space-y-1.5">
                <div class="inline-flex items-center gap-2 text-xs font-extrabold uppercase tracking-widest text-gold-700">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>Sedang Berlangsung</span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-950 tracking-tight">Event Pemungutan Suara Aktif</h2>
                <p class="text-sm text-slate-500">Pilih event di bawah untuk melihat daftar kandidat dan memberikan dukungan suara Anda.</p>
            </div>

            <a href="{{ route('events.list') }}" class="btn-soft inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold self-start sm:self-auto">
                <span>Jelajahi Semua Event ({{ $activeEvents->count() }})</span>
                <i class="fa-solid fa-arrow-right text-[11px] text-gold-600"></i>
            </a>
        </div>

        @if($activeEvents->isEmpty())
            <div class="surface-card rounded-3xl p-12 sm:p-16 text-center max-w-xl mx-auto space-y-4">
                <div class="w-16 h-16 rounded-2xl bg-slate-50 border border-slate-200/80 text-slate-400 flex items-center justify-center mx-auto text-2xl">
                    <i class="fa-regular fa-calendar-xmark"></i>
                </div>
                <div class="space-y-1.5">
                    <h3 class="text-lg font-extrabold text-slate-900">Belum Ada Event Aktif</h3>
                    <p class="text-sm text-slate-500 leading-relaxed">
                        @if(request('search'))
                            Tidak ditemukan event aktif dengan kata kunci <strong class="text-slate-800">"{{ request('search') }}"</strong>.
                        @else
                            Saat ini belum ada sesi pemungutan suara yang sedang dibuka. Silakan periksa kembali nanti atau lihat daftar arsip event.
                        @endif
                    </p>
                </div>
                @if(request('search'))
                    <div class="pt-2">
                        <a href="{{ route('home') }}" class="btn-soft inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold">
                            <i class="fa-solid fa-rotate-left"></i>
                            <span>Reset Pencarian</span>
                        </a>
                    </div>
                @endif
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                @foreach($activeEvents as $idx => $event)
                    <div class="surface-card surface-card-hover rounded-3xl overflow-hidden flex flex-col group" data-reveal data-reveal-delay="{{ ($idx % 3) * 80 }}">
                        <!-- Event Banner -->
                        <a href="{{ route('event.show', $event->slug) }}" class="relative h-52 w-full bg-slate-50 border-b border-slate-100 overflow-hidden flex items-center justify-center flex-shrink-0">
                            @if($event->banner_image)
                                <img
                                    src="{{ asset($event->banner_image) }}"
                                    alt="{{ $event->title }}"
                                    loading="lazy"
                                    decoding="async"
                                    class="w-full h-full object-contain p-4 transition-transform duration-500 ease-out group-hover:scale-105"
                                >
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-slate-900 via-slate-800 to-gold-900 flex items-center justify-center relative">
                                    <div class="absolute inset-0 opacity-20 bg-[radial-gradient(#e0af50_1px,transparent_1px)] [background-size:18px_18px]"></div>
                                    <i class="fa-solid fa-check-to-slot text-4xl text-gold-400/50"></i>
                                </div>
                            @endif
                            <div class="absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-slate-900/20 via-transparent to-transparent pointer-events-none"></div>

                            <!-- Live Status Pill -->
                            <div class="absolute top-3.5 right-3.5">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-white/95 text-emerald-700 border border-white/60 shadow-sm">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                    Aktif
                                </span>
                            </div>

                            <!-- Pricing Tag -->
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
                                        <span>Gratis Terverifikasi</span>
                                    </span>
                                @endif
                            </div>
                        </a>

                        <!-- Card Body -->
                        <div class="p-6 flex-grow flex flex-col justify-between space-y-5">
                            <div class="space-y-2">
                                <h3 class="text-lg font-extrabold text-slate-900 line-clamp-2 leading-snug group-hover:text-gold-700 transition-colors">
                                    <a href="{{ route('event.show', $event->slug) }}">{{ $event->title }}</a>
                                </h3>
                                <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed">
                                    {{ $event->description ?: 'Berikan dukungan suara terbaik Anda secara transparan pada penyelenggaraan pemilihan resmi ini.' }}
                                </p>
                            </div>

                            <div class="space-y-4">
                                <!-- Metrics Strip -->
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

                                <!-- Action Buttons -->
                                <div class="flex items-center gap-2.5">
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
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    <!-- ==================== SIMPLE CIRCULAR VOTING FLOW ==================== -->
    <section id="voting-flow" class="py-4 space-y-12" data-reveal>
        <!-- Minimal Section Heading -->
        <div class="text-center space-y-2.5">
            <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-gold-50 border border-gold-200/80 text-[11px] font-extrabold uppercase tracking-widest text-gold-800">
                <i class="fa-solid fa-route text-gold-600 text-[10px]"></i>
                <span>Alur Voting</span>
            </div>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-950 tracking-tight">
                4 Langkah Mudah <span class="text-gradient-gold">Memberikan Suara</span>
            </h2>
        </div>

        <!-- Circular Nodes + Connecting Arrows -->
        <div class="max-w-5xl mx-auto flex flex-col md:flex-row items-center md:items-start justify-between gap-2 md:gap-1 px-2">

            <!-- STEP 01 -->
            <div class="flex flex-col items-center text-center group w-40 sm:w-44 flex-shrink-0" data-reveal data-reveal-delay="0">
                <div class="relative w-24 h-24 sm:w-28 sm:h-28 rounded-full bg-white border-2 border-gold-200/80 shadow-[0_12px_28px_-8px_rgba(184,121,30,0.18)] flex items-center justify-center transition-all duration-300 group-hover:-translate-y-1.5 group-hover:border-gold-400">
                    <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-gradient-to-br from-gold-500 to-gold-700 text-white flex items-center justify-center text-xl sm:text-2xl shadow-md transition-transform duration-300 group-hover:scale-105">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                    <span class="absolute -top-0.5 -right-0.5 w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-slate-900 text-gold-300 border-2 border-white text-[11px] font-extrabold font-mono flex items-center justify-center shadow-sm">
                        01
                    </span>
                </div>
                <h3 class="mt-4 text-sm sm:text-base font-extrabold text-slate-900 group-hover:text-gold-700 transition-colors">
                    Pilih Event
                </h3>
            </div>

            <!-- ARROW 01 -> 02 -->
            <div class="flex items-center justify-center md:flex-grow md:h-28 py-1 md:py-0 select-none" aria-hidden="true">
                <svg class="hidden md:block w-full min-w-[44px] max-w-[120px] h-7 text-gold-500 overflow-visible" viewBox="0 0 100 28" fill="none">
                    <line x1="4" y1="14" x2="86" y2="14" stroke="currentColor" stroke-width="2" stroke-dasharray="5 5" class="opacity-55" />
                    <path d="M80 7.5L90 14L80 20.5" stroke="#b8791e" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="animate-flow-arrow-x" />
                </svg>
                <svg class="block md:hidden w-7 h-10 text-gold-500 overflow-visible" viewBox="0 0 28 40" fill="none">
                    <line x1="14" y1="2" x2="14" y2="30" stroke="currentColor" stroke-width="2" stroke-dasharray="4 4" class="opacity-55" />
                    <path d="M8 25L14 33L20 25" stroke="#b8791e" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" class="animate-flow-arrow-y" />
                </svg>
            </div>

            <!-- STEP 02 -->
            <div class="flex flex-col items-center text-center group w-40 sm:w-44 flex-shrink-0" data-reveal data-reveal-delay="80">
                <div class="relative w-24 h-24 sm:w-28 sm:h-28 rounded-full bg-white border-2 border-sapphire-200/80 shadow-[0_12px_28px_-8px_rgba(37,84,235,0.15)] flex items-center justify-center transition-all duration-300 group-hover:-translate-y-1.5 group-hover:border-sapphire-400">
                    <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-gradient-to-br from-sapphire-600 to-sapphire-800 text-white flex items-center justify-center text-xl sm:text-2xl shadow-md transition-transform duration-300 group-hover:scale-105">
                        <i class="fa-solid fa-user-check"></i>
                    </div>
                    <span class="absolute -top-0.5 -right-0.5 w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-slate-900 text-white border-2 border-white text-[11px] font-extrabold font-mono flex items-center justify-center shadow-sm">
                        02
                    </span>
                </div>
                <h3 class="mt-4 text-sm sm:text-base font-extrabold text-slate-900 group-hover:text-sapphire-700 transition-colors">
                    Pilih Kandidat
                </h3>
            </div>

            <!-- ARROW 02 -> 03 -->
            <div class="flex items-center justify-center md:flex-grow md:h-28 py-1 md:py-0 select-none" aria-hidden="true">
                <svg class="hidden md:block w-full min-w-[44px] max-w-[120px] h-7 text-gold-500 overflow-visible" viewBox="0 0 100 28" fill="none">
                    <line x1="4" y1="14" x2="86" y2="14" stroke="currentColor" stroke-width="2" stroke-dasharray="5 5" class="opacity-55" />
                    <path d="M80 7.5L90 14L80 20.5" stroke="#b8791e" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="animate-flow-arrow-x" />
                </svg>
                <svg class="block md:hidden w-7 h-10 text-gold-500 overflow-visible" viewBox="0 0 28 40" fill="none">
                    <line x1="14" y1="2" x2="14" y2="30" stroke="currentColor" stroke-width="2" stroke-dasharray="4 4" class="opacity-55" />
                    <path d="M8 25L14 33L20 25" stroke="#b8791e" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" class="animate-flow-arrow-y" />
                </svg>
            </div>

            <!-- STEP 03 -->
            <div class="flex flex-col items-center text-center group w-40 sm:w-44 flex-shrink-0" data-reveal data-reveal-delay="160">
                <div class="relative w-24 h-24 sm:w-28 sm:h-28 rounded-full bg-white border-2 border-slate-200/90 shadow-[0_12px_28px_-8px_rgba(15,23,42,0.14)] flex items-center justify-center transition-all duration-300 group-hover:-translate-y-1.5 group-hover:border-gold-400">
                    <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-gradient-to-br from-slate-800 to-slate-950 text-gold-400 flex items-center justify-center text-xl sm:text-2xl shadow-md transition-transform duration-300 group-hover:scale-105">
                        <i class="fa-solid fa-qrcode"></i>
                    </div>
                    <span class="absolute -top-0.5 -right-0.5 w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-slate-900 text-gold-300 border-2 border-white text-[11px] font-extrabold font-mono flex items-center justify-center shadow-sm">
                        03
                    </span>
                </div>
                <h3 class="mt-4 text-sm sm:text-base font-extrabold text-slate-900 group-hover:text-gold-700 transition-colors">
                    Verifikasi Suara
                </h3>
            </div>

            <!-- ARROW 03 -> 04 -->
            <div class="flex items-center justify-center md:flex-grow md:h-28 py-1 md:py-0 select-none" aria-hidden="true">
                <svg class="hidden md:block w-full min-w-[44px] max-w-[120px] h-7 text-emerald-500 overflow-visible" viewBox="0 0 100 28" fill="none">
                    <line x1="4" y1="14" x2="86" y2="14" stroke="currentColor" stroke-width="2" stroke-dasharray="5 5" class="opacity-55" />
                    <path d="M80 7.5L90 14L80 20.5" stroke="#059669" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="animate-flow-arrow-x" />
                </svg>
                <svg class="block md:hidden w-7 h-10 text-emerald-500 overflow-visible" viewBox="0 0 28 40" fill="none">
                    <line x1="14" y1="2" x2="14" y2="30" stroke="currentColor" stroke-width="2" stroke-dasharray="4 4" class="opacity-55" />
                    <path d="M8 25L14 33L20 25" stroke="#059669" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" class="animate-flow-arrow-y" />
                </svg>
            </div>

            <!-- STEP 04 -->
            <div class="flex flex-col items-center text-center group w-40 sm:w-44 flex-shrink-0" data-reveal data-reveal-delay="240">
                <div class="relative w-24 h-24 sm:w-28 sm:h-28 rounded-full bg-white border-2 border-emerald-200/90 shadow-[0_12px_28px_-8px_rgba(5,150,105,0.18)] flex items-center justify-center transition-all duration-300 group-hover:-translate-y-1.5 group-hover:border-emerald-400">
                    <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-gradient-to-br from-emerald-500 to-emerald-700 text-white flex items-center justify-center text-xl sm:text-2xl shadow-md transition-transform duration-300 group-hover:scale-105">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <span class="absolute -top-0.5 -right-0.5 w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-emerald-600 text-white border-2 border-white text-[11px] font-extrabold font-mono flex items-center justify-center shadow-sm">
                        04
                    </span>
                </div>
                <h3 class="mt-4 text-sm sm:text-base font-extrabold text-slate-900 group-hover:text-emerald-700 transition-colors">
                    Suara Tercatat
                </h3>
            </div>

        </div>
    </section>

    <!-- AdSense Slot: Homepage -->
    <x-ad-slot slot="home" />

    <!-- ==================== LATEST NEWS & ARTICLES ==================== -->
    <section class="space-y-8" data-reveal>
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-4 border-b border-slate-200/70">
            <div class="space-y-1.5">
                <div class="inline-flex items-center gap-2 text-xs font-extrabold uppercase tracking-widest text-gold-700">
                    <i class="fa-regular fa-newspaper"></i>
                    <span>Publikasi & Edukasi</span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-950 tracking-tight">Berita & Informasi Terkini</h2>
                <p class="text-sm text-slate-500">Liputan kegiatan pemilihan, pengumuman resmi, dan panduan pemungutan suara digital.</p>
            </div>

            <a href="{{ route('news.index') }}" class="btn-soft inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold self-start sm:self-auto">
                <span>Semua Artikel</span>
                <i class="fa-solid fa-arrow-right text-[11px] text-gold-600"></i>
            </a>
        </div>

        @if(isset($latestArticles) && $latestArticles->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                @foreach($latestArticles as $idx => $article)
                    <article class="surface-card surface-card-hover rounded-3xl overflow-hidden flex flex-col group" data-reveal data-reveal-delay="{{ ($idx % 3) * 80 }}">
                        <a href="{{ route('news.show', $article->slug) }}" class="relative h-52 w-full bg-slate-100 overflow-hidden block flex-shrink-0">
                            @if($article->image)
                                <img
                                    src="{{ asset($article->image) }}"
                                    alt="{{ $article->title }}"
                                    loading="lazy"
                                    decoding="async"
                                    class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105"
                                >
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-gold-50 via-white to-sapphire-50 flex items-center justify-center">
                                    <i class="fa-regular fa-newspaper text-4xl text-gold-400"></i>
                                </div>
                            @endif
                            <div class="absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-slate-950/60 to-transparent pointer-events-none"></div>

                            <div class="absolute top-3.5 left-3.5">
                                <span class="px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-white/95 text-gold-800 shadow-sm">
                                    {{ $article->category }}
                                </span>
                            </div>

                            <div class="absolute bottom-3 left-3.5 right-3.5 flex items-center justify-between text-[11px] font-semibold text-white">
                                <span>
                                    <i class="fa-regular fa-calendar mr-1 text-gold-300"></i>
                                    {{ $article->published_at ? $article->published_at->format('d M Y') : $article->created_at->format('d M Y') }}
                                </span>
                                <span>
                                    <i class="fa-regular fa-eye mr-1 opacity-80"></i>
                                    {{ number_format($article->views_count) }}
                                </span>
                            </div>
                        </a>

                        <div class="p-6 flex-grow flex flex-col justify-between space-y-4">
                            <div class="space-y-2">
                                <h3 class="text-base sm:text-lg font-extrabold text-slate-900 line-clamp-2 leading-snug group-hover:text-gold-700 transition-colors">
                                    <a href="{{ route('news.show', $article->slug) }}">{{ $article->title }}</a>
                                </h3>
                                <p class="text-xs text-slate-600 line-clamp-3 leading-relaxed">
                                    {{ $article->excerpt }}
                                </p>
                            </div>

                            <div class="pt-3.5 border-t border-slate-100 flex items-center justify-between text-xs">
                                <div class="flex items-center gap-2 text-slate-600 font-semibold min-w-0">
                                    <span class="w-6 h-6 rounded-full bg-gold-100 text-gold-800 flex items-center justify-center text-[10px] font-extrabold flex-shrink-0">
                                        {{ strtoupper(substr($article->author_name, 0, 1)) }}
                                    </span>
                                    <span class="truncate">{{ $article->author_name }}</span>
                                </div>
                                <a href="{{ route('news.show', $article->slug) }}" class="font-bold text-gold-700 group-hover:translate-x-0.5 transition-transform inline-flex items-center gap-1 flex-shrink-0">
                                    <span>Baca</span>
                                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="surface-card rounded-3xl p-10 text-center max-w-lg mx-auto space-y-3">
                <div class="w-12 h-12 rounded-2xl bg-gold-50 text-gold-600 flex items-center justify-center mx-auto text-xl">
                    <i class="fa-regular fa-newspaper"></i>
                </div>
                <h4 class="text-base font-extrabold text-slate-900">Belum Ada Publikasi Berita</h4>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Artikel edukasi, panduan pemilih, serta liputan event terbaru akan segera dipublikasikan di halaman ini.
                </p>
            </div>
        @endif
    </section>

    <!-- ==================== ORGANIZER CTA BANNER ==================== -->
    <section data-reveal>
        <div class="surface-card rounded-[2rem] p-8 sm:p-12 bg-gradient-to-r from-gold-50/90 via-white to-sapphire-50/60 border-gold-200/70 relative overflow-hidden">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-8 relative z-10">
                <div class="space-y-3 max-w-2xl">
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-white text-gold-800 border border-gold-200 shadow-2xs">
                        <i class="fa-solid fa-handshake text-gold-600"></i>
                        <span>Solusi Penyelenggara Event</span>
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-950 tracking-tight">
                        Ingin Menyelenggarakan Pemilihan atau Kompetisi Voting?
                    </h2>
                    <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                        Konsultasikan kebutuhan pemilihan ketua organisasi, ajang penghargaan, festival musik/marching band, atau pemilihan internal instansi Anda bersama tim teknis kami.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3 flex-shrink-0">
                    <a
                        href="https://wa.me/{{ config('company.whatsapp') }}?text=Halo%20Tim%20eVoters.id,%20saya%20ingin%20berkonsultasi%20untuk%20penyelenggaraan%20event%20voting."
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn-gold px-6 py-3.5 rounded-2xl text-xs sm:text-sm font-bold inline-flex items-center gap-2"
                    >
                        <i class="fa-brands fa-whatsapp text-base"></i>
                        <span>Konsultasi via WhatsApp</span>
                    </a>
                    <a href="{{ route('contact') }}" class="btn-soft px-6 py-3.5 rounded-2xl text-xs sm:text-sm font-bold inline-flex items-center gap-2">
                        <span>Informasi Kontak</span>
                        <i class="fa-solid fa-arrow-right text-xs text-slate-400"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection
