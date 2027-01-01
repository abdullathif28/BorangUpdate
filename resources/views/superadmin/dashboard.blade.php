@extends('layouts.superadmin')
@section('title', 'Beranda')
@section('page-title', 'Beranda')
@section('page-subtitle', 'Ringkasan semua pelatihan dan admin')

@section('content')

@if($recentAdmins->isNotEmpty() || $menunggu->isNotEmpty())
<div class="kepala"><h2>Menunggu persetujuan Anda</h2></div>
<div class="papan">
    <table class="tbl kartu">
        <thead><tr><th>Nama</th><th>Jenis</th><th>Didaftarkan</th><th></th></tr></thead>
        <tbody>
        @foreach($recentAdmins as $admin)
            <tr>
                <td>{{ $admin->nama_pimpinan }}<span class="sub">{{ $admin->email }}</span></td>
                <td data-l="Jenis">Admin {{ $admin->tingkat_pimpinan }}</td>
                <td data-l="Didaftarkan">{{ $admin->created_at?->format('d/m/Y') }}</td>
                <td class="aksi-sel"><div class="aksi"><form method="POST" action="{{ route('superadmin.admin.approve', $admin->id) }}" data-konfirmasi="Setujui {{ $admin->nama_pimpinan }}?" data-isi="Akun ini langsung bisa login dan mendaftarkan pelatihan." data-ya="Setujui">@csrf @method('PATCH')<button class="tmb utama">Setujui</button></form><form method="POST" action="{{ route('superadmin.admin.reject', $admin->id) }}" data-konfirmasi="Tolak pendaftaran {{ $admin->nama_pimpinan }}?" data-alasan="Alasan penolakan (boleh dikosongkan)" data-ya="Tolak" data-bahaya>@csrf @method('PATCH')<button class="tmb hapus">Tolak</button></form></div></td>
            </tr>
        @endforeach
        @foreach($menunggu as $p)
            <tr>
                <td>{{ $p->nama_pelatihan }}<span class="sub">{{ $p->penyelenggara }}, {{ $p->getTanggalShort() }}</span></td>
                <td data-l="Jenis">Pelatihan</td>
                <td data-l="Didaftarkan">{{ $p->created_at?->format('d/m/Y') }}</td>
                <td class="aksi-sel"><div class="aksi"><a class="tmb" href="{{ route('superadmin.pelatihan.show', $p->id) }}">Detail</a><form method="POST" action="{{ route('superadmin.pelatihan.approve', $p->id) }}" data-konfirmasi="Aktifkan {{ $p->nama_pelatihan }}, {{ $p->penyelenggara }}?" data-isi="Peserta bisa mendaftar dan tim bisa mulai menilai." data-ya="Aktifkan">@csrf @method('PATCH')<button class="tmb utama">Aktifkan</button></form><form method="POST" action="{{ route('superadmin.pelatihan.reject', $p->id) }}" data-konfirmasi="Tolak {{ $p->nama_pelatihan }}, {{ $p->penyelenggara }}?" data-alasan="Alasan penolakan (boleh dikosongkan)" data-ya="Tolak" data-bahaya>@csrf @method('PATCH')<button class="tmb hapus">Tolak</button></form></div></td>
            </tr>
        @endforeach
        </tbody>
    </table>
    @if($pendingAdmin > $recentAdmins->count())<div class="hal"><span>{{ $pendingAdmin - $recentAdmins->count() }} admin lain juga menunggu.</span><a class="tmb" href="{{ route('superadmin.admin.index') }}">Lihat semua</a></div>@endif
</div>
@endif

<div class="angka4">
    <a href="{{ route('superadmin.pelatihan.index') }}"><b>{{ $aktifPelatihan }}</b><span>Pelatihan berjalan</span></a>
    <a href="{{ route('superadmin.pelatihan.index') }}"><b>{{ $totalPelatihan }}</b><span>Semua pelatihan</span></a>
    <div><b>{{ $totalPeserta }}</b><span>Peserta</span></div>
    <a href="{{ route('superadmin.admin.index') }}"><b>{{ $totalAdmin }}</b><span>Admin aktif</span></a>
</div>

<div class="dua-kol">
    <section>
        <div class="kepala"><h2>Pelatihan terbaru</h2><a class="tmb" href="{{ route('superadmin.pelatihan.index') }}">Lihat semua</a></div>
        <div class="papan">
            <table class="tbl kartu">
                <thead><tr><th>Pelatihan</th><th>Status</th><th></th></tr></thead>
                <tbody>
                @forelse($recentPelatihan as $p)
                    <tr>
                        <td>{{ $p->nama_pelatihan }}<span class="sub">{{ $p->admin->nama_pimpinan ?? $p->penyelenggara }}, {{ $p->getTanggalShort() }}</span></td>
                        <td data-l="Status">{!! $p->getStatusBadge() !!}</td>
                        <td class="aksi-sel"><div class="aksi"><a class="tmb" href="{{ route('superadmin.pelatihan.show', $p->id) }}">Detail</a></div></td>
                    </tr>
                @empty
                    <tr><td>Belum ada pelatihan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>
    <section>
        <div class="kepala"><h2>Pelatihan menurut jenis</h2></div>
        <div class="papan isi">
            @php $terbanyak = max(1, max($breakdown)); @endphp
            <div class="maju" style="grid-template-columns:1fr;margin-top:0">
                @foreach(['pkdtm1' => 'PKDTM 1, Kader Dasar', 'pkmtm2' => 'PKMTM 2, Kader Muda', 'pkmtm3' => 'PKMTM 3, Kader Madya', 'pkptmu' => 'PKPTMU, Kader Paripurna', 'lainnya' => 'Lainnya'] as $k => $n)
                <div style="padding:5px 0">{{ $n }}<span>{{ $breakdown[$k] }}</span><i style="--p:{{ round($breakdown[$k] / $terbanyak * 100) }}%"></i></div>
                @endforeach
            </div>
        </div>
    </section>
</div>
@endsection
