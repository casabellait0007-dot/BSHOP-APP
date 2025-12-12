@extends('merchant.template.main')

@section('content')
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-plus-circle text-primary me-2"></i>Create Brand
                </h5>
                <a href="{{ route('brands.index') }}" class="btn btn-outline-danger">
                    <i class="fas fa-arrow-left me-1"></i> Back
                </a>
            </div>
        </div>
        <div class="card-body">
            <form action="{{ route('brands.store') }}" method="POST" enctype="multipart/form-data" id="brandForm">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="name" class="form-label">
                                <i class="fas fa-tag text-primary me-1"></i>Brand Name *
                            </label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name') }}" 
                                   placeholder="e.g., Apple, Samsung" required
                                   maxlength="255">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text text-end">
                                <span id="nameCounter">0</span>/255 characters
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="parent_id" class="form-label">
                                <i class="fas fa-sitemap text-primary me-1"></i>Parent Brand
                            </label>
                            <select class="form-select @error('parent_id') is-invalid @enderror" 
                                    id="parent_id" name="parent_id">
                                <option value="">-- No Parent (Main Brand) --</option>
                                @foreach($parent_brands as $parent)
                                    <option value="{{ $parent->id }}" {{ old('parent_id') == $parent->id ? 'selected' : '' }}>
                                        {{ $parent->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('parent_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                <i class="fas fa-info-circle text-info me-1"></i>
                                Leave empty to create main brand. Select parent to create sub-brand.
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="url" class="form-label">
                                <i class="fas fa-link text-primary me-1"></i>Brand URL
                            </label>
                            <input type="text" class="form-control @error('url') is-invalid @enderror" 
                                id="url" name="url" value="{{ old('url') }}" 
                                placeholder="e.g., apple or Ctrl+A  custom 'samsung'"
                                maxlength="255">
                            @error('url')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                <small>
                                    <div id="urlPreview" class="text-info fw-bold mb-1"></div>
                                    <span id="urlHelp" class="text-muted">
                                        <i class="fas fa-lightbulb text-warning me-1"></i>
                                        Leave empty to auto-generate from brand name
                                    </span>
                                </small>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="image" class="form-label">
                                <i class="fas fa-image text-primary me-1"></i>Brand Image
                            </label>
                            <input type="file" class="form-control @error('image') is-invalid @enderror" 
                                   id="image" name="image" accept="image/*">
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                <i class="fas fa-info-circle text-info me-1"></i>
                                Accepted formats: JPG, PNG, SVG, GIF, WEBP. Max size: 2MB
                            </div>
                            <div class="mt-2" id="imagePreview"></div>
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="description" class="form-label">
                        <i class="fas fa-align-left text-primary me-1"></i>Description
                    </label>
                    <textarea class="form-control @error('description') is-invalid @enderror" 
                              id="description" name="description" rows="3" 
                              placeholder="Enter brand description (optional)"
                              maxlength="500">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text text-end">
                        <span id="descriptionCounter">0</span>/500 characters
                    </div>
                </div>
                
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <button type="reset" class="btn btn-outline-secondary me-md-2" id="resetBtn">
                        <i class="fas fa-undo me-1"></i> Reset
                    </button>
                    <button type="submit" class="btn btn-primary" id="submitBtn">
                        <i class="fas fa-save me-1"></i> Create Brand
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const nameInput = document.getElementById('name');
    const urlInput = document.getElementById('url');
    const parentSelect = document.getElementById('parent_id');
    const descriptionInput = document.getElementById('description');
    const urlPreview = document.getElementById('urlPreview');
    const urlHelp = document.getElementById('urlHelp');
    const resetBtn = document.getElementById('resetBtn');
    const submitBtn = document.getElementById('submitBtn');
    const form = document.getElementById('brandForm');
    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('imagePreview');

    // Character counters
    const nameCounter = document.getElementById('nameCounter');
    const descriptionCounter = document.getElementById('descriptionCounter');

    let isUrlManuallyEdited = false;
    let isSubmitting = false;

    // Initialize character counters
    nameCounter.textContent = nameInput.value.length;
    descriptionCounter.textContent = descriptionInput.value.length;

    // Update character counters
    nameInput.addEventListener('input', function() {
        nameCounter.textContent = this.value.length;
        if (!isUrlManuallyEdited) {
            updateUrlPreview();
        }
    });

    descriptionInput.addEventListener('input', function() {
        descriptionCounter.textContent = this.value.length;
    });

    // Image preview
    imageInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            if (!file.type.startsWith('image/')) {
                alert('Please select an image file.');
                this.value = '';
                imagePreview.innerHTML = '';
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                alert('Image size must be less than 2MB.');
                this.value = '';
                imagePreview.innerHTML = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                imagePreview.innerHTML = `
                    <div class="border rounded p-2 mt-2">
                        <img src="${e.target.result}" class="img-fluid rounded" style="max-height: 150px;">
                        <p class="small text-muted mt-1 mb-0">Image Preview</p>
                    </div>
                `;
            };
            reader.readAsDataURL(file);
        } else {
            imagePreview.innerHTML = '';
        }
    });

    function updateUrlPreview() {
        const brandName = nameInput.value.trim();
        
        if (!brandName) {
            urlPreview.textContent = '';
            urlHelp.style.display = 'block';
            return;
        }

        const previewUrl = generateFullUrl(brandName);
        
        // Show preview
        urlPreview.innerHTML = `<i class="fas fa-link me-1"></i>Auto URL: <code>${previewUrl}</code>`;
        urlPreview.className = 'text-success fw-bold';
        urlHelp.style.display = 'block';
        
        // Only update URL input if it's not manually edited and empty
        if (!isUrlManuallyEdited && (!urlInput.value || urlInput.value === '')) {
            const slug = slugify(brandName);
            urlInput.value = slug;
            updateFullUrlPreview();
        }
    }

    function updateFullUrlPreview() {
        const urlValue = urlInput.value.trim();
        
        if (!urlValue) {
            urlPreview.textContent = '';
            urlHelp.style.display = 'block';
            return;
        }

        const fullUrl = generateFullUrl(urlValue);
        
        if (isUrlManuallyEdited) {
            urlPreview.innerHTML = `<i class="fas fa-edit me-1"></i>Custom URL: <code>${fullUrl}</code>`;
            urlPreview.className = 'text-primary fw-bold';
            urlHelp.style.display = 'none';
        } else {
            urlPreview.innerHTML = `<i class="fas fa-magic me-1"></i>Auto URL: <code>${fullUrl}</code>`;
            urlPreview.className = 'text-success fw-bold';
            urlHelp.style.display = 'block';
        }
    }

    function generateFullUrl(value) {
        let baseUrl = 'https://bshop.com/brand/';
        const parentId = parentSelect.value;
        
        if (parentId) {
            const parentOption = parentSelect.options[parentSelect.selectedIndex];
            const parentName = parentOption.text.replace('-- No Parent (Main Brand) --', '').trim();
            if (parentName && parentOption.value !== '') {
                baseUrl += slugify(parentName) + '/';
            }
        }
        
        return baseUrl + slugify(value);
    }

    function slugify(text) {
        return text.toString().toLowerCase()
            .replace(/\s+/g, '-')
            .replace(/[^\w\-]+/g, '')
            .replace(/\-\-+/g, '-')
            .replace(/^-+/, '')
            .replace(/-+$/, '');
    }

    function validateUrl(url) {
        // Allow empty, slug format, or full URLs
        if (!url) return true;
        
        // Check if it's a slug (alphanumeric, hyphens)
        const slugPattern = /^[a-z0-9\-]+$/;
        if (slugPattern.test(url)) return true;
        
        // Check if it's a full URL
        try {
            new URL(url);
            return true;
        } catch {
            return false;
        }
    }

    function validateForm() {
        const name = nameInput.value.trim();
        const url = urlInput.value.trim();
        
        // Validate name
        if (!name) {
            showAlert('Brand name is required.', 'danger');
            nameInput.focus();
            return false;
        }
        
        if (name.length > 255) {
            showAlert('Brand name must not exceed 255 characters.', 'danger');
            nameInput.focus();
            return false;
        }
        
        // Validate URL - removed strict URL validation to allow slugs
        if (url && url.length > 255) {
            showAlert('URL must not exceed 255 characters.', 'danger');
            urlInput.focus();
            return false;
        }
        
        return true;
    }

    function showAlert(message, type) {
        // Remove existing alerts
        const existingAlert = document.querySelector('.alert');
        if (existingAlert) {
            existingAlert.remove();
        }
        
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show mt-3`;
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        form.parentNode.insertBefore(alertDiv, form);
    }

    // Event listeners
    nameInput.addEventListener('blur', function() {
        if (!isUrlManuallyEdited && this.value.trim()) {
            updateUrlPreview();
        }
    });

    parentSelect.addEventListener('change', function() {
        if (!isUrlManuallyEdited && nameInput.value.trim()) {
            updateUrlPreview();
        } else if (urlInput.value.trim()) {
            updateFullUrlPreview();
        }
    });
    
    urlInput.addEventListener('input', function() {
        const currentValue = this.value.trim();
        
        if (currentValue && currentValue !== '') {
            isUrlManuallyEdited = true;
            updateFullUrlPreview();
        } else {
            isUrlManuallyEdited = false;
            if (nameInput.value.trim()) {
                updateUrlPreview();
            } else {
                urlPreview.textContent = '';
                urlHelp.style.display = 'block';
            }
        }
    });
    
    // Form submit handler - FIXED VERSION
    form.addEventListener('submit', function(e) {
        // Allow default form submission
        // Only prevent if validation fails
        if (isSubmitting) {
            e.preventDefault();
            return;
        }
        
        if (!validateForm()) {
            e.preventDefault();
            return;
        }
        
        isSubmitting = true;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Creating...';
        
        // Form will submit normally - no need for manual submission
    });
    
    // Reset form handler
    resetBtn.addEventListener('click', function() {
        isUrlManuallyEdited = false;
        setTimeout(function() {
            if (nameInput.value.trim()) {
                updateUrlPreview();
            } else {
                urlPreview.textContent = '';
                urlHelp.style.display = 'block';
            }
            imagePreview.innerHTML = '';
            nameCounter.textContent = nameInput.value.length;
            descriptionCounter.textContent = descriptionInput.value.length;
        }, 100);
    });
    
    // Initial setup
    if (urlInput.value) {
        isUrlManuallyEdited = true;
        updateFullUrlPreview();
    } else if (nameInput.value) {
        updateUrlPreview();
    }
});
</script>

<style>
#urlPreview {
    background-color: #f8f9fa;
    padding: 8px 12px;
    border-radius: 6px;
    border-left: 4px solid #0d6efd;
    font-size: 0.9em;
}

#urlPreview code {
    background: transparent;
    color: inherit;
}

.form-text small {
    font-size: 0.85em;
}

#url {
    background-color: #f8f9fa;
}

.character-counter {
    font-size: 0.8em;
}

/* Loading state */
.btn:disabled {
    cursor: not-allowed;
}

/* Image preview styles */
#imagePreview img {
    max-width: 100%;
    height: auto;
}
</style>
@endsection