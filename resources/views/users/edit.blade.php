@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
<div class="main-header">
    <div>
        <h1>Edit User: {{ $user->name }}</h1>
        <p>Update informasi pengguna dan akses</p>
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

<div class="card card-form">
    <form action="{{ route('users.update', $user->id) }}" method="POST">
        @csrf
        @method('PATCH')

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label for="name">Nama</label>
                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                @error('name') <div style="color: #ef4444; font-size: 13px; margin-top: 5px;">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="{{ old('username', $user->username) }}" required>
                @error('username') <div style="color: #ef4444; font-size: 13px; margin-top: 5px;">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" value="{{ $user->email }}" disabled>
            <p style="color: var(--light-soft); font-size: 13px; margin-top: 5px;">Email tidak dapat diubah</p>
        </div>

        <div class="form-group">
            <label for="role">Jabatan</label>
            <select id="role" name="role" required>
                @foreach($roles as $key => $label)
                    <option value="{{ $key }}" {{ old('role', $user->role) === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            @error('role') <div style="color: #ef4444; font-size: 13px; margin-top: 5px;">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Hak Akses</label>
            <div style="background: rgba(255, 255, 255, 0.03); padding: 16px; border-radius: 10px; border: 1px solid rgba(167, 139, 250, 0.12);">
                @foreach($permissions as $key => $label)
                <div style="margin-bottom: 12px; display: flex; align-items: center; gap: 10px;">
                    <input type="checkbox" id="perm_{{ $key }}" name="permissions[]" value="{{ $key }}" 
                        {{ in_array($key, old('permissions', $user->permissions ?? [])) ? 'checked' : '' }}>
                    <label for="perm_{{ $key }}" style="margin: 0; cursor: pointer; font-weight: 500;">{{ $label }}</label>
                </div>
                @endforeach
                @error('permissions') <div style="color: #ef4444; font-size: 13px; margin-top: 5px;">{{ $message }}</div> @enderror
            </div>
        </div>

        <div style="display: flex; gap: 12px; margin-top: 30px;">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('users.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
