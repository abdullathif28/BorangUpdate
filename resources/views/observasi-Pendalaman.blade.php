@extends('layouts.admin')

@section('page-title', 'Pendalaman Materi')
@section('page-subtitle', 'Setiap indikator bernilai 10 poin')

@section('content')
    @include('penilaian.halaman', ['jenis' => 'pendalaman', 'daftarItem' => $materi])
@endsection
