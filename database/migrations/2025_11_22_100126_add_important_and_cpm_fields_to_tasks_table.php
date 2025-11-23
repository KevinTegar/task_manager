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
            // Priority: important/not important
            $table->boolean('is_important')->default(false)->after('task_priority');
            $table->string('priority_level')->nullable()->after('is_important'); // 'high', 'medium', 'low' (hanya jika is_important = true)
            
            // CPM PERT fields
            $table->unsignedBigInteger('predecessor_task_id')->nullable()->after('priority_level'); // Task yang harus selesai sebelum task ini
            $table->integer('duration')->nullable()->after('predecessor_task_id'); // Durasi dalam hari
            $table->date('earliest_start')->nullable()->after('duration'); // ES
            $table->date('latest_start')->nullable()->after('earliest_start'); // LS
            $table->date('earliest_finish')->nullable()->after('latest_start'); // EF
            $table->date('latest_finish')->nullable()->after('earliest_finish'); // LF
            $table->integer('float_time')->nullable()->after('latest_finish'); // Slack time
            $table->boolean('is_critical')->default(false)->after('float_time'); // Critical path
            
            // Foreign key untuk predecessor
            $table->foreign('predecessor_task_id')->references('task_id')->on('tasks')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropForeign(['predecessor_task_id']);
            $table->dropColumn([
                'is_important',
                'priority_level',
                'predecessor_task_id',
                'duration',
                'earliest_start',
                'latest_start',
                'earliest_finish',
                'latest_finish',
                'float_time',
                'is_critical'
            ]);
        });
    }
};
