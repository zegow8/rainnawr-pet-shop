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
        animation: fadeIn 0.6s ease-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        flex-wrap: wrap;
        gap: 20px;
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
        animation: slideInRight 0.5s ease-out;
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
        animation: slideInRight 0.5s ease-out;
    }

    @keyframes slideInRight {
        from { opacity: 0; transform: translateX(-20px); }
        to { opacity: 1; transform: translateX(0); }
    }

    .dashboard-card {
        background: var(--text-light);
        border-radius: var(--border-radius);
        overflow: hidden;
        box-shadow: 0 10px 30px var(--shadow-strong);
        border: none;
        animation: slideInUp 0.6s ease-out backwards;
        animation-delay: 0.1s;
    }

    @keyframes slideInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .card-header {
        background: linear-gradient(135deg, var(--maroon-primary) 0%, var(--maroon-dark) 100%);
        color: var(--text-light);
        padding: 20px 25px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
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

    .orders-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        min-width: 1000px;
    }

    .orders-table thead {
        background: linear-gradient(135deg, #f8f9fa 0%, #f0f0f0 100%);
    }

    .orders-table th {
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

    .orders-table tbody tr {
        transition: var(--transition);
        border-bottom: 1px solid #eee;
        animation: fadeInRow 0.5s ease-out backwards;
    }

    @keyframes fadeInRow {
        from { opacity: 0; transform: translateX(-10px); }
        to { opacity: 1; transform: translateX(0); }
    }

    .orders-table tbody tr:nth-child(1) { animation-delay: 0.1s; }
    .orders-table tbody tr:nth-child(2) { animation-delay: 0.2s; }
    .orders-table tbody tr:nth-child(3) { animation-delay: 0.3s; }
    .orders-table tbody tr:nth-child(4) { animation-delay: 0.4s; }

    .orders-table tbody tr:hover {
        background-color: #fff5f5;
        transform: translateX(5px);
        box-shadow: 0 3px 15px var(--shadow-subtle);
    }

    .orders-table td {
        padding: 20px;
        border-bottom: 1px solid #eee;
        color: var(--text-dark);
        vertical-align: middle;
        transition: var(--transition);
    }

    .order-number {
        font-weight: 700;
        color: var(--maroon-dark);
        font-size: 1.1rem;
    }

    .order-items {
        font-size: 0.85rem;
        color: #6c757d;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .customer-info {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .customer-name {
        font-weight: 600;
        color: var(--maroon-dark);
    }

    .customer-email {
        font-size: 0.85rem;
        color: #6c757d;
    }

    .order-total {
        font-weight: 700;
        color: #28a745;
        font-size: 1.1rem;
    }

    .payment-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        display: inline-block;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .status-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .status-shipped {
        background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
        color: #212529;
    }

    .status-delivered {
        background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);
        color: white;
    }

    .order-date {
        color: #6c757d;
        font-size: 0.9rem;
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .order-date .time {
        font-size: 0.85rem;
        color: #adb5bd;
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

    .btn-detail {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        color: white;
    }

    .btn-detail:hover {
        transform: translateY(-3px) scale(1.1);
        box-shadow: 0 5px 15px rgba(0, 123, 255, 0.4);
        color: white;
    }

    .btn-deliver {
        background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);
        color: white;
        padding: 8px 16px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.85rem;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: var(--transition);
        box-shadow: 0 3px 8px rgba(40, 167, 69, 0.3);
        border: none;
        cursor: pointer;
    }

    .btn-deliver:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(40, 167, 69, 0.4);
        color: white;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #6c757d;
        animation: fadeIn 0.8s ease-out;
    }

    .empty-state-icon {
        font-size: 4rem;
        color: #dee2e6;
        margin-bottom: 20px;
        animation: bounce 2s infinite;
    }

    @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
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

    .pagination-container {
        padding: 20px;
        border-top: 1px solid #eee;
        display: flex;
        justify-content: center;
        background: #f8f9fa;
    }

    .page-link {
        color: var(--maroon-dark);
        border: 1px solid #dee2e6;
        padding: 8px 16px;
        margin: 0 4px;
        border-radius: 8px;
        transition: var(--transition);
        font-weight: 500;
    }

    .page-link:hover {
        background: linear-gradient(135deg, var(--maroon-primary) 0%, var(--maroon-dark) 100%);
        color: white;
        border-color: var(--maroon-primary);
        transform: translateY(-2px);
        box-shadow: 0 4px 8px var(--shadow-subtle);
    }

    .page-item.active .page-link {
        background: linear-gradient(135deg, var(--maroon-primary) 0%, var(--maroon-dark) 100%);
        border-color: var(--maroon-primary);
        color: white;
    }

    /* Filter Section */
    .filter-section {
        display: flex;
        gap: 15px;
        align-items: center;
        flex-wrap: wrap;
    }

    .filter-select {
        padding: 10px 15px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        background: white;
        font-size: 0.9rem;
        min-width: 150px;
        transition: var(--transition);
    }

    .filter-select:focus {
        border-color: var(--maroon-primary);
        outline: none;
    }

    /* Stats Cards */
    .order-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 25px;
        animation: fadeInUp 0.6s ease-out;
    }

    .stat-card {
        background: white;
        border-radius: var(--border-radius);
        padding: 20px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        display: flex;
        align-items: center;
        gap: 15px;
        transition: var(--transition);
        border-left: 5px solid var(--maroon-primary);
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px var(--shadow-subtle);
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
    }

    .stat-1 .stat-icon { background: linear-gradient(135deg, #007bff, #0056b3); }
    .stat-2 .stat-icon { background: linear-gradient(135deg, #28a745, #1e7e34); }
    .stat-3 .stat-icon { background: linear-gradient(135deg, #ffc107, #e0a800); }
    .stat-4 .stat-icon { background: linear-gradient(135deg, #17a2b8, #138496); }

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

    /* === MODAL CUSTOM STYLE (TANPA BLUR) === */
    .modal-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.7);
        z-index: 9999;
        animation: fadeIn 0.3s ease-out;
    }

    .modal-container {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: white;
        border-radius: var(--border-radius);
        box-shadow: 0 20px 60px rgba(0,0,0,0.5);
        max-width: 900px;
        width: 95%;
        max-height: 85vh;
        overflow-y: auto;
        z-index: 10000;
        animation: modalSlideIn 0.4s ease-out;
    }

    @keyframes modalSlideIn {
        from {
            opacity: 0;
            transform: translate(-50%, -60%);
        }
        to {
            opacity: 1;
            transform: translate(-50%, -50%);
        }
    }

    .modal-header-custom {
        background: linear-gradient(135deg, var(--maroon-primary) 0%, var(--maroon-dark) 100%);
        color: white;
        padding: 20px 25px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: var(--border-radius) var(--border-radius) 0 0;
        position: sticky;
        top: 0;
        z-index: 10;
    }

    .modal-title-custom {
        font-size: 1.5rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .btn-close-modal {
        position: absolute;
        top: 20px;
        right: 25px;
        background: none;
        border: none;
        color: white;
        font-size: 1.5rem;
        cursor: pointer;
        transition: var(--transition);
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .btn-close-modal:hover {
        background: rgba(255, 255, 255, 0.2);
        transform: rotate(90deg);
    }

    .modal-body-custom {
        padding: 25px;
    }

    .info-table {
        width: 100%;
        margin-bottom: 20px;
    }

    .info-table th {
        width: 30%;
        font-weight: 600;
        color: var(--maroon-dark);
        padding: 8px 0;
        vertical-align: top;
    }

    .info-table td {
        padding: 8px 0;
        color: #495057;
    }

    .items-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    .items-table th {
        background: linear-gradient(135deg, #f8f9fa 0%, #f0f0f0 100%);
        color: var(--maroon-dark);
        padding: 12px 15px;
        font-weight: 600;
        border-bottom: 2px solid var(--maroon-light);
    }

    .items-table td {
        padding: 12px 15px;
        border-bottom: 1px solid #eee;
    }

    .modal-footer-custom {
        padding: 20px 25px;
        border-top: 1px solid #eee;
        background: #f8f9fa;
        border-radius: 0 0 var(--border-radius) var(--border-radius);
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .maroon-container {
            padding: 15px;
        }
        
        .page-title {
            font-size: 1.7rem;
        }
        
        .card-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .filter-section {
            width: 100%;
            justify-content: flex-start;
        }
        
        .filter-select {
            min-width: 120px;
        }
        
        .table-container {
            padding: 15px;
        }
        
        .orders-table td, 
        .orders-table th {
            padding: 12px 15px;
        }
        
        .order-stats {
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
        
        .btn-deliver {
            padding: 6px 12px;
            font-size: 0.8rem;
        }
        
        /* Modal responsive */
        .modal-container {
            width: 98%;
            max-height: 90vh;
        }
    }

    @media (max-width: 576px) {
        .order-stats {
            grid-template-columns: 1fr;
        }
        
        .filter-section {
            flex-direction: column;
            align-items: stretch;
        }
        
        .filter-select {
            width: 100%;
        }
        
        .modal-container {
            width: 100%;
            height: 100vh;
            max-height: 100vh;
            border-radius: 0;
        }
        
        .modal-header-custom,
        .modal-body-custom,
        .modal-footer-custom {
            padding: 15px;
        }
    }
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="maroon-container">
    <!-- Header -->
    <div class="page-header">
        <h1 class="page-title">Manage Orders</h1>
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

    <!-- Order Stats -->
    <div class="order-stats">
        <div class="stat-card stat-1">
            <div class="stat-icon">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <div class="stat-info">
                <h4>{{ $orders->total() }}</h4>
                <p>Total Orders</p>
            </div>
        </div>
        
        <div class="stat-card stat-2">
            <div class="stat-icon">
                <i class="fas fa-truck"></i>
            </div>
            <div class="stat-info">
                <h4>{{ $orders->where('status', 'shipped')->count() }}</h4>
                <p>Shipped</p>
            </div>
        </div>
        
        <div class="stat-card stat-3">
            <div class="stat-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-info">
                <h4>{{ $orders->where('status', 'delivered')->count() }}</h4>
                <p>Delivered</p>
            </div>
        </div>
        
        <div class="stat-card stat-4">
            <div class="stat-icon">
                <i class="fas fa-money-bill-wave"></i>
            </div>
            <div class="stat-info">
                <h4>Rp {{ number_format($orders->sum('total'), 0, ',', '.') }}</h4>
                <p>Total Revenue</p>
            </div>
        </div>
    </div>

    <!-- Orders Table -->
    <div class="dashboard-card">
        <div class="card-header">
            <h3>
                <i class="fas fa-receipt"></i>
                Order List
            </h3>
            
            <div class="filter-section">
                <select class="filter-select" id="statusFilter">
                    <option value="">All Status</option>
                    <option value="shipped">Shipped</option>
                    <option value="delivered">Delivered</option>
                </select>
                
                <select class="filter-select" id="paymentFilter">
                    <option value="">All Payment Methods</option>
                    <option value="shopeepay">ShopeePay</option>
                    <option value="qris">QRIS</option>
                    <option value="bank">Bank</option>
                    <option value="dana">DANA</option>
                    <option value="gopay">GOPAY</option>
                    <option value="ovo">OVO</option>
                </select>
            </div>
        </div>
        
        <div class="card-body">
            @if($orders->count() > 0)
                <div class="table-container">
                    <table class="orders-table">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Customer</th>
                                <th>Total</th>
                                <th>Payment Method</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                            <tr class="order-row" 
                                data-status="{{ $order->status }}"
                                data-payment="{{ $order->payment_method }}"
                                data-order-id="{{ $order->id }}">
                                <td>
                                    <div class="order-number">{{ $order->order_number }}</div>
                                    <div class="order-items">
                                        <i class="fas fa-box"></i>
                                        {{ $order->orderItems->count() }} item
                                    </div>
                                </td>
                                <td>
                                    <div class="customer-info">
                                        <span class="customer-name">{{ $order->customer_name }}</span>
                                        <span class="customer-email">{{ $order->user->email }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="order-total">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                                </td>
                                <td>
                                    @php
                                        $paymentColors = [
                                            'shopeepay' => ['background' => 'linear-gradient(135deg, #ee2a24, #d81b17)', 'color' => 'white'],
                                            'qris' => ['background' => 'linear-gradient(135deg, #28a745, #1e7e34)', 'color' => 'white'],
                                            'bank' => ['background' => 'linear-gradient(135deg, #007bff, #0056b3)', 'color' => 'white'],
                                            'dana' => ['background' => 'linear-gradient(135deg, #ffc107, #e0a800)', 'color' => '#212529'],
                                            'gopay' => ['background' => 'linear-gradient(135deg, #00a8e0, #0088b3)', 'color' => 'white'],
                                            'ovo' => ['background' => 'linear-gradient(135deg, #6f42c1, #563d7c)', 'color' => 'white']
                                        ];
                                        $paymentConfig = $paymentColors[$order->payment_method] ?? ['background' => 'linear-gradient(135deg, #6c757d, #495057)', 'color' => 'white'];
                                    @endphp
                                    <span class="payment-badge" style="background: {{ $paymentConfig['background'] }}; color: {{ $paymentConfig['color'] }};">
                                        @if($order->payment_method == 'shopeepay')
                                            <i class="fas fa-mobile-alt me-1"></i> ShopeePay
                                        @elseif($order->payment_method == 'qris')
                                            <i class="fas fa-qrcode me-1"></i> QRIS
                                        @elseif($order->payment_method == 'bank')
                                            <i class="fas fa-university me-1"></i> Bank
                                        @elseif($order->payment_method == 'dana')
                                            <i class="fas fa-wallet me-1"></i> DANA
                                        @elseif($order->payment_method == 'gopay')
                                            <i class="fas fa-bolt me-1"></i> GOPAY
                                        @elseif($order->payment_method == 'ovo')
                                            <i class="fas fa-mobile-alt me-1"></i> OVO
                                        @else
                                            <i class="fas fa-exchange-alt me-1"></i> Transfer
                                        @endif
                                    </span>
                                </td>
                                <td>
                                    @if($order->status == 'shipped')
                                        <span class="status-badge status-shipped">
                                            <i class="fas fa-truck"></i> Shipped
                                        </span>
                                    @else
                                        <span class="status-badge status-delivered">
                                            <i class="fas fa-check-circle"></i> Delivered
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <div class="order-date">
                                        {{ $order->created_at->format('d/m/Y') }}
                                        <span class="time">{{ $order->created_at->format('H:i') }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-action btn-detail" 
                                                onclick="showOrderDetail({{ $order->id }})"
                                                title="Lihat Detail">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        
                                        @if($order->status == 'shipped')
                                            <form action="{{ route('admin.orders.deliver', $order) }}" 
                                                  method="POST" class="d-inline">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="btn-deliver"
                                                        onclick="return confirm('Tandai pesanan #{{ $order->order_number }} sebagai delivered?')"
                                                        title="Tandai sebagai Sampai">
                                                    <i class="fas fa-check"></i> Mark as Delivered
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <div class="pagination-container">
                    {{ $orders->links() }}
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <h4>No Orders Yet</h4>
                    <p>No orders have been placed yet. Any orders from customers will appear here once they have completed the checkout process.</p>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Order Detail Modals (HIDDEN - akan ditampilkan via JavaScript) -->
@foreach($orders as $order)
<div class="modal-overlay" id="modalOverlay{{ $order->id }}" onclick="closeOrderDetail({{ $order->id }})">
    <div class="modal-container" onclick="event.stopPropagation()">
        <div class="modal-header-custom">
            <h5 class="modal-title-custom">
                <i class="fas fa-file-invoice"></i>
                Order Details    #{{ $order->order_number }}
            </h5>
            <button type="button" class="btn-close-modal" onclick="closeOrderDetail({{ $order->id }})">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="modal-body-custom">
            <div class="row mb-4">
                <div class="col-md-6">
                    <h6 class="mb-3" style="color: var(--maroon-dark);">
                        <i class="fas fa-user me-2"></i>
                       Customer Information
                    </h6>
                    <table class="info-table">
                        <tr>
                            <th>Name:</th>
                            <td>{{ $order->customer_name }}</td>
                        </tr>
                        <tr>
                            <th>Email:</th>
                            <td>{{ $order->user->email }}</td>
                        </tr>
                        <tr>
                            <th>Phone Number:</th>
                            <td>{{ $order->phone }}</td>
                        </tr>
                        <tr>
                            <th>Address:</th>
                            <td style="white-space: pre-line;">{{ $order->address }}</td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <h6 class="mb-3" style="color: var(--maroon-dark);">
                        <i class="fas fa-info-circle me-2"></i>
                        Order Information
                    </h6>
                    <table class="info-table">
                        <tr>
                            <th>Status:</th>
                            <td>
                                @if($order->status == 'shipped')
                                    <span class="status-badge status-shipped">
                                        <i class="fas fa-truck"></i> Shipped
                                    </span>
                                @else
                                    <span class="status-badge status-delivered">
                                        <i class="fas fa-check-circle"></i> Delivered
                                    </span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Payment Method:</th>
                            <td>
                                @php
                                    $modalPaymentColors = [
                                        'shopeepay' => '#ee2a24',
                                        'qris' => '#28a745',
                                        'bank' => '#007bff',
                                        'dana' => '#ffc107',
                                        'gopay' => '#00a8e0',
                                        'ovo' => '#6f42c1'
                                    ];
                                    $modalColor = $modalPaymentColors[$order->payment_method] ?? '#6c757d';
                                    $modalTextColor = $order->payment_method == 'dana' ? '#212529' : 'white';
                                @endphp
                                <span class="payment-badge" style="background: {{ $modalColor }}; color: {{ $modalTextColor }};">
                                    {{ strtoupper($order->payment_method) }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Total:</th>
                            <td class="fw-bold" style="color: #28a745; font-size: 1.1rem;">
                                Rp {{ number_format($order->total, 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr>
                            <th>Date:</th>
                            <td>{{ $order->created_at->format('d F Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
            
            <h6 class="mb-3" style="color: var(--maroon-dark);">
                <i class="fas fa-boxes me-2"></i>
                Order Items
            </h6>
            <div class="table-responsive">
                <table class="items-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->orderItems as $item)
                        <tr>
                            <td>
                                <div style="font-weight: 500;">{{ $item->product->name }}</div>
                                <small style="color: #6c757d;">
                                    {{ $item->product->category->name ?? '-' }}
                                </small>
                            </td>
                            <td>Rp {{ number_format($item->price_at_order, 0, ',', '.') }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td style="font-weight: 600;">
                                Rp {{ number_format($item->price_at_order * $item->quantity, 0, ',', '.') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr style="background: #f8f9fa;">
                            <td colspan="3" class="text-end fw-bold" style="padding: 15px;">Total:</td>
                            <td class="fw-bold" style="font-size: 1.1rem; color: #28a745; padding: 15px;">
                                Rp {{ number_format($order->total, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        <div class="modal-footer-custom">
            @if($order->status == 'shipped')
                <form action="{{ route('admin.orders.deliver', $order) }}" 
                      method="POST" class="me-auto">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="btn-deliver"
                            onclick="return confirm('Mark order #{{ $order->order_number }} as delivered?')">
                        <i class="fas fa-check-circle me-2"></i>
                        Mark as Delivered   
                    </button>
                </form>
            @endif
            <button type="button" class="btn btn-secondary" onclick="closeOrderDetail({{ $order->id }})">
                <i class="fas fa-times me-2"></i>
                Close
            </button>
        </div>
    </div>
</div>
@endforeach

<script>
// Function untuk buka modal detail pesanan
function showOrderDetail(orderId) {
    const modal = document.getElementById('modalOverlay' + orderId);
    if (modal) {
        modal.style.display = 'block';
        document.body.style.overflow = 'hidden'; // Prevent background scrolling
    }
}

// Function untuk tutup modal detail pesanan
function closeOrderDetail(orderId) {
    const modal = document.getElementById('modalOverlay' + orderId);
    if (modal) {
        modal.style.display = 'none';
        document.body.style.overflow = 'auto'; // Allow background scrolling
    }
}

// Tutup modal jika tekan ESC key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        // Tutup semua modal yang terbuka
        const modals = document.querySelectorAll('.modal-overlay');
        modals.forEach(modal => {
            if (modal.style.display === 'block') {
                modal.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        });
    }
});

// Filter functionality
document.addEventListener('DOMContentLoaded', function() {
    const statusFilter = document.getElementById('statusFilter');
    const paymentFilter = document.getElementById('paymentFilter');
    const orderRows = document.querySelectorAll('.order-row');
    
    function applyFilters() {
        const selectedStatus = statusFilter.value;
        const selectedPayment = paymentFilter.value;
        
        orderRows.forEach(row => {
            const status = row.getAttribute('data-status');
            const payment = row.getAttribute('data-payment');
            
            let showRow = true;
            
            if (selectedStatus && status !== selectedStatus) {
                showRow = false;
            }
            
            if (selectedPayment && payment !== selectedPayment) {
                showRow = false;
            }
            
            if (showRow) {
                row.style.display = '';
                row.style.animation = 'fadeInRow 0.3s ease-out';
            } else {
                row.style.display = 'none';
            }
        });
    }
    
    statusFilter.addEventListener('change', applyFilters);
    paymentFilter.addEventListener('change', applyFilters);

    // Table row animations
    const rows = document.querySelectorAll('.orders-table tbody tr');
    rows.forEach((row, index) => {
        row.style.animationDelay = `${index * 0.05}s`;
    });

    // Hover effects for table rows
    rows.forEach(row => {
        row.addEventListener('mouseenter', function() {
            this.style.transform = 'translateX(5px)';
        });
        
        row.addEventListener('mouseleave', function() {
            this.style.transform = 'translateX(0)';
        });
    });

    // Auto-focus search on filter change
    document.querySelectorAll('.filter-select').forEach(select => {
        select.addEventListener('change', function() {
            this.style.borderColor = 'var(--maroon-primary)';
            setTimeout(() => {
                this.style.borderColor = '';
            }, 1000);
        });
    });
});
</script>
@endsection