@extends('layouts.app')

@section('title', 'Page Not Found')

@section('content')
    <!-- error section -->
    <div class="full-height-section error-section d-flex align-items-center justify-content-center">
        <div class="container text-center">
            <h1 class="display-1">404</h1>
            <h2>Oops! Page Not Found</h2>
            <p>The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.</p>
            <a href="{{ url('/') }}" class="boxed-btn">Go Home</a>
        </div>
    </div>
@endsection
