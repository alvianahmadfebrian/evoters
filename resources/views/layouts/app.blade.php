<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light only">
    <meta name="supported-color-schemes" content="light">
    <meta name="theme-color" content="#ffffff">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $seoTitle = html_entity_decode(trim($__env->yieldContent('title', 'e-Voters.id (eVoters) — Platform E-Voting & Voting Online Terpercaya #1 di Indonesia')), ENT_QUOTES, 'UTF-8');
        $seoDescription = html_entity_decode(trim($__env->yieldContent('meta_description', 'e-Voters.id (eVoters) adalah platform e-voting dan voting online terpercaya di Indonesia untuk kompetisi, marching band, sekolah, kampus, dan event resmi dengan hasil real-time dan pembayaran QRIS otomatis.')), ENT_QUOTES, 'UTF-8');
        $seoKeywords = trim($__env->yieldContent('meta_keywords', 'e-voters, e-voters.id, evoters, evoters.id, voting online, platform voting online, voting online berbayar, voting online qris, polling online, e-voting indonesia, voting digital, voting lomba online, jasa voting online, pemungutan suara online, hasil voting real-time'));
        $seoRobots = trim($__env->yieldContent('meta_robots', 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1'));
        $seoCanonical = trim($__env->yieldContent('canonical', url()->current()));
        $seoOgType = trim($__env->yieldContent('og_type', 'website'));
        $seoOgImage = trim($__env->yieldContent('og_image', asset('images/logo2.png')));
    @endphp

    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDescription }}">
    <meta name="keywords" content="{{ $seoKeywords }}">
    <meta name="author" content="e-Voters.id">
    <meta name="robots" content="{{ $seoRobots }}">
    <link rel="canonical" href="{{ $seoCanonical }}">

    <!-- Open Graph / Social Sharing -->
    <meta property="og:locale" content="id_ID">
    <meta property="og:type" content="{{ $seoOgType }}">
    <meta property="og:site_name" content="e-Voters.id">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:url" content="{{ $seoCanonical }}">
    <meta property="og:image" content="{{ $seoOgImage }}">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDescription }}">
    <meta name="twitter:image" content="{{ $seoOgImage }}">

    <!-- Favicon & App Icons (Shield Emblem Only) -->
    <link rel="icon" href="{{ asset('images/favicon-icon.png') }}?v=20261214" type="image/png">
    <link rel="shortcut icon" href="{{ asset('images/favicon-icon.png') }}?v=20261214" type="image/png">
    <link rel="apple-touch-icon" href="{{ asset('images/favicon-icon.png') }}?v=20261214">

    <!-- Structured Data (JSON-LD): Organization & WebSite Brand Identity -->
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'Organization',
                    '@id' => 'https://e-voters.id/#organization',
                    'name' => 'e-Voters.id',
                    'alternateName' => ['e-Voters', 'eVoters', 'eVoters.id'],
                    'url' => 'https://e-voters.id',
                    'logo' => [
                        '@type' => 'ImageObject',
                        'url' => asset('images/logo2.png'),
                    ],
                    'description' => 'Platform e-voting dan voting online terpercaya di Indonesia dengan penghitungan suara real-time dan pembayaran QRIS resmi.',
                ],
                [
                    '@type' => 'WebSite',
                    '@id' => 'https://e-voters.id/#website',
                    'url' => 'https://e-voters.id',
                    'name' => 'e-Voters.id',
                    'alternateName' => ['e-Voters', 'eVoters', 'eVoters.id'],
                    'inLanguage' => 'id-ID',
                    'publisher' => ['@id' => 'https://e-voters.id/#organization'],
                    'potentialAction' => [
                        '@type' => 'SearchAction',
                        'target' => 'https://e-voters.id/?search={search_term_string}',
                        'query-input' => 'required name=search_term_string',
                    ],
                ],
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
    @stack('structured_data')

    <!-- Google Fonts: Plus Jakarta Sans & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind & App Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- FontAwesome Icons (non-render-blocking) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"></noscript>

    <style>
        /* Smooth Mobile Drawer Animation */
        #mobile-menu {
            max-height: 0;
            opacity: 0;
            overflow: hidden;
            transform: translateY(-6px);
            transition:
                max-height 0.35s cubic-bezier(0.16, 1, 0.3, 1),
                opacity 0.25s ease,
                transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }
        #mobile-menu.is-open {
            max-height: 480px;
            opacity: 1;
            transform: translateY(0);
        }
        .evoters-ad-wrapper:has(ins.adsbygoogle[data-ad-status="unfilled"]) {
            display: none !important;
        }
    </style>

    @if (!request()->routeIs('vote.pay'))
        <!-- Google AdSense -->
        <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-5897300949648850"
             crossorigin="anonymous"></script>
    @endif

    @stack('styles')
