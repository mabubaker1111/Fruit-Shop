@extends('layouts.app')

@section('title', 'Manage Products')

@section('content')
<div class="breadcrumb-section breadcrumb-bg">
    <div class="breadcrumb-text">
        <h2 class="text-center text-light">📦 Manage Products</h2>
        <p class="text-center text-light">Add, edit or delete your products here.</p>
    </div>
</div>

<div class="container my-5">
    <div class="d-flex justify-content-between mb-3">
        <h4>Product List</h4>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">➕ Add Product</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="table-responsive shadow rounded">
        <table class="table table-hover table-striped mb-0">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Name</th>
                    <th>Sale Price</th>
                    <th>Stock</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $product->title }}</td>
                    <td>{{ $product->name }}</td>
                    <td>Rs. {{ $product->sale_price }}</td>
                    <td>{{ $product->stock }}</td>
                    <td>
                        <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-warning">✏️ Edit</a>

                        <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">🗑️ Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach

                @if($products->isEmpty())
                <tr>
                    <td colspan="6" class="text-center text-muted">No products found.</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection
