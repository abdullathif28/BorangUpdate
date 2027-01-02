@extends('layouts.admin')
@section('title', 'Rekapitulasi')
@section('page-title', 'Rekapitulasi')
@section('page-subtitle', '')

@section('content')

@include('components.pelatihan-selector', ['allPelatihan' => $allPelatihan ?? collect(), 'pelatihan' => $pelatihan ?? null])
@if(empty($pelatihan))
<p class="kosong">Pilih pelatihan dulu untuk melihat rekapitulasinya.</p>
@elseif($peserta->isEmpty())
<p class="kosong">Belum ada peserta di pelatihan ini.</p>
@else
@php
    $kunci = $pelatihan->nilaiTerkunci();
    // [judul, daftar sesi, kolom nama, relasi nilai, kolom kunci]
    $kelompok = [
        ['Materi', $materiList, 'nama_materi', 'observasiProses', 'materi_id'],
        ['Pendalaman', $materiList, 'nama_materi', 'observasiPendalaman', 'materi_id'],
        ['Imamah', $imamahList, 'nama_kajian', 'observasiImamah', 'imamah_id'],
        ['Games', $gamesList, 'nama_games', 'observasiGames', 'games_id'],
    ];
@endphp
<div class="kepala">
    <label class="rk-pilih"><input type="checkbox" id="rkRinci"> Tampilkan nilai tiap sesi</label>
    <a class="tmb besar" href="{{ route('ranking.export') }}" @if($kurang['peserta']) data-konfirmasi="Nilai {{ count($kurang['peserta']) }} dari {{ $peserta->count() }} peserta belum lengkap" data-isi="Rata-rata mereka baru dihitung dari nilai yang sudah ada, jadi peringkatnya masih bisa berubah." data-ya="Tetap unduh" @endif>Unduh peringkat (PDF)</a>
</div>
<form action="{{ route('rekapitulasi.store') }}" method="POST" id="rk" novalidate>
    @csrf
    <div class="papan geser">
        <table class="tbl rk">
            <thead>
                <tr>
                    <th class="nm">Nama</th><th>Pretest</th><th>Posttest</th><th class="ang">Hafalan</th>
                    @foreach($kelompok as [$judul, $sesi, $nama])
                        <th class="ang rk-rata">{{ $judul }}</th>
                        @foreach($sesi as $x)<th class="rk-sesi"><span class="sub">{{ $judul }}</span>{{ $x->$nama }}</th>@endforeach
                    @endforeach
                    <th class="ang">Rata-rata</th><th>Predikat</th><th></th>
                </tr>
            </thead>
            <tbody>
            @foreach($peserta as $p)
                @php $k = implode(', ', $kurang['peserta'][$p->id] ?? []); @endphp
                <tr>
                    <td class="nm">{{ $loop->iteration }}. {{ $p->nama }}<span class="sub">{{ $p->asal_pimpinan }}</span></td>
                    @foreach(['pretest', 'posttest'] as $tes)
                    <td><input type="number" inputmode="numeric" min="0" max="100" name="{{ $tes }}[{{ $p->id }}]" value="{{ $p->$tes }}" placeholder="-" aria-label="{{ ucfirst($tes) }} {{ $p->nama }}" @class(['rk-isi', 'salah' => $p->$tes > 100]) @disabled($kunci)></td>
                    @endforeach
                    <td class="ang">{{ $p->hafalanNilai->isEmpty() ? '-' : round($p->hafalan_score, 1) }}</td>
                    @foreach($kelompok as [$judul, $sesi, $nama, $relasi, $fk])
                        @php
                            $isi = $p->$relasi->keyBy($fk);
                            $n   = $sesi->map(fn($x) => ($o = $isi->get($x->id)) ? $o->afektif + $o->kognitif + $o->psikomotorik : null);
                        @endphp
                        <td class="ang rk-rata">{{ ($ada = $n->filter(fn($v) => !is_null($v)))->count() ? round($ada->avg(), 1) : '-' }}</td>
                        @foreach($n as $v)<td class="ang rk-sesi">{{ $v ?? '-' }}</td>@endforeach
                    @endforeach
                    <td class="ang"><strong>{{ $p->rata_akhir }}</strong></td>
                    <td>{{ $p->predikat_akhir }}<span class="sub">{{ in_array($p->predikat_akhir, ['A', 'B', 'C']) ? 'Lulus' : 'Telah mengikuti' }}</span>@if($k)<span class="sub rk-kurang" title="Belum: {{ $k }}">Belum lengkap</span>@endif</td>
                    <td>@isset($tahan[$p->id])<span class="sub">Belum dibayar</span>@else <a class="tmb" href="{{ route('raport.export', $p->id) }}" @if($k) data-konfirmasi="Nilai {{ $p->nama }} belum lengkap" data-isi="Belum ada: {{ $k }}. Raport tetap bisa diunduh, tetapi rata-rata dan predikatnya bisa berubah setelah nilainya dilengkapi." data-ya="Tetap unduh" @endif>Raport</a> @endisset</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    @if($peserta->contains(fn($p) => max($p->pretest, $p->posttest) > 100))
    <p class="alert alert-warning">Nilai yang ditandai merah lebih dari 100, jadi rata-rata dan predikat peserta itu terlalu tinggi. Betulkan dulu sebelum raport dan syahadahnya dibagikan.</p>
    @endif
    <p class="sub">Peserta diurutkan dari rata-rata tertinggi. Kolom Materi, Pendalaman, Imamah, dan Games adalah rata-rata sesi yang sudah dinilai. Tanda "-" berarti belum diisi dan tidak ikut dihitung, sedangkan 0 ikut dihitung. Hitungannya sama dengan raport dan syahadah.</p>
    <div class="bar-simpan" id="rkBar" hidden><span id="rkTeks" role="status"></span><button type="submit" class="tmb utama besar">Simpan</button></div>
