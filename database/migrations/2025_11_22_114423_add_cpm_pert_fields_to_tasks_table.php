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
            // CPM PERT fields (akan diisi setelah perhitungan CPM PERT)
            $table->integer('LS')->nullable()->after('priority_level'); // Latest Start
            $table->integer('ES')->nullable()->after('LS'); // Earliest Start
            $table->integer('LF')->nullable()->after('ES'); // Latest Finish
            $table->integer('EF')->nullable()->after('LF'); // Earliest Finish
            $table->integer('slack')->nullable()->after('EF'); // Slack time
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropColumn(['LS', 'ES', 'LF', 'EF', 'slack']);
        });
    }
};
