{{-- Huruf dan gaya bersama syahadah dan raport. Mesin PDF tidak mendukung flex/grid. --}}
@font-face { font-family: 'BarlowIPM'; font-weight: normal; font-style: normal; src: url('{{ $desain->file('Barlow-Regular.ttf') }}') format('truetype'); }
@font-face { font-family: 'BarlowIPM'; font-weight: bold; font-style: normal; src: url('{{ $desain->file('Barlow-SemiBold.ttf') }}') format('truetype'); }
@font-face { font-family: 'BarlowJudul'; font-weight: normal; font-style: normal; src: url('{{ $desain->file('BarlowCondensed-ExtraBold.ttf') }}') format('truetype'); }
body, div, h1, h2, table, td { margin: 0; padding: 0; }
body { font-family: 'BarlowIPM', sans-serif; color: #161616; font-size: 10pt; line-height: 1.15; }
h1, h2 { font-family: 'BarlowJudul', sans-serif; font-weight: normal; line-height: 1; }
table { border-collapse: collapse; width: 100%; }
td { vertical-align: top; }
table.nilai td { border-bottom: .2mm solid #cfcfcf; vertical-align: middle; }
table.nilai td.angka { text-align: right; font-weight: bold; white-space: nowrap; padding-right: 1mm; }
table.nilai td.bagian { font-weight: bold; border-bottom: .5mm solid #161616; }
.redup { color: #5b5b5b; }
