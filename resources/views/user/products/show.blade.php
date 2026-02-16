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

    /* Product Layout */
    .product-layout {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 30px;
        margin-bottom: 40px;
    }

    @media (max-width: 992px) {
        .product-layout {
            grid-template-columns: 1fr;
        }
    }

    /* Product Image */
    .product-image-card {
        background: white;
        border-radius: var(--border-radius);
        box-shadow: 0 8px 25px var(--shadow-strong);
        overflow: hidden;
        border: none;
    }

    .product-image-container {
        padding: 25px;
        text-align: center;
    }

    .product-image {
        max-width: 100%;
        height: 400px;
        object-fit: contain;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        transition: var(--transition);
    }

    .product-image:hover {
        transform: scale(1.02);
    }

    .no-image {
        height: 400px;
        background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 4rem;
    }

    /* Product Info */
    .product-info-card {
        background: white;
        border-radius: var(--border-radius);
        box-shadow: 0 8px 25px var(--shadow-strong);
        border: none;
        padding: 30px;
    }

    .product-title {
        color: var(--maroon-dark);
        font-size: 2rem;
        font-weight: 800;
        margin-bottom: 15px;
        line-height: 1.3;
    }

    .product-badges {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 20px;
    }

    .badge {
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 0.9rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    }

    .badge-category {
        background: linear-gradient(135deg, #007bff, #0056b3);
        color: white;
    }

    .badge-stock {
        background: linear-gradient(135deg, #ffc107, #e0a800);
        color: #212529;
    }

    .badge-best {
        background: linear-gradient(135deg, #28a745, #1e7e34);
        color: white;
    }

    /* Rating */
    .product-rating {
        background: linear-gradient(135deg, #fffaf0 0%, #ffeaa7 20%);
        border-radius: var(--border-radius);
        padding: 20px;
        margin-bottom: 25px;
        border-left: 4px solid #ffc107;
    }

    .rating-stars {
        display: flex;
        align-items: center;
        gap: 5px;
        margin-bottom: 8px;
    }

    .rating-star {
        color: #ffc107;
        font-size: 1.2rem;
    }

    .rating-value {
        font-size: 1.8rem;
        font-weight: 800;
        color: var(--maroon-dark);
        margin-left: 10px;
    }

    .rating-count {
        color: #6c757d;
        font-size: 0.95rem;
    }

    /* Price Section */
    .price-section {
        background: linear-gradient(135deg, #f8f9fa 0%, #f0f0f0 100%);
        border-radius: var(--border-radius);
        padding: 20px;
        margin-bottom: 25px;
        border: 2px solid #e9ecef;
    }

    .product-price {
        color: #28a745;
        font-size: 2.5rem;
        font-weight: 800;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .product-price::before {
        content: 'Rp';
        font-size: 1.5rem;
        font-weight: 600;
    }

    .product-stock-info {
        display: flex;
        align-items: center;
        gap: 20px;
        color: #6c757d;
        font-size: 1rem;
    }

    .product-stock-info i {
        color: var(--maroon-light);
        font-size: 1.2rem;
    }

    /* Description */
    .description-section {
        margin-bottom: 30px;
    }

    .section-title {
        color: var(--maroon-dark);
        font-size: 1.3rem;
        font-weight: 700;
        margin-bottom: 15px;
        padding-bottom: 8px;
        border-bottom: 2px solid var(--maroon-bg);
    }

    .product-description {
        color: #555;
        line-height: 1.8;
        font-size: 1.05rem;
        white-space: pre-line;
    }

    /* Quantity Controls */
    .quantity-section {
        margin-bottom: 30px;
    }

    .quantity-controls {
        display: flex;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
    }

    .quantity-label {
        font-weight: 600;
        color: var(--maroon-dark);
        min-width: 80px;
    }

    .quantity-input-group {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .btn-quantity {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        border: 2px solid var(--maroon-light);
        background: white;
        color: var(--maroon-dark);
        font-size: 1.2rem;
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
        width: 70px;
        height: 40px;
        text-align: center;
        font-size: 1.1rem;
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
        color: #6c757d;
        font-size: 0.9rem;
    }

    /* Action Buttons */
    .action-buttons {
        display: flex;
        gap: 15px;
        margin-top: 30px;
    }

    .btn-cart {
        flex: 2;
        background: linear-gradient(135deg, var(--maroon-primary) 0%, var(--maroon-dark) 100%);
        color: white;
        border: none;
        padding: 16px 20px;
        border-radius: var(--border-radius);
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

    .btn-cart:hover:not(:disabled) {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px var(--shadow-strong);
    }

    .btn-cart:disabled {
        background: linear-gradient(135deg, #6c757d, #495057);
        cursor: not-allowed;
        opacity: 0.7;
    }

    .btn-back {
        flex: 1;
        background: white;
        color: var(--maroon-dark);
        border: 2px solid var(--maroon-light);
        padding: 16px 20px;
        border-radius: var(--border-radius);
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        text-decoration: none;
    }

    .btn-back:hover {
        background: var(--maroon-bg);
        transform: translateY(-3px);
        color: var(--maroon-dark);
    }

    /* Related Products */
    .related-products {
        margin-top: 50px;
        padding-top: 30px;
        border-top: 2px solid var(--maroon-bg);
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .section-header h3 {
        color: var(--maroon-dark);
        font-size: 1.5rem;
        font-weight: 700;
        margin: 0;
    }

    .related-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 25px;
    }

    .related-card {
        background: white;
        border-radius: var(--border-radius);
        box-shadow: 0 5px 15px var(--shadow-subtle);
        overflow: hidden;
        transition: var(--transition);
        border: none;
    }

    .related-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px var(--shadow-strong);
    }

    .related-image-container {
        height: 180px;
        overflow: hidden;
    }

    .related-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: var(--transition);
    }

    .related-card:hover .related-image {
        transform: scale(1.05);
    }

    .related-no-image {
        height: 180px;
        background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 2rem;
    }

    .related-body {
        padding: 20px;
    }

    .related-name {
        color: var(--maroon-dark);
        font-size: 1rem;
        font-weight: 700;
        margin-bottom: 10px;
        line-height: 1.4;
        height: 2.8em;
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }

    .related-price {
        color: #28a745;
        font-size: 1.2rem;
        font-weight: 800;
        margin-bottom: 10px;
    }

    .related-rating {
        display: flex;
        align-items: center;
        gap: 5px;
        color: #ffc107;
        font-weight: 600;
        font-size: 0.9rem;
    }

    .related-footer {
        padding: 15px 20px;
        background: #f8f9fa;
        border-top: 1px solid #eee;
    }

    .btn-related {
        background: linear-gradient(135deg, var(--maroon-primary) 0%, var(--maroon-dark) 100%);
        color: white;
        border: none;
        padding: 10px 15px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.9rem;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: var(--transition);
        text-decoration: none;
    }

    .btn-related:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px var(--shadow-subtle);
        color: white;
    }

    /* Empty Related Products */
    .empty-related {
        text-align: center;
        padding: 40px 20px;
        background: linear-gradient(135deg, #f8f9fa 0%, #f0f0f0 100%);
        border-radius: var(--border-radius);
        color: #6c757d;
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
        
        .product-layout {
            gap: 20px;
        }
        
        .product-title {
            font-size: 1.7rem;
        }
        
        .product-price {
            font-size: 2rem;
        }
        
        .action-buttons {
            flex-direction: column;
        }
        
        .btn-cart, .btn-back {
            width: 100%;
        }
        
        .related-grid {
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 15px;
        }
        
        .quantity-controls {
            flex-direction: column;
            align-items: flex-start;
        }
    }

    @media (max-width: 576px) {
        .product-image {
            height: 300px;
        }
        
        .no-image {
            height: 300px;
        }
        
        .related-grid {
            grid-template-columns: 1fr;
        }
        
        .product-badges {
            flex-direction: column;
            align-items: flex-start;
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
                <li class="breadcrumb-item"><a href="{{ route('user.products.index') }}?category={{ $product->category_id }}">
                    {{ $product->category->name }}
                </a></li>
                <li class="breadcrumb-item active">{{ $product->name }}</li>
            </ol>
        </nav>
    </div>

    <!-- Product Layout -->
    <div class="product-layout">
        <!-- Product Image -->
        <div class="product-image-card">
            <div class="product-image-container">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" 
                         class="product-image" 
                         alt="{{ $product->name }}">
                @else
                    <div class="no-image">
                        <i class="fas fa-image"></i>
                    </div>
                @endif
            </div>
        </div>

        <!-- Product Info -->
        <div class="product-info-card">
            <h1 class="product-title">{{ $product->name }}</h1>
            
            <div class="product-badges">
                <span class="badge badge-category">
                    <i class="fas fa-tag"></i> {{ $product->category->name }}
                </span>
                @if($product->stock < 10)
                    <span class="badge badge-stock">
                        <i class="fas fa-exclamation-triangle"></i> Limited Stock
                    </span>
                @endif
                @if($product->sold_count > 50)
                    <span class="badge badge-best">
                        <i class="fas fa-crown"></i> Best Seller
                    </span>
                @endif
            </div>
            
            <!-- Rating -->
            <div class="product-rating">
                @if($product->rating_avg > 0)
                    <div class="rating-stars">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= floor($product->rating_avg))
                                <i class="fas fa-star rating-star"></i>
                            @elseif($i - 0.5 <= $product->rating_avg)
                                <i class="fas fa-star-half-alt rating-star"></i>
                            @else
                                <i class="far fa-star rating-star"></i>
                            @endif
                        @endfor
                        <span class="rating-value">{{ number_format($product->rating_avg, 1) }}</span>
                    </div>
                    <div class="rating-count">
                        {{ $product->ratings()->count() }} reviews
                    </div>
                @else
                    <div class="text-muted">
                        <i class="far fa-star"></i> No ratings yet
                    </div>
                @endif
            </div>
            
            <!-- Price Section -->
            <div class="price-section">
                <div class="product-price">
                    {{ number_format($product->price, 0, ',', '.') }}
                </div>
                <div class="product-stock-info">
                    <div>
                        <i class="fas fa-box"></i>
                        Stock: <strong>{{ $product->stock }}</strong>
                    </div>
                    <div>
                        <i class="fas fa-shopping-bag"></i>
                        Sold: <strong>{{ $product->sold_count }}</strong>
                    </div>
                </div>
            </div>
            
            <!-- Description -->
            <div class="description-section">
                <h3 class="section-title">Product Description</h3>
                <div class="product-description">
                    {{ $product->description }}
                </div>
            </div>
            
            <!-- Quantity Controls -->
            <div class="quantity-section">
                <h3 class="section-title">Purchase Quantity</h3>
                <div class="quantity-controls">
                    <div class="quantity-label">
                        <i class="fas fa-sort-amount-up"></i> Quantity:
                    </div>
                    <div class="quantity-input-group">
                        <button class="btn-quantity" id="decrease-qty" type="button">
                            <i class="fas fa-minus"></i>
                        </button>
                        <input type="number" class="quantity-input" 
                               id="quantity" value="1" min="1" max="{{ $product->stock }}">
                        <button class="btn-quantity" id="increase-qty" type="button">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                    <div class="max-quantity">
                        Maximum: {{ $product->stock }} pcs
                    </div>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="action-buttons">
                <button class="btn-cart" id="add-to-cart-btn"
                        data-product-id="{{ $product->id }}"
                        {{ $product->stock < 1 ? 'disabled' : '' }}>
                    <i class="fas fa-cart-plus"></i>
                    {{ $product->stock < 1 ? 'Out of Stock' : 'Add to Cart' }}
                </button>
                <a href="{{ route('user.products.index') }}" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Back to Shopping
                </a>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    @if($relatedProducts->count() > 0)
    <div class="related-products">
        <div class="section-header">
            <h3>Similar Products</h3>
            <a href="{{ route('user.products.index') }}?category={{ $product->category_id }}" 
               class="btn-back" style="font-size: 0.9rem; padding: 10px 15px;">
                <i class="fas fa-eye"></i> View All
            </a>
        </div>
        
        <div class="related-grid">
            @foreach($relatedProducts as $related)
            <div class="related-card">
                <div class="related-image-container">
                    @if($related->image)
                        <img src="{{ asset('storage/' . $related->image) }}" 
                             class="related-image" 
                             alt="{{ $related->name }}">
                    @else
                        <div class="related-no-image">
                            <i class="fas fa-image"></i>
                        </div>
                    @endif
                </div>
                
                <div class="related-body">
                    <h4 class="related-name">{{ $related->name }}</h4>
                    
                    <div class="related-price">
                        Rp {{ number_format($related->price, 0, ',', '.') }}
                    </div>
                    
                    @if($related->rating_avg > 0)
                        <div class="related-rating">
                            <i class="fas fa-star"></i> {{ number_format($related->rating_avg, 1) }}
                        </div>
                    @endif
                </div>
                
                <div class="related-footer">
                    <a href="{{ route('user.products.show', $related) }}" class="btn-related">
                        <i class="fas fa-eye"></i> View Details
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @else
    <div class="empty-related">
        <i class="fas fa-box-open" style="font-size: 3rem; margin-bottom: 15px;"></i>
        <h4>No similar products available</h4>
        <p>Explore other products in the {{ $product->category->name }} category</p>
        <a href="{{ route('user.products.index') }}?category={{ $product->category_id }}" class="btn-cart" style="max-width: 200px; margin: 0 auto;">
            <i class="fas fa-store"></i> View Category
        </a>
    </div>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Quantity controls
    const quantityInput = document.getElementById('quantity');
    const maxQuantity = {{ $product->stock }};
    
    document.getElementById('increase-qty').addEventListener('click', function() {
        let current = parseInt(quantityInput.value);
        if (current < maxQuantity) {
            quantityInput.value = current + 1;
        }
    });
    
    document.getElementById('decrease-qty').addEventListener('click', function() {
        let current = parseInt(quantityInput.value);
        if (current > 1) {
            quantityInput.value = current - 1;
        }
    });
    
    quantityInput.addEventListener('change', function() {
        let value = parseInt(this.value);
        if (value < 1) this.value = 1;
        if (value > maxQuantity) this.value = maxQuantity;
    });
    
    // Add to cart
    document.getElementById('add-to-cart-btn').addEventListener('click', function() {
        const productId = this.getAttribute('data-product-id');
        const quantity = parseInt(quantityInput.value);
        const btn = this;
        const originalText = btn.innerHTML;
        
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menambahkan...';
        btn.disabled = true;
        
        fetch('{{ route("user.cart.add") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                product_id: productId,
                quantity: quantity
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                btn.innerHTML = '<i class="fas fa-check-circle"></i> Ditambahkan!';
                setTimeout(() => {
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                }, 2000);
                
                showAlert('success', data.message);
            } else {
                btn.innerHTML = originalText;
                btn.disabled = false;
                showAlert('danger', data.message || 'Gagal menambahkan ke keranjang');
            }
        })
        .catch(error => {
            btn.innerHTML = originalText;
            btn.disabled = false;
            showAlert('danger', 'Terjadi kesalahan');
        });
    });
    
    function showAlert(type, message) {
        // Remove existing alerts
        document.querySelectorAll('.alert').forEach(alert => alert.remove());
        
        const alert = document.createElement('div');
        alert.className = `alert alert-${type} alert-dismissible fade show`;
        alert.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.body.appendChild(alert);
        
        setTimeout(() => {
            alert.remove();
        }, 3000);
    }

    // Disable quantity buttons when stock is 0
    if (maxQuantity <= 0) {
        document.getElementById('decrease-qty').disabled = true;
        document.getElementById('increase-qty').disabled = true;
        quantityInput.disabled = true;
    }
});
</script>
@endsection