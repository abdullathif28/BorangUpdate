{{--
    Pemilih pelatihan di halaman borang, peserta, dan rekapitulasi.
    Menampilkan semua pelatihan milik admin, bukan hanya yang aktif.
--}}
@if(isset($allPelatihan) && $allPelatihan->count() > 0)
@php
    $statusTeks = ['aktif' => 'aktif', 'pending' => 'menunggu persetujuan', 'selesai' => 'selesai', 'ditolak' => 'ditolak'];
    $terpilih   = $pelatihan ?? null;
@endphp
<form method="POST" action="{{ route('pelatihan.set-aktif') }}" class="pilih-pelatihan">
    @csrf
    <label for="pilihPelatihan">Pelatihan</label>
    <select name="pelatihan_id" id="pilihPelatihan" onchange="this.form.submit()">
        @unless($terpilih)<option value="" disabled selected>Pilih pelatihan</option>@endunless
        @foreach($allPelatihan as $p)
            <option value="{{ $p->id }}" @selected($terpilih && $terpilih->id == $p->id)>{{ $p->nama_pelatihan }}, {{ $p->penyelenggara }}{{ $p->status === 'aktif' ? '' : ' (' . ($statusTeks[$p->status] ?? $p->status) . ')' }}</option>
        @endforeach
    </select>
    @if($terpilih && $terpilih->status !== 'aktif')
        <p>
            @if($terpilih->status === 'pending') Pelatihan ini belum disetujui Super Admin, jadi sebagian fitur mungkin belum tersedia.
            @elseif($terpilih->status === 'selesai') Pelatihan ini sudah selesai dan dikunci. Datanya hanya bisa dilihat. Untuk mengoreksi, minta Super Admin membukanya lagi.
            @elseif($terpilih->status === 'ditolak') Pelatihan ini ditolak oleh Super Admin.
            @endif
        </p>
    @endif
</form>
@if($terpilih && !$terpilih->bebas_biaya && $terpilih->status !== 'pending' && !request()->routeIs('pembayaran.*'))
@php $bisaBayar = in_array(auth()->user()->role, ['admin', 'superadmin']); @endphp
@if(!$terpilih->sudahTerbuka())
<div class="alert alert-warning"><div><strong>Penilaian belum terbuka karena pelatihan ini belum dibayar.</strong> Peserta tetap bisa didaftarkan. @if($bisaBayar)<a href="{{ route('pembayaran.index', ['pelatihan_id' => $terpilih->id]) }}">Buka Pembayaran</a>@else Hubungi admin pelatihan Anda.@endif</div></div>
@elseif($terpilih->aksesDarurat() && !$terpilih->tagihan()->where('status', 'lunas')->exists())
<div class="alert alert-warning"><div>Akses sementara dari Bendahara, berlaku sampai {{ $terpilih->akses_sampai->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB. @if($bisaBayar)<a href="{{ route('pembayaran.index', ['pelatihan_id' => $terpilih->id]) }}">Lunasi pembayaran</a> sebelum itu, supaya penilaian tidak tertutup lagi.@endif</div></div>
@endif
@endif
@endif
