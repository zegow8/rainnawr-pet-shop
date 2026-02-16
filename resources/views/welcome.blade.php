@extends('layouts.app')

@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center py-5 home-container">
    <div class="container">
        <!-- Main Title -->
        <div class="text-center mb-5 animate__animated animate__fadeInDown">
            <h1 class="display-3 fw-bold mb-4 title-text">Rainnawr Pet Shop</h1>
            <div class="divider mx-auto"></div>
            <p class="lead mb-0 tagline">The most complete and trusted pet supplies store, providing a wide range of high-quality products to meet all your pet care needs.</p>
        </div>

        <!-- About Card -->
        <div class="row justify-content-center mb-6 animate__animated animate__fadeInUp">
            <div class="col-lg-9">
                <div class="about-card">
                    <div class="card-icon">
                        <i class="bi bi-heart-fill"></i>
                    </div>
                    <div class="card-body text-center px-4 py-5">
                        <h3 class="card-title fw-bold mb-4">About Us</h3>
                        <p class="card-text fs-5 px-lg-4">
                            Rainnawr Pet Shop provides all your pet’s needs with the best quality products at affordable prices, ranging from food and toys to a complete selection of essential accessories.
                        </p>
                        <div class="features mt-5">
                            <div class="row g-4">
                                <div class="col-md-4">
                                    <div class="feature-item p-3">
                                        <i class="bi bi-star-fill feature-icon mb-3"></i>
                                        <h6 class="fw-bold">high-quality products</h6>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="feature-item p-3">
                                        <i class="bi bi-cash-coin feature-icon mb-3"></i>
                                        <h6 class="fw-bold">affordable prices</h6>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="feature-item p-3">
                                        <i class="bi bi-shield-check feature-icon mb-3"></i>
                                        <h6 class="fw-bold">trusted</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="text-center animate__animated animate__fadeIn animate__delay-1s">
            <div class="action-buttons">
                @if(!auth()->check())
                    <a href="{{ route('login') }}" class="btn btn-login btn-lg me-3">
                        <i class="bi bi-box-arrow-in-right me-2"></i> Login
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-register btn-lg">
                        <i class="bi bi-person-plus me-2"></i> Register
                    </a>
                @else
                    @if(auth()->user()->email == 'admin@gmail.com')
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-admin btn-lg">
                            <i class="bi bi-speedometer2 me-2"></i> Dashboard Admin
                        </a>
                    @else
                        <a href="{{ route('user.dashboard') }}" class="btn btn-user btn-lg">
                            <i class="bi bi-house me-2"></i> Dashboard User
                        </a>
                    @endif
                @endif
            </div>
        </div>

        <!-- Decorative Elements -->
        <div class="decorations">
            <div class="decor-circle decor-1"></div>
            <div class="decor-circle decor-2"></div>
            <div class="decor-circle decor-3"></div>
        </div>
    </div>
</div>

