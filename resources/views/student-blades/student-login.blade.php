@extends('layout')

@section('title', 'Student Login')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-5">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-4">
                    <h3 class="fw-bold text-primary mb-4">Student Login</h3>

                    <form action="{{ route('student.process-login') }}" method="POST">
                        @csrf

                        {{-- Preserve booking data in query --}}
                        <input type="hidden" name="hostel" value="{{ request('hostel') }}">
                        <input type="hidden" name="room" value="{{ request('room') }}">

                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" required autofocus>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2">
                            Login
                        </button>
                    </form>

                    <p class="text-muted mt-3 mb-0">
                        Don’t have an account?  
                        <a href="{{ route('student.show-signup', ['hostel' => request('hostel'), 'room' => request('room')]) }}">
                            Register Here
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
