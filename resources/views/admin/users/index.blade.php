@extends('layouts.app')
@section('title', 'Users')
@section('breadcrumb-root', 'Management')
@section('breadcrumb', 'Users')

@section('content')
<div class="page-header fade-up">
    <div>
        <div class="page-title">Users</div>
        <div class="page-subtitle">Manage staff accounts and role assignments</div>
    </div>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
        <i data-lucide="user-plus"></i> New User
    </a>
</div>

{{-- Filters --}}
<form method="GET" class="card fade-up mb-4" style="padding:14px 20px;">
    <div style="display:grid;grid-template-columns:2fr 1fr 1fr auto;gap:12px;align-items:flex-end;">
        <div>
            <label class="form-label" style="margin-bottom:4px;">Search</label>
            <div style="position:relative;">
                <i data-lucide="search" style="position:absolute;left:10px;top:50%;transform:translateY(-50%);width:14px;height:14px;color:var(--text-muted);pointer-events:none;"></i>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Name, email, department…"
                       class="form-control" style="padding-left:32px;">
            </div>
        </div>
        <div>
            <label class="form-label" style="margin-bottom:4px;">Role</label>
            <select name="role" class="form-control">
                <option value="">All roles</option>
                @foreach($roles as $r)
                <option value="{{ $r->name }}" {{ request('role') === $r->name ? 'selected' : '' }}>
                    {{ ucwords(str_replace('-', ' ', $r->name)) }}
                </option>
                @endforeach
            </select>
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
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary"><i data-lucide="x"></i></a>
        </div>
    </div>
</form>

{{-- Table --}}
<div class="table-wrap fade-up">
    <table>
        <thead>
            <tr>
                <th>User</th>
                <th>Department / Title</th>
                <th>Role</th>
                <th style="text-align:center;">Assets</th>
                <th>Last Login</th>
                <th>Status</th>
                <th style="text-align:right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr>
                {{-- Avatar + name --}}
                <td>
                    <div style="display:flex;align-items:center;gap:10px;">
                        <div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,var(--accent-dim),var(--purple));display:grid;place-items:center;font-size:12px;font-weight:700;color:white;flex-shrink:0;">
                            {{ strtoupper(substr($user->name, 0, 2)) }}
                        </div>
                        <div>
                            <a href="{{ route('admin.users.show', $user) }}"
                               style="font-weight:600;font-size:13.5px;color:var(--text-primary);text-decoration:none;"
                               onmouseover="this.style.color='var(--accent)'"
                               onmouseout="this.style.color='var(--text-primary)'">
                                {{ $user->name }}
                            </a>
                            <div style="font-size:12px;color:var(--text-muted);">{{ $user->email }}</div>
                        </div>
                    </div>
                </td>

                {{-- Department / title --}}
                <td>
                    <div style="font-size:13px;color:var(--text-secondary);">{{ $user->department ?? '—' }}</div>
                    @if($user->job_title)
                    <div style="font-size:12px;color:var(--text-muted);">{{ $user->job_title }}</div>
                    @endif
                </td>

                {{-- Role badge --}}
                <td>
                    @if($user->roles->first())
                    <span class="badge badge-purple">
                        {{ ucwords(str_replace('-', ' ', $user->roles->first()->name)) }}
                    </span>
                    @else
                    <span class="badge badge-gray">No role</span>
                    @endif
                </td>

                {{-- Asset count --}}
                <td style="text-align:center;">
                    <a href="{{ route('admin.assets.index') }}?assigned={{ $user->id }}"
                       style="font-family:var(--font-mono);font-size:13px;font-weight:600;color:{{ $user->assigned_assets_count > 0 ? 'var(--accent)' : 'var(--text-muted)' }};text-decoration:none;">
                        {{ $user->assigned_assets_count }}
                    </a>
                </td>

                {{-- Last login --}}
                <td>
                    <span style="font-size:12.5px;color:var(--text-muted);">
                        {{ $user->last_login_at?->diffForHumans() ?? 'Never' }}
                    </span>
                </td>

                {{-- Status badge --}}
                <td>
                    <span class="badge {{ $user->is_active ? 'badge-green' : 'badge-red' }}">
                        <span class="badge-dot" style="background:{{ $user->is_active ? 'var(--green)' : 'var(--red)' }};"></span>
                        {{ $user->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </td>

                {{-- Actions --}}
                <td>
                    <div style="display:flex;justify-content:flex-end;gap:4px;">
                        <a href="{{ route('admin.users.show', $user) }}"
                           class="btn btn-ghost btn-sm btn-icon" title="View">
                            <i data-lucide="eye" style="width:14px;height:14px;"></i>
                        </a>
                        <a href="{{ route('admin.users.edit', $user) }}"
                           class="btn btn-ghost btn-sm btn-icon" title="Edit">
                            <i data-lucide="pencil" style="width:14px;height:14px;"></i>
                        </a>

                        {{-- Toggle active --}}
                        <form method="POST" action="{{ route('admin.users.toggle-active', $user) }}">
                            @csrf
                            <button type="submit"
                                    class="btn btn-ghost btn-sm btn-icon"
                                    title="{{ $user->is_active ? 'Deactivate' : 'Activate' }}"
                                    style="color:{{ $user->is_active ? 'var(--yellow)' : 'var(--green)' }};">
                                <i data-lucide="{{ $user->is_active ? 'user-x' : 'user-check' }}" style="width:14px;height:14px;"></i>
                            </button>
                        </form>

                        {{-- Delete (cannot self-delete) --}}
                        @if($user->id !== auth()->id())
                        <form method="POST"
                              action="{{ route('admin.users.destroy', $user) }}"
                              onsubmit="return confirm('Delete {{ addslashes($user->name) }}? This cannot be undone.')">
                            @csrf @method('DELETE')
                            <button class="btn btn-ghost btn-sm btn-icon" style="color:var(--red);" title="Delete">
                                <i data-lucide="trash-2" style="width:14px;height:14px;"></i>
                            </button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7">
                    <div class="empty-state" style="padding:48px 0;">
                        <div class="empty-state-icon"><i data-lucide="users" style="width:26px;height:26px;"></i></div>
                        <div class="empty-state-title">No users found</div>
                        @if(request()->hasAny(['search','role','status']))
                        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary btn-sm" style="margin-top:12px;">Clear filters</a>
                        @else
                        <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm" style="margin-top:12px;">
                            <i data-lucide="user-plus"></i> Create first user
                        </a>
                        @endif
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Pagination --}}
    @if($users->hasPages())
    <div style="padding:14px 20px;border-top:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;">
        <div style="font-size:13px;color:var(--text-muted);">
            Showing {{ $users->firstItem() }}–{{ $users->lastItem() }} of {{ $users->total() }} users
        </div>
        <div class="pagination">
            @if(!$users->onFirstPage())
            <a href="{{ $users->previousPageUrl() }}" class="page-link">
                <i data-lucide="chevron-left" style="width:14px;height:14px;"></i>
            </a>
            @endif
            @foreach($users->getUrlRange(max(1, $users->currentPage()-2), min($users->lastPage(), $users->currentPage()+2)) as $page => $url)
            <a href="{{ $url }}" class="page-link {{ $page == $users->currentPage() ? 'active' : '' }}">{{ $page }}</a>
            @endforeach
            @if($users->hasMorePages())
            <a href="{{ $users->nextPageUrl() }}" class="page-link">
                <i data-lucide="chevron-right" style="width:14px;height:14px;"></i>
            </a>
            @endif
        </div>
    </div>
    @endif
</div>
@endsection