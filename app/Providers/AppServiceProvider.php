<?php

namespace App\Providers;

use App\Models\Hostelowner;
use App\Models\Hosteldetail;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
         Gate::define('is-hostel-owner' , function(Hostelowner $hostelOwner ,int $hostelId)
        {
                $hostel = Hosteldetail::find($hostelId);
                if (!$hostel) {
                    return false; 
                }
          return $hostel->hostelowner_id === $hostelOwner->id;
              
        });
        
        
    }
}
