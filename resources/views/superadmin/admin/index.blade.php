@extends('layouts.superadmin')
@section('title', 'Kelola Admin')
@section('page-title', 'Kelola Admin')
@section('page-subtitle', 'Manajemen seluruh admin daerah/wilayah')

@section('content')

{{-- Flash: hasil reset password --}}
@if(session('reset_info'))
@php $ri = session('reset_info'); @endphp
<div class="alert alert-success" style="margin-bottom:20px;border:2px solid #10b981">
    <i class="fas fa-key" style="font-size:20px;flex-shrink:0"></i>
    <div style="flex:1">
        <div style="font-weight:700;margin-bottom:6px">Password berhasil direset untuk: {{ $ri['nama'] }}</div>
        <div style="background:white;border:1px solid #a7f3d0;border-radius:8px;padding:12px 16px;display:inline-block;margin-bottom:8px">
            <div style="font-size:11px;color:#6b7280;margin-bottom:4px">Kredensial login baru:</div>
            <div style="font-size:13px">
                <span style="color:#374151">Email:</span>
                <strong style="color:#0f4c81;margin-left:6px">{{ $ri['email'] }}</strong>
            </div>
            <div style="font-size:13px;margin-top:3px">
                <span style="color:#374151">Password baru:</span>
                <strong style="font-family:monospace;font-size:16px;color:#065f46;letter-spacing:2px;margin-left:6px">{{ $ri['password'] }}</strong>
            </div>
        </div>
        <div style="font-size:11px;color:#065f46">
            <i class="fas fa-exclamation-triangle" style="margin-right:4px"></i>
            Catat dan sampaikan password ini langsung ke admin yang bersangkutan. Informasi ini tidak akan muncul lagi setelah halaman di-refresh.
        </div>
    </div>
</div>
@endif

<div class="card">
    <div class="card-header">
        <h6><i class="fas fa-users-cog" style="margin-right:8px;color:#0f4c81"></i>Daftar Admin</h6>
        <div class="d-flex gap-2">
            <span style="font-size:12px;color:#718096">Total: {{ $admins->total() }} admin</span>
        </div>
    </div>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Pimpinan</th>
                    <th>Tingkat</th>
                    <th>Ketua Umum</th>
                    <th>Email</th>
                    <th>No. HP</th>
                    <th>Jml Cabang</th>
                    <th>Pelatihan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($admins as $i => $admin)
                <tr>
                    <td>{{ $admins->firstItem() + $i }}</td>
                    <td>
                        <div style="font-weight:600">{{ $admin->nama_pimpinan }}</div>
                        <div style="font-size:11px;color:#718096">Daftar: {{ $admin->created_at->format('d/m/Y') }}</div>
                    </td>
                    <td>
                        <span class="badge" style="background:#dbeafe;color:#1e40af">
                            {{ $admin->tingkat_pimpinan }}
                        </span>
                    </td>
                    <td class="text-sm">{{ $admin->nama_ketum ?? '-' }}</td>
                    <td class="text-sm">
                        {{ $admin->email }}
                        @if($admin->email_verified_at)
                            <div style="font-size:11px;color:#16a34a"><i class="fas fa-check-circle"></i> Terverifikasi</div>
                        @else
                            <div style="font-size:11px;color:#b45309"><i class="fas fa-exclamation-circle"></i> Belum terverifikasi</div>
                        @endif
                    </td>
                    <td class="text-sm">{{ $admin->nomor_hp ?? '-' }}</td>
                    <td style="text-align:center">{{ $admin->jumlah_cabang ?? '-' }}</td>
                    <td style="text-align:center">
                        <span style="font-weight:700;color:#0f4c81">{{ $admin->pelatihan->count() }}</span>
                    </td>
                    <td>
                        @if($admin->status === 'pending')
                            <span class="badge badge-pending">Pending</span>
                        @elseif($admin->status === 'approved')
                            <span class="badge badge-approved">Aktif</span>
                        @else
                            <span class="badge badge-rejected">Ditolak</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex gap-2" style="flex-wrap:wrap">
                            {{-- Approve / Nonaktifkan --}}
                            @if($admin->status === 'pending')
                            <form method="POST" action="{{ route('superadmin.admin.approve', $admin->id) }}">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-success" title="Setujui">
                                    <i class="fas fa-check"></i> Setujui
                                </button>
                            </form>
                            <button class="btn btn-sm btn-danger"
                                onclick="showRejectModal({{ $admin->id }}, '{{ addslashes($admin->nama_pimpinan) }}')"
                                title="Tolak">
                                <i class="fas fa-times"></i> Tolak
                            </button>
                            @elseif($admin->status === 'approved')
                            <form method="POST" action="{{ route('superadmin.admin.reject', $admin->id) }}">
                                @csrf @method('PATCH')
                                <input type="hidden" name="catatan" value="Akses dicabut oleh Super Admin">
                                <button class="btn btn-sm btn-warning" title="Nonaktifkan"
                                    onclick="return confirm('Nonaktifkan admin ini?')">
                                    <i class="fas fa-ban"></i>
                                </button>
                            </form>
                            @endif

                            {{-- Edit --}}
                            <a href="{{ route('superadmin.admin.edit', $admin->id) }}"
                               class="btn btn-sm btn-info" title="Edit data admin">
                                <i class="fas fa-edit"></i>
                            </a>

                            {{-- Reset Password --}}
                            <button class="btn btn-sm"
                                    style="background:#f0fdf4;color:#16a34a;border:1px solid #bbf7d0"
                                    title="Reset password admin"
                                    onclick="showResetModal({{ $admin->id }}, '{{ addslashes($admin->nama_pimpinan) }}', '{{ $admin->email }}')">
                                <i class="fas fa-key"></i>
                            </button>

                            {{-- Hapus --}}
                            <form method="POST" action="{{ route('superadmin.admin.destroy', $admin->id) }}">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger" title="Hapus admin"
                                    onclick="return confirm('Hapus admin ini? Data sub-role akan ikut terhapus.')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" style="text-align:center;padding:40px;color:#718096">
                        <i class="fas fa-users" style="font-size:36px;opacity:0.3;display:block;margin-bottom:12px"></i>
                        Belum ada admin terdaftar
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($admins->hasPages())
    <div style="padding:16px 22px;border-top:1px solid #f0f4f8">
        {{ $admins->links() }}
    </div>
    @endif
