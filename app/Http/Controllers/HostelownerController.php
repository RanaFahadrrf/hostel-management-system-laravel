<?php

namespace App\Http\Controllers;

use App\Models\Hostelowner;
use App\Models\Hosteldetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class HostelownerController extends Controller
{
      public function show()
    {
        return "Hostelowner Controller Working Properly.";
    }

    public function showRegisterHostelPage()
    {
         return view('hostelowner-blades.registerhostel');
    }

    public function showHostelOwnerSignupPage()
    {
         return view('hostelowner-blades.hostelowner-signup');
    }

    
    public function showHostelOwnerLoginPage()
    {
         return view('hostelowner-blades.hostelowner-login');
    }

     public function showHostelOwnerDashboardPage()
    {
         $hostelOwner = Auth::guard('hostelowner')->user();
         $stats = $this->loadPrerequisites();
         return view('hostelowner-blades.hostelowner-dashboard' , compact('stats'));
    }

    private function loadPrerequisites()
        {
            $hostelOwner = Auth::guard('hostelowner')->user();
            $hostel = Hosteldetail::where('hostelowner_id', $hostelOwner->id)->first();
            if(!$hostel)
            {
                   return [
                'total_rooms' => 0,
            ];
            }
            else{
            $hostelId = $hostel->id;

            $hostel = Hosteldetail::find($hostelId); // or wherever you get the hostel
            $roomCount = $hostel->hostelRooms()->count();
            //  return $roomCount;
            return [
                'total_rooms' => $roomCount,
            ];
        }
        }




   public function hostelOwnerProcessSignup(Request $req)
    {
        // return $req;
        $credentials = Validator::make($req->all(),
        [
            'name' => 'required',
            'email' => 'required|email|unique:hostelowners,email',
            'password' => 'required',
        ]);
      
        if($credentials->fails())
        {
              return response()->json([
                'status' => false,
                'message' => "Validation Error Occured",
              ] , 401);
        }
       
        $hostelOwner = Hostelowner::create([
                'name' => $req->name,
                'email' => $req->email,
                'password' => $req->password,
        ]);

        if($hostelOwner)
        {
            // return "Data Saved in DB Successfully";
            return redirect()->route('hostelowner-show-login');
        }
        else{
             return response()->json([
                'status' => false,
                'message' => "Failed to save data in database",
              ],401);
        }
        
    }

    public function hostelOwnerProcessLogin(Request $request)
    {
        $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    if (Auth::guard('hostelowner')->attempt($request->only('email', 'password'))) {
        $hostelOwner = Auth::guard('hostelowner')->user();
          
         $hostels = $hostelOwner->hostels;
        $selectedHostelId = $hostels->first()->id; //When Hostel-Owner login details of first hostel 
        $selectedHostel = $hostels->where('id', $selectedHostelId)->first();
        $notifications = Auth::guard('hostelowner')->user()->notifications()->take(5)->get();
        $stats = [
            'total_rooms' => $selectedHostel ? $selectedHostel->hostelRooms()->count() : 0,
  
        ];

         //    return $hostels;

           return view('hostelowner-blades.hostelowner-dashboard' , compact('hostels' , 'selectedHostel', 'stats', 'notifications'));
    }
    // return back()->withErrors(['email' => 'Invalid login credentials']);
    return "Login Failed";

    }

    public function hostelOwnerLogout()
    {
        Auth::guard('hostelowner')->logout();
        return redirect()->route('hostelowner-show-login'); 
    }



    public function hostelOwnerSelectedHostelDetails(Request $request)
{
    $owner = Auth::guard('hostelowner')->user();
    $hostels = $owner->hostels; // assuming relation: HostelOwner hasMany Hostel

    $selectedHostelId = $request->input('hostel_id') ?? $hostels->first()->id ?? null;

    $selectedHostel = $hostels->where('id', $selectedHostelId)->first();
    //   return $selectedHostel;
    $stats = [
        'total_rooms' => $selectedHostel ? $selectedHostel->hostelRooms()->count() : 0,
    ];

    return view('hostelowner-blades.hostelowner-dashboard', compact('hostels', 'selectedHostel', 'stats'));

    //  return view('hostelowner-show-dashboard', compact('hostels'));
}



//   private function loadPrerequisites()
//     {
//         // $total_hostels = Hosteldetail::orderBy('created_at', 'desc')->take(3)->get();
//         // $total_hostels = Hosteldetail::orderBy('created_at', 'desc')->take(3)->get();
//         $hostelWithRoomCount = Hosteldetail::withCount('hostelRooms')->get();   
//         // $user_with_total_notes = User::with->notes()->count();
//         // $requests = User::where('status', 'pending')->get();
//         // $pendingNotes = Note::where('status', 'pending')->with('user')->get();
//         return [
//             'total_hostels' => Hosteldetail::count(),
//             'recent_users' => $users,
//             'requests' => $pendingNotes,
//             'all_users' => $usersWithNoteCount,
//         ];
//     }
 



}
