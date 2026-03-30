@extends('layouts.app')
@section('title', 'Search')
@section('breadcrumb', 'Search Results')

@section('content')
<div class="page-header fade-up">
    <div>
        <div class="page-title">Search Results</div>
        @if(request('q'))
        <div class="page-subtitle">Results for <strong>"{{ request('q') }}"</strong>
            @php $total = collect($results)->sum(fn($g) => count($g)); @endphp
            — {{ $total }} result{{ $total !== 1 ? 's' : '' }} found
        </div>
        @endif
    </div>
</div>

{{-- Search bar (large) --}}
<form method="GET" action="{{ route('admin.search.index') }}" class="card fade-up mb-4" style="padding:16px 20px;">
    <div style="display:flex;gap:12px;align-items:center;">
        <div style="position:relative;flex:1;">
            <i data-lucide="search" style="position:absolute;left:14px;top:50%;transform:translateY(-50%);width:18px;height:18px;color:var(--text-muted);"></i>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" style="padding-left:44px;font-size:16px;height:48px;" placeholder="Search assets, users, vendors, categories…" autofocus>
        </div>
        <button type="submit" class="btn btn-primary" style="height:48px;padding:0 24px;font-size:15px;">
            Search
        </button>
    </div>
</form>

@if(request('q'))

{{-- Tab navigation --}}
@php
$groups = collect($results)->filter(fn($g) => count($g) > 0);
$firstGroup = $groups->keys()->first() ?? 'assets';
@endphp

