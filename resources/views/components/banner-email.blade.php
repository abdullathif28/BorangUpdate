{{-- Pengingat untuk Admin/Super Admin yang emailnya belum terverifikasi --}}
@if(auth()->check() && in_array(auth()->user()->role, ['admin', 'superadmin', 'bendahara']) && !auth()->user()->email_verified_at && !request()->routeIs('profile'))
<div style="background:#fffbeb;border:1px solid #fde68a;color:#92400e;border-radius:10px;padding:12px 16px;margin-bottom:20px;font-size:13px;display:flex;align-items:center;gap:12px;flex-wrap:wrap">
    <i class="fas fa-envelope"></i>
    <span style="flex:1;min-width:220px">Email <strong>{{ auth()->user()->email }}</strong> belum terverifikasi. Tanpa verifikasi, fitur lupa password tidak bisa dipakai.</span>
    <a href="{{ route('profile') }}" style="background:#92400e;color:#fff;padding:7px 14px;border-radius:8px;font-weight:600;text-decoration:none">Verifikasi atau ganti email</a>
</div>
@endif
