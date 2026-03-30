<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserAssetController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * List all assets assigned to the logged-in user.
     */
    public function index(Request $request): View
    {
        $assets = auth()->user()
            ->assignedAssets()
            ->with(['category', 'stockStatus', 'location'])
            ->when($request->search, fn ($q) =>
                $q->where(fn ($sq) =>
                    $sq->where('name', 'like', "%{$request->search}%")
                       ->orWhere('asset_tag', 'like', "%{$request->search}%")
                       ->orWhere('serial_number', 'like', "%{$request->search}%")
                )
            )
            ->paginate(15)
            ->withQueryString();

        return view('user.assets.index', compact('assets'));
    }

    /**
     * View details of a specific assigned asset.
     */
    public function show(Asset $asset): View
    {
        // Ensure the logged-in user is the one this asset is assigned to
        abort_if($asset->assigned_to !== auth()->id(), 403, 'This asset is not assigned to you.');

        $asset->load([
            'category.attributes',
            'attributeValues.attribute',
            'stockStatus',
            'location',
            'tickets' => fn ($q) => $q->latest()->limit(10),
        ]);

        return view('user.assets.show', compact('asset'));
    }
}
