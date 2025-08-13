@extends('layout')

@section('title', 'Register Hostel')

@section('content')
<div class="container py-5">
    <h2 class="mb-4 fw-bold text-primary">
        🏨 Register New Hostel
    </h2>
    <p class="text-muted mb-4">
        Fill in your hostel details step-by-step. You can add location, images, and rooms in an easy guided flow.
    </p>

    <form action="{{ route('register-hostel-process') }}" method="POST" enctype="multipart/form-data" id="hostelForm">
        @csrf

        <input type="hidden" name="step" value="complete">

        <!-- Start Button -->
        <button type="button" class="btn btn-lg btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#hostelDetailsModal">
            🚀 Start Hostel Registration
        </button>

        <!-- Step 1: Hostel Details Modal -->
        <div class="modal fade" id="hostelDetailsModal" tabindex="-1">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title">🏠 Hostel Details</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body row g-3">

                        <div class="col-md-6">
                            <label for="name" class="form-label">Hostel Name</label>
                            <input type="text" class="form-control" name="hostel_name" placeholder="Enter hostel name" required>
                        </div>

                        <!-- Location Section -->
                        <div class="col-md-6">
                            <label for="city" class="form-label">City</label>
                            <input type="text" class="form-control" name="city" placeholder="Enter city" required>
                        </div>

                        <div class="col-md-6">
                            <label for="contact" class="form-label">Contact Number</label>
                            <input type="text" class="form-control" name="contact" placeholder="e.g. 03001234567" required>
                        </div>

                        <div class="col-12">
                            <label for="description" class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="3" placeholder="Describe your hostel..." required></textarea>
                        </div>

                        <!-- Location Picker -->
                        <div class="col-12">
                            <div class="card shadow-sm border-0">
                                <div class="card-header bg-light fw-bold">
                                    📍 Set Hostel Location
                                </div>
                                <div class="card-body">
                                    <div class="row g-2">
                                        <div class="col-md-6">
                                            <label for="latitude" class="form-label">Latitude</label>
                                            <input type="text" id="latitude" name="latitude" class="form-control" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="longitude" class="form-label">Longitude</label>
                                            <input type="text" id="longitude" name="longitude" class="form-control" readonly>
                                        </div>
                                    </div>

                                    <div id="map" class="my-3" style="height: 350px; border-radius: 8px; overflow: hidden;"></div>

                                    <button type="button" id="getLocationBtn" class="btn btn-success">
                                        📍 Get Current Location
                                    </button>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">❌ Cancel</button>
                        <button type="button" class="btn btn-primary" data-bs-target="#mainImageModal" data-bs-toggle="modal" data-bs-dismiss="modal">
                            Next ➡️
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Step 2: Main Image Modal -->
        <div class="modal fade" id="mainImageModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title">📸 Main Hostel Image</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <label for="main_image" class="form-label">Upload Main Image</label>
                        <input type="file" name="main_image" accept="image/*" class="form-control" required>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-secondary" data-bs-target="#hostelDetailsModal" data-bs-toggle="modal" data-bs-dismiss="modal">⬅️ Back</button>
                        <button type="button" class="btn btn-primary" data-bs-target="#roomDetailsModal" data-bs-toggle="modal" data-bs-dismiss="modal">Next ➡️</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Step 3: Room Details Modal -->
        <div class="modal fade" id="roomDetailsModal" tabindex="-1">
            <div class="modal-dialog modal-xl modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title">🛏️ Add Room(s)</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div id="roomsContainer"></div>
                        <button type="button" class="btn btn-outline-success my-3" onclick="addRoom()">➕ Add Another Room</button>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-secondary" data-bs-target="#mainImageModal" data-bs-toggle="modal" data-bs-dismiss="modal">⬅️ Back</button>
                        <button type="submit" class="btn btn-success">✅ Submit All Details</button>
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
                <h5 class="mb-3 text-primary">Room #${roomIndex + 1}</h5>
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

<!-- Leaflet CSS & JS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>
    // Initial map view (default: Lahore)
    var map = L.map('map').setView([31.5204, 74.3587], 10);

    // Load OpenStreetMap tiles
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
    }).addTo(map);

    // Draggable marker
    var marker = L.marker([31.5204, 74.3587], { draggable: true }).addTo(map);

    function updateLatLng(lat, lng) {
        document.getElementById("latitude").value = lat.toFixed(6);
        document.getElementById("longitude").value = lng.toFixed(6);
    }

    marker.on('dragend', function () {
        var latLng = marker.getLatLng();
        updateLatLng(latLng.lat, latLng.lng);
    });

    map.on('click', function (e) {
        marker.setLatLng(e.latlng);
        updateLatLng(e.latlng.lat, e.latlng.lng);
    });

    document.getElementById("getLocationBtn").addEventListener("click", function () {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function (position) {
                var lat = position.coords.latitude;
                var lng = position.coords.longitude;
                map.setView([lat, lng], 15);
                marker.setLatLng([lat, lng]);
                updateLatLng(lat, lng);
            }, function (error) {
                alert("Error getting location: " + error.message);
            });
        } else {
            alert("Geolocation is not supported by this browser.");
        }
    });
</script>
@endsection
