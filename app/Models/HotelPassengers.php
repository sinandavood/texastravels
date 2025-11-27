<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HotelPassengers extends Model
{
    use HasFactory;
    
    protected $fillable = [ 															
        'booking_id',
        'pax_type',
        'f_name',
        'l_name',
        'gender',
        'passport_doc',
    ];
    
    public function hotelBooking(){
        return $this->belongsTo(HotelBookings::class,'booking_id');
    }
}
