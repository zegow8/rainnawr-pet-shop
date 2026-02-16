@extends('layouts.app')

@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center py-5 register-container">
    <div class="container">
        <div class="row justify-content-center animate__animated animate__fadeIn">
            <div class="col-lg-6 col-md-8">
                <!-- Register Card -->
                <div class="register-card">
                    <!-- Card Header with Decorative Element -->
                    <div class="card-header-container">
                        <div class="card-header-icon">
                            <i class="bi bi-person-plus-fill"></i>
                        </div>
                        <h1 class="card-header-title">{{ __('Register') }}</h1>
                        <p class="card-header-subtitle">Create a Rainnawr Pet Shop account to get started</p>
                    </div>

                    <!-- Card Body -->
                    <div class="card-body">
                        <form method="POST" action="{{ route('register') }}" class="register-form" id="registerForm">
                            @csrf

                            <!-- Name Input -->
                            <div class="input-group mb-4">
                                <div class="input-group-prepend">
                                    <span class="input-group-icon">
                                        <i class="bi bi-person-fill"></i>
                                    </span>
                                </div>
                                <div class="input-content">
                                    <label for="name" class="form-label">{{ __('Full Name') }}</label>
                                    <input id="name" type="text" 
                                           class="form-control @error('name') is-invalid @enderror" 
                                           name="name" 
                                           value="{{ old('name') }}" 
                                           required 
                                           autocomplete="name" 
                                           autofocus
                                           placeholder="Enter your full name">
                                    <div class="input-hint">At least 3 characters</div>
                                    @error('name')
                                        <div class="error-message">
                                            <i class="bi bi-exclamation-circle-fill me-2"></i>
                                            <strong>{{ $message }}</strong>
                                        </div>
                                    @enderror
                                </div>
                            </div>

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
                                           placeholder="Enter your active email address">
                                    <div class="input-hint">Example: name@email.com</div>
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
                                               autocomplete="new-password"
                                               placeholder="Create a strong password"
                                               onkeyup="checkPasswordStrength()">
                                        <button type="button" class="password-toggle" onclick="togglePassword('password')">
                                            <i class="bi bi-eye-fill"></i>
                                        </button>
                                    </div>
                                    <div class="password-strength mt-2">
                                        <div class="strength-bar">
                                            <div class="strength-segment" id="strength-1"></div>
                                            <div class="strength-segment" id="strength-2"></div>
                                            <div class="strength-segment" id="strength-3"></div>
                                            <div class="strength-segment" id="strength-4"></div>
                                        </div>
                                        <div class="strength-text" id="strengthText">Password Strength</div>
                                    </div>
                                    <div class="password-requirements">
                                        <div class="requirement" id="req-length"><i class="bi bi-circle"></i> At least 8 characters</div>
                                        <div class="requirement" id="req-uppercase"><i class="bi bi-circle"></i> Uppercase letter</div>
                                        <div class="requirement" id="req-lowercase"><i class="bi bi-circle"></i> Lowercase letter</div>
                                        <div class="requirement" id="req-number"><i class="bi bi-circle"></i> Number</div>
                                    </div>
                                    @error('password')
                                        <div class="error-message">
                                            <i class="bi bi-exclamation-circle-fill me-2"></i>
                                            <strong>{{ $message }}</strong>
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Confirm Password Input -->
                            <div class="input-group mb-4">
                                <div class="input-group-prepend">
                                    <span class="input-group-icon">
                                        <i class="bi bi-key-fill"></i>
                                    </span>
                                </div>
                                <div class="input-content">
                                    <label for="password-confirm" class="form-label">{{ __('Confirm Password') }}</label>
                                    <div class="password-wrapper">
                                        <input id="password-confirm" type="password" 
                                               class="form-control" 
                                               name="password_confirmation" 
                                               required 
                                               autocomplete="new-password"
                                               placeholder="Re-enter your password"
                                               onkeyup="checkPasswordMatch()">
                                        <button type="button" class="password-toggle" onclick="togglePassword('password-confirm')">
                                            <i class="bi bi-eye-fill"></i>
                                        </button>
                                    </div>
                                    <div class="match-status mt-2" id="matchStatus">
                                        <i class="bi bi-circle"></i>
                                        <span>Passwords must match</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Terms & Conditions -->
                            <div class="mb-4">
                                <div class="form-check terms-check">
                                    <input class="form-check-input" type="checkbox" name="terms" id="terms" required>
                                    <label class="form-check-label" for="terms">
                                        I agree to the 
                                        <a href="#" class="terms-link">Terms & Conditions</a> 
                                        and 
                                        <a href="#" class="terms-link">Privacy Policy</a>
                                    </label>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="d-grid mb-4">
                                <button type="submit" class="btn-register-submit" id="registerBtn">
                                    <i class="bi bi-person-plus-fill me-2"></i>
                                    {{ __('Register') }}
                                </button>
                            </div>

                            <!-- Divider -->
                            <div class="divider">
                                <span>Already have an account?</span>
                            </div>

                            <!-- Login Link -->
                            <div class="text-center mt-4">
                                <p class="login-text">
                                    <a href="{{ route('login') }}" class="login-link">
                                        <i class="bi bi-box-arrow-in-right me-2"></i>
                                        {{ __('Login to Your Account') }}
                                    </a>
                                </p>
                            </div>
                        </form>
                    </div>

                    <!-- Card Footer -->
                    <div class="card-footer">
                        <div class="benefits-info">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="benefit-item">
                                        <i class="bi bi-truck"></i>
                                        <span>Free Shipping</span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="benefit-item">
                                        <i class="bi bi-tag"></i>
                                        <span>Member Discount</span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="benefit-item">
                                        <i class="bi bi-gift"></i>
                                        <span>Rewards Points</span>
                                    </div>
                                </div>
                            </div>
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
        <div class="decor-heart decor-heart-1">❤</div>
        <div class="decor-heart decor-heart-2">❤</div>
        <div class="decor-paw decor-paw-1"></div>
        <div class="decor-paw decor-paw-2"></div>
    </div>
