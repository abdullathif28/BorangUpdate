@php use App\Models\Tagihan; use App\Support\JenisPelatihan; $boleh = auth()->user()->isBendahara(); @endphp
<table class="tbl kartu">
    <thead><tr><th>Tagihan</th><th class="ang">Total</th><th>Dibuat</th><th>Status</th><th></th></tr></thead>
    <tbody>@foreach($daftar as $t)<tr>
        <td>{{ $t->nama_pelatihan }}, {{ $t->penyelenggara }}<span class="sub">{{ $t->nomor() }}, {{ $t->nama_admin }}</span></td>
        <td data-l="Total" class="ang"><span><strong>{{ Tagihan::rupiah($t->total) }}</strong><span class="sub">{{ $t->jumlah }} &times; {{ Tagihan::rupiah($t->tarif) }}</span></span></td>
        <td data-l="Dibuat">{{ $t->created_at->timezone('Asia/Jakarta')->format('d/m/Y') }}</td>
        <td data-l="Status"><span>{!! $t->lencana() !!}@if($t->lunas_at)<span class="sub">{{ $t->lunas_at->timezone('Asia/Jakarta')->format('d/m/Y') }}, {{ $t->dikonfirmasi_oleh }}</span>@endif @if($t->catatan)<span class="sub">{{ $t->catatan }}</span>@endif</span></td>
        <td class="aksi-sel"><div class="aksi">@if($t->bukti)<a class="tmb" href="{{ route('pembayaran.bukti.lihat', $t->id) }}" target="_blank" rel="noopener">Lihat bukti</a>@endif
            @if($boleh && $t->status === 'menunggu')<form method="POST" action="{{ route('bendahara.konfirmasi', $t->id) }}" data-konfirmasi="Tandai {{ Tagihan::rupiah($t->total) }} sudah lunas?" data-isi="Untuk pembayaran yang buktinya tidak diunggah, misalnya tunai." data-alasan="Keterangan, misalnya dibayar tunai ke siapa" data-ya="Tandai lunas">@csrf @method('PATCH')<button class="tmb">Tandai lunas</button></form>@endif
            @if($boleh && $t->status === 'lunas' && $t->total > 0)<form method="POST" action="{{ route('bendahara.tolak', $t->id) }}" data-konfirmasi="Batalkan pelunasan {{ $t->nomor() }}?" data-isi="Dipakai kalau salah konfirmasi. Penilaian dan syahadahnya tertutup lagi, tetapi nilai yang sudah masuk tetap aman." data-alasan="Alasan" data-ya="Batalkan pelunasan" data-bahaya>@csrf @method('PATCH')<button class="tmb hapus">Batalkan pelunasan</button></form>@endif
        </div></td>
    </tr>@endforeach</tbody>
</table>
