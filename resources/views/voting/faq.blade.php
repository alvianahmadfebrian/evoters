@extends('layouts.app')

@section('title', 'FAQ Voting Online & Panduan E-Voting QRIS — e-Voters.id')
@section('meta_description', 'Pertanyaan yang sering diajukan tentang cara voting online, pembayaran QRIS, keamanan suara, hasil real-time, dan cara mengadakan event e-voting di e-Voters.id.')
@section('meta_keywords', 'faq voting online, cara voting online, cara buat voting online qris, panduan e-voting, bantuan e-voters.id')

@push('structured_data')
<script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => [
            [
                '@type' => 'Question',
                'name' => 'Bagaimana cara melakukan voting online di e-Voters.id?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Buka halaman event di e-Voters.id, pilih kandidat atau tim favorit, tentukan jumlah suara, lalu selesaikan pembayaran melalui QRIS (atau masukkan kode token untuk event gratis). Suara langsung masuk ke klasemen secara real-time.',
                ],
            ],
            [
                '@type' => 'Question',
                'name' => 'Apakah hasil voting online di e-Voters.id transparan dan real-time?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Ya, setiap suara yang terverifikasi langsung diperbarui secara otomatis pada grafik perbandingan kandidat, klasemen per kategori, dan pengumuman Juara Terfavorit.',
                ],
            ],
            [
                '@type' => 'Question',
                'name' => 'Bagaimana cara panitia mengadakan voting online berbayar untuk lomba atau event?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Panitia dapat menghubungi tim e-Voters.id melalui halaman Kontak untuk pembuatan event, pengelolaan kategori dan kandidat, generator poster QR Code per tim, serta laporan transaksi dan hasil lengkap.',
                ],
            ],
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush

