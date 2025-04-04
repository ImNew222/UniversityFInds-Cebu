<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo; // Import BelongsTo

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
