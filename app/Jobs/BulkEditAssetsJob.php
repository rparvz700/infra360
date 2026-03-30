<?php

namespace App\Jobs;

use App\Models\Asset;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class BulkEditAssetsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 120;
    public int $tries   = 3;

    // Only these fields are allowed to be bulk-patched
    private const ALLOWED_FIELDS = [
        'stock_status_id',
        'location_id',
        'vendor_id',
        'assigned_to',
        'category_id',
    ];

    public function __construct(
        private array $ids,
        private array $fields,
        private int   $userId,
    ) {}

    public function handle(): void
    {
        // Strip any fields not in the allow-list
        $safe = array_intersect_key(
            $this->fields,
            array_flip(self::ALLOWED_FIELDS)
        );

        if (empty($safe)) return;

        $safe['updated_by'] = $this->userId;

        Asset::whereIn('id', $this->ids)->update($safe);
    }
}