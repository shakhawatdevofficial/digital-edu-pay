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
        Schema::table('how_it_works', function (Blueprint $table) {
            $table->string('icon')->default('monitor')->after('step_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('how_it_works', function (Blueprint $table) {
            $table->dropColumn('icon');
        });
    }
};
