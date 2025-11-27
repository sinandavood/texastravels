<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TourBookings extends Model
{
    use HasFactory;
    
    protected $fillable = [ 																											
        'booking_id',
        'user_id',
        'tour_id',
        'tour_details',
        'pax_count',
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
        'tour_details' => 'array',
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function tour()
    {
        return $this->belongsTo(Tours::class, 'tour_id');
    }
    public function paymentLog(){
        return $this->belongsTo(PaymentLogs::class, 'payment_log_id');
    }
    public function manualPayment(){
        return $this->belongsTo(ManualPayments::class, 'manual_payment_id');
    }
    public function passangers(){
        return $this->hasMany(TourPassengers::class, 'booking_id');
    }
    public function approval(){
        return $this->hasOne(TourBookingApprovals::class, 'booking_id');
    }
    public function rejection(){
        return $this->hasOne(TourBookingRejections::class, 'booking_id');
    }
    
}
