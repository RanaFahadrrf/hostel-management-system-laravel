@extends('layout')

@section('title', 'Hostel Details')

@section('content')
<div class="container py-5">
    <!-- Back Button -->
    <div class="mb-4">
        <a href="{{ route('admin-dashboard') }}" class="btn btn-outline-secondary">
            <i class="fa fa-arrow-left me-2"></i> Back to Dashboard
        </a>
    </div>

    <!-- Hostel Card -->
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="fw-bold mb-0">
                    {{ $hostel->name ?: 'Unnamed Hostel' }}
                </h3>
                <span class="badge bg-primary fs-6">
                    {{ $roomCount }} {{ $roomCount === 1 ? 'Room' : 'Rooms' }}
                </span>
            </div>
            <p class="text-muted mb-2">
                <i class="fa-solid fa-location-dot me-2 text-danger"></i>
                {{ $hostel->location ?: 'Location not available' }}
            </p>
            <p class="text-muted">
                <i class="fa-solid fa-user me-2 text-secondary"></i>
                Owner: {{ optional($hostel->hostelOwner)->name ?: 'Not Assigned' }}
            </p>
        </div>
    </div>

    <!-- Rooms Table -->
    <div class="card shadow-sm border-0 rounded-4 mt-4">
        <div class="card-header bg-light border-0 rounded-top-4">
            <h5 class="fw-bold mb-0">Room Details</h5>
        </div>
        <div class="card-body p-0">
            @if($hostel->hostelRooms && $hostel->hostelRooms->count())
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Room Number</th>
                                <th>Type</th>
                                <th>Rent</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($hostel->hostelRooms as $index => $room)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $room->room_number ?: 'N/A' }}</td>
                                    <td>{{ $room->type ?: 'N/A' }}</td>
                                    <td>Rs {{ number_format($room->rent ?: 0) }}</td>
                                    <td>
                                        <span class="badge {{ $room->status === 'available' ? 'bg-success' : 'bg-danger' }}">
                                            {{ ucfirst($room->status ?: 'unknown') }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-center text-muted py-4">No rooms found for this hostel.</p>
            @endif
        </div>
    </div>
</div>
@endsection
