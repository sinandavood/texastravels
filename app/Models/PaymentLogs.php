<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentLogs extends Model
{
    use HasFactory;
    								
    protected $fillable = [
        'payment_id',
        'user_id',
        'amount',
        'vat',
        'additional_charge',
        'total',
        'payment_mode',
        'payment_status',
        'service',
    ];
    
    public function user(){
        return $this->belongsTo(User::class);
    }
    public function visaApplication(){
        return $this->hasOne(VisaApplications::class, 'payment_log_id');
    }
    public function groupTicketBooking(){
        return $this->hasOne(GroupTicketBookings::class, 'payment_log_id');
    }
    public function tourBooking(){
        return $this->hasOne(TourBookings::class, 'payment_log_id');
    }
    public function hotelBooking(){
        return $this->hasOne(HotelBookings::class, 'payment_log_id');
    }
    
}
