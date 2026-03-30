@extends('layouts.app')
@section('title', $assetCategory->name)
@section('breadcrumb-root', 'Categories')
@section('breadcrumb', $assetCategory->name)

@section('content')
<div class="page-header fade-up">
    <div style="display:flex;align-items:center;gap:14px;">
        <div style="width:52px;height:52px;border-radius:14px;background:{{ $assetCategory->color }}22;border:1px solid {{ $assetCategory->color }}44;display:grid;place-items:center;">
            <i data-lucide="{{ $assetCategory->icon ?: 'folder' }}" style="width:24px;height:24px;color:{{ $assetCategory->color }};"></i>
        </div>
        <div>
            <div class="page-title">{{ $assetCategory->name }}</div>
            <div style="display:flex;align-items:center;gap:8px;margin-top:4px;">
                @if($assetCategory->parent) <span style="font-size:13px;color:var(--text-muted);">{{ $assetCategory->parent->name }} ›</span> @endif
                <span class="badge {{ $assetCategory->is_active ? 'badge-green' : 'badge-gray' }}"><span class="badge-dot"></span>{{ $assetCategory->is_active ? 'Active' : 'Inactive' }}</span>
                @if($assetCategory->asset_tag_prefix) <code style="background:var(--bg-elevated);padding:2px 8px;border-radius:5px;font-family:var(--font-mono);font-size:12px;color:var(--accent);">{{ $assetCategory->asset_tag_prefix }}</code> @endif
            </div>
        </div>
    </div>
    <div class="page-actions">
        <a href="{{ route('admin.asset-categories.attributes.index', $assetCategory) }}" class="btn btn-secondary">
            <i data-lucide="sliders"></i> Attributes
        </a>
        <a href="{{ route('admin.asset-categories.edit', $assetCategory) }}" class="btn btn-primary">
            <i data-lucide="pencil"></i> Edit
        </a>
    </div>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;">
    <div>
        {{-- Attributes --}}
        <div class="card fade-up mb-4">
            <div class="card-header">
                <div>
                    <div class="card-title">Custom Attributes</div>
                    <div class="card-subtitle">Fields shown on every asset in this category</div>
                </div>
                <a href="{{ route('admin.asset-categories.attributes.create', $assetCategory) }}" class="btn btn-primary btn-sm">
                    <i data-lucide="plus"></i> Add Field
                </a>
            </div>
            @if($assetCategory->attributes->count())
            <table style="width:100%;border-collapse:collapse;">
                <thead>
                    <tr>
                        <th style="padding:10px 12px;text-align:left;font-size:11px;font-weight:600;letter-spacing:0.8px;text-transform:uppercase;color:var(--text-muted);background:var(--bg-elevated);border-bottom:1px solid var(--border);">Field Name</th>
                        <th style="padding:10px 12px;text-align:left;font-size:11px;font-weight:600;letter-spacing:0.8px;text-transform:uppercase;color:var(--text-muted);background:var(--bg-elevated);border-bottom:1px solid var(--border);">Type</th>
                        <th style="padding:10px 12px;text-align:left;font-size:11px;font-weight:600;letter-spacing:0.8px;text-transform:uppercase;color:var(--text-muted);background:var(--bg-elevated);border-bottom:1px solid var(--border);">Flags</th>
                        <th style="padding:10px 12px;text-align:right;font-size:11px;font-weight:600;letter-spacing:0.8px;text-transform:uppercase;color:var(--text-muted);background:var(--bg-elevated);border-bottom:1px solid var(--border);"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($assetCategory->attributes as $attr)
                    <tr style="border-bottom:1px solid var(--border);">
                        <td style="padding:12px;">
                            <div style="font-weight:500;font-size:13.5px;">{{ $attr->name }}</div>
                            @if($attr->unit) <div style="font-size:12px;color:var(--text-muted);">Unit: {{ $attr->unit }}</div> @endif
                        </td>
                        <td style="padding:12px;">
                            <span class="badge badge-cyan" style="font-size:11px;">{{ \App\Models\CategoryAttribute::TYPES[$attr->type] ?? $attr->type }}</span>
                        </td>
                        <td style="padding:12px;">
                            <div style="display:flex;gap:4px;flex-wrap:wrap;">
                                @if($attr->is_required) <span class="badge badge-red" style="font-size:10.5px;">Required</span> @endif
                                @if($attr->is_searchable) <span class="badge badge-purple" style="font-size:10.5px;">Searchable</span> @endif
                                @if($attr->show_in_list) <span class="badge badge-gray" style="font-size:10.5px;">In List</span> @endif
                            </div>
                        </td>
                        <td style="padding:12px;text-align:right;">
                            <div style="display:flex;justify-content:flex-end;gap:4px;">
                                <a href="{{ route('admin.asset-categories.attributes.edit', [$assetCategory, $attr]) }}" class="btn btn-ghost btn-sm btn-icon">
                                    <i data-lucide="pencil" style="width:14px;height:14px;"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.asset-categories.attributes.destroy', [$assetCategory, $attr]) }}" onsubmit="return confirm('Delete this attribute?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-ghost btn-sm btn-icon" style="color:var(--red);"><i data-lucide="trash-2" style="width:14px;height:14px;"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <div class="empty-state" style="padding:32px 0;">
                <div class="empty-state-icon"><i data-lucide="sliders" style="width:22px;height:22px;"></i></div>
                <div class="empty-state-title">No custom attributes</div>
                <div class="empty-state-text">
                    <a href="{{ route('admin.asset-categories.attributes.create', $assetCategory) }}" style="color:var(--accent);">Add your first attribute</a> to capture specific data for this category.
                </div>
            </div>
            @endif
        </div>

        {{-- Sub-categories --}}
        @if($assetCategory->children->count())
        <div class="card fade-up">
            <div class="card-header"><div class="card-title">Sub-categories</div></div>
            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:12px;">
                @foreach($assetCategory->children as $child)
                <a href="{{ route('admin.asset-categories.show', $child) }}" style="text-decoration:none;display:flex;align-items:center;gap:10px;padding:12px 14px;background:var(--bg-elevated);border:1px solid var(--border);border-radius:var(--radius);transition:border-color 0.15s;" onmouseover="this.style.borderColor='{{ $child->color }}'" onmouseout="this.style.borderColor='var(--border)'">
                    <div style="width:32px;height:32px;border-radius:8px;background:{{ $child->color }}22;display:grid;place-items:center;flex-shrink:0;">
                        <i data-lucide="{{ $child->icon ?: 'folder' }}" style="width:15px;height:15px;color:{{ $child->color }};"></i>
                    </div>
                    <div>
                        <div style="font-weight:500;font-size:13px;">{{ $child->name }}</div>
                        <div style="font-size:11.5px;color:var(--text-muted);">{{ $child->assets_count ?? 0 }} assets</div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    {{-- Right --}}
    <div>
        <div class="card fade-up mb-4">
            <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:var(--text-muted);margin-bottom:14px;">Stats</div>
            <div style="display:flex;flex-direction:column;gap:12px;">
                <div style="display:flex;justify-content:space-between;align-items:center;padding:12px;background:var(--bg-elevated);border-radius:8px;">
                    <span style="font-size:13.5px;">Total Assets</span>
                    <span style="font-family:var(--font-mono);font-size:18px;font-weight:700;color:var(--accent);">{{ $assetCategory->assets_count }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;padding:12px;background:var(--bg-elevated);border-radius:8px;">
                    <span style="font-size:13.5px;">Custom Fields</span>
                    <span style="font-family:var(--font-mono);font-size:18px;font-weight:700;color:var(--purple);">{{ $assetCategory->attributes->count() }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;padding:12px;background:var(--bg-elevated);border-radius:8px;">
                    <span style="font-size:13.5px;">Sub-categories</span>
                    <span style="font-family:var(--font-mono);font-size:18px;font-weight:700;color:var(--yellow);">{{ $assetCategory->children->count() }}</span>
                </div>
            </div>
        </div>

        @if($assetCategory->description)
        <div class="card fade-up mb-4">
            <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:var(--text-muted);margin-bottom:10px;">Description</div>
            <p style="font-size:13.5px;color:var(--text-secondary);line-height:1.7;">{{ $assetCategory->description }}</p>
        </div>
        @endif

        <div class="card fade-up" style="border-color:rgba(255,77,109,0.2);">
            <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:var(--red);margin-bottom:12px;">Danger Zone</div>
            <form method="POST" action="{{ route('admin.asset-categories.destroy', $assetCategory) }}" onsubmit="return confirm('Delete this category and all its attributes?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger w-full" style="justify-content:center;">
                    <i data-lucide="trash-2"></i> Delete Category
                </button>
            </form>
        </div>
    </div>
</div>
@endsection