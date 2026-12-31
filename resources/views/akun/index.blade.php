@extends(auth()->user()->isSuperadmin() ? 'layouts.superadmin' : 'layouts.admin')
@section('title', 'Akun Saya')
@section('page-title', 'Akun Saya')
@section('page-subtitle', 'Email dan password untuk masuk')

@section('content')
<style>
    .akun-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; align-items: start; }
    .akun-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; min-width: 0; }
    .akun-card h6 { font-size: 16px; font-weight: 700; color: #0f4c81; margin: 0 0 6px; }
    .akun-card p { font-size: 13px; color: #64748b; line-height: 1.6; margin: 0 0 18px; overflow-wrap: anywhere; }
    .akun-card label { display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px; }
    .akun-card input { width: 100%; box-sizing: border-box; padding: 11px 14px; border: 1.5px solid #d1d5db; border-radius: 8px; font-size: 15px; font-family: inherit; margin-bottom: 4px; }
    .akun-card input:focus { outline: none; border-color: #0f4c81; box-shadow: 0 0 0 3px rgba(15,76,129,0.15); }
    .akun-field { margin-bottom: 14px; }
    .akun-err { color: #b91c1c; font-size: 12.5px; }
    .akun-btn { padding: 11px 18px; background: #0f4c81; color: #fff; border: none; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; font-family: inherit; }
    .akun-batal { background: none; border: none; color: #64748b; font-size: 13px; cursor: pointer; padding: 10px 0 0; text-decoration: underline; font-family: inherit; }
    .akun-status { display: inline-block; font-size: 12px; font-weight: 600; padding: 3px 10px; border-radius: 999px; margin-bottom: 18px; }
</style>

<div class="akun-grid">
    <section class="akun-card">
        <h6>Email</h6>
        <p style="margin-bottom:8px">Email saat ini: <strong style="color:#1e293b">{{ $user->email }}</strong></p>
        @if($user->emailTerverifikasi())
            <span class="akun-status" style="background:#d1fae5;color:#065f46">Terverifikasi</span>
        @else
            <span class="akun-status" style="background:#fef3c7;color:#92400e">Belum terverifikasi</span>
        @endif

        @if($emailPending)
            <p>Masukkan kode 6 angka yang dikirim ke <strong>{{ $emailPending }}</strong>. Email akun baru berubah setelah kodenya benar.</p>
            <form method="POST" action="{{ route('profile.email.verifikasi') }}">
                @csrf
                <div class="akun-field">
                    <label for="kode">Kode OTP</label>
                    <input type="text" id="kode" name="kode" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="one-time-code" required autofocus style="letter-spacing:6px;font-weight:700">
                    @error('kode', 'verifikasiEmail')<div class="akun-err">{{ $message }}</div>@enderror
                </div>
                <button type="submit" class="akun-btn">Verifikasi</button>
            </form>
            <form method="POST" action="{{ route('profile.email.batal') }}">
                @csrf
                <button type="submit" class="akun-batal">Pakai email lain atau kirim ulang kode</button>
            </form>
        @else
            <p>Kalau emailnya benar, langsung kirim kode. Kalau palsu atau sudah tidak aktif, ganti dulu dengan email yang bisa Anda buka.</p>
            <form method="POST" action="{{ route('profile.email.kirim') }}">
                @csrf
                <div class="akun-field">
                    <label for="email">Email yang ingin dipakai</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" autocomplete="email" required>
                    @error('email', 'gantiEmail')<div class="akun-err">{{ $message }}</div>@enderror
                </div>
                <div class="akun-field">
                    <label for="pw_email">Password Anda saat ini</label>
                    <input type="password" id="pw_email" name="password_lama" autocomplete="current-password" required>
                    @error('password_lama', 'gantiEmail')<div class="akun-err">{{ $message }}</div>@enderror
                </div>
                <button type="submit" class="akun-btn">Kirim kode</button>
            </form>
        @endif
    </section>

    <section class="akun-card">
        <h6>Ganti password</h6>
        <p>Minimal 8 karakter. Jangan pakai password yang sama dengan email Anda.</p>
        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            <div class="akun-field">
                <label for="pw_lama">Password saat ini</label>
                <input type="password" id="pw_lama" name="password_lama" autocomplete="current-password" required>
                @error('password_lama', 'gantiPassword')<div class="akun-err">{{ $message }}</div>@enderror
            </div>
            <div class="akun-field">
                <label for="pw_baru">Password baru</label>
                <input type="password" id="pw_baru" name="password" minlength="8" maxlength="72" autocomplete="new-password" required>
                @error('password', 'gantiPassword')<div class="akun-err">{{ $message }}</div>@enderror
            </div>
            <div class="akun-field">
                <label for="pw_ulang">Ulangi password baru</label>
                <input type="password" id="pw_ulang" name="password_confirmation" minlength="8" maxlength="72" autocomplete="new-password" required>
            </div>
            <button type="submit" class="akun-btn">Simpan password</button>
        </form>
    </section>
</div>
@endsection
