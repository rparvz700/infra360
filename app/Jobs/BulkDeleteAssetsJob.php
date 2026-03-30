<?php

namespace App\Jobs;

use App\Models\Asset;
use App\Services\AssetService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class BulkDeleteAssetsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 120;
    public int $tries   = 1;

    public function __construct(
        private array $ids,
        private bool  $force,
        private int   $userId,
    ) {}

    public function handle(AssetService $assetService): void
    {
        $assets = Asset::whereIn('id', $this->ids)->get();

        foreach ($assets as $asset) {
            if ($this->force) {
                // Hard delete — skip service so we bypass soft-delete
                $asset->forceDelete();
            } else {
                $assetService->delete($asset);
            }
        }
    }
}