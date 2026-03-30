@extends('layouts.app')
@section('title', $asset->name)
@section('breadcrumb-root', 'My Assets')
@section('breadcrumb', $asset->name)

@section('content')
<div class="page-header fade-up">
    <div style="display:flex;align-items:center;gap:14px;">
        <div style="width:52px;height:52px;border-radius:14px;background:rgba(0,212,255,0.08);border:1px solid rgba(0,212,255,0.2);display:grid;place-items:center;">
            <i data-lucide="{{ $asset->category?->icon ?: 'monitor' }}" style="width:24px;height:24px;color:var(--accent);"></i>
        </div>
        <div>
            <div class="page-title">{{ $asset->name }}</div>
            <div style="display:flex;align-items:center;gap:8px;margin-top:4px;">
                <span style="font-family:var(--font-mono);font-size:12.5px;color:var(--text-muted);">{{ $asset->asset_tag }}</span>
                @if($asset->stockStatus)
                <span class="badge" style="background:{{ $asset->stockStatus->color }}22;color:{{ $asset->stockStatus->color }};border:1px solid {{ $asset->stockStatus->color }}44;">{{ $asset->stockStatus->name }}</span>
                @endif
            </div>
        </div>
    </div>
    <div class="page-actions">
        <a href="{{ route('user.tickets.create') }}?asset_id={{ $asset->id }}" class="btn btn-primary">
            <i data-lucide="ticket-plus"></i> Report Issue
        </a>
    </div>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;">
    <div>
        {{-- Details --}}
        <div class="card fade-up mb-4">
            <div class="card-header"><div class="card-title">Asset Details</div></div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:0;">
                @foreach([
                    ['Category',     $asset->category?->name],
                    ['Manufacturer', $asset->manufacturer],
                    ['Model',        $asset->model],
                    ['Serial No.',   $asset->serial_number],
                    ['Location',     $asset->location?->full_path],
                    ['Vendor',       $asset->vendor?->name],
                ] as $i => [$label, $value])
                <div style="padding:12px 16px;{{ $i % 2 === 0 ? 'border-right:1px solid var(--border);' : '' }}border-bottom:1px solid var(--border);">
                    <div style="font-size:11.5px;color:var(--text-muted);font-weight:600;text-transform:uppercase;letter-spacing:0.6px;margin-bottom:4px;">{{ $label }}</div>
                    <div style="font-size:13.5px;">{{ $value ?: '—' }}</div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Custom Attributes --}}
        @if($asset->attributeValues->count())
        <div class="card fade-up mb-4">
            <div class="card-header"><div class="card-title">Specifications</div></div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:0;">
                @foreach($asset->category->attributes as $i => $attr)
                @php $val = $asset->attributeValues->firstWhere('attribute_id', $attr->id); @endphp
                <div style="padding:12px 16px;{{ $i % 2 === 0 ? 'border-right:1px solid var(--border);' : '' }}border-bottom:1px solid var(--border);">
                    <div style="font-size:11.5px;color:var(--text-muted);font-weight:600;text-transform:uppercase;letter-spacing:0.6px;margin-bottom:4px;">{{ $attr->name }}</div>
                    <div style="font-size:13.5px;">
                        @if($val && $val->value !== null && $val->value !== '')
                            @if($attr->type === 'boolean') <span class="badge {{ $val->value ? 'badge-green' : 'badge-gray' }}">{{ $val->value ? 'Yes' : 'No' }}</span>
                            @elseif($attr->type === 'url') <a href="{{ $val->value }}" target="_blank" style="color:var(--accent);">{{ $val->value }}</a>
                            @else {{ $val->value }}{{ $attr->unit ? ' '.$attr->unit : '' }} @endif
                        @else <span class="text-muted">—</span> @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- My Tickets for this asset --}}
        <div class="card fade-up">
            <div class="card-header">
                <div class="card-title">Support Tickets</div>
                <a href="{{ route('user.tickets.create') }}?asset_id={{ $asset->id }}" class="btn btn-primary btn-sm"><i data-lucide="plus"></i> New Ticket</a>
            </div>
            @forelse($tickets as $ticket)
            <a href="{{ route('user.tickets.show', $ticket) }}" style="display:flex;align-items:center;gap:12px;padding:12px 0;border-bottom:1px solid var(--border);text-decoration:none;color:var(--text-primary);transition:padding-left 0.15s;" onmouseover="this.style.paddingLeft='6px'" onmouseout="this.style.paddingLeft='0'">
                <div style="width:36px;height:36px;border-radius:9px;background:rgba(255,209,102,0.08);border:1px solid rgba(255,209,102,0.2);display:grid;place-items:center;flex-shrink:0;">
                    <i data-lucide="ticket" style="width:16px;height:16px;color:var(--yellow);"></i>
                </div>
                <div style="flex:1;">
                    <div style="font-weight:500;font-size:13.5px;">{{ $ticket->title }}</div>
                    <div style="font-size:12px;color:var(--text-muted);">{{ $ticket->ticket_number }} · {{ $ticket->created_at->diffForHumans() }}</div>
                </div>
                <span class="badge badge-{{ $ticket->status_badge_color }}">{{ ucfirst($ticket->status) }}</span>
            </a>
            @empty
            <div class="empty-state" style="padding:28px 0;">
                <div style="font-size:13.5px;color:var(--text-muted);">No tickets for this asset</div>
            </div>
            @endforelse
        </div>
    </div>

    <div>
        {{-- Warranty Card --}}
        <div class="card fade-up mb-4" style="{{ $asset->warranty_expiry?->isPast() ? 'border-color:rgba(255,77,109,0.3);' : ($asset->warranty_expiry?->diffInDays(now()) <= 30 ? 'border-color:rgba(255,209,102,0.3);' : '') }}">
            <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:var(--text-muted);margin-bottom:14px;">Warranty</div>
            @if($asset->warranty_expiry)
            @php
            $expired = $asset->warranty_expiry->isPast();
            $soon    = !$expired && $asset->warranty_expiry->diffInDays(now()) <= 30;
            $color   = $expired ? 'var(--red)' : ($soon ? 'var(--yellow)' : 'var(--green)');
            @endphp
            <div style="font-size:28px;font-weight:700;font-family:var(--font-mono);color:{{ $color }};margin-bottom:4px;">
                {{ $asset->warranty_expiry->format('M j, Y') }}
            </div>
            <div style="font-size:13px;color:{{ $color }};">
                {{ $expired ? 'Warranty expired '.abs($asset->warranty_expiry->diffInDays(now())).' days ago' : ($soon ? 'Expiring in '.$asset->warranty_expiry->diffInDays(now()).' days' : 'Valid — '.$asset->warranty_expiry->diffForHumans()) }}
            </div>
            @else
            <div style="color:var(--text-muted);font-size:13.5px;">No warranty information</div>
            @endif
        </div>

        {{-- Assignment Info --}}
        <div class="card fade-up mb-4">
            <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:var(--text-muted);margin-bottom:14px;">Assignment</div>
            <div style="display:flex;flex-direction:column;gap:10px;font-size:13px;color:var(--text-secondary);">
                <div style="display:flex;justify-content:space-between;"><span>Assigned</span><span style="color:var(--text-primary);">{{ $asset->assigned_at?->format('M j, Y') ?? '—' }}</span></div>
                <div style="display:flex;justify-content:space-between;"><span>Duration</span><span style="color:var(--text-primary);">{{ $asset->assigned_at?->diffForHumans(null, true) ?? '—' }}</span></div>
            </div>
        </div>

        {{-- Quick Help --}}
        <div class="card fade-up" style="background:rgba(0,212,255,0.04);border-color:rgba(0,212,255,0.15);">
            <div style="display:flex;align-items:flex-start;gap:12px;">
                <i data-lucide="circle-help" style="width:20px;height:20px;color:var(--accent);flex-shrink:0;margin-top:2px;"></i>
                <div>
                    <div style="font-weight:600;font-size:13.5px;margin-bottom:6px;">Need help with this asset?</div>
                    <div style="font-size:13px;color:var(--text-secondary);line-height:1.6;margin-bottom:12px;">Use the "Report Issue" button to raise a support ticket and our IT team will respond promptly.</div>
                    <a href="{{ route('user.tickets.create') }}?asset_id={{ $asset->id }}" class="btn btn-secondary btn-sm">
                        <i data-lucide="ticket-plus"></i> Report Issue
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection