@extends('layouts.app')

@section('title', 'e-Voters.id — Platform Voting Online, E-Voting & Polling QRIS #1 Indonesia')
@section('meta_description', 'e-Voters.id (eVoters) adalah platform voting online dan e-voting terpercaya di Indonesia untuk lomba, kompetisi, marching band, sekolah, kampus, dan event resmi dengan hasil real-time serta pembayaran QRIS otomatis.')
@section('meta_keywords', 'e-voters, e-voters.id, evoters, voting online, platform voting online, voting online berbayar, voting online qris, polling online, e-voting indonesia, voting lomba online, jasa voting online, pemungutan suara online, voting marching band, hasil voting real-time')
@section('canonical', url('/'))

@push('structured_data')
<script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'SoftwareApplication',
                'name' => 'e-Voters.id — Platform Voting Online & E-Voting',
                'alternateName' => ['e-Voters', 'eVoters', 'e-Voters.id'],
                'applicationCategory' => 'BusinessApplication',
                'operatingSystem' => 'Web',
                'url' => 'https://e-voters.id',
                'description' => 'Platform voting online, polling digital, dan e-voting berbayar maupun gratis dengan pembayaran QRIS resmi serta grafik hasil real-time di Indonesia.',
                'offers' => [
                    '@type' => 'Offer',
                    'price' => '0',
                    'priceCurrency' => 'IDR',
                ],
            ],
            [
                '@type' => 'FAQPage',
                'mainEntity' => [
                    [
                        '@type' => 'Question',
                        'name' => 'Apa itu platform voting online e-Voters.id?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'e-Voters.id (eVoters) adalah platform voting online dan e-voting digital di Indonesia untuk berbagai kompetisi, lomba marching band, pemilihan duta, sekolah, kampus, dan event resmi dengan penghitungan suara real-time dan integrasi QRIS otomatis.',
                        ],
                    ],
                    [
                        '@type' => 'Question',
                        'name' => 'Bagaimana cara membuat voting online berbayar menggunakan QRIS?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'Panitia event cukup mendaftarkan event dan daftar kandidat di e-Voters.id. Sistem otomatis membuat halaman voting online, link khusus per tim, QR Code, gerbang pembayaran QRIS instan, serta grafik klasemen live leaderboard secara transparan.',
                        ],
                    ],
                    [
                        '@type' => 'Question',
                        'name' => 'Apakah pemilih bisa melakukan voting online tanpa daftar akun?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'Ya. e-Voters.id mendukung Quick Vote tanpa perlu registrasi akun sehingga penonton dan pendukung dapat langsung memilih kandidat favorit, scan QRIS, dan suara langsung tercatat otomatis secara real-time.',
                        ],
                    ],
                ],
            ],
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush

