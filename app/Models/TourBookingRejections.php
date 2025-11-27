<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TourBookingRejections extends Model
{
    use HasFactory;
    
    protected $fillable = [ 																	
        'booking_id',
        'note',
        'refund_note',
        'document',
    ];
    
    public function tourBooking(){
        return $this->belongsTo(TourBookings::class,'booking_id');
    }
}
