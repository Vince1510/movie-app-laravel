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
        Schema::table('movies', function (Blueprint $table) {
            /**
             * [CRITERIUM: SCHAKELEN VAN STATUS MET BUTTON]
             * Boolean veld dat aangeeft of een film actief of inactief is.
             * Deze status wordt geschakeld via een POST-request naar een aparte
             * toggleActive action in de controller. Standaard inactief (false).
             */
            $table->boolean('is_active')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('movies', function (Blueprint $table) {
            $table->dropColumn('is_active');
        });
    }
};
