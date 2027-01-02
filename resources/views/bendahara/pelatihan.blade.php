@extends('layouts.admin')
@section('title', 'Akses Pelatihan')
@section('page-title', 'Akses Pelatihan')
@section('page-subtitle', 'Buka sementara untuk keadaan darurat, atau bebaskan dari biaya')

@section('content')
@php use App\Models\Tagihan; $boleh = auth()->user()->isBendahara(); @endphp
@include('components.salah')
@if($pelatihan->isEmpty())<div class="papan"><p class="kosong">Belum ada pelatihan yang harus membayar. Pelatihan lama tidak ditagih, jadi tidak muncul di sini.</p></div>@endif
@foreach($pelatihan as $p)
@php $t = $tagihan[$p->id] ?? collect(); $lunas = $t->where('status', 'lunas'); $buka = $t->first(fn ($x) => in_array($x->status, ['menunggu', 'diperiksa'])); @endphp
<section class="papan isi">
    <div class="kepala" style="margin-bottom:6px">
        <div><h2>{{ $p->nama_pelatihan }}, {{ $p->penyelenggara }}</h2><p>{{ $p->admin?->nama_pimpinan }}, {{ $p->getTanggalShort() }}, {{ $p->pesertas_count }} peserta</p></div>
        <div>@if($p->bebas_biaya)<span class="badge bg-secondary">Bebas biaya</span>@elseif($p->aksesDarurat() && $lunas->isEmpty())<span class="badge bg-warning">Terbuka sementara</span>@elseif($lunas->isNotEmpty())<span class="badge bg-success">Terbuka</span>@else<span class="badge bg-danger">Tertutup</span>@endif</div>
    </div>
    <p>@if($p->bebas_biaya)Alasan: {{ $p->bebas_alasan }}@else{{ ' ' . implode(', ', array_filter(['Lunas ' . Tagihan::rupiah($lunas->sum('total')), $buka ? ($buka->status === 'diperiksa' ? 'menunggu konfirmasi ' : 'belum dibayar ') . Tagihan::rupiah($buka->total) : null, $p->belum_ditagih ? $p->belum_ditagih . ' peserta belum ditagih' : null])) }}@endif</p>
    @if($p->aksesDarurat())<p>Akses sementara sampai <strong>{{ $p->akses_sampai->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}</strong>{{ $p->akses_cetak ? ', termasuk syahadah dan raport' : '' }}. {{ $p->akses_alasan }}</p>@endif
    @if($boleh)
    <div class="bk-aksi">
        @unless($p->bebas_biaya)
        <details @if($errors->any() && old('untuk') == $p->id) open @endif><summary class="tmb">{{ $p->aksesDarurat() ? 'Ubah akses sementara' : 'Buka sementara' }}</summary>
            <form method="POST" action="{{ route('bendahara.akses', $p->id) }}" class="bk-form">
                @csrf @method('PATCH')<input type="hidden" name="untuk" value="{{ $p->id }}">
                <label class="form-label" for="h{{ $p->id }}">Berlaku berapa hari</label>
                <select name="hari" id="h{{ $p->id }}" class="form-control form-select">@foreach([1 => '1 hari (sampai besok malam)', 3 => '3 hari', 7 => '7 hari', 14 => '14 hari', 30 => '30 hari'] as $h => $n)<option value="{{ $h }}" @selected($h === 3)>{{ $n }}</option>@endforeach</select>
                <label class="form-label" for="a{{ $p->id }}">Alasan</label>
                <input type="text" name="alasan" id="a{{ $p->id }}" class="form-control" maxlength="500" placeholder="Misalnya: transfer bank sedang gangguan" required>
                <label class="bk-cek"><input type="checkbox" name="cetak" value="1"> Buka juga syahadah dan raport</label>
                <p class="sub">Sebaiknya jangan dicentang. Syahadah yang ditahan membuat pembayarannya tetap dilunasi.</p>
                <button class="tmb utama besar">Buka akses</button>
            </form>
        </details>
        @if($p->aksesDarurat())<form method="POST" action="{{ route('bendahara.tutup-akses', $p->id) }}" data-konfirmasi="Tutup akses {{ $p->nama_pelatihan }}?" data-isi="Kalau belum ada tagihan yang lunas, penilaiannya langsung tertutup. Nilai yang sudah masuk tetap aman." data-ya="Tutup akses" data-bahaya>@csrf @method('DELETE')<button class="tmb">Tutup akses</button></form>@endif
        <form method="POST" action="{{ route('bendahara.bebas', $p->id) }}" data-konfirmasi="Bebaskan {{ $p->nama_pelatihan }} dari biaya?" data-isi="Penilaian, syahadah, dan raportnya terbuka tanpa membayar." data-alasan="Alasan pembebasan" data-ya="Bebaskan">@csrf @method('PATCH')<button class="tmb">Bebaskan dari biaya</button></form>
        @else
        <form method="POST" action="{{ route('bendahara.bebas', $p->id) }}" data-konfirmasi="Cabut pembebasan biaya?" data-isi="Pelatihan ini harus membayar lagi, dan penilaiannya tertutup sampai lunas." data-ya="Cabut" data-bahaya>@csrf @method('PATCH')<button class="tmb">Cabut pembebasan</button></form>
        @endunless
    </div>
    @endif
</section>
@endforeach
{{ $pelatihan->links('components.halaman') }}
@push('styles')<style>.bk-aksi{display:flex;flex-wrap:wrap;gap:8px;margin-top:14px;align-items:flex-start}.bk-aksi summary{list-style:none}.bk-aksi summary::-webkit-details-marker{display:none}.bk-aksi details[open]{flex-basis:100%}.bk-form{max-width:440px;padding-top:14px}.bk-form .form-control{width:100%;margin-bottom:12px}.bk-cek{display:flex;gap:10px;align-items:center;min-height:44px}.bk-cek input{width:22px;height:22px;accent-color:var(--primary)}.bk-form .sub{margin-bottom:14px}</style>@endpush
@endsection
