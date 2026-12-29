@extends('layouts.superadmin')
@section('title', 'Detail Pelatihan')
@section('page-title', 'Detail Pelatihan')
@section('page-subtitle', $pelatihan->nama_pelatihan)

@section('content')

<style>
    .detail-section-title {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: var(--text-muted);
        margin: 0 0 14px 0;
        padding-bottom: 8px;
        border-bottom: 1px solid var(--border-light);
    }
    .info-row {
        display: flex;
        padding: 10px 0;
        border-bottom: 1px solid #f8fafc;
        gap: 12px;
        align-items: flex-start;
    }
    .info-row:last-child { border-bottom: none; }
    .info-label {
        font-size: 12px;
        color: var(--text-muted);
        font-weight: 500;
        min-width: 155px;
        flex-shrink: 0;
    }
    .info-value {
        font-size: 13.5px;
        color: var(--text-dark);
        font-weight: 500;
    }
    .progress-stat {
        text-align: center;
        padding: 16px 12px;
    }
    .progress-stat .num {
        font-size: 28px;
        font-weight: 800;
        line-height: 1;
        color: var(--primary);
    }
    .progress-stat .lbl {
        font-size: 11px;
        color: var(--text-muted);
        margin-top: 4px;
        font-weight: 500;
    }
    .list-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 9px 0;
        border-bottom: 1px solid #f8fafc;
        font-size: 13.5px;
        color: var(--text-dark);
    }
    .list-item:last-child { border-bottom: none; }
    .list-num {
        width: 24px;
        height: 24px;
        border-radius: 6px;
        background: var(--primary-light);
        color: var(--primary);
        font-size: 11px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
</style>

{{-- ===== TOP BAR ===== --}}
<div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:24px">
    <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
        {!! $pelatihan->getStatusBadge() !!}
        @if($pelatihan->token_pendaftaran)
        <span style="background:#eff6ff;color:#1d4ed8;padding:5px 14px;border-radius:999px;font-family:monospace;font-weight:700;font-size:14px;letter-spacing:3px;border:1px solid #bfdbfe">
            🔑 {{ $pelatihan->token_pendaftaran }}
        </span>
        @endif
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap">
        <a href="{{ route('superadmin.pelatihan.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        <a href="{{ route('superadmin.pelatihan.edit', $pelatihan->id) }}" class="btn btn-sm btn-info">
            <i class="fas fa-edit"></i> Edit
        </a>
        {{-- Kontrol Status --}}
        @if($pelatihan->status === 'pending')
        <form method="POST" action="{{ route('superadmin.pelatihan.approve', $pelatihan->id) }}" style="display:inline">
            @csrf @method('PATCH')
            <button class="btn btn-sm btn-success"><i class="fas fa-check"></i> Aktifkan</button>
        </form>
        @elseif($pelatihan->status === 'aktif')
        <form method="POST" action="{{ route('superadmin.pelatihan.tutup', $pelatihan->id) }}" style="display:inline">
            @csrf @method('PATCH')
            <button class="btn btn-sm btn-warning" onclick="return confirm('Tutup pelatihan ini?')">
                <i class="fas fa-lock"></i> Tutup
            </button>
        </form>
        @elseif($pelatihan->status === 'selesai' || $pelatihan->status === 'ditolak')
        <form method="POST" action="{{ route('superadmin.pelatihan.buka', $pelatihan->id) }}" style="display:inline">
            @csrf @method('PATCH')
            <button class="btn btn-sm btn-success" onclick="return confirm('Buka kembali pelatihan ini?')">
                <i class="fas fa-lock-open"></i> Buka Kembali
            </button>
        </form>
        @endif
    </div>
</div>

{{-- Flash alert catatan --}}
@if($pelatihan->catatan_superadmin)
<div class="alert alert-warning" style="margin-bottom:20px">
    <i class="fas fa-sticky-note"></i>
    <div><strong>Catatan Super Admin:</strong> {{ $pelatihan->catatan_superadmin }}</div>
</div>
@endif

{{-- ===== BARIS 1: Statistik Ringkasan ===== --}}
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(110px,1fr));gap:16px;margin-bottom:24px">
    <div class="card" style="padding:0">
        <div class="progress-stat">
            <div class="num">{{ $pelatihan->pesertas->count() }}</div>
            <div class="lbl"><i class="fas fa-users" style="margin-right:4px"></i>Peserta</div>
        </div>
    </div>
    <div class="card" style="padding:0">
        <div class="progress-stat">
            <div class="num">{{ $pelatihan->materi->count() }}</div>
            <div class="lbl"><i class="fas fa-book" style="margin-right:4px"></i>Materi</div>
        </div>
    </div>
    <div class="card" style="padding:0">
        <div class="progress-stat">
            <div class="num">{{ $pelatihan->fgd->count() }}</div>
            <div class="lbl"><i class="fas fa-comments" style="margin-right:4px"></i>FGD</div>
        </div>
    </div>
    <div class="card" style="padding:0">
        <div class="progress-stat">
            <div class="num">{{ $pelatihan->imamahKajian->count() }}</div>
            <div class="lbl"><i class="fas fa-mosque" style="margin-right:4px"></i>Kajian</div>
        </div>
    </div>
    <div class="card" style="padding:0">
        <div class="progress-stat">
            <div class="num">{{ $pelatihan->games->count() }}</div>
            <div class="lbl"><i class="fas fa-gamepad" style="margin-right:4px"></i>Games</div>
        </div>
    </div>
    <div class="card" style="padding:0">
        <div class="progress-stat">
            <div class="num">{{ $pelatihan->ayatPelatihan->count() }}</div>
            <div class="lbl"><i class="fas fa-quran" style="margin-right:4px"></i>Ayat</div>
        </div>
    </div>
