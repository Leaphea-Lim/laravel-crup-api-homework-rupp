<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'user_id',
        'shelf_id',
        'title',
        'author',
        'genre',
        'status',
        'rating',
        'favorite',
        'cover_image',
        'started_at',
        'finished_at'
    ];

    public function shelf()
    {
        return $this->belongsTo(Shelf::class);
    }

    public function notes()
    {
        return $this->hasMany(Note::class);
    }
}