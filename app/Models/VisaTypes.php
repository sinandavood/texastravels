<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisaTypes extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'visa_countries_id',
        'title',
        'description',
        'status',
    ];
    
    public function visaCountry()
    {
        return $this->belongsTo(VisaCountries::class);
    }
    public function visaPacks()
    {
        return $this->hasMany(VisaPacks::class);
    }
}
