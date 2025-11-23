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
        Schema::table('tasks', function (Blueprint $table) {
            // Timing fields
            $table->dateTime('start_time')->nullable()->after('slack'); // Planned start time
            $table->dateTime('end_time')->nullable()->after('start_time'); // Planned end time
            $table->dateTime('actual_start_time')->nullable()->after('end_time'); // Actual start time
            $table->dateTime('actual_end_time')->nullable()->after('actual_start_time'); // Actual end time
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropColumn(['start_time', 'end_time', 'actual_start_time', 'actual_end_time']);
        });
    }
};
