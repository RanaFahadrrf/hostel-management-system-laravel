@extends('layout')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">📊 Admin Dashboard</h2>

        {{-- Logout Button --}}
        <form action="{{ route('admin-logout') }}" method="POST" class="mb-0">
            @csrf
            <button type="submit" class="btn btn-danger">
                <i class="fa-solid fa-sign-out-alt me-1"></i> Logout
            </button>
        </form>
    </div>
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
  </div>
    
    {{-- Stats Cards --}}
    <div class="row g-4 mb-4">
        {{-- Total Hostel Owners --}}
        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-3 hover-shadow">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-primary text-white p-3 rounded-3 me-3">
                        <i class="fa-solid fa-users fs-3"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 text-muted">Total Hostel Owners</h6>
                        <h4 class="fw-bold">{{ $totalHostelOwners }}</h4>
                    </div>
                </div>
            </div>
        </div>

        {{-- Total Hostels --}}
        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-3 hover-shadow">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-success text-white p-3 rounded-3 me-3">
                        <i class="fa-solid fa-building fs-3"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 text-muted">Total Hostels</h6>
                        <h4 class="fw-bold">{{ $totalHostels }}</h4>
                    </div>
                </div>
            </div>
        </div>

        {{-- Latest Pending Approvals --}}
        @php
            $filteredApprovals = collect($pendingApprovals)
                ->where('status', 'pending')
                ->take(3);
        @endphp

        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-3 hover-shadow">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-warning text-white p-3 rounded-3 me-3">
                            <i class="fa-solid fa-clock-rotate-left fs-3"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 text-muted">Latest Pending Approvals</h6>
                            <h4 class="fw-bold">{{ $filteredApprovals->count() }}</h4>
                        </div>
                    </div>

                    @if($filteredApprovals->count())
                        <ul class="list-group list-group-flush">
                            @foreach($filteredApprovals as $approval)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    {{ $approval['name'] ?? 'Unnamed Hostel' }}
                                    <span class="badge bg-warning text-dark">Pending</span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted small mb-0">No pending approvals</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Search & Filter --}}
    <div class="card shadow-sm border-0 rounded-3 mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between flex-wrap gap-3">
                <input type="text" class="form-control w-auto" placeholder="🔍 Search Hostel Owners...">
                <select class="form-select w-auto">
                    <option value="">Filter by Status</option>
                    <option value="approved">Approved</option>
                    <option value="pending">Pending</option>
                </select>
            </div>
        </div>
    </div>

    {{-- Recent Hostel Owners --}}
    <div class="card shadow-sm border-0 rounded-3 mb-4">
        <div class="card-header bg-light fw-bold">Recent Hostel Owners</div>
        <div class="table-responsive">
            <table class="table align-middle table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Owner</th>
                        <th>Email</th>
                        <th>Total Hostels</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($latestHostelOwners as $owner)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($owner->name) }}&background=random" 
                                         class="rounded-circle me-2" width="40" height="40" alt="Avatar">
                                    <span class="fw-semibold">{{ $owner->name }}</span>
                                </div>
                            </td>
                            <td>{{ $owner->email }}</td>
                            <td><span class="badge bg-info text-dark">{{ $owner->hostels->count() }}</span></td>
                            <td>
                                @if($owner->status === 'approved')
                                    <span class="badge bg-success">Approved</span>
                                @else
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    {{-- View --}}
                                    <button class="btn btn-light btn-sm action-btn" title="View Details"
                                        data-bs-toggle="modal" data-bs-target="#viewOwner{{ $owner->id }}">
                                        <i class="fa-solid fa-eye text-primary"></i>
                                    </button>
                                    {{-- Delete --}}
                                    <button class="btn btn-light btn-sm action-btn" title="Delete Owner"
                                        data-bs-toggle="modal" data-bs-target="#deleteOwner{{ $owner->id }}">
                                        <i class="fa-solid fa-trash text-danger"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        {{-- View Modal --}}
                        <div class="modal fade" id="viewOwner{{ $owner->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Owner Details - {{ $owner->name }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p><strong>Email:</strong> {{ $owner->email }}</p>
                                        <p><strong>Total Hostels:</strong> {{ $owner->hostels->count() }}</p>
                                        <hr>
                                        <h6>Hostels:</h6>
                                        <ul class="list-group">
                                            @foreach($owner->hostels as $hostel)
                                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <i class="fa-solid fa-house me-2 text-secondary"></i>
                                                        {{ $hostel->name }} <small class="text-muted">- {{ $hostel->location }}</small>
                                                    </div>
                                                   <div class="mb-3">
        <!-- Show Details Button -->
        {{-- <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#hostelModal{{ $hostel->id }}">
            Show Details
        </button> --}}

        <a href="{{ route('admin-hostelowners-hostels' , $hostel->id) }}" 
            class="btn btn-sm btn-danger">
          <i class="fa-solid fa-check"></i> Show Details
        </a>

    </div>
                                                    <div>
                                                        @if($hostel->status === 'approved')
                                                            <span class="badge bg-success">Approved</span>
                                                            <a href="{{ route('admin-rejectHostel' , $hostel->id) }}" class="btn btn-sm btn-danger">
                                                                <i class="fa-solid fa-check"></i> Reject
                                                            </a>
                                                        @else
                                                            <a href="{{ route('admin-approveHostel' , $hostel->id) }}" class="btn btn-sm btn-success">
                                                                <i class="fa-solid fa-check"></i> Approve
                                                            </a>
                                                        @endif
                                                    </div>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Delete Modal --}}
                        <div class="modal fade" id="deleteOwner{{ $owner->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-sm modal-dialog-centered">
                                <div class="modal-content text-center">
                                    <div class="modal-body">
                                        <i class="fa-solid fa-triangle-exclamation text-danger fs-1"></i>
                                        <p class="mt-3">Delete <strong>{{ $owner->name }}</strong>?</p>
                                        <a href="" class="btn btn-danger btn-sm">Yes, Delete</a>
                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">No hostel owners found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Custom Styles --}}
<style>
.action-btn {
    border-radius: 8px;
    transition: all 0.2s ease-in-out;
}
.action-btn:hover {
    transform: scale(1.1);
    box-shadow: 0 3px 8px rgba(0,0,0,0.15);
}
</style>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function loadNotifications() {
    $.get("{{ route('admin.notifications') }}", function(data) {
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
    $.post("{{ route('admin.notifications.read') }}", {_token: "{{ csrf_token() }}"}, function() {
        loadNotifications();
    });
});
loadNotifications();
setInterval(loadNotifications, 10000);
</script>
@endpush