</div>

{{-- ===== MODAL TOLAK ===== --}}
<div id="rejectModal"
     style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:999;align-items:center;justify-content:center">
    <div style="background:white;border-radius:14px;padding:28px;width:440px;max-width:95%">
        <h6 style="font-size:16px;font-weight:700;margin-bottom:4px;color:#0f4c81">Tolak Pendaftaran</h6>
        <p id="rejectName" style="font-size:13px;color:#718096;margin-bottom:20px"></p>
        <form id="rejectForm" method="POST">
            @csrf @method('PATCH')
            <div class="form-group">
                <label class="form-label">Catatan Penolakan (opsional)</label>
                <textarea name="catatan" class="form-control" rows="3" placeholder="Alasan penolakan..."></textarea>
            </div>
            <div class="d-flex gap-2" style="justify-content:flex-end">
                <button type="button" onclick="hideRejectModal()" class="btn btn-secondary">Batal</button>
                <button type="submit" class="btn btn-danger">Tolak Pendaftaran</button>
            </div>
        </form>
    </div>
</div>

{{-- ===== MODAL RESET PASSWORD ===== --}}
<div id="resetModal"
     style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:999;align-items:center;justify-content:center">
    <div style="background:white;border-radius:14px;padding:28px;width:460px;max-width:95%;box-shadow:0 20px 40px rgba(0,0,0,0.15)">

        <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px">
            <div style="width:44px;height:44px;background:#fef3c7;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                <i class="fas fa-key" style="color:#d97706;font-size:18px"></i>
            </div>
            <div>
                <div style="font-size:16px;font-weight:700;color:#1e293b">Reset Password Admin</div>
                <div id="resetAdminInfo" style="font-size:12px;color:#718096"></div>
            </div>
        </div>

        <div style="background:#fffbeb;border:1px solid #fde68a;border-radius:8px;padding:12px 14px;margin-bottom:20px;font-size:13px;color:#92400e">
            <i class="fas fa-exclamation-triangle" style="margin-right:6px"></i>
            Sistem akan membuat password baru secara otomatis. Password lama akan langsung tidak berlaku. Pastikan Anda menyampaikan password baru kepada admin yang bersangkutan.
        </div>

        <form id="resetForm" method="POST">
            @csrf @method('PATCH')
            <div class="d-flex gap-2" style="justify-content:flex-end">
                <button type="button" onclick="hideResetModal()" class="btn btn-secondary">Batal</button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-key" style="margin-right:6px"></i>Reset Password
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
// Modal Tolak
function showRejectModal(id, name) {
    document.getElementById('rejectName').textContent = 'Admin: ' + name;
    document.getElementById('rejectForm').action = '/superadmin/admin/' + id + '/reject';
    document.getElementById('rejectModal').style.display = 'flex';
}
function hideRejectModal() {
    document.getElementById('rejectModal').style.display = 'none';
}

// Modal Reset Password
function showResetModal(id, name, email) {
    document.getElementById('resetAdminInfo').textContent = name + ' — ' + email;
    document.getElementById('resetForm').action = '/superadmin/admin/' + id + '/reset-password';
    document.getElementById('resetModal').style.display = 'flex';
}
function hideResetModal() {
    document.getElementById('resetModal').style.display = 'none';
}

// Tutup modal jika klik di luar
document.getElementById('rejectModal').addEventListener('click', function(e) {
    if (e.target === this) hideRejectModal();
});
document.getElementById('resetModal').addEventListener('click', function(e) {
    if (e.target === this) hideResetModal();
});
</script>
@endpush
