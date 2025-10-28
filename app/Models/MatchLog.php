<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MatchLog extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'matches_log';

    /**
     * Indicates if the model should use timestamps.
     *
     * @var bool
     */
    const UPDATED_AT = null;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'session_id',
        'user_ip',
        'detected_lab_L',
        'detected_lab_a',
        'detected_lab_b',
        'best_variant_id',
        'best_deltaE',
        'json_candidates',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'detected_lab_L' => 'float',
        'detected_lab_a' => 'float',
        'detected_lab_b' => 'float',
        'best_deltaE' => 'float',
        'json_candidates' => 'array',
    ];

    /**
     * Get the variant that is the best match.
     */
    public function bestVariant(): BelongsTo
    {
        return $this->belongsTo(Variant::class, 'best_variant_id');
    }

    /**
     * Alias for bestVariant relationship.
     */
    public function variant(): BelongsTo
    {
        return $this->belongsTo(Variant::class, 'best_variant_id');
    }
}
