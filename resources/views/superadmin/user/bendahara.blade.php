@extends('layouts.superadmin')
@section('title', 'Tambah Bendahara')
@section('page-title', 'Tambah Bendahara')
@section('page-subtitle', 'Mengelola tarif dan pembayaran, tanpa akses ke nilai peserta')

@section('content')
<div class="papan isi" style="max-width:560px">
    @include('components.salah')
    <form method="POST" action="{{ route('superadmin.user.bendahara.store') }}">@csrf
        <div class="form-group"><label class="form-label" for="name">Nama</label><input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required></div>
        <div class="form-group"><label class="form-label" for="email">Email</label><input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required></div>
        <div class="form-group"><label class="form-label" for="password">Password awal, minimal 8 karakter</label><input type="password" id="password" name="password" class="form-control" minlength="8" maxlength="72" autocomplete="new-password" required></div>
        <div class="form-group"><label class="form-label" for="pw2">Ulangi password</label><input type="password" id="pw2" name="password_confirmation" class="form-control" minlength="8" maxlength="72" autocomplete="new-password" required></div>
        <p class="sub" style="margin-bottom:16px">Minta Bendahara mengganti passwordnya di menu Akun Saya.</p>
        <button class="tmb utama besar">Buat akun</button> <a class="tmb besar" href="{{ route('superadmin.user.index') }}">Batal</a>
    </form>
</div>
@endsection
