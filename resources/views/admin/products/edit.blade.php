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
        --success-color: #28a745;
        --warning-color: #ffc107;
        --danger-color: #dc3545;
    }

    .maroon-container {
        max-width: 1200px;
        margin: 0 auto;
        animation: fadeIn 0.8s ease-out;
        padding: 20px;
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
        animation: slideInDown 0.6s ease-out;
    }

    @keyframes slideInDown {
        from { opacity: 0; transform: translateY(-30px); }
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
        width: 60px;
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
        animation: slideInUp 0.8s ease-out backwards;
        animation-delay: 0.2s;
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

    .form-label {
        font-weight: 600;
        color: var(--maroon-dark);
        margin-bottom: 8px;
        display: block;
    }

    .form-label::after {
        content: '*';
        color: var(--danger-color);
        margin-left: 4px;
    }

    .form-control, .form-select {
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        padding: 12px 15px;
        font-size: 1rem;
        transition: var(--transition);
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }

    .form-control:focus, .form-select:focus {
        border-color: var(--maroon-primary);
        box-shadow: 0 0 0 0.25rem rgba(128, 0, 0, 0.25);
        outline: none;
    }

    .form-control.is-invalid, .form-select.is-invalid {
        border-color: var(--danger-color);
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc3545'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath stroke-linejoin='round' d='M5.8 3.6h.4L6 6.5z'/%3e%3ccircle cx='6' cy='8.2' r='.6' fill='%23dc3545' stroke='none'/%3e%3c/svg%3e");
    }

    .form-control.is-valid, .form-select.is-valid {
        border-color: var(--success-color);
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 8 8'%3e%3cpath fill='%23198754' d='M2.3 6.73L.6 4.53c-.4-1.04.46-1.4 1.1-.8l1.1 1.4 3.4-3.8c.6-.63 1.6-.27 1.2.7l-4 4.6c-.43.5-.8.4-1.1.1z'/%3e%3c/svg%3e");
    }

    .invalid-feedback {
        color: var(--danger-color);
        font-size: 0.875rem;
        margin-top: 5px;
        animation: fadeInError 0.3s ease-out;
    }

    @keyframes fadeInError {
        from { opacity: 0; transform: translateY(-5px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .form-text {
        color: #6c757d;
        font-size: 0.875rem;
        margin-top: 5px;
    }

    .image-section {
        background: linear-gradient(135deg, #f8f9fa 0%, #f0f0f0 100%);
        border-radius: var(--border-radius);
        padding: 25px;
        margin-bottom: 25px;
        border: 2px solid #eee;
        transition: var(--transition);
    }

    .image-section:hover {
        border-color: var(--maroon-light);
        box-shadow: 0 5px 15px var(--shadow-subtle);
    }

    .current-image-container {
        text-align: center;
        margin-bottom: 20px;
        animation: fadeInScale 0.5s ease-out;
    }

    @keyframes fadeInScale {
        from { opacity: 0; transform: scale(0.95); }
        to { opacity: 1; transform: scale(1); }
    }

    .current-image {
        max-height: 200px;
        border-radius: 8px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        transition: var(--transition);
        border: 3px solid white;
    }

    .current-image:hover {
        transform: scale(1.03);
        box-shadow: 0 8px 25px rgba(0,0,0,0.3);
    }

    .image-upload-area {
        border: 3px dashed #ddd;
        border-radius: var(--border-radius);
        padding: 25px;
        text-align: center;
        background: #fafafa;
        transition: var(--transition);
        cursor: pointer;
        position: relative;
        overflow: hidden;
    }

    .image-upload-area:hover {
        border-color: var(--maroon-primary);
        background: #fff5f5;
    }

    .image-upload-area.dragover {
        border-color: var(--maroon-primary);
        background: rgba(128, 0, 0, 0.05);
    }

    .image-upload-icon {
        font-size: 3rem;
        color: var(--maroon-light);
        margin-bottom: 15px;
    }

    .image-upload-text {
        color: var(--maroon-dark);
        font-weight: 500;
        margin-bottom: 10px;
    }

    .image-preview {
        width: 100%;
        height: 200px;
        border-radius: 8px;
        overflow: hidden;
        margin-top: 15px;
        border: 2px solid #eee;
        position: relative;
        transition: var(--transition);
        animation: previewPop 0.5s ease-out;
    }

    @keyframes previewPop {
        from { opacity: 0; transform: scale(0.95); }
        to { opacity: 1; transform: scale(1); }
    }

    .image-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .image-preview:hover {
        transform: scale(1.02);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .btn-remove-image {
        background: linear-gradient(135deg, var(--danger-color) 0%, #c82333 100%);
        color: white;
        border: none;
        border-radius: 20px;
        padding: 8px 20px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: var(--transition);
        box-shadow: 0 3px 10px rgba(220, 53, 69, 0.3);
        margin-top: 10px;
    }

    .btn-remove-image:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(220, 53, 69, 0.4);
    }

    .btn-submit {
        background: linear-gradient(135deg, var(--warning-color) 0%, #e0a800 100%);
        color: #212529;
        border: none;
        padding: 15px 30px;
        border-radius: var(--border-radius);
        font-weight: 600;
        font-size: 1.1rem;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        transition: var(--transition);
        box-shadow: 0 6px 20px rgba(255, 193, 7, 0.4);
        margin-top: 20px;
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

    .required-note {
        color: var(--danger-color);
        font-size: 0.9rem;
        margin-top: 20px;
        text-align: center;
        font-style: italic;
    }

    .form-section {
        margin-bottom: 25px;
        padding-bottom: 20px;
        border-bottom: 1px solid #eee;
        animation: fadeInSection 0.5s ease-out backwards;
    }

    .form-section:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }

    @keyframes fadeInSection {
        from { opacity: 0; transform: translateX(-10px); }
        to { opacity: 1; transform: translateX(0); }
    }

    .form-section:nth-child(1) { animation-delay: 0.3s; }
    .form-section:nth-child(2) { animation-delay: 0.4s; }
    .form-section:nth-child(3) { animation-delay: 0.5s; }
    .form-section:nth-child(4) { animation-delay: 0.6s; }

    /* Form Check Styling */
    .form-check {
        margin: 15px 0;
        padding-left: 2.5rem;
    }

    .form-check-input {
        width: 1.2rem;
        height: 1.2rem;
        margin-left: -2.5rem;
        margin-top: 0.2rem;
        border: 2px solid #adb5bd;
        transition: var(--transition);
    }

    .form-check-input:checked {
        background-color: var(--danger-color);
        border-color: var(--danger-color);
    }

    .form-check-input:focus {
        border-color: var(--maroon-primary);
        box-shadow: 0 0 0 0.25rem rgba(128, 0, 0, 0.25);
    }

    .form-check-label {
        font-weight: 500;
        color: #495057;
        cursor: pointer;
        transition: var(--transition);
    }

    .form-check:hover .form-check-label {
        color: var(--maroon-dark);
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .maroon-container {
            padding: 15px;
        }
        
        .page-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }
        
        .page-title {
            font-size: 1.7rem;
        }
        
        .form-card-body {
            padding: 20px;
        }
        
        .form-section {
            margin-bottom: 20px;
            padding-bottom: 15px;
        }
        
        .form-card::before {
            top: 15px;
            right: -25px;
            padding: 6px 30px;
            font-size: 0.8rem;
        }
    }

    /* Animation for form elements */
    .form-group {
        animation: fadeInUp 0.5s ease-out backwards;
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .form-group:nth-child(1) { animation-delay: 0.2s; }
    .form-group:nth-child(2) { animation-delay: 0.3s; }
    .form-group:nth-child(3) { animation-delay: 0.4s; }
    .form-group:nth-child(4) { animation-delay: 0.5s; }
    .form-group:nth-child(5) { animation-delay: 0.6s; }

    /* Product Info Badge */
    .product-info-badge {
        background: linear-gradient(135deg, var(--maroon-light) 0%, var(--maroon-primary) 100%);
        color: white;
        padding: 8px 15px;
        border-radius: 20px;
        font-size: 0.9rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 15px;
        box-shadow: 0 3px 10px var(--shadow-subtle);
    }
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="maroon-container">
    <!-- Header -->
    <div class="page-header">
        <h1 class="page-title">Edit Product</h1>
        <a href="{{ route('admin.products.index') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Back to Product List
        </a>
    </div>

    <!-- Form Card -->
    <div class="form-card">
        <div class="form-card-header">
            <h3>
                <i class="fas fa-edit"></i>
                Edit Product Data: <span class="text-warning">{{ $product->name }}</span>
            </h3>
        </div>
        
        <div class="form-card-body">
            <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" id="productForm">
                @csrf
                @method('PUT')

                <div class="product-info-badge">
                    <i class="fas fa-info-circle"></i>
                    ID Product: {{ $product->id }} | Date Created: {{ $product->created_at->format('d/m/Y') }}
                </div>

                <div class="row">
                    <!-- Left Column -->
                    <div class="col-lg-8">
                        <!-- Product Name -->
                        <div class="form-section">
                            <label for="name" class="form-label">Product Name</label>
                            <div class="form-group">
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                       id="name" name="name" value="{{ old('name', $product->name) }}" 
                                       placeholder="Enter product name" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Product Description -->
                        <div class="form-section">
                            <label for="description" class="form-label">Product Description</label>
                            <div class="form-group">
                                <textarea class="form-control @error('description') is-invalid @enderror" 
                                          id="description" name="description" rows="6" 
                                          placeholder="Describe the product in detail" required>{{ old('description', $product->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Price and Stock -->
                        <div class="form-section">
                            <div class="row">
                                <div class="col-md-6">
    <label for="price" class="form-label">Price (Rp)</label>
    <div class="form-group">
        <div class="input-group">
            <span class="input-group-text bg-maroon text-white">Rp</span>
            <!-- PAKAI TYPE TEXT BUKAN NUMBER -->
            <input type="text" class="form-control @error('price') is-invalid @enderror" 
                   id="price" name="price" 
                   value="{{ old('price', number_format($product->price, 0, ',', '.')) }}" 
                   placeholder="0" required>
        </div>
        <small class="form-text">Enter price: 16000 or 16.000 (will be saved as 16000)</small>
        @error('price')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>
</div>
                                <div class="col-md-6">
                                    <label for="stock" class="form-label">Available Stock</label>
                                    <div class="form-group">
                                        <input type="number" class="form-control @error('stock') is-invalid @enderror" 
                                               id="stock" name="stock" value="{{ old('stock', $product->stock) }}" 
                                               min="0" placeholder="0" required>
                                        @error('stock')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Category -->
                        <div class="form-section">
                            <label for="category_id" class="form-label">Product Category</label>
                            <div class="form-group">
                                <select class="form-select @error('category_id') is-invalid @enderror" 
                                        id="category_id" name="category_id" required>
                                    <option value="">Select Product Category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" 
                                                {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="col-lg-4">
                        <!-- Current Image -->
                        <div class="form-section image-section">
                            <label class="form-label d-block">Current Image</label>
                            
                            @if($product->image)
                                <div class="current-image-container">
                                    <img src="{{ asset('storage/' . $product->image) }}" 
                                         alt="{{ $product->name }}" 
                                         class="current-image mb-3">
                                    
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" 
                                               id="remove_image" name="remove_image" value="1">
                                        <label class="form-check-label" for="remove_image">
                                            <i class="fas fa-trash text-danger me-2"></i>
                                            Remove current image
                                        </label>
                                    </div>
                                </div>
                            @else
                                <div class="alert alert-warning text-center">
                                    <i class="fas fa-image fa-2x mb-2"></i>
                                    <p class="mb-0">No image available for this product</p>
                                </div>
                            @endif
                        </div>

                        <!-- New Image Upload -->
                        <div class="form-section">
                            <label for="image" class="form-label">New Image (Optional)</label>
                            <div class="image-upload-area" id="imageUploadArea">
                                <div class="image-upload-icon">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                </div>
                                <div class="image-upload-text">
                                    Click or drag & drop to upload new image
                                </div>
                                <small class="text-muted d-block">Maximum size 2MB. Format: JPG, PNG, GIF</small>
                                
                                <input type="file" class="form-control d-none @error('image') is-invalid @enderror" 
                                       id="image" name="image" accept="image/*">
                                
                                <div id="imagePreviewContainer" class="mt-3 d-none">
                                    <div class="image-preview">
                                        <img id="imagePreview" src="#" alt="Preview Gambar Baru">
                                    </div>
                                    <button type="button" class="btn-remove-image w-100" id="removeNewImageBtn">
                                        <i class="fas fa-times"></i> Cancel Upload
                                    </button>
                                </div>
                                
                                @error('image')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="form-section">
                            <button type="submit" class="btn-submit" id="submitBtn">
                                <i class="fas fa-sync-alt"></i>
                                <span id="submitText">Update Product</span>
                                <span id="submitLoading" class="d-none">
                                    <span class="spinner-border spinner-border-sm" role="status"></span>
                                    Updating...
                                </span>
                            </button>
                            
                            <div class="required-note">
                                * This field is required
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Elements
        const imageInput = document.getElementById('image');
        const imageUploadArea = document.getElementById('imageUploadArea');
        const imagePreviewContainer = document.getElementById('imagePreviewContainer');
        const imagePreview = document.getElementById('imagePreview');
        const removeNewImageBtn = document.getElementById('removeNewImageBtn');
        const removeImageCheckbox = document.getElementById('remove_image');
        const productForm = document.getElementById('productForm');
        const submitBtn = document.getElementById('submitBtn');
        const submitText = document.getElementById('submitText');
        const submitLoading = document.getElementById('submitLoading');
        const priceInput = document.getElementById('price');
        const priceRawInput = document.getElementById('price_raw');

        // Format harga untuk tampilan
        function formatRupiah(value) {
            // Hapus semua karakter non-digit
            let number = value.replace(/\D/g, '');
            
            // Format dengan titik sebagai pemisah ribuan
            if (number) {
                number = parseInt(number).toLocaleString('id-ID');
            }
            
            return number;
        }

        // Hapus format untuk disimpan ke database
        function cleanRupiah(value) {
            return value.replace(/\D/g, '');
        }

        // Format harga saat input
        priceInput.addEventListener('input', function() {
            // Format tampilan
            this.value = formatRupiah(this.value);
            
            // Simpan nilai bersih ke hidden input
            priceRawInput.value = cleanRupiah(this.value);
        });

        // Format harga saat halaman dimuat
        if (priceInput.value) {
            priceInput.value = formatRupiah(priceInput.value);
            if (!priceRawInput.value) {
                priceRawInput.value = cleanRupiah(priceInput.value);
            }
        }

        // Sebelum form dikirim, pastikan price_raw terisi
        productForm.addEventListener('submit', function(e) {
            // Pastikan price_raw terisi dengan nilai bersih
            if (!priceRawInput.value && priceInput.value) {
                priceRawInput.value = cleanRupiah(priceInput.value);
            }
            
            // Validasi minimal harga 100
            if (parseInt(priceRawInput.value) < 100) {
                e.preventDefault();
                alert('Harga minimal Rp 100');
                priceInput.focus();
                return false;
            }
            
            // Show loading state
            submitText.classList.add('d-none');
            submitLoading.classList.remove('d-none');
            submitBtn.disabled = true;
        });

        // Current image removal effect
        if (removeImageCheckbox) {
            removeImageCheckbox.addEventListener('change', function() {
                const currentImage = document.querySelector('.current-image');
                if (this.checked) {
                    currentImage.style.opacity = '0.5';
                    currentImage.style.filter = 'grayscale(100%)';
                    currentImage.style.boxShadow = '0 0 10px red';
                    
                    // Add warning effect
                    const container = currentImage.parentElement;
                    const warning = document.createElement('div');
                    warning.className = 'alert alert-danger mt-2';
                    warning.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Gambar akan dihapus saat disimpan';
                    container.appendChild(warning);
                    
                    // Remove warning when unchecked
                    this.addEventListener('change', function() {
                        if (!this.checked) {
                            currentImage.style.opacity = '1';
                            currentImage.style.filter = 'none';
                            currentImage.style.boxShadow = '';
                            warning.remove();
                        }
                    });
                }
            });
        }

        // Drag and drop functionality
        imageUploadArea.addEventListener('click', () => imageInput.click());
        
        imageUploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            imageUploadArea.classList.add('dragover');
        });
        
        imageUploadArea.addEventListener('dragleave', () => {
            imageUploadArea.classList.remove('dragover');
        });
        
        imageUploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            imageUploadArea.classList.remove('dragover');
            
            if (e.dataTransfer.files.length) {
                imageInput.files = e.dataTransfer.files;
                previewImage(e.dataTransfer.files[0]);
            }
        });

        // Image preview
        imageInput.addEventListener('change', function(e) {
            if (this.files && this.files[0]) {
                previewImage(this.files[0]);
            }
        });

        function previewImage(file) {
            if (!file.type.match('image.*')) {
                alert('Silakan pilih file gambar (JPG, PNG, GIF)');
                return;
            }
            
            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran file maksimal 2MB');
                return;
            }
            
            const reader = new FileReader();
            reader.onload = function(e) {
                imagePreview.src = e.target.result;
                imagePreviewContainer.classList.remove('d-none');
                imageUploadArea.style.padding = '15px';
            }
            reader.readAsDataURL(file);
        }

        // Remove new image
        removeNewImageBtn.addEventListener('click', function() {
            imageInput.value = '';
            imagePreviewContainer.classList.add('d-none');
            imageUploadArea.style.padding = '25px';
        });

        // Input animations and validations
        const formControls = document.querySelectorAll('.form-control, .form-select');
        formControls.forEach(control => {
            // Add focus effect
            control.addEventListener('focus', function() {
                this.parentElement.classList.add('focused');
                this.style.backgroundColor = '#fffaf0';
            });
            
            control.addEventListener('blur', function() {
                this.parentElement.classList.remove('focused');
                this.style.backgroundColor = '';
            });
            
            // Add validation styling on input
            control.addEventListener('input', function() {
                if (this.value.trim() !== '') {
                    this.classList.add('is-valid');
                    this.classList.remove('is-invalid');
                } else {
                    this.classList.remove('is-valid', 'is-invalid');
                }
            });
            
            // Check initial values
            if (control.value.trim() !== '') {
                control.classList.add('is-valid');
            }
        });

        // Add smooth scrolling to invalid fields
        const invalidFields = document.querySelectorAll('.is-invalid');
        if (invalidFields.length > 0) {
            setTimeout(() => {
                invalidFields[0].scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
            }, 300);
        }

        // Confirmation for form changes
        let formChanged = false;
        const initialFormData = new FormData(productForm);
        
        productForm.addEventListener('input', function() {
            formChanged = true;
        });
        
        window.addEventListener('beforeunload', function(e) {
            if (formChanged) {
                e.preventDefault();
                e.returnValue = 'Perubahan yang belum disimpan akan hilang. Yakin ingin meninggalkan halaman?';
            }
        });
    });

    // Style for input group
    const style = document.createElement('style');
    style.textContent = `
        .bg-maroon {
            background: linear-gradient(135deg, var(--maroon-primary) 0%, var(--maroon-dark) 100%) !important;
            border-color: var(--maroon-dark) !important;
            color: white !important;
            font-weight: 600;
        }
        
        .input-group-text {
            border-radius: 8px 0 0 8px !important;
        }
        
        .form-control:focus + .input-group-text {
            border-color: var(--maroon-primary) !important;
        }
        
        .form-group.focused .form-label {
            color: var(--maroon-primary);
            font-weight: 700;
        }
        
        .alert-warning {
            background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
            border: 2px dashed #ffc107;
            border-radius: var(--border-radius);
        }
        
        .text-warning {
            color: #e0a800 !important;
            font-weight: 600;
        }
    `;
    document.head.appendChild(style);
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const priceInput = document.getElementById('price');
    
    // Format harga saat input
    priceInput.addEventListener('input', function() {
        // Hapus semua karakter non-digit
        let value = this.value.replace(/\D/g, '');
        
        // Format dengan titik sebagai pemisah ribuan
        if (value) {
            this.value = parseInt(value).toLocaleString('id-ID');
        }
    });
    
    // Saat form submit, bersihkan format ribuan
    const productForm = document.getElementById('productForm');
    if (productForm) {
        productForm.addEventListener('submit', function() {
            // Hapus titik sebelum dikirim
            if (priceInput.value) {
                priceInput.value = priceInput.value.replace(/\./g, '');
            }
        });
    }
});
</script>
@endsection