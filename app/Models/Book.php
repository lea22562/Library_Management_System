<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'title',
        'isbn',
        'category_id',
        'publication_year',
        'description',
    ];

    public function authors()
    {
        return $this->belongsToMany(Author::class);
    }
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function publisher()
    {
        return $this->belongsTo(Publisher::class);
    }
    public function copies()
    {
        return $this->hasMany(BookCopy::class);
    }
    
}