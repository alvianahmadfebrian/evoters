@extends('layouts.app')

@section('title', 'Hubungi Kami — eVoters.id')

@section('content')
<div class="space-y-14 pb-16">

    <!-- Header -->
    <section class="text-center max-w-3xl mx-auto space-y-4 pt-4">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold bg-gold-50 text-gold-800 border border-gold-200/80">
            <i class="fa-solid fa-headset text-gold-600"></i>
            <span>Layanan Pelanggan & Kemitraan</span>
        </div>
        <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-slate-950 leading-tight">
            Kontak & Informasi <span class="text-gradient-gold">Resmi Usaha</span>
        </h1>
        <p class="text-sm sm:text-base text-slate-600 max-w-2xl mx-auto leading-relaxed">
            Tim kami siap mendampingi pelaksanaan event pemilihan Anda, membantu kendala transaksi, maupun menjawab pertanyaan kerja sama.
        </p>
    </section>

    <!-- 4 Contact Channels -->
    <section class="max-w-5xl mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6" data-reveal>
        <div class="surface-card surface-card-hover rounded-3xl p-6 flex flex-col justify-between space-y-4">
            <div class="space-y-3">
                <div class="w-11 h-11 rounded-2xl bg-gold-50 border border-gold-200/70 text-gold-700 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-location-dot"></i>
                </div>
                <div>
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Alamat Operasional</span>
                    <h3 class="text-base font-extrabold text-slate-950 mt-0.5">Kantor Resmi</h3>
                </div>
                <p class="text-xs text-slate-600 leading-relaxed">{{ config('company.address') }}</p>
            </div>
            <div class="pt-3 border-t border-slate-100 text-[11px] font-bold text-emerald-700 flex items-center gap-1.5">
                <i class="fa-solid fa-circle-check text-emerald-600"></i>
                <span>Domisili Terverifikasi</span>
            </div>
        </div>

        <div class="surface-card surface-card-hover rounded-3xl p-6 flex flex-col justify-between space-y-4">
            <div class="space-y-3">
                <div class="w-11 h-11 rounded-2xl bg-emerald-50 border border-emerald-200/70 text-emerald-600 flex items-center justify-center text-lg">
                    <i class="fa-brands fa-whatsapp"></i>
                </div>
                <div>
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Telepon & Chat</span>
                    <h3 class="text-base font-extrabold text-slate-950 mt-0.5">WhatsApp CS</h3>
                </div>
                <p class="text-sm font-extrabold text-slate-900">{{ config('company.phone') }}</p>
                <p class="text-xs text-slate-500 leading-relaxed">Respon cepat untuk bantuan tiket voting dan konsultasi event.</p>
            </div>
            <div class="pt-3 border-t border-slate-100">
                <a href="https://wa.me/{{ config('company.whatsapp') }}" target="_blank" rel="noopener noreferrer" class="text-xs font-bold text-gold-700 hover:text-gold-800 inline-flex items-center gap-1.5">
                    <span>Kirim Pesan</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>
        </div>

        <div class="surface-card surface-card-hover rounded-3xl p-6 flex flex-col justify-between space-y-4">
            <div class="space-y-3">
                <div class="w-11 h-11 rounded-2xl bg-sapphire-50 border border-sapphire-200/70 text-sapphire-700 flex items-center justify-center text-lg">
                    <i class="fa-regular fa-envelope"></i>
                </div>
                <div>
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Surat Elektronik</span>
                    <h3 class="text-base font-extrabold text-slate-950 mt-0.5">Email Resmi</h3>
                </div>
                <p class="text-xs font-bold text-slate-800 break-all">{{ config('company.email') }}</p>
                <p class="text-xs text-slate-500 leading-relaxed">Untuk proposal kemitraan, administrasi, dan pengajuan klaim.</p>
            </div>
            <div class="pt-3 border-t border-slate-100">
                <a href="mailto:{{ config('company.email') }}" class="text-xs font-bold text-gold-700 hover:text-gold-800 inline-flex items-center gap-1.5">
                    <span>Tulis Email</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>
        </div>

        <div class="surface-card surface-card-hover rounded-3xl p-6 flex flex-col justify-between space-y-4">
            <div class="space-y-3">
                <div class="w-11 h-11 rounded-2xl bg-slate-100 border border-slate-200/80 text-slate-700 flex items-center justify-center text-lg">
                    <i class="fa-regular fa-clock"></i>
                </div>
                <div>
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Waktu Layanan</span>
                    <h3 class="text-base font-extrabold text-slate-950 mt-0.5">Jam Operasional</h3>
                </div>
                <p class="text-xs font-bold text-slate-800">{{ config('company.hours') }}</p>
                <p class="text-xs text-slate-500 leading-relaxed">Sistem server voting & gerbang QRIS beroperasi otomatis 24/7.</p>
            </div>
            <div class="pt-3 border-t border-slate-100 text-[11px] font-bold text-emerald-700 flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                <span>Server Aktif 24/7</span>
            </div>
        </div>
    </section>

    <!-- Legal Compliance & Quick Connect -->
    <section class="max-w-5xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-8" data-reveal>
        <div class="surface-card rounded-[2rem] p-8 sm:p-10 space-y-6">
            <div class="space-y-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-gold-50 text-gold-800 border border-gold-200/80">
                    <i class="fa-solid fa-building-shield text-gold-600"></i>
                    <span>Kepatuhan & Legalitas</span>
                </span>
                <h2 class="text-2xl font-extrabold text-slate-950">Identitas Resmi Pengelola</h2>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Seluruh layanan <strong>eVoters.id</strong> dioperasikan secara resmi dengan identitas usaha yang telah diverifikasi:
                </p>
            </div>

            <div class="space-y-3">
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/70 flex items-start gap-3">
                    <i class="fa-solid fa-building text-gold-600 mt-0.5"></i>
                    <div>
                        <span class="text-[11px] text-slate-400 font-semibold block">Nama Badan / Pengelola</span>
                        <span class="text-sm font-extrabold text-slate-900">{{ config('company.name') }}</span>
                    </div>
                </div>
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/70 flex items-start gap-3">
                    <i class="fa-solid fa-map-location-dot text-gold-600 mt-0.5"></i>
                    <div>
                        <span class="text-[11px] text-slate-400 font-semibold block">Alamat Terdaftar</span>
                        <span class="text-xs font-bold text-slate-800 leading-relaxed">{{ config('company.address') }}</span>
                    </div>
                </div>
            </div>

            <div class="p-4 rounded-2xl bg-gold-50/80 border border-gold-200/80 text-xs text-gold-900 leading-relaxed flex items-start gap-3">
                <i class="fa-solid fa-shield-halved text-gold-700 mt-0.5"></i>
                <p>
                    <strong>Transparansi Payment Gateway:</strong> Informasi identitas dan kontak usaha ini tersinkronisasi penuh dengan mitra penyelenggara gerbang pembayaran resmi QRIS / iPaymu.
                </p>
            </div>
        </div>

        <div class="surface-dark rounded-[2rem] p-8 sm:p-10 flex flex-col justify-between space-y-6">
            <div class="space-y-3">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-gold-500/15 text-gold-300 border border-gold-400/25">
                    <i class="fa-solid fa-bolt"></i>
                    <span>Bantuan Prioritas</span>
                </span>
                <h2 class="text-2xl font-extrabold text-white">Butuh Bantuan Cepat?</h2>
                <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                    Hubungi tim dukungan pelanggan kami secara langsung melalui WhatsApp resmi untuk penanganan cepat terkait aktivasi event, verifikasi transaksi, atau kemitraan.
                </p>
            </div>

            <div class="space-y-3">
                <a
                    href="https://wa.me/{{ config('company.whatsapp') }}?text=Halo%20Admin%20eVoters.id,%20saya%20membutuhkan%20informasi%20terkait%20platform%20voting."
                    target="_blank"
                    rel="noopener noreferrer"
                    class="btn-gold w-full py-3.5 px-5 rounded-xl text-xs sm:text-sm font-bold flex items-center justify-center gap-2"
                >
                    <i class="fa-brands fa-whatsapp text-base"></i>
                    <span>Chat WhatsApp Sekarang ({{ config('company.phone') }})</span>
                </a>

                <a
                    href="mailto:{{ config('company.email') }}"
                    class="w-full py-3 px-5 rounded-xl bg-white/10 hover:bg-white/15 border border-white/10 text-white text-xs font-bold flex items-center justify-center gap-2 transition-colors"
                >
                    <i class="fa-regular fa-envelope"></i>
                    <span>Kirim Email ke {{ config('company.email') }}</span>
                </a>
            </div>

            <p class="text-[11px] text-slate-400 text-center">
                Rata-rata waktu tanggap pesan WhatsApp kurang dari 15–30 menit pada jam operasional.
            </p>
        </div>
    </section>

</div>
@endsection
