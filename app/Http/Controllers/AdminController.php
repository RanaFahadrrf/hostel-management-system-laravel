<?php
namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Hostelowner;
use App\Models\Hosteldetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Notifications\HostelApproved;
use App\Notifications\HostelRejected;
use Illuminate\Support\Facades\Validator; 

class AdminController extends Controller
{
      public function show()
    {
        return "Admin Controller Working Properly.";
    }

    public function showSignupAdminPage()
    {
         return view('admin-blades.admin-signup');
    }

    public function showLoginAdminPage()
    {
         return view('admin-blades.admin-login');
    }

    public function adminProcessSignup(Request $req)
    {
        // return $req;
        $credentials = Validator::make($req->all(),
        [
            'name' => 'required',
            'email' => 'required|email|unique:admins,email',
            'password' => 'required',
        ]);
      
        if($credentials->fails())
        {
              return response()->json([
                'status' => false,
                'message' => "Validation Error Occured",
              ] , 401);
        }
       
        $admin = Admin::create([
                'name' => $req->name,
                'email' => $req->email,
                'password' => $req->password,
        ]);

        if($admin)
        {
            // return "Data Saved in DB Successfully";
            return redirect()->route('admin-login');
        }
        else{
             return response()->json([
                'status' => false,
                'message' => "Failed to save data in database",
              ],401);
        }
        
    }


    public function adminProcessLogin(Request $request)
    {
        $request->validate([
        'email' => 'required|email',
        'password' => 'required'
         ]);

    if (Auth::guard('admin')->attempt($request->only('email', 'password'))) {
        $admin = Auth::guard('admin')->user();
         return redirect()->route('admin-dashboard');
    }

        return back()->with('error', 'Invalid email or password.');
         // return "Login Failed";

    }

   
     public function adminLogout()
    {
        Auth::guard('admin')->logout();
        return redirect()->route('admin-login'); 
    }



 

    public function index()
    {
        // Quick stats
        $totalHostelOwners = Hostelowner::count();
        $totalHostels = Hosteldetail::count();
        $pendingHostels = Hosteldetail::where('status', 'pending')->count();

        // Latest hostel owners (limit to 5)
        $latestHostelOwners = Hostelowner::latest()->take(5)->get();
        $owners = Hostelowner::with('hostels')->get();
        $hostelOwners = Hostelowner::with('hostels')->get();

        // Pending approvals list
        $pendingApprovals = Hosteldetail::where('status', 'pending')
            ->with('hostelOwner')
            ->latest()
            ->get();

            
        return view('admin-blades.admin-dashboard', compact(
            'totalHostelOwners',
            'totalHostels',
            'pendingHostels',
            'latestHostelOwners',
            'pendingApprovals',
            'owners',
            'hostelOwners'
    
        ));
    }


    public function showApprovedHostels()
    {
        $totalHostelOwners = Hostelowner::count();
        $totalHostels = Hosteldetail::count();
        $pendingHostels = Hosteldetail::where('status', 'pending')->count();
        $approvedHostels = Hosteldetail::where('status', 'approved')->get();

        // Latest hostel owners (limit to 5)
        $latestHostelOwners = Hostelowner::latest()->take(5)->get();
        $owners = Hostelowner::with('hostels')->get();

        // Pending approvals list
        $pendingApprovals = Hosteldetail::where('status', 'pending')
            ->with('hostelOwner')
            ->latest()
            ->get();

            
        return view('admin-blades.admin-dashboard', compact(
            'totalHostelOwners',
            'totalHostels',
            'pendingHostels',
            'latestHostelOwners',
            'pendingApprovals',
            'owners'
    
        ));
    }

     public function landingDetails($id)
    {
          $admin = Auth::guard('admin')->user();
          $hostel = Hosteldetail::find($id);
         //    return $hostel;
            $selectedHostelWithRooms = Hosteldetail::with('hostelRooms')->find($id);
            $roomCount = Hosteldetail::find($id)->hostelRooms()->count();
      
            
        return view('admin-blades.hostelowners-hostels', compact(
            'selectedHostelWithRooms',
            'roomCount',
            'hostel',
    
        ));
    }

    /**
     * Show all hostel owners
     */
    public function hostelOwners()
    {
        $hostelOwners = Hostelowner::withCount('hosteldetails')->latest()->paginate(10);
        return view('admin.hostelowners.index', compact('hostelowners'));
    }

