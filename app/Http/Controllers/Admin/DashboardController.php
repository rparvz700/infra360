<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Models\AssetAssignment;
use App\Models\AssetCategory;
use App\Models\StockStatus;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Spatie\Activitylog\Models\Activity;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:super-admin|it-admin|it-technician']);
    }

    public function index(): View
    {
        // ── Asset counts by stock status ────────────────────────────────────
        $statusCounts = StockStatus::withCount('assets')
            ->active()
            ->get()
            ->map(fn ($s) => [
                'name'  => $s->name,
                'count' => $s->assets_count,
                'color' => $s->color,
                'slug'  => $s->slug,
            ]);

        // ── Asset counts by category (top 8) ────────────────────────────────
        $categoryCounts = AssetCategory::withCount('assets')
            ->active()
            ->orderByDesc('assets_count')
            ->limit(8)
            ->get();

        // ── Summary stats ───────────────────────────────────────────────────
        $stats = [
            'total_assets'      => Asset::count(),
            'assigned_assets'   => Asset::assigned()->count(),
            'unassigned_assets' => Asset::unassigned()->count(),
            'total_users'       => User::active()->count(),
            'warranty_expiring' => Asset::warrantyExpiringSoon(30)->count(),
        ];

        // ── Recent assignments (last 10) ─────────────────────────────────────
        $recentAssignments = AssetAssignment::with(['asset', 'user', 'assignedBy'])
            ->latest('assigned_at')
            ->limit(10)
            ->get();

        // ── Recent audit activity (last 15) ─────────────────────────────────
        $recentActivity = Activity::with('causer')
            ->latest()
            ->limit(15)
            ->get();

        // ── Assets with warranty expiring in 30 days ─────────────────────────
        $warrantyAlerts = Asset::with(['category', 'assignedUser'])
            ->warrantyExpiringSoon(30)
            ->orderBy('warranty_expiry')
            ->limit(5)
            ->get();

        return view('admin.dashboard.index', compact(
            'statusCounts',
            'categoryCounts',
            'stats',
            'recentAssignments',
            'recentActivity',
            'warrantyAlerts',
        ));
    }
}
