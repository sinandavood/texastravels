<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TourBookingApprovals extends Model
{
    use HasFactory;
    
    protected $fillable = [ 																	
        'booking_id',
        'note',
        'document',
    ];
    
    public function tourBooking(){
        return $this->belongsTo(TourBookings::class,'booking_id');
    }
}
