<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Password Baru - BorangDigital IPM</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; min-height: 100vh; display: flex; align-items: center; justify-content: center; background: #1c4378; padding: 20px; }
        .box { width: 100%; max-width: 460px; background: #f8fafc; border-radius: 16px; padding: 36px 32px; }
        h1 { font-size: 24px; font-weight: 800; color: #1c4378; margin-bottom: 8px; }
        .sub { font-size: 14px; color: #64748b; line-height: 1.6; margin-bottom: 24px; overflow-wrap: anywhere; }
        .form-group { margin-bottom: 18px; }
        label { display: block; font-size: 14px; font-weight: 600; color: #374151; margin-bottom: 8px; }
        input { width: 100%; padding: 13px 16px; border: 1.5px solid #d1d5db; border-radius: 10px; font-size: 16px; background: #fff; font-family: inherit; }
        input:focus { outline: none; border-color: #1c4378; box-shadow: 0 0 0 3px rgba(28,67,120,0.15); }
        .kode { text-align: center; font-size: 24px; font-weight: 800; letter-spacing: 8px; color: #1c4378; }
        .err { color: #b91c1c; font-size: 13px; margin-top: 6px; }
        button.utama { width: 100%; padding: 14px; background: #1c4378; color: #fff; border: none; border-radius: 10px; font-size: 15px; font-weight: 700; cursor: pointer; font-family: inherit; }
        button.utama:hover { background: #163660; }
        .alert { padding: 13px 16px; border-radius: 10px; font-size: 14px; line-height: 1.5; margin-bottom: 20px; background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .catatan { font-size: 13px; color: #64748b; line-height: 1.6; margin-top: 18px; }
        .link { text-align: center; margin-top: 20px; font-size: 14px; }
        .link a { color: #1c4378; font-weight: 600; text-decoration: none; }
            .logo img { max-height: 72px; max-width: 120px; margin-bottom: 18px; display: block; }
        .logo i { font-size: 34px; color: #1c4378; margin-bottom: 18px; }
    </style>
    <link rel="icon" href="{{ route('logo') }}">
</head>
<body>
<main class="box">
    <div class="logo">@include('layouts._logo')</div>
    <h1>Buat password baru</h1>
    <p class="sub">Masukkan kode yang dikirim ke <strong>{{ $email }}</strong>. Kode berlaku {{ \App\Services\OtpService::BERLAKU_MENIT }} menit.</p>

    @if(session('success'))<div class="alert">{{ session('success') }}</div>@endif

    <form method="POST" action="{{ route('reset-password.update') }}">
        @csrf
        <div class="form-group">
            <label for="kode">Kode 6 angka</label>
            <input type="text" id="kode" name="kode" class="kode" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="one-time-code" required autofocus>
            @error('kode')<div class="err">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
            <label for="password">Password baru (minimal 8 karakter)</label>
            <input type="password" id="password" name="password" minlength="8" maxlength="72" autocomplete="new-password" required>
            @error('password')<div class="err">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
            <label for="password_confirmation">Ulangi password baru</label>
            <input type="password" id="password_confirmation" name="password_confirmation" minlength="8" maxlength="72" autocomplete="new-password" required>
        </div>
        <button type="submit" class="utama">Simpan password baru</button>
    </form>

    <div class="link"><a href="{{ route('reset-password') }}">Minta kode baru atau ganti email</a></div>
</main>
</body>
</html>
