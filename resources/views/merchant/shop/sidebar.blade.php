<div class="filter-sidebar">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Filters</h5>
        <button class="btn btn-outline-secondary btn-sm" id="reset-filters-btn">
            <i class="fas fa-refresh me-1"></i>Reset
        </button>
    </div>
    
    <!-- Categories Filter -->
    <div class="filter-section">
        <div class="filter-title d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#categoriesCollapse" role="button">
            <span>Categories</span>
            <i class="fas fa-chevron-down"></i>
        </div>
        <div class="collapse show" id="categoriesCollapse">
            <div class="filter-options mt-2">
                <div class="form-check">
                    <input class="form-check-input category-filter" type="radio" name="category" id="category-all" value="" checked>
                    <label class="form-check-label" for="category-all">
                        All Categories
                    </label>
                </div>
                @foreach($categories as $category)
                <div class="form-check">
                    <input class="form-check-input category-filter" type="radio" name="category" id="category-{{ $category->id }}" value="{{ $category->id }}">
                    <label class="form-check-label" for="category-{{ $category->id }}">
                        {{ $category->name }}
                    </label>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    
    <!-- Brands Filter -->
    <div class="filter-section">
        <div class="filter-title d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#brandsCollapse" role="button">
            <span>Brands</span>
            <i class="fas fa-chevron-down"></i>
        </div>
        <div class="collapse show" id="brandsCollapse">
            <div class="filter-options mt-2">
                <div class="form-check">
                    <input class="form-check-input brand-filter" type="radio" name="brand" id="brand-all" value="" checked>
                    <label class="form-check-label" for="brand-all">
                        All Brands
                    </label>
                </div>
                @foreach($brands as $brand)
                <div class="form-check">
                    <input class="form-check-input brand-filter" type="radio" name="brand" id="brand-{{ $brand->id }}" value="{{ $brand->id }}">
                    <label class="form-check-label" for="brand-{{ $brand->id }}">
                        {{ $brand->name }}
                    </label>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    
    <!-- Attributes Filter -->
    <div class="filter-section">
        <div class="filter-title d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#attributesCollapse" role="button">
            <span>Attributes</span>
            <i class="fas fa-chevron-down"></i>
        </div>
        <div class="collapse" id="attributesCollapse">
            <div class="filter-options mt-2">
                @foreach($attributes as $attributeName => $attributeValues)
                <div class="mb-3">
                    <div class="filter-subtitle">{{ $attributeName }}</div>
                    @foreach($attributeValues as $attribute)
                    <div class="form-check">
                        <input class="form-check-input attribute-filter" type="radio" name="attribute" 
                               id="attribute-{{ Str::slug($attributeName) }}-{{ Str::slug($attribute->value) }}"
                               data-attribute-name="{{ $attributeName }}" 
                               data-attribute-value="{{ $attribute->value }}">
                        <label class="form-check-label" for="attribute-{{ Str::slug($attributeName) }}-{{ Str::slug($attribute->value) }}">
                            {{ $attribute->value }}
                        </label>
                    </div>
                    @endforeach
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>