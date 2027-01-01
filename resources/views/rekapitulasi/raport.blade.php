@php
    $desain = new App\Services\DesainDokumen;
    $latar  = $desain->logo(150, 165);   // logo besar samar di belakang teks
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Raport - {{ $daftar->count() === 1 ? $daftar->first()->nama : $daftar->count() . ' peserta' }}</title>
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

@foreach($daftar as $peserta)
@if(!$loop->first)<div style="page-break-before:always"></div>@endif
@include('rekapitulasi._raport')
@endforeach
</body>
</html>
