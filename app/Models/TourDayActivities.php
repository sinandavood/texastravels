<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TourDayActivities extends Model
{
    use HasFactory;
    				
    protected $fillable = [
        'tours_id',
        'd_num',
        'day',
        'title',
        'activity',
    ];
    
    public function tours()
    {
        return $this->belongsTo(Tours::class);
    }
}
