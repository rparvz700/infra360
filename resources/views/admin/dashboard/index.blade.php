@extends('layouts.app')
@section('title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')
<div class="page-header fade-up">
    <div>
        <div class="page-title">Good {{ now()->hour < 12 ? 'morning' : (now()->hour < 17 ? 'afternoon' : 'evening') }}, {{ explode(' ', auth()->user()->name)[0] }}</div>
        <div class="page-subtitle">Here's what's happening with your assets today — {{ now()->format('l, F j, Y') }}</div>
    </div>
    <div class="page-actions">
        <a href="{{ route('admin.assets.import') }}" class="btn btn-secondary">
            <i data-lucide="upload"></i> Import
        </a>
        <a href="{{ route('admin.assets.create') }}" class="btn btn-primary">
            <i data-lucide="plus"></i> New Asset
        </a>
    </div>
</div>

{{-- Stats --}}
<div class="stats-grid">
    <div class="stat-card fade-up fade-up-1" style="--accent-color:var(--accent);--accent-glow:rgba(0,212,255,0.1);">
        <div class="stat-icon"><i data-lucide="monitor" style="width:20px;height:20px;"></i></div>
        <div class="stat-value" data-count="{{ $stats['total_assets'] }}">0</div>
        <div class="stat-label">Total Assets</div>
    </div>
    <div class="stat-card fade-up fade-up-2" style="--accent-color:var(--green);--accent-glow:rgba(0,229,160,0.1);">
        <div class="stat-icon"><i data-lucide="user-check" style="width:20px;height:20px;color:var(--green);"></i></div>
        <div class="stat-value" data-count="{{ $stats['assigned_assets'] }}" style="color:var(--green);">0</div>
        <div class="stat-label">Assigned</div>
    </div>
    <div class="stat-card fade-up fade-up-3" style="--accent-color:var(--yellow);--accent-glow:rgba(255,209,102,0.1);">
        <div class="stat-icon"><i data-lucide="package" style="width:20px;height:20px;color:var(--yellow);"></i></div>
        <div class="stat-value" data-count="{{ $stats['unassigned_assets'] }}" style="color:var(--yellow);">0</div>
        <div class="stat-label">Unassigned</div>
    </div>
    <div class="stat-card fade-up fade-up-4" style="--accent-color:var(--purple);--accent-glow:rgba(167,139,250,0.1);">
        <div class="stat-icon"><i data-lucide="users" style="width:20px;height:20px;color:var(--purple);"></i></div>
        <div class="stat-value" data-count="{{ $stats['total_users'] }}" style="color:var(--purple);">0</div>
        <div class="stat-label">Active Users</div>
    </div>
    <div class="stat-card fade-up" style="--accent-color:var(--red);--accent-glow:rgba(255,77,109,0.1);">
        <div class="stat-icon"><i data-lucide="alert-triangle" style="width:20px;height:20px;color:var(--red);"></i></div>
        <div class="stat-value" data-count="{{ $stats['warranty_expiring'] }}" style="color:var(--red);">0</div>
        <div class="stat-label">Warranty Expiring (30d)</div>
    </div>
</div>

{{-- Charts Row --}}
<div class="grid-2 mb-6">
    {{-- Status Donut --}}
    <div class="card fade-up">
        <div class="card-header">
            <div>
                <div class="card-title">Assets by Status</div>
                <div class="card-subtitle">Current distribution</div>
            </div>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;align-items:center;">
            <div style="position:relative;max-width:180px;margin:0 auto;">
                <canvas id="statusChart" height="180"></canvas>
                <div style="position:absolute;inset:0;display:grid;place-items:center;pointer-events:none;">
                    <div style="text-align:center;">
                        <div style="font-size:26px;font-weight:700;font-family:var(--font-mono);">{{ $stats['total_assets'] }}</div>
                        <div style="font-size:11px;color:var(--text-muted);">Total</div>
                    </div>
                </div>
            </div>
            <div>
                @foreach($statusCounts as $s)
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;">
                    <div style="display:flex;align-items:center;gap:8px;">
                        <span class="color-dot" style="background:{{ $s['color'] }};"></span>
                        <span style="font-size:13px;">{{ $s['name'] }}</span>
                    </div>
                    <span style="font-family:var(--font-mono);font-size:13px;color:var(--text-secondary);">{{ $s['count'] }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Category Bar --}}
    <div class="card fade-up">
        <div class="card-header">
            <div>
                <div class="card-title">Assets by Category</div>
                <div class="card-subtitle">Top categories</div>
            </div>
        </div>
        <canvas id="categoryChart" height="180"></canvas>
    </div>
</div>

