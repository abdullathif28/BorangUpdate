@extends('layouts.superadmin')
@section('title', 'Dashboard Super Admin')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan seluruh sistem BorangDigital')

@section('content')

{{-- Stat Cards Utama --}}
<div class="grid-4">
    <div class="stat-card">
        <div class="stat-icon primary"><i class="fas fa-users-cog"></i></div>
        <div class="stat-info">
            <h3>{{ $totalAdmin }}</h3>
            <p>Admin Aktif</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon warning"><i class="fas fa-clock"></i></div>
        <div class="stat-info">
            <h3>{{ $pendingAdmin }}</h3>
            <p>Menunggu Persetujuan</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon success"><i class="fas fa-chalkboard-teacher"></i></div>
        <div class="stat-info">
            <h3>{{ $aktifPelatihan }}</h3>
            <p>Pelatihan Aktif</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon danger"><i class="fas fa-user-graduate"></i></div>
        <div class="stat-info">
            <h3>{{ $totalPeserta }}</h3>
            <p>Total Peserta</p>
        </div>
    </div>
</div>

{{-- Poin 2: Breakdown Jenis Pelatihan (Superadmin — keseluruhan semua admin) --}}
<div class="card" style="margin-bottom: 20px">
    <div class="card-header">
        <h6>
            <i class="fas fa-layer-group" style="color:#0f4c81;margin-right:8px"></i>
            Total Pelatihan per Jenis
            <span style="font-size:12px;font-weight:400;color:#718096;margin-left:8px">(Keseluruhan semua admin)</span>
        </h6>
        <span style="font-size:13px;color:#718096">Total: <strong>{{ $totalPelatihan }}</strong></span>
    </div>
    <div style="padding: 20px 24px">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 14px">

            {{-- PKDTM 1 --}}
            <div style="
                border: 1px solid #dbeafe;
                border-radius: 10px;
                padding: 16px;
                background: #eff6ff;
                display: flex;
                align-items: center;
                gap: 14px
            ">
                <div style="
                    width: 44px; height: 44px;
                    background: #2563eb;
                    border-radius: 10px;
                    display: flex; align-items: center; justify-content: center;
                    flex-shrink: 0
                ">
                    <i class="fas fa-seedling" style="color:white;font-size:18px"></i>
                </div>
                <div>
                    <div style="font-size: 22px; font-weight: 800; color: #1e40af; line-height: 1">
                        {{ $breakdown['pkdtm1'] }}
                    </div>
                    <div style="font-size: 11px; font-weight: 600; color: #3b82f6; margin-top: 2px">PKDTM 1</div>
                    <div style="font-size: 10px; color: #60a5fa">Kader Dasar TM 1</div>
                </div>
            </div>

            {{-- PKMTM 2 --}}
            <div style="
                border: 1px solid #d1fae5;
                border-radius: 10px;
                padding: 16px;
                background: #f0fdf4;
                display: flex;
                align-items: center;
                gap: 14px
            ">
                <div style="
                    width: 44px; height: 44px;
                    background: #10b981;
                    border-radius: 10px;
                    display: flex; align-items: center; justify-content: center;
                    flex-shrink: 0
                ">
                    <i class="fas fa-leaf" style="color:white;font-size:18px"></i>
                </div>
                <div>
                    <div style="font-size: 22px; font-weight: 800; color: #065f46; line-height: 1">
                        {{ $breakdown['pkmtm2'] }}
                    </div>
                    <div style="font-size: 11px; font-weight: 600; color: #10b981; margin-top: 2px">PKMTM 2</div>
                    <div style="font-size: 10px; color: #34d399">Kader Muda TM 2</div>
                </div>
            </div>

            {{-- PKMTM 3 --}}
            <div style="
                border: 1px solid #fde68a;
                border-radius: 10px;
                padding: 16px;
                background: #fffbeb;
                display: flex;
                align-items: center;
                gap: 14px
            ">
                <div style="
                    width: 44px; height: 44px;
                    background: #d97706;
                    border-radius: 10px;
                    display: flex; align-items: center; justify-content: center;
                    flex-shrink: 0
                ">
                    <i class="fas fa-tree" style="color:white;font-size:18px"></i>
                </div>
                <div>
                    <div style="font-size: 22px; font-weight: 800; color: #92400e; line-height: 1">
                        {{ $breakdown['pkmtm3'] }}
                    </div>
                    <div style="font-size: 11px; font-weight: 600; color: #d97706; margin-top: 2px">PKMTM 3</div>
                    <div style="font-size: 10px; color: #fbbf24">Kader Madya TM 3</div>
                </div>
            </div>

            {{-- PKPTMU --}}
            <div style="
                border: 1px solid #e9d5ff;
                border-radius: 10px;
                padding: 16px;
                background: #faf5ff;
                display: flex;
                align-items: center;
                gap: 14px
            ">
                <div style="
                    width: 44px; height: 44px;
                    background: #7c3aed;
                    border-radius: 10px;
                    display: flex; align-items: center; justify-content: center;
                    flex-shrink: 0
                ">
                    <i class="fas fa-crown" style="color:white;font-size:18px"></i>
                </div>
                <div>
                    <div style="font-size: 22px; font-weight: 800; color: #4c1d95; line-height: 1">
                        {{ $breakdown['pkptmu'] }}
                    </div>
                    <div style="font-size: 11px; font-weight: 600; color: #7c3aed; margin-top: 2px">PKPTMU</div>
                    <div style="font-size: 10px; color: #a78bfa">Kader Paripurna TMU</div>
                </div>
            </div>

            {{-- Pelatihan Lainnya --}}
            <div style="
                border: 1px solid #e2e8f0;
                border-radius: 10px;
                padding: 16px;
                background: #f8fafc;
                display: flex;
                align-items: center;
                gap: 14px
            ">
                <div style="
                    width: 44px; height: 44px;
                    background: #64748b;
                    border-radius: 10px;
                    display: flex; align-items: center; justify-content: center;
                    flex-shrink: 0
                ">
                    <i class="fas fa-ellipsis-h" style="color:white;font-size:18px"></i>
                </div>
                <div>
                    <div style="font-size: 22px; font-weight: 800; color: #334155; line-height: 1">
                        {{ $breakdown['lainnya'] }}
                    </div>
                    <div style="font-size: 11px; font-weight: 600; color: #64748b; margin-top: 2px">Pelatihan Lainnya</div>
                    <div style="font-size: 10px; color: #94a3b8">Di luar 4 jenis utama</div>
                </div>
            </div>

        </div>
    </div>