<style>
    /* Base Styles */
    .home-container {
        background: linear-gradient(135deg, #fff5f5 0%, #ffeaea 100%);
        position: relative;
        overflow: hidden;
    }

    /* Text Styles */
    .title-text {
        color: #800000;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        letter-spacing: 1px;
        position: relative;
        padding-bottom: 20px;
    }

    .title-text::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 100px;
        height: 4px;
        background: #800000;
        border-radius: 2px;
    }

    .tagline {
        color: #5a0000;
        font-weight: 300;
        font-size: 1.5rem;
    }

    .divider {
        width: 150px;
        height: 2px;
        background: linear-gradient(90deg, transparent, #800000, transparent);
        margin: 1.5rem auto;
    }

    /* About Card */
    .about-card {
        background: #ffffff;
        border-radius: 20px;
        box-shadow: 0 25px 50px -12px rgba(128, 0, 0, 0.25),
                    0 8px 25px rgba(0, 0, 0, 0.4),
                    0 0 0 1px rgba(128, 0, 0, 0.1);
        border: none;
        position: relative;
        transition: transform 0.5s ease, box-shadow 0.5s ease;
        overflow: hidden;
    }

    .about-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 35px 60px -15px rgba(128, 0, 0, 0.3),
                    0 15px 35px rgba(0, 0, 0, 0.5),
                    0 0 0 2px rgba(128, 0, 0, 0.15);
    }

    .about-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: linear-gradient(90deg, #800000, #ff4d4d, #800000);
    }

    .card-icon {
        position: absolute;
        top: -25px;
        left: 50%;
        transform: translateX(-50%);
        width: 60px;
        height: 60px;
        background: #800000;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        color: white;
        box-shadow: 0 5px 15px rgba(128, 0, 0, 0.3);
        z-index: 1;
    }

    .card-title {
        color: #800000;
        font-size: 2rem;
    }

    .card-text {
        color: #5a0000;
        line-height: 1.8;
    }

    /* Feature Items */
    .feature-item {
        background: #fff5f5;
        border-radius: 15px;
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }

    .feature-item:hover {
        background: #ffeaea;
        border-color: #800000;
        transform: translateY(-5px);
    }

    .feature-icon {
        color: #800000;
        font-size: 2rem;
    }

    /* Buttons */
    .action-buttons {
        padding-top: 2rem;
    }

    .btn-login,
    .btn-register,
    .btn-admin,
    .btn-user {
        padding: 1rem 2.5rem;
        border-radius: 50px;
        font-weight: 600;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        border: none;
        font-size: 1.1rem;
    }

    .btn-login {
        background: linear-gradient(135deg, #800000 0%, #b30000 100%);
        color: white;
        box-shadow: 0 10px 20px rgba(128, 0, 0, 0.3),
                    0 4px 8px rgba(0, 0, 0, 0.3);
    }

    .btn-login:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 30px rgba(128, 0, 0, 0.4),
                    0 6px 12px rgba(0, 0, 0, 0.4);
        color: white;
    }

    .btn-register {
        background: transparent;
        color: #800000;
        border: 3px solid #800000;
        box-shadow: 0 5px 15px rgba(128, 0, 0, 0.2);
    }

    .btn-register:hover {
        background: #800000;
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(128, 0, 0, 0.3);
    }

    .btn-admin {
        background: linear-gradient(135deg, #800000 0%, #5a0000 100%);
        color: white;
        box-shadow: 0 10px 25px rgba(128, 0, 0, 0.3),
                    0 4px 8px rgba(0, 0, 0, 0.3);
    }

    .btn-user {
        background: linear-gradient(135deg, #b30000 0%, #800000 100%);
        color: white;
        box-shadow: 0 10px 25px rgba(128, 0, 0, 0.3),
                    0 4px 8px rgba(0, 0, 0, 0.3);
    }

    .btn-admin:hover,
    .btn-user:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 35px rgba(128, 0, 0, 0.4),
                    0 6px 12px rgba(0, 0, 0, 0.4);
        color: white;
    }

    /* Decorative Elements */
    .decorations {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: 0;
    }

    .decor-circle {
        position: absolute;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(128, 0, 0, 0.1) 0%, transparent 70%);
        animation: float 20s infinite linear;
    }

    .decor-1 {
        width: 300px;
        height: 300px;
        top: 10%;
        left: 5%;
        animation-delay: 0s;
    }

    .decor-2 {
        width: 200px;
        height: 200px;
        top: 60%;
        right: 10%;
        animation-delay: -7s;
    }

    .decor-3 {
        width: 150px;
        height: 150px;
        bottom: 20%;
        left: 15%;
        animation-delay: -14s;
    }

    /* Animations */
    @keyframes float {
        0% {
            transform: translate(0, 0) rotate(0deg);
        }
        25% {
            transform: translate(20px, 20px) rotate(90deg);
        }
        50% {
            transform: translate(0, 40px) rotate(180deg);
        }
        75% {
            transform: translate(-20px, 20px) rotate(270deg);
        }
        100% {
            transform: translate(0, 0) rotate(360deg);
        }
    }

    /* Responsive */
    @media (max-width: 768px) {
        .title-text {
            font-size: 2.5rem;
        }
        
        .tagline {
            font-size: 1.2rem;
        }
        
        .btn-login,
        .btn-register,
        .btn-admin,
        .btn-user {
            display: block;
            width: 100%;
            margin-bottom: 1rem;
            margin-right: 0 !important;
        }
        
        .action-buttons {
            padding: 0 1rem;
        }
        
        .about-card {
            margin: 0 1rem;
        }
    }

    /* Utilities */
    .mb-6 {
        margin-bottom: 4rem !important;
    }
</style>

<!-- Include Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

<!-- Include Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
@endsection