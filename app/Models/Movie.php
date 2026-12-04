<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    protected $fillable = [
        'title',
        'description',
        'category_id',
        'year',
        'imdb',
        'content',
        'country',
        'time',
        'poster',
        'status'
    ];

    public function category()
    {
        return $this->belongsTo(Categories::class, 'category_id');
    }

    public function collections()
    {
        return $this->hasMany(Collection::class, 'movie_id');
    }

    public function gallery()
    {
        return $this->hasMany(Gallery::class, 'movie_id');
    }
}
