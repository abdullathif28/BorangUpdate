@extends('layouts.admin')
@section('title', 'Daftar Pelatihan')
@section('page-title', 'Daftar Pelatihan')
@section('page-subtitle', '')

@section('content')

<div class="kepala"><p>Halaman penilaian dan peserta menampilkan pelatihan yang terakhir Anda buka.</p><a class="tmb utama besar" href="{{ route('pelatihan.create') }}">Daftarkan pelatihan</a></div>
<div class="papan">
@if($pelatihan->isEmpty())
    <p class="kosong">Belum ada pelatihan. Daftarkan pelatihan pertama Anda lewat tombol di atas.</p>
@else
<table class="tbl kartu">
    <thead><tr><th>Pelatihan</th><th>Tanggal</th><th class="ang">Peserta</th><th>Token</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @foreach($pelatihan as $p)
        <tr>
            <td>{{ $p->nama_pelatihan }}<span class="sub">{{ $p->penyelenggara }}, {{ $p->tempat_pelatihan }}</span></td>
            <td data-l="Tanggal">{{ $p->getTanggalShort() }}</td>
            <td data-l="Peserta" class="ang">{{ $p->pesertas->count() }}</td>
            <td data-l="Token"><span class="kode">{{ $p->token_pendaftaran ?: '-' }}</span></td>
            <td data-l="Status">{!! $p->getStatusBadge() !!}</td>
            <td class="aksi-sel"><div class="aksi">
                @if($p->isAktif() || $p->isSelesai())
                <a class="tmb {{ $p->isAktif() ? 'utama' : '' }}" href="{{ route('peserta.index', ['pelatihan_id' => $p->id]) }}">{{ $p->isAktif() ? 'Kelola' : 'Lihat peserta' }}</a>
                @endif
                <a class="tmb" href="{{ route('pelatihan.show', $p->id) }}">Detail</a>
                @unless($p->terkunci())
                <form method="POST" action="{{ route('pelatihan.destroy', $p->id) }}" data-konfirmasi="Hapus {{ $p->nama_pelatihan }}?" data-isi="Pelatihan ini punya {{ $p->pesertas->count() }} peserta. Data yang dihapus tidak bisa dikembalikan." data-ya="Hapus selamanya" data-bahaya>@csrf @method('DELETE')<button class="tmb hapus">Hapus</button></form>
                @endunless
            </div></td>
        </tr>
    @endforeach
    </tbody>
</table>
@endif
</div>
@endsection
