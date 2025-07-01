<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany; // Import the relationship type

class Course extends Model
{
    use HasFactory;

    // Allow mass assignment for these fields when seeding/creating
    protected $fillable = ['name', 'description'];

    /**
     * The skills associated with this course.
     * Defines the many-to-many relationship.
     */
    public function skills(): BelongsToMany
    {
        // Laravel assumes table name 'course_skill' based on alphabetical order of model names.
        return $this->belongsToMany(Skill::class, 'course_skill');
    }
}
