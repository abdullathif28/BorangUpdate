@extends('layouts.admin')
@section('title', 'Beranda')
@section('page-title', 'Beranda')
@section('page-subtitle', '')

@section('content')

@if($admin->status !== 'approved')
<div class="papan isi">
    <h2>Akun Anda menunggu persetujuan</h2>
    <p>Super Admin akan memeriksa pendaftaran Anda. Setelah disetujui, Anda bisa mendaftarkan pelatihan.</p>
</div>
@else

@forelse($pelatihansAktif as $pa)
<section class="papan isi">
    <div class="kepala">
        <div>
            <h2>{{ $pa->nama_pelatihan }}</h2>
            <p>{{ $pa->tempat_pelatihan }}, {{ $pa->getTanggalFormatted() }}. {{ $pa->pesertas->count() }} peserta.</p>
        </div>
        <div class="aksi">
            @if($pa->sudahTerbuka())<a class="tmb utama" href="{{ route('keaktifan.index', ['pelatihan_id' => $pa->id]) }}">Mulai menilai</a>@else<a class="tmb utama" href="{{ route('pembayaran.index', ['pelatihan_id' => $pa->id]) }}">Bayar untuk membuka penilaian</a>@endif
            <a class="tmb" href="{{ route('peserta.index', ['pelatihan_id' => $pa->id]) }}">Peserta</a>
            <a class="tmb" href="{{ route('pelatihan.show', $pa->id) }}">Detail</a>
        </div>
    </div>
    @if($pa->token_pendaftaran)
    <div class="tautan">
        <div>Token pendaftaran peserta <span class="kode" style="font-size:18px">{{ $pa->token_pendaftaran }}</span></div>
        <button type="button" class="tmb" data-salin="{{ url('/daftar-peserta?token=' . $pa->token_pendaftaran) }}">Salin link pendaftaran</button>
    </div>
    @endif
    @if($pa->pesertas->isEmpty())
        <p class="sub" style="margin-top:12px">Belum ada peserta. Bagikan link pendaftaran di atas, atau tambahkan lewat Peserta.</p>
    @else
    <div class="maju">
        @foreach($kemajuan[$pa->id] as $k)
            @continue($k['semua'] === 0)
            <a href="{{ route($k['url'], ['pelatihan_id' => $pa->id]) }}">{{ $k['nama'] }}<span>{{ min($k['sudah'], $k['semua']) }} dari {{ $k['semua'] }}</span><i style="--p:{{ min(100, round($k['sudah'] / $k['semua'] * 100)) }}%"></i></a>
        @endforeach
    </div>
    <p class="sub" style="margin-top:12px">Angka menunjukkan penilaian yang sudah masuk, yaitu jumlah peserta dikali jumlah sesi.</p>
    @endif
</section>
@empty
<section class="papan isi">
    <h2>Belum ada pelatihan yang berjalan</h2>
    <p style="margin:4px 0 14px">@if($pendingPelatihan > 0){{ $pendingPelatihan }} pelatihan masih menunggu persetujuan Super Admin.@else Daftarkan pelatihan dulu untuk mulai menilai.@endif</p>
    <a class="tmb utama besar" href="{{ route('pelatihan.create') }}">Daftarkan pelatihan</a>
</section>
@endforelse

<div class="angka4">
    <a href="{{ route('pelatihan.index') }}"><b>{{ $totalPelatihan }}</b><span>Pelatihan</span></a>
    <div><b>{{ $pendingPelatihan }}</b><span>Menunggu persetujuan</span></div>
    <div><b>{{ $totalPeserta }}</b><span>Peserta</span></div>
    <a href="{{ route('admin.subrole.index') }}"><b>{{ $totalSubRole }}</b><span>Tim penilai</span></a>
</div>

@if($recentPelatihan->isNotEmpty())
<div class="kepala"><h2>Pelatihan terbaru</h2><a class="tmb" href="{{ route('pelatihan.index') }}">Lihat semua</a></div>
<div class="papan">
    <table class="tbl kartu">
        <thead><tr><th>Pelatihan</th><th>Tanggal</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @foreach($recentPelatihan as $p)
            <tr>
                <td>{{ $p->nama_pelatihan }}<span class="sub">{{ $p->tempat_pelatihan }}</span></td>
                <td data-l="Tanggal">{{ $p->getTanggalShort() }}</td>
                <td data-l="Status">{!! $p->getStatusBadge() !!}</td>
                <td class="aksi-sel"><div class="aksi"><a class="tmb" href="{{ route('pelatihan.show', $p->id) }}">Detail</a></div></td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endif
@endif
@endsection