</div>

{{-- ===== BARIS 2: Info Pelatihan + Admin Pengelola ===== --}}
<div class="grid-2" style="margin-bottom:24px">

    {{-- Info Pelatihan --}}
    <div class="card">
        <div class="card-body" style="padding:22px 24px">
            <p class="detail-section-title"><i class="fas fa-info-circle" style="margin-right:6px;color:var(--primary)"></i>Informasi Pelatihan</p>
            <div class="info-row">
                <span class="info-label">Nama Pelatihan</span>
                <span class="info-value" style="font-weight:700;color:var(--primary)">{{ $pelatihan->nama_pelatihan }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Penyelenggara</span>
                <span class="info-value">{{ $pelatihan->penyelenggara }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Tanggal Pelaksanaan</span>
                <span class="info-value">
                    <i class="fas fa-calendar-alt" style="color:var(--primary);margin-right:6px;opacity:0.7"></i>
                    {{ $pelatihan->getTanggalFormatted() }}
                </span>
            </div>
            <div class="info-row">
                <span class="info-label">Tempat</span>
                <span class="info-value">
                    <i class="fas fa-map-marker-alt" style="color:#ef4444;margin-right:6px;opacity:0.8"></i>
                    {{ $pelatihan->tempat_pelatihan }}
                </span>
            </div>
            <div class="info-row">
                <span class="info-label">Nama MoT</span>
                <span class="info-value">{{ $pelatihan->nama_mot ?? '—' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Nama Ketua Umum</span>
                <span class="info-value">{{ $pelatihan->nama_ketum }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">NBA Ketua Umum</span>
                <span class="info-value" style="font-family:monospace">{{ $pelatihan->nba_ketum }}</span>
            </div>
        </div>
    </div>

    {{-- Admin Pengelola --}}
    <div class="card">
        <div class="card-body" style="padding:22px 24px">
            <p class="detail-section-title"><i class="fas fa-user-shield" style="margin-right:6px;color:var(--primary)"></i>Admin Pengelola</p>
            @if($pelatihan->admin)
            <div class="info-row">
                <span class="info-label">Nama Pimpinan</span>
                <span class="info-value" style="font-weight:700">{{ $pelatihan->admin->nama_pimpinan }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Tingkat</span>
                <span class="info-value">
                    <span class="badge" style="background:#dbeafe;color:#1e40af;text-transform:none;font-size:12px">
                        {{ $pelatihan->admin->tingkat_pimpinan ?? '—' }}
                    </span>
                </span>
            </div>
            <div class="info-row">
                <span class="info-label">Email</span>
                <span class="info-value">
                    <a href="mailto:{{ $pelatihan->admin->email }}" style="color:var(--primary)">{{ $pelatihan->admin->email }}</a>
                </span>
            </div>
            <div class="info-row">
                <span class="info-label">No. HP</span>
                <span class="info-value">{{ $pelatihan->admin->nomor_hp ?? '—' }}</span>
            </div>
            @else
            <p style="color:var(--text-muted);font-size:13px">Data admin tidak ditemukan</p>
            @endif

            <p class="detail-section-title" style="margin-top:20px"><i class="fas fa-sliders-h" style="margin-right:6px;color:var(--primary)"></i>Kontrol Akses</p>
            <div style="display:flex;gap:10px;flex-wrap:wrap">
                @if($pelatihan->status === 'pending')
                <form method="POST" action="{{ route('superadmin.pelatihan.approve', $pelatihan->id) }}">
                    @csrf @method('PATCH')
                    <button class="btn btn-success"><i class="fas fa-check-circle"></i> Aktifkan Pelatihan</button>
                </form>
                @elseif($pelatihan->status === 'aktif')
                <form method="POST" action="{{ route('superadmin.pelatihan.tutup', $pelatihan->id) }}">
                    @csrf @method('PATCH')
                    <button class="btn btn-warning" onclick="return confirm('Tutup pelatihan ini?')">
                        <i class="fas fa-lock"></i> Tutup Akses
                    </button>
                </form>
                @elseif($pelatihan->status === 'selesai' || $pelatihan->status === 'ditolak')
                <form method="POST" action="{{ route('superadmin.pelatihan.buka', $pelatihan->id) }}">
                    @csrf @method('PATCH')
                    <button class="btn btn-success" onclick="return confirm('Buka kembali pelatihan ini?')">
                        <i class="fas fa-lock-open"></i> Buka Kembali
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>

</div>

{{-- ===== BARIS 3: Token + Grid Sesi ===== --}}
@if($pelatihan->token_pendaftaran)
<div class="card" style="background:linear-gradient(135deg,#0f4c81,#1a6bb5);color:white;margin-bottom:24px">
    <div class="card-body" style="padding:20px 24px">
        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:14px">
            <div>
                <div style="font-size:11px;font-weight:600;opacity:0.7;letter-spacing:1px;text-transform:uppercase;margin-bottom:6px">Token Pendaftaran Peserta Mandiri</div>
                <div style="font-size:30px;font-weight:800;letter-spacing:6px;font-family:monospace;line-height:1">{{ $pelatihan->token_pendaftaran }}</div>
                <div style="font-size:11px;opacity:0.65;margin-top:6px">
                    <i class="fas fa-link" style="margin-right:4px"></i>
                    {{ url('/daftar-peserta?token='.$pelatihan->token_pendaftaran) }}
                </div>
            </div>
            <a href="{{ url('/daftar-peserta?token='.$pelatihan->token_pendaftaran) }}" target="_blank"
               style="background:rgba(255,255,255,0.15);color:white;border:1px solid rgba(255,255,255,0.3);padding:9px 16px;border-radius:8px;font-size:13px;font-weight:600;text-decoration:none">
                <i class="fas fa-external-link-alt"></i> Buka Link
            </a>
        </div>
    </div>
</div>
@endif

{{-- ===== BARIS 4: Daftar Sesi ===== --}}
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:20px">

    {{-- Materi --}}
    <div class="card">
        <div class="card-body" style="padding:20px 22px">
            <p class="detail-section-title">
                <i class="fas fa-book" style="color:#2563eb;margin-right:7px"></i>Daftar Materi
                <span style="font-size:11px;background:#dbeafe;color:#1e40af;padding:2px 8px;border-radius:999px;margin-left:6px;font-weight:600;text-transform:none;letter-spacing:0">{{ $pelatihan->materi->count() }}</span>
            </p>
            @forelse($pelatihan->materi->sortBy('urutan') as $m)
            <div class="list-item">
                <span class="list-num">{{ $m->urutan ?? $loop->iteration }}</span>
                <span>{{ $m->nama_materi }}</span>
            </div>
            @empty
            <div style="color:var(--text-muted);font-size:13px;text-align:center;padding:16px 0">Belum ada materi</div>
            @endforelse
        </div>
    </div>

    {{-- FGD --}}
    <div class="card">
        <div class="card-body" style="padding:20px 22px">
            <p class="detail-section-title">
                <i class="fas fa-comments" style="color:#7c3aed;margin-right:7px"></i>Daftar FGD
                <span style="font-size:11px;background:#ede9fe;color:#5b21b6;padding:2px 8px;border-radius:999px;margin-left:6px;font-weight:600;text-transform:none;letter-spacing:0">{{ $pelatihan->fgd->count() }}</span>
            </p>
            @forelse($pelatihan->fgd as $f)
            <div class="list-item">
                <span class="list-num" style="background:#ede9fe;color:#5b21b6">{{ $loop->iteration }}</span>
                <span>{{ $f->nama_fgd }}</span>
            </div>
            @empty
            <div style="color:var(--text-muted);font-size:13px;text-align:center;padding:16px 0">Belum ada FGD</div>
            @endforelse
        </div>
    </div>

    {{-- Kajian --}}
    <div class="card">
        <div class="card-body" style="padding:20px 22px">
            <p class="detail-section-title">
                <i class="fas fa-mosque" style="color:#059669;margin-right:7px"></i>Kajian / Imamah
                <span style="font-size:11px;background:#d1fae5;color:#065f46;padding:2px 8px;border-radius:999px;margin-left:6px;font-weight:600;text-transform:none;letter-spacing:0">{{ $pelatihan->imamahKajian->count() }}</span>
            </p>
            @forelse($pelatihan->imamahKajian->sortBy('urutan') as $k)
            <div class="list-item">
                <span class="list-num" style="background:#d1fae5;color:#065f46">{{ $k->urutan ?? $loop->iteration }}</span>
                <span>{{ $k->nama_kajian }}</span>
            </div>
            @empty
            <div style="color:var(--text-muted);font-size:13px;text-align:center;padding:16px 0">Belum ada kajian</div>
            @endforelse
        </div>
    </div>

    {{-- Games --}}
    <div class="card">
        <div class="card-body" style="padding:20px 22px">
            <p class="detail-section-title">
                <i class="fas fa-gamepad" style="color:#d97706;margin-right:7px"></i>Daftar Games
                <span style="font-size:11px;background:#fef3c7;color:#92400e;padding:2px 8px;border-radius:999px;margin-left:6px;font-weight:600;text-transform:none;letter-spacing:0">{{ $pelatihan->games->count() }}</span>
            </p>
            @forelse($pelatihan->games->sortBy('urutan') as $g)
            <div class="list-item">
                <span class="list-num" style="background:#fef3c7;color:#92400e">{{ $g->urutan ?? $loop->iteration }}</span>
                <span>{{ $g->nama_games }}</span>
            </div>
            @empty
            <div style="color:var(--text-muted);font-size:13px;text-align:center;padding:16px 0">Belum ada games</div>
            @endforelse
        </div>
    </div>

    {{-- Ayat Hafalan --}}
    <div class="card">
        <div class="card-body" style="padding:20px 22px">
            <p class="detail-section-title">
                <i class="fas fa-quran" style="color:#0891b2;margin-right:7px"></i>Ayat Hafalan
                <span style="font-size:11px;background:#cffafe;color:#155e75;padding:2px 8px;border-radius:999px;margin-left:6px;font-weight:600;text-transform:none;letter-spacing:0">{{ $pelatihan->ayatPelatihan->count() }}</span>
            </p>
            @forelse($pelatihan->ayatPelatihan->sortBy('urutan') as $a)
            <div class="list-item">
                <span class="list-num" style="background:#cffafe;color:#155e75">{{ $a->urutan }}</span>
                <span>{{ $a->nama_ayat }}</span>
            </div>
            @empty
            <div style="color:var(--text-muted);font-size:13px;text-align:center;padding:16px 0">Belum ada ayat hafalan</div>
            @endforelse
        </div>
    </div>

</div>

@endsection
