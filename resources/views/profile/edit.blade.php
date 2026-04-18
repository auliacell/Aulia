@extends('layouts.app')

@section('title', 'Pengaturan Profil')

@section('content')
<div class="main-header">
    <div>
        <h1>Pengaturan Profil</h1>
        <p>Kelola nama, username, dan password Anda</p>
    </div>
</div>

@if ($errors->any())
    <div style="background: #fee2e2; padding: 16px; border-radius: 12px; margin-bottom: 20px; border-left: 4px solid #dc2626;">
        <div style="color: #991b1b; font-weight: 600; margin-bottom: 8px;">Terjadi Kesalahan</div>
        @foreach ($errors->all() as $error)
            <div style="color: #991b1b; font-size: 14px;">• {{ $error }}</div>
        @endforeach
    </div>
@endif

@if (session('success'))
    <div style="background: #dcfce7; padding: 16px; border-radius: 12px; margin-bottom: 20px; border-left: 4px solid #16a34a;">
        <div style="color: #15803d; font-weight: 600;">{{ session('success') }}</div>
    </div>
@endif

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 24px;">
    <!-- Update Profile -->
    <div class="card">
        <h2 style="margin-bottom: 24px; font-size: 20px;">Informasi Profil</h2>
        
        <form action="{{ route('profile.updateProfile') }}" method="POST">
            @csrf
            @method('PATCH')

            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                @error('name') <div style="color: #ef4444; font-size: 13px; margin-top: 5px;">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="{{ old('username', $user->username) }}" required>
                @error('username') <div style="color: #ef4444; font-size: 13px; margin-top: 5px;">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" value="{{ $user->email }}" disabled>
                <p style="color: #64748b; font-size: 13px; margin-top: 5px;">Email tidak dapat diubah</p>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">
                Simpan Perubahan
            </button>
        </form>
    </div>

    <!-- Update Password -->
    <div class="card">
        <h2 style="margin-bottom: 24px; font-size: 20px;">Ubah Password</h2>
        
        <form action="{{ route('profile.updatePassword') }}" method="POST">
            @csrf
            @method('PATCH')

            <div class="form-group">
                <label for="current_password">Password Saat Ini</label>
                <input type="password" id="current_password" name="current_password" required>
                @error('current_password') <div style="color: #ef4444; font-size: 13px; margin-top: 5px;">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="password">Password Baru</label>
                <input type="password" id="password" name="password" required>
                <p style="color: #64748b; font-size: 13px; margin-top: 5px;">Minimum 8 karakter</p>
                @error('password') <div style="color: #ef4444; font-size: 13px; margin-top: 5px;">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password Baru</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required>
                @error('password_confirmation') <div style="color: #ef4444; font-size: 13px; margin-top: 5px;">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">
                Ubah Password
            </button>
        </form>
    </div>
</div>
@endsection
