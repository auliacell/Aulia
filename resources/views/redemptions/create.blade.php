@extends('layouts.app')

@section('title', 'Redemption Baru')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.css" rel="stylesheet">
<style>
    .ts-control { 
        border-radius: 12px !important; 
        padding: 12px 16px !important; 
        border: 1px solid rgba(167, 139, 250, 0.18) !important;
        background: rgba(255, 255, 255, 0.04) !important;
        color: var(--light) !important;
        font-family: 'Inter', sans-serif !important;
        font-size: 14px !important;
        box-shadow: none !important;
    }
    .ts-dropdown {
        border-radius: 12px !important;
        margin-top: 5px !important;
        background: #150c36 !important;
        box-shadow: 0 10px 40px rgba(0,0,0,0.4) !important;
        border: 1px solid rgba(167, 139, 250, 0.2) !important;
        color: var(--light) !important;
    }
    .ts-dropdown .option {
        padding: 10px 16px !important;
    }
    
    .summary-card {
        background: rgba(255, 255, 255, 0.03);
        padding: 24px;
        border-radius: 16px;
        margin-bottom: 30px;
        border: 1px solid rgba(167, 139, 250, 0.12);
    }
    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 12px;
        font-size: 14px;
        color: var(--light-soft);
    }
    .summary-total {
        display: flex;
        justify-content: space-between;
        margin-top: 15px;
        padding-top: 15px;
        border-top: 1px dashed rgba(167, 139, 250, 0.2);
        font-weight: 800;
        font-size: 18px;
        color: var(--light);
    }
</style>
@endpush

@section('content')
<div class="main-header" style="flex-direction: column; align-items: flex-start;">
    <h1>Input Redemption</h1>
    <p>Tukarkan poin pelanggan dengan hadiah secara manual.</p>
</div>

