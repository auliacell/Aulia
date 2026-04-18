@extends('layouts.app')

@section('title', 'Products')

@section('content')
<div class="main-header">
    <div>
        <h1>Katalog Produk</h1>
        <p>Daftar item yang tersedia untuk transaksi pelanggan.</p>
    </div>
    <a href="{{ route('products.create') }}" class="btn btn-primary">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
        Tambah Produk
    </a>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th style="width: 100px;">Produk</th>
                <th>Nama Produk</th>
                <th>Harga Satuan</th>
                <th style="text-align: center;">Voucher Poin</th>
                <th style="text-align: center;">Stok</th>
                <th style="text-align: right;">Opsi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
            <tr>
                <td>
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" style="width: 60px; height: 60px; object-fit: cover; border-radius: 12px; border: 1px solid #e2e8f0;" alt="{{ $product->name }}">
                    @else
                        <div style="width: 60px; height: 60px; background: #f1f5f9; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #94a3b8;">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
                        </div>
                    @endif
                </td>
                <td>
                    <div style="font-weight: 600;">{{ $product->name }}</div>
                    <div style="font-size: 12px; color: #94a3b8;">ID: #PRD-{{ $product->id }}</div>
                </td>
                <td style="font-weight: 600; color: var(--primary);">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                <td style="text-align: center;">
                    <span style="background: #ecfdf5; color: #059669; padding: 4px 10px; border-radius: 8px; font-weight: 700; font-size: 12px;">+{{ $product->points_reward }} pts</span>
                </td>
                <td style="text-align: center;">
                    <span style="color: {{ $product->stock < 10 ? '#ef4444' : '#64748b' }}; font-weight: {{ $product->stock < 10 ? '700' : '400' }};">
                        {{ $product->stock }} unit
                    </span>
                </td>
                <td style="text-align: right;">
                    <div style="display: flex; justify-content: flex-end; gap: 8px;">
                        <a href="{{ route('products.edit', $product) }}" class="btn btn-warning" style="padding: 8px;"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg></a>
                        <form action="{{ route('products.destroy', $product) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" style="padding: 8px;" onclick="return confirm('Hapus produk ini?')"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align: center; padding: 60px; color: #94a3b8;">Belum ada produk yang ditambahkan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
