<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $fillable = [
        'member_code',
        'name',
        'phone',
        'email',
        'address',
        'grade',
        'status',
        'late_return_count',
        'joined_at',
        'blacklisted_at',
        'blacklist_reason',
        'reactivated_at',
        'reactivated_by',
    ];

    protected function casts(): array
    {
        return [
            'joined_at' => 'date',
            'blacklisted_at' => 'datetime',
            'reactivated_at' => 'datetime',
        ];
    }
    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }
    public function gradeHistory()
    {
        return $this->hasMany(MemberGradeHistory::class);
    }
    public function statusHistory()
    {
        return $this->hasMany(MemberStatusHistory::class);
    }
    public function returnReviews()
    {
        return $this->hasMany(ReturnReview::class);
    }
}