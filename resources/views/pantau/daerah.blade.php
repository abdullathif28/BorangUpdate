@extends('layouts.admin')
@section('title', $daerah->nama_pimpinan)
@section('page-title', $daerah->nama_pimpinan)
@section('page-subtitle', $daerah->nama_ketum ? 'Ketua Umum ' . $daerah->nama_ketum : '')

@section('content')
<div class="kepala"><h2>{{ $pelatihan->count() }} pelatihan</h2><a class="tmb besar" href="{{ route('pantau.index') }}">Kembali ke semua daerah</a></div>
@if($pelatihan->isEmpty())<div class="papan"><p class="kosong">Daerah ini belum mendaftarkan pelatihan.</p></div>@else
@include('pantau._pelatihan', ['daftar' => $pelatihan])
@endif
@endsection