@push('styles')
<style>
    .faq-card[data-open="true"] {
        border-color: rgba(184, 121, 30, 0.45);
        box-shadow: 0 12px 28px -8px rgba(184, 121, 30, 0.12);
    }
    .faq-body {
        display: grid;
        grid-template-rows: 0fr;
        transition: grid-template-rows 0.32s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .faq-card[data-open="true"] .faq-body {
        grid-template-rows: 1fr;
    }
    .faq-body-inner {
        overflow: hidden;
    }
    .faq-card[data-open="true"] .faq-chevron {
        transform: rotate(180deg);
        color: #b8791e;
        background-color: #fbf2dd;
    }
</style>
@endpush

@section('content')
<div class="space-y-12 pb-16">

    <!-- ==================== EXECUTIVE MIDNIGHT NAVY HERO ==================== -->
    <section class="surface-dark rounded-3xl px-6 py-7 sm:px-9 sm:py-9 relative overflow-hidden">
        <div class="absolute inset-x-0 top-0 h-[3px] rgb-hairline"></div>
        <div class="absolute -top-24 -right-20 w-72 h-72 rounded-full bg-gold-400/15 blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-28 -left-16 w-72 h-72 rounded-full bg-sapphire-500/20 blur-3xl pointer-events-none"></div>

        <div class="max-w-3xl mx-auto text-center space-y-3 relative z-10">
            <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-[11px] font-bold bg-white/10 text-gold-200 border border-gold-300/30">
                <i class="fa-regular fa-circle-question text-gold-300"></i>
                <span>Pusat Bantuan Pengguna</span>
            </div>
            <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight text-white leading-tight">
                Pertanyaan yang <span class="text-gold-300">Sering Diajukan</span>
            </h1>
            <p class="text-xs sm:text-sm text-slate-300 max-w-2xl mx-auto leading-relaxed">
                Panduan lengkap mengenai cara voting online, pembayaran QRIS otomatis, keamanan suara, hingga penyelenggaraan event di e-Voters.id.
            </p>
        </div>
    </section>

    @php
        $faqs = [
            [
                'q' => 'Apa itu platform eVoters.id?',
                'a' => 'eVoters.id adalah sistem pemungutan suara digital (online voting) modern untuk menyelenggarakan pemilihan ketua organisasi/OSIS/BEM, festival musik & marching band, ajang penghargaan, maupun voting korporasi secara cepat, transparan, dan terenkripsi.'
            ],
            [
                'q' => 'Apakah pemilih wajib mendaftar akun terlebih dahulu?',
                'a' => 'Tidak wajib. Pemilih dapat langsung membuka halaman event yang sedang aktif, memilih kandidat favorit, dan menyelesaikan verifikasi (melalui Token, OTP Email, atau QRIS sesuai tipe event) tanpa harus membuat akun terlebih dahulu.'
            ],
            [
                'q' => 'Bagaimana langkah-langkah memberikan suara di eVoters.id?',
                'a' => '1) Buka menu Event Voting dan pilih event yang sedang berlangsung. 2) Klik tombol Pilih pada kandidat favorit Anda. 3) Masukkan nama/email/token atau jumlah dukungan suara sesuai petunjuk. 4) Selesaikan verifikasi atau scan QRIS, dan suara Anda langsung tercatat otomatis di klasemen.'
            ],
            [
                'q' => 'Metode pembayaran apa saja yang didukung pada event berbayar?',
                'a' => 'Kami terintegrasi dengan gerbang QRIS Nasional resmi yang mendukung seluruh aplikasi Mobile Banking (BCA, Livin Mandiri, BRImo, BNI, CIMB, BSI) maupun E-Wallet (GoPay, OVO, DANA, ShopeePay, LinkAja).'
            ],
            [
                'q' => 'Bagaimana jika saldo sudah terpotong tetapi suara belum bertambah?',
                'a' => 'Sistem kami memproses pembayaran secara real-time melalui webhook otomatis dalam hitungan detik. Apabila terjadi keterlambatan jaringan bank, klik tombol Cek Status pada halaman QRIS atau hubungi WhatsApp CS kami dengan melampirkan kode referensi transaksi.'
            ],
            [
                'q' => 'Apakah pilihan suara yang sudah masuk dapat diubah atau dibatalkan?',
                'a' => 'Tidak. Demi menjamin integritas, keadilan, dan keabsahan hasil pemilihan, setiap suara yang telah terverifikasi bersifat final, mutlak, dan tidak dapat diubah kembali.'
            ],
            [
                'q' => 'Bagaimana sistem menjamin keamanan dari kecurangan atau bot?',
                'a' => 'eVoters.id menerapkan enkripsi SSL 256-bit, validasi kode token sekali pakai (single-use), verifikasi OTP unik, serta pencatatan transaksi teraudit secara otomatis di sisi server.'
            ],
        ];
    @endphp

    <!-- Smooth Interactive Accordion -->
    <section class="max-w-3xl mx-auto space-y-3.5" data-reveal>
        @foreach($faqs as $idx => $item)
            <div class="faq-card surface-card rounded-2xl transition-all duration-300" data-open="{{ $idx === 0 ? 'true' : 'false' }}">
                <button
                    type="button"
                    onclick="toggleFaq(this)"
                    class="w-full p-5 sm:p-6 text-left flex items-center justify-between gap-4 cursor-pointer"
                >
                    <div class="flex items-center gap-3.5">
                        <span class="w-8 h-8 rounded-xl bg-gold-50 border border-gold-200/80 text-gold-800 text-xs font-extrabold font-mono flex items-center justify-center flex-shrink-0">
                            {{ sprintf('%02d', $idx + 1) }}
                        </span>
                        <span class="text-sm sm:text-base font-extrabold text-slate-900 leading-snug">{{ $item['q'] }}</span>
                    </div>
                    <span class="faq-chevron w-8 h-8 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center flex-shrink-0 transition-all duration-300">
                        <i class="fa-solid fa-chevron-down text-xs"></i>
                    </span>
                </button>
                <div class="faq-body">
                    <div class="faq-body-inner">
                        <div class="px-5 sm:px-6 pb-5 sm:pb-6 pt-0 pl-16 sm:pl-[4.25rem] text-xs sm:text-sm text-slate-600 leading-relaxed">
                            {{ $item['a'] }}
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </section>

    <!-- Support CTA -->
    <section class="max-w-3xl mx-auto" data-reveal>
        <div class="surface-card rounded-3xl p-8 sm:p-10 text-center space-y-4 bg-gradient-to-r from-gold-50/70 via-white to-sapphire-50/50 border-gold-200/70">
            <div class="w-12 h-12 rounded-2xl bg-slate-900 text-gold-400 flex items-center justify-center mx-auto text-lg shadow-sm">
                <i class="fa-solid fa-headset"></i>
            </div>
            <h3 class="text-xl sm:text-2xl font-extrabold text-slate-950">Masih Memiliki Pertanyaan Lain?</h3>
            <p class="text-xs sm:text-sm text-slate-600 max-w-lg mx-auto leading-relaxed">
                Tim layanan teknis kami siap membantu menjawab pertanyaan Anda melalui WhatsApp maupun saluran email resmi.
            </p>
            <div class="pt-1 flex flex-wrap justify-center gap-3">
                <a href="https://wa.me/{{ config('company.whatsapp') }}" target="_blank" rel="noopener noreferrer" class="btn-gold py-3 px-6 rounded-xl text-xs sm:text-sm font-bold inline-flex items-center gap-2">
                    <i class="fa-brands fa-whatsapp text-sm"></i>
                    <span>Hubungi WhatsApp CS</span>
                </a>
                <a href="{{ route('contact') }}" class="btn-soft py-3 px-6 rounded-xl text-xs sm:text-sm font-bold inline-flex items-center gap-2">
                    <i class="fa-regular fa-envelope"></i>
                    <span>Halaman Kontak</span>
                </a>
            </div>
        </div>
    </section>

</div>
@endsection

@section('scripts')
<script>
function toggleFaq(btn) {
    const card = btn.closest('.faq-card');
    const isOpen = card.getAttribute('data-open') === 'true';
    document.querySelectorAll('.faq-card').forEach(el => el.setAttribute('data-open', 'false'));
    if (!isOpen) {
        card.setAttribute('data-open', 'true');
    }
}
</script>
@endsection
