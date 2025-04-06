<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany; // Import HasMany

/**
 * 
 *
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string $type
 * @property string|null $logo_path
 * @property string|null $main_image_path
 * @property string $address
 * @property string|null $about
 * @property string|null $latitude
 * @property string|null $longitude
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Program> $programs
 * @property-read int|null $programs_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Requirement> $requirements
 * @property-read int|null $requirements_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|School newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|School newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|School query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|School whereAbout($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|School whereAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|School whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|School whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|School whereLatitude($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|School whereLogoPath($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|School whereLongitude($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|School whereMainImagePath($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|School whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|School whereSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|School whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|School whereUpdatedAt($value)
 * @mixin \Eloquent
 */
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
