@extends('layouts.app')
@section('title', 'Stock Statuses')
@section('breadcrumb-root', 'Inventory')
@section('breadcrumb', 'Stock Statuses')

@section('content')
<div class="page-header fade-up">
    <div>
        <div class="page-title">Stock Statuses</div>
        <div class="page-subtitle">Define the lifecycle states assets can be in</div>
    </div>
    <a href="{{ route('admin.stock-statuses.create') }}" class="btn btn-primary"><i data-lucide="plus"></i> New Status</a>
</div>

<div style="max-width:860px;">
    <div class="card fade-up" style="padding:0;">
        <table style="width:100%;border-collapse:collapse;">
            <thead>
                <tr>
                    <th style="padding:11px 20px;text-align:left;font-size:11px;font-weight:600;letter-spacing:0.8px;text-transform:uppercase;color:var(--text-muted);background:var(--bg-elevated);border-bottom:1px solid var(--border);">Status</th>
                    <th style="padding:11px 16px;text-align:left;font-size:11px;font-weight:600;letter-spacing:0.8px;text-transform:uppercase;color:var(--text-muted);background:var(--bg-elevated);border-bottom:1px solid var(--border);">Preview</th>
                    <th style="padding:11px 16px;text-align:left;font-size:11px;font-weight:600;letter-spacing:0.8px;text-transform:uppercase;color:var(--text-muted);background:var(--bg-elevated);border-bottom:1px solid var(--border);">Assets</th>
                    <th style="padding:11px 16px;text-align:left;font-size:11px;font-weight:600;letter-spacing:0.8px;text-transform:uppercase;color:var(--text-muted);background:var(--bg-elevated);border-bottom:1px solid var(--border);">Type</th>
                    <th style="padding:11px 16px;text-align:right;font-size:11px;font-weight:600;letter-spacing:0.8px;text-transform:uppercase;color:var(--text-muted);background:var(--bg-elevated);border-bottom:1px solid var(--border);"></th>
                </tr>
            </thead>
            <tbody>
                @forelse($statuses as $status)
                <tr style="border-bottom:1px solid var(--border);">
                    <td style="padding:14px 20px;">
                        <div style="display:flex;align-items:center;gap:10px;">
                            <div style="width:10px;height:10px;border-radius:50%;background:{{ $status->color }};box-shadow:0 0 8px {{ $status->color }}88;flex-shrink:0;"></div>
                            <div>
                                <div style="font-weight:600;font-size:13.5px;">{{ $status->name }}</div>
                                @if($status->description)<div style="font-size:12px;color:var(--text-muted);">{{ $status->description }}</div>@endif
                            </div>
                        </div>
                    </td>
                    <td style="padding:14px 16px;">
                        <span class="badge" style="background:{{ $status->color }}22;color:{{ $status->color }};border:1px solid {{ $status->color }}44;">
                            <span class="badge-dot" style="background:{{ $status->color }};"></span>
                            {{ $status->name }}
                        </span>
                    </td>
                    <td style="padding:14px 16px;font-family:var(--font-mono);font-size:14px;font-weight:600;">{{ $status->assets_count }}</td>
                    <td style="padding:14px 16px;">
                        @if($status->is_system)
                        <span class="badge badge-purple"><i data-lucide="lock" style="width:10px;height:10px;"></i> System</span>
                        @else
                        <span class="badge badge-gray">Custom</span>
                        @endif
                    </td>
                    <td style="padding:14px 16px;text-align:right;">
                        <div style="display:flex;justify-content:flex-end;gap:4px;">
                            @if(!$status->is_system)
                            <a href="{{ route('admin.stock-statuses.edit', $status) }}" class="btn btn-ghost btn-sm btn-icon"><i data-lucide="pencil" style="width:14px;height:14px;"></i></a>
                            <form method="POST" action="{{ route('admin.stock-statuses.destroy', $status) }}" onsubmit="return confirm('Delete this status?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-ghost btn-sm btn-icon" style="color:var(--red);"><i data-lucide="trash-2" style="width:14px;height:14px;"></i></button>
                            </form>
                            @else
                            <span class="text-muted" style="font-size:12px;padding:6px 10px;">Protected</span>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5">
                    <div class="empty-state"><div class="empty-state-title">No statuses found</div></div>
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection