@extends('layouts.app')
@section('title', isset($asset) ? 'Edit — '.$asset->name : 'New Asset')
@section('breadcrumb-root', 'Assets')
@section('breadcrumb', isset($asset) ? 'Edit — '.$asset->name : 'New Asset')

@php
$attrErrors = collect($errors->toArray())
    ->filter(fn($msgs, $key) => str_starts_with($key, 'attributes.'))
    ->mapWithKeys(fn($msgs, $key) => [(string) str_replace('attributes.', '', $key) => $msgs[0]])
    ->all();
@endphp

@section('content')
{{-- Data carrier: passes PHP values to JS without any @ inside <script> --}}
@php
    $dbValues  = isset($asset) ? $asset->attributeValues->pluck('value', 'attribute_id') : collect();
@endphp
<div id="asset-form-data"
     data-db-values="{{ json_encode($dbValues) }}"
     data-old-values="{{ json_encode(old('attributes', [])) }}"
     data-attr-errors="{{ json_encode($attrErrors) }}"
     style="display:none;"></div>

{{-- Spin animation for loading spinner (defined here to avoid @keyframes inside @push style block) --}}
<style>[x-cloak]{display:none!important}.asset-spin{animation:assetSpin .8s linear infinite}@@keyframes assetSpin{to{transform:rotate(360deg)}}</style>

<div class="page-header fade-up">
    <div>
        <div class="page-title">{{ isset($asset) ? 'Edit Asset' : 'Add New Asset' }}</div>
        <div class="page-subtitle">{{ isset($asset) ? 'Update asset information and attributes' : 'Register a new asset in the inventory' }}</div>
    </div>
    <div class="page-actions">
        <a href="{{ isset($asset) ? route('admin.assets.show', $asset) : route('admin.assets.index') }}" class="btn btn-secondary">
            <i data-lucide="arrow-left"></i> Cancel
        </a>
    </div>
</div>

