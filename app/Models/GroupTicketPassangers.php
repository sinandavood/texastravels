<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GroupTicketPassangers extends Model
{
    use HasFactory;
    
    protected $fillable = [ 									
        'booking_id',
        'pax_type',
        'f_name',
        'l_name',
        'gender',
        'dob',
        'nationality',
        'passport_no',
        'pp_doe',
        'passport_doc',
    ];
    
    public function groupTktBooking(){
        return $this->belongsTo(GroupTicketBookings::class,'booking_id');
    }
}
