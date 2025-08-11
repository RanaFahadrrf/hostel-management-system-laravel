<?php

namespace App\Http\Controllers;

use App\Models\Hostelroom;
use App\Models\Hosteldetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;

class HostelroomController extends Controller
{

     public function showRegisterRoomPage(int $selectedHostel_id)
    {
        $hostel = Hosteldetail::findOrFail($selectedHostel_id);
        if ($hostel->status === 'pending') {
            abort(403, 'This hostel is not approved yet. You cannot add rooms.');
        }
        
        Gate::forUser(auth('hostelowner')->user())
             ->authorize('is-hostel-owner', $selectedHostel_id);
         return view('hostelowner-blades.registerroom',  compact('selectedHostel_id'));
    }


     public function registerRoom(Request $request)
    {
            // return $request;
            $hostelId = $request->hostel_id;
  
            $hostelOwner = Auth::guard('hostelowner')->user();
            // $hostel = Hosteldetail::where('id', $selectedHostel_id)->first();
            // $hostelId = $hostel->id;
            // return $hostelOwner->id;
        
    
        $credentials = Validator::make($request->all(),
        [

            //Below is the validation for rooms.
            'rooms' => 'required|array',
            'rooms.*.title' => 'required|string',
            'rooms.*.type' => 'required|string',
            'rooms.*.rent' => 'required|numeric',
            'rooms.*.capacity' => 'required|numeric',
            'rooms.*.description' => 'required|string',
        ]);
      
      
        if($credentials->fails())
        {
              return response()->json([
                'status' => false,
                'message' => "Validation Error Occured",
              ] , 401);
        }

  
        foreach ($request->rooms as $roomData) {
        $hostelRoom = Hostelroom::create([
            'room_no' => 1000,
            'room_title' => $roomData['title'],
            'room_type' => $roomData['type'],
            'room_rent' => $roomData['rent'],
            'status' => 'available',
            'hosteldetail_id' => $hostelId,
            // 'description' => $roomData['description'],
        ]);
    }

        if($hostelRoom)
        {
          
         $hostels = $hostelOwner->hostels;
         $selectedHostelId = $request->input('hostel_id') ?? $hostels->first()->id ?? null;
          $selectedHostel = $hostels->where('id', $selectedHostelId)->first();

        $stats = [
            'total_rooms' => $selectedHostel ? $selectedHostel->hostelRooms()->count() : 0,
            // Add other stats here...
            // 'total_rooms' => 0,
        ];

           return view('hostelowner-blades.hostelowner-dashboard' , compact('hostels' , 'selectedHostel', 'stats'));
            // return redirect()->route('hostelowner-show-dashboard');
            // return "Data Saved in DB Successfully";
            // return redirect()->route('login-page');
        }
        else{
             return response()->json([
                'status' => false,
                'message' => "Failed to save data in database",
              ],401);
        }
        
    }
}