</div>

{{-- Tabel + Pending Admin --}}
<div class="grid-2">
    <!-- Pelatihan Terbaru -->
    <div class="card">
        <div class="card-header">
            <h6><i class="fas fa-chalkboard-teacher" style="color:#0f4c81;margin-right:8px"></i>Pelatihan Terbaru</h6>
            <a href="{{ route('superadmin.pelatihan.index') }}" class="btn btn-sm btn-outline">Lihat Semua</a>
        </div>
        <div class="card-body" style="padding:0">
            <table>
                <thead>
                    <tr>
                        <th>Nama Pelatihan</th>
                        <th>Admin</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentPelatihan as $p)
                    <tr>
                        <td>
                            <div style="font-weight:600;font-size:13px">{{ $p->nama_pelatihan }}</div>
                            <div style="font-size:11px;color:#718096">{{ $p->getTanggalShort() }}</div>
                        </td>
                        <td class="text-sm">{{ $p->admin->nama_pimpinan ?? '-' }}</td>
                        <td>{!! $p->getStatusBadge() !!}</td>
                        <td>
                            <a href="{{ route('superadmin.pelatihan.show', $p->id) }}" class="btn btn-sm btn-secondary">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align:center;color:#718096;padding:24px">Belum ada pelatihan</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Admin Pending -->
    <div class="card">
        <div class="card-header">
            <h6><i class="fas fa-user-clock" style="color:#d97706;margin-right:8px"></i>Pendaftaran Admin Pending</h6>
            <a href="{{ route('superadmin.admin.index') }}" class="btn btn-sm btn-outline">Lihat Semua</a>
        </div>
        <div class="card-body" style="padding:0">
            <table>
                <thead>
                    <tr>
                        <th>Nama Pimpinan</th>
                        <th>Tingkat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentAdmins as $admin)
                    <tr>
                        <td>
                            <div style="font-weight:600;font-size:13px">{{ $admin->nama_pimpinan }}</div>
                            <div style="font-size:11px;color:#718096">{{ $admin->email }}</div>
                        </td>
                        <td>
                            <span class="badge" style="background:#dbeafe;color:#1e40af">
                                {{ $admin->tingkat_pimpinan }}
                            </span>
                        </td>
                        <td>
                            <form method="POST" action="{{ route('superadmin.admin.approve', $admin->id) }}" style="display:inline">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-success" title="Setujui">
                                    <i class="fas fa-check"></i>
                                </button>
                            </form>
                            <a href="{{ route('superadmin.admin.index') }}" class="btn btn-sm btn-danger" title="Tolak">
                                <i class="fas fa-times"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" style="text-align:center;color:#718096;padding:24px">
                            Tidak ada pendaftaran pending
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
