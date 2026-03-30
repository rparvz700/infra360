@extends('layouts.app')
@section('title', $user->name)
@section('breadcrumb-root', 'Users')
@section('breadcrumb', $user->name)

@section('content')
<div class="page-header fade-up">
    <div style="display:flex;align-items:center;gap:14px;">
        <div style="width:56px;height:56px;border-radius:50%;background:linear-gradient(135deg,var(--accent-dim),var(--purple));display:grid;place-items:center;font-size:20px;font-weight:700;color:white;flex-shrink:0;">
            {{ strtoupper(substr($user->name, 0, 2)) }}
        </div>
        <div>
            <div class="page-title">{{ $user->name }}</div>
            <div style="display:flex;align-items:center;gap:8px;margin-top:5px;flex-wrap:wrap;">
                <span style="font-size:13px;color:var(--text-muted);">{{ $user->email }}</span>
                @if($user->roles->first())
                <span class="badge badge-purple">{{ ucwords(str_replace('-', ' ', $user->roles->first()->name)) }}</span>
                @endif
                <span class="badge {{ $user->is_active ? 'badge-green' : 'badge-red' }}">
                    <span class="badge-dot" style="background:{{ $user->is_active ? 'var(--green)' : 'var(--red)' }};"></span>
                    {{ $user->is_active ? 'Active' : 'Inactive' }}
                </span>
            </div>
        </div>
    </div>
    <div class="page-actions">
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
            <i data-lucide="arrow-left"></i> All Users
        </a>
        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-primary">
            <i data-lucide="pencil"></i> Edit
        </a>
    </div>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;">

    {{-- ── LEFT ─────────────────────────────────────────────────────────────── --}}
    <div>

        {{-- Assigned Assets --}}
        <div class="card fade-up mb-4">
            <div class="card-header">
                <div>
                    <div class="card-title">Assigned Assets</div>
                    <div class="card-subtitle">
                        {{ $user->assigned_assets_count }} asset{{ $user->assigned_assets_count !== 1 ? 's' : '' }} currently assigned
                    </div>
                </div>
                @if($user->assigned_assets_count > 0)
                <a href="{{ route('admin.assets.index') }}?assigned={{ $user->id }}" class="btn btn-ghost btn-sm">
                    View all <i data-lucide="arrow-right" style="width:13px;height:13px;"></i>
                </a>
                @endif
            </div>

            @forelse($user->assignedAssets->take(8) as $asset)
            <div style="display:flex;align-items:center;gap:12px;padding:11px 0;border-bottom:1px solid var(--border);">
                {{-- Category icon placeholder --}}
                <div style="width:34px;height:34px;border-radius:9px;background:var(--bg-elevated);display:grid;place-items:center;flex-shrink:0;">
                    <i data-lucide="{{ $asset->category?->icon ?? 'monitor' }}" style="width:15px;height:15px;color:var(--accent);"></i>
                </div>

                <div style="flex:1;min-width:0;">
                    <a href="{{ route('admin.assets.show', $asset) }}"
                       style="font-weight:500;font-size:13.5px;color:var(--text-primary);text-decoration:none;display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"
                       onmouseover="this.style.color='var(--accent)'"
                       onmouseout="this.style.color='var(--text-primary)'">
                        {{ $asset->name }}
                    </a>
                    <div style="font-size:12px;color:var(--text-muted);font-family:var(--font-mono);">
                        {{ $asset->asset_tag }}
                        @if($asset->category) &middot; {{ $asset->category->name }}@endif
                    </div>
                </div>

                @if($asset->stockStatus)
                <span class="badge" style="background:{{ $asset->stockStatus->color }}22;color:{{ $asset->stockStatus->color }};border:1px solid {{ $asset->stockStatus->color }}44;flex-shrink:0;">
                    {{ $asset->stockStatus->name }}
                </span>
                @endif

                {{-- Return button --}}
                <form method="POST" action="{{ route('admin.assets.return', $asset) }}"
                      onsubmit="return confirm('Mark {{ addslashes($asset->name) }} as returned?')">
                    @csrf
                    <button type="submit"
                            class="btn btn-ghost btn-sm btn-icon"
                            style="color:var(--yellow);flex-shrink:0;"
                            title="Return asset">
                        <i data-lucide="undo-2" style="width:13px;height:13px;"></i>
                    </button>
                </form>
            </div>
            @empty
            <div class="empty-state" style="padding:32px 0;">
                <div class="empty-state-icon"><i data-lucide="monitor" style="width:20px;height:20px;"></i></div>
                <div class="empty-state-title" style="font-size:13.5px;">No assets assigned</div>
            </div>
            @endforelse

            @if($user->assigned_assets_count > 8)
            <div style="padding-top:12px;text-align:center;">
                <a href="{{ route('admin.assets.index') }}?assigned={{ $user->id }}"
                   style="font-size:13px;color:var(--accent);text-decoration:none;">
                    +{{ $user->assigned_assets_count - 8 }} more assets
                </a>
            </div>
            @endif
        </div>

    </div>

    {{-- ── RIGHT ────────────────────────────────────────────────────────────── --}}
    <div>

        {{-- Profile details --}}
        <div class="card fade-up mb-4">
            <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:var(--text-muted);margin-bottom:16px;">Profile</div>
            @foreach([
                ['Username',    $user->username,                    false],
                ['Department',  $user->department,                  false],
                ['Job Title',   $user->job_title,                   false],
                ['Phone',       $user->phone,                       true],
                ['Location',    $user->location?->full_path,        false],
                ['Last Login',  $user->last_login_at?->format('M j, Y H:i') ?? 'Never', false],
                ['Member Since',$user->created_at->format('M j, Y'), false],
            ] as [$label, $value, $mono])
            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:10px;gap:8px;">
                <span style="font-size:12.5px;color:var(--text-muted);flex-shrink:0;">{{ $label }}</span>
                <span style="font-size:13px;text-align:right;{{ $mono ? 'font-family:var(--font-mono);' : '' }}color:var(--text-secondary);">
                    {{ $value ?: '—' }}
                </span>
            </div>
            @endforeach
        </div>

        {{-- Danger zone (cannot delete self) --}}
        @if($user->id !== auth()->id())
        <div class="card fade-up" style="border-color:rgba(255,77,109,0.2);">
            <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:var(--red);margin-bottom:12px;">Danger Zone</div>
            @if($user->assigned_assets_count > 0)
            <p style="font-size:12.5px;color:var(--text-muted);margin-bottom:12px;">
                Return all {{ $user->assigned_assets_count }} assigned asset(s) before deleting or deactivating this user.
            </p>
            @endif
            <form method="POST" action="{{ route('admin.users.toggle-active', $user) }}">
                @csrf
                <button type="submit" class="btn btn-danger w-full"
                        style="justify-content:center;margin-bottom:12px;color:{{ $user->is_active ? 'var(--yellow)' : 'var(--green)' }};">
                    <i data-lucide="{{ $user->is_active ? 'user-x' : 'user-check' }}"></i>
                    {{ $user->is_active ? 'Deactivate Account' : 'Activate Account' }}
                </button>
            </form>
            <form method="POST"
                  action="{{ route('admin.users.destroy', $user) }}"
                  onsubmit="return confirm('Permanently delete {{ addslashes($user->name) }}? This cannot be undone.')">
                @csrf @method('DELETE')
                <button class="btn btn-danger w-full"
                        style="justify-content:center;"
                        {{ $user->assigned_assets_count > 0 ? 'disabled' : '' }}>
                    <i data-lucide="trash-2"></i> Delete User
                </button>
            </form>
        </div>
        @endif

    </div>
</div>
@endsection