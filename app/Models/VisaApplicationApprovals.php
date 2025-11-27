<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisaApplicationApprovals extends Model
{
    use HasFactory;
    
    protected $fillable = [ 																	
        'application_id',
        'note',
        'document',
    ];
    
    public function visaApplication(){
        return $this->belongsTo(VisaApplications::class,'application_id');
    }
}
