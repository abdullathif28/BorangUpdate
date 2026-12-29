{{--
    Komponen: pelatihan-selector
    Digunakan di semua halaman borang untuk memilih pelatihan yang sedang dikerjakan.

    Perubahan Poin 1:
    - Selector sekarang menampilkan SEMUA pelatihan milik admin (bukan hanya yang aktif),
      karena admin bisa punya lebih dari 1 pelatihan aktif secara bersamaan.
    - Badge status ditampilkan di setiap opsi dropdown agar mudah dibedakan.
    - Warna border berubah sesuai status pelatihan yang dipilih.
--}}

@if(isset($allPelatihan) && $allPelatihan->count() > 0)
@php
    $statusColor  = '#0f4c81'; // default biru
    $statusBg     = '#eff6ff';
    if (isset($pelatihan) && $pelatihan) {
        $statusColor = match($pelatihan->status) {
            'aktif'   => '#065f46',
            'selesai' => '#374151',
            'ditolak' => '#991b1b',
            default   => '#92400e', // pending
        };
        $statusBg = match($pelatihan->status) {
            'aktif'   => '#d1fae5',
            'selesai' => '#f3f4f6',
            'ditolak' => '#fee2e2',
            default   => '#fef3c7', // pending
        };
    }
    $borderColor = match($pelatihan->status ?? 'pending') {
        'aktif'   => '#10b981',
        'selesai' => '#6b7280',
        'ditolak' => '#ef4444',
        default   => '#f59e0b',
    };
@endphp

<div class="card mb-3" style="background:#fff; border-left: 4px solid {{ $borderColor }}; box-shadow: 0 1px 4px rgba(0,0,0,0.07)">
    <div class="card-body" style="padding: 12px 20px">
        <form method="POST" action="{{ route('pelatihan.set-aktif') }}" class="d-flex align-items-center gap-3" style="flex-wrap: wrap">
            @csrf
            <label style="font-size: 13px; font-weight: 600; color: #0f4c81; white-space: nowrap; margin: 0; min-width: fit-content">
                <i class="fas fa-layer-group" style="margin-right: 6px"></i>Pelatihan:
            </label>

            <select name="pelatihan_id"
                    class="form-control form-select"
                    style="max-width: 420px; font-size: 13px"
                    onchange="this.form.submit()">
                @foreach($allPelatihan as $p)
                    @php
                        $statusLabel = match($p->status) {
                            'aktif'   => '✓ Aktif',
                            'pending' => '⏳ Pending',
                            'selesai' => '✔ Selesai',
                            'ditolak' => '✗ Ditolak',
                            default   => $p->status,
                        };
                    @endphp
                    <option value="{{ $p->id }}"
                        {{ (isset($pelatihan) && $pelatihan && $pelatihan->id == $p->id) ? 'selected' : '' }}>
                        [{{ $statusLabel }}] {{ $p->nama_pelatihan }} — {{ $p->penyelenggara }}
                    </option>
                @endforeach
            </select>

            {{-- Badge status pelatihan yang dipilih --}}
            @if(isset($pelatihan) && $pelatihan)
            <span style="
                background: {{ $statusBg }};
                color: {{ $statusColor }};
                font-size: 11px;
                font-weight: 700;
                padding: 4px 10px;
                border-radius: 999px;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                white-space: nowrap;
            ">
                {{ strtoupper($pelatihan->status) }}
            </span>

            {{-- Peringatan jika pelatihan yang dipilih belum aktif --}}
            @if($pelatihan->status !== 'aktif')
            <span style="font-size: 12px; color: #92400e; background: #fef3c7; padding: 4px 10px; border-radius: 6px">
                <i class="fas fa-exclamation-triangle" style="margin-right: 4px"></i>
                @if($pelatihan->status === 'pending')
                    Pelatihan belum disetujui Super Admin. Beberapa fitur mungkin belum tersedia.
                @elseif($pelatihan->status === 'selesai')
                    Pelatihan sudah selesai. Data hanya bisa dilihat.
                @elseif($pelatihan->status === 'ditolak')
                    Pelatihan ini ditolak oleh Super Admin.
                @endif
            </span>
            @endif

            @endif
        </form>
    </div>
</div>
@endif
