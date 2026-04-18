@extends('layouts.app')

@section('title', 'Tambah Produk')

@push('styles')
<style>
    textarea {
        width: 100%;
        padding: 12px 16px;
        border-radius: 10px;
        border: 1px solid rgba(167, 139, 250, 0.18);
        background: rgba(255, 255, 255, 0.04);
        color: var(--light);
        outline: none;
        font-family: inherit;
        font-size: 14px;
        resize: vertical;
    }
    textarea:focus { border-color: var(--primary); }
    input[type="file"] {
        padding: 10px;
        background: rgba(255, 255, 255, 0.03);
        border: 1px dashed rgba(167, 139, 250, 0.24);
        border-radius: 10px;
        color: var(--light-soft);
        cursor: pointer;
    }
</style>
@endpush

@section('content')
<div class="main-header" style="flex-direction: column; align-items: flex-start;">
    <h1>Tambah Produk Baru</h1>
    <p>Tambahkan item baru ke dalam katalog penjualan Anda.</p>
</div>

<div class="card card-form">
        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
                <div class="form-group" style="grid-column: span 2;">
                    <label>Nama Produk <span style="color: #ef4444;">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Kopi Gula Aren" required>
                </div>

                <div class="form-group" style="grid-column: span 2;">
                    <label>Deskripsi Produk</label>
                    <textarea name="description" rows="3" placeholder="Jelaskan detail produk ini...">{{ old('description') }}</textarea>
                </div>

                <div class="form-group">
                    <label>Harga Jual (Rp) <span style="color: #ef4444;">*</span></label>
                    <input type="number" name="price" value="{{ old('price') }}" placeholder="Contoh: 25000" required>
                </div>

                <div class="form-group">
                    <label>Poin Reward <span style="color: #ef4444;">*</span></label>
                    <input type="number" name="points_reward" value="{{ old('points_reward') }}" placeholder="Contoh: 10" required>
                    <small style="color: var(--light-soft); font-size: 11px;">Poin yang didapat pelanggan per unit pembelian.</small>
                </div>

                <div class="form-group">
                    <label>Stok Awal <span style="color: #ef4444;">*</span></label>
                    <input type="number" name="stock" value="{{ old('stock') }}" placeholder="Contoh: 100" required>
                </div>

                <div class="form-group">
                    <label>Foto Produk</label>
                    <input type="file" name="image" accept="image/*">
                </div>
            </div>

            <div style="margin-top: 30px; display: flex; gap: 12px; border-top: 1px solid rgba(167, 139, 250, 0.12); padding-top: 30px;">
                <button type="submit" class="btn btn-primary" style="padding: 12px 24px;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
                    Simpan Produk
                </button>
                <a href="{{ route('products.index') }}" class="btn btn-secondary" style="padding: 12px 24px;">Batalkan</a>
            </div>
        </form>
    </div>
</div>
@endsection
