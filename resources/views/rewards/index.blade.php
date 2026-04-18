@extends('layouts.app')

@section('title', 'Rewards')

@section('content')
<div class="main-header">
    <div>
        <h1>Katalog Reward</h1>
        <p>Daftar hadiah yang dapat ditukarkan oleh member dengan poin mereka.</p>
    </div>
    <a href="{{ route('rewards.create') }}" class="btn btn-primary">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
        Tambah Reward
    </a>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th style="width: 100px;">Reward</th>
                <th>Nama Hadiah</th>
                <th style="text-align: center;">Poin Dibutuhkan</th>
                <th style="text-align: center;">Tersedia</th>
                <th style="text-align: right;">Opsi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rewards as $reward)
            <tr>
                <td>
                    @if($reward->image)
                        <img src="{{ asset('storage/' . $reward->image) }}" style="width: 60px; height: 60px; object-fit: cover; border-radius: 12px; border: 1px solid #e2e8f0;" alt="{{ $reward->name }}">
                    @else
                        <div style="width: 60px; height: 60px; background: #fef2f2; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #f87171;">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 12V8H6a2 2 0 0 1-2-2 2 2 0 0 1 2-2h14v4"></path><path d="M4 6v12a2 2 0 0 0 2 2h14v-4"></path><path d="M18 12a2 2 0 0 0-2-2H2v4h14a2 2 0 0 0 2-2z"></path></svg>
                        </div>
                    @endif
                </td>
                <td>
                    <div style="font-weight: 600;">{{ $reward->name }}</div>
                    <div style="font-size: 12px; color: #94a3b8;">ID: #RWD-{{ $reward->id }}</div>
                </td>
                <td style="text-align: center;">
                    <span style="background: #fffbeb; color: #d97706; padding: 4px 12px; border-radius: 99px; font-weight: 700; font-size: 13px;">
                        {{ number_format($reward->points_required, 0) }} pts
                    </span>
                </td>
                <td style="text-align: center;">
                    <span style="color: {{ $reward->stock < 5 ? '#ef4444' : '#64748b' }}; font-weight: {{ $reward->stock < 5 ? '700' : '400' }};">
                        {{ $reward->stock }} unit
                    </span>
                </td>
                <td style="text-align: right;">
                    <div style="display: flex; justify-content: flex-end; gap: 8px;">
                        <a href="{{ route('rewards.edit', $reward) }}" class="btn btn-warning" style="padding: 8px;"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg></a>
                        <form action="{{ route('rewards.destroy', $reward) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" style="padding: 8px;" onclick="return confirm('Hapus reward ini?')"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" style="text-align: center; padding: 60px; color: #94a3b8;">Belum ada reward yang tersedia.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
