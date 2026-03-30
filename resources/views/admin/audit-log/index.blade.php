@extends('layouts.app')
@section('title', 'Audit Log')
@section('breadcrumb-root', 'System')
@section('breadcrumb', 'Audit Log')

@section('content')
<div class="page-header fade-up">
    <div>
        <div class="page-title">Audit Log</div>
        <div class="page-subtitle">Complete history of all system activity</div>
    </div>
</div>

{{-- Filters --}}
<form method="GET" class="card fade-up mb-4" style="padding:16px 20px;">
    <div style="display:grid;grid-template-columns:1fr 1fr 1fr 1fr auto;gap:12px;align-items:flex-end;">
        <div>
            <label class="form-label" style="margin-bottom:4px;">User</label>
            <select name="causer_id" class="form-control">
                <option value="">All users</option>
                @foreach($users as $u)
                <option value="{{ $u->id }}" {{ request('causer_id') == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label" style="margin-bottom:4px;">Module</label>
            <select name="log_name" class="form-control">
                <option value="">All modules</option>
                @foreach($logNames as $n)
                <option value="{{ $n }}" {{ request('log_name') === $n ? 'selected' : '' }}>{{ ucwords(str_replace('_',' ',$n)) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label" style="margin-bottom:4px;">Event</label>
            <select name="event" class="form-control">
                <option value="">All events</option>
                @foreach($events as $e)
                <option value="{{ $e }}" {{ request('event') === $e ? 'selected' : '' }}>{{ ucfirst($e) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label" style="margin-bottom:4px;">Date Range</label>
            <div style="display:flex;gap:6px;">
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control form-control-mono" style="width:50%;">
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control form-control-mono" style="width:50%;">
            </div>
        </div>
        <div style="display:flex;gap:8px;">
            <button type="submit" class="btn btn-primary"><i data-lucide="search"></i></button>
            <a href="{{ route('admin.audit-log.index') }}" class="btn btn-secondary"><i data-lucide="x"></i></a>
        </div>
    </div>
</form>

{{-- Table --}}
<div class="table-wrap fade-up">
    <table>
        <thead>
            <tr>
                <th>Event</th>
                <th>Module</th>
                <th>Subject</th>
                <th>Performed By</th>
                <th>Changed Fields</th>
                <th>Time</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($logs as $log)
            <tr>
                <td>
                    @php
                        $eventColor = match($log->event) {
                            'created' => 'var(--green)',
                            'deleted' => 'var(--red)',
                            'updated' => 'var(--yellow)',
                            default   => 'var(--accent)',
                        };
                    @endphp
                    <span class="badge" style="background:{{ $eventColor }}22;color:{{ $eventColor }};border:1px solid {{ $eventColor }}44;">
                        <span class="badge-dot" style="background:{{ $eventColor }};"></span>
                        {{ ucfirst($log->event ?? 'updated') }}
                    </span>
                </td>
                <td>
                    <span style="font-size:13px;color:var(--text-secondary);">{{ ucwords(str_replace('_',' ',$log->log_name ?? '')) }}</span>
                </td>
                <td>
                    <span style="font-family:var(--font-mono);font-size:12.5px;color:var(--text-secondary);">
                        {{ class_basename($log->subject_type ?? '—') }} #{{ $log->subject_id }}
                    </span>
                </td>
                <td>
                    @if($log->causer)
                    <div style="display:flex;align-items:center;gap:8px;">
                        <div style="width:26px;height:26px;border-radius:50%;background:linear-gradient(135deg,var(--accent-dim),var(--purple));display:grid;place-items:center;font-size:10px;font-weight:700;color:white;flex-shrink:0;">{{ strtoupper(substr($log->causer->name,0,2)) }}</div>
                        <span style="font-size:13px;">{{ $log->causer->name }}</span>
                    </div>
                    @else
                    <span class="badge badge-gray">System</span>
                    @endif
                </td>
                <td>
                    @php $props = $log->properties->toArray(); $changed = array_keys($props['attributes'] ?? $props ?? []); @endphp
                    @if($changed)
                    <div style="display:flex;flex-wrap:wrap;gap:4px;">
                        @foreach(array_slice($changed, 0, 3) as $field)
                        <code style="background:var(--bg-elevated);padding:1px 6px;border-radius:4px;font-size:11px;font-family:var(--font-mono);color:var(--text-secondary);">{{ $field }}</code>
                        @endforeach
                        @if(count($changed) > 3)
                        <span style="font-size:11.5px;color:var(--text-muted);">+{{ count($changed) - 3 }} more</span>
                        @endif
                    </div>
                    @else <span class="text-muted">—</span> @endif
                </td>
                <td>
                    <span style="font-size:12.5px;color:var(--text-muted);font-family:var(--font-mono);">{{ $log->created_at->diffForHumans() }}</span>
                </td>
                <td>
                    <a href="{{ route('admin.audit-log.show', $log) }}" class="btn btn-ghost btn-sm btn-icon" title="View details">
                        <i data-lucide="eye" style="width:14px;height:14px;"></i>
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7">
                    <div class="empty-state">
                        <div class="empty-state-icon"><i data-lucide="shield-check" style="width:24px;height:24px;"></i></div>
                        <div class="empty-state-title">No activity found</div>
                        <div class="empty-state-text">Activity will appear here as users interact with the system.</div>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    @if($logs->hasPages())
    <div style="padding:14px 20px;border-top:1px solid var(--border);display:flex;justify-content:flex-end;">
        {{ $logs->appends(request()->query())->links('components.pagination') }}
    </div>
    @endif
</div>
@endsection
