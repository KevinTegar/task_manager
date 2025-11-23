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
            // Hapus foreign key untuk predecessor dulu
            if (Schema::hasColumn('tasks', 'predecessor_task_id')) {
                $table->dropForeign(['predecessor_task_id']);
            }
            
            // Hapus kolom CPM PERT
            $columnsToDrop = [
                'predecessor_task_id',
                'duration',
                'earliest_start',
                'latest_start',
                'earliest_finish',
                'latest_finish',
                'float_time',
                'is_critical',
                'task_priority' // Hapus task_priority, keep priority_level
            ];
            
            foreach ($columnsToDrop as $column) {
                if (Schema::hasColumn('tasks', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            // Restore task_priority
            $table->string('task_priority')->nullable()->after('assigned_to');
            
            // Restore CPM PERT fields
            $table->unsignedBigInteger('predecessor_task_id')->nullable()->after('priority_level');
            $table->integer('duration')->nullable()->after('predecessor_task_id');
            $table->date('earliest_start')->nullable()->after('duration');
            $table->date('latest_start')->nullable()->after('earliest_start');
            $table->date('earliest_finish')->nullable()->after('latest_start');
            $table->date('latest_finish')->nullable()->after('earliest_finish');
            $table->integer('float_time')->nullable()->after('latest_finish');
            $table->boolean('is_critical')->default(false)->after('float_time');
            
            // Foreign key untuk predecessor
            $table->foreign('predecessor_task_id')->references('task_id')->on('tasks')->onDelete('set null');
        });
    }
};
