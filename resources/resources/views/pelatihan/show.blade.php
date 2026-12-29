@extends('layouts.admin')
@section('title', $pelatihan->nama_pelatihan)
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
        min-width: 160px;
        flex-shrink: 0;
    }
    .info-value {
        font-size: 13.5px;
        color: var(--text-dark);
        font-weight: 500;
    }
    .session-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        margin: 3px;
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
    .control-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 18px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        border: none;
        transition: all 0.2s;
    }
</style>

{{-- ===== TOP BAR: Status + Aksi ===== --}}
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
        <a href="{{ route('pelatihan.index') }}" class="btn btn-sm btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        @if($pelatihan->isAktif() || $pelatihan->isSelesai())
        <form method="POST" action="{{ route('pelatihan.set-aktif') }}">
            @csrf
            <input type="hidden" name="pelatihan_id" value="{{ $pelatihan->id }}">
            <button type="submit" class="btn btn-sm btn-primary">
                <i class="fas fa-mouse-pointer"></i> Kelola
            </button>
        </form>
        @endif
    </div>
</div>

{{-- ===== BARIS 1: Ringkasan Statistik ===== --}}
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

{{-- ===== BARIS 2: Info Pelatihan + LFP & MOT ===== --}}
<div class="grid-2" style="margin-bottom:24px">

    {{-- Kartu Informasi Pelatihan --}}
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
                <span class="info-label">Nama Ketua Umum</span>
                <span class="info-value">{{ $pelatihan->nama_ketum }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">NBA Ketua Umum</span>
                <span class="info-value" style="font-family:monospace">{{ $pelatihan->nba_ketum }}</span>
            </div>
        </div>
    </div>

    {{-- Kartu LFP & MOT --}}
    <div class="card">
        <div class="card-body" style="padding:22px 24px">
            <p class="detail-section-title"><i class="fas fa-user-tie" style="margin-right:6px;color:var(--primary)"></i>LFP & MOT</p>
            <div class="info-row">
                <span class="info-label">Nama LFP</span>
                <span class="info-value">{{ $pelatihan->nama_lfp }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Email LFP</span>
                <span class="info-value">
                    <a href="mailto:{{ $pelatihan->email_lfp }}" style="color:var(--primary)">{{ $pelatihan->email_lfp }}</a>
                </span>
            </div>
            <div class="info-row">
                <span class="info-label">Nama MoT</span>
                <span class="info-value" style="font-weight:600">{{ $pelatihan->nama_mot ?? '—' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">NBA MoT</span>
                <span class="info-value" style="font-family:monospace">{{ $pelatihan->nba_mot ?? '—' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Nama Asisten MoT</span>
                <span class="info-value">{{ $pelatihan->nama_asisten_mot }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">HP Asisten MoT</span>
                <span class="info-value">
                    <a href="tel:{{ $pelatihan->hp_asisten_mot }}" style="color:var(--primary)">
                        <i class="fas fa-phone" style="margin-right:4px;opacity:0.6"></i>{{ $pelatihan->hp_asisten_mot }}
                    </a>
                </span>
            </div>
        </div>
    </div>

</div>

{{-- ===== BARIS 3: Token Pendaftaran ===== --}}
@if($pelatihan->token_pendaftaran)
<div class="card" style="background:linear-gradient(135deg,#0f4c81,#1a6bb5);color:white;margin-bottom:24px">
    <div class="card-body" style="padding:20px 24px">
        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:14px">
            <div>
                <div style="font-size:11px;font-weight:600;opacity:0.7;letter-spacing:1px;text-transform:uppercase;margin-bottom:6px">
                    Token Pendaftaran Peserta Mandiri
                </div>
                <div style="font-size:30px;font-weight:800;letter-spacing:6px;font-family:monospace;line-height:1">
                    {{ $pelatihan->token_pendaftaran }}
                </div>
                <div style="font-size:11px;opacity:0.65;margin-top:8px">
                    <i class="fas fa-link" style="margin-right:4px"></i>
                    {{ url('/daftar-peserta?token='.$pelatihan->token_pendaftaran) }}
                </div>
            </div>
            <div style="display:flex;gap:10px;flex-wrap:wrap">
                <a href="{{ url('/daftar-peserta?token='.$pelatihan->token_pendaftaran) }}" target="_blank"
                   style="background:rgba(255,255,255,0.15);color:white;border:1px solid rgba(255,255,255,0.3);padding:9px 16px;border-radius:8px;font-size:13px;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:6px">
                    <i class="fas fa-external-link-alt"></i> Buka Link
                </a>
                <button onclick="navigator.clipboard.writeText('{{ url('/daftar-peserta?token='.$pelatihan->token_pendaftaran) }}').then(()=>alert('Link disalin!'))"
                        style="background:rgba(255,255,255,0.15);color:white;border:1px solid rgba(255,255,255,0.3);padding:9px 16px;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:6px">
                    <i class="fas fa-copy"></i> Salin Link
                </button>
            </div>
        </div>
    </div>
</div>
@endif

{{-- ===== BARIS 4: Grid Sesi Pelatihan ===== --}}
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:20px;margin-bottom:24px">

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

    {{-- Kajian/Imamah --}}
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

    {{-- Peserta --}}
    <div class="card">
        <div class="card-body" style="padding:20px 22px">
            <p class="detail-section-title">
                <i class="fas fa-users" style="color:#dc2626;margin-right:7px"></i>Peserta Terdaftar
            </p>
            <div style="text-align:center;padding:12px 0 20px">
                <div style="font-size:44px;font-weight:800;color:var(--primary);line-height:1">
                    {{ $pelatihan->pesertas->count() }}
                </div>
                <div style="color:var(--text-muted);font-size:13px;margin-top:4px">peserta terdaftar</div>
            </div>
            @if($pelatihan->isAktif())
            <a href="{{ route('peserta.index') }}" class="btn btn-primary" style="width:100%;text-align:center">
                <i class="fas fa-users"></i> Kelola Peserta
            </a>
            @endif
        </div>
    </div>

</div>

@endsection
