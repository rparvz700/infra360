@extends('layouts.app')
@section('title', 'Assets')
@section('breadcrumb-root', 'Inventory')
@section('breadcrumb', 'Assets')

@section('content')
<div x-data="assetIndex()" @keydown.escape="clearSelection()">

<div class="page-header fade-up">
    <div>
        <div class="page-title">Assets</div>
        <div class="page-subtitle">{{ $assets->total() }} asset{{ $assets->total() !== 1 ? 's' : '' }} in inventory</div>
    </div>
    <div class="page-actions">
        <a href="{{ route('admin.assets.operation.export') }}" class="btn btn-secondary">
            <i data-lucide="download"></i> Export
        </a>
        <a href="{{ route('admin.assets.operation.import') }}" class="btn btn-secondary">
            <i data-lucide="upload"></i> Import
        </a>
        <a href="{{ route('admin.assets.create') }}" class="btn btn-primary">
            <i data-lucide="plus"></i> New Asset
        </a>
    </div>
</div>

{{-- Filters --}}
<form method="GET" class="card fade-up mb-4" style="padding:16px 20px;">
    <div style="display:grid;grid-template-columns:2fr 1fr 1fr 1fr 1fr auto;gap:12px;align-items:flex-end;">
        <div>
            <label class="form-label" style="margin-bottom:4px;">Search</label>
            <div style="position:relative;">
                <i data-lucide="search" style="position:absolute;left:10px;top:50%;transform:translateY(-50%);width:14px;height:14px;color:var(--text-muted);"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Name, tag, serial…" class="form-control" style="padding-left:32px;">
            </div>
        </div>
        <div>
            <label class="form-label" style="margin-bottom:4px;">Category</label>
            <select name="category_id" class="form-control">
                <option value="">All categories</option>
                @foreach($categories as $c)
                <option value="{{ $c->id }}" {{ request('category_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label" style="margin-bottom:4px;">Status</label>
            <select name="status_id" class="form-control">
                <option value="">All statuses</option>
                @foreach($statuses as $s)
                <option value="{{ $s->id }}" {{ request('status_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label" style="margin-bottom:4px;">Location</label>
            <select name="location_id" class="form-control">
                <option value="">All locations</option>
                @foreach($locations as $l)
                <option value="{{ $l->id }}" {{ request('location_id') == $l->id ? 'selected' : '' }}>{{ $l->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label" style="margin-bottom:4px;">Assigned</label>
            <select name="assigned" class="form-control">
                <option value="">All</option>
                <option value="yes" {{ request('assigned') === 'yes' ? 'selected' : '' }}>Assigned</option>
                <option value="no"  {{ request('assigned') === 'no'  ? 'selected' : '' }}>Unassigned</option>
            </select>
        </div>
        <div style="display:flex;gap:8px;">
            <button type="submit" class="btn btn-primary"><i data-lucide="search"></i></button>
            <a href="{{ route('admin.assets.index') }}" class="btn btn-secondary"><i data-lucide="x"></i></a>
        </div>
    </div>
</form>

{{-- Bulk Action Bar --}}
<div x-show="selectedIds.length > 0" x-transition class="card fade-up mb-4" style="background:var(--accent-glow);border-color:rgba(0,212,255,0.3);padding:14px 20px;">
    <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
        <div style="display:flex;align-items:center;gap:10px;">
            <i data-lucide="check-square" style="width:16px;height:16px;color:var(--accent);"></i>
            <span style="font-weight:600;color:var(--accent);" x-text="selectedIds.length + ' asset(s) selected'"></span>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            {{-- Bulk Edit --}}
            <button @click="showBulkEditModal = true" class="btn btn-secondary btn-sm">
                <i data-lucide="pencil"></i> Bulk Edit
            </button>
            {{-- Bulk Assign --}}
            <button @click="showBulkAssignModal = true" class="btn btn-secondary btn-sm">
                <i data-lucide="user-plus"></i> Bulk Assign
            </button>
            {{-- Bulk Delete --}}
            <button @click="showDeleteModal = true" class="btn btn-danger btn-sm">
                <i data-lucide="trash-2"></i> Delete
            </button>
            <button @click="clearSelection()" class="btn btn-ghost btn-sm">
                <i data-lucide="x"></i> Clear
            </button>
        </div>
    </div>
</div>

{{-- Table --}}
<div class="table-wrap fade-up">
    <table>
        <thead>
            <tr>
                <th class="checkbox-col">
                    <input type="checkbox" @change="toggleAll($event)" :checked="isAllSelected()" :indeterminate="selectedIds.length > 0 && !isAllSelected()">
                </th>
                <th>Asset</th>
                <th>Category</th>
                <th>Status</th>
                <th>Assigned To</th>
                <th>Location</th>
                <th>Warranty</th>
                <th style="text-align:right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($assets as $asset)
            <tr>
                <td class="checkbox-col">
                    <input type="checkbox" :value="{{ $asset->id }}" x-model="selectedIds">
                </td>
                <td>
                    <div style="display:flex;align-items:center;gap:10px;">
                        <div style="width:36px;height:36px;border-radius:9px;background:var(--bg-elevated);display:grid;place-items:center;flex-shrink:0;">
                            <i data-lucide="monitor" style="width:16px;height:16px;color:var(--accent);"></i>
                        </div>
                        <div>
                            <a href="{{ route('admin.assets.show', $asset) }}" style="font-weight:600;color:var(--text-primary);text-decoration:none;font-size:13.5px;" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='var(--text-primary)'">{{ $asset->name }}</a>
                            <div style="font-size:12px;color:var(--text-muted);font-family:var(--font-mono);">{{ $asset->asset_tag }}</div>
                        </div>
                    </div>
                </td>
                <td>
                    @if($asset->category)
                    <span style="font-size:13px;">{{ $asset->category->name }}</span>
                    @else <span class="text-muted">—</span> @endif
                </td>
                <td>
                    @if($asset->stockStatus)
                    <span class="badge" style="background:{{ $asset->stockStatus->color }}22;color:{{ $asset->stockStatus->color }};border:1px solid {{ $asset->stockStatus->color }}44;">
                        <span class="badge-dot" style="background:{{ $asset->stockStatus->color }};"></span>
                        {{ $asset->stockStatus->name }}
                    </span>
                    @else <span class="text-muted">—</span> @endif
                </td>
                <td>
                    @if($asset->assignedUser)
                    <div style="display:flex;align-items:center;gap:8px;">
                        <div style="width:26px;height:26px;border-radius:50%;background:linear-gradient(135deg,var(--accent-dim),var(--purple));display:grid;place-items:center;font-size:10px;font-weight:700;color:white;flex-shrink:0;">{{ strtoupper(substr($asset->assignedUser->name,0,2)) }}</div>
                        <a href="{{ route('admin.users.show', $asset->assignedUser) }}" style="font-size:13px;color:var(--text-primary);text-decoration:none;" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='var(--text-primary)'">{{ $asset->assignedUser->name }}</a>
                    </div>
                    @else
                    <span class="badge badge-gray">Unassigned</span>
                    @endif
                </td>
                <td>
                    <span style="font-size:13px;color:var(--text-secondary);">{{ $asset->location?->name ?? '—' }}</span>
                </td>
                <td>
                    @if($asset->warranty_expiry)
                        @if($asset->isWarrantyExpired())
                        <span class="badge badge-red">Expired</span>
                        @elseif($asset->warranty_expiry->diffInDays(now()) <= 30)
                        <span class="badge badge-yellow">{{ $asset->warranty_expiry->format('M j, Y') }}</span>
                        @else
                        <span style="font-size:12.5px;color:var(--text-muted);">{{ $asset->warranty_expiry->format('M j, Y') }}</span>
                        @endif
                    @else <span class="text-muted">—</span> @endif
                </td>
                <td>
                    <div style="display:flex;justify-content:flex-end;gap:4px;">
                        <a href="{{ route('admin.assets.show', $asset) }}" class="btn btn-ghost btn-sm btn-icon" title="View">
                            <i data-lucide="eye" style="width:14px;height:14px;"></i>
                        </a>
                        <a href="{{ route('admin.assets.edit', $asset) }}" class="btn btn-ghost btn-sm btn-icon" title="Edit">
                            <i data-lucide="pencil" style="width:14px;height:14px;"></i>
                        </a>
                        @if(!$asset->isAssigned())
                        <a href="{{ route('admin.assets.assign', $asset) }}" class="btn btn-ghost btn-sm btn-icon" title="Assign" style="color:var(--green);">
                            <i data-lucide="user-plus" style="width:14px;height:14px;"></i>
                        </a>
                        @endif
                        <button @click="confirmDelete({{ $asset->id }}, '{{ addslashes($asset->name) }}')" class="btn btn-ghost btn-sm btn-icon" title="Delete" style="color:var(--red);">
                            <i data-lucide="trash-2" style="width:14px;height:14px;"></i>
                        </button>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8">
                    <div class="empty-state">
                        <div class="empty-state-icon"><i data-lucide="monitor-x" style="width:24px;height:24px;"></i></div>
                        <div class="empty-state-title">No assets found</div>
                        <div class="empty-state-text">Try adjusting your filters or <a href="{{ route('admin.assets.create') }}" style="color:var(--accent);">add a new asset</a>.</div>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Pagination --}}
    @if($assets->hasPages())
    <div style="padding:14px 20px;border-top:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;">
        <div style="font-size:13px;color:var(--text-muted);">
            Showing {{ $assets->firstItem() }}–{{ $assets->lastItem() }} of {{ $assets->total() }}
        </div>
        <div class="pagination">
            @if($assets->onFirstPage())
            <span class="page-link disabled"><i data-lucide="chevron-left" style="width:14px;height:14px;"></i></span>
            @else
            <a href="{{ $assets->previousPageUrl() }}" class="page-link"><i data-lucide="chevron-left" style="width:14px;height:14px;"></i></a>
            @endif
            @foreach($assets->getUrlRange(max(1,$assets->currentPage()-2), min($assets->lastPage(),$assets->currentPage()+2)) as $page => $url)
            <a href="{{ $url }}" class="page-link {{ $page == $assets->currentPage() ? 'active' : '' }}">{{ $page }}</a>
            @endforeach
            @if($assets->hasMorePages())
            <a href="{{ $assets->nextPageUrl() }}" class="page-link"><i data-lucide="chevron-right" style="width:14px;height:14px;"></i></a>
            @else
            <span class="page-link disabled"><i data-lucide="chevron-right" style="width:14px;height:14px;"></i></span>
            @endif
        </div>
    </div>
    @endif
</div>

{{-- ── Bulk Edit Modal ──────────────────────────────────────────────────── --}}
<div x-show="showBulkEditModal" class="modal-backdrop" style="display:none;">
    <div class="modal" @click.stop>
        <div class="modal-header">
            <div class="modal-title">Bulk Edit Assets</div>
            <button @click="showBulkEditModal = false" class="btn btn-ghost btn-sm btn-icon"><i data-lucide="x"></i></button>
        </div>
        <form method="POST" action="{{ route('admin.assets.operation.bulk-edit') }}">
            @csrf
            <template x-for="id in selectedIds"><input type="hidden" name="ids[]" :value="id"></template>
            <div class="modal-body">
                <p style="font-size:13.5px;color:var(--text-secondary);margin-bottom:18px;">Apply changes to <strong x-text="selectedIds.length"></strong> selected asset(s). Leave fields blank to skip.</p>
                <div class="form-group">
                    <label class="form-label">Stock Status</label>
                    <select name="fields[stock_status_id]" class="form-control">
                        <option value="">— No change —</option>
                        @foreach($statuses as $s)
                        <option value="{{ $s->id }}">{{ $s->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Location</label>
                    <select name="fields[location_id]" class="form-control">
                        <option value="">— No change —</option>
                        @foreach($locations as $l)
                        <option value="{{ $l->id }}">{{ $l->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label">Assign To User</label>
                    <select name="fields[assigned_to]" class="form-control">
                        <option value="">— No change —</option>
                        @foreach(\App\Models\User::active()->orderBy('name')->get() as $u)
                        <option value="{{ $u->id }}">{{ $u->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" @click="showBulkEditModal = false" class="btn btn-secondary">Cancel</button>
                <button type="submit" class="btn btn-primary">Apply Changes</button>
            </div>
        </form>
    </div>
</div>

{{-- ── Delete Confirmation Modal ────────────────────────────────────────── --}}
<div x-show="showDeleteModal" class="modal-backdrop" style="display:none;">
    <div class="modal" @click.stop style="max-width:420px;">
        <div class="modal-header">
            <div class="modal-title" style="color:var(--red);">Confirm Deletion</div>
        </div>
        <form method="POST" action="{{ route('admin.assets.operation.bulk-delete') }}">
            @csrf
            <template x-for="id in deleteIds"><input type="hidden" name="ids[]" :value="id"></template>
            <div class="modal-body">
                <div style="display:flex;gap:16px;align-items:flex-start;">
                    <div style="width:44px;height:44px;background:rgba(255,77,109,0.12);border-radius:12px;display:grid;place-items:center;flex-shrink:0;">
                        <i data-lucide="trash-2" style="width:20px;height:20px;color:var(--red);"></i>
                    </div>
                    <div>
                        <div style="font-weight:600;margin-bottom:6px;" x-text="deleteLabel"></div>
                        <div style="font-size:13.5px;color:var(--text-secondary);">Assets will be soft-deleted and can be recovered. This action is logged.</div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" @click="showDeleteModal = false; deleteIds = []; deleteLabel = '';" class="btn btn-secondary">Cancel</button>
                <button type="submit" class="btn btn-danger">Delete</button>
            </div>
        </form>
    </div>
</div>

{{-- ── Bulk Assign Modal ────────────────────────────────────────────────── --}}
<div x-show="showBulkAssignModal" class="modal-backdrop" style="display:none;">
    <div class="modal" @click.stop>
        <div class="modal-header">
            <div class="modal-title">Bulk Assign Assets</div>
            <button @click="showBulkAssignModal = false" class="btn btn-ghost btn-sm btn-icon"><i data-lucide="x"></i></button>
        </div>
        <form method="POST" action="{{ route('admin.assignments.bulk-assign') }}">
            @csrf
            <template x-for="id in selectedIds"><input type="hidden" name="asset_ids[]" :value="id"></template>
            <div class="modal-body">
                <p style="font-size:13.5px;color:var(--text-secondary);margin-bottom:18px;">Assign <strong x-text="selectedIds.length"></strong> asset(s) to a user. Already-assigned assets will be skipped.</p>
                <div class="form-group">
                    <label class="form-label">Assign To <span class="required">*</span></label>
                    <select name="user_id" class="form-control" required>
                        <option value="">Select a user…</option>
                        @foreach(\App\Models\User::active()->orderBy('name')->get() as $u)
                        <option value="{{ $u->id }}">{{ $u->name }} — {{ $u->department }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control" rows="3" placeholder="Optional assignment notes…"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" @click="showBulkAssignModal = false" class="btn btn-secondary">Cancel</button>
                <button type="submit" class="btn btn-primary"><i data-lucide="user-plus"></i> Assign</button>
            </div>
        </form>
    </div>
</div>

</div>
@endsection

@push('scripts')
<script>
function assetIndex() {
    return {
        selectedIds: [],
        showBulkEditModal: false,
        showBulkAssignModal: false,
        showDeleteModal: false,
        deleteIds: [],
        deleteLabel: '',
        allIds: [{{ $assets->pluck('id')->join(',') }}],
        toggleAll(e) { this.selectedIds = e.target.checked ? [...this.allIds] : []; },
        isAllSelected() { return this.selectedIds.length === this.allIds.length && this.allIds.length > 0; },
        clearSelection() { this.selectedIds = []; },
        confirmDelete(id, name) {
            this.deleteIds = id ? [id] : this.selectedIds;
            this.deleteLabel = id ? `Delete "${name}"?` : `Delete ${this.selectedIds.length} selected asset(s)?`;
            this.showDeleteModal = true;
        }
    };
}
</script>
@endpush
