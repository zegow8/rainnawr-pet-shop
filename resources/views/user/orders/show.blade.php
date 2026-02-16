@extends('layouts.app')

@section('content')
<div class="container py-4">
    <!-- Breadcrumb dengan animasi -->
    <nav aria-label="breadcrumb" class="mb-5 animate__animated animate__fadeInDown">
        <ol class="breadcrumb" style="
            background: linear-gradient(135deg, #f9f3f3 0%, #f0e6e6 100%);
            padding: 1rem 1.5rem;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(128, 0, 0, 0.15);
            border-left: 4px solid #800000;
        ">
            <li class="breadcrumb-item">
                <a href="{{ route('user.orders.index') }}" class="text-maroon text-decoration-none fw-semibold">
                    <i class="bi bi-arrow-left me-2"></i>Back to Order History
                </a>
            </li>
            <li class="breadcrumb-item active fw-bold" style="color: #800000;">
                <i class="bi bi-receipt me-2"></i>Order #{{ $order->order_number }}
            </li>
        </ol>
    </nav>

    <!-- Header dengan status badge -->
    <div class="row mb-5 animate__animated animate__fadeIn">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h1 class="fw-bold display-6 mb-2" style="color: #800000; text-shadow: 2px 2px 4px rgba(0,0,0,0.1);">
                        <i class="bi bi-clipboard-data me-3"></i>Order Details
                    </h1>
                    <p class="text-muted mb-0">
                        <i class="bi bi-calendar3 me-1"></i>
                        {{ $order->created_at->format('d F Y • H:i') }}
                    </p>
                </div>
                <div class="status-badge animate__animated animate__pulse">
                    @if($order->status == 'shipped')
                        <span class="badge rounded-pill py-3 px-4" style="
                            background: linear-gradient(135deg, #ffc107 0%, #ffd54f 100%);
                            color: #000;
                            font-size: 1.1rem;
                            box-shadow: 0 6px 12px rgba(255, 193, 7, 0.3);
                            border: 2px solid #ffb300;
                        ">
                            <i class="bi bi-truck me-2"></i>Shipped
                        </span>
                    @else
                        <span class="badge rounded-pill py-3 px-4" style="
                            background: linear-gradient(135deg, #198754 0%, #20c997 100%);
                            font-size: 1.1rem;
                            box-shadow: 0 6px 12px rgba(25, 135, 84, 0.3);
                            border: 2px solid #157347;
                        ">
                            <i class="bi bi-check-circle me-2"></i>Delivered
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Informasi Pesanan & Pengiriman -->
    <div class="row mb-5 animate__animated animate__fadeInUp">
        <!-- Informasi Pesanan -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 h-100" style="
                border-radius: 16px;
                overflow: hidden;
                box-shadow: 0 12px 24px rgba(0, 0, 0, 0.2),
                            0 4px 8px rgba(128, 0, 0, 0.1);
                transition: transform 0.3s ease;
            " onmouseover="this.style.transform='translateY(-5px)'" 
            onmouseout="this.style.transform='translateY(0)'">
                <div class="card-header py-3" style="
                    background: linear-gradient(135deg, #800000 0%, #600000 100%);
                    border-bottom: 3px solid #400000;
                ">
                    <h5 class="mb-0 text-white fw-bold">
                        <i class="bi bi-info-circle me-2"></i>Order Information
                    </h5>
                </div>
                <div class="card-body p-4">
                    <table class="table table-borderless mb-0">
                        <tr>
                            <th style="width: 40%; color: #800000;" class="py-2">
                                <i class="bi bi-hash me-2"></i>Order #
                            </th>
                            <td class="py-2 fw-semibold">{{ $order->order_number }}</td>
                        </tr>
                        <tr>
                            <th style="color: #800000;" class="py-2">
                                <i class="bi bi-calendar-event me-2"></i>Date
                            </th>
                            <td class="py-2">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th style="color: #800000;" class="py-2">
                                <i class="bi bi-cash-stack me-2"></i>Total
                            </th>
                            <td class="py-2 fw-bold fs-5" style="color: #800000;">
                                Rp {{ number_format($order->total, 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr>
                            <th style="color: #800000;" class="py-2">
                                <i class="bi bi-credit-card me-2"></i>Payment Method
                            </th>
                            <td class="py-2">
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
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <!-- Informasi Pengiriman -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 h-100" style="
                border-radius: 16px;
                overflow: hidden;
                box-shadow: 0 12px 24px rgba(0, 0, 0, 0.2),
                            0 4px 8px rgba(128, 0, 0, 0.1);
                transition: transform 0.3s ease;
            " onmouseover="this.style.transform='translateY(-5px)'" 
            onmouseout="this.style.transform='translateY(0)'">
                <div class="card-header py-3" style="
                    background: linear-gradient(135deg, #800000 0%, #600000 100%);
                    border-bottom: 3px solid #400000;
                ">
                    <h5 class="mb-0 text-white fw-bold">
                        <i class="bi bi-truck me-2"></i>Delivery Information
                    </h5>
                </div>
                <div class="card-body p-4">
                    <table class="table table-borderless mb-0">
                        <tr>
                            <th style="width: 40%; color: #800000;" class="py-2">
                                <i class="bi bi-person me-2"></i>Name
                            </th>
                            <td class="py-2 fw-semibold">{{ $order->customer_name }}</td>
                        </tr>
                        <tr>
                            <th style="color: #800000;" class="py-2">
                                <i class="bi bi-telephone me-2"></i>Phone
                            </th>
                            <td class="py-2">{{ $order->phone }}</td>
                        </tr>
                        <tr>
                            <th style="color: #800000;" class="py-2">
                                <i class="bi bi-geo-alt me-2"></i>Address
                            </th>
                            <td class="py-2">
                                <div style="
                                    background: #f8f9fa;
                                    padding: 10px;
                                    border-radius: 8px;
                                    border-left: 3px solid #800000;
                                ">
                                    {{ $order->address }}
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th style="color: #800000;" class="py-2">
                                <i class="bi bi-info-circle me-2"></i>Status
                            </th>
                            <td class="py-2">
                                @if($order->status == 'shipped')
                                    <span class="fw-semibold" style="color: #ffc107;">
                                        <i class="bi bi-truck me-1"></i>Shipped
                                    </span>
                                @else
                                    <span class="fw-semibold" style="color: #198754;">
                                        <i class="bi bi-check-circle me-1"></i>Delivered
                                    </span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Item Pesanan -->
    <div class="card border-0 mb-5 animate__animated animate__fadeInUp" style="
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.25),
                    0 6px 12px rgba(128, 0, 0, 0.15);
        animation: float 6s ease-in-out infinite;
    ">
        <div class="card-header py-3" style="
            background: linear-gradient(135deg, #800000 0%, #600000 100%);
            border-bottom: 3px solid #400000;
        ">
            <h5 class="mb-0 text-white fw-bold">
                <i class="bi bi-cart-check me-2"></i>Order Items
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead style="background: linear-gradient(to right, #f9f3f3, #f0e6e6);">
                        <tr>
                            <th class="py-3 px-4" style="border-bottom: 2px solid #800000; color: #800000;">
                                <i class="bi bi-box me-1"></i>Product
                            </th>
                            <th class="py-3 px-4" style="border-bottom: 2px solid #800000; color: #800000;">
                                <i class="bi bi-tag me-1"></i>Price
                            </th>
                            <th class="py-3 px-4" style="border-bottom: 2px solid #800000; color: #800000;">
                                <i class="bi bi-123 me-1"></i>Quantity
                            </th>
                            <th class="py-3 px-4" style="border-bottom: 2px solid #800000; color: #800000;">
                                <i class="bi bi-calculator me-1"></i>Subtotal
                            </th>
                            <th class="py-3 px-4" style="border-bottom: 2px solid #800000; color: #800000;">
                                <i class="bi bi-star me-1"></i>Rating
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->orderItems as $item)
                        <tr class="item-row animate__animated animate__fadeIn" style="
                            transition: all 0.3s ease;
                            border-bottom: 1px solid #f0e6e6;
                        ">
                            <td class="py-3 px-4">
                                <div class="d-flex align-items-center">
                                    @if($item->product->image)
                                        <div class="product-image me-3" style="
                                            width: 70px;
                                            height: 70px;
                                            border-radius: 10px;
                                            overflow: hidden;
                                            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
                                            border: 2px solid #f0e6e6;
                                        ">
                                            <img src="{{ asset('storage/' . $item->product->image) }}" 
                                                 class="w-100 h-100" 
                                                 style="object-fit: cover;"
                                                 onerror="this.src='https://via.placeholder.com/70?text=Produk'">
                                        </div>
                                    @endif
                                    <div>
                                        <h6 class="mb-1 fw-semibold" style="color: #800000;">
                                            {{ $item->product->name }}
                                        </h6>
                                        <span class="badge" style="
                                            background: #f0e6e6;
                                            color: #800000;
                                            font-weight: 500;
                                            padding: 4px 10px;
                                            border-radius: 6px;
                                        ">
                                            <i class="bi bi-grid-1x2 me-1"></i>
                                            {{ $item->product->category->name }}
                                        </span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-4 fw-semibold">
                                Rp {{ number_format($item->price_at_order, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-4">
                                <span class="badge rounded-pill py-2 px-3" style="
                                    background: linear-gradient(135deg, #800000 0%, #a00000 100%);
                                    color: white;
                                    font-size: 0.9rem;
                                ">
                                    {{ $item->quantity }}
                                </span>
                            </td>
                            <td class="py-3 px-4 fw-bold" style="color: #800000; font-size: 1.1rem;">
                                Rp {{ number_format($item->price_at_order * $item->quantity, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-4">
                                @if($order->status == 'delivered')
                                    @php
                                        $userRating = $item->product->ratings()
                                            ->where('user_id', auth()->id())
                                            ->where('order_id', $order->id)
                                            ->first();
                                    @endphp
                                    
                                    @if($userRating)
                                        <div class="rating-display">
                                            <div class="stars mb-1">
                                                @for($i = 1; $i <= 5; $i++)
                                                    @if($i <= $userRating->rating)
                                                        <i class="bi bi-star-fill text-warning"></i>
                                                    @else
                                                        <i class="bi bi-star text-warning"></i>
                                                    @endif
                                                @endfor
                                            </div>
                                            <small class="text-muted d-block" style="font-size: 0.8rem;">
                                                You gave {{ $userRating->rating }} stars
                                            </small>
                                        </div>
                                    @else
                                        <div class="rating-input" id="rating-input-{{ $item->product_id }}" data-product-id="{{ $item->product_id }}">
                                            <div class="stars mb-2">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <i class="bi bi-star star" data-value="{{ $i }}" 
                                                       data-product-id="{{ $item->product_id }}"
                                                       style="
                                                            cursor: pointer; 
                                                            font-size: 1.3rem;
                                                            margin-right: 2px;
                                                            color: #dee2e6;
                                                            transition: all 0.2s ease;
                                                       ">
                                                    </i>
                                                @endfor
                                            </div>
                                            <button class="btn btn-sm submit-rating" 
                                                    data-product-id="{{ $item->product_id }}"
                                                    style="
                                                        display: none;
                                                        background: linear-gradient(135deg, #800000 0%, #a00000 100%);
                                                        color: white;
                                                        border: none;
                                                        border-radius: 8px;
                                                        padding: 5px 15px;
                                                        font-size: 0.85rem;
                                                        box-shadow: 0 3px 6px rgba(128, 0, 0, 0.2);
                                                        transition: all 0.3s ease;
                                                    ">
                                                <i class="bi bi-check"></i> Submit Rating
                                            </button>
                                        </div>
                                    @endif
                                @else
                                    <span class="text-muted small">
                                        <i class="bi bi-clock-history me-1"></i>
                                        Rating is available after the order is delivered.
                                    </span>
                                @endif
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
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted">
                    <i class="bi bi-box-seam me-1"></i>
                    {{ $order->orderItems->count() }} item
                </div>
                <div class="total-display animate__animated animate__pulse" style="
                    background: linear-gradient(135deg, #800000 0%, #a00000 100%);
                    color: white;
                    padding: 10px 20px;
                    border-radius: 12px;
                    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
                ">
                    <span class="fw-bold fs-4">
                        Total: Rp {{ number_format($order->total, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Tombol Kembali -->
    <div class="text-center mb-5 animate__animated animate__fadeInUp">
        <a href="{{ route('user.orders.index') }}" class="btn btn-back rounded-pill px-5 py-3" style="
            background: linear-gradient(135deg, #ffffff 0%, #f9f3f3 100%);
            color: #800000;
            border: 2px solid #800000;
            font-weight: 600;
            box-shadow: 0 6px 12px rgba(128, 0, 0, 0.2);
            transition: all 0.3s ease;
        "
        onmouseover="this.style.transform='translateY(-3px)'; this.style.background='linear-gradient(135deg, #f9f3f3 0%, #f0e6e6 100%)'; this.style.boxShadow='0 8px 16px rgba(128, 0, 0, 0.3)'"
        onmouseout="this.style.transform='translateY(0)'; this.style.background='linear-gradient(135deg, #ffffff 0%, #f9f3f3 100%)'; this.style.boxShadow='0 6px 12px rgba(128, 0, 0, 0.2)'">
            <i class="bi bi-arrow-left me-2"></i>Back to Order History
        </a>
    </div>
</div>

@if($order->status == 'delivered')
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('Rating script loaded');
    
    // State untuk menyimpan rating sementara
    const selectedRatings = {};
    
    // Inisialisasi event listeners untuk stars
    function initializeRatingStars() {
        const stars = document.querySelectorAll('.rating-input .star');
        
        stars.forEach(star => {
            // Hapus event listener lama jika ada
            const newStar = star.cloneNode(true);
            star.parentNode.replaceChild(newStar, star);
            
            // Tambah event listener baru
            newStar.addEventListener('mouseover', handleStarHover);
            newStar.addEventListener('mouseout', handleStarOut);
            newStar.addEventListener('click', handleStarClick);
        });
        
        // Event listener untuk submit button
        document.querySelectorAll('.submit-rating').forEach(btn => {
            btn.addEventListener('click', handleSubmitRating);
        });
    }
    
    function handleStarHover(e) {
        const star = e.target;
        const productId = star.getAttribute('data-product-id');
        const value = parseInt(star.getAttribute('data-value'));
        
        const ratingDiv = document.getElementById(`rating-input-${productId}`);
        const stars = ratingDiv.querySelectorAll('.star');
        
        stars.forEach((s, index) => {
            if (index < value) {
                s.style.color = '#ffc107';
                s.classList.add('bi-star-fill');
                s.classList.remove('bi-star');
            } else {
                s.style.color = '#dee2e6';
                s.classList.add('bi-star');
                s.classList.remove('bi-star-fill');
            }
        });
    }
    
    function handleStarOut(e) {
        const star = e.target;
        const productId = star.getAttribute('data-product-id');
        const selectedRating = selectedRatings[productId] || 0;
        
        const ratingDiv = document.getElementById(`rating-input-${productId}`);
        const stars = ratingDiv.querySelectorAll('.star');
        
        stars.forEach((s, index) => {
            if (index < selectedRating) {
                s.style.color = '#ffc107';
                s.classList.add('bi-star-fill');
                s.classList.remove('bi-star');
            } else {
                s.style.color = '#dee2e6';
                s.classList.add('bi-star');
                s.classList.remove('bi-star-fill');
            }
        });
    }
    
    function handleStarClick(e) {
        const star = e.target;
        const productId = star.getAttribute('data-product-id');
        const value = parseInt(star.getAttribute('data-value'));
        
        // Simpan rating yang dipilih
        selectedRatings[productId] = value;
        
        // Update tampilan stars
        const ratingDiv = document.getElementById(`rating-input-${productId}`);
        const stars = ratingDiv.querySelectorAll('.star');
        const submitBtn = ratingDiv.querySelector('.submit-rating');
        
        stars.forEach((s, index) => {
            if (index < value) {
                s.style.color = '#ffc107';
                s.classList.add('bi-star-fill');
                s.classList.remove('bi-star');
            } else {
                s.style.color = '#dee2e6';
                s.classList.add('bi-star');
                s.classList.remove('bi-star-fill');
            }
        });
        
        // Tampilkan submit button
        if (submitBtn) {
            submitBtn.style.display = 'inline-block';
        }
    }
    
    async function handleSubmitRating(e) {
        e.preventDefault();
        
        const btn = e.target.closest('.submit-rating');
        const productId = btn.getAttribute('data-product-id');
        const rating = selectedRatings[productId];
        
        if (!rating) {
            alert('Silakan pilih rating terlebih dahulu!');
            return;
        }
        
        // Simpan HTML asli dan disable button
        const originalHTML = btn.innerHTML;
        btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Mengirim...';
        btn.disabled = true;
        
        try {
            const response = await fetch('{{ route("user.orders.rate", $order) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    product_id: productId,
                    rating: rating
                })
            });
            
            const data = await response.json();
            
            if (data.success) {
                const ratingDiv = document.getElementById(`rating-input-${productId}`);
                
                // Ganti dengan rating display
                ratingDiv.outerHTML = `
                    <div class="rating-display animate__animated animate__zoomIn">
                        <div class="stars mb-1">
                            ${generateStars(rating)}
                        </div>
                        <small class="text-muted d-block" style="font-size: 0.8rem;">
                            Anda memberi ${rating} bintang
                        </small>
                    </div>
                `;
                
                showAlert('success', data.message);
            } else {
                btn.innerHTML = originalHTML;
                btn.disabled = false;
                showAlert('danger', data.message || 'Terjadi kesalahan');
            }
        } catch (error) {
            console.error('Error:', error);
            btn.innerHTML = originalHTML;
            btn.disabled = false;
            showAlert('danger', 'Terjadi kesalahan jaringan');
        }
    }
    
    function generateStars(count) {
        let html = '';
        for (let i = 1; i <= 5; i++) {
            if (i <= count) {
                html += '<i class="bi bi-star-fill text-warning"></i>';
            } else {
                html += '<i class="bi bi-star text-warning"></i>';
            }
        }
        return html;
    }
    
    function showAlert(type, message) {
        // Hapus alert sebelumnya
        const existingAlert = document.querySelector('.alert-custom');
        if (existingAlert) {
            existingAlert.remove();
        }
        
        const alert = document.createElement('div');
        alert.className = `alert-custom alert alert-${type} alert-dismissible fade show animate__animated animate__slideInRight`;
        alert.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1050;
            min-width: 300px;
            border-left: 5px solid ${type === 'success' ? '#198754' : '#dc3545'};
            border-radius: 8px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.2);
        `;
        
        const icon = type === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-circle-fill';
        alert.innerHTML = `
            <div class="d-flex align-items-center">
                <i class="bi ${icon} me-3" style="font-size: 1.5rem;"></i>
                <div class="flex-grow-1">${message}</div>
                <button type="button" class="btn-close" onclick="this.parentElement.parentElement.remove()"></button>
            </div>
        `;
        
        document.body.appendChild(alert);
        
        setTimeout(() => {
            if (alert.parentNode) {
                alert.classList.remove('animate__slideInRight');
                alert.classList.add('animate__slideOutRight');
                setTimeout(() => {
                    if (alert.parentNode) {
                        alert.remove();
                    }
                }, 500);
            }
        }, 3000);
    }
    
    // Inisialisasi rating stars setelah DOM loaded
    initializeRatingStars();
});
</script>
@endif

<style>
@import url('https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css');

body {
    background: linear-gradient(135deg, #f9f3f3 0%, #f5ebeb 50%, #f0e6e6 100%);
    min-height: 100vh;
}

.text-maroon {
    color: #800000 !important;
}

.item-row:hover {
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

@keyframes float {
    0%, 100% {
        transform: translateY(0px);
    }
    50% {
        transform: translateY(-8px);
    }
}

.product-image {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.product-image:hover {
    transform: scale(1.05);
    box-shadow: 0 6px 12px rgba(0,0,0,0.15) !important;
}

.rating-display .stars i {
    font-size: 1.2rem;
    margin-right: 2px;
}

.rating-input .stars i {
    transition: all 0.2s ease;
}

.rating-input .stars i:hover {
    transform: scale(1.2);
}
</style>
@endsection