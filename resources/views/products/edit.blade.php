@extends('layouts.app')

@section('title', 'Edit Produk')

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
    <h1>Edit Data Produk</h1>
    <p>Perbarui informasi produk dan stok barang.</p>
</div>

<div class="card card-form">
        <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
                <div class="form-group" style="grid-column: span 2;">
                    <label>Nama Produk <span style="color: #ef4444;">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" required>
                </div>

                <div class="form-group" style="grid-column: span 2;">
                    <label>Deskripsi Produk</label>
                    <textarea name="description" rows="3" placeholder="Jelaskan detail produk ini...">{{ old('description', $product->description) }}</textarea>
                </div>

                <div class="form-group">
                    <label>Harga Jual (Rp) <span style="color: #ef4444;">*</span></label>
                    <input type="number" name="price" value="{{ old('price', $product->price) }}" required>
                </div>

                <div class="form-group">
                    <label>Poin Reward <span style="color: #ef4444;">*</span></label>
                    <input type="number" name="points_reward" value="{{ old('points_reward', $product->points_reward) }}" required>
                </div>

                <div class="form-group">
                    <label>Stok Tersedia <span style="color: #ef4444;">*</span></label>
                    <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" required>
                </div>

                <div class="form-group">
                    <label>Foto Produk</label>
                    @if($product->image)
                        <div style="margin-bottom: 15px; position: relative; width: 120px;">
                            <img src="{{ asset('storage/' . $product->image) }}" style="width: 120px; height: 120px; object-fit: cover; border-radius: 12px; border: 1px solid rgba(167, 139, 250, 0.16);">
                            <div style="position: absolute; top: -5px; right: -5px; background: var(--primary); color: white; padding: 4px; border-radius: 50%; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; border: 2px solid white;">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            </div>
                        </div>
                    @endif
                    <input type="file" name="image" accept="image/*" style="width: 100%;">
                </div>
            </div>

            <div style="margin-top: 30px; display: flex; gap: 12px; border-top: 1px solid rgba(167, 139, 250, 0.12); padding-top: 30px;">
                <button type="submit" class="btn btn-primary" style="padding: 12px 24px;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
                    Perbarui Produk
                </button>
                <a href="{{ route('products.index') }}" class="btn btn-secondary" style="padding: 12px 24px;">Batalkan</a>
            </div>
        </form>
    </div>
</div>
@endsection
