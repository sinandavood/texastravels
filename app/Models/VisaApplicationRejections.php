<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisaApplicationRejections extends Model
{
    use HasFactory;
    
    protected $fillable = [ 																	
        'application_id',
        'note',
        'refund_note',
        'document',
    ];
    
    public function visaApplication(){
        return $this->belongsTo(VisaApplications::class,'booking_id');
    }
}
