@php $desain = new App\Services\DesainDokumen; @endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Syahadah - {{ count($daftar) === 1 ? $daftar[0]['peserta']->nama : count($daftar) . ' peserta' }}</title>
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

@foreach($daftar as $satu)
@include('syahadah._halaman', $satu + ['akhir' => $loop->last])
@endforeach
</body>
</html>
