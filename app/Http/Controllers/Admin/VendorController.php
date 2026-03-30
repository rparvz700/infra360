<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\VendorRequest;
use App\Models\Vendor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VendorController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:super-admin|it-admin|it-technician']);
    }

    public function index(Request $request): View
    {
        $vendors = Vendor::withCount('assets')
            ->when($request->search, fn ($q) =>
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%")
                  ->orWhere('contact_person', 'like', "%{$request->search}%")
            )
            ->when($request->status, fn ($q) =>
                $q->where('is_active', $request->status === 'active')
            )
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('admin.vendors.index', compact('vendors'));
    }

    public function create(): View
    {
        return view('admin.vendors.create');
    }

    public function store(VendorRequest $request): RedirectResponse
    {
        $vendor = Vendor::create($request->validated());

        return redirect()
            ->route('admin.vendors.show', $vendor)
            ->with('success', "Vendor \"{$vendor->name}\" created.");
    }

    public function show(Vendor $vendor): View
    {
        $vendor->loadCount('assets');
        $assets = $vendor->assets()->with(['category', 'stockStatus'])->latest()->paginate(10);

        return view('admin.vendors.show', compact('vendor', 'assets'));
    }

    public function edit(Vendor $vendor): View
    {
        return view('admin.vendors.edit', compact('vendor'));
    }

    public function update(VendorRequest $request, Vendor $vendor): RedirectResponse
    {
        $vendor->update($request->validated());

        return redirect()
            ->route('admin.vendors.show', $vendor)
            ->with('success', 'Vendor updated.');
    }

    public function destroy(Vendor $vendor): RedirectResponse
    {
        if ($vendor->assets()->exists()) {
            return back()->with('error', 'Cannot delete a vendor that has assets linked to it.');
        }

        $vendor->delete();

        return redirect()
            ->route('admin.vendors.index')
            ->with('success', "Vendor \"{$vendor->name}\" deleted.");
    }
}
