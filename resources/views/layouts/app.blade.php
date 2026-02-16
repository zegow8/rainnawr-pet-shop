<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rainnawr Pet Shop</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <!-- Animate.css for animations -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    
    <!-- Livewire Styles -->
    @livewireStyles
    
    <!-- Custom CSS -->
    <style>
        :root {
            --maroon-primary: #800000;
            --maroon-dark: #660000;
            --maroon-light: #993333;
            --maroon-lighter: #b36666;
            --shadow-black: rgba(0, 0, 0, 0.5);
            --shadow-black-strong: rgba(0, 0, 0, 0.7);
            --gold-accent: #D4AF37;
            --light-bg: #fff8f8;
        }
        
        body {
            padding-top: 20px;
            background-color: var(--light-bg);
            background-image: 
                radial-gradient(circle at 10% 20%, rgba(255, 255, 255, 0.1) 0%, transparent 20%),
                radial-gradient(circle at 90% 80%, rgba(255, 255, 255, 0.05) 0%, transparent 20%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            transition: background-color 0.3s ease;
        }
        
        /* Enhanced Navbar */
        .navbar {
            margin-bottom: 30px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--maroon-primary) 0%, var(--maroon-dark) 100%) !important;
            box-shadow: 0 8px 25px var(--shadow-black-strong), 
                        inset 0 1px 0 rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.05);
            padding: 0.8rem 1rem;
            animation: slideInDown 0.6s ease-out;
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: white !important;
            text-shadow: 1px 1px 3px var(--shadow-black);
            transition: all 0.3s ease;
            padding: 8px 15px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.05);
        }
        
        .navbar-brand:hover {
            transform: translateY(-2px);
            background: rgba(255, 255, 255, 0.1);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }
        
        .navbar-brand i {
            color: var(--gold-accent);
            margin-right: 10px;
        }
        
        .nav-link {
            color: rgba(255, 255, 255, 0.85) !important;
            font-weight: 500;
            padding: 10px 16px !important;
            margin: 0 4px;
            border-radius: 8px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .nav-link:hover {
            color: white !important;
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }
        
        .nav-link i {
            margin-right: 8px;
            font-size: 1.1rem;
        }
        
        .nav-link.active {
            background: rgba(255, 255, 255, 0.15);
            color: white !important;
            box-shadow: inset 0 2px 5px rgba(0, 0, 0, 0.2);
        }
        
        .dropdown-menu {
            background-color: white;
            border: none;
            border-radius: 10px;
            box-shadow: 0 10px 30px var(--shadow-black-strong);
            overflow: hidden;
            animation: fadeIn 0.3s ease-out;
            margin-top: 8px;
        }
        
        .dropdown-item {
            padding: 12px 20px;
            transition: all 0.2s ease;
            color: var(--maroon-dark);
            font-weight: 500;
        }
        
        .dropdown-item:hover {
            background-color: var(--maroon-primary);
            color: white;
            transform: translateX(5px);
        }
        
        .dropdown-item i {
            margin-right: 10px;
            color: var(--maroon-primary);
        }
        
        .dropdown-item:hover i {
            color: white;
        }
        
        /* Enhanced Cards */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 10px 25px var(--shadow-black-strong), 
                        0 2px 10px rgba(0, 0, 0, 0.1);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            overflow: hidden;
            background: white;
            animation: fadeInUp 0.6s ease-out;
        }
        
        .card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 40px var(--shadow-black-strong), 
                        0 8px 20px rgba(0, 0, 0, 0.15);
        }
        
        /* Enhanced Alerts */
        .alert {
            border: none;
            border-radius: 10px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.15);
            animation: fadeInRight 0.5s ease-out;
        }
        
        .alert-success {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            color: #155724;
            border-left: 5px solid #28a745;
        }
        
        .alert-danger {
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
            color: #721c24;
            border-left: 5px solid #dc3545;
        }
        
        .btn-close {
            filter: invert(1) grayscale(100%) brightness(200%);
        }
        
        /* Main content area */
        main {
            animation: fadeIn 0.8s ease-out;
        }
        
        /* Container enhancement */
        .container {
            max-width: 1400px;
            animation: fadeIn 0.8s ease-out;
        }
        
        /* Button styling for maroon theme */
        .btn-primary {
            background: linear-gradient(135deg, var(--maroon-primary) 0%, var(--maroon-dark) 100%);
            border: none;
            border-radius: 8px;
            padding: 10px 24px;
            font-weight: 600;
            box-shadow: 0 6px 15px rgba(128, 0, 0, 0.3);
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, var(--maroon-dark) 0%, #550000 100%);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(128, 0, 0, 0.4);
        }
        
        .btn-primary:active {
            transform: translateY(0);
        }
        
        /* Custom animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes fadeInRight {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }
        
        /* Cart badge */
        .cart-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background-color: var(--gold-accent);
            color: var(--maroon-dark);
            font-size: 0.7rem;
            font-weight: bold;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.3);
        }
        
        /* Navbar toggler enhancement */
        .navbar-toggler {
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 6px 10px;
        }
        
        .navbar-toggler:focus {
            box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.25);
        }
        
        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 0.9%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }
        
        /* Responsive adjustments */
        @media (max-width: 992px) {
            .navbar-collapse {
                background: linear-gradient(135deg, var(--maroon-primary) 0%, var(--maroon-dark) 100%);
                border-radius: 10px;
                padding: 15px;
                margin-top: 10px;
                box-shadow: 0 10px 25px var(--shadow-black-strong);
            }
            
            .nav-item {
                margin-bottom: 5px;
            }
        }
        
        /* Footer style (if added later) */
        .footer {
            margin-top: 50px;
            padding: 20px 0;
            text-align: center;
            color: var(--maroon-light);
            font-size: 0.9rem;
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 5px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: var(--maroon-primary);
            border-radius: 5px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: var(--maroon-dark);
        }
        
        /* Focus styles for accessibility */
        *:focus {
            outline: 2px solid var(--maroon-lighter);
            outline-offset: 2px;
        }
        
        /* Active page indicator */
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 5px;
            left: 50%;
            transform: translateX(-50%) scaleX(0);
            width: 0;
            height: 2px;
            background-color: var(--gold-accent);
            transition: all 0.3s ease;
        }
        
        .nav-link:hover::after,
        .nav-link.active::after {
            width: 70%;
            transform: translateX(-50%) scaleX(1);
        }
        
        /* Smooth transitions for all interactive elements */
        a, button, .btn, .nav-link, .dropdown-item, .card {
            transition: all 0.3s ease !important;
        }
    </style>
