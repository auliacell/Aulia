@extends('layouts.app')

@section('title', 'Transactions')

@section('content')
<div class="main-header">
    <div>
        <h1>Riwayat Transaksi</h1>
        <p>Daftar semua pembelian produk oleh member dan perolehan poin mereka.</p>
    </div>
    <a href="{{ route('transactions.create') }}" class="btn btn-primary">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
        Input Transaksi Baru
    </a>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>Member</th>
                <th>Produk & Qty</th>
                <th style="text-align: right;">Total Harga</th>
                <th style="text-align: center;">Poin Didapat</th>
                <th style="text-align: right;">Tanggal & Waktu</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $transaction)
            <tr>
                <td>
                    <div style="font-weight: 600;">{{ $transaction->customer->name }}</div>
                    <div style="font-size: 12px; color: #94a3b8;">{{ $transaction->customer->unique_code }}</div>
                </td>
                <td>
                    <div style="font-weight: 500;">{{ $transaction->product->name }}</div>
                    <div style="font-size: 12px; color: #64748b;">Jumlah: {{ $transaction->quantity }} unit</div>
                </td>
                <td style="text-align: right; font-weight: 700; color: var(--dark-alt);">
                    Rp {{ number_format($transaction->total_price, 0, ',', '.') }}
                </td>
                <td style="text-align: center;">
                    <span style="background: #ecfdf5; color: #059669; padding: 4px 10px; border-radius: 8px; font-weight: 700; font-size: 13px;">
                        +{{ $transaction->points_earned }} pts
                    </span>
                </td>
                <td style="text-align: right; color: #64748b; font-size: 13px;">
                    <div>{{ $transaction->created_at->format('d M Y') }}</div>
                    <div style="font-size: 11px; opacity: 0.7;">{{ $transaction->created_at->format('H:i') }} WIB</div>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" style="text-align: center; padding: 60px; color: #94a3b8;">Belum ada riwayat transaksi.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
