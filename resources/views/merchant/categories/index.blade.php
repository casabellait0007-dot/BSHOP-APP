@extends('merchant.template.main')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-list-alt text-primary me-2"></i>Categories Management
                        </h5>
                        <a href="{{ route('categories.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i> Add Category
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col" class="px-3 py-2 text-center">No</th>
                                    <th scope="col" class="px-3 py-2">ID</th>
                                    <th scope="col" class="px-3 py-2">Image</th>
                                    <th scope="col" class="px-3 py-2">Name</th>
                                    <th scope="col" class="px-3 py-2">Type</th>
                                    <th scope="col" class="px-3 py-2">Parent</th>
                                    <th scope="col" class="px-3 py-2">Products</th>
                                    <th scope="col" class="px-3 py-2">Subcategories</th>
                                    <th scope="col" class="px-3 py-2">Created At</th>
                                    <th scope="col" class="px-3 py-2 text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $counter = ($categories->currentPage() - 1) * $categories->perPage() + 1;
                                @endphp
                                @forelse ($categories as $category)
                                <tr>
                                    <td class="px-3 py-2 text-center fw-bold text-primary">
                                        {{ sprintf('%05d', $counter) }}
                                    </td>
                                    <td class="px-3 py-2">{{ $category->id }}</td>
                                    <td class="px-3 py-2">
                                        @if($category->image)
                                            <img src="{{ asset('storage/' . $category->image) }}" 
                                                 alt="{{ $category->name }}" 
                                                 class="rounded" 
                                                 width="50" 
                                                 height="50" 
                                                 style="object-fit: cover;">
                                        @else
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                                                 style="width: 50px; height: 50px;">
                                                <i class="fas fa-image text-secondary"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2 fw-bold">{{ $category->name }}</td>
                                    <td class="px-3 py-2">
                                        @if($category->parent_id)
                                            <span class="badge bg-info">Subcategory</span>
                                        @else
                                            <span class="badge bg-success">Main Category</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2">{{ $category->parent->name ?? 'N/A' }}</td>
                                    <td class="px-3 py-2">
                                        <span class="badge bg-primary">{{ $category->products->count() }}</span>
                                    </td>
                                    <td class="px-3 py-2">
                                        <span class="badge bg-secondary">{{ $category->children->count() }}</span>
                                    </td>
                                    {{-- <td class="px-3 py-2">{{ $category->created_at->format('d M Y') }}</td> --}}
                                    <td class="px-3 py-2">
                                        <span class="badge bg-light text-dark">
                                            <i class="fas fa-calendar me-1"></i>
                                            {{ $category->created_at->format('d M Y') }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-2">
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('categories.show', $category->id) }}" 
                                               class="btn btn-sm btn-outline-info rounded-circle p-0 d-flex align-items-center justify-content-center"
                                               style="width: 32px; height: 32px;"
                                               title="View">
                                                <i class="fas fa-eye fa-xs"></i>
                                            </a>
                                            <a href="{{ route('categories.edit', $category->id) }}" 
                                               class="btn btn-sm btn-outline-primary rounded-circle p-0 d-flex align-items-center justify-content-center"
                                               style="width: 32px; height: 32px;"
                                               title="Edit">
                                                <i class="fas fa-edit fa-xs"></i>
                                            </a>
                                            <form action="{{ route('categories.destroy', $category->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn btn-sm btn-outline-danger rounded-circle p-0 d-flex align-items-center justify-content-center"
                                                        style="width: 32px; height: 32px;"
                                                        title="Delete"
                                                        onclick="return confirm('Are you sure you want to delete this category?')">
                                                    <i class="fas fa-trash fa-xs"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @php $counter++ @endphp
                                @empty
                                <tr>
                                    <td colspan="10" class="text-center py-4">No categories found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    @if($categories->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        <nav>
                            {{ $categories->links('pagination::bootstrap-5') }}
                        </nav>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .table th {
        background-color: #f8f9fa;
        font-weight: 600;
    }
    
    .table td {
        vertical-align: middle;
    }
    
    .badge {
        font-size: 0.75em;
    }
</style>
@endsection