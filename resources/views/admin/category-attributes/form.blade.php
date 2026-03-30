@extends('layouts.app')
@section('title', (isset($attribute) ? 'Edit' : 'New').' Attribute — '.$assetCategory->name)
@section('breadcrumb-root', 'Categories')
@section('breadcrumb', $assetCategory->name.' › '.(isset($attribute) ? 'Edit Attribute' : 'New Attribute'))

@section('content')
<div class="page-header fade-up">
    <div>
        <div class="page-title">{{ isset($attribute) ? 'Edit Attribute' : 'New Attribute' }}</div>
        <div class="page-subtitle">For category: <strong>{{ $assetCategory->name }}</strong></div>
    </div>
    <a href="{{ route('admin.asset-categories.attributes.index', $assetCategory) }}" class="btn btn-secondary"><i data-lucide="arrow-left"></i> Back</a>
</div>

<div style="max-width:640px;">
    <form method="POST"
        action="{{ isset($attribute) ? route('admin.asset-categories.attributes.update', [$assetCategory, $attribute]) : route('admin.asset-categories.attributes.store', $assetCategory) }}"
        x-data="attrForm('{{ old('type', $attribute->type ?? 'text') }}')"
    >
        @csrf @if(isset($attribute)) @method('PUT') @endif

        @if($errors->any())
        <div class="alert alert-error mb-4">
            <i data-lucide="alert-circle" style="width:16px;height:16px;flex-shrink:0;"></i>
            <div>@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
        </div>
        @endif

        <div class="card fade-up mb-4">
            <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:var(--text-muted);margin-bottom:18px;">Attribute Definition</div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label">Attribute Name <span class="required">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $attribute->name ?? '') }}" class="form-control" placeholder="e.g. RAM Size" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Field Type <span class="required">*</span></label>
                    <select name="type" class="form-control" x-model="type" required>
                        @foreach($types as $val => $label)
                        <option value="{{ $val }}" {{ old('type', $attribute->type ?? 'text') === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Options (for select / multiselect) --}}
            <div class="form-group" x-show="type === 'select' || type === 'multiselect'">
                <label class="form-label">Options <span class="required">*</span></label>
                <textarea name="options" class="form-control" rows="5" placeholder="Enter one option per line:&#10;Option A&#10;Option B&#10;Option C">{{ old('options', isset($attribute) && $attribute->options ? implode("\n", $attribute->options) : '') }}</textarea>
                <div class="form-hint">One option per line. These will appear in the dropdown on the asset form.</div>
            </div>

            {{-- Unit (for number) --}}
            <div class="form-group" x-show="type === 'number' || type === 'text'">
                <label class="form-label">Unit <span style="color:var(--text-muted);font-size:12px;">(optional)</span></label>
                <input type="text" name="unit" value="{{ old('unit', $attribute->unit ?? '') }}" class="form-control" placeholder="e.g. GB, MHz, inch">
                <div class="form-hint">Displayed alongside the value, e.g. "16 GB"</div>
            </div>

            <div class="form-group">
                <label class="form-label">Default Value <span style="color:var(--text-muted);font-size:12px;">(optional)</span></label>
                <input type="text" name="default_value" value="{{ old('default_value', $attribute->default_value ?? '') }}" class="form-control" placeholder="Pre-filled value">
            </div>
        </div>

        <div class="card fade-up mb-4">
            <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:var(--text-muted);margin-bottom:16px;">Behaviour</div>
            <div style="display:flex;flex-direction:column;gap:12px;">
                <label style="display:flex;align-items:flex-start;gap:12px;padding:14px;background:var(--bg-elevated);border-radius:9px;border:1px solid var(--border);cursor:pointer;">
                    <input type="checkbox" name="is_required" value="1" {{ old('is_required', $attribute->is_required ?? false) ? 'checked' : '' }} style="accent-color:var(--accent);width:16px;height:16px;margin-top:2px;flex-shrink:0;">
                    <div>
                        <div style="font-weight:600;font-size:13.5px;">Required</div>
                        <div style="font-size:12.5px;color:var(--text-muted);">Assets cannot be saved without filling in this field</div>
                    </div>
                </label>
                <label style="display:flex;align-items:flex-start;gap:12px;padding:14px;background:var(--bg-elevated);border-radius:9px;border:1px solid var(--border);cursor:pointer;">
                    <input type="checkbox" name="is_searchable" value="1" {{ old('is_searchable', $attribute->is_searchable ?? false) ? 'checked' : '' }} style="accent-color:var(--accent);width:16px;height:16px;margin-top:2px;flex-shrink:0;">
                    <div>
                        <div style="font-weight:600;font-size:13.5px;">Searchable</div>
                        <div style="font-size:12.5px;color:var(--text-muted);">Include this field in global search results</div>
                    </div>
                </label>
                <label style="display:flex;align-items:flex-start;gap:12px;padding:14px;background:var(--bg-elevated);border-radius:9px;border:1px solid var(--border);cursor:pointer;">
                    <input type="checkbox" name="show_in_list" value="1" {{ old('show_in_list', $attribute->show_in_list ?? false) ? 'checked' : '' }} style="accent-color:var(--accent);width:16px;height:16px;margin-top:2px;flex-shrink:0;">
                    <div>
                        <div style="font-weight:600;font-size:13.5px;">Show in Asset List</div>
                        <div style="font-size:12.5px;color:var(--text-muted);">Display as a column in the assets table for this category</div>
                    </div>
                </label>
            </div>
        </div>

        <div style="display:flex;justify-content:flex-end;gap:10px;">
            <a href="{{ route('admin.asset-categories.attributes.index', $assetCategory) }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">
                <i data-lucide="{{ isset($attribute) ? 'check' : 'plus' }}"></i>
                {{ isset($attribute) ? 'Save Changes' : 'Add Attribute' }}
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
function attrForm(initialType) {
    return { type: initialType };
}
</script>
@endpush