</form>
@push('styles')
<style>
.rk{white-space:nowrap}.rk .nm{position:sticky;left:0;z-index:2;background:#fff;min-width:200px;max-width:240px;white-space:normal;box-shadow:1px 0 0 var(--border-light)}.rk th.nm{background:#f1f4f8;z-index:3}
.sub.rk-kurang{color:#8a4b00}
.rk-sesi{display:none}.rk.rinci-on .rk-sesi{display:table-cell}.rk th.rk-sesi{white-space:normal;min-width:130px;vertical-align:bottom}.rk.rinci-on .rk-rata{background:#f1f4f8;font-weight:600}
.tbl.rk td,.tbl.rk th{padding-left:9px;padding-right:9px}.rk-isi{width:66px;min-height:42px;padding:0 8px;border:1px solid #9aa4b1;border-radius:7px;font-size:16px;text-align:right;background:#fff;color:inherit}.rk-isi:disabled{border-color:transparent;background:none}.rk-isi.salah{border:2px solid #c81e28;color:#b3161f}.rk-isi.ubah{background:var(--primary-light);border-color:var(--primary)}
.rk-pilih{display:flex;align-items:center;gap:10px;min-height:44px}.rk-pilih input{width:22px;height:22px;accent-color:var(--primary)}
@media(max-width:768px){.rk .nm{min-width:150px;max-width:150px}.tbl.rk td,.tbl.rk th{padding-left:10px;padding-right:10px}}
</style>
@endpush
@push('scripts')
<script>
(function () {
    const f = document.getElementById('rk'), bar = document.getElementById('rkBar'), teks = document.getElementById('rkTeks');
    const isi = [...f.querySelectorAll('.rk-isi')];
    const beda = x => x.value !== x.defaultValue, salah = x => x.value === '' ? false : !(+x.value >= 0 && +x.value <= 100);
    let kirim = false;
    function cek() {
        isi.forEach(x => { x.classList.toggle('ubah', beda(x)); x.classList.toggle('salah', salah(x)); });
        const n = isi.filter(beda).length; bar.hidden = !n;
        teks.textContent = isi.some(x => beda(x) && salah(x)) ? 'Nilai harus antara 0 dan 100.' : n + ' nilai belum disimpan';
        return n;
    }
    f.addEventListener('input', cek);
    f.addEventListener('submit', e => {
        if (isi.some(x => beda(x) && salah(x))) { e.preventDefault(); isi.find(x => beda(x) && salah(x)).focus(); return; }
        // Hanya baris yang berubah yang dikirim, jadi tidak menimpa isian orang lain
        f.querySelectorAll('tbody tr').forEach(tr => { const x = [...tr.querySelectorAll('.rk-isi')]; if (!x.some(beda)) x.forEach(y => { y.disabled = true; }); });
        kirim = true;
    });
    addEventListener('beforeunload', e => { if (!kirim && cek()) { e.preventDefault(); e.returnValue = ''; } });
    document.getElementById('rkRinci').addEventListener('change', e => f.querySelector('.rk').classList.toggle('rinci-on', e.target.checked));
})();
</script>
@endpush
@endif
@endsection
