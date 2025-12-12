@extends('vendor.main')

@section('content')
<div class="container mt-5">
    <div class="card">
        <div class="card-header">
            <h4>Shipping Methods
                <a href="{{ route('shippings.create') }}" class="btn btn-outline-primary float-end"><i class="fas fa-circle-plus"></i></a>
            </h4>
        </div>
        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif
            
            <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                <table class="table table-bordered table-striped mb-0">
                    <thead class="sticky-top">
                        <tr class="bg-light">
                            <th class="position-sticky top-0 bg-light">ID</th>
                            <th class="position-sticky top-0 bg-light">Class</th>
                            <th class="position-sticky top-0 bg-light">Name</th>
                            <th class="position-sticky top-0 bg-light">API Token</th>
                            <th class="position-sticky top-0 bg-light">API Link</th>
                            <th class="position-sticky top-0 bg-light">Created At</th>
                            <th class="position-sticky top-0 bg-light">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($shippings as $shipping)
                        <tr>
                            <td>{{ $shipping->id }}</td>
                            <td>{{ $shipping->class }}</td>
                            <td>{{ $shipping->name }}</td>
                            <td>{{ $shipping->api_token ? '****' . substr($shipping->api_token, -4) : 'N/A' }}</td>
                            <td>{{ $shipping->api_link ? Str::limit($shipping->api_link, 30) : 'N/A' }}</td>
                            <td>{{ $shipping->created_at->format('d M Y') }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('shippings.show', $shipping->id) }}" class="btn btn-outline-info btn-sm me-2"><i class="fas fa-eye"></i></a>
                                    <a href="{{ route('shippings.edit', $shipping->id) }}" class="btn btn-outline-success btn-sm me-2"><i class="fas fa-edit"></i></a>
                                    <form action="{{ route('shippings.destroy', $shipping->id) }}" method="POST" style="display:inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Are you sure?')"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="mt-3">
                {{ $shippings->links() }}
            </div>
        </div>
    </div>
</div>
@endsection