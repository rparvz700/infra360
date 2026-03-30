<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AssetRequest;
use App\Http\Requests\Admin\AssetImportRequest;
use App\Http\Requests\Admin\BulkAssetRequest;
use App\Http\Requests\Admin\BulkEditAssetRequest;
use App\Jobs\BulkDeleteAssetsJob;
use App\Jobs\BulkEditAssetsJob;
use App\Jobs\ImportAssetsJob;
use App\Models\Asset;
use App\Models\AssetCategory;
use App\Models\ImportLog;
use App\Models\Location;
use App\Models\StockStatus;
use App\Models\User;
use App\Models\Vendor;
use App\Services\AssetService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class AssetController extends Controller
{
    public function __construct(private AssetService $assetService)
    {
        $this->middleware(['auth', 'role:super-admin|it-admin|it-technician']);
    }

    // ─── CRUD ──────────────────────────────────────────────────────────────────

    public function index(Request $request): View
    {
        $assets = Asset::with(['category', 'stockStatus', 'assignedUser', 'location'])
            ->when($request->search, fn ($q) =>
                $q->where(function ($sq) use ($request) {
                    $sq->where('name', 'like', "%{$request->search}%")
                       ->orWhere('asset_tag', 'like', "%{$request->search}%")
                       ->orWhere('serial_number', 'like', "%{$request->search}%");
                })
            )
            ->when($request->category_id, fn ($q) => $q->where('category_id', $request->category_id))
            ->when($request->status_id,   fn ($q) => $q->where('stock_status_id', $request->status_id))
            ->when($request->location_id, fn ($q) => $q->where('location_id', $request->location_id))
            ->when($request->vendor_id,   fn ($q) => $q->where('vendor_id', $request->vendor_id))
            ->when($request->assigned === 'yes',  fn ($q) => $q->assigned())
            ->when($request->assigned === 'no',   fn ($q) => $q->unassigned())
            ->latest()
            ->paginate(25)
            ->withQueryString();

        $categories = AssetCategory::active()->orderBy('name')->get();
        $statuses   = StockStatus::active()->get();
        $locations  = Location::active()->orderBy('name')->get();
        $vendors    = Vendor::active()->orderBy('name')->get();

        return view('admin.assets.index', compact('assets', 'categories', 'statuses', 'locations', 'vendors'));
    }

    public function create(): View
    {
        [$categories, $statuses, $vendors, $locations, $users] = $this->formDependencies();

        return view('admin.assets.form', compact('categories', 'statuses', 'vendors', 'locations', 'users'));
    }

    public function store(AssetRequest $request): RedirectResponse
    {
        $asset = $this->assetService->create($request->validated(), auth()->id());

        return redirect()
            ->route('admin.assets.show', $asset)
            ->with('success', "Asset \"{$asset->name}\" ({$asset->asset_tag}) created.");
    }

    public function show(Asset $asset): View
    {
        $asset->load([
            'category.attributes',
            'attributeValues.attribute',
            'stockStatus',
            'vendor',
            'location',
            'assignedUser',
            'assignments.user',
            'assignments.assignedBy',
            'tickets.user',
            'media',
        ]);

        return view('admin.assets.show', compact('asset'));
    }

    public function edit(Asset $asset): View
    {
        $asset->load(['category.attributes', 'attributeValues']);
        [$categories, $statuses, $vendors, $locations, $users] = $this->formDependencies();

        return view('admin.assets.form', compact('asset', 'categories', 'statuses', 'vendors', 'locations', 'users'));
    }

    public function update(AssetRequest $request, Asset $asset): RedirectResponse
    {
        //dd($request->validated());
        $this->assetService->update($asset, $request->validated(), auth()->id());

        return redirect()
            ->route('admin.assets.show', $asset)
            ->with('success', 'Asset updated.');
    }

    public function destroy(Asset $asset): RedirectResponse
    {
        $this->authorize('delete', $asset);

        $this->assetService->delete($asset);

        return redirect()
            ->route('admin.assets.index')
            ->with('success', "Asset \"{$asset->name}\" deleted.");
    }

    // ─── QR Code ───────────────────────────────────────────────────────────────

    public function qrCode(Asset $asset): \Illuminate\Http\Response
    {
        $url = route('admin.assets.show', $asset);
        $svg = QrCode::format('svg')->size(300)->generate($url);

        return response($svg, 200)->header('Content-Type', 'image/svg+xml');
    }

    // ─── Bulk Operations ───────────────────────────────────────────────────────

    /**
     * POST /admin/assets/bulk-delete
     * Body: { ids: [1,2,3], force: false }
     */
    public function bulkDelete(BulkAssetRequest $request): RedirectResponse
    {
        $this->authorize('bulkDelete', Asset::class);

        $ids   = $request->validated()['ids'];
        $force = $request->boolean('force') && auth()->user()->hasRole('super-admin');

        BulkDeleteAssetsJob::dispatch($ids, $force, auth()->id());

        return back()->with('success', count($ids) . ' assets queued for deletion.');
    }

    /**
     * POST /admin/assets/bulk-edit
     * Body: { ids: [1,2,3], fields: { stock_status_id: 2, location_id: 5 } }
     */
    public function bulkEdit(BulkEditAssetRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        BulkEditAssetsJob::dispatch(
            $validated['ids'],
            $validated['fields'],
            auth()->id()
        );

        return back()->with('success', count($validated['ids']) . ' assets queued for update.');
    }

    /**
     * GET /admin/assets/import
     * Show import form
     */
    public function importForm(): View
    {
        $importLogs = ImportLog::where('user_id', auth()->id())
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.assets.import', compact('importLogs'));
    }

    /**
     * POST /admin/assets/import
     * Upload CSV/Excel, store, dispatch job
     */
    public function import(AssetImportRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        //dd($validated);
        $path = $request->file('file')->store('imports', 'local');

        $log = ImportLog::create([
            'user_id'        => auth()->id(),
            'file_name'      => $request->file('file')->getClientOriginalName(),
            'file_path'      => $path,
            'status'         => 'pending',
            'column_mapping' => $validated['column_mapping'] ?? [],
            'options'        => $validated['options'] ?? [],
        ]);

        ImportAssetsJob::dispatch($log);

        return redirect()
            ->route('admin.assets.operation.import-status', $log)
            ->with('success', 'Import started. You can track progress below.');
    }

    /**
     * GET /admin/assets/import/{importLog}/status
     */
    public function importStatus(ImportLog $importLog): View
    {
        abort_if($importLog->user_id !== auth()->id() && ! auth()->user()->isAdmin(), 403);
        return view('admin.assets.import-status', compact('importLog'));
    }

    /**
     * GET /admin/assets/import/{importLog}/status (JSON polling endpoint)
     */
    public function importStatusJson(ImportLog $importLog): JsonResponse
    {
        return response()->json($importLog->only([
            'status', 'total_rows', 'imported_rows', 'failed_rows', 'skipped_rows', 'errors',
        ]));
    }

    /**
     * GET /admin/assets/import/template
     * Download the CSV import template
     */
    public function importTemplate(): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        return Excel::download(new \App\Exports\AssetImportTemplateExport, 'asset-import-template.xlsx');
    }

    /**
     * GET /admin/assets/export
     */
    public function export(Request $request): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {   
        return Excel::download(
            new \App\Exports\AssetsExport($request->all()),
            'assets-' . now()->format('Y-m-d') . '.xlsx'
        );
    }
   
    // ─── Helpers ───────────────────────────────────────────────────────────────

    private function formDependencies(): array
    {
        return [
            AssetCategory::active()->orderBy('name')->get(),
            StockStatus::active()->get(),
            Vendor::active()->orderBy('name')->get(),
            Location::active()->orderBy('name')->get(),
            User::active()->orderBy('name')->get(),
        ];
    }
}