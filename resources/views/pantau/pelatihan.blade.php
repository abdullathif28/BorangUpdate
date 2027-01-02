@extends('layouts.admin')
@section('title', $pelatihan->nama_pelatihan)
@section('page-title', $pelatihan->nama_pelatihan)
@section('page-subtitle', $pelatihan->admin->nama_pimpinan)

@section('content')
@php $angka = fn ($n) => is_null($n) ? '-' : round($n, 1); @endphp
<div class="kepala">
    <div><h2>{{ $peserta->count() }} peserta</h2><p>{{ $pelatihan->penyelenggara }}, {{ $pelatihan->tempat_pelatihan }}, {{ $pelatihan->getTanggalFormatted() }}. Anda hanya bisa melihat dan mengunduh.</p></div>
    <div class="kepala-aksi"><a class="tmb besar" href="{{ route('pantau.daerah', $pelatihan->admin_id) }}">Kembali</a>@if($peserta->isNotEmpty())<a class="tmb besar" href="{{ route('pantau.peringkat', $pelatihan->id) }}">Unduh peringkat (PDF)</a>@endif</div>
</div>
@if($peserta->isEmpty())<div class="papan"><p class="kosong">Belum ada peserta.</p></div>@else
@include('peserta._cetak', ['sisipan' => null])
<div class="papan">
<table class="tbl kartu hasil">
    <thead><tr><th>Nama</th><th class="ang">Pretest</th><th class="ang">Posttest</th><th class="ang">Hafalan</th><th class="ang">Materi</th><th class="ang">Pendalaman</th><th class="ang">Imamah</th><th class="ang">Games</th><th class="ang">Rata-rata</th><th>Predikat</th><th></th></tr></thead>
    <tbody>
    @foreach($peserta as $p)
        @php
            $k = implode(', ', $kurang['peserta'][$p->id] ?? []); $rata = $p->averageRaportScore();
            $nilai = ['Pretest' => $p->pretest, 'Posttest' => $p->posttest, 'Hafalan' => $p->hafalanNilai->isEmpty() ? null : $p->hafalanScore(), 'Materi' => $p->observasiProsesAverage(), 'Pendalaman' => $p->observasiPendalamanAverage(), 'Imamah' => $p->observasiImamahAverage(), 'Games' => $p->observasiGamesAverage()];
        @endphp
        <tr data-kurang="{{ $k }}" data-nama="{{ $p->nama }}" @isset($tahan[$p->id]) data-tahan @endisset>
            <td><label class="pilih-p"><input type="checkbox" form="cetak" name="ids[]" value="{{ $p->id }}" @isset($tahan[$p->id]) disabled @endisset><span>{{ $p->nama }}<span class="sub">{{ $p->asal_pimpinan }}</span></span></label></td>
            @foreach($nilai as $n => $v)<td data-l="{{ $n }}" class="ang">{{ $angka($v) }}</td>@endforeach
            <td data-l="Rata-rata" class="ang"><strong>{{ $rata > 0 ? $rata : '-' }}</strong></td>
            <td data-l="Predikat"><span>@if($rata > 0){{ $p->predikatRaport() }}<span class="sub">{{ $p->keteranganBimbingan() }}</span>@else Belum ada nilai @endif @if($k)<span class="sub belum-l">Belum: {{ $k }}</span>@endif</span></td>
            <td class="aksi-sel"><div class="aksi">@isset($tahan[$p->id])<span class="sub">Belum dibayar</span>@else <a class="tmb" href="{{ route('syahadah.export', $p->id) }}">Syahadah</a><a class="tmb" href="{{ route('raport.export', $p->id) }}">Raport</a> @endisset</div></td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
@push('styles')
<style>
@media(min-width:1151px){.tbl.hasil th,.tbl.hasil td{padding-left:7px;padding-right:7px}.tbl.hasil{font-size:13px}.tbl.hasil th{font-size:12.5px}.hasil .aksi{flex-direction:column;align-items:stretch;gap:5px}.hasil .aksi .tmb{min-height:32px}.hasil td:first-child{min-width:150px}}
</style>
@endpush
@endif
@endsection
