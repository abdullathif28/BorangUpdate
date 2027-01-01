@extends('layouts.admin')

@section('page-title', 'Games')
@section('page-subtitle', 'Setiap indikator bernilai 10 poin')

@section('content')
    @include('penilaian.halaman', ['jenis' => 'games', 'daftarItem' => $games])
@endsection
