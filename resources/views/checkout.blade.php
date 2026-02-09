@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<!-- breadcrumb-section -->
<div class="breadcrumb-section breadcrumb-bg">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2 text-center">
                <div class="breadcrumb-text">
                    <p>Fresh and Organic</p>
                    <h1>Checkout</h1>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- end breadcrumb section -->

<!-- checkout section -->
<div class="checkout-section mt-150 mb-150">
    <div class="container">
        <form id="payment-form" action="{{ route('place.order') }}" method="POST">
            @csrf
            <div class="row">
                <!-- Left: Billing Form -->
                <div class="col-lg-8">
                    <div class="checkout-accordion-wrap">
                        <div class="accordion" id="accordionExample">
                            <!-- Billing Address -->
                            <div class="card single-accordion">
                                <div class="card-header" id="headingOne">
                                    <h5 class="mb-0">
                                        <button class="btn btn-link" type="button" data-toggle="collapse"
                                            data-target="#collapseOne" aria-expanded="true"
                                            aria-controls="collapseOne">
                                            Billing Address
                                        </button>
                                    </h5>
                                </div>

                                <div id="collapseOne" class="collapse show" aria-labelledby="headingOne"
                                    data-parent="#accordionExample">
                                    <div class="card-body">
                                        <div class="billing-address-form">
                                            <p><input type="text" name="name" placeholder="Name" required></p>
                                            <p><input type="email" name="email" placeholder="Email" required></p>
                                            <p><input type="text" name="address" placeholder="Address" required></p>
                                            <p><input type="tel" name="phone" placeholder="Phone" required></p>
                                            <p><textarea name="note" cols="30" rows="5"
                                                    placeholder="Say Something (optional)"></textarea></p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Payment Info -->
                            <div class="card single-accordion mt-3">
                                <div class="card-header" id="headingThree">
                                    <h5 class="mb-0">
                                        <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                            data-target="#collapseThree" aria-expanded="false"
                                            aria-controls="collapseThree">
                                            Payment Details
                                        </button>
                                    </h5>
                                </div>
                                <div id="collapseThree" class="collapse show" aria-labelledby="headingThree"
                                    data-parent="#accordionExample">
                                    <div class="card-body">
                                        <div class="form-group">
                                            <div id="card-element" class="form-control p-3"></div>
                                            <div id="card-errors" class="text-danger mt-2" role="alert"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- Right: Order Details -->
                <div class="col-lg-4">
                    <div class="order-details-wrap">
                        <table class="order-details">
                            <thead>
                                <tr>
                                    <th>Your order Details</th>
                                    <th>Price</th>
                                </tr>
                            </thead>
                            <tbody class="order-details-body">
                                @php
                                    $subtotal = 0;
                                @endphp

                                @if (session('cart') && count(session('cart')) > 0)
                                    @foreach (session('cart') as $item)
                                        <tr>
                                            <td>{{ $item['name'] }} (x{{ $item['quantity'] }})</td>
                                            <td>${{ $item['price'] * $item['quantity'] }}</td>
                                        </tr>
                                        @php
                                            $subtotal += $item['price'] * $item['quantity'];
                                        @endphp
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="2">Your cart is empty.</td>
                                    </tr>
                                @endif
                            </tbody>
                            <tbody class="checkout-details">
                                <tr>
                                    <td>Subtotal</td>
                                    <td>${{ $subtotal }}</td>
                                </tr>
                                <tr>
                                    <td>Shipping</td>
                                    <td>$10</td>
                                </tr>
                                <tr>
                                    <td><strong>Total</strong></td>
                                    <td><strong>${{ $subtotal + 10 }}</strong></td>
                                </tr>
                            </tbody>
                        </table>

                        @if (session('cart') && count(session('cart')) > 0)
                            <button id="submit-button" type="submit" class="boxed-btn w-100 mt-3">Place Order</button>
                        @endif
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
<!-- end checkout section -->

<script src="https://js.stripe.com/v3/"></script>
<script>
    const stripe = Stripe("{{ env('STRIPE_KEY') }}");
    const elements = stripe.elements();
    const card = elements.create('card');
    card.mount('#card-element');

    card.on('change', (event) => {
        const displayError = document.getElementById('card-errors');
        displayError.textContent = event.error ? event.error.message : '';
    });

    const form = document.getElementById('payment-form');
    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const {token, error} = await stripe.createToken(card);

        if (error) {
            document.getElementById('card-errors').textContent = error.message;
        } else {
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'stripeToken';
            hiddenInput.value = token.id;
            form.appendChild(hiddenInput);
            form.submit();
        }
    });
</script>
@endsection
