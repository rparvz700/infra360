@extends('layouts.app')
@section('title', 'New Ticket')
@section('breadcrumb-root', 'Tickets')
@section('breadcrumb', 'New Ticket')

@section('content')
<div class="page-header fade-up">
    <div>
        <div class="page-title">Submit a Support Ticket</div>
        <div class="page-subtitle">Report an issue with one of your assigned assets</div>
    </div>
    <a href="{{ route('user.tickets.index') }}" class="btn btn-secondary"><i data-lucide="arrow-left"></i> Back</a>
</div>

<div style="max-width:640px;">
    <div class="card fade-up">
        <form method="POST" action="{{ route('user.tickets.store') }}">
            @csrf

            @if($errors->any())
            <div class="alert alert-error">
                <i data-lucide="alert-circle" style="width:16px;height:16px;"></i>
                <div>@foreach($errors->all() as $err)<div>{{ $err }}</div>@endforeach</div>
            </div>
            @endif

            <div class="form-group">
                <label class="form-label">Asset <span class="required">*</span></label>
                <select name="asset_id" class="form-control" required>
                    <option value="">Select your asset…</option>
                    @foreach($myAssets as $a)
                    <option value="{{ $a->id }}" {{ (old('asset_id', $asset?->id)) == $a->id ? 'selected' : '' }}>{{ $a->name }} — {{ $a->asset_tag }}</option>
                    @endforeach
                </select>
                @if($myAssets->isEmpty())
                <div class="form-hint" style="color:var(--yellow);">You don't have any assigned assets to raise a ticket for.</div>
                @endif
            </div>

            <div class="form-group">
                <label class="form-label">Title <span class="required">*</span></label>
                <input type="text" name="title" value="{{ old('title') }}" class="form-control" placeholder="Brief description of the issue" required maxlength="255">
            </div>

            <div class="form-group">
                <label class="form-label">Priority <span class="required">*</span></label>
                <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:8px;" x-data="{ selected: '{{ old('priority','medium') }}' }">
                    @foreach([
                        ['low',      'Low',      'var(--green)',  'battery-low'],
                        ['medium',   'Medium',   'var(--accent)', 'battery-medium'],
                        ['high',     'High',     'var(--yellow)', 'battery-full'],
                        ['critical', 'Critical', 'var(--red)',    'zap'],
                    ] as [$val, $label, $color, $icon])
                    <label style="cursor:pointer;">
                        <input type="radio" name="priority" value="{{ $val }}" x-model="selected" style="display:none;" {{ old('priority','medium') === $val ? 'checked' : '' }}>
                        <div :style="selected === '{{ $val }}' ? 'border-color:{{ $color }};background:{{ $color }}22;color:{{ $color }};' : ''" style="border:1px solid var(--border);border-radius:8px;padding:10px;text-align:center;transition:all 0.15s;" onmouseover="this.style.borderColor='{{ $color }}'" onmouseout="if('{{ $val }}' !== document.querySelector('[name=priority]:checked')?.value) this.style.borderColor='var(--border)'">
                            <i data-lucide="{{ $icon }}" style="width:18px;height:18px;display:block;margin:0 auto 6px;"></i>
                            <div style="font-size:12.5px;font-weight:600;">{{ $label }}</div>
                        </div>
                    </label>
                    @endforeach
                </div>
            </div>

            <div class="form-group" style="margin-bottom:0;">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="5" placeholder="Please provide as much detail as possible about the issue…">{{ old('description') }}</textarea>
            </div>

            <hr class="divider">

            <div style="display:flex;justify-content:flex-end;gap:10px;">
                <a href="{{ route('user.tickets.index') }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i data-lucide="send"></i> Submit Ticket
                </button>
            </div>
        </form>
    </div>
</div>
@endsection