<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MemberGradeHistory extends Model
{
    protected $fillable = [
        'member_id',
        'old_grade',
        'new_grade',
        'reason',
        'changed_by',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function changedBy()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}

