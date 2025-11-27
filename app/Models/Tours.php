<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tours extends Model
{
    use HasFactory;

    protected $fillable = [
        'tour_countries_id',
        'location',
        'days',
        'start_date',
        'end_date',
        'title',
        'description',
        'activities',
        'included',
        'excluded',
        'price',
        'child_price',
        'infant_price',
        'image',
        'gmap',
        'status',
    ];
    
    public function tourCountries()
    {
        return $this->belongsTo(TourCountries::class);
    }
    
    public function tourDayActivities()
    {
        return $this->hasMany(TourDayActivities::class);
    }
    public function tourImages()
    {
        return $this->hasMany(TourImages::class);
    }
    
}
