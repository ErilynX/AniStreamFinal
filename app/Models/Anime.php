<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Episode;

class Anime extends Model
{
    protected $fillable = [
        'title',
        'image',
        'description'
    ];

    public function episodes() 
    {
        return $this->hasMany(Episode::class);
    }
    public function favoritedBy()
    {
        return $this->belongsToMany(User::class, 'favorites');
    }
}
