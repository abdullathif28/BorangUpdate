@extends('layouts.admin')

@section('page-title', 'Imamah dan Kajian')
@section('page-subtitle', 'Setiap indikator bernilai 10 poin')

@section('content')
    @include('penilaian.halaman', ['jenis' => 'imamah', 'daftarItem' => $imamah])
@endsection