</head>
<body>
    <div class="container">
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark rounded animate__animated animate__fadeInDown">
            <div class="container-fluid">
                <a class="navbar-brand" href="{{ route('welcome') }}">
                    <i class="bi bi-shop"></i> Rainnawr Pet Shop
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav me-auto">
                        @if(auth()->check())
                            @if(auth()->user()->email == 'admin@gmail.com')
                                <!-- Admin Navbar -->
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                                        <i class="bi bi-speedometer2"></i> Dashboard
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.products.index') ? 'active' : '' }}" href="{{ route('admin.products.index') }}">
                                        <i class="bi bi-box-seam"></i> Manage Products
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.categories.index') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">
                                        <i class="bi bi-tags"></i> Manage Categories
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.orders.index') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}">
                                        <i class="bi bi-receipt"></i> Orders
                                    </a>
                                </li>
                            @else
                                <!-- User Navbar -->
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}" href="{{ route('user.dashboard') }}">
                                        <i class="bi bi-house"></i> Dashboard
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('user.products.index') ? 'active' : '' }}" href="{{ route('user.products.index') }}">
                                        <i class="bi bi-cart"></i> Products
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('user.orders.index') ? 'active' : '' }}" href="{{ route('user.orders.index') }}">
                                        <i class="bi bi-clock-history"></i> Order History
                                    </a>
                                </li>
                            @endif
                        @endif
                    </ul>
                    <ul class="navbar-nav ms-auto">
                        @if(auth()->check())
                            @if(auth()->user()->email != 'admin@gmail.com')
                                <!-- Cart Icon for User -->
                                <li class="nav-item position-relative">
                                    <a class="nav-link {{ request()->routeIs('user.cart.index') ? 'active' : '' }}" href="{{ route('user.cart.index') }}">
                                        <i class="bi bi-cart3"></i> Cart
                                        <!-- Cart badge would go here if cart item count is available -->
                                        <!-- <span class="cart-badge">3</span> -->
                                    </a>
                                </li>
                            @endif
                            <!-- User Dropdown -->
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-person-circle me-2"></i> {{ auth()->user()->name }}
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end animate__animated animate__fadeIn">
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="dropdown-item">
                                                <i class="bi bi-box-arrow-right"></i> Logout
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">
                                    <i class="bi bi-box-arrow-in-right"></i> Login
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('register') ? 'active' : '' }}" href="{{ route('register') }}">
                                    <i class="bi bi-person-plus"></i> Register
                                </a>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4 animate__animated animate__fadeIn">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show animate__animated animate__fadeInRight" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show animate__animated animate__fadeInRight" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            @yield('content')
        </main>
    </div>

    <!-- Bootstrap 5 JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Livewire Scripts -->
    @livewireScripts
    
    <!-- Custom JS for animations and interactions -->
    <script>
        // Add animation to cards on page load
        document.addEventListener('DOMContentLoaded', function() {
            // Add animation to cards
            const cards = document.querySelectorAll('.card');
            cards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
            });
            
            // Add hover effect to navbar brand
            const brand = document.querySelector('.navbar-brand');
            if (brand) {
                brand.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-2px)';
                });
                
                brand.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            }
            
            // Add active class to current page nav link
            const currentUrl = window.location.href;
            const navLinks = document.querySelectorAll('.nav-link');
            
            navLinks.forEach(link => {
                if (link.href === currentUrl) {
                    link.classList.add('active');
                }
            });
            
            // Enhanced dropdown animation
            const dropdowns = document.querySelectorAll('.dropdown');
            dropdowns.forEach(dropdown => {
                dropdown.addEventListener('show.bs.dropdown', function() {
                    const dropdownMenu = this.querySelector('.dropdown-menu');
                    dropdownMenu.classList.add('animate__fadeIn');
                });
            });
            
            // Alert auto-dismiss after 5 seconds
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });
        });
        
        // Add smooth scrolling to all links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 20,
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>
</body>
</html>