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
<div class="kepala"><h2>{{ $peserta->count() }} peserta</h2><div class="kepala-aksi">@if($sampah)<a class="tmb besar" href="{{ route('peserta.sampah') }}">Sampah ({{ $sampah }})</a>@endif @unless($kunci)<a class="tmb utama besar" href="{{ route('peserta.create') }}">Tambah peserta</a>@endunless</div></div>
@if($peserta->isNotEmpty())
@include('peserta._cetak', ['sisipan' => $ganda->isEmpty() ? null : new Illuminate\Support\HtmlString('<p class="alert alert-warning">' . $ganda->count() . ' peserta namanya sama dan mungkin terdaftar dua kali. Periksa yang bertanda "Mungkin ganda", lalu hapus yang tidak dipakai.</p>')])
@endif
<div class="papan">
@if($peserta->isEmpty())<p class="kosong">Belum ada peserta. Bagikan link pendaftaran, atau tambahkan sendiri.</p>@else
<table class="tbl kartu">
    <thead><tr><th>Nama</th><th>Asal pimpinan</th><th>No. HP</th><th class="ang">Rata-rata</th><th>Predikat</th><th></th></tr></thead>
    <tbody>
    @foreach($peserta as $p)
        @php $rata = $p->averageRaportScore(); @endphp
        @php $k = implode(', ', $kurang['peserta'][$p->id] ?? []); @endphp
        <tr data-kurang="{{ $k }}" data-nama="{{ $p->nama }}" @isset($tahan[$p->id]) data-tahan @endisset>
            <td><label class="pilih-p"><input type="checkbox" form="cetak" name="ids[]" value="{{ $p->id }}" @isset($tahan[$p->id]) disabled @endisset><span>{{ $p->nama }}<span class="sub">{{ $p->jenis_kelamin }}</span>@if($ganda->has($p->id))<span class="badge bg-warning">Mungkin ganda</span>@endif</span></label></td>
            <td data-l="Asal pimpinan">{{ $p->asal_pimpinan }}</td>
            <td data-l="No. HP">{{ $p->nomor_hp ?: '-' }}</td>
            <td data-l="Rata-rata" class="ang">{{ $rata > 0 ? $rata : '-' }}</td>
            <td data-l="Predikat"><span>{{ $rata > 0 ? $p->predikatRaport() . ', ' . $p->keteranganBimbingan() : 'Belum ada nilai' }}@if($k)<span class="sub belum-l">Belum: {{ $k }}</span>@endif</span></td>
            <td class="aksi-sel"><div class="aksi">
                @isset($tahan[$p->id])<span class="sub">Belum dibayar</span>@else <a class="tmb" href="{{ route('syahadah.export', $p->id) }}" @if($k) data-konfirmasi="Nilai {{ $p->nama }} belum lengkap" data-isi="Belum ada: {{ $k }}. Syahadah tetap bisa diunduh, tetapi rata-rata dan predikatnya bisa berubah setelah nilainya dilengkapi." data-ya="Tetap unduh" @endif>Syahadah</a>
                <a class="tmb" href="{{ route('raport.export', $p->id) }}" @if($k) data-konfirmasi="Nilai {{ $p->nama }} belum lengkap" data-isi="Belum ada: {{ $k }}. Raport tetap bisa diunduh, tetapi rata-rata dan predikatnya bisa berubah setelah nilainya dilengkapi." data-ya="Tetap unduh" @endif>Raport</a> @endisset
                @unless($kunci)
                <a class="tmb" href="{{ route('peserta.edit', $p->id) }}">Ubah</a>
                <form method="POST" action="{{ route('peserta.destroy', $p->id) }}" data-konfirmasi="Hapus {{ $p->nama }}?" data-isi="Dipindahkan ke Sampah bersama nilainya, dan masih bisa dipulihkan." data-ya="Hapus" data-bahaya>@csrf @method('DELETE')<button class="tmb hapus">Hapus</button></form>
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
