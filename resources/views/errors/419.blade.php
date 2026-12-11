@extends('errors.layout')

@section('code', '419')
@section('title', 'Sesi Halaman Kedaluwarsa')
@section('message', 'Halaman sudah terlalu lama terbuka atau dibuka melalui browser aplikasi (WhatsApp/Instagram). Silakan muat ulang halaman atau buka e-voters.id langsung di Chrome / Safari.')

@section('primary_action')
    <button type="button" onclick="window.location.reload()" class="btn btn-primary">Muat Ulang Halaman</button>
@endsection

@section('secondary_action')
    <a href="/" class="btn btn-secondary">Kembali ke Beranda</a>
@endsection
