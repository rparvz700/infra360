<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class CategoryAttribute extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'type',
        'options',
        'unit',
        'default_value',
        'is_required',
        'is_searchable',
        'show_in_list',
        'sort_order',
    ];

    protected $casts = [
        'options'       => 'array',
        'is_required'   => 'boolean',
        'is_searchable' => 'boolean',
        'show_in_list'  => 'boolean',
    ];

    // Available attribute types
    const TYPES = [
        'text'        => 'Text',
        'number'      => 'Number',
        'date'        => 'Date',
        'datetime'    => 'Date & Time',
        'boolean'     => 'Yes / No',
        'select'      => 'Dropdown',
        'multiselect' => 'Multi-select',
        'url'         => 'URL',
        'email'       => 'Email',
        'textarea'    => 'Textarea',
    ];

    // ─── Activity Log ──────────────────────────────────────────────────────────

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->useLogName('category_attribute');
    }

    // ─── Relationships ─────────────────────────────────────────────────────────

    public function category(): BelongsTo
    {
        return $this->belongsTo(AssetCategory::class, 'category_id');
    }

    public function values(): HasMany
    {
        return $this->hasMany(AssetAttributeValue::class, 'attribute_id');
    }

    // ─── Helpers ───────────────────────────────────────────────────────────────

    public function isSelectType(): bool
    {
        return in_array($this->type, ['select', 'multiselect']);
    }

    /**
     * Cast a raw stored value to the correct PHP type for display/logic.
     */
    public function castValue(mixed $raw): mixed
    {
        return match ($this->type) {
            'number'   => is_numeric($raw) ? $raw + 0 : $raw,
            'boolean'  => filter_var($raw, FILTER_VALIDATE_BOOLEAN),
            'multiselect' => is_string($raw) ? json_decode($raw, true) : $raw,
            default    => $raw,
        };
    }

    // ─── Lifecycle ─────────────────────────────────────────────────────────────

    protected static function booted(): void
    {
        static::creating(function (CategoryAttribute $attr) {
            if (empty($attr->slug)) {
                $attr->slug = \Str::slug($attr->name, '_');
            }
        });
    }
}
