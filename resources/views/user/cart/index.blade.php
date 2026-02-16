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
        width: 70px;
        height: 4px;
        background: linear-gradient(90deg, var(--maroon-primary), var(--maroon-light));
        border-radius: 2px;
    }

    /* Alerts */
    .alert-success {
        background: linear-gradient(135deg, #28a745, #1e7e34);
        color: white;
        border: none;
        border-radius: var(--border-radius);
        padding: 15px 20px;
        margin-bottom: 25px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        animation: slideInRight 0.5s ease-out;
    }

    .alert-danger {
        background: linear-gradient(135deg, #dc3545, #c82333);
        color: white;
        border: none;
        border-radius: var(--border-radius);
        padding: 15px 20px;
        margin-bottom: 25px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        animation: slideInRight 0.5s ease-out;
    }

    @keyframes slideInRight {
        from { opacity: 0; transform: translateX(-20px); }
        to { opacity: 1; transform: translateX(0); }
    }

    .btn-close {
        filter: invert(1) brightness(200%);
    }

    /* Cart Layout */
    .cart-layout {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 30px;
    }

    @media (max-width: 992px) {
        .cart-layout {
            grid-template-columns: 1fr;
        }
    }

    /* Cart Items Table */
    .cart-card {
        background: white;
        border-radius: var(--border-radius);
        box-shadow: 0 8px 25px var(--shadow-strong);
        border: none;
        overflow: hidden;
    }

    .cart-table {
        width: 100%;
        border-collapse: collapse;
    }

    .cart-table thead {
        background: linear-gradient(135deg, var(--maroon-primary) 0%, var(--maroon-dark) 100%);
        color: white;
    }

    .cart-table th {
        padding: 20px;
        font-weight: 600;
        text-align: left;
        font-size: 0.95rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .cart-table tbody tr {
        border-bottom: 1px solid #eee;
        transition: var(--transition);
    }

    .cart-table tbody tr:hover {
        background-color: #fff5f5;
    }

    .cart-table td {
        padding: 20px;
        vertical-align: middle;
    }

    /* Product Image */
    .product-image-cell {
        width: 80px;
    }

    .product-thumbnail {
        width: 80px;
        height: 80px;
        border-radius: 8px;
        object-fit: cover;
        box-shadow: 0 3px 8px rgba(0,0,0,0.1);
        border: 2px solid #eee;
        transition: var(--transition);
    }

    .product-thumbnail:hover {
        transform: scale(1.05);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    .no-thumbnail {
        width: 80px;
        height: 80px;
        border-radius: 8px;
        background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
        border: 2px solid #eee;
    }

    /* Product Info */
    .product-info-cell {
        min-width: 250px;
    }

    .product-name {
        color: var(--maroon-dark);
        font-size: 1.1rem;
        font-weight: 700;
        margin-bottom: 8px;
        display: block;
        text-decoration: none;
        transition: var(--transition);
    }

    .product-name:hover {
        color: var(--maroon-primary);
    }

    .product-stock {
        color: #6c757d;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .stock-warning {
        color: #dc3545;
        font-weight: 600;
    }

    /* Price Cell */
    .price-cell {
        min-width: 120px;
    }

    .product-price {
        color: #28a745;
        font-weight: 700;
        font-size: 1.1rem;
    }

    /* Quantity Cell */
    .quantity-cell {
        min-width: 150px;
    }

    .quantity-controls {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .btn-quantity {
        width: 35px;
        height: 35px;
        border-radius: 8px;
        border: 2px solid var(--maroon-light);
        background: white;
        color: var(--maroon-dark);
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .btn-quantity:hover:not(:disabled) {
        background: var(--maroon-bg);
        transform: scale(1.1);
    }

    .btn-quantity:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .quantity-input {
        width: 60px;
        height: 35px;
        text-align: center;
        font-size: 1rem;
        font-weight: 600;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        background: white;
    }

    .quantity-input:focus {
        border-color: var(--maroon-primary);
        outline: none;
        box-shadow: 0 0 0 3px rgba(128, 0, 0, 0.1);
    }

    .max-quantity {
        font-size: 0.8rem;
        color: #6c757d;
        margin-top: 5px;
    }

    /* Subtotal Cell */
    .subtotal-cell {
        min-width: 120px;
    }

    .product-subtotal {
        color: var(--maroon-dark);
        font-size: 1.2rem;
        font-weight: 800;
    }

    /* Remove Cell */
    .remove-cell {
        width: 60px;
    }

    .btn-remove {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        background: linear-gradient(135deg, #dc3545, #c82333);
        color: white;
        border: none;
        cursor: pointer;
        transition: var(--transition);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .btn-remove:hover {
        transform: scale(1.1);
        box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
    }

    /* Summary Card */
    .summary-card {
        background: white;
        border-radius: var(--border-radius);
        box-shadow: 0 8px 25px var(--shadow-strong);
        border: none;
        overflow: hidden;
        position: sticky;
        top: 20px;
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

    .summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
        padding-bottom: 15px;
        border-bottom: 1px dashed #eee;
    }

    .summary-row:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }

    .summary-label {
        color: #666;
        font-size: 1rem;
    }

    .summary-value {
        color: var(--maroon-dark);
        font-weight: 600;
        font-size: 1.1rem;
    }

    .summary-total {
        background: linear-gradient(135deg, #fff5f5 0%, #ffebeb 100%);
        padding: 15px;
        border-radius: 8px;
        border: 2px solid var(--maroon-bg);
        margin: 20px 0;
    }

    .total-label {
        color: var(--maroon-dark);
        font-size: 1.1rem;
        font-weight: 700;
    }

    .total-value {
        color: var(--maroon-primary);
        font-size: 1.8rem;
        font-weight: 800;
    }

    .summary-buttons {
        display: flex;
        flex-direction: column;
        gap: 15px;
        margin-top: 25px;
    }

    .btn-continue {
        background: white;
        color: var(--maroon-dark);
        border: 2px solid var(--maroon-light);
        padding: 14px 20px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 1rem;
        text-decoration: none;
        transition: var(--transition);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        text-align: center;
    }

    .btn-continue:hover {
        background: var(--maroon-bg);
        color: var(--maroon-dark);
        transform: translateY(-2px);
    }

    .btn-checkout {
        background: linear-gradient(135deg, var(--maroon-primary) 0%, var(--maroon-dark) 100%);
        color: white;
        border: none;
        padding: 16px 20px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 1.1rem;
        cursor: pointer;
        transition: var(--transition);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        text-decoration: none;
        text-align: center;
        box-shadow: 0 4px 15px var(--shadow-strong);
    }

    .btn-checkout:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px var(--shadow-strong);
        color: white;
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

    .empty-cart h4 {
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

    /* Responsive */
    @media (max-width: 768px) {
        .maroon-container {
            padding: 15px;
        }
        
        .page-title {
            font-size: 1.7rem;
        }
        
        .cart-table {
            display: block;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        
        .cart-table th,
        .cart-table td {
            min-width: 150px;
        }
        
        .product-thumbnail,
        .no-thumbnail {
            width: 60px;
            height: 60px;
        }
        
        .summary-card {
            position: static;
        }
        
        .summary-buttons {
            flex-direction: column;
        }
        
        .btn-continue,
        .btn-checkout {
            width: 100%;
        }
    }

    @media (max-width: 576px) {
        .cart-layout {
            gap: 20px;
        }
        
        .empty-cart {
            padding: 50px 15px;
        }
        
        .empty-cart-icon {
            font-size: 4rem;
        }
        
        .empty-cart h4 {
            font-size: 1.5rem;
        }
    }
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="maroon-container">
    <!-- Breadcrumb -->
    <div class="breadcrumb-container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('user.products.index') }}">Product</a></li>
                <li class="breadcrumb-item active">Shopping Cart</li>
            </ol>
        </nav>
    </div>

    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">Shopping Cart</h1>
    </div>

    @if(session('success'))
        <div class="alert-success">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    
    @if(session('error'))
        <div class="alert-danger">
            <i class="fas fa-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    
    @if($cartItems->count() > 0)
        <div class="cart-layout">
            <!-- Cart Items -->
            <div class="cart-card">
                <div class="table-responsive">
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th class="product-image-cell"></th>
                                <th class="product-info-cell">Product</th>
                                <th class="price-cell">Price</th>
                                <th class="quantity-cell">Quantity</th>
                                <th class="subtotal-cell">Subtotal</th>
                                <th class="remove-cell"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cartItems as $item)
                            <tr>
                                <!-- Product Image -->
                                <td class="product-image-cell">
                                    @if($item->product->image)
                                        <img src="{{ asset('storage/' . $item->product->image) }}" 
                                             class="product-thumbnail" 
                                             alt="{{ $item->product->name }}">
                                    @else
                                        <div class="no-thumbnail">
                                            <i class="fas fa-image"></i>
                                        </div>
                                    @endif
                                </td>
                                
                                <!-- Product Info -->
                                <td class="product-info-cell">
                                    <a href="{{ route('user.products.show', $item->product) }}" 
                                       class="product-name">
                                        {{ $item->product->name }}
                                    </a>
                                    <div class="product-stock">
                                        <i class="fas fa-box"></i>
                                        Stock: {{ $item->product->stock }}
                                        @if($item->product->stock < 10)
                                            <span class="stock-warning">(Limited)</span>
                                        @endif
                                    </div>
                                </td>
                                
                                <!-- Price -->
                                <td class="price-cell">
                                    <div class="product-price">
                                        Rp {{ number_format($item->product->price, 0, ',', '.') }}
                                    </div>
                                </td>
                                
                                <!-- Quantity -->
                                <td class="quantity-cell">
                                    <div class="quantity-controls">
                                        <form action="/user/cart/{{ $item->id }}/update" method="POST" class="d-inline">
                                            @csrf
                                            <button type="button" class="btn-quantity" 
                                                    onclick="updateQuantity(this, -1)" {{ $item->quantity <= 1 ? 'disabled' : '' }}>
                                                <i class="fas fa-minus"></i>
                                            </button>
                                            <input type="number" class="quantity-input" 
                                                   name="quantity" value="{{ $item->quantity }}" 
                                                   min="1" max="{{ $item->product->stock }}" readonly>
                                            <button type="button" class="btn-quantity" 
                                                    onclick="updateQuantity(this, 1)" {{ $item->quantity >= $item->product->stock ? 'disabled' : '' }}>
                                                <i class="fas fa-plus"></i>
                                            </button>
                                        </form>
                                    </div>
                                    <div class="max-quantity">
                                        Maks: {{ $item->product->stock }}
                                    </div>
                                </td>
                                
                                <!-- Subtotal -->
                                <td class="subtotal-cell">
                                    <div class="product-subtotal">
                                        Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}
                                    </div>
                                </td>
                                
                                <!-- Remove -->
                                <td class="remove-cell">
                                    <form action="/user/cart/{{ $item->id }}/remove" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn-remove" 
                                                onclick="return confirm('Delete {{ $item->product->name }} from cart?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Summary -->
            <div class="summary-card">
                <div class="summary-header">
                    <h3>
                        <i class="fas fa-receipt"></i>
                        Shopping Summary
                    </h3>
                </div>
                
                <div class="summary-body">
                    <div class="summary-row">
                        <span class="summary-label">Total Item</span>
                        <span class="summary-value">{{ $cartItems->sum('quantity') }} item</span>
                    </div>
                    
                    <div class="summary-row">
                        <span class="summary-label">Total Price</span>
                        <span class="summary-value">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    
                    <div class="summary-total">
                        <div class="summary-row">
                            <span class="total-label">Total Payment</span>
                            <span class="total-value">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    
                    <div class="summary-buttons">
                        <a href="{{ route('user.products.index') }}" class="btn-continue">
                            <i class="fas fa-arrow-left"></i> Continue Shopping
                        </a>
                        <a href="{{ route('user.orders.checkout') }}" class="btn-checkout">
                            <i class="fas fa-cart-check"></i> Proceed to Checkout
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="empty-cart">
            <div class="empty-cart-icon">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <h4>Shopping Cart is Empty</h4>
            <p>Add products to your cart to start shopping</p>
            <a href="{{ route('user.products.index') }}" class="btn-shop">
                <i class="fas fa-store"></i> Start Shopping
            </a>
        </div>
    @endif
</div>

<script>
function updateQuantity(button, change) {
    const form = button.closest('form');
    const input = form.querySelector('input[name="quantity"]');
    const max = parseInt(input.getAttribute('max'));
    const min = parseInt(input.getAttribute('min'));
    let current = parseInt(input.value);
    
    current += change;
    
    if (current < min) current = min;
    if (current > max) current = max;
    
    input.value = current;
    
    // Submit form after update
    setTimeout(() => {
        form.submit();
    }, 100);
}

document.addEventListener('DOMContentLoaded', function() {
    // Update button states on page load
    document.querySelectorAll('.quantity-controls').forEach(control => {
        const input = control.querySelector('input[name="quantity"]');
        const minusBtn = control.querySelector('.btn-quantity:first-child');
        const plusBtn = control.querySelector('.btn-quantity:last-child');
        const max = parseInt(input.getAttribute('max'));
        const min = parseInt(input.getAttribute('min'));
        const current = parseInt(input.value);
        
        if (current <= min) {
            minusBtn.disabled = true;
        }
        
        if (current >= max) {
            plusBtn.disabled = true;
        }
    });

    // Confirm before removing item
    document.querySelectorAll('.btn-remove').forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('Hapus produk ini dari keranjang?')) {
                e.preventDefault();
            }
        });
    });
});
</script>
@endsection