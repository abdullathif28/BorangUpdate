@extends('layouts.admin')
@section('title', 'Pembayaran')
@section('page-title', 'Pembayaran')
@section('page-subtitle', '')

@section('content')
@php use App\Models\Tagihan; use App\Support\JenisPelatihan; @endphp
@include('components.pelatihan-selector', ['allPelatihan' => $allPelatihan, 'pelatihan' => $pelatihan])
@include('components.salah')
@if(!$pelatihan)
<p class="kosong">Pilih pelatihan dulu untuk melihat pembayarannya.</p>
@elseif($pelatihan->bebas_biaya)
<section class="papan isi"><h2>Pelatihan ini bebas biaya</h2><p>{{ $pelatihan->bebas_alasan ? 'Alasan Bendahara: ' . $pelatihan->bebas_alasan : 'Didaftarkan sebelum pembayaran berlaku, jadi tidak ada yang perlu dibayar.' }}</p></section>
@elseif($pelatihan->status === 'pending')
<section class="papan isi"><h2>Menunggu persetujuan</h2><p>Tagihan bisa dibuat setelah Super Admin menyetujui pelatihan ini.</p></section>
@else
@php
    $buka    = $tagihan->first(fn ($t) => in_array($t->status, ['menunggu', 'diperiksa']));
    $lunas   = $tagihan->where('status', 'lunas');
    $darurat = $pelatihan->aksesDarurat();
