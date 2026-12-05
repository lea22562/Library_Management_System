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
        Schema::create('ai_book_imports', function (Blueprint $table) {
            $table->id();

            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->enum('source_type', [
                'text',
                'image',
                'document'
            ]);

            $table->string('source_file')->nullable();

            $table->longText('raw_input')->nullable();

            $table->json('extracted_data')->nullable();

            $table->enum('status', [
                'pending',
                'approved',
                'rejected',
                'failed'
            ])->default('pending');

            $table->dateTime('reviewed_at')->nullable();

            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ai_book_imports');
    }
};
