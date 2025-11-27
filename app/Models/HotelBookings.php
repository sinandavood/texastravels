<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HotelBookings extends Model
{
    use HasFactory;
    protected $fillable = [ 																																					
        'booking_id',
        'user_id',
        'hotel_id',
        'hotel_details',
        'pax_count',
        'check_in',
        'check_out',
        'amount',
        'payment_method',
        'manual_payment_id',
        'payment_reference',
        'payment_status',
        'booking_status',
        'payment_log_id',
        'contact_no',
        'email_id',
    ];
    
    protected $casts = [
        'pax_count' => 'array', 
        'hotel_details' => 'array',
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function hotel()
    {
        return $this->belongsTo(Hotels::class, 'hotel_id');
    }
    public function paymentLog(){
        return $this->belongsTo(PaymentLogs::class, 'payment_log_id');
    }
    public function manualPayment(){
        return $this->belongsTo(ManualPayments::class, 'manual_payment_id');
    }
    public function passangers(){
        return $this->hasMany(HotelPassengers::class, 'booking_id');
    }
    public function approval(){
        return $this->hasOne(HotelBookingApprovals::class, 'booking_id');
    }
    public function rejection(){
        return $this->hasOne(HotelBookingRejections::class, 'booking_id');
    }
}
