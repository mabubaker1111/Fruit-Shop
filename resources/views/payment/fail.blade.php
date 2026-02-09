@extends('layouts.app')
@section('content') <br>
<div class="container text-center py-5 mt-5">
    <h2>❌ Payment Failed!</h2>
    <p>{{ session('error') }}</p>
    <a href="{{ route('checkout') }}" class="boxed-btn">Try Again</a>
</div>
@endsection
