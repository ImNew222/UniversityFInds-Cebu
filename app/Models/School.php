<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany; // Import HasMany

class School extends Model
{
    use HasFactory;

    // Allow mass assignment for these fields (useful for admin panel later)
    protected $fillable = [
        'name',
        'slug',
        'type',
        'logo_path',
        'main_image_path',
        'address',
        'about',
        'latitude',
        'longitude',
    ];

    /**
     * Get the programs for the school.
     */
    public function programs(): HasMany // Type hint the return
    {
        return $this->hasMany(Program::class);
    }

    /**
     * Get the requirements for the school.
     */
    public function requirements(): HasMany // Type hint the return
    {
        return $this->hasMany(Requirement::class);
    }

    // Optional: For using slug in routes instead of ID
    public function getRouteKeyName()
    {
        return 'slug';
    }
}
