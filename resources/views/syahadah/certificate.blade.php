@php
    use App\Services\DesainDokumen;

    $desain   = new DesainDokumen;
    $logo     = $desain->logo(19, 40);
    $logo2    = $desain->logo(26, 40);
    $latar    = $desain->logo(150, 170);   // logo besar samar di belakang teks
    $kiri2    = $logo2 ? 18 + $logo2['lebar'] + 5 : 18;
    $teksKiri = $logo ? 18 + $logo['lebar'] + 4 : 18;
    $lulus    = in_array($predikat, ['A', 'B', 'C']);   // D dan E: "telah mengikuti"
    $tahun    = optional($pelatihan->tanggal_selesai)->format('Y') ?? date('Y');
    $nomor    = $pelatihan->kodeNama() . '/' . $tahun . '/' . str_pad($peserta->id, 4, '0', STR_PAD_LEFT);
    $garis    = '______________________';
    $jumlah   = max($materiList->count(), 1);
    $tinggi   = min(7.2, round(92 / ($jumlah + 1), 2));  // tinggi baris tabel nilai (mm), menyesuaikan jumlah materi
    $hurufTbl = $tinggi >= 6 ? 10 : ($tinggi >= 5 ? 9 : 7.5);
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Syahadah - {{ $peserta->nama }}</title>
    <style>
        @page { size: A4 landscape; margin: 0; }
        @include('syahadah._gaya')
        .halaman { position: relative; width: 297mm; height: 209.5mm; overflow: hidden; page-break-after: always; background: #fff; }
        .halaman.akhir { page-break-after: avoid; }
        .letak { position: absolute; }
        .latar { opacity: .1; }
        .ttd-nama { font-size: 11.5pt; font-weight: bold; }
    </style>
</head>
<body>

{{-- ================= HALAMAN 1: SYAHADAH ================= --}}
<div class="halaman">
    @if($latar)
    <img class="letak latar" src="{{ $latar['file'] }}" style="left:{{ 113.5 - $latar['lebar'] / 2 }}mm;top:{{ 105 - $latar['tinggi'] / 2 }}mm;width:{{ $latar['lebar'] }}mm;height:{{ $latar['tinggi'] }}mm" alt="">
    @endif
    <img class="letak" src="{{ $desain->file('pola-blok.png') }}" style="left:227mm;top:0;width:70mm;height:210mm" alt="">

    @if($logo)
    <img class="letak" src="{{ $logo['file'] }}" style="left:18mm;top:{{ 23.5 - $logo['tinggi'] / 2 }}mm;width:{{ $logo['lebar'] }}mm;height:{{ $logo['tinggi'] }}mm" alt="Logo IPM">
    @endif
    <div class="letak" style="left:{{ $teksKiri }}mm;top:17.5mm;width:{{ 207 - $teksKiri }}mm">
        <div style="font-size:12.5pt;font-weight:bold">Ikatan Pelajar Muhammadiyah</div>
        <div style="font-size:10.5pt;padding-top:.6mm">{{ $pelatihan->penyelenggara }}</div>
    </div>

    <h1 class="letak" style="left:17mm;top:37mm;width:195mm;font-size:82pt">Syahadah</h1>
    <div class="letak" style="left:18mm;top:75.5mm;width:189mm">Nomor {{ $nomor }}</div>

    <div class="letak" style="left:18mm;top:86.5mm;width:195mm">
        <div style="font-size:{{ DesainDokumen::ukuran($peserta->nama, 31, 30, 19) }}pt;font-weight:bold;line-height:1.05">{{ $peserta->nama }}</div>
        <div style="font-size:{{ DesainDokumen::ukuran($peserta->asal_pimpinan, 12.5, 70, 10) }}pt;padding-top:1.2mm">{{ $peserta->asal_pimpinan }}</div>
        <div style="font-size:13pt;padding-top:7mm">
            @if($lulus)
                Dinyatakan lulus dengan predikat {{ mb_strtolower($keterangan) }} ({{ $predikat }}) dalam
            @else
                Telah mengikuti
            @endif
        </div>
        <div style="font-size:{{ DesainDokumen::ukuran($pelatihan->nama_pelatihan, 17, 52, 12) }}pt;font-weight:bold;padding-top:1.2mm">{{ $pelatihan->nama_pelatihan }}</div>
        <div style="font-size:12.5pt;padding-top:1.2mm">{{ $pelatihan->tempat_pelatihan }}, {{ $pelatihan->getTanggalFormatted() }}</div>
    </div>

    <div class="letak" style="left:18mm;top:149mm;width:189mm;height:.8mm;background:#161616"></div>
    <div class="letak" style="left:18mm;top:153mm;width:189mm">
        <table>
            <tr>
                <td style="width:50%;padding-right:6mm;height:27mm">Ketua Umum {{ $pelatihan->penyelenggara }}</td>
                <td style="height:27mm">Master of Training</td>
            </tr>
            <tr>
                <td style="padding-right:6mm"><div class="ttd-nama">{{ $pelatihan->nama_ketum ?: $garis }}</div>@if($pelatihan->nba_ketum)NBA {{ $pelatihan->nba_ketum }}@endif</td>
                <td><div class="ttd-nama">{{ $pelatihan->nama_mot ?: $garis }}</div>@if($pelatihan->nba_mot)NBA {{ $pelatihan->nba_mot }}@endif</td>
            </tr>
        </table>
    </div>
</div>

{{-- ================= HALAMAN 2: HASIL BELAJAR ================= --}}
<div class="halaman akhir">
    @if($latar)
    <img class="letak latar" src="{{ $latar['file'] }}" style="left:{{ 139.5 - $latar['lebar'] / 2 }}mm;top:{{ 105 - $latar['tinggi'] / 2 }}mm;width:{{ $latar['lebar'] }}mm;height:{{ $latar['tinggi'] }}mm" alt="">
    @endif
    <img class="letak" src="{{ $desain->file('pola-kolom.png') }}" style="left:279.5mm;top:0;width:17.5mm;height:210mm" alt="">

    <h2 class="letak" style="left:{{ $kiri2 }}mm;top:13mm;width:150mm;font-size:38pt">Hasil belajar</h2>
    @if($logo2)
    <img class="letak" src="{{ $logo2['file'] }}" style="left:18mm;top:{{ 31 - $logo2['tinggi'] / 2 }}mm;width:{{ $logo2['lebar'] }}mm;height:{{ $logo2['tinggi'] }}mm" alt="Logo IPM">
    @endif
    <div class="letak" style="left:{{ $kiri2 }}mm;top:31mm;width:{{ 262 - $kiri2 }}mm">
        <span style="font-size:13pt;font-weight:bold">{{ $peserta->nama }}</span>
        <div style="padding-top:.6mm">{{ $peserta->asal_pimpinan }}</div>
        <div class="redup" style="padding-top:.6mm">{{ $pelatihan->nama_pelatihan }}, {{ $pelatihan->getTanggalFormatted() }}</div>
    </div>

    {{-- Kiri: nilai tiap materi --}}
    <div class="letak" style="left:18mm;top:52mm;width:128mm">
        <table class="nilai" style="font-size:{{ $hurufTbl }}pt">
            <tr><td class="bagian" colspan="2" style="height:{{ $tinggi }}mm">Observasi materi</td></tr>
            @foreach($materiList as $materi)
            @php $obs = $peserta->observasiProses->where('materi_id', $materi->id)->first(); @endphp
            <tr>
                <td style="height:{{ $tinggi }}mm">{{ $materi->nama_materi }}</td>
                <td class="angka" style="width:16mm">{{ $obs ? $obs->afektif + $obs->psikomotorik + $obs->kognitif : 0 }}</td>
            </tr>
            @endforeach
        </table>
    </div>

    {{-- Kanan: komponen lain dan hasil akhir --}}
    <div class="letak" style="left:158mm;top:52mm;width:104mm">
        <table class="nilai">
            <tr><td class="bagian" colspan="2" style="height:7.2mm">Tes dan sesi lain</td></tr>
            @php
                $baris = [
                    'Pretest'              => $nilaiPretest ?: '-',
                    'Posttest'             => $nilaiPosttest ?: '-',
                    'Observasi pendalaman' => $nilaiPendalaman ?: '-',
                    'Imamah dan kajian'    => $nilaiImamah ?: '-',
                    'Games'                => $nilaiGames ?: '-',
                ];
                if ($nilaiKultum) {
                    $baris['Kultum'] = $nilaiKultum;
                }
                $baris['Hafalan Al-Qur\'an' . ($totalAyat > 0 ? " ($hafalAyat dari $totalAyat ayat)" : '')] = round($nilaiHafalan, 1) ?: '-';
            @endphp
            @foreach($baris as $label => $nilai)
            <tr><td style="height:7.2mm">{{ $label }}</td><td class="angka" style="width:16mm">{{ $nilai }}</td></tr>
            @endforeach
        </table>
        <table style="margin-top:6mm;background:#ffc800">
            <tr>
                <td style="width:20mm;padding:2mm 0 3mm 5mm;font-family:'BarlowJudul';font-size:54pt;line-height:.9">{{ $predikat }}</td>
                <td style="vertical-align:middle;padding:2mm 4mm 2mm 0"><div style="font-size:14pt;font-weight:bold">{{ $keterangan }}</div>Rata-rata {{ $rataRata }}</td>
            </tr>
        </table>
    </div>

    <div class="letak" style="left:18mm;top:160mm;width:244mm">
        <table>
            <tr>
                <td style="width:140mm;padding-right:6mm;height:24mm">Ketua Umum {{ $pelatihan->penyelenggara }}</td>
                <td style="height:24mm">Master of Training</td>
            </tr>
            <tr>
                <td style="padding-right:6mm"><div class="ttd-nama">{{ $pelatihan->nama_ketum ?: $garis }}</div>@if($pelatihan->nba_ketum)NBA {{ $pelatihan->nba_ketum }}@endif</td>
                <td><div class="ttd-nama">{{ $pelatihan->nama_mot ?: $garis }}</div>@if($pelatihan->nba_mot)NBA {{ $pelatihan->nba_mot }}@endif</td>
            </tr>
        </table>
    </div>
</div>

</body>
</html>
