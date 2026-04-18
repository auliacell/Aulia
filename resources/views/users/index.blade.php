@extends('layouts.app')

@section('title', 'Manajemen User')

@section('content')
<div class="main-header">
    <div>
        <h1>Manajemen User</h1>
        <p>Kelola pengguna dan akses sistem</p>
    </div>
    <a href="{{ route('users.create') }}" class="btn btn-primary">+ Tambah User</a>
</div>

@if ($errors->any())
    <div style="background: #fee2e2; padding: 16px; border-radius: 12px; margin-bottom: 20px; border-left: 4px solid #dc2626;">
        <div style="color: #991b1b; font-weight: 600; margin-bottom: 8px;">Terjadi Kesalahan</div>
        @foreach ($errors->all() as $error)
            <div style="color: #991b1b; font-size: 14px;">• {{ $error }}</div>
        @endforeach
    </div>
@endif

@if (session('success'))
    <div style="background: #dcfce7; padding: 16px; border-radius: 12px; margin-bottom: 20px; border-left: 4px solid #16a34a;">
        <div style="color: #15803d; font-weight: 600;">{{ session('success') }}</div>
    </div>
@endif

<div class="card">
    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Username</th>
                <th>Email</th>
                <th>Jabatan</th>
                <th>Status</th>
                <th>Hak Akses</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td style="font-weight: 600;">{{ $user->name }}</td>
                <td>{{ $user->username }}</td>
                <td>{{ $user->email }}</td>
                <td>
                    <span style="background: var(--primary); color: white; padding: 4px 12px; border-radius: 6px; font-size: 13px; font-weight: 600; display: inline-block;">
                        {{ $user->getRoleLabel() }}
                    </span>
                </td>
                <td>
                    @if($user->isOnline())
                        <div class="status-badge status-online">
                            <span class="status-dot dot-online"></span>
                            Online
                        </div>
                    @else
                        <div class="status-badge status-offline">
                            <span class="status-dot dot-offline"></span>
                            {{ $user->last_seen_at ? $user->last_seen_at->diffForHumans() : 'Offline' }}
                        </div>
                    @endif
                </td>
                <td>
                    @if($user->role === 'owner')
                        <span style="background: #fef3c7; color: #92400e; padding: 4px 12px; border-radius: 6px; font-size: 13px; font-weight: 600; display: inline-block;">
                            Penuh
                        </span>
                    @else
                        <span style="font-size: 13px; color: #64748b;">
                            {{ count($user->permissions ?? []) }} permission(s)
                        </span>
                    @endif
                </td>
                <td>
                    <div style="display: flex; gap: 8px;">
                        @if($user->role !== 'superadmin' && !(auth()->user()->role === 'admin' && $user->role === 'owner'))
                            <a href="{{ route('users.edit', $user->id) }}" class="btn btn-secondary" style="padding: 8px 12px; font-size: 13px;">Edit</a>
                        @endif
                        @if($user->role !== 'owner' && $user->id !== auth()->user()->id && !(auth()->user()->role === 'admin' && $user->role === 'owner'))
                            <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin hapus user ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" style="padding: 8px 12px; font-size: 13px;">Hapus</button>
                            </form>
                        @endif
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
