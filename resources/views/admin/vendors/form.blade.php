{{-- resources/views/admin/vendors/form.blade.php --}}
@extends('layouts.app')
@section('title', isset($vendor) ? 'Edit Vendor' : 'New Vendor')
@section('breadcrumb-root', 'Vendors')
@section('breadcrumb', isset($vendor) ? 'Edit' : 'New Vendor')

@section('content')
<div class="page-header fade-up">
    <div>
        <div class="page-title">{{ isset($vendor) ? 'Edit Vendor' : 'New Vendor' }}</div>
    </div>
    <a href="{{ route('admin.vendors.index') }}" class="btn btn-secondary"><i data-lucide="arrow-left"></i> Back</a>
</div>

<div style="max-width:720px;">
    <form method="POST" action="{{ isset($vendor) ? route('admin.vendors.update', $vendor) : route('admin.vendors.store') }}">
        @csrf @if(isset($vendor)) @method('PUT') @endif

        @if($errors->any())
        <div class="alert alert-error mb-4">
            <i data-lucide="alert-circle" style="width:16px;height:16px;flex-shrink:0;"></i>
            <div>@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
        </div>
        @endif

        <div class="card fade-up mb-4">
            <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:var(--text-muted);margin-bottom:18px;">Company Details</div>
            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label">Vendor Name <span class="required">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $vendor->name ?? '') }}" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Website</label>
                    <input type="url" name="website" value="{{ old('website', $vendor->website ?? '') }}" class="form-control" placeholder="https://vendor.com">
                </div>
                <div class="form-group">
                    <label class="form-label">Tax / VAT Number</label>
                    <input type="text" name="tax_number" value="{{ old('tax_number', $vendor->tax_number ?? '') }}" class="form-control form-control-mono">
                </div>
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="is_active" class="form-control">
                        <option value="1" {{ old('is_active', $vendor->is_active ?? true) ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ !old('is_active', $vendor->is_active ?? true) ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
            </div>
            <div class="form-group" style="margin-bottom:0;">
                <label class="form-label">Address</label>
                <textarea name="address" class="form-control" rows="2">{{ old('address', $vendor->address ?? '') }}</textarea>
            </div>
        </div>

        <div class="card fade-up mb-4">
            <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:var(--text-muted);margin-bottom:18px;">Contact Information</div>
            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label">Contact Person</label>
                    <input type="text" name="contact_person" value="{{ old('contact_person', $vendor->contact_person ?? '') }}" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone', $vendor->phone ?? '') }}" class="form-control form-control-mono">
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ old('email', $vendor->email ?? '') }}" class="form-control">
                </div>
            </div>
        </div>

        <div class="card fade-up mb-4">
            <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:var(--text-muted);margin-bottom:12px;">Notes</div>
            <textarea name="notes" class="form-control" rows="3" placeholder="Internal notes about this vendor…">{{ old('notes', $vendor->notes ?? '') }}</textarea>
        </div>

        <div style="display:flex;justify-content:flex-end;gap:10px;">
            <a href="{{ route('admin.vendors.index') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">
                <i data-lucide="{{ isset($vendor) ? 'check' : 'plus' }}"></i>
                {{ isset($vendor) ? 'Save Changes' : 'Create Vendor' }}
            </button>
        </div>
    </form>
</div>
@endsection