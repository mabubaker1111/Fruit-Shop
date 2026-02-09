@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="breadcrumb-section breadcrumb-bg">
    <div class="breadcrumb-text">
        <h2 class="text-center text-light">Welcome, Admin 👑</h2>
        <p class="text-center text-light">Manage your store from here.</p>
    </div>
</div>

<div class="container my-5">
    <div class="row g-4">

        <!-- Total Products -->
        <div class="col-lg-4 col-md-6">
            <div class="card text-center shadow-lg border-0">
                <div class="card-body">
                    <h5 class="card-title">Total Products</h5>
                    <h2 class="text-primary">{{ $totalProducts ?? 0 }}</h2>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-primary btn-sm mt-2">Manage Products</a>
                </div>
            </div>
        </div>

        <!-- Total Orders -->
        <div class="col-lg-4 col-md-6">
            <div class="card text-center shadow-lg border-0">
                <div class="card-body">
                    <h5 class="card-title">Total Orders</h5>
                    <h2 class="text-success">{{ $totalOrders ?? 0 }}</h2>
                    @if (Route::has('admin.orders.index'))
                        <a href="{{ route('admin.orders.index') }}" class="btn btn-success btn-sm mt-2">View Orders</a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Total Users -->
        <div class="col-lg-4 col-md-6">
            <div class="card text-center shadow-lg border-0">
                <div class="card-body">
                    <h5 class="card-title">Total Users</h5>
                    <h2 class="text-warning">{{ $totalUsers ?? 0 }}</h2>
                    @if (Route::has('admin.users.index'))
                        <a href="{{ route('admin.users.index') }}" class="btn btn-warning btn-sm mt-2">View Users</a>
                    @endif
                </div>
            </div>
        </div>

    </div>

    <div class="mt-5 text-center">
        <a href="{{ route('admin.products.create') }}" class="btn btn-lg btn-success me-2">➕ Add Product</a>
        @if (Route::has('admin.orders.index'))
            <a href="{{ route('admin.orders.index') }}" class="btn btn-lg btn-primary me-2">📦 View Orders</a>
        @endif
        @if (Route::has('admin.users.index'))
            <a href="{{ route('admin.users.index') }}" class="btn btn-lg btn-dark">👥 Manage Users</a>
        @endif
    </div>
</div>
@endsection
