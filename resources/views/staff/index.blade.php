@extends('layouts.app')

@section('title', 'Manajemen Staff')

@section('content')
<div class="main-header">
    <div>
        <h1>Manajemen Staff</h1>
        <p>Kelola staff/karyawan di konter Anda</p>
    </div>
    <a href="{{ route('staff.create') }}" class="btn btn-primary">+ Tambah Staff</a>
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

@if (session('error'))
    <div style="background: #fee2e2; padding: 16px; border-radius: 12px; margin-bottom: 20px; border-left: 4px solid #dc2626;">
        <div style="color: #991b1b; font-weight: 600;">{{ session('error') }}</div>
    </div>
@endif

<div class="card">
    @if($staffs->count() > 0)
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
                @foreach($staffs as $staff)
                <tr>
                    <td style="font-weight: 600;">{{ $staff->name }}</td>
                    <td>{{ $staff->username }}</td>
                    <td>{{ $staff->email }}</td>
                    <td>
                        <span style="background: var(--primary); color: white; padding: 4px 12px; border-radius: 6px; font-size: 13px; font-weight: 600; display: inline-block;">
                            {{ $staff->getRoleLabel() }}
                        </span>
                    </td>
                    <td>
                        @if($staff->isOnline())
                            <div class="status-badge status-online">
                                <span class="status-dot dot-online"></span>
                                Online
                            </div>
                        @else
                            <div class="status-badge status-offline">
                                <span class="status-dot dot-offline"></span>
                                {{ $staff->last_seen_at ? $staff->last_seen_at->diffForHumans() : 'Offline' }}
                            </div>
                        @endif
                    </td>
                    <td>
                        <span style="font-size: 13px; color: #64748b;">
                            {{ count($staff->permissions ?? []) }} permission(s)
                        </span>
                    </td>
                    <td>
                        <div style="display: flex; gap: 8px;">
                            <a href="{{ route('staff.edit', $staff->id) }}" class="btn btn-secondary" style="padding: 8px 12px; font-size: 13px;">Edit</a>
                            <form action="{{ route('staff.destroy', $staff->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin hapus staff ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" style="padding: 8px 12px; font-size: 13px;">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div style="text-align: center; padding: 60px 20px; color: #64748b;">
            <div style="font-size: 48px; margin-bottom: 16px;">📭</div>
            <p style="font-size: 16px; margin-bottom: 8px;">Belum ada staff</p>
            <p style="font-size: 14px;">Mulai dengan menambahkan staff baru</p>
        </div>
    @endif
</div>
@endsection
