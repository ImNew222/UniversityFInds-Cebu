<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany; // Make sure this is imported

class Skill extends Model
{
    use HasFactory;

    // Allow these fields to be mass-assigned (useful for seeding)
    protected $fillable = ['name', 'slug', 'icon_path'];

    /**
     * The academic programs that are associated with this skill.
     */
    public function academicPrograms(): BelongsToMany
    {
        // Link to the AcademicProgram model via the 'academic_program_skill' pivot table
        return $this->belongsToMany(AcademicProgram::class, 'academic_program_skill');
    }
}