</div>

<style>
    /* Base Container */
    .register-container {
        background: linear-gradient(135deg, #fff5f5 0%, #ffeaea 100%);
        position: relative;
        overflow: hidden;
    }

    /* Register Card */
    .register-card {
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

    .register-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 35px 60px -15px rgba(128, 0, 0, 0.35),
                    0 20px 50px rgba(0, 0, 0, 0.5),
                    0 0 0 3px rgba(128, 0, 0, 0.2);
    }

    .register-card::before {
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
        top: 2.2rem;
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

    .input-hint {
        color: rgba(128, 0, 0, 0.5);
        font-size: 0.8rem;
        margin-top: 0.25rem;
        font-style: italic;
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

    /* Password Strength Meter */
    .password-strength {
        margin-top: 0.5rem;
    }

    .strength-bar {
        display: flex;
        gap: 3px;
        margin-bottom: 0.25rem;
    }

    .strength-segment {
        flex: 1;
        height: 4px;
        background: #e0e0e0;
        border-radius: 2px;
        transition: all 0.3s ease;
    }

    .strength-text {
        color: #666;
        font-size: 0.8rem;
        font-weight: 500;
    }

    /* Password Requirements */
    .password-requirements {
        margin-top: 1rem;
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 0.5rem;
    }

    .requirement {
        color: #666;
        font-size: 0.8rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .requirement i {
        font-size: 0.6rem;
        color: #dc3545;
    }

    .requirement.valid i {
        color: #28a745;
    }

    /* Match Status */
    .match-status {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: #666;
        font-size: 0.8rem;
    }

    .match-status i {
        font-size: 0.6rem;
        color: #dc3545;
    }

    .match-status.matched i {
        color: #28a745;
    }

    /* Terms & Conditions */
    .terms-check {
        padding: 0.75rem;
        background: #fff5f5;
        border-radius: 10px;
        border: 1px solid rgba(128, 0, 0, 0.1);
    }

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

    .terms-link {
        color: #800000;
        font-weight: 600;
        text-decoration: none;
        position: relative;
    }

    .terms-link:hover {
        color: #5a0000;
        text-decoration: underline;
    }

    /* Register Button */
    .btn-register-submit {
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

    .btn-register-submit:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 35px rgba(128, 0, 0, 0.4),
                    0 6px 15px rgba(0, 0, 0, 0.4);
        color: white;
    }

    .btn-register-submit:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
        box-shadow: 0 5px 15px rgba(128, 0, 0, 0.2);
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

    /* Login Link */
    .login-text {
        margin-bottom: 0;
    }

    .login-link {
        color: #800000;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        padding: 0.5rem 1rem;
        border: 2px solid #800000;
        border-radius: 10px;
    }

    .login-link:hover {
        background: #800000;
        color: white;
        text-decoration: none;
        transform: translateY(-2px);
    }

    /* Card Footer - Benefits */
    .card-footer {
        background: linear-gradient(135deg, #fff5f5 0%, #ffeaea 100%);
        padding: 1.5rem;
        border-top: 1px solid rgba(128, 0, 0, 0.1);
    }

    .benefit-item {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
        padding: 0.75rem;
        background: white;
        border-radius: 10px;
        border: 1px solid rgba(128, 0, 0, 0.1);
        transition: all 0.3s ease;
    }

    .benefit-item:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(128, 0, 0, 0.1);
        border-color: #800000;
    }

    .benefit-item i {
        color: #800000;
        font-size: 1.2rem;
    }

    .benefit-item span {
        color: #5a0000;
        font-weight: 500;
        font-size: 0.9rem;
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
        width: 250px;
        height: 250px;
        top: 15%;
        right: 10%;
        animation-delay: 0s;
    }

    .decor-2 {
        width: 300px;
        height: 300px;
        bottom: 10%;
        left: 5%;
        animation-delay: -10s;
    }

    .decor-heart {
        position: absolute;
        color: rgba(128, 0, 0, 0.1);
        font-size: 2.5rem;
        animation: float 15s infinite linear;
    }

    .decor-heart-1 {
        top: 20%;
        left: 15%;
        animation-delay: -5s;
    }

    .decor-heart-2 {
        bottom: 20%;
        right: 20%;
        animation-delay: -12s;
    }

    .decor-paw {
        position: absolute;
        opacity: 0.1;
        color: #800000;
        font-size: 2rem;
        animation: float 25s infinite linear;
    }

    .decor-paw-1 {
        top: 30%;
        right: 20%;
        animation-delay: -7s;
    }

    .decor-paw-2 {
        bottom: 30%;
        left: 20%;
        animation-delay: -17s;
    }

    /* Animations */
    @keyframes float {
        0% {
            transform: translate(0, 0) rotate(0deg);
        }
        33% {
            transform: translate(20px, 25px) rotate(120deg);
        }
        66% {
            transform: translate(-15px, 20px) rotate(240deg);
        }
        100% {
            transform: translate(0, 0) rotate(360deg);
        }
    }

    @keyframes pulse {
        0% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.05);
        }
        100% {
            transform: scale(1);
        }
    }

    /* Responsive */
    @media (max-width: 768px) {
        .register-card {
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

        .password-requirements {
            grid-template-columns: 1fr;
        }

        .benefits-info .row {
            flex-direction: column;
            gap: 0.5rem;
        }

        .benefit-item {
            justify-content: flex-start;
            padding: 0.5rem 1rem;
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
    function togglePassword(fieldId) {
        const passwordInput = document.getElementById(fieldId);
        const toggleIcon = passwordInput.parentElement.querySelector('i');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            toggleIcon.className = 'bi bi-eye-slash-fill';
        } else {
            passwordInput.type = 'password';
            toggleIcon.className = 'bi bi-eye-fill';
        }
    }

    function checkPasswordStrength() {
        const password = document.getElementById('password').value;
        const strengthSegments = document.querySelectorAll('.strength-segment');
        const strengthText = document.getElementById('strengthText');
        const requirements = {
            length: document.getElementById('req-length'),
            uppercase: document.getElementById('req-uppercase'),
            lowercase: document.getElementById('req-lowercase'),
            number: document.getElementById('req-number')
        };

        let strength = 0;
        let color = '#dc3545';
        let text = 'Sangat Lemah';

        // Check requirements
        const hasLength = password.length >= 8;
        const hasUppercase = /[A-Z]/.test(password);
        const hasLowercase = /[a-z]/.test(password);
        const hasNumber = /\d/.test(password);

        // Update requirement indicators
        updateRequirement(requirements.length, hasLength);
        updateRequirement(requirements.uppercase, hasUppercase);
        updateRequirement(requirements.lowercase, hasLowercase);
        updateRequirement(requirements.number, hasNumber);

        // Calculate strength
        if (hasLength) strength++;
        if (hasUppercase) strength++;
        if (hasLowercase) strength++;
        if (hasNumber) strength++;

        // Set strength level
        switch(strength) {
            case 1:
                color = '#dc3545';
                text = 'Weak';
                break;
            case 2:
                color = '#fd7e14';
                text = 'Fair';
                break;
            case 3:
                color = '#ffc107';
                text = 'Good';
                break;
            case 4:
                color = '#28a745';
                text = 'Strong';
                break;
            default:
                color = '#e0e0e0';
                text = 'Password strength';
        }

        // Update strength meter
        strengthSegments.forEach((segment, index) => {
            if (index < strength) {
                segment.style.backgroundColor = color;
                segment.style.transform = 'scaleY(1.2)';
            } else {
                segment.style.backgroundColor = '#e0e0e0';
                segment.style.transform = 'scaleY(1)';
            }
        });

        strengthText.textContent = text;
        strengthText.style.color = color;
    }

    function updateRequirement(element, isValid) {
        if (isValid) {
            element.classList.add('valid');
            element.querySelector('i').className = 'bi bi-check-circle-fill';
        } else {
            element.classList.remove('valid');
            element.querySelector('i').className = 'bi bi-circle';
        }
    }

    function checkPasswordMatch() {
        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('password-confirm').value;
        const matchStatus = document.getElementById('matchStatus');
        const icon = matchStatus.querySelector('i');
        const text = matchStatus.querySelector('span');

        if (confirmPassword.length === 0) {
            icon.className = 'bi bi-circle';
            text.textContent = 'Passwords must match';
            matchStatus.style.color = '#666';
            matchStatus.classList.remove('matched');
        } else if (password === confirmPassword) {
            icon.className = 'bi bi-check-circle-fill';
            text.textContent = 'Password matches';
            matchStatus.style.color = '#28a745';
            matchStatus.classList.add('matched');
        } else {
            icon.className = 'bi bi-x-circle-fill';
            text.textContent = 'Passwords do not match';
            matchStatus.style.color = '#dc3545';
            matchStatus.classList.remove('matched');
        }
    }

    // Form validation
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('registerForm');
        const submitBtn = document.getElementById('registerBtn');

        form.addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('password-confirm').value;
            const terms = document.getElementById('terms').checked;

            if (!terms) {
                e.preventDefault();
                alert('Anda harus menyetujui Syarat & Ketentuan');
                return;
            }

            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Password dan konfirmasi password tidak cocok');
                return;
            }

            // Add loading state
            submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i> Membuat Akun...';
            submitBtn.disabled = true;
        });

        // Add input focus effects
        const inputs = document.querySelectorAll('.form-control');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.parentElement.parentElement.classList.add('focused');
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.parentElement.parentElement.classList.remove('focused');
            });
        });
    });
</script>

<!-- Include Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

<!-- Include Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
@endsection