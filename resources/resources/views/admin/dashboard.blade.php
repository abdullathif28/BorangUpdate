@extends('layouts.admin')
@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')
@section('page-subtitle', ($admin->nama_pimpinan ?? '-') . ' - ' . ($admin->tingkat_pimpinan ?? '-'))

@section('content')

@if($admin->status === 'approved')

{{-- Stat Cards --}}
<div class="grid-4">
    <div class="stat-card">
        <div class="stat-icon primary"><i class="fas fa-chalkboard-teacher"></i></div>
        <div class="stat-info"><h3>{{ $totalPelatihan }}</h3><p>Total Pelatihan</p></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon success"><i class="fas fa-check-circle"></i></div>
        {{-- Perubahan Poin 1: menampilkan jumlah pelatihan AKTIF (bisa lebih dari 1) --}}
        <div class="stat-info"><h3>{{ $aktifPelatihan }}</h3><p>Pelatihan Aktif</p></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon warning"><i class="fas fa-clock"></i></div>
        <div class="stat-info"><h3>{{ $pendingPelatihan }}</h3><p>Menunggu Konfirmasi</p></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon danger"><i class="fas fa-users"></i></div>
        <div class="stat-info"><h3>{{ $totalPeserta }}</h3><p>Total Peserta</p></div>
    </div>
</div>

{{-- Poin 2: Breakdown Jenis Pelatihan (scope admin ini) --}}
@if($totalPelatihan > 0)
<div class="card" style="margin-bottom: 20px">
    <div class="card-header">
        <h6>
            <i class="fas fa-layer-group" style="color:#0f4c81;margin-right:8px"></i>
            Pelatihan per Jenis
            <span style="font-size:12px;font-weight:400;color:#718096;margin-left:8px">(Milik Anda)</span>
        </h6>
        <span style="font-size:13px;color:#718096">Total: <strong>{{ $totalPelatihan }}</strong></span>
    </div>
    <div style="padding: 16px 20px">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 12px">

            {{-- PKDTM 1 --}}
            <div style="border:1px solid #dbeafe;border-radius:10px;padding:14px;background:#eff6ff;display:flex;align-items:center;gap:12px">
                <div style="width:38px;height:38px;background:#2563eb;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                    <i class="fas fa-seedling" style="color:white;font-size:15px"></i>
                </div>
                <div>
                    <div style="font-size:20px;font-weight:800;color:#1e40af;line-height:1">{{ $breakdown['pkdtm1'] }}</div>
                    <div style="font-size:11px;font-weight:600;color:#3b82f6;margin-top:2px">PKDTM 1</div>
                    <div style="font-size:10px;color:#93c5fd">Kader Dasar TM 1</div>
                </div>
            </div>

            {{-- PKMTM 2 --}}
            <div style="border:1px solid #d1fae5;border-radius:10px;padding:14px;background:#f0fdf4;display:flex;align-items:center;gap:12px">
                <div style="width:38px;height:38px;background:#10b981;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                    <i class="fas fa-leaf" style="color:white;font-size:15px"></i>
                </div>
                <div>
                    <div style="font-size:20px;font-weight:800;color:#065f46;line-height:1">{{ $breakdown['pkmtm2'] }}</div>
                    <div style="font-size:11px;font-weight:600;color:#10b981;margin-top:2px">PKMTM 2</div>
                    <div style="font-size:10px;color:#6ee7b7">Kader Muda TM 2</div>
                </div>
            </div>

            {{-- PKMTM 3 --}}
            <div style="border:1px solid #fde68a;border-radius:10px;padding:14px;background:#fffbeb;display:flex;align-items:center;gap:12px">
                <div style="width:38px;height:38px;background:#d97706;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                    <i class="fas fa-tree" style="color:white;font-size:15px"></i>
                </div>
                <div>
                    <div style="font-size:20px;font-weight:800;color:#92400e;line-height:1">{{ $breakdown['pkmtm3'] }}</div>
                    <div style="font-size:11px;font-weight:600;color:#d97706;margin-top:2px">PKMTM 3</div>
                    <div style="font-size:10px;color:#fbbf24">Kader Madya TM 3</div>
                </div>
            </div>

            {{-- PKPTMU --}}
            <div style="border:1px solid #e9d5ff;border-radius:10px;padding:14px;background:#faf5ff;display:flex;align-items:center;gap:12px">
                <div style="width:38px;height:38px;background:#7c3aed;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                    <i class="fas fa-crown" style="color:white;font-size:15px"></i>
                </div>
                <div>
                    <div style="font-size:20px;font-weight:800;color:#4c1d95;line-height:1">{{ $breakdown['pkptmu'] }}</div>
                    <div style="font-size:11px;font-weight:600;color:#7c3aed;margin-top:2px">PKPTMU</div>
                    <div style="font-size:10px;color:#c4b5fd">Kader Paripurna TMU</div>
                </div>
            </div>

            {{-- Lainnya --}}
            <div style="border:1px solid #e2e8f0;border-radius:10px;padding:14px;background:#f8fafc;display:flex;align-items:center;gap:12px">
                <div style="width:38px;height:38px;background:#64748b;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                    <i class="fas fa-ellipsis-h" style="color:white;font-size:15px"></i>
                </div>
                <div>
                    <div style="font-size:20px;font-weight:800;color:#334155;line-height:1">{{ $breakdown['lainnya'] }}</div>
                    <div style="font-size:11px;font-weight:600;color:#64748b;margin-top:2px">Lainnya</div>
                    <div style="font-size:10px;color:#94a3b8">Di luar 4 jenis utama</div>
                </div>
            </div>

        </div>
    </div>
