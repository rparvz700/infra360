@extends('layouts.app')
@section('title', $ticket->ticket_number)
@section('breadcrumb-root', 'My Tickets')
@section('breadcrumb', $ticket->ticket_number)

@section('content')
<div x-data="ticketDetail({{ $ticket->id }})" @refresh.window="refresh()">

<div class="page-header fade-up">
    <div>
        <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;">
            <a href="{{ route('user.tickets.index') }}" style="color:var(--text-muted);text-decoration:none;font-size:13px;" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='var(--text-muted)'">My Tickets</a>
            <span style="color:var(--border-light);">›</span>
            <code style="font-family:var(--font-mono);font-size:13px;color:var(--text-secondary);">{{ $ticket->ticket_number }}</code>
        </div>
        <div class="page-title">{{ $ticket->title }}</div>
        <div style="display:flex;align-items:center;gap:10px;margin-top:6px;">
            @php $pc = ['low'=>'var(--green)','medium'=>'var(--accent)','high'=>'var(--yellow)','critical'=>'var(--red)'][$ticket->priority ?? 'medium']; @endphp
            <span class="badge" style="background:{{ $pc }}22;color:{{ $pc }};border:1px solid {{ $pc }}44;">{{ ucfirst($ticket->priority ?? 'medium') }} Priority</span>
            <span class="badge badge-{{ $ticket->status_badge_color }}" x-text="statusLabel">{{ ucwords(str_replace('_',' ',$ticket->status)) }}</span>
            <span style="font-size:12.5px;color:var(--text-muted);">Submitted {{ $ticket->created_at->diffForHumans() }}</span>
        </div>
    </div>
    <div class="page-actions">
        <button @click="refresh()" class="btn btn-secondary" :class="refreshing ? 'opacity-50' : ''">
            <i data-lucide="refresh-cw" :style="refreshing ? 'animation:spin 1s linear infinite;' : ''" style="width:15px;height:15px;"></i>
            Sync Status
        </button>
    </div>
</div>

