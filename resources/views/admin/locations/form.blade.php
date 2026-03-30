@extends('layouts.app')
@section('title', isset($location) ? 'Edit Location' : 'New Location')
@section('breadcrumb-root', 'Locations')
@section('breadcrumb', isset($location) ? 'Edit' : 'New Location')

@section('content')
<div class="page-header fade-up">
    <div><div class="page-title">{{ isset($location) ? 'Edit Location' : 'New Location' }}</div></div>
    <a href="{{ route('admin.locations.index') }}" class="btn btn-secondary"><i data-lucide="arrow-left"></i> Back</a>
</div>

<div style="max-width:600px;">
    <form method="POST" action="{{ isset($location) ? route('admin.locations.update', $location) : route('admin.locations.store') }}">
        @csrf @if(isset($location)) @method('PUT') @endif

        @if($errors->any())
        <div class="alert alert-error mb-4">
            <i data-lucide="alert-circle" style="width:16px;height:16px;flex-shrink:0;"></i>
            <div>@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
        </div>
        @endif

        <div class="card fade-up mb-4">
            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label">Location Name <span class="required">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $location->name ?? '') }}" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Type <span class="required">*</span></label>
                    <select name="type" class="form-control" required>
                        @foreach(['building'=>'Building','floor'=>'Floor','room'=>'Room','zone'=>'Zone','other'=>'Other'] as $v => $l)
                        <option value="{{ $v }}" {{ old('type', $location->type ?? 'room') === $v ? 'selected' : '' }}>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Parent Location</label>
                    <select name="parent_id" class="form-control">
                        <option value="">None (top-level)</option>
                        @foreach($parents as $p)
                        <option value="{{ $p->id }}" {{ old('parent_id', $location->parent_id ?? '') == $p->id ? 'selected' : '' }}>{{ $p->full_path }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="is_active" class="form-control">
                        <option value="1" {{ old('is_active', $location->is_active ?? true) ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ !old('is_active', $location->is_active ?? true) ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Address</label>
                <textarea name="address" class="form-control" rows="2">{{ old('address', $location->address ?? '') }}</textarea>
            </div>
            <div class="form-group" style="margin-bottom:0;">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="2">{{ old('description', $location->description ?? '') }}</textarea>
            </div>
        </div>

        <div style="display:flex;justify-content:flex-end;gap:10px;">
            <a href="{{ route('admin.locations.index') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">
                <i data-lucide="{{ isset($location) ? 'check' : 'plus' }}"></i>
                {{ isset($location) ? 'Save Changes' : 'Create Location' }}
            </button>
        </div>
    </form>
</div>
@endsection