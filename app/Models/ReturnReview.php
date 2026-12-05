<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class ReturnReview extends Model
{
    protected $fillable = [
        'borrowing_item_id',
        'member_id',
        'submitted_at',
        'book_condition',
        'member_explanation',
        'admin_decision',
        'admin_note',
        'reviewed_by',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'submitted_at' => 'datetime',
            'reviewed_at' => 'datetime',
        ];
    }

    public function borrowingItem()
    {
        return $this->belongsTo(BorrowingItem::class);
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
    

}