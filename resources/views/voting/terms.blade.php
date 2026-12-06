@extends('layouts.app')

@section('title', 'Syarat & Ketentuan Penggunaan — eVoters.id')

@section('content')
<div class="space-y-10 pb-16">

    <!-- Header -->
    <section class="text-center max-w-3xl mx-auto space-y-4 pt-4">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold bg-gold-50 text-gold-800 border border-gold-200/80">
            <i class="fa-solid fa-scale-balanced text-gold-600"></i>
            <span>Dokumen Legal & Kepatuhan</span>
        </div>
        <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-slate-950 leading-tight">
            Syarat & <span class="text-gradient-gold">Ketentuan Penggunaan</span>
        </h1>
        <p class="text-sm sm:text-base text-slate-600 max-w-2xl mx-auto leading-relaxed">
            Mohon pelajari ketentuan penggunaan layanan pemungutan suara elektronik <strong>eVoters.id</strong> di bawah ini secara saksama.
        </p>
        <p class="text-xs font-semibold text-slate-400">Pembaruan Terakhir: {{ date('d F Y') }}</p>
    </section>

    <!-- Legal Document Body -->
    <section class="max-w-4xl mx-auto" data-reveal>
        <div class="surface-card rounded-[2rem] p-7 sm:p-12 space-y-8 text-sm sm:text-[15px] text-slate-600 leading-relaxed">

            <div class="space-y-3">
                <h2 class="text-lg sm:text-xl font-extrabold text-slate-950 flex items-center gap-3">
                    <span class="w-8 h-8 rounded-xl bg-gold-50 border border-gold-200/80 text-gold-800 text-xs font-extrabold font-mono flex items-center justify-center flex-shrink-0">01</span>
                    <span>Definisi & Ketentuan Umum</span>
                </h2>
                <div class="pl-11 space-y-2.5">
                    <p><strong>1.1. Platform</strong> merujuk pada situs web dan sistem perangkat lunak <strong>eVoters.id</strong> yang dikelola secara sah oleh <strong>{{ config('company.name') }}</strong>.</p>
                    <p><strong>1.2. Penyelenggara</strong> adalah panitia, organisasi, institusi pendidikan, atau badan usaha yang menyelenggarakan kegiatan pemilihan di eVoters.id.</p>
                    <p><strong>1.3. Pemilih (Voter)</strong> adalah individu yang memberikan hak suara pada event aktif di platform ini.</p>
                    <p><strong>1.4.</strong> Dengan mengakses atau menggunakan layanan eVoters.id, pengguna menyatakan telah membaca, memahami, dan menyetujui seluruh isi Syarat & Ketentuan ini.</p>
                </div>
            </div>

            <hr class="border-slate-100">

            <div class="space-y-3">
                <h2 class="text-lg sm:text-xl font-extrabold text-slate-950 flex items-center gap-3">
                    <span class="w-8 h-8 rounded-xl bg-gold-50 border border-gold-200/80 text-gold-800 text-xs font-extrabold font-mono flex items-center justify-center flex-shrink-0">02</span>
                    <span>Mekanisme Pemungutan Suara</span>
                </h2>
                <div class="pl-11 space-y-2.5">
                    <p><strong>2.1. Sifat Final Suara:</strong> Setiap suara yang telah berhasil diverifikasi dan tercatat dalam basis data bersifat final, mutlak, serta tidak dapat diubah atau ditarik kembali.</p>
                    <p><strong>2.2. Akuntabilitas Penghitungan:</strong> Penghitungan suara berlangsung otomatis dan ditampilkan secara real-time maupun sesuai kebijakan publikasi panitia penyelenggara.</p>
                    <p><strong>2.3. Token Privat:</strong> Pada event berbasis token khusus, setiap kode token hanya berlaku untuk satu kali pemakaian dan otomatis dinonaktifkan setelah digunakan.</p>
                </div>
            </div>

            <hr class="border-slate-100">

            <div class="space-y-3">
                <h2 class="text-lg sm:text-xl font-extrabold text-slate-950 flex items-center gap-3">
                    <span class="w-8 h-8 rounded-xl bg-gold-50 border border-gold-200/80 text-gold-800 text-xs font-extrabold font-mono flex items-center justify-center flex-shrink-0">03</span>
                    <span>Pembayaran & Transaksi Digital</span>
                </h2>
                <div class="pl-11 space-y-2.5">
                    <p><strong>3.1.</strong> Untuk event berbayar (Paid Voting), transaksi diproses melalui gerbang pembayaran resmi berizin Bank Indonesia (QRIS Nasional / iPaymu).</p>
                    <p><strong>3.2.</strong> Pemilih wajib memastikan kesesuaian nominal pembayaran serta menyelesaikan transaksi sebelum batas waktu kedaluwarsa yang tertera.</p>
                </div>
            </div>

            <hr class="border-slate-100">

            <div class="space-y-3">
                <h2 class="text-lg sm:text-xl font-extrabold text-slate-950 flex items-center gap-3">
                    <span class="w-8 h-8 rounded-xl bg-gold-50 border border-gold-200/80 text-gold-800 text-xs font-extrabold font-mono flex items-center justify-center flex-shrink-0">04</span>
                    <span>Keamanan & Larangan Penyalahgunaan</span>
                </h2>
                <div class="pl-11 space-y-2.5">
                    <p>Pengguna dilarang keras melakukan tindakan berikut:</p>
                    <ul class="list-disc list-inside space-y-1.5">
                        <li>Menggunakan bot otomatis, skrip injeksi, atau alat manipulasi suara dalam bentuk apa pun.</li>
                        <li>Melakukan gangguan jaringan (DDoS) atau percobaan akses tidak sah ke infrastruktur eVoters.id.</li>
                        <li>Mengunggah konten yang melanggar hukum Republik Indonesia, SARA, atau hak kekayaan intelektual pihak ketiga.</li>
                    </ul>
                </div>
            </div>

            <hr class="border-slate-100">

            <div id="privasi" class="space-y-3 scroll-mt-24">
                <h2 class="text-lg sm:text-xl font-extrabold text-slate-950 flex items-center gap-3">
                    <span class="w-8 h-8 rounded-xl bg-gold-50 border border-gold-200/80 text-gold-800 text-xs font-extrabold font-mono flex items-center justify-center flex-shrink-0">05</span>
                    <span>Kebijakan Privasi & Perlindungan Data</span>
                </h2>
                <div class="pl-11 space-y-2.5">
                    <p><strong>5.1. Minimisasi Data:</strong> Kami hanya mengumpulkan data esensial yang dibutuhkan untuk validasi suara dan pencatatan transaksi (seperti nama atau email verifikasi).</p>
                    <p><strong>5.2. Kerahasiaan Data:</strong> Data pribadi pengguna dienkripsi dan tidak pernah diperjualbelikan kepada pihak ketiga mana pun.</p>
                    <p><strong>5.3. Keamanan Finansial:</strong> Kredensial pembayaran perbankan maupun e-wallet diproses langsung oleh gerbang pembayaran berlisensi melalui jalur SSL 256-bit.</p>
                </div>
            </div>

            <hr class="border-slate-100">

            <div class="space-y-3">
                <h2 class="text-lg sm:text-xl font-extrabold text-slate-950 flex items-center gap-3">
                    <span class="w-8 h-8 rounded-xl bg-gold-50 border border-gold-200/80 text-gold-800 text-xs font-extrabold font-mono flex items-center justify-center flex-shrink-0">06</span>
                    <span>Hukum yang Berlaku & Kontak Resmi</span>
                </h2>
                <div class="pl-11 space-y-3">
                    <p>Syarat dan Ketentuan ini tunduk pada hukum Negara Kesatuan Republik Indonesia. Untuk pertanyaan hukum dan layanan resmi, silakan hubungi:</p>
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 text-xs sm:text-sm space-y-1.5">
                        <p><strong class="text-slate-900">Pengelola Resmi:</strong> {{ config('company.name') }}</p>
                        <p><strong class="text-slate-900">Alamat:</strong> {{ config('company.address') }}</p>
                        <p><strong class="text-slate-900">Email:</strong> <a href="mailto:{{ config('company.email') }}" class="text-gold-700 font-semibold hover:underline">{{ config('company.email') }}</a></p>
                        <p><strong class="text-slate-900">WhatsApp:</strong> <a href="https://wa.me/{{ config('company.whatsapp') }}" class="text-gold-700 font-semibold hover:underline">{{ config('company.phone') }}</a></p>
                    </div>
                </div>
            </div>

        </div>
    </section>

</div>
@endsection