@section('content')
<div class="space-y-24 pb-12">

    <!-- ==================== FLAGSHIP HERO STAGE ==================== -->
    <section class="hero-stage rounded-[2.25rem] p-6 sm:p-10 lg:p-14 relative overflow-hidden">
        <!-- Subtle Architectural Dot Grid -->
        <div class="absolute inset-0 bg-grid-subtle opacity-60 pointer-events-none"></div>
        <!-- Iridescent Top Hairline -->
        <div class="absolute inset-x-0 top-0 h-[3px] rgb-hairline opacity-80"></div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-8 items-center relative z-10">
            <!-- Left Column: Copy, Search & Trust Indicators -->
            <div class="lg:col-span-7 space-y-7 text-left">
                <!-- Executive Pill -->
                <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-white/95 border border-gold-300/80 shadow-xs">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-500 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                    </span>
                    <span class="text-xs font-extrabold text-[#162750] tracking-wide">Ekosistem E-Voting #1 Terenkripsi &amp; Real-Time</span>
                </div>

                <!-- Headline -->
                <h1 class="text-3xl sm:text-5xl lg:text-[3.35rem] font-extrabold tracking-tight text-[#0d1833] leading-[1.1]">
                    Platform Voting Online &amp; E-Voting
                    <span class="text-gradient-gold block mt-1.5">Akurat, Cepat &amp; Transparan</span>
                </h1>

                <!-- Subtitle -->
                <p class="text-sm sm:text-base lg:text-[17px] text-slate-600 leading-relaxed max-w-2xl">
                    <strong class="text-[#162750]">e-Voters.id</strong> menghadirkan solusi voting online dan pemungutan suara digital profesional untuk lomba, kompetisi, sekolah, kampus, asosiasi, hingga event korporasi. Dilengkapi hasil live real-time, QR Code per tim, dan pembayaran QRIS resmi otomatis.
                </p>

                <!-- Command Search Bar -->
                <div class="max-w-xl pt-1">
                    <form action="{{ route('home') }}" method="GET" class="p-1.5 rounded-2xl bg-white border border-[#162750]/12 shadow-xl shadow-[#162750]/[0.08] flex flex-col sm:flex-row gap-2 focus-within:border-gold-400 focus-within:ring-4 focus-within:ring-gold-400/20 transition-all">
                        <div class="relative flex-grow flex items-center">
                            <i class="fa-solid fa-magnifying-glass text-[#162750]/45 pl-3.5 text-sm pointer-events-none"></i>
                            <input
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Cari event voting yang sedang berlangsung..."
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
                <div class="pt-1 grid grid-cols-2 sm:grid-cols-4 gap-3 max-w-2xl">
                    <div class="flex items-center gap-2.5 bg-white/90 border border-[#162750]/[0.08] rounded-2xl p-2.5 shadow-2xs hover:border-gold-300 transition-colors">
                        <div class="w-8 h-8 rounded-xl bg-gold-50 border border-gold-200/80 text-gold-700 flex items-center justify-center text-xs flex-shrink-0">
                            <i class="fa-solid fa-bolt"></i>
                        </div>
                        <div class="leading-tight min-w-0">
                            <p class="text-xs font-extrabold text-[#162750]">Real-Time</p>
                            <p class="text-[11px] text-slate-500 truncate">Live Klasemen</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2.5 bg-white/90 border border-[#162750]/[0.08] rounded-2xl p-2.5 shadow-2xs hover:border-sapphire-300 transition-colors">
                        <div class="w-8 h-8 rounded-xl bg-sapphire-50 border border-sapphire-200/80 text-sapphire-700 flex items-center justify-center text-xs flex-shrink-0">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                        <div class="leading-tight min-w-0">
                            <p class="text-xs font-extrabold text-[#162750]">Anti-Bot</p>
                            <p class="text-[11px] text-slate-500 truncate">Validasi Ketat</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2.5 bg-white/90 border border-[#162750]/[0.08] rounded-2xl p-2.5 shadow-2xs hover:border-emerald-300 transition-colors">
                        <div class="w-8 h-8 rounded-xl bg-emerald-50 border border-emerald-200/80 text-emerald-700 flex items-center justify-center text-xs flex-shrink-0">
                            <i class="fa-solid fa-qrcode"></i>
                        </div>
                        <div class="leading-tight min-w-0">
                            <p class="text-xs font-extrabold text-[#162750]">QRIS Instan</p>
                            <p class="text-[11px] text-slate-500 truncate">Verifikasi Otomatis</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2.5 bg-white/90 border border-[#162750]/[0.08] rounded-2xl p-2.5 shadow-2xs hover:border-violet-300 transition-colors">
                        <div class="w-8 h-8 rounded-xl bg-violet-50 border border-violet-200/80 text-violet-700 flex items-center justify-center text-xs flex-shrink-0">
                            <i class="fa-solid fa-server"></i>
                        </div>
                        <div class="leading-tight min-w-0">
                            <p class="text-xs font-extrabold text-[#162750]">99.9% Uptime</p>
                            <p class="text-[11px] text-slate-500 truncate">Akses 24/7</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Frameless Floating 3D WebGL Hand + Smartphone + Floating Live Badges -->
            <div class="lg:col-span-5 relative flex items-center justify-center">
                <div class="relative w-full h-[420px] sm:h-[500px] flex items-center justify-center select-none">
                    <!-- Soft Iridescent Aurora Glow Behind 3D Phone -->
                    <div class="absolute w-72 h-72 sm:w-88 sm:h-88 bg-gradient-to-tr from-gold-300/35 via-sapphire-300/25 to-violet-300/25 rounded-full blur-3xl pointer-events-none"></div>

                    <!-- Floating Live Micro-Badge Top-Left -->
                    <div class="hidden sm:flex items-center gap-2.5 px-3.5 py-2 rounded-2xl bg-white/95 border border-[#162750]/10 shadow-lg absolute top-8 left-0 z-20 animate-float">
                        <span class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xs">
                            <i class="fa-solid fa-circle-check"></i>
                        </span>
                        <div class="leading-tight">
                            <p class="text-[11px] font-extrabold text-[#162750]">QRIS Terverifikasi</p>
                            <p class="text-[10px] text-slate-500">Suara masuk &lt; 2 detik</p>
                        </div>
                    </div>

                    <!-- Floating Live Micro-Badge Bottom-Right -->
                    <div class="hidden sm:flex items-center gap-2.5 px-3.5 py-2 rounded-2xl bg-[#162750] text-white border border-gold-400/30 shadow-xl absolute bottom-10 right-0 z-20 animate-float-reverse">
                        <span class="w-8 h-8 rounded-xl bg-gold-400/20 text-gold-300 flex items-center justify-center text-xs">
                            <i class="fa-solid fa-trophy"></i>
                        </span>
                        <div class="leading-tight">
                            <p class="text-[11px] font-extrabold text-white">Podium Otomatis</p>
                            <p class="text-[10px] text-gold-200">Juara 1, 2, 3 &amp; Terfavorit</p>
                        </div>
                    </div>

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
                    <span>Event Voting Resmi</span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-950 tracking-tight">Event Pemungutan Suara</h2>
                <p class="text-sm text-slate-500">Pilih event yang sedang berlangsung untuk memberikan suara, atau lihat hasil &amp; juara dari event yang telah selesai.</p>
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
                    <div class="rgb-glow-card rounded-3xl overflow-hidden flex flex-col group" data-reveal data-reveal-delay="{{ ($idx % 3) * 80 }}">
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

                            <!-- Live / Ended Status Pill -->
                            <div class="absolute top-3.5 right-3.5">
                                @if($event->isOpen())
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-white/95 text-emerald-700 border border-white/60 shadow-sm">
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
        @endif
    </section>

    <!-- ==================== EXECUTIVE 4-STEP VOTING FLOW ==================== -->
    <section id="voting-flow" class="space-y-9" data-reveal>
        <div class="text-center max-w-2xl mx-auto space-y-2">
            <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-gold-50 border border-gold-200/80 text-[11px] font-extrabold uppercase tracking-widest text-gold-800">
                <i class="fa-solid fa-route text-gold-600 text-[10px]"></i>
                <span>Alur Voting</span>
            </div>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0d1833] tracking-tight">
                4 Langkah Mudah <span class="text-gradient-gold">Memberikan Suara</span>
            </h2>
            <p class="text-sm text-slate-500">
                Proses cepat tanpa ribet registrasi — cukup pilih kandidat favorit Anda dan pantau perolehan suaranya secara live.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <!-- Step 01 -->
            <div class="rgb-glow-card rounded-3xl p-6 relative overflow-hidden flex flex-col justify-between gap-5 group" data-reveal data-reveal-delay="0">
                <span class="absolute -top-3 right-4 font-mono text-6xl font-black text-[#162750]/[0.04] select-none pointer-events-none group-hover:text-gold-500/[0.10] transition-colors">01</span>
                <div class="flex items-center justify-between">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-gold-400 to-gold-600 text-white flex items-center justify-center text-lg shadow-md shadow-gold-500/20 group-hover:scale-105 transition-transform">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                    <span class="px-2.5 py-1 rounded-full bg-gold-50 border border-gold-200/80 text-gold-800 font-mono text-[10px] font-extrabold">LANGKAH 01</span>
                </div>
                <div class="space-y-1.5">
                    <h3 class="text-base font-extrabold text-[#0d1833] group-hover:text-gold-700 transition-colors">Pilih Event</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">Cari event kompetisi yang sedang berlangsung atau scan langsung QR Code panitia.</p>
                </div>
            </div>

            <!-- Step 02 -->
            <div class="rgb-glow-card rounded-3xl p-6 relative overflow-hidden flex flex-col justify-between gap-5 group" data-reveal data-reveal-delay="70">
                <span class="absolute -top-3 right-4 font-mono text-6xl font-black text-[#162750]/[0.04] select-none pointer-events-none group-hover:text-sapphire-500/[0.10] transition-colors">02</span>
                <div class="flex items-center justify-between">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-sapphire-500 to-sapphire-700 text-white flex items-center justify-center text-lg shadow-md shadow-sapphire-500/20 group-hover:scale-105 transition-transform">
                        <i class="fa-solid fa-user-check"></i>
                    </div>
                    <span class="px-2.5 py-1 rounded-full bg-sapphire-50 border border-sapphire-200/80 text-sapphire-800 font-mono text-[10px] font-extrabold">LANGKAH 02</span>
                </div>
                <div class="space-y-1.5">
                    <h3 class="text-base font-extrabold text-[#0d1833] group-hover:text-sapphire-700 transition-colors">Pilih Kandidat</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">Tentukan tim atau peserta favorit Anda sesuai kategori, lalu pilih jumlah suara dukungan.</p>
                </div>
            </div>

            <!-- Step 03 -->
            <div class="rgb-glow-card rounded-3xl p-6 relative overflow-hidden flex flex-col justify-between gap-5 group" data-reveal data-reveal-delay="140">
                <span class="absolute -top-3 right-4 font-mono text-6xl font-black text-[#162750]/[0.04] select-none pointer-events-none group-hover:text-violet-500/[0.10] transition-colors">03</span>
                <div class="flex items-center justify-between">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-[#162750] to-[#0d1833] text-gold-300 flex items-center justify-center text-lg shadow-md shadow-[#162750]/25 group-hover:scale-105 transition-transform">
                        <i class="fa-solid fa-qrcode"></i>
                    </div>
                    <span class="px-2.5 py-1 rounded-full bg-slate-100 border border-slate-200/80 text-[#162750] font-mono text-[10px] font-extrabold">LANGKAH 03</span>
                </div>
                <div class="space-y-1.5">
                    <h3 class="text-base font-extrabold text-[#0d1833] group-hover:text-[#162750] transition-colors">Scan QRIS / Token</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">Selesaikan pembayaran cepat lewat QRIS semua bank &amp; e-wallet (atau masukkan token event gratis).</p>
                </div>
            </div>

            <!-- Step 04 -->
            <div class="rgb-glow-card rounded-3xl p-6 relative overflow-hidden flex flex-col justify-between gap-5 group" data-reveal data-reveal-delay="210">
                <span class="absolute -top-3 right-4 font-mono text-6xl font-black text-[#162750]/[0.04] select-none pointer-events-none group-hover:text-emerald-500/[0.10] transition-colors">04</span>
                <div class="flex items-center justify-between">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-emerald-500 to-emerald-700 text-white flex items-center justify-center text-lg shadow-md shadow-emerald-500/20 group-hover:scale-105 transition-transform">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <span class="px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200/80 text-emerald-800 font-mono text-[10px] font-extrabold">LANGKAH 04</span>
                </div>
                <div class="space-y-1.5">
                    <h3 class="text-base font-extrabold text-[#0d1833] group-hover:text-emerald-700 transition-colors">Suara Tercatat Live</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">Suara langsung terverifikasi otomatis dan naik ke grafik &amp; klasemen secara real-time.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== EXECUTIVE BENTO FEATURE SHOWCASE ==================== -->
    <section class="space-y-9" data-reveal>
        <div class="text-center max-w-2xl mx-auto space-y-2">
            <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-[#162750]/[0.06] border border-[#162750]/10 text-[11px] font-extrabold uppercase tracking-widest text-[#162750]">
                <i class="fa-solid fa-sparkles text-gold-600"></i>
                <span>Keunggulan Ekosistem</span>
            </span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0d1833] tracking-tight">
                Dirancang untuk Event Skala Kecil hingga Nasional
            </h2>
            <p class="text-sm text-slate-500">
                Infrastruktur voting online profesional dengan kombinasi kecepatan, keamanan pembayaran resmi, dan tampilan modern.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            <!-- Big Bento Card 1 (Dark Midnight Navy + Mini QRIS Verification UI) -->
            <div class="lg:col-span-6 surface-dark rounded-3xl p-7 relative overflow-hidden flex flex-col justify-between gap-6 group">
                <div class="absolute inset-x-0 top-0 h-[2px] rgb-hairline opacity-90"></div>
                <div class="absolute -right-12 -top-12 w-52 h-52 rounded-full bg-gold-400/15 blur-3xl pointer-events-none"></div>
                <div class="absolute -left-10 -bottom-14 w-52 h-52 rounded-full bg-sapphire-500/20 blur-3xl pointer-events-none"></div>

                <div class="space-y-3 relative z-10">
                    <div class="flex items-center justify-between gap-3">
                        <span class="w-11 h-11 rounded-2xl bg-gold-400/20 border border-gold-300/30 text-gold-300 flex items-center justify-center text-base">
                            <i class="fa-solid fa-qrcode"></i>
                        </span>
                        <span class="px-3 py-1 rounded-full bg-white/10 border border-white/15 text-[11px] font-bold text-gold-200">Quick Vote Tanpa Login</span>
                    </div>
                    <h3 class="text-xl font-extrabold text-white tracking-tight">Pembayaran QRIS Instan &amp; Otomatis</h3>
                    <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                        Terintegrasi langsung dengan payment gateway resmi untuk semua bank &amp; e-wallet. Begitu pemilih selesai scan, suara langsung diverifikasi dan masuk ke klasemen.
                    </p>
                </div>

                <!-- Embedded Mini Live Transaction Preview UI -->
                <div class="relative z-10 rounded-2xl bg-white/[0.07] border border-white/12 p-4 backdrop-blur-sm space-y-3">
                    <div class="flex items-center justify-between text-[11px]">
                        <span class="font-bold text-white/80 inline-flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                            QRIS Terkonfirmasi Otomatis
                        </span>
                        <span class="font-mono text-gold-300 font-bold">Real-Time</span>
                    </div>
                    <div class="flex items-center justify-between gap-3 p-3 rounded-xl bg-[#0b1429]/80 border border-white/10">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-9 h-9 rounded-xl bg-emerald-500/20 text-emerald-300 flex items-center justify-center text-sm flex-shrink-0">
                                <i class="fa-solid fa-circle-check"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs font-extrabold text-white truncate">Dukungan Suara Masuk</p>
                                <p class="text-[11px] text-slate-400 truncate">Pembayaran QRIS &bull; Terverifikasi</p>
                            </div>
                        </div>
                        <div class="text-right font-mono flex-shrink-0">
                            <span class="text-xs font-extrabold text-emerald-400 block">+25 Suara</span>
                            <span class="text-[10px] text-slate-400">Sah</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Big Bento Card 2 (Clean Executive White + Mini Live Leaderboard & Podium UI) -->
            <div class="lg:col-span-6 rgb-glow-card rounded-3xl p-7 bg-gradient-to-br from-white via-white to-gold-50/60 flex flex-col justify-between gap-6">
                <div class="space-y-3">
                    <div class="flex items-center justify-between gap-3">
                        <span class="w-11 h-11 rounded-2xl bg-gradient-to-br from-gold-400 to-gold-600 text-white flex items-center justify-center text-base shadow-md shadow-gold-500/20">
                            <i class="fa-solid fa-trophy"></i>
                        </span>
                        <div class="flex items-center gap-1.5">
                            <span class="px-2.5 py-1 rounded-full bg-gold-100/90 text-gold-900 text-[10px] font-extrabold">Auto-Update</span>
                            <span class="px-2.5 py-1 rounded-full bg-sapphire-100/90 text-sapphire-900 text-[10px] font-extrabold">Multi-Kategori</span>
                        </div>
                    </div>
                    <h3 class="text-xl font-extrabold text-[#0d1833] tracking-tight">Hasil Live Real-Time &amp; Podium Juara</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Grafik perbandingan suara, filter per kategori lomba, serta pengumuman otomatis <strong>Juara Terfavorit &amp; Podium 1, 2, 3</strong> tepat saat voting berakhir.
                    </p>
                </div>

                <!-- Embedded Mini Live Leaderboard Preview UI -->
                <div class="rounded-2xl bg-slate-50/90 border border-slate-200/80 p-4 space-y-2.5">
                    <div class="space-y-1">
                        <div class="flex items-center justify-between text-[11px] font-bold">
                            <span class="text-[#0d1833] inline-flex items-center gap-1.5">
                                <i class="fa-solid fa-crown text-gold-500 text-[10px]"></i>
                                <span>#1 Juara Terfavorit</span>
                            </span>
                            <span class="font-mono text-gold-700 font-extrabold">52%</span>
                        </div>
                        <div class="h-2 w-full rounded-full bg-slate-200/80 overflow-hidden">
                            <div class="h-full w-[52%] rounded-full bg-gradient-to-r from-gold-400 to-gold-600"></div>
                        </div>
                    </div>
                    <div class="space-y-1">
                        <div class="flex items-center justify-between text-[11px] font-bold">
                            <span class="text-slate-700">#2 Peringkat Kedua</span>
                            <span class="font-mono text-sapphire-700 font-extrabold">31%</span>
                        </div>
                        <div class="h-2 w-full rounded-full bg-slate-200/80 overflow-hidden">
                            <div class="h-full w-[31%] rounded-full bg-gradient-to-r from-sapphire-500 to-sapphire-700"></div>
                        </div>
                    </div>
                    <div class="space-y-1">
                        <div class="flex items-center justify-between text-[11px] font-bold">
                            <span class="text-slate-600">#3 Peringkat Ketiga</span>
                            <span class="font-mono text-emerald-700 font-extrabold">17%</span>
                        </div>
                        <div class="h-2 w-full rounded-full bg-slate-200/80 overflow-hidden">
                            <div class="h-full w-[17%] rounded-full bg-gradient-to-r from-emerald-500 to-emerald-600"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Compact Bento Card 3 -->
            <div class="lg:col-span-4 rgb-glow-card rounded-3xl p-6 flex flex-col justify-between gap-4 group">
                <div class="space-y-3">
                    <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-sapphire-500 to-sapphire-700 text-white flex items-center justify-center text-base shadow-md shadow-sapphire-500/20 group-hover:scale-105 transition-transform">
                        <i class="fa-solid fa-wand-magic-sparkles"></i>
                    </div>
                    <h3 class="text-base font-extrabold text-[#0d1833]">Studio Poster &amp; QR per Tim</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Generate poster &amp; barcode QR Code khusus untuk tiap kandidat lengkap dengan link langsung ke modal vote tim tersebut.
                    </p>
                </div>
                <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] font-bold text-sapphire-700">
                    <span>Siap Cetak &amp; Bagikan</span>
                    <i class="fa-solid fa-qrcode opacity-75"></i>
                </div>
            </div>

            <!-- Compact Bento Card 4 -->
            <div class="lg:col-span-4 rgb-glow-card rounded-3xl p-6 flex flex-col justify-between gap-4 group">
                <div class="space-y-3">
                    <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-emerald-500 to-emerald-700 text-white flex items-center justify-center text-base shadow-md shadow-emerald-500/20 group-hover:scale-105 transition-transform">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <h3 class="text-base font-extrabold text-[#0d1833]">Keamanan &amp; Audit Transparan</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Setiap transaksi tercatat dengan ID unik, verifikasi server-to-server, proteksi anti-bot, dan bukti invoice PNG resmi.
                    </p>
                </div>
                <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] font-bold text-emerald-700">
                    <span>Invoice PNG per Transaksi</span>
                    <i class="fa-solid fa-file-shield opacity-75"></i>
                </div>
            </div>

            <!-- Compact Bento Card 5 -->
            <div class="lg:col-span-4 rgb-glow-card rounded-3xl p-6 flex flex-col justify-between gap-4 group">
                <div class="space-y-3">
                    <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-violet-500 to-indigo-700 text-white flex items-center justify-center text-base shadow-md shadow-violet-500/20 group-hover:scale-105 transition-transform">
                        <i class="fa-solid fa-file-export"></i>
                    </div>
                    <h3 class="text-base font-extrabold text-[#0d1833]">Panel Panitia &amp; Ekspor Laporan</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Akun monitor khusus panitia event, rekap suara otomatis, serta ekspor hasil ke Excel dan cetak laporan PDF sekali klik.
                    </p>
                </div>
                <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] font-bold text-violet-700">
                    <span>Excel &amp; Cetak PDF</span>
                    <i class="fa-solid fa-chart-pie opacity-75"></i>
                </div>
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
                    <article class="rgb-glow-card rounded-3xl overflow-hidden flex flex-col group" data-reveal data-reveal-delay="{{ ($idx % 3) * 80 }}">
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

    <!-- ==================== ORGANIZER CTA BANNER (EXECUTIVE MIDNIGHT NAVY) ==================== -->
    <section data-reveal>
        <div class="rounded-[2.25rem] p-8 sm:p-12 bg-gradient-to-br from-[#0d1833] via-[#162750] to-[#1e3875] text-white border border-gold-400/25 shadow-2xl relative overflow-hidden">
            <div class="absolute inset-x-0 top-0 h-[3px] rgb-hairline"></div>
            <div class="absolute -top-24 -right-24 w-72 h-72 rounded-full bg-gold-400/15 blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-24 -left-16 w-72 h-72 rounded-full bg-sapphire-500/20 blur-3xl pointer-events-none"></div>

            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-8 relative z-10">
                <div class="space-y-3 max-w-2xl">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold bg-white/10 text-gold-200 border border-gold-300/30">
                        <i class="fa-solid fa-handshake text-gold-300"></i>
                        <span>Solusi Penyelenggara Event</span>
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
                        Ingin Menyelenggarakan Pemilihan atau Kompetisi Voting Online?
                    </h2>
                    <p class="text-sm sm:text-base text-slate-300 leading-relaxed">
                        Konsultasikan kebutuhan voting lomba marching band, pemilihan duta, ketua organisasi, ajang penghargaan, atau event instansi Anda bersama tim teknis <strong class="text-white">e-Voters.id</strong>.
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
                    <a href="{{ route('contact') }}" class="px-6 py-3.5 rounded-2xl text-xs sm:text-sm font-bold inline-flex items-center gap-2 bg-white/10 hover:bg-white/20 text-white border border-white/20 transition-colors">
                        <span>Informasi Kontak</span>
                        <i class="fa-solid fa-arrow-right text-xs text-gold-300"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection
