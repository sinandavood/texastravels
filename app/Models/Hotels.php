<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hotels extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'hotel_id',
        'title',
        'location',
        'address',
        'facilities',
        'price_adult',
        'price_child',
        'price_infant',
        'image',
        'status',
    ];
}
