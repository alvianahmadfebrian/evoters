@extends('layouts.app')

@section('title', 'Tentang Kami — eVoters.id')

@section('content')
<div class="space-y-16 pb-16">

    <!-- Hero -->
    <section class="text-center max-w-3xl mx-auto space-y-4 pt-4">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold bg-gold-50 text-gold-800 border border-gold-200/80">
            <i class="fa-solid fa-shield-halved text-gold-600"></i>
            <span>Profil & Integritas Platform</span>
        </div>
        <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-slate-950 leading-tight">
            Membangun Standar Baru <span class="text-gradient-gold">Demokrasi Digital</span>
        </h1>
        <p class="text-sm sm:text-base text-slate-600 max-w-2xl mx-auto leading-relaxed">
            Menghadirkan teknologi pemungutan suara daring yang praktis, terukur, transparan, dan terpercaya bagi institusi, komunitas, serta penyelenggara kompetisi di Indonesia.
        </p>
    </section>

    <!-- About Overview Card -->
    <section class="max-w-5xl mx-auto" data-reveal>
        <div class="surface-card rounded-[2rem] p-8 sm:p-12 relative overflow-hidden">
            <div class="absolute -right-24 -top-24 w-72 h-72 bg-gold-200/20 rounded-full blur-3xl pointer-events-none"></div>
            <div class="max-w-3xl space-y-5 relative z-10">
                <span class="text-xs font-extrabold uppercase tracking-widest text-gold-700">Mengenal eVoters.id</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-950 tracking-tight">
                    Apa Itu <span class="text-gold-700">eVoters.id</span>?
                </h2>
                <div class="space-y-4 text-sm sm:text-base text-slate-600 leading-relaxed">
                    <p>
                        <strong class="text-slate-900">eVoters.id</strong> adalah platform pemungutan suara online modern yang dirancang khusus untuk mendigitalisasi proses pemilihan dan apresiasi publik secara cepat, aman, serta akuntabel.
                    </p>
                    <p>
                        Kami memudahkan berbagai organisasi, sekolah, universitas, komunitas kreatif, hingga perusahaan dalam menyelenggarakan voting — mulai dari distribusi token unik sekali pakai, pemantauan grafik klasemen secara <em>real-time</em>, hingga pembayaran dukungan terintegrasi berstandar QRIS Nasional.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Vision & Mission Split -->
    <section class="max-w-5xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-7" data-reveal>
        <div class="surface-card surface-card-hover rounded-[2rem] p-8 sm:p-10 space-y-4">
            <div class="w-12 h-12 rounded-2xl bg-gold-50 border border-gold-200/80 text-gold-700 flex items-center justify-center text-lg">
                <i class="fa-solid fa-compass"></i>
            </div>
            <span class="text-[11px] font-extrabold uppercase tracking-widest text-gold-700 block">Visi Utama</span>
            <h3 class="text-xl sm:text-2xl font-extrabold text-slate-950">Pionir E-Voting Berintegritas Nasional</h3>
            <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                Menjadikan eVoters.id sebagai platform rujukan utama pelaksanaan pemungutan suara digital skala nasional yang menjamin keabsahan data, kerahasiaan pemilih, serta mengeliminasi potensi manipulasi secara sistemik.
            </p>
        </div>

        <div class="surface-card surface-card-hover rounded-[2rem] p-8 sm:p-10 space-y-4">
            <div class="w-12 h-12 rounded-2xl bg-sapphire-50 border border-sapphire-200/80 text-sapphire-700 flex items-center justify-center text-lg">
                <i class="fa-solid fa-bullseye"></i>
            </div>
            <span class="text-[11px] font-extrabold uppercase tracking-widest text-sapphire-700 block">Misi Strategis</span>
            <h3 class="text-xl sm:text-2xl font-extrabold text-slate-950">Fokus & Komitmen Layanan</h3>
            <ul class="space-y-3 text-sm text-slate-600 pt-1">
                <li class="flex items-start gap-3">
                    <span class="w-5 h-5 rounded-full bg-gold-100 text-gold-700 flex items-center justify-center flex-shrink-0 mt-0.5 text-[10px]">
                        <i class="fa-solid fa-check"></i>
                    </span>
                    <span>Merancang antarmuka (UI/UX) intuitif yang nyaman diakses oleh seluruh lapisan usia dan perangkat.</span>
                </li>
                <li class="flex items-start gap-3">
                    <span class="w-5 h-5 rounded-full bg-gold-100 text-gold-700 flex items-center justify-center flex-shrink-0 mt-0.5 text-[10px]">
                        <i class="fa-solid fa-check"></i>
                    </span>
                    <span>Menerapkan enkripsi data serta audit transaksi ketat untuk menjaga validitas setiap suara.</span>
                </li>
                <li class="flex items-start gap-3">
                    <span class="w-5 h-5 rounded-full bg-gold-100 text-gold-700 flex items-center justify-center flex-shrink-0 mt-0.5 text-[10px]">
                        <i class="fa-solid fa-check"></i>
                    </span>
                    <span>Mendorong efisiensi biaya dan kelestarian lingkungan melalui transformasi surat suara nir-kertas (paperless).</span>
                </li>
            </ul>
        </div>
    </section>

    <!-- Founder Profile -->
    <section class="max-w-5xl mx-auto" data-reveal>
        <div class="surface-card rounded-[2rem] overflow-hidden p-8 sm:p-12">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 lg:gap-12 items-center">
                <div class="md:col-span-5 flex justify-center">
                    <div class="relative w-64 h-80 sm:w-72 sm:h-96 rounded-3xl overflow-hidden shadow-xl border-4 border-white ring-1 ring-slate-200/80 bg-slate-100">
                        <img src="{{ asset('images/owner_profile.jpg') }}" alt="Aries Mulyono — Founder eVoters.id" loading="lazy" decoding="async" class="w-full h-full object-cover">
                    </div>
                </div>

                <div class="md:col-span-7 space-y-5">
                    <div class="space-y-2">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold uppercase tracking-wider bg-gold-50 text-gold-800 border border-gold-200/80">
                            <i class="fa-solid fa-user-tie text-[10px]"></i>
                            <span>Founder & Initiator</span>
                        </span>
                        <h3 class="text-2xl sm:text-3xl font-extrabold text-slate-950 tracking-tight">Aries Mulyono</h3>
                    </div>

                    <div class="space-y-3.5 text-sm sm:text-base text-slate-600 leading-relaxed">
                        <p>
                            Aries Mulyono adalah pendiri sekaligus pemilik <strong class="text-slate-900">eVoters.id</strong>. Selain aktif mengembangkan ekosistem digital ini, beliau berpengalaman luas di bidang manajemen penyelenggaraan acara (<em>event organizer</em>), konsultan musik, serta dikenal sebagai penggiat aktif komunitas marching band dan musik tanah air.
                        </p>
                        <p>
                            Berangkat dari kebutuhan nyata di lapangan akan penghitungan suara yang objektif dan bebas intervensi, beliau menginisiasi eVoters.id untuk menghadirkan solusi pemungutan suara digital yang aman, praktis, transparan, dan kredibel.
                        </p>
                        <p>
                            Melalui inovasi berkelanjutan, eVoters.id berkomitmen memperkuat kepercayaan publik terhadap sistem pemilihan dan apresiasi digital di berbagai institusi Indonesia.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection
