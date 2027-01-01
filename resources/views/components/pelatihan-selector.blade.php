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
@endif
