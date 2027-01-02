@extends('layouts.admin')
@section('title', 'Hafalan')
@section('page-title', 'Hafalan')
@section('page-subtitle', '')

@section('content')

@include('components.pelatihan-selector', ['allPelatihan' => $allPelatihan, 'pelatihan' => $pelatihan ?? null])
@if(!$pelatihan)
<p class="kosong">Pilih pelatihan dulu untuk menilai hafalan.</p>
@elseif($ayat->isEmpty())
<p class="kosong">Pelatihan ini tidak punya daftar ayat hafalan.</p>
@elseif($peserta->isEmpty())
<p class="kosong">Belum ada peserta di pelatihan ini.</p>
@else
@php $kunci = $pelatihan->nilaiTerkunci(); $jml = $ayat->count(); @endphp
<div class="kepala"><p>Ketuk ayat yang sudah dihafal. Hafal semua {{ $jml }} ayat bernilai 100.</p></div>
<form action="{{ route('hafalan.store') }}" method="POST" id="hf">
    @csrf
    <div class="papan">
    @foreach($peserta as $p)
        @php $sudah = isset($hafalanData[$p->id]); @endphp
        <fieldset class="hf" data-sudah="{{ $sudah ? 1 : 0 }}" @disabled($kunci)>
            <input type="hidden" name="peserta_ids[]" value="{{ $p->id }}" disabled>
            <legend>{{ $p->nama }}<span class="sub">{{ $p->asal_pimpinan }}</span></legend>
            <div class="hf-ayat">
                @foreach($ayat as $a)
                <label><input type="checkbox" name="hafal[{{ $p->id }}][{{ $a->id }}]" value="1" @checked($hafalanData[$p->id][$a->id]->hafal ?? false)><span>{{ $a->nama_ayat }}</span></label>
                @endforeach
            </div>
            <div class="hf-nilai"><b></b><button type="button" class="hf-nol">Tidak hafal satu pun</button></div>
        </fieldset>
    @endforeach
    </div>
    <div class="bar-simpan" id="hfBar" hidden><span id="hfTeks" role="status"></span><button type="submit" class="tmb utama besar">Simpan</button></div>
</form>
@push('styles')
<style>
.hf{border:0;border-bottom:1px solid var(--border-light);padding:12px 18px;display:grid;grid-template-columns:230px minmax(0,1fr) 150px;gap:8px 20px;align-items:center;min-width:0}.hf:last-child{border-bottom:0}
.hf legend{float:left;font-weight:600;line-height:1.25;overflow-wrap:anywhere;padding:0;min-width:0}.hf.ubah{background:var(--primary-light)}
.hf-ayat{display:flex;flex-wrap:wrap;gap:8px}.hf-ayat label{position:relative;cursor:pointer}.hf-ayat input{position:absolute;opacity:0;inset:0;width:100%;height:100%;cursor:inherit}
.hf-ayat span{display:flex;align-items:center;min-height:44px;padding:4px 14px;border:1px solid #87909c;border-radius:8px;background:#fff;font-weight:500}.hf-ayat input:checked+span{background:var(--primary);border-color:var(--primary);color:#fff;font-weight:600}.hf-ayat input:checked+span::before{content:"";width:7px;height:12px;border:solid #fff;border-width:0 3px 3px 0;transform:translateY(-2px) rotate(45deg);margin-right:10px;flex:none}.hf-ayat input:focus-visible+span{outline:3px solid #5b93dd;outline-offset:2px}
.hf-nilai{text-align:right}.hf-nilai b{font-size:20px;display:block}.hf-nilai b.belum{font-size:15px;font-weight:400;color:var(--text-muted)}.hf-nol{border:0;background:none;color:var(--primary);font:inherit;font-size:15px;font-weight:600;text-decoration:underline;text-underline-offset:3px;cursor:pointer;min-height:36px;padding:0}.hf-nol[hidden],.hf:disabled .hf-nol{display:none}.hf:disabled label{cursor:default}
@media(max-width:1100px){.hf{grid-template-columns:minmax(0,1fr) auto}.hf-ayat{grid-column:1/-1;grid-row:2}}
@media(max-width:768px){.hf{padding:14px 16px}}
</style>
@endpush
@push('scripts')
<script>
(function () {
    const f = document.getElementById('hf'), bar = document.getElementById('hfBar'), teks = document.getElementById('hfTeks'), baris = [...f.querySelectorAll('.hf')];
    let kirim = false;
    const kotak = b => [...b.querySelectorAll('input[type=checkbox]')], beda = b => b.dataset.nol === '1' || kotak(b).some(x => x.checked !== x.defaultChecked);
    function cek() {
        baris.forEach(b => {
            const k = kotak(b), n = k.filter(x => x.checked).length, ubah = beda(b), ada = b.dataset.sudah === '1' || ubah, el = b.querySelector('b');
            if (n) b.dataset.nol = '0';
            b.classList.toggle('ubah', ubah);
            el.textContent = ada ? Math.round(n / k.length * 1000) / 10 : 'Belum dinilai'; el.classList.toggle('belum', !ada);
            b.querySelector('.hf-nol').hidden = ada;
            b.querySelector('input[type=hidden]').disabled = !ubah;
        });
        const n = baris.filter(beda).length; bar.hidden = !n; teks.textContent = n + ' peserta belum disimpan'; return n;
    }
    f.addEventListener('change', cek);
    f.addEventListener('click', e => { const b = e.target.closest('.hf-nol'); if (b) { b.closest('.hf').dataset.nol = '1'; cek(); } });
    f.addEventListener('submit', () => { cek(); kirim = true; });
    addEventListener('beforeunload', e => { if (!kirim && cek()) { e.preventDefault(); e.returnValue = ''; } });
    cek();
})();
</script>
@endpush
@endif
@endsection
