@extends('layouts.admin')
@section('title', 'Data Peserta')
@section('page-title', 'Data Peserta')
@section('page-subtitle', '')

@section('content')

@include('components.pelatihan-selector', ['allPelatihan' => $allPelatihan, 'pelatihan' => $pelatihan ?? null])
@if(!$pelatihan)
<p class="kosong">Pilih pelatihan dulu untuk melihat pesertanya.</p>
@else
@php $link = $pelatihan->token_pendaftaran ? url('/daftar-peserta?token=' . $pelatihan->token_pendaftaran) : null; $kunci = $pelatihan->terkunci(); @endphp
@if($link && $pelatihan->isAktif())
<section class="papan isi tautan">
    <div>Peserta bisa mendaftar sendiri dengan token <span class="kode" style="font-size:18px">{{ $pelatihan->token_pendaftaran }}</span></div>
    <button type="button" class="tmb" data-salin="{{ $link }}">Salin link pendaftaran</button>
    <a class="tmb" href="{{ $link }}" target="_blank" rel="noopener">Buka formulir</a>
</section>
@endif
<div class="kepala"><h2>{{ $peserta->count() }} peserta</h2><div class="kepala-aksi">@if($sampah)<a class="tmb besar" href="{{ route('peserta.sampah') }}">Sampah ({{ $sampah }})</a>@endif @unless($kunci)<a class="tmb utama besar" href="{{ route('peserta.create') }}">Tambah peserta</a>@endunless</div></div>
@if($peserta->isNotEmpty())
@php $jmlKurang = count($kurang['peserta']); @endphp
<form method="POST" action="{{ route('cetak.banyak', $pelatihan->id) }}" id="cetak" class="papan isi cetak" data-semua="{{ implode(', ', $kurang['semua']) }}">
    @csrf<input type="hidden" name="tanda">
    <div><strong id="cetakTeks">Unduh semua, {{ $peserta->count() }} peserta</strong><span class="sub" id="cetakSub">Jadi satu PDF siap cetak. Kalau hanya butuh beberapa, centang namanya di bawah.</span></div>
    <button class="tmb utama besar" name="jenis" value="syahadah">Unduh syahadah</button>
    <button class="tmb besar" name="jenis" value="raport">Unduh raport</button>
</form>
@if($kurang['semua'])<p class="alert alert-warning">Belum diisi untuk siapa pun: {{ implode(', ', $kurang['semua']) }}. Abaikan kalau memang tidak dipakai di pelatihan ini.</p>@endif
@if($ganda->isNotEmpty())<p class="alert alert-warning">{{ $ganda->count() }} peserta namanya sama dan mungkin terdaftar dua kali. Periksa yang bertanda "Mungkin ganda", lalu hapus yang tidak dipakai.</p>@endif
<div class="saring">
    <label><input type="checkbox" id="pilihSemua"> Centang semua</label>
    @if($jmlKurang)<label><input type="checkbox" id="saringKurang"> Hanya yang nilainya belum lengkap ({{ $jmlKurang }})</label>@endif
</div>
@endif
<div class="papan">
@if($peserta->isEmpty())<p class="kosong">Belum ada peserta. Bagikan link pendaftaran, atau tambahkan sendiri.</p>@else
<table class="tbl kartu">
    <thead><tr><th>Nama</th><th>Asal pimpinan</th><th>No. HP</th><th class="ang">Rata-rata</th><th>Predikat</th><th></th></tr></thead>
    <tbody>
    @foreach($peserta as $p)
        @php $rata = $p->averageRaportScore(); @endphp
        @php $k = implode(', ', $kurang['peserta'][$p->id] ?? []); @endphp
        <tr data-kurang="{{ $k }}" data-nama="{{ $p->nama }}">
            <td><label class="pilih-p"><input type="checkbox" form="cetak" name="ids[]" value="{{ $p->id }}"><span>{{ $p->nama }}<span class="sub">{{ $p->jenis_kelamin }}</span>@if($ganda->has($p->id))<span class="badge bg-warning">Mungkin ganda</span>@endif</span></label></td>
            <td data-l="Asal pimpinan">{{ $p->asal_pimpinan }}</td>
            <td data-l="No. HP">{{ $p->nomor_hp ?: '-' }}</td>
            <td data-l="Rata-rata" class="ang">{{ $rata > 0 ? $rata : '-' }}</td>
            <td data-l="Predikat"><span>{{ $rata > 0 ? $p->predikatRaport() . ', ' . $p->keteranganBimbingan() : 'Belum ada nilai' }}@if($k)<span class="sub belum-l">Belum: {{ $k }}</span>@endif</span></td>
            <td class="aksi-sel"><div class="aksi">
                <a class="tmb" href="{{ route('syahadah.export', $p->id) }}" @if($k) data-konfirmasi="Nilai {{ $p->nama }} belum lengkap" data-isi="Belum ada: {{ $k }}. Syahadah tetap bisa diunduh, tetapi rata-rata dan predikatnya bisa berubah setelah nilainya dilengkapi." data-ya="Tetap unduh" @endif>Syahadah</a>
                <a class="tmb" href="{{ route('raport.export', $p->id) }}" @if($k) data-konfirmasi="Nilai {{ $p->nama }} belum lengkap" data-isi="Belum ada: {{ $k }}. Raport tetap bisa diunduh, tetapi rata-rata dan predikatnya bisa berubah setelah nilainya dilengkapi." data-ya="Tetap unduh" @endif>Raport</a>
                @unless($kunci)
                <a class="tmb" href="{{ route('peserta.edit', $p->id) }}">Ubah</a>
                <form method="POST" action="{{ route('peserta.destroy', $p->id) }}" data-konfirmasi="Hapus {{ $p->nama }}?" data-isi="Dipindahkan ke Sampah bersama nilainya, dan masih bisa dipulihkan." data-ya="Hapus" data-bahaya>@csrf @method('DELETE')<button class="tmb hapus">Hapus</button></form>
                @endunless
            </div></td>
        </tr>
    @endforeach
    </tbody>
