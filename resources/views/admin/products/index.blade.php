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

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }

    .page-title {
        color: var(--maroon-dark);
        font-size: 2rem;
        font-weight: 700;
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

    .btn-add {
        background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);
        color: var(--text-light);
        border: none;
        padding: 12px 24px;
        border-radius: var(--border-radius);
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        transition: var(--transition);
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }

    .btn-add:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0,0,0,0.3);
        color: var(--text-light);
    }

    .alert-success {
        background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);
        color: white;
        border: none;
        border-radius: var(--border-radius);
        padding: 15px 20px;
        margin-bottom: 25px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .dashboard-card {
        background: var(--text-light);
        border-radius: var(--border-radius);
        overflow: hidden;
        box-shadow: 0 10px 30px var(--shadow-strong);
        border: none;
    }

    .card-header {
        background: linear-gradient(135deg, var(--maroon-primary) 0%, var(--maroon-dark) 100%);
        color: var(--text-light);
        padding: 20px 25px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .card-header h3 {
        font-size: 1.4rem;
        font-weight: 600;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .card-body {
        padding: 0;
    }

    .table-container {
        overflow-x: auto;
        padding: 20px;
    }

    .products-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        min-width: 1000px;
    }

    .products-table thead {
        background: linear-gradient(135deg, #f8f9fa 0%, #f0f0f0 100%);
    }

    .products-table th {
        padding: 18px 20px;
        text-align: left;
        font-weight: 600;
        color: var(--maroon-dark);
        border-bottom: 3px solid var(--maroon-light);
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
        white-space: nowrap;
    }

    .products-table tbody tr {
        transition: var(--transition);
        border-bottom: 1px solid #eee;
    }

    .products-table tbody tr:hover {
        background-color: #fff5f5;
    }

    .products-table td {
        padding: 20px;
        border-bottom: 1px solid #eee;
        color: var(--text-dark);
        vertical-align: middle;
    }

    .product-image {
        width: 60px;
        height: 60px;
        border-radius: 8px;
        object-fit: cover;
        border: 2px solid #eee;
        transition: var(--transition);
    }

    .no-image-placeholder {
        width: 60px;
        height: 60px;
        border-radius: 8px;
        background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        border: 2px solid #eee;
    }

    .product-name {
        font-weight: 600;
        color: var(--maroon-dark);
        max-width: 250px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .category-badge {
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
        color: white;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        display: inline-block;
    }

    .price-tag {
        font-weight: 700;
        color: #28a745;
        font-size: 1.1rem;
    }

    .stock-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.9rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .stock-low {
        background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
        color: white;
    }

    .stock-normal {
        background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);
        color: white;
    }

    .sold-count {
        font-weight: 600;
        color: #6c757d;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .rating-stars {
        display: flex;
        align-items: center;
        gap: 5px;
        color: #ffc107;
        font-weight: 600;
    }

    .rating-value {
        color: var(--maroon-dark);
        margin-left: 5px;
    }

    .no-rating {
        color: #6c757d;
        font-style: italic;
    }

    .action-buttons {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .btn-action {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: var(--transition);
        border: none;
        cursor: pointer;
        font-size: 1rem;
        box-shadow: 0 3px 8px rgba(0,0,0,0.15);
    }

    .btn-edit {
        background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
        color: #212529;
    }

    .btn-edit:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(255, 193, 7, 0.4);
    }

    .btn-delete {
        background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
        color: white;
    }

    .btn-delete:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(220, 53, 69, 0.4);
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #6c757d;
    }

    .empty-state-icon {
        font-size: 4rem;
        color: #dee2e6;
        margin-bottom: 20px;
    }

    .btn-empty-add {
        background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: var(--border-radius);
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        transition: var(--transition);
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }

    .btn-empty-add:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0,0,0,0.3);
        color: white;
    }

    /* STYLING PAGINATION YANG DIPERBAIKI */
    .pagination-container {
        padding: 25px 20px;
        border-top: 1px solid #eee;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: linear-gradient(135deg, #f8f9fa 0%, #f0f0f0 100%);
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

    @media (max-width: 768px) {
        .maroon-container {
            padding: 15px;
        }
        
        .page-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }
        
        .page-title {
            font-size: 1.7rem;
        }
        
        .table-container {
            padding: 15px;
        }
        
        .products-table td, 
        .products-table th {
            padding: 12px 15px;
        }
        
        .action-buttons {
            flex-direction: column;
            gap: 5px;
        }
        
        .btn-action {
            width: 35px;
            height: 35px;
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

    @media (max-width: 480px) {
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
    <!-- Header -->
    <div class="page-header">
        <h1 class="page-title">Manage Products</h1>
        <a href="{{ route('admin.products.create') }}" class="btn-add">
            <i class="fas fa-plus-circle"></i> Add Product
        </a>
    </div>

    @if(session('success'))
        <div class="alert-success">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    <!-- Products Table -->
    <div class="dashboard-card">
        <div class="card-header">
            <h3>
                <i class="fas fa-list"></i>
                Product List
            </h3>
        </div>
        
        <div class="card-body">
            @if($products->count() > 0)
                <div class="table-container">
                    <table class="products-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Image</th>
                                <th>Product Name</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Sold</th>
                                <th>Rating</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $product)
                            <tr>
                                <td>{{ $loop->iteration + (($products->currentPage() - 1) * $products->perPage()) }}</td>
                                <td>
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" 
                                             alt="{{ $product->name }}" 
                                             class="product-image">
                                    @else
                                        <div class="no-image-placeholder">
                                            <i class="fas fa-image"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div class="product-name" title="{{ $product->name }}">
                                        {{ $product->name }}
                                    </div>
                                </td>
                                <td>
                                    @if($product->category)
                                        <span class="category-badge">{{ $product->category->name }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="price-tag">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                </td>
                                <td>
                                    @if($product->stock < 10)
                                        <span class="stock-badge stock-low">
                                            <i class="fas fa-exclamation-triangle"></i>
                                            {{ $product->stock }}
                                        </span>
                                    @else
                                        <span class="stock-badge stock-normal">
                                            <i class="fas fa-check-circle"></i>
                                            {{ $product->stock }}
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <span class="sold-count">
                                        <i class="fas fa-shopping-bag"></i>
                                        {{ $product->sold_count }}
                                    </span>
                                </td>
                                <td>
                                    @if($product->rating_avg > 0)
                                        <div class="rating-stars">
                                            @for($i = 1; $i <= 5; $i++)
                                                @if($i <= floor($product->rating_avg))
                                                    <i class="fas fa-star"></i>
                                                @elseif($i - 0.5 <= $product->rating_avg)
                                                    <i class="fas fa-star-half-alt"></i>
                                                @else
                                                    <i class="far fa-star"></i>
                                                @endif
                                            @endfor
                                            <span class="rating-value">{{ number_format($product->rating_avg, 1) }}</span>
                                        </div>
                                    @else
                                        <span class="no-rating">No Ratings Yet</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('admin.products.edit', $product) }}" 
                                           class="btn-action btn-edit" 
                                           title="Edit Produk">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.products.destroy', $product) }}" 
                                              method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-action btn-delete" 
                                                    title="Delete Product"
                                                    onclick="return confirm('Delete this product?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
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
                            <a href="{{ $products->previousPageUrl() }}" class="pagination-arrow">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                        @endif

                        <ul class="pagination">
                            @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                                @if ($page == $products->currentPage())
                                    <li class="pagination-item active">
                                        <span class="pagination-link">{{ $page }}</span>
                                    </li>
                                @elseif ($page == 1 || $page == $products->lastPage() || ($page >= $products->currentPage() - 2 && $page <= $products->currentPage() + 2))
                                    <li class="pagination-item">
                                        <a href="{{ $url }}" class="pagination-link">{{ $page }}</a>
                                    </li>
                                @elseif ($page == $products->currentPage() - 3 || $page == $products->currentPage() + 3)
                                    <li class="pagination-item">
                                        <span class="pagination-ellipsis">...</span>
                                    </li>
                                @endif
                            @endforeach
                        </ul>

                        @if ($products->hasMorePages())
                            <a href="{{ $products->nextPageUrl() }}" class="pagination-arrow">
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
                        <i class="fas fa-box-open"></i>
                    </div>
                    <h4>No Products Yet</h4>
                    <p>Start by adding your first product to be displayed in the store.</p>
                    <a href="{{ route('admin.products.create') }}" class="btn-empty-add">
                        <i class="fas fa-plus-circle"></i> Add First Product
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection