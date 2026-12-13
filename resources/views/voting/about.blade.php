@extends('layouts.app')

@section('title', 'Tentang e-Voters.id — Platform Voting Online & E-Voting Indonesia')
@section('meta_description', 'Kenali e-Voters.id (eVoters), platform voting online dan pemungutan suara digital terpercaya di Indonesia untuk kompetisi, sekolah, dan event resmi dengan hasil real-time.')
@section('meta_keywords', 'tentang e-voters, e-voters.id, platform voting online indonesia, e-voting terpercaya, jasa voting online')

@section('content')
<div class="space-y-12 pb-16">

    <!-- ==================== EXECUTIVE MIDNIGHT NAVY HERO ==================== -->
    <section class="surface-dark rounded-3xl px-6 py-7 sm:px-9 sm:py-9 relative overflow-hidden">
        <div class="absolute inset-x-0 top-0 h-[3px] rgb-hairline"></div>
        <div class="absolute -top-24 -right-20 w-72 h-72 rounded-full bg-gold-400/15 blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-28 -left-16 w-72 h-72 rounded-full bg-sapphire-500/20 blur-3xl pointer-events-none"></div>

        <div class="max-w-3xl mx-auto text-center space-y-3.5 relative z-10">
            <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-[11px] font-bold bg-white/10 text-gold-200 border border-gold-300/30">
                <i class="fa-solid fa-shield-halved text-gold-300"></i>
                <span>Profil &amp; Integritas Platform</span>
            </div>
            <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight text-white leading-tight">
                Membangun Standar Baru <span class="text-gold-300 block sm:inline">Demokrasi Digital</span>
            </h1>
            <p class="text-xs sm:text-sm text-slate-300 max-w-2xl mx-auto leading-relaxed">
                Menghadirkan teknologi voting online yang praktis, terukur, transparan, dan terpercaya bagi institusi pendidikan, komunitas, serta penyelenggara kompetisi di Indonesia.
            </p>

            <div class="pt-2 flex flex-wrap items-center justify-center gap-2">
                <span class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/[0.08] border border-white/10 text-xs font-bold text-white">
                    <i class="fa-solid fa-bolt text-gold-300"></i>100% Real-Time
                </span>
                <span class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/[0.08] border border-white/10 text-xs font-bold text-white">
                    <i class="fa-solid fa-qrcode text-emerald-300"></i>QRIS Nasional Resmi
                </span>
                <span class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/[0.08] border border-white/10 text-xs font-bold text-white">
                    <i class="fa-solid fa-lock text-sapphire-300"></i>Audit Transparan
                </span>
                <span class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/[0.08] border border-white/10 text-xs font-bold text-white">
                    <i class="fa-solid fa-server text-violet-300"></i>Uptime 24/7
                </span>
            </div>
        </div>
    </section>

    <!-- ==================== OVERVIEW + 4 CORE PILLARS ==================== -->
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch" data-reveal>
        <!-- Left (7 cols): Story -->
        <div class="lg:col-span-7 rgb-glow-card rounded-[2rem] p-8 sm:p-10 flex flex-col justify-between space-y-6 relative overflow-hidden">
            <div class="space-y-4">
                <span class="inline-flex items-center gap-2 text-[11px] font-extrabold uppercase tracking-widest text-gold-700">
                    <span class="w-6 h-0.5 bg-gold-500 rounded-full"></span>
                    <span>Mengenal e-Voters.id</span>
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0d1833] tracking-tight">
                    Apa Itu <span class="text-gradient-gold">e-Voters.id</span>?
                </h2>
                <div class="space-y-4 text-sm sm:text-[15px] text-slate-600 leading-relaxed">
                    <p>
                        <strong class="text-[#0d1833]">e-Voters.id</strong> adalah platform voting online dan pemungutan suara digital modern yang dirancang khusus untuk mendigitalisasi proses pemilihan dan apresiasi publik secara cepat, aman, serta akuntabel.
                    </p>
                    <p>
                        Kami memudahkan organisasi, sekolah, universitas, komunitas marching band, hingga perusahaan dalam menyelenggarakan voting — mulai dari distribusi token unik sekali pakai, pemantauan grafik klasemen secara <em>real-time</em>, generator QR Code per tim, hingga pembayaran dukungan terintegrasi berstandar QRIS Nasional.
                    </p>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center gap-3">
                <a href="{{ route('events.list') }}" class="btn-navy px-5 py-2.5 rounded-xl text-xs font-bold inline-flex items-center gap-2">
                    <span>Jelajahi Event Aktif</span>
                    <i class="fa-solid fa-arrow-right text-[10px] text-gold-300"></i>
                </a>
                <a href="{{ route('contact') }}" class="btn-soft px-5 py-2.5 rounded-xl text-xs font-bold inline-flex items-center gap-2">
                    <i class="fa-solid fa-headset text-gold-600"></i>
                    <span>Hubungi Tim Kami</span>
                </a>
            </div>
        </div>

        <!-- Right (5 cols): 2x2 Pillar Cards -->
        <div class="lg:col-span-5 grid grid-cols-2 gap-4">
            <div class="rgb-glow-card rounded-3xl p-5 flex flex-col justify-between gap-4">
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-gold-400 to-gold-600 text-white flex items-center justify-center text-base shadow-md shadow-gold-500/20">
                    <i class="fa-solid fa-gauge-high"></i>
                </div>
                <div>
                    <h3 class="text-sm font-extrabold text-[#0d1833]">Cepat &amp; Ringan</h3>
                    <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">Dioptimalkan untuk akses ribuan pemilih serentak via HP.</p>
                </div>
            </div>

            <div class="rgb-glow-card rounded-3xl p-5 flex flex-col justify-between gap-4">
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-sapphire-500 to-sapphire-700 text-white flex items-center justify-center text-base shadow-md shadow-sapphire-500/20">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <div>
                    <h3 class="text-sm font-extrabold text-[#0d1833]">Anti-Manipulasi</h3>
                    <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">Verifikasi server-to-server menjamin setiap suara sah.</p>
                </div>
            </div>

            <div class="rgb-glow-card rounded-3xl p-5 flex flex-col justify-between gap-4">
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-emerald-500 to-emerald-700 text-white flex items-center justify-center text-base shadow-md shadow-emerald-500/20">
                    <i class="fa-solid fa-chart-pie"></i>
                </div>
                <div>
                    <h3 class="text-sm font-extrabold text-[#0d1833]">Transparan</h3>
                    <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">Grafik live, persentase, dan podium juara otomatis.</p>
                </div>
            </div>

            <div class="rgb-glow-card rounded-3xl p-5 flex flex-col justify-between gap-4">
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-violet-500 to-indigo-700 text-white flex items-center justify-center text-base shadow-md shadow-violet-500/20">
                    <i class="fa-solid fa-leaf"></i>
                </div>
                <div>
                    <h3 class="text-sm font-extrabold text-[#0d1833]">100% Paperless</h3>
                    <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">Hemat biaya cetak surat suara &amp; ramah lingkungan.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== VISION & MISSION CONTRAST SPLIT ==================== -->
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch" data-reveal>
        <!-- Visi (Midnight Navy) -->
        <div class="lg:col-span-5 surface-dark rounded-[2rem] p-8 sm:p-10 relative overflow-hidden flex flex-col justify-between gap-6">
            <div class="absolute inset-x-0 top-0 h-[2px] rgb-hairline opacity-90"></div>
            <div class="absolute -right-14 -bottom-14 w-52 h-52 rounded-full bg-gold-400/15 blur-3xl pointer-events-none"></div>

            <div class="space-y-4 relative z-10">
                <div class="w-12 h-12 rounded-2xl bg-gold-400/20 border border-gold-300/30 text-gold-300 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-compass"></i>
                </div>
                <span class="text-[11px] font-extrabold uppercase tracking-widest text-gold-300 block">Visi Utama</span>
                <h3 class="text-2xl font-extrabold text-white leading-snug">Pionir E-Voting Berintegritas Nasional</h3>
                <p class="text-sm text-slate-300 leading-relaxed">
                    Menjadikan <strong class="text-white">e-Voters.id</strong> sebagai platform rujukan utama pelaksanaan pemungutan suara digital skala nasional yang menjamin keabsahan data, kerahasiaan pemilih, serta mengeliminasi potensi manipulasi secara sistemik.
                </p>
            </div>

            <div class="relative z-10 pt-4 border-t border-white/10 flex items-center gap-2 text-xs font-bold text-gold-200">
                <i class="fa-solid fa-award text-gold-400"></i>
                <span>Dipercaya oleh sekolah, komunitas, dan penyelenggara event.</span>
            </div>
        </div>

        <!-- Misi (Crisp White RGB Glow Card) -->
        <div class="lg:col-span-7 rgb-glow-card rounded-[2rem] p-8 sm:p-10 flex flex-col justify-between space-y-6">
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-sapphire-500 to-sapphire-700 text-white flex items-center justify-center text-lg shadow-md shadow-sapphire-500/20">
                        <i class="fa-solid fa-bullseye"></i>
                    </div>
                    <span class="px-3 py-1 rounded-full bg-sapphire-50 border border-sapphire-200/80 text-sapphire-800 text-[10px] font-extrabold uppercase tracking-widest">Misi Strategis</span>
                </div>
                <h3 class="text-2xl font-extrabold text-[#0d1833]">Fokus &amp; Komitmen Layanan</h3>

                <ul class="space-y-3.5 text-sm text-slate-600 pt-1">
                    <li class="flex items-start gap-3.5 p-3.5 rounded-2xl bg-slate-50/90 border border-slate-200/70">
                        <span class="w-6 h-6 rounded-lg bg-gold-500 text-white flex items-center justify-center flex-shrink-0 mt-0.5 text-[11px] font-bold">
                            <i class="fa-solid fa-check"></i>
                        </span>
                        <span class="leading-relaxed">Merancang antarmuka (UI/UX) intuitif yang nyaman diakses oleh seluruh lapisan usia dan perangkat smartphone maupun desktop.</span>
                    </li>
                    <li class="flex items-start gap-3.5 p-3.5 rounded-2xl bg-slate-50/90 border border-slate-200/70">
                        <span class="w-6 h-6 rounded-lg bg-sapphire-600 text-white flex items-center justify-center flex-shrink-0 mt-0.5 text-[11px] font-bold">
                            <i class="fa-solid fa-check"></i>
                        </span>
                        <span class="leading-relaxed">Menerapkan enkripsi data serta audit transaksi ketat dengan bukti invoice resmi untuk menjaga validitas setiap suara.</span>
                    </li>
                    <li class="flex items-start gap-3.5 p-3.5 rounded-2xl bg-slate-50/90 border border-slate-200/70">
                        <span class="w-6 h-6 rounded-lg bg-emerald-600 text-white flex items-center justify-center flex-shrink-0 mt-0.5 text-[11px] font-bold">
                            <i class="fa-solid fa-check"></i>
                        </span>
                        <span class="leading-relaxed">Mendorong efisiensi biaya dan kelestarian lingkungan melalui transformasi surat suara nir-kertas (paperless) berstandar modern.</span>
                    </li>
                </ul>
            </div>
        </div>
    </section>

    <!-- ==================== FOUNDER SPOTLIGHT CARD ==================== -->
    <section data-reveal>
        <div class="rgb-glow-card rounded-[2.25rem] overflow-hidden p-8 sm:p-12 bg-gradient-to-br from-white via-white to-gold-50/50 relative">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 lg:gap-12 items-center">
                <!-- Portrait -->
                <div class="md:col-span-5 flex justify-center">
                    <div class="relative">
                        <div class="absolute -inset-2 rounded-[2rem] rgb-hairline opacity-35 blur-md pointer-events-none"></div>
                        <div class="relative w-64 h-80 sm:w-72 sm:h-96 rounded-[1.75rem] overflow-hidden shadow-2xl border-4 border-white bg-slate-100">
                            <img src="{{ asset('images/owner_profile.jpg') }}" alt="Aries Mulyono — Founder e-Voters.id" loading="lazy" decoding="async" class="w-full h-full object-cover">
                            <div class="absolute inset-x-0 bottom-0 p-4 bg-gradient-to-t from-[#0d1833]/90 via-[#0d1833]/40 to-transparent text-white">
                                <p class="text-sm font-extrabold">Aries Mulyono</p>
                                <p class="text-[11px] text-gold-300 font-semibold">Founder &amp; Initiator e-Voters.id</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bio -->
                <div class="md:col-span-7 space-y-5">
                    <div class="space-y-2.5">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold uppercase tracking-wider bg-[#162750] text-gold-300">
                                <i class="fa-solid fa-user-tie text-[10px]"></i>
                                <span>Founder &amp; Initiator</span>
                            </span>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-gold-50 text-gold-800 border border-gold-200/80">
                                Event Organizer &amp; Music Consultant
                            </span>
                        </div>
                        <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0d1833] tracking-tight">Aries Mulyono</h2>
                    </div>

                    <blockquote class="pl-4 border-l-4 border-gold-500 text-sm sm:text-base font-semibold text-[#162750] italic">
                        "Penghitungan suara yang objektif, cepat, dan bebas intervensi adalah fondasi kepercayaan di setiap kompetisi dan pemilihan."
                    </blockquote>

                    <div class="space-y-3.5 text-sm sm:text-[15px] text-slate-600 leading-relaxed">
                        <p>
                            Aries Mulyono adalah pendiri sekaligus pemilik <strong class="text-[#0d1833]">e-Voters.id</strong>. Selain aktif mengembangkan ekosistem digital ini, beliau berpengalaman luas di bidang manajemen penyelenggaraan acara (<em>event organizer</em>), konsultan musik, serta dikenal sebagai penggiat aktif komunitas marching band dan musik tanah air.
                        </p>
                        <p>
                            Berangkat dari kebutuhan nyata di lapangan akan penghitungan suara yang objektif dan transparan, beliau menginisiasi e-Voters.id untuk menghadirkan solusi pemungutan suara digital yang aman, praktis, dan kredibel bagi berbagai institusi di Indonesia.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection
