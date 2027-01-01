@extends('layouts.admin')
@section('title', 'Data Peserta')
@section('page-title', 'Data Peserta')
@section('page-subtitle', '')

@section('content')

@include('components.pelatihan-selector', ['allPelatihan' => $allPelatihan, 'pelatihan' => $pelatihan ?? null])
@if(!$pelatihan)
<p class="kosong">Pilih pelatihan dulu untuk melihat pesertanya.</p>
@else
@php $link = $pelatihan->token_pendaftaran ? url('/daftar-peserta?token=' . $pelatihan->token_pendaftaran) : null; $kunci = $pelatihan->terkunci(); @endphp
@if($link && $pelatihan->isAktif())
<section class="papan isi tautan">
    <div>Peserta bisa mendaftar sendiri dengan token <span class="kode" style="font-size:18px">{{ $pelatihan->token_pendaftaran }}</span></div>
    <button type="button" class="tmb" data-salin="{{ $link }}">Salin link pendaftaran</button>
    <a class="tmb" href="{{ $link }}" target="_blank" rel="noopener">Buka formulir</a>
</section>
@endif
<div class="kepala"><h2>{{ $peserta->count() }} peserta</h2>@unless($kunci)<a class="tmb utama besar" href="{{ route('peserta.create') }}">Tambah peserta</a>@endunless</div>
<div class="papan">
@if($peserta->isEmpty())<p class="kosong">Belum ada peserta. Bagikan link pendaftaran, atau tambahkan sendiri.</p>@else
<table class="tbl kartu">
    <thead><tr><th>Nama</th><th>Asal pimpinan</th><th>No. HP</th><th class="ang">Rata-rata</th><th>Predikat</th><th></th></tr></thead>
    <tbody>
    @foreach($peserta as $p)
        @php $rata = $p->averageRaportScore(); @endphp
        <tr>
            <td>{{ $p->nama }}<span class="sub">{{ $p->jenis_kelamin }}</span></td>
            <td data-l="Asal pimpinan">{{ $p->asal_pimpinan }}</td>
            <td data-l="No. HP">{{ $p->nomor_hp ?: '-' }}</td>
            <td data-l="Rata-rata" class="ang">{{ $rata > 0 ? $rata : '-' }}</td>
            <td data-l="Predikat">{{ $rata > 0 ? $p->predikatRaport() . ', ' . $p->keteranganBimbingan() : 'Belum ada nilai' }}</td>
            <td class="aksi-sel"><div class="aksi">
                <a class="tmb" href="{{ route('syahadah.export', $p->id) }}">Syahadah</a>
                <a class="tmb" href="{{ route('raport.export', $p->id) }}">Raport</a>
                @unless($kunci)
                <a class="tmb" href="{{ route('peserta.edit', $p->id) }}">Ubah</a>
                <form method="POST" action="{{ route('peserta.destroy', $p->id) }}" data-konfirmasi="Hapus {{ $p->nama }}?" data-isi="Semua nilainya ikut terhapus dan tidak bisa dikembalikan." data-ya="Hapus selamanya" data-bahaya>@csrf @method('DELETE')<button class="tmb hapus">Hapus</button></form>
                @endunless
            </div></td>
        </tr>
    @endforeach
    </tbody>
</table>
@endif
</div>
@endif
@endsection
