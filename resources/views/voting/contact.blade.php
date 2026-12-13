@extends('layouts.app')

@section('title', 'Hubungi e-Voters.id — Kerja Sama Event & Jasa Voting Online')
@section('meta_description', 'Hubungi tim resmi e-Voters.id untuk kemitraan penyelenggaraan voting online, e-voting lomba berbayar QRIS, pemilihan sekolah, atau layanan bantuan pemilih.')
@section('meta_keywords', 'kontak e-voters.id, jasa voting online, buat voting online lomba, kerja sama e-voting qris')

@section('content')
<div class="space-y-10 pb-16">

    <!-- ==================== EXECUTIVE MIDNIGHT NAVY HERO ==================== -->
    <section class="surface-dark rounded-3xl px-6 py-7 sm:px-9 sm:py-9 relative overflow-hidden">
        <div class="absolute inset-x-0 top-0 h-[3px] rgb-hairline"></div>
        <div class="absolute -top-24 -right-20 w-72 h-72 rounded-full bg-gold-400/15 blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-28 -left-16 w-72 h-72 rounded-full bg-sapphire-500/20 blur-3xl pointer-events-none"></div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center relative z-10">
            <div class="lg:col-span-8 space-y-3">
                <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/10 border border-gold-300/30 text-[11px] font-bold text-gold-200">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Layanan Pelanggan &amp; Kemitraan Resmi</span>
                </div>
                <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight text-white leading-tight">
                    Hubungi Tim <span class="text-gold-300">e-Voters.id</span>
                </h1>
                <p class="text-xs sm:text-sm text-slate-300 max-w-2xl leading-relaxed">
                    Siap membantu penyelenggaraan voting online untuk kompetisi, lomba marching band, sekolah, kampus, maupun penanganan cepat transaksi QRIS Anda.
                </p>
            </div>

            <div class="lg:col-span-4 flex flex-col sm:flex-row lg:flex-col gap-3">
                <a
                    href="https://wa.me/{{ config('company.whatsapp') }}?text=Halo%20Tim%20e-Voters.id,%20saya%20ingin%20berkonsultasi%20terkait%20platform%20voting%20online."
                    target="_blank"
                    rel="noopener noreferrer"
                    class="btn-gold py-3.5 px-5 rounded-2xl text-xs sm:text-sm font-bold flex items-center justify-center gap-2.5"
                >
                    <i class="fa-brands fa-whatsapp text-lg"></i>
                    <span>Chat WhatsApp Prioritas</span>
                </a>
                <a
                    href="mailto:{{ config('company.email') }}"
                    class="py-3.5 px-5 rounded-2xl bg-white/10 hover:bg-white/15 border border-white/15 text-white text-xs sm:text-sm font-bold flex items-center justify-center gap-2.5 transition-colors"
                >
                    <i class="fa-regular fa-envelope text-gold-300"></i>
                    <span>Kirim Email Resmi</span>
                </a>
            </div>
        </div>
    </section>

    <!-- ==================== UNIFIED EXECUTIVE SPLIT CONTACT CARD ==================== -->
    <section class="rounded-[2.25rem] overflow-hidden shadow-2xl shadow-[#162750]/[0.10] border border-[#162750]/10 bg-white grid grid-cols-1 lg:grid-cols-12" data-reveal>

        <!-- LEFT (5 cols): Deep Midnight Navy Official Info Panel -->
        <div class="lg:col-span-5 bg-gradient-to-br from-[#0d1833] via-[#162750] to-[#1d356b] text-white p-7 sm:p-9 relative overflow-hidden flex flex-col justify-between gap-7">
            <div class="absolute -top-20 -right-20 w-64 h-64 rounded-full bg-gold-400/15 blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-24 -left-16 w-64 h-64 rounded-full bg-sapphire-500/20 blur-3xl pointer-events-none"></div>

            <div class="space-y-6 relative z-10">
                <div class="flex items-center justify-between gap-2 pb-4 border-b border-white/10">
                    <div>
                        <span class="text-[10px] font-extrabold uppercase tracking-widest text-gold-300 block">Saluran Resmi</span>
                        <h2 class="text-lg font-extrabold text-white mt-0.5">Informasi Kontak</h2>
                    </div>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-500/20 border border-emerald-400/30 text-emerald-300 text-[10px] font-extrabold">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                        Aktif 24/7
                    </span>
                </div>

                <div class="space-y-3">
                    <!-- WhatsApp -->
                    <div class="flex items-center justify-between gap-3 p-3.5 rounded-2xl bg-white/[0.07] border border-white/10 hover:bg-white/[0.11] transition-colors">
                        <div class="flex items-center gap-3.5 min-w-0">
                            <div class="w-10 h-10 rounded-xl bg-emerald-500/20 border border-emerald-400/30 text-emerald-300 flex items-center justify-center text-base flex-shrink-0">
                                <i class="fa-brands fa-whatsapp"></i>
                            </div>
                            <div class="min-w-0">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">WhatsApp CS</span>
                                <a href="https://wa.me/{{ config('company.whatsapp') }}" target="_blank" rel="noopener noreferrer" class="text-sm font-extrabold text-white hover:text-gold-300 font-mono transition-colors block truncate">
                                    {{ config('company.phone') }}
                                </a>
                            </div>
                        </div>
                        <button type="button" data-copy="{{ config('company.phone') }}" onclick="copyContactValue(this)" title="Salin Nomor" class="w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 text-white/80 hover:text-white flex items-center justify-center transition-colors cursor-pointer flex-shrink-0">
                            <i class="fa-regular fa-copy text-xs"></i>
                        </button>
                    </div>

                    <!-- Email -->
                    <div class="flex items-center justify-between gap-3 p-3.5 rounded-2xl bg-white/[0.07] border border-white/10 hover:bg-white/[0.11] transition-colors">
                        <div class="flex items-center gap-3.5 min-w-0">
                            <div class="w-10 h-10 rounded-xl bg-sapphire-500/25 border border-sapphire-400/30 text-sapphire-200 flex items-center justify-center text-sm flex-shrink-0">
                                <i class="fa-regular fa-envelope"></i>
                            </div>
                            <div class="min-w-0">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Email Resmi</span>
                                <a href="mailto:{{ config('company.email') }}" class="text-xs sm:text-[13px] font-extrabold text-white hover:text-gold-300 transition-colors block truncate">
                                    {{ config('company.email') }}
                                </a>
                            </div>
                        </div>
                        <button type="button" data-copy="{{ config('company.email') }}" onclick="copyContactValue(this)" title="Salin Email" class="w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 text-white/80 hover:text-white flex items-center justify-center transition-colors cursor-pointer flex-shrink-0">
                            <i class="fa-regular fa-copy text-xs"></i>
                        </button>
                    </div>

                    <!-- Hours -->
                    <div class="flex items-center gap-3.5 p-3.5 rounded-2xl bg-white/[0.07] border border-white/10">
                        <div class="w-10 h-10 rounded-xl bg-gold-400/20 border border-gold-300/30 text-gold-300 flex items-center justify-center text-sm flex-shrink-0">
                            <i class="fa-regular fa-clock"></i>
                        </div>
                        <div class="min-w-0">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Jam Operasional</span>
                            <p class="text-xs sm:text-[13px] font-extrabold text-white">{{ config('company.hours') }}</p>
                            <p class="text-[11px] text-slate-300">Server voting &amp; QRIS otomatis 24/7.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Legal & Address Footer inside Dark Panel -->
            <div class="relative z-10 pt-5 border-t border-white/10 space-y-3">
                <div class="flex items-start gap-3">
                    <i class="fa-solid fa-location-dot text-gold-400 mt-1 flex-shrink-0"></i>
                    <div class="text-xs leading-relaxed">
                        <span class="font-extrabold text-white block">{{ config('company.name') }}</span>
                        <span class="text-slate-300">{{ config('company.address') }}</span>
                    </div>
                </div>
                <div class="flex items-center gap-2 px-3 py-2 rounded-xl bg-gold-400/15 border border-gold-300/25 text-[11px] text-gold-200 font-semibold">
                    <i class="fa-solid fa-shield-halved text-gold-300 flex-shrink-0"></i>
                    <span>Domisili &amp; identitas usaha terverifikasi resmi QRIS / iPaymu.</span>
                </div>
            </div>
        </div>

        <!-- RIGHT (7 cols): Crisp Pure White Interactive Form -->
        <div class="lg:col-span-7 p-7 sm:p-10 flex flex-col justify-between space-y-6 bg-white">
            <div class="space-y-6">
                <div class="space-y-1.5 pb-4 border-b border-slate-100">
                    <span class="text-[11px] font-extrabold uppercase tracking-widest text-gold-700">Konsultasi &amp; Bantuan Cepat</span>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-[#0d1833] tracking-tight">Kirim Pesan Langsung ke Tim Kami</h2>
                    <p class="text-xs sm:text-sm text-slate-500">Pilih topik keperluan Anda, isi detail singkat, dan kirim langsung ke WhatsApp resmi kami.</p>
                </div>

                <!-- Topic Selector Pills -->
                <div class="space-y-2">
                    <label class="block text-xs font-extrabold text-[#162750]">Topik Keperluan</label>
                    <div id="contact-topic-pills" class="flex flex-wrap gap-2">
                        <button type="button" data-topic="Konsultasi Event Voting Online" onclick="selectContactTopic(this)" class="contact-topic-btn px-3.5 py-2 rounded-xl text-xs font-bold bg-[#162750] text-white shadow-xs transition-all cursor-pointer">
                            <i class="fa-solid fa-trophy mr-1.5 text-gold-300"></i>Konsultasi Event Voting
                        </button>
                        <button type="button" data-topic="Bantuan Transaksi QRIS" onclick="selectContactTopic(this)" class="contact-topic-btn px-3.5 py-2 rounded-xl text-xs font-bold bg-slate-100 hover:bg-slate-200/80 text-slate-700 transition-all cursor-pointer">
                            <i class="fa-solid fa-qrcode mr-1.5 text-emerald-600"></i>Bantuan Transaksi QRIS
                        </button>
                        <button type="button" data-topic="Kerja Sama & Kemitraan" onclick="selectContactTopic(this)" class="contact-topic-btn px-3.5 py-2 rounded-xl text-xs font-bold bg-slate-100 hover:bg-slate-200/80 text-slate-700 transition-all cursor-pointer">
                            <i class="fa-solid fa-handshake mr-1.5 text-sapphire-600"></i>Kerja Sama &amp; Kemitraan
                        </button>
                    </div>
                </div>

                <form id="quick-wa-form" onsubmit="sendQuickWhatsApp(event)" class="space-y-4">
                    <input type="hidden" id="wa-topic" value="Konsultasi Event Voting Online">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label for="wa-name" class="block text-xs font-bold text-slate-700">Nama Lengkap <span class="text-rose-500">*</span></label>
                            <input
                                id="wa-name"
                                type="text"
                                required
                                placeholder="Contoh: Budi Santoso"
                                class="input-modern w-full px-4 py-3 rounded-xl text-sm"
                            >
                        </div>
                        <div class="space-y-1.5">
                            <label for="wa-org" class="block text-xs font-bold text-slate-700">Instansi / Nama Event <span class="text-slate-400 font-normal">(opsional)</span></label>
                            <input
                                id="wa-org"
                                type="text"
                                placeholder="Contoh: Panitia Lomba / Sekolah"
                                class="input-modern w-full px-4 py-3 rounded-xl text-sm"
                            >
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label for="wa-message" class="block text-xs font-bold text-slate-700">Pesan atau Detail Kebutuhan <span class="text-rose-500">*</span></label>
                        <textarea
                            id="wa-message"
                            rows="5"
                            required
                            placeholder="Tuliskan rencana jadwal event, perkiraan jumlah kandidat, atau kendala transaksi (beserta nomor referensi EV-VOTE-...)..."
                            class="input-modern w-full px-4 py-3 rounded-xl text-sm resize-none"
                        ></textarea>
                    </div>

                    <div class="pt-2 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <p class="text-[11px] text-slate-400 flex items-center gap-1.5">
                            <i class="fa-solid fa-bolt text-gold-500"></i>
                            <span>Rata-rata respon &lt; 15 menit pada jam operasional.</span>
                        </p>
                        <button type="submit" class="btn-gold px-6 py-3.5 rounded-xl text-xs sm:text-sm font-bold inline-flex items-center justify-center gap-2 cursor-pointer">
                            <i class="fa-brands fa-whatsapp text-base"></i>
                            <span>Kirim via WhatsApp</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

</div>
@endsection

@section('scripts')
<script>
    function selectContactTopic(btn) {
        const topic = btn.dataset.topic || 'Konsultasi Event Voting Online';
        const input = document.getElementById('wa-topic');
        if (input) input.value = topic;

        document.querySelectorAll('.contact-topic-btn').forEach((el) => {
            el.className = 'contact-topic-btn px-3.5 py-2 rounded-xl text-xs font-bold bg-slate-100 hover:bg-slate-200/80 text-slate-700 transition-all cursor-pointer';
        });
        btn.className = 'contact-topic-btn px-3.5 py-2 rounded-xl text-xs font-bold bg-[#162750] text-white shadow-xs transition-all cursor-pointer';
    }

    function sendQuickWhatsApp(e) {
        e.preventDefault();
        const topic = document.getElementById('wa-topic')?.value || 'Konsultasi Event Voting Online';
        const name = (document.getElementById('wa-name')?.value || '').trim();
        const org = (document.getElementById('wa-org')?.value || '').trim();
        const msg = (document.getElementById('wa-message')?.value || '').trim();

        const lines = [
            `Halo Tim e-Voters.id,`,
            ``,
            `*Topik:* ${topic}`,
            `*Nama:* ${name}`,
            org ? `*Instansi/Event:* ${org}` : null,
            `*Pesan:* ${msg}`,
        ].filter((line) => line !== null);

        const waUrl = `https://wa.me/{{ config('company.whatsapp') }}?text=${encodeURIComponent(lines.join('\n'))}`;
        window.open(waUrl, '_blank', 'noopener,noreferrer');
    }

    function copyContactValue(btn) {
        const val = btn.dataset.copy || '';
        if (!val || !navigator.clipboard) return;
        navigator.clipboard.writeText(val).then(() => {
            if (window.showAppToast) {
                window.showAppToast(`${val} berhasil disalin!`, 'success');
            }
        });
    }
</script>
@endsection
