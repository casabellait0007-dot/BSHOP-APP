@extends('merchant.template.main')

@section('content')
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-eye text-primary me-2"></i>Category Details
                </h5>
                <a href="{{ route('categories.index') }}" class="btn btn-outline-danger">
                    <i class="fas fa-arrow-left me-1"></i> Back
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="border-bottom pb-2">
                        <i class="fas fa-info-circle text-primary me-2"></i>Category Information
                    </h5>
                    <div class="mb-3">
                        <p><strong><i class="fas fa-id-card text-secondary me-1"></i> ID:</strong> {{ $category->id }}</p>
                        <p><strong><i class="fas fa-tag text-secondary me-1"></i> Name:</strong> {{ $category->name }}</p>
                        <p><strong><i class="fas fa-sitemap text-secondary me-1"></i> Type:</strong> 
                            @if($category->parent_id)
                                <span class="badge bg-info">Subcategory</span>
                            @else
                                <span class="badge bg-success">Main Category</span>
                            @endif
                        </p>
                        <p><strong><i class="fas fa-level-up-alt text-secondary me-1"></i> Parent Category:</strong> {{ $category->parent->name ?? 'N/A' }}</p>
                        <p><strong><i class="fas fa-link text-secondary me-1"></i> URL:</strong> 
                            @if($category->url)
                                <a href="{{ $category->url }}" target="_blank">{{ $category->url }}</a>
                            @else
                                N/A
                            @endif
                        </p>
                        <p><strong><i class="fas fa-calendar-plus text-secondary me-1"></i> Created At:</strong> {{ $category->created_at->format('d M Y, H:i') }}</p>
                        <p><strong><i class="fas fa-calendar-check text-secondary me-1"></i> Updated At:</strong> {{ $category->updated_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>
                <div class="col-md-6">
                    @if($category->image)
                        <div class="text-center mb-3">
                            <img src="{{ asset('storage/' . $category->image) }}" 
                                alt="Category Image" class="img-fluid rounded shadow" style="max-height:200px;">
                            <p class="small text-muted mt-1">
                                <i class="fas fa-image me-1"></i> Category Image
                            </p>
                        </div>
                    @endif        
                    
                    <h5 class="border-bottom pb-2">
                        <i class="fas fa-align-left text-primary me-2"></i>Description
                    </h5>
                    <p>{{ $category->description ?? 'No description available.' }}</p>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-md-6">
                    <h5 class="border-bottom pb-2">
                        <i class="fas fa-code-branch text-primary me-2"></i>Subcategories ({{ $category->children->count() }})
                    </h5>
                    @if($category->children->count() > 0)
                        <div class="list-group">
                            @foreach($category->children as $child)
                                <div class="list-group-item">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong><i class="fas fa-tag me-1"></i> {{ $child->name }}</strong>
                                            @if($child->description)
                                                <br><small class="text-muted">{{ Str::limit($child->description, 50) }}</small>
                                            @endif
                                        </div>
                                        <a href="{{ route('categories.show', $child->id) }}" class="btn btn-sm btn-outline-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-1"></i> No subcategories found.
                        </div>
                    @endif
                </div>
                
                <div class="col-md-6">
                    <h5 class="border-bottom pb-2">
                        <i class="fas fa-box text-primary me-2"></i>Products ({{ $category->products->count() }})
                    </h5>
                    @if($category->products->count() > 0)
                        <div class="list-group">
                            @foreach($category->products as $product)
                                <div class="list-group-item">
                                    <strong><i class="fas fa-cube me-1"></i> {{ $product->name }}</strong>
                                    <br>
                                    <small class="text-muted">
                                        <i class="fas fa-barcode me-1"></i> Code: {{ $product->product_code }}
                                    </small>
                                    <br>
                                    <small class="text-muted">
                                        <i class="fas fa-dollar-sign me-1"></i> Price: ${{ number_format($product->regular_price, 2) }}
                                    </small>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-1"></i> No products found for this category.
                        </div>
                    @endif
                </div>
            </div>
            
            <div class="mt-4 border-top pt-3">
                <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-primary me-2">
                    <i class="fas fa-edit me-1"></i> Edit
                </a>
                <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" 
                            onclick="return confirm('Are you sure you want to delete this category?')">
                        <i class="fas fa-trash me-1"></i> Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection