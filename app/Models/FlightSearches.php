<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FlightSearches extends Model
{
    use HasFactory;
    
    protected $fillable = [ 																				
        'search_id',
        'user_id',
        'from',
        'to',
        'date',
        'passengers',
        'contact_no',
        'status',
    ];
    
     protected $casts = [
        'passengers' => 'array', 
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