{{-- Bottom Row --}}
<div class="grid-2">
    {{-- Recent Assignments --}}
    <div class="card fade-up">
        <div class="card-header">
            <div class="card-title">Recent Assignments</div>
            <a href="{{ route('admin.assets.index') }}?assigned=yes" class="btn btn-ghost btn-sm">View all</a>
        </div>
        @forelse($recentAssignments as $a)
        <div style="display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:1px solid var(--border);">
            <div style="width:36px;height:36px;border-radius:9px;background:var(--bg-elevated);display:grid;place-items:center;flex-shrink:0;">
                <i data-lucide="monitor" style="width:16px;height:16px;color:var(--accent);"></i>
            </div>
            <div style="flex:1;min-width:0;">
                <div style="font-weight:500;font-size:13.5px;truncate;">{{ $a->asset->name }}</div>
                <div style="font-size:12px;color:var(--text-muted);">→ {{ $a->user->name }}</div>
            </div>
            <div style="font-size:11.5px;color:var(--text-muted);font-family:var(--font-mono);">{{ $a->assigned_at->diffForHumans() }}</div>
        </div>
        @empty
        <div class="empty-state" style="padding:32px 0;">
            <div class="text-muted" style="font-size:13.5px;">No recent assignments</div>
        </div>
        @endforelse
    </div>

    {{-- Recent Audit Activity --}}
    <div class="card fade-up">
        <div class="card-header">
            <div class="card-title">Recent Activity</div>
            <a href="{{ route('admin.audit-log.index') }}" class="btn btn-ghost btn-sm">Full log</a>
        </div>
        <div class="timeline">
            @forelse($recentActivity as $log)
            <div class="timeline-item">
                <div class="timeline-dot" style="{{ $log->event === 'created' ? 'border-color:var(--green)' : ($log->event === 'deleted' ? 'border-color:var(--red)' : 'border-color:var(--accent)') }}"></div>
                <div class="timeline-time">{{ $log->created_at->diffForHumans() }} · {{ $log->causer?->name ?? 'System' }}</div>
                <div class="timeline-content">
                    <span style="font-weight:500;">{{ ucfirst($log->event ?? 'updated') }}</span>
                    <span class="text-muted"> {{ class_basename($log->subject_type ?? '') }}</span>
                    @if($log->subject) <span class="text-secondary"> #{{ $log->subject_id }}</span> @endif
                </div>
            </div>
            @empty
            <div class="text-muted" style="font-size:13.5px;padding:16px 0;">No activity yet</div>
            @endforelse
        </div>
    </div>
</div>

{{-- Warranty Alerts --}}
@if($warrantyAlerts->count())
<div class="card fade-up mt-4" style="border-color:rgba(255,77,109,0.3);">
    <div class="card-header">
        <div style="display:flex;align-items:center;gap:10px;">
            <i data-lucide="shield-alert" style="width:18px;height:18px;color:var(--red);"></i>
            <div class="card-title" style="color:var(--red);">Warranty Expiring Soon</div>
        </div>
        <span class="badge badge-red">{{ $warrantyAlerts->count() }} asset{{ $warrantyAlerts->count() > 1 ? 's' : '' }}</span>
    </div>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:12px;">
        @foreach($warrantyAlerts as $asset)
        <a href="{{ route('admin.assets.show', $asset) }}" style="text-decoration:none;display:block;background:var(--bg-elevated);border:1px solid var(--border);border-radius:var(--radius);padding:14px 16px;transition:border-color 0.15s;" onmouseover="this.style.borderColor='rgba(255,77,109,0.4)'" onmouseout="this.style.borderColor='var(--border)'">
            <div style="font-weight:600;font-size:13.5px;margin-bottom:4px;">{{ $asset->name }}</div>
            <div style="font-size:12px;color:var(--text-muted);">{{ $asset->asset_tag }}</div>
            <div style="font-size:12px;color:var(--red);margin-top:6px;">Expires {{ $asset->warranty_expiry->format('M j, Y') }}</div>
        </a>
        @endforeach
    </div>
</div>
@endif

@endsection

@push('scripts')
<script>
// Animated counters
document.querySelectorAll('[data-count]').forEach(el => {
    const target = parseInt(el.dataset.count);
    let current = 0;
    const step = Math.max(1, Math.ceil(target / 40));
    const timer = setInterval(() => {
        current = Math.min(current + step, target);
        el.textContent = current.toLocaleString();
        if (current >= target) clearInterval(timer);
    }, 30);
});

// Status Donut Chart
const statusCtx = document.getElementById('statusChart')?.getContext('2d');
if (statusCtx) {
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($statusCounts->pluck('name')) !!},
            datasets: [{
                data: {!! json_encode($statusCounts->pluck('count')) !!},
                backgroundColor: {!! json_encode($statusCounts->pluck('color')) !!},
                borderWidth: 2,
                borderColor: 'var(--bg-card)',
            }]
        },
        options: {
            cutout: '72%',
            plugins: { legend: { display: false }, tooltip: { callbacks: { label: ctx => ` ${ctx.label}: ${ctx.parsed}` } } }
        }
    });
}

// Category Bar Chart
const catCtx = document.getElementById('categoryChart')?.getContext('2d');
if (catCtx) {
    new Chart(catCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($categoryCounts->pluck('name')) !!},
            datasets: [{
                data: {!! json_encode($categoryCounts->pluck('assets_count')) !!},
                backgroundColor: 'rgba(0,212,255,0.2)',
                borderColor: 'rgba(0,212,255,0.6)',
                borderWidth: 1,
                borderRadius: 5,
            }]
        },
        options: {
            indexAxis: 'y',
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { color: 'rgba(255,255,255,0.04)' }, ticks: { color: '#8899bb', font: { family: 'JetBrains Mono' } } },
                y: { grid: { display: false }, ticks: { color: '#8899bb', font: { size: 12 } } }
            }
        }
    });
}
</script>
@endpush