@extends('layouts.app')

@section('content')
<div class="  breadcrumb-section breadcrumb-bg">
    <div class="row justify-content-center ">
        
        <div class="card col-md-6  border bg-transparent">
            <div class="card-header text-center bg-transparent border-light">
                <h2 class="text-center" style="color: #F28123;">Register</h2>
            </div>
            <form action="{{ route('register') }}" method="POST">
                @csrf
                <label for="name" class="form-label text-light mt-2">Name</label>
                <input id="name" type="text" class="form-control" name="name" placeholder="Name" required>
                <label for="email" class="form-label text-light mt-2">Email</label>
                <input id="email" type="email" class="form-control" name="email" placeholder="Email" required>
                <label for="password" class="form-label text-light mt-2">Password</label>
                <input id="password" type="password" class="form-control" name="password" placeholder="Password"
                    required>
                <label for="confirm" for="name" class="form-label text-light mt-2">Confirm Password</label>
                <input id="confirm" type="password" class="form-control" name="password_confirmation"
                    placeholder="Confirm Password" required>
                <button style="background-color:#F28123;" type="submit" class="btn text-light my-3">Register</button>
            </form>
        </div>
    </div>
</div>
@endsection