<?php 
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FlightPassenger extends Model
{
    use HasFactory;

    protected $fillable = [
        'flight_booking_id', 'pax_title', 'first_name', 'last_name', 'gender',
        'pax_type_id', 'dob', 'nationality', 'residence_country',
        'passport_number', 'issue_country', 'issue_city', 'issue_date', 'expiry_date'
    ];

    public function booking()
    {
        return $this->belongsTo(FlightBooking::class);
    }
}
