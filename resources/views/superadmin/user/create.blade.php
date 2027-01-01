@extends('layouts.superadmin')
@section('title', 'Tambah Admin')
@section('page-title', 'Tambah Admin')
@section('page-subtitle', 'Buat akun admin daerah/wilayah yang langsung aktif')

@section('content')
<div class="card" style="max-width:580px">
    <div class="card-header">
        <h6><i class="fas fa-user-plus" style="margin-right:8px;color:#0f4c81"></i>Form Tambah Admin</h6>
    </div>
    <div class="card-body">
        @if($errors->any())
        <div class="alert alert-danger mb-3">
            <div>@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
        </div>
        @endif

        <form method="POST" action="{{ route('superadmin.user.store') }}">
            @csrf
            <div class="form-group">
                <label class="form-label" for="nama_pimpinan">Nama Pimpinan <span style="color:red">*</span></label>
                <input type="text" id="nama_pimpinan" name="nama_pimpinan" class="form-control" value="{{ old('nama_pimpinan') }}" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="tingkat_pimpinan">Tingkat Pimpinan <span style="color:red">*</span></label>
                <select id="tingkat_pimpinan" name="tingkat_pimpinan" class="form-control form-select" required>
                    <option value="">-- Pilih Tingkat --</option>
                    @foreach(['Wilayah', 'Daerah'] as $t)
                    <option value="{{ $t }}" {{ old('tingkat_pimpinan') === $t ? 'selected' : '' }}>{{ $t }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label" for="nama_ketum">Nama Ketua Umum</label>
                <input type="text" id="nama_ketum" name="nama_ketum" class="form-control" value="{{ old('nama_ketum') }}">
            </div>
            <div class="form-group">
                <label class="form-label" for="nomor_hp">Nomor HP</label>
                <input type="text" id="nomor_hp" name="nomor_hp" class="form-control" value="{{ old('nomor_hp') }}" maxlength="20">
            </div>
            <div class="form-group">
                <label class="form-label" for="email">Email <span style="color:red">*</span></label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="password">Password awal <span style="color:red">*</span></label>
                <input type="password" id="password" name="password" class="form-control" minlength="8" maxlength="72" autocomplete="new-password" required>
                <div style="font-size:11px;color:#718096;margin-top:3px">Minimal 8 karakter. Minta admin menggantinya di menu Akun Saya.</div>
            </div>
            <div class="form-group">
                <label class="form-label" for="password_confirmation">Ulangi password <span style="color:red">*</span></label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" minlength="8" maxlength="72" autocomplete="new-password" required>
            </div>

            <p style="font-size:13px;color:#475569;margin-bottom:18px">Untuk akun IOT, MOG, atau Observer, gunakan menu <a href="{{ route('admin.subrole.create') }}">Tim Penilai</a>.</p>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Buat Akun</button>
                <a href="{{ route('superadmin.user.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
