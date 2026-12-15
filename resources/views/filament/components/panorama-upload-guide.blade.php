<style>
    .gm-guide-box {
        background: linear-gradient(135deg, #FAF7EE 0%, #F4EFE3 100%);
        border: 1px solid rgba(217, 93, 36, 0.24);
        border-radius: 16px;
        padding: 16px;
        box-shadow: 0 6px 20px -10px rgba(31, 38, 44, 0.08);
        font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
    }
    .gm-guide-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 12px;
    }
    .gm-guide-title {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13.5px;
        font-weight: 700;
        color: #1F262C;
    }
    .gm-guide-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 9999px;
        font-size: 11px;
        font-weight: 700;
        background: rgba(30, 130, 60, 0.12);
        color: #1E823C;
        border: 1px solid rgba(30, 130, 60, 0.22);
    }
    .gm-guide-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(195px, 1fr));
        gap: 10px;
        margin-bottom: 12px;
    }
    .gm-guide-card {
        background: #FFFFFF;
        border: 1px solid rgba(31, 38, 44, 0.08);
        border-radius: 12px;
        padding: 11px 13px;
        box-shadow: 0 4px 12px -6px rgba(31, 38, 44, 0.08);
    }
    .gm-guide-kicker {
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #64748B;
    }
    .gm-guide-val {
        font-size: 13.5px;
        font-weight: 700;
        color: #1F262C;
        margin-top: 3px;
    }
    .gm-guide-val-accent {
        color: #D95D24;
    }
    .gm-guide-sub {
        font-size: 11px;
        color: #4B5560;
        margin-top: 3px;
        line-height: 1.35;
    }
    .gm-guide-note {
        background: rgba(255, 255, 255, 0.78);
        border-left: 3px solid #D95D24;
        border-radius: 8px;
        padding: 9px 12px;
        font-size: 11.5px;
        color: #334155;
        line-height: 1.45;
    }
</style>

<div class="gm-guide-box">
    <div class="gm-guide-header">
        <div class="gm-guide-title">
            <span>📸</span>
            <span>Panduan Teknis Foto Tour 360° &amp; Street View</span>
        </div>
        <span class="gm-guide-badge">● Standar WebGL Cepat (HP &amp; Desktop)</span>
    </div>

    <div class="gm-guide-grid">
        <div class="gm-guide-card">
            <div class="gm-guide-kicker">Rasio &amp; Proyeksi</div>
            <div class="gm-guide-val gm-guide-val-accent">2 : 1 (Equirectangular)</div>
            <div class="gm-guide-sub">Lebar wajib 2× tinggi (360° × 180°)</div>
        </div>

        <div class="gm-guide-card">
            <div class="gm-guide-kicker">Resolusi Disarankan</div>
            <div class="gm-guide-val">4096 × 2048 px</div>
            <div class="gm-guide-sub">Min: 3000×1500 • Maks aman: 8192×4096</div>
        </div>

        <div class="gm-guide-card">
            <div class="gm-guide-kicker">Format &amp; Ukuran File</div>
            <div class="gm-guide-val">.JPG / .WEBP (1–3 MB)</div>
            <div class="gm-guide-sub">Maks. upload 8 MB (hindari PNG mentah)</div>
        </div>

        <div class="gm-guide-card">
            <div class="gm-guide-kicker">Tips Pengambilan</div>
            <div class="gm-guide-val">Tinggi Tripod 150 cm</div>
            <div class="gm-guide-sub">Jarak antar titik Street View 5–8 m</div>
        </div>
    </div>

    <div class="gm-guide-note">
        <strong>Catatan Penting:</strong> Jika memakai kamera 360° (<em>Insta360, Ricoh Theta, DJI Osmo 360</em>), ekspor sebagai <strong>2:1 Equirectangular JPG</strong>. Hindari resolusi di atas <code>4096 × 2048 px</code> bila prioritas utama adalah pengunjung smartphone agar tidak <em>blank/lag</em> di GPU WebGL HP.
    </div>
</div>
