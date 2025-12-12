@extends('merchant.template.main')

@section('content')
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-edit text-primary me-2"></i>Edit Product
                </h5>
                <a href="{{ route('products.index') }}" class="btn btn-outline-danger">
                    <i class="fas fa-arrow-left me-1"></i> Back
                </a>
            </div>
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data" id="productForm">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="name" class="form-label required">
                                <i class="fas fa-tag text-primary me-1"></i>Product Name
                            </label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                id="name" name="name" value="{{ old('name', $product->name) }}" 
                                placeholder="e.g., iPhone 15 Pro" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="product_code" class="form-label required">
                                <i class="fas fa-barcode text-primary me-1"></i>Product Code
                            </label>
                            <input type="text" class="form-control @error('product_code') is-invalid @enderror" 
                                id="product_code" name="product_code" value="{{ old('product_code', $product->product_code) }}" 
                                placeholder="e.g., IP15P-256-BLK" required>
                            @error('product_code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <!-- Categories Multi-Select -->
                        <div class="mb-3">
                            <label class="form-label required">
                                <i class="fas fa-folder text-primary me-1"></i>Categories
                            </label>
                            <div class="border rounded p-3 bg-light">
                                <div class="category-selection-container">
                                    @php
                                        $selectedCategories = old('category_ids', $product->categories->pluck('id')->toArray());
                                    @endphp
                                    @foreach($categories as $category)
                                        <div class="form-check mb-2">
                                            <input class="form-check-input category-checkbox main-category" 
                                                type="checkbox" 
                                                name="category_ids[]" 
                                                value="{{ $category->id }}" 
                                                id="category_{{ $category->id }}"
                                                {{ in_array($category->id, $selectedCategories) ? 'checked' : '' }}
                                                data-level="main">
                                            <label class="form-check-label fw-bold" for="category_{{ $category->id }}">
                                                <i class="fas fa-folder me-1"></i> {{ $category->name }}
                                            </label>
                                        </div>
                                        @if($category->children->count() > 0)
                                            <div class="ms-4 subcategory-container" id="subcategories_{{ $category->id }}">
                                                @foreach($category->children as $subcategory)
                                                    <div class="form-check mb-1">
                                                        <input class="form-check-input category-checkbox sub-category" 
                                                            type="checkbox" 
                                                            name="category_ids[]" 
                                                            value="{{ $subcategory->id }}" 
                                                            id="category_{{ $subcategory->id }}"
                                                            {{ in_array($subcategory->id, $selectedCategories) ? 'checked' : '' }}
                                                            data-level="sub"
                                                            data-parent="{{ $category->id }}">
                                                        <label class="form-check-label" for="category_{{ $subcategory->id }}">
                                                            <i class="fas fa-folder-open me-1"></i> {{ $subcategory->name }}
                                                        </label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                            @error('category_ids')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <!-- Brands Multi-Select -->
                        <div class="mb-3">
                            <label class="form-label required">
                                <i class="fas fa-copyright text-primary me-1"></i>Brands
                            </label>
                            <div class="border rounded p-3 bg-light">
                                <div class="brand-selection-container">
                                    @php
                                        $selectedBrands = old('brand_ids', $product->brands->pluck('id')->toArray());
                                    @endphp
                                    @foreach($brands as $brand)
                                        <div class="form-check mb-2">
                                            <input class="form-check-input brand-checkbox main-brand" 
                                                type="checkbox" 
                                                name="brand_ids[]" 
                                                value="{{ $brand->id }}" 
                                                id="brand_{{ $brand->id }}"
                                                {{ in_array($brand->id, $selectedBrands) ? 'checked' : '' }}
                                                data-level="main">
                                            <label class="form-check-label fw-bold" for="brand_{{ $brand->id }}">
                                                <i class="fas fa-building me-1"></i> {{ $brand->name }}
                                            </label>
                                        </div>
                                        @if($brand->children->count() > 0)
                                            <div class="ms-4 subbrand-container" id="subbrands_{{ $brand->id }}">
                                                @foreach($brand->children as $subbrand)
                                                    <div class="form-check mb-1">
                                                        <input class="form-check-input brand-checkbox sub-brand" 
                                                            type="checkbox" 
                                                            name="brand_ids[]" 
                                                            value="{{ $subbrand->id }}" 
                                                            id="brand_{{ $subbrand->id }}"
                                                            {{ in_array($subbrand->id, $selectedBrands) ? 'checked' : '' }}
                                                            data-level="sub"
                                                            data-parent="{{ $brand->id }}">
                                                        <label class="form-check-label" for="brand_{{ $subbrand->id }}">
                                                            <i class="fas fa-industry me-1"></i> {{ $subbrand->name }}
                                                        </label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                            @error('brand_ids')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="regular_price" class="form-label required">
                                        <i class="fas fa-dollar-sign text-primary me-1"></i>Regular Price
                                    </label>
                                    <input type="number" step="0.01" class="form-control @error('regular_price') is-invalid @enderror" 
                                        id="regular_price" name="regular_price" value="{{ old('regular_price', $product->regular_price) }}" 
                                        placeholder="0.00" required>
                                    @error('regular_price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="sale_price" class="form-label">
                                        <i class="fas fa-tags text-primary me-1"></i>Sale Price
                                    </label>
                                    <input type="number" step="0.01" class="form-control @error('sale_price') is-invalid @enderror" 
                                        id="sale_price" name="sale_price" value="{{ old('sale_price', $product->sale_price) }}"
                                        placeholder="0.00">
                                    @error('sale_price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="stock" class="form-label required">
                                <i class="fas fa-cubes text-primary me-1"></i>Stock
                            </label>
                            <input type="number" class="form-control @error('stock') is-invalid @enderror" 
                                id="stock" name="stock" value="{{ old('stock', $product->stock) }}" 
                                placeholder="0" required>
                            @error('stock')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="weight" class="form-label">
                                        <i class="fas fa-weight text-primary me-1"></i>Weight
                                    </label>
                                    <input type="number" step="0.001" class="form-control @error('weight') is-invalid @enderror" 
                                        id="weight" name="weight" value="{{ old('weight', $product->weight) }}"
                                        placeholder="0.000">
                                    @error('weight')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="weight_unit" class="form-label">
                                        <i class="fas fa-balance-scale text-primary me-1"></i>Unit
                                    </label>
                                    <select class="form-select @error('weight_unit') is-invalid @enderror" 
                                            id="weight_unit" name="weight_unit">
                                        <option value="">Select Unit</option>
                                        <option value="kg" {{ old('weight_unit', $product->weight_unit) == 'kg' ? 'selected' : '' }}>kg</option>
                                        <option value="g" {{ old('weight_unit', $product->weight_unit) == 'g' ? 'selected' : '' }}>g</option>
                                        <option value="lb" {{ old('weight_unit', $product->weight_unit) == 'lb' ? 'selected' : '' }}>lb</option>
                                        <option value="oz" {{ old('weight_unit', $product->weight_unit) == 'oz' ? 'selected' : '' }}>oz</option>
                                    </select>
                                    @error('weight_unit')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Dimensions -->
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="width" class="form-label">
                                        <i class="fas fa-arrows-alt-h text-primary me-1"></i>Width (cm)
                                    </label>
                                    <input type="number" step="0.1" class="form-control @error('width') is-invalid @enderror" 
                                        id="width" name="width" value="{{ old('width', $product->width) }}"
                                        placeholder="0.0">
                                    @error('width')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="height" class="form-label">
                                        <i class="fas fa-arrows-alt-v text-primary me-1"></i>Height (cm)
                                    </label>
                                    <input type="number" step="0.1" class="form-control @error('height') is-invalid @enderror" 
                                        id="height" name="height" value="{{ old('height', $product->height) }}"
                                        placeholder="0.0">
                                    @error('height')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="length" class="form-label">
                                        <i class="fas fa-arrows-alt text-primary me-1"></i>Length (cm)
                                    </label>
                                    <input type="number" step="0.1" class="form-control @error('length') is-invalid @enderror" 
                                        id="length" name="length" value="{{ old('length', $product->length) }}"
                                        placeholder="0.0">
                                    @error('length')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Multi-Image Upload Section -->
                <div class="mb-3">
                    <label for="images" class="form-label">
                        <i class="fas fa-images text-primary me-1"></i>Product Images
                    </label>
                    <div class="border rounded p-3 bg-light">
                        <div class="d-flex align-items-center justify-content-center border-dashed p-4 rounded bg-white" 
                            id="drop-zone" 
                            style="border: 2px dashed #ccc; cursor: pointer; min-height: 150px;">
                            <div class="text-center">
                                <i class="fas fa-cloud-upload-alt fa-2x text-muted mb-2"></i>
                                <p class="mb-1">Click to upload or drag and drop</p>
                                <p class="small text-muted mb-0">Multiple images allowed (JPG, PNG, GIF, WEBP)</p>
                            </div>
                        </div>
                        <input type="file" class="form-control d-none" 
                            id="images" name="images[]" multiple accept="image/*">
                        @error('images')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        
                        <div id="image-preview" class="mt-3 d-flex flex-wrap gap-2"></div>
                        
                        <div class="mt-2">
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                Selected files: <span id="file-count">0</span>
                            </small>
                        </div>
                        
                        @if($product->images->count() > 0)
                            <div class="mt-4">
                                <h6>
                                    <i class="fas fa-images me-1"></i>Current Images:
                                </h6>
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach($product->images as $image)
                                        <div class="position-relative d-inline-block">
                                            <img src="{{ asset('storage/' . $image->image_url) }}" 
                                                alt="Product Image" class="img-thumbnail" width="100" height="100" style="object-fit: cover;">
                                            <div class="form-check position-absolute top-0 end-0 m-1">
                                                <input class="form-check-input" type="checkbox" 
                                                    name="delete_images[]" value="{{ $image->id }}" 
                                                    id="delete_image_{{ $image->id }}">
                                                <label class="form-check-label text-danger" for="delete_image_{{ $image->id }}">
                                                    <i class="fas fa-trash me-1"></i>Delete
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="description" class="form-label">
                        <i class="fas fa-align-left text-primary me-1"></i>Description
                    </label>
                    <textarea class="form-control @error('description') is-invalid @enderror" 
                            id="description" name="description" rows="3" 
                            placeholder="Enter detailed product description here...">{{ old('description', $product->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <!-- Product Attributes Section -->
                <div class="mb-3">
                    <label class="form-label">
                        <i class="fas fa-list-ul text-primary me-1"></i>Product Attributes
                        <small class="text-muted">(Add specifications like Color, Size, Storage, etc.)</small>
                    </label>
                    <div id="attributes-container" class="border rounded p-3 bg-light">
                        @php
                            $oldAttributes = old('product_attributes', $product->attributes->map(function($attr) {
                                return ['name' => $attr->name, 'value' => $attr->value];
                            })->toArray());
                            
                            if (empty($oldAttributes)) {
                                $oldAttributes = [['name' => '', 'value' => '']];
                            }
                        @endphp
                        
                        @foreach($oldAttributes as $index => $oldAttribute)
                            <div class="attribute-row mb-3 p-3 border rounded bg-white">
                                <div class="row align-items-center">
                                    <div class="col-md-5">
                                        <label class="form-label small">
                                            <i class="fas fa-tag text-muted me-1"></i>Attribute Name
                                        </label>
                                        <input type="text" class="form-control attribute-name" 
                                            name="product_attributes[{{ $index }}][name]" 
                                            value="{{ $oldAttribute['name'] ?? '' }}"
                                            placeholder="e.g., Color, Size, Storage, RAM">
                                    </div>
                                    <div class="col-md-5">
                                        <label class="form-label small">
                                            <i class="fas fa-pen text-muted me-1"></i>Attribute Value
                                        </label>
                                        <input type="text" class="form-control attribute-value" 
                                            name="product_attributes[{{ $index }}][value]" 
                                            value="{{ $oldAttribute['value'] ?? '' }}"
                                            placeholder="e.g., Black, Large, 256GB, 8GB">
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-outline-danger remove-attribute w-100 mt-4" 
                                            {{ $loop->first && count($oldAttributes) === 1 ? 'disabled' : '' }}>
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <button type="button" class="btn btn-outline-primary mt-2" id="add-attribute">
                        <i class="fas fa-plus me-1"></i> Add Another Attribute
                    </button>
                    
                    @error('product_attributes')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                    @error('product_attributes.*.name')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                    @error('product_attributes.*.value')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        <i class="fas fa-link text-primary me-1"></i>Related Products
                    </label>
                    <div class="border rounded p-3 bg-light" style="max-height: 200px; overflow-y: auto;">
                        @php
                            $selectedRelatedProducts = old('related_products', $product->relatedProducts->pluck('related_product_id')->toArray());
                        @endphp
                        @foreach($allProducts as $relatedProduct)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="related_products[]" 
                                    value="{{ $relatedProduct->id }}" 
                                    id="related_product_{{ $relatedProduct->id }}"
                                    {{ in_array($relatedProduct->id, $selectedRelatedProducts) ? 'checked' : '' }}>
                                <label class="form-check-label" for="related_product_{{ $relatedProduct->id }}">
                                    <i class="fas fa-cube me-1 text-muted"></i> 
                                    {{ $relatedProduct->name }} ({{ $relatedProduct->product_code }}) - ${{ number_format($relatedProduct->regular_price, 2) }}
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>
                
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <button type="reset" class="btn btn-outline-secondary me-md-2">
                        <i class="fas fa-undo me-1"></i> Reset
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Update Product
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let attributeCount = {{ count($oldAttributes) }};
    const attributesContainer = document.getElementById('attributes-container');
    const addAttributeBtn = document.getElementById('add-attribute');

    // Add new attribute field
    addAttributeBtn.addEventListener('click', function() {
        const newRow = document.createElement('div');
        newRow.className = 'attribute-row mb-3 p-3 border rounded bg-white';
        newRow.innerHTML = `
            <div class="row align-items-center">
                <div class="col-md-5">
                    <label class="form-label small">
                        <i class="fas fa-tag text-muted me-1"></i>Attribute Name
                    </label>
                    <input type="text" class="form-control attribute-name" 
                        name="product_attributes[${attributeCount}][name]" 
                        placeholder="e.g., Color, Size, Storage, RAM">
                </div>
                <div class="col-md-5">
                    <label class="form-label small">
                        <i class="fas fa-pen text-muted me-1"></i>Attribute Value
                    </label>
                    <input type="text" class="form-control attribute-value" 
                        name="product_attributes[${attributeCount}][value]" 
                        placeholder="e.g., Black, Large, 256GB, 8GB">
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-outline-danger remove-attribute w-100 mt-4">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        `;

        attributesContainer.appendChild(newRow);
        attributeCount++;
        
        updateRemoveButtons();
    });

    // Remove attribute field
    attributesContainer.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-attribute') || 
            e.target.closest('.remove-attribute')) {
            const removeBtn = e.target.classList.contains('remove-attribute') ? 
                e.target : e.target.closest('.remove-attribute');
            const attributeRow = removeBtn.closest('.attribute-row');
            
            if (document.querySelectorAll('.attribute-row').length > 1) {
                attributeRow.remove();
                updateRemoveButtons();
                reindexAttributes();
            }
        }
    });

    function updateRemoveButtons() {
        const attributeRows = document.querySelectorAll('.attribute-row');
        const removeButtons = document.querySelectorAll('.remove-attribute');
        
        if (attributeRows.length === 1) {
            removeButtons.forEach(btn => btn.disabled = true);
        } else {
            removeButtons.forEach(btn => btn.disabled = false);
        }
    }

    function reindexAttributes() {
        const attributeRows = document.querySelectorAll('.attribute-row');
        attributeRows.forEach((row, index) => {
            const nameInput = row.querySelector('.attribute-name');
            const valueInput = row.querySelector('.attribute-value');
            
            nameInput.name = `product_attributes[${index}][name]`;
            valueInput.name = `product_attributes[${index}][value]`;
        });
        attributeCount = attributeRows.length;
    }

    // Initial setup
    updateRemoveButtons();

    // Checkbox selection management
    function setupCheckboxSelection(checkboxClass, containerClass) {
        const checkboxes = document.querySelectorAll(checkboxClass);
        
        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const level = this.getAttribute('data-level');
                const parentId = this.getAttribute('data-parent');
                
                // If a main item is checked, check all its sub-items
                if (level === 'main' && this.checked) {
                    const subCheckboxes = document.querySelectorAll(`${checkboxClass}[data-parent="${this.value}"]`);
                    subCheckboxes.forEach(subCheckbox => {
                        subCheckbox.checked = true;
                    });
                }
                
                // If a main item is unchecked, uncheck all its sub-items
                if (level === 'main' && !this.checked) {
                    const subCheckboxes = document.querySelectorAll(`${checkboxClass}[data-parent="${this.value}"]`);
                    subCheckboxes.forEach(subCheckbox => {
                        subCheckbox.checked = false;
                    });
                }
                
                // If a sub-item is checked, check its parent
                if (level === 'sub' && this.checked && parentId) {
                    const parentCheckbox = document.querySelector(`${checkboxClass}[value="${parentId}"]`);
                    if (parentCheckbox) {
                        parentCheckbox.checked = true;
                    }
                }
                
                // If a sub-item is unchecked, uncheck parent if no sub-items are checked
                if (level === 'sub' && !this.checked && parentId) {
                    const parentCheckbox = document.querySelector(`${checkboxClass}[value="${parentId}"]`);
                    const siblingCheckboxes = document.querySelectorAll(`${checkboxClass}[data-parent="${parentId}"]`);
                    const anySiblingChecked = Array.from(siblingCheckboxes).some(cb => cb.checked);
                    
                    if (!anySiblingChecked && parentCheckbox) {
                        parentCheckbox.checked = false;
                    }
                }
            });
        });
    }

    // Initialize checkbox selections
    setupCheckboxSelection('.category-checkbox', '.category-selection-container');
    setupCheckboxSelection('.brand-checkbox', '.brand-selection-container');

    // Multi-Image Upload functionality
    const dropZone = document.getElementById('drop-zone');
    const fileInput = document.getElementById('images');
    const imagePreview = document.getElementById('image-preview');
    const fileCount = document.getElementById('file-count');

    // Click functionality
    dropZone.addEventListener('click', function() {
        fileInput.click();
    });

    fileInput.addEventListener('change', function(e) {
        handleFiles(e.target.files);
    });

    // Drag and drop functionality
    dropZone.addEventListener('dragover', function(e) {
        e.preventDefault();
        dropZone.style.borderColor = '#007bff';
        dropZone.style.backgroundColor = '#f8f9fa';
    });

    dropZone.addEventListener('dragleave', function(e) {
        e.preventDefault();
        dropZone.style.borderColor = '#ccc';
        dropZone.style.backgroundColor = '#fff';
    });

    dropZone.addEventListener('drop', function(e) {
        e.preventDefault();
        dropZone.style.borderColor = '#ccc';
        dropZone.style.backgroundColor = '#fff';
        
        if (e.dataTransfer.files.length) {
            handleFiles(e.dataTransfer.files);
            fileInput.files = e.dataTransfer.files;
        }
    });

    function handleFiles(files) {
        fileCount.textContent = files.length;
        imagePreview.innerHTML = '';
        
        if (files.length > 0) {
            Array.from(files).forEach((file, index) => {
                if (file.type.match('image.*')) {
                    const reader = new FileReader();
                    
                    reader.onload = function(e) {
                        const previewDiv = document.createElement('div');
                        previewDiv.className = 'position-relative';
                        previewDiv.style.width = '100px';
                        previewDiv.style.height = '100px';
                        
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.className = 'img-thumbnail h-100 w-100 object-fit-cover';
                        img.style.objectFit = 'cover';
                        
                        const removeBtn = document.createElement('button');
                        removeBtn.type = 'button';
                        removeBtn.className = 'btn btn-danger btn-sm position-absolute top-0 end-0';
                        removeBtn.innerHTML = '<i class="fas fa-times"></i>';
                        removeBtn.style.width = '24px';
                        removeBtn.style.height = '24px';
                        removeBtn.style.fontSize = '12px';
                        removeBtn.style.padding = '0';
                        removeBtn.onclick = function() {
                            previewDiv.remove();
                            updateFileInput();
                            updateFileCount();
                        };
                        
                        previewDiv.appendChild(img);
                        previewDiv.appendChild(removeBtn);
                        imagePreview.appendChild(previewDiv);
                    };
                    
                    reader.readAsDataURL(file);
                }
            });
        }
    }

    function updateFileInput() {
        // For now, we'll just update the count
        updateFileCount();
    }

    function updateFileCount() {
        const previews = imagePreview.querySelectorAll('.position-relative');
        fileCount.textContent = previews.length;
    }

    // Form validation
    document.getElementById('productForm').addEventListener('submit', function(e) {
        let valid = true;
        
        const categorySelected = document.querySelectorAll('.category-checkbox:checked').length > 0;
        if (!categorySelected) {
            alert('Please select at least one category.');
            valid = false;
        }
        
        const brandSelected = document.querySelectorAll('.brand-checkbox:checked').length > 0;
        if (!brandSelected) {
            alert('Please select at least one brand.');
            valid = false;
        }
        
        if (!valid) {
            e.preventDefault();
        }
    });
});
</script>

