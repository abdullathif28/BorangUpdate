@extends('layouts.admin')
@section('title', 'Sampah Peserta')
@section('page-title', 'Sampah Peserta')
@section('page-subtitle', '')

@section('content')

@include('components.pelatihan-selector', ['allPelatihan' => $allPelatihan, 'pelatihan' => $pelatihan])
@php $kunci = $pelatihan?->terkunci(); @endphp
<div class="kepala"><div><h2>{{ $peserta->count() }} peserta dihapus</h2><p>Tidak muncul di penilaian, rekapitulasi, maupun cetakan. Nilainya masih tersimpan.</p></div><a class="tmb besar" href="{{ route('peserta.index') }}">Kembali ke Data Peserta</a></div>
<div class="papan">
@if($peserta->isEmpty())<p class="kosong">Sampah kosong.</p>@else
<table class="tbl kartu">
    <thead><tr><th>Nama</th><th>Asal pimpinan</th><th>No. HP</th><th class="ang">Rata-rata</th><th>Dihapus</th><th></th></tr></thead>
    <tbody>
    @foreach($peserta as $p)
        @php $rata = $p->averageRaportScore(); @endphp
        <tr>
            <td>{{ $p->nama }}</td>
            <td data-l="Asal pimpinan">{{ $p->asal_pimpinan }}</td>
            <td data-l="No. HP">{{ $p->nomor_hp ?: '-' }}</td>
            <td data-l="Rata-rata" class="ang">{{ $rata > 0 ? $rata : '-' }}</td>
            <td data-l="Dihapus">{{ $p->deleted_at->timezone('Asia/Jakarta')->format('d/m/Y') }}</td>
            <td class="aksi-sel"><div class="aksi">
                @unless($kunci)
                <form method="POST" action="{{ route('peserta.pulihkan', $p->id) }}">@csrf @method('PATCH')<button class="tmb utama">Pulihkan</button></form>
                <form method="POST" action="{{ route('peserta.selamanya', $p->id) }}" data-konfirmasi="Hapus {{ $p->nama }} selamanya?" data-isi="Data diri dan semua nilainya hilang dan tidak bisa dikembalikan." data-ya="Hapus selamanya" data-bahaya>@csrf @method('DELETE')<button class="tmb hapus">Hapus selamanya</button></form>
                @endunless
            </div></td>
        </tr>
    @endforeach
    </tbody>
</table>
@endif
</div>
@endsection
