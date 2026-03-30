<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class AssetTicket extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'asset_id',
        'user_id',
        'external_ticket_id',
        'ticket_number',
        'title',
        'description',
        'status',
        'priority',
        'external_data',
        'last_synced_at',
    ];

    protected $casts = [
        'external_data'  => 'array',
        'last_synced_at' => 'datetime',
    ];

    // ─── Activity Log ──────────────────────────────────────────────────────────

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['status', 'priority', 'title'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->useLogName('asset_ticket');
    }

    // ─── Relationships ─────────────────────────────────────────────────────────

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // ─── Scopes ────────────────────────────────────────────────────────────────

    public function scopeOpen($query)
    {
        return $query->where('status', 'open');
    }

    public function scopeNeedsSync($query, int $minutesOld = 15)
    {
        return $query->where(function ($q) use ($minutesOld) {
            $q->whereNull('last_synced_at')
              ->orWhere('last_synced_at', '<', now()->subMinutes($minutesOld));
        })->whereNotIn('status', ['closed', 'resolved']);
    }

    // ─── Helpers ───────────────────────────────────────────────────────────────

    public function getStatusBadgeColorAttribute(): string
    {
        return match ($this->status) {
            'open'        => 'blue',
            'in_progress' => 'yellow',
            'resolved'    => 'green',
            'closed'      => 'gray',
            default       => 'gray',
        };
    }
}
