<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Hosteldetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Notifications\NewHostelAdded;
use Illuminate\Support\Facades\Validator;

class HosteldetailController extends Controller
{


     public function hostelDetailRegisterHostel(Request $request)
    {
        // return $request;
        $hostelOwner = Auth::guard('hostelowner')->user();
        // return $hostelOwner->id;
    
        $credentials = Validator::make($request->all(),
        [
            'hostel_name' => 'required|string',
            // 'location' => 'required',
            'city' => 'required',
            'contact' => 'required',
            'description' => 'required',
            'main_image' => 'required',
             'latitude' => 'required',
              'longitude' => 'required',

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

        // else
        //     return "Validation Passed Successfully";
        $img = $request->main_image;
        $ext = $img->getClientOriginalExtension();
        $imageName = time() . '.' . $ext;
        $img->move(public_path(). '/uploads' , $imageName);
        $hostel = Hosteldetail::create([
                'name' => $request->hostel_name,
                'city' => $request->city,
                'contact_no' => $request->contact,
                'description' => $request->description,
                'status' => 'pending',
                'image' => $imageName,
                'hostelowner_id' => $hostelOwner->id,
                'latitude' => $request->latitude, 
                'longitude' => $request->longitude,
 
        ]);
    // return $hostel->id;
        foreach ($request->rooms as $roomData) {
        $hostel->hostelRooms()->create([
            'room_no' => 1000,
            'room_title' => $roomData['title'],
            'room_type' => $roomData['type'],
            'room_rent' => $roomData['rent'],
            'status' => 'available',
            'hosteldetail_id' => $hostel->id,
            // 'description' => $roomData['description'],
        ]);
    }

        if($hostel)
        {
            // Notify all admins
            $admins = Admin::all();
            foreach ($admins as $admin) {
                $admin->notify(new NewHostelAdded($hostel));
                }

    // return redirect()->back()->with('success', 'Hostel added successfully and admin has been notified.');

            // return "Data Saved in DB Successfully";
           $hostels = $hostelOwner->hostels;
        //  $selectedHostelId = $request->input('hostel_id') ?? $hostels->first()->id ?? null;
            $selectedHostelId = $hostel->id;

        $selectedHostel = $hostels->where('id', $selectedHostelId)->first();

        $stats = [
            'total_rooms' => $selectedHostel ? $selectedHostel->hostelRooms()->count() : 0,
        ];

           return view('hostelowner-blades.hostelowner-dashboard' , compact('hostels' , 'selectedHostel', 'stats'));
            // return redirect()->route('hostelowner-show-dashboard');
        }
        else{
             return response()->json([
                'status' => false,
                'message' => "Failed to save data in database",
              ],401);
        }
        
    }


  
}
