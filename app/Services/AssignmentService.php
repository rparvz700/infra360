<?php

namespace App\Services;

use App\Models\Asset;
use App\Models\AssetAssignment;
use App\Models\StockStatus;

class AssignmentService
{
    /**
     * Assign an asset to a user.
     */
    public function assign(Asset $asset, int $userId, int $assignedBy, ?string $notes = null): AssetAssignment
    {
        abort_if($asset->isAssigned(), 409, 'Asset is already assigned.');

        $assignment = AssetAssignment::create([
            'asset_id'    => $asset->id,
            'user_id'     => $userId,
            'assigned_by' => $assignedBy,
            'assigned_at' => now(),
            'status'      => 'active',
            'notes'       => $notes,
        ]);

        $asset->update([
            'assigned_to' => $userId,
            'assigned_at' => now(),
            'stock_status_id' => StockStatus::where('slug', StockStatus::USER_END)->value('id') ?? $asset->stock_status_id,
        ]);

        return $assignment;
    }

    /**
     * Return an asset (end active assignment).
     */
    public function return(Asset $asset, int $receivedBy, ?string $notes = null): void
    {
        abort_unless($asset->isAssigned(), 409, 'Asset is not currently assigned.');

        $asset->activeAssignment?->update([
            'status'               => 'returned',
            'returned_at'          => now(),
            'returned_received_by' => $receivedBy,
            'notes'                => $notes,
        ]);

        $asset->update([
            'assigned_to'    => null,
            'assigned_at'    => null,
            'stock_status_id' => StockStatus::where('slug', StockStatus::REUSE_STOCK)->value('id') ?? $asset->stock_status_id,
        ]);
    }

    /**
     * Transfer asset to another user in a single atomic operation.
     */
    public function transfer(Asset $asset, int $newUserId, int $doneBy, ?string $notes = null): AssetAssignment
    {
        $this->return($asset, $doneBy, $notes ? "Transferred: {$notes}" : 'Transferred to new user.');

        return $this->assign($asset, $newUserId, $doneBy, $notes);
    }
}
