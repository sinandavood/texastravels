<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GtFlightBookingApprovals extends Model
{
    use HasFactory;
    
    protected $fillable = [ 																	
        'booking_id',
        'note',
        'document',
    ];
    
    public function gtBooking(){
        return $this->belongsTo(GroupTicketBookings::class,'booking_id');
    }
}
