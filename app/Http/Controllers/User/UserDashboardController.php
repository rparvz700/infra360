<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use Illuminate\View\View;

class UserDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(): View
    {
        $user = auth()->user();

        $assignedAssets = $user->assignedAssets()
            ->with(['category', 'stockStatus', 'location', 'tickets' => fn ($q) => $q->limit(1)])
            ->get();

        $openTickets = $user->tickets()
            ->with('asset')
            ->open()
            ->latest()
            ->limit(5)
            ->get();

        $stats = [
            'total_assets' => $assignedAssets->count(),
            'open_tickets' => $user->tickets()->open()->count(),
        ];

        return view('user.dashboard', compact('assignedAssets', 'openTickets', 'stats'));
    }
}
