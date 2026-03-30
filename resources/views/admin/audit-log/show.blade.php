@extends('layouts.app')
@section('title', 'Audit Entry')
@section('breadcrumb-root', 'Audit Log')
@section('breadcrumb', 'Entry Detail')

@section('content')
<div class="page-header fade-up">
    <div>
        <div class="page-title">Audit Entry</div>
        <div class="page-subtitle">{{ $log->created_at->format('l, F j, Y \a\t H:i:s') }}</div>
    </div>
    <a href="{{ route('admin.audit-log.index') }}" class="btn btn-secondary"><i data-lucide="arrow-left"></i> Back to Log</a>
</div>

<div style="max-width:800px;">
    {{-- Summary --}}
    <div class="card fade-up mb-4">
        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px;">
            <div style="padding:16px;background:var(--bg-elevated);border-radius:10px;border:1px solid var(--border);">
                <div style="font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:0.8px;color:var(--text-muted);margin-bottom:8px;">Event</div>
                @php $ec = match($log->event) { 'created'=>'var(--green)', 'deleted'=>'var(--red)', 'updated'=>'var(--yellow)', default=>'var(--accent)' }; @endphp
                <span class="badge" style="background:{{ $ec }}22;color:{{ $ec }};border:1px solid {{ $ec }}44;font-size:13px;">
                    <span class="badge-dot" style="background:{{ $ec }};"></span>
                    {{ ucfirst($log->event ?? 'updated') }}
                </span>
            </div>
            <div style="padding:16px;background:var(--bg-elevated);border-radius:10px;border:1px solid var(--border);">
                <div style="font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:0.8px;color:var(--text-muted);margin-bottom:8px;">Subject</div>
                <div style="font-weight:600;font-size:13.5px;">{{ class_basename($log->subject_type ?? '—') }}</div>
                <div style="font-size:12px;color:var(--text-muted);font-family:var(--font-mono);">ID #{{ $log->subject_id }}</div>
            </div>
            <div style="padding:16px;background:var(--bg-elevated);border-radius:10px;border:1px solid var(--border);">
                <div style="font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:0.8px;color:var(--text-muted);margin-bottom:8px;">Performed By</div>
                @if($log->causer)
                <div style="display:flex;align-items:center;gap:8px;">
                    <div style="width:28px;height:28px;border-radius:50%;background:linear-gradient(135deg,var(--accent-dim),var(--purple));display:grid;place-items:center;font-size:10px;font-weight:700;color:white;flex-shrink:0;">{{ strtoupper(substr($log->causer->name,0,2)) }}</div>
                    <span style="font-weight:600;font-size:13.5px;">{{ $log->causer->name }}</span>
                </div>
                @else
                <span class="badge badge-gray">System</span>
                @endif
            </div>
        </div>
    </div>

    {{-- Changes --}}
    @php
    $props = $log->properties->toArray();
    $old = $props['old'] ?? [];
    $new = $props['attributes'] ?? $props ?? [];
    @endphp

    @if(!empty($new) || !empty($old))
    <div class="card fade-up mb-4">
        <div class="card-header">
            <div class="card-title">Changes</div>
            @if(!empty($old) && !empty($new))
            <div style="display:flex;gap:12px;font-size:12.5px;">
                <span style="display:flex;align-items:center;gap:6px;"><span style="width:10px;height:10px;background:rgba(255,77,109,0.3);border-radius:3px;display:inline-block;"></span>Before</span>
                <span style="display:flex;align-items:center;gap:6px;"><span style="width:10px;height:10px;background:rgba(0,229,160,0.3);border-radius:3px;display:inline-block;"></span>After</span>
            </div>
            @endif
        </div>

        @php $allKeys = array_unique(array_merge(array_keys($old), array_keys($new))); @endphp

        <table style="width:100%;border-collapse:collapse;">
            <thead>
                <tr>
                    <th style="padding:10px 16px;text-align:left;font-size:11px;font-weight:600;letter-spacing:0.8px;text-transform:uppercase;color:var(--text-muted);background:var(--bg-elevated);border-bottom:1px solid var(--border);">Field</th>
                    @if(!empty($old))<th style="padding:10px 16px;text-align:left;font-size:11px;font-weight:600;letter-spacing:0.8px;text-transform:uppercase;color:var(--text-muted);background:var(--bg-elevated);border-bottom:1px solid var(--border);">Before</th>@endif
                    <th style="padding:10px 16px;text-align:left;font-size:11px;font-weight:600;letter-spacing:0.8px;text-transform:uppercase;color:var(--text-muted);background:var(--bg-elevated);border-bottom:1px solid var(--border);">{{ empty($old) ? 'Value' : 'After' }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($allKeys as $key)
                @php
                $before = $old[$key] ?? null;
                $after  = $new[$key] ?? null;
                $changed = $before !== $after && !empty($old);
                @endphp
                <tr style="border-bottom:1px solid var(--border);">
                    <td style="padding:12px 16px;">
                        <code style="background:var(--bg-elevated);padding:2px 8px;border-radius:5px;font-family:var(--font-mono);font-size:12px;color:var(--text-secondary);">{{ $key }}</code>
                    </td>
                    @if(!empty($old))
                    <td style="padding:12px 16px;{{ $changed ? 'background:rgba(255,77,109,0.04);' : '' }}">
                        <span style="font-size:13px;color:{{ $changed ? 'var(--red)' : 'var(--text-secondary)' }};">
                            {{ is_array($before) ? json_encode($before) : ($before ?? '—') }}
                        </span>
                    </td>
                    @endif
                    <td style="padding:12px 16px;{{ $changed ? 'background:rgba(0,229,160,0.04);' : '' }}">
                        <span style="font-size:13px;color:{{ $changed ? 'var(--green)' : 'var(--text-secondary)' }};">
                            {{ is_array($after) ? json_encode($after) : ($after ?? '—') }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    {{-- Batch info --}}
    @if($log->batch_uuid)
    <div class="card fade-up" style="padding:14px 20px;">
        <div style="display:flex;align-items:center;gap:10px;">
            <i data-lucide="layers" style="width:16px;height:16px;color:var(--text-muted);"></i>
            <span style="font-size:13px;color:var(--text-muted);">Part of batch operation</span>
            <code style="background:var(--bg-elevated);padding:2px 8px;border-radius:5px;font-family:var(--font-mono);font-size:12px;color:var(--accent);">{{ $log->batch_uuid }}</code>
        </div>
    </div>
    @endif
</div>
@endsection