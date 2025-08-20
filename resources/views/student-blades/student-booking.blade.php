@extends('layout')

@section('title', 'Room Booking')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-5">
                    <h2 class="fw-bold mb-4 text-center">🏠 Book Your Room</h2>

                    <form method="POST" action="{{ route('student.booking.store') }}">
                         {{-- <form method="POST" action=""> --}}
                        @csrf

                        {{-- Hidden IDs --}}
                        <input type="hidden" name="student_id" value="{{ auth('student')->id() }}">
                        <input type="hidden" name="hostelroom_id" value="{{ request('room') }}">
                        <input type="hidden" name="hosteldetail_id" value="{{ request('hostel') }}">

                        {{-- Booking Date --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Booking Date</label>
                            <input type="date" name="booking_date" class="form-control rounded-3" value="{{ old('booking_date', now()->format('Y-m-d')) }}" required>
                        </div>

                        {{-- Check-In Date --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Check-In Date</label>
                            <input type="date" name="check_in_date" class="form-control rounded-3" value="{{ old('check_in_date') }}" required>
                        </div>

                        {{-- Check-Out Date --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Check-Out Date</label>
                            <input type="date" name="check_out_date" class="form-control rounded-3" value="{{ old('check_out_date') }}" required>
                        </div>

                        {{-- Status --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Booking Status</label>
                            <select name="status" class="form-select rounded-3">
                                <option value="pending" {{ old('status')=='pending' ? 'selected' : '' }}>Pending</option>
                                <option value="approved" {{ old('status')=='approved' ? 'selected' : '' }}>Approved</option>
                            </select>
                        </div>

                        {{-- Amount Paid --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Amount Paid</label>
                            <input type="number" step="0.01" name="amount_paid" class="form-control rounded-3" value="{{ old('amount_paid') }}" required>
                        </div>

                        {{-- Payment Status --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Payment Status</label>
                            <select name="payment_status" class="form-select rounded-3">
                                <option value="paid" {{ old('payment_status')=='paid' ? 'selected' : '' }}>Paid</option>
                                <option value="unpaid" {{ old('payment_status')=='unpaid' ? 'selected' : '' }}>Unpaid</option>
                                <option value="partial" {{ old('payment_status')=='partial' ? 'selected' : '' }}>Partial</option>
                            </select>
                        </div>

                        {{-- Submit --}}
                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-success btn-lg rounded-3">
                                Confirm Booking
                            </button>
                        </div>

                        <div class="text-center mt-3">
                            <small><a href="{{ route('student.show-dashboard') }}">Back to Dashboard</a></small>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
