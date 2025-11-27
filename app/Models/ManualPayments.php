<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManualPayments extends Model
{
    use HasFactory;
    					
    protected $fillable = [
        'manual_payment_id',
        'amount',
        'proof_id',
        'proof_image',
        'status',
        'service',
    ];
    
    public function visaApplication(){
        return $this->hasOne(VisaApplications::class, 'manual_payment_id');
    }
    
}
