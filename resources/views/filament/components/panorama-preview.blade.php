@php
    $record = $getRecord();
    $panoramaUrl = $record?->panorama_url;
@endphp

<div>
    @if($panoramaUrl)
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.css"/>
        <script src="https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.js"></script>

        <div
            wire:ignore
            x-data="{
                yaw: {{ (float) ($record->initial_yaw ?? 0) }},
                pitch: {{ (float) ($record->initial_pitch ?? 0) }},
                init() {
                    const tryInit = () => {
                        if (typeof pannellum === 'undefined') {
                            setTimeout(tryInit, 150);
                            return;
                        }
                        const viewer = pannellum.viewer(this.$refs.container, {
                            type: 'equirectangular',
                            panorama: @js($panoramaUrl),
                            autoLoad: true,
                            yaw: this.yaw,
                            pitch: this.pitch,
                            hfov: 112,
                            showControls: true
                        });
                        setInterval(() => {
                            try {
                                this.yaw = Math.round(viewer.getYaw());
                                this.pitch = Math.round(viewer.getPitch());
                            } catch (e) {}
                        }, 150);
                    };
                    tryInit();
                }
            }"
            style="border-radius:16px;overflow:hidden;border:1px solid rgba(31,38,44,0.12);background:#11161b;box-shadow:0 8px 24px -10px rgba(0,0,0,0.25);"
        >
            <div style="padding:9px 16px;background:#1A2127;color:#FFFFFF;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:8px;font-size:12px;">
                <span style="font-weight:600;">🌐 Preview Interaktif 360° (Geser gambar untuk melihat arah sudut)</span>
                <span style="font-family:monospace;background:rgba(255,255,255,0.1);padding:3px 10px;border-radius:8px;">
                    Arah Saat Ini — Yaw: <strong x-text="yaw + '°'" style="color:#FBBF24;"></strong> | Pitch: <strong x-text="pitch + '°'" style="color:#FBBF24;"></strong>
                </span>
            </div>
            <div x-ref="container" style="width:100%;height:300px;"></div>
        </div>
    @else
        <div style="padding:14px 16px;border-radius:12px;background:#FFFBEB;border:1px solid #FDE68A;font-size:12px;color:#78350F;line-height:1.45;">
            💡 <strong>Mode Plug &amp; Play:</strong> Unggah foto panorama 360° di atas lalu simpan. Preview interaktif 360° akan langsung muncul di sini, dan jika daftar panah arah dikosongkan, sistem otomatis menghubungkan ke ruangan sebelum &amp; sesudahnya sesuai Urutan Tampil.
        </div>
    @endif
</div>
