@extends('layout')

@section('title', 'SmartHostel | Choose Role')

@section('content')
<div class="text-center mb-5">
    <h1 class="fw-bold">Welcome to <span class="text-primary">Hostel Management System</span></h1>
    <p class="lead">Please select your user type to continue</p>
</div>

<div class="row justify-content-center g-4">
    <!-- Admin -->
    <div class="col-md-4">
        <div class="card text-center shadow h-100 border-0 role-card">
            <div class="card-body py-5">
                <i class="fa-solid fa-user-shield fa-3x mb-3 text-primary"></i>
                <h4 class="fw-semibold">Admin</h4>
                <p class="text-muted">Manage users, hostels and overall platform.</p>
                <a href="{{ route('admin-login') }}" class="btn btn-outline-primary w-100 mt-3">Login as Admin</a>
            </div>
        </div>
    </div>

    <!-- Hostel Owner -->
    <div class="col-md-4">
        <div class="card text-center shadow h-100 border-0 role-card">
            <div class="card-body py-5">
                <i class="fa-solid fa-building-user fa-3x mb-3 text-success"></i>
                <h4 class="fw-semibold">Hostel Owner</h4>
                <p class="text-muted">Register and manage your hostels and rooms.</p>
                <a href="{{ route('hostelowner-show-login') }}" class="btn btn-outline-success w-100 mt-3">Login as Hostel Owner</a>
            </div>
        </div>
    </div>

    <!-- Student -->
    <div class="col-md-4">
        <div class="card text-center shadow h-100 border-0 role-card">
            <div class="card-body py-5">
                <i class="fa-solid fa-user-graduate fa-3x mb-3 text-info"></i>
                <h4 class="fw-semibold">Student</h4>
                <p class="text-muted">Search and book rooms, view hostel details.</p>
                <a href="{{ route('student.show-login') }}" class="btn btn-outline-info w-100 mt-3">Login as Student</a>
            </div>
        </div>
    </div>
</div>

<!-- Browse Hostels Button -->
<div class="text-center mt-5">
    <a href="{{ route('student.show-dashboard') }}" class="btn btn-gradient px-5 py-3 rounded-pill shadow-lg">
        <i class="fa-solid fa-bed me-2"></i> Browse Hostels
    </a>
</div>

<style>
    .role-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .role-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.1);
    }
    .btn-gradient {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        color: white;
        font-weight: 600;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        border: none;
    }
    .btn-gradient:hover {
        background: linear-gradient(135deg, #00f2fe 0%, #4facfe 100%);
        transform: translateY(-2px);
        box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15);
        color: white;
    }
</style>
@endsection
