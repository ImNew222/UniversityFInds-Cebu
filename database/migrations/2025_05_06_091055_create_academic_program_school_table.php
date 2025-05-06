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
        // It's good practice to name pivot tables with singular model names,
        // in alphabetical order.
        Schema::create('academic_program_school', function (Blueprint $table) {
            // $table->id(); // A primary key for the pivot table itself is optional.
                            // If you don't need to reference pivot table rows directly, you can omit it.

            // Foreign key for the academic_programs table
            $table->foreignId('academic_program_id')
                  ->constrained('academic_programs') // Assumes your academic programs table is named 'academic_programs'
                  ->onDelete('cascade'); // If an academic program is deleted, its links to schools are also deleted.

            // Foreign key for the schools table
            $table->foreignId('school_id')
                  ->constrained('schools') // Assumes your schools table is named 'schools'
                  ->onDelete('cascade'); // If a school is deleted, its links to programs are also deleted.

            // Define a composite primary key to ensure each academic_program_id and school_id pair is unique.
            // This prevents duplicate entries (e.g., linking the same program to the same school multiple times).
            $table->primary(['academic_program_id', 'school_id']);

            // $table->timestamps(); // Optional: if you want to track when a program was associated with a school.
                                  // Usually not needed for a simple pivot table.
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('academic_program_school');
    }
};
