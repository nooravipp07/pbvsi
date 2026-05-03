<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kta_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->boolean('is_active')->default(false)->index();
            $table->string('paper_width_mm')->default('85.6');
            $table->string('paper_height_mm')->default('54');
            $table->json('front')->nullable(); // { bg_path, elements: [] }
            $table->json('back')->nullable();  // { bg_path, elements: [] }
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kta_templates');
    }
};

