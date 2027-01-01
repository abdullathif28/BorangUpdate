{{--
    Pilihan tingkat, provinsi, dan kabupaten/kota. Dipakai di pendaftaran, tambah admin, dan ubah admin.
    $akun  : akun yang sedang diubah (boleh kosong)
--}}
@php
    use App\Support\Wilayah;
    $akun    = $akun ?? null;
    $nilai   = ['t' => old('tingkat_pimpinan', $akun?->tingkat_pimpinan), 'p' => old('kode_provinsi', $akun?->kode_provinsi), 'd' => old('kode_daerah', $akun?->kode_daerah)];
    $pakai   = Wilayah::terpakai($akun?->id);
    $wajib   = $akun === null;
@endphp
<div class="form-group">
    <label class="form-label" for="wlTingkat">Tingkat pimpinan <span style="color:red">*</span></label>
    <select id="wlTingkat" name="tingkat_pimpinan" class="form-control form-select" required>
        <option value="">Pilih tingkat</option>
        @foreach(['Wilayah' => 'Pimpinan Wilayah (provinsi)', 'Daerah' => 'Pimpinan Daerah (kabupaten/kota)'] as $k => $n)<option value="{{ $k }}" @selected($nilai['t'] === $k)>{{ $n }}</option>@endforeach
    </select>
    @if($wajib)<small style="display:block;margin-top:5px;color:#5b6675">Cabang dan Ranting tidak perlu akun. Pelatihannya didaftarkan lewat akun Daerah.</small>@endif
</div>
<div class="form-group">
    <label class="form-label" for="wlProvinsi">Provinsi @if($wajib)<span style="color:red">*</span>@endif</label>
    <select id="wlProvinsi" name="kode_provinsi" class="form-control form-select" @required($wajib)>
        <option value="">{{ $wajib ? 'Pilih provinsi' : 'Belum dihubungkan' }}</option>
        @foreach(Wilayah::semua() as $k => $p)<option value="{{ $k }}" @selected((string) $nilai['p'] === (string) $k)>{{ $p['nama'] }}</option>@endforeach
    </select>
</div>
<div class="form-group" id="wlDaerahKotak" hidden>
    <label class="form-label" for="wlDaerah">Kabupaten atau kota <span style="color:red">*</span></label>
    <select id="wlDaerah" name="kode_daerah" class="form-control form-select"></select>
</div>
<p id="wlHasil" style="margin:-4px 0 18px;font-size:14px" role="status" hidden></p>
<script>
(function () {
    const D = @json(array_map(fn ($p) => $p['daerah'], Wilayah::semua())), N = @json(array_map(fn ($p) => $p['nama'], Wilayah::semua())), PAKAI = new Set(@json($pakai)), BARU = @json($wajib);
    const el = id => document.getElementById(id), t = el('wlTingkat'), p = el('wlProvinsi'), d = el('wlDaerah'), kotak = el('wlDaerahKotak'), hasil = el('wlHasil');
    const nama = (pr, kd) => { const n = D[pr][kd], inti = n.replace(/^Kabupaten /, ''); return 'PD IPM ' + (Object.values(D[pr]).includes('Kota ' + inti) ? n : inti); };
    function segar(pilih) {
        const daerah = t.value === 'Daerah';
        [...p.options].forEach(o => { if (!o.value) return; const isi = !daerah && t.value && PAKAI.has(o.value); o.disabled = isi; o.textContent = N[o.value] + (isi ? ' (sudah punya akun)' : ''); });
        if (p.selectedOptions[0]?.disabled) p.value = '';
        kotak.hidden = !(daerah && p.value); d.required = daerah && (BARU || !!p.value); d.disabled = kotak.hidden;
        if (!kotak.hidden) {
            d.replaceChildren(new Option('Pilih kabupaten atau kota', ''), ...Object.entries(D[p.value]).sort((a, b) => a[1].localeCompare(b[1], 'id')).map(([k, n]) => { const o = new Option(n + (PAKAI.has(k) ? ' (sudah punya akun)' : ''), k); o.disabled = PAKAI.has(k); return o; }));
            if (pilih && D[p.value][pilih] && !PAKAI.has(pilih)) d.value = pilih;
        }
        teks();
    }
    function teks() {
        const n = !BARU || !p.value ? '' : t.value === 'Wilayah' ? 'PW IPM ' + N[p.value] : d.value ? nama(p.value, d.value) : '';
        hasil.hidden = !n; hasil.textContent = n ? 'Akun ini akan bernama ' + n + '.' : '';
    }
    t.addEventListener('change', () => segar(d.value)); p.addEventListener('change', () => segar()); d.addEventListener('change', teks);
    segar(@json($nilai['d']));
})();
</script>
