<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class StockStatus extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'name',
        'slug',
        'color',
        'icon',
        'description',
        'is_system',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_system' => 'boolean',
        'is_active' => 'boolean',
    ];

    // System slug constants — these match the seeder
    const NEW_STOCK   = 'new-stock';
    const USER_END    = 'user-end';
    const VENDOR_END  = 'vendor-end';
    const REUSE_STOCK = 'reuse-stock';
    const REPAIR      = 'repair-stock';

    // ─── Activity Log ──────────────────────────────────────────────────────────

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->useLogName('stock_status');
    }

    // ─── Relationships ─────────────────────────────────────────────────────────

    public function assets(): HasMany
    {
        return $this->hasMany(Asset::class);
    }

    // ─── Scopes ────────────────────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    // ─── Helpers ───────────────────────────────────────────────────────────────

    /**
     * Prevent deletion of system statuses.
     */
    public function isDeletable(): bool
    {
        return ! $this->is_system;
    }
}
