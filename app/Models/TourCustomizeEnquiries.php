<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TourCustomizeEnquiries extends Model
{
    use HasFactory;
    
    protected $fillable = [ 																					
        'enq_id',
        'user_id',
        'tour_id',
        'no_of_days',
        'travel_date',
        'passengers',
        'instruction',
        'contact_no',
        'email_id',
        'status',
    ];
    
    protected $casts = [
        'passengers' => 'array', 
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function tour()
    {
        return $this->belongsTo(Tours::class);
    }
    
}
