@extends('layouts.app')

@section('title', 'Dashboard')

@push('styles')
<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 24px;
        margin-bottom: 40px;
    }
    .stat-card {
        padding: 30px;
        border-radius: 20px;
        color: white;
        position: relative;
        overflow: hidden;
        transition: transform 0.3s;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    .stat-card:hover { transform: translateY(-5px); }
    .stat-card h3 { font-size: 32px; font-weight: 800; margin-bottom: 5px; position: relative; z-index: 2; }
    .stat-card p { font-size: 14px; opacity: 0.9; font-weight: 500; position: relative; z-index: 2; }
    .stat-icon {
        position: absolute;
        right: -10px;
        bottom: -10px;
        opacity: 0.2;
        transform: scale(1.5);
        z-index: 1;
    }
    
    .bg-indigo { background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%); }
    .bg-cyan { background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%); }
    .bg-amber { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); }
    .bg-emerald { background: linear-gradient(135deg, #10b981 0%, #059669 100%); }
    .bg-rose { background: linear-gradient(135deg, #f43f5e 0%, #e11d48 100%); }

    .badge {
        padding: 6px 12px;
        border-radius: 99px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
    }
    .badge-pending { background: #fff7ed; color: #9a3412; border: 1px solid #ffedd5; }
    .badge-completed { background: #f0fdf4; color: #166534; border: 1px solid #dcfce7; }
    .badge-cancelled { background: #fef2f2; color: #991b1b; border: 1px solid #fee2e2; }
</style>
@endpush

@section('content')
<div class="main-header">
    <div>
        <h1>Ringkasan Performa</h1>
        <p>Analisis data keanggotaan dan transaksi sistem hari ini.</p>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card bg-indigo">
        <h3>{{ $stats['total_customers'] }}</h3>
        <p>Total Customers</p>
        <div class="stat-icon">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle></svg>
        </div>
    </div>
    <div class="stat-card bg-cyan">
        <h3>{{ $stats['total_products'] }}</h3>
        <p>Total Produk</p>
        <div class="stat-icon">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path></svg>
        </div>
    </div>
    <div class="stat-card bg-amber">
        <h3>{{ $stats['total_rewards'] }}</h3>
        <p>Total Reward</p>
        <div class="stat-icon">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path></svg>
        </div>
    </div>
    <div class="stat-card bg-emerald">
        <h3>{{ $stats['total_transactions'] }}</h3>
        <p>Total Transaksi</p>
        <div class="stat-icon">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path></svg>
        </div>
    </div>
    <div class="stat-card bg-rose">
        <h3>{{ $stats['pending_redemptions'] }}</h3>
        <p>Request Pending</p>
        <div class="stat-icon">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
            <h2 style="font-size: 18px; font-family: 'Lexend', sans-serif;">Transaksi Terbaru</h2>
            <a href="{{ route('transactions.index') }}" style="color: var(--primary); font-size: 13px; font-weight: 600; text-decoration: none;">Lihat Semua →</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Pelanggan</th>
                    <th>Produk</th>
                    <th>Total</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentTransactions as $transaction)
                <tr>
                    <td style="font-weight: 500;">{{ $transaction->customer->name }}</td>
                    <td style="color: #64748b;">{{ $transaction->product->name }}</td>
                    <td style="font-weight: 600; color: var(--primary);">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</td>
                    <td style="font-size: 12px; color: #94a3b8;">{{ $transaction->created_at->format('d M, H:i') }}</td>
                </tr>
                @empty
                <tr><td colspan="4" style="text-align: center; padding: 40px; color: #94a3b8;">Belum ada transaksi</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
            <h2 style="font-size: 18px; font-family: 'Lexend', sans-serif;">Redemption Terbaru</h2>
            <a href="{{ route('redemptions.index') }}" style="color: var(--primary); font-size: 13px; font-weight: 600; text-decoration: none;">Lihat Semua →</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Pelanggan</th>
                    <th>Reward</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentRedemptions as $redemption)
                <tr>
                    <td style="font-weight: 500;">{{ $redemption->customer->name }}</td>
                    <td style="color: #64748b;">{{ $redemption->reward->name }}</td>
                    <td><span class="badge badge-{{ $redemption->status }}">{{ $redemption->status }}</span></td>
                    <td style="font-size: 12px; color: #94a3b8;">{{ $redemption->created_at->format('d M, H:i') }}</td>
                </tr>
                @empty
                <tr><td colspan="4" style="text-align: center; padding: 40px; color: #94a3b8;">Belum ada redemption</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
