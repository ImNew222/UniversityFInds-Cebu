<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany; // Make sure HasMany is imported

class School extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'type', 'logo_path', 'main_image_path',
        'address', 'about', 'latitude', 'longitude',
    ];

    /**
     * The academic programs (general catalog) offered by this school,
     * linked via the academic_program_school pivot table.
     */
    public function academicPrograms(): BelongsToMany
    {
        return $this->belongsToMany(AcademicProgram::class, 'academic_program_school');
    }

    /**
     * Get the specific program offerings listed for this school
     * from the 'programs' table.
     *
     * This assumes you have an App\Models\Program model for your 'programs' table.
     */
    public function programs(): HasMany // <-- ADD OR CORRECT THIS METHOD
    {
        // This defines a one-to-many relationship.
        // It assumes your 'programs' table has a 'school_id' foreign key.
        // It also assumes you have a model named 'Program' (App\Models\Program)
        // for your 'programs' table. If your model has a different name, use that.
        return $this->hasMany(\App\Models\Program::class);
    }

    /**
     * Get the requirements for the school.
     * This also assumes an App\Models\Requirement model.
     */
    public function requirements(): HasMany
    {
        return $this->hasMany(\App\Models\Requirement::class);
    }

    // Optional: For using slug in routes instead of ID
    public function getRouteKeyName()
    {
        return 'slug';
    }
}