<div x-data="{ tab: '{{ $firstGroup }}' }">
    {{-- Tabs --}}
    @if($groups->count() > 1)
    <div style="display:flex;gap:4px;margin-bottom:20px;padding:4px;background:var(--bg-elevated);border-radius:10px;width:fit-content;" class="fade-up">
        @foreach($groups as $groupKey => $groupItems)
        <button @click="tab = '{{ $groupKey }}'"
            :class="tab === '{{ $groupKey }}' ? 'active' : ''"
            style="padding:8px 16px;border-radius:7px;border:none;cursor:pointer;font-family:inherit;font-size:13.5px;font-weight:500;transition:all 0.15s;"
            :style="tab === '{{ $groupKey }}' ? 'background:var(--bg-card);color:var(--text-primary);box-shadow:var(--shadow-sm);' : 'background:transparent;color:var(--text-secondary);'">
            {{ ucfirst($groupKey) }}
            <span style="font-family:var(--font-mono);font-size:11px;opacity:0.7;">{{ count($groupItems) }}</span>
        </button>
        @endforeach
    </div>
    @endif

    {{-- Assets Results --}}
    @if(!empty($results['assets']))
    <div x-show="tab === 'assets'" class="fade-up">
        <div class="table-wrap">
            <div style="padding:14px 20px;border-bottom:1px solid var(--border);">
                <div style="font-size:13px;font-weight:600;color:var(--text-muted);">Assets — {{ count($results['assets']) }} result{{ count($results['assets']) !== 1 ? 's' : '' }}</div>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Asset</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Assigned To</th>
                        <th>Location</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($results['assets'] as $asset)
                    <tr>
                        <td>
                            <div style="display:flex;align-items:center;gap:10px;">
                                <div style="width:34px;height:34px;border-radius:9px;background:rgba(0,212,255,0.08);border:1px solid rgba(0,212,255,0.2);display:grid;place-items:center;flex-shrink:0;">
                                    <i data-lucide="monitor" style="width:15px;height:15px;color:var(--accent);"></i>
                                </div>
                                <div>
                                    <a href="{{ route('admin.assets.show', $asset) }}" style="font-weight:600;font-size:13.5px;color:var(--text-primary);text-decoration:none;" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='var(--text-primary)'">
                                        {!! preg_replace('/('.preg_quote(request('q'), '/').')/i', '<mark style="background:rgba(0,212,255,0.2);color:var(--accent);border-radius:3px;padding:0 2px;">$1</mark>', e($asset->name)) !!}
                                    </a>
                                    <div style="font-size:12px;color:var(--text-muted);font-family:var(--font-mono);">{{ $asset->asset_tag }}</div>
                                </div>
                            </div>
                        </td>
                        <td><span style="font-size:13px;color:var(--text-secondary);">{{ $asset->category?->name ?? '—' }}</span></td>
                        <td>
                            @if($asset->stockStatus)
                            <span class="badge" style="background:{{ $asset->stockStatus->color }}22;color:{{ $asset->stockStatus->color }};border:1px solid {{ $asset->stockStatus->color }}44;">{{ $asset->stockStatus->name }}</span>
                            @endif
                        </td>
                        <td><span style="font-size:13px;">{{ $asset->assignedUser?->name ?? '—' }}</span></td>
                        <td><span style="font-size:13px;color:var(--text-secondary);">{{ $asset->location?->name ?? '—' }}</span></td>
                        <td>
                            <a href="{{ route('admin.assets.show', $asset) }}" class="btn btn-ghost btn-sm">View <i data-lucide="arrow-right" style="width:13px;height:13px;"></i></a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    {{-- Users Results --}}
    @if(!empty($results['users']))
    <div x-show="tab === 'users'" class="fade-up">
        <div class="table-wrap">
            <div style="padding:14px 20px;border-bottom:1px solid var(--border);">
                <div style="font-size:13px;font-weight:600;color:var(--text-muted);">Users — {{ count($results['users']) }} result{{ count($results['users']) !== 1 ? 's' : '' }}</div>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Department</th>
                        <th>Role</th>
                        <th>Assets</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($results['users'] as $user)
                    <tr>
                        <td>
                            <div style="display:flex;align-items:center;gap:10px;">
                                <div style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,var(--accent-dim),var(--purple));display:grid;place-items:center;font-size:11px;font-weight:700;color:white;flex-shrink:0;">{{ strtoupper(substr($user->name,0,2)) }}</div>
                                <div>
                                    <a href="{{ route('admin.users.show', $user) }}" style="font-weight:600;font-size:13.5px;color:var(--text-primary);text-decoration:none;" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='var(--text-primary)'">
                                        {!! preg_replace('/('.preg_quote(request('q'), '/').')/i', '<mark style="background:rgba(0,212,255,0.2);color:var(--accent);border-radius:3px;padding:0 2px;">$1</mark>', e($user->name)) !!}
                                    </a>
                                    <div style="font-size:12px;color:var(--text-muted);">{{ $user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td><span style="font-size:13px;color:var(--text-secondary);">{{ $user->department ?? '—' }}</span></td>
                        <td>
                            @if($user->roles->first())<span class="badge badge-purple">{{ ucwords(str_replace('-',' ',$user->roles->first()->name)) }}</span>@endif
                        </td>
                        <td><span style="font-family:var(--font-mono);font-size:13px;font-weight:600;color:var(--accent);">{{ $user->assigned_assets_count ?? 0 }}</span></td>
                        <td>
                            <a href="{{ route('admin.users.show', $user) }}" class="btn btn-ghost btn-sm">View <i data-lucide="arrow-right" style="width:13px;height:13px;"></i></a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    {{-- Vendors Results --}}
    @if(!empty($results['vendors']))
    <div x-show="tab === 'vendors'" class="fade-up">
        <div class="table-wrap">
            <div style="padding:14px 20px;border-bottom:1px solid var(--border);">
                <div style="font-size:13px;font-weight:600;color:var(--text-muted);">Vendors — {{ count($results['vendors']) }}</div>
            </div>
            <table>
                <thead>
                    <tr><th>Vendor</th><th>Contact</th><th>Email</th><th>Assets</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach($results['vendors'] as $vendor)
                    <tr>
                        <td>
                            <div style="display:flex;align-items:center;gap:10px;">
                                <div style="width:34px;height:34px;border-radius:9px;background:var(--bg-elevated);border:1px solid var(--border);display:grid;place-items:center;font-size:12px;font-weight:700;color:var(--text-secondary);flex-shrink:0;">{{ strtoupper(substr($vendor->name,0,2)) }}</div>
                                <a href="{{ route('admin.vendors.show', $vendor) }}" style="font-weight:600;font-size:13.5px;color:var(--text-primary);text-decoration:none;" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='var(--text-primary)'">
                                    {!! preg_replace('/('.preg_quote(request('q'), '/').')/i', '<mark style="background:rgba(0,212,255,0.2);color:var(--accent);border-radius:3px;padding:0 2px;">$1</mark>', e($vendor->name)) !!}
                                </a>
                            </div>
                        </td>
                        <td><span style="font-size:13px;">{{ $vendor->contact_person ?? '—' }}</span></td>
                        <td><span style="font-size:13px;color:var(--text-secondary);">{{ $vendor->email ?? '—' }}</span></td>
                        <td><span style="font-family:var(--font-mono);font-size:13px;font-weight:600;color:var(--accent);">{{ $vendor->assets_count }}</span></td>
                        <td><a href="{{ route('admin.vendors.show', $vendor) }}" class="btn btn-ghost btn-sm">View <i data-lucide="arrow-right" style="width:13px;height:13px;"></i></a></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    {{-- Categories Results --}}
    @if(!empty($results['categories']))
    <div x-show="tab === 'categories'" class="fade-up">
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:12px;">
            @foreach($results['categories'] as $cat)
            <a href="{{ route('admin.asset-categories.show', $cat) }}" style="text-decoration:none;display:flex;align-items:center;gap:12px;padding:14px 16px;background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-lg);transition:border-color 0.15s;" onmouseover="this.style.borderColor='{{ $cat->color }}'" onmouseout="this.style.borderColor='var(--border)'">
                <div style="width:38px;height:38px;border-radius:10px;background:{{ $cat->color }}22;display:grid;place-items:center;flex-shrink:0;">
                    <i data-lucide="{{ $cat->icon ?: 'folder' }}" style="width:17px;height:17px;color:{{ $cat->color }};"></i>
                </div>
                <div>
                    <div style="font-weight:600;font-size:13.5px;">{!! preg_replace('/('.preg_quote(request('q'), '/').')/i', '<mark style="background:rgba(0,212,255,0.2);color:var(--accent);border-radius:3px;padding:0 2px;">$1</mark>', e($cat->name)) !!}</div>
                    <div style="font-size:12px;color:var(--text-muted);">{{ $cat->assets_count }} assets</div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif

    {{-- No Results --}}
    @if($groups->isEmpty())
    <div class="card fade-up">
        <div class="empty-state" style="padding:60px 0;">
            <div class="empty-state-icon" style="width:64px;height:64px;border-radius:20px;">
                <i data-lucide="search-x" style="width:28px;height:28px;"></i>
            </div>
            <div class="empty-state-title" style="font-size:17px;">No results for "{{ request('q') }}"</div>
            <div class="empty-state-text">Try different keywords or check for typos.</div>
        </div>
    </div>
    @endif
</div>

@else
{{-- Empty state before searching --}}
<div class="card fade-up">
    <div class="empty-state" style="padding:60px 0;">
        <div class="empty-state-icon" style="width:64px;height:64px;border-radius:20px;">
            <i data-lucide="search" style="width:28px;height:28px;"></i>
        </div>
        <div class="empty-state-title" style="font-size:17px;">Start searching</div>
        <div class="empty-state-text">Search across all assets, users, vendors and categories.</div>
    </div>
</div>
@endif

@endsection