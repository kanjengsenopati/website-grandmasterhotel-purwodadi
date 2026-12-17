@php
    $record = isset($getRecord) && is_callable($getRecord) ? $getRecord() : null;
    $user = $record instanceof \App\Models\User ? $record : auth()->user();
    $roleName = $user?->role?->name ?? 'Pengguna';
    $isActive = (bool) ($user?->is_active ?? true);
    $lastLoginText = $user?->last_login_at
        ? $user->last_login_at->timezone(config('app.timezone', 'Asia/Jakarta'))->translatedFormat('d M Y, H:i')
        : 'Belum pernah login';
@endphp

@if($user)
<div style="margin-top:8px;padding-top:14px;border-top:1px solid rgba(31,38,44,0.08);text-align:center;font-family:'Plus Jakarta Sans',ui-sans-serif,system-ui,sans-serif;">
    <div style="font-size:15px;font-weight:700;color:#1F262C;">{{ $user->name }}</div>
    <div style="font-size:12px;color:#4B5560;margin-top:2px;word-break:break-word;">{{ $user->email }}</div>

    <div style="display:flex;flex-wrap:wrap;justify-content:center;gap:6px;margin-top:10px;">
        <span style="display:inline-flex;align-items:center;padding:3px 10px;border-radius:9999px;font-size:11px;font-weight:700;background:rgba(217,93,36,0.12);color:#D95D24;border:1px solid rgba(217,93,36,0.25);">
            🛡️ {{ $roleName }}
        </span>
        @if($isActive)
            <span style="display:inline-flex;align-items:center;padding:3px 10px;border-radius:9999px;font-size:11px;font-weight:700;background:rgba(30,130,60,0.12);color:#1E823C;border:1px solid rgba(30,130,60,0.25);">
                ● Akun Aktif
            </span>
        @else
            <span style="display:inline-flex;align-items:center;padding:3px 10px;border-radius:9999px;font-size:11px;font-weight:700;background:rgba(220,38,38,0.10);color:#DC2626;border:1px solid rgba(220,38,38,0.25);">
                ● Nonaktif
            </span>
        @endif
    </div>

    <div style="margin-top:12px;padding-top:10px;border-top:1px dashed rgba(31,38,44,0.10);display:flex;align-items:center;justify-content:space-between;gap:8px;font-size:12px;">
        <span style="color:#475569;font-weight:600;">Login Terakhir</span>
        <span style="color:#1F262C;font-weight:600;font-variant-numeric:tabular-nums;">{{ $lastLoginText }}</span>
    </div>
</div>
@endif
