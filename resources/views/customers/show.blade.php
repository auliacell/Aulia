@extends('layouts.app')

@section('title', 'Detail Pelanggan')

@push('styles')
<style>
    .profile-header {
        background: white;
        padding: 40px;
        border-radius: 24px;
        box-shadow: var(--shadow-sm);
        border: 1px solid #e2e8f0;
        margin-bottom: 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .points-display {
        background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
        color: var(--dark);
        padding: 20px 40px;
        border-radius: 20px;
        text-align: right;
    }
    .badge {
        padding: 6px 14px;
        border-radius: 99px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
    }
    .badge-pending { background: #fff7ed; color: #9a3412; border: 1px solid #ffedd5; }
    .badge-completed { background: #f0fdf4; color: #166534; border: 1px solid #dcfce7; }
</style>
@endpush

@section('content')
    <h1>Profil Pelanggan</h1>

<div class="profile-header">
    <div>
        <div style="font-size: 14px; color: #64748b; margin-bottom: 5px;">Member Code: <code style="font-weight: 700; color: var(--primary);">{{ $customer->unique_code }}</code></div>
        <h2 style="font-size: 32px; font-family: 'Lexend', sans-serif;">{{ $customer->name }}</h2>
        <div style="display: flex; gap: 20px; margin-top: 15px;">
            <div style="display: flex; align-items: center; gap: 8px; color: #64748b;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                {{ $customer->email ?? 'No email' }}
            </div>
            <div style="display: flex; align-items: center; gap: 8px; color: #64748b;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l2.27-2.26a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                {{ $customer->phone }}
            </div>
        </div>
    </div>
    <div class="points-display">
        <div style="font-size: 14px; font-weight: 700; text-transform: uppercase;">Total Loyalitas</div>
        <div style="font-size: 40px; font-weight: 800;">{{ number_format($customer->total_points, 0) }} <span style="font-size: 18px; opacity: 0.8;">pts</span></div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 30px;">
    <div class="card">
        <h3 style="font-family: 'Lexend', sans-serif; font-size: 18px; margin-bottom: 20px;">Riwayat Transaksi</h3>
        <table>
            <thead>
                <tr>
                    <th>Produk</th>
                    <th style="text-align: right;">Total</th>
                    <th style="text-align: center;">Poin</th>
                    <th style="text-align: right;">Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customer->transactions as $transaction)
                <tr>
                    <td style="font-weight: 500;">{{ $transaction->product->name }} <span style="color: #94a3b8; font-weight: 400;">(x{{ $transaction->quantity }})</span></td>
                    <td style="text-align: right; font-weight: 600;">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</td>
                    <td style="text-align: center;"><span style="color: #059669; font-weight: 700;">+{{ $transaction->points_earned }}</span></td>
                    <td style="text-align: right; color: #64748b; font-size: 12px;">{{ $transaction->created_at->format('d/m/Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="4" style="text-align: center; padding: 40px; color: #94a3b8;">Belum ada riwayat belanja.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card">
        <h3 style="font-family: 'Lexend', sans-serif; font-size: 18px; margin-bottom: 20px;">Riwayat Penukaran</h3>
        <table>
            <thead>
                <tr>
                    <th>Reward</th>
                    <th style="text-align: center;">Status</th>
                    <th style="text-align: right;">Poin</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customer->redemptions as $redemption)
                <tr>
                    <td style="font-weight: 500;">{{ $redemption->reward->name }}</td>
                    <td style="text-align: center;"><span class="badge badge-{{ $redemption->status }}">{{ $redemption->status }}</span></td>
                    <td style="text-align: right; color: #ef4444; font-weight: 700;">-{{ $redemption->points_used }}</td>
                </tr>
                @empty
                <tr><td colspan="3" style="text-align: center; padding: 40px; color: #94a3b8;">Belum ada penukaran poin.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
