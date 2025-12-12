{{-- resources/views/home/shop/filter-tabs.blade.php --}}
<div class="shop-filter-tabs mb-4">
    <ul class="nav nav-tabs" id="shopFilterTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="all-tab" data-bs-toggle="tab" 
                    data-bs-target="#all-products" type="button" role="tab" 
                    aria-controls="all-products" aria-selected="true">
                All Products
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="categories-tab" data-bs-toggle="tab" 
                    data-bs-target="#categories-filter" type="button" role="tab" 
                    aria-controls="categories-filter" aria-selected="false">
                Categories
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="brands-tab" data-bs-toggle="tab" 
                    data-bs-target="#brands-filter" type="button" role="tab" 
                    aria-controls="brands-filter" aria-selected="false">
                Brands
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="attributes-tab" data-bs-toggle="tab" 
                    data-bs-target="#attributes-filter" type="button" role="tab" 
                    aria-controls="attributes-filter" aria-selected="false">
                Attributes
            </button>
        </li>
    </ul>
    
    <div class="tab-content p-3 border border-top-0 rounded-bottom">
        <!-- All Products Tab -->
        <div class="tab-pane fade show active" id="all-products" role="tabpanel" 
             aria-labelledby="all-tab">
            <p class="mb-0">Showing all products</p>
        </div>
        
        <!-- Categories Filter Tab -->
        <div class="tab-pane fade" id="categories-filter" role="tabpanel" 
             aria-labelledby="categories-tab">
            <div class="category-filters">
                @foreach($categories as $category)
                <button class="btn btn-outline-primary btn-sm m-1 category-filter" 
                        data-category-id="{{ $category->id }}">
                    {{ $category->name }}
                </button>
                @endforeach
            </div>
        </div>
        
        <!-- Brands Filter Tab -->
        <div class="tab-pane fade" id="brands-filter" role="tabpanel" 
             aria-labelledby="brands-tab">
            <div class="brand-filters">
                @foreach($brands as $brand)
                <button class="btn btn-outline-success btn-sm m-1 brand-filter" 
                        data-brand-id="{{ $brand->id }}">
                    {{ $brand->name }}
                </button>
                @endforeach
            </div>
        </div>
        
        <!-- Attributes Filter Tab -->
        <div class="tab-pane fade" id="attributes-filter" role="tabpanel" 
             aria-labelledby="attributes-tab">
            <div class="attribute-filters">
                {{-- Fix: Properly handle grouped attributes --}}
                @foreach($attributes as $attributeName => $attributeValues)
                <div class="attribute-group mb-3">
                    <h6>{{ $attributeName }}</h6>
                    @foreach($attributeValues as $attribute)
                    <button class="btn btn-outline-info btn-sm m-1 attribute-filter" 
                            data-attribute-name="{{ $attributeName }}" 
                            data-attribute-value="{{ $attribute->value }}">
                        {{ $attribute->value }}
                    </button>
                    @endforeach
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>