@extends('layouts.app')

@section('content')

<div class=" breadcrumb-section breadcrumb-bg">
    <div class="row justify-content-center ">
        <div class="col-md-6">
            <div class="card bg-transparent border-light">
                <div class="card-header text-center bg-transparent border-light">
                    <h2 style="color: #F28123;">Login</h2>
                </div>
                <div class="card-body">
                    <form action="{{ route('login') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="email" class="form-label text-light">Email address</label>
                            <input type="email" name="email" class="form-control" id="email" placeholder="Email" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label text-light">Password</label>
                            <input type="password" name="password" class="form-control" id="password" placeholder="Password" required>
                        </div>
                        <div class="d-grid gap-2">
                            <button style="background-color:#F28123;" type="submit" class="btn text-light">Login</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection