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
        width: 70px;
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
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.3);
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

    .alert-danger {
        background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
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

    .categories-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        min-width: 800px;
    }

    .categories-table thead {
        background: linear-gradient(135deg, #f8f9fa 0%, #f0f0f0 100%);
    }

    .categories-table th {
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

    .categories-table tbody tr {
        transition: var(--transition);
        border-bottom: 1px solid #eee;
    }

    .categories-table tbody tr:hover {
        background-color: #fff5f5;
    }

    .categories-table td {
        padding: 20px;
        border-bottom: 1px solid #eee;
        color: var(--text-dark);
        vertical-align: middle;
    }

    .category-name {
        font-weight: 600;
        color: var(--maroon-dark);
        font-size: 1.1rem;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .category-icon {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        background: linear-gradient(135deg, var(--maroon-light) 0%, var(--maroon-primary) 100%);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        box-shadow: 0 3px 8px rgba(128, 0, 0, 0.2);
    }

    .category-slug {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        color: #495057;
        padding: 6px 12px;
        border-radius: 20px;
        font-family: monospace;
        font-size: 0.9rem;
        border: 1px solid #dee2e6;
    }

    .product-count {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-weight: 600;
        color: #28a745;
        background: rgba(40, 167, 69, 0.1);
        padding: 8px 16px;
        border-radius: 20px;
        border: 2px solid rgba(40, 167, 69, 0.2);
    }

    .created-date {
        color: #6c757d;
        font-size: 0.95rem;
        display: flex;
        align-items: center;
        gap: 8px;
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

    .empty-state h4 {
        font-size: 1.5rem;
        margin-bottom: 10px;
        color: #6c757d;
    }

    .empty-state p {
        margin-bottom: 25px;
        max-width: 400px;
        margin-left: auto;
        margin-right: auto;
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
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.3);
        color: white;
    }

    /* Category Stats */
    .category-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 25px;
    }

    .stat-card {
        background: white;
        border-radius: var(--border-radius);
        padding: 20px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        display: flex;
        align-items: center;
        gap: 15px;
        border-left: 5px solid var(--maroon-primary);
    }

    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: white;
        background: linear-gradient(135deg, var(--maroon-primary) 0%, var(--maroon-dark) 100%);
    }

    .stat-info h4 {
        font-size: 1.8rem;
        font-weight: 700;
        margin: 0;
        line-height: 1;
        color: var(--maroon-dark);
    }

    .stat-info p {
        color: #6c757d;
        margin: 5px 0 0;
        font-size: 0.9rem;
    }

    /* STYLING PAGINATION UNTUK CATEGORIES */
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

    /* Responsive Design */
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
        
        .categories-table td, 
        .categories-table th {
            padding: 12px 15px;
        }
        
        .category-stats {
            grid-template-columns: repeat(2, 1fr);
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

    @media (max-width: 576px) {
        .category-stats {
            grid-template-columns: 1fr;
        }
        
        .category-name {
            flex-direction: column;
            align-items: flex-start;
            gap: 5px;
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

    /* Search Bar */
    .search-container {
        margin-bottom: 25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
    }

    .search-box {
        position: relative;
        max-width: 400px;
        flex: 1;
        min-width: 250px;
    }

    .search-input {
        width: 100%;
        padding: 12px 15px 12px 45px;
        border: 2px solid #e0e0e0;
        border-radius: var(--border-radius);
        font-size: 1rem;
        transition: var(--transition);
        background: white;
    }

    .search-input:focus {
        border-color: var(--maroon-primary);
        box-shadow: 0 0 0 0.25rem rgba(128, 0, 0, 0.25);
        outline: none;
    }

    .search-icon {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--maroon-light);
        font-size: 1.2rem;
    }
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="maroon-container">
    <!-- Header -->
    <div class="page-header">
        <h1 class="page-title">Manage Categories</h1>
        <a href="{{ route('admin.categories.create') }}" class="btn-add">
            <i class="fas fa-plus-circle"></i> Add Category
        </a>
    </div>

    @if(session('success'))
        <div class="alert-success">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert-danger">
            <i class="fas fa-exclamation-circle"></i>
            {{ session('error') }}
        </div>
    @endif

    <!-- Category Stats -->
    <div class="category-stats">
        @php
            $totalCategories = count($categories);
            $totalProducts = 0;
            $avgProducts = 0;
            
            if ($categories instanceof Illuminate\Pagination\LengthAwarePaginator) {
                // Jika menggunakan pagination
                $totalCategories = $categories->total();
                // Hitung total produk dari semua kategori
                $totalProducts = App\Models\Category::withCount('products')->get()->sum('products_count');
            } else {
                // Jika tanpa pagination
                $totalProducts = $categories->sum(function($cat) { return $cat->products->count(); });
            }
            
            $avgProducts = $totalCategories > 0 ? $totalProducts / $totalCategories : 0;
        @endphp
        
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-tags"></i>
            </div>
            <div class="stat-info">
                <h4>{{ $totalCategories }}</h4>
                <p>Total Categories</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-box"></i>
            </div>
            <div class="stat-info">
                <h4>{{ $totalProducts }}</h4>
                <p>Total Products</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="stat-info">
                <h4>{{ number_format($avgProducts, 1) }}</h4>
                <p>Average Products/Category</p>
            </div>
        </div>
    </div>

    <!-- Search Bar -->
    <div class="search-container">
        <div class="search-box">
            <i class="fas fa-search search-icon"></i>
            <input type="text" class="search-input" placeholder="Search categories..." id="searchInput">
        </div>
        <div class="pagination-info" style="margin: 0;">
            Total: {{ $totalCategories }} categories
        </div>
    </div>

    <!-- Categories Table -->
    <div class="dashboard-card">
        <div class="card-header">
            <h3>
                <i class="fas fa-tag"></i>
                Category List
            </h3>
        </div>
        
        <div class="card-body">
            @if($categories->count() > 0)
                <div class="table-container">
                    <table class="categories-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Category Name</th>
                                <th>Slug</th>
                                <th>Product Count</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $startNumber = 1;
                                if ($categories instanceof Illuminate\Pagination\LengthAwarePaginator) {
                                    $startNumber = ($categories->currentPage() - 1) * $categories->perPage() + 1;
                                }
                            @endphp
                            
                            @foreach($categories as $index => $category)
                            <tr class="category-row" data-name="{{ strtolower($category->name) }}">
                                <td>{{ $startNumber + $index }}</td>
                                <td>
                                    <div class="category-name">
                                        <div class="category-icon">
                                            <i class="fas fa-tag"></i>
                                        </div>
                                        {{ $category->name }}
                                    </div>
                                </td>
                                <td>
                                    <span class="category-slug">{{ $category->slug }}</span>
                                </td>
                                <td>
                                    <span class="product-count">
                                        <i class="fas fa-box"></i>
                                        {{ $category->products_count ?? $category->products->count() }}
                                    </span>
                                </td>
                                <td>
                                    <span class="created-date">
                                        <i class="far fa-calendar"></i>
                                        {{ $category->created_at->format('d/m/Y') }}
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('admin.categories.edit', $category) }}" 
                                           class="btn-action btn-edit" 
                                           title="Edit Kategori">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.categories.destroy', $category) }}" 
                                              method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-action btn-delete" 
                                                    title="Delete Category"
                                                    onclick="return confirm('Delete this category? All products in this category will lose their category.')">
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
                @if($categories instanceof Illuminate\Pagination\LengthAwarePaginator && $categories->hasPages())
                    <div class="pagination-container">
                        <div class="pagination-info">
                            Showing {{ $categories->firstItem() }} - {{ $categories->lastItem() }} of {{ $categories->total() }} categories
                        </div>
                        
                        <div class="pagination-controls">
                            @if ($categories->onFirstPage())
                                <span class="pagination-arrow disabled">
                                    <i class="fas fa-chevron-left"></i>
                                </span>
                            @else
                                <a href="{{ $categories->previousPageUrl() }}" class="pagination-arrow">
                                    <i class="fas fa-chevron-left"></i>
                                </a>
                            @endif

                            <ul class="pagination">
                                @php
                                    $currentPage = $categories->currentPage();
                                    $lastPage = $categories->lastPage();
                                    $range = 2; // Jumlah halaman yang ditampilkan di kiri dan kanan halaman aktif
                                    
                                    $startPage = max(1, $currentPage - $range);
                                    $endPage = min($lastPage, $currentPage + $range);
                                @endphp
                                
                                @if($startPage > 1)
                                    <li class="pagination-item">
                                        <a href="{{ $categories->url(1) }}" class="pagination-link">1</a>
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
                                            <a href="{{ $categories->url($page) }}" class="pagination-link">{{ $page }}</a>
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
                                        <a href="{{ $categories->url($lastPage) }}" class="pagination-link">{{ $lastPage }}</a>
                                    </li>
                                @endif
                            </ul>

                            @if ($categories->hasMorePages())
                                <a href="{{ $categories->nextPageUrl() }}" class="pagination-arrow">
                                    <i class="fas fa-chevron-right"></i>
                                </a>
                            @else
                                <span class="pagination-arrow disabled">
                                    <i class="fas fa-chevron-right"></i>
                                </span>
                            @endif
                        </div>
                    </div>
                @elseif($categories instanceof Illuminate\Pagination\LengthAwarePaginator)
                    <!-- Jika hanya ada 1 halaman, tetap tampilkan info -->
                    <div class="pagination-container">
                        <div class="pagination-info">
                            Showing all {{ $categories->total() }} categories
                        </div>
                    </div>
                @endif
            @else
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="fas fa-tags"></i>
                    </div>
                    <h4>No Categories Yet</h4>
                    <p>Categories help organize your products. Start by adding your first category.</p>
                    <a href="{{ route('admin.categories.create') }}" class="btn-empty-add">
                        <i class="fas fa-plus-circle"></i> Add First Category
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Search functionality
        const searchInput = document.getElementById('searchInput');
        const categoryRows = document.querySelectorAll('.category-row');
        
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase().trim();
            
            categoryRows.forEach(row => {
                const categoryName = row.getAttribute('data-name');
                if (categoryName.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });

        // Category icon colors
        const categoryIcons = document.querySelectorAll('.category-icon');
        const colors = [
            'linear-gradient(135deg, #800000 0%, #5a0000 100%)',
            'linear-gradient(135deg, #a62626 0%, #800000 100%)',
            'linear-gradient(135deg, #dc3545 0%, #a62626 100%)',
            'linear-gradient(135deg, #fd7e14 0%, #e8590c 100%)',
            'linear-gradient(135deg, #ffc107 0%, #e0a800 100%)',
            'linear-gradient(135deg, #28a745 0%, #1e7e34 100%)',
            'linear-gradient(135deg, #17a2b8 0%, #138496 100%)',
            'linear-gradient(135deg, #007bff 0%, #0056b3 100%)',
            'linear-gradient(135deg, #6f42c1 0%, #563d7c 100%)',
            'linear-gradient(135deg, #e83e8c 0%, #d63384 100%)'
        ];
        
        categoryIcons.forEach((icon, index) => {
            icon.style.background = colors[index % colors.length];
        });
    });
</script>
@endsection