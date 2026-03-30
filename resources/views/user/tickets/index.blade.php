@extends('layouts.app')
@section('title', 'My Tickets')
@section('breadcrumb', 'My Tickets')

@section('content')
<div class="page-header fade-up">
    <div>
        <div class="page-title">My Tickets</div>
        <div class="page-subtitle">{{ $tickets->total() }} support ticket{{ $tickets->total() !== 1 ? 's' : '' }} submitted</div>
    </div>
    <a href="{{ route('user.tickets.create') }}" class="btn btn-primary">
        <i data-lucide="ticket-plus"></i> New Ticket
    </a>
</div>

{{-- Stats Row --}}
<div class="stats-grid fade-up" style="grid-template-columns:repeat(4,1fr);">
    @foreach([
        ['Open',      $stats['open'],       'var(--yellow)', 'clock'],
        ['In Progress',$stats['in_progress'],'var(--accent)', 'loader-circle'],
        ['Resolved',  $stats['resolved'],   'var(--green)',  'check-circle'],
        ['Closed',    $stats['closed'],      'var(--text-muted)','x-circle'],
    ] as [$label, $count, $color, $icon])
    <div class="stat-card" style="--accent-color:{{ $color }};">
        <div class="stat-icon"><i data-lucide="{{ $icon }}" style="width:18px;height:18px;color:{{ $color }};"></i></div>
        <div class="stat-value" style="color:{{ $color }};font-size:28px;">{{ $count }}</div>
        <div class="stat-label">{{ $label }}</div>
    </div>
    @endforeach
</div>

{{-- Filters --}}
<form method="GET" class="card fade-up mb-4" style="padding:14px 20px;">
    <div style="display:grid;grid-template-columns:2fr 1fr 1fr auto;gap:12px;align-items:flex-end;">
        <div>
            <label class="form-label" style="margin-bottom:4px;">Search</label>
            <div style="position:relative;">
                <i data-lucide="search" style="position:absolute;left:10px;top:50%;transform:translateY(-50%);width:14px;height:14px;color:var(--text-muted);"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Ticket title or number…" class="form-control" style="padding-left:32px;">
            </div>
        </div>
        <div>
            <label class="form-label" style="margin-bottom:4px;">Status</label>
            <select name="status" class="form-control">
                <option value="">All statuses</option>
                @foreach(['open','in_progress','resolved','closed'] as $s)
                <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucwords(str_replace('_',' ',$s)) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label" style="margin-bottom:4px;">Priority</label>
            <select name="priority" class="form-control">
                <option value="">All</option>
                @foreach(['low','medium','high','critical'] as $p)
                <option value="{{ $p }}" {{ request('priority') === $p ? 'selected' : '' }}>{{ ucfirst($p) }}</option>
                @endforeach
            </select>
        </div>
        <div style="display:flex;gap:8px;">
            <button type="submit" class="btn btn-primary"><i data-lucide="search"></i></button>
            <a href="{{ route('user.tickets.index') }}" class="btn btn-secondary"><i data-lucide="x"></i></a>
        </div>
    </div>
</form>

<div class="table-wrap fade-up">
    <table>
        <thead>
            <tr>
                <th>Ticket</th>
                <th>Asset</th>
                <th>Priority</th>
                <th>Status</th>
                <th>Submitted</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($tickets as $ticket)
            <tr>
                <td>
                    <div>
                        <a href="{{ route('user.tickets.show', $ticket) }}" style="font-weight:600;font-size:13.5px;color:var(--text-primary);text-decoration:none;" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='var(--text-primary)'">{{ $ticket->title }}</a>
                        <div style="font-size:12px;color:var(--text-muted);font-family:var(--font-mono);">{{ $ticket->ticket_number }}</div>
                    </div>
                </td>
                <td>
                    @if($ticket->asset)
                    <a href="{{ route('user.assets.show', $ticket->asset) }}" style="font-size:13px;color:var(--text-secondary);text-decoration:none;" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='var(--text-secondary)'">{{ $ticket->asset->name }}</a>
                    @else <span class="text-muted">—</span> @endif
                </td>
                <td>
                    @php $pc = ['low'=>'var(--green)','medium'=>'var(--accent)','high'=>'var(--yellow)','critical'=>'var(--red)'][$ticket->priority ?? 'medium']; @endphp
                    <span class="badge" style="background:{{ $pc }}22;color:{{ $pc }};border:1px solid {{ $pc }}44;">{{ ucfirst($ticket->priority ?? 'medium') }}</span>
                </td>
                <td>
                    <span class="badge badge-{{ $ticket->status_badge_color }}">
                        <span class="badge-dot"></span>{{ ucwords(str_replace('_',' ',$ticket->status)) }}
                    </span>
                </td>
                <td>
                    <span style="font-size:12.5px;color:var(--text-muted);">{{ $ticket->created_at->diffForHumans() }}</span>
                </td>
                <td>
                    <a href="{{ route('user.tickets.show', $ticket) }}" class="btn btn-ghost btn-sm">
                        View <i data-lucide="arrow-right" style="width:13px;height:13px;"></i>
                    </a>
                </td>
            </tr>
            @empty
            <tr><td colspan="6">
                <div class="empty-state" style="padding:48px 0;">
                    <div class="empty-state-icon" style="width:56px;height:56px;border-radius:16px;"><i data-lucide="ticket" style="width:24px;height:24px;"></i></div>
                    <div class="empty-state-title">No tickets yet</div>
                    <div class="empty-state-text">Submit a ticket if you have an issue with any of your assets.</div>
                    <a href="{{ route('user.tickets.create') }}" class="btn btn-primary" style="margin-top:16px;"><i data-lucide="plus"></i> New Ticket</a>
                </div>
            </td></tr>
            @endforelse
        </tbody>
    </table>
    @if($tickets->hasPages())
    <div style="padding:14px 20px;border-top:1px solid var(--border);display:flex;justify-content:flex-end;">
        <div class="pagination">
            @if(!$tickets->onFirstPage())<a href="{{ $tickets->previousPageUrl() }}" class="page-link"><i data-lucide="chevron-left" style="width:14px;height:14px;"></i></a>@endif
            @foreach($tickets->getUrlRange(max(1,$tickets->currentPage()-2),min($tickets->lastPage(),$tickets->currentPage()+2)) as $page => $url)
            <a href="{{ $url }}" class="page-link {{ $page == $tickets->currentPage() ? 'active' : '' }}">{{ $page }}</a>
            @endforeach
            @if($tickets->hasMorePages())<a href="{{ $tickets->nextPageUrl() }}" class="page-link"><i data-lucide="chevron-right" style="width:14px;height:14px;"></i></a>@endif
        </div>
    </div>
    @endif
</div>
@endsection