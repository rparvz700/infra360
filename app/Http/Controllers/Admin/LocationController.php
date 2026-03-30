<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LocationRequest;
use App\Models\Location;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LocationController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:super-admin|it-admin']);
    }

    public function index(Request $request): View
    {
        $locations = Location::with('parent')
            ->withCount(['assets', 'children'])
            ->when($request->search, fn ($q) =>
                $q->where('name', 'like', "%{$request->search}%")
            )
            ->when($request->type, fn ($q) =>
                $q->where('type', $request->type)
            )
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('admin.locations.index', compact('locations'));
    }

    public function create(): View
    {
        $parents = Location::active()->orderBy('name')->get();

        return view('admin.locations.create', compact('parents'));
    }

    public function store(LocationRequest $request): RedirectResponse
    {
        $location = Location::create($request->validated());

        return redirect()
            ->route('admin.locations.index')
            ->with('success', "Location \"{$location->name}\" created.");
    }

    public function edit(Location $location): View
    {
        $parents = Location::active()
            ->where('id', '!=', $location->id)
            ->orderBy('name')
            ->get();

        return view('admin.locations.edit', compact('location', 'parents'));
    }

    public function update(LocationRequest $request, Location $location): RedirectResponse
    {
        $location->update($request->validated());

        return redirect()
            ->route('admin.locations.index')
            ->with('success', 'Location updated.');
    }

    public function destroy(Location $location): RedirectResponse
    {
        if ($location->assets()->exists()) {
            return back()->with('error', 'Cannot delete a location that has assets assigned to it.');
        }

        if ($location->children()->exists()) {
            return back()->with('error', 'Cannot delete a location with sub-locations.');
        }

        $location->delete();

        return redirect()
            ->route('admin.locations.index')
            ->with('success', 'Location deleted.');
    }
}