</div>
@endif

{{-- Perubahan Poin 1: Blok "Pelatihan Sedang Berjalan" --}}
{{-- Menampilkan SEMUA pelatihan aktif sekaligus dengan info peserta dan shortcut borang --}}
@if($pelatihansAktif->count() > 0)
<div class="card" style="margin-bottom: 20px">
    <div class="card-header">
        <h6>
            <i class="fas fa-play-circle" style="margin-right:8px;color:#10b981"></i>
            Pelatihan Sedang Berjalan
            <span class="badge" style="background:#d1fae5;color:#065f46;font-size:11px;margin-left:8px">
                {{ $pelatihansAktif->count() }} aktif
            </span>
        </h6>
        <a href="{{ route('pelatihan.create') }}" class="btn btn-sm btn-primary">
            <i class="fas fa-plus"></i> Tambah
        </a>
    </div>
    <div style="padding: 16px 20px; display: flex; flex-direction: column; gap: 12px">
        @foreach($pelatihansAktif as $pa)
        <div style="
            border: 1px solid #e2e8f0;
            border-left: 4px solid #10b981;
            border-radius: 10px;
            padding: 14px 18px;
            background: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        ">
            <div>
                <div style="font-weight: 700; font-size: 14px; color: #1e293b">{{ $pa->nama_pelatihan }}</div>
                <div style="font-size: 12px; color: #64748b; margin-top: 2px">
                    <i class="fas fa-map-marker-alt" style="margin-right:4px"></i>{{ $pa->tempat_pelatihan }}
                    &nbsp;·&nbsp;
                    <i class="fas fa-users" style="margin-right:4px"></i>{{ $pa->pesertas->count() }} peserta
                    &nbsp;·&nbsp;
                    <i class="fas fa-key" style="margin-right:4px"></i>
                    <span style="font-family:monospace;font-weight:700;color:#0f4c81">{{ $pa->token_pendaftaran ?? '—' }}</span>
                </div>
            </div>
            <div style="display: flex; gap: 8px; flex-wrap: wrap">
                {{-- Shortcut: langsung pilih pelatihan ini sebagai konteks --}}
                <form method="POST" action="{{ route('pelatihan.set-aktif') }}">
                    @csrf
                    <input type="hidden" name="pelatihan_id" value="{{ $pa->id }}">
                    <button type="submit" class="btn btn-sm btn-primary" title="Pilih sebagai konteks aktif">
                        <i class="fas fa-mouse-pointer"></i> Kelola
                    </button>
                </form>
                <a href="{{ route('pelatihan.show', $pa->id) }}" class="btn btn-sm btn-secondary" title="Lihat detail">
                    <i class="fas fa-eye"></i>
                </a>
            </div>
        </div>
        @endforeach
    </div>
