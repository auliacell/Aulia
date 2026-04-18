@extends('layouts.app')

@section('title', 'Redemptions')

@push('styles')
    <style>
        .badge {
            padding: 6px 14px;
            border-radius: 99px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .badge-pending {
            background: #fff7ed;
            color: #9a3412;
            border: 1px solid #ffedd5;
        }

        .badge-completed {
            background: #f0fdf4;
            color: #166534;
            border: 1px solid #dcfce7;
        }

        .badge-cancelled {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fee2e2;
        }

        .btn-action {
            padding: 6px 12px;
            font-size: 12px;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-approve {
            background: #22c55e;
            color: white;
        }

        .btn-approve:hover {
            background: #16a34a;
            transform: translateY(-1px);
        }

        .btn-cancel {
            background: #ef4444;
            color: white;
        }

        .btn-cancel:hover {
            background: #dc2626;
            transform: translateY(-1px);
        }

        .btn-complete {
            background: var(--primary);
            color: white;
        }

        .btn-complete:hover {
            background: var(--primary-hover);
            transform: translateY(-1px);
        }

        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.55);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            backdrop-filter: blur(6px);
        }

        .modal-card {
            width: min(420px, calc(100% - 40px));
            background: rgba(15, 10, 36, 0.98);
            border-radius: 24px;
            padding: 28px;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.45);
            border: 1px solid rgba(167, 139, 250, 0.22);
            color: var(--light);
            animation: modalPop 0.25s ease-out;
        }

        .modal-card h2 {
            margin-bottom: 12px;
            font-family: 'Lexend', sans-serif;
            font-size: 22px;
        }

        .modal-card p {
            color: rgba(226, 232, 255, 0.78);
            margin-bottom: 24px;
            line-height: 1.6;
        }

        .modal-actions {
            display: flex;
            gap: 12px;
            justify-content: center;
        }

        @keyframes modalPop {
            from {
                opacity: 0;
                transform: translateY(20px) scale(0.98);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
    </style>
@endpush

@section('content')
    <div class="main-header">
        <div>
            <h1>Manajemen Redemption</h1>
            <p>Kelola permintaan penukaran poin member menjadi hadiah.</p>
        </div>
    </div>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>Member</th>
                    <th>Hadiah / Reward</th>
                    <th style="text-align: center;">Poin Digunakan</th>
                    <th style="text-align: center;">Status</th>
                    <th>Tanggal</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($redemptions as $redemption)
                    <tr>
                        <td>
                            <div style="font-weight: 600;">{{ $redemption->customer->name }}</div>
                            <div style="font-size: 12px; color: #94a3b8;">{{ $redemption->customer->unique_code }}</div>
                        </td>
                        <td>
                            <div style="font-weight: 500;">{{ $redemption->reward->name }}</div>
                        </td>
                        <td style="text-align: center;">
                            <span style="color: #ef4444; font-weight: 700;">-{{ number_format($redemption->points_used, 0) }}
                                pts</span>
                        </td>
                        <td style="text-align: center;">
                            <span class="badge badge-{{ $redemption->status }}">{{ $redemption->status }}</span>
                        </td>
                        <td style="color: #64748b; font-size: 13px;">
                            <div>{{ $redemption->created_at->format('d M Y') }}</div>
                            <div style="font-size: 11px; opacity: 0.7;">{{ $redemption->created_at->format('H:i') }} WIB</div>
                        </td>
                        <td style="text-align: right;">
                            <div style="display: flex; justify-content: flex-end; gap: 8px;">
                                @if($redemption->status === 'pending')
                                    <form action="{{ route('redemptions.updateStatus', $redemption) }}" method="POST" class="confirm-form">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="completed">
                                        <button type="button" class="btn-action btn-approve confirm-trigger" data-title="Selesaikan Penukaran" data-description="Setujui pengajuan ini dan selesaikan penukaran hadiah." data-confirm-text="Ya, Selesaikan">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="3">
                                                <polyline points="20 6 9 17 4 12"></polyline>
                                            </svg>
                                            Approve
                                        </button>
                                    </form>
                                    <form action="{{ route('redemptions.updateStatus', $redemption) }}" method="POST" class="confirm-form">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="cancelled">
                                        <button type="button" class="btn-action btn-cancel confirm-trigger" data-title="Batalkan Pengajuan" data-description="Batalkan permintaan penukaran ini. Status akan berubah menjadi dibatalkan." data-confirm-text="Ya, Batalkan">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="3">
                                                <line x1="18" y1="6" x2="6" y2="18"></line>
                                                <line x1="6" y1="6" x2="18" y2="18"></line>
                                            </svg>
                                            Cancel
                                        </button>
                                    </form>
                                @else
                                    <span style="color: #cbd5e1; font-size: 12px;">Tidak ada aksi</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 60px; color: #94a3b8;">Belum ada riwayat penukaran
                            poin.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div id="redemptionConfirmationModal" class="modal-overlay">
        <div class="modal-card">
            <div style="display: flex; justify-content: center; margin-bottom: 18px;">
                <div style="width: 72px; height: 72px; border-radius: 50%; background: rgba(99, 102, 241, 0.12); display: flex; align-items: center; justify-content: center; border: 1px solid rgba(99, 102, 241, 0.22);">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#8b5cf6" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                </div>
            </div>
            <h2 id="modalTitle">Konfirmasi Aksi</h2>
            <p id="modalDescription">Apakah Anda yakin ingin melanjutkan aksi ini?</p>
            <div class="modal-actions">
                <button type="button" id="modalConfirmBtn" class="btn btn-primary" style="flex: 1; justify-content: center; text-align: center;">Ya, Selesaikan</button>
                <button type="button" id="modalCancelBtn" class="btn btn-secondary" style="flex: 1; background: rgba(255, 255, 255, 0.08); justify-content: center; text-align: center;">Batal</button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const confirmationModal = document.getElementById('redemptionConfirmationModal');
            const modalTitle = document.getElementById('modalTitle');
            const modalDescription = document.getElementById('modalDescription');
            const modalConfirmBtn = document.getElementById('modalConfirmBtn');
            const modalCancelBtn = document.getElementById('modalCancelBtn');
            let pendingForm = null;

            document.querySelectorAll('.confirm-trigger').forEach(button => {
                button.addEventListener('click', function (event) {
                    event.preventDefault();
                    pendingForm = this.closest('form');
                    modalTitle.innerText = this.dataset.title || 'Konfirmasi Aksi';
                    modalDescription.innerText = this.dataset.description || 'Apakah Anda yakin ingin melanjutkan aksi ini?';
                    modalConfirmBtn.innerText = this.dataset.confirmText || 'Ya, Lanjutkan';
                    confirmationModal.style.display = 'flex';
                });
            });

            modalConfirmBtn.addEventListener('click', function () {
                if (pendingForm) {
                    pendingForm.submit();
                }
            });

            function closeModal() {
                confirmationModal.style.display = 'none';
                pendingForm = null;
            }

            modalCancelBtn.addEventListener('click', closeModal);
            confirmationModal.addEventListener('click', function (event) {
                if (event.target === confirmationModal) {
                    closeModal();
                }
            });
        });
    </script>
@endpush