@extends('errors.layout')

@section('code', '429')
@section('title', 'Terlalu Banyak Permintaan')
@section('message', 'Traffic sedang sangat ramai dari jaringan yang sama. Mohon tunggu sekitar 10–30 detik lalu klik Muat Ulang untuk melanjutkan voting Anda.')

@section('primary_action')
    <button type="button" onclick="window.location.reload()" class="btn btn-primary">Coba Lagi Sekarang</button>
@endsection

@section('secondary_action')
    <a href="/" class="btn btn-secondary">Kembali ke Beranda</a>
@endsection