</div>
@else
<div class="alert alert-info" style="margin-bottom:20px">
    <i class="fas fa-info-circle"></i>
    <div>Belum ada pelatihan yang aktif. <a href="{{ route('pelatihan.create') }}">Buat pelatihan baru</a> atau tunggu persetujuan Super Admin.</div>
</div>
@endif

{{-- Tabel ringkasan pelatihan terbaru + Tim --}}
<div class="grid-2">
    <div class="card">
        <div class="card-header">
            <h6><i class="fas fa-list" style="margin-right:8px;color:#0f4c81"></i>Pelatihan Terbaru</h6>
            <a href="{{ route('pelatihan.index') }}" class="btn btn-sm btn-outline">Lihat Semua</a>
        </div>
        <div style="padding:0">
            <table>
                <thead>
                    <tr>
                        <th>Nama Pelatihan</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentPelatihan as $p)
                    <tr>
                        <td>
                            <div style="font-weight:600;font-size:13px">{{ $p->nama_pelatihan }}</div>
                            <div style="font-size:11px;color:#718096">{{ $p->tempat_pelatihan }}</div>
                        </td>
                        <td class="text-sm">{{ $p->getTanggalShort() }}</td>
                        <td>{!! $p->getStatusBadge() !!}</td>
                        <td>
                            <a href="{{ route('pelatihan.show', $p->id) }}" class="btn btn-sm btn-secondary">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align:center;padding:24px;color:#718096">Belum ada pelatihan</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h6><i class="fas fa-user-tag" style="margin-right:8px;color:#0f4c81"></i>Tim Saya</h6>
            <a href="{{ route('admin.subrole.create') }}" class="btn btn-sm btn-primary">
                <i class="fas fa-plus"></i> Tambah
            </a>
        </div>
        <div style="padding:22px">
            <p style="font-size:13px;color:#718096;margin-bottom:16px">
                Total: <strong>{{ $totalSubRole }}</strong> anggota tim
            </p>
            <div style="display:flex;gap:12px;flex-wrap:wrap">
                <a href="{{ route('admin.subrole.index') }}" class="btn btn-outline">
                    <i class="fas fa-mosque"></i> IOT
                </a>
                <a href="{{ route('admin.subrole.index') }}" class="btn btn-outline">
                    <i class="fas fa-gamepad"></i> MOG
                </a>
                <a href="{{ route('admin.subrole.index') }}" class="btn btn-outline">
                    <i class="fas fa-clipboard-list"></i> Observer
                </a>
            </div>
            @if($pelatihansAktif->count() > 1)
            <div style="margin-top:16px;padding:10px 14px;background:#eff6ff;border-radius:8px;font-size:12px;color:#1e40af">
                <i class="fas fa-info-circle" style="margin-right:6px"></i>
                Anda punya <strong>{{ $pelatihansAktif->count() }} pelatihan aktif</strong>.
                Saat menambah tim, pastikan memilih pelatihan yang tepat.
            </div>
            @endif
        </div>
    </div>
</div>

@else
<div class="alert alert-warning" style="font-size:15px">
    <i class="fas fa-clock" style="font-size:24px"></i>
    <div>
        <strong>Akun Anda sedang dalam proses review</strong><br>
        <span style="font-size:13px">Pendaftaran Anda sedang menunggu persetujuan Super Admin. Anda akan mendapat notifikasi setelah disetujui.</span>
    </div>
</div>
@endif

@endsection
