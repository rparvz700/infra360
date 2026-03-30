@extends('layouts.app')
@section('title', isset($stockStatus) ? 'Edit Status' : 'New Status')
@section('breadcrumb-root', 'Stock Statuses')
@section('breadcrumb', isset($stockStatus) ? 'Edit' : 'New Status')

@section('content')
<div class="page-header fade-up">
    <div>
        <div class="page-title">{{ isset($stockStatus) ? 'Edit Stock Status' : 'New Stock Status' }}</div>
    </div>
    <a href="{{ route('admin.stock-statuses.index') }}" class="btn btn-secondary"><i data-lucide="arrow-left"></i> Back</a>
</div>

<div style="max-width:540px;" x-data="{ color: '{{ old('color', $stockStatus->color ?? '#6B7280') }}' }">
    <form method="POST" action="{{ isset($stockStatus) ? route('admin.stock-statuses.update', $stockStatus) : route('admin.stock-statuses.store') }}">
        @csrf @if(isset($stockStatus)) @method('PUT') @endif

        @if($errors->any())
        <div class="alert alert-error mb-4">
            <i data-lucide="alert-circle" style="width:16px;height:16px;flex-shrink:0;"></i>
            <div>@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
        </div>
        @endif

        <div class="card fade-up mb-4">
            {{-- Live Preview --}}
            <div style="padding:16px;background:var(--bg-elevated);border-radius:9px;border:1px solid var(--border);margin-bottom:22px;display:flex;align-items:center;gap:12px;">
                <div style="width:10px;height:10px;border-radius:50%;flex-shrink:0;" :style="'background:'+color+';box-shadow:0 0 8px '+color+'88;'"></div>
                <span style="font-size:13.5px;font-weight:500;" id="previewName">{{ old('name', $stockStatus->name ?? 'Status Name') }}</span>
                <span class="badge" :style="'background:'+color+'22;color:'+color+';border:1px solid '+color+'44;margin-left:auto;'" id="previewBadge">
                    Preview
                </span>
            </div>

            <div class="form-group">
                <label class="form-label">Status Name <span class="required">*</span></label>
                <input type="text" name="name" value="{{ old('name', $stockStatus->name ?? '') }}" class="form-control" placeholder="e.g. In Repair" required @input="document.getElementById('previewName').textContent = $event.target.value || 'Status Name'; document.getElementById('previewBadge').textContent = $event.target.value || 'Preview'">
            </div>

            <div class="form-group">
                <label class="form-label">Color</label>
                <div style="display:flex;gap:8px;align-items:center;margin-bottom:10px;">
                    <input type="color" name="color" x-model="color" style="width:40px;height:40px;border:none;background:none;cursor:pointer;padding:0;border-radius:6px;">
                    <input type="text" x-model="color" class="form-control form-control-mono" style="flex:1;" placeholder="#6B7280" maxlength="7">
                </div>
                {{-- Preset palette --}}
                <div style="display:flex;gap:8px;flex-wrap:wrap;">
                    @foreach(['#00d4ff','#00e5a0','#ffd166','#ff4d6d','#ff9a3c','#a78bfa','#6B7280','#3b82f6','#ec4899','#14b8a6'] as $c)
                    <button type="button" @click="color = '{{ $c }}'" style="width:26px;height:26px;border-radius:50%;background:{{ $c }};border:2px solid transparent;cursor:pointer;transition:transform 0.15s;" :style="color === '{{ $c }}' ? 'border-color:white;transform:scale(1.2);' : ''" title="{{ $c }}"></button>
                    @endforeach
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3" placeholder="Describe when an asset should have this status…">{{ old('description', $stockStatus->description ?? '') }}</textarea>
            </div>

            <div class="form-group" style="margin-bottom:0;">
                <label style="display:flex;align-items:center;gap:10px;cursor:pointer;">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $stockStatus->is_active ?? true) ? 'checked' : '' }} style="accent-color:var(--accent);width:16px;height:16px;">
                    <div style="font-weight:500;font-size:13.5px;">Active</div>
                </label>
            </div>
        </div>

        <div style="display:flex;justify-content:flex-end;gap:10px;">
            <a href="{{ route('admin.stock-statuses.index') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">
                <i data-lucide="{{ isset($stockStatus) ? 'check' : 'plus' }}"></i>
                {{ isset($stockStatus) ? 'Save Changes' : 'Create Status' }}
            </button>
        </div>
    </form>
</div>
@endsection