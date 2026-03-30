<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Laravel\Scout\Searchable;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use App\Models\CategoryAttribute;

class Asset extends Model implements HasMedia
{
    use HasFactory, SoftDeletes, LogsActivity, Searchable, InteractsWithMedia;

    protected $fillable = [
        'name',
        'asset_tag',
        'serial_number',
        'model',
        'manufacturer',
        'category_id',
        'stock_status_id',
        'vendor_id',
        'location_id',
        'assigned_to',
        'assigned_at',
        'purchase_date',
        'purchase_cost',
        'purchase_order_number',
        'purchase_requisition_number',
        'work_completion_certificate_number',
        'invoice_number',
        'warranty_expiry',
        'eol_date',
        'expected_lifespan',
        'notes',
        'qr_code_path',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'purchase_date'   => 'date',
        'warranty_expiry' => 'date',
        'eol_date'        => 'date',
        'assigned_at'     => 'datetime',
        'purchase_cost'   => 'decimal:2',
        'is_active'       => 'boolean',
    ];

    // ─── Activity Log ──────────────────────────────────────────────────────────

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->useLogName('asset');
    }

    // ─── Scout (Full-text Search) ──────────────────────────────────────────────

    public function toSearchableArray(): array
    {
        return [
            'id'            => $this->id,
            'name'          => $this->name,
            'asset_tag'     => $this->asset_tag,
            'serial_number' => $this->serial_number,
            'model'         => $this->model,
            'manufacturer'  => $this->manufacturer,
            'notes'         => $this->notes,
            'category'      => $this->category?->name,
            'status'        => $this->stockStatus?->name,
            'assigned_to'   => $this->assignedUser?->name,
            'location'      => $this->location?->name,
            'vendor'        => $this->vendor?->name,
        ];
    }

    // ─── Media Collections ─────────────────────────────────────────────────────

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('photos')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp']);

        $this->addMediaCollection('documents')
            ->acceptsMimeTypes(['application/pdf', 'image/jpeg', 'image/png']);
    }

    // ─── Relationships ─────────────────────────────────────────────────────────

    public function category(): BelongsTo
    {
        return $this->belongsTo(AssetCategory::class, 'category_id');
    }

    public function stockStatus(): BelongsTo
    {
        return $this->belongsTo(StockStatus::class, 'stock_status_id');
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function attributeValues(): HasMany
    {
        return $this->hasMany(AssetAttributeValue::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(AssetAssignment::class)->latest();
    }

    public function activeAssignment(): HasOne
    {
        return $this->hasOne(AssetAssignment::class)->where('status', 'active');
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(AssetTicket::class)->latest();
    }

    // ─── Scopes ────────────────────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeAssigned($query)
    {
        return $query->whereNotNull('assigned_to');
    }

    public function scopeUnassigned($query)
    {
        return $query->whereNull('assigned_to');
    }

    public function scopeByStatus($query, string $slug)
    {
        return $query->whereHas('stockStatus', fn ($q) => $q->where('slug', $slug));
    }

    public function scopeWarrantyExpiringSoon($query, int $days = 30)
    {
        return $query->whereBetween('warranty_expiry', [now(), now()->addDays($days)]);
    }

    // ─── Helpers ───────────────────────────────────────────────────────────────

    /**
     * Get a specific custom attribute value for this asset.
     */
    public function getCustomAttributeValue(string $slug): mixed
    {
        $attrValue = $this->attributeValues()
            ->whereHas('attribute', fn ($q) => $q->where('slug', $slug))
            ->first();

        return $attrValue?->casted_value;
    }

    /**
     * Sync all custom attribute values at once.
     * $data = ['attribute_id' => 'value', ...]
     */
    public function syncAttributeValues(array $data): void
{
    $attributes = CategoryAttribute::pluck('id', 'name')->toArray();

    foreach ($data as $key => $value) {

        $attributeId = is_numeric($key)
            ? $key
            : ($attributes[$key] ?? null);

        if (!$attributeId) {
            continue;
        }

        $this->attributeValues()->updateOrCreate(
            ['attribute_id' => $attributeId],
            ['value' => is_array($value) ? json_encode($value) : $value]
        );
    }
}

    public function isAssigned(): bool
    {
        return $this->assigned_to !== null;
    }

    public function isWarrantyExpired(): bool
    {
        return $this->warranty_expiry && $this->warranty_expiry->isPast();
    }
}
