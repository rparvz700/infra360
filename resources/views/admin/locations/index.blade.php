@extends('layouts.app')
@section('title', 'Locations')
@section('breadcrumb-root', 'Management')
@section('breadcrumb', 'Locations')

@section('content')
<div class="page-header fade-up">
    <div>
        <div class="page-title">Locations</div>
        <div class="page-subtitle">Buildings, floors and rooms where assets are deployed</div>
    </div>
    <a href="{{ route('admin.locations.create') }}" class="btn btn-primary"><i data-lucide="plus"></i> New Location</a>
</div>

<form method="GET" class="card fade-up mb-4" style="padding:14px 20px;">
    <div style="display:grid;grid-template-columns:2fr 1fr auto;gap:12px;align-items:flex-end;">
        <div>
            <label class="form-label" style="margin-bottom:4px;">Search</label>
            <div style="position:relative;">
                <i data-lucide="search" style="position:absolute;left:10px;top:50%;transform:translateY(-50%);width:14px;height:14px;color:var(--text-muted);"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Location name…" class="form-control" style="padding-left:32px;">
            </div>
        </div>
        <div>
            <label class="form-label" style="margin-bottom:4px;">Type</label>
            <select name="type" class="form-control">
                <option value="">All types</option>
                @foreach(['building','floor','room','zone','other'] as $t)
                <option value="{{ $t }}" {{ request('type') === $t ? 'selected' : '' }}>{{ ucfirst($t) }}</option>
                @endforeach
            </select>
        </div>
        <div style="display:flex;gap:8px;">
            <button type="submit" class="btn btn-primary"><i data-lucide="search"></i></button>
            <a href="{{ route('admin.locations.index') }}" class="btn btn-secondary"><i data-lucide="x"></i></a>
        </div>
    </div>
</form>

<div class="table-wrap fade-up">
    <table>
        <thead>
            <tr>
                <th>Location</th>
                <th>Type</th>
                <th>Parent</th>
                <th>Sub-locations</th>
                <th>Assets</th>
                <th style="text-align:right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($locations as $loc)
            <tr>
                <td>
                    <div style="display:flex;align-items:center;gap:10px;">
                        @php $icons = ['building'=>'building-2','floor'=>'layers','room'=>'door-open','zone'=>'map','other'=>'map-pin']; @endphp
                        <div style="width:34px;height:34px;border-radius:9px;background:rgba(0,212,255,0.08);border:1px solid rgba(0,212,255,0.2);display:grid;place-items:center;flex-shrink:0;">
                            <i data-lucide="{{ $icons[$loc->type] ?? 'map-pin' }}" style="width:15px;height:15px;color:var(--accent);"></i>
                        </div>
                        <div>
                            <div style="font-weight:600;font-size:13.5px;">{{ $loc->name }}</div>
                            @if($loc->address)<div style="font-size:12px;color:var(--text-muted);">{{ Str::limit($loc->address,40) }}</div>@endif
                        </div>
                    </div>
                </td>
                <td><span class="badge badge-gray" style="font-size:11px;">{{ ucfirst($loc->type) }}</span></td>
                <td><span style="font-size:13px;color:var(--text-secondary);">{{ $loc->parent?->name ?? '—' }}</span></td>
                <td><span style="font-family:var(--font-mono);font-size:13px;">{{ $loc->children_count }}</span></td>
                <td><span style="font-family:var(--font-mono);font-size:13px;font-weight:600;">{{ $loc->assets_count }}</span></td>
                <td>
                    <div style="display:flex;justify-content:flex-end;gap:4px;">
                        <a href="{{ route('admin.locations.edit', $loc) }}" class="btn btn-ghost btn-sm btn-icon"><i data-lucide="pencil" style="width:14px;height:14px;"></i></a>
                        <form method="POST" action="{{ route('admin.locations.destroy', $loc) }}" onsubmit="return confirm('Delete this location?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-ghost btn-sm btn-icon" style="color:var(--red);"><i data-lucide="trash-2" style="width:14px;height:14px;"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="6">
                <div class="empty-state">
                    <div class="empty-state-icon"><i data-lucide="map-pin-off" style="width:24px;height:24px;"></i></div>
                    <div class="empty-state-title">No locations yet</div>
                    <div class="empty-state-text"><a href="{{ route('admin.locations.create') }}" style="color:var(--accent);">Add your first location</a></div>
                </div>
            </td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection