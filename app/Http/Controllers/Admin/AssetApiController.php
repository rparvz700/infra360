<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AssetResource;
use App\Models\Asset;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AssetApiController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    /**
     * GET /api/assets
     * Returns paginated asset list (admin/technician only).
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Asset::class);

        $assets = Asset::with(['category', 'stockStatus', 'assignedUser', 'location'])
            ->when($request->search, fn ($q) =>
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('asset_tag', 'like', "%{$request->search}%")
                  ->orWhere('serial_number', 'like', "%{$request->search}%")
            )
            ->when($request->category_id, fn ($q) => $q->where('category_id', $request->category_id))
            ->when($request->status_id,   fn ($q) => $q->where('stock_status_id', $request->status_id))
            ->paginate($request->per_page ?? 20);

        return AssetResource::collection($assets);
    }

    /**
     * GET /api/assets/{asset}
     */
    public function show(Asset $asset): AssetResource
    {
        $this->authorize('view', $asset);

        $asset->load(['category.attributes', 'attributeValues.attribute', 'stockStatus', 'vendor', 'location', 'assignedUser']);

        return new AssetResource($asset);
    }

    /**
     * GET /api/users/{user}/assets
     * Returns all assets assigned to a specific user.
     * Accessible by the user themselves or admins.
     */
    public function userAssets(Request $request, \App\Models\User $user): AnonymousResourceCollection
    {
        abort_if(
            auth()->id() !== $user->id && ! auth()->user()->isAdmin(),
            403,
            'Unauthorized.'
        );

        $assets = $user->assignedAssets()
            ->with(['category', 'stockStatus', 'location'])
            ->paginate(20);

        return AssetResource::collection($assets);
    }
}
