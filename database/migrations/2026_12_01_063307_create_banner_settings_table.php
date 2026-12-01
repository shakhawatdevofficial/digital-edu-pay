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
        Schema::create('banner_settings', function (Blueprint $table) {
            $table->id();
            $table->string('badge_text')->nullable();
            $table->string('title_prefix')->default('Digital Edu');
            $table->string('title_highlight')->default('Pay');
            $table->string('subtitle')->nullable();
            $table->text('description')->nullable();
            $table->json('highlights')->nullable();
            $table->string('primary_btn_text')->default('Get Started Free');
            $table->string('primary_btn_url')->default('#packages');
            $table->string('secondary_btn_text')->default('Watch Demo');
            $table->string('secondary_btn_url')->default('#how-it-works');
            $table->string('banner_image')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banner_settings');
    }
};
