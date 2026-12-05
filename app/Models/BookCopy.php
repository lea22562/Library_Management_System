<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookCopy extends Model
{
    protected $fillable = [
        'book_id',
        'barcode',
        'status',
        'shelf_location',
        'condition',
        'acquired_at',
    ];

    protected function casts(): array
    {
        return [
            'acquired_at' => 'date',
        ];
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }
    public function borrowingItems()
    {
        return $this->hasMany(BorrowingItem::class);
    }
    public function inventoryTransactions()
    {
        return $this->hasMany(InventoryTransaction::class);
    }
}