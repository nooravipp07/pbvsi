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
        Schema::create('club_pelatih', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_club')->constrained('clubs')->onDelete('cascade');
            $table->string('nama_pelatih', 100);
            $table->tinyInteger('urutan');
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('club_pelatih');
    }
};
