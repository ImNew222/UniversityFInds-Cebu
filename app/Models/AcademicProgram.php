<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class AcademicProgram extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description']; // Assuming these are your fillable fields

    /**
     * The skills associated with this academic program.
     */
    public function skills(): BelongsToMany
    {
        // Assumes your pivot table for skills is 'academic_program_skill'
        return $this->belongsToMany(Skill::class, 'academic_program_skill');
    }

    /**
     * The schools that offer this academic program.
     */
    public function schools(): BelongsToMany
    {
        // This uses the 'academic_program_school' pivot table we just created.
        // Laravel will assume the foreign keys in the pivot table are
        // 'academic_program_id' and 'school_id' based on the model names.
        return $this->belongsToMany(School::class, 'academic_program_school');
    }
}
?>