<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Spatie\Activitylog\Models\Activity;

class AuditLogController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:super-admin|it-admin']);
    }

    public function index(Request $request): View
    {
        $logs = Activity::with(['causer', 'subject'])
            ->when($request->causer_id, fn ($q) =>
                $q->where('causer_id', $request->causer_id)->where('causer_type', \App\Models\User::class)
            )
            ->when($request->log_name, fn ($q) =>
                $q->where('log_name', $request->log_name)
            )
            ->when($request->event, fn ($q) =>
                $q->where('event', $request->event)
            )
            ->when($request->subject_type, fn ($q) =>
                $q->where('subject_type', 'like', "%{$request->subject_type}%")
            )
            ->when($request->date_from, fn ($q) =>
                $q->whereDate('created_at', '>=', $request->date_from)
            )
            ->when($request->date_to, fn ($q) =>
                $q->whereDate('created_at', '<=', $request->date_to)
            )
            ->latest()
            ->paginate(30)
            ->withQueryString();

        // Available filter options
        $logNames = Activity::distinct()->pluck('log_name')->filter()->sort()->values();
        $events   = Activity::distinct()->pluck('event')->filter()->sort()->values();
        $users    = \App\Models\User::orderBy('name')->get(['id', 'name']);

        return view('admin.audit-log.index', compact('logs', 'logNames', 'events', 'users'));
    }

    public function show(Activity $activity): View
    {
        $activity->load(['causer', 'subject']);

        return view('admin.audit-log.show', compact('activity'));
    }
}
