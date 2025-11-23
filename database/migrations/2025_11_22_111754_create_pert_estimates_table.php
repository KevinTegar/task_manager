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
        Schema::create('pert_estimates', function (Blueprint $table) {
            $table->id('pert_id');
            $table->integer('optimistic')->default(0); // Optimistic estimate (days)
            $table->integer('most_likely')->default(0); // Most likely estimate (days)
            $table->integer('pessimistic')->default(0); // Pessimistic estimate (days)
            $table->integer('expected_time')->nullable(); // Calculated expected time (days)
            $table->unsignedBigInteger('tasks_id');
            
            // Foreign key
            $table->foreign('tasks_id')->references('task_id')->on('tasks')->onDelete('cascade');
            
            $table->timestamps();
            
            // Ensure one-to-one relationship
            $table->unique('tasks_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pert_estimates');
    }
};
