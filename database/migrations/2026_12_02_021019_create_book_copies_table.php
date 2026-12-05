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
        Schema::create('book_copies', function (Blueprint $table) {
            $table->id();

            $table->foreignId('book_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('barcode')->unique();

            $table->enum('status', [
                'available',
                'borrowed',
                'lost',
                'damaged'
            ])->default('available');

            $table->string('shelf_location')->nullable();
            $table->string('condition')->default('good');
            $table->date('acquired_at')->nullable();

            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('book_copies');
    }
};
