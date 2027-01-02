{{--
    Halaman penilaian untuk Observasi Materi, Pendalaman, Imamah, dan Games.
    Daftar indikatornya ada di app/Support/IndikatorPenilaian.php

    Variabel: $jenis, $daftarItem, $peserta, $observasi, $absensi, $pelatihan, $allPelatihan
--}}
@php
    $j = \App\Support\IndikatorPenilaian::jenis($jenis);
@endphp

@include('components.pelatihan-selector', ['allPelatihan' => $allPelatihan ?? collect(), 'pelatihan' => $pelatihan ?? null])

@if(empty($pelatihan))
    <p class="pn-kosong">Pilih pelatihan dulu untuk mulai menilai.</p>
@elseif($daftarItem->isEmpty())
    <p class="pn-kosong">Pelatihan ini belum punya daftar {{ strtolower($j['sebutan']) }}. Tambahkan dulu lewat menu Daftar Pelatihan.</p>
@elseif($peserta->isEmpty())
    <p class="pn-kosong">Belum ada peserta di pelatihan ini. Tambahkan dulu lewat menu Data Peserta.</p>
@else
@php
    $nilai = [];
    foreach ($observasi as $kunci => $baris) {
        [$centang, $lama] = \App\Support\IndikatorPenilaian::centang($jenis, $baris);
        $hadir  = $absensi[$kunci]->hadir ?? true;
        $kosong = !str_contains($centang, '1');
        $nilai[$kunci] = ['c' => $centang, 't' => !$hadir && $kosong, 'z' => $hadir && $kosong]
            + ($lama ? ['l' => $baris->afektif + $baris->kognitif + $baris->psikomotorik] : []);
    }
    $isi = [
        'alamat'    => route("penilaian.$jenis", [], false),
        'simpanan'  => 'borang:' . auth()->id() . ':' . $jenis . ':' . $pelatihan->id,
        'indikator' => $j['indikator'],
        'item'      => $daftarItem->map(fn($i) => ['id' => $i->id, 'n' => $i->{$j['nama']}])->values(),
        'peserta'   => $peserta->map(fn($p) => ['id' => $p->id, 'n' => $p->nama, 'a' => $p->asal_pimpinan])->values(),
        'nilai'     => (object) $nilai,
        'kunci'     => $pelatihan->nilaiTerkunci(),
    ];
@endphp

<div id="pn">
    <div class="pn-atas">
        <label class="pn-pilih">{{ $j['sebutan'] }}
            <select id="pnItem"></select>
        </label>
        <div class="pn-mode" id="pnMode" role="group" aria-label="Cara menilai"></div>
    </div>
    <div class="pn-maju" id="pnMaju"><i id="pnBar"></i><span id="pnJumlah"></span></div>
    <div class="pn-dua" id="pnDua">
        <section id="pnDaftar" aria-label="Daftar peserta">
            <div class="pn-cari"><input id="pnCari" type="search" placeholder="Cari nama" aria-label="Cari nama" autocomplete="off"><button type="button" id="pnTutup">Tutup</button></div>
            <label class="pn-saring"><input id="pnBelum" type="checkbox"> Hanya yang belum dinilai</label>
            <ul id="pnOrang"></ul>
        </section>
        <section id="pnLembar"></section>
    </div>
</div>
<div class="pn-bawah">
    <div class="pn-total"><b id="pnTotal"></b><small id="pnStatus" role="status"></small></div>
    <button type="button" class="pn-mundur" id="pnMundur">&lsaquo;</button>
    <button type="button" class="pn-lanjut" id="pnLanjut"></button>
</div>
<noscript><p class="pn-kosong">Halaman ini membutuhkan JavaScript. Aktifkan di pengaturan browser.</p></noscript>

