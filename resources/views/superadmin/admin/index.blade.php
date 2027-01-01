@extends('layouts.superadmin')
@section('title', 'Kelola Admin')
@section('page-title', 'Kelola Admin')
@section('page-subtitle', 'Admin daerah dan wilayah')

@section('content')

@if(session('reset_info'))
@php $ri = session('reset_info'); @endphp
<section class="papan isi" role="status">
    <h2 style="font-size:20px">Password baru untuk {{ $ri['nama'] }}</h2>
    <dl class="rinci"><dt>Email</dt><dd>{{ $ri['email'] }}</dd><dt>Password baru</dt><dd><span class="kode" style="font-size:20px">{{ $ri['password'] }}</span> <button type="button" class="tmb" data-salin="{{ $ri['password'] }}">Salin</button></dd></dl>
    <p class="sub">Catat sekarang dan sampaikan langsung ke admin tersebut. Setelah halaman ini ditutup, password tidak ditampilkan lagi.</p>
</section>
@endif
<div class="kepala"><p>{{ $admins->total() }} admin terdaftar.</p><a class="tmb utama besar" href="{{ route('superadmin.user.create') }}">Tambah admin</a></div>
@if($terlepas->isNotEmpty())<p class="alert alert-warning">Belum dihubungkan ke provinsi: {{ $terlepas->implode(', ') }}. Tekan Ubah di akunnya untuk memilih provinsi. Selama belum dihubungkan, pelatihannya tidak terlihat oleh Wilayah.</p>@endif
<div class="papan">
@if($admins->isEmpty())<p class="kosong">Belum ada admin.</p>@else
<table class="tbl kartu">
    <thead><tr><th>Pimpinan</th><th>Kontak</th><th class="ang">Pelatihan</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @foreach($admins as $admin)
        <tr>
            <td>{{ $admin->nama_pimpinan }}<span class="sub">{{ $admin->tingkat_pimpinan }}, {{ App\Support\Wilayah::namaDaerah($admin->kode_daerah) ?? App\Support\Wilayah::namaProvinsi($admin->kode_provinsi) ?? 'belum dihubungkan' }}{{ $admin->kode_daerah ? ', ' . App\Support\Wilayah::namaProvinsi($admin->kode_provinsi) : '' }}@if($admin->nama_ketum), Ketua Umum {{ $admin->nama_ketum }}@endif</span></td>
            <td data-l="Kontak"><div>{{ $admin->email }}<span class="sub">{{ $admin->email_verified_at ? 'Email terverifikasi' : 'Email belum terverifikasi' }}@if($admin->nomor_hp), {{ $admin->nomor_hp }}@endif</span></div></td>
            <td data-l="Pelatihan" class="ang">{{ $admin->pelatihan->count() }}</td>
            <td data-l="Status">@if($admin->status === 'pending')<span class="badge badge-pending">Menunggu</span>@elseif($admin->status === 'approved')<span class="badge badge-approved">Aktif</span>@else<span class="badge badge-rejected">Nonaktif</span>@endif</td>
            <td class="aksi-sel"><div class="aksi">
                @if($admin->status === 'pending')<form method="POST" action="{{ route('superadmin.admin.approve', $admin->id) }}" data-konfirmasi="Setujui {{ $admin->nama_pimpinan }}?" data-isi="Akun ini langsung bisa login dan mendaftarkan pelatihan." data-ya="Setujui">@csrf @method('PATCH')<button class="tmb utama">Setujui</button></form><form method="POST" action="{{ route('superadmin.admin.reject', $admin->id) }}" data-konfirmasi="Tolak pendaftaran {{ $admin->nama_pimpinan }}?" data-alasan="Alasan penolakan (boleh dikosongkan)" data-ya="Tolak" data-bahaya>@csrf @method('PATCH')<button class="tmb hapus">Tolak</button></form>
                @elseif($admin->status === 'approved')
                <form method="POST" action="{{ route('superadmin.admin.reject', $admin->id) }}" data-konfirmasi="Nonaktifkan {{ $admin->nama_pimpinan }}?" data-isi="Akun ini tidak bisa login sampai diaktifkan lagi. Datanya tetap ada." data-ya="Nonaktifkan" data-bahaya>@csrf @method('PATCH')<input type="hidden" name="catatan" value="Akses dicabut oleh Super Admin"><button class="tmb">Nonaktifkan</button></form>
                @else
                <form method="POST" action="{{ route('superadmin.admin.approve', $admin->id) }}" data-konfirmasi="Aktifkan lagi {{ $admin->nama_pimpinan }}?" data-isi="Akun ini bisa login lagi." data-ya="Aktifkan">@csrf @method('PATCH')<button class="tmb">Aktifkan</button></form>
                @endif
                <a class="tmb" href="{{ route('superadmin.admin.edit', $admin->id) }}">Ubah</a>
                <form method="POST" action="{{ route('superadmin.admin.reset-password', $admin->id) }}" data-konfirmasi="Reset password {{ $admin->nama_pimpinan }}?" data-isi="Password baru dibuat otomatis dan password lama langsung tidak berlaku." data-ya="Reset password">@csrf @method('PATCH')<button class="tmb">Reset password</button></form>
                <form method="POST" action="{{ route('superadmin.admin.destroy', $admin->id) }}" data-konfirmasi="Hapus admin {{ $admin->nama_pimpinan }}?" data-isi="Tim penilainya ikut terhapus dan tidak bisa dikembalikan." data-ya="Hapus selamanya" data-bahaya>@csrf @method('DELETE')<button class="tmb hapus">Hapus</button></form>
            </div></td>
        </tr>
    @endforeach
    </tbody>
</table>
{{ $admins->links('components.halaman') }}
@endif
</div>
@endsection
