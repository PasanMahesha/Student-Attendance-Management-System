<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Duplicate students (same name and email) must be removed before this runs.
     */
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->unique(['name', 'email']);
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropUnique(['name', 'email']);
        });
    }
};
