<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AssetCategoryRequest;
use App\Models\AssetCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AssetCategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:super-admin|it-admin']);
    }

    public function index(Request $request): View
    {
        $categories = AssetCategory::with(['parent', 'children'])
            ->withCount('assets')
            ->when($request->search, fn ($q) =>
                $q->where('name', 'like', "%{$request->search}%")
            )
            ->when($request->status, fn ($q) =>
                $q->where('is_active', $request->status === 'active')
            )
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        $parentCategories = AssetCategory::active()->roots()->orderBy('name')->get();

        return view('admin.asset-categories.index', compact('categories', 'parentCategories'));
    }

    public function create(): View
    {
        $parentCategories = AssetCategory::active()->orderBy('name')->get();

        return view('admin.asset-categories.form', compact('parentCategories'));
    }

    public function store(AssetCategoryRequest $request): RedirectResponse
    {
        $category = AssetCategory::create($request->validated());

        return redirect()
            ->route('admin.asset-categories.show', $category)
            ->with('success', "Category \"{$category->name}\" created successfully.");
    }

    public function show(AssetCategory $assetCategory): View
    {
        $assetCategory->load(['parent', 'children', 'attributes' => fn ($q) => $q->orderBy('sort_order')]);
        $assetCategory->loadCount('assets');

        return view('admin.asset-categories.show', compact('assetCategory'));
    }

    public function edit(AssetCategory $assetCategory): View
    {
        $parentCategories = AssetCategory::active()
            ->where('id', '!=', $assetCategory->id)
            ->orderBy('name')
            ->get();

        return view('admin.asset-categories.form', compact('assetCategory', 'parentCategories'));
    }

    public function update(AssetCategoryRequest $request, AssetCategory $assetCategory): RedirectResponse
    {
        $assetCategory->update($request->validated());

        return redirect()
            ->route('admin.asset-categories.show', $assetCategory)
            ->with('success', "Category updated successfully.");
    }

    public function destroy(AssetCategory $assetCategory): RedirectResponse
    {
        if ($assetCategory->assets()->exists()) {
            return back()->with('error', 'Cannot delete a category that has assets assigned to it.');
        }

        if ($assetCategory->children()->exists()) {
            return back()->with('error', 'Cannot delete a category that has sub-categories. Remove sub-categories first.');
        }

        $assetCategory->delete();

        return redirect()
            ->route('admin.asset-categories.index')
            ->with('success', "Category \"{$assetCategory->name}\" deleted.");
    }


    /**
     * GET /admin/asset-categories/{assetCategory}/attributes-json
     * Returns category attributes as JSON for the asset form dynamic fields.
     * Accessible to all asset-form users (it-technician included).
     */
    public function attributesJson(AssetCategory $assetCategory): \Illuminate\Http\JsonResponse
    {
        $attrs = $assetCategory->attributes()
            ->orderBy('sort_order')
            ->get(['id','name','type','options','unit','default_value','is_required','is_searchable']);

        return response()->json($attrs);
    }

    public function reorder(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate(['order' => 'required|array', 'order.*.id' => 'required|integer', 'order.*.sort_order' => 'required|integer']);

        foreach ($request->order as $item) {
            AssetCategory::where('id', $item['id'])->update(['sort_order' => $item['sort_order']]);
        }

        return response()->json(['message' => 'Order saved.']);
    }
}