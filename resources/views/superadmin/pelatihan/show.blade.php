@extends('layouts.superadmin')
@section('title', $pelatihan->nama_pelatihan)
@section('page-title', $pelatihan->nama_pelatihan)
@section('page-subtitle', $pelatihan->penyelenggara)

@section('content')
@php $p = $pelatihan; @endphp
<div class="kepala">
    <div>{!! $p->getStatusBadge() !!}</div>
    <div class="aksi">
        <a class="tmb" href="{{ route('superadmin.pelatihan.index') }}">Kembali</a>
        <a class="tmb" href="{{ route('peserta.index', ['pelatihan_id' => $p->id]) }}">Peserta</a>
        <a class="tmb" href="{{ route('superadmin.pelatihan.edit', $p->id) }}">Ubah data</a>
        @if($p->status === 'pending')<form method="POST" action="{{ route('superadmin.pelatihan.approve', $p->id) }}" data-konfirmasi="Aktifkan {{ $p->nama_pelatihan }}, {{ $p->penyelenggara }}?" data-isi="Peserta bisa mendaftar dan tim bisa mulai menilai." data-ya="Aktifkan">@csrf @method('PATCH')<button class="tmb utama">Aktifkan</button></form><form method="POST" action="{{ route('superadmin.pelatihan.reject', $p->id) }}" data-konfirmasi="Tolak {{ $p->nama_pelatihan }}, {{ $p->penyelenggara }}?" data-alasan="Alasan penolakan (boleh dikosongkan)" data-ya="Tolak" data-bahaya>@csrf @method('PATCH')<button class="tmb hapus">Tolak</button></form>@elseif($p->status === 'aktif')<form method="POST" action="{{ route('superadmin.pelatihan.tutup', $p->id) }}" data-konfirmasi="Tutup dan kunci {{ $p->nama_pelatihan }}, {{ $p->penyelenggara }}?" data-isi="{{ App\Support\KelengkapanNilai::kalimat($p) }}Nilai dan data peserta tidak bisa diubah lagi sampai pelatihan ini dibuka kembali." data-ya="Tutup dan kunci">@csrf @method('PATCH')<button class="tmb">Tutup</button></form>@else<form method="POST" action="{{ route('superadmin.pelatihan.buka', $p->id) }}" data-konfirmasi="Buka {{ $p->nama_pelatihan }}, {{ $p->penyelenggara }}?" data-isi="Nilainya bisa diubah lagi, dan raport serta syahadahnya ikut berubah. Tutup lagi setelah selesai mengoreksi." data-ya="Buka">@csrf @method('PATCH')<button class="tmb">Buka</button></form>@endif
    </div>
</div>
@if($p->catatan_superadmin)<p class="alert alert-warning">Catatan Super Admin: {{ $p->catatan_superadmin }}</p>@endif
<p style="margin-bottom:18px">Admin pengelola: <strong>{{ $p->admin->nama_pimpinan ?? '-' }}</strong>@if($p->admin), <a href="mailto:{{ $p->admin->email }}">{{ $p->admin->email }}</a>@if($p->admin->nomor_hp), {{ $p->admin->nomor_hp }}@endif @endif</p>
@include('pelatihan._detail')
@endsection
