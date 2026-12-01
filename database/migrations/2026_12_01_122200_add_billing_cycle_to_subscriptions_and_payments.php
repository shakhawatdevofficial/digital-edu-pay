<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->string('billing_cycle')->default('monthly')->after('student_range');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->string('billing_cycle')->default('monthly')->after('student_range');
        });
    }

    public function down(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->dropColumn('billing_cycle');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn('billing_cycle');
        });
    }
};
