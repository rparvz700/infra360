@extends('layouts.app')
@section('title', $asset->name)
@section('breadcrumb-root', 'Assets')
@section('breadcrumb', $asset->name)

@section('content')
<div class="page-header fade-up">
    <div style="display:flex;align-items:center;gap:16px;">
        <div style="width:52px;height:52px;border-radius:14px;background:var(--bg-elevated);border:1px solid var(--border);display:grid;place-items:center;">
            <i data-lucide="monitor" style="width:24px;height:24px;color:var(--accent);"></i>
        </div>
        <div>
            <div class="page-title">{{ $asset->name }}</div>
            <div style="display:flex;align-items:center;gap:10px;margin-top:4px;">
                <span class="mono text-muted" style="font-size:13px;">{{ $asset->asset_tag }}</span>
                @if($asset->stockStatus)
                <span class="badge" style="background:{{ $asset->stockStatus->color }}22;color:{{ $asset->stockStatus->color }};border:1px solid {{ $asset->stockStatus->color }}44;">
                    <span class="badge-dot" style="background:{{ $asset->stockStatus->color }};"></span>
                    {{ $asset->stockStatus->name }}
                </span>
                @endif
            </div>
        </div>
    </div>
    <div class="page-actions">
        <a href="{{ route('admin.assets.operation.qr', $asset) }}" target="_blank" class="btn btn-secondary">
            <i data-lucide="qr-code"></i> QR Code
        </a>
        @if($asset->isAssigned())
        <form method="POST" action="{{ route('admin.assets.return', $asset) }}" x-data style="display:inline;">
            @csrf
            <button type="submit" class="btn btn-secondary" onclick="return confirm('Mark this asset as returned?')">
                <i data-lucide="undo-2"></i> Return Asset
            </button>
        </form>
        @else
        <a href="{{ route('admin.assets.assign', $asset) }}" class="btn btn-secondary">
            <i data-lucide="user-plus"></i> Assign
        </a>
        @endif
        <a href="{{ route('admin.assets.edit', $asset) }}" class="btn btn-primary">
            <i data-lucide="pencil"></i> Edit
        </a>
    </div>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;">

    {{-- Left Column --}}
    <div>

        {{-- Core Details --}}
        <div class="card fade-up mb-4">
            <div class="card-header">
                <div class="card-title">Asset Details</div>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:0;">
                @php
                $details = [
                    ['Serial Number', $asset->serial_number, 'mono'],
                    ['Model', $asset->model],
                    ['Manufacturer', $asset->manufacturer],
                    ['Category', $asset->category?->name],
                    ['Vendor', $asset->vendor?->name],
                    ['Location', $asset->location?->full_path],
                    ['Purchase Date', $asset->purchase_date?->format('M j, Y')],
                    ['Purchase Cost', $asset->purchase_cost ? '$'.number_format($asset->purchase_cost, 2) : null, 'mono'],
                    ['Invoice #', $asset->invoice_number],
                    ['PO Number', $asset->purchase_order_number],
                    ['PR Number', $asset->purchase_requisition_number],
                    ['WCC Number', $asset->work_completion_certificate_number],
                    ['Warranty Expiry', $asset->warranty_expiry?->format('M j, Y')],
                    ['EOL Date', $asset->eol_date?->format('M j, Y')],
                ];
                @endphp
                @foreach($details as $i => $detail)
                    @php
                        $label = $detail[0];
                        $value = $detail[1] ?? null;
                        $class = $detail[2] ?? '';
                    @endphp
                <div style="padding:12px 16px;{{ $i % 2 === 0 ? 'border-right:1px solid var(--border);' : '' }}border-bottom:1px solid var(--border);">
                    <div style="font-size:11.5px;color:var(--text-muted);font-weight:600;text-transform:uppercase;letter-spacing:0.6px;margin-bottom:4px;">{{ $label }}</div>
                    <div style="font-size:13.5px;{{ $class === 'mono' ? 'font-family:var(--font-mono);' : '' }}">{{ $value ?: '—' }}</div>
                </div>
                @endforeach
            </div>
            @if($asset->notes)
            <div style="padding:16px;border-top:1px solid var(--border);">
                <div style="font-size:11.5px;color:var(--text-muted);font-weight:600;text-transform:uppercase;letter-spacing:0.6px;margin-bottom:6px;">Notes</div>
                <div style="font-size:13.5px;color:var(--text-secondary);line-height:1.7;">{{ $asset->notes }}</div>
            </div>
            @endif
        </div>

        {{-- Dynamic Attributes --}}
        @if($asset->attributeValues->count())
        <div class="card fade-up mb-4">
            <div class="card-header">
                <div class="card-title">{{ $asset->category?->name }} Attributes</div>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:0;">
                @foreach($asset->category->attributes as $i => $attr)
                @php $val = $asset->attributeValues->firstWhere('attribute_id', $attr->id); @endphp
                <div style="padding:12px 16px;{{ $i % 2 === 0 ? 'border-right:1px solid var(--border);' : '' }}border-bottom:1px solid var(--border);">
                    <div style="font-size:11.5px;color:var(--text-muted);font-weight:600;text-transform:uppercase;letter-spacing:0.6px;margin-bottom:4px;">{{ $attr->name }}</div>
                    <div style="font-size:13.5px;">
                        @if($val && $val->value)
                            @if($attr->type === 'boolean')
                                <span class="badge {{ $val->value ? 'badge-green' : 'badge-gray' }}">{{ $val->value ? 'Yes' : 'No' }}</span>
                            @elseif($attr->type === 'url')
                                <a href="{{ $val->value }}" target="_blank" style="color:var(--accent);">{{ $val->value }}</a>
                            @else
                                {{ $val->value }}{{ $attr->unit ? ' '.$attr->unit : '' }}
                            @endif
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Assignment History --}}
        <div class="card fade-up mb-4">
            <div class="card-header">
                <div class="card-title">Assignment History</div>
                <a href="{{ route('admin.assets.history', $asset) }}" class="btn btn-ghost btn-sm">Full history</a>
            </div>
            @forelse($asset->assignments->take(5) as $assignment)
            <div style="display:flex;align-items:flex-start;gap:12px;padding:12px 0;border-bottom:1px solid var(--border);">
                <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,var(--accent-dim),var(--purple));display:grid;place-items:center;font-size:11px;font-weight:700;color:white;flex-shrink:0;">{{ strtoupper(substr($assignment->user->name,0,2)) }}</div>
                <div style="flex:1;">
                    <div style="font-weight:500;font-size:13.5px;">{{ $assignment->user->name }}</div>
                    <div style="font-size:12px;color:var(--text-muted);">
                        {{ $assignment->assigned_at->format('M j, Y') }}
                        @if($assignment->returned_at) → {{ $assignment->returned_at->format('M j, Y') }}
                        @else <span class="badge badge-green" style="font-size:10.5px;">Current</span> @endif
                    </div>
                </div>
                <span class="badge {{ $assignment->status === 'active' ? 'badge-green' : 'badge-gray' }}">{{ ucfirst($assignment->status) }}</span>
            </div>
            @empty
            <div class="empty-state" style="padding:28px 0;">
                <div class="text-muted" style="font-size:13.5px;">Never assigned</div>
            </div>
            @endforelse
        </div>

        {{-- Tickets --}}
        @if($asset->tickets->count())
        <div class="card fade-up">
            <div class="card-header">
                <div class="card-title">Support Tickets</div>
                <span class="badge badge-cyan">{{ $asset->tickets->count() }}</span>
            </div>
            @foreach($asset->tickets as $ticket)
            <div style="display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:1px solid var(--border);">
                <div>
                    <div style="font-weight:500;font-size:13.5px;">{{ $ticket->title }}</div>
                    <div style="font-size:12px;color:var(--text-muted);">{{ $ticket->ticket_number }} · {{ $ticket->user->name }}</div>
                </div>
                <span class="badge badge-{{ $ticket->status_badge_color }}" style="margin-left:auto;">{{ ucfirst($ticket->status) }}</span>
            </div>
            @endforeach
        </div>
        @endif
    </div>

    {{-- Right Column --}}
    <div>

        {{-- Current Assignment --}}
        <div class="card fade-up mb-4" style="{{ $asset->isAssigned() ? 'border-color:rgba(0,229,160,0.3);' : '' }}">
            <div class="card-header">
                <div class="card-title">Current Assignment</div>
            </div>
            @if($asset->isAssigned() && $asset->assignedUser)
            <div style="text-align:center;padding:8px 0 16px;">
                <div style="width:56px;height:56px;border-radius:50%;background:linear-gradient(135deg,var(--accent-dim),var(--purple));display:grid;place-items:center;font-size:18px;font-weight:700;color:white;margin:0 auto 12px;">{{ strtoupper(substr($asset->assignedUser->name,0,2)) }}</div>
                <div style="font-weight:600;font-size:15px;">{{ $asset->assignedUser->name }}</div>
                <div style="font-size:13px;color:var(--text-muted);">{{ $asset->assignedUser->department }}</div>
                <div style="font-size:12px;color:var(--text-muted);margin-top:4px;">Since {{ $asset->assigned_at?->format('M j, Y') }}</div>
                <div style="display:flex;gap:8px;justify-content:center;margin-top:16px;">
                    <a href="{{ route('admin.users.show', $asset->assignedUser) }}" class="btn btn-secondary btn-sm">View User</a>
                    <!-- <a href="{{ route('admin.assets.transfer', $asset) }}" class="btn btn-ghost btn-sm">Transfer</a> -->
                </div>
            </div>
            @else
            <div class="empty-state" style="padding:24px 0;">
                <div class="empty-state-icon"><i data-lucide="user-x" style="width:20px;height:20px;"></i></div>
                <div class="empty-state-title">Unassigned</div>
                <a href="{{ route('admin.assets.assign', $asset) }}" class="btn btn-primary btn-sm" style="margin-top:12px;">
                    <i data-lucide="user-plus"></i> Assign Now
                </a>
            </div>
            @endif
        </div>

        {{-- Meta --}}
        <div class="card fade-up mb-4">
            <div class="card-title" style="margin-bottom:14px;font-size:13px;font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.6px;">Meta</div>
            <div style="font-size:12.5px;color:var(--text-secondary);">
                <div style="display:flex;justify-content:space-between;margin-bottom:8px;"><span>Added by</span><span style="color:var(--text-primary);">{{ $asset->createdBy?->name ?? '—' }}</span></div>
                <div style="display:flex;justify-content:space-between;margin-bottom:8px;"><span>Added on</span><span style="color:var(--text-primary);">{{ $asset->created_at->format('M j, Y') }}</span></div>
                <div style="display:flex;justify-content:space-between;margin-bottom:8px;"><span>Last updated</span><span style="color:var(--text-primary);">{{ $asset->updated_at->diffForHumans() }}</span></div>
                <div style="display:flex;justify-content:space-between;"><span>Updated by</span><span style="color:var(--text-primary);">{{ $asset->updatedBy?->name ?? '—' }}</span></div>
            </div>
        </div>

        {{-- Danger Zone --}}
        <div class="card fade-up" style="border-color:rgba(255,77,109,0.2);">
            <div class="card-title" style="margin-bottom:14px;font-size:13px;font-weight:600;color:var(--red);text-transform:uppercase;letter-spacing:0.6px;">Danger Zone</div>
            <form method="POST" action="{{ route('admin.assets.destroy', $asset) }}" x-data onsubmit="return confirm('Delete this asset? It can be recovered from trash.')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger w-full" style="justify-content:center;">
                    <i data-lucide="trash-2"></i> Delete Asset
                </button>
            </form>
        </div>
    </div>
</div>
@endsection