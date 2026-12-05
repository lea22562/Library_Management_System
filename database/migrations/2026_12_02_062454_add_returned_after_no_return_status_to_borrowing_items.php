<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE borrowing_items
            MODIFY return_status
            ENUM(
                'borrowed',
                'returned',
                'late',
                'no_return',
                'returned_after_no_return'
            )
            NOT NULL DEFAULT 'borrowed'
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE borrowing_items
            MODIFY return_status
            ENUM(
                'borrowed',
                'returned',
                'late',
                'no_return'
            )
            NOT NULL DEFAULT 'borrowed'
        ");
    }
};