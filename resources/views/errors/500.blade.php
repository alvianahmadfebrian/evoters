@extends('errors.layout')

@section('code', '500')
@section('title', 'Terjadi Gangguan Sementara')
@section('message', 'Sistem sedang mengalami kendala teknis sesaat. Silakan muat ulang halaman ini dalam beberapa detik atau kembali ke beranda e-Voters.id.')

@section('primary_action')
    <button type="button" onclick="window.location.reload()" class="btn btn-primary">Muat Ulang Halaman</button>
@endsection

@section('secondary_action')
    <a href="/" class="btn btn-secondary">Kembali ke Beranda</a>
@endsection
