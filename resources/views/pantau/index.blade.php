@extends('layouts.admin')
@section('title', 'Pantau Daerah')
@section('page-title', 'Pantau Daerah')
@section('page-subtitle', 'Pelatihan daerah di ' . App\Support\Wilayah::namaProvinsi($wilayah->kode_provinsi))

@section('content')
<div class="angka4">
    <div><b>{{ $daerah->count() }}</b><span>dari {{ count($semuaDaerah) }} daerah punya akun</span></div>
    <div><b>{{ $pelatihan->where('status', 'aktif')->count() }}</b><span>Pelatihan berjalan</span></div>
    <div><b>{{ $pelatihan->where('status', 'selesai')->count() }}</b><span>Pelatihan selesai</span></div>
    <div><b>{{ $pelatihan->sum('pesertas_count') }}</b><span>Peserta</span></div>
</div>

@php $jalan = $pelatihan->where('status', 'aktif')->sortByDesc('tanggal_mulai'); @endphp
@if($jalan->isNotEmpty())
<div class="kepala"><h2>Sedang berjalan</h2></div>
@include('pantau._pelatihan', ['daftar' => $jalan, 'pemilik' => $daerah->keyBy('id')])
@endif

<div class="kepala"><h2>Daerah</h2></div>
<div class="papan">
@if($daerah->isEmpty())<p class="kosong">Belum ada daerah di provinsi ini yang punya akun.</p>@else
<table class="tbl kartu">
    <thead><tr><th>Daerah</th><th>Ketua Umum</th><th class="ang">Pelatihan</th><th class="ang">Peserta</th><th>Pelatihan terakhir</th><th></th></tr></thead>
    <tbody>
    @foreach($daerah as $d)
        @php $akhir = $d->pelatihan->first(); @endphp
        <tr>
            <td>{{ $d->nama_pimpinan }}</td>
            <td data-l="Ketua Umum">{{ $d->nama_ketum ?: '-' }}</td>
            <td data-l="Pelatihan" class="ang">{{ $d->pelatihan->count() }}</td>
            <td data-l="Peserta" class="ang">{{ $d->pelatihan->sum('pesertas_count') }}</td>
            <td data-l="Pelatihan terakhir">@if($akhir)<div>{{ $akhir->nama_pelatihan }}<span class="sub">{{ $akhir->getTanggalShort() }}</span></div>@else Belum ada @endif</td>
            <td class="aksi-sel"><div class="aksi"><a class="tmb" href="{{ route('pantau.daerah', $d->id) }}">Lihat pelatihan</a></div></td>
        </tr>
    @endforeach
    </tbody>
</table>
@endif
</div>
@if($belumPunya)
<details class="papan isi"><summary style="cursor:pointer;font-weight:600">{{ count($belumPunya) }} daerah belum punya akun</summary><p style="margin-top:10px">{{ implode(', ', collect($belumPunya)->sort()->all()) }}</p></details>
@endif
@endsection
