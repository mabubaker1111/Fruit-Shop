@extends('layouts.app')

@section('title', 'Cart')

@section('content')
<!-- breadcrumb-section -->
<div class="breadcrumb-section breadcrumb-bg">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2 text-center">
                <div class="breadcrumb-text">
                    <p>Fresh and Organic</p>
                    <h1>Cart</h1>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- end breadcrumb section -->

<!-- cart section -->
<div class="cart-section mt-150 mb-150">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="cart-table-wrap">
                    <table class="cart-table">
                        <thead class="cart-table-head">
                            <tr class="table-head-row">
                                <th class="product-remove"></th>
                                <th class="product-image">Product Image</th>
                                <th class="product-name">Name</th>
                                <th class="product-price">Price</th>
                                <th class="product-quantity">Quantity</th>
                                <th class="product-total">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(session('cart') && count(session('cart')) > 0)
                                @foreach(session('cart') as $id => $details)
                                    <tr class="table-body-row">
                                        <td class="product-remove">
                                            <form action="{{ route('remove.from.cart') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="id" value="{{ $id }}">
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="far fa-window-close"></i>
                                                </button>
                                            </form>
                                        </td>
                                        <td class="product-image">
                                            <img src="{{ asset($details['image']) }}" alt="{{ $details['name'] }}" style="width: 80px;">
                                        </td>
                                        <td class="product-name">{{ $details['name'] }}</td>
                                        <td class="product-price">${{ $details['price'] }}</td>
                                        <td class="product-quantity">
                                            <form action="{{ route('update.cart') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="id" value="{{ $id }}">
                                                <input type="number" name="quantity" value="{{ $details['quantity'] }}" min="1" style="width:60px;">
                                                <button type="submit" class="btn btn-sm btn-success mt-2">Update</button>
                                            </form>
                                        </td>
                                        <td class="product-total">
                                            ${{ $details['price'] * $details['quantity'] }}
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="6" class="text-center">Your cart is empty.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        @if(session('cart') && count(session('cart')) > 0)
            <div class="row mt-5">
                <div class="col-lg-4 offset-lg-8">
                    <div class="total-section">
                        <table class="total-table">
                            <thead class="total-table-head">
                                <tr class="table-total-row">
                                    <th>Total</th>
                                    <th>Price</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $total = 0; @endphp
                                @foreach(session('cart') as $details)
                                    @php $total += $details['price'] * $details['quantity']; @endphp
                                @endforeach
                                <tr class="total-data">
                                    <td><strong>Subtotal: </strong></td>
                                    <td>${{ $total }}</td>
                                </tr>
                                <tr class="total-data">
                                    <td><strong>Shipping: </strong></td>
                                    <td>$45</td>
                                </tr>
                                <tr class="total-data">
                                    <td><strong>Total: </strong></td>
                                    <td>${{ $total + 45 }}</td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="cart-buttons">
                            <a href="{{ url('/checkout') }}" class="boxed-btn black">Check Out</a>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
<!-- end cart section -->
@endsection
