@php
    use App\Services\DesainDokumen;

    $desain    = new DesainDokumen;
    $logo      = $desain->logo(25, 42);
    $latar     = $desain->logo(150, 165);   // logo besar samar di belakang teks
    $garis     = '______________________';
    $totalAyat = \App\Models\AyatPelatihan::where('pelatihan_id', $peserta->pelatihan_id)->count();
    $hafal     = $peserta->hafalanNilai->where('hafal', true)->count();
    $kultum    = $peserta->kultum->isEmpty() ? null : $peserta->kultumAverage();
    $banyak    = $materiList->count();
    $tinggi    = $banyak > 12 ? 4.3 : ($banyak > 9 ? 4.9 : ($banyak > 6 ? 5.6 : 6.6));   // tinggi baris (mm)
    $padat     = $banyak > 9;
    $lainnya   = [
        'Observasi pendalaman' => $peserta->observasiPendalamanAverage() ?? 0,
        'Imamah dan kajian'    => $peserta->observasiImamahAverage() ?? 0,
        'Games'                => $peserta->observasiGamesAverage() ?? 0,
    ];
    if (!is_null($kultum)) {
        $lainnya['Kultum'] = $kultum;
    }
    $lainnya['Hafalan Al-Qur\'an' . ($totalAyat > 0 ? " ($hafal dari $totalAyat ayat)" : '')] = round($nilaiHafalan, 1);
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Raport - {{ $peserta->nama }}</title>
    <style>
        @page { size: A4 portrait; margin: 26mm 18mm 9mm 18mm; }
        @include('syahadah._gaya')
        .pola { position: fixed; top: -26mm; left: -18mm; width: 210mm; height: 17.5mm; }
        .latar { position: fixed; z-index: -1; opacity: .1; }
        .data td { padding: .7mm 0; }
        .ttd-nama { font-size: 11.5pt; font-weight: bold; }
    </style>
</head>
<body>
    <img class="pola" src="{{ $desain->file('pola-baris.png') }}" alt="">

    @if($latar)
    <img class="latar" src="{{ $latar['file'] }}" style="left:{{ 87 - $latar['lebar'] / 2 }}mm;top:{{ 131 - $latar['tinggi'] / 2 }}mm;width:{{ $latar['lebar'] }}mm;height:{{ $latar['tinggi'] }}mm" alt="">
    @endif

    <table>
        <tr>
            @if($logo)
            <td style="width:{{ $logo['lebar'] + 5 }}mm;vertical-align:middle"><img src="{{ $logo['file'] }}" style="width:{{ $logo['lebar'] }}mm;height:{{ $logo['tinggi'] }}mm" alt="Logo IPM"></td>
            @endif
            <td>
                <h1 style="font-size:40pt">Raport</h1>
                <div style="font-size:12pt;font-weight:bold;padding-top:1.5mm">{{ $pelatihan->nama_pelatihan }}</div>
                <div>{{ $pelatihan->penyelenggara }}</div>
            </td>
        </tr>
    </table>

    <table class="data" style="margin-top:5mm">
        <tr>
            <td class="redup" style="width:26mm">Nama</td><td style="width:66mm;padding-right:4mm;font-weight:bold">{{ $peserta->nama }}</td>
            <td class="redup" style="width:24mm">TTL</td><td>{{ $peserta->ttl }}</td>
        </tr>
        <tr>
            <td class="redup">Asal pimpinan</td><td style="padding-right:4mm">{{ $peserta->asal_pimpinan }}</td>
            <td class="redup">Tempat</td><td>{{ $pelatihan->tempat_pelatihan }}</td>
        </tr>
        <tr>
            <td class="redup">Jenis kelamin</td><td style="padding-right:4mm">{{ $peserta->jenis_kelamin }}</td>
            <td class="redup">Tanggal</td><td>{{ $pelatihan->getTanggalFormatted() }}</td>
        </tr>
    </table>

    <table class="nilai" style="margin-top:4mm">
        <tr><td class="bagian" colspan="2" style="height:{{ $tinggi }}mm">Tes awal dan akhir</td></tr>
        <tr><td style="height:{{ $tinggi }}mm">Pretest</td><td class="angka" style="width:22mm">{{ $peserta->pretest ?? 0 }}</td></tr>
        <tr><td style="height:{{ $tinggi }}mm">Posttest</td><td class="angka">{{ $peserta->posttest ?? 0 }}</td></tr>

        <tr><td class="bagian" colspan="2" style="height:{{ $tinggi + 1.5 }}mm;vertical-align:bottom">Observasi materi</td></tr>
        @foreach($materiList as $materi)
        @php $obs = $peserta->observasiProses->where('materi_id', $materi->id)->first(); @endphp
        <tr><td style="height:{{ $tinggi }}mm">{{ $materi->nama_materi }}</td><td class="angka">{{ $obs ? $obs->afektif + $obs->psikomotorik + $obs->kognitif : 0 }}</td></tr>
        @endforeach

        <tr><td class="bagian" colspan="2" style="height:{{ $tinggi + 1.5 }}mm;vertical-align:bottom">Sesi lain</td></tr>
        @foreach($lainnya as $label => $nilai)
        <tr><td style="height:{{ $tinggi }}mm">{{ $label }}</td><td class="angka">{{ $nilai }}</td></tr>
        @endforeach
        <tr><td style="height:{{ $tinggi }}mm;font-weight:bold">Jumlah nilai tiap komponen</td><td class="angka">{{ $peserta->totalRaportScore() }}</td></tr>
    </table>

    <div style="page-break-inside:avoid">
        <table style="margin-top:{{ $padat ? 3 : 5 }}mm;background:#ffc800">
            <tr>
                <td style="width:18mm;padding:1.5mm 0 2.5mm 5mm;font-family:'BarlowJudul';font-size:{{ $padat ? 34 : 46 }}pt;line-height:.9">{{ $peserta->predikatRaport() }}</td>
                <td style="vertical-align:middle"><div style="font-size:14pt;font-weight:bold">{{ $peserta->keteranganBimbingan() }}</div>Rata-rata {{ $peserta->averageRaportScore() }}</td>
            </tr>
        </table>

        <table style="margin-top:{{ $padat ? 3 : 6 }}mm">
            <tr>
                <td style="width:50%;padding-right:6mm;height:{{ $padat ? 17 : 22 }}mm">Ketua Umum {{ $pelatihan->penyelenggara }}</td>
                <td style="height:{{ $padat ? 17 : 22 }}mm">Master of Training</td>
            </tr>
            <tr>
                <td style="padding-right:6mm"><div class="ttd-nama">{{ $pelatihan->nama_ketum ?: $garis }}</div>@if($pelatihan->nba_ketum)NBA {{ $pelatihan->nba_ketum }}@endif</td>
                <td><div class="ttd-nama">{{ $pelatihan->nama_mot ?: $garis }}</div>@if($pelatihan->nba_mot)NBA {{ $pelatihan->nba_mot }}@endif</td>
            </tr>
        </table>
    </div>
</body>
</html>
