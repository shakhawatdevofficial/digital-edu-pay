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
        Schema::create('dgp_settings', function (Blueprint $table) {
            $table->id();
            $table->string('base_url')->nullable()->default('https://api-uat.dgepay.net/dipon/v3');
            $table->string('client_id')->nullable()->default('6dfa6e6e66d040b68648afaa6a95979e');
            $table->string('client_secret_key')->nullable()->default('b6dc62fbfe887c52');
            $table->string('client_api_key')->nullable()->default('8d89041569146d8b15b1c39b79f5070');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dgp_settings');
    }
};
