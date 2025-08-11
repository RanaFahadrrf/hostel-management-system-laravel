@extends('layout')

@section('title', 'Admin Login')

@section('content')
<div class="container d-flex align-items-center justify-content-center min-vh-100 bg-light">
    <div class="card shadow-lg border-0 p-4 rounded-4" style="max-width: 420px; width: 100%;">
        <h3 class="text-center mb-4 fw-bold text-primary">
            <i class="bi bi-shield-lock"></i> Admin Login
        </h3>

        @if(session('error'))
            <div class="alert alert-danger py-2">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{route('admin-process-login')}}">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" value="{{ old('email') }}"
                       class="form-control rounded-pill shadow-sm" required autofocus>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Password</label>
                <input type="password" name="password"
                       class="form-control rounded-pill shadow-sm" required>
            </div>

            <div class="mb-3 d-flex justify-content-between align-items-center">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember">
                    <label class="form-check-label">Remember Me</label>
                </div>
                <a href="#" class="small text-decoration-none">Forgot Password?</a>
            </div>

            <button type="submit" class="btn btn-primary w-100 rounded-pill shadow-sm fw-bold">
                Login
            </button>

            <div class="text-center mt-3 small">
                Don’t have an account? <a href="{{ route('admin-signup') }}" class="fw-semibold">Sign up</a>
            </div>
        </form>

        
    <!-- Back to Landing Page Button -->
        <div class="text-center mt-3">
            <a href="{{ route('home') }}" class="btn btn-link text-decoration-none">
                <i class="fa-solid fa-arrow-left"></i> Back to Selection Page
            </a>
        </div>
      
    </div>
</div>

@endsection
