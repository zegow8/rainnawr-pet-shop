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
        animation: fadeIn 0.8s ease-out;
        padding: 20px;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .page-header {
        background: linear-gradient(135deg, var(--maroon-primary) 0%, var(--maroon-dark) 100%);
        color: var(--text-light);
        padding: 25px 30px;
        border-radius: var(--border-radius);
        margin-bottom: 30px;
        box-shadow: 0 10px 25px var(--shadow-strong);
        position: relative;
        overflow: hidden;
        animation: slideInDown 0.6s ease-out;
    }

    @keyframes slideInDown {
        from { opacity: 0; transform: translateY(-30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .page-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #ffd166, var(--maroon-light));
    }

    .page-header h1 {
        font-size: 2.2rem;
        font-weight: 700;
        margin-bottom: 8px;
        letter-spacing: 0.5px;
    }

    .page-header p {
        font-size: 1rem;
        opacity: 0.9;
        max-width: 600px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 25px;
        margin-bottom: 40px;
    }

    .stat-card {
        background: var(--text-light);
        border-radius: var(--border-radius);
        padding: 25px;
        box-shadow: 0 8px 20px var(--shadow-strong);
        transition: var(--transition);
        position: relative;
        overflow: hidden;
        animation: cardPop 0.5s ease-out backwards;
    }

    .stat-card:nth-child(1) { animation-delay: 0.1s; }
    .stat-card:nth-child(2) { animation-delay: 0.2s; }
    .stat-card:nth-child(3) { animation-delay: 0.3s; }
    .stat-card:nth-child(4) { animation-delay: 0.4s; }

    @keyframes cardPop {
        from { opacity: 0; transform: scale(0.9); }
        to { opacity: 1; transform: scale(1); }
    }

    .stat-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 30px var(--shadow-strong);
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 6px;
        height: 100%;
    }

    .stat-card:nth-child(1)::before { background: linear-gradient(to bottom, #007bff, #0056b3); }
    .stat-card:nth-child(2)::before { background: linear-gradient(to bottom, #28a745, #1e7e34); }
    .stat-card:nth-child(3)::before { background: linear-gradient(to bottom, #ffc107, #e0a800); }
    .stat-card:nth-child(4)::before { background: linear-gradient(to bottom, #17a2b8, #138496); }

    .stat-icon {
        font-size: 2.5rem;
        margin-bottom: 15px;
        opacity: 0.9;
    }

    .stat-card:nth-child(1) .stat-icon { color: #007bff; }
    .stat-card:nth-child(2) .stat-icon { color: #28a745; }
    .stat-card:nth-child(3) .stat-icon { color: #ffc107; }
    .stat-card:nth-child(4) .stat-icon { color: #17a2b8; }

    .stat-title {
        font-size: 0.95rem;
        color: #666;
        margin-bottom: 10px;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .stat-value {
        font-size: 2.2rem;
        font-weight: 700;
        color: var(--text-dark);
        line-height: 1;
    }

    .content-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(500px, 1fr));
        gap: 30px;
        margin-bottom: 30px;
    }

    @media (max-width: 1100px) {
        .content-grid {
            grid-template-columns: 1fr;
        }
    }

    .section-card {
        background: var(--text-light);
        border-radius: var(--border-radius);
        overflow: hidden;
        box-shadow: 0 8px 20px var(--shadow-strong);
        transition: var(--transition);
        animation: slideInUp 0.6s ease-out backwards;
    }

    .section-card:nth-child(1) { animation-delay: 0.2s; }
    .section-card:nth-child(2) { animation-delay: 0.3s; }

    @keyframes slideInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .section-card:hover {
        box-shadow: 0 12px 30px var(--shadow-strong);
    }

    .card-header {
        background: linear-gradient(135deg, var(--maroon-primary) 0%, var(--maroon-dark) 100%);
        color: var(--text-light);
        padding: 20px 25px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .card-header h3 {
        font-size: 1.3rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .card-body {
        padding: 25px;
    }

    .table-container {
        overflow-x: auto;
        border-radius: 8px;
        border: 1px solid #eee;
    }

    .styled-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 600px;
    }

    .styled-table thead {
        background-color: var(--maroon-bg);
    }

    .styled-table th {
        padding: 15px 20px;
        text-align: left;
        font-weight: 600;
        color: var(--maroon-dark);
        border-bottom: 2px solid var(--maroon-light);
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
    }

    .styled-table td {
        padding: 15px 20px;
        border-bottom: 1px solid #eee;
        color: var(--text-dark);
        transition: var(--transition);
    }

    .styled-table tbody tr:hover td {
        background-color: #fff5f5;
    }

    .badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        letter-spacing: 0.3px;
    }

    .badge-danger {
        background-color: #dc3545;
        color: white;
    }

    .badge-warning {
        background-color: #ffc107;
        color: #212529;
    }

    .badge-success {
        background-color: #28a745;
        color: white;
    }

    .empty-state {
        text-align: center;
        padding: 40px 20px;
        color: #888;
    }

    .empty-state i {
        font-size: 3rem;
        margin-bottom: 15px;
        opacity: 0.5;
    }

    .empty-state p {
        font-size: 1.1rem;
    }

    .recent-orders-section {
        background: var(--text-light);
        border-radius: var(--border-radius);
        overflow: hidden;
        box-shadow: 0 8px 20px var(--shadow-strong);
        margin-bottom: 40px;
        animation: slideInUp 0.8s ease-out backwards;
        animation-delay: 0.4s;
    }

    .order-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .order-status.shipped::before {
        content: '';
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background-color: #ffc107;
    }

    .order-status.completed::before {
        content: '';
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background-color: #28a745;
    }

    .footer-note {
        text-align: center;
        padding: 20px;
        color: #666;
        font-size: 0.9rem;
        border-top: 1px solid #eee;
        margin-top: 20px;
    }

    .footer-note a {
        color: var(--maroon-primary);
        text-decoration: none;
        font-weight: 600;
    }

    .footer-note a:hover {
        text-decoration: underline;
    }

    /* Animations for table rows */
    @keyframes fadeInRow {
        from { opacity: 0; transform: translateX(-10px); }
        to { opacity: 1; transform: translateX(0); }
    }

    .styled-table tbody tr {
        animation: fadeInRow 0.5s ease-out backwards;
    }

    .styled-table tbody tr:nth-child(1) { animation-delay: 0.1s; }
    .styled-table tbody tr:nth-child(2) { animation-delay: 0.2s; }
    .styled-table tbody tr:nth-child(3) { animation-delay: 0.3s; }
    .styled-table tbody tr:nth-child(4) { animation-delay: 0.4s; }
    .styled-table tbody tr:nth-child(5) { animation-delay: 0.5s; }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }
        
        .content-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }
        
        .page-header h1 {
            font-size: 1.8rem;
        }
        
        .stat-value {
            font-size: 1.8rem;
        }
        
        .card-body {
            padding: 20px;
        }
    }
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<div class="maroon-container">
    <!-- Header -->
    <header class="page-header">
        <h1><i class="fas fa-paw"></i> Admin Dashboard - Rainnawr Pet Shop</h1>
        <p>Welcome back! Here’s an overview of your store’s activity.</p>
    </header>

    <!-- Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-box"></i>
            </div>
            <div class="stat-title">Total Products</div>
            <div class="stat-value">{{ $totalProducts }}</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-title">Total Users</div>
            <div class="stat-value">{{ $totalUsers }}</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <div class="stat-title">Total Orders</div>
            <div class="stat-value">{{ $totalOrders }}</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-money-bill-wave"></i>
            </div>
            <div class="stat-title">Total Revenue</div>
            <div class="stat-value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
        </div>
    </div>

    <!-- Content Grid -->
    <div class="content-grid">
        <!-- Low Stock Products -->
        <div class="section-card">
            <div class="card-header">
                <h3><i class="fas fa-exclamation-triangle"></i> Low Stock Products (< 10)</h3>
            </div>
            <div class="card-body">
                @if($lowStockProducts->count() > 0)
                    <div class="table-container">
                        <table class="styled-table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Stock</th>
                                    <th>Price</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($lowStockProducts as $product)
                                <tr>
                                    <td>{{ $product->name }}</td>
                                    <td>
                                        <span class="badge badge-danger">{{ $product->stock }}</span>
                                    </td>
                                    <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="empty-state">
                        <i class="fas fa-check-circle"></i>
                        <p>No products with low stock.</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Recent Users -->
        <div class="section-card">
            <div class="card-header">
                <h3><i class="fas fa-user-plus"></i> Recent Users</h3>
            </div>
            <div class="card-body">
                @if($recentUsers->count() > 0)
                    <div class="table-container">
                        <table class="styled-table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Joined</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentUsers as $user)
                                <tr>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->created_at->format('d/m/Y') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="empty-state">
                        <i class="fas fa-user-slash"></i>
                        <p>No registered users yet.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="recent-orders-section">
        <div class="card-header">
            <h3><i class="fas fa-receipt"></i> Recent Orders</h3>
        </div>
        <div class="card-body">
            @if($recentOrders->count() > 0)
                <div class="table-container">
                    <table class="styled-table">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Customer</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentOrders as $order)
                            <tr>
                                <td>{{ $order->order_number }}</td>
                                <td>{{ $order->customer_name }}</td>
                                <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                <td>
                                    @if($order->status == 'shipped')
                                        <span class="order-status shipped">Shipped</span>
                                    @else
                                        <span class="order-status completed">Delivered</span>
                                    @endif
                                </td>
                                <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state">
                    <i class="fas fa-shopping-cart"></i>
                    <p>No recent orders.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Footer -->
    <div class="footer-note">
        <p>Rainnawr Pet Shop – Admin Dashboard • Last updated: {{ now()->format('d/m/Y H:i') }} •</p>
    </div>
</div>

<script>
    // Tambahkan efek hover yang lebih smooth
    document.addEventListener('DOMContentLoaded', function() {
        // Efek untuk stat cards
        const statCards = document.querySelectorAll('.stat-card');
        statCards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-8px)';
            });
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });

        // Efek untuk table rows
        const tableRows = document.querySelectorAll('.styled-table tbody tr');
        tableRows.forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.style.backgroundColor = '#fff5f5';
            });
            row.addEventListener('mouseleave', function() {
                this.style.backgroundColor = '';
            });
        });

        // Animasi untuk konten yang masuk
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe untuk section cards
        const sectionCards = document.querySelectorAll('.section-card, .recent-orders-section');
        sectionCards.forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(card);
        });
    });
</script>
@endsection