@extends('layouts.app')
@section('title', 'Import Assets')
@section('breadcrumb-root', 'Assets')
@section('breadcrumb', 'Bulk Import')

@section('content')
<div class="page-header fade-up">
    <div>
        <div class="page-title">Bulk Import Assets</div>
        <div class="page-subtitle">Upload a CSV or Excel file to add multiple assets at once</div>
    </div>
    <a href="{{ route('admin.assets.index') }}" class="btn btn-secondary"><i data-lucide="arrow-left"></i> Back to Assets</a>
</div>

<div style="display:grid;grid-template-columns:1.4fr 1fr;gap:20px;">

    {{-- Upload Card --}}
    <div>
        <div class="card fade-up mb-4">
            <div class="card-header">
                <div>
                    <div class="card-title">Upload File</div>
                    <div class="card-subtitle">CSV or Excel (.xlsx, .xls) up to 10MB</div>
                </div>
                <a href="{{ route('admin.assets.operation.import-template') }}" class="btn btn-secondary btn-sm">
                    <i data-lucide="download"></i> Template
                </a>
            </div>

            <form method="POST"
      action="{{ route('admin.assets.operation.import.store') }}"
      enctype="multipart/form-data"
      x-data="importForm()">
    @csrf

    {{-- Hidden File Input (ONLY ONE) --}}
    <input type="file"
           name="file"
           accept=".csv,.xlsx,.xls"
           x-ref="fileInput"
           @change="handleFile"
           hidden
           required>

    {{-- Validation errors --}}
    @if($errors->any())
    <div class="alert alert-error" style="margin-bottom:20px;">
        <i data-lucide="alert-circle" style="width:16px;height:16px;"></i>
        <div>
            <strong>Please fix the following:</strong>
            <ul style="margin:6px 0 0 16px;">
                @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
            </ul>
        </div>
    </div>
    @endif

    {{-- Drop Zone --}}
    <div
        @dragover.prevent="dragging = true"
        @dragleave="dragging = false"
        @drop.prevent="handleDrop"
        :class="dragging ? 'dragging' : ''"
        style="border:2px dashed {{ $errors->has('file') ? 'var(--red)' : 'var(--border)' }};
               border-radius:12px;
               padding:40px 20px;
               text-align:center;
               margin-bottom:20px;"
    >

        {{-- No file --}}
        <div x-show="!file">
            <div style="width:52px;height:52px;background:var(--bg-elevated);border-radius:14px;display:grid;place-items:center;margin:0 auto 14px;">
                <i data-lucide="file-spreadsheet" style="width:24px;height:24px;color:var(--accent);"></i>
            </div>
            <div style="font-weight:600;margin-bottom:6px;">Drop your file here</div>
            <div style="font-size:13px;color:var(--text-muted);margin-bottom:14px;">or click to browse</div>

            <button type="button"
                    class="btn btn-secondary"
                    @click="$refs.fileInput.click()">
                <i data-lucide="upload"></i> Choose File
            </button>
        </div>

        {{-- File selected --}}
        <div x-show="file">
            <div style="width:52px;height:52px;background:rgba(0,229,160,0.1);border-radius:14px;display:grid;place-items:center;margin:0 auto 14px;border:1px solid rgba(0,229,160,0.3);">
                <i data-lucide="file-check" style="width:24px;height:24px;color:var(--green);"></i>
            </div>

            <div style="font-weight:600;color:var(--green);margin-bottom:4px;" x-text="file.name"></div>
            <div style="font-size:13px;color:var(--text-muted);margin-bottom:14px;" x-text="formatSize(file.size)"></div>

            <button type="button"
                    class="btn btn-ghost btn-sm"
                    @click="$refs.fileInput.click()">
                Change file
            </button>
        </div>
    </div>

    @error('file')
    <div class="form-error" style="margin-top:-12px;margin-bottom:16px;">
        <i data-lucide="alert-circle" style="width:13px;height:13px;"></i>
        {{ $message }}
    </div>
    @enderror

    {{-- Options --}}
    <div style="margin-bottom:20px;">
        <div style="font-size:12px;font-weight:600;margin-bottom:12px;">Import Options</div>

        <label style="display:flex;gap:10px;margin-bottom:8px;">
            <input type="checkbox" name="options[update_existing]" value="1">
            Update existing assets
        </label>

        <label style="display:flex;gap:10px;">
            <input type="checkbox" name="options[skip_errors]" value="1" checked>
            Skip rows with errors
        </label>
    </div>

    <button type="submit"
            class="btn btn-primary w-full"
            :disabled="!file">
        <i data-lucide="upload"></i> Start Import
    </button>

