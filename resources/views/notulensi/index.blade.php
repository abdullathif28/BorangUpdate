@extends('layouts.admin')
@section('title', 'Notulensi')
@section('page-title', 'Notulensi')
@section('page-subtitle', '')

@section('content')

@include('components.pelatihan-selector', ['allPelatihan' => $allPelatihan ?? collect(), 'pelatihan' => $pelatihan ?? null])
@if(empty($pelatihan))
<p class="kosong">Pilih pelatihan dulu untuk melihat notulensinya.</p>
@else
<div class="kepala"><h2>{{ $notulensi->total() }} notulensi</h2><a class="tmb utama besar" href="{{ route('notulensi.create') }}">Tambah notulensi</a></div>
<div class="papan">
@if($notulensi->isEmpty())<p class="kosong">Belum ada notulensi untuk pelatihan ini.</p>@else
<table class="tbl kartu">
    <thead><tr><th>Materi</th><th>Pengampu</th><th>Tanggal</th><th class="ang">Peserta</th><th></th></tr></thead>
    <tbody>
    @foreach($notulensi as $n)
        <tr>
            <td>{{ $n->materi->nama_materi ?? 'Materi sudah dihapus' }}</td>
            <td data-l="Pengampu">{{ $n->pengampu }}</td>
            <td data-l="Tanggal">{{ $n->tanggal ? \Carbon\Carbon::parse($n->tanggal)->locale('id')->translatedFormat('j F Y') : '-' }}</td>
            <td data-l="Peserta" class="ang">{{ $n->jumlah_peserta }}</td>
            <td class="aksi-sel"><div class="aksi">
                <a class="tmb" href="{{ route('notulensi.show', $n->id) }}">Buka</a>
                <a class="tmb" href="{{ route('notulensi.exportPdf', $n->id) }}">PDF</a>
                <form method="POST" action="{{ route('notulensi.destroy', $n->id) }}" data-konfirmasi="Hapus notulensi ini?" data-isi="Notulensi yang dihapus tidak bisa dikembalikan." data-ya="Hapus selamanya" data-bahaya>@csrf @method('DELETE')<button class="tmb hapus">Hapus</button></form>
            </div></td>
        </tr>
    @endforeach
    </tbody>
</table>
{{ $notulensi->links('components.halaman') }}
@endif
</div>
@endif
@endsection
