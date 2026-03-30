<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Models\AssetAssignment;
use App\Models\User;
use App\Services\AssignmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AssetAssignmentController extends Controller
{
    public function __construct(private AssignmentService $assignmentService)
    {
        $this->middleware(['auth', 'role:super-admin|it-admin|it-technician']);
    }

    /**
     * Show assignment form for a specific asset.
     */
    public function create(Asset $asset): View
    {
        abort_if($asset->isAssigned(), 409, 'Asset is already assigned. Return it first.');

        $users = User::active()->orderBy('name')->get();

        return view('admin.assignments.form', compact('asset', 'users'));
    }

    /**
     * Assign asset to a user.
     */
    public function store(Request $request, Asset $asset): RedirectResponse
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'notes'   => 'nullable|string|max:1000',
        ]);

        $this->assignmentService->assign($asset, $data['user_id'], auth()->id(), $data['notes'] ?? null);

        return redirect()
            ->route('admin.assets.show', $asset)
            ->with('success', 'Asset assigned successfully.');
    }

    /**
     * Return an asset (end active assignment).
     */
    public function return(Request $request, Asset $asset): RedirectResponse
    {
        $data = $request->validate([
            'notes' => 'nullable|string|max:1000',
        ]);

        $this->assignmentService->return($asset, auth()->id(), $data['notes'] ?? null);

        return redirect()
            ->route('admin.assets.show', $asset)
            ->with('success', 'Asset returned successfully.');
    }

    /**
     * Transfer asset to another user directly (return + re-assign in one step).
     */
    public function transfer(Request $request, Asset $asset): RedirectResponse
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,id|different:' . $asset->assigned_to,
            'notes'   => 'nullable|string|max:1000',
        ]);

        $this->assignmentService->transfer($asset, $data['user_id'], auth()->id(), $data['notes'] ?? null);

        return redirect()
            ->route('admin.assets.show', $asset)
            ->with('success', 'Asset transferred successfully.');
    }

    /**
     * Full assignment history for an asset.
     */
    public function history(Asset $asset): View
    {
        $assignments = $asset->assignments()
            ->with(['user', 'assignedBy', 'returnReceivedBy'])
            ->latest('assigned_at')
            ->paginate(20);

        return view('admin.assignments.history', compact('asset', 'assignments'));
    }

    /**
     * Bulk assign: assign many assets to one user.
     */
    public function bulkAssign(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'asset_ids' => 'required|array|min:1',
            'asset_ids.*' => 'integer|exists:assets,id',
            'user_id'   => 'required|exists:users,id',
            'notes'     => 'nullable|string|max:1000',
        ]);

        $assigned = 0;
        $skipped  = 0;

        foreach ($data['asset_ids'] as $assetId) {
            $asset = Asset::find($assetId);
            if ($asset && ! $asset->isAssigned()) {
                $this->assignmentService->assign($asset, $data['user_id'], auth()->id(), $data['notes'] ?? null);
                $assigned++;
            } else {
                $skipped++;
            }
        }

        $msg = "{$assigned} asset(s) assigned.";
        if ($skipped) {
            $msg .= " {$skipped} skipped (already assigned).";
        }

        return back()->with('success', $msg);
    }
}
