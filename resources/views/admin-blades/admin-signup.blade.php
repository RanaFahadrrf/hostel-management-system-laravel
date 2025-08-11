@extends('layout')

@section('title', 'Admin Signup')

@section('content')
<div class="container d-flex align-items-center justify-content-center min-vh-100 bg-light">
    <div class="card shadow-lg border-0 p-4 rounded-4" style="max-width: 420px; width: 100%;">
        <h3 class="text-center mb-4 fw-bold text-success">
            <i class="bi bi-person-plus"></i> Admin Signup
        </h3>

        @if($errors->any())
            <div class="alert alert-danger py-2">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li class="small">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin-process-signup') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Name</label>
                <input type="text" name="name" value="{{ old('name') }}"
                       class="form-control rounded-pill shadow-sm" required autofocus>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" value="{{ old('email') }}"
                       class="form-control rounded-pill shadow-sm" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Password</label>
                <input type="password" name="password"
                       class="form-control rounded-pill shadow-sm" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Confirm Password</label>
                <input type="password" name="password_confirmation"
                       class="form-control rounded-pill shadow-sm" required>
            </div>

            <button type="submit" class="btn btn-success w-100 rounded-pill shadow-sm fw-bold">
                Create Account
            </button>

            <div class="text-center mt-3 small">
                Already have an account? <a href="{{ route('admin-login') }}" class="fw-semibold">Login</a>
            </div>
        </form>
    </div>
</div>
@endsection