</head>
<body class="bg-app-canvas text-slate-900 min-h-screen flex flex-col antialiased selection:bg-gold-200/60 selection:text-gold-900">

    <!-- Subtle Executive Iridescent Top Accent Line -->
    <div class="h-1 w-full rgb-hairline"></div>

    <!-- Sticky Glass Navbar -->
    <header id="main-navbar" class="glass-nav sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-[76px] gap-4">

                <!-- Brand Logo -->
                <a href="{{ route('home') }}" class="flex items-center group focus:outline-none flex-shrink-0">
                    <img
                        src="{{ asset('images/logo2.png') }}?v=20261207"
                        alt="e-Voters.id Logo"
                        decoding="async"
                        class="h-11 sm:h-[50px] w-auto object-contain rounded-lg transition-transform duration-300 group-hover:scale-[1.02]"
                    >
                </a>

                <!-- Desktop Navigation Pills -->
                <nav class="hidden lg:flex items-center bg-[#162750]/[0.04] border border-[#162750]/[0.08] rounded-full p-1 gap-0.5">
                    @php
                        $navLinks = [
                            ['label' => 'Beranda', 'route' => 'home', 'active' => Route::is('home')],
                            ['label' => 'Event Voting', 'route' => 'events.list', 'active' => Route::is('events.list') || Route::is('event.*')],
                            ['label' => 'Berita', 'route' => 'news.index', 'active' => Route::is('news.*')],
                            ['label' => 'Tentang Kami', 'route' => 'about', 'active' => Route::is('about')],
                            ['label' => 'FAQ', 'route' => 'faq', 'active' => Route::is('faq')],
                            ['label' => 'Kontak', 'route' => 'contact', 'active' => Route::is('contact')],
                        ];
                    @endphp

                    @foreach($navLinks as $item)
                        <a
                            href="{{ route($item['route']) }}"
                            class="px-4 py-1.5 rounded-full text-[13px] font-semibold transition-all duration-200 {{ $item['active'] ? 'bg-[#162750] text-white shadow-sm' : 'text-slate-600 hover:text-[#162750] hover:bg-white/80' }}"
                        >
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>

                <!-- Desktop Right Actions -->
                <div class="hidden md:flex items-center gap-2.5 flex-shrink-0">
                    @guest
                        @if(!Route::is('events.list') && !Route::is('event.*'))
                            <a
                                href="{{ route('events.list') }}"
                                class="btn-navy inline-flex items-center gap-2 text-xs font-bold px-4 py-2.5 rounded-full"
                            >
                                <span>Mulai Voting</span>
                                <i class="fa-solid fa-arrow-right text-[10px] text-gold-300"></i>
                            </a>
                        @endif
                    @endguest
                    @auth
                        @if(Auth::user()->canAccessCms())
                            <a
                                href="{{ Auth::user()->isEventAdmin() ? route('cms.events.show', Auth::user()->event_id) : route('cms.dashboard') }}"
                                class="inline-flex items-center gap-1.5 text-xs font-bold text-gold-700 bg-gold-50 hover:bg-gold-100 border border-gold-200/80 px-3.5 py-2 rounded-xl transition-all"
                            >
                                <i class="fa-solid fa-sliders text-[11px]"></i>
                                <span>{{ Auth::user()->isEventAdmin() ? 'Panel Event' : 'Panel CMS' }}</span>
                            </a>
                        @endif

                        <div class="flex items-center gap-2 pl-2 border-l border-slate-200">
                            <div class="inline-flex items-center gap-2 bg-white border border-slate-200/80 py-1.5 pl-2 pr-3 rounded-full shadow-2xs">
                                <span class="w-6 h-6 rounded-full bg-gradient-to-tr from-slate-900 to-gold-600 text-white flex items-center justify-center text-[11px] font-extrabold uppercase">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </span>
                                <span class="text-xs font-bold text-slate-800 max-w-[120px] truncate">{{ Auth::user()->name }}</span>
                            </div>

                            <form action="{{ route('logout') }}" method="POST" class="inline">
                                @csrf
                                <button
                                    type="submit"
                                    title="Keluar Akun"
                                    class="w-9 h-9 rounded-full bg-white hover:bg-rose-50 text-slate-500 hover:text-rose-600 border border-slate-200/80 hover:border-rose-200 flex items-center justify-center transition-all cursor-pointer"
                                >
                                    <i class="fa-solid fa-arrow-right-from-bracket text-xs"></i>
                                </button>
                            </form>
                        </div>
                    @endauth
                </div>

                <!-- Mobile Hamburger Button -->
                <div class="flex lg:hidden items-center gap-2">
                    <button
                        id="mobile-menu-btn"
                        type="button"
                        aria-label="Buka menu navigasi"
                        aria-expanded="false"
                        class="w-10 h-10 rounded-xl bg-white border border-slate-200/90 text-slate-700 hover:text-slate-950 hover:bg-slate-50 flex items-center justify-center shadow-2xs transition-all cursor-pointer"
                    >
                        <i class="fa-solid fa-bars text-lg"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Navigation Drawer -->
        <div id="mobile-menu" class="lg:hidden bg-white/98 backdrop-blur-xl border-t border-slate-200/70">
            <div class="max-w-7xl mx-auto px-4 py-4 space-y-1.5">
                @foreach($navLinks as $item)
                    <a
                        href="{{ route($item['route']) }}"
                        class="flex items-center justify-between px-4 py-2.5 rounded-xl text-sm font-semibold transition-all {{ $item['active'] ? 'bg-[#162750] text-white shadow-xs' : 'text-slate-700 hover:bg-slate-50 hover:text-[#162750]' }}"
                    >
                        <span>{{ $item['label'] }}</span>
                        @if($item['active'])
                            <span class="w-1.5 h-1.5 rounded-full bg-gold-400"></span>
                        @endif
                    </a>
                @endforeach

                @auth
                    <div class="pt-3 mt-2 border-t border-slate-100">
                        @if(Auth::user()->canAccessCms())
                            <a
                                href="{{ Auth::user()->isEventAdmin() ? route('cms.events.show', Auth::user()->event_id) : route('cms.dashboard') }}"
                                class="flex items-center gap-2 px-4 py-2.5 mb-2 rounded-xl text-sm font-bold bg-gold-50 text-gold-800 border border-gold-200/70"
                            >
                                <i class="fa-solid fa-sliders text-xs"></i>
                                <span>{{ Auth::user()->isEventAdmin() ? 'Buka Panel Event' : 'Buka Panel CMS' }}</span>
                            </a>
                        @endif

                        <div class="flex items-center justify-between px-4 py-2.5 bg-slate-50 rounded-xl border border-slate-200/70">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span class="w-7 h-7 rounded-full bg-slate-900 text-white flex items-center justify-center text-xs font-bold uppercase flex-shrink-0">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </span>
                                <span class="text-xs font-bold text-slate-800 truncate">{{ Auth::user()->name }}</span>
                            </div>
                            <form action="{{ route('logout') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="text-xs font-bold text-rose-600 hover:text-rose-700 px-2.5 py-1 rounded-lg hover:bg-rose-50 transition-colors cursor-pointer">
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                @endauth
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow py-8 sm:py-10 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto w-full animate-page-in">

        <!-- Flash Notifications -->
        @if(session('success'))
            <div id="alert-success" data-auto-dismiss class="surface-card mb-6 p-4 rounded-2xl border-emerald-200/90 bg-emerald-50/90 text-emerald-900 flex items-center justify-between gap-3 shadow-sm">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-xl bg-emerald-500/15 text-emerald-600 flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <p class="text-xs sm:text-sm font-semibold">{{ session('success') }}</p>
                </div>
                <button onclick="document.getElementById('alert-success').remove()" class="w-7 h-7 rounded-lg text-emerald-600 hover:bg-emerald-100 flex items-center justify-center transition-colors cursor-pointer">
                    <i class="fa-solid fa-xmark text-xs"></i>
                </button>
            </div>
        @endif

        @if(session('info'))
            <div id="alert-info" data-auto-dismiss class="surface-card mb-6 p-4 rounded-2xl border-gold-200/90 bg-gold-50/90 text-gold-900 flex items-center justify-between gap-3 shadow-sm">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-xl bg-gold-500/15 text-gold-700 flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-circle-info"></i>
                    </div>
                    <p class="text-xs sm:text-sm font-semibold">{{ session('info') }}</p>
                </div>
                <button onclick="document.getElementById('alert-info').remove()" class="w-7 h-7 rounded-lg text-gold-700 hover:bg-gold-100 flex items-center justify-center transition-colors cursor-pointer">
                    <i class="fa-solid fa-xmark text-xs"></i>
                </button>
            </div>
        @endif

        @if($errors->any())
            <div id="alert-error" class="surface-card mb-6 p-4 rounded-2xl border-rose-200/90 bg-rose-50/95 text-rose-900 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-xl bg-rose-500/15 text-rose-600 flex items-center justify-center flex-shrink-0 mt-0.5">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                        </div>
                        <div>
                            <p class="text-xs sm:text-sm font-bold text-rose-900">Mohon periksa kembali input Anda:</p>
                            <ul class="list-disc list-inside text-xs space-y-0.5 text-rose-700 mt-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <button onclick="document.getElementById('alert-error').remove()" class="w-7 h-7 rounded-lg text-rose-600 hover:bg-rose-100 flex items-center justify-center transition-colors cursor-pointer">
                        <i class="fa-solid fa-xmark text-xs"></i>
                    </button>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Executive Midnight Navy Footer -->
    <footer class="mt-auto bg-gradient-to-b from-[#0f1c3b] via-[#132247] to-[#0a1328] text-white relative overflow-hidden">
        <div class="absolute inset-x-0 top-0 h-[2px] bg-gradient-to-r from-transparent via-gold-400/80 to-transparent"></div>
        <div class="absolute -top-24 -right-24 w-72 h-72 rounded-full bg-gold-400/[0.06] blur-3xl pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14 pb-10 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 pb-12 border-b border-white/10">

                <!-- Column 1: Brand & Compliance -->
                <div class="lg:col-span-4 space-y-4">
                    <a href="{{ route('home') }}" class="inline-block">
                        <img
                            src="{{ asset('images/logo2-light.png') }}?v=20261207"
                            alt="e-Voters.id Logo"
                            loading="lazy"
                            decoding="async"
                            class="h-11 w-auto object-contain"
                        >
                    </a>
                    <p class="text-xs sm:text-[13px] text-slate-300 leading-relaxed max-w-sm">
                        Platform voting online &amp; e-voting berintegritas tinggi di Indonesia. Menghadirkan ekosistem pemilihan yang cepat, terenkripsi, akuntabel, dan transparan untuk kompetisi, sekolah, komunitas, maupun korporasi.
                    </p>
                    <div class="inline-flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl bg-white/[0.06] border border-white/10">
                        <span class="w-7 h-7 rounded-lg bg-gold-400/20 text-gold-300 flex items-center justify-center text-xs">
                            <i class="fa-solid fa-building-shield"></i>
                        </span>
                        <div class="text-[11px] leading-tight">
                            <span class="text-slate-400 font-medium block">Dikelola Resmi Oleh</span>
                            <span class="font-bold text-white">{{ config('company.name') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Column 2: Navigasi -->
                <div class="lg:col-span-2 space-y-3.5">
                    <h4 class="text-[11px] font-extrabold uppercase tracking-widest text-gold-300">Platform</h4>
                    <ul class="space-y-2.5 text-[13px] text-slate-300 font-medium">
                        <li><a href="{{ route('home') }}" class="hover:text-gold-300 transition-colors">Beranda Utama</a></li>
                        <li><a href="{{ route('events.list') }}" class="hover:text-gold-300 transition-colors">Daftar Event Voting</a></li>
                        <li><a href="{{ route('news.index') }}" class="hover:text-gold-300 transition-colors">Berita &amp; Edukasi</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-gold-300 transition-colors">Tentang Kami</a></li>
                        <li><a href="{{ route('faq') }}" class="hover:text-gold-300 transition-colors">Pusat Bantuan (FAQ)</a></li>
                    </ul>
                </div>

                <!-- Column 3: Legalitas -->
                <div class="lg:col-span-3 space-y-3.5">
                    <h4 class="text-[11px] font-extrabold uppercase tracking-widest text-gold-300">Legal &amp; Kepatuhan</h4>
                    <ul class="space-y-2.5 text-[13px] text-slate-300 font-medium">
                        <li>
                            <a href="{{ route('terms') }}" class="hover:text-gold-300 transition-colors inline-flex items-center gap-2">
                                <i class="fa-solid fa-scale-balanced text-[11px] text-gold-400 w-4"></i>
                                <span>Syarat &amp; Ketentuan</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('refund') }}" class="hover:text-gold-300 transition-colors inline-flex items-center gap-2">
                                <i class="fa-solid fa-receipt text-[11px] text-gold-400 w-4"></i>
                                <span>Kebijakan Refund</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('terms') }}#privasi" class="hover:text-gold-300 transition-colors inline-flex items-center gap-2">
                                <i class="fa-solid fa-user-shield text-[11px] text-gold-400 w-4"></i>
                                <span>Kebijakan Privasi Data</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('contact') }}" class="hover:text-gold-300 transition-colors inline-flex items-center gap-2">
                                <i class="fa-solid fa-headset text-[11px] text-gold-400 w-4"></i>
                                <span>Hubungi Layanan Resmi</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Column 4: Kontak & Alamat Usaha -->
                <div class="lg:col-span-3 space-y-3.5">
                    <h4 class="text-[11px] font-extrabold uppercase tracking-widest text-gold-300">Kontak &amp; Operasional</h4>
                    <div class="space-y-3 text-xs text-slate-300">
                        <div class="flex items-start gap-2.5">
                            <i class="fa-solid fa-location-dot text-gold-400 mt-1 flex-shrink-0"></i>
                            <span class="leading-relaxed">{{ config('company.address') }}</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <i class="fa-brands fa-whatsapp text-emerald-400 text-sm flex-shrink-0"></i>
                            <a href="https://wa.me/{{ config('company.whatsapp') }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-white hover:text-gold-300 transition-colors">
                                {{ config('company.phone') }}
                            </a>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <i class="fa-regular fa-envelope text-gold-400 flex-shrink-0"></i>
                            <a href="mailto:{{ config('company.email') }}" class="hover:text-gold-300 transition-colors truncate">
                                {{ config('company.email') }}
                            </a>
                        </div>
                        <div class="flex items-center gap-2.5 text-[11px] text-slate-400 pt-0.5">
                            <i class="fa-regular fa-clock text-slate-400 flex-shrink-0"></i>
                            <span>{{ config('company.hours') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Bar -->
            <div class="pt-6 text-center text-xs text-slate-400">
                <p>&copy; {{ date('Y') }} <strong class="font-semibold text-white">e-Voters.id</strong> &mdash; {{ config('company.name') }}. Seluruh hak cipta dilindungi.</p>
            </div>
        </div>
    </footer>

    @stack('modals')

    @yield('scripts')
</body>
</html>
