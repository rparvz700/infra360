<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssetAttributeValue extends Model
{
    use HasFactory;

    protected $fillable = [
        'asset_id',
        'attribute_id',
        'value',
    ];

    // ─── Relationships ─────────────────────────────────────────────────────────

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    public function attribute(): BelongsTo
    {
        return $this->belongsTo(CategoryAttribute::class, 'attribute_id');
    }

    // ─── Accessors ─────────────────────────────────────────────────────────────

    /**
     * Returns the value cast to its proper type via the parent attribute definition.
     */
    public function getCastedValueAttribute(): mixed
    {
        return $this->attribute?->castValue($this->value);
    }
}
