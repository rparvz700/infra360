@extends('layouts.app')
@section('title', 'My Dashboard')
@section('breadcrumb', 'My Dashboard')

@section('content')
<div class="page-header fade-up">
    <div>
        <div class="page-title">Welcome back, {{ explode(' ', auth()->user()->name)[0] }}</div>
        <div class="page-subtitle">Here are your assigned assets and open support tickets</div>
    </div>
    <a href="{{ route('user.tickets.create') }}" class="btn btn-primary">
        <i data-lucide="ticket-plus"></i> New Ticket
    </a>
</div>

{{-- Stats --}}
<div class="stats-grid fade-up">
    <div class="stat-card" style="--accent-color:var(--accent);--accent-glow:rgba(0,212,255,0.1);">
        <div class="stat-icon"><i data-lucide="monitor" style="width:20px;height:20px;"></i></div>
        <div class="stat-value">{{ $stats['total_assets'] }}</div>
        <div class="stat-label">Assigned Assets</div>
    </div>
    <div class="stat-card" style="--accent-color:var(--yellow);--accent-glow:rgba(255,209,102,0.1);">
        <div class="stat-icon"><i data-lucide="ticket" style="width:20px;height:20px;color:var(--yellow);"></i></div>
        <div class="stat-value" style="color:var(--yellow);">{{ $stats['open_tickets'] }}</div>
        <div class="stat-label">Open Tickets</div>
    </div>
</div>

<div class="grid-2">
    {{-- My Assets --}}
    <div class="card fade-up">
        <div class="card-header">
            <div class="card-title">My Assets</div>
            <a href="{{ route('user.assets.index') }}" class="btn btn-ghost btn-sm">View all</a>
        </div>
        @forelse($assignedAssets as $asset)
        <a href="{{ route('user.assets.show', $asset) }}" style="display:flex;align-items:center;gap:12px;padding:12px 0;border-bottom:1px solid var(--border);text-decoration:none;color:var(--text-primary);transition:padding 0.15s;" onmouseover="this.style.paddingLeft='6px'" onmouseout="this.style.paddingLeft='0'">
            <div style="width:38px;height:38px;border-radius:10px;background:var(--bg-elevated);border:1px solid var(--border);display:grid;place-items:center;flex-shrink:0;">
                <i data-lucide="monitor" style="width:17px;height:17px;color:var(--accent);"></i>
            </div>
            <div style="flex:1;min-width:0;">
                <div style="font-weight:600;font-size:13.5px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $asset->name }}</div>
                <div style="font-size:12px;color:var(--text-muted);font-family:var(--font-mono);">{{ $asset->asset_tag }}</div>
            </div>
            @if($asset->stockStatus)
            <span class="badge" style="background:{{ $asset->stockStatus->color }}22;color:{{ $asset->stockStatus->color }};border:1px solid {{ $asset->stockStatus->color }}44;">{{ $asset->stockStatus->name }}</span>
            @endif
        </a>
        @empty
        <div class="empty-state" style="padding:32px 0;">
            <div class="empty-state-icon"><i data-lucide="monitor-x" style="width:22px;height:22px;"></i></div>
            <div class="empty-state-title">No assets assigned</div>
            <div class="empty-state-text">Contact IT to get assets assigned to you.</div>
        </div>
        @endforelse
    </div>

    {{-- My Tickets --}}
    <div class="card fade-up">
        <div class="card-header">
            <div class="card-title">Open Tickets</div>
            <a href="{{ route('user.tickets.index') }}" class="btn btn-ghost btn-sm">View all</a>
        </div>
        @forelse($openTickets as $ticket)
        <a href="{{ route('user.tickets.show', $ticket) }}" style="display:flex;align-items:center;gap:12px;padding:12px 0;border-bottom:1px solid var(--border);text-decoration:none;color:var(--text-primary);transition:padding 0.15s;" onmouseover="this.style.paddingLeft='6px'" onmouseout="this.style.paddingLeft='0'">
            <div style="width:38px;height:38px;border-radius:10px;background:rgba(255,209,102,0.08);border:1px solid rgba(255,209,102,0.2);display:grid;place-items:center;flex-shrink:0;">
                <i data-lucide="ticket" style="width:17px;height:17px;color:var(--yellow);"></i>
            </div>
            <div style="flex:1;min-width:0;">
                <div style="font-weight:600;font-size:13.5px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $ticket->title }}</div>
                <div style="font-size:12px;color:var(--text-muted);">{{ $ticket->asset->name }} · {{ $ticket->ticket_number }}</div>
            </div>
            <span class="badge badge-{{ $ticket->status_badge_color }}">{{ ucfirst($ticket->status) }}</span>
        </a>
        @empty
        <div class="empty-state" style="padding:32px 0;">
            <div class="empty-state-icon"><i data-lucide="ticket-check" style="width:22px;height:22px;"></i></div>
            <div class="empty-state-title">All clear!</div>
            <div class="empty-state-text">No open tickets right now.</div>
        </div>
        @endforelse
    </div>
</div>
@endsection