</form>
        </div>

        {{-- Template Guide --}}
        <div class="card fade-up">
            <div class="card-title" style="margin-bottom:14px;">Required Columns</div>
            <div style="display:flex;flex-direction:column;gap:8px;">
                @foreach([
                    ['name', 'Asset Name', true],
                    ['category_id', 'Category (name or ID)', true],
                    ['stock_status_id', 'Stock Status (name or ID)', true],
                    ['serial_number', 'Serial Number', false],
                    ['asset_tag', 'Asset Tag (auto if blank)', false],
                    ['manufacturer', 'Manufacturer', false],
                    ['model', 'Model', false],
                    ['purchase_date', 'Purchase Date (YYYY-MM-DD)', false],
                    ['purchase_cost', 'Purchase Cost', false],
                    ['vendor_id', 'Vendor (name or ID)', false],
                    ['location_id', 'Location (name or ID)', false],
                    ['assigned_to', 'Assigned User (email or ID)', false],
                ] as [$col, $desc, $req])
                <div style="display:flex;align-items:center;gap:10px;font-size:13px;">
                    <code style="background:var(--bg-elevated);padding:2px 8px;border-radius:5px;font-family:var(--font-mono);font-size:12px;color:var(--accent);">{{ $col }}</code>
                    <span style="color:var(--text-secondary);">{{ $desc }}</span>
                    @if($req) <span class="badge badge-red" style="font-size:10px;padding:1px 6px;">Required</span> @endif
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Import History --}}
    <div>
        <div class="card fade-up">
            <div class="card-header">
                <div class="card-title">Recent Imports</div>
            </div>
            @forelse($importLogs as $log)
            <a href="{{ route('admin.assets.operation.import-status', $log) }}" style="display:block;padding:12px 0;border-bottom:1px solid var(--border);text-decoration:none;color:var(--text-primary);">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;">
                    <span style="font-weight:500;font-size:13.5px;">{{ $log->file_name }}</span>
                    <span class="badge {{ match($log->status) { 'completed' => 'badge-green', 'failed' => 'badge-red', 'processing' => 'badge-yellow', default => 'badge-gray' } }}">{{ ucfirst($log->status) }}</span>
                </div>
                <div style="font-size:12px;color:var(--text-muted);display:flex;gap:12px;">
                    <span>{{ $log->imported_rows }}/{{ $log->total_rows }} rows</span>
                    @if($log->failed_rows) <span style="color:var(--red);">{{ $log->failed_rows }} failed</span> @endif
                    <span>{{ $log->created_at->diffForHumans() }}</span>
                </div>
                @if($log->isProcessing())
                <div style="margin-top:8px;background:var(--bg-elevated);border-radius:4px;height:4px;overflow:hidden;">
                    <div style="height:100%;background:var(--accent);width:{{ $log->total_rows > 0 ? round(($log->imported_rows / $log->total_rows) * 100) : 0 }}%;transition:width 0.5s;"></div>
                </div>
                @endif
            </a>
            @empty
            <div class="empty-state" style="padding:32px 0;">
                <div class="text-muted" style="font-size:13.5px;">No imports yet</div>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function importForm() {
    return {
        file: null,
        dragging: false,

        handleFile(e) {
            this.file = e.target.files[0] || null;
        },

        handleDrop(e) {
            this.dragging = false;

            const files = e.dataTransfer.files;
            if (!files.length) return;

            this.$refs.fileInput.files = files;
            this.file = files[0];
        },

        formatSize(bytes) {
            if (bytes < 1024) return bytes + ' B';
            if (bytes < 1048576) return (bytes / 1024).toFixed(1) + ' KB';
            return (bytes / 1048576).toFixed(1) + ' MB';
        }
    };
}
</script>
@endpush