{{-- Daftar pelatihan. $pemilik (boleh kosong): [id admin => akun daerah] --}}
<div class="papan">
<table class="tbl kartu">
    <thead><tr><th>Pelatihan</th><th>Tanggal</th><th class="ang">Peserta</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @foreach($daftar as $p)
        <tr>
            <td>{{ $p->nama_pelatihan }}<span class="sub">@isset($pemilik){{ $pemilik[$p->admin_id]->nama_pimpinan }}@if(mb_strtolower(trim($pemilik[$p->admin_id]->nama_pimpinan)) !== mb_strtolower(trim($p->penyelenggara))), penyelenggara {{ $p->penyelenggara }}@endif @else{{ $p->penyelenggara }}, {{ $p->tempat_pelatihan }}@endisset</span></td>
            <td data-l="Tanggal">{{ $p->getTanggalShort() }}</td>
            <td data-l="Peserta" class="ang">{{ $p->pesertas_count }}</td>
            <td data-l="Status">{!! $p->getStatusBadge() !!}</td>
            <td class="aksi-sel"><div class="aksi"><a class="tmb" href="{{ route('pantau.pelatihan', $p->id) }}">Lihat hasil</a></div></td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
