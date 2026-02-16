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
        --border-radius: 16px;
        --transition: all 0.3s ease;
    }

    .maroon-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 20px;
    }

    /* Welcome Section */
    .welcome-section {
        background: linear-gradient(135deg, var(--maroon-primary) 0%, var(--maroon-dark) 100%);
        border-radius: var(--border-radius);
        padding: 40px 50px;
        margin-bottom: 40px;
        color: white;
        box-shadow: 0 10px 30px var(--shadow-strong);
        position: relative;
        overflow: hidden;
    }

    .welcome-title {
        font-size: 2.5rem;
        font-weight: 800;
        margin-bottom: 10px;
    }

    .welcome-subtitle {
        font-size: 1.2rem;
        opacity: 0.9;
        margin-bottom: 0;
    }

    .user-name {
        color: #ffd166;
        font-weight: 700;
    }

    /* About Section */
    .about-card {
        background: white;
        border-radius: var(--border-radius);
        padding: 30px;
        margin-bottom: 40px;
        box-shadow: 0 8px 25px var(--shadow-strong);
        border: none;
    }

    .about-title {
        color: var(--maroon-dark);
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .about-text {
        color: #555;
        line-height: 1.8;
        font-size: 1.05rem;
        margin-bottom: 15px;
    }

    /* Section Headers */
    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }

    .section-title {
        color: var(--maroon-dark);
        font-size: 1.8rem;
        font-weight: 700;
        position: relative;
        padding-bottom: 10px;
    }

    .section-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 60px;
        height: 4px;
        background: linear-gradient(90deg, var(--maroon-primary), var(--maroon-light));
        border-radius: 2px;
    }

    .btn-view-all {
        background: linear-gradient(135deg, var(--maroon-dark) 0%, var(--maroon-primary) 100%);
        color: white;
        border: none;
        padding: 10px 24px;
        border-radius: 25px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: var(--transition);
        box-shadow: 0 4px 15px var(--shadow-strong);
    }

    .btn-view-all:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px var(--shadow-strong);
        color: white;
    }

    /* Products Grid */
    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 25px;
        margin-bottom: 50px;
    }

    .product-card {
        background: white;
        border-radius: var(--border-radius);
        overflow: hidden;
        box-shadow: 0 8px 20px var(--shadow-strong);
        transition: var(--transition);
        border: none;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 30px var(--shadow-strong);
    }

    .product-image-container {
        height: 200px;
        overflow: hidden;
        position: relative;
    }

    .product-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: var(--transition);
    }

    .product-card:hover .product-image {
        transform: scale(1.05);
    }

    .no-image {
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 3rem;
    }

    .product-badge {
        position: absolute;
        top: 15px;
        left: 15px;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        box-shadow: 0 3px 8px rgba(0,0,0,0.2);
        z-index: 1;
    }

    .product-badge.new {
        background: linear-gradient(135deg, #17a2b8, #138496);
        color: white;
    }

    .product-badge.best {
        background: linear-gradient(135deg, #ffc107, #e0a800);
        color: #212529;
    }

    .product-body {
        padding: 20px;
    }

    .product-name {
        color: var(--maroon-dark);
        font-size: 1.1rem;
        font-weight: 700;
        margin-bottom: 10px;
        height: 3.2em;
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }

    .product-price {
        color: #28a745;
        font-size: 1.3rem;
        font-weight: 800;
        margin-bottom: 15px;
    }

    .product-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
        padding-top: 15px;
        border-top: 1px solid #eee;
    }

    .product-category {
        background: linear-gradient(135deg, #007bff, #0056b3);
        color: white;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .product-rating {
        display: flex;
        align-items: center;
        gap: 5px;
        color: #ffc107;
        font-weight: 600;
    }

    .product-sold {
        display: flex;
        align-items: center;
        gap: 5px;
        color: #6c757d;
        font-weight: 500;
    }

    .product-sold i {
        color: var(--maroon-light);
    }

    .product-footer {
        padding: 15px 20px;
        background: #f8f9fa;
        border-top: 1px solid #eee;
    }

    .btn-view-detail {
        background: linear-gradient(135deg, var(--maroon-primary) 0%, var(--maroon-dark) 100%);
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 600;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: var(--transition);
    }

    .btn-view-detail:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px var(--shadow-strong);
        color: white;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 40px 20px;
        background: #f8f9fa;
        border-radius: var(--border-radius);
        margin-bottom: 40px;
    }

    .empty-state-icon {
        font-size: 3rem;
        color: #dee2e6;
        margin-bottom: 15px;
    }

    .empty-state h5 {
        color: #6c757d;
        font-size: 1.3rem;
        margin-bottom: 10px;
    }

    .empty-state p {
        color: #6c757d;
        margin-bottom: 20px;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .maroon-container {
            padding: 15px;
        }
        
        .welcome-section {
            padding: 25px;
        }
        
        .welcome-title {
            font-size: 2rem;
        }
        
        .section-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }
        
        .products-grid {
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }
        
        .about-card {
            padding: 20px;
        }
    }

    @media (max-width: 576px) {
        .products-grid {
            grid-template-columns: 1fr;
        }
        
        .welcome-title {
            font-size: 1.7rem;
        }
        
        .section-title {
            font-size: 1.5rem;
        }
    }
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="maroon-container">
    <!-- Welcome Section -->
    <section class="welcome-section">
        <h1 class="welcome-title">Welcome to Rainnawr Pet Shop</h1>
        <p class="welcome-subtitle">
            Heeeyy <span class="user-name">{{ auth()->user()->name }}</span>! Happy shopping for your pet's needs.
        </p>
    </section>

    <!-- About Section -->
    <div class="about-card">
        <h3 class="about-title">
            <i class="fas fa-store"></i>
            About Rainnawr Pet Shop
        </h3>
        <p class="about-text">
            Rainnawr Pet Shop is the most complete pet supply store in the city. We offer a wide range of products for your beloved pets at affordable prices and top quality. From food, toys, and accessories to health essentials, we have everything your pets need.
        </p>
        <p class="about-text">
            Our vision is to be a trusted partner for pet lovers, helping them care for and provide the very best for their beloved pets. This project was created with full dedication for a web programming school assignment.
        </p>
    </div>

    <!-- Latest Products -->
    <div class="section-header">
        <h3 class="section-title">Latest Products</h3>
        <a href="{{ route('user.products.index') }}" class="btn-view-all">
            <i class="fas fa-arrow-right"></i> View All
        </a>
    </div>
    
    @if($latestProducts->count() > 0)
        <div class="products-grid">
            @foreach($latestProducts as $product)
            <div class="product-card">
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
                    <div class="product-badge new">
                        <i class="fas fa-bolt"></i> NEW
                    </div>
                </div>
                
                <div class="product-body">
                    <h4 class="product-name">{{ $product->name }}</h4>
                    
                    <div class="product-price">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </div>
                    
                    <div class="product-meta">
                        <span class="product-category">
                            {{ $product->category->name }}
                        </span>
                        
                        @if($product->rating_avg > 0)
                            <div class="product-rating">
                                <i class="fas fa-star"></i>
                                {{ number_format($product->rating_avg, 1) }}
                            </div>
                        @endif
                    </div>
                </div>
                
                <div class="product-footer">
                    <a href="{{ route('user.products.show', $product) }}" 
                       class="btn-view-detail">
                        <i class="fas fa-eye"></i> View Details
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="empty-state">
            <div class="empty-state-icon">
                <i class="fas fa-box-open"></i>
            </div>
            <h5>No New Products Yet</h5>
            <p>Wait a bit, new products will be available soon.</p>
        </div>
    @endif

    <!-- Best Seller Products -->
    <div class="section-header">
        <h3 class="section-title">Best Seller Products</h3>
        <a href="{{ route('user.products.index') }}?sort=best_seller" class="btn-view-all">
            <i class="fas fa-fire"></i> View All
        </a>
    </div>
    
    @if($bestSellerProducts->count() > 0)
        <div class="products-grid">
            @foreach($bestSellerProducts as $product)
            <div class="product-card">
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
                    <div class="product-badge best">
                        <i class="fas fa-crown"></i> BEST SELLER
                    </div>
                </div>
                
                <div class="product-body">
                    <h4 class="product-name">{{ $product->name }}</h4>
                    
                    <div class="product-price">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </div>
                    
                    <div class="product-meta">
                        <span class="product-category">
                            {{ $product->category->name }}
                        </span>
                        
                        <div class="product-sold">
                            <i class="fas fa-shopping-bag"></i>
                            {{ $product->sold_count }} sold
                        </div>
                    </div>
                </div>
                
                <div class="product-footer">
                    <a href="{{ route('user.products.show', $product) }}" 
                       class="btn-view-detail">
                        <i class="fas fa-eye"></i> View Details
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="empty-state">
            <div class="empty-state-icon">
                <i class="fas fa-chart-line"></i>
            </div>
            <h5>No Best Seller Products Yet</h5>
            <p>Best seller products will appear here based on sales.</p>
        </div>
    @endif
</div>
@endsection