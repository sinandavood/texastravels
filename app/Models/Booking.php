<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'urn',
        'status',
        'payment_status',
        'payment_method',
        'amount',
        'flight',
        'passengers',
    ];

    protected $casts = [
        'flight' => 'array',
        'passengers' => 'array',
    ];

}
