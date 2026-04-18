@extends('layouts.app')

@section('title', 'Edit Customer')

@section('content')
<div class="main-header" style="flex-direction: column; align-items: flex-start;">
    <h1>Edit Data Pelanggan</h1>
    <p>Perbarui informasi member <code>{{ $customer->unique_code }}</code>.</p>
</div>

<div class="card card-form">
        <form action="{{ route('customers.update', $customer) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label>Nama Lengkap Pelanggan <span style="color: #ef4444;">*</span></label>
                <input type="text" name="name" value="{{ old('name', $customer->name) }}" required>
                @error('name') <span style="font-size: 12px; color: #ef4444;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label>Nomor WhatsApp / Telepon <span style="color: #ef4444;">*</span></label>
                <input type="text" name="phone" value="{{ old('phone', $customer->phone) }}" required>
                @error('phone') <span style="font-size: 12px; color: #ef4444;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label>Alamat Email (Opsional)</label>
                <input type="email" name="email" value="{{ old('email', $customer->email) }}">
                @error('email') <span style="font-size: 12px; color: #ef4444;">{{ $message }}</span> @enderror
            </div>

            <div style="margin-top: 30px; display: flex; gap: 12px;">
                <button type="submit" class="btn btn-primary" style="padding: 12px 24px;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
                    Perbarui Data
                </button>
                <a href="{{ route('customers.index') }}" class="btn btn-secondary" style="padding: 12px 24px;">Batalkan</a>
            </div>
        </form>
    </div>
</div>
@endsection
