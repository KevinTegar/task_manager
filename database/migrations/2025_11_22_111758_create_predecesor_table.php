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
        Schema::create('predecesor', function (Blueprint $table) {
            $table->unsignedBigInteger('task_id'); // Dependent task
            $table->unsignedBigInteger('predecesor_id'); // Task that must precede
            $table->integer('no_urut')->nullable(); // Sequence number if multiple predecessors
            
            // Composite primary key
            $table->primary(['task_id', 'predecesor_id'], 'predecesor_primary');
            
            // Foreign keys - both reference tasks table
            $table->foreign('task_id')->references('task_id')->on('tasks')->onDelete('cascade');
            $table->foreign('predecesor_id')->references('task_id')->on('tasks')->onDelete('cascade');
            
            // Note: Self-reference prevention should be handled in application logic
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('predecesor');
    }
};
