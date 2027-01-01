@extends('layouts.superadmin')
@section('title', 'Kelola Pelatihan')
@section('page-title', 'Kelola Pelatihan')
@section('page-subtitle', 'Pelatihan yang ditutup otomatis terkunci')

@section('content')

<div class="papan">
@if($pelatihan->isEmpty())<p class="kosong">Belum ada pelatihan.</p>@else
<table class="tbl kartu">
    <thead><tr><th>Pelatihan</th><th>Admin</th><th>Tanggal</th><th class="ang">Peserta</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @foreach($pelatihan as $p)
        <tr>
            <td>{{ $p->nama_pelatihan }}<span class="sub">{{ $p->tempat_pelatihan }}</span></td>
            <td data-l="Admin">{{ $p->admin->nama_pimpinan ?? '-' }}</td>
            <td data-l="Tanggal">{{ $p->getTanggalShort() }}</td>
            <td data-l="Peserta" class="ang">{{ $p->pesertas->count() }}</td>
            <td data-l="Status">{!! $p->getStatusBadge() !!}</td>
            <td class="aksi-sel"><div class="aksi">
                @if($p->status === 'pending')<form method="POST" action="{{ route('superadmin.pelatihan.approve', $p->id) }}" data-konfirmasi="Aktifkan {{ $p->nama_pelatihan }}, {{ $p->penyelenggara }}?" data-isi="Peserta bisa mendaftar dan tim bisa mulai menilai." data-ya="Aktifkan">@csrf @method('PATCH')<button class="tmb utama">Aktifkan</button></form><form method="POST" action="{{ route('superadmin.pelatihan.reject', $p->id) }}" data-konfirmasi="Tolak {{ $p->nama_pelatihan }}, {{ $p->penyelenggara }}?" data-alasan="Alasan penolakan (boleh dikosongkan)" data-ya="Tolak" data-bahaya>@csrf @method('PATCH')<button class="tmb hapus">Tolak</button></form>@elseif($p->status === 'aktif')<form method="POST" action="{{ route('superadmin.pelatihan.tutup', $p->id) }}" data-konfirmasi="Tutup dan kunci {{ $p->nama_pelatihan }}, {{ $p->penyelenggara }}?" data-isi="{{ App\Support\KelengkapanNilai::kalimat($p) }}Nilai dan data peserta tidak bisa diubah lagi sampai pelatihan ini dibuka kembali." data-ya="Tutup dan kunci">@csrf @method('PATCH')<button class="tmb">Tutup</button></form>@else<form method="POST" action="{{ route('superadmin.pelatihan.buka', $p->id) }}" data-konfirmasi="Buka {{ $p->nama_pelatihan }}, {{ $p->penyelenggara }}?" data-isi="Nilainya bisa diubah lagi, dan raport serta syahadahnya ikut berubah. Tutup lagi setelah selesai mengoreksi." data-ya="Buka">@csrf @method('PATCH')<button class="tmb">Buka</button></form>@endif
                <a class="tmb" href="{{ route('superadmin.pelatihan.show', $p->id) }}">Detail</a>
                <form method="POST" action="{{ route('superadmin.pelatihan.destroy', $p->id) }}" data-konfirmasi="Hapus {{ $p->nama_pelatihan }}, {{ $p->penyelenggara }}?" data-isi="Pelatihan ini punya {{ $p->pesertas->count() }} peserta. Data yang dihapus tidak bisa dikembalikan." data-ya="Hapus selamanya" data-bahaya>@csrf @method('DELETE')<button class="tmb hapus">Hapus</button></form>
            </div></td>
        </tr>
    @endforeach
    </tbody>
</table>
{{ $pelatihan->links('components.halaman') }}
@endif
</div>
@endsection
