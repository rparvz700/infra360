<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserRequest;
use App\Models\Location;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class UserManagementController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:super-admin|it-admin']);
    }

    public function index(Request $request): View
    {
        $users = User::with(['roles', 'location'])
            ->withCount('assignedAssets')
            ->when($request->search, fn ($q) =>
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%")
                  ->orWhere('department', 'like', "%{$request->search}%")
            )
            ->when($request->role, fn ($q) =>
                $q->role($request->role)
            )
            ->when($request->status, fn ($q) =>
                $q->where('is_active', $request->status === 'active')
            )
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $roles = Role::orderBy('name')->get();

        return view('admin.users.index', compact('users', 'roles'));
    }

    public function create(): View
    {
        $roles     = Role::orderBy('name')->get();
        $locations = Location::active()->orderBy('name')->get();

        return view('admin.users.create', compact('roles', 'locations'));
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $data           = $request->validated();
        $data['password'] = Hash::make($data['password']);

        $user = User::create($data);
        $user->syncRoles([$request->role]);

        return redirect()
            ->route('admin.users.show', $user)
            ->with('success', "User \"{$user->name}\" created.");
    }

    public function show(User $user): View
    {
        $user->load(['roles', 'location', 'assignedAssets.category', 'assignedAssets.stockStatus']);
        $user->loadCount('assignedAssets');

        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user): View
    {
        $roles     = Role::orderBy('name')->get();
        $locations = Location::active()->orderBy('name')->get();

        return view('admin.users.edit', compact('user', 'roles', 'locations'));
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();

        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);
        $user->syncRoles([$request->role]);

        return redirect()
            ->route('admin.users.show', $user)
            ->with('success', 'User updated.');
    }

    public function destroy(User $user): RedirectResponse
    {
        abort_if($user->id === auth()->id(), 403, 'You cannot delete your own account.');

        if ($user->assignedAssets()->exists()) {
            return back()->with('error', 'Cannot delete a user with assigned assets. Return the assets first.');
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', "User \"{$user->name}\" deleted.");
    }

    public function toggleActive(User $user): RedirectResponse
    {
        $user->update(['is_active' => ! $user->is_active]);
        $status = $user->is_active ? 'activated' : 'deactivated';

        return back()->with('success', "User {$status}.");
    }
}
