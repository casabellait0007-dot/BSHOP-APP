@extends('admin.main')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            @if (session('status'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('status') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-store text-primary me-2"></i>Merchants Management
                        </h5>
                        <a href="{{ route('main.merchants.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i> Add Merchant
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col" class="px-3 py-2">ID</th>
                                    <th scope="col" class="px-3 py-2">Shop Name</th>
                                    <th scope="col" class="px-3 py-2">Email</th>
                                    <th scope="col" class="px-3 py-2">Phone</th>
                                    <th scope="col" class="px-3 py-2">Status</th>
                                    <th scope="col" class="px-3 py-2">Products</th>
                                    <th scope="col" class="px-3 py-2 text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($vendors as $vendor)
                                <tr>
                                    <td class="px-3 py-2">
                                        <span class="badge bg-dark">#{{ $vendor->id }}</span>
                                    </td>
                                    <td class="px-3 py-2 fw-bold">
                                        <i class="fas fa-store text-primary me-1"></i>{{ $vendor->shop_name }}
                                    </td>
                                    <td class="px-3 py-2">{{ $vendor->email }}</td>
                                    <td class="px-3 py-2">{{ $vendor->phone }}</td>
                                    <td class="px-3 py-2">
                                        @if($vendor->status == 'approved')
                                            <span class="badge bg-success">Approved</span>
                                        @elseif($vendor->status == 'pending')
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @elseif($vendor->status == 'rejected')
                                            <span class="badge bg-danger">Rejected</span>
                                        @elseif($vendor->status == 'suspended')
                                            <span class="badge bg-secondary">Suspended</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2">
                                        <span class="badge bg-info">
                                            {{ $vendor->approved_products_count }}/{{ $vendor->products_count }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-2">
                                        <div class="d-flex justify-content-center gap-2">
                                            @if($vendor->status == 'pending')
                                                <form action="{{ route('main.merchants.status', $vendor->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="status" value="approved">
                                                    <button type="submit" class="btn btn-sm btn-success" title="Approve">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                </form>
                                                <form action="{{ route('main.merchants.status', $vendor->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="status" value="rejected">
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Reject">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </form>
                                            @endif
                                            <a href="{{ route('main.merchants.show', $vendor->id) }}" class="btn btn-sm btn-info" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('main.merchants.edit', $vendor->id) }}" class="btn btn-sm btn-primary" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('main.merchants.destroy', $vendor->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Are you sure?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if($vendors->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        <nav>
                            {{ $vendors->links('pagination::bootstrap-5') }}
                        </nav>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection