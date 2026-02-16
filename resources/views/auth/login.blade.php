@extends('layouts.app')

@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center py-5 login-container">
    <div class="container">
        <div class="row justify-content-center animate__animated animate__fadeIn">
            <div class="col-lg-5 col-md-7">
                <!-- Login Card -->
                <div class="login-card">
                    <!-- Card Header with Decorative Element -->
                    <div class="card-header-container">
                        <div class="card-header-icon">
                            <i class="bi bi-shield-lock-fill"></i>
                        </div>
                        <h1 class="card-header-title">{{ __('Login') }}</h1>
                        <p class="card-header-subtitle">Sign in to your Rainnawr Pet Shop account</p>
                    </div>

                    <!-- Card Body -->
                    <div class="card-body">
                        <form method="POST" action="{{ route('login') }}" class="login-form">
                            @csrf

                            <!-- Email Input -->
                            <div class="input-group mb-4">
                                <div class="input-group-prepend">
                                    <span class="input-group-icon">
                                        <i class="bi bi-envelope-fill"></i>
                                    </span>
                                </div>
                                <div class="input-content">
                                    <label for="email" class="form-label">{{ __('Email Address') }}</label>
                                    <input id="email" type="email" 
                                           class="form-control @error('email') is-invalid @enderror" 
                                           name="email" 
                                           value="{{ old('email') }}" 
                                           required 
                                           autocomplete="email" 
                                           autofocus
                                           placeholder="Enter your email">
                                    @error('email')
                                        <div class="error-message">
                                            <i class="bi bi-exclamation-circle-fill me-2"></i>
                                            <strong>{{ $message }}</strong>
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Password Input -->
                            <div class="input-group mb-4">
                                <div class="input-group-prepend">
                                    <span class="input-group-icon">
                                        <i class="bi bi-key-fill"></i>
                                    </span>
                                </div>
                                <div class="input-content">
                                    <label for="password" class="form-label">{{ __('Password') }}</label>
                                    <div class="password-wrapper">
                                        <input id="password" type="password" 
                                               class="form-control @error('password') is-invalid @enderror" 
                                               name="password" 
                                               required 
                                               autocomplete="current-password"
                                               placeholder="Enter your password">
                                        <button type="button" class="password-toggle" onclick="togglePassword()">
                                            <i class="bi bi-eye-fill"></i>
                                        </button>
                                    </div>
                                    @error('password')
                                        <div class="error-message">
                                            <i class="bi bi-exclamation-circle-fill me-2"></i>
                                            <strong>{{ $message }}</strong>
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Remember Me Option -->
                            <div class="mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="remember">
                                        {{ __('Remember Me') }}
                                    </label>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="d-grid mb-4">
                                <button type="submit" class="btn-login-submit">
                                    <i class="bi bi-box-arrow-in-right me-2"></i>
                                    {{ __('Login') }}
                                </button>
                            </div>

                            <!-- Divider -->
                            <div class="divider">
                                <span>or</span>
                            </div>

                            <!-- Register Link -->
                            <div class="text-center mt-4">
                                <p class="register-text">
                                    Don’t have an account?
                                    <a href="{{ route('register') }}" class="register-link">
                                        {{ __('Register Now') }}
                                        <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                </p>
                            </div>
                        </form>
                    </div>

                    <!-- Card Footer -->
                    <div class="card-footer">
                        <div class="security-info">
                            <i class="bi bi-shield-check me-2"></i>
                            <span>Your login is secure and encrypted.</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Decorative Elements -->
    <div class="decorations">
        <div class="decor-circle decor-1"></div>
        <div class="decor-circle decor-2"></div>
        <div class="decor-paw decor-paw-1"></div>
        <div class="decor-paw decor-paw-2"></div>
    </div>
</div>

<style>
    /* Base Container */
    .login-container {
        background: linear-gradient(135deg, #fff5f5 0%, #ffeaea 100%);
        position: relative;
        overflow: hidden;
    }

    /* Login Card */
    .login-card {
        background: #ffffff;
        border-radius: 25px;
        box-shadow: 0 25px 50px -12px rgba(128, 0, 0, 0.25),
                    0 15px 40px rgba(0, 0, 0, 0.4),
                    0 0 0 2px rgba(128, 0, 0, 0.15);
        border: none;
        overflow: hidden;
        transition: transform 0.5s ease, box-shadow 0.5s ease;
        position: relative;
        z-index: 1;
    }

    .login-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 35px 60px -15px rgba(128, 0, 0, 0.35),
                    0 20px 50px rgba(0, 0, 0, 0.5),
                    0 0 0 3px rgba(128, 0, 0, 0.2);
    }

    .login-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 6px;
        background: linear-gradient(90deg, #800000, #ff4d4d, #800000);
        z-index: 2;
    }

    /* Card Header */
    .card-header-container {
        background: linear-gradient(135deg, #800000 0%, #5a0000 100%);
        padding: 2.5rem 2rem;
        text-align: center;
        position: relative;
    }

    .card-header-icon {
        width: 70px;
        height: 70px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        font-size: 2rem;
        color: white;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }

    .card-header-title {
        color: white;
        font-size: 2.2rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        letter-spacing: 1px;
    }

    .card-header-subtitle {
        color: rgba(255, 255, 255, 0.9);
        font-size: 1rem;
        font-weight: 300;
        margin-bottom: 0;
    }

    /* Card Body */
    .card-body {
        padding: 2.5rem;
    }

    /* Input Groups */
    .input-group {
        background: #fff5f5;
        border-radius: 15px;
        padding: 1.5rem;
        border: 2px solid transparent;
        transition: all 0.3s ease;
        position: relative;
    }

    .input-group:focus-within {
        border-color: #800000;
        background: #ffeaea;
        box-shadow: 0 5px 15px rgba(128, 0, 0, 0.1);
    }

    .input-group-prepend {
        position: absolute;
        left: 1.5rem;
        top: 2.8rem;
    }

    .input-group-icon {
        color: #800000;
        font-size: 1.3rem;
    }

    .input-content {
        width: 100%;
        padding-left: 3rem;
    }

    .form-label {
        color: #5a0000;
        font-weight: 600;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.5rem;
        display: block;
    }

    .form-control {
        border: none;
        background: transparent;
        padding: 0.75rem 0;
        font-size: 1.1rem;
        color: #333;
        border-bottom: 2px solid rgba(128, 0, 0, 0.2);
        border-radius: 0;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        outline: none;
        box-shadow: none;
        border-bottom-color: #800000;
    }

    .form-control::placeholder {
        color: rgba(128, 0, 0, 0.4);
    }

    /* Password Wrapper */
    .password-wrapper {
        position: relative;
    }

    .password-toggle {
        position: absolute;
        right: 0;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #800000;
        font-size: 1.2rem;
        cursor: pointer;
        padding: 0.5rem;
        transition: color 0.3s ease;
    }

    .password-toggle:hover {
        color: #5a0000;
    }

    /* Error Messages */
    .error-message {
        color: #dc3545;
        font-size: 0.875rem;
        margin-top: 0.5rem;
        padding: 0.5rem;
        background: rgba(220, 53, 69, 0.1);
        border-radius: 5px;
        display: flex;
        align-items: center;
    }

    /* Checkbox */
    .form-check-input {
        width: 1.2em;
        height: 1.2em;
        margin-top: 0.2em;
        border: 2px solid #800000;
    }

    .form-check-input:checked {
        background-color: #800000;
        border-color: #800000;
    }

    .form-check-label {
        color: #5a0000;
        font-weight: 500;
        margin-left: 0.5rem;
    }

    /* Login Button */
    .btn-login-submit {
        background: linear-gradient(135deg, #800000 0%, #b30000 100%);
        color: white;
        border: none;
        padding: 1.2rem;
        border-radius: 15px;
        font-size: 1.1rem;
        font-weight: 600;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
        box-shadow: 0 10px 25px rgba(128, 0, 0, 0.3),
                    0 4px 10px rgba(0, 0, 0, 0.3);
        position: relative;
        overflow: hidden;
    }

    .btn-login-submit:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 35px rgba(128, 0, 0, 0.4),
                    0 6px 15px rgba(0, 0, 0, 0.4);
        color: white;
    }

    .btn-login-submit:active {
        transform: translateY(-1px);
    }

    .btn-login-submit::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 5px;
        height: 5px;
        background: rgba(255, 255, 255, 0.5);
        opacity: 0;
        border-radius: 100%;
        transform: scale(1, 1) translate(-50%);
        transform-origin: 50% 50%;
    }

    .btn-login-submit:focus:not(:active)::after {
        animation: ripple 1s ease-out;
    }

    /* Divider */
    .divider {
        display: flex;
        align-items: center;
        text-align: center;
        margin: 2rem 0;
        color: #999;
        font-size: 0.9rem;
        font-weight: 500;
    }

    .divider::before,
    .divider::after {
        content: '';
        flex: 1;
        border-bottom: 1px solid rgba(128, 0, 0, 0.2);
    }

    .divider span {
        padding: 0 1rem;
        color: #800000;
    }

    /* Register Link */
    .register-text {
        color: #5a0000;
        margin-bottom: 0;
        font-size: 1rem;
    }

    .register-link {
        color: #800000;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        position: relative;
        padding: 0.2rem 0;
    }

    .register-link:hover {
        color: #5a0000;
        text-decoration: none;
    }

    .register-link::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 0;
        height: 2px;
        background: #800000;
        transition: width 0.3s ease;
    }

    .register-link:hover::after {
        width: 100%;
    }

    /* Card Footer */
    .card-footer {
        background: #fff5f5;
        padding: 1.5rem;
        text-align: center;
        border-top: 1px solid rgba(128, 0, 0, 0.1);
    }

    .security-info {
        color: #5a0000;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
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
        background: radial-gradient(circle, rgba(128, 0, 0, 0.08) 0%, transparent 70%);
        animation: float 20s infinite linear;
    }

    .decor-1 {
        width: 300px;
        height: 300px;
        top: 10%;
        right: 5%;
        animation-delay: 0s;
    }

    .decor-2 {
        width: 200px;
        height: 200px;
        bottom: 20%;
        left: 10%;
        animation-delay: -10s;
    }

    .decor-paw {
        position: absolute;
        opacity: 0.1;
        color: #800000;
        font-size: 2rem;
        animation: float 25s infinite linear;
    }

    .decor-paw-1 {
        top: 15%;
        left: 10%;
        animation-delay: -5s;
    }

    .decor-paw-2 {
        bottom: 15%;
        right: 15%;
        animation-delay: -15s;
    }

    /* Animations */
    @keyframes float {
        0% {
            transform: translate(0, 0) rotate(0deg);
        }
        33% {
            transform: translate(30px, 20px) rotate(120deg);
        }
        66% {
            transform: translate(-20px, 30px) rotate(240deg);
        }
        100% {
            transform: translate(0, 0) rotate(360deg);
        }
    }

    @keyframes ripple {
        0% {
            transform: scale(0, 0);
            opacity: 0.5;
        }
        100% {
            transform: scale(40, 40);
            opacity: 0;
        }
    }

    /* Responsive */
    @media (max-width: 768px) {
        .login-card {
            margin: 0 1rem;
        }

        .card-body {
            padding: 2rem;
        }

        .card-header-container {
            padding: 2rem 1.5rem;
        }

        .card-header-title {
            font-size: 1.8rem;
        }

        .input-group {
            padding: 1.25rem;
        }
    }

    @media (max-width: 576px) {
        .input-content {
            padding-left: 2.5rem;
        }

        .input-group-prepend {
            left: 1.25rem;
        }
    }
</style>

<script>
    function togglePassword() {
        const passwordInput = document.getElementById('password');
        const toggleIcon = document.querySelector('.password-toggle i');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            toggleIcon.className = 'bi bi-eye-slash-fill';
        } else {
            passwordInput.type = 'password';
            toggleIcon.className = 'bi bi-eye-fill';
        }
    }

    // Add input focus effects
    document.addEventListener('DOMContentLoaded', function() {
        const inputs = document.querySelectorAll('.form-control');
        
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.parentElement.classList.add('focused');
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.parentElement.classList.remove('focused');
            });
        });
    });
</script>

<!-- Include Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

<!-- Include Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
@endsection