@extends(auth()->user()->isSuperadmin() ? 'layouts.superadmin' : 'layouts.admin')
@section('title', 'Tim Penilai')
@section('page-title', 'Tim Penilai')
@section('page-subtitle', 'IOT, MOG, dan Observer')

@section('content')

<div class="kepala"><p>Anggota tim login dengan token: buka halaman login, pilih Token, lalu masukkan token di bawah.</p><a class="tmb utama besar" href="{{ route('admin.subrole.create') }}">Tambah anggota</a></div>
<div class="papan">
@if($subRoles->isEmpty())<p class="kosong">Belum ada anggota tim. Tambahkan IOT, MOG, atau Observer.</p>@else
<table class="tbl kartu">
    <thead><tr><th>Nama</th><th>Tugas</th><th>Pelatihan</th><th>Token login</th><th></th></tr></thead>
    <tbody>
    @foreach($subRoles as $sr)
        <tr>
            <td>{{ $sr->name }}<span class="sub">{{ $sr->email }}</span></td>
            <td data-l="Tugas">{{ ['iot' => 'IOT, imamah dan hafalan', 'mog' => 'MOG, games'][$sr->role] ?? 'Observer, materi dan pendalaman' }}</td>
            <td data-l="Pelatihan">@if($sr->pelatihanTugas)<div>{{ $sr->pelatihanTugas->nama_pelatihan }}<span class="sub">{{ auth()->user()->isSuperadmin() ? ($sr->admin->nama_pimpinan ?? '-') . ', ' : '' }}{{ $sr->pelatihanTugas->status }}</span></div>@else Belum ditugaskan @endif</td>
            <td data-l="Token login"><span class="kode">{{ $sr->token_login }}</span></td>
            <td class="aksi-sel"><div class="aksi">
                <button type="button" class="tmb" data-salin="{{ $sr->token_login }}">Salin token</button>
                <form method="POST" action="{{ route('admin.subrole.reset-token', $sr->id) }}" data-konfirmasi="Ganti token {{ $sr->name }}?" data-isi="Token lama langsung tidak berlaku. Bagikan token barunya ke yang bersangkutan." data-ya="Ganti token">@csrf @method('PATCH')<button class="tmb">Ganti token</button></form>
                <form method="POST" action="{{ route('admin.subrole.destroy', $sr->id) }}" data-konfirmasi="Hapus {{ $sr->name }} dari tim?" data-isi="Akunnya tidak bisa login lagi. Nilai yang sudah ia isi tetap ada." data-ya="Hapus" data-bahaya>@csrf @method('DELETE')<button class="tmb hapus">Hapus</button></form>
            </div></td>
        </tr>
    @endforeach
    </tbody>
</table>
@endif
</div>
@endsection
