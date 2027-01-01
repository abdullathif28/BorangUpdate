{{--
    Kotak konfirmasi. Cara pakai:
    1. Form  : <form data-konfirmasi="Hapus Budi?" data-isi="Nilainya ikut terhapus." data-ya="Hapus" data-bahaya>
       Tambahkan data-alasan="Alasan penolakan" untuk meminta catatan (dikirim sebagai "catatan").
    2. Link  : <a href="..." data-konfirmasi="..." data-isi="..." data-ya="Tetap unduh">
    3. Script: if (await konfirmasi({judul, isi, ya, bahaya})) { ... }
--}}
<dialog class="tanya" id="tanya" aria-labelledby="tanyaJudul" aria-describedby="tanyaIsi">
    <h2 id="tanyaJudul"></h2>
    <p id="tanyaIsi"></p>
    <label id="tanyaAlasan" hidden><span></span><textarea rows="3" maxlength="500"></textarea></label>
    <div class="tanya-tombol"><button type="button" class="batal" data-jawab="0">Batal</button><button type="button" class="ya" data-jawab="1"></button></div>
</dialog>
<script>
(function () {
    const d = document.getElementById('tanya'), el = id => document.getElementById(id);
    let selesai = null;
    const jawab = v => { const f = selesai; selesai = null; if (d.open) d.close(); if (f) f(v); };
    d.addEventListener('click', e => { const b = e.target.closest('[data-jawab]'); if (b) jawab(b.dataset.jawab === '1'); });
    d.addEventListener('cancel', e => { e.preventDefault(); jawab(false); });
    window.konfirmasi = function (o) {
        if (selesai) return Promise.resolve(false);
        el('tanyaJudul').textContent = o.judul;
        el('tanyaIsi').textContent = o.isi || ''; el('tanyaIsi').hidden = !o.isi;
        el('tanyaAlasan').hidden = !o.alasan; el('tanyaAlasan').firstChild.textContent = o.alasan || ''; el('tanyaAlasan').lastChild.value = '';
        const ya = d.querySelector('.ya'); ya.textContent = o.ya || 'Ya'; ya.classList.toggle('bahaya', !!o.bahaya);
        d.showModal(); d.querySelector('.batal').focus();
        return new Promise(r => { selesai = r; });
    };
    document.addEventListener('submit', async e => {
        const f = e.target, x = f.dataset;
        if (!('konfirmasi' in x) || x.sudah) return;
        e.preventDefault();
        if (!await konfirmasi({ judul: x.konfirmasi, isi: x.isi, ya: x.ya, bahaya: 'bahaya' in x, alasan: x.alasan })) return;
        if (x.alasan) { const c = document.createElement('input'); c.type = 'hidden'; c.name = 'catatan'; c.value = el('tanyaAlasan').lastChild.value; f.append(c); }
        x.sudah = '1'; f.submit();
    });
    document.addEventListener('click', async e => {
        const a = e.target.closest('a[data-konfirmasi]'); if (!a) return;
        e.preventDefault(); const x = a.dataset;
        if (await konfirmasi({ judul: x.konfirmasi, isi: x.isi, ya: x.ya, bahaya: 'bahaya' in x })) location.href = a.href;
    });
    document.addEventListener('click', async e => {
        const b = e.target.closest('[data-salin]'); if (!b) return;
        const asal = b.textContent;
        try { await navigator.clipboard.writeText(b.dataset.salin); b.textContent = 'Tersalin'; } catch (g) { b.textContent = 'Gagal, salin manual'; }
        setTimeout(() => { b.textContent = asal; }, 1800);
    });
})();
</script>
