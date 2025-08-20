<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Booking extends Model
{

     use HasFactory, Notifiable;

    protected $guarded = [];
    // public $timestamps = false;
    
    protected $fillable = [
        'student_id', 'hostelroom_id', 'hosteldetail_id', 'booking_date', 'check_in_date', 'check_out_date', 'status',
        'amount_paid', 'payment_status',
    ];


    public function hostelRoom() {
              return $this->belongsTo(Hostelroom::class);
     }

     public function student() {
              return $this->belongsTo(Student::class);
      }
}
