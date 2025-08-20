<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Student;
use App\Models\Hostelowner;
use App\Models\Hosteldetail;
use App\Models\Hostelroom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class StudentController extends Controller
{
    public function show()
    {
        return "Student Controller Working Properly.";
    }

 
    public function showStudentSignupPage()
    {
         return view('student-blades.student-signup');
    }

    public function showStudentLoginPage()
    {
         return view('student-blades.student-login');
    }


    public function studentProcessSignup(Request $req)
    {
        // return $req;
        $credentials = Validator::make($req->all(),
        [
            'name' => 'required',
            'email' => 'required|email|unique:students,email',
            'password' => 'required',
            'phone_number' => 'required',
            'cnic' => 'required',
            'gender' => 'required',
            'dob' => 'required',
            'address' => 'required',
            'city' => 'required'
        ]);
      
        if($credentials->fails())
        {
              return response()->json([
                'status' => false,
                'message' => "Validation Error Occured",
              ] , 401);
        }

        $img = $req->profile_image;
        $ext = $img->getClientOriginalExtension();
        $imageName = time() . '.' . $ext;
        $img->move(public_path(). '/uploads' , $imageName); 
        $student = Student::create([
                'name' => $req->name,
                'email' => $req->email,
                'password' => $req->password,
                'phone_number' => $req->phone_number,
                'cnic' => $req->cnic,
                'gender' =>  $req->gender,
                'dob' =>  $req->dob,
                'address' =>  $req->address,
                'city' => $req->city,
                'profile_image' =>  $req->profile_image,
                'status' => 'active',
        ]);

        if($student)
        {
            // return "Data Saved in DB Successfully";
            return redirect()->route('student.show-login');
        }
        else{
             return response()->json([
                'status' => false,
                'message' => "Failed to save data in database",
              ],401);
        }
        
    }


    public function studentProcessLogin(Request $request)
    {
            // return $request;
        $request->validate([
        'email' => 'required|email',
        'password' => 'required'
         ]);

    if (Auth::guard('student')->attempt($request->only('email', 'password'))) {
        $student = Auth::guard('student')->user();
        // return "log-in Successful";
         return redirect()->route('student.booking.form' ,
                                         [ 'hostel' => $request->hostel,
                                           'room' => $request->room
                                         ]);
    }

        return back()->with('error', 'Invalid email or password.');
         // return "Login Failed";

    }
  
     public function studentLogout()
    {
        Auth::guard('student')->logout();
        return redirect()->route('student.show-login'); 
    }


      public function search(Request $request)
    {
        $search = $request->input('search');

        $hostelOwners = Hostelowner::where('name', 'like', "%{$search}%")
            ->orWhere('email', 'like', "%{$search}%")
            ->withCount('hostels')
            ->get();

        $hostels = Hosteldetail::where('name', 'like', "%{$search}%")
            ->orWhere('city', 'like', "%{$search}%")
            ->with('hostelowner')       
            ->get();

        // return view('admin.search', compact('search', 'hostelOwners', 'hostels'));
         return view('student-blades.student-dashboard', compact('search', 'hostelOwners',   'hostels'));
    }




    public function showStudentDashboard()
    {
        $hostels = Hosteldetail::where('status' , 'approved')->with('hostelRooms')->get();
        // return $hostels;
        return view('student-blades.student-dashboard', compact('hostels'));
    }


    public function storeBooking(Request $request)
    {
        // return $request;
         $credentials = Validator::make($request->all(),
        [
            'student_id' => 'required',
            'hostelroom_id' => 'required',
            'hosteldetail_id' => 'required',
            'booking_date' => 'required',
            'check_in_date' => 'required',
            'check_out_date' => 'required',
            'status' => 'required',
            'amount_paid' => 'required',
            'payment_status' => 'required'
        ]);
      
        if($credentials->fails())
        {
              return response()->json([
                'status' => false,
                'message' => "Validation Error Occured",
              ] , 401);
        }

             $check_availability = Hostelroom::where('id', $request->hostelroom_id)
                                        ->where('hosteldetail_id', $request->hosteldetail_id)
                                        ->first();
                            //   return $availability;
                if($check_availability->status == 'available')
                {
                     $booking = Booking::create([
                        'student_id' => $request->student_id,
                        'hostelroom_id' => $request->hostelroom_id,
                        'hosteldetail_id' => $request->hosteldetail_id,
                        'booking_date' => $request->booking_date,
                        'check_in_date' => $request->check_in_date,
                        'check_out_date' => $request->check_out_date,
                        'status' => $request->status,
                        'amount_paid' => $request->amount_paid,
                        'payment_status' => $request->payment_status
                    ]);

                        if($booking)
                        {
                        $res =  Hostelroom::where('id', $booking->hostelroom_id)
                                            ->update(['status' => 'booked']);
                            
                                    return $res;

           
                        }
                        else{
                            return response()->json([
                                'status' => false,
                                'message' => "Failed to save data in database",
                            ],401);
                        }
             }   
             
             else{
                return "Room already booked. Please select Another room";
             }
    }
}
