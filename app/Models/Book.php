<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    // Ye fields form se fill ho sakte hain
    protected $fillable = [
        'title',
        'author',
        'cover_image',
        'price',
        'published_date',
        '_deleted',
    ];

    // Yeh scope sirf woh books laata hai jo delete nahi hui hain
    // Usage: Book::active()->get()
    public function scopeActive($query)
    {
        return $query->where('_deleted', 0);
    }
}
