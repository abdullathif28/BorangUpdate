@extends('layouts.superadmin')
@section('title', 'Semua User')
@section('page-title', 'Semua User')
@section('page-subtitle', 'Admin dan tim penilai dari semua daerah')

@section('content')

<div class="kepala"><p>{{ $users->total() }} akun.</p><div class="aksi"><a class="tmb besar" href="{{ route('superadmin.user.bendahara') }}">Tambah Bendahara</a><a class="tmb utama besar" href="{{ route('superadmin.user.create') }}">Tambah admin</a></div></div>
<div class="papan">
@if($users->isEmpty())<p class="kosong">Belum ada akun.</p>@else
<table class="tbl kartu">
    <thead><tr><th>Nama</th><th>Peran</th><th>Admin induk</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @foreach($users as $u)
        <tr>
            <td>{{ $u->nama_pimpinan ?: $u->name }}<span class="sub">{{ $u->email }}</span></td>
            <td data-l="Peran">{{ $u->getRoleLabel() }}</td>
            <td data-l="Admin induk">{{ $u->admin?->nama_pimpinan ?? '-' }}</td>
            <td data-l="Status">@if($u->status === 'approved')<span class="badge badge-approved">Aktif</span>@elseif($u->status === 'pending')<span class="badge badge-pending">Menunggu</span>@else<span class="badge badge-rejected">Nonaktif</span>@endif</td>
            <td class="aksi-sel"><div class="aksi"><form method="POST" action="{{ route('superadmin.user.destroy', $u->id) }}" data-konfirmasi="Hapus akun {{ $u->nama_pimpinan ?: $u->name }}?" data-isi="Akun ini tidak bisa login lagi dan tidak bisa dikembalikan." data-ya="Hapus selamanya" data-bahaya>@csrf @method('DELETE')<button class="tmb hapus">Hapus</button></form></div></td>
        </tr>
    @endforeach
    </tbody>
</table>
{{ $users->links('components.halaman') }}
@endif
</div>
@endsection
