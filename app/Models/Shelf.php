<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shelf extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'color'
    ];

    public function books()
    {
        return $this->hasMany(Book::class);
    }
}