@extends('merchant.template.main')
@section('content')
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-edit text-primary me-2"></i>Edit Category
                </h5>
                <a href="{{ route('categories.index') }}" class="btn btn-outline-danger">
                    <i class="fas fa-arrow-left me-1"></i> Back
                </a>
            </div>
        </div>
        <div class="card-body">
            <form action="{{ route('categories.update', $category->id) }}" method="POST" enctype="multipart/form-data" id="categoryForm">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="name" class="form-label">
                                <i class="fas fa-tag text-primary me-1"></i>Category Name *
                            </label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name', $category->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="parent_id" class="form-label">
                                <i class="fas fa-sitemap text-primary me-1"></i>Parent Category
                            </label>
                            <select class="form-select @error('parent_id') is-invalid @enderror" 
                                    id="parent_id" name="parent_id">
                                <option value="">-- No Parent (Main Category) --</option>
                                @foreach($parent_categories as $parent)
                                    <option value="{{ $parent->id }}" 
                                        {{ old('parent_id', $category->parent_id) == $parent->id ? 'selected' : '' }}
                                        {{ $parent->id == $category->id ? 'disabled' : '' }}>
                                        {{ $parent->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('parent_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="url" class="form-label">
                                <i class="fas fa-link text-primary me-1"></i>Category URL
                            </label>
                            <input type="url" class="form-control @error('url') is-invalid @enderror" 
                                   id="url" name="url" value="{{ old('url', $category->url) }}">
                            @error('url')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                <small>
                                    Leave empty to auto-generate URL. 
                                    <span id="urlPreview" class="text-info fw-bold"></span>
                                </small>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="image" class="form-label">
                                <i class="fas fa-image text-primary me-1"></i>Category Image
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
                            @if($category->image)
                                <div class="mt-2">
                                    <img src="{{ asset('storage/' . $category->image) }}" 
                                        alt="Category Image" class="img-fluid rounded shadow-sm" style="max-height:200px;">
                                    <p class="small text-muted mt-1">
                                        <i class="fas fa-info-circle me-1"></i> Current image
                                    </p>
                                </div>
                            @endif
                            <div class="mt-2" id="imagePreview"></div>
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="description" class="form-label">
                        <i class="fas fa-align-left text-primary me-1"></i>Description
                    </label>
                    <textarea class="form-control @error('description') is-invalid @enderror" 
                              id="description" name="description" rows="3">{{ old('description', $category->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <button type="reset" class="btn btn-outline-secondary me-md-2">
                        <i class="fas fa-undo me-1"></i> Reset
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Update Category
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
    const urlPreview = document.getElementById('urlPreview');
    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('imagePreview');

    function updateUrlPreview() {
        const categoryName = nameInput.value.trim();
        
        if (!categoryName) {
            urlPreview.textContent = '';
            return;
        }

        let baseUrl = 'https://bshop.com/category/';
        const parentId = parentSelect.value;
        
        // If parent is selected, get parent name for URL structure
        if (parentId) {
            const parentOption = parentSelect.options[parentSelect.selectedIndex];
            const parentName = parentOption.text.replace('-- No Parent (Main Category) --', '').trim();
            if (parentName && parentOption.value !== '') {
                baseUrl += parentName.toLowerCase().replace(/\s+/g, '-') + '/';
            }
        }
        
        const slug = categoryName.toLowerCase().replace(/\s+/g, '-');
        const previewUrl = baseUrl + slug;
        
        urlPreview.textContent = `Auto-generated: ${previewUrl}`;
        
        // Only update URL input if it's empty
        if (!urlInput.value) {
            urlInput.value = previewUrl;
        }
    }

    nameInput.addEventListener('input', updateUrlPreview);
    parentSelect.addEventListener('change', updateUrlPreview);
    
    // Manual URL input handling
    urlInput.addEventListener('input', function() {
        if (this.value === '') {
            updateUrlPreview();
        }
    });
    
    // Initial preview
    updateUrlPreview();

    // Image preview for new image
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
                        <p class="small text-muted mt-1 mb-0">New Image Preview</p>
                    </div>
                `;
            };
            reader.readAsDataURL(file);
        } else {
            imagePreview.innerHTML = '';
        }
    });
});
</script>

<style>
#urlPreview {
    background-color: #e7f3ff;
    padding: 2px 6px;
    border-radius: 3px;
    font-size: 0.9em;
}

/* Image preview styles */
#imagePreview img {
    max-width: 100%;
    height: auto;
}
</style>
@endsection