{{-- Status progress bar --}}
@php
$steps = ['open' => 1, 'in_progress' => 2, 'resolved' => 3, 'closed' => 4];
$currentStep = $steps[$ticket->status] ?? 1;
@endphp
<div class="card fade-up mb-4" style="padding:20px 24px;">
    <div style="display:flex;align-items:center;gap:0;position:relative;">
        <div style="position:absolute;top:16px;left:16px;right:16px;height:2px;background:var(--border);z-index:0;"></div>
        <div style="position:absolute;top:16px;left:16px;height:2px;background:var(--accent);z-index:1;width:{{ max(0, ($currentStep - 1) / 3 * 100) }}%;transition:width 0.5s ease;"></div>
        @foreach(['Open','In Progress','Resolved','Closed'] as $i => $stepLabel)
        @php $stepNum = $i + 1; $done = $currentStep >= $stepNum; @endphp
        <div style="flex:1;display:flex;flex-direction:column;align-items:{{ $i === 0 ? 'flex-start' : ($i === 3 ? 'flex-end' : 'center') }};position:relative;z-index:2;">
            <div style="width:32px;height:32px;border-radius:50%;display:grid;place-items:center;font-size:12px;font-weight:700;transition:all 0.3s;{{ $done ? 'background:var(--accent);color:#000;box-shadow:0 0 12px rgba(0,212,255,0.4);' : 'background:var(--bg-elevated);border:2px solid var(--border);color:var(--text-muted);' }}">
                @if($done && $currentStep > $stepNum)
                <i data-lucide="check" style="width:14px;height:14px;"></i>
                @else {{ $stepNum }} @endif
            </div>
            <div style="font-size:12px;margin-top:8px;font-weight:{{ $done ? '600' : '400' }};color:{{ $done ? 'var(--text-primary)' : 'var(--text-muted)' }};">{{ $stepLabel }}</div>
        </div>
        @endforeach
    </div>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;">
    <div>
        {{-- Ticket Body --}}
        <div class="card fade-up mb-4">
            <div style="display:flex;align-items:flex-start;gap:12px;">
                <div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,var(--accent-dim),var(--purple));display:grid;place-items:center;font-size:12px;font-weight:700;color:white;flex-shrink:0;">{{ strtoupper(substr(auth()->user()->name,0,2)) }}</div>
                <div style="flex:1;">
                    <div style="display:flex;align-items:center;gap:8px;margin-bottom:8px;">
                        <span style="font-weight:600;font-size:13.5px;">{{ auth()->user()->name }}</span>
                        <span style="font-size:12px;color:var(--text-muted);">· {{ $ticket->created_at->format('M j, Y H:i') }}</span>
                        <span class="badge badge-cyan" style="font-size:10.5px;">Reporter</span>
                    </div>
                    <div style="font-size:14px;line-height:1.75;color:var(--text-secondary);white-space:pre-wrap;">{{ $ticket->description ?: 'No description provided.' }}</div>
                </div>
            </div>
        </div>

        {{-- External Ticket Updates --}}
        @if($ticket->external_data)
        <div class="card fade-up mb-4" style="border-color:rgba(0,212,255,0.2);">
            <div class="card-header">
                <div style="display:flex;align-items:center;gap:8px;">
                    <i data-lucide="link" style="width:16px;height:16px;color:var(--accent);"></i>
                    <div class="card-title">IT Team Updates</div>
                </div>
                <span style="font-size:12px;color:var(--text-muted);">Synced {{ $ticket->synced_at?->diffForHumans() }}</span>
            </div>
            @php $ext = $ticket->external_data; @endphp
            @if(!empty($ext['comments']))
            <div style="display:flex;flex-direction:column;gap:14px;">
                @foreach($ext['comments'] as $comment)
                <div style="display:flex;gap:12px;">
                    <div style="width:32px;height:32px;border-radius:50%;background:var(--bg-elevated);border:1px solid var(--border);display:grid;place-items:center;font-size:10px;font-weight:700;color:var(--text-secondary);flex-shrink:0;">IT</div>
                    <div style="flex:1;background:var(--bg-elevated);border:1px solid var(--border);border-radius:10px;padding:12px 14px;">
                        <div style="display:flex;justify-content:space-between;margin-bottom:6px;">
                            <span style="font-weight:600;font-size:13px;">{{ $comment['author'] ?? 'IT Team' }}</span>
                            <span style="font-size:12px;color:var(--text-muted);">{{ $comment['date'] ?? '' }}</span>
                        </div>
                        <div style="font-size:13.5px;line-height:1.7;color:var(--text-secondary);">{{ $comment['body'] }}</div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div style="font-size:13.5px;color:var(--text-muted);">No updates from IT team yet.</div>
            @endif
        </div>
        @endif
    </div>

    {{-- Right Panel --}}
    <div>
        {{-- Ticket Info --}}
        <div class="card fade-up mb-4">
            <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:var(--text-muted);margin-bottom:14px;">Ticket Info</div>
            <div style="display:flex;flex-direction:column;gap:10px;font-size:13px;">
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <span style="color:var(--text-muted);">Ticket ID</span>
                    <code style="font-family:var(--font-mono);font-size:12.5px;color:var(--accent);">{{ $ticket->ticket_number }}</code>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <span style="color:var(--text-muted);">Status</span>
                    <span class="badge badge-{{ $ticket->status_badge_color }}" x-text="statusLabel">{{ ucwords(str_replace('_',' ',$ticket->status)) }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <span style="color:var(--text-muted);">Priority</span>
                    <span class="badge" style="background:{{ $pc }}22;color:{{ $pc }};border:1px solid {{ $pc }}44;">{{ ucfirst($ticket->priority ?? 'medium') }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;">
                    <span style="color:var(--text-muted);">Submitted</span>
                    <span>{{ $ticket->created_at->format('M j, Y') }}</span>
                </div>
                @if($ticket->updated_at != $ticket->created_at)
                <div style="display:flex;justify-content:space-between;">
                    <span style="color:var(--text-muted);">Last Update</span>
                    <span>{{ $ticket->updated_at->diffForHumans() }}</span>
                </div>
                @endif
            </div>
        </div>

        {{-- Asset linked --}}
        @if($ticket->asset)
        <div class="card fade-up mb-4">
            <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:var(--text-muted);margin-bottom:12px;">Related Asset</div>
            <a href="{{ route('user.assets.show', $ticket->asset) }}" style="display:flex;align-items:center;gap:10px;text-decoration:none;color:var(--text-primary);padding:12px;background:var(--bg-elevated);border-radius:9px;border:1px solid var(--border);transition:border-color 0.15s;" onmouseover="this.style.borderColor='rgba(0,212,255,0.4)'" onmouseout="this.style.borderColor='var(--border)'">
                <div style="width:36px;height:36px;border-radius:9px;background:rgba(0,212,255,0.08);display:grid;place-items:center;flex-shrink:0;">
                    <i data-lucide="monitor" style="width:16px;height:16px;color:var(--accent);"></i>
                </div>
                <div>
                    <div style="font-weight:600;font-size:13.5px;">{{ $ticket->asset->name }}</div>
                    <div style="font-size:12px;color:var(--text-muted);font-family:var(--font-mono);">{{ $ticket->asset->asset_tag }}</div>
                </div>
                <i data-lucide="arrow-right" style="width:14px;height:14px;color:var(--text-muted);margin-left:auto;"></i>
            </a>
        </div>
        @endif

        {{-- Auto-refresh --}}
        <div class="card fade-up" style="background:rgba(0,212,255,0.03);border-color:rgba(0,212,255,0.12);padding:14px 16px;">
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:8px;">
                <i data-lucide="refresh-cw" style="width:14px;height:14px;color:var(--accent);"></i>
                <span style="font-size:13px;font-weight:600;color:var(--accent);">Auto Sync</span>
            </div>
            <div style="font-size:12.5px;color:var(--text-secondary);line-height:1.6;margin-bottom:10px;">Status syncs automatically with the IT ticketing system every 60 seconds.</div>
            <div style="font-size:12px;color:var(--text-muted);">Next sync in <span x-text="countdown" style="font-family:var(--font-mono);color:var(--accent);">60</span>s</div>
        </div>
    </div>
</div>

</div>
@endsection

@push('scripts')
<script>
function ticketDetail(ticketId) {
    return {
        refreshing: false,
        countdown: 60,
        statusLabel: '{{ ucwords(str_replace('_',' ',$ticket->status)) }}',
        timer: null,
        init() {
            this.startCountdown();
        },
        startCountdown() {
            this.timer = setInterval(() => {
                this.countdown--;
                if (this.countdown <= 0) {
                    this.refresh();
                    this.countdown = 60;
                }
            }, 1000);
        },
        async refresh() {
            if (this.refreshing) return;
            this.refreshing = true;
            try {
                const r = await fetch(`/my/tickets/${ticketId}/refresh`, {
                    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content, 'Accept': 'application/json' }
                });
                const data = await r.json();
                if (data.status) {
                    this.statusLabel = data.status_label;
                }
            } catch (e) { /* silent fail */ }
            finally {
                this.refreshing = false;
                await this.$nextTick();
                lucide.createIcons();
            }
        },
        destroy() { clearInterval(this.timer); }
    };
}
</script>
@endpush