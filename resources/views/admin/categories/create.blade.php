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

    .btn-back:active {
        transform: translateY(-1px);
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
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: linear-gradient(90deg, #28a745, #1e7e34, #28a745);
        background-size: 200% 100%;
        animation: shimmer 2s infinite linear;
    }

    @keyframes shimmer {
        0% { background-position: -200% 0; }
        100% { background-position: 200% 0; }
    }

    .form-card-header {
        background: linear-gradient(135deg, var(--maroon-primary) 0%, var(--maroon-dark) 100%);
        color: var(--text-light);
        padding: 25px 30px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .form-card-header h3 {
        font-size: 1.5rem;
        font-weight: 600;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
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
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 8 8'%3e%3cpath fill='%23198754' d='M2.3 6.73L.6 4.53c-.4-1.04.46-1.4 1.1-.8l1.1 1.4 3.4-3.8c.6-.63 1.6-.27 1.2.7l-4 4.6c-.43.5-.8.4-1.1.1z'/%3e%3c/svg%3e");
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
        background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);
        color: var(--text-light);
        border: none;
        padding: 15px 35px;
        border-radius: var(--border-radius);
        font-weight: 600;
        font-size: 1.1rem;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        transition: var(--transition);
        box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4);
        cursor: pointer;
        position: relative;
        overflow: hidden;
    }

    .btn-submit:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(40, 167, 69, 0.6);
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
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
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

    /* Category Preview */
    .category-preview {
        background: linear-gradient(135deg, #f8f9fa 0%, #f0f0f0 100%);
        border-radius: var(--border-radius);
        padding: 20px;
        margin-top: 15px;
        border: 2px dashed #dee2e6;
        text-align: center;
        transition: var(--transition);
        display: none;
    }

    .category-preview.show {
        display: block;
        animation: fadeInScale 0.5s ease-out;
    }

    @keyframes fadeInScale {
        from { opacity: 0; transform: scale(0.95); }
        to { opacity: 1; transform: scale(1); }
    }

    .category-preview h5 {
        color: var(--maroon-dark);
        margin-bottom: 15px;
        font-size: 1.1rem;
    }

    .category-preview-badge {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: white;
        padding: 12px 20px;
        border-radius: var(--border-radius);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        border-left: 4px solid var(--maroon-primary);
    }

    .category-icon-preview {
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

    .category-name-preview {
        font-weight: 600;
        color: var(--maroon-dark);
        font-size: 1.2rem;
    }

    .category-slug-preview {
        background: #e9ecef;
        color: #495057;
        padding: 4px 10px;
        border-radius: 4px;
        font-family: monospace;
        font-size: 0.9rem;
        margin-top: 5px;
    }

    /* Example Categories */
    .example-categories {
        background: linear-gradient(135deg, #fff5f5 0%, #ffeaea 100%);
        border-radius: var(--border-radius);
        padding: 20px;
        margin-top: 20px;
        border: 2px solid var(--maroon-bg);
    }

    .example-categories h6 {
        color: var(--maroon-dark);
        margin-bottom: 12px;
        font-size: 1rem;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .example-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .example-tag {
        background: white;
        color: var(--maroon-dark);
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 0.9rem;
        font-weight: 500;
        border: 2px solid var(--maroon-bg);
        transition: var(--transition);
        cursor: pointer;
    }

    .example-tag:hover {
        background: var(--maroon-primary);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px var(--shadow-subtle);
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

    /* Slug Preview */
    .slug-info {
        background: linear-gradient(135deg, #e9ecef 0%, #dee2e6 100%);
        border-radius: 8px;
        padding: 15px;
        margin-top: 10px;
        font-size: 0.9rem;
        color: #495057;
    }

    .slug-info code {
        background: white;
        padding: 4px 8px;
        border-radius: 4px;
        font-family: monospace;
        color: var(--maroon-dark);
        font-weight: 600;
    }
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="maroon-container">
    <!-- Header -->
    <div class="page-header">
        <h1 class="page-title">Add New Category</h1>
        <a href="{{ route('admin.categories.index') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Back to Category List
        </a>
    </div>

    <!-- Form Card -->
    <div class="form-card">
        <div class="form-card-header">
            <h3>
                <i class="fas fa-tag"></i>
                Add Category Form
            </h3>
        </div>
        
        <div class="form-card-body">
            <form action="{{ route('admin.categories.store') }}" method="POST" id="categoryForm">
                @csrf

                <!-- Category Name -->
                <div class="form-section">
                    <label for="name" class="form-label">Category Name</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                           id="name" name="name" value="{{ old('name') }}" 
                           placeholder="Example: Dry Food, Wet Food, Toys" required
                           autocomplete="off">
                    
                    @error('name')
                        <div class="invalid-feedback">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </div>
                    @enderror

                    <!-- Slug Preview -->
                    <div class="slug-info mt-3">
                        <i class="fas fa-link me-2"></i>
                        Slug will be generated automatically: <code id="slugPreview">-</code>
                    </div>
                </div>

                <!-- Category Preview -->
                <div class="category-preview" id="categoryPreview">
                    <h5>Category Preview:</h5>
                    <div class="category-preview-badge">
                        <div class="category-icon-preview">
                            <i class="fas fa-tag"></i>
                        </div>
                        <div>
                            <div class="category-name-preview" id="previewName">Category Name</div>
                            <div class="category-slug-preview" id="previewSlug">category-slug</div>
                        </div>
                    </div>
                </div>

                <!-- Example Categories -->

                <!-- Submit Button -->
                <div class="form-section text-center">
                    <button type="submit" class="btn-submit" id="submitBtn">
                        <i class="fas fa-save"></i>
                        <span id="submitText">Save Category</span>
                        <span id="submitLoading" class="d-none">
                            <span class="spinner-border spinner-border-sm" role="status"></span>
                            Saving...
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
        const categoryPreview = document.getElementById('categoryPreview');
        const previewName = document.getElementById('previewName');
        const previewSlug = document.getElementById('previewSlug');
        const slugPreview = document.getElementById('slugPreview');
        const submitBtn = document.getElementById('submitBtn');
        const submitText = document.getElementById('submitText');
        const submitLoading = document.getElementById('submitLoading');
        const exampleTags = document.querySelectorAll('.example-tag');

        // Function to create slug
        function createSlug(text) {
            return text
                .toLowerCase()
                .replace(/[^\w\s-]/g, '') // Remove special characters
                .replace(/\s+/g, '-')     // Replace spaces with hyphens
                .replace(/--+/g, '-')     // Replace multiple hyphens with single hyphen
                .trim();
        }

        // Update preview on input
        nameInput.addEventListener('input', function() {
            const name = this.value.trim();
            
            if (name.length > 0) {
                const slug = createSlug(name);
                
                // Update preview
                previewName.textContent = name;
                previewSlug.textContent = slug;
                slugPreview.textContent = slug;
                
                // Show preview
                categoryPreview.classList.add('show');
                
                // Add valid class if name is valid
                if (name.length >= 2) {
                    this.classList.remove('is-invalid');
                    this.classList.add('is-valid');
                } else {
                    this.classList.remove('is-valid');
                }
            } else {
                categoryPreview.classList.remove('show');
                this.classList.remove('is-valid', 'is-invalid');
            }
        });

        // Example tag click handler
        exampleTags.forEach(tag => {
            tag.addEventListener('click', function() {
                const categoryName = this.getAttribute('data-category');
                nameInput.value = categoryName;
                nameInput.focus();
                
                // Trigger input event
                const event = new Event('input');
                nameInput.dispatchEvent(event);
                
                // Add visual feedback
                this.style.animation = 'pulseValid 0.6s ease-out';
                setTimeout(() => {
                    this.style.animation = '';
                }, 600);
            });
        });

        // Form submission
        categoryForm.addEventListener('submit', function(e) {
            const name = nameInput.value.trim();
            
            if (name.length < 2) {
                e.preventDefault();
                nameInput.classList.add('is-invalid');
                
                // Add error message if not already present
                if (!document.querySelector('.invalid-feedback:not([style*="display"])')) {
                    const errorDiv = document.createElement('div');
                    errorDiv.className = 'invalid-feedback';
                    errorDiv.innerHTML = '<i class="fas fa-exclamation-circle"></i> Nama kategori minimal 2 karakter';
                    nameInput.parentNode.appendChild(errorDiv);
                }
                
                // Shake animation for error
                nameInput.style.animation = 'shake 0.5s ease-in-out';
                setTimeout(() => {
                    nameInput.style.animation = '';
                }, 500);
                return;
            }

            // Show loading state
            submitText.classList.add('d-none');
            submitLoading.classList.remove('d-none');
            submitBtn.disabled = true;
        });

        // Check for existing errors on page load
        const hasError = document.querySelector('.is-invalid');
        if (hasError) {
            categoryPreview.classList.add('show');
            hasError.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
        }

        // Auto-focus on name input
        setTimeout(() => {
            nameInput.focus();
        }, 300);

        // Add shake animation for errors
        const style = document.createElement('style');
        style.textContent = `
            @keyframes shake {
                0%, 100% { transform: translateX(0); }
                10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
                20%, 40%, 60%, 80% { transform: translateX(5px); }
            }
            
            .example-tag {
                cursor: pointer;
                user-select: none;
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
        `;
        document.head.appendChild(style);
    });
</script>
@endsection