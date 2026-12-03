<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['users', 'school_classes', 'student_groups', 'students'] as $tableName) {
            if (! Schema::hasColumn($tableName, 'institution_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->foreignId('institution_id')->nullable()->constrained('institutions')->nullOnDelete();
                });
            }
        }
    }

    public function down(): void
    {
        foreach (['students', 'student_groups', 'school_classes', 'users'] as $tableName) {
            if (Schema::hasColumn($tableName, 'institution_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropConstrainedForeignId('institution_id');
                });
            }
        }
    }
};
