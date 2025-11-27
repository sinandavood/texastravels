<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HotelBookingRejections extends Model
{
    use HasFactory;
    
    protected $fillable = [ 																	
        'booking_id',
        'note',
        'refund_note',
        'document',
    ];
    
    public function hotelBooking(){
        return $this->belongsTo(HotelBookings::class,'booking_id');
    }
}
