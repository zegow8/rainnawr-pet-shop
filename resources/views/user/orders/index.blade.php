@extends('layouts.app')

@section('content')
<div class="container py-4">
    <!-- Breadcrumb dengan animasi -->
    <nav aria-label="breadcrumb" class="mb-5 animate__animated animate__fadeInDown">
        <ol class="breadcrumb" style="
            background: linear-gradient(135deg, #f9f3f3 0%, #f0e6e6 100%);
            padding: 1rem 1.5rem;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(128, 0, 0, 0.1);
        ">
            <li class="breadcrumb-item">
                <a href="{{ route('user.dashboard') }}" class="text-maroon text-decoration-none fw-semibold">
                    <i class="bi bi-house-door me-2"></i>Dashboard
                </a>
            </li>
            <li class="breadcrumb-item active fw-bold" style="color: #800000;">
                <i class="bi bi-clock-history me-2"></i>Order History
            </li>
        </ol>
    </nav>

    <!-- Header dengan animasi -->
    <div class="row mb-5 animate__animated animate__fadeIn">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="fw-bold display-6" style="color: #800000; text-shadow: 2px 2px 4px rgba(0,0,0,0.1);">
                    <i class="bi bi-receipt me-3"></i>Order History
                </h1>
                @if($orders->count() > 0)
                <div class="total-summary animate__animated animate__pulse animate__delay-1s" style="
                    background: linear-gradient(135deg, #800000 0%, #a00000 100%);
                    padding: 1rem 1.5rem;
                    border-radius: 12px;
                    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3);
                    color: white;
                ">
                    <div class="text-center">
                        <p class="mb-1 small opacity-75">Total Spending</p>
                        <h3 class="fw-bold mb-0">Rp {{ number_format($orders->sum('total'), 0, ',', '.') }}</h3>
                        <p class="small mt-1 opacity-75">{{ $orders->total() }} pesanan</p>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Alert Notifikasi -->
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show animate__animated animate__slideInRight mb-5" role="alert" style="
        border-left: 5px solid #28a745;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(40, 167, 69, 0.2);
    ">
        <i class="bi bi-check-circle-fill me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <!-- Konten Utama -->
    @if($orders->count() > 0)
        <!-- Tabel Pesanan -->
        <div class="card border-0 animate__animated animate__fadeInUp mb-5" style="
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.25),
                        0 6px 12px rgba(128, 0, 0, 0.15);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        ">
            <div class="card-header py-4" style="
                background: linear-gradient(135deg, #800000 0%, #600000 100%);
                border-bottom: 3px solid #400000;
            ">
                <h3 class="mb-0 text-white fw-bold">
                    <i class="bi bi-list-check me-2"></i>Order List
                </h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead style="background: linear-gradient(to right, #f9f3f3, #f0e6e6);">
                            <tr>
                                <th class="py-3 px-4" style="border-bottom: 2px solid #800000; color: #800000;">
                                    <i class="bi bi-hash me-1"></i>Order #
                                </th>
                                <th class="py-3 px-4" style="border-bottom: 2px solid #800000; color: #800000;">
                                    <i class="bi bi-calendar-event me-1"></i>Date
                                </th>
                                <th class="py-3 px-4" style="border-bottom: 2px solid #800000; color: #800000;">
                                    <i class="bi bi-cash-stack me-1"></i>Total
                                </th>
                                <th class="py-3 px-4" style="border-bottom: 2px solid #800000; color: #800000;">
                                    <i class="bi bi-credit-card me-1"></i>Payment Method
                                </th>
                                <th class="py-3 px-4" style="border-bottom: 2px solid #800000; color: #800000;">
                                    <i class="bi bi-info-circle me-1"></i>Status
                                </th>
                                <th class="py-3 px-4" style="border-bottom: 2px solid #800000; color: #800000;">
                                    <i class="bi bi-gear me-1"></i>Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                            <tr class="order-row animate__animated animate__fadeIn" style="
                                transition: all 0.3s ease;
                                border-bottom: 1px solid #f0e6e6;
                            ">
                                <td class="py-3 px-4">
                                    <strong class="d-block" style="color: #800000;">{{ $order->order_number }}</strong>
                                    <span class="badge rounded-pill" style="background-color: #f0e6e6; color: #800000;">
                                        <i class="bi bi-box-seam me-1"></i>
                                        {{ $order->orderItems->count() }} items
                                    </span>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="fw-semibold">{{ $order->created_at->format('d/m/Y') }}</div>
                                    <div class="small text-muted">{{ $order->created_at->format('H:i') }}</div>
                                </td>
                                <td class="py-3 px-4 fw-bold" style="color: #800000;">
                                    Rp {{ number_format($order->total, 0, ',', '.') }}
                                </td>
                                <td class="py-3 px-4">
                                    @switch($order->payment_method)
                                        @case('shopeepay')
                                            <span class="badge rounded-pill py-2 px-3" style="
                                                background: linear-gradient(135deg, #ee4d2d 0%, #ff6b4a 100%);
                                                box-shadow: 0 2px 4px rgba(0,0,0,0.2);
                                            ">
                                                <i class="bi bi-phone me-1"></i>ShopeePay
                                            </span>
                                            @break
                                        @case('qris')
                                            <span class="badge rounded-pill py-2 px-3" style="
                                                background: linear-gradient(135deg, #00a86b 0%, #00c282 100%);
                                                box-shadow: 0 2px 4px rgba(0,0,0,0.2);
                                            ">
                                                <i class="bi bi-qr-code-scan me-1"></i>QRIS
                                            </span>
                                            @break
                                        @case('bank')
                                            <span class="badge rounded-pill py-2 px-3" style="
                                                background: linear-gradient(135deg, #0d6efd 0%, #3d8bfd 100%);
                                                box-shadow: 0 2px 4px rgba(0,0,0,0.2);
                                            ">
                                                <i class="bi bi-bank me-1"></i>Bank Transfer
                                            </span>
                                            @break
                                        @case('dana')
                                            <span class="badge rounded-pill py-2 px-3" style="
                                                background: linear-gradient(135deg, #108ee9 0%, #3aa8ff 100%);
                                                box-shadow: 0 2px 4px rgba(0,0,0,0.2);
                                            ">
                                                <i class="bi bi-wallet me-1"></i>DANA
                                            </span>
                                            @break
                                        @case('gopay')
                                            <span class="badge rounded-pill py-2 px-3" style="
                                                background: linear-gradient(135deg, #00a64f 0%, #00cc5c 100%);
                                                box-shadow: 0 2px 4px rgba(0,0,0,0.2);
                                            ">
                                                <i class="bi bi-phone me-1"></i>GOPAY
                                            </span>
                                            @break
                                        @case('ovo')
                                            <span class="badge rounded-pill py-2 px-3" style="
                                                background: linear-gradient(135deg, #4b0082 0%, #6a0dad 100%);
                                                box-shadow: 0 2px 4px rgba(0,0,0,0.2);
                                            ">
                                                <i class="bi bi-lightning me-1"></i>OVO
                                            </span>
                                            @break
                                        @default
                                            <span class="badge rounded-pill py-2 px-3" style="
                                                background: linear-gradient(135deg, #6c757d 0%, #868e96 100%);
                                                box-shadow: 0 2px 4px rgba(0,0,0,0.2);
                                            ">
                                                <i class="bi bi-arrow-left-right me-1"></i>Transfer Manual
                                            </span>
                                    @endswitch
                                </td>
                                <td class="py-3 px-4">
                                    @if($order->status == 'shipped')
                                        <span class="badge rounded-pill py-2 px-3" style="
                                            background: linear-gradient(135deg, #ffc107 0%, #ffd54f 100%);
                                            color: #000;
                                            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
                                        ">
                                            <i class="bi bi-truck me-1"></i>Shipped
                                        </span>
                                    @else
                                        <span class="badge rounded-pill py-2 px-3" style="
                                            background: linear-gradient(135deg, #198754 0%, #20c997 100%);
                                            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
                                        ">
                                            <i class="bi bi-check-circle me-1"></i>Delivered
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3 px-4">
                                    <a href="{{ route('user.orders.show', $order) }}" 
                                       class="btn btn-sm btn-detail rounded-pill px-4 py-2" 
                                       style="
                                            background: linear-gradient(135deg, #C3110C 0%, #C3110C 100%);
                                            border: none;
                                            box-shadow: 0 4px 8px rgba(128, 0, 0, 0.3);
                                            transition: all 0.3s ease;
                                       "
                                       onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 12px rgba(128, 0, 0, 0.4)'"
                                       onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 8px rgba(128, 0, 0, 0.3)'">
                                        <i class="bi bi-eye me-2"></i>View Detail
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer py-3" style="
                background: linear-gradient(to right, #f9f3f3, #f0e6e6);
                border-top: 2px solid #e6d6d6;
            ">
                {{ $orders->links('pagination::bootstrap-5') }}
            </div>
        </div>
    @else
        <!-- State Kosong -->
        <div class="text-center py-5 my-5 animate__animated animate__zoomIn" style="
            background: linear-gradient(135deg, #f9f3f3 0%, #f0e6e6 100%);
            border-radius: 20px;
            padding: 4rem 2rem;
            box-shadow: 0 12px 24px rgba(128, 0, 0, 0.1);
        ">
            <div class="empty-state-icon mb-4" style="
                width: 120px;
                height: 120px;
                margin: 0 auto;
                background: linear-gradient(135deg, #800000 0%, #a00000 100%);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                box-shadow: 0 8px 16px rgba(128, 0, 0, 0.2);
            ">
                <i class="bi bi-receipt" style="font-size: 3.5rem; color: white;"></i>
            </div>
            <h2 class="fw-bold mb-3" style="color: #800000;">No orders yet</h2>
            <p class="text-muted mb-4 fs-5">It looks like you haven't made any purchases here yet</p>
            <a href="{{ route('user.products.index') }}" class="btn btn-lg rounded-pill px-5 py-3" style="
                background: linear-gradient(135deg, #800000 0%, #a00000 100%);
                border: none;
                box-shadow: 0 6px 12px rgba(128, 0, 0, 0.3);
                transition: all 0.3s ease;
                font-weight: 600;
            "
            onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 8px 16px rgba(128, 0, 0, 0.4)'"
            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 6px 12px rgba(128, 0, 0, 0.3)'">
                <i class="bi bi-cart-plus me-2"></i>Start Shopping Now
            </a>
        </div>
    @endif
</div>

<style>
    @import url('https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css');
    
    body {
        background: linear-gradient(135deg, #f9f3f3 0%, #f5ebeb 50%, #f0e6e6 100%);
        min-height: 100vh;
    }
    
    .text-maroon {
        color: #800000 !important;
    }
    
    .order-row:hover {
        background-color: rgba(128, 0, 0, 0.05) !important;
        transform: translateX(4px);
    }
    
    .table-hover tbody tr:hover {
        background-color: rgba(128, 0, 0, 0.08);
    }
    
    .badge {
        font-weight: 500;
        letter-spacing: 0.3px;
    }
    
    .pagination .page-link {
        color: #800000;
        border: 1px solid #e6d6d6;
    }
    
    .pagination .page-item.active .page-link {
        background: linear-gradient(135deg, #800000 0%, #a00000 100%);
        border-color: #800000;
        box-shadow: 0 2px 4px rgba(128, 0, 0, 0.2);
    }
    
    .pagination .page-link:hover {
        background-color: #f0e6e6;
        color: #800000;
    }
    
    .card {
        animation: float 6s ease-in-out infinite;
    }
    
    @keyframes float {
        0%, 100% {
            transform: translateY(0px);
        }
        50% {
            transform: translateY(-10px);
        }
    }
</style>

@endsection