@extends('vendor.main')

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
                        <h5 class="mb-0">URLs Management</h5>
                        <a href="{{ route('urls.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i> Add URL
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                        <table class="table table-hover table-bordered mb-0">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th scope="col" class="px-3 py-2">ID</th>
                                    <th scope="col" class="px-3 py-2">Name</th>
                                    <th scope="col" class="px-3 py-2">Link</th>
                                    <th scope="col" class="px-3 py-2">Category</th>
                                    <th scope="col" class="px-3 py-2">Brand</th>
                                    <th scope="col" class="px-3 py-2">Product</th>
                                    <th scope="col" class="px-3 py-2">Created At</th>
                                    <th scope="col" class="px-3 py-2 text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($urls as $url)
                                <tr>
                                    <td class="px-3 py-2">{{ $url->id }}</td>
                                    <td class="px-3 py-2 fw-bold">{{ $url->name }}</td>
                                    <td class="px-3 py-2">
                                        <a href="{{ $url->link }}" target="_blank" class="text-truncate d-inline-block" style="max-width: 200px;">
                                            {{ $url->link }}
                                        </a>
                                    </td>
                                    <td class="px-3 py-2">{{ $url->category->name ?? 'N/A' }}</td>
                                    <td class="px-3 py-2">{{ $url->brand->name ?? 'N/A' }}</td>
                                    <td class="px-3 py-2">{{ $url->product->name ?? 'N/A' }}</td>
                                    <td class="px-3 py-2">{{ $url->created_at->format('d M Y') }}</td>
                                    <td class="px-3 py-2">
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('urls.show', $url->id) }}" 
                                               class="btn btn-sm btn-outline-info rounded-circle p-0 d-flex align-items-center justify-content-center"
                                               style="width: 32px; height: 32px;"
                                               title="View">
                                                <i class="fas fa-eye fa-xs"></i>
                                            </a>
                                            <a href="{{ route('urls.edit', $url->id) }}" 
                                               class="btn btn-sm btn-outline-primary rounded-circle p-0 d-flex align-items-center justify-content-center"
                                               style="width: 32px; height: 32px;"
                                               title="Edit">
                                                <i class="fas fa-edit fa-xs"></i>
                                            </a>
                                            <form action="{{ route('urls.destroy', $url->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn btn-sm btn-outline-danger rounded-circle p-0 d-flex align-items-center justify-content-center"
                                                        style="width: 32px; height: 32px;"
                                                        title="Delete"
                                                        onclick="return confirm('Are you sure you want to delete this URL?')">
                                                    <i class="fas fa-trash fa-xs"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4">No URLs found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    @if($urls->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        <nav>
                            {{ $urls->links('pagination::bootstrap-5') }}
                        </nav>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection