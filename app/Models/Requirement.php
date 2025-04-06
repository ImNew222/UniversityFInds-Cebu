<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo; // Import BelongsTo

/**
 * 
 *
 * @property int $id
 * @property int $school_id
 * @property string $name
 * @property string|null $icon_class
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\School $school
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Requirement newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Requirement newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Requirement query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Requirement whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Requirement whereIconClass($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Requirement whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Requirement whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Requirement whereSchoolId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Requirement whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Requirement extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_id', //important
        'name',
        'icon_class',
    ];

    /**
     * Get the school that owns the requirement.
     */
    public function school(): BelongsTo // Type hint the return
    {
        return $this->belongsTo(School::class);
    }
}
