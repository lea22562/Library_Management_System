<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('borrowing_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('borrowing_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('book_copy_id')
                ->constrained()
                ->restrictOnDelete();

            $table->date('due_date');

            $table->dateTime('returned_at')->nullable();

            $table->enum('return_status', [
                'borrowed',
                'returned',
                'late',
                'no_return'
            ])->default('borrowed');

            $table->string('condition_on_return')->nullable();

            $table->dateTime('no_return_marked_at')->nullable();

            $table->timestamps();

            $table->index(['return_status', 'due_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('borrowing_items');
    }
};
