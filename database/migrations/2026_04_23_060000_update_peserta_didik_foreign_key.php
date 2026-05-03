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
        // Drop existing foreign key constraint
        Schema::table('peserta_didik', function (Blueprint $table) {
            $table->dropForeign(['id_club']);
        });

        // Add new foreign key constraint with cascade on delete
        Schema::table('peserta_didik', function (Blueprint $table) {
            $table->foreign('id_club')
                  ->references('id')
                  ->on('clubs')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop the cascade foreign key
        Schema::table('peserta_didik', function (Blueprint $table) {
            $table->dropForeign(['id_club']);
        });

        // Restore original foreign key
        Schema::table('peserta_didik', function (Blueprint $table) {
            $table->foreign('id_club')
                  ->references('id')
                  ->on('clubs');
        });
    }
};