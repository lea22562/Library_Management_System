<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiBookImport extends Model
{
    protected $fillable = [
        'created_by',
        'source_type',
        'source_file',
        'raw_input',
        'extracted_data',
        'status',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'extracted_data' => 'array',
            'reviewed_at' => 'datetime',
        ];
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}