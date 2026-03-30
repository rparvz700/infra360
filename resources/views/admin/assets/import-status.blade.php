@extends('layouts.app')
@section('title', 'Import Status')
@section('breadcrumb-root', 'Assets')
@section('breadcrumb', 'Import Status')

@section('content')
<div class="page-header fade-up">
    <div>
        <div class="page-title">Import Status</div>
        <div class="page-subtitle">{{ $importLog->file_name }} · started {{ $importLog->created_at->diffForHumans() }}</div>
    </div>
    <div class="page-actions">
        <a href="{{ route('admin.assets.operation.import') }}" class="btn btn-secondary"><i data-lucide="upload"></i> New Import</a>
        @if($importLog->status === 'completed')
        <a href="{{ route('admin.assets.index') }}" class="btn btn-primary"><i data-lucide="monitor"></i> View Assets</a>
        @endif
    </div>
</div>

<div style="max-width:720px;"
     x-data="importStatus(
        '{{ $importLog->status }}',
        {{ json_encode(route('admin.assets.operation.import-status-json', $importLog)) }}
     )">

    {{-- Status card --}}
    <div class="card fade-up mb-4" :style="statusStyle()">
        <div style="display:flex;align-items:center;gap:16px;">
            <div style="width:52px;height:52px;border-radius:14px;display:grid;place-items:center;flex-shrink:0;" :style="iconBgStyle()">
                <template x-if="status === 'processing'">
                    <i data-lucide="loader-circle" style="width:24px;height:24px;animation:spin 1s linear infinite;" :style="'color:'+statusColor()"></i>
                </template>
                <template x-if="status === 'completed'">
                    <i data-lucide="check-circle" style="width:24px;height:24px;" :style="'color:'+statusColor()"></i>
                </template>
                <template x-if="status === 'failed'">
                    <i data-lucide="x-circle" style="width:24px;height:24px;" :style="'color:'+statusColor()"></i>
                </template>
                <template x-if="status === 'pending'">
                    <i data-lucide="clock" style="width:24px;height:24px;" :style="'color:'+statusColor()"></i>
                </template>
            </div>
            <div style="flex:1;">
                <div style="font-weight:700;font-size:17px;margin-bottom:4px;" x-text="statusTitle()"></div>
                <div style="font-size:13.5px;color:var(--text-secondary);" x-text="statusDesc()"></div>
            </div>
            <div style="text-align:center;">
                <div style="font-family:var(--font-mono);font-size:32px;font-weight:700;" :style="'color:'+statusColor()" x-text="pct + '%'"></div>
                <div style="font-size:12px;color:var(--text-muted);">complete</div>
            </div>
        </div>

        {{-- Progress Bar --}}
        <div style="margin-top:16px;background:var(--bg-elevated);border-radius:6px;height:8px;overflow:hidden;">
            <div :style="'height:100%;border-radius:6px;background:'+statusColor()+';width:'+pct+'%;transition:width 0.5s ease;box-shadow:0 0 10px '+statusColor()+'66;'"></div>
        </div>
        <div style="display:flex;justify-content:space-between;margin-top:6px;font-size:12px;color:var(--text-muted);font-family:var(--font-mono);">
            <span x-text="imported + ' imported'"></span>
            <span x-text="total + ' total rows'"></span>
        </div>
    </div>

    {{-- Stats grid --}}
    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px;margin-bottom:20px;" class="fade-up">
        <div class="card" style="text-align:center;padding:18px;">
            <div style="font-family:var(--font-mono);font-size:28px;font-weight:700;color:var(--green);" x-text="imported"></div>
            <div style="font-size:13px;color:var(--text-muted);margin-top:4px;">Imported</div>
        </div>
        <div class="card" style="text-align:center;padding:18px;">
            <div style="font-family:var(--font-mono);font-size:28px;font-weight:700;color:var(--red);" x-text="failed"></div>
            <div style="font-size:13px;color:var(--text-muted);margin-top:4px;">Failed</div>
        </div>
        <div class="card" style="text-align:center;padding:18px;">
            <div style="font-family:var(--font-mono);font-size:28px;font-weight:700;color:var(--accent);" x-text="total"></div>
            <div style="font-size:13px;color:var(--text-muted);margin-top:4px;">Total Rows</div>
        </div>
    </div>

    {{-- Errors / Warnings --}}
    @if($importLog->errors && count($importLog->errors))
    <div class="card fade-up" style="border-color:rgba(255,77,109,0.2);">
        <div class="card-header">
            <div style="display:flex;align-items:center;gap:8px;">
                <i data-lucide="alert-circle" style="width:16px;height:16px;color:var(--red);"></i>
                <div class="card-title" style="color:var(--red);">Import Errors</div>
            </div>
            <span class="badge badge-red">{{ count($importLog->errors) }}</span>
        </div>
        <div style="max-height:280px;overflow-y:auto;">
            @foreach($importLog->errors as $error)
            <div style="display:flex;gap:10px;padding:10px 0;border-bottom:1px solid var(--border);font-size:13px;">
                @if(isset($error['row']))<span style="font-family:var(--font-mono);color:var(--text-muted);flex-shrink:0;">Row {{ $error['row'] }}</span>@endif
                <span style="color:var(--text-secondary);">{{ $error['message'] ?? $error }}</span>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>

@endsection

@push('scripts')
<script>
function importStatus(initialStatus, pollUrl) {
    return {
        status:   initialStatus,
        imported: {{ $importLog->imported_rows }},
        failed:   {{ $importLog->failed_rows }},
        total:    {{ $importLog->total_rows ?: 1 }},
        get pct() { return this.total > 0 ? Math.round((this.imported / this.total) * 100) : 0; },
        init() { if (this.status === 'processing' || this.status === 'pending') this.poll(); },
        async poll() {
            try {
                const r    = await fetch(pollUrl);
                const data = await r.json();
                this.status   = data.status;
                this.imported = data.imported_rows;
                this.failed   = data.failed_rows;
                this.total    = data.total_rows || 1;
                await this.$nextTick(); lucide.createIcons();
                if (this.status === 'processing' || this.status === 'pending') setTimeout(() => this.poll(), 2000);
            } catch(e) { setTimeout(() => this.poll(), 5000); }
        },
        statusColor() {
            return { processing:'var(--accent)', completed:'var(--green)', failed:'var(--red)', pending:'var(--yellow)' }[this.status] || 'var(--accent)';
        },
        statusStyle() { return `border-color:${this.statusColor()}33;`; },
        iconBgStyle() { return `background:${this.statusColor()}18;border:1px solid ${this.statusColor()}33;`; },
        statusTitle() {
            return { processing:'Import in Progress…', completed:'Import Complete', failed:'Import Failed', pending:'Queued…' }[this.status] || 'Processing';
        },
        statusDesc() {
            return { processing:'Assets are being created. This page will update automatically.', completed:`Successfully imported ${this.imported} assets.`, failed:'The import encountered errors. Review the details below.', pending:'Waiting for a worker to pick up this job.' }[this.status] || '';
        }
    };
}
</script>
@endpush