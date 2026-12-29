@extends('layouts.admin')
@section('title', 'Daftar Pelatihan')
@section('page-title', 'Daftar Pelatihan')
@section('page-subtitle', 'Kelola pelatihan daerah Anda')

@section('content')
<div class="card">
    <div class="card-header">
        <h6><i class="fas fa-chalkboard-teacher" style="margin-right:8px;color:#0f4c81"></i>Daftar Pelatihan</h6>
        <a href="{{ route('pelatihan.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah Pelatihan
        </a>
    </div>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Pelatihan</th>
                    <th>Tanggal</th>
                    <th>Tempat</th>
                    <th>Peserta</th>
                    <th>Token</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pelatihan as $i => $p)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>
                        <div style="font-weight:600">{{ $p->nama_pelatihan }}</div>
                        <div style="font-size:11px;color:#718096">{{ $p->penyelenggara }}</div>
                    </td>
                    <td class="text-sm">{{ $p->getTanggalShort() }}</td>
                    <td class="text-sm">{{ $p->tempat_pelatihan }}</td>
                    <td style="text-align:center;font-weight:700;color:#0f4c81">{{ $p->pesertas->count() }}</td>
                    <td style="font-size:11px;font-family:monospace;font-weight:700;color:#0f4c81">
                        @if($p->token_pendaftaran) 🔑 {{ $p->token_pendaftaran }} @else — @endif
                    </td>
                    <td>
                        {!! $p->getStatusBadge() !!}
                        {{-- Tandai pelatihan yang sedang jadi konteks aktif --}}
                        @if($p->id == ($pelatihanAktifId ?? null))
                            <br><span class="badge" style="background:#dbeafe;color:#1e40af;font-size:10px;margin-top:3px">
                                <i class="fas fa-check-circle"></i> Dipilih
                            </span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex gap-2" style="flex-wrap:wrap">
                            {{-- Tombol View --}}
                            <a href="{{ route('pelatihan.show', $p->id) }}"
                               class="btn btn-sm btn-secondary"
                               title="Lihat detail">
                                <i class="fas fa-eye"></i>
                            </a>

                            {{-- Tombol Pilih: tampil untuk pelatihan aktif ATAU selesai (untuk keperluan lihat data) --}}
                            @if($p->isAktif() || $p->isSelesai())
                            <form method="POST" action="{{ route('pelatihan.set-aktif') }}">
                                @csrf
                                <input type="hidden" name="pelatihan_id" value="{{ $p->id }}">
                                <button type="submit"
                                        class="btn btn-sm {{ $p->id == ($pelatihanAktifId ?? null) ? 'btn-success' : 'btn-primary' }}"
                                        title="{{ $p->id == ($pelatihanAktifId ?? null) ? 'Sudah dipilih' : 'Pilih sebagai konteks' }}">
                                    @if($p->id == ($pelatihanAktifId ?? null))
                                        <i class="fas fa-check"></i> Dipilih
                                    @else
                                        <i class="fas fa-mouse-pointer"></i> Pilih
                                    @endif
                                </button>
                            </form>
                            @else
                                <span style="font-size:11px;color:#94a3b8;align-self:center">
                                    @if($p->isPending()) Menunggu approval @else Ditolak @endif
                                </span>
                            @endif

                            {{-- Tombol Hapus --}}
                            <form method="POST" action="{{ route('pelatihan.destroy', $p->id) }}">
                                @csrf @method('DELETE')
                                <button type="button"
                                        class="btn btn-sm btn-danger"
                                        title="Hapus"
                                        onclick="if(confirm('Hapus pelatihan {{ addslashes($p->nama_pelatihan) }}? Semua data terkait akan terhapus.')) this.closest('form').submit()">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align:center;padding:40px;color:#718096">
                        <i class="fas fa-chalkboard-teacher" style="font-size:36px;opacity:0.3;display:block;margin-bottom:12px"></i>
                        Belum ada pelatihan. <a href="{{ route('pelatihan.create') }}">Buat pelatihan pertama</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="alert alert-info" style="margin-top:20px">
    <i class="fas fa-info-circle"></i>
    <div>
        <strong>Info Multi-Pelatihan:</strong>
        Anda bisa memiliki lebih dari satu pelatihan aktif sekaligus.
        Gunakan tombol <strong>Pilih</strong> untuk beralih antara pelatihan saat mengisi borang, rekapitulasi, atau melihat data peserta.
        Pelatihan yang sedang dipilih ditandai <span style="background:#dbeafe;color:#1e40af;padding:1px 6px;border-radius:4px;font-size:11px">Dipilih</span>.
    </div>
</div>
@endsection
