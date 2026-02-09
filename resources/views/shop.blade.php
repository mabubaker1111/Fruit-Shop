@extends('layouts.app')

@section('title', 'Shop')

@section('content')
    <!-- breadcrumb-section -->
    <div class="breadcrumb-section breadcrumb-bg">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="breadcrumb-text">
                        <p>Fresh and Organic</p>
                        <h1>Shop</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end breadcrumb section -->

    <!-- products section -->
    <div class="product-section mt-150 mb-150">
        <div class="container">
            <div class="row">
                @if(isset($products) && $products->count() > 0)
                    @foreach ($products as $product)
                        <div class="col-lg-4 col-md-6 text-center mb-4">
                            <div class="single-product-item">
                                <div class="product-image">
                                    <a href="#">
                                        <img src="{{ $product->image ? asset('storage/'.$product->image) : asset('assets/img/no-image.png') }}"
                                             alt="{{ $product->name }}" style="max-height:200px; object-fit:cover;">
                                    </a>
                                </div>
                                <h3>{{ $product->name }}</h3>
                                <p class="product-price">
                                    <span>Per Item</span> ${{ number_format($product->sale_price, 2) }}
                                </p>

                                <!-- Add to Cart -->
                                <form action="{{ route('add.to.cart') }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $product->id }}">
                                    <input type="hidden" name="name" value="{{ $product->name }}">
                                    <input type="hidden" name="price" value="{{ $product->sale_price }}">
                                    <input type="hidden" name="image" value="{{ asset('storage/'.$product->image) }}">
                                    <button type="submit" class="cart-btn">
                                        <i class="fas fa-shopping-cart"></i> Add to Cart
                                    </button>
                                </form>

                                <!-- Buy Now -->
                                <form action="{{ route('buy.now') }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $product->id }}">
                                    <input type="hidden" name="name" value="{{ $product->name }}">
                                    <input type="hidden" name="price" value="{{ $product->sale_price }}">
                                    <button type="submit" class="cart-btn" style="background:#28a745;">
                                        <i class="fas fa-bolt"></i> Buy Now
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="col-12 text-center">
                        <h4>No products found.</h4>
                        <p><a href="{{ route('admin.products.create') }}">Admin: add a product</a> or check your DB.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
    <!-- end products section -->
@endsection
