<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Student extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $guarded = [];
    public $timestamps = false;
    
    protected $fillable = [
        'name', 'email', 'password', 'phone_number', 'cnic', 'gender', 'dob',
        'address', 'city', 'profile_image', 'status'
    ];

    protected $hidden = ['password', 'remember_token'];
        /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
