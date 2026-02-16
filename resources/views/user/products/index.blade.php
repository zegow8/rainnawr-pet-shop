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
        max-width: 1400px;
        margin: 0 auto;
        padding: 20px;
    }

    /* Page Header */
    .page-header {
        background: linear-gradient(135deg, var(--maroon-primary) 0%, var(--maroon-dark) 100%);
        border-radius: var(--border-radius);
        padding: 30px 35px;
        margin-bottom: 30px;
        color: white;
        box-shadow: 0 8px 25px var(--shadow-strong);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
    }

    .header-content h1 {
        font-size: 2.2rem;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .header-content p {
        opacity: 0.9;
        margin: 0;
        font-size: 1.1rem;
    }

    .search-form {
        flex: 1;
        max-width: 400px;
        min-width: 250px;
    }

    .search-box {
        position: relative;
    }

    .search-input {
        width: 100%;
        padding: 12px 20px 12px 45px;
        border: none;
        border-radius: 25px;
        font-size: 1rem;
        background: rgba(255, 255, 255, 0.15);
        color: white;
        backdrop-filter: blur(10px);
        transition: var(--transition);
    }

    .search-input::placeholder {
        color: rgba(255, 255, 255, 0.7);
    }

    .search-input:focus {
        background: rgba(255, 255, 255, 0.25);
        outline: none;
        box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.3);
    }

    .search-icon {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: white;
        font-size: 1.2rem;
    }

    /* Main Content */
    .content-wrapper {
        display: grid;
        grid-template-columns: 280px 1fr;
        gap: 30px;
    }

    @media (max-width: 992px) {
        .content-wrapper {
            grid-template-columns: 1fr;
        }
    }

    /* Filter Sidebar */
    .filter-card {
        background: white;
        border-radius: var(--border-radius);
        box-shadow: 0 8px 25px var(--shadow-strong);
        overflow: hidden;
        height: fit-content;
        position: sticky;
        top: 20px;
    }

    .filter-header {
        background: linear-gradient(135deg, var(--maroon-dark) 0%, var(--maroon-primary) 100%);
        color: white;
        padding: 20px 25px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .filter-header h3 {
        font-size: 1.4rem;
        font-weight: 600;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .filter-body {
        padding: 25px;
    }

    .filter-group {
        margin-bottom: 25px;
    }

    .filter-label {
        font-weight: 600;
        color: var(--maroon-dark);
        margin-bottom: 10px;
        display: block;
        font-size: 1.1rem;
    }

    .filter-select {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-size: 1rem;
        background: white;
        transition: var(--transition);
        cursor: pointer;
    }

    .filter-select:focus {
        border-color: var(--maroon-primary);
        box-shadow: 0 0 0 3px rgba(128, 0, 0, 0.1);
        outline: none;
    }

    .price-input-group {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .price-input {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-size: 1rem;
        transition: var(--transition);
    }

    .price-input:focus {
        border-color: var(--maroon-primary);
        box-shadow: 0 0 0 3px rgba(128, 0, 0, 0.1);
        outline: none;
    }

    .filter-buttons {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin-top: 30px;
    }

    .btn-filter {
        background: linear-gradient(135deg, var(--maroon-primary) 0%, var(--maroon-dark) 100%);
        color: white;
        border: none;
        padding: 14px 20px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 1rem;
        cursor: pointer;
        transition: var(--transition);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        box-shadow: 0 4px 12px var(--shadow-subtle);
    }

    .btn-filter:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px var(--shadow-strong);
    }

    .btn-reset {
        background: white;
        color: var(--maroon-dark);
        border: 2px solid var(--maroon-light);
        padding: 14px 20px;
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

    .btn-reset:hover {
        background: var(--maroon-bg);
        transform: translateY(-2px);
        color: var(--maroon-dark);
    }

    /* Products Grid */
    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 25px;
    }

    .product-card {
        background: white;
        border-radius: var(--border-radius);
        overflow: hidden;
        box-shadow: 0 8px 20px var(--shadow-strong);
        transition: var(--transition);
        border: none;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px var(--shadow-strong);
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

    .product-badges {
        position: absolute;
        top: 15px;
        left: 15px;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    }

    .badge-category {
        background: linear-gradient(135deg, #007bff, #0056b3);
        color: white;
    }

    .badge-stock {
        background: linear-gradient(135deg, #ffc107, #e0a800);
        color: #212529;
    }

    .product-body {
        padding: 20px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .product-name {
        color: var(--maroon-dark);
        font-size: 1.2rem;
        font-weight: 700;
        margin-bottom: 10px;
        line-height: 1.4;
        height: 3.6em;
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }

    .product-description {
        color: #666;
        font-size: 0.95rem;
        margin-bottom: 15px;
        line-height: 1.6;
        flex: 1;
    }

    .product-price {
        color: #28a745;
        font-size: 1.4rem;
        font-weight: 800;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .product-price::before {
        content: 'Rp';
        font-size: 1rem;
        font-weight: 600;
    }

    .product-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-top: 15px;
        border-top: 1px solid #eee;
    }

    .product-stock {
        color: #6c757d;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .product-sold {
        color: var(--maroon-light);
        font-weight: 600;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .product-rating {
        display: flex;
        align-items: center;
        gap: 5px;
        color: #ffc107;
        font-weight: 600;
        font-size: 0.95rem;
    }

    .product-footer {
        padding: 15px 20px;
        background: #f8f9fa;
        border-top: 1px solid #eee;
        display: flex;
        gap: 10px;
    }

    .btn-detail {
        background: white;
        color: var(--maroon-dark);
        border: 2px solid var(--maroon-light);
        padding: 10px 15px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.9rem;
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: var(--transition);
        text-decoration: none;
    }

    .btn-detail:hover {
        background: var(--maroon-bg);
        color: var(--maroon-dark);
        transform: translateY(-2px);
    }

    .btn-cart {
        background: linear-gradient(135deg, var(--maroon-primary) 0%, var(--maroon-dark) 100%);
        color: white;
        border: none;
        padding: 10px 15px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.9rem;
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: var(--transition);
        cursor: pointer;
        min-height: 42px;
    }

    .btn-cart:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px var(--shadow-subtle);
    }

    .btn-cart:disabled {
        background: linear-gradient(135deg, #6c757d, #495057);
        cursor: not-allowed;
        opacity: 0.7;
    }

    /* STYLING PAGINATION YANG DIPERBAIKI */
    .pagination-container {
        margin-top: 40px;
        padding: 25px 20px;
        border-top: 1px solid #eee;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: linear-gradient(135deg, #f8f9fa 0%, #f0f0f0 100%);
        border-radius: var(--border-radius);
    }

    .pagination-info {
        font-size: 0.9rem;
        color: var(--maroon-dark);
        font-weight: 500;
    }

    .pagination-controls {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .pagination {
        margin: 0;
        display: flex;
        list-style: none;
        padding: 0;
        align-items: center;
        gap: 5px;
    }

    .pagination-item {
        margin: 0;
    }

    .pagination-link {
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 40px;
        height: 40px;
        padding: 0 12px;
        border-radius: var(--border-radius);
        color: var(--maroon-dark);
        background: white;
        border: 2px solid #e0e0e0;
        font-weight: 600;
        text-decoration: none;
        transition: var(--transition);
        font-size: 0.95rem;
    }

    .pagination-link:hover:not(.disabled):not(.active) {
        background: linear-gradient(135deg, var(--maroon-primary) 0%, var(--maroon-dark) 100%);
        color: white;
        border-color: var(--maroon-primary);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(128, 0, 0, 0.2);
    }

    .pagination-item.active .pagination-link {
        background: linear-gradient(135deg, var(--maroon-primary) 0%, var(--maroon-dark) 100%);
        color: white;
        border-color: var(--maroon-primary);
        box-shadow: 0 4px 12px rgba(128, 0, 0, 0.3);
    }

    .pagination-item.disabled .pagination-link {
        color: #ccc;
        background: #f5f5f5;
        border-color: #e0e0e0;
        cursor: not-allowed;
        opacity: 0.6;
    }

    .pagination-arrow {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: var(--border-radius);
        background: white;
        border: 2px solid #e0e0e0;
        color: var(--maroon-dark);
        font-size: 1rem;
        transition: var(--transition);
        cursor: pointer;
        text-decoration: none;
    }

    .pagination-arrow:hover:not(.disabled) {
        background: linear-gradient(135deg, var(--maroon-primary) 0%, var(--maroon-dark) 100%);
        color: white;
        border-color: var(--maroon-primary);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(128, 0, 0, 0.2);
    }

    .pagination-arrow.disabled {
        color: #ccc;
        background: #f5f5f5;
        border-color: #e0e0e0;
        cursor: not-allowed;
        opacity: 0.6;
    }

    .pagination-ellipsis {
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 40px;
        height: 40px;
        color: var(--maroon-dark);
        font-weight: 600;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        background: linear-gradient(135deg, #f8f9fa 0%, #f0f0f0 100%);
        border-radius: var(--border-radius);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        grid-column: 1 / -1;
    }

    .empty-state-icon {
        font-size: 4rem;
        color: #dee2e6;
        margin-bottom: 20px;
    }

    .empty-state h4 {
        color: var(--maroon-dark);
        font-size: 1.5rem;
        margin-bottom: 10px;
    }

    .empty-state p {
        color: #6c757d;
        margin-bottom: 25px;
        max-width: 400px;
        margin-left: auto;
        margin-right: auto;
    }

    .btn-empty-action {
        background: linear-gradient(135deg, var(--maroon-primary) 0%, var(--maroon-dark) 100%);
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 8px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        transition: var(--transition);
        box-shadow: 0 4px 12px var(--shadow-subtle);
    }

    .btn-empty-action:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px var(--shadow-strong);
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
        
        .page-header {
            flex-direction: column;
            align-items: stretch;
            padding: 25px;
        }
        
        .header-content h1 {
            font-size: 1.8rem;
        }
        
        .search-form {
            max-width: 100%;
        }
        
        .products-grid {
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }
        
        .filter-card {
            position: static;
        }
        
        .pagination-container {
            flex-direction: column;
            gap: 15px;
            padding: 20px 15px;
        }
        
        .pagination-info {
            text-align: center;
        }
        
        .pagination-link {
            min-width: 36px;
            height: 36px;
            padding: 0 10px;
            font-size: 0.9rem;
        }
        
        .pagination-arrow {
            width: 36px;
            height: 36px;
        }
        
        .pagination {
            flex-wrap: wrap;
            justify-content: center;
        }
    }

    @media (max-width: 576px) {
        .products-grid {
            grid-template-columns: 1fr;
        }
        
        .product-footer {
            flex-direction: column;
        }
        
        .btn-detail, .btn-cart {
            width: 100%;
        }
        
        .pagination-link {
            min-width: 32px;
            height: 32px;
            padding: 0 8px;
            font-size: 0.85rem;
        }
        
        .pagination-arrow {
            width: 32px;
            height: 32px;
        }
    }
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="maroon-container">
    <!-- Page Header -->
    <div class="page-header">
        <div class="header-content">
            <h1>Rainnawr Pet Shop Products</h1>
            <p>Find all your pet's needs right here</p>
        </div>
        
        <form action="{{ route('user.products.index') }}" method="GET" class="search-form">
            <div class="search-box">
                <i class="fas fa-search search-icon"></i>
                <input type="text" name="search" class="search-input" 
                       placeholder="Search products..." value="{{ request('search') }}">
            </div>
        </form>
    </div>

    <!-- Main Content -->
    <div class="content-wrapper">
        <!-- Filter Sidebar -->
        <div class="filter-card">
            <div class="filter-header">
                <h3>
                    <i class="fas fa-filter"></i>
                    Filter Products
                </h3>
            </div>
            
            <div class="filter-body">
                <form action="{{ route('user.products.index') }}" method="GET">
                    <!-- Kategori -->
                    <div class="filter-group">
                        <label class="filter-label">
                            <i class="fas fa-tags"></i>Categories
                        </label>
                        <select name="category" class="filter-select" onchange="this.form.submit()">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" 
                                        {{ request('category') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Range Harga -->
                    <div class="filter-group">
                        <label class="filter-label">
                            <i class="fas fa-tag"></i> Price Range
                        </label>
                        <div class="price-input-group">
                            <input type="number" name="min_price" class="price-input" 
                                   placeholder="Minimum Price" value="{{ request('min_price') }}">
                            <input type="number" name="max_price" class="price-input" 
                                   placeholder="Maximum Price" value="{{ request('max_price') }}">
                        </div>
                    </div>

                    <!-- Sorting -->
                    <div class="filter-group">
                        <label class="filter-label">
                            <i class="fas fa-sort-amount-down"></i> Sort By
                        </label>
                        <select name="sort" class="filter-select" onchange="this.form.submit()">
                            <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>
                                Latest
                            </option>
                            <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>
                                Price: Low to High
                            </option>
                            <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>
                                Price: High to Low
                            </option>
                            <option value="best_seller" {{ request('sort') == 'best_seller' ? 'selected' : '' }}>
                                Best Seller
                            </option>
                            <option value="rating" {{ request('sort') == 'rating' ? 'selected' : '' }}>
                                Highest Rating
                            </option>
                        </select>
                    </div>

                    <!-- Filter Buttons -->
                    <div class="filter-buttons">
                        <button type="submit" class="btn-filter">
                            <i class="fas fa-check-circle"></i> Apply Filter
                        </button>
                        <a href="{{ route('user.products.index') }}" class="btn-reset">
                            <i class="fas fa-redo"></i> Reset Filter
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Product List -->
        <div class="product-list">
            @if($products->count() > 0)
                <div class="products-grid">
                    @foreach($products as $product)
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
                            
                            <div class="product-badges">
                                <span class="badge badge-category">
                                    {{ $product->category->name }}
                                </span>
                                @if($product->stock < 10)
                                    <span class="badge badge-stock">
                                        <i class="fas fa-exclamation-triangle"></i> Limited Stock
                                    </span>
                                @endif
                            </div>
                        </div>
                        
                        <div class="product-body">
                            <h4 class="product-name">{{ $product->name }}</h4>
                            
                            <p class="product-description">
                                {{ Str::limit($product->description, 100) }}
                            </p>
                            
                            <div class="product-price">
                                {{ number_format($product->price, 0, ',', '.') }}
                            </div>
                            
                            <div class="product-meta">
                                <div>
                                    <div class="product-stock">
                                        <i class="fas fa-box"></i> Stock: {{ $product->stock }}
                                    </div>
                                    <div class="product-sold">
                                        <i class="fas fa-shopping-bag"></i> {{ $product->sold_count }} Sold
                                    </div>
                                </div>
                                
                                @if($product->rating_avg > 0)
                                    <div class="product-rating">
                                        <i class="fas fa-star"></i> {{ number_format($product->rating_avg, 1) }}
                                    </div>
                                @endif
                            </div>
                        </div>
                        
                        <div class="product-footer">
                            <a href="{{ route('user.products.show', $product) }}" 
                               class="btn-detail">
                                <i class="fas fa-eye"></i> View Details
                            </a>
                            <button class="btn-cart add-to-cart" 
                                    data-product-id="{{ $product->id }}"
                                    {{ $product->stock < 1 ? 'disabled' : '' }}>
                                <i class="fas fa-cart-plus"></i>
                                {{ $product->stock < 1 ? 'Out of Stock' : 'Add to Cart' }}
                            </button>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Pagination yang Dirapikan -->
                <div class="pagination-container">
                    <div class="pagination-info">
                        Showing {{ $products->firstItem() }} - {{ $products->lastItem() }} of {{ $products->total() }} products
                    </div>
                    
                    <div class="pagination-controls">
                        @if ($products->onFirstPage())
                            <span class="pagination-arrow disabled">
                                <i class="fas fa-chevron-left"></i>
                            </span>
                        @else
                            <a href="{{ $products->withQueryString()->previousPageUrl() }}" class="pagination-arrow">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                        @endif

                        <ul class="pagination">
                            @php
                                $currentPage = $products->currentPage();
                                $lastPage = $products->lastPage();
                                $range = 2; // Jumlah halaman yang ditampilkan di kiri dan kanan halaman aktif
                                
                                $startPage = max(1, $currentPage - $range);
                                $endPage = min($lastPage, $currentPage + $range);
                            @endphp
                            
                            @if($startPage > 1)
                                <li class="pagination-item">
                                    <a href="{{ $products->withQueryString()->url(1) }}" class="pagination-link">1</a>
                                </li>
                                @if($startPage > 2)
                                    <li class="pagination-item">
                                        <span class="pagination-ellipsis">...</span>
                                    </li>
                                @endif
                            @endif
                            
                            @for ($page = $startPage; $page <= $endPage; $page++)
                                @if ($page == $currentPage)
                                    <li class="pagination-item active">
                                        <span class="pagination-link">{{ $page }}</span>
                                    </li>
                                @else
                                    <li class="pagination-item">
                                        <a href="{{ $products->withQueryString()->url($page) }}" class="pagination-link">{{ $page }}</a>
                                    </li>
                                @endif
                            @endfor
                            
                            @if($endPage < $lastPage)
                                @if($endPage < $lastPage - 1)
                                    <li class="pagination-item">
                                        <span class="pagination-ellipsis">...</span>
                                    </li>
                                @endif
                                <li class="pagination-item">
                                    <a href="{{ $products->withQueryString()->url($lastPage) }}" class="pagination-link">{{ $lastPage }}</a>
                                </li>
                            @endif
                        </ul>

                        @if ($products->hasMorePages())
                            <a href="{{ $products->withQueryString()->nextPageUrl() }}" class="pagination-arrow">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        @else
                            <span class="pagination-arrow disabled">
                                <i class="fas fa-chevron-right"></i>
                            </span>
                        @endif
                    </div>
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="fas fa-search"></i>
                    </div>
                    <h4>Product Not Found</h4>
                    <p>Try using different keywords or filters</p>
                    <a href="{{ route('user.products.index') }}" class="btn-empty-action">
                        <i class="fas fa-redo"></i> Show All Products
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add to Cart functionality
    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.getAttribute('data-product-id');
            const btn = this;
            const originalText = btn.innerHTML;
            
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menambah...';
            btn.disabled = true;
            
            fetch('{{ route("user.cart.add") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    product_id: productId,
                    quantity: 1
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    btn.innerHTML = '<i class="fas fa-check-circle"></i> Ditambahkan';
                    setTimeout(() => {
                        btn.innerHTML = originalText;
                        btn.disabled = false;
                    }, 2000);
                    
                    // Show success message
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

    // Filter form auto-submit for select inputs
    document.querySelectorAll('.filter-select').forEach(select => {
        select.addEventListener('change', function() {
            this.closest('form').submit();
        });
    });

    // Search input debounce
    const searchInput = document.querySelector('.search-input');
    let searchTimeout;
    
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            this.closest('form').submit();
        }, 500);
    });
});
</script>
@endsection