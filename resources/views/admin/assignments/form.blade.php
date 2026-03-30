@extends('layouts.app')
@section('title', ($mode ?? 'assign') === 'transfer' ? 'Transfer Asset' : 'Assign Asset')
@section('breadcrumb-root', 'Assets')
@section('breadcrumb', ($mode ?? 'assign') === 'transfer' ? 'Transfer' : 'Assign')

@section('content')
@php $isTransfer = ($mode ?? 'assign') === 'transfer'; @endphp

<div class="page-header fade-up">
    <div>
        <div class="page-title">{{ $isTransfer ? 'Transfer Asset' : 'Assign Asset' }}</div>
        <div class="page-subtitle">
            {{ $isTransfer ? 'Move this asset from its current user to a new assignee' : 'Assign this asset to a staff member' }}
        </div>
    </div>
    <a href="{{ route('admin.assets.show', $asset) }}" class="btn btn-secondary">
        <i data-lucide="arrow-left"></i> Back to Asset
    </a>
</div>

<div style="max-width:640px;">

    {{-- Asset Summary Card --}}
    <div class="card fade-up mb-4" style="border-color:rgba(0,212,255,0.2);">
        <div style="display:flex;align-items:center;gap:14px;">
            <div style="width:48px;height:48px;border-radius:13px;background:rgba(0,212,255,0.08);border:1px solid rgba(0,212,255,0.2);display:grid;place-items:center;flex-shrink:0;">
                <i data-lucide="monitor" style="width:22px;height:22px;color:var(--accent);"></i>
            </div>
            <div style="flex:1;">
                <div style="font-weight:700;font-size:16px;">{{ $asset->name }}</div>
                <div style="display:flex;align-items:center;gap:10px;margin-top:4px;">
                    <span style="font-family:var(--font-mono);font-size:12.5px;color:var(--text-muted);">{{ $asset->asset_tag }}</span>
                    @if($asset->category)<span class="badge badge-gray">{{ $asset->category->name }}</span>@endif
                    @if($asset->stockStatus)
                    <span class="badge" style="background:{{ $asset->stockStatus->color }}22;color:{{ $asset->stockStatus->color }};border:1px solid {{ $asset->stockStatus->color }}44;">{{ $asset->stockStatus->name }}</span>
                    @endif
                </div>
            </div>
        </div>

        @if($isTransfer && $asset->assignedUser)
        <div style="margin-top:16px;padding-top:16px;border-top:1px solid var(--border);">
            <div style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.6px;color:var(--text-muted);margin-bottom:10px;">Currently Assigned To</div>
            <div style="display:flex;align-items:center;gap:10px;">
                <div style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,var(--accent-dim),var(--purple));display:grid;place-items:center;font-size:12px;font-weight:700;color:white;flex-shrink:0;">{{ strtoupper(substr($asset->assignedUser->name,0,2)) }}</div>
                <div>
                    <div style="font-weight:600;font-size:13.5px;">{{ $asset->assignedUser->name }}</div>
                    <div style="font-size:12px;color:var(--text-muted);">{{ $asset->assignedUser->department }} · Since {{ $asset->assigned_at?->format('M j, Y') }}</div>
                </div>
                <i data-lucide="arrow-right" style="width:16px;height:16px;color:var(--text-muted);margin-left:auto;"></i>
            </div>
        </div>
        @endif
    </div>

    {{-- Assignment Form --}}
    <form method="POST" action="{{ $isTransfer ? route('admin.assets.transfer', $asset) : route('admin.assets.assign', $asset) }}" x-data="assignForm()">
        @csrf

        @if($errors->any())
        <div class="alert alert-error mb-4">
            <i data-lucide="alert-circle" style="width:16px;height:16px;flex-shrink:0;"></i>
            <div>@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
        </div>
        @endif

        <div class="card fade-up mb-4">
            <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:var(--text-muted);margin-bottom:18px;">
                {{ $isTransfer ? 'New Assignee' : 'Assign To' }}
            </div>

            <div class="form-group">
                <label class="form-label">Select User <span class="required">*</span></label>
                <select name="user_id" class="form-control" @change="selectUser($event.target)" required>
                    <option value="">Choose a user…</option>
                    @foreach($users as $u)
                    @if(!$isTransfer || $u->id !== $asset->assigned_to)
                    <option value="{{ $u->id }}"
                        data-name="{{ $u->name }}"
                        data-dept="{{ $u->department }}"
                        data-initials="{{ strtoupper(substr($u->name,0,2)) }}"
                        data-assets="{{ $u->assigned_assets_count ?? 0 }}"
                        {{ old('user_id') == $u->id ? 'selected' : '' }}>
                        {{ $u->name }} — {{ $u->department }}
                    </option>
                    @endif
                    @endforeach
                </select>
            </div>

            {{-- Selected User Preview --}}
            <div x-show="selected.name" x-transition style="background:var(--bg-elevated);border:1px solid var(--border);border-radius:10px;padding:14px 16px;margin-bottom:16px;display:flex;align-items:center;gap:12px;">
                <div style="width:40px;height:40px;border-radius:50%;background:linear-gradient(135deg,var(--accent-dim),var(--purple));display:grid;place-items:center;font-size:13px;font-weight:700;color:white;flex-shrink:0;" x-text="selected.initials"></div>
                <div style="flex:1;">
                    <div style="font-weight:600;font-size:14px;" x-text="selected.name"></div>
                    <div style="font-size:12.5px;color:var(--text-muted);" x-text="selected.dept"></div>
                </div>
                <div style="text-align:right;">
                    <div style="font-family:var(--font-mono);font-size:18px;font-weight:700;color:var(--accent);" x-text="selected.assets"></div>
                    <div style="font-size:11px;color:var(--text-muted);">assets</div>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Assigned Date</label>
                <input type="date" name="assigned_at" value="{{ old('assigned_at', now()->format('Y-m-d')) }}" class="form-control form-control-mono">
            </div>

            <div class="form-group">
                <label class="form-label">Expected Return Date <span style="color:var(--text-muted);font-size:12px;">(optional)</span></label>
                <input type="date" name="expected_return_at" value="{{ old('expected_return_at') }}" class="form-control form-control-mono">
            </div>

            <div class="form-group" style="margin-bottom:0;">
                <label class="form-label">Notes</label>
                <textarea name="notes" class="form-control" rows="3" placeholder="{{ $isTransfer ? 'Reason for transfer…' : 'Assignment notes…' }}">{{ old('notes') }}</textarea>
            </div>
        </div>

        <div style="display:flex;justify-content:flex-end;gap:10px;">
            <a href="{{ route('admin.assets.show', $asset) }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">
                <i data-lucide="{{ $isTransfer ? 'arrow-right-left' : 'user-plus' }}"></i>
                {{ $isTransfer ? 'Transfer Asset' : 'Assign Asset' }}
            </button>
        </div>
    </form>
</div>

@endsection

@push('scripts')
<script>
function assignForm() {
    return {
        selected: { name: '', dept: '', initials: '', assets: 0 },
        selectUser(sel) {
            const opt = sel.options[sel.selectedIndex];
            this.selected = {
                name:     opt.dataset.name    || '',
                dept:     opt.dataset.dept    || '',
                initials: opt.dataset.initials || '',
                assets:   opt.dataset.assets  || 0,
            };
        }
    };
}
</script>
@endpush