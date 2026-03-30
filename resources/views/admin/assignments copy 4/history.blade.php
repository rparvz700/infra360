@extends('layouts.app')
@section('title', 'Assignment History — '.$asset->name)
@section('breadcrumb-root', 'Assets')
@section('breadcrumb', $asset->name.' › History')

@section('content')
<div class="page-header fade-up">
    <div>
        <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;">
            <a href="{{ route('admin.assets.show', $asset) }}" style="color:var(--text-muted);text-decoration:none;font-size:13px;" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='var(--text-muted)'">{{ $asset->name }}</a>
            <span style="color:var(--border-light);">›</span>
            <span style="font-size:13px;color:var(--text-secondary);">Assignment History</span>
        </div>
        <div class="page-title">Assignment History</div>
        <div class="page-subtitle">Complete record of every user assignment for this asset</div>
    </div>
    <div class="page-actions">
        <a href="{{ route('admin.assets.show', $asset) }}" class="btn btn-secondary"><i data-lucide="arrow-left"></i> Back</a>
        @if(!$asset->isAssigned())
        <a href="{{ route('admin.assets.assign', $asset) }}" class="btn btn-primary"><i data-lucide="user-plus"></i> Assign Now</a>
        @endif
    </div>
</div>

{{-- Asset summary banner --}}
<div class="card fade-up mb-4" style="padding:16px 20px;border-color:rgba(0,212,255,0.15);">
    <div style="display:flex;align-items:center;gap:14px;flex-wrap:wrap;">
        <div style="width:40px;height:40px;border-radius:10px;background:rgba(0,212,255,0.08);border:1px solid rgba(0,212,255,0.2);display:grid;place-items:center;flex-shrink:0;">
            <i data-lucide="monitor" style="width:18px;height:18px;color:var(--accent);"></i>
        </div>
        <div style="flex:1;">
            <div style="font-weight:700;font-size:15px;">{{ $asset->name }}</div>
            <div style="font-size:12.5px;color:var(--text-muted);font-family:var(--font-mono);">{{ $asset->asset_tag }}</div>
        </div>
        <div style="display:flex;gap:20px;">
            <div style="text-align:center;">
                <div style="font-family:var(--font-mono);font-size:22px;font-weight:700;color:var(--accent);">{{ $assignments->total() }}</div>
                <div style="font-size:11.5px;color:var(--text-muted);">Total Assignments</div>
            </div>
            <div style="text-align:center;">
                <div style="font-family:var(--font-mono);font-size:22px;font-weight:700;color:var(--green);">{{ $assignments->where('status','active')->count() }}</div>
                <div style="font-size:11.5px;color:var(--text-muted);">Currently Active</div>
            </div>
        </div>
    </div>
</div>

{{-- Timeline / Table toggle --}}
<div class="table-wrap fade-up">
    <table>
        <thead>
            <tr>
                <th>Assigned To</th>
                <th>From</th>
                <th>To / Returned</th>
                <th>Duration</th>
                <th>Notes</th>
                <th>Status</th>
                <th style="text-align:right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($assignments as $a)
            <tr>
                <td>
                    <div style="display:flex;align-items:center;gap:10px;">
                        <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,var(--accent-dim),var(--purple));display:grid;place-items:center;font-size:10px;font-weight:700;color:white;flex-shrink:0;">{{ strtoupper(substr($a->user->name,0,2)) }}</div>
                        <div>
                            <a href="{{ route('admin.users.show', $a->user) }}" style="font-weight:600;font-size:13.5px;color:var(--text-primary);text-decoration:none;" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='var(--text-primary)'">{{ $a->user->name }}</a>
                            <div style="font-size:12px;color:var(--text-muted);">{{ $a->user->department }}</div>
                        </div>
                    </div>
                </td>
                <td>
                    <span style="font-size:13px;font-family:var(--font-mono);">{{ $a->assigned_at->format('M j, Y') }}</span>
                </td>
                <td>
                    @if($a->returned_at)
                    <span style="font-size:13px;font-family:var(--font-mono);">{{ $a->returned_at->format('M j, Y') }}</span>
                    @elseif($a->status === 'active')
                    <span class="badge badge-green"><span class="badge-dot"></span>Current</span>
                    @else
                    <span class="text-muted">—</span>
                    @endif
                </td>
                <td>
                    @if($a->duration)
                    <span style="font-size:13px;color:var(--text-secondary);">{{ $a->duration }}</span>
                    @else <span class="text-muted">—</span> @endif
                </td>
                <td>
                    <span style="font-size:13px;color:var(--text-secondary);">{{ Str::limit($a->notes, 40) ?: '—' }}</span>
                </td>
                <td>
                    <span class="badge {{ match($a->status) {
                        'active'      => 'badge-green',
                        'returned'    => 'badge-gray',
                        'transferred' => 'badge-yellow',
                        default       => 'badge-gray'
                    } }}">
                        <span class="badge-dot"></span>{{ ucfirst($a->status) }}
                    </span>
                </td>
                <td>
                    <div style="display:flex;justify-content:flex-end;gap:4px;">
                        @if($a->status === 'active')
                        <form method="POST" action="{{ route('admin.assets.return', $asset) }}" onsubmit="return confirm('Mark as returned?')">
                            @csrf
                            <button class="btn btn-ghost btn-sm" style="color:var(--yellow);">
                                <i data-lucide="undo-2" style="width:13px;height:13px;"></i> Return
                            </button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="7">
                <div class="empty-state">
                    <div class="empty-state-icon"><i data-lucide="clock" style="width:24px;height:24px;"></i></div>
                    <div class="empty-state-title">No assignment history</div>
                    <div class="empty-state-text">This asset has never been assigned to a user.</div>
                </div>
            </td></tr>
            @endforelse
        </tbody>
    </table>

    @if($assignments->hasPages())
    <div style="padding:14px 20px;border-top:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;">
        <div style="font-size:13px;color:var(--text-muted);">{{ $assignments->total() }} total records</div>
        <div class="pagination">
            @if(!$assignments->onFirstPage())<a href="{{ $assignments->previousPageUrl() }}" class="page-link"><i data-lucide="chevron-left" style="width:14px;height:14px;"></i></a>@endif
            @foreach($assignments->getUrlRange(max(1,$assignments->currentPage()-2),min($assignments->lastPage(),$assignments->currentPage()+2)) as $page => $url)
            <a href="{{ $url }}" class="page-link {{ $page == $assignments->currentPage() ? 'active' : '' }}">{{ $page }}</a>
            @endforeach
            @if($assignments->hasMorePages())<a href="{{ $assignments->nextPageUrl() }}" class="page-link"><i data-lucide="chevron-right" style="width:14px;height:14px;"></i></a>@endif
        </div>
    </div>
    @endif
</div>
@endsection