{{-- FIX #7: error banner moved above the form, outside any card --}}
@if($errors->any())
<div class="alert alert-error fade-up" style="margin-bottom:20px;">
    <i data-lucide="alert-circle" style="width:16px;height:16px;flex-shrink:0;margin-top:1px;"></i>
    <div>
        <strong>Please fix {{ $errors->count() }} error(s) before saving:</strong>
        <ul style="margin:6px 0 0 16px;padding:0;">
            @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
        </ul>
    </div>
</div>
@endif

<form method="POST"
      action="{{ isset($asset) ? route('admin.assets.update', $asset) : route('admin.assets.store') }}"
      x-data="assetForm({{ isset($asset) && $asset->category_id ? $asset->category_id : 'null' }})">
    @csrf
    @if(isset($asset)) @method('PUT') @endif

    <div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;">

        {{-- ── LEFT COLUMN ──────────────────────────────────────────────────── --}}
        <div>

            {{-- Basic Info --}}
            <div class="card fade-up mb-4">
                <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:var(--text-muted);margin-bottom:18px;">Basic Information</div>
                <div class="form-grid-2">

                    <div class="form-group">
                        <label class="form-label">Asset Name <span class="required">*</span></label>
                        <input type="text" name="name"
                               value="{{ old('name', $asset->name ?? '') }}"
                               class="form-control {{ $errors->has('name') ? 'border-red' : '' }}"
                               placeholder="e.g. Dell Latitude 5520" required>
                        @error('name')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Asset Tag</label>
                        <input type="text" name="asset_tag"
                               value="{{ old('asset_tag', $asset->asset_tag ?? '') }}"
                               class="form-control form-control-mono {{ $errors->has('asset_tag') ? 'border-red' : '' }}"
                               placeholder="Auto-generated if blank">
                        @error('asset_tag')
                            <div class="form-error">{{ $message }}</div>
                        @else
                            <div class="form-hint">Leave blank to auto-generate based on category prefix</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Category</label>
                        <select name="category_id"
                                class="form-control {{ $errors->has('category_id') ? 'border-red' : '' }}"
                                x-on:change="onCategoryChange($event.target.value)">
                            <option value="">Select category…</option>
                            @foreach($categories as $c)
                            <option value="{{ $c->id }}" {{ old('category_id', $asset->category_id ?? '') == $c->id ? 'selected' : '' }}>
                                {{ $c->full_path }}
                            </option>
                            @endforeach
                        </select>
                        @error('category_id')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Serial Number</label>
                        <input type="text" name="serial_number"
                               value="{{ old('serial_number', $asset->serial_number ?? '') }}"
                               class="form-control form-control-mono {{ $errors->has('serial_number') ? 'border-red' : '' }}"
                               placeholder="SN-XXXXXXXXXX">
                        @error('serial_number')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Manufacturer</label>
                        <input type="text" name="manufacturer"
                               value="{{ old('manufacturer', $asset->manufacturer ?? '') }}"
                               class="form-control {{ $errors->has('manufacturer') ? 'border-red' : '' }}"
                               placeholder="e.g. Dell, HP, Lenovo">
                        @error('manufacturer')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Model</label>
                        <input type="text" name="model"
                               value="{{ old('model', $asset->model ?? '') }}"
                               class="form-control {{ $errors->has('model') ? 'border-red' : '' }}"
                               placeholder="e.g. Latitude 5520">
                        @error('model')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                </div>

                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label">Notes</label>
                    <textarea name="notes"
                              class="form-control {{ $errors->has('notes') ? 'border-red' : '' }}"
                              rows="3"
                              placeholder="Any additional notes…">{{ old('notes', $asset->notes ?? '') }}</textarea>
                    @error('notes')<div class="form-error">{{ $message }}</div>@enderror
                </div>
            </div>

            {{-- ── Dynamic Category Attributes ────────────────────────────────
                 FIX #1: multiselect template added
                 FIX #5: old('attributes') merged so values survive failed submit
                 FIX #6: per-field border-red on error
            ──────────────────────────────────────────────────────────────────── --}}
            <div class="card fade-up mb-4" x-show="dynamicAttrs.length > 0 || loading" x-cloak>
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;">
                    <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:var(--text-muted);">
                        Category Attributes
                    </div>
                    <div x-show="loading" style="font-size:12px;color:var(--text-muted);display:flex;align-items:center;gap:6px;">
                        <svg class="asset-spin" style="width:13px;height:13px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12a9 9 0 1 1-6.219-8.56"/></svg>
                        Loading…
                    </div>
                </div>

                <div class="form-grid-2">
                    <template x-for="attr in dynamicAttrs" :key="attr.id">
                        <div class="form-group" :style="attr.type === 'textarea' ? 'grid-column:1/-1' : ''">

                            <label class="form-label">
                                <span x-text="attr.name"></span>
                                <template x-if="attr.unit">
                                    <span x-text="' (' + attr.unit + ')'" style="color:var(--text-muted);font-size:11px;font-weight:400;"></span>
                                </template>
                                <span class="required" x-show="attr.is_required">*</span>
                            </label>

                            {{-- text / url / email --}}
                            <template x-if="['text','url','email'].includes(attr.type)">
                                <input :type="attr.type"
                                       :name="'attributes[' + attr.id + ']'"
                                       :required="attr.is_required"
                                       :placeholder="attr.default_value || ''"
                                       :value="getAttrValue(attr.id)"
                                       class="form-control"
                                       :class="attrHasError(attr.id) ? 'border-red' : ''">
                            </template>

                            {{-- number --}}
                            <template x-if="attr.type === 'number'">
                                <input type="number"
                                       :name="'attributes[' + attr.id + ']'"
                                       :required="attr.is_required"
                                       :placeholder="attr.default_value || ''"
                                       :value="getAttrValue(attr.id)"
                                       class="form-control form-control-mono"
                                       :class="attrHasError(attr.id) ? 'border-red' : ''">
                            </template>

                            {{-- textarea --}}
                            <template x-if="attr.type === 'textarea'">
                                <textarea :name="'attributes[' + attr.id + ']'"
                                          :required="attr.is_required"
                                          class="form-control"
                                          :class="attrHasError(attr.id) ? 'border-red' : ''"
                                          rows="3"
                                          x-text="getAttrValue(attr.id)"></textarea>
                            </template>

                            {{-- date --}}
                            <template x-if="attr.type === 'date'">
                                <input type="date"
                                       :name="'attributes[' + attr.id + ']'"
                                       :required="attr.is_required"
                                       :value="getAttrValue(attr.id)"
                                       class="form-control form-control-mono"
                                       :class="attrHasError(attr.id) ? 'border-red' : ''">
                            </template>

                            {{-- datetime --}}
                            <template x-if="attr.type === 'datetime'">
                                <input type="datetime-local"
                                       :name="'attributes[' + attr.id + ']'"
                                       :required="attr.is_required"
                                       :value="getAttrValue(attr.id)"
                                       class="form-control form-control-mono"
                                       :class="attrHasError(attr.id) ? 'border-red' : ''">
                            </template>

                            {{-- select --}}
                            <template x-if="attr.type === 'select'">
                                <select :name="'attributes[' + attr.id + ']'"
                                        :required="attr.is_required"
                                        class="form-control"
                                        :class="attrHasError(attr.id) ? 'border-red' : ''">
                                    <option value="">Select…</option>
                                    <template x-for="opt in (attr.options || [])" :key="opt">
                                        <option :value="opt" :selected="getAttrValue(attr.id) === opt" x-text="opt"></option>
                                    </template>
                                </select>
                            </template>

                            {{-- FIX #1: multiselect — was missing entirely --}}
                            <template x-if="attr.type === 'multiselect'">
                                <div style="background:var(--bg-elevated);border:1px solid var(--border);border-radius:var(--radius);padding:10px 12px 6px;"
                                     :class="attrHasError(attr.id) ? 'border-red' : ''">
                                    <template x-for="opt in (attr.options || [])" :key="opt">
                                        <label style="display:inline-flex;align-items:center;gap:6px;margin:0 12px 6px 0;cursor:pointer;font-size:13px;">
                                            <input type="checkbox"
                                                   :name="'attributes[' + attr.id + '][]'"
                                                   :value="opt"
                                                   :checked="isMultiChecked(attr.id, opt)"
                                                   style="accent-color:var(--accent);width:14px;height:14px;">
                                            <span x-text="opt"></span>
                                        </label>
                                    </template>
                                </div>
                            </template>

                            {{-- boolean --}}
                            <template x-if="attr.type === 'boolean'">
                                <select :name="'attributes[' + attr.id + ']'"
                                        class="form-control"
                                        :class="attrHasError(attr.id) ? 'border-red' : ''">
                                    <option value="">Select…</option>
                                    <option value="1" :selected="getAttrValue(attr.id) == '1'">Yes</option>
                                    <option value="0" :selected="getAttrValue(attr.id) == '0'">No</option>
                                </select>
                            </template>

                            {{-- per-attribute inline error --}}
                            <template x-if="attrHasError(attr.id)">
                                <div class="form-error" x-text="getAttrError(attr.id)"></div>
                            </template>

                        </div>
                    </template>
                </div>
            </div>

            {{-- Purchase & Lifecycle --}}
            <div class="card fade-up">
                <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:var(--text-muted);margin-bottom:18px;">Purchase & Lifecycle</div>
                <div class="form-grid-2">

                    <div class="form-group">
                        <label class="form-label">Purchase Date</label>
                        <input type="date" name="purchase_date"
                               value="{{ old('purchase_date', isset($asset) ? $asset->purchase_date?->format('Y-m-d') : '') }}"
                               class="form-control form-control-mono {{ $errors->has('purchase_date') ? 'border-red' : '' }}">
                        @error('purchase_date')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Purchase Cost</label>
                        <input type="number" name="purchase_cost"
                               value="{{ old('purchase_cost', $asset->purchase_cost ?? '') }}"
                               step="0.01" min="0"
                               class="form-control form-control-mono {{ $errors->has('purchase_cost') ? 'border-red' : '' }}"
                               placeholder="0.00">
                        @error('purchase_cost')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Invoice Number</label>
                        <input type="text" name="invoice_number"
                               value="{{ old('invoice_number', $asset->invoice_number ?? '') }}"
                               class="form-control form-control-mono {{ $errors->has('invoice_number') ? 'border-red' : '' }}">
                        @error('invoice_number')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">PO Number</label>
                        <input type="text" name="purchase_order_number"
                               value="{{ old('purchase_order_number', $asset->purchase_order_number ?? '') }}"
                               class="form-control form-control-mono {{ $errors->has('purchase_order_number') ? 'border-red' : '' }}">
                        @error('purchase_order_number')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">PR Number</label>
                        <input type="text" name="purchase_requisition_number"
                               value="{{ old('purchase_requisition_number', $asset->purchase_requisition_number ?? '') }}"
                               class="form-control form-control-mono {{ $errors->has('purchase_requisition_number') ? 'border-red' : '' }}">
                        @error('purchase_requisition_number')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">WCC Number</label>
                        <input type="text" name="work_completion_certificate_number"
                               value="{{ old('work_completion_certificate_number', $asset->work_completion_certificate_number ?? '') }}"
                               class="form-control form-control-mono {{ $errors->has('work_completion_certificate_number') ? 'border-red' : '' }}">
                        @error('work_completion_certificate_number')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Warranty Expiry</label>
                        <input type="date" name="warranty_expiry"
                               value="{{ old('warranty_expiry', isset($asset) ? $asset->warranty_expiry?->format('Y-m-d') : '') }}"
                               class="form-control form-control-mono {{ $errors->has('warranty_expiry') ? 'border-red' : '' }}">
                        @error('warranty_expiry')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">End of Life Date</label>
                        <input type="date" name="eol_date"
                               value="{{ old('eol_date', isset($asset) ? $asset->eol_date?->format('Y-m-d') : '') }}"
                               class="form-control form-control-mono {{ $errors->has('eol_date') ? 'border-red' : '' }}">
                        @error('eol_date')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    {{-- FIX #2: expected_lifespan was missing --}}
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">Expected Lifespan</label>
                        <div style="position:relative;">
                            <input type="number" name="expected_lifespan"
                                   value="{{ old('expected_lifespan', $asset->expected_lifespan ?? '') }}"
                                   min="1" max="30"
                                   class="form-control form-control-mono {{ $errors->has('expected_lifespan') ? 'border-red' : '' }}"
                                   placeholder="3"
                                   style="padding-right:48px;">
                            <span style="position:absolute;right:12px;top:50%;transform:translateY(-50%);font-size:12px;color:var(--text-muted);pointer-events:none;">yrs</span>
                        </div>
                        @error('expected_lifespan')
                            <div class="form-error">{{ $message }}</div>
                        @else
                            <div class="form-hint">1–30 years</div>
                        @enderror
                    </div>

                </div>
            </div>

        </div>

        {{-- ── RIGHT COLUMN ─────────────────────────────────────────────────── --}}
        <div>

            {{-- Status & Location --}}
            <div class="card fade-up mb-4">
                <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:var(--text-muted);margin-bottom:18px;">Status & Location</div>

                <div class="form-group">
                    <label class="form-label">Stock Status <span class="required">*</span></label>
                    <select name="stock_status_id"
                            class="form-control {{ $errors->has('stock_status_id') ? 'border-red' : '' }}"
                            required>
                        <option value="">Select status…</option>
                        @foreach($statuses as $s)
                        <option value="{{ $s->id }}" {{ old('stock_status_id', $asset->stock_status_id ?? '') == $s->id ? 'selected' : '' }}>
                            {{ $s->name }}
                        </option>
                        @endforeach
                    </select>
                    @error('stock_status_id')<div class="form-error">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Location</label>
                    <select name="location_id"
                            class="form-control {{ $errors->has('location_id') ? 'border-red' : '' }}">
                        <option value="">Select location…</option>
                        @foreach($locations as $l)
                        <option value="{{ $l->id }}" {{ old('location_id', $asset->location_id ?? '') == $l->id ? 'selected' : '' }}>
                            {{ $l->full_path }}
                        </option>
                        @endforeach
                    </select>
                    @error('location_id')<div class="form-error">{{ $message }}</div>@enderror
                </div>

                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label">Vendor</label>
                    <select name="vendor_id"
                            class="form-control {{ $errors->has('vendor_id') ? 'border-red' : '' }}">
                        <option value="">Select vendor…</option>
                        @foreach($vendors as $v)
                        <option value="{{ $v->id }}" {{ old('vendor_id', $asset->vendor_id ?? '') == $v->id ? 'selected' : '' }}>
                            {{ $v->name }}
                        </option>
                        @endforeach
                    </select>
                    @error('vendor_id')<div class="form-error">{{ $message }}</div>@enderror
                </div>
            </div>

            

            {{-- FIX #3: is_active was missing entirely --}}
            <div class="card fade-up mb-4">
                <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:var(--text-muted);margin-bottom:14px;">Visibility</div>
                {{-- Hidden 0 ensures the field is always submitted even when unchecked --}}
                <input type="hidden" name="is_active" value="0">
                <label style="display:flex;align-items:flex-start;gap:12px;cursor:pointer;padding:14px;background:var(--bg-elevated);border-radius:var(--radius);border:1px solid var(--border);">
                    <input type="checkbox"
                           name="is_active" value="1"
                           {{ old('is_active', $asset->is_active ?? true) ? 'checked' : '' }}
                           style="accent-color:var(--accent);width:15px;height:15px;margin-top:2px;flex-shrink:0;">
                    <div>
                        <div style="font-size:13.5px;font-weight:600;">Active</div>
                        <div style="font-size:12px;color:var(--text-muted);margin-top:2px;">Inactive assets are hidden from assignment lists and search</div>
                    </div>
                </label>
            </div>

            {{-- Submit --}}
            <div class="card fade-up">
                <button type="submit" class="btn btn-primary w-full" style="justify-content:center;padding:12px;font-size:14px;">
                    <i data-lucide="{{ isset($asset) ? 'check' : 'plus' }}"></i>
                    {{ isset($asset) ? 'Save Changes' : 'Create Asset' }}
                </button>
                <a href="{{ isset($asset) ? route('admin.assets.show', $asset) : route('admin.assets.index') }}"
                   class="btn btn-ghost w-full" style="justify-content:center;margin-top:8px;">
                    Cancel
                </a>
                @if(isset($asset))
                <div style="margin-top:14px;padding-top:14px;border-top:1px solid var(--border);font-size:12px;color:var(--text-muted);text-align:center;">
                    Last updated {{ $asset->updated_at->diffForHumans() }}
                    @if($asset->updatedBy) by {{ $asset->updatedBy->name }}@endif
                </div>
                @endif
            </div>

        </div>
    </div>
</form>
@endsection


@push('scripts')
<script>
// All PHP data is passed via data-* attributes on #asset-form-data
// to avoid any @ symbols inside <script> that Blade might misparse.
(function () {
    const el         = document.getElementById('asset-form-data');
    const dbValues   = JSON.parse(el.dataset.dbValues   || '{}');
    const oldValues  = JSON.parse(el.dataset.oldValues  || '{}');
    const attrErrors = JSON.parse(el.dataset.attrErrors || '{}');

    // old() wins over DB values — preserves user input after failed validation
    const attrValues = Object.assign({}, dbValues, oldValues);

    window.assetForm = function assetForm(initialCategoryId) {
        return {
            categoryId: initialCategoryId,
            dynamicAttrs: [],
            loading: false,

            init() {
                if (this.categoryId) this.loadAttrs(this.categoryId);
            },

            onCategoryChange(id) {
                this.categoryId = id || null;
                this.dynamicAttrs = [];
                if (id) this.loadAttrs(id);
            },

            async loadAttrs(categoryId) {
                this.loading = true;
                try {
                    const res = await fetch("{{ route('admin.asset-categories.attributes-json', ':id') }}".replace(':id', categoryId));
                    if (!res.ok) throw new Error('Request failed');
                    this.dynamicAttrs = await res.json();
                    await this.$nextTick();
                    lucide.createIcons();
                } catch (e) {
                    console.error('Failed to load attributes', e);
                    this.dynamicAttrs = [];
                } finally {
                    this.loading = false;
                }
            },

            getAttrValue(attrId) {
                return attrValues[attrId] !== undefined ? attrValues[attrId] : '';
            },

            isMultiChecked(attrId, option) {
                const raw = attrValues[attrId];
                if (!raw) return false;
                try {
                    const arr = typeof raw === 'string' ? JSON.parse(raw) : raw;
                    return Array.isArray(arr) ? arr.includes(option) : false;
                } catch { return false; }
            },

            attrHasError(attrId) {
                return Object.prototype.hasOwnProperty.call(attrErrors, String(attrId));
            },

            getAttrError(attrId) {
                return attrErrors[String(attrId)] || '';
            },
        };
    };
}());
</script>
@endpush