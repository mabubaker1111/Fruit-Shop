@extends('layouts.app')

@section('title', 'Single Product')

@section('content')
    <!-- breadcrumb-section -->
    <div class="breadcrumb-section breadcrumb-bg">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="breadcrumb-text">
                        <p>See more Details</p>
                        <h1>Single Product</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end breadcrumb section -->

    <!-- single product -->
    <div class="single-product mt-150 mb-150">
        <div class="container">
            <div class="row">
                <!-- product image -->
                <div class="col-md-5">
                    <div class="single-product-img">
                        <img src="{{ asset('assets/img/products/product-img-1.jpg') }}" alt="">
                    </div>
                </div>
                <!-- product details -->
                <div class="col-md-7">
                    <div class="single-product-content">
                        <h3>Strawberry</h3>
                        <p class="single-product-pricing"><span>Per Kg</span> $85</p>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed vitae sapien ut libero venenatis faucibus.</p>
                        <div class="single-product-form">
                            <form action="javascript:void(0)">
                                <input type="number" placeholder="0">
                            </form>
                            <a href="{{ url('/cart') }}" class="cart-btn"><i class="fas fa-shopping-cart"></i> Add to Cart</a>
                            <p><strong>Categories: </strong>Fruits, Organic</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- more products -->
    <div class="more-products mb-150">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h3 class="section-title">Related Products</h3>
                </div>
            </div>
            <div class="row">
                <!-- product 1 -->
                <div class="col-lg-4 col-md-6 text-center mb-4">
                    <div class="single-product-item">
                        <div class="product-image">
                            <a href="#"><img src="{{ asset('assets/img/products/product-img-2.jpg') }}" alt=""></a>
                        </div>
                        <h3>Berry</h3>
                        <p class="product-price"><span>Per Kg</span> $70 </p>
                        <a href="{{ url('/cart') }}" class="cart-btn"><i class="fas fa-shopping-cart"></i> Add to Cart</a>
                    </div>
                </div>
                <!-- product 2 -->
                <div class="col-lg-4 col-md-6 text-center mb-4">
                    <div class="single-product-item">
                        <div class="product-image">
                            <a href="#"><img src="{{ asset('assets/img/products/product-img-3.jpg') }}" alt=""></a>
                        </div>
                        <h3>Lemon</h3>
                        <p class="product-price"><span>Per Kg</span> $35 </p>
                        <a href="{{ url('/cart') }}" class="cart-btn"><i class="fas fa-shopping-cart"></i> Add to Cart</a>
                    </div>
                </div>
                <!-- product 3 -->
                <div class="col-lg-4 col-md-6 text-center mb-4">
                    <div class="single-product-item">
                        <div class="product-image">
                            <a href="#"><img src="{{ asset('assets/img/products/product-img-4.jpg') }}" alt=""></a>
                        </div>
                        <h3>Avocado</h3>
                        <p class="product-price"><span>Per Kg</span> $50 </p>
                        <a href="{{ url('/cart') }}" class="cart-btn"><i class="fas fa-shopping-cart"></i> Add to Cart</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
