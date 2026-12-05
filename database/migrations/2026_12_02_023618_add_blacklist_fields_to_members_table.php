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
        Schema::table('members', function (Blueprint $table) {
            $table->dateTime('blacklisted_at')->nullable();

            $table->text('blacklist_reason')->nullable();

            $table->dateTime('reactivated_at')->nullable();

            $table->foreignId('reactivated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->dropConstrainedForeignId('reactivated_by');

            $table->dropColumn([
                'blacklisted_at',
                'blacklist_reason',
                'reactivated_at',
            ]);
        });
    }
};
