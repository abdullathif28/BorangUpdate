<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $judul }} - BorangDigital IPM</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { margin: 0; min-height: 100vh; display: flex; align-items: center; justify-content: center; background: #f1f5f9; font-family: 'Plus Jakarta Sans', system-ui, sans-serif; padding: 20px; box-sizing: border-box; }
        main { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 32px; max-width: 460px; }
        h1 { font-size: 20px; color: #0f4c81; margin: 0 0 10px; }
        p { font-size: 15px; color: #475569; line-height: 1.6; margin: 0 0 20px; }
        a { display: inline-block; background: #0f4c81; color: #fff; text-decoration: none; padding: 11px 18px; border-radius: 8px; font-weight: 600; font-size: 14px; }
    </style>
</head>
<body>
<main>
    <h1>{{ $judul }}</h1>
    <p>{{ $isi }}</p>
    <a href="{{ url('/') }}">Kembali ke beranda</a>
</main>
</body>
</html>
