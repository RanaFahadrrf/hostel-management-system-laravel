@extends('layout')

@section('title', 'Hostel Owner Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h2 class="fw-bold mb-1">👋 Welcome, {{ Auth::guard('hostelowner')->user()->name ?? 'Hostel Owner' }}</h2>
        <p class="text-muted mb-0">Here’s an overview of your hostels & activity.</p>
    </div>

    <div class="d-flex align-items-center gap-3">
        
        {{-- Notifications --}}
        <div class="dropdown">
            <button class="btn btn-outline-primary position-relative" type="button" id="notificationDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fa-solid fa-bell"></i>
                <span id="unreadCount" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                    0
                </span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-lg p-2" aria-labelledby="notificationDropdown" id="notificationList" style="width: 350px; max-height: 400px; overflow-y: auto;">
                <li class="dropdown-item text-center text-muted">Loading...</li>
            </ul>
        </div>

        <button id="markReadBtn" class="btn btn-sm btn-outline-success">Mark all as read</button>

        {{-- Hostel Selector --}}
        <form action="{{ route('hostelowner-selected-hostel-details') }}" method="GET" class="d-flex">
            <select name="hostel_id" id="hostel_id" class="form-select" onchange="this.form.submit()">
                @foreach($hostels as $hostel)
                    <option value="{{ $hostel->id }}" {{ ($selectedHostel && $hostel->id == $selectedHostel->id) ? 'selected' : '' }}>
                        {{ $hostel->name }}
                    </option>
                @endforeach
            </select>
        </form>

        {{-- Logout --}}
        <form action="{{ route('hostelowner-logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-danger">
                <i class="fa-solid fa-sign-out-alt"></i>
            </button>
        </form>
    </div>
</div>

{{-- Hostel Banner --}}
@if($selectedHostel && $selectedHostel->image)
<div class="card border-0 shadow-sm overflow-hidden mb-5">
    <div class="row g-0">
        <div class="col-md-4">
            <img src="{{ asset('uploads/' . $selectedHostel->image) }}" class="img-fluid h-100" style="object-fit: cover;">
        </div>
        <div class="col-md-8 d-flex align-items-center p-4">
            <div>
                <h4 class="fw-bold">{{ $selectedHostel->name }}</h4>
                <p class="text-muted mb-1">{{ $selectedHostel->location ?? 'No location specified' }}</p>
                <p class="mb-0">{{ Str::limit($selectedHostel->description ?? 'No description available', 150) }}</p>
            </div>
        </div>
    </div>
</div>
@endif

{{-- Stats --}}
<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="card shadow-sm h-100 border-0">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-primary text-white rounded-circle p-3">
                    <i class="fa-solid fa-building fa-lg"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-0">Total Hostels</h6>
                    <h3 class="mb-0 fw-bold">{{ $hostels->count() }}</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm h-100 border-0">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-success text-white rounded-circle p-3">
                    <i class="fa-solid fa-bed fa-lg"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-0">Total Rooms</h6>
                    <h3 class="mb-0 fw-bold">{{ $stats['total_rooms'] ?? 0 }}</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm h-100 border-0">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-info text-white rounded-circle p-3">
                    <i class="fa-solid fa-calendar-check fa-lg"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-0">Bookings</h6>
                    <h3 class="mb-0 fw-bold">{{ $stats['total_bookings'] ?? 0 }}</h3>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Quick Actions --}}
<h4 class="fw-semibold mb-3">Quick Actions</h4>
<div class="d-flex flex-wrap gap-2 mb-5">
    <a href="{{ route('hostelowner-register-hostel') }}" class="btn btn-outline-primary">
        <i class="fa-solid fa-plus"></i> Register Hostel
    </a>
    @if($selectedHostel && $selectedHostel->status === 'pending')
        <button class="btn btn-outline-success" disabled>
            <i class="fa-solid fa-bed"></i> Add Room
        </button>
        <button class="btn btn-warning text-dark fw-semibold" data-bs-toggle="modal" data-bs-target="#pendingApprovalModal">
            <i class="fa-solid fa-hourglass-half"></i> Pending Approval
        </button>
    @else
        <a href="{{ route('show-register-room', ['hostel_id' => $selectedHostel->id ?? null]) }}" class="btn btn-outline-success">
            <i class="fa-solid fa-bed"></i> Add Room
        </a>
        <a href="#" class="btn btn-outline-info">
            <i class="fa-solid fa-calendar-check"></i> View Bookings
        </a>
    @endif
</div>

{{-- Recent Bookings --}}
<div class="card shadow-sm border-0">
    <div class="card-header bg-white fw-bold">🧾 Recent Bookings</div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Student Name</th>
                    <th>Room</th>
                    <th>Hostel</th>
                    <th>Status</th>
                    <th>Booked On</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td colspan="6" class="text-center text-muted py-3">No recent bookings.</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

{{-- Pending Approval Modal --}}
<div class="modal fade" id="pendingApprovalModal" tabindex="-1" aria-labelledby="pendingApprovalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-warning border-0">
                <h5 class="modal-title fw-bold"><i class="fa-solid fa-hourglass-half me-2"></i> Pending Approval</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Your hostel <strong>{{ $selectedHostel->name }}</strong> is under review by the admin team.</p>
                <ul>
                    <li>No new rooms</li>
                    <li>No bookings</li>
                    <li>No editing</li>
                </ul>
                <p>Approval usually takes <strong>24–48 hours</strong>. You’ll get a notification once approved.</p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function loadNotifications() {
    $.get("{{ route('hostelowner.notifications') }}", function(data) {
        $("#unreadCount").text(data.unread_count);
        let html = '';
        if (data.notifications.length === 0) {
            html = '<li class="dropdown-item text-muted text-center">No notifications</li>';
        } else {
            data.notifications.forEach(function(n) {
                html += `
                    <li class="dropdown-item border-bottom small">
                        <div class="fw-bold">${n.data.title}</div>
                        <div>${n.data.message}</div>
                        <div class="text-muted">${n.created_at}</div>
                    </li>
                `;
            });
        }
        $("#notificationList").html(html);
    });
}
$("#markReadBtn").click(function() {
    $.post("{{ route('hostelowner.notifications.read') }}", {_token: "{{ csrf_token() }}"}, function() {
        loadNotifications();
    });
});
loadNotifications();
setInterval(loadNotifications, 10000);
</script>
@endpush
