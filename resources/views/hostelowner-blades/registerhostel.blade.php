@extends('layout')

@section('title', 'Register Hostel')

@section('content')
<div class="container py-5">
    <h2 class="mb-4 fw-bold">🏨 Register New Hostel</h2>

    <form action="{{ route('register-hostel-process') }}" method="POST" enctype="multipart/form-data" id="hostelForm">
        @csrf

        <!-- Hidden modals will populate this form -->
        <input type="hidden" name="step" value="complete">

        <!-- Trigger first modal -->
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#hostelDetailsModal">
            Start Hostel Registration
        </button>

        <!-- Hostel Details Modal -->
        <div class="modal fade" id="hostelDetailsModal" tabindex="-1">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">🏠 Hostel Details</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Hostel Name</label>
                            <input type="text" class="form-control" name="hostel_name" required>
                        </div>
                        <div class="col-md-6">
                            <label for="location" class="form-label">Location</label>
                            <input type="text" class="form-control" name="location" required>
                        </div>
                        <div class="col-md-6">
                            <label for="city" class="form-label">City</label>
                            <input type="text" class="form-control" name="city" required>
                        </div>
                        <div class="col-md-6">
                            <label for="contact" class="form-label">Contact Number</label>
                            <input type="text" class="form-control" name="contact" required>
                        </div>
                        <div class="col-12">
                            <label for="description" class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="3" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary" data-bs-target="#mainImageModal" data-bs-toggle="modal" data-bs-dismiss="modal">Next</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Image Modal -->
        <div class="modal fade" id="mainImageModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">📸 Main Hostel Image</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <label for="main_image" class="form-label">Upload Main Image</label>
                        <input type="file" name="main_image" accept="image/*" class="form-control" required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-target="#hostelDetailsModal" data-bs-toggle="modal" data-bs-dismiss="modal">Back</button>
                        <button type="button" class="btn btn-primary" data-bs-target="#roomDetailsModal" data-bs-toggle="modal" data-bs-dismiss="modal">Next</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Room Details Modal -->
        <div class="modal fade" id="roomDetailsModal" tabindex="-1">
            <div class="modal-dialog modal-xl modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">🛏️ Add Room(s)</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div id="roomsContainer"></div>

                        <button type="button" class="btn btn-outline-success my-3" onclick="addRoom()">➕ Add Another Room</button>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-target="#mainImageModal" data-bs-toggle="modal" data-bs-dismiss="modal">Back</button>
                        <button type="submit" class="btn btn-success">Submit All Details</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    let roomIndex = 0;

    function addRoom() {
        const roomHTML = `
            <div class="card mb-3 p-3 border rounded shadow-sm" id="room-${roomIndex}">
                <h5 class="mb-3">Room #${roomIndex + 1}</h5>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Room Title</label>
                        <input type="text" name="rooms[${roomIndex}][title]" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Room Type</label>
                        <select name="rooms[${roomIndex}][type]" class="form-select" required>
                            <option value="">Choose</option>
                            <option>Single</option>
                            <option>Double</option>
                            <option>Triple</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Rent (per month)</label>
                        <input type="number" name="rooms[${roomIndex}][rent]" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Capacity</label>
                        <input type="number" name="rooms[${roomIndex}][capacity]" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Room Images</label>
                        <input type="file" name="rooms[${roomIndex}][images][]" class="form-control" accept="image/*" multiple required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea name="rooms[${roomIndex}][description]" class="form-control" rows="2" required></textarea>
                    </div>
                    <div class="col-12 text-end">
                        <button type="button" class="btn btn-sm btn-danger" onclick="removeRoom(${roomIndex})">🗑️ Remove Room</button>
                    </div>
                </div>
            </div>
        `;
        document.getElementById('roomsContainer').insertAdjacentHTML('beforeend', roomHTML);
        roomIndex++;
    }

    function removeRoom(index) {
        const roomCard = document.getElementById(`room-${index}`);
        if (roomCard) roomCard.remove();
    }

    // Add first room by default
    window.onload = addRoom;
</script>
@endsection
