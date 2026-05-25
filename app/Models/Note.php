<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    protected $fillable = [
        'book_id',
        'title',
        'content',
        'mood'
    ];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }
}