@endphp
@if($darurat)
<p class="alert alert-warning">Bendahara membuka akses sementara sampai {{ $pelatihan->akses_sampai->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB{{ $pelatihan->akses_cetak ? ', termasuk syahadah dan raport' : '. Syahadah dan raport terbuka setelah lunas' }}.</p>
@endif

@if($buka)
@php $sisa = $buka->status === 'menunggu' ? $buka->sisaTempat() : 0; @endphp
<section class="papan isi byr">
    <div class="byr-isi">
        <p class="sub">Tagihan {{ $buka->nomor() }} {!! $buka->lencana() !!}</p>
        <p class="byr-total">{{ Tagihan::rupiah($buka->total) }} <button type="button" class="tmb" data-salin="{{ $buka->total }}">Salin nominal</button></p>
        <p>{{ $buka->jumlah }} peserta &times; {{ Tagihan::rupiah($buka->tarif) }} ({{ JenisPelatihan::singkat($buka->jenis) }})</p>
        @if($buka->catatan)<p class="alert alert-danger" style="margin-top:12px">Dikembalikan Bendahara: {{ $buka->catatan }}</p>@endif
        @if($sisa > 0)<p class="alert alert-warning" style="margin-top:12px">{{ $sisa }} peserta di tagihan ini sudah dihapus. Batalkan lalu buat tagihan baru supaya jumlahnya sesuai.</p>@endif
        @if($belum > 0 && $buka->status === 'menunggu')<p class="alert alert-warning" style="margin-top:12px">{{ $belum }} peserta baru belum termasuk di tagihan ini. Batalkan lalu buat tagihan baru, atau bayar mereka nanti di tagihan susulan.</p>@endif
    </div>
    <div class="byr-qris">
        @if($qris['ada'])<img src="{{ route('pembayaran.qris') }}" alt="Kode QRIS untuk membayar"><p><strong>{{ $qris['nama'] }}</strong></p><p class="sub">Pindai dengan aplikasi bank atau dompet digital, pastikan nama penerimanya sama, lalu ketik nominalnya persis.</p><a class="tmb" href="{{ route('pembayaran.qris') }}" download="qris-borang">Simpan gambar QRIS</a>
        @else<p class="kosong">Gambar QRIS belum dipasang. Hubungi Bendahara.</p>@endif
    </div>
    <div class="byr-isi">
        @if($buka->status === 'diperiksa')
            <p style="margin-top:12px">Bukti dikirim {{ $buka->bukti_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB. Penilaian terbuka setelah Bendahara mengonfirmasi. <a href="{{ route('pembayaran.bukti.lihat', $buka->id) }}" target="_blank" rel="noopener">Lihat bukti</a></p>
        @endif
        <form method="POST" action="{{ route('pembayaran.bukti', $buka->id) }}" enctype="multipart/form-data" id="fBukti" style="margin-top:16px">
            @csrf
            <label for="bukti" class="form-label">{{ $buka->status === 'diperiksa' ? 'Ganti bukti bayar' : 'Setelah membayar, unggah buktinya' }}</label>
            <input type="file" id="bukti" name="bukti" class="form-control" accept="image/jpeg,image/png,image/webp,application/pdf" required>
            <button class="tmb utama besar" style="margin-top:10px">Kirim bukti</button>
        </form>
        @if($buka->status === 'menunggu')
        <form method="POST" action="{{ route('pembayaran.batal', $buka->id) }}" style="margin-top:14px" data-konfirmasi="Batalkan tagihan {{ $buka->nomor() }}?" data-isi="Jangan dibatalkan kalau Anda sudah terlanjur membayar. Hubungi Bendahara dulu." data-ya="Batalkan tagihan" data-bahaya>@csrf @method('DELETE')<button class="tmb hapus">Batalkan tagihan</button></form>
        @endif
    </div>
</section>
@elseif($belum > 0)
<section class="papan isi">
    <h2>{{ $belum }} peserta {{ $lunas->isNotEmpty() ? 'susulan ' : '' }}belum dibayar</h2>
    @if($tarif === null)<p>Tarif {{ JenisPelatihan::singkat($pelatihan->jenis) }} belum diisi Bendahara, jadi tagihannya belum bisa dibuat.</p>@else
    <p>{{ $belum }} &times; {{ Tagihan::rupiah($tarif) }} = <strong>{{ Tagihan::rupiah($belum * $tarif) }}</strong></p>
    <p class="sub" style="margin:6px 0 14px">@if($lunas->isNotEmpty())Penilaian tetap terbuka. Yang ditahan hanya syahadah dan raport mereka.@else Pastikan daftar pesertanya sudah benar. Peserta yang sudah dibayar tetapi tidak hadir tidak dikembalikan uangnya.@endif</p>
    <form method="POST" action="{{ route('pembayaran.buat', $pelatihan->id) }}" data-konfirmasi="Buat tagihan {{ Tagihan::rupiah($belum * $tarif) }}?" data-isi="Untuk {{ $belum }} peserta di {{ $pelatihan->nama_pelatihan }}. Tagihan masih bisa dibatalkan selama belum dibayar." data-ya="Buat tagihan" style="display:inline">@csrf<button class="tmb utama besar">Buat tagihan</button></form>
    <a class="tmb besar" href="{{ route('peserta.index') }}">Periksa daftar peserta</a>@endif
</section>
@elseif($lunas->isNotEmpty())
<section class="papan isi"><h2>Semua peserta sudah dibayar</h2><p>Penilaian, syahadah, dan raport terbuka. @if($k = $lunas->sum(fn ($t) => $t->sisaTempat()))Masih ada {{ $k }} tempat yang sudah dibayar. Peserta baru otomatis mengisinya.@endif</p></section>
@else
<section class="papan isi"><h2>Belum ada peserta</h2><p>Bagikan link pendaftaran dulu. Tagihan dihitung dari jumlah peserta yang terdaftar.</p><a class="tmb utama besar" style="margin-top:12px" href="{{ route('peserta.index') }}">Buka Data Peserta</a></section>
@endif

@php $lalu = $tagihan->whereNotIn('id', [$buka?->id]); @endphp
@if($lalu->isNotEmpty())
<div class="kepala"><h2>Tagihan sebelumnya</h2></div>
<div class="papan"><table class="tbl kartu">
    <thead><tr><th>Nomor</th><th>Dibuat</th><th class="ang">Peserta</th><th class="ang">Total</th><th>Status</th><th></th></tr></thead>
    <tbody>@foreach($lalu as $t)<tr>
        <td>{{ $t->nomor() }}</td><td data-l="Dibuat">{{ $t->created_at->timezone('Asia/Jakarta')->format('d/m/Y') }}</td><td data-l="Peserta" class="ang">{{ $t->jumlah }}</td><td data-l="Total" class="ang">{{ Tagihan::rupiah($t->total) }}</td>
        <td data-l="Status"><span>{!! $t->lencana() !!}@if($t->lunas_at)<span class="sub">{{ $t->lunas_at->timezone('Asia/Jakarta')->format('d/m/Y') }}</span>@endif</span></td>
        <td class="aksi-sel">@if($t->bukti)<div class="aksi"><a class="tmb" href="{{ route('pembayaran.bukti.lihat', $t->id) }}" target="_blank" rel="noopener">Lihat bukti</a></div>@endif</td>
    </tr>@endforeach</tbody>
</table></div>
@endif
@push('styles')
<style>
.byr{display:grid;grid-template-columns:minmax(0,1fr) 280px;gap:20px 36px;align-items:start;grid-template-rows:auto 1fr}.byr-total{font-size:30px;font-weight:700;line-height:1.3;display:flex;align-items:center;gap:14px;flex-wrap:wrap;font-variant-numeric:tabular-nums}
.byr-qris{text-align:center;grid-column:2;grid-row:1/span 2}.byr-isi{grid-column:1}.byr-qris img{display:block;width:100%;max-width:280px;max-height:400px;object-fit:contain;margin:0 auto 10px;border:1px solid var(--border-light);border-radius:8px;background:#fff}.byr-qris .tmb{margin-top:10px}.byr input[type=file]{max-width:420px}
@media(max-width:800px){.byr{grid-template-columns:minmax(0,1fr)}.byr-qris,.byr-isi{grid-column:1;grid-row:auto}.byr-total{font-size:25px}}
</style>
@endpush
@push('scripts')
<script>
(function () {
    // Foto dari HP diperkecil dulu, supaya cepat terkirim dan tidak ditolak karena terlalu besar
    const f = document.getElementById('fBukti'); if (!f) return;
    f.addEventListener('submit', async e => {
        const masuk = f.elements.bukti, b = f.querySelector('button'), berkas = masuk.files[0];
        if (f.dataset.siap || !berkas) return;
        e.preventDefault(); b.disabled = true; b.textContent = 'Mengirim…';
        try {
            if (berkas.type.startsWith('image/') && berkas.size > 700000) {
                const g = await createImageBitmap(berkas), s = Math.min(1, 1800 / Math.max(g.width, g.height)), k = document.createElement('canvas');
                k.width = Math.round(g.width * s); k.height = Math.round(g.height * s); k.getContext('2d').drawImage(g, 0, 0, k.width, k.height);
                const h = await new Promise(r => k.toBlob(r, 'image/jpeg', .85));
                if (h && h.size < berkas.size) { const d = new DataTransfer(); d.items.add(new File([h], 'bukti.jpg', { type: 'image/jpeg' })); masuk.files = d.files; }
            }
        } catch (x) {}
        f.dataset.siap = '1'; f.submit();
    });
})();
</script>
@endpush
@endif
@endsection
