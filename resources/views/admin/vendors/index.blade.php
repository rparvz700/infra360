@extends('layouts.app')
@section('title', 'Vendors')
@section('breadcrumb-root', 'Management')
@section('breadcrumb', 'Vendors')

@section('content')
<div class="page-header fade-up">
    <div>
        <div class="page-title">Vendors</div>
        <div class="page-subtitle">Manage your hardware and software suppliers</div>
    </div>
    <a href="{{ route('admin.vendors.create') }}" class="btn btn-primary"><i data-lucide="plus"></i> New Vendor</a>
</div>

<form method="GET" class="card fade-up mb-4" style="padding:14px 20px;">
    <div style="display:grid;grid-template-columns:2fr 1fr auto;gap:12px;align-items:flex-end;">
        <div>
            <label class="form-label" style="margin-bottom:4px;">Search</label>
            <div style="position:relative;">
                <i data-lucide="search" style="position:absolute;left:10px;top:50%;transform:translateY(-50%);width:14px;height:14px;color:var(--text-muted);"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Name, email, contact…" class="form-control" style="padding-left:32px;">
            </div>
        </div>
        <div>
            <label class="form-label" style="margin-bottom:4px;">Status</label>
            <select name="status" class="form-control">
                <option value="">All</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
        <div style="display:flex;gap:8px;">
            <button type="submit" class="btn btn-primary"><i data-lucide="search"></i></button>
            <a href="{{ route('admin.vendors.index') }}" class="btn btn-secondary"><i data-lucide="x"></i></a>
        </div>
    </div>
</form>

<div class="table-wrap fade-up">
    <table>
        <thead>
            <tr>
                <th>Vendor</th>
                <th>Contact</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Assets</th>
                <th>Status</th>
                <th style="text-align:right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($vendors as $vendor)
            <tr>
                <td>
                    <div style="display:flex;align-items:center;gap:10px;">
                        <div style="width:36px;height:36px;border-radius:9px;background:var(--bg-elevated);border:1px solid var(--border);display:grid;place-items:center;font-weight:700;font-size:13px;color:var(--text-secondary);flex-shrink:0;">{{ strtoupper(substr($vendor->name,0,2)) }}</div>
                        <div>
                            <a href="{{ route('admin.vendors.show', $vendor) }}" style="font-weight:600;font-size:13.5px;color:var(--text-primary);text-decoration:none;" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='var(--text-primary)'">{{ $vendor->name }}</a>
                            @if($vendor->website)<div style="font-size:12px;color:var(--text-muted);">{{ parse_url($vendor->website, PHP_URL_HOST) }}</div>@endif
                        </div>
                    </div>
                </td>
                <td><span style="font-size:13px;">{{ $vendor->contact_person ?? '—' }}</span></td>
                <td>
                    @if($vendor->email)
                    <a href="mailto:{{ $vendor->email }}" style="font-size:13px;color:var(--accent);text-decoration:none;">{{ $vendor->email }}</a>
                    @else <span class="text-muted">—</span> @endif
                </td>
                <td><span style="font-size:13px;font-family:var(--font-mono);">{{ $vendor->phone ?? '—' }}</span></td>
                <td><span style="font-family:var(--font-mono);font-size:13px;font-weight:600;">{{ $vendor->assets_count }}</span></td>
                <td>
                    <span class="badge {{ $vendor->is_active ? 'badge-green' : 'badge-gray' }}">
                        <span class="badge-dot"></span>{{ $vendor->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td>
                    <div style="display:flex;justify-content:flex-end;gap:4px;">
                        <a href="{{ route('admin.vendors.show', $vendor) }}" class="btn btn-ghost btn-sm btn-icon"><i data-lucide="eye" style="width:14px;height:14px;"></i></a>
                        <a href="{{ route('admin.vendors.edit', $vendor) }}" class="btn btn-ghost btn-sm btn-icon"><i data-lucide="pencil" style="width:14px;height:14px;"></i></a>
                        <form method="POST" action="{{ route('admin.vendors.destroy', $vendor) }}" onsubmit="return confirm('Delete vendor {{ addslashes($vendor->name) }}?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-ghost btn-sm btn-icon" style="color:var(--red);"><i data-lucide="trash-2" style="width:14px;height:14px;"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="7">
                <div class="empty-state">
                    <div class="empty-state-icon"><i data-lucide="building-2" style="width:24px;height:24px;"></i></div>
                    <div class="empty-state-title">No vendors yet</div>
                    <div class="empty-state-text"><a href="{{ route('admin.vendors.create') }}" style="color:var(--accent);">Add your first vendor</a></div>
                </div>
            </td></tr>
            @endforelse
        </tbody>
    </table>
    @if($vendors->hasPages())
    <div style="padding:14px 20px;border-top:1px solid var(--border);display:flex;justify-content:flex-end;">
        <div class="pagination">
            @if(!$vendors->onFirstPage())<a href="{{ $vendors->previousPageUrl() }}" class="page-link"><i data-lucide="chevron-left" style="width:14px;height:14px;"></i></a>@endif
            @foreach($vendors->getUrlRange(max(1,$vendors->currentPage()-2),min($vendors->lastPage(),$vendors->currentPage()+2)) as $page => $url)
            <a href="{{ $url }}" class="page-link {{ $page == $vendors->currentPage() ? 'active' : '' }}">{{ $page }}</a>
            @endforeach
            @if($vendors->hasMorePages())<a href="{{ $vendors->nextPageUrl() }}" class="page-link"><i data-lucide="chevron-right" style="width:14px;height:14px;"></i></a>@endif
        </div>
    </div>
    @endif
</div>
@endsection