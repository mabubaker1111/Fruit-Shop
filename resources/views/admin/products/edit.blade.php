@extends('layouts.app')

@section('title', 'Edit Product')

@section('content')
<div class="breadcrumb-section breadcrumb-bg">
    <div class="breadcrumb-text">
        <h2 class="text-center text-light">✏️ Edit Product</h2>
        <p class="text-center text-light">Update the details of your product.</p>
    </div>
</div>

<div class="container my-5">
    <div class="card shadow-lg rounded">
        <div class="card-body">
            <form action="{{ route('products.update', $product->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Product Name</label>
                    <input type="text" name="name" class="form-control" value="{{ $product->name }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Price</label>
                    <input type="number" name="price" class="form-control" value="{{ $product->price }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Stock</label>
                    <input type="number" name="stock" class="form-control" value="{{ $product->stock }}" required>
                </div>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('products.index') }}" class="btn btn-secondary me-2">⬅️ Back</a>
                    <button type="submit" class="btn btn-primary">💾 Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
