@extends('layout')

@section('title', 'Add Rooms')

@section('content')
<div class="container py-5">
    <h2 class="mb-4 fw-bold">🛏️ Add Room(s) to Hostel</h2>

    <form action="{{ route('register-room-process') }}" method="POST" enctype="multipart/form-data" id="addRoomsForm">
        @csrf

        <!-- Hidden field for hostel ID -->
        <input type="hidden" name="hostel_id" value="{{ $selectedHostel_id }}">

        <div id="roomsContainer"></div>

        <button type="button" class="btn btn-outline-success my-3" onclick="addRoom()">➕ Add Another Room</button>

        <div class="text-end">
            <button type="submit" class="btn btn-success">✅ Save Rooms</button>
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
                        <label class="form-label">Rent</label>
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

    window.onload = addRoom;
</script>
@endsection
