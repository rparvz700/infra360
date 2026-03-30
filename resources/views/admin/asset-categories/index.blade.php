@extends('layouts.app')
@section('title', 'Asset Categories')
@section('breadcrumb-root', 'Inventory')
@section('breadcrumb', 'Categories')

@section('content')
<div class="page-header fade-up">
    <div>
        <div class="page-title">Asset Categories</div>
        <div class="page-subtitle">Organise assets into hierarchical categories with custom attributes</div>
    </div>
    <a href="{{ route('admin.asset-categories.create') }}" class="btn btn-primary">
        <i data-lucide="plus"></i> New Category
    </a>
</div>

{{-- Filter bar --}}
<form method="GET" class="card fade-up mb-4" style="padding:14px 20px;">
    <div style="display:grid;grid-template-columns:2fr 1fr auto;gap:12px;align-items:flex-end;">
        <div>
            <label class="form-label" style="margin-bottom:4px;">Search</label>
            <div style="position:relative;">
                <i data-lucide="search" style="position:absolute;left:10px;top:50%;transform:translateY(-50%);width:14px;height:14px;color:var(--text-muted);"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Category name…" class="form-control" style="padding-left:32px;">
            </div>
        </div>
        <div>
            <label class="form-label" style="margin-bottom:4px;">Status</label>
            <select name="status" class="form-control">
                <option value="">All</option>
                <option value="active"   {{ request('status') === 'active'   ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
        <div style="display:flex;gap:8px;">
            <button type="submit" class="btn btn-primary"><i data-lucide="search"></i></button>
            <a href="{{ route('admin.asset-categories.index') }}" class="btn btn-secondary"><i data-lucide="x"></i></a>
        </div>
    </div>
</form>

<div class="table-wrap fade-up">
    <table>
        <thead>
            <tr>
                <th>Category</th>
                <th>Parent</th>
                <th>Prefix</th>
                <th>Attributes</th>
                <th>Assets</th>
                <th>Status</th>
                <th style="text-align:right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $cat)
            <tr>
                <td>
                    <div style="display:flex;align-items:center;gap:10px;">
                        <div style="width:34px;height:34px;border-radius:9px;background:{{ $cat->color }}22;border:1px solid {{ $cat->color }}44;display:grid;place-items:center;flex-shrink:0;">
                            <i data-lucide="{{ $cat->icon ?: 'folder' }}" style="width:16px;height:16px;color:{{ $cat->color }};"></i>
                        </div>
                        <div>
                            <a href="{{ route('admin.asset-categories.show', $cat) }}" style="font-weight:600;font-size:13.5px;color:var(--text-primary);text-decoration:none;" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='var(--text-primary)'">{{ $cat->name }}</a>
                            @if($cat->children_count > 0)
                            <div style="font-size:11.5px;color:var(--text-muted);">{{ $cat->children_count }} sub-categor{{ $cat->children_count > 1 ? 'ies' : 'y' }}</div>
                            @endif
                        </div>
                    </div>
                </td>
                <td><span style="font-size:13px;color:var(--text-secondary);">{{ $cat->parent?->name ?? '—' }}</span></td>
                <td>
                    @if($cat->asset_tag_prefix)
                    <code style="background:var(--bg-elevated);padding:2px 8px;border-radius:5px;font-family:var(--font-mono);font-size:12px;color:var(--accent);">{{ $cat->asset_tag_prefix }}</code>
                    @else <span class="text-muted">—</span> @endif
                </td>
                <td>
                    <a href="{{ route('admin.asset-categories.attributes.index', $cat) }}" style="text-decoration:none;">
                        <span class="badge badge-cyan">{{ $cat->attributes->count() }} field{{ $cat->attributes->count() !== 1 ? 's' : '' }}</span>
                    </a>
                </td>
                <td><span style="font-family:var(--font-mono);font-size:13px;">{{ $cat->assets_count }}</span></td>
                <td>
                    <span class="badge {{ $cat->is_active ? 'badge-green' : 'badge-gray' }}">
                        <span class="badge-dot"></span>{{ $cat->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td>
                    <div style="display:flex;justify-content:flex-end;gap:4px;">
                        <a href="{{ route('admin.asset-categories.attributes.index', $cat) }}" class="btn btn-ghost btn-sm btn-icon" title="Manage attributes">
                            <i data-lucide="sliders" style="width:14px;height:14px;"></i>
                        </a>
                        <a href="{{ route('admin.asset-categories.edit', $cat) }}" class="btn btn-ghost btn-sm btn-icon" title="Edit">
                            <i data-lucide="pencil" style="width:14px;height:14px;"></i>
                        </a>
                        <form method="POST" action="{{ route('admin.asset-categories.destroy', $cat) }}" onsubmit="return confirm('Delete this category?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-ghost btn-sm btn-icon" title="Delete" style="color:var(--red);">
                                <i data-lucide="trash-2" style="width:14px;height:14px;"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="7">
                <div class="empty-state">
                    <div class="empty-state-icon"><i data-lucide="folder-x" style="width:24px;height:24px;"></i></div>
                    <div class="empty-state-title">No categories yet</div>
                    <div class="empty-state-text"><a href="{{ route('admin.asset-categories.create') }}" style="color:var(--accent);">Create your first category</a> to start organising assets.</div>
                </div>
            </td></tr>
            @endforelse
        </tbody>
    </table>
    @if($categories->hasPages())
    <div style="padding:14px 20px;border-top:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;">
        <div style="font-size:13px;color:var(--text-muted);">Showing {{ $categories->firstItem() }}–{{ $categories->lastItem() }} of {{ $categories->total() }}</div>
        <div class="pagination">
            @if($categories->onFirstPage()) <span class="page-link disabled"><i data-lucide="chevron-left" style="width:14px;height:14px;"></i></span>
            @else <a href="{{ $categories->previousPageUrl() }}" class="page-link"><i data-lucide="chevron-left" style="width:14px;height:14px;"></i></a> @endif
            @foreach($categories->getUrlRange(max(1,$categories->currentPage()-2),min($categories->lastPage(),$categories->currentPage()+2)) as $page => $url)
            <a href="{{ $url }}" class="page-link {{ $page == $categories->currentPage() ? 'active' : '' }}">{{ $page }}</a>
            @endforeach
            @if($categories->hasMorePages()) <a href="{{ $categories->nextPageUrl() }}" class="page-link"><i data-lucide="chevron-right" style="width:14px;height:14px;"></i></a>
            @else <span class="page-link disabled"><i data-lucide="chevron-right" style="width:14px;height:14px;"></i></span> @endif
        </div>
    </div>
    @endif
</div>
@endsection