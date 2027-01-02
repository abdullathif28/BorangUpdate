@extends('layouts.admin')
@section('title', 'Tarif dan QRIS')
@section('page-title', 'Tarif dan QRIS')
@section('page-subtitle', '')

@section('content')
@php use App\Support\JenisPelatihan; $boleh = auth()->user()->isBendahara(); @endphp
@include('components.salah')
<section class="papan isi">
    <div class="kepala" style="margin:0"><div><h2>Pembayaran {{ $aktif ? 'menyala' : 'mati' }}</h2><p>@if($aktif)Pelatihan yang didaftarkan sekarang harus membayar. @elseif($kekurangan)Lengkapi dulu: {{ implode(', ', $kekurangan) }}. @else Sudah lengkap dan siap dinyalakan. @endif Pelatihan yang sudah ada tidak terpengaruh.</p></div>
    @if($boleh && ($aktif || !$kekurangan))<form method="POST" action="{{ route('bendahara.saklar') }}" data-konfirmasi="{{ $aktif ? 'Matikan pembayaran?' : 'Nyalakan pembayaran?' }}" data-isi="{{ $aktif ? 'Pelatihan baru tidak akan ditagih. Tagihan yang sudah ada tetap harus dibayar.' : 'Setiap pelatihan yang didaftarkan setelah ini harus dibayar sebelum dinilai. Beri tahu para admin dulu.' }}" data-ya="{{ $aktif ? 'Matikan' : 'Nyalakan' }}" @if($aktif) data-bahaya @endif>@csrf<button class="tmb besar {{ $aktif ? '' : 'utama' }}">{{ $aktif ? 'Matikan' : 'Nyalakan' }}</button></form>@endif</div>
</section>
<form method="POST" action="{{ route('bendahara.pengaturan.simpan') }}" enctype="multipart/form-data">@csrf
<fieldset @disabled(!$boleh) style="border:0;padding:0;margin:0;min-width:0">
<div class="dua-kol">
    <section><div class="kepala"><h2>Tarif per peserta</h2></div>
        <div class="papan isi">
            @foreach(JenisPelatihan::DAFTAR as $j => $v)
            <div class="tr-baris"><label for="t{{ $j }}">{{ JenisPelatihan::singkat($j) }}@if($j !== 'lainnya')<span class="sub">{{ trim(strstr($v[1], ','), ', ') }}</span>@endif</label><span class="tr-rp">Rp<input type="number" inputmode="numeric" min="0" max="10000000" step="1" id="t{{ $j }}" name="tarif[{{ $j }}]" value="{{ old("tarif.$j", $tarif[$j]) }}" placeholder="belum diisi" class="form-control"></span></div>
            @endforeach
            <p class="sub" style="margin-top:12px">Isi 0 kalau gratis. Tarif baru hanya berlaku untuk tagihan yang dibuat setelah disimpan.</p>
        </div>
    </section>
    <section><div class="kepala"><h2>QRIS</h2></div>
        <div class="papan isi">
            @if($qris)<img src="{{ route('pembayaran.qris') }}?v={{ substr(md5($qris), 0, 8) }}" alt="Gambar QRIS yang dipakai sekarang" style="display:block;max-width:220px;max-height:320px;margin-bottom:14px;border:1px solid var(--border-light);border-radius:8px">@endif
            <label class="form-label" for="qris">{{ $qris ? 'Ganti gambar QRIS' : 'Gambar QRIS' }}</label>
            <input type="file" id="qris" name="qris" class="form-control" accept="image/jpeg,image/png,image/webp">
            <label class="form-label" for="qnama" style="margin-top:14px">Nama penerima, persis seperti di aplikasi pembayar</label>
            <input type="text" id="qnama" name="qris_nama" class="form-control" maxlength="120" value="{{ old('qris_nama', $nama) }}">
            <p class="sub" style="margin-top:10px">Setelah mengganti, pindai sendiri gambarnya dan pastikan nama penerimanya benar.</p>
        </div>
    </section>
</div>
@if($boleh)<button class="tmb utama besar">Simpan</button>@endif
</fieldset></form>
@push('styles')<style>.tr-baris{display:flex;align-items:center;justify-content:space-between;gap:14px;padding:9px 0;border-bottom:1px solid #eceff3}.tr-rp{display:flex;align-items:center;gap:8px;flex:none}.tr-rp input{width:140px;text-align:right}@media(max-width:600px){.tr-rp input{width:118px}}</style>@endpush
@endsection
