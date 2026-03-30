@extends('layouts.app')
@section('title', 'My Assets')
@section('breadcrumb', 'My Assets')

@section('content')
<div class="page-header fade-up">
    <div>
        <div class="page-title">My Assets</div>
        <div class="page-subtitle">{{ $assets->total() }} asset{{ $assets->total() !== 1 ? 's' : '' }} currently assigned to you</div>
    </div>
</div>

@if($assets->count())
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:16px;" class="fade-up">
    @foreach($assets as $asset)
    <a href="{{ route('user.assets.show', $asset) }}" style="text-decoration:none;display:block;">
        <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:20px;transition:border-color 0.2s,transform 0.2s;" onmouseover="this.style.borderColor='rgba(0,212,255,0.4)';this.style.transform='translateY(-2px)'" onmouseout="this.style.borderColor='var(--border)';this.style.transform='none'">
            <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:14px;">
                <div style="width:44px;height:44px;border-radius:12px;background:rgba(0,212,255,0.08);border:1px solid rgba(0,212,255,0.2);display:grid;place-items:center;">
                    <i data-lucide="{{ $asset->category?->icon ?: 'monitor' }}" style="width:20px;height:20px;color:var(--accent);"></i>
                </div>
                @if($asset->stockStatus)
                <span class="badge" style="background:{{ $asset->stockStatus->color }}22;color:{{ $asset->stockStatus->color }};border:1px solid {{ $asset->stockStatus->color }}44;">{{ $asset->stockStatus->name }}</span>
                @endif
            </div>
            <div style="font-weight:700;font-size:15px;margin-bottom:4px;color:var(--text-primary);">{{ $asset->name }}</div>
            <div style="font-size:12.5px;color:var(--text-muted);font-family:var(--font-mono);margin-bottom:12px;">{{ $asset->asset_tag }}</div>
            <div style="display:flex;flex-direction:column;gap:5px;font-size:12.5px;color:var(--text-secondary);border-top:1px solid var(--border);padding-top:12px;">
                @if($asset->model) <span>{{ $asset->manufacturer }} {{ $asset->model }}</span> @endif
                @if($asset->location) <span><i data-lucide="map-pin" style="width:12px;height:12px;display:inline;margin-right:4px;"></i>{{ $asset->location->name }}</span> @endif
                @if($asset->warranty_expiry)
                <span style="color:{{ $asset->warranty_expiry->isPast() ? 'var(--red)' : ($asset->warranty_expiry->diffInDays(now()) <= 30 ? 'var(--yellow)' : 'var(--text-muted)') }};">
                    <i data-lucide="shield" style="width:12px;height:12px;display:inline;margin-right:4px;"></i>
                    Warranty {{ $asset->warranty_expiry->isPast() ? 'expired' : 'until' }} {{ $asset->warranty_expiry->format('M j, Y') }}
                </span>
                @endif
            </div>
        </div>
    </a>
    @endforeach
</div>

@if($assets->hasPages())
<div style="margin-top:24px;display:flex;justify-content:center;" class="pagination fade-up">
    @if(!$assets->onFirstPage())<a href="{{ $assets->previousPageUrl() }}" class="page-link"><i data-lucide="chevron-left" style="width:14px;height:14px;"></i></a>@endif
    @foreach($assets->getUrlRange(max(1,$assets->currentPage()-2),min($assets->lastPage(),$assets->currentPage()+2)) as $page => $url)
    <a href="{{ $url }}" class="page-link {{ $page == $assets->currentPage() ? 'active' : '' }}">{{ $page }}</a>
    @endforeach
    @if($assets->hasMorePages())<a href="{{ $assets->nextPageUrl() }}" class="page-link"><i data-lucide="chevron-right" style="width:14px;height:14px;"></i></a>@endif
</div>
@endif

@else
<div class="card fade-up">
    <div class="empty-state" style="padding:60px 0;">
        <div class="empty-state-icon" style="width:64px;height:64px;border-radius:20px;">
            <i data-lucide="monitor-x" style="width:28px;height:28px;"></i>
        </div>
        <div class="empty-state-title" style="font-size:17px;">No assets assigned to you</div>
        <div class="empty-state-text">Contact your IT department if you believe assets should be assigned to your account.</div>
    </div>
</div>
@endif
@endsection