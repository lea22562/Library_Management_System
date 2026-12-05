<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BorrowingItem extends Model
{
    protected $fillable = [
        'borrowing_id',
        'book_copy_id',
        'due_date',
        'returned_at',
        'return_status',
        'condition_on_return',
        'no_return_marked_at',
    ];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'returned_at' => 'datetime',
            'no_return_marked_at' => 'datetime',
        ];
    }

    public function borrowing()
    {
        return $this->belongsTo(Borrowing::class);
    }

    public function bookCopy()
    {
        return $this->belongsTo(BookCopy::class);
    }
    public function returnReviews()
    {
        return $this->hasMany(ReturnReview::class);
    }
}