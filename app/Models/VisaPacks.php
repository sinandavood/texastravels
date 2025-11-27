<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisaPacks extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'visa_countries_id',
        'visa_types_id',
        'title',
        'description',
        'details_points',
        'price',
        'form_type',
        'terms',
        'status',
    ];
    
    public function visaCountry()
    {
        return $this->belongsTo(VisaCountries::class, 'visa_countries_id');
    }
    public function visaType()
    {
        return $this->belongsTo(VisaTypes::class, 'visa_types_id');
    }
}
