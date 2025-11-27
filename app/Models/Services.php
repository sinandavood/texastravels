<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Services extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'service_id',
        'title',
        'short_desc',
        'description',
        'detail_points',
        'image',
        'status',	
    ];
    
}
