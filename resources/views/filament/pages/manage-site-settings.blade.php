<x-filament-panels::page>
    <style>
        .gm-settings-wrap {
            display: flex;
            flex-direction: column;
            gap: 14px;
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
        }
        .gm-settings-card {
            background: #FFFFFF;
            border: 1px solid rgba(31, 38, 44, 0.08);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px -10px rgba(31, 38, 44, 0.08);
        }
        .gm-acc-trigger {
            width: 100%;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 18px 24px;
            background: transparent;
            border: none;
            text-align: left;
            cursor: pointer;
            transition: background-color 160ms ease;
        }
        .gm-acc-trigger:hover {
            background: rgba(250, 247, 238, 0.7);
        }
        .gm-acc-left {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
            flex: 1;
        }
        .gm-acc-num {
            width: 28px;
            height: 28px;
            border-radius: 9999px;
            background: #FAF7EE;
            border: 1px solid rgba(31, 38, 44, 0.12);
            color: #1F262C;
            font-size: 12px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: background-color 160ms ease, color 160ms ease, border-color 160ms ease;
        }
        .gm-acc-num.is-open {
            background: #D95D24;
            border-color: #D95D24;
            color: #FFFFFF;
        }
        .gm-acc-right {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }
        .gm-acc-chevron {
            width: 18px;
            height: 18px;
            color: #4B5560;
            transition: transform 200ms ease;
        }
        .gm-acc-chevron.is-open {
            transform: rotate(180deg);
        }
        .gm-acc-body {
            padding: 0 24px 22px 24px;
            border-top: 1px solid rgba(31, 38, 44, 0.07);
            padding-top: 18px;
        }
        .gm-settings-title {
            font-size: 15.5px;
            font-weight: 700;
            color: #1F262C;
            margin: 0;
        }
        .gm-settings-sub {
            font-size: 12.5px;
            color: #4B5560;
            margin: 2px 0 0 0;
        }
        .gm-active-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 9999px;
            font-size: 12px;
            font-weight: 700;
            background: rgba(30, 130, 60, 0.12);
            color: #1E823C;
            border: 1px solid rgba(30, 130, 60, 0.22);
        }
        .gm-logo-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 16px;
            margin-bottom: 18px;
            padding: 16px;
            border-radius: 16px;
            background: #FAF7EE;
            border: 1px dashed rgba(31, 38, 44, 0.18);
        }
        .gm-logo-row {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .gm-logo-thumb {
            min-width: 58px;
            max-width: 140px;
            height: 58px;
            border-radius: 12px;
            background: #FFFFFF;
            color: #1F262C;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Georgia, serif;
            font-weight: 700;
            font-size: 20px;
            overflow: hidden;
            flex-shrink: 0;
            padding: 4px 8px;
            border: 1.5px solid rgba(217, 93, 36, 0.35);
            box-shadow: 0 6px 14px -4px rgba(31, 38, 44, 0.14);
        }
        .gm-logo-thumb img {
            max-width: 100%;
            max-height: 100%;
            width: auto;
            height: 46px;
            object-fit: contain;
        }
        .gm-logo-preview-card {
            background: #FFFFFF;
            border: 1px solid rgba(31, 38, 44, 0.08);
            border-radius: 14px;
            padding: 12px 16px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 6px;
        }
        .gm-file-input {
            display: block;
            width: 100%;
            font-size: 12px;
            color: #4B5560;
            margin-top: 6px;
        }
        .gm-file-input::file-selector-button {
            margin-right: 10px;
            padding: 6px 12px;
            border-radius: 8px;
            border: 1px solid rgba(217, 93, 36, 0.35);
            background: #FFFFFF;
            color: #D95D24;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }
        .gm-file-input::file-selector-button:hover {
            background: #FFF5F0;
        }
        .gm-btn-danger-outline {
            padding: 5px 10px;
            border-radius: 8px;
            border: 1px solid rgba(220, 38, 38, 0.28);
            background: #FFFFFF;
            color: #DC2626;
            font-size: 11.5px;
            font-weight: 600;
            cursor: pointer;
        }
        .gm-btn-danger-outline:hover {
            background: #FEF2F2;
        }
        .gm-theme-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 14px;
        }
        .gm-theme-card {
            position: relative;
            display: block;
            cursor: pointer;
            border-radius: 16px;
            padding: 14px;
            border: 2px solid rgba(31, 38, 44, 0.1);
            background: #FFFFFF;
            transition: border-color 200ms ease, transform 200ms ease, box-shadow 200ms ease, background-color 200ms ease;
        }
        .gm-theme-card:hover {
            transform: translateY(-2px);
            border-color: rgba(217, 93, 36, 0.45);
            box-shadow: 0 10px 22px -8px rgba(31, 38, 44, 0.12);
        }
        .gm-theme-card.is-selected {
            border-color: #D95D24;
            background: #FAF7EE;
            box-shadow: 0 10px 24px -8px rgba(217, 93, 36, 0.24);
        }
        .gm-theme-radio {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }
        .gm-theme-preview {
            height: 58px;
            border-radius: 11px;
            padding: 8px 10px;
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            margin-bottom: 12px;
        }
        .gm-theme-preview-bar {
            width: 44px;
            height: 7px;
            border-radius: 9999px;
            opacity: 0.9;
        }
        .gm-theme-preview-btn {
            padding: 2px 8px;
            border-radius: 6px;
            font-size: 10px;
            font-weight: 700;
        }
        .gm-swatch-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 8px;
        }
        .gm-swatches {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .gm-swatch {
            width: 14px;
            height: 14px;
            border-radius: 9999px;
            border: 1px solid rgba(0, 0, 0, 0.14);
            display: inline-block;
        }
        .gm-selected-tag {
            font-size: 10px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 9999px;
            background: #D95D24;
            color: #FFFFFF;
        }
        .gm-theme-name {
            font-size: 13.5px;
            font-weight: 700;
            color: #1F262C;
        }
        .gm-theme-desc {
            font-size: 11.5px;
            color: #4B5560;
            margin-top: 3px;
            line-height: 1.35;
        }
        .gm-form-grid-3 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 16px;
        }
        .gm-col-span-full {
            grid-column: 1 / -1;
        }
        .gm-field-label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: #1F262C;
            margin-bottom: 6px;
        }
        .gm-req {
            color: #DC2626;
            font-size: 11px;
            font-weight: 500;
            margin-left: 2px;
        }
        .gm-input {
            width: 100%;
            box-sizing: border-box;
            padding: 9px 12px;
            border-radius: 10px;
            border: 1.5px solid rgba(31, 38, 44, 0.15);
            background: #FAF7EE;
            color: #1F262C;
            font-size: 13px;
            outline: none;
            transition: border-color 180ms ease, background-color 180ms ease, box-shadow 180ms ease;
        }
        .gm-input:focus {
            background: #FFFFFF;
            border-color: #D95D24;
            box-shadow: 0 0 0 3px rgba(217, 93, 36, 0.14);
        }
        .gm-vis-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 12px;
        }
        .gm-vis-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 14px;
            border: 1.5px solid rgba(31, 38, 44, 0.1);
            background: #FAF7EE;
            cursor: pointer;
            transition: border-color 180ms ease, background-color 180ms ease;
        }
        .gm-vis-card.is-on {
            background: #FFFFFF;
            border-color: rgba(30, 130, 60, 0.35);
        }
        .gm-vis-title {
            font-size: 12.5px;
            font-weight: 700;
            color: #1F262C;
        }
        .gm-vis-desc {
            font-size: 11px;
            color: #4B5560;
            margin-top: 2px;
            line-height: 1.3;
        }
        .gm-switch {
            position: relative;
            width: 42px;
            height: 24px;
            border-radius: 9999px;
            background: #CBD5E1;
            flex-shrink: 0;
            transition: background-color 200ms ease;
        }
        .gm-switch.is-on {
            background: #1E823C;
        }
        .gm-switch-knob {
            position: absolute;
            top: 3px;
            left: 3px;
            width: 18px;
            height: 18px;
            border-radius: 9999px;
            background: #FFFFFF;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            transition: transform 200ms ease;
        }
        .gm-switch.is-on .gm-switch-knob {
            transform: translateX(18px);
        }
        .gm-btn-outline {
            padding: 6px 12px;
            border-radius: 10px;
            border: 1px solid rgba(31, 38, 44, 0.18);
            background: #FFFFFF;
            color: #1F262C;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }
        .gm-btn-outline:hover {
            background: #FAF7EE;
        }
        .gm-save-row {
            display: flex;
            justify-content: flex-end;
            margin-top: 6px;
        }
        .gm-save-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 22px;
            border-radius: 12px;
            border: none;
            background: linear-gradient(90deg, #D95D24 0%, #E6743D 100%);
            color: #FFFFFF;
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 8px 20px -6px rgba(217, 93, 36, 0.5);
            transition: transform 160ms ease, opacity 160ms ease;
        }
        .gm-save-btn:hover {
            transform: translateY(-1px);
            opacity: 0.95;
        }
    </style>

    @php
        $themeNames = [
            'grandmaster-signature' => 'Grand Master Signature',
            'quiet-luxury' => 'Quiet Luxury',
            'dark-royal' => 'Dark Royal Luxury',
            'modern-tropical' => 'Modern Tropical Resort',
        ];
        $activeVisibilityCount = collect(array_keys(\App\Filament\Pages\ManageSiteSettings::VISIBILITY_ITEMS))
            ->filter(fn ($k) => (bool) $this->{$k})
            ->count();
        $totalVisibilityCount = count(\App\Filament\Pages\ManageSiteSettings::VISIBILITY_ITEMS);

        $previewLogoUrl = null;
        if ($site_logo_upload && method_exists($site_logo_upload, 'temporaryUrl')) {
            try {
                $previewLogoUrl = $site_logo_upload->temporaryUrl();
            } catch (\Throwable) {
                $previewLogoUrl = null;
            }
        } elseif (! empty($site_logo)) {
            $previewLogoUrl = \Illuminate\Support\Facades\Storage::disk('public')->url($site_logo);
        }
    @endphp

    <form
        wire:submit="save"
        x-data="{ openSections: { identity: true, theme: false, visibility: false, social: false, indexing: false } }"
        class="gm-settings-wrap"
    >
        {{-- Accordion 1 (Teratas & Default Terbuka): Identitas Hotel, Logo Publik & WhatsApp Reservasi --}}
        <div class="gm-settings-card">
            <button type="button" @click="openSections.identity = !openSections.identity" class="gm-acc-trigger">
                <div class="gm-acc-left">
                    <span class="gm-acc-num" :class="{ 'is-open': openSections.identity }">1</span>
                    <div>
                        <h2 class="gm-settings-title">Identitas Hotel, Logo Publik &amp; WhatsApp Reservasi</h2>
                        <p class="gm-settings-sub">Upload logo website publik, nama hotel, nomor WhatsApp resmi, serta alamat &amp; peta lokasi.</p>
                    </div>
                </div>
                <div class="gm-acc-right">
                    <span class="gm-active-pill">{{ $previewLogoUrl ? '● Logo Terpasang' : '● Badge GM Default' }}</span>
                    <svg class="gm-acc-chevron" :class="{ 'is-open': openSections.identity }" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </div>
            </button>

            <div x-show="openSections.identity" x-collapse class="gm-acc-body">
                {{-- Upload Logo Publik & Pratinjau --}}
                <div class="gm-logo-grid">
                    <div class="gm-logo-row">
                        <div class="gm-logo-thumb">
                            @if($previewLogoUrl)
                                <img src="{{ $previewLogoUrl }}" alt="Logo Website Publik">
                            @else
                                GM
                            @endif
                        </div>
                        <div style="flex:1; min-width:0;">
                            <div class="gm-field-label" style="margin-bottom:2px;">Logo Website Publik (Navbar, Footer &amp; Favicon)</div>
                            <div style="font-size:11.5px; color:#4B5560;">Format PNG, JPG, WEBP, atau SVG (maks. 2 MB). Disarankan rasio 1:1.</div>
                            <input type="file" wire:model="site_logo_upload" accept=".png,.jpg,.jpeg,.webp,.svg" class="gm-file-input">
                            <div wire:loading wire:target="site_logo_upload" style="font-size:11px; color:#D95D24; font-weight:600; margin-top:4px;">Mengunggah pratinjau logo...</div>
                            @error('site_logo_upload')
                                <div style="font-size:11px; color:#DC2626; font-weight:600; margin-top:4px;">{{ $message }}</div>
                            @enderror
                            @if($site_logo)
                                <div style="margin-top:8px;">
                                    <button type="button" wire:click="removeSiteLogo" class="gm-btn-danger-outline">Hapus Logo &amp; Pakai Inisial GM</button>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="gm-logo-preview-card" style="gap: 10px;">
                        <div style="font-size:11px; font-weight:700; color:#4B5560; text-transform:uppercase;">Pratinjau Tampilan di Header Publik</div>
                        <div style="display:flex; align-items:center; gap:10px; padding: 6px 10px; border-radius: 10px; border: 1px solid rgba(31,38,44,0.08); background: #FFFFFF;">
                            @if($previewLogoUrl)
                                <img src="{{ $previewLogoUrl }}" alt="Preview" style="height:44px; width:auto; max-width:200px; object-fit:contain; flex-shrink:0;">
                            @else
                                <div style="width:40px; height:40px; border-radius:9999px; background:#D95D24; color:#FFFFFF; display:flex; align-items:center; justify-content:center; font-family:Georgia, serif; font-weight:700; font-size:16px; flex-shrink:0;">
                                    GM
                                </div>
                            @endif

                            @if(!$previewLogoUrl || $show_brand_text_with_logo)
                                <div style="min-width:0;">
                                    <div style="font-family:Georgia, serif; font-weight:700; font-size:16px; color:#1F262C; line-height:1.1; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $site_name ?: 'GRAND MASTER' }}</div>
                                    <div style="font-size:11.5px; color:#4B5560; margin-top:2px;">Hotel Purwodadi</div>
                                </div>
                            @endif
                        </div>

                        <label class="gm-vis-card {{ $show_brand_text_with_logo ? 'is-on' : '' }}" style="padding: 9px 12px;">
                            <input type="checkbox" wire:model.live="show_brand_text_with_logo" class="gm-theme-radio">
                            <div>
                                <div class="gm-vis-title">Tampilkan Teks Brand di Samping Logo</div>
                                <div class="gm-vis-desc">Matikan jika logo yang diunggah sudah memuat teks nama hotel.</div>
                            </div>
                            <span class="gm-switch {{ $show_brand_text_with_logo ? 'is-on' : '' }}">
                                <span class="gm-switch-knob"></span>
                            </span>
                        </label>
                    </div>
                </div>

                <div class="gm-form-grid-3">
                    <div>
                        <label class="gm-field-label">Nama Hotel <span class="gm-req">* (wajib diisi)</span></label>
                        <input type="text" wire:model="site_name" class="gm-input" required>
                    </div>
                    <div>
                        <label class="gm-field-label">Nomor WhatsApp Resmi <span class="gm-req">* (wajib diisi)</span></label>
                        <input type="text" wire:model="whatsapp_number" placeholder="6281234567890" class="gm-input" required>
                    </div>
                    <div>
                        <label class="gm-field-label">Telepon Hotel</label>
                        <input type="text" wire:model="hotel_phone" class="gm-input">
                    </div>
                    <div>
                        <label class="gm-field-label">Email Reservasi</label>
                        <input type="email" wire:model="hotel_email" class="gm-input">
                    </div>
                    <div style="grid-column: span 2;">
                        <label class="gm-field-label">Tagline Hero Utama <span class="gm-req">* (wajib diisi)</span></label>
                        <input type="text" wire:model="site_tagline" class="gm-input" required>
                    </div>
                    <div class="gm-col-span-full">
                        <label class="gm-field-label">Alamat Lengkap Hotel</label>
                        <textarea wire:model="hotel_address" rows="2" class="gm-input"></textarea>
                    </div>
                    <div class="gm-col-span-full">
                        <label class="gm-field-label">URL Embed Google Maps (Lokasi Purwodadi)</label>
                        <input type="text" wire:model="maps_embed_url" class="gm-input">
                    </div>
                </div>
            </div>
        </div>

        {{-- Accordion 2: Pilihan Dynamic Theme dengan Visual Preview --}}
        <div class="gm-settings-card">
            <button type="button" @click="openSections.theme = !openSections.theme" class="gm-acc-trigger">
                <div class="gm-acc-left">
                    <span class="gm-acc-num" :class="{ 'is-open': openSections.theme }">2</span>
                    <div>
                        <h2 class="gm-settings-title">Pilih Tema Tampilan Publik</h2>
                        <p class="gm-settings-sub">Klik salah satu tema di bawah ini untuk mengubah nuansa warna website Grand Master Hotel Purwodadi secara instan.</p>
                    </div>
                </div>
                <div class="gm-acc-right">
                    <span class="gm-active-pill">● Aktif: {{ $themeNames[$active_theme] ?? $active_theme }}</span>
                    <svg class="gm-acc-chevron" :class="{ 'is-open': openSections.theme }" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </div>
            </button>

            <div x-show="openSections.theme" x-collapse class="gm-acc-body">
                <div class="gm-theme-grid">
                    <label class="gm-theme-card {{ $active_theme === 'grandmaster-signature' ? 'is-selected' : '' }}">
                        <input type="radio" wire:model.live="active_theme" value="grandmaster-signature" class="gm-theme-radio">
                        <div class="gm-theme-preview" style="background: linear-gradient(125deg, #1F262C 0%, #343F49 100%);">
                            <span class="gm-theme-preview-bar" style="background:#FAF7EE;"></span>
                            <span class="gm-theme-preview-btn" style="background:#D95D24;color:#FFFFFF;">Pesan WA</span>
                        </div>
                        <div class="gm-swatch-row">
                            <div class="gm-swatches">
                                <span class="gm-swatch" style="background:#FAF7EE;"></span>
                                <span class="gm-swatch" style="background:#1F262C;"></span>
                                <span class="gm-swatch" style="background:#D95D24;"></span>
                                <span class="gm-swatch" style="background:#1E823C;"></span>
                            </div>
                            @if($active_theme === 'grandmaster-signature')
                                <span class="gm-selected-tag">✓ Dipilih</span>
                            @endif
                        </div>
                        <div class="gm-theme-name">Grand Master Signature</div>
                        <div class="gm-theme-desc">Default • Fasad Asli (Ivory, Charcoal, Terracotta &amp; Leaf Green)</div>
                    </label>

                    <label class="gm-theme-card {{ $active_theme === 'quiet-luxury' ? 'is-selected' : '' }}">
                        <input type="radio" wire:model.live="active_theme" value="quiet-luxury" class="gm-theme-radio">
                        <div class="gm-theme-preview" style="background: linear-gradient(125deg, #292524 0%, #57534E 100%);">
                            <span class="gm-theme-preview-bar" style="background:#FAF8F5;"></span>
                            <span class="gm-theme-preview-btn" style="background:#B48A4E;color:#FFFFFF;">Pesan WA</span>
                        </div>
                        <div class="gm-swatch-row">
                            <div class="gm-swatches">
                                <span class="gm-swatch" style="background:#FAF8F5;"></span>
                                <span class="gm-swatch" style="background:#B48A4E;"></span>
                                <span class="gm-swatch" style="background:#1C1917;"></span>
                            </div>
                            @if($active_theme === 'quiet-luxury')
                                <span class="gm-selected-tag">✓ Dipilih</span>
                            @endif
                        </div>
                        <div class="gm-theme-name">Quiet Luxury</div>
                        <div class="gm-theme-desc">Warm Ivory, Deep Charcoal &amp; Champagne Gold</div>
                    </label>

                    <label class="gm-theme-card {{ $active_theme === 'dark-royal' ? 'is-selected' : '' }}">
                        <input type="radio" wire:model.live="active_theme" value="dark-royal" class="gm-theme-radio">
                        <div class="gm-theme-preview" style="background: linear-gradient(125deg, #06080D 0%, #141923 100%);">
                            <span class="gm-theme-preview-bar" style="background:#E2E8F0;"></span>
                            <span class="gm-theme-preview-btn" style="background:#D4AF37;color:#0B0E14;">Pesan WA</span>
                        </div>
                        <div class="gm-swatch-row">
                            <div class="gm-swatches">
                                <span class="gm-swatch" style="background:#0B0E14;"></span>
                                <span class="gm-swatch" style="background:#D4AF37;"></span>
                                <span class="gm-swatch" style="background:#F8FAFC;"></span>
                            </div>
                            @if($active_theme === 'dark-royal')
                                <span class="gm-selected-tag">✓ Dipilih</span>
                            @endif
                        </div>
                        <div class="gm-theme-name">Dark Royal Luxury</div>
                        <div class="gm-theme-desc">Deep Obsidian/Navy &amp; Metallic Gold</div>
                    </label>

                    <label class="gm-theme-card {{ $active_theme === 'modern-tropical' ? 'is-selected' : '' }}">
                        <input type="radio" wire:model.live="active_theme" value="modern-tropical" class="gm-theme-radio">
                        <div class="gm-theme-preview" style="background: linear-gradient(125deg, #064E3B 0%, #059669 100%);">
                            <span class="gm-theme-preview-bar" style="background:#F6FBF9;"></span>
                            <span class="gm-theme-preview-btn" style="background:#FFFFFF;color:#064E3B;">Pesan WA</span>
                        </div>
                        <div class="gm-swatch-row">
                            <div class="gm-swatches">
                                <span class="gm-swatch" style="background:#F6FBF9;"></span>
                                <span class="gm-swatch" style="background:#059669;"></span>
                                <span class="gm-swatch" style="background:#0F2922;"></span>
                            </div>
                            @if($active_theme === 'modern-tropical')
                                <span class="gm-selected-tag">✓ Dipilih</span>
                            @endif
                        </div>
                        <div class="gm-theme-name">Modern Tropical Resort</div>
                        <div class="gm-theme-desc">Crisp White, Deep Emerald &amp; Warm Brass</div>
                    </label>
                </div>
            </div>
        </div>

        {{-- Accordion 3: Kontrol Visibilitas Semua Section & Komponen Publik --}}
        <div class="gm-settings-card">
            <button type="button" @click="openSections.visibility = !openSections.visibility" class="gm-acc-trigger">
                <div class="gm-acc-left">
                    <span class="gm-acc-num" :class="{ 'is-open': openSections.visibility }">3</span>
                    <div>
                        <h2 class="gm-settings-title">Visibilitas Section &amp; Komponen Website Publik</h2>
                        <p class="gm-settings-sub">Atur bagian mana saja yang ditampilkan atau disembunyikan pada website publik (otomatis menyinkronkan menu navigasi &amp; footer).</p>
                    </div>
                </div>
                <div class="gm-acc-right">
                    <span class="gm-active-pill">{{ $activeVisibilityCount }}/{{ $totalVisibilityCount }} Aktif</span>
                    <svg class="gm-acc-chevron" :class="{ 'is-open': openSections.visibility }" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </div>
            </button>

            <div x-show="openSections.visibility" x-collapse class="gm-acc-body">
                <div style="display:flex; justify-content:flex-end; margin-bottom:12px;">
                    <button type="button" wire:click="enableAllVisibility" class="gm-btn-outline">✓ Aktifkan Semua</button>
                </div>

                <div class="gm-vis-grid">
                    @foreach(\App\Filament\Pages\ManageSiteSettings::VISIBILITY_ITEMS as $visKey => [$visTitle, $visDesc])
                        @php $isOn = (bool) $this->{$visKey}; @endphp
                        <label class="gm-vis-card {{ $isOn ? 'is-on' : '' }}">
                            <input type="checkbox" wire:model.live="{{ $visKey }}" class="gm-theme-radio">
                            <div>
                                <div class="gm-vis-title">{{ $visTitle }}</div>
                                <div class="gm-vis-desc">{{ $visDesc }}</div>
                            </div>
                            <span class="gm-switch {{ $isOn ? 'is-on' : '' }}">
                                <span class="gm-switch-knob"></span>
                            </span>
                        </label>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Accordion 4: Media Sosial & Video Showcase YouTube --}}
        <div class="gm-settings-card">
            <button type="button" @click="openSections.social = !openSections.social" class="gm-acc-trigger">
                <div class="gm-acc-left">
                    <span class="gm-acc-num" :class="{ 'is-open': openSections.social }">4</span>
                    <div>
                        <h2 class="gm-settings-title">Media Sosial Footer &amp; Video Showcase YouTube</h2>
                        <p class="gm-settings-sub">Tautan sosial media akan muncul di Footer publik, dan video YouTube tampil 1 kolom penuh di Beranda.</p>
                    </div>
                </div>
                <div class="gm-acc-right">
                    <svg class="gm-acc-chevron" :class="{ 'is-open': openSections.social }" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </div>
            </button>

            <div x-show="openSections.social" x-collapse class="gm-acc-body">
                <div class="gm-form-grid-3">
                    <div>
                        <label class="gm-field-label">URL Instagram</label>
                        <input type="url" wire:model="instagram_url" placeholder="https://instagram.com/..." class="gm-input">
                    </div>
                    <div>
                        <label class="gm-field-label">URL Facebook</label>
                        <input type="url" wire:model="facebook_url" placeholder="https://facebook.com/..." class="gm-input">
                    </div>
                    <div>
                        <label class="gm-field-label">URL TikTok</label>
                        <input type="url" wire:model="tiktok_url" placeholder="https://tiktok.com/@..." class="gm-input">
                    </div>
                    <div>
                        <label class="gm-field-label">URL Channel YouTube</label>
                        <input type="url" wire:model="youtube_url" placeholder="https://youtube.com/@..." class="gm-input">
                    </div>
                    <div style="grid-column: span 2;">
                        <label class="gm-field-label">URL Video YouTube (Untuk Beranda 1 Kolom Penuh)</label>
                        <input type="url" wire:model="youtube_video_url" placeholder="https://www.youtube.com/watch?v=..." class="gm-input">
                    </div>
                    <div>
                        <label class="gm-field-label">Judul Section Video</label>
                        <input type="text" wire:model="youtube_video_title" placeholder="Pesona Kemewahan Grand Master Hotel" class="gm-input">
                    </div>
                    <div style="grid-column: span 2;">
                        <label class="gm-field-label">Subjudul / Deskripsi Singkat Video</label>
                        <input type="text" wire:model="youtube_video_subtitle" placeholder="Cuplikan suasana hotel & fasilitas terbaik di Purwodadi." class="gm-input">
                    </div>
                </div>
            </div>
        </div>

        {{-- Accordion 5: Status Publikasi & Proteksi Pre-Launch (SEO / Indexing) --}}
        <div class="gm-settings-card">
            <button type="button" @click="openSections.indexing = !openSections.indexing" class="gm-acc-trigger">
                <div class="gm-acc-left">
                    <span class="gm-acc-num" :class="{ 'is-open': openSections.indexing }">5</span>
                    <div>
                        <h2 class="gm-settings-title">Status Publikasi &amp; Indexing Mesin Pencari (Pre-Launch)</h2>
                        <p class="gm-settings-sub">Matikan saat website masih tahap pengembangan agar tidak diindeks Google. Aktifkan saat website resmi dipublikasikan.</p>
                    </div>
                </div>
                <div class="gm-acc-right">
                    @if($allow_search_indexing)
                        <span class="gm-active-pill">● Publik (Indexing Aktif)</span>
                    @else
                        <span class="gm-active-pill" style="background: rgba(217, 119, 6, 0.12); color: #B45309; border-color: rgba(217, 119, 6, 0.25);">● Mode Pre-Launch (Noindex Aktif)</span>
                    @endif
                    <svg class="gm-acc-chevron" :class="{ 'is-open': openSections.indexing }" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </div>
            </button>

            <div x-show="openSections.indexing" x-collapse class="gm-acc-body">
                <label class="gm-vis-card {{ $allow_search_indexing ? 'is-on' : '' }}" style="max-width: 100%;">
                    <input type="checkbox" wire:model.live="allow_search_indexing" class="gm-theme-radio">
                    <div>
                        <div class="gm-vis-title">Izinkan Indexing Mesin Pencari (Google, Bing, dll.)</div>
                        <div class="gm-vis-desc">
                            Saat <strong>NONAKTIF</strong>, website otomatis mengirim header <code>X-Robots-Tag: noindex, nofollow</code>, meta robots noindex, dan <code>/robots.txt</code> mengatur <code>Disallow: /</code>.
                        </div>
                    </div>
                    <span class="gm-switch {{ $allow_search_indexing ? 'is-on' : '' }}">
                        <span class="gm-switch-knob"></span>
                    </span>
                </label>
            </div>
        </div>

        <div class="gm-save-row">
            <button type="submit" wire:loading.attr="disabled" class="gm-save-btn">
                <span wire:loading.remove wire:target="save">✓ Simpan Semua Pengaturan</span>
                <span wire:loading wire:target="save">Menyimpan Pengaturan...</span>
            </button>
        </div>
    </form>
</x-filament-panels::page>
