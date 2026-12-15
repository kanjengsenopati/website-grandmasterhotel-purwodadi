@php
    $user = auth()->user();
    $roleName = $user?->role?->name ?? 'Pengguna';
    $isActive = (bool) ($user?->is_active ?? true);
@endphp

<div style="margin-top:8px;padding-top:14px;border-top:1px solid rgba(31,38,44,0.08);text-align:center;font-family:'Plus Jakarta Sans',ui-sans-serif,system-ui,sans-serif;">
    <div style="font-size:15px;font-weight:700;color:#1F262C;">{{ $user?->name }}</div>
    <div style="font-size:12px;color:#4B5560;margin-top:2px;">{{ $user?->email }}</div>

    <div style="display:flex;flex-wrap:wrap;justify-content:center;gap:6px;margin-top:10px;">
        <span style="display:inline-flex;align-items:center;padding:3px 10px;border-radius:9999px;font-size:11px;font-weight:700;background:rgba(217,93,36,0.12);color:#D95D24;border:1px solid rgba(217,93,36,0.25);">
            🛡️ {{ $roleName }}
        </span>
        @if($isActive)
            <span style="display:inline-flex;align-items:center;padding:3px 10px;border-radius:9999px;font-size:11px;font-weight:700;background:rgba(30,130,60,0.12);color:#1E823C;border:1px solid rgba(30,130,60,0.25);">
                ● Akun Aktif
            </span>
        @endif
    </div>
</div>
