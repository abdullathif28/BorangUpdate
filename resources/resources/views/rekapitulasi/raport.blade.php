<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Raport - {{ $peserta->nama }}</title>
    <style>
        @page { size: A4 portrait; margin: 18mm 18mm 18mm 18mm; }

        * { box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #1a1a1a;
            margin: 0;
        }

        /* ===== KOP ===== */
        .kop {
            display: flex;
            align-items: center;
            gap: 14px;
            padding-bottom: 10px;
            border-bottom: 3px solid #0f4c81;
            margin-bottom: 14px;
        }
        .kop-logo {
            width: 52px; height: 52px;
            background: #0f4c81;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: white; font-weight: 900; font-size: 14px;
            flex-shrink: 0;
        }
        .kop-text { flex: 1; text-align: center; }
        .kop-text .org  { font-size: 8px; letter-spacing: 2px; color: #555; text-transform: uppercase; margin-bottom: 2px; }
        .kop-text h1    { font-size: 18px; font-weight: 900; color: #0f4c81; letter-spacing: 3px; margin: 0; text-transform: uppercase; }
        .kop-text .sub  { font-size: 8px; color: #777; margin-top: 2px; }
        .kop-text .event { font-size: 9px; color: #b8960c; font-weight: 700; margin-top: 3px; }

        /* ===== IDENTITAS PESERTA ===== */
        .identitas {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 10px 14px;
            margin-bottom: 14px;
            display: flex;
            gap: 40px;
        }
        .identitas-col { flex: 1; }
        .identitas-row { display: flex; gap: 8px; margin-bottom: 4px; font-size: 11px; }
        .identitas-label { color: #64748b; min-width: 80px; }
        .identitas-value { font-weight: 600; color: #1e293b; }

        /* ===== TABEL NILAI ===== */
        table.nilai {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        table.nilai thead tr th {
            background: #0f4c81;
            color: white;
            padding: 7px 10px;
            font-size: 10.5px;
            text-align: left;
            font-weight: 700;
        }
        table.nilai thead tr th:nth-child(3) { text-align: center; width: 80px; }
        table.nilai tbody tr td {
            padding: 6px 10px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 11px;
        }
        table.nilai tbody tr:nth-child(even) td { background: #f8fafc; }
        table.nilai tbody tr td:nth-child(3) { text-align: center; font-weight: 600; color: #0f4c81; }
        table.nilai tbody tr.kategori-header td {
            background: #eff6ff;
            color: #1e40af;
            font-weight: 700;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 4px 10px;
        }
        table.nilai tbody tr.summary td {
            background: #f8fafc;
            font-weight: 700;
            border-top: 2px solid #e2e8f0;
        }
        table.nilai tbody tr.summary td:nth-child(3) {
            font-size: 13px;
            color: #0f4c81;
        }
        table.nilai tbody tr.predikat-row td {
            background: #0f4c81;
            color: white;
            font-weight: 700;
            font-size: 12px;
            text-align: center;
            padding: 8px;
        }

        /* ===== TANDA TANGAN ===== */
        .ttd-section {
            margin-top: 10px;
        }
        .ttd-kota {
            text-align: right;
            font-size: 11px;
            margin-bottom: 20px;
            color: #1a1a1a;
        }
        .ttd-row {
            display: flex;
            justify-content: space-between;
        }
        .ttd-block {
            text-align: center;
            width: 45%;
        }
        .ttd-label  { font-size: 10.5px; color: #444; margin-bottom: 2px; }
        .ttd-jabatan { font-size: 10px; color: #666; margin-bottom: 36px; }
        .ttd-line   { border-bottom: 1px solid #333; margin-bottom: 4px; }
        .ttd-nama   { font-weight: 700; font-size: 11px; color: #0f4c81; }
        .ttd-nba    { font-size: 9px; color: #777; }
    </style>
</head>
<body>

    {{-- KOP --}}
    <div class="kop">
        <div class="kop-logo">IPM</div>
        <div class="kop-text">
            <div class="org">Ikatan Pelajar Muhammadiyah</div>
            <h1>Laporan Hasil Belajar</h1>
            <div class="sub">{{ $pelatihan->nama_pelatihan }}</div>
            {{-- Poin 5: tanggal mulai – selesai dari Poin 3 --}}
            <div class="event">
                {{ $pelatihan->penyelenggara }}
                &bull;
                {{ $pelatihan->getTanggalFormatted() }}
            </div>
        </div>
        <div class="kop-logo">LFP</div>
    </div>

    {{-- IDENTITAS PESERTA --}}
    <div class="identitas">
        <div class="identitas-col">
            <div class="identitas-row">
                <span class="identitas-label">Nama</span>
                <span style="color:#555">:</span>
                <span class="identitas-value">{{ $peserta->nama }}</span>
            </div>
            <div class="identitas-row">
                <span class="identitas-label">Asal Pimpinan</span>
                <span style="color:#555">:</span>
                <span class="identitas-value">{{ $peserta->asal_pimpinan }}</span>
            </div>
            <div class="identitas-row">
                <span class="identitas-label">Jenis Kelamin</span>
                <span style="color:#555">:</span>
                <span class="identitas-value">{{ $peserta->jenis_kelamin }}</span>
            </div>
        </div>
        <div class="identitas-col">
            <div class="identitas-row">
                <span class="identitas-label">TTL</span>
                <span style="color:#555">:</span>
                <span class="identitas-value">{{ $peserta->ttl }}</span>
            </div>
            <div class="identitas-row">
                <span class="identitas-label">No. HP</span>
                <span style="color:#555">:</span>
                <span class="identitas-value">{{ $peserta->nomor_hp }}</span>
            </div>
            <div class="identitas-row">
                <span class="identitas-label">Tempat</span>
                <span style="color:#555">:</span>
                <span class="identitas-value">{{ $pelatihan->tempat_pelatihan }}</span>
            </div>
        </div>
    </div>

    {{-- TABEL NILAI --}}
    <table class="nilai">
        <thead>
            <tr>
                <th style="width:32px">No</th>
                <th>Komponen Penilaian</th>
                <th>Nilai</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp

            {{-- Pretest & Posttest --}}
            <tr class="kategori-header"><td colspan="3">Tes Awal &amp; Akhir</td></tr>
            <tr>
                <td>{{ $no++ }}</td>
                <td>Pretest</td>
                <td>{{ $peserta->pretest ?? 0 }}</td>
            </tr>
            <tr>
                <td>{{ $no++ }}</td>
                <td>Posttest</td>
                <td>{{ $peserta->posttest ?? 0 }}</td>
            </tr>

            {{-- Observasi Materi --}}
            <tr class="kategori-header"><td colspan="3">Observasi Materi</td></tr>
            @foreach ($materiList as $materi)
            @php
                $obs = $peserta->observasiProses->where('materi_id', $materi->id)->first();
            @endphp
            <tr>
                <td>{{ $no++ }}</td>
                <td>{{ $materi->nama_materi }}</td>
                <td>{{ $obs ? $obs->afektif + $obs->psikomotorik + $obs->kognitif : 0 }}</td>
            </tr>
            @endforeach

            {{-- Sesi Lain --}}
            <tr class="kategori-header"><td colspan="3">Sesi Penunjang</td></tr>
            <tr>
                <td>{{ $no++ }}</td>
                <td>Observasi Pendalaman</td>
                <td>{{ $peserta->observasiPendalamanAverage() ?? 0 }}</td>
            </tr>
            <tr>
                <td>{{ $no++ }}</td>
                <td>Imamah &amp; Kajian</td>
                <td>{{ $peserta->observasiImamahAverage() ?? 0 }}</td>
            </tr>
            <tr>
                <td>{{ $no++ }}</td>
                <td>Games / Outbound</td>
                <td>{{ $peserta->observasiGamesAverage() ?? 0 }}</td>
            </tr>

            {{-- Poin 5: Hafalan ditambahkan --}}
            <tr class="kategori-header"><td colspan="3">Hafalan Al-Qur'an</td></tr>
            <tr>
                <td>{{ $no++ }}</td>
                <td>
                    Hafalan Ayat
                    @php $totalAyat = \App\Models\AyatPelatihan::where('pelatihan_id', $peserta->pelatihan_id)->count(); @endphp
                    @if($totalAyat > 0)
                    <span style="font-size:9px;color:#64748b;margin-left:4px">
                        ({{ $peserta->hafalanNilai->where('hafal', true)->count() }}/{{ $totalAyat }} ayat)
                    </span>
                    @endif
                </td>
                <td>{{ round($nilaiHafalan, 1) }}</td>
            </tr>

            {{-- Summary --}}
            <tr class="summary">
                <td colspan="2">Jumlah</td>
                <td>{{ $peserta->totalRaportScore() }}</td>
            </tr>
            <tr class="summary">
                <td colspan="2">Rata-rata</td>
                <td>{{ $peserta->averageRaportScore() }}</td>
            </tr>
            <tr class="predikat-row">
                <td colspan="2">
                    Predikat: <strong>{{ $peserta->predikatRaport() }}</strong>
                    &nbsp;&nbsp;|&nbsp;&nbsp;
                    {{ $peserta->keteranganBimbingan() }}
                </td>
                <td style="font-size:20px;font-weight:900;color:#f5d078">{{ $peserta->predikatRaport() }}</td>
            </tr>
        </tbody>
    </table>

    {{-- TANDA TANGAN --}}
    <div class="ttd-section">
        {{-- Poin 5: Kota + tanggal mulai-selesai (bukan "Brebes, 29 May" hardcode) --}}
        <div class="ttd-kota">
            {{ $pelatihan->tempat_pelatihan }}, {{ $pelatihan->getTanggalFormatted() }}
        </div>

        <div class="ttd-row">
            <div class="ttd-block">
                <div class="ttd-label">Mengetahui,</div>
                <div class="ttd-jabatan">Ketua Umum Penyelenggara</div>
                <div class="ttd-line"></div>
                <div class="ttd-nama">{{ $pelatihan->nama_ketum }}</div>
                <div class="ttd-nba">{{ $pelatihan->penyelenggara }}</div>
            </div>
            <div class="ttd-block">
                <div class="ttd-label">&nbsp;</div>
                <div class="ttd-jabatan">Master of Training (MoT)</div>
                <div class="ttd-line"></div>
                <div class="ttd-nama">{{ $pelatihan->nama_mot ?? '______________________' }}</div>
                <div class="ttd-nba">NBA: {{ $pelatihan->nba_mot ?? '-' }}</div>
            </div>
        </div>

        {{-- Poin 5: "Dicetak pada: ..." dihapus --}}
    </div>

</body>
</html>
