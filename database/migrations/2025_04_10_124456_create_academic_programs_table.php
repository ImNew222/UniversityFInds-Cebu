<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // database/migrations/YYYY_MM_DD_HHMMSS_create_academic_programs_table.php
    public function up(): void
    {
        // Use the new table name 'academic_programs'
        Schema::create('academic_programs', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // Program/Course name
            $table->text('description')->nullable(); // "Why this matches" text
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academic_programs');
    } // Use the new table name
};