@push('styles')
<style>
#pn{padding-bottom:96px;font-size:16px;line-height:1.45}
#pn button,#pn input,#pn select,.pn-bawah button{font:inherit;color:inherit}
#pn button,.pn-bawah button{cursor:pointer;background:none;border:0}
#pn :focus-visible,.pn-bawah :focus-visible{outline:3px solid #5b93dd;outline-offset:2px}
.pn-kosong{padding:28px 0;font-size:16px;color:var(--text-muted)}
.pn-pilih{display:block;font-weight:600}
.pn-pilih select{display:block;width:100%;min-height:48px;margin-top:4px;padding:0 12px;border:1px solid #87909c;border-radius:8px;background:#fff;font-weight:500!important}
.pn-mode{display:flex;gap:22px;margin-top:12px;border-bottom:1px solid var(--border-light)}
.pn-mode button{min-height:46px;font-weight:600!important;color:var(--text-muted)!important;border-bottom:4px solid transparent!important}
.pn-mode button[aria-pressed=true]{color:var(--primary)!important;border-color:var(--primary)!important}
.pn-maju{margin-top:14px;display:flex;align-items:center;gap:12px}.pn-maju i{flex:1;height:8px;background:var(--border-light);border-radius:5px;overflow:hidden}
.pn-maju i::after{content:"";display:block;height:100%;width:var(--p,0%);background:var(--primary);transition:width .3s}
.pn-dua{margin-top:16px}.redup{color:var(--text-muted)}
#pnDaftar{display:none}#pnDaftar.buka{display:block;position:fixed;inset:0;z-index:1100;background:#fff;overflow:auto;padding:0 16px 24px}
.pn-cari{position:sticky;top:0;background:#fff;padding:12px 0;display:flex;gap:8px;z-index:1}
.pn-cari input{background:#fff!important;flex:1;min-width:0;min-height:48px;padding:0 12px;border:1px solid #87909c;border-radius:8px}.pn-cari button{min-width:72px;font-weight:600!important}
.pn-saring{display:flex;align-items:center;gap:10px;min-height:44px}.pn-saring input{width:22px;height:22px;accent-color:var(--primary)}
#pnOrang{list-style:none}#pnOrang button{width:100%;min-height:54px;display:flex;align-items:center;gap:12px;text-align:left;padding:6px 8px;border-bottom:1px solid var(--border-light)}
#pnOrang span{flex:1;min-width:0;font-weight:600;line-height:1.2;overflow-wrap:anywhere}#pn small{display:block;font-weight:400;font-size:14px;color:var(--text-muted)}
#pnOrang em{font-style:normal;font-weight:700;font-size:18px}#pnOrang em.b{font-weight:400;font-size:14px;color:var(--text-muted)}#pnOrang em.t{color:#c81e28}
#pn #pnOrang button[aria-current=true]{background:var(--primary-light)}
.pn-siapa{display:flex;gap:12px;align-items:flex-start}.pn-siapa>div{flex:1;min-width:0}.pn-siapa h2{font-size:25px;line-height:1.15;font-weight:700;overflow-wrap:anywhere}
#pn .pn-siapa button{background:#fff;min-height:44px;padding:0 14px!important;border:1px solid #87909c!important;border-radius:8px;font-weight:600!important;white-space:nowrap}
.pn-hadir{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin:14px 0 4px}
.pn-hadir button{min-height:46px;border:1px solid #87909c!important;border-radius:8px;font-weight:600!important}
#pn .pn-hadir button{background:#fff}#pn .pn-hadir button[aria-pressed=true]{background:var(--primary-light);color:var(--primary)!important;border:2px solid var(--primary)!important}
#pn .pn-hadir .tidak[aria-pressed=true]{background:#fbe9ea;color:#c81e28!important;border-color:#c81e28!important}
.pn-alat{display:flex;justify-content:space-between;gap:4px 18px;flex-wrap:wrap}.pn-alat button{min-height:44px;font-weight:600!important;color:var(--primary)!important;text-decoration:underline;text-underline-offset:3px}
.pn-catat{background:#fff6dd;border-radius:8px;padding:10px 14px;margin:8px 0;font-size:15px}
.pn-aspek{padding:12px 0 10px}.pn-aspek header{display:flex;align-items:baseline;gap:10px;padding-bottom:4px}.pn-aspek h3{font-size:19px;font-weight:700;flex:1}.pn-aspek header b{font-weight:600}
.pn-cek{display:flex;align-items:stretch;border-top:1px solid var(--border-light)}.pn-cek:last-child{border-bottom:1px solid var(--border-light)}
.pn-cek>button:first-child,.pn-org{flex:1;min-width:0;display:flex;align-items:center;gap:12px;min-height:58px;padding:9px 8px 9px 0!important;text-align:left;font-weight:500!important;line-height:1.3!important}
.pn-kotak{background:#fff;width:32px;height:32px;flex:none;border:2px solid #7b8591;border-radius:7px;display:grid;place-items:center}
[aria-pressed=true]>.pn-kotak{background:var(--primary);border-color:var(--primary)}[aria-pressed=true]>.pn-kotak::after{content:"";width:9px;height:16px;border:solid #fff;border-width:0 4px 4px 0;transform:translateY(-2px) rotate(45deg)}
.pn-tanya{width:44px;flex:none;font-weight:700!important;color:var(--text-muted)!important}.pn-tanya[aria-expanded=true]{color:var(--primary)!important;background:#e9eef5!important}
.pn-pandu{background:#e9eef5;padding:10px 14px;font-size:15px;border-radius:0 0 8px 8px}.pn-satu .pn-pandu{border-radius:8px;margin:10px 0 2px}
.pn-satu h2{font-size:22px;line-height:1.2;font-weight:700;margin-top:14px}
.pn-org{width:100%;border-bottom:1px solid var(--border-light)!important;font-weight:600!important}.pn-org span.nm{flex:1;min-width:0;overflow-wrap:anywhere}.pn-org em{font-style:normal;color:var(--text-muted);padding-right:8px}.pn-org:disabled{opacity:.55;cursor:default}
.pn-alat button:disabled{display:none}#pn .pn-cek button:disabled,#pn .pn-hadir button:disabled{cursor:default}#pn .pn-hadir button:disabled:not([aria-pressed=true]){opacity:.5}.pn-absen{padding:20px 0;font-size:17px}
.pn-bawah{position:fixed;left:0;right:0;bottom:0;background:#fff;border-top:1px solid #c5ccd5;z-index:90;padding:10px 16px;display:flex;align-items:center;gap:10px}
.pn-total{flex:1;min-width:0;line-height:1.1}.pn-total b{font-size:26px}.pn-total small{display:block;font-size:14px;color:var(--text-muted)}.pn-total small.gagal{color:#b3261e;font-weight:600}
.pn-bawah button{min-height:50px;border-radius:8px;font-weight:700!important;padding:0 18px}.pn-bawah .pn-mundur{border:1px solid #87909c;width:50px;padding:0;font-size:22px!important}.pn-bawah .pn-lanjut{background:var(--primary);color:#fff}
@media(min-width:601px){.pn-bawah{padding:10px 24px}.pn-org-grup{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:0 32px}}
@media(min-width:1024px){.pn-bawah{left:var(--sidebar-width);padding:10px 32px}}
@media(min-width:760px){
.pn-atas{display:flex;align-items:flex-end;justify-content:space-between;gap:24px}.pn-pilih{width:min(440px,100%)}.pn-mode{border:0;margin:0}
.pn-dua{display:grid;grid-template-columns:270px minmax(0,1fr);gap:32px}.pn-dua.penuh{display:block}
#pnDaftar{display:block;position:sticky;top:calc(var(--topbar-height) + 12px);align-self:start;max-height:calc(100vh - 180px);overflow:auto}.pn-dua.penuh #pnDaftar{display:none}
.pn-cari button,#pn .pn-siapa .pn-ganti{display:none}#pnOrang button{min-height:48px}.pn-cari{padding-top:2px;background:var(--bg-body)}
.pn-org-grup{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:0 32px}}
@media(min-width:1280px){
.pn-tiga{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:24px}.pn-org-grup{grid-template-columns:repeat(3,minmax(0,1fr))}.pn-tanya{width:32px}
#pnLembar{position:relative}.pn-orangnya .pn-hadir{width:290px;position:absolute;right:0;top:0;margin:0}.pn-orangnya .pn-siapa{padding-right:310px;min-height:56px}}
@media(prefers-reduced-motion:reduce){.pn-maju i::after{transition:none}}
</style>
@endpush

@push('scripts')
<script type="application/json" id="pnData">@json($isi, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT)</script>
<script>
(function () {
    'use strict';
    const D = JSON.parse(document.getElementById('pnData').textContent);
    const I = D.indikator, P = D.peserta, ITEM = D.item, N = D.nilai;
    const ASPEK = [['afektif', 'Afektif'], ['kognitif', 'Kognitif'], ['psikomotorik', 'Psikomotorik']];
    const $ = id => document.getElementById(id);
    const KOSONG = '0000000000', KUNCI = D.kunci;
    const aman = s => String(s ?? '').replace(/[&<>"']/g, c => '&#' + c.charCodeAt(0) + ';');

    // ---------- keadaan layar ----------
    const st = { i: 0, p: 0, k: 0, mode: 0 };
    let pandu = -1, batal = null;
    const LIHAT = D.simpanan + ':lihat';
    const ambil = k => { try { return JSON.parse(localStorage.getItem(k)); } catch (e) { return null; } };
    const taruh = (k, v) => { try { v ? localStorage.setItem(k, JSON.stringify(v)) : localStorage.removeItem(k); } catch (e) {} };
    const ingat = ambil(LIHAT);
    if (ingat) {
        st.i = Math.max(0, ITEM.findIndex(x => x.id === ingat.item));
        st.p = Math.max(0, P.findIndex(x => x.id === ingat.p));
        st.mode = ingat.mode ? 1 : 0;
    }

    // ---------- nilai: { c: "1100000000", t: tidak hadir, z: nilai 0 memang disengaja, l: jumlah nilai lama } ----------
    const kunci = (p, i = st.i) => ITEM[i].id + '_' + P[p].id;
    const data = (p, i) => N[kunci(p, i)] || { c: KOSONG };
    const ada = (o, k) => o.c[k] === '1';
    const total = o => o.t ? 0 : o.l ? o.l : (o.z || o.c.includes('1')) ? o.c.split('1').length * 10 - 10 : null;
    const beres = p => total(data(p)) !== null;
    const jumlahBeres = () => P.filter((_, p) => beres(p)).length;

    // ---------- menyimpan ke server, satu per satu, dan diulang kalau sinyal putus ----------
    const antre = ambil(D.simpanan) || {};
    let jalan = false, jam = null, galat = '', tunggu = 0, berhenti = false;
    const sah = {};
    ITEM.forEach(x => P.forEach(y => sah[x.id + '_' + y.id] = 1));
    Object.keys(antre).forEach(k => { if (sah[k]) N[k] = antre[k]; else delete antre[k]; });
    taruh(D.simpanan, Object.keys(antre).length ? antre : null);

    function ubah(p, o) {
        if (KUNCI) return;
        const k = kunci(p);
        N[k] = o;
        antre[k] = o;
        taruh(D.simpanan, antre);
        jadwal(500);
    }
    function jadwal(ms) { if (!berhenti) { clearTimeout(jam); jam = setTimeout(kirim, ms); } }
    async function kirim() {
        const semua = Object.keys(antre);
        if (jalan || berhenti || !semua.length) return;
        const item = semua[0].split('_')[0];
        const paket = semua.filter(k => k.split('_')[0] === item).slice(0, 500).map(k => [k, antre[k]]);
        jalan = true; status();
        let coba = 0;
        try {
            const r = await fetch(D.alamat, {
                method: 'POST', credentials: 'same-origin',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
                body: JSON.stringify({ item_id: +item, isi: paket.map(([k, o]) => ({ p: +k.split('_')[1], status: o.t ? 'tidak' : total(o) === null ? 'belum' : 'hadir', c: o.t ? KOSONG : o.c })) })
            });
            if (r.ok && (await r.json()).ok) {
                // Yang berubah lagi selama pengiriman tetap menunggu giliran
                paket.forEach(([k, o]) => { if (antre[k] === o) delete antre[k]; });
                galat = ''; tunggu = 0;
            } else if (r.status === 401 || r.status === 419) {
                berhenti = true; galat = 'Login habis. Muat ulang halaman, nilai akan dikirim lagi';
            } else if (r.status === 402) {
                berhenti = true; galat = 'Pelatihan belum dibayar, penilaian tertutup. Nilai tadi aman di perangkat ini';
            } else if (r.status === 423) {
                berhenti = true; galat = 'Pelatihan sudah dikunci. Nilai tidak tersimpan, muat ulang halaman';
                Object.keys(antre).forEach(k => delete antre[k]);
            } else if (r.status === 403 || r.status === 404 || r.status === 422) {
                berhenti = true; galat = 'Ditolak server. Muat ulang halaman';
                paket.forEach(([k]) => delete antre[k]);
            } else { coba = 1; galat = 'Server bermasalah, dicoba lagi'; }
        } catch (e) { coba = 1; galat = 'Sinyal putus. Nilai aman di perangkat ini'; }
        jalan = false;
        taruh(D.simpanan, Object.keys(antre).length ? antre : null);
        status();
        if (Object.keys(antre).length) { tunggu = coba ? Math.min(30000, (tunggu || 1500) * 2) : 0; jadwal(tunggu || 100); }
    }
    addEventListener('online', () => jadwal(0));
    addEventListener('beforeunload', e => { if (Object.keys(antre).length) { kirim(); e.preventDefault(); e.returnValue = ''; } });

    function status() {
        const sisa = Object.keys(antre).length, el = $('pnStatus');
        el.classList.toggle('gagal', !!galat);
        const simpan = galat || (sisa || jalan ? 'Menyimpan…' : 'Tersimpan');
        if (st.mode) { el.textContent = galat || (sisa || jalan ? 'memenuhi, menyimpan…' : 'memenuhi'); return; }
        const o = data(st.p);
        el.textContent = galat || (o.t ? 'Tidak hadir' + (sisa ? ', menyimpan…' : '') : beres(st.p) || sisa ? simpan : 'Belum dinilai');
    }

    // ---------- tampilan ----------
    const isiPandu = x => `<div class="pn-pandu"><b>Yang diamati:</b> ${aman(x[2])}</div>`;
    const lepasLama = '<p class="pn-catat">Nilai lama hanya menyimpan jumlahnya, jadi letak centangnya belum tentu sama dengan saat dinilai. Nilainya sendiri tetap benar.</p>';

    function perPeserta() {
        const o = data(st.p), p = P[st.p], sudah = beres(st.p);
        $('pnLembar').innerHTML = `<div class="pn-orangnya"><div class="pn-siapa"><div><h2>${aman(p.n)}</h2><p class="redup">${aman(p.a)}${p.a ? ', ' : ''}peserta ${st.p + 1} dari ${P.length}</p></div><button type="button" class="pn-ganti" data-do="daftar">Ganti peserta</button></div>
        <div class="pn-hadir" role="group" aria-label="Kehadiran"><button type="button" data-do="hadir" aria-pressed="${!o.t}">Hadir</button><button type="button" class="tidak" data-do="tidak" aria-pressed="${!!o.t}">Tidak hadir</button></div></div>`
        + (o.t ? `<p class="pn-absen">Dicatat tidak hadir, jadi nilai sesi ini 0.</p>${batal ? '<div class="pn-alat"><button type="button" data-do="batal">Batalkan</button></div>' : ''}`
        : `<div class="pn-alat"><button type="button" data-do="semua1">Centang semua</button>${batal ? '<button type="button" data-do="batal">Batalkan</button>' : sudah ? '<button type="button" data-do="hapus">Hapus nilai ini</button>' : '<button type="button" data-do="nol">Tidak ada yang terpenuhi</button>'}</div>${o.l ? lepasLama : ''}`
        + '<div class="pn-tiga">' + ASPEK.map(([a, n]) => {
            const l = I.map((x, k) => ({ x, k })).filter(y => y.x[0] === a);
            return `<section class="pn-aspek"><header><h3>${n}</h3><b>${l.filter(y => ada(o, y.k)).length * 10} dari ${l.length * 10}</b></header>` + l.map(({ x, k }) =>
                `<div class="pn-cek"><button type="button" data-k="${k}" aria-pressed="${ada(o, k)}"><span class="pn-kotak"></span><span>${aman(x[1])}</span></button><button type="button" class="pn-tanya" data-q="${k}" aria-expanded="${pandu === k}" aria-label="Yang diamati: ${aman(x[1])}">?</button></div>${pandu === k ? isiPandu(x) : ''}`).join('') + '</section>';
        }).join('') + '</div>');
        const t = total(o);
        $('pnTotal').textContent = t === null ? '–' : t;
        $('pnLanjut').textContent = 'Peserta berikutnya';
        $('pnMundur').setAttribute('aria-label', 'Peserta sebelumnya');
    }

    function perIndikator() {
        const x = I[st.k], hadir = P.map((_, p) => p).filter(p => !data(p).t), ya = hadir.filter(p => ada(data(p), st.k));
        const lama = P.some((_, p) => data(p).l);
        $('pnLembar').innerHTML = `<div class="pn-satu"><label class="pn-pilih">Indikator ${st.k + 1} dari ${I.length}<select id="pnInd">${I.map((q, k) => `<option value="${k}" ${k === st.k ? 'selected' : ''}>${k + 1}. ${aman(q[1])}</option>`).join('')}</select></label>
        <h2>${aman(x[1])}</h2><p class="redup">${ASPEK.find(a => a[0] === x[0])[1]}, 10 poin. Ketuk nama yang memenuhi.</p>${isiPandu(x)}${lama ? lepasLama : ''}
        <div class="pn-alat"><button type="button" data-do="semua2">${hadir.length && ya.length === hadir.length ? 'Kosongkan semua' : 'Centang semua yang hadir'}</button>${batal ? '<button type="button" data-do="batal">Batalkan</button>' : ''}</div>
        <div class="pn-org-grup">${P.map((n, p) => { const o = data(p), t = total(o); return `<button type="button" class="pn-org" data-o="${p}" aria-pressed="${!o.t && ada(o, st.k)}" ${o.t ? 'disabled' : ''}><span class="pn-kotak"></span><span class="nm">${aman(n.n)}<small>${aman(n.a)}</small></span><em>${o.t ? 'Tidak hadir' : t === null ? '' : t}</em></button>`; }).join('')}</div></div>`;
        $('pnTotal').textContent = `${ya.length} dari ${hadir.length}`;
        $('pnLanjut').textContent = st.k === I.length - 1 ? 'Lihat per peserta' : 'Indikator berikutnya';
        $('pnMundur').setAttribute('aria-label', 'Indikator sebelumnya');
    }

    function daftar() {
        const q = $('pnCari').value.trim().toLowerCase(), b = $('pnBelum').checked;
        $('pnOrang').innerHTML = P.map((x, p) => ({ x, p })).filter(y => y.x.n.toLowerCase().includes(q) && !(b && beres(y.p))).map(({ x, p }) => {
            const o = data(p), t = total(o);
            return `<li><button type="button" data-p="${p}" aria-current="${p === st.p}"><span>${aman(x.n)}<small>${o.t ? 'Tidak hadir' : aman(x.a)}</small></span><em class="${o.t ? 't' : t === null ? 'b' : ''}">${t === null ? 'Belum' : t}</em></button></li>`;
        }).join('') || `<li class="redup" style="padding:16px 0">${b && !q ? 'Semua peserta sudah dinilai.' : 'Tidak ada nama yang cocok.'}</li>`;
        const h = jumlahBeres();
        $('pnJumlah').textContent = `${h} dari ${P.length} sudah ada nilainya`;
        $('pnBar').style.setProperty('--p', h / P.length * 100 + '%');
    }

    function gambar() {
        $('pnMode').innerHTML = ['Per peserta', 'Per indikator'].map((t, i) => `<button type="button" data-m="${i}" aria-pressed="${i === st.mode}">${t}</button>`).join('');
        $('pnDua').classList.toggle('penuh', !!st.mode);
        $('pnMaju').hidden = !!st.mode; $('pnMaju').style.display = st.mode ? 'none' : '';
        st.mode ? perIndikator() : perPeserta();
        daftar(); status();
        if (KUNCI) document.querySelectorAll('#pnLembar [data-k],#pnLembar [data-o],#pnLembar [data-do]:not([data-do=daftar])').forEach(b => { b.disabled = true; });
        taruh(LIHAT, { item: ITEM[st.i].id, p: P[st.p].id, mode: st.mode });
    }
    const naik = () => { const y = $('pnLembar').getBoundingClientRect().top + scrollY - 84; if (scrollY > y) scrollTo({ top: y }); };
    const tutup = () => { $('pnDaftar').classList.remove('buka'); document.body.style.overflow = ''; };
    const pindah = p => { st.p = p; pandu = -1; batal = null; gambar(); tutup(); naik(); };
    const fokus = s => document.querySelector(s)?.focus({ preventScroll: true });
    const balik = (c, k) => c.slice(0, k) + (c[k] === '1' ? '0' : '1') + c.slice(k + 1);
    const catat = daftarP => { batal = daftarP.map(p => [p, N[kunci(p)] || { c: KOSONG }]); };

    const tanya = (judul, isi, ya, bahaya) => konfirmasi({ judul, isi, ya, bahaya });
    document.addEventListener('click', async e => {
        const b = e.target.closest('#pn button, .pn-bawah button');
        if (!b) return;
        const d = b.dataset, o = data(st.p);
        if (d.m) { st.mode = +d.m; pandu = -1; batal = null; return gambar(); }
        if (d.p) return pindah(+d.p);
        if (d.k) { batal = null; ubah(st.p, { c: balik(o.c, +d.k) }); gambar(); return fokus(`#pn [data-k="${d.k}"]`); }
        if (d.o) { batal = null; ubah(+d.o, { c: balik(data(+d.o).c, st.k) }); gambar(); return fokus(`#pn [data-o="${d.o}"]`); }
        if (d.q) { pandu = pandu === +d.q ? -1 : +d.q; gambar(); return fokus(`#pn [data-q="${d.q}"]`); }
        switch (d.do) {
            case 'daftar': $('pnDaftar').classList.add('buka'); document.body.style.overflow = 'hidden'; return;
            case 'tidak': {
                if (o.t) return;
                const n = total(o);
                if (!await tanya(`Tandai ${P[st.p].n} tidak hadir?`, n ? `Nilainya yang sekarang ${n} akan menjadi 0.` : 'Nilai sesi ini menjadi 0.', 'Tidak hadir', true)) return;
                catat([st.p]); ubah(st.p, { c: KOSONG, t: true }); return gambar();
            }
            case 'hadir':
                if (!o.t) return;
                if (!await tanya(`Ubah ${P[st.p].n} menjadi hadir?`, 'Tanda tidak hadirnya dihapus dan peserta ini perlu dinilai lagi.', 'Hadir')) return;
                catat([st.p]); ubah(st.p, { c: KOSONG }); return gambar();
            case 'nol':
                if (!await tanya(`Beri nilai 0 untuk ${P[st.p].n}?`, 'Peserta hadir, tetapi tidak ada indikator yang terpenuhi.', 'Beri nilai 0')) return;
                catat([st.p]); ubah(st.p, { c: KOSONG, z: true }); return gambar();
            case 'hapus':
                if (!await tanya(`Hapus nilai ${P[st.p].n}?`, `Nilai ${total(o)} dihapus dan peserta ini kembali belum dinilai.`, 'Hapus nilai', true)) return;
                catat([st.p]); ubah(st.p, { c: KOSONG }); return gambar();
            case 'semua1':
                if (!await tanya(`Centang semua indikator untuk ${P[st.p].n}?`, 'Nilainya menjadi 100.', 'Centang semua')) return;
                catat([st.p]); ubah(st.p, { c: '1111111111' }); return gambar();
            case 'semua2': {
                const h = P.map((_, p) => p).filter(p => !data(p).t), penuh = h.every(p => ada(data(p), st.k)), n = h.filter(p => ada(data(p), st.k) === penuh).length;
                if (!h.length) return;
                if (!await tanya(penuh ? 'Kosongkan indikator ini?' : 'Centang indikator ini untuk semua yang hadir?', penuh ? `${n} peserta kehilangan 10 poin.` : `${n} peserta mendapat 10 poin.`, penuh ? 'Kosongkan' : 'Centang semua', penuh)) return;
                catat(h);
                h.forEach(p => { const x = data(p); if (ada(x, st.k) === penuh) ubah(p, { c: balik(x.c, st.k) }); });
                return gambar();
            }
            case 'batal': batal.forEach(([p, x]) => ubah(p, { ...x })); batal = null; return gambar();
        }
        if (b.id === 'pnTutup') return tutup();
        if (b.id === 'pnMundur') {
            if (!st.mode) return pindah((st.p + P.length - 1) % P.length);
            st.k = (st.k + I.length - 1) % I.length; batal = null; gambar(); return naik();
        }
        if (b.id === 'pnLanjut') {
            if (st.mode) { batal = null; if (st.k === I.length - 1) { st.mode = 0; st.k = 0; } else st.k++; gambar(); return naik(); }
            // Lompat ke yang belum dinilai. Kalau semua sudah, ke nama berikutnya saja
            for (let n = 1; n <= P.length; n++) { const p = (st.p + n) % P.length; if (!beres(p)) return pindah(p); }
            return pindah((st.p + 1) % P.length);
        }
    });
    document.addEventListener('change', e => {
        if (e.target.id === 'pnItem') { st.i = +e.target.value; batal = null; pandu = -1; gambar(); }
        if (e.target.id === 'pnInd') { st.k = +e.target.value; batal = null; gambar(); }
    });
    $('pnCari').addEventListener('input', daftar);
    $('pnBelum').addEventListener('change', daftar);
    addEventListener('keydown', e => { if (e.key === 'Escape') tutup(); });

    $('pnItem').innerHTML = ITEM.map((x, i) => `<option value="${i}">${aman(x.n)}</option>`).join('');
    $('pnItem').value = st.i;
    gambar();
    if (Object.keys(antre).length) kirim();
})();
</script>
@endpush
@endif
