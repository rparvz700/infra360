<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StockStatusRequest;
use App\Models\StockStatus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StockStatusController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:super-admin|it-admin']);
    }

    public function index(): View
    {
        $statuses = StockStatus::withCount('assets')->orderBy('sort_order')->get();

        return view('admin.stock-statuses.index', compact('statuses'));
    }

    public function create(): View
    {
        return view('admin.stock-statuses.form');
    }

    public function store(StockStatusRequest $request): RedirectResponse
    {
        StockStatus::create($request->validated());

        return redirect()
            ->route('admin.stock-statuses.index')
            ->with('success', 'Stock status created.');
    }

    public function edit(StockStatus $stockStatus): View
    {
        return view('admin.stock-statuses.form', compact('stockStatus'));
    }

    public function update(StockStatusRequest $request, StockStatus $stockStatus): RedirectResponse
    {
        $stockStatus->update($request->validated());

        return redirect()
            ->route('admin.stock-statuses.index')
            ->with('success', 'Stock status updated.');
    }

    public function destroy(StockStatus $stockStatus): RedirectResponse
    {
        if (! $stockStatus->isDeletable()) {
            return back()->with('error', 'System stock statuses cannot be deleted.');
        }

        if ($stockStatus->assets()->exists()) {
            return back()->with('error', 'Cannot delete a status that is assigned to assets.');
        }

        $stockStatus->delete();

        return redirect()
            ->route('admin.stock-statuses.index')
            ->with('success', 'Stock status deleted.');
    }

    public function reorder(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate(['order' => 'required|array']);

        foreach ($request->order as $item) {
            StockStatus::where('id', $item['id'])->update(['sort_order' => $item['sort_order']]);
        }

        return response()->json(['message' => 'Order saved.']);
    }
}