<style>
.required:after {
    content: " *";
    color: #dc3545;
}
.border-dashed {
    border-style: dashed !important;
}
.object-fit-cover {
    object-fit: cover;
}
#drop-zone:hover {
    border-color: #007bff !important;
    background-color: #f8f9fa !important;
}
.attribute-row {
    padding: 10px;
    border: 1px solid #e9ecef;
    border-radius: 5px;
    background-color: #f8f9fa;
    border-left: 4px solid #007bff !important;
    transition: all 0.3s ease;
}
.attribute-row:hover {
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
.remove-attribute:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}
.attribute-name:focus, .attribute-value:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25);
}
.category-selection-container,
.brand-selection-container {
    max-height: 300px;
    overflow-y: auto;
}
.main-category + label,
.main-brand + label {
    font-weight: 700 !important;
    color: #2c5aa0;
}
.sub-category + label,
.sub-brand + label {
    font-weight: 500;
    color: #666;
}
.subcategory-container,
.subbrand-container {
    border-left: 2px solid #e9ecef;
    padding-left: 15px;
    margin-left: 10px;
}
.form-check-input[type="checkbox"]:checked + label {
    color: #198754;
    font-weight: 600;
}
.form-check-input[type="checkbox"] {
    width: 18px;
    height: 18px;
    margin-top: 0.2rem;
}
.form-check-input[type="checkbox"]:checked {
    background-color: #198754;
    border-color: #198754;
}
</style>
@endsection