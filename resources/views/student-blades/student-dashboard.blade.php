@extends('layout')

@section('title', 'Browse Hostels')

@section('content')
<div class="container py-4">
    <h2 class="fw-bold text-primary mb-4">🏠 Browse Hostels</h2>

    <!-- Search Form -->
    <form method="GET" action="{{ route('student.search') }}" class="card shadow-sm p-3 rounded-3 mb-4">
        <div class="row g-3 align-items-end">
            <div class="col-md-10">
                <label class="form-label fw-semibold">Search</label>
                <input type="text" name="search" value="{{ request('search', $search ?? '') }}" class="form-control" placeholder="Search by name, email, or address">
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-primary fw-bold">Search</button>
            </div>
        </div>
    </form>

    {{-- <!-- ================= HOSTEL OWNERS ================= -->
    @if(isset($hostelOwners) && $hostelOwners->count() > 0)
        <h4 class="fw-bold text-secondary mb-3">👤 Hostel Owners</h4>
        <div class="row g-4 mb-5">
            @foreach($hostelOwners as $owner)
                <div class="col-md-6 col-lg-4">
                    <div class="card shadow-sm border-0 rounded-3 h-100">
                        <div class="card-body">
                            <h5 class="card-title fw-bold">{{ $owner->name }}</h5>
                            <p class="text-muted mb-1"><i class="bi bi-envelope"></i> {{ $owner->email }}</p>
                            <p class="mb-0 small text-muted">Hostels: {{ $owner->hosteldetails_count }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @elseif(isset($search))
        <div class="text-muted mb-4">No hostel owners found for "{{ $search }}"</div>
    @endif --}}

    <!-- ================= HOSTELS ================= -->
    <div class="row g-4">
        @forelse($hostels as $hostel)
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-sm h-100 border-0 rounded-3">
                    <img src="{{ $hostel->image ? asset('storage/' . basename($hostel->image)) : 'https://via.placeholder.com/400x250' }}" 
                         class="card-img-top rounded-top-3" alt="{{ $hostel->name }}">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold">{{ $hostel->name }}</h5>
                        <p class="text-muted mb-1"><i class="bi bi-geo-alt"></i> {{ $hostel->city }}</p>
                        <p class="mb-3 small text-muted">{{ Str::limit($hostel->description, 80) }}</p>

                        <!-- Button trigger modal -->
                        <button type="button" class="btn btn-outline-primary mt-auto" data-bs-toggle="modal" data-bs-target="#hostelModal{{ $hostel->id }}">
                            View Details
                        </button>
                    </div>
                </div>
            </div>

            <!-- Modal -->
            <div class="modal fade" id="hostelModal{{ $hostel->id }}" tabindex="-1" aria-labelledby="hostelModalLabel{{ $hostel->id }}" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="hostelModalLabel{{ $hostel->id }}">{{ $hostel->name }} - Details</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <img src="{{ $hostel->image ? asset('storage/' . basename($hostel->image)) : 'https://via.placeholder.com/600x300' }}" 
                                 alt="{{ $hostel->name }}" class="img-fluid rounded mb-3">

                            <p><strong>City:</strong> {{ $hostel->city }}</p>
                            <p><strong>Contact No:</strong> {{ $hostel->contact_no }}</p>
                            <p><strong>Description:</strong><br>{{ $hostel->description }}</p>
                            <p><strong>Status:</strong> 
                                <span class="badge bg-{{ $hostel->status === 'approved' ? 'success' : 'warning' }}">
                                    {{ ucfirst($hostel->status) }}
                                </span>
                            </p>

                            <hr>

                            <h6>Rooms</h6>
                            @if($hostel->hostelRooms && $hostel->hostelRooms->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-sm table-striped">
                                        <thead>
                                            <tr>
                                                <th>Room No</th>
                                                <th>Title</th>
                                                <th>Type</th>
                                                <th>Rent (Rs)</th>
                                                <th>Status</th>
                                                <th>Booking</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($hostel->hostelRooms as $room)
                                                <tr>
                                                    <td>{{ $room->room_no }}</td>
                                                    <td>{{ $room->room_title }}</td>
                                                    <td>{{ $room->room_type }}</td>
                                                    <td>{{ number_format($room->room_rent) }}</td>
                                                    <td>
                                                        <span class="badge bg-{{ $room->status === 'available' ? 'success' : 'secondary' }}">
                                                            {{ ucfirst($room->status) }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        @if($room->status === 'available')
                                                           <a href="{{ route('student.book', ['hostel' => $hostel->id, 'room' => $room->id]) }}" 
                                                            class="badge bg-primary text-decoration-none px-3 py-2">
                                                                Book Now
                                                            </a>
                                                        @else
                                                            <button class="btn btn-sm btn-secondary" disabled>Unavailable</button>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <p class="text-muted fst-italic">No rooms available for this hostel.</p>
                            @endif
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center text-muted py-5">
                <i class="bi bi-search fs-1"></i>
                <p class="mt-3">No hostels found matching your filters.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
