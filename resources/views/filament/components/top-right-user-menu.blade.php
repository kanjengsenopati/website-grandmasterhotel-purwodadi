@php
    $user = auth()->user();
    if (! $user) {
        return;
    }

    $avatarUrl = method_exists($user, 'getFilamentAvatarUrl') ? $user->getFilamentAvatarUrl() : null;
    $initials = collect(explode(' ', trim((string) $user->name)))
        ->filter()
        ->take(2)
        ->map(fn (string $part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('') ?: 'U';
    $roleName = $user->role?->name ?? 'Administrator';
    $profileUrl = filament()->getProfileUrl();
    $logoutUrl = filament()->getLogoutUrl();
@endphp

<div style="display:flex;justify-content:flex-end;align-items:center;margin-bottom:0.65rem;position:relative;z-index:30;">
    <div x-data="{ open: false }" @click.outside="open = false" style="position:relative;">
        <button
            type="button"
            @click="open = !open"
            style="display:inline-flex;align-items:center;gap:9px;padding:5px 12px 5px 6px;border-radius:9999px;background:#FFFFFF;border:1px solid rgba(31,38,44,0.08);box-shadow:0 6px 20px -6px rgba(15,23,42,0.12);cursor:pointer;transition:box-shadow 180ms ease, transform 180ms ease;"
            onmouseover="this.style.boxShadow='0 10px 24px -6px rgba(15,23,42,0.18)'"
            onmouseout="this.style.boxShadow='0 6px 20px -6px rgba(15,23,42,0.12)'"
        >
            @if($avatarUrl)
                <img src="{{ $avatarUrl }}" alt="{{ $user->name }}" style="width:30px;height:30px;border-radius:9999px;object-fit:cover;flex-shrink:0;" />
            @else
                <span style="width:30px;height:30px;border-radius:9999px;background:linear-gradient(135deg,#D95D24,#E6743D);color:#FFFFFF;font-size:11px;font-weight:700;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;">
                    {{ $initials }}
                </span>
            @endif
            <span style="display:flex;flex-direction:column;text-align:left;line-height:1.15;">
                <span style="font-size:12.5px;font-weight:700;color:#1E293B;white-space:nowrap;">{{ $user->name }}</span>
                <span style="font-size:10.5px;font-weight:500;color:#64748B;white-space:nowrap;">{{ $roleName }}</span>
            </span>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" style="width:16px;height:16px;color:#64748B;margin-left:2px;">
                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
            </svg>
        </button>

        <div
            x-show="open"
            x-transition
            style="display:none;position:absolute;right:0;top:calc(100% + 8px);width:210px;background:#FFFFFF;border:1px solid rgba(31,38,44,0.08);border-radius:16px;box-shadow:0 18px 40px -10px rgba(15,23,42,0.18);padding:6px;z-index:50;"
        >
            <div style="padding:8px 10px;border-bottom:1px solid rgba(31,38,44,0.06);margin-bottom:4px;">
                <div style="font-size:12px;font-weight:700;color:#0F172A;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $user->name }}</div>
                <div style="font-size:11px;color:#64748B;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $user->email }}</div>
            </div>

            @if($profileUrl)
                <a href="{{ $profileUrl }}" style="display:flex;align-items:center;gap:8px;padding:8px 10px;border-radius:10px;font-size:12.5px;font-weight:600;color:#334155;text-decoration:none;transition:background-color 150ms;" onmouseover="this.style.backgroundColor='#F8FAFC'" onmouseout="this.style.backgroundColor='transparent'">
                    <span>👤</span>
                    <span>Profil Saya</span>
                </a>
            @endif

            <form method="POST" action="{{ $logoutUrl }}" style="margin:0;">
                @csrf
                <button type="submit" style="width:100%;display:flex;align-items:center;gap:8px;padding:8px 10px;border-radius:10px;font-size:12.5px;font-weight:600;color:#DC2626;background:transparent;border:none;cursor:pointer;text-align:left;transition:background-color 150ms;" onmouseover="this.style.backgroundColor='#FEF2F2'" onmouseout="this.style.backgroundColor='transparent'">
                    <span>🚪</span>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </div>
</div>
