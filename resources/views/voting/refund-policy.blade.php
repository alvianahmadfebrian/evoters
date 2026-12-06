@extends('layouts.app')

@section('title', 'Kebijakan Pengembalian Dana (Refund Policy) — eVoters.id')

@section('content')
<div class="space-y-10 pb-16">

    <!-- Header -->
    <section class="text-center max-w-3xl mx-auto space-y-4 pt-4">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold bg-gold-50 text-gold-800 border border-gold-200/80">
            <i class="fa-solid fa-receipt text-gold-600"></i>
            <span>Kepatuhan Transaksi Digital</span>
        </div>
        <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-slate-950 leading-tight">
            Kebijakan <span class="text-gradient-gold">Pengembalian Dana</span>
        </h1>
        <p class="text-sm sm:text-base text-slate-600 max-w-2xl mx-auto leading-relaxed">
            Ketentuan transparan mengenai kriteria, prosedur pengajuan, serta batas waktu penyelesaian pengembalian dana (refund) pada platform <strong>eVoters.id</strong>.
        </p>
        <p class="text-xs font-semibold text-slate-400">Pembaruan Terakhir: {{ date('d F Y') }}</p>
    </section>

    <!-- Policy Card -->
    <section class="max-w-4xl mx-auto" data-reveal>
        <div class="surface-card rounded-[2rem] p-7 sm:p-12 space-y-8 text-sm sm:text-[15px] text-slate-600 leading-relaxed">

            <div class="space-y-3">
                <h2 class="text-lg sm:text-xl font-extrabold text-slate-950 flex items-center gap-3">
                    <span class="w-8 h-8 rounded-xl bg-gold-50 border border-gold-200/80 text-gold-800 text-xs font-extrabold font-mono flex items-center justify-center flex-shrink-0">01</span>
                    <span>Prinsip Layanan Digital Real-Time</span>
                </h2>
                <div class="pl-11 space-y-2.5">
                    <p>Layanan voting berbayar di <strong>eVoters.id</strong> merupakan layanan digital instan yang langsung dikonversi menjadi perolehan suara sah begitu pembayaran terverifikasi.</p>
                    <p>Oleh sebab itu, secara umum <strong>transaksi yang telah sukses terkonversi menjadi suara sah tidak dapat dibatalkan</strong> demi menjaga independensi dan keabsahan klasemen pemilihan.</p>
                </div>
            </div>

            <hr class="border-slate-100">

            <div class="space-y-3">
                <h2 class="text-lg sm:text-xl font-extrabold text-slate-950 flex items-center gap-3">
                    <span class="w-8 h-8 rounded-xl bg-emerald-50 border border-emerald-200/80 text-emerald-700 text-xs font-extrabold font-mono flex items-center justify-center flex-shrink-0">02</span>
                    <span>Kondisi yang Memenuhi Syarat Refund</span>
                </h2>
                <div class="pl-11 space-y-2.5">
                    <p>Pengajuan pengembalian dana dapat disetujui apabila terbukti terjadi salah satu kondisi berikut:</p>
                    <ul class="list-disc list-inside space-y-1.5">
                        <li><strong>Pembayaran Ganda (Double Charge):</strong> Terjadi pendebitan dua kali pada kode referensi tagihan yang sama akibat gangguan jaringan perbankan.</li>
                        <li><strong>Kegagalan Pencatatan Sistem:</strong> Saldo pemilih terbukti terpotong namun suara gagal tercatat dan tidak dapat dipulihkan dalam waktu 1x24 jam.</li>
                        <li><strong>Pembatalan Resmi Event:</strong> Panitia penyelenggara membatalkan pelaksanaan event secara resmi sebelum periode pemilihan berakhir.</li>
                    </ul>
                </div>
            </div>

            <hr class="border-slate-100">

            <div class="space-y-3">
                <h2 class="text-lg sm:text-xl font-extrabold text-slate-950 flex items-center gap-3">
                    <span class="w-8 h-8 rounded-xl bg-rose-50 border border-rose-200/80 text-rose-600 text-xs font-extrabold font-mono flex items-center justify-center flex-shrink-0">03</span>
                    <span>Kondisi Non-Refundable</span>
                </h2>
                <div class="pl-11 space-y-2">
                    <ul class="list-disc list-inside space-y-1.5">
                        <li>Perubahan keputusan pribadi atau kekeliruan memilih kandidat setelah pembayaran berhasil dilakukan.</li>
                        <li>Event pemungutan suara telah resmi ditutup sesuai jadwal penyelenggara.</li>
                        <li>Terdeteksi pelanggaran terhadap Syarat & Ketentuan keamanan platform.</li>
                    </ul>
                </div>
            </div>

            <hr class="border-slate-100">

            <div class="space-y-3">
                <h2 class="text-lg sm:text-xl font-extrabold text-slate-950 flex items-center gap-3">
                    <span class="w-8 h-8 rounded-xl bg-gold-50 border border-gold-200/80 text-gold-800 text-xs font-extrabold font-mono flex items-center justify-center flex-shrink-0">04</span>
                    <span>Prosedur & SLA Pemrosesan Refund</span>
                </h2>
                <div class="pl-11 space-y-2.5">
                    <p>Permohonan wajib diajukan maksimal <strong>3 x 24 jam</strong> sejak waktu transaksi dengan melampirkan Kode Referensi, bukti mutasi/struk pembayaran, serta nomor rekening/e-wallet tujuan pengembalian.</p>
                    <p>Verifikasi dilakukan dalam <strong>1–2 hari kerja</strong>, dan pencairan dana diproses dalam waktu <strong>3–7 hari kerja</strong> mengikuti kliring perbankan terkait.</p>
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 text-xs sm:text-sm space-y-1.5 mt-3">
                        <p><strong class="text-slate-900">Email Klaim Refund:</strong> <a href="mailto:{{ config('company.email') }}" class="text-gold-700 font-semibold hover:underline">{{ config('company.email') }}</a></p>
                        <p><strong class="text-slate-900">WhatsApp CS:</strong> <a href="https://wa.me/{{ config('company.whatsapp') }}" class="text-gold-700 font-semibold hover:underline">{{ config('company.phone') }}</a> ({{ config('company.hours') }})</p>
                    </div>
                </div>
            </div>

        </div>
    </section>

</div>
@endsection
