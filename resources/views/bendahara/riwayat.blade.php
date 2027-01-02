@extends('layouts.admin')
@section('title', 'Riwayat Keuangan')
@section('page-title', 'Riwayat')
@section('page-subtitle', 'Semua tindakan keuangan, tidak bisa diubah atau dihapus')

@section('content')
<div class="papan">@if($riwayat->isEmpty())<p class="kosong">Belum ada tindakan.</p>@else
<table class="tbl kartu">
    <thead><tr><th>Tindakan</th><th>Keterangan</th><th>Oleh</th><th>Waktu</th></tr></thead>
    <tbody>@foreach($riwayat as $r)<tr><td>{{ $r->aksi }}<span class="sub">{{ $r->tentang }}</span></td><td data-l="Keterangan">{{ $r->keterangan ?: '-' }}</td><td data-l="Oleh">{{ $r->nama_user }}</td><td data-l="Waktu">{{ $r->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}</td></tr>@endforeach</tbody>
</table>
{{ $riwayat->links('components.halaman') }}
@endif</div>
@endsection
