<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryAttributeRequest;
use App\Models\AssetCategory;
use App\Models\CategoryAttribute;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryAttributeController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:super-admin|it-admin']);
    }

    public function index(AssetCategory $assetCategory): View
    {
        $attributes = $assetCategory->attributes()->orderBy('sort_order')->get();

        return view('admin.category-attributes.index', compact('assetCategory', 'attributes'));
    }

    public function create(AssetCategory $assetCategory): View
    {
        $types = CategoryAttribute::TYPES;

        return view('admin.category-attributes.form', compact('assetCategory', 'types'));
    }

    public function store(CategoryAttributeRequest $request, AssetCategory $assetCategory): RedirectResponse
    {
        $data = $request->validated();
        $data['category_id'] = $assetCategory->id;

        // Normalize options: split by newline or comma if string
        if (isset($data['options']) && is_string($data['options'])) {
            $data['options'] = collect(preg_split('/[\r\n,]+/', $data['options']))
                ->map(fn ($o) => trim($o))
                ->filter()
                ->values()
                ->toArray();
        }

        CategoryAttribute::create($data);

        return redirect()
            ->route('admin.asset-categories.attributes.index', $assetCategory)
            ->with('success', 'Attribute created successfully.');
    }

    public function edit(AssetCategory $assetCategory, CategoryAttribute $attribute): View
    {
        $types = CategoryAttribute::TYPES;

        return view('admin.category-attributes.form', compact('assetCategory', 'attribute', 'types'));
    }

    public function update(CategoryAttributeRequest $request, AssetCategory $assetCategory, CategoryAttribute $attribute): RedirectResponse
    {
        $data = $request->validated();

        if (isset($data['options']) && is_string($data['options'])) {
            $data['options'] = collect(preg_split('/[\r\n,]+/', $data['options']))
                ->map(fn ($o) => trim($o))
                ->filter()
                ->values()
                ->toArray();
        }

        $attribute->update($data);

        return redirect()
            ->route('admin.asset-categories.attributes.index', $assetCategory)
            ->with('success', 'Attribute updated successfully.');
    }

    public function destroy(AssetCategory $assetCategory, CategoryAttribute $attribute): RedirectResponse
    {
        $attribute->delete();

        return redirect()
            ->route('admin.asset-categories.attributes.index', $assetCategory)
            ->with('success', 'Attribute deleted.');
    }

    public function reorder(Request $request, AssetCategory $assetCategory): \Illuminate\Http\JsonResponse
    {
        $request->validate(['order' => 'required|array']);

        foreach ($request->order as $item) {
            CategoryAttribute::where('id', $item['id'])
                ->where('category_id', $assetCategory->id)
                ->update(['sort_order' => $item['sort_order']]);
        }

        return response()->json(['message' => 'Order saved.']);
    }
}
