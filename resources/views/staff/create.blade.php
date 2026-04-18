@extends('layouts.app')

@section('title', 'Tambah Staff')

@section('content')
<div class="main-header">
    <div>
        <h1>Tambah Staff Baru</h1>
        <p>Memberikan akun staff dan atur hak akses dengan cepat</p>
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
    <form action="{{ route('staff.store') }}" method="POST">
        @csrf
        <div style="display: grid; grid-template-columns: minmax(320px, 380px) 1fr; gap: 24px;">
            <div style="display: grid; gap: 20px;">
                <div style="background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(167, 139, 250, 0.12); border-radius: 16px; padding: 24px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 20px;">
                        <div>
                            <div style="font-size: 18px; font-weight: 700;">Akun</div>
                            <div style="color: var(--light-soft); font-size: 13px;">Informasi akun staff</div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="name">Nama</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required>
                        @error('name') <div style="color: #ef4444; font-size: 13px; margin-top: 5px;">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" value="{{ old('username') }}" required>
                        @error('username') <div style="color: #ef4444; font-size: 13px; margin-top: 5px;">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required>
                        <p style="color: var(--light-soft); font-size: 13px; margin-top: 5px;">Masukkan password minimal 8 karakter</p>
                        @error('password') <div style="color: #ef4444; font-size: 13px; margin-top: 5px;">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">Konfirmasi Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required>
                        @error('password_confirmation') <div style="color: #ef4444; font-size: 13px; margin-top: 5px;">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label for="role">Jabatan</label>
                        <select id="role" name="role" required>
                            <option value="">Pilih Jabatan</option>
                            <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="kasir" {{ old('role') === 'kasir' ? 'selected' : '' }}>Kasir</option>
                        </select>
                        @error('role') <div style="color: #ef4444; font-size: 13px; margin-top: 5px;">{{ $message }}</div> @enderror
                    </div>

                    <div style="display: flex; align-items: center; gap: 10px; margin-top: 18px;">
                        <input type="checkbox" id="is_accessible" checked disabled>
                        <label for="is_accessible" style="margin: 0; font-weight: 500;">Akun Dapat Diakses</label>
                    </div>
                </div>

                <div style="background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(167, 139, 250, 0.12); border-radius: 16px; padding: 24px;">
                    <div style="font-size: 18px; font-weight: 700; margin-bottom: 12px;">Detail</div>
                    <div style="display: grid; gap: 16px;">
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                            @error('email') <div style="color: #ef4444; font-size: 13px; margin-top: 5px;">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div style="display: grid; gap: 20px;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 16px;">
                    <div>
                        <div style="font-size: 18px; font-weight: 700;">Hak Akses</div>
                        <div style="color: var(--light-soft); font-size: 13px;">Pilih hak akses sesuai peran staf</div>
                    </div>
                    <div style="min-width: 180px;">
                        <label for="permissionPreset" style="font-weight: 600; font-size: 13px; color: var(--light-soft); display: block; margin-bottom: 8px;">Preset</label>
                        <select id="permissionPreset" onchange="applyPermissionPreset(this.value)">
                            @foreach($permissionPresets as $presetKey => $presetLabel)
                                <option value="{{ $presetKey }}">{{ $presetLabel }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                @foreach($permissionGroups as $groupName => $permissions)
                    <div style="background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(167, 139, 250, 0.12); border-radius: 16px; padding: 20px;">
                        <div style="font-weight: 700; margin-bottom: 14px;">{{ $groupName }}</div>
                        <div style="display: grid; gap: 12px;">
                            @foreach($permissions as $permissionKey => $permissionLabel)
                                <label style="display: flex; align-items: center; gap: 12px; padding: 12px 14px; border-radius: 12px; background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(167, 139, 250, 0.12); cursor: pointer;">
                                    <input type="checkbox" id="perm_{{ $permissionKey }}" name="permissions[]" value="{{ $permissionKey }}" {{ in_array($permissionKey, old('permissions', [])) ? 'checked' : '' }}>
                                    <span style="font-size: 14px; color: var(--light);">{{ $permissionLabel }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach

                @error('permissions')
                    <div style="color: #ef4444; font-size: 13px;">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div style="display: flex; gap: 12px; margin-top: 30px;">
            <button type="submit" class="btn btn-primary">Tambah Staff</button>
            <a href="{{ route('staff.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const permissionPresetMap = @json($permissionPresetMap);

    function applyPermissionPreset(preset) {
        const permissions = permissionPresetMap[preset] || [];
        document.querySelectorAll('input[name="permissions[]"]').forEach((checkbox) => {
            checkbox.checked = permissions.includes(checkbox.value);
        });
    }
</script>
@endpush
