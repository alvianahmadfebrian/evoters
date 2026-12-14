<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light only">
    <meta name="supported-color-schemes" content="light">
    <meta name="theme-color" content="#162750">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin — eVoters.id')</title>

    <link rel="icon" href="/images/favicon-icon.png?v=20261214" type="image/png">
    <link rel="shortcut icon" href="/images/favicon-icon.png?v=20261214" type="image/png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"></noscript>
    @stack('styles')
</head>
<body class="bg-[#f3f6fb] text-slate-900 min-h-screen antialiased">

    @php
        $cmsUser = auth()->user();
        $isSuperAdmin = $cmsUser && $cmsUser->isAdmin();
        $isEventAdmin = $cmsUser && $cmsUser->isEventAdmin();
        $assignedEvent = $isEventAdmin ? $cmsUser->event : null;

        $nameParts = preg_split('/\s+/', trim($cmsUser->name ?? 'AD'));
        $initials = strtoupper(
            count($nameParts) >= 2
                ? substr($nameParts[0], 0, 1) . substr($nameParts[1], 0, 1)
                : substr($cmsUser->name ?? 'AD', 0, 2)
        );
    @endphp

    <!-- Mobile Backdrop -->
    <div id="cms-sidebar-backdrop" onclick="toggleCmsSidebar()" class="fixed inset-0 bg-slate-950/50 z-40 hidden lg:hidden"></div>

    <div class="flex min-h-screen">
        <!-- Brand-Colored Sidebar (Deep Executive Midnight Navy matching e-Voters.id) -->
        <aside id="cms-sidebar" class="fixed lg:sticky top-0 inset-y-0 left-0 z-50 w-64 bg-gradient-to-b from-[#111f40] via-[#162750] to-[#0b152c] text-white flex flex-col h-screen -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-out flex-shrink-0 border-r border-white/[0.06] shadow-xl">

            <!-- Brand Logo -->
            <div class="h-20 px-5 flex items-center justify-between lg:justify-center flex-shrink-0">
                <a href="{{ $isEventAdmin ? route('cms.events.show', $cmsUser->event_id) : route('cms.dashboard') }}" class="inline-flex items-center justify-center">
                    <img src="{{ asset('images/logo2-light.png') }}?v=20261207" alt="eVoters.id" decoding="async" class="h-10 w-auto object-contain">
                </a>
                <button type="button" onclick="toggleCmsSidebar()" class="lg:hidden w-8 h-8 rounded-lg text-white/70 hover:text-white hover:bg-white/10 flex items-center justify-center cursor-pointer">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>

            <!-- Navigation -->
            <nav class="flex-grow px-3.5 py-2 space-y-5 overflow-y-auto scrollbar-hide">
                @if($isEventAdmin)
                    @php
                        $isMyEventShow = request()->routeIs('cms.events.show');
                        $isMyEventResults = request()->routeIs('cms.events.results');
                    @endphp

                    <div class="space-y-1">
                        <p class="px-3 text-[10px] font-bold uppercase tracking-wider text-white/45 mb-1.5">Monitor Event</p>

                        <a href="{{ route('cms.events.show', $cmsUser->event_id) }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-[13px] transition-colors {{ $isMyEventShow ? 'bg-white/15 text-white font-semibold shadow-2xs' : 'text-white/75 hover:text-white hover:bg-white/10 font-medium' }}">
                            <i class="fa-solid fa-house w-4 text-center text-xs {{ $isMyEventShow ? 'text-gold-300' : 'text-white/60' }}"></i>
                            <span>Dashboard Event</span>
                        </a>

                        <a href="{{ route('cms.events.results', $cmsUser->event_id) }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-[13px] transition-colors {{ $isMyEventResults ? 'bg-white/15 text-white font-semibold shadow-2xs' : 'text-white/75 hover:text-white hover:bg-white/10 font-medium' }}">
                            <i class="fa-solid fa-chart-simple w-4 text-center text-xs {{ $isMyEventResults ? 'text-gold-300' : 'text-white/60' }}"></i>
                            <span>Hasil Voting</span>
                        </a>
                    </div>
                @else
                    @php
                        $isDashboard = request()->routeIs('cms.dashboard');
                        $isTransactions = request()->routeIs('cms.transactions.*');
                        $isEventsManage = (request()->routeIs('cms.events.*') && !request()->routeIs('cms.events.create')) || request()->routeIs('cms.candidates.*');
                        $isEventsCreate = request()->routeIs('cms.events.create');
                        $isQrGenerator = request()->routeIs('cms.qr.*');
                        $isArticlesManage = request()->routeIs('cms.articles.*') && !request()->routeIs('cms.articles.create');
                        $isArticlesCreate = request()->routeIs('cms.articles.create');
                    @endphp

                    <div class="space-y-1">
                        <p class="px-3 text-[10px] font-bold uppercase tracking-wider text-white/45 mb-1.5">Utama</p>

                        <a href="{{ route('cms.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-[13px] transition-colors {{ $isDashboard ? 'bg-white/15 text-white font-semibold shadow-2xs' : 'text-white/75 hover:text-white hover:bg-white/10 font-medium' }}">
                            <i class="fa-solid fa-house w-4 text-center text-xs {{ $isDashboard ? 'text-gold-300' : 'text-white/60' }}"></i>
                            <span>Dashboard</span>
                        </a>

                        <a href="{{ route('cms.transactions.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-[13px] transition-colors {{ $isTransactions ? 'bg-white/15 text-white font-semibold shadow-2xs' : 'text-white/75 hover:text-white hover:bg-white/10 font-medium' }}">
                            <span class="flex items-center gap-3">
                                <i class="fa-solid fa-receipt w-4 text-center text-xs {{ $isTransactions ? 'text-gold-300' : 'text-white/60' }}"></i>
                                <span>List Transaksi</span>
                            </span>
                            <i class="fa-solid fa-chevron-right text-[10px] text-white/40"></i>
                        </a>
                    </div>

                    <div class="space-y-1">
                        <p class="px-3 text-[10px] font-bold uppercase tracking-wider text-white/45 mb-1.5">Event &amp; Voting</p>

                        <a href="{{ route('cms.events.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-[13px] transition-colors {{ $isEventsManage ? 'bg-white/15 text-white font-semibold shadow-2xs' : 'text-white/75 hover:text-white hover:bg-white/10 font-medium' }}">
                            <span class="flex items-center gap-3">
                                <i class="fa-solid fa-calendar-check w-4 text-center text-xs {{ $isEventsManage ? 'text-gold-300' : 'text-white/60' }}"></i>
                                <span>Kelola Event</span>
                            </span>
                            <i class="fa-solid fa-chevron-right text-[10px] text-white/40"></i>
                        </a>

                        <a href="{{ route('cms.events.create') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-[13px] transition-colors {{ $isEventsCreate ? 'bg-white/15 text-white font-semibold shadow-2xs' : 'text-white/75 hover:text-white hover:bg-white/10 font-medium' }}">
                            <span class="flex items-center gap-3">
                                <i class="fa-solid fa-circle-plus w-4 text-center text-xs {{ $isEventsCreate ? 'text-gold-300' : 'text-white/60' }}"></i>
                                <span>Buat Event Baru</span>
                            </span>
                            <i class="fa-solid fa-chevron-right text-[10px] text-white/40"></i>
                        </a>

                        <a href="{{ route('cms.qr.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-[13px] transition-colors {{ $isQrGenerator ? 'bg-white/15 text-white font-semibold shadow-2xs' : 'text-white/75 hover:text-white hover:bg-white/10 font-medium' }}">
                            <span class="flex items-center gap-3">
                                <i class="fa-solid fa-qrcode w-4 text-center text-xs {{ $isQrGenerator ? 'text-gold-300' : 'text-white/60' }}"></i>
                                <span>Generator QR Code</span>
                            </span>
                            <i class="fa-solid fa-chevron-right text-[10px] text-white/40"></i>
                        </a>
                    </div>

                    <div class="space-y-1">
                        <p class="px-3 text-[10px] font-bold uppercase tracking-wider text-white/45 mb-1.5">Publikasi &amp; Berita</p>

                        <a href="{{ route('cms.articles.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-[13px] transition-colors {{ $isArticlesManage ? 'bg-white/15 text-white font-semibold shadow-2xs' : 'text-white/75 hover:text-white hover:bg-white/10 font-medium' }}">
                            <span class="flex items-center gap-3">
                                <i class="fa-regular fa-newspaper w-4 text-center text-xs {{ $isArticlesManage ? 'text-gold-300' : 'text-white/60' }}"></i>
                                <span>Semua Berita</span>
                            </span>
                            <i class="fa-solid fa-chevron-right text-[10px] text-white/40"></i>
                        </a>

                        <a href="{{ route('cms.articles.create') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-[13px] transition-colors {{ $isArticlesCreate ? 'bg-white/15 text-white font-semibold shadow-2xs' : 'text-white/75 hover:text-white hover:bg-white/10 font-medium' }}">
                            <span class="flex items-center gap-3">
                                <i class="fa-solid fa-pen-nib w-4 text-center text-xs {{ $isArticlesCreate ? 'text-gold-300' : 'text-white/60' }}"></i>
                                <span>Tulis Artikel</span>
                            </span>
                            <i class="fa-solid fa-chevron-right text-[10px] text-white/40"></i>
                        </a>
                    </div>

                    <div class="space-y-1">
                        <p class="px-3 text-[10px] font-bold uppercase tracking-wider text-white/45 mb-1.5">Integrasi &amp; Situs</p>

                        <a href="https://my.ipaymu.com" target="_blank" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-[13px] font-medium text-white/75 hover:text-white hover:bg-white/10 transition-colors">
                            <span class="flex items-center gap-3">
                                <i class="fa-solid fa-wallet w-4 text-center text-xs text-white/60"></i>
                                <span>Portal iPaymu</span>
                            </span>
                            <i class="fa-solid fa-arrow-up-right-from-square text-[10px] text-white/40"></i>
                        </a>

                        <a href="{{ route('home') }}" target="_blank" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-[13px] font-medium text-white/75 hover:text-white hover:bg-white/10 transition-colors">
                            <span class="flex items-center gap-3">
                                <i class="fa-solid fa-globe w-4 text-center text-xs text-white/60"></i>
                                <span>Lihat Website</span>
                            </span>
                            <i class="fa-solid fa-arrow-up-right-from-square text-[10px] text-white/40"></i>
                        </a>
                    </div>
                @endif
            </nav>

            <!-- Bottom Profile Bar -->
            <div class="p-4 border-t border-white/10 flex-shrink-0">
                <div class="flex items-center justify-between gap-2.5">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-9 h-9 rounded-full bg-gold-500/25 border border-gold-400/40 text-gold-200 font-bold text-xs flex items-center justify-center flex-shrink-0">
                            {{ $initials }}
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-semibold text-white truncate">{{ $cmsUser->name ?? 'Admin' }}</p>
                            <p class="text-[11px] text-white/55 truncate">{{ $isEventAdmin ? 'Panitia Event' : 'Administrator' }}</p>
                        </div>
                    </div>

                    <form action="{{ route('logout') }}" method="POST" class="flex-shrink-0">
                        @csrf
                        <button type="submit" title="Keluar" class="w-8 h-8 rounded-lg text-white/60 hover:text-white hover:bg-white/10 flex items-center justify-center transition-colors cursor-pointer">
                            <i class="fa-solid fa-right-from-bracket text-xs"></i>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Workspace -->
        <div class="flex-grow flex flex-col min-w-0">
            <!-- Crisp White Topbar -->
            <header class="h-16 bg-white border-b border-slate-200/80 sticky top-0 z-30 px-4 sm:px-8 flex items-center justify-between gap-4">
                <div class="flex items-center gap-4 min-w-0 flex-grow">
                    <button type="button" onclick="toggleCmsSidebar()" class="lg:hidden w-9 h-9 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50 flex items-center justify-center cursor-pointer flex-shrink-0">
                        <i class="fa-solid fa-bars text-sm"></i>
                    </button>

                    <h1 class="text-sm sm:text-base font-bold text-slate-900 whitespace-nowrap">@yield('page_title', 'Dashboard')</h1>

                    @if($isSuperAdmin)
                        <form action="{{ route('cms.events.index') }}" method="GET" class="hidden md:flex items-center relative max-w-xs w-full ml-2">
                            <i class="fa-solid fa-magnifying-glass text-slate-400 text-xs absolute left-3.5 pointer-events-none"></i>
                            <input
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Cari event..."
                                class="w-full pl-9 pr-4 py-1.5 rounded-full bg-slate-100/90 hover:bg-slate-100 focus:bg-white border border-transparent focus:border-slate-300 text-xs text-slate-800 placeholder:text-slate-400 focus:outline-none transition"
                            >
                        </form>
                    @endif
                </div>

                <div class="flex items-center gap-2.5 flex-shrink-0">
                    @yield('topbar_extra')

                    @if($isSuperAdmin)
                        <a href="{{ route('cms.events.create') }}" class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-gold-50 hover:bg-gold-100 border border-gold-200/90 text-gold-800 text-xs font-bold transition-colors">
                            <i class="fa-solid fa-plus text-[10px]"></i>
                            <span>Event Baru</span>
                        </a>

                        <a href="{{ route('home') }}" target="_blank" title="Buka Situs Publik" class="w-9 h-9 rounded-full hover:bg-slate-100 text-slate-500 hover:text-slate-800 flex items-center justify-center transition-colors">
                            <i class="fa-solid fa-globe text-sm"></i>
                        </a>
                    @endif

                    <div class="w-9 h-9 rounded-full bg-[#162750] text-gold-300 font-bold text-xs flex items-center justify-center select-none" title="{{ $cmsUser->name ?? 'Admin' }}">
                        {{ $initials }}
                    </div>
                </div>
            </header>

            <!-- Content -->
            <main class="flex-grow p-4 sm:p-7 max-w-7xl w-full mx-auto">
                @if(session('success'))
                    <div id="cms-success-alert" data-auto-dismiss class="mb-5 px-4 py-3 rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-800 flex items-center justify-between gap-3 text-xs sm:text-sm font-medium">
                        <span>{{ session('success') }}</span>
                        <button onclick="document.getElementById('cms-success-alert').remove()" class="text-emerald-600 hover:text-emerald-800 p-1 cursor-pointer">
                            <i class="fa-solid fa-xmark text-xs"></i>
                        </button>
                    </div>
                @endif

                @if(session('error'))
                    <div id="cms-session-error-alert" class="mb-5 px-4 py-3 rounded-xl border border-rose-200 bg-rose-50 text-rose-800 flex items-center justify-between gap-3 text-xs sm:text-sm font-medium">
                        <span>{{ session('error') }}</span>
                        <button onclick="document.getElementById('cms-session-error-alert').remove()" class="text-rose-600 hover:text-rose-800 p-1 cursor-pointer">
                            <i class="fa-solid fa-xmark text-xs"></i>
                        </button>
                    </div>
                @endif

                @if($errors->any())
                    <div id="cms-error-alert" class="mb-5 px-4 py-3.5 rounded-xl border border-rose-200 bg-rose-50 text-rose-800 text-xs">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="font-semibold">Terdapat kesalahan input:</p>
                                <ul class="list-disc list-inside space-y-0.5 text-rose-700 mt-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            <button onclick="document.getElementById('cms-error-alert').remove()" class="text-rose-600 hover:text-rose-800 p-1 cursor-pointer">
                                <i class="fa-solid fa-xmark text-xs"></i>
                            </button>
                        </div>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        function toggleCmsSidebar() {
            const sidebar = document.getElementById('cms-sidebar');
            const backdrop = document.getElementById('cms-sidebar-backdrop');
            if (!sidebar || !backdrop) return;
            const isHidden = sidebar.classList.contains('-translate-x-full');
            if (isHidden) {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            }
        }
    </script>

    @yield('scripts')
</body>
</html>
