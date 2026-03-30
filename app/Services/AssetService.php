<?php

namespace App\Services;

use App\Models\Asset;
use App\Models\AssetCategory;
use App\Models\StockStatus;
use Illuminate\Support\Str;

class AssetService
{
    /**
     * Create a new asset, sync attribute values, generate asset tag.
     */
    public function create(array $data, int $createdBy): Asset
    {
        $data['created_by'] = $createdBy;
        $data['updated_by'] = $createdBy;
        $data['asset_tag']  = $data['asset_tag'] ?? $this->generateAssetTag($data['category_id']);

        $attributes = $data['attributes'] ?? [];
        unset($data['attributes']);

        $asset = Asset::create($data);

        if ($attributes) {
            $asset->syncAttributeValues($attributes);
        }

        return $asset;
    }

    /**
     * Update asset and sync attribute values.
     */
    public function update(Asset $asset, array $data, int $updatedBy): Asset
    {
        $data['updated_by'] = $updatedBy;

        $attributes = $data['attributes'] ?? [];
        unset($data['attributes']);

        $asset->update($data);

        if ($attributes) {
            $asset->syncAttributeValues($attributes);
        }

        return $asset->fresh();
    }

    /**
     * Soft-delete an asset and clear its assignment.
     */
    public function delete(Asset $asset): void
    {
        // End any active assignment
        if ($asset->isAssigned()) {
            $asset->activeAssignment?->update([
                'status'      => 'returned',
                'returned_at' => now(),
            ]);
        }

        $asset->update(['assigned_to' => null, 'assigned_at' => null]);
        $asset->delete();
    }

    /**
     * Auto-generate an asset tag like "LAP-00042".
     */
    public function generateAssetTag(int $categoryId): string
    {
        $category = AssetCategory::find($categoryId);
        $prefix   = $category?->asset_tag_prefix ?? 'AST-';

        $last = Asset::withTrashed()
            ->where('asset_tag', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->value('asset_tag');

        $nextNumber = 1;
        if ($last) {
            $numeric = (int) ltrim(Str::after($last, $prefix), '0');
            $nextNumber = $numeric + 1;
        }

        return $prefix . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
    }
}
