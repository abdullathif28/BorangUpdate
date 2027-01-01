<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - BorangDigital IPM</title>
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
    <h1>Lupa password</h1>
    <p class="sub">Masukkan email akun Anda. Kami kirim kode 6 angka untuk membuat password baru.</p>

    <form method="POST" action="{{ route('reset.perform') }}">
        @csrf
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
            @error('email')<div class="err">{{ $message }}</div>@enderror
        </div>
        <button type="submit" class="utama">Kirim kode</button>
    </form>

    <p class="catatan">Kode hanya dikirim ke email yang sudah terverifikasi. Kalau email Anda belum pernah diverifikasi atau sudah tidak aktif, minta Super Admin mereset password Anda.</p>
    <div class="link"><a href="{{ route('login') }}">Kembali ke halaman masuk</a></div>
</main>
</body>
</html>