    /**
     * Show all hostels
     */
    public function hostels()
    {
        $hostels = Hosteldetail::with('hostelOwner')->latest()->paginate(10);
        return view('admin.hostels.index', compact('hostels'));
    }

    /**
     * Approve a hostel
     */
    public function adminApproveHostel($id)
    {
        // $hostel = Hosteldetail::findOrFail($id);
        // $hostels = Hosteldetail::with('hostelowner')->get();
      
          $hostel = Hosteldetail::with('hostelOwner')->findOrFail($id);
          $hostel->status = 'approved';
          $hostel->save();
         //    dd($hostel);
        // return $hostel;

          // Notify the owner
            // $hostelowner = $hostel->hostel_owner['name'];
            $hostelowner =  $hostel->hostelOwner;
            // return $hostelowner;
            // Notify the owner
            $owner = $hostel->hostelowner;
            $owner->notify(new HostelApproved($hostel));

           return back()->with('success', 'Hostel approved and notification sent!');
    }



    /**
     * Reject a hostel
     */
    public function adminRejectHostel($id)
    {

          $hostel = Hosteldetail::with('hostelOwner')->findOrFail($id);
          $hostel->status = 'pending';
          $hostel->save();

          $hostelowner =  $hostel->hostelOwner;
          $owner = $hostel->hostelowner;
          $owner->notify(new HostelRejected($hostel));
          return redirect()->back()->with('error', '❌ Hostel rejected.');
    }

    /**
     * Search hostel owners or hostels
     */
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
         return view('hostelowner-blades.hostelowner-mapchecking', compact('search', 'hostelOwners', 'hostels'));
    }



//Below function is just for testing purpose as per now.
public function filterHostelOwners(Request $request)
{
    $query = Hosteldetail::query();

    if ($request->status && $request->status !== 'all') {
        $query->where('status', $request->status);
    }

    if ($request->search) {
        $query->where('name', 'like', '%' . $request->search . '%');
    }

    $owners = $query->get();

    // Build simple HTML directly
    $html = '';
    foreach ($owners as $owner) {
        $statusClass = $owner->status == 'approved' ? 'success' : 'warning';
        $html .= "
            <div class='card mb-2 shadow-sm rounded-2 p-3'>
                <h5>{$owner->name}</h5>
                <p>Status: <span class='badge bg-{$statusClass}'>".ucfirst($owner->status)."</span></p>
            </div>
        ";
    }

    if ($owners->count() == 0) {
        // $html = "<p class='text-muted'>No owners found.</p>";
          $html = "<p class='text-muted'>No hostels found.</p>";
    }

    return response()->json(['html' => $html]);
}

public function filter(Request $request)
{
    // return $request->status;

    // $query = Hosteldetail::query();
    // Quick stats
        $totalHostelOwners = Hostelowner::count();
        $totalHostels = Hosteldetail::count();
        $pendingHostels = Hosteldetail::where('status', 'pending')->count();

        // Latest hostel owners (limit to 5)
        $latestHostelOwners = Hostelowner::latest()->take(5)->get();
        $owners = Hostelowner::with('hostels')->get();
        // $hostelOwners = Hostelowner::with('hostels')->get();

        // Pending approvals list
        $pendingApprovals = Hosteldetail::where('status', 'pending')
            ->with('hostelOwner')
            ->latest()
            ->get();

        $hostelOwners= Hosteldetail::where('status' , $request->status)->get();

            return redirect()->route('admin-dashboard' , compact('hostelOwners'));
        // return view('admin-blades.admin-dashboard', compact(
        //     'totalHostelOwners',
        //     'totalHostels',
        //     'pendingHostels',
        //     'latestHostelOwners',
        //     'pendingApprovals',
        //     'owners',
        //     'hostelOwners'
    
        // ));
   
    //  return $hostelOwners;
    // if ($request->status) {
    //     // $query->where('status', $request->status);
    //      $hostels = Hosteldetail::where('status' , $request->status)->with('hostelRooms')->get();
    // }

    // if ($request->search) {
    //     $query->where('name', 'like', '%' . $request->search . '%');
    // }

    // $hostelOwners = $query->get();
    // $hostelOwners = $hostels;
    // return $hostelOwners;

    // return view('admin-blades.admin-dashboard', compact('hostelOwners'));
}



    public function example()
    {
        $hostels = Hosteldetail::where('status' , 'approved')->with('hostelRooms')->get();
        // return $hostels;
        return view('hostelowner-blades.hostelowner-mapchecking', compact('hostels'));
    }
}
