@extends('layouts.app')

@section('title', 'Home')

@section('content')

    <!-- hero area -->
  <!-- hero area -->
<!-- hero area -->
<div class="hero-area hero-bg p-5" style="background-image: url('{{ asset('assets/img/hero-bg.jpg') }}'); height:500px">
    <div class="container">
        <div class="row">
            <div class="col-lg-9 offset-lg-2 text-center">
                <div class="hero-text">
                    <div class="hero-text-tablecell">
                        <p class="subtitle">Fresh & Organic</p>
                        <h1>Delicious Seasonal Fruits</h1>
                        <div class="hero-btns">
                            <a href="{{ route('shop') }}" class="boxed-btn">Fruit Collection</a>
                            <a href="{{ route('contact') }}" class="bordered-btn">Contact Us</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


    <!-- features list section -->
    <div class="list-section pt-80 pb-80">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="list-box d-flex">
                        <div class="list-icon">
                            <i class="fas fa-shipping-fast"></i>
                        </div>
                        <div class="content">
                            <h3>Free Shipping</h3>
                            <p>When order over $75</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="list-box d-flex">
                        <div class="list-icon">
                            <i class="fas fa-phone-volume"></i>
                        </div>
                        <div class="content">
                            <h3>24/7 Support</h3>
                            <p>Get support all day</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="list-box d-flex">
                        <div class="list-icon">
                            <i class="fas fa-sync"></i>
                        </div>
                        <div class="content">
                            <h3>Refund</h3>
                            <p>Get refund within 3 days!</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- product section -->
    <div class="product-section mt-150 mb-150">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="section-title">
                        <h3><span class="orange-text">Our</span> Products</h3>
                        <p>Fresh organic fruits available now!</p>
                    </div>
                </div>
            </div>
            <div class="row">

                <!-- Product 1 -->
                <div class="col-lg-4 col-md-6 text-center strawberry">
                    <div class="single-product-item">
                        <div class="product-image">
                            <a href="{{ route('single-product') }}"><img src="{{ asset('assets/img/products/product-img-1.jpg') }}" alt=""></a>
                        </div>
                        <h3>Strawberry</h3>
                        <p class="product-price"><span>Per Kg</span> $85 </p>
                        <a href="{{ route('cart') }}" class="cart-btn"><i class="fas fa-shopping-cart"></i> Add to Cart</a>
                    </div>
                </div>

                <!-- Product 2 -->
                <div class="col-lg-4 col-md-6 text-center berry">
                    <div class="single-product-item">
                        <div class="product-image">
                            <a href="{{ route('single-product') }}"><img src="{{ asset('assets/img/products/product-img-2.jpg') }}" alt=""></a>
                        </div>
                        <h3>Berry</h3>
                        <p class="product-price"><span>Per Kg</span> $70 </p>
                        <a href="{{ route('cart') }}" class="cart-btn"><i class="fas fa-shopping-cart"></i> Add to Cart</a>
                    </div>
                </div>

                <!-- Product 3 -->
                <div class="col-lg-4 col-md-6 text-center lemon">
                    <div class="single-product-item">
                        <div class="product-image">
                            <a href="{{ route('single-product') }}"><img src="{{ asset('assets/img/products/product-img-3.jpg') }}" alt=""></a>
                        </div>
                        <h3>Lemon</h3>
                        <p class="product-price"><span>Per Kg</span> $35 </p>
                        <a href="{{ route('cart') }}" class="cart-btn"><i class="fas fa-shopping-cart"></i> Add to Cart</a>
                    </div>
                </div>

                <!-- Product 4 -->
                <div class="col-lg-4 col-md-6 text-center mango">
                    <div class="single-product-item">
                        <div class="product-image">
                            <a href="{{ route('single-product') }}"><img src="{{ asset('assets/img/products/product-img-4.jpg') }}" alt=""></a>
                        </div>
                        <h3>Mango</h3>
                        <p class="product-price"><span>Per Kg</span> $50 </p>
                        <a href="{{ route('cart') }}" class="cart-btn"><i class="fas fa-shopping-cart"></i> Add to Cart</a>
                    </div>
                </div>

                <!-- Product 5 -->
                <div class="col-lg-4 col-md-6 text-center grapes">
                    <div class="single-product-item">
                        <div class="product-image">
                            <a href="{{ route('single-product') }}"><img src="{{ asset('assets/img/products/product-img-5.jpg') }}" alt=""></a>
                        </div>
                        <h3>Grapes</h3>
                        <p class="product-price"><span>Per Kg</span> $60 </p>
                        <a href="{{ route('cart') }}" class="cart-btn"><i class="fas fa-shopping-cart"></i> Add to Cart</a>
                    </div>
                </div>

                <!-- Product 6 -->
                <div class="col-lg-4 col-md-6 text-center apple">
                    <div class="single-product-item">
                        <div class="product-image">
                            <a href="{{ route('single-product') }}"><img src="{{ asset('assets/img/products/product-img-6.jpg') }}" alt=""></a>
                        </div>
                        <h3>Apple</h3>
                        <p class="product-price"><span>Per Kg</span> $40 </p>
                        <a href="{{ route('cart') }}" class="cart-btn"><i class="fas fa-shopping-cart"></i> Add to Cart</a>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- end product section -->

@endsection
