@extends('layouts.app')

@section('title', 'Customers')

@section('content')
<div class="main-header">
    <div>
        <h1>Data Pelanggan</h1>
        <p>Kelola informasi dan poin loyalitas semua member Anda.</p>
    </div>
    <a href="{{ route('customers.create') }}" class="btn btn-primary">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
        Tambah Customer
    </a>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>Member Code</th>
                <th>Nama Pelanggan</th>
                <th>Kontak</th>
                <th style="text-align: center;">Total Poin</th>
                <th style="text-align: center;">Aktivitas</th>
                <th style="text-align: right;">Opsi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($customers as $customer)
            <tr>
                <td><code style="background: #f1f5f9; padding: 4px 8px; border-radius: 6px; color: var(--primary); font-weight: 700;">{{ $customer->unique_code }}</code></td>
                <td>
                    <div style="font-weight: 600;">{{ $customer->name }}</div>
                    <div style="font-size: 12px; color: #94a3b8;">{{ $customer->email ?? 'No email' }}</div>
                </td>
                <td style="color: #64748b;">{{ $customer->phone }}</td>
                <td style="text-align: center;">
                    <span style="background: #fef3c7; color: #92400e; padding: 4px 12px; border-radius: 99px; font-weight: 700; font-size: 13px;">
                        {{ number_format($customer->total_points, 0) }} pts
                    </span>
                </td>
                <td style="text-align: center;">
                    <div style="font-size: 12px; color: #64748b;">
                        {{ $customer->transactions_count }} Trx | {{ $customer->redemptions_count }} Rdm
                    </div>
                </td>
                <td style="text-align: right;">
                    <div style="display: flex; justify-content: flex-end; gap: 8px;">
                        <a href="{{ route('customers.show', $customer) }}" class="btn btn-secondary" style="padding: 8px;"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg></a>
                        <a href="{{ route('customers.edit', $customer) }}" class="btn btn-warning" style="padding: 8px;"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg></a>
                        <form action="{{ route('customers.destroy', $customer) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" style="padding: 8px;" onclick="return confirm('Hapus customer ini?')"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align: center; padding: 60px; color: #94a3b8;">Belum ada customer yang terdaftar.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
