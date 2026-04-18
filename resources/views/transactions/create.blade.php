@extends('layouts.app')

@section('title', 'Transaksi Baru')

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
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.4) !important;
            border: 1px solid rgba(167, 139, 250, 0.2) !important;
            color: var(--light) !important;
        }
        .ts-dropdown .option {
            padding: 10px 16px !important;
        }

        .ts-dropdown .active {
            background-color: var(--primary) !important;
            color: white !important;
        }

        .transaction-summary {
            background: rgba(255, 255, 255, 0.03);
            padding: 24px;
            border-radius: 16px;
            margin-bottom: 30px;
            border: 1px solid rgba(167, 139, 250, 0.12);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
    </style>
@endpush

@section('content')
<div class="main-header" style="flex-direction: column; align-items: flex-start;">
        <h1>Input Transaksi Baru</h1>
        <p>Catat pembelian produk untuk member Anda.</p>
    </div>

    <div class="card card-form">
            <form action="{{ route('transactions.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Pilih Pelanggan <span style="color: #ef4444;">*</span></label>
                    <select name="customer_id" id="customer_id" placeholder="Cari berdasarkan Nama, Kode, atau Telepon..."
                        autocomplete="off" required>
                        <option value="">Cari pelanggan...</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                {{ $customer->unique_code }} - {{ $customer->name }} ({{ $customer->phone }})
                            </option>
                        @endforeach
                    </select>
                    @error('customer_id') <span style="font-size: 12px; color: #ef4444;">{{ $message }}</span> @enderror
                </div>

                <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label>Pilih Produk <span style="color: #ef4444;">*</span></label>
                        <select name="product_id" id="product_id" placeholder="Pilih produk..." autocomplete="off" required>
                            <option value="">Cari produk...</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" data-price="{{ $product->price }}"
                                    data-points="{{ $product->points_reward }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                    {{ $product->name }} - Rp {{ number_format($product->price, 0, ',', '.') }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Jumlah (Qty) <span style="color: #ef4444;">*</span></label>
                        <input type="number" name="quantity" id="quantity" value="{{ old('quantity', 1) }}" min="1"
                            required>
                    </div>
                </div>

                <div id="summary-section" class="transaction-summary" style="display: none;">
                    <div>
                        <div style="font-size: 13px; color: var(--light-soft); font-weight: 500;">Estimasi Total Pembayaran</div>
                        <div id="display_total" style="font-size: 24px; font-weight: 800; color: var(--primary);">Rp 0</div>
                    </div>
                    <div
                        style="text-align: right; background: rgba(16, 185, 129, 0.1); padding: 10px 15px; border-radius: 12px; border: 1px solid rgba(16, 185, 129, 0.2);">
                        <div
                            style="font-size: 11px; color: #34d399; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">
                            Poin Didapat</div>
                        <div id="display_points" style="font-size: 18px; font-weight: 800; color: #10b981;">+0 pts</div>
                    </div>
                </div>

                <div style="margin-top: 30px; display: flex; gap: 12px; border-top: 1px solid rgba(167, 139, 250, 0.12); padding-top: 30px;">
                    <button type="submit" class="btn btn-primary" style="padding: 12px 24px;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                            <line x1="16" y1="13" x2="8" y2="13"></line>
                            <line x1="16" y1="17" x2="8" y2="17"></line>
                            <polyline points="10 9 9 9 8 9"></polyline>
                        </svg>
                        Proses Transaksi Sekarang
                    </button>
                    <a href="{{ route('transactions.index') }}" class="btn btn-secondary"
                        style="padding: 12px 24px;">Batalkan</a>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
        <script>
            new TomSelect("#customer_id", { create: false });
            const tsProduct = new TomSelect("#product_id", { create: false });

            const productSelect = document.getElementById('product_id');
            const quantityInput = document.getElementById('quantity');
            const summarySection = document.getElementById('summary-section');
            const displayTotal = document.getElementById('display_total');
            const displayPoints = document.getElementById('display_points');

            function updateSummary() {
                const productId = productSelect.value;
                const selectedOption = productSelect.options[productSelect.selectedIndex];

                if (!productId || !selectedOption) {
                    summarySection.style.display = 'none';
                    return;
                }

                const price = parseFloat(selectedOption.dataset.price || 0);
                const pointsPerUnit = parseInt(selectedOption.dataset.points || 0);
                const qty = parseInt(quantityInput.value || 0);

                if (price > 0 && qty > 0) {
                    summarySection.style.display = 'flex';
                    const total = price * qty;
                    const totalPoints = pointsPerUnit * qty;
                    displayTotal.innerText = 'Rp ' + total.toLocaleString('id-ID');
                    displayPoints.innerText = '+' + totalPoints.toLocaleString('id-ID') + ' pts';
                } else {
                    summarySection.style.display = 'none';
                }
            }

            tsProduct.on('change', updateSummary);
            quantityInput.addEventListener('input', updateSummary);
            updateSummary();
        </script>
    @endpush
@endsection