<div class="card card-form">
        <form action="{{ route('redemptions.store') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label>Pilih Pelanggan <span style="color: #ef4444;">*</span></label>
                <select name="customer_id" id="customer_id" placeholder="Cari Pelanggan..." autocomplete="off" required>
                    <option value="">Cari pelanggan...</option>
                    @foreach($customers as $customer)
                        <option value="{{ $customer->id }}" 
                                data-points="{{ $customer->total_points }}"
                                {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                            {{ $customer->unique_code }} - {{ $customer->name }} ({{ number_format($customer->total_points) }} pts)
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Pilih Hadiah / Reward <span style="color: #ef4444;">*</span></label>
                <select name="reward_id" id="reward_id" placeholder="Pilih hadiah..." autocomplete="off" required>
                    <option value="">Cari reward...</option>
                    @foreach($rewards as $reward)
                        <option value="{{ $reward->id }}" 
                                data-points="{{ $reward->points_required }}"
                                {{ old('reward_id') == $reward->id ? 'selected' : '' }}>
                            {{ $reward->name }} - {{ number_format($reward->points_required) }} pts (Stok: {{ $reward->stock }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div id="summary-section" class="summary-card" style="display: none;">
                <div class="summary-row">
                    <span>Poin Pelanggan Saat Ini</span>
                    <span id="display_customer_points" style="font-weight: 600; color: var(--light);">-</span>
                </div>
                <div class="summary-row">
                    <span>Poin Yang Dibutuhkan</span>
                    <span id="display_points_required" style="font-weight: 600; color: #ef4444;">-</span>
                </div>
                <div class="summary-total">
                    <span>Sisa Poin Akhir</span>
                    <span id="display_remaining">-</span>
                </div>
            </div>

            <div style="margin-top: 30px; display: flex; gap: 12px; border-top: 1px solid rgba(167, 139, 250, 0.12); padding-top: 30px;">
                <button type="button" id="submit-btn" class="btn btn-primary" style="padding: 12px 24px;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
                    Proses Penukaran Poin
                </button>
                <a href="{{ route('redemptions.index') }}" class="btn btn-secondary" style="padding: 12px 24px;">Batalkan</a>
            </div>
        </form>
    </div>
</div>

<!-- Confirmation Modal -->
<div id="confirmationModal" class="modal-overlay" style="display: none;">
    <div class="modal-content" style="max-width: 400px; text-align: center;">
        <div style="margin-bottom: 24px;">
            <div style="width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; background: rgba(34, 197, 94, 0.1); border: 2px solid rgba(34, 197, 94, 0.4);">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
            </div>
            <h2 style="font-family: 'Lexend', sans-serif; font-size: 20px; margin-bottom: 8px;">Konfirmasi Penukaran</h2>
            <p style="color: var(--light-soft); font-size: 14px; line-height: 1.5;">
                Apakah Anda yakin ingin memproses penukaran poin ini? Tindakan ini tidak dapat dibatalkan.
            </p>
        </div>
        <div style="display: flex; gap: 12px; justify-content: center;">
            <button id="confirmBtn" class="btn btn-primary" style="flex: 1; background: linear-gradient(135deg, #8b5cf6, #7c3aed); color: white;">Ya, Proses</button>
            <button id="cancelBtn" class="btn btn-secondary" style="flex: 1; background: rgba(255, 255, 255, 0.07); color: var(--light); border: 1px solid rgba(167, 139, 250, 0.2);">Batal</button>
        </div>
    </div>
</div>

<style>
    .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.6);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1000;
        backdrop-filter: blur(4px);
    }

    .modal-content {
        background: var(--surface);
        border-radius: 20px;
        padding: 32px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        border: 1px solid rgba(167, 139, 250, 0.2);
        animation: modalFadeIn 0.3s ease-out;
        color: var(--light);
    }

    @keyframes modalFadeIn {
        from {
            opacity: 0;
            transform: scale(0.9) translateY(-20px);
        }
        to {
            opacity: 1;
            transform: scale(1) translateY(0);
        }
    }
</style>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
<script>
    const tsCustomer = new TomSelect("#customer_id", { create: false });
    const tsReward = new TomSelect("#reward_id", { create: false });

    const customerSelect = document.getElementById('customer_id');
    const rewardSelect = document.getElementById('reward_id');
    const summarySection = document.getElementById('summary-section');
    
    const displayCustomerPoints = document.getElementById('display_customer_points');
    const displayPointsRequired = document.getElementById('display_points_required');
    const displayRemaining = document.getElementById('display_remaining');

    function updateSummary() {
        const customerOption = customerSelect.options[customerSelect.selectedIndex];
        const rewardOption = rewardSelect.options[rewardSelect.selectedIndex];
        
        const customerId = customerSelect.value;
        const rewardId = rewardSelect.value;

        if (customerId && rewardId && customerOption && rewardOption) {
            const customerPoints = parseInt(customerOption.dataset.points || 0);
            const rewardPoints = parseInt(rewardOption.dataset.points || 0);
            const remaining = customerPoints - rewardPoints;

            summarySection.style.display = 'block';
            displayCustomerPoints.innerText = customerPoints.toLocaleString() + ' pts';
            displayPointsRequired.innerText = rewardPoints.toLocaleString() + ' pts';
            displayRemaining.innerText = remaining.toLocaleString() + ' pts';
            
            if (remaining < 0) {
                displayRemaining.style.color = '#ef4444';
            } else {
                displayRemaining.style.color = '#10b981';
            }
        } else {
            summarySection.style.display = 'none';
        }
    }

    tsCustomer.on('change', updateSummary);
    tsReward.on('change', updateSummary);
    updateSummary();

    // Modal confirmation logic
    const submitBtn = document.getElementById('submit-btn');
    const confirmationModal = document.getElementById('confirmationModal');
    const confirmBtn = document.getElementById('confirmBtn');
    const cancelBtn = document.getElementById('cancelBtn');
    const form = document.querySelector('form');

    submitBtn.addEventListener('click', function() {
        const customerId = customerSelect.value;
        const rewardId = rewardSelect.value;
        
        if (!customerId || !rewardId) {
            alert('Silakan pilih pelanggan dan hadiah terlebih dahulu.');
            return;
        }
        
        confirmationModal.style.display = 'flex';
    });

    confirmBtn.addEventListener('click', function() {
        confirmationModal.style.display = 'none';
        form.submit();
    });

    cancelBtn.addEventListener('click', function() {
        confirmationModal.style.display = 'none';
    });

    // Close modal when clicking outside
    confirmationModal.addEventListener('click', function(e) {
        if (e.target === confirmationModal) {
            confirmationModal.style.display = 'none';
        }
    });
</script>
@endpush
@endsection
