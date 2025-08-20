<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | SmartHostel</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
            color: #212529;
        }

        .navbar {
            background-color: #0d1117;
        }

        .navbar-brand,
        .nav-link,
        .navbar-toggler-icon {
            color: #ffffff !important;
        }

        .nav-link:hover {
            color: #0dcaf0 !important;
        }

        .btn-primary {
            background-color: #0d6efd;
            border-color: #0d6efd;
        }

        .btn-primary:hover {
            background-color: #0b5ed7;
        }

        .modal-content {
            border-radius: 0.75rem;
        }

        footer {
            background-color: #0d1117;
            color: #999;
            padding: 1rem 0;
            text-align: center;
        }

        @media (max-width: 768px) {
            .navbar-brand {
                font-size: 1.25rem;
            }
        }
    </style>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ url('/') }}">
                <i class="fas fa-robot me-1"></i> HMS
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="navMenu">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="">
                            <i class="fa-solid fa-plus"></i> Register Hostel
                        </a>
                    </li>
                    <li class="nav-item">
                        <!-- About Button triggers modal -->
                        <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#aboutModal">
                            <i class="fa-solid fa-circle-info"></i> About
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main content -->
    <main class="container my-5">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer>
        <div class="container">
            <small>© {{ now()->year }} Hostel Management System. All rights reserved.</small>
        </div>
    </footer>

    <!-- About Modal -->
    <div class="modal fade" id="aboutModal" tabindex="-1" aria-labelledby="aboutModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content shadow-lg border-0">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title fw-bold" id="aboutModalLabel">
                        <i class="fa-solid fa-circle-info me-2"></i> About SmartHostel
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <h4 class="fw-bold mb-3 text-primary">Your Hostel Management Made Simple</h4>
                    <p class="text-muted">
                        SmartHostel is a modern web-based <strong>Hostel Management System (HMS)</strong> designed to simplify hostel operations. 
                        From <strong>registering hostels</strong> and <strong>managing owners</strong> to handling <strong>room availability</strong> and <strong>student bookings</strong>, everything is in one place.
                    </p>

                    <div class="row mt-4">
                        <div class="col-md-6 mb-3">
                            <div class="card h-100 shadow-sm border-0">
                                <div class="card-body">
                                    <i class="fa-solid fa-user-tie text-primary fs-3 mb-2"></i>
                                    <h6 class="fw-bold">For Hostel Owners</h6>
                                    <p class="text-muted small">
                                        Easily register hostels, manage rooms, track bookings, and keep everything organized from your dashboard.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="card h-100 shadow-sm border-0">
                                <div class="card-body">
                                    <i class="fa-solid fa-users text-success fs-3 mb-2"></i>
                                    <h6 class="fw-bold">For Students</h6>
                                    <p class="text-muted small">
                                        Find hostels, check availability, and book your room instantly with a user-friendly experience.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-info mt-4">
                        <i class="fa-solid fa-lightbulb me-2"></i>
                        Our goal is to make hostel management <strong>efficient, transparent, and stress-free</strong> for both owners and students.
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fa-solid fa-xmark me-1"></i> Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts') <!-- For custom scripts -->
</body>
</html>
