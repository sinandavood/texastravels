<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GroupTickets extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'airlines_id',
        'flight_no',
        'seats',
        'from_airport',
        'to_airport',
        'dep_date',
        'arv_date',
        'dep_time',
        'arv_time',
        'stops',
        'baggage',
        'refund_type',
        'price',
        'infant_charge',
        'status',
    ];
    
    public function airlines(){
        return $this->belongsTo(Airlines::class);
    }
}
