<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Syahadah - {{ $peserta->nama }}</title>
    <style>
        /* ===== PAGE SETUP ===== */
        @page {
            size: A4 landscape;
            margin: 0;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Times New Roman', serif;
            background: white;
        }

        /* ===== HALAMAN ===== */
        .halaman {
            width: 297mm;
            height: 210mm;
            position: relative;
            overflow: hidden;
            page-break-after: always;
        }
        .halaman:last-child { page-break-after: avoid; }

        /* ===== ORNAMEN BORDER ===== */
        .outer-border {
            position: absolute; inset: 7mm;
            border: 3.5px solid #0f4c81;
        }
        .inner-border {
            position: absolute; inset: 10mm;
            border: 1px solid #b8960c;
        }
        .corner {
            position: absolute;
            width: 18mm; height: 18mm;
        }
        .corner-tl { top: 7mm;  left: 7mm;  border-top: 5px solid #b8960c; border-left: 5px solid #b8960c; }
        .corner-tr { top: 7mm;  right: 7mm; border-top: 5px solid #b8960c; border-right: 5px solid #b8960c; }
        .corner-bl { bottom: 7mm; left: 7mm;  border-bottom: 5px solid #b8960c; border-left: 5px solid #b8960c; }
        .corner-br { bottom: 7mm; right: 7mm; border-bottom: 5px solid #b8960c; border-right: 5px solid #b8960c; }

        /* Watermark */
        .watermark {
            position: absolute; top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            font-size: 110pt; font-weight: 900;
            color: rgba(15, 76, 129, 0.04);
            white-space: nowrap; pointer-events: none; z-index: 0;
            letter-spacing: -4px;
        }

        /* ===== KONTEN DALAM BORDER ===== */
        .page-content {
            position: absolute;
            inset: 13mm;
            z-index: 1;
            display: flex;
            flex-direction: column;
        }

        /* ===== HEADER (shared) ===== */
        .header {
            display: flex;
            align-items: center;
            gap: 14px;
            padding-bottom: 8px;
            border-bottom: 2.5px solid #0f4c81;
            margin-bottom: 10px;
            flex-shrink: 0;
        }
        .logo-circle {
            width: 46px; height: 46px;
            background: #0f4c81;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: white; font-weight: 900; font-size: 13px;
            flex-shrink: 0;
        }
        .header-text { flex: 1; text-align: center; }
        .header-text .org   { font-size: 8pt; letter-spacing: 2px; color: #555; text-transform: uppercase; }
        .header-text h1     { font-size: 22pt; color: #0f4c81; font-weight: 900; letter-spacing: 3px; line-height: 1.1; }
        .header-text .sub   { font-size: 8pt; color: #777; }
        .header-text .event { font-size: 8.5pt; color: #b8960c; font-weight: 700; margin-top: 2px; }

        /* ===================================================
           HALAMAN 1: DATA DIRI + TANDA TANGAN
        =================================================== */
        .h1-body {
            flex: 1;
            display: flex;
            gap: 14mm;
            overflow: hidden;
        }

        /* Kiri: nama + info + teks lulus */
        .h1-main { flex: 1.1; display: flex; flex-direction: column; }

        .diberikan {
            font-size: 8.5pt; color: #555;
            text-align: center; letter-spacing: 1px;
            text-transform: uppercase; margin-bottom: 5px;
        }
        .nama-peserta {
            font-size: 21pt; color: #0f4c81; font-weight: 900;
            text-align: center; font-style: italic;
            border-bottom: 2px solid #b8960c;
            padding-bottom: 4px; margin-bottom: 8px;
        }
        .info-grid {
            display: grid; grid-template-columns: 1fr 1fr;
            gap: 3px 14px; margin-bottom: 10px;
        }
        .info-item { font-size: 8pt; }
        .info-item .lbl { color: #777; }
        .info-item .val { font-weight: 700; color: #1a1a1a; }

        .telah-text {
            font-size: 8.5pt; color: #333; text-align: center;
            line-height: 1.6;
        }
        .telah-text strong { color: #0f4c81; }

        .moto {
            text-align: center; font-style: italic;
            font-size: 8pt; color: #888;
            border-top: 1px dashed #ddd;
            padding-top: 5px; margin-top: 6px;
        }

        /* Kanan: predikat + tanda tangan */
        .h1-right {
            width: 72mm;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
        }

        .predikat-box {
            width: 100%;
            text-align: center;
            padding: 10px 8px;
            border: 2px solid #b8960c;
            border-radius: 8px;
            background: #fffbeb;
            margin-bottom: 10px;
        }
        .predikat-box .pred {
            font-size: 36pt; font-weight: 900;
            color: #0f4c81; line-height: 1;
        }
        .predikat-box .nilai {
            font-size: 12pt; font-weight: 700;
            color: #b8960c; margin-top: 2px;
        }
        .predikat-box .ket {
            font-size: 8pt; color: #92400e; font-weight: 600; margin-top: 3px;
        }

        .ttd-row {
            width: 100%;
            display: flex;
            justify-content: space-between;
            gap: 6px;
        }
        .ttd-block { text-align: center; flex: 1; }
        .ttd-lbl  { font-size: 7.5pt; color: #444; }
        .ttd-pos  { font-size: 7pt; color: #666; margin-bottom: 22px; }
        .ttd-line { border-bottom: 1px solid #333; margin-bottom: 3px; }
        .ttd-nama { font-weight: 700; font-size: 8pt; color: #0f4c81; }
        .ttd-nba  { font-size: 7pt; color: #777; }

        /* cert number + date */
        .cert-no {
            text-align: center;
            font-size: 7pt; color: #999;
            margin-top: 6px;
        }

        /* ===================================================
           HALAMAN 2: RAPORT NILAI (landscape)
        =================================================== */
        .h2-body {
            flex: 1;
            overflow: hidden;
        }

        /* Sub-judul raport */
        .raport-subtitle {
            text-align: center;
            font-size: 9pt;
            color: #555;
            margin-bottom: 8px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        /* Identitas peserta (ringkas) */
        .identitas-bar {
            display: flex;
            gap: 24px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 5px;
            padding: 7px 12px;
            margin-bottom: 8px;
            font-size: 8pt;
        }
        .identitas-bar .id-item { display: flex; gap: 5px; }
        .identitas-bar .id-label { color: #64748b; }
        .identitas-bar .id-val   { font-weight: 700; color: #1e293b; }

        /* Tabel nilai */
        table.nilai-raport {
            width: 100%;
            border-collapse: collapse;
            font-size: 8.5pt;
        }
        table.nilai-raport thead th {
            background: #0f4c81;
            color: white;
            padding: 5px 8px;
            text-align: left;
            font-size: 8pt;
        }
        table.nilai-raport thead th:nth-child(3) { text-align: center; width: 60px; }
        table.nilai-raport tbody td {
            padding: 4px 8px;
            border-bottom: 1px solid #f1f5f9;
        }
        table.nilai-raport tbody td:nth-child(3) {
            text-align: center; font-weight: 600; color: #0f4c81;
        }
        table.nilai-raport tbody tr.cat td {
            background: #eff6ff; color: #1e40af;
            font-weight: 700; font-size: 7.5pt;
            text-transform: uppercase; letter-spacing: 0.5px;
            padding: 3px 8px;
        }
        table.nilai-raport tbody tr:nth-child(even):not(.cat) td { background: #f8fafc; }
        table.nilai-raport tbody tr.summary td {
            font-weight: 700; background: #f1f5f9;
            border-top: 1.5px solid #e2e8f0;
        }
        table.nilai-raport tbody tr.summary td:nth-child(3) {
            font-size: 10pt; color: #0f4c81;
        }
        table.nilai-raport tbody tr.predikat-final td {
            background: #0f4c81; color: white;
            font-weight: 700; text-align: center;
            padding: 6px;
        }

        /* Tanda tangan halaman 2 */
        .ttd-h2 {
            display: flex;
            justify-content: space-between;
            margin-top: 8px;
            padding-top: 6px;
            border-top: 1px solid #e2e8f0;
        }
    </style>
</head>
<body>

{{-- =============================================
     HALAMAN 1: DATA DIRI + PREDIKAT + TTD
     ============================================= --}}
<div class="halaman">
    <div class="outer-border"></div>
    <div class="inner-border"></div>
    <div class="corner corner-tl"></div>
    <div class="corner corner-tr"></div>
    <div class="corner corner-bl"></div>
    <div class="corner corner-br"></div>
    <div class="watermark">IPM</div>

    <div class="page-content">

        {{-- Header --}}
        <div class="header">
            <div class="logo-circle">IPM</div>
            <div class="header-text">
                <div class="org">Ikatan Pelajar Muhammadiyah</div>
                <h1>SYAHADAH</h1>
                <div class="sub">Sertifikat Penghargaan Pelatihan Kader</div>
                <div class="event">
                    {{ $pelatihan->nama_pelatihan ?? 'Pelatihan Kader' }}
                    &bull; {{ $pelatihan->penyelenggara ?? '' }}
                    &bull; {{ $pelatihan->getTanggalFormatted() }}
                </div>
            </div>
            <div class="logo-circle">LFP</div>
        </div>

        {{-- Body --}}
        <div class="h1-body">

            {{-- Kiri: data diri + teks lulus --}}
            <div class="h1-main">
                <div class="diberikan">Diberikan kepada</div>
                <div class="nama-peserta">{{ $peserta->nama }}</div>

                <div class="info-grid">
                    <div class="info-item">
                        <div class="lbl">Asal Pimpinan</div>
                        <div class="val">{{ $peserta->asal_pimpinan }}</div>
                    </div>
                    <div class="info-item">
                        <div class="lbl">Jenis Kelamin</div>
                        <div class="val">{{ $peserta->jenis_kelamin }}</div>
                    </div>
                    <div class="info-item">
                        <div class="lbl">Tanggal Lahir</div>
                        <div class="val">{{ $peserta->ttl }}</div>
                    </div>
                    <div class="info-item">
                        <div class="lbl">No. HP</div>
                        <div class="val">{{ $peserta->nomor_hp }}</div>
                    </div>
                </div>

                <div class="telah-text">
                    Telah mengikuti dan <strong>dinyatakan LULUS</strong> dalam kegiatan<br>
                    <strong>{{ $pelatihan->nama_pelatihan ?? 'Pelatihan Kader IPM' }}</strong><br>
                    yang diselenggarakan oleh <strong>{{ $pelatihan->penyelenggara ?? '-' }}</strong><br>
                    pada <strong>{{ $pelatihan->getTanggalFormatted() }}</strong>
                    di <strong>{{ $pelatihan->tempat_pelatihan ?? '-' }}</strong>
                </div>

                @if($peserta->moto_hidup)
                <div class="moto">"{{ $peserta->moto_hidup }}"</div>
                @endif
            </div>

            {{-- Kanan: predikat + tanda tangan --}}
            <div class="h1-right">

                <div class="predikat-box">
                    <div class="pred">{{ $predikat }}</div>
                    <div class="nilai">{{ $rataRata }}</div>
                    <div class="ket">{{ $keterangan }}</div>
                </div>

                <div style="width:100%">
                    <div style="text-align:center;font-size:7.5pt;color:#555;margin-bottom:14px">
                        {{ $pelatihan->tempat_pelatihan }}, {{ $pelatihan->getTanggalFormatted() }}
                    </div>

                    <div class="ttd-row">
                        <div class="ttd-block">
                            <div class="ttd-lbl">Ketua Umum</div>
                            <div class="ttd-pos">{{ $pelatihan->penyelenggara ?? '' }}</div>
                            <div class="ttd-line"></div>
                            <div class="ttd-nama">{{ $pelatihan->nama_ketum ?? '______________________' }}</div>
                            <div class="ttd-nba">{{ $pelatihan->nba_ketum ?? '' }}</div>
                        </div>
                        <div class="ttd-block">
                            <div class="ttd-lbl">Ketua Panitia</div>
                            <div class="ttd-pos">{{ $pelatihan->nama_pelatihan ?? '' }}</div>
                            <div class="ttd-line"></div>
                            <div class="ttd-nama">{{ $pelatihan->nama_asisten_mot ?? '______________________' }}</div>
                            <div class="ttd-nba">{{ $pelatihan->hp_asisten_mot ?? '' }}</div>
                        </div>
                    </div>

                    <div class="cert-no">
                        No: BD/{{ date('Y') }}/{{ str_pad($peserta->id, 4, '0', STR_PAD_LEFT) }}
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>


{{-- =============================================
     HALAMAN 2: RAPORT NILAI (landscape)
     ============================================= --}}
<div class="halaman">
    <div class="outer-border"></div>
    <div class="inner-border"></div>
    <div class="corner corner-tl"></div>
    <div class="corner corner-tr"></div>
    <div class="corner corner-bl"></div>
    <div class="corner corner-br"></div>
    <div class="watermark">IPM</div>

    <div class="page-content">

        {{-- Header (sama dengan halaman 1) --}}
        <div class="header">
            <div class="logo-circle">IPM</div>
            <div class="header-text">
                <div class="org">Ikatan Pelajar Muhammadiyah</div>
                <h1>LAPORAN HASIL BELAJAR</h1>
                <div class="sub">{{ $pelatihan->nama_pelatihan }}</div>
                <div class="event">
                    {{ $pelatihan->penyelenggara }}
                    &bull; {{ $pelatihan->getTanggalFormatted() }}
                </div>
            </div>
            <div class="logo-circle">LFP</div>
        </div>

        <div class="h2-body">

            {{-- Identitas ringkas --}}
            <div class="identitas-bar">
                <div class="id-item">
                    <span class="id-label">Nama:</span>
                    <span class="id-val">{{ $peserta->nama }}</span>
                </div>
                <div class="id-item">
                    <span class="id-label">Asal:</span>
                    <span class="id-val">{{ $peserta->asal_pimpinan }}</span>
                </div>
                <div class="id-item">
                    <span class="id-label">TTL:</span>
                    <span class="id-val">{{ $peserta->ttl }}</span>
                </div>
                <div class="id-item">
                    <span class="id-label">Tempat:</span>
                    <span class="id-val">{{ $pelatihan->tempat_pelatihan }}</span>
                </div>
            </div>

            {{-- Tabel Nilai --}}
            <table class="nilai-raport">
                <thead>
                    <tr>
                        <th style="width:28px">No</th>
                        <th>Komponen Penilaian</th>
                        <th>Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    @php $no = 1; @endphp

                    <tr class="cat"><td colspan="3">Tes Awal &amp; Akhir</td></tr>
                    <tr><td>{{ $no++ }}</td><td>Pretest</td><td>{{ $nilaiPretest ?: '-' }}</td></tr>
                    <tr><td>{{ $no++ }}</td><td>Posttest</td><td>{{ $nilaiPosttest ?: '-' }}</td></tr>

                    <tr class="cat"><td colspan="3">Observasi Materi</td></tr>
                    @foreach($materiList as $materi)
                    @php $obs = $peserta->observasiProses->where('materi_id', $materi->id)->first(); @endphp
                    <tr>
                        <td>{{ $no++ }}</td>
                        <td>{{ $materi->nama_materi }}</td>
                        <td>{{ $obs ? $obs->afektif + $obs->psikomotorik + $obs->kognitif : 0 }}</td>
                    </tr>
                    @endforeach

                    <tr class="cat"><td colspan="3">Sesi Penunjang</td></tr>
                    <tr><td>{{ $no++ }}</td><td>Observasi Pendalaman</td><td>{{ $nilaiPendalaman ?: '-' }}</td></tr>
                    <tr><td>{{ $no++ }}</td><td>Imamah &amp; Kajian</td><td>{{ $nilaiImamah ?: '-' }}</td></tr>
                    <tr><td>{{ $no++ }}</td><td>Games / Outbound</td><td>{{ $nilaiGames ?: '-' }}</td></tr>
                    <tr><td>{{ $no++ }}</td><td>Kultum</td><td>{{ $nilaiKultum ?: '-' }}</td></tr>

                    <tr class="cat"><td colspan="3">Hafalan Al-Qur'an</td></tr>
                    <tr>
                        <td>{{ $no++ }}</td>
                        <td>
                            Hafalan Ayat
                            @if($totalAyat > 0)
                            <span style="font-size:7pt;color:#64748b">({{ $hafalAyat }}/{{ $totalAyat }} ayat)</span>
                            @endif
                        </td>
                        <td>{{ round($nilaiHafalan, 1) ?: '-' }}</td>
                    </tr>

                    <tr class="summary">
                        <td colspan="2">Rata-rata Keseluruhan</td>
                        <td>{{ $rataRata }}</td>
                    </tr>
                    <tr class="predikat-final">
                        <td colspan="2">
                            Predikat: <strong>{{ $predikat }}</strong>
                            &nbsp;&nbsp;|&nbsp;&nbsp;
                            {{ $keterangan }}
                        </td>
                        <td style="font-size:14pt;font-weight:900;color:#f5d078">{{ $predikat }}</td>
                    </tr>
                </tbody>
            </table>

            {{-- Tanda tangan halaman 2 --}}
            <div class="ttd-h2">
                <div style="text-align:center;width:42%">
                    <div style="font-size:7.5pt;color:#444">Ketua Umum Penyelenggara</div>
                    <div style="height:28px"></div>
                    <div style="border-bottom:1px solid #333;margin-bottom:3px"></div>
                    <div style="font-weight:700;font-size:8pt;color:#0f4c81">{{ $pelatihan->nama_ketum }}</div>
                    <div style="font-size:7pt;color:#777">{{ $pelatihan->penyelenggara }}</div>
                </div>
                <div style="text-align:center;font-size:7.5pt;color:#888;align-self:flex-end;padding-bottom:4px">
                    {{ $pelatihan->tempat_pelatihan }},<br>{{ $pelatihan->getTanggalFormatted() }}
                </div>
                <div style="text-align:center;width:42%">
                    <div style="font-size:7.5pt;color:#444">Ketua Panitia</div>
                    <div style="height:28px"></div>
                    <div style="border-bottom:1px solid #333;margin-bottom:3px"></div>
                    <div style="font-weight:700;font-size:8pt;color:#0f4c81">{{ $pelatihan->nama_asisten_mot }}</div>
                    <div style="font-size:7pt;color:#777">Asisten MoT</div>
                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
