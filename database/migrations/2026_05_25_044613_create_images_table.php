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
        Schema::create('images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gallery_id')
                ->nullable()
                ->constrained()
                ->onDelete('cascade');
            $table->foreignId('cms_id')
                ->nullable()
                ->constrained()
                ->OnDelete('cascade');
            $table->foreignId('special_id')
                ->nullable()
                ->constrained()
                ->onDelete('cascade');
            $table->foreignId('games_id')
                ->nullable()
                ->constrained()
                ->onDelete('cascade');
            $table->foreignId('about_id')
                ->nullable()
                ->constrained()
                ->onDelete('cascade');
            $table->foreignId('coaches_id')
                ->nullable()
                ->constrained()
                ->onDelete('cascade');
            $table->foreignId('coaching_program_id')
                ->nullable()
                ->constrained()
                ->onDelete('cascade');
            $table->string('image')
                ->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gallery_images');
    }
};
