<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Shade extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'variant_id',
        'shade_name',
        'hex',
        'lab_L',
        'lab_a',
        'lab_b',
        'undertone',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'lab_L' => 'float',
        'lab_a' => 'float',
        'lab_b' => 'float',
    ];

    /**
     * Get the variant that owns the shade.
     */
    public function variant(): BelongsTo
    {
        return $this->belongsTo(Variant::class);
    }
}
