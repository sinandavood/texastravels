<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TourCountries extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'country',
        'image',
        'status',
    ];
    
    public function tours()
    {
        return $this->hasMany(Tours::class);
    }
}
