<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hostelroom extends Model
{
    protected $guarded = [];
    public $timestamps = false;

       protected $fillable = [
                   'room_no',
                    'room_title',
                    'room_type',
                    'room_rent',
                    'status',
                    'hosteldetail_id',
    ];
    
        public function hostelRoomsImages()
        {
            return $this->hasMany(Hostelroomimage::class);
        }

        
    public function hostelDetail()
        {
            return $this->belongsTo(Hosteldetail::class);
        }
        
}
