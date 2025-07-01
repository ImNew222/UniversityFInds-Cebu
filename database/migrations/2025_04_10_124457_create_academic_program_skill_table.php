<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // database/migrations/YYYY_MM_DD_HHMMSS_create_academic_program_skill_table.php
    public function up(): void
    {
        // Use the new pivot table name 'academic_program_skill'
        Schema::create('academic_program_skill', function (Blueprint $table) {
            $table->id();
            // Use the new foreign key name 'academic_program_id' and ensure it links to 'academic_programs' table
            $table->foreignId('academic_program_id')->constrained('academic_programs')->onDelete('cascade');
            $table->foreignId('skill_id')->constrained()->onDelete('cascade'); // Links to 'skills'
            $table->unique(['academic_program_id', 'skill_id']); // Unique constraint with new column name
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academic_program_skill');
    } // Use the new pivot table name
};
