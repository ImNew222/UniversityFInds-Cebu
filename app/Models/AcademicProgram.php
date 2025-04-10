<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany; // Make sure this is imported

class AcademicProgram extends Model
{
    use HasFactory;

    // Define the table name explicitly if it doesn't follow Laravel's convention
    // (Laravel usually guesses 'academic_programs' correctly from 'AcademicProgram')
    // protected $table = 'academic_programs'; // Usually not needed

    // Allow these fields to be mass-assigned (useful for seeding)
    protected $fillable = ['name', 'description'];

    /**
     * The skills that are associated with this academic program.
     */
    public function skills(): BelongsToMany
    {
        // Link to the Skill model via the 'academic_program_skill' pivot table
        return $this->belongsToMany(Skill::class, 'academic_program_skill');
    }
}