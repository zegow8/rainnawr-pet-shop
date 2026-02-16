@extends('layouts.app')

@section('content')
<style>
    :root {
        --maroon-primary: #800000;
        --maroon-dark: #5a0000;
        --maroon-light: #a62626;
        --maroon-bg: #f9f1f1;
        --shadow-strong: rgba(0, 0, 0, 0.6);
        --shadow-subtle: rgba(128, 0, 0, 0.1);
        --text-dark: #333;
        --text-light: #fff;
        --border-radius: 12px;
        --transition: all 0.3s ease;
    }

    .maroon-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
    }

    /* Breadcrumb */
    .breadcrumb-container {
        margin-bottom: 30px;
    }

    .breadcrumb {
        background: linear-gradient(135deg, #f8f9fa 0%, #f0f0f0 100%);
        border-radius: var(--border-radius);
        padding: 15px 20px;
        box-shadow: 0 4px 12px var(--shadow-subtle);
        border: 1px solid #e0e0e0;
    }

    .breadcrumb-item a {
        color: var(--maroon-dark);
        font-weight: 600;
        text-decoration: none;
        transition: var(--transition);
    }

    .breadcrumb-item a:hover {
        color: var(--maroon-primary);
    }

    .breadcrumb-item.active {
        color: var(--maroon-light);
        font-weight: 700;
    }

    /* Page Header */
    .page-header {
        margin-bottom: 30px;
    }

    .page-title {
        color: var(--maroon-dark);
        font-size: 2rem;
        font-weight: 800;
        position: relative;
        padding-bottom: 10px;
    }

    .page-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 80px;
        height: 4px;
        background: linear-gradient(90deg, var(--maroon-primary), var(--maroon-light));
        border-radius: 2px;
    }

    /* Checkout Layout */
    .checkout-layout {
        display: grid;
        grid-template-columns: 1fr 1.2fr;
        gap: 30px;
    }

    @media (max-width: 992px) {
        .checkout-layout {
            grid-template-columns: 1fr;
        }
    }

    /* Order Summary */
    .order-summary-card {
        background: white;
        border-radius: var(--border-radius);
        box-shadow: 0 8px 25px var(--shadow-strong);
        border: none;
        overflow: hidden;
        height: fit-content;
    }

    .summary-header {
        background: linear-gradient(135deg, var(--maroon-primary) 0%, var(--maroon-dark) 100%);
        color: white;
        padding: 25px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .summary-header h3 {
        font-size: 1.4rem;
        font-weight: 600;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .summary-body {
        padding: 25px;
    }

    .order-items-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }

    .order-items-table thead {
        background: linear-gradient(135deg, #f8f9fa 0%, #f0f0f0 100%);
    }

    .order-items-table th {
        padding: 12px 15px;
        text-align: left;
        font-weight: 600;
        color: var(--maroon-dark);
        font-size: 0.9rem;
        border-bottom: 2px solid var(--maroon-light);
    }

    .order-items-table td {
        padding: 12px 15px;
        border-bottom: 1px solid #eee;
        vertical-align: top;
    }

    .order-items-table tr:last-child td {
        border-bottom: none;
    }

    .product-name-cell {
        width: 50%;
    }

    .product-name {
        color: var(--maroon-dark);
        font-weight: 500;
        font-size: 0.95rem;
        margin-bottom: 5px;
    }

    .product-price {
        color: #28a745;
        font-weight: 600;
    }

    /* Summary Total */
    .summary-total {
        background: linear-gradient(135deg, #fff5f5 0%, #ffebeb 100%);
        border-radius: var(--border-radius);
        padding: 20px;
        border: 2px solid var(--maroon-bg);
        margin-top: 20px;
    }

    .total-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }

    .total-label {
        color: #666;
        font-size: 1rem;
    }

    .total-value {
        color: var(--maroon-dark);
        font-weight: 600;
        font-size: 1.1rem;
    }

    .final-total-row {
        border-top: 2px dashed var(--maroon-light);
        padding-top: 15px;
        margin-top: 15px;
    }

    .final-label {
        color: var(--maroon-dark);
        font-size: 1.2rem;
        font-weight: 700;
    }

    .final-value {
        color: var(--maroon-primary);
        font-size: 1.6rem;
        font-weight: 800;
    }

    /* Checkout Form */
    .checkout-form-card {
        background: white;
        border-radius: var(--border-radius);
        box-shadow: 0 8px 25px var(--shadow-strong);
        border: none;
        overflow: hidden;
    }

    .form-header {
        background: linear-gradient(135deg, #28a745, #1e7e34);
        color: white;
        padding: 25px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .form-header h3 {
        font-size: 1.4rem;
        font-weight: 600;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .form-body {
        padding: 25px;
    }

    .form-group {
        margin-bottom: 25px;
    }

    .form-label {
        font-weight: 600;
        color: var(--maroon-dark);
        margin-bottom: 8px;
        display: block;
        font-size: 1.05rem;
    }

    .form-label::after {
        content: ' *';
        color: #dc3545;
    }

    .form-control {
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        padding: 12px 15px;
        font-size: 1rem;
        transition: var(--transition);
        background: white;
    }

    .form-control:focus {
        border-color: var(--maroon-primary);
        box-shadow: 0 0 0 3px rgba(128, 0, 0, 0.1);
        outline: none;
        background: #fffaf0;
    }

    .form-control.is-valid {
        border-color: #28a745;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 8 8'%3e%3cpath fill='%23198754' d='M2.3 6.73L.6 4.53c-.4-1.04.46-1.4 1.1-.8l1.1 1.4 3.4-3.8c.6-.63 1.6-.27 1.2.7l-4 4.6c-.43.5-.8.4-1.1.1z'/%3e%3c/svg%3e");
    }

    .form-control.is-invalid {
        border-color: #dc3545;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc3545'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath stroke-linejoin='round' d='M5.8 3.6h.4L6 6.5z'/%3e%3ccircle cx='6' cy='8.2' r='.6' fill='%23dc3545' stroke='none'/%3e%3c/svg%3e");
    }

    .amount-input-group {
        position: relative;
    }

    .amount-input {
        padding-left: 50px;
        font-weight: 600;
        font-size: 1.1rem;
    }

    .amount-prefix {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        font-weight: 600;
        color: var(--maroon-dark);
        z-index: 2;
    }

    .amount-validation {
        margin-top: 8px;
        font-size: 0.9rem;
    }

    .required-amount {
        color: #666;
        margin-bottom: 5px;
    }

    .required-amount strong {
        color: var(--maroon-primary);
    }

    .amount-error {
        color: #dc3545;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 5px;
        animation: fadeIn 0.3s ease-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    .amount-success {
        color: #28a745;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 5px;
        animation: fadeIn 0.3s ease-out;
    }

    /* Payment Method Select */
    .payment-method-select {
        position: relative;
    }

    .payment-icon {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--maroon-light);
        font-size: 1.2rem;
        pointer-events: none;
    }

    /* Info Alert */
    .info-alert {
        background: linear-gradient(135deg, #d1ecf1, #bee5eb);
        border: 2px solid #bee5eb;
        border-radius: var(--border-radius);
        padding: 20px;
        margin: 25px 0;
        color: #0c5460;
    }

    .info-alert h6 {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 12px;
        color: #0c5460;
        font-size: 1.1rem;
    }

    .info-alert ul {
        margin: 0;
        padding-left: 20px;
        color: #0c5460;
    }

    .info-alert li {
        margin-bottom: 5px;
        font-size: 0.95rem;
    }

    /* Form Actions */
    .form-actions {
        display: flex;
        flex-direction: column;
        gap: 15px;
        margin-top: 30px;
    }

    .btn-submit {
        background: linear-gradient(135deg, var(--maroon-primary) 0%, var(--maroon-dark) 100%);
        color: white;
        border: none;
        padding: 16px 20px;
        border-radius: 8px;
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        box-shadow: 0 4px 15px var(--shadow-strong);
    }

    .btn-submit:hover:not(:disabled) {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px var(--shadow-strong);
    }

    .btn-submit:disabled {
        background: linear-gradient(135deg, #6c757d, #495057);
        cursor: not-allowed;
        opacity: 0.7;
    }

    .btn-back {
        background: white;
        color: var(--maroon-dark);
        border: 2px solid var(--maroon-light);
        padding: 16px 20px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 1rem;
        cursor: pointer;
        transition: var(--transition);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        text-decoration: none;
        text-align: center;
    }

    .btn-back:hover {
        background: var(--maroon-bg);
        color: var(--maroon-dark);
        transform: translateY(-2px);
    }

    /* Empty Cart */
    .empty-cart {
        text-align: center;
        padding: 80px 20px;
        background: linear-gradient(135deg, #f8f9fa 0%, #f0f0f0 100%);
        border-radius: var(--border-radius);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }

    .empty-cart-icon {
        font-size: 5rem;
        color: #dee2e6;
        margin-bottom: 25px;
        animation: bounce 2s infinite;
    }

    @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }

    .empty-cart h3 {
        color: var(--maroon-dark);
        font-size: 1.8rem;
        margin-bottom: 15px;
    }

    .empty-cart p {
        color: #6c757d;
        margin-bottom: 30px;
        max-width: 400px;
        margin-left: auto;
        margin-right: auto;
        font-size: 1.1rem;
    }

    .btn-shop {
        background: linear-gradient(135deg, var(--maroon-primary) 0%, var(--maroon-dark) 100%);
        color: white;
        border: none;
        padding: 15px 30px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 1.1rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        transition: var(--transition);
        box-shadow: 0 4px 15px var(--shadow-strong);
    }

    .btn-shop:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px var(--shadow-strong);
        color: white;
    }

    /* Alert */
    .alert {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 1050;
        min-width: 300px;
        border-radius: var(--border-radius);
        border: none;
        box-shadow: 0 8px 25px var(--shadow-strong);
        animation: slideIn 0.3s ease-out;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateX(100%);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .alert-success {
        background: linear-gradient(135deg, #28a745, #1e7e34);
        color: white;
    }

    .alert-danger {
        background: linear-gradient(135deg, #dc3545, #c82333);
        color: white;
    }

    .btn-close {
        filter: invert(1) brightness(200%);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .maroon-container {
            padding: 15px;
        }
        
        .page-title {
            font-size: 1.7rem;
        }
        
        .checkout-layout {
            gap: 20px;
        }
        
        .summary-header,
        .form-header {
            padding: 20px;
        }
        
        .summary-body,
        .form-body {
            padding: 20px;
        }
        
        .order-items-table {
            font-size: 0.9rem;
        }
        
        .form-actions {
            flex-direction: column;
        }
        
        .btn-submit,
        .btn-back {
            width: 100%;
        }
        
        .empty-cart {
            padding: 50px 15px;
        }
        
        .empty-cart-icon {
            font-size: 4rem;
        }
        
        .empty-cart h3 {
            font-size: 1.5rem;
        }
    }

    @media (max-width: 576px) {
        .order-items-table {
            display: block;
            overflow-x: auto;
        }
        
        .product-name-cell {
            min-width: 150px;
        }
        
        .final-value {
            font-size: 1.4rem;
        }
    }
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="maroon-container">
    <!-- Breadcrumb -->
    <div class="breadcrumb-container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('user.cart.index') }}">Shopping Cart</a></li>
                <li class="breadcrumb-item active">Checkout</li>
            </ol>
        </nav>
    </div>

    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">Checkout</h1>
    </div>

    @if($cartItems->count() > 0)
        <div class="checkout-layout">
            <!-- Order Summary -->
            <div class="order-summary-card">
                <div class="summary-header">
                    <h3>
                        <i class="fas fa-receipt"></i>
                        Order Summary
                    </h3>
                </div>
                
                <div class="summary-body">
                    <table class="order-items-table">
                        <thead>
                            <tr>
                                <th class="product-name-cell">Product</th>
                                <th style="width: 60px;">Qty</th>
                                <th style="width: 100px;">Price</th>
                                <th style="width: 120px;">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cartItems as $item)
                            <tr>
                                <td class="product-name-cell">
                                    <div class="product-name">{{ $item->product->name }}</div>
                                </td>
                                <td style="text-align: center;">{{ $item->quantity }}</td>
                                <td>
                                    <div class="product-price">
                                        Rp {{ number_format($item->product->price, 0, ',', '.') }}
                                    </div>
                                </td>
                                <td>
                                    <div class="product-price">
                                        Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    
                    <div class="summary-total">
                        <div class="total-row">
                            <span class="total-label">Total Item</span>
                            <span class="total-value">{{ $cartItems->sum('quantity') }} item</span>
                        </div>
                        
                        <div class="total-row">
                            <span class="total-label">Total Price</span>
                            <span class="total-value" id="total-price">
                                Rp {{ number_format($total, 0, ',', '.') }}
                            </span>
                        </div>
                        
                        <div class="total-row final-total-row">
                            <span class="final-label">Total Payment</span>
                            <span class="final-value" id="final-total">
                                Rp {{ number_format($total, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Checkout Form -->
            <div class="checkout-form-card">
                <div class="form-header">
                    <h3>
                        <i class="fas fa-truck"></i>
                        Delivery & Payment Information
                    </h3>
                </div>
                
                <div class="form-body">
                    <form id="checkout-form" action="{{ route('user.orders.checkout.process') }}" method="POST">
                        @csrf
                        
                        <div class="form-group">
                            <label for="customer_name" class="form-label">Customer Name</label>
                            <input type="text" class="form-control" id="customer_name" name="customer_name" 
                                   value="{{ Auth::user()->name }}" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="text" class="form-control" id="phone" name="phone" 
                                   placeholder="0812-3456-7890" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="address" class="form-label">Delivery Address</label>
                            <textarea class="form-control" id="address" name="address" rows="3" 
                                      placeholder="Enter complete delivery address" required></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="payment_method" class="form-label">Payment Method</label>
                            <div class="payment-method-select">
                                <select class="form-control" id="payment_method" name="payment_method" required>
                                    <option value="">Select Payment Method</option>
                                    <option value="shopeepay">ShopeePay</option>
                                    <option value="qris">QRIS</option>
                                    <option value="bank">Bank Transfer</option>
                                    <option value="dana">DANA</option>
                                    <option value="gopay">GOPAY</option>
                                    <option value="ovo">OVO</option>
                                    <option value="transfer">Transfer Manual</option>
                                </select>
                                <i class="fas fa-wallet payment-icon"></i>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="payment_amount" class="form-label">
                                Payment Amount
                            </label>
                            <div class="amount-input-group">
                                <span class="amount-prefix">Rp</span>
                                <input type="number" class="form-control amount-input" id="payment_amount" 
                                       name="payment_amount" value="{{ $total }}" required>
                            </div>
                            <div class="amount-validation">
                                <div class="required-amount">
                                    Total that must be paid: 
                                    <strong id="required-amount">Rp {{ number_format($total, 0, ',', '.') }}</strong>
                                </div>
                                <div id="amount-message"></div>
                            </div>
                        </div>
                        
                        <div class="info-alert">
                            <h6>
                                <i class="fas fa-info-circle"></i>
                                Important Information
                            </h6>
                            <ul>
                                <li>Ensure payment amount is exactly the same as the total amount</li>
                                <li>Order will be processed after payment confirmation</li>
                                <li>Save payment proof for confirmation purposes</li>
                            </ul>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn-submit" id="submit-checkout">
                                <i class="fas fa-credit-card"></i> Process Payment
                            </button>
                            <a href="{{ route('user.cart.index') }}" class="btn-back">
                                <i class="fas fa-arrow-left"></i> Back to Cart
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @else
        <div class="empty-cart">
            <div class="empty-cart-icon">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <h3>Empty Shopping Cart</h3>
            <p>Add products to cart to proceed with checkout</p>
            <a href="{{ route('user.products.index') }}" class="btn-shop">
                <i class="fas fa-store"></i> Belanja Sekarang
            </a>
        </div>
    @endif
</div>

@if($cartItems->count() > 0)
<script>
document.addEventListener('DOMContentLoaded', function() {
    const totalAmount = {{ $total }};
    const requiredAmountEl = document.getElementById('required-amount');
    const paymentAmountInput = document.getElementById('payment_amount');
    const checkoutForm = document.getElementById('checkout-form');
    const submitBtn = document.getElementById('submit-checkout');
    const amountMessageEl = document.getElementById('amount-message');
    
    // Format currency
    function formatCurrency(amount) {
        return 'Rp ' + amount.toLocaleString('id-ID');
    }
    
    // Show message
    function showAmountMessage(type, text) {
        amountMessageEl.innerHTML = `
            <div class="${type}">
                <i class="fas fa-${type === 'amount-success' ? 'check-circle' : 'exclamation-triangle'}"></i>
                ${text}
            </div>
        `;
    }
    
    // Clear message
    function clearAmountMessage() {
        amountMessageEl.innerHTML = '';
    }
    
    // Real-time validation
    paymentAmountInput.addEventListener('input', function() {
        const entered = parseInt(this.value) || 0;
        const difference = entered - totalAmount;
        
        clearAmountMessage();
        
        if (entered === totalAmount) {
            this.classList.remove('is-invalid');
            this.classList.add('is-valid');
            showAmountMessage('amount-success', 'Nominal pembayaran sesuai');
        } else {
            this.classList.remove('is-valid');
            this.classList.add('is-invalid');
            
            if (difference > 0) {
                showAmountMessage('amount-error', `Kelebihan ${formatCurrency(Math.abs(difference))}`);
            } else if (difference < 0) {
                showAmountMessage('amount-error', `Kurang ${formatCurrency(Math.abs(difference))}`);
            } else {
                showAmountMessage('amount-error', 'Masukkan nominal yang valid');
            }
        }
    });
    
    // Form submission
    checkoutForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const enteredAmount = parseInt(paymentAmountInput.value) || 0;
        const difference = enteredAmount - totalAmount;
        
        // Validate amount
        if (difference !== 0) {
            let message = difference > 0 
                ? `Kelebihan ${formatCurrency(Math.abs(difference))}, masukkan nominal yang tepat!`
                : `Kurang ${formatCurrency(Math.abs(difference))}, masukkan nominal yang tepat!`;
            
            showAlert('danger', message);
            paymentAmountInput.focus();
            return;
        }
        
        // Validate all required fields
        let isValid = true;
        const requiredFields = checkoutForm.querySelectorAll('[required]');
        
        requiredFields.forEach(input => {
            if (!input.value.trim()) {
                input.classList.add('is-invalid');
                isValid = false;
            } else {
                input.classList.remove('is-invalid');
            }
        });
        
        if (!isValid) {
            showAlert('danger', 'Harap lengkapi semua data yang wajib diisi!');
            return;
        }
        
        // Confirm checkout
        if (!confirm('Apakah Anda yakin ingin melanjutkan checkout?')) {
            return;
        }
        
        // Show loading state
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
        submitBtn.disabled = true;
        
        // Submit form after short delay to show loading state
        setTimeout(() => {
            checkoutForm.submit();
        }, 500);
    });
    
    function showAlert(type, message) {
        // Remove existing alerts
        const existingAlerts = document.querySelectorAll('.checkout-alert');
        existingAlerts.forEach(alert => alert.remove());
        
        const alert = document.createElement('div');
        alert.className = `alert alert-${type} alert-dismissible fade show checkout-alert`;
        alert.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.body.appendChild(alert);
        
        // Position the alert
        alert.style.position = 'fixed';
        alert.style.top = '20px';
        alert.style.right = '20px';
        alert.style.zIndex = '1050';
        alert.style.minWidth = '300px';
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            if (alert.parentNode) {
                alert.remove();
            }
        }, 5000);
    }
    
    // Auto-format amount input
    paymentAmountInput.addEventListener('blur', function() {
        if (this.value) {
            this.value = parseInt(this.value);
        }
    });
});
</script>
@endif
@endsection