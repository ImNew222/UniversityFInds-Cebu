<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo; // Import BelongsTo

class Program extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_id',
        'name',
        'icon_class',
        'description',
    ];

    /**
     * Get the school that owns the program.
     */
    public function school(): BelongsTo // Type hint the return
    {
        return $this->belongsTo(School::class);
    }
}
