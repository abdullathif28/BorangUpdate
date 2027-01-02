@extends('layouts.admin')
@section('title', 'Tagihan')
@section('page-title', 'Tagihan')
@section('page-subtitle', '')

@section('content')
@include('components.salah')
<div class="kepala">
    <div class="aksi" style="padding:0">@foreach([null => 'Semua', 'menunggu' => 'Belum dibayar', 'diperiksa' => 'Menunggu konfirmasi', 'lunas' => 'Lunas', 'batal' => 'Dibatalkan'] as $k => $n)<a class="tmb {{ (string) $status === (string) $k ? 'utama' : '' }}" href="{{ route('bendahara.tagihan', $k ? ['status' => $k] : []) }}">{{ $n }}</a>@endforeach</div>
    <a class="tmb besar" href="{{ route('bendahara.unduh') }}">Unduh laporan (Excel)</a>
</div>
<div class="papan">@if($tagihan->isEmpty())<p class="kosong">Belum ada tagihan.</p>@else
@include('bendahara._tagihan', ['daftar' => $tagihan])
{{ $tagihan->links('components.halaman') }}
@endif</div>
@endsection
