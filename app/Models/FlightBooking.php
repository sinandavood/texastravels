<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FlightBooking extends Model
{
    use HasFactory;

    protected $fillable = [
        'urn', 'fsc', 'email', 'dial_code', 'mobile_number',
        'amount', 'status', 'is_air_payment_required', 'raw_response',
    ];

    protected $casts = [
        'is_air_payment_required' => 'boolean',
        'raw_response' => 'array',
    ];

    public function passengers()
    {
        return $this->hasMany(FlightPassenger::class);
    }
}
