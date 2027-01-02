@extends('layouts.admin')
@section('title', 'Keuangan')
@section('page-title', 'Keuangan')
@section('page-subtitle', '')

@section('content')
@php use App\Models\Tagihan; $boleh = auth()->user()->isBendahara(); @endphp
@include('components.salah')
@unless($aktif)
<section class="papan isi"><h2>Pembayaran belum dinyalakan</h2><p>{{ $kekurangan ? 'Yang masih perlu diisi: ' . implode(', ', $kekurangan) . '.' : 'Semuanya sudah lengkap, tinggal dinyalakan.' }} Selama belum menyala, pelatihan baru tidak ditagih.</p><a class="tmb utama besar" style="margin-top:12px" href="{{ route('bendahara.pengaturan') }}">Buka Tarif dan QRIS</a></section>
@endunless
<div class="angka4">
    <div><b>{{ $periksa->count() }}</b><span>Perlu diperiksa</span></div>
    <div><b>{{ Tagihan::rupiah($belum->sum('total')) }}</b><span>Belum dibayar, {{ $belum->count() }} tagihan</span></div>
    <div><b>{{ Tagihan::rupiah($lunas['bulan']) }}</b><span>Masuk bulan ini</span></div>
    <div><b>{{ Tagihan::rupiah($lunas['semua']) }}</b><span>Masuk seluruhnya</span></div>
</div>

<div class="kepala"><h2>Perlu diperiksa</h2></div>
<div class="papan">@if($periksa->isEmpty())<p class="kosong">Tidak ada bukti bayar yang menunggu.</p>@else
<table class="tbl kartu">
    <thead><tr><th>Pelatihan</th><th class="ang">Nominal</th><th>Bukti dikirim</th><th></th></tr></thead>
    <tbody>@foreach($periksa as $t)<tr>
        <td>{{ $t->nama_pelatihan }}, {{ $t->penyelenggara }}<span class="sub">{{ $t->nomor() }}, {{ $t->nama_admin }}</span>@if($kembar->has($t->id))<span class="badge bg-danger" style="white-space:normal">Bukti yang sama dipakai di tagihan lain</span>@endif</td>
        <td data-l="Nominal" class="ang"><span><strong>{{ Tagihan::rupiah($t->total) }}</strong><span class="sub">{{ $t->jumlah }} peserta</span></span></td>
        <td data-l="Bukti dikirim">{{ $t->bukti_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}</td>
        <td class="aksi-sel"><div class="aksi"><a class="tmb" href="{{ route('pembayaran.bukti.lihat', $t->id) }}" target="_blank" rel="noopener">Lihat bukti</a>@if($boleh)<form method="POST" action="{{ route('bendahara.konfirmasi', $t->id) }}" data-konfirmasi="Uang {{ Tagihan::rupiah($t->total) }} sudah masuk?" data-isi="Cocokkan dengan mutasi rekening atau aplikasi QRIS, jangan hanya dari gambarnya. Setelah dikonfirmasi, penilaian {{ $t->nama_pelatihan }} langsung terbuka." data-ya="Sudah masuk">@csrf @method('PATCH')<button class="tmb utama">Konfirmasi</button></form><form method="POST" action="{{ route('bendahara.tolak', $t->id) }}" data-konfirmasi="Kembalikan ke admin?" data-alasan="Alasan, misalnya nominal kurang" data-ya="Kembalikan" data-bahaya>@csrf @method('PATCH')<button class="tmb hapus">Tolak</button></form>@endif</div></td>
    </tr>@endforeach</tbody>
</table>@endif</div>

@if($darurat->isNotEmpty())
<div class="kepala"><h2>Akses sementara yang berjalan</h2></div>
<div class="papan"><table class="tbl kartu">
    <thead><tr><th>Pelatihan</th><th>Berlaku sampai</th><th>Alasan</th><th></th></tr></thead>
    <tbody>@foreach($darurat as $p)<tr>
        <td>{{ $p->nama_pelatihan }}, {{ $p->penyelenggara }}<span class="sub">{{ $p->admin?->nama_pimpinan }}</span></td>
        <td data-l="Berlaku sampai">{{ $p->akses_sampai->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}</td><td data-l="Alasan">{{ $p->akses_alasan }}</td>
        <td class="aksi-sel">@if($boleh)<div class="aksi"><form method="POST" action="{{ route('bendahara.tutup-akses', $p->id) }}" data-konfirmasi="Tutup akses {{ $p->nama_pelatihan }}?" data-isi="Kalau belum ada tagihan yang lunas, penilaiannya langsung tertutup. Nilai yang sudah masuk tetap aman." data-ya="Tutup akses" data-bahaya>@csrf @method('DELETE')<button class="tmb">Tutup akses</button></form></div>@endif</td>
    </tr>@endforeach</tbody>
</table></div>
@endif

@if($belum->isNotEmpty())
<div class="kepala"><h2>Belum dibayar</h2></div>
<div class="papan">@include('bendahara._tagihan', ['daftar' => $belum])</div>
@endif
@endsection
