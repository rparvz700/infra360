@extends('layouts.app')
@section('title', isset($assetCategory) ? 'Edit Category' : 'New Category')
@section('breadcrumb-root', 'Categories')
@section('breadcrumb', isset($assetCategory) ? 'Edit' : 'New Category')

@section('content')
<div class="page-header fade-up">
    <div>
        <div class="page-title">{{ isset($assetCategory) ? 'Edit Category' : 'New Asset Category' }}</div>
        <div class="page-subtitle">{{ isset($assetCategory) ? 'Update category details and settings' : 'Create a new category to group similar assets' }}</div>
    </div>
    <a href="{{ route('admin.asset-categories.index') }}" class="btn btn-secondary"><i data-lucide="arrow-left"></i> Back</a>
</div>

<div style="max-width:720px;" x-data="{ color: '{{ old('color', $assetCategory->color ?? '#3B82F6') }}', icon: '{{ old('icon', $assetCategory->icon ?? 'folder') }}' }">

    <form method="POST" action="{{ isset($assetCategory) ? route('admin.asset-categories.update', $assetCategory) : route('admin.asset-categories.store') }}">
        @csrf @if(isset($assetCategory)) @method('PUT') @endif

        @if($errors->any())
        <div class="alert alert-error mb-4">
            <i data-lucide="alert-circle" style="width:16px;height:16px;flex-shrink:0;"></i>
            <div>@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
        </div>
        @endif

        <div class="card fade-up mb-4">
            <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:var(--text-muted);margin-bottom:18px;">Category Details</div>

            {{-- Preview --}}
            <div style="display:flex;align-items:center;gap:14px;padding:16px;background:var(--bg-elevated);border-radius:10px;border:1px solid var(--border);margin-bottom:22px;">
                <div style="width:48px;height:48px;border-radius:12px;display:grid;place-items:center;" :style="'background:'+color+'22;border:1px solid '+color+'44'">
                    <i :data-lucide="icon" style="width:22px;height:22px;" :style="'color:'+color" x-effect="$nextTick(()=>lucide.createIcons())"></i>
                </div>
                <div>
                    <div style="font-weight:600;font-size:15px;">Category Preview</div>
                    <div style="font-size:12.5px;color:var(--text-muted);">Shows how this category will appear in lists</div>
                </div>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label">Category Name <span class="required">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $assetCategory->name ?? '') }}" class="form-control" placeholder="e.g. Laptops" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Parent Category</label>
                    <select name="parent_id" class="form-control">
                        <option value="">None (top-level)</option>
                        @foreach($parentCategories as $p)
                        <option value="{{ $p->id }}" {{ old('parent_id', $assetCategory->parent_id ?? '') == $p->id ? 'selected' : '' }}>{{ $p->full_path }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Asset Tag Prefix</label>
                    <input type="text" name="asset_tag_prefix" value="{{ old('asset_tag_prefix', $assetCategory->asset_tag_prefix ?? '') }}" class="form-control form-control-mono" placeholder="e.g. LAP-" maxlength="10">
                    <div class="form-hint">Assets will be tagged as LAP-00001, LAP-00002…</div>
                </div>
                <div class="form-group">
                    <label class="form-label">Accent Color</label>
                    <div style="display:flex;gap:8px;align-items:center;">
                        <input type="color" name="color" x-model="color" style="width:40px;height:40px;border:none;background:none;cursor:pointer;padding:0;border-radius:6px;">
                        <input type="text" x-model="color" @input="document.querySelector('[name=color]').value = color" class="form-control form-control-mono" style="flex:1;" placeholder="#3B82F6" maxlength="7">
                    </div>
                </div>
            </div>

            {{-- Icon Picker --}}
            <div class="form-group">
                <label class="form-label">Icon</label>
                <input type="hidden" name="icon" :value="icon">
                <div style="display:flex;flex-wrap:wrap;gap:8px;">
                    @foreach(['monitor','laptop','server','printer','smartphone','tablet','keyboard','mouse','headphones','camera','cpu','hard-drive','wifi','network','shield','database','folder','package','tool','wrench','phone','tv','speaker','watch'] as $ic)
                    <button type="button" @click="icon = '{{ $ic }}'" :style="icon === '{{ $ic }}' ? 'border-color:var(--accent);background:var(--accent-glow);color:var(--accent);' : ''" style="width:38px;height:38px;border-radius:8px;border:1px solid var(--border);background:var(--bg-elevated);display:grid;place-items:center;cursor:pointer;color:var(--text-muted);transition:all 0.15s;" title="{{ $ic }}">
                        <i data-lucide="{{ $ic }}" style="width:16px;height:16px;"></i>
                    </button>
                    @endforeach
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3" placeholder="Optional description of this category…">{{ old('description', $assetCategory->description ?? '') }}</textarea>
            </div>

            <div class="form-group" style="margin-bottom:0;">
                <label style="display:flex;align-items:center;gap:10px;cursor:pointer;">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $assetCategory->is_active ?? true) ? 'checked' : '' }} style="accent-color:var(--accent);width:16px;height:16px;">
                    <div>
                        <div style="font-weight:500;font-size:13.5px;">Active</div>
                        <div style="font-size:12px;color:var(--text-muted);">Inactive categories are hidden from asset forms</div>
                    </div>
                </label>
            </div>
        </div>

        <div style="display:flex;justify-content:flex-end;gap:10px;">
            <a href="{{ route('admin.asset-categories.index') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">
                <i data-lucide="{{ isset($assetCategory) ? 'check' : 'plus' }}"></i>
                {{ isset($assetCategory) ? 'Save Changes' : 'Create Category' }}
            </button>
        </div>
    </form>
</div>
@endsection