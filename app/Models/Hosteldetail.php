<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hosteldetail extends Model
{
    protected $guarded = [];
    public $timestamps = false;


     protected $fillable = [
                'name',
                'city',
                'contact_no',
                'description',
                'status',
                'image',
                'hostelowner_id',
                'latitude', 
                'longitude',
    ];
        
    
    public function hostelRooms()
        {
            return $this->hasMany(Hostelroom::class);
        }

        
    public function hostelOwner()
        {
            // return $this->belongsTo(Hostelowner::class);
              return $this->belongsTo(Hostelowner::class, 'hostelowner_id', 'id');
        }
}
