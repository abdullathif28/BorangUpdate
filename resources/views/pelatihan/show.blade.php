@extends('layouts.admin')
@section('title', $pelatihan->nama_pelatihan)
@section('page-title', $pelatihan->nama_pelatihan)
@section('page-subtitle', $pelatihan->penyelenggara)

@section('content')
<div class="kepala">
    <div>{!! $pelatihan->getStatusBadge() !!}</div>
    <div class="aksi">
        <a class="tmb" href="{{ route('pelatihan.index') }}">Kembali</a>
        @if($pelatihan->isAktif() || $pelatihan->isSelesai())
        <a class="tmb" href="{{ route('rekapitulasi.index', ['pelatihan_id' => $pelatihan->id]) }}">Rekapitulasi</a>
        <a class="tmb utama" href="{{ route('peserta.index', ['pelatihan_id' => $pelatihan->id]) }}">{{ $pelatihan->isAktif() ? 'Kelola peserta' : 'Lihat peserta' }}</a>
        @endif
    </div>
</div>
@if($pelatihan->catatan_superadmin)<p class="alert alert-warning">Catatan Super Admin: {{ $pelatihan->catatan_superadmin }}</p>@endif
@include('pelatihan._detail')
@endsection