</table>
@endif
</div>
@push('styles')
<style>
.kepala-aksi{display:flex;gap:10px;flex-wrap:wrap}.cetak{display:flex;align-items:center;flex-wrap:wrap;gap:10px}.cetak>div{flex:1 1 300px;min-width:0;margin-right:8px}
.saring{display:flex;flex-wrap:wrap;gap:0 26px;margin:-12px 0 8px}.saring label,.pilih-p{display:flex;align-items:center;gap:11px;cursor:pointer}.saring label{min-height:44px;font-weight:500}
.saring input,.pilih-p input{width:22px;height:22px;flex:none;accent-color:var(--primary)}.pilih-p{font-weight:600!important;min-height:40px;font-size:inherit!important}.sub.belum-l{color:#8a4b00;max-width:300px}
.pilih-p .badge{margin-top:3px;white-space:nowrap}
@media(max-width:1150px){.sub.belum-l{max-width:none}}
@media(max-width:600px){.cetak .tmb{flex:1 1 140px}.saring{margin-top:-6px}}
</style>
@endpush
@push('scripts')
<script>
(function () {
    const f = document.getElementById('cetak'); if (!f) return;
    const baris = [...document.querySelectorAll('tr[data-nama]')], kotak = tr => tr.querySelector('.pilih-p input');
    const semua = document.getElementById('pilihSemua'), saring = document.getElementById('saringKurang');
    const teks = document.getElementById('cetakTeks'), sub = document.getElementById('cetakSub'), asal = [teks.textContent, sub.textContent];
    const tampil = () => baris.filter(tr => !tr.hidden), pilih = () => baris.filter(tr => kotak(tr).checked);
    function segar() {
        const n = pilih().length, t = tampil();
        teks.textContent = n ? 'Unduh yang dicentang, ' + n + ' peserta' : asal[0];
        sub.textContent = n ? 'Hapus semua centang untuk mengunduh semuanya.' : asal[1];
        semua.checked = n > 0 && t.every(tr => kotak(tr).checked); semua.indeterminate = n > 0 && !semua.checked;
    }
    semua.addEventListener('change', () => { tampil().forEach(tr => { kotak(tr).checked = semua.checked; }); segar(); });
    if (saring) saring.addEventListener('change', () => { baris.forEach(tr => { tr.hidden = saring.checked && !tr.dataset.kurang; if (tr.hidden) kotak(tr).checked = false; }); segar(); });
    document.addEventListener('change', e => { if (e.target.closest('.pilih-p')) segar(); });
    addEventListener('pageshow', segar);

    let sibuk = false;
    f.addEventListener('submit', async e => {
        e.preventDefault(); if (sibuk) return;
        const b = e.submitter || f.querySelector('button'), p = pilih(), yang = p.length ? p : baris, nama = b.value === 'raport' ? 'raport' : 'syahadah';
        const kurang = yang.filter(tr => tr.dataset.kurang);
        if (kurang.length) {
            const d = kurang.slice(0, 5).map(tr => tr.dataset.nama).join(', ') + (kurang.length > 5 ? ', dan ' + (kurang.length - 5) + ' lainnya' : '');
            if (!await konfirmasi({ judul: kurang.length + ' dari ' + yang.length + ' peserta nilainya belum lengkap', isi: d + '. ' + nama[0].toUpperCase() + nama.slice(1) + ' tetap bisa diunduh, tetapi predikat mereka bisa berubah setelah nilainya dilengkapi.', ya: 'Tetap unduh' })) return;
        }
        // Server memberi penanda (cookie) setelah filenya siap
        const tanda = Date.now().toString(36) + Math.random().toString(36).slice(2, 8), tulis = b.textContent;
        f.elements.tanda.value = tanda;
        const j = document.createElement('input'); j.type = 'hidden'; j.name = 'jenis'; j.value = b.value; f.append(j); f.submit(); j.remove();
        sibuk = true; b.textContent = 'Menyiapkan…'; f.querySelectorAll('button').forEach(x => { x.disabled = true; });
        const mulai = Date.now(), jam = setInterval(() => {
            if (!document.cookie.includes('unduh_' + tanda) && Date.now() - mulai < 300000) return;
            clearInterval(jam); sibuk = false; b.textContent = tulis; f.querySelectorAll('button').forEach(x => { x.disabled = false; });
            document.cookie = 'unduh_' + tanda + '=; Max-Age=0; path=/';
        }, 500);
    });
})();
</script>
@endpush
@endif
@endsection
