<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Banner extends Model
{
    protected $fillable = [
        'banner_id','title','subtitle','button_text','button_link',
        'image','position','status','starts_at','ends_at'
    ];

    // scope only active and within schedule (optional)
    public function scopeActive($query)
    {
        $now = now();
        return $query->where('status','Active')
                     ->where(function($q) use ($now){
                         $q->whereNull('starts_at')->orWhere('starts_at','<=',$now);
                     })
                     ->where(function($q) use ($now){
                         $q->whereNull('ends_at')->orWhere('ends_at','>=',$now);
                     });
    }
}