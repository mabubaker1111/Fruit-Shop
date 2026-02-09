@extends('layouts.app')

@section('title', 'Add Product')

@section('content')
<div class="breadcrumb-section breadcrumb-bg">
    <div class="breadcrumb-text">
        <h2 class="text-center text-light">➕ Add New Product</h2>
        <p class="text-center text-light">Create a new product below.</p>
    </div>
</div>

<div class="container my-5">
    <div class="card shadow p-4">
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control" placeholder="Enter product title" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="name" class="form-control" placeholder="Enter product name" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3" placeholder="Enter product description"></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Sale Price</label>
                <input type="number" name="sale_price" class="form-control" placeholder="Enter sale price" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Buy Price</label>
                <input type="number" name="buy_price" class="form-control" placeholder="Enter buy price" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Stock</label>
                <input type="number" name="stock" class="form-control" placeholder="Enter stock quantity" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Product Image</label>
                <input type="file" name="image" class="form-control" required>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">⬅️ Back</a>
                <button type="submit" class="btn btn-success">💾 Save Product</button>
            </div>
        </form>
    </div>
</div>
@endsection
