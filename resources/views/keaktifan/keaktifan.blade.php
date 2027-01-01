@extends('layouts.admin')

@section('page-title', 'Observasi Materi')
@section('page-subtitle', 'Setiap indikator bernilai 10 poin')

@section('content')
    @include('penilaian.halaman', ['jenis' => 'materi', 'daftarItem' => $materi])
@endsection
