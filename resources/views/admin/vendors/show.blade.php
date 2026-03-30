@extends('layouts.app')
@section('title', $vendor->name)
@section('breadcrumb-root', 'Vendors')
@section('breadcrumb', $vendor->name)

@section('content')
<div class="page-header fade-up">
    <div style="display:flex;align-items:center;gap:14px;">
        <div style="width:52px;height:52px;border-radius:14px;background:var(--bg-elevated);border:1px solid var(--border);display:grid;place-items:center;font-size:18px;font-weight:700;color:var(--text-secondary);">{{ strtoupper(substr($vendor->name,0,2)) }}</div>
        <div>
            <div class="page-title">{{ $vendor->name }}</div>
            <div style="display:flex;align-items:center;gap:8px;margin-top:4px;">
                <span class="badge {{ $vendor->is_active ? 'badge-green' : 'badge-gray' }}"><span class="badge-dot"></span>{{ $vendor->is_active ? 'Active' : 'Inactive' }}</span>
                @if($vendor->website)<a href="{{ $vendor->website }}" target="_blank" style="font-size:12.5px;color:var(--accent);text-decoration:none;">{{ parse_url($vendor->website, PHP_URL_HOST) }}</a>@endif
            </div>
        </div>
    </div>
    <div class="page-actions">
        <a href="{{ route('admin.vendors.edit', $vendor) }}" class="btn btn-primary"><i data-lucide="pencil"></i> Edit</a>
    </div>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;">
    <div>
        {{-- Assets from this vendor --}}
        <div class="card fade-up">
            <div class="card-header">
                <div>
                    <div class="card-title">Assets from this Vendor</div>
                    <div class="card-subtitle">{{ $vendor->assets_count }} asset{{ $vendor->assets_count !== 1 ? 's' : '' }}</div>
                </div>
            </div>
            <table style="width:100%;border-collapse:collapse;">
                <thead>
                    <tr>
                        <th style="padding:10px 16px;text-align:left;font-size:11px;font-weight:600;letter-spacing:0.8px;text-transform:uppercase;color:var(--text-muted);background:var(--bg-elevated);border-bottom:1px solid var(--border);">Asset</th>
                        <th style="padding:10px 16px;text-align:left;font-size:11px;font-weight:600;letter-spacing:0.8px;text-transform:uppercase;color:var(--text-muted);background:var(--bg-elevated);border-bottom:1px solid var(--border);">Category</th>
                        <th style="padding:10px 16px;text-align:left;font-size:11px;font-weight:600;letter-spacing:0.8px;text-transform:uppercase;color:var(--text-muted);background:var(--bg-elevated);border-bottom:1px solid var(--border);">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($assets as $asset)
                    <tr style="border-bottom:1px solid var(--border);">
                        <td style="padding:12px 16px;">
                            <a href="{{ route('admin.assets.show', $asset) }}" style="font-weight:600;font-size:13.5px;color:var(--text-primary);text-decoration:none;" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='var(--text-primary)'">{{ $asset->name }}</a>
                            <div style="font-size:12px;color:var(--text-muted);font-family:var(--font-mono);">{{ $asset->asset_tag }}</div>
                        </td>
                        <td style="padding:12px 16px;font-size:13px;color:var(--text-secondary);">{{ $asset->category?->name ?? '—' }}</td>
                        <td style="padding:12px 16px;">
                            @if($asset->stockStatus)
                            <span class="badge" style="background:{{ $asset->stockStatus->color }}22;color:{{ $asset->stockStatus->color }};border:1px solid {{ $asset->stockStatus->color }}44;">{{ $asset->stockStatus->name }}</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="3"><div class="empty-state" style="padding:28px 0;"><div class="text-muted">No assets from this vendor yet</div></div></td></tr>
                    @endforelse
                </tbody>
            </table>
            @if($assets->hasPages())
            <div style="padding:12px 16px;border-top:1px solid var(--border);">{{ $assets->links() }}</div>
            @endif
        </div>
    </div>

    <div>
        <div class="card fade-up mb-4">
            <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:var(--text-muted);margin-bottom:14px;">Contact Details</div>
            @foreach([
                ['Contact', $vendor->contact_person],
                ['Email', $vendor->email],
                ['Phone', $vendor->phone],
                ['Address', $vendor->address],
                ['Tax No.', $vendor->tax_number],
            ] as [$label, $value])
            @if($value)
            <div style="display:flex;justify-content:space-between;margin-bottom:10px;gap:8px;">
                <span style="font-size:12.5px;color:var(--text-muted);flex-shrink:0;">{{ $label }}</span>
                <span style="font-size:13px;text-align:right;">{{ $value }}</span>
            </div>
            @endif
            @endforeach
        </div>

        @if($vendor->notes)
        <div class="card fade-up mb-4">
            <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:var(--text-muted);margin-bottom:10px;">Notes</div>
            <p style="font-size:13.5px;color:var(--text-secondary);line-height:1.7;">{{ $vendor->notes }}</p>
        </div>
        @endif

        <div class="card fade-up" style="border-color:rgba(255,77,109,0.2);">
            <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:var(--red);margin-bottom:12px;">Danger Zone</div>
            <form method="POST" action="{{ route('admin.vendors.destroy', $vendor) }}" onsubmit="return confirm('Delete this vendor?')">
                @csrf @method('DELETE')
                <button class="btn btn-danger w-full" style="justify-content:center;"><i data-lucide="trash-2"></i> Delete Vendor</button>
            </form>
        </div>
    </div>
</div>
@endsection