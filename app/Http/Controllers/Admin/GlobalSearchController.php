<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Models\AssetCategory;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GlobalSearchController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Full search results page
     */
    public function index(Request $request): View
    {
        $query = $request->get('q', '');
        $results = [];

        if (strlen($query) >= 2) {
            $results = $this->runSearch($query, perGroup: 10, fullPage: true);
        }

        return view('admin.search.index', compact('query', 'results'));
    }

    /**
     * Quick search for Ctrl+K modal
     */
    public function quick(Request $request): JsonResponse
    {
        $query = $request->get('q', '');

        if (strlen($query) < 2) {
            return response()->json(['results' => []]);
        }

        $results = $this->runSearch($query, perGroup: 5, fullPage: false);

        return response()->json([
            'query' => $query,
            'results' => $results
        ]);
    }

    /**
     * Core search logic
     */
    private function runSearch(string $query, int $perGroup, bool $fullPage): array
    {
        $user = auth()->user();
        $isAdmin = $user->isAdmin() || $user->isTechnician();

        $results = [];

        /*
        |--------------------------------------------------------------------------
        | Assets
        |--------------------------------------------------------------------------
        */

        $assetsQuery = Asset::with(['category', 'stockStatus', 'assignedUser', 'location'])
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('asset_tag', 'like', "%{$query}%")
                  ->orWhere('serial_number', 'like', "%{$query}%")
                  ->orWhere('model', 'like', "%{$query}%")
                  ->orWhere('manufacturer', 'like', "%{$query}%")
                  ->orWhere('purchase_requisition_number', 'like', "%{$query}%")
                  ->orWhere('work_completion_certificate_number', 'like', "%{$query}%")
                  ->orWhere('purchase_order_number', 'like', "%{$query}%");
            })
            ->when(! $isAdmin, fn ($q) =>
                $q->where('assigned_to', auth()->id())
            )
            ->limit($perGroup);

        $assets = $assetsQuery->get();

        $results['assets'] = $fullPage
            ? $assets
            : $assets->map(fn ($a) => [
                'type'     => 'asset',
                'id'       => $a->id,
                'label'    => $a->name,
                'sublabel' => $a->asset_tag . ' · ' . ($a->category->name ?? ''),
                'badge'    => $a->stockStatus?->name,
                'color'    => $a->stockStatus?->color,
                'url'      => route('admin.assets.show', $a->id),
            ]);

        /*
        |--------------------------------------------------------------------------
        | Admin-only searches
        |--------------------------------------------------------------------------
        */

        if ($isAdmin) {

            /*
            | Users
            */

            $usersQuery = User::where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('email', 'like', "%{$query}%")
                  ->orWhere('department', 'like', "%{$query}%");
            })
            ->limit($perGroup);

            $users = $usersQuery->get();

            $results['users'] = $fullPage
                ? $users
                : $users->map(fn ($u) => [
                    'type'     => 'user',
                    'id'       => $u->id,
                    'label'    => $u->name,
                    'sublabel' => $u->email . ' · ' . $u->department,
                    'url'      => route('admin.users.show', $u->id),
                ]);


            /*
            | Categories
            */

            $categoriesQuery = AssetCategory::where('name', 'like', "%{$query}%")
                ->limit($perGroup);

            $categories = $categoriesQuery->get();

            $results['categories'] = $fullPage
                ? $categories
                : $categories->map(fn ($c) => [
                    'type'     => 'category',
                    'id'       => $c->id,
                    'label'    => $c->name,
                    'sublabel' => $c->full_path,
                    'url'      => route('admin.asset-categories.show', $c->id),
                ]);


            /*
            | Vendors
            */

            $vendorsQuery = Vendor::where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('contact_person', 'like', "%{$query}%");
            })
            ->limit($perGroup);

            $vendors = $vendorsQuery->get();

            $results['vendors'] = $fullPage
                ? $vendors
                : $vendors->map(fn ($v) => [
                    'type'     => 'vendor',
                    'id'       => $v->id,
                    'label'    => $v->name,
                    'sublabel' => $v->contact_person,
                    'url'      => route('admin.vendors.show', $v->id),
                ]);
        }

        return $results;
    }
}