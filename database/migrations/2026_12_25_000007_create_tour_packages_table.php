<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tour_packages', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('destination');
            $table->unsignedInteger('duration_days')->default(1);
            $table->decimal('price', 12, 2)->default(0);
            $table->text('summary')->nullable();
            $table->longText('description');
            $table->string('cover_image')->nullable();
            $table->string('cover_alt')->nullable();
            $table->string('academic_companion')->nullable();
            $table->boolean('is_published')->default(false)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tour_packages');
    }
};
