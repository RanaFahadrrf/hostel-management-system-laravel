<?php

namespace App\Http\Controllers;

use App\Models\Hostelroom;
use App\Models\Hosteldetail;
use Illuminate\Http\Request;

class BookingController extends Controller
{
            public function startBooking($hostelId, $roomId)
        {
            if (!auth('student')->check()) {
                // Redirect to login but keep the booking info in query string
                return redirect()->route('student.show-login', [
                    'hostel' => $hostelId,
                    'room'   => $roomId
                ]);
            }

            // Already logged in → go to booking form
            return redirect()->route('student.booking.form', [
                'hostel' => $hostelId,
                'room'   => $roomId
            ]);
        }

        public function bookingForm($hostelId, $roomId)
        {
            $hostel = Hosteldetail::findOrFail($hostelId);
            $room = Hostelroom::findOrFail($roomId);

            return view('student-blades.student-booking', compact('hostel', 'room'));
        }

}
