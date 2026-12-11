@extends('errors.layout')

@section('code', '503')
@section('title', 'Sedang Dalam Pemeliharaan')
@section('message', 'e-Voters.id sedang melakukan pembaruan singkat agar layanan tetap cepat dan stabil. Silakan muat ulang halaman ini beberapa saat lagi.')

@section('primary_action')
    <button type="button" onclick="window.location.reload()" class="btn btn-primary">Muat Ulang Halaman</button>
@endsection

@section('secondary_action')
    <a href="/" class="btn btn-secondary">Kembali ke Beranda</a>
@endsection
