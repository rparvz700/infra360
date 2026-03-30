@extends('layouts.app')
@section('title', 'Attributes — '.$assetCategory->name)
@section('breadcrumb-root', 'Categories')
@section('breadcrumb', $assetCategory->name.' Attributes')

@section('content')
<div class="page-header fade-up">
    <div>
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:6px;">
            <a href="{{ route('admin.asset-categories.show', $assetCategory) }}" style="color:var(--text-muted);text-decoration:none;font-size:13px;" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='var(--text-muted)'">{{ $assetCategory->name }}</a>
            <span style="color:var(--border-light);">›</span>
            <span style="font-size:13px;color:var(--text-secondary);">Attributes</span>
        </div>
        <div class="page-title">Custom Attributes</div>
        <div class="page-subtitle">Define the data fields captured for every {{ $assetCategory->name }} asset</div>
    </div>
    <div class="page-actions">
        <a href="{{ route('admin.asset-categories.show', $assetCategory) }}" class="btn btn-secondary"><i data-lucide="arrow-left"></i> Back</a>
        <a href="{{ route('admin.asset-categories.attributes.create', $assetCategory) }}" class="btn btn-primary"><i data-lucide="plus"></i> Add Attribute</a>
    </div>
</div>

<div style="max-width:860px;">
    @if($attributes->count())
    <div class="card fade-up" style="padding:0;">
        <div style="padding:16px 20px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;">
            <div style="font-size:13px;color:var(--text-muted);">{{ $attributes->count() }} attribute{{ $attributes->count() !== 1 ? 's' : '' }} · Drag rows to reorder</div>
        </div>
        <table style="width:100%;border-collapse:collapse;" id="attrTable">
            <thead>
                <tr>
                    <th style="width:32px;padding:10px 12px;background:var(--bg-elevated);border-bottom:1px solid var(--border);"></th>
                    <th style="padding:10px 16px;text-align:left;font-size:11px;font-weight:600;letter-spacing:0.8px;text-transform:uppercase;color:var(--text-muted);background:var(--bg-elevated);border-bottom:1px solid var(--border);">Name</th>
                    <th style="padding:10px 16px;text-align:left;font-size:11px;font-weight:600;letter-spacing:0.8px;text-transform:uppercase;color:var(--text-muted);background:var(--bg-elevated);border-bottom:1px solid var(--border);">Type</th>
                    <th style="padding:10px 16px;text-align:left;font-size:11px;font-weight:600;letter-spacing:0.8px;text-transform:uppercase;color:var(--text-muted);background:var(--bg-elevated);border-bottom:1px solid var(--border);">Options / Unit</th>
                    <th style="padding:10px 16px;text-align:left;font-size:11px;font-weight:600;letter-spacing:0.8px;text-transform:uppercase;color:var(--text-muted);background:var(--bg-elevated);border-bottom:1px solid var(--border);">Flags</th>
                    <th style="padding:10px 16px;text-align:right;font-size:11px;font-weight:600;letter-spacing:0.8px;text-transform:uppercase;color:var(--text-muted);background:var(--bg-elevated);border-bottom:1px solid var(--border);"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($attributes as $attr)
                <tr data-id="{{ $attr->id }}" style="border-bottom:1px solid var(--border);cursor:grab;">
                    <td style="padding:12px;text-align:center;color:var(--text-muted);">
                        <i data-lucide="grip-vertical" style="width:14px;height:14px;"></i>
                    </td>
                    <td style="padding:13px 16px;">
                        <div style="font-weight:600;font-size:13.5px;">{{ $attr->name }}</div>
                        <div style="font-size:11.5px;color:var(--text-muted);font-family:var(--font-mono);">{{ $attr->slug }}</div>
                    </td>
                    <td style="padding:13px 16px;">
                        <span class="badge badge-cyan">{{ \App\Models\CategoryAttribute::TYPES[$attr->type] ?? $attr->type }}</span>
                    </td>
                    <td style="padding:13px 16px;">
                        @if($attr->options)
                            <div style="display:flex;gap:4px;flex-wrap:wrap;">
                                @foreach(array_slice($attr->options, 0, 3) as $opt)
                                <span style="background:var(--bg-elevated);padding:2px 7px;border-radius:4px;font-size:11.5px;color:var(--text-secondary);">{{ $opt }}</span>
                                @endforeach
                                @if(count($attr->options) > 3)<span style="font-size:11.5px;color:var(--text-muted);">+{{ count($attr->options)-3 }} more</span>@endif
                            </div>
                        @elseif($attr->unit)
                            <code style="background:var(--bg-elevated);padding:2px 7px;border-radius:4px;font-family:var(--font-mono);font-size:12px;color:var(--yellow);">{{ $attr->unit }}</code>
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td style="padding:13px 16px;">
                        <div style="display:flex;gap:4px;flex-wrap:wrap;">
                            @if($attr->is_required) <span class="badge badge-red" style="font-size:10.5px;">Required</span> @endif
                            @if($attr->is_searchable) <span class="badge badge-purple" style="font-size:10.5px;">Searchable</span> @endif
                            @if($attr->show_in_list) <span class="badge badge-gray" style="font-size:10.5px;">In List</span> @endif
                        </div>
                    </td>
                    <td style="padding:13px 16px;text-align:right;">
                        <div style="display:flex;justify-content:flex-end;gap:4px;">
                            <a href="{{ route('admin.asset-categories.attributes.edit', [$assetCategory, $attr]) }}" class="btn btn-ghost btn-sm btn-icon"><i data-lucide="pencil" style="width:14px;height:14px;"></i></a>
                            <form method="POST" action="{{ route('admin.asset-categories.attributes.destroy', [$assetCategory, $attr]) }}" onsubmit="return confirm('Delete this attribute? Existing values will be lost.')">
                                @csrf @method('DELETE')
                                <button class="btn btn-ghost btn-sm btn-icon" style="color:var(--red);"><i data-lucide="trash-2" style="width:14px;height:14px;"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div class="card fade-up">
        <div class="empty-state" style="padding:48px 0;">
            <div class="empty-state-icon"><i data-lucide="list-plus" style="width:24px;height:24px;"></i></div>
            <div class="empty-state-title">No attributes yet</div>
            <div class="empty-state-text">Custom attributes let you capture specific specs like RAM, storage, or IP address for every {{ $assetCategory->name }}.</div>
            <a href="{{ route('admin.asset-categories.attributes.create', $assetCategory) }}" class="btn btn-primary" style="margin-top:16px;"><i data-lucide="plus"></i> Add First Attribute</a>
        </div>
    </div>
    @endif
</div>
@endsection