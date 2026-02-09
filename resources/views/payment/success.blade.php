@extends('layouts.app')
@section('content')
<div class="container text-center py-5">
    <h2>✅ Payment Successful!</h2>
    <p>Your order has been placed successfully.</p>
    <a href="{{ route('shop') }}" class="boxed-btn">Continue Shopping</a>
</div>
@endsection
