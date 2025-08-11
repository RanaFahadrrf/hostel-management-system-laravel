@extends('layout')

@section('title', 'Hostel-Owner Login')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow-sm p-4">
            <h3 class="text-center mb-4">🔐 Login to HMS</h3>

            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <form method="POST" action="{{ route('hostelowner-process-login') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Email address</label>
                    <input type="email" name="email" class="form-control" required autofocus>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" name="remember" class="form-check-input" id="remember">
                    <label class="form-check-label" for="remember">Remember Me</label>
                </div>

                <button type="submit" class="btn btn-primary w-100">Login</button>
            </form>

            <div class="text-center mt-3">
                <small>Don't have an account? <a href="{{ route('hostelowner-show-signup') }}">Sign up here</a></small>
            </div>
        </div>

        <!-- Back to Landing Page Button -->
        <div class="text-center mt-3">
            <a href="{{ route('home') }}" class="btn btn-link text-decoration-none">
                <i class="fa-solid fa-arrow-left"></i> Back to Selection Page
            </a>
        </div>
    </div>
</div>
@endsection
