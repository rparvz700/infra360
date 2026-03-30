<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Code — {{ $asset->name }}</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;600;700&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'DM Sans', sans-serif;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }
        .card {
            border: 2px solid #1a2240;
            border-radius: 16px;
            padding: 28px 24px;
            width: 100%;
            max-width: 300px;
            text-align: center;
            background: #fff;
        }
        .brand {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-bottom: 20px;
            padding-bottom: 16px;
            border-bottom: 1px solid #e5e7eb;
        }
        .brand-icon {
            width: 28px; height: 28px;
            background: #00d4ff;
            border-radius: 7px;
            display: grid;
            place-items: center;
        }
        .brand-name { font-size: 15px; font-weight: 700; color: #0a0e1a; }
        .qr-wrap {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 16px;
            margin: 0 auto 20px;
            display: inline-block;
        }
        .qr-wrap img { display: block; }
        .asset-name { font-size: 16px; font-weight: 700; color: #0f172a; margin-bottom: 6px; }
        .asset-tag  { font-family: 'JetBrains Mono', monospace; font-size: 13px; font-weight: 600; color: #00d4ff; background: rgba(0,212,255,0.08); padding: 4px 12px; border-radius: 20px; display: inline-block; margin-bottom: 10px; }
        .meta { font-size: 12px; color: #64748b; line-height: 1.6; margin-bottom: 16px; }
        .scan-hint { font-size: 11px; color: #94a3b8; padding-top: 14px; border-top: 1px solid #e5e7eb; }
        .print-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 20px;
            background: #0a0e1a;
            color: white;
            border: none;
            border-radius: 8px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            margin-bottom: 10px;
        }
        @media print {
            body { min-height: unset; padding: 0; }
            .no-print { display: none !important; }
            .card { border: 1px solid #000; max-width: 100%; }
        }
    </style>
</head>
<body>
    <div>
        <div class="no-print" style="text-align:center;margin-bottom:20px;">
            <button class="print-btn" onclick="window.print()">
                🖨 Print QR Code
            </button>
            <br>
            <a href="{{ route('admin.assets.show', $asset) }}" style="font-size:13px;color:#64748b;">← Back to asset</a>
        </div>

        <div class="card">
            <div class="brand">
                <div class="brand-icon">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/><path d="M7 8h10M7 11h6"/></svg>
                </div>
                <span class="brand-name">AssetFlow</span>
            </div>

            <div class="qr-wrap">
                {!! $qrCode !!}
            </div>

            <div class="asset-name">{{ $asset->name }}</div>
            <div class="asset-tag">{{ $asset->asset_tag }}</div>

            <div class="meta">
                @if($asset->category)<div>{{ $asset->category->name }}</div>@endif
                @if($asset->manufacturer || $asset->model)<div>{{ $asset->manufacturer }} {{ $asset->model }}</div>@endif
                @if($asset->location)<div>{{ $asset->location->full_path }}</div>@endif
                @if($asset->serial_number)<div>S/N: {{ $asset->serial_number }}</div>@endif
            </div>

            <div class="scan-hint">
                Scan to view asset details<br>
                {{ url('/admin/assets/'.$asset->id) }}
            </div>
        </div>
    </div>
</body>
</html>