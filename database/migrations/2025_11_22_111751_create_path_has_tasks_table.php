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
        Schema::create('path_has_tasks', function (Blueprint $table) {
            $table->unsignedBigInteger('path_idpath');
            $table->unsignedBigInteger('tasks_task_id');
            $table->integer('no_urut'); // Sequence number within the path
            
            // Composite primary key
            $table->primary(['path_idpath', 'tasks_task_id'], 'path_has_tasks_primary');
            
            // Foreign keys
            $table->foreign('path_idpath')->references('idpath')->on('path')->onDelete('cascade');
            $table->foreign('tasks_task_id')->references('task_id')->on('tasks')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('path_has_tasks');
    }
};
