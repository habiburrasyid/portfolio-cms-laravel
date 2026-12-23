<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('experiences', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category');
            $table->string('year', 20);
            $table->string('organization');
            $table->text('description');
            $table->string('image_path')->nullable();
            $table->string('icon', 20)->default('🏆');
            $table->string('gradient')->default('linear-gradient(135deg, #9333ea, #7c3aed)');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('experiences');
    }
};