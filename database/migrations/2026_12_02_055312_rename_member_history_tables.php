
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::rename(
            'member_grade_history',
            'member_grade_histories'
        );

        Schema::rename(
            'member_status_history',
            'member_status_histories'
        );
    }

    public function down(): void
    {
        Schema::rename(
            'member_status_histories',
            'member_status_history'
        );

        Schema::rename(
            'member_grade_histories',
            'member_grade_history'
        );
    }
};
