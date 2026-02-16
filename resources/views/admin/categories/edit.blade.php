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
        --warning-color: #ffc107;
    }

    .maroon-container {
        max-width: 800px;
        margin: 0 auto;
        padding: 20px;
        animation: fadeIn 0.6s ease-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        animation: slideInDown 0.5s ease-out;
        flex-wrap: wrap;
        gap: 15px;
    }

    @keyframes slideInDown {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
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

    .btn-back {
        background: linear-gradient(135deg, var(--maroon-dark) 0%, var(--maroon-primary) 100%);
        color: var(--text-light);
        border: none;
        padding: 12px 24px;
        border-radius: var(--border-radius);
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: var(--transition);
        box-shadow: 0 4px 15px var(--shadow-strong);
    }

    .btn-back:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px var(--shadow-strong);
        color: var(--text-light);
    }

    .form-card {
        background: var(--text-light);
        border-radius: var(--border-radius);
        overflow: hidden;
        box-shadow: 0 10px 30px var(--shadow-strong);
        animation: slideInUp 0.6s ease-out backwards;
        animation-delay: 0.1s;
        border: none;
        position: relative;
    }

    @keyframes slideInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .form-card::before {
        content: 'EDIT MODE';
        position: absolute;
        top: 20px;
        right: -30px;
        background: linear-gradient(135deg, var(--warning-color), #e0a800);
        color: #212529;
        padding: 8px 40px;
        font-weight: 700;
        font-size: 0.9rem;
        transform: rotate(45deg);
        box-shadow: 0 3px 10px rgba(0,0,0,0.2);
        z-index: 1;
        letter-spacing: 1px;
    }

    .form-card-header {
        background: linear-gradient(135deg, var(--maroon-primary) 0%, var(--maroon-dark) 100%);
        color: var(--text-light);
        padding: 25px 30px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        position: relative;
        overflow: hidden;
    }

    .form-card-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 100%;
        background: linear-gradient(45deg, transparent 30%, rgba(255,255,255,0.1) 50%, transparent 70%);
        animation: shimmer 3s infinite;
    }

    @keyframes shimmer {
        0% { transform: translateX(-100%); }
        100% { transform: translateX(100%); }
    }

    .form-card-header h3 {
        font-size: 1.5rem;
        font-weight: 600;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
        position: relative;
        z-index: 1;
    }

    .form-card-body {
        padding: 30px;
    }

    .form-section {
        margin-bottom: 30px;
        animation: fadeInUp 0.5s ease-out backwards;
        animation-delay: 0.2s;
    }

    .form-label {
        font-weight: 600;
        color: var(--maroon-dark);
        margin-bottom: 10px;
        display: block;
        font-size: 1.1rem;
    }

    .form-label::after {
        content: '*';
        color: #dc3545;
        margin-left: 4px;
    }

    .form-control {
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        padding: 14px 16px;
        font-size: 1rem;
        transition: var(--transition);
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        background: #fff;
    }

    .form-control:focus {
        border-color: var(--maroon-primary);
        box-shadow: 0 0 0 0.25rem rgba(128, 0, 0, 0.25);
        outline: none;
        background: #fffaf0;
    }

    .form-control.is-invalid {
        border-color: #dc3545;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc3545'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath stroke-linejoin='round' d='M5.8 3.6h.4L6 6.5z'/%3e%3ccircle cx='6' cy='8.2' r='.6' fill='%23dc3545' stroke='none'/%3e%3c/svg%3e");
    }

    .form-control.is-valid {
        border-color: #28a745;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org2000/svg' viewBox='0 0 8 8'%3e%3cpath fill='%23198754' d='M2.3 6.73L.6 4.53c-.4-1.04.46-1.4 1.1-.8l1.1 1.4 3.4-3.8c.6-.63 1.6-.27 1.2.7l-4 4.6c-.43.5-.8.4-1.1.1z'/%3e%3c/svg%3e");
    }

    .invalid-feedback {
        color: #dc3545;
        font-size: 0.9rem;
        margin-top: 6px;
        animation: fadeInError 0.3s ease-out;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    @keyframes fadeInError {
        from { opacity: 0; transform: translateY(-5px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .form-text {
        color: #6c757d;
        font-size: 0.9rem;
        margin-top: 8px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .btn-submit {
        background: linear-gradient(135deg, var(--warning-color) 0%, #e0a800 100%);
        color: #212529;
        border: none;
        padding: 15px 35px;
        border-radius: var(--border-radius);
        font-weight: 600;
        font-size: 1.1rem;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        transition: var(--transition);
        box-shadow: 0 6px 20px rgba(255, 193, 7, 0.4);
        cursor: pointer;
        position: relative;
        overflow: hidden;
    }

    .btn-submit:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(255, 193, 7, 0.6);
        color: #212529;
    }

    .btn-submit:active {
        transform: translateY(-1px);
    }

    .btn-submit:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none !important;
    }

    .btn-submit::after {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
        transition: 0.5s;
    }

    .btn-submit:hover::after {
        left: 100%;
    }

    .required-note {
        color: #dc3545;
        font-size: 0.9rem;
        margin-top: 20px;
        text-align: center;
        font-style: italic;
    }

    /* Category Info */
    .category-info {
        background: linear-gradient(135deg, #f8f9fa 0%, #f0f0f0 100%);
        border-radius: var(--border-radius);
        padding: 20px;
        margin-bottom: 25px;
        border: 2px solid #dee2e6;
        animation: fadeIn 0.6s ease-out;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
        margin-top: 15px;
    }

    .info-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px;
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.05);
    }

    .info-icon {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        background: linear-gradient(135deg, var(--maroon-primary) 0%, var(--maroon-dark) 100%);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }

    .info-content h5 {
        margin: 0;
        color: var(--maroon-dark);
        font-size: 0.9rem;
        font-weight: 600;
    }

    .info-content p {
        margin: 4px 0 0;
        color: #495057;
        font-size: 1rem;
        font-weight: 500;
    }

    /* Slug Preview */
    .slug-info {
        background: linear-gradient(135deg, #e9ecef 0%, #dee2e6 100%);
        border-radius: 8px;
        padding: 15px;
        margin-top: 15px;
        font-size: 0.9rem;
        color: #495057;
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .slug-info code {
        background: white;
        padding: 6px 12px;
        border-radius: 4px;
        font-family: monospace;
        color: var(--maroon-dark);
        font-weight: 600;
        border: 1px solid #ced4da;
    }

    /* Warning Alert */
    .warning-alert {
        background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
        border: 2px solid #ffc107;
        border-radius: var(--border-radius);
        padding: 15px 20px;
        margin-bottom: 25px;
        color: #856404;
        animation: slideInRight 0.5s ease-out;
    }

    .warning-alert h5 {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 10px;
        color: #856404;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .maroon-container {
            padding: 15px;
        }
        
        .page-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .page-title {
            font-size: 1.7rem;
        }
        
        .form-card-body {
            padding: 20px;
        }
        
        .form-control {
            padding: 12px 14px;
        }
        
        .btn-submit {
            width: 100%;
            justify-content: center;
        }
        
        .form-card::before {
            top: 15px;
            right: -25px;
            padding: 6px 30px;
            font-size: 0.8rem;
        }
        
        .info-grid {
            grid-template-columns: 1fr;
        }
    }

    /* Animation for input */
    @keyframes pulseValid {
        0% { box-shadow: 0 0 0 0 rgba(40, 167, 69, 0.4); }
        70% { box-shadow: 0 0 0 6px rgba(40, 167, 69, 0); }
        100% { box-shadow: 0 0 0 0 rgba(40, 167, 69, 0); }
    }

    .form-control.is-valid {
        animation: pulseValid 0.6s ease-out;
    }

    /* Current Value Display */
    .current-value {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #e9ecef;
        padding: 6px 12px;
        border-radius: 4px;
        margin-left: 10px;
        font-size: 0.9rem;
        color: #495057;
        border: 1px dashed #adb5bd;
    }

    .current-value span {
        font-weight: 600;
        color: var(--maroon-dark);
    }
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="maroon-container">
    <!-- Header -->
    <div class="page-header">
        <h1 class="page-title">Edit Category</h1>
        <a href="{{ route('admin.categories.index') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Back to Category List
        </a>
    </div>

    <!-- Category Info -->
    <div class="category-info">
        <h4 style="color: var(--maroon-dark); margin-bottom: 15px;">
            <i class="fas fa-info-circle me-2"></i>
            Category Information
        </h4>
        <div class="info-grid">
            <div class="info-item">
                <div class="info-icon">
                    <i class="fas fa-hashtag"></i>
                </div>
                <div class="info-content">
                    <h5>ID Category</h5>
                    <p>{{ $category->id }}</p>
                </div>
            </div>
            
            <div class="info-item">
                <div class="info-icon">
                    <i class="fas fa-box"></i>
                </div>
                <div class="info-content">
                    <h5>Product Count</h5>
                    <p>{{ $category->products()->count() }} products</p>
                </div>
            </div>
            
            <div class="info-item">
                <div class="info-icon">
                    <i class="far fa-calendar"></i>
                </div>
                <div class="info-content">
                    <h5>Created At</h5>
                    <p>{{ $category->created_at->format('d F Y') }}</p>
                </div>
            </div>
            
            <div class="info-item">
                <div class="info-icon">
                    <i class="fas fa-sync-alt"></i>
                </div>
                <div class="info-content">
                    <h5>Last Updated</h5>
                    <p>{{ $category->updated_at->diffForHumans() }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Warning Alert -->
    <div class="warning-alert">
        <h5>
            <i class="fas fa-exclamation-triangle"></i>
           ATTENTION!
        </h5>
        <p class="mb-0">
            Changing the category name will affect all products in this category. Please ensure this change is necessary.
        </p>
    </div>

    <!-- Form Card -->
    <div class="form-card">
        <div class="form-card-header">
            <h3>
                <i class="fas fa-edit"></i>
                Edit Category Data
            </h3>
        </div>
        
        <div class="form-card-body">
            <form action="{{ route('admin.categories.update', $category) }}" method="POST" id="categoryForm">
                @csrf
                @method('PUT')

                <!-- Category Name -->
                <div class="form-section">
                    <label for="name" class="form-label">
                        Category Name
                        <span class="current-value">
                            <i class="fas fa-history"></i>
                            Current: <span id="currentName">{{ $category->name }}</span>
                        </span>
                    </label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                           id="name" name="name" value="{{ old('name', $category->name) }}" 
                           placeholder="Enter new category name" required
                           autocomplete="off">
                    
                    @error('name')
                        <div class="invalid-feedback">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </div>
                    @enderror

                    <!-- Slug Preview -->
                    <div class="slug-info">
                        <i class="fas fa-link"></i>
                        <span>Current Slug:</span>
                        <code id="currentSlug">{{ $category->slug }}</code>
                        <i class="fas fa-arrow-right ms-3"></i>
                        <span>New Slug:</span>
                        <code id="newSlug">{{ $category->slug }}</code>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="form-section text-center">
                    <button type="submit" class="btn-submit" id="submitBtn">
                        <i class="fas fa-sync-alt"></i>
                        <span id="submitText">Update Category</span>
                        <span id="submitLoading" class="d-none">
                            <span class="spinner-border spinner-border-sm" role="status"></span>
                            Updating...
                        </span>
                    </button>
                    
                    <div class="required-note">
                        * Required field
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const nameInput = document.getElementById('name');
        const categoryForm = document.getElementById('categoryForm');
        const currentName = document.getElementById('currentName');
        const currentSlug = document.getElementById('currentSlug');
        const newSlug = document.getElementById('newSlug');
        const submitBtn = document.getElementById('submitBtn');
        const submitText = document.getElementById('submitText');
        const submitLoading = document.getElementById('submitLoading');
        const originalName = '{{ $category->name }}';
        const originalSlug = '{{ $category->slug }}';

        // Function to create slug
        function createSlug(text) {
            return text
                .toLowerCase()
                .replace(/[^\w\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/--+/g, '-')
                .trim();
        }

        // Update slug preview on input
        nameInput.addEventListener('input', function() {
            const name = this.value.trim();
            const newSlugValue = createSlug(name);
            
            newSlug.textContent = newSlugValue;
            
            // Add visual feedback if name is different
            if (name !== originalName && name.length > 0) {
                this.classList.add('is-valid');
                currentName.style.color = '#ffc107';
                currentName.style.fontWeight = '600';
            } else {
                this.classList.remove('is-valid');
                currentName.style.color = '';
                currentName.style.fontWeight = '';
            }
            
            // Check if name is valid
            if (name.length >= 2) {
                this.classList.remove('is-invalid');
            }
        });

        // Form submission
        categoryForm.addEventListener('submit', function(e) {
            const name = nameInput.value.trim();
            
            // Validation
            if (name.length < 2) {
                e.preventDefault();
                nameInput.classList.add('is-invalid');
                
                if (!document.querySelector('.invalid-feedback:not([style*="display"])')) {
                    const errorDiv = document.createElement('div');
                    errorDiv.className = 'invalid-feedback';
                    errorDiv.innerHTML = '<i class="fas fa-exclamation-circle"></i> Nama kategori minimal 2 karakter';
                    nameInput.parentNode.appendChild(errorDiv);
                }
                
                // Shake animation
                nameInput.style.animation = 'shake 0.5s ease-in-out';
                setTimeout(() => {
                    nameInput.style.animation = '';
                }, 500);
                return;
            }

            // Ask for confirmation if name has changed
            if (name !== originalName) {
                if (!confirm(`Changing the category name from "${originalName}" to "${name}" will affect all products in this category. Continue?`)) {
                    e.preventDefault();
                    return;
                }
            }

            // Show loading state
            submitText.classList.add('d-none');
            submitLoading.classList.remove('d-none');
            submitBtn.disabled = true;
            
            // Change button text
            setTimeout(() => {
                submitBtn.innerHTML = `
                    <i class="fas fa-spinner fa-spin"></i>
                    <span>Menyimpan perubahan...</span>
                `;
            }, 1000);
        });

        // Check for existing errors on page load
        const hasError = document.querySelector('.is-invalid');
        if (hasError) {
            hasError.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
        }

        // Auto-focus on name input and select all text
        setTimeout(() => {
            nameInput.focus();
            nameInput.select();
            
            // Highlight if value is different from original
            if (nameInput.value !== originalName) {
                nameInput.classList.add('is-valid');
                currentName.style.color = '#ffc107';
                currentName.style.fontWeight = '600';
            }
        }, 300);

        // Before unload warning if changes were made
        let formChanged = false;
        nameInput.addEventListener('input', function() {
            formChanged = this.value !== originalName;
        });

        window.addEventListener('beforeunload', function(e) {
            if (formChanged) {
                e.preventDefault();
                e.returnValue = 'Perubahan yang belum disimpan akan hilang. Yakin ingin meninggalkan halaman?';
            }
        });

        // Add shake animation for errors
        const style = document.createElement('style');
        style.textContent = `
            @keyframes shake {
                0%, 100% { transform: translateX(0); }
                10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
                20%, 40%, 60%, 80% { transform: translateX(5px); }
            }
            
            .form-control.is-valid {
                border-color: #28a745;
                background-position: right calc(.375em + .1875rem) center;
                background-repeat: no-repeat;
                background-size: calc(.75em + .375rem) calc(.75em + .375rem);
            }
            
            .form-control.is-invalid {
                border-color: #dc3545;
                background-position: right calc(.375em + .1875rem) center;
                background-repeat: no-repeat;
                background-size: calc(.75em + .375rem) calc(.75em + .375rem);
            }
            
            .text-warning {
                color: #ffc107 !important;
            }
        `;
        document.head.appendChild(style);
    });
</script>
@endsection