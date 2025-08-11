<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\HostelroomController;
use App\Http\Controllers\HostelownerController;
use App\Http\Controllers\HosteldetailController;
use App\Http\Controllers\HostelOwnerNotificationController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::resource('tests' , TestController::class);
Route::get('/student-show',[StudentController::class , 'show']);
Route::get('/admin-show',[AdminController::class , 'show']);
Route::get('/hostelowner-show',[HostelownerController::class , 'show']);


Route::get('/hostelowner-signup',[HostelownerController::class , 'showHostelOwnerSignupPage'])->name('hostelowner-show-signup');
Route::post('/hostelowner-processsignup',[HostelownerController::class , 'hostelOwnerProcessSignup'])->name('hostelowner-process-signup');
Route::get('/hostelowner-show-login',[HostelownerController::class , 'showHostelOwnerLoginPage'])->name('hostelowner-show-login');
Route::post('/hostelowner-process-login',[HostelownerController::class , 'hostelOwnerProcessLogin'])->name('hostelowner-process-login');
Route::post('/hostelowner-logout',[HostelownerController::class , 'hostelOwnerLogout'])->name('hostelowner-logout');
Route::get('/hostelowner-show-dashboard',[HostelownerController::class , 'showHostelOwnerDashboardPage'])->name('hostelowner-show-dashboard');
Route::get('/hostelowner-selected-hostel-details',[HostelownerController::class , 'hostelOwnerSelectedHostelDetails'])->name('hostelowner-selected-hostel-details');



Route::get('/register-hostel',[HostelownerController::class , 'showRegisterHostelPage'])->name('hostelowner-register-hostel');
Route::post('/register-hostel-process',[HosteldetailController::class , 'hostelDetailRegisterHostel'])->name('register-hostel-process');


Route::get('/register-room/{hostel_id?}',[HostelroomController::class , 'showRegisterRoomPage'])->name('show-register-room');
Route::post('/process-register-room',[HostelroomController::class , 'registerRoom'])->name('register-room-process');


Route::get('/count-hostel-rooms',[HosteldetailController::class , 'countHostelRooms'])->name('chr');








//Below are the Admin Routes
//     Route::prefix('admin')->middleware(['auth:admin'])->group(function () {
//     // Route::get('dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    
//     Route::get('hostel-owners', [AdminController::class, 'hostelOwners'])->name('admin.hostelowners');
//     Route::get('hostel-owners/{id}/hostels', [AdminController::class, 'hostelsByOwner'])->name('admin.hostels.byOwner');

//     Route::get('hostels', [AdminController::class, 'allHostels'])->name('admin.hostels');
//     Route::post('hostels/{id}/approve', [AdminController::class, 'approveHostel'])->name('admin.hostels.approve');
//     Route::post('hostels/{id}/reject', [AdminController::class, 'rejectHostel'])->name('admin.hostels.reject');

//     Route::get('search', [AdminController::class, 'search'])->name('admin.search');
// });

Route::get('admin-login',[AdminController::class , 'showLoginAdminPage'])->name('admin-login');
Route::post('admin-process-login',[AdminController::class , 'adminProcessLogin'])->name('admin-process-login');
Route::post('/admin-logout',[AdminController::class , 'adminLogout'])->name('admin-logout');
Route::get('/admin-signup',[AdminController::class , 'showSignupAdminPage'])->name('admin-signup');
Route::post('/admin-process-signup',[AdminController::class , 'adminProcessSignup'])->name('admin-process-signup');
Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin-dashboard');




 Route::prefix('admin')->middleware(['auth:admin'])->group(function () {
        Route::get('/admin-approve-hostel/{id}',[AdminController::class , 'adminApproveHostel'])->name('admin-approveHostel');
        Route::get('/admin-reject-hostel/{id}',[AdminController::class , 'adminRejectHostel'])->name('admin-rejectHostel');
        Route::get('/admin/dashboard/hostels/{id}', [AdminController::class, 'landingDetails'])->name('admin-hostelowners-hostels');
});

// Route::middleware(['auth:hostelowner'])->group(function () {
//     Route::get('/hostelowner/notifications', [HostelOwnerNotificationController::class, 'index'])->name('hostelowner.notifications');
//     Route::post('/hostelowner/notifications/mark-as-read', [HostelOwnerNotificationController::class, 'markAsRead'])->name('hostelowner.notifications.markAsRead');
// });

// routes/web.php
// Route::middleware(['auth:hostelowner'])->group(function () {
//     Route::get('/hostelowner/notifications', [HostelOwnerController::class, 'getNotifications'])
//         ->name('hostelowner.notifications');
//     Route::post('/hostelowner/notifications/read', [HostelOwnerController::class, 'markNotificationsAsRead'])
//         ->name('hostelowner.notifications.markAsRead');
// });

Route::middleware('auth:hostelowner')->group(function () {
    Route::get('/notifications', [HostelOwnerNotificationController::class, 'index'])->name('hostelowner.notifications');
    Route::post('/notifications/read', [HostelOwnerNotificationController::class, 'markAsRead'])->name('hostelowner.notifications.read');
});


