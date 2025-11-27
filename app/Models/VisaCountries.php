<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisaCountries extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'country',
        'image',
        'status',
    ];
    
    public function visaTypes()
    {
        return $this->hasMany(VisaTypes::class);
    }
    public function visaPacks()
    {
        return $this->hasMany(VisaPacks::class);
    }

}
