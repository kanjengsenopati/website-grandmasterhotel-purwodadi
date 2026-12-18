<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Auth\CustomLogin;
use App\Filament\Pages\Auth\EditProfile;
use App\Filament\Widgets\HotelStatsOverview;
use App\Filament\Widgets\LatestVisitorsTable;
use App\Filament\Widgets\VisitorTrendChart;
use App\Models\SiteSetting;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\HtmlString;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        app()->setLocale('id');

        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->brandName('Grand Master Hotel')
            ->brandLogo(fn (): HtmlString => new HtmlString(
                '<div style="display:flex;align-items:center;gap:9px;min-width:0;">'
                . '<span style="width:30px;height:30px;border-radius:9999px;background:#D95D24;color:#FFFFFF;display:inline-flex;align-items:center;justify-content:center;font-family:Georgia,serif;font-weight:700;font-size:13px;flex-shrink:0;box-shadow:0 4px 10px rgba(217,93,36,0.4);">GM</span>'
                . '<span style="display:flex;flex-direction:column;min-width:0;">'
                . '<span style="color:#FFFFFF;font-weight:700;font-size:13px;line-height:1.1;white-space:nowrap;">GRAND MASTER</span>'
                . '<span style="color:#94A3B8;font-size:10px;line-height:1.2;white-space:nowrap;">Admin Purwodadi</span>'
                . '</span>'
                . '</div>'
            ))
            ->topbar(false)
            ->login(CustomLogin::class)
            ->profile(EditProfile::class, isSimple: false)
            ->font('Plus Jakarta Sans')
            ->sidebarCollapsibleOnDesktop()
            ->sidebarWidth('14.75rem')
            ->colors([
                'primary' => Color::hex('#D95D24'),
                'success' => Color::hex('#1E823C'),
                'gray' => Color::Slate,
            ])
            ->navigationGroups([
                'Reservasi & Leads',
                'Akomodasi & Fasilitas',
                'Pemasaran & Media',
                'Pengaturan Website',
            ])
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): HtmlString => new HtmlString(<<<'HTML'
                <style>
                    /* Warm Ivory Elevated Canvas (Tanpa Topbar Panjang) */
                    body.fi-body {
                        background-color: #FAF7EE !important;
                    }
                    .dark body.fi-body {
                        background-color: #0F1419 !important;
                    }
                    .fi-main {
                        padding-top: 0.35rem !important;
                    }
                    .fi-page {
                        padding-top: 0 !important;
                    }

                    /* Modern Premium Blue Solid Sidebar (#1E3A8A, Tanpa Gradasi) */
                    .fi-sidebar {
                        background: #1E3A8A !important;
                        border-right: 1px solid rgba(255, 255, 255, 0.12) !important;
                        box-shadow: 8px 0 30px -12px rgba(15, 23, 42, 0.32) !important;
                    }
                    .fi-sidebar-header-ctn {
                        padding-top: 3px !important;
                    }
                    .fi-sidebar-header {
                        background: transparent !important;
                        border-bottom: 1px solid rgba(255, 255, 255, 0.16) !important;
                        box-shadow: none !important;
                        padding: 0.75rem 0.75rem !important;
                    }
                    .fi-sidebar-header button,
                    .fi-sidebar-open-collapse-sidebar-btn,
                    .fi-sidebar-close-collapse-sidebar-btn {
                        color: rgba(255, 255, 255, 0.9) !important;
                    }
                    .fi-sidebar-header button:hover {
                        background-color: rgba(255, 255, 255, 0.16) !important;
                        color: #FFFFFF !important;
                    }
                    .fi-sidebar-nav {
                        padding: 0.5rem 0.6rem !important;
                        gap: 0.4rem !important;
                        scrollbar-width: none !important;
                        -ms-overflow-style: none !important;
                    }
                    .fi-sidebar-nav::-webkit-scrollbar {
                        display: none !important;
                    }
                    .fi-sidebar-nav-groups {
                        gap: 0.45rem !important;
                    }
                    .fi-sidebar-group-btn {
                        padding: 0.22rem 0.5rem !important;
                    }
                    .fi-sidebar-group-label {
                        color: rgba(255, 255, 255, 0.74) !important;
                        font-size: 0.65rem !important;
                        font-weight: 700 !important;
                        letter-spacing: 0.04em !important;
                        text-transform: uppercase !important;
                    }
                    .fi-sidebar-group-collapse-btn {
                        color: rgba(255, 255, 255, 0.78) !important;
                    }
                    .fi-sidebar-group-items {
                        gap: 0.1rem !important;
                    }

                    /* Filament v5 Item Button Selector (.fi-sidebar-item-btn) */
                    .fi-sidebar-item-btn {
                        padding: 0.4rem 0.68rem !important;
                        border-radius: 0.7rem !important;
                        gap: 0.58rem !important;
                        transition: background-color 180ms ease, transform 180ms ease !important;
                    }
                    .fi-sidebar-item-btn:hover {
                        background-color: rgba(255, 255, 255, 0.14) !important;
                    }
                    .fi-sidebar-item-label {
                        color: rgba(255, 255, 255, 0.92) !important;
                        font-size: 0.79rem !important;
                        font-weight: 500 !important;
                    }
                    .fi-sidebar-item-icon {
                        color: rgba(255, 255, 255, 0.84) !important;
                        width: 1.05rem !important;
                        height: 1.05rem !important;
                    }

                    /* Active Nav (Frosted Glass Pill) */
                    .fi-sidebar-item.fi-active > .fi-sidebar-item-btn,
                    .fi-sidebar-item.fi-active > .fi-sidebar-item-btn:hover {
                        background: rgba(255, 255, 255, 0.22) !important;
                        border: 1px solid rgba(255, 255, 255, 0.32) !important;
                        box-shadow: 0 8px 20px -6px rgba(15, 23, 42, 0.28) !important;
                    }
                    .fi-sidebar-item.fi-active > .fi-sidebar-item-btn .fi-sidebar-item-label,
                    .fi-sidebar-item.fi-active > .fi-sidebar-item-btn .fi-sidebar-item-icon {
                        color: #FFFFFF !important;
                        font-weight: 700 !important;
                    }

                    /* Sidebar Footer (User Menu & Quick Website Link) */
                    .fi-sidebar-footer {
                        border-top: 1px solid rgba(255, 255, 255, 0.08) !important;
                        padding: 0.5rem 0.65rem !important;
                    }
                    .fi-sidebar-footer .fi-user-menu-trigger,
                    .fi-sidebar-footer .fi-user-menu-trigger-text,
                    .fi-sidebar-footer .fi-user-menu-trigger svg {
                        color: #F1F5F9 !important;
                        border-radius: 0.75rem !important;
                    }
                    .fi-sidebar-footer .fi-user-menu-trigger-text {
                        font-size: 0.8rem !important;
                        font-weight: 600 !important;
                    }
                    .fi-sidebar-footer .fi-user-menu-trigger:hover {
                        background-color: rgba(255, 255, 255, 0.08) !important;
                    }

                    /* Sembunyikan User Menu di Sidebar Footer (dipindah ke pojok kanan atas) */
                    .fi-sidebar-footer .fi-user-menu {
                        display: none !important;
                    }

                    /* Sembunyikan Heading "Dasbor" di Halaman Dashboard, tetap tampilkan User Menu di kanan atas */
                    .fi-page-dashboard .fi-header-heading-ctn,
                    body:has(.fi-wi-stats-overview) .fi-header > div:first-child {
                        display: none !important;
                    }
                    .fi-page-dashboard .fi-header,
                    body:has(.fi-wi-stats-overview) .fi-header {
                        display: flex !important;
                        justify-content: flex-end !important;
                    }

                    /* Header Bersih Sejajar User Menu di Semua Halaman (Tanpa Kotak Putih Terpisah) */
                    .fi-header {
                        background: transparent !important;
                        border: none !important;
                        box-shadow: none !important;
                        padding: 0 0 0.5rem 0 !important;
                        margin-bottom: 0 !important;
                        display: flex !important;
                        align-items: center !important;
                        justify-content: space-between !important;
                        gap: 1rem !important;
                    }
                    .fi-header-heading {
                        font-size: 1.35rem !important;
                        font-weight: 700 !important;
                        letter-spacing: -0.025em !important;
                        color: #0F172A !important;
                    }
                    .fi-header-actions-ctn {
                        display: flex !important;
                        align-items: center !important;
                        gap: 0.65rem !important;
                    }

                    /* Semua Tombol Utama (Buat, Simpan, dll.) Memakai Gradient Blue-Indigo */
                    .fi-btn.fi-color-primary,
                    .fi-btn.fi-btn-color-primary {
                        background: linear-gradient(135deg, #3B82F6 0%, #6366F1 100%) !important;
                        color: #FFFFFF !important;
                        border: none !important;
                        border-radius: 0.75rem !important;
                        box-shadow: 0 6px 16px -4px rgba(59, 130, 246, 0.42) !important;
                        transition: transform 180ms ease, box-shadow 180ms ease, opacity 180ms ease !important;
                    }
                    .fi-btn.fi-color-primary:hover,
                    .fi-btn.fi-btn-color-primary:hover {
                        opacity: 0.95 !important;
                        transform: translateY(-1px) !important;
                        box-shadow: 0 10px 22px -4px rgba(79, 70, 229, 0.48) !important;
                    }

                    /* Sembunyikan Ikon Kolom [|||] & Susun Toolbar Kanan: [Cari] [Buat ...] */
                    .fi-ta-col-manager {
                        display: none !important;
                    }
                    .fi-ta-header-toolbar {
                        display: flex !important;
                        align-items: center !important;
                        justify-content: flex-end !important;
                        gap: 0.65rem !important;
                    }
                    .fi-ta-header-toolbar > .fi-ta-search-field {
                        order: 1 !important;
                        margin-inline-start: auto !important;
                    }
                    .fi-ta-header-toolbar > .fi-ta-actions {
                        order: 2 !important;
                        margin-left: 0 !important;
                    }

                    /* Elevated Anti-Flat Cards, Tables & Widgets */
                    .fi-section,
                    .fi-ta-ctn {
                        border-radius: 1.25rem !important;
                        box-shadow: 0 10px 30px -10px rgba(31, 38, 44, 0.08) !important;
                        border: 1px solid rgba(31, 38, 44, 0.06) !important;
                    }

                    /* 4 Kartu Stat Compact dengan Latar Smooth Vibrant Gradient & Teks Putih */
                    .fi-wi-stats-overview-stat {
                        position: relative !important;
                        overflow: hidden !important;
                        border-radius: 1.15rem !important;
                        padding: 1rem 1.15rem !important;
                        border: none !important;
                        box-shadow: 0 12px 26px -10px rgba(15, 23, 42, 0.22) !important;
                        transition: transform 220ms ease, box-shadow 220ms ease !important;
                    }
                    .fi-wi-stats-overview-stat::after {
                        content: "";
                        position: absolute;
                        right: -18px;
                        top: -18px;
                        width: 78px;
                        height: 78px;
                        border-radius: 9999px;
                        background: rgba(255, 255, 255, 0.16);
                        pointer-events: none;
                    }
                    .fi-wi-stats-overview-stat:nth-child(1) {
                        background: linear-gradient(135deg, #3B82F6 0%, #6366F1 100%) !important;
                    }
                    .fi-wi-stats-overview-stat:nth-child(2) {
                        background: linear-gradient(135deg, #38BDF8 0%, #60A5FA 100%) !important;
                    }
                    .fi-wi-stats-overview-stat:nth-child(3) {
                        background: linear-gradient(135deg, #7C3AED 0%, #A78BFA 100%) !important;
                    }
                    .fi-wi-stats-overview-stat:nth-child(4) {
                        background: linear-gradient(135deg, #10B981 0%, #5EEAD4 100%) !important;
                    }
                    .fi-wi-stats-overview-stat:hover {
                        transform: translateY(-3px) !important;
                        box-shadow: 0 18px 34px -10px rgba(15, 23, 42, 0.28) !important;
                    }
                    .fi-wi-stats-overview-stat-label-ctn,
                    .fi-wi-stats-overview-stat-label,
                    .fi-wi-stats-overview-stat-value,
                    .fi-wi-stats-overview-stat-description,
                    .fi-wi-stats-overview-stat-description svg {
                        color: #FFFFFF !important;
                        position: relative;
                        z-index: 1;
                    }
                    .fi-wi-stats-overview-stat-label {
                        font-size: 0.78rem !important;
                        font-weight: 600 !important;
                        opacity: 0.92 !important;
                    }
                    .fi-wi-stats-overview-stat-value {
                        font-size: 1.55rem !important;
                        font-weight: 800 !important;
                        letter-spacing: -0.025em !important;
                        font-variant-numeric: tabular-nums !important;
                        margin-top: 0.15rem !important;
                    }
                    .fi-wi-stats-overview-stat-description {
                        font-size: 0.72rem !important;
                        opacity: 0.88 !important;
                    }

                    /* Penanda Jelas (wajib diisi) pada Bintang Merah (*) */
                    .fi-fo-field-label sup::after {
                        content: " (wajib diisi)";
                        font-size: 0.7rem;
                        font-weight: 500;
                        color: #DC2626;
                        vertical-align: baseline;
                        margin-left: 2px;
                    }

                    /* Kontras Jelas untuk Checkbox Permission Matrix */
                    .fi-fo-checkbox-list input[type="checkbox"]:checked,
                    .fi-checkbox-input:checked {
                        accent-color: #D95D24 !important;
                        background-color: #D95D24 !important;
                        border-color: #D95D24 !important;
                    }

                    /* Center Alignment & Kotak Portrait Avatar 3:4 di Profil Saya */
                    .gm-profile-left-card .fi-section-header {
                        justify-content: center !important;
                        text-align: center !important;
                    }
                    .gm-profile-left-card .fi-section-header-text-ctn {
                        align-items: center !important;
                        text-align: center !important;
                        width: 100% !important;
                    }
                    .gm-portrait-avatar-wrap,
                    .gm-portrait-avatar-wrap .fi-fo-field-wrp-content,
                    .gm-portrait-avatar-wrap .fi-fo-file-upload {
                        display: flex !important;
                        flex-direction: column !important;
                        align-items: center !important;
                        justify-content: center !important;
                        width: 100% !important;
                    }
                    .gm-portrait-avatar-wrap .fi-fo-file-upload-input-ctn,
                    .gm-portrait-avatar-wrap .filepond--root {
                        width: 190px !important;
                        max-width: 190px !important;
                        margin-left: auto !important;
                        margin-right: auto !important;
                        border-radius: 18px !important;
                        overflow: hidden !important;
                    }

                    /* Grid 3 Kolom Konsisten & Thumbnail Penuh 4:3 untuk Semua Multi-Gambar FilePond */
                    .fi-fo-file-upload .filepond--root[data-style-panel-layout~='grid'] .filepond--list {
                        display: flex !important;
                        flex-wrap: wrap !important;
                        gap: 0.65rem !important;
                        position: relative !important;
                        height: auto !important;
                    }
                    .fi-fo-file-upload .filepond--root[data-style-panel-layout~='grid'] .filepond--item {
                        position: relative !important;
                        transform: none !important;
                        width: 100% !important;
                        height: auto !important;
                        aspect-ratio: 4 / 3 !important;
                        margin: 0 !important;
                        border-radius: 14px !important;
                        overflow: hidden !important;
                        background: transparent !important;
                        box-shadow: 0 4px 14px -4px rgba(15, 23, 42, 0.14) !important;
                    }
                    .fi-fo-file-upload .filepond--root[data-style-panel-layout~='grid'] .filepond--file-info,
                    .fi-fo-file-upload .filepond--root[data-style-panel-layout~='grid'] .filepond--image-preview-overlay {
                        display: none !important;
                    }
                    .fi-fo-file-upload .filepond--root[data-style-panel-layout~='grid'] .filepond--item-panel,
                    .fi-fo-file-upload .filepond--root[data-style-panel-layout~='grid'] .filepond--file-wrapper,
                    .fi-fo-file-upload .filepond--root[data-style-panel-layout~='grid'] .filepond--file,
                    .fi-fo-file-upload .filepond--root[data-style-panel-layout~='grid'] .filepond--image-preview-wrapper,
                    .fi-fo-file-upload .filepond--root[data-style-panel-layout~='grid'] .filepond--image-preview {
                        background: transparent !important;
                        border-radius: 14px !important;
                        height: 100% !important;
                        width: 100% !important;
                        padding: 0 !important;
                        margin: 0 !important;
                    }
                    .fi-fo-file-upload .filepond--root[data-style-panel-layout~='grid'] .filepond--image-clip,
                    .fi-fo-file-upload .filepond--root[data-style-panel-layout~='grid'] .filepond--image-bitmap,
                    .fi-fo-file-upload .filepond--root[data-style-panel-layout~='grid'] .filepond--image-bitmap canvas,
                    .fi-fo-file-upload .filepond--root[data-style-panel-layout~='grid'] .filepond--image-preview img {
                        width: 100% !important;
                        height: 100% !important;
                        max-height: none !important;
                        object-fit: cover !important;
                    }
                    .fi-fo-file-upload .filepond--root[data-style-panel-layout~='grid'] .filepond--action-remove-item {
                        top: 8px !important;
                        left: 8px !important;
                        background-color: rgba(15, 23, 42, 0.72) !important;
                        color: #FFFFFF !important;
                        z-index: 20 !important;
                        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3) !important;
                    }
                    .fi-fo-file-upload .filepond--root[data-style-panel-layout~='grid'] .filepond--action-remove-item:hover {
                        background-color: #DC2626 !important;
                    }
                    @media (min-width: 480px) {
                        .fi-fo-file-upload .filepond--root[data-style-panel-layout~='grid'] .filepond--item {
                            width: calc(50% - 0.35rem) !important;
                        }
                    }
                    @media (min-width: 768px) {
                        .fi-fo-file-upload .filepond--root[data-style-panel-layout~='grid'] .filepond--item {
                            width: calc(33.3333% - 0.45rem) !important;
                        }
                    }
                </style>
                HTML)
            )
            ->renderHook(
                PanelsRenderHook::BODY_START,
                fn (): HtmlString => new HtmlString(
                    '<div style="height:3px;width:100%;background:linear-gradient(115deg,#1F262C 0%,#1F262C 38%,#D95D24 38%,#D95D24 72%,#1E823C 72%,#1E823C 100%);position:fixed;top:0;left:0;z-index:60;"></div>'
                )
            )
            ->renderHook(
                PanelsRenderHook::PAGE_HEADER_ACTIONS_AFTER,
                fn (): HtmlString => new HtmlString(view('filament.components.top-right-user-menu')->render())
            )
            ->renderHook(
                PanelsRenderHook::SIDEBAR_FOOTER,
                function (): HtmlString {
                    $theme = 'grandmaster-signature';
                    try {
                        if (Schema::hasTable('site_settings')) {
                            $theme = SiteSetting::getValue('active_theme', 'grandmaster-signature') ?? 'grandmaster-signature';
                        }
                    } catch (\Throwable) {
                    }
                    $themeLabels = [
                        'grandmaster-signature' => 'Signature',
                        'quiet-luxury' => 'Quiet Luxury',
                        'dark-royal' => 'Dark Royal',
                        'modern-tropical' => 'Tropical',
                    ];
                    $label = $themeLabels[$theme] ?? $theme;
                    $homeUrl = route('hotel.home');

                    return new HtmlString(
                        '<div x-show="$store.sidebar.isOpen" style="padding:0 10px 12px 10px;display:flex;flex-direction:column;gap:6px;">'
                        . '<div style="display:flex;align-items:center;justify-content:space-between;padding:5px 10px;border-radius:10px;background:rgba(255,255,255,0.14);color:rgba(255,255,255,0.88);font-size:11px;">'
                        . '<span>Tema Publik:</span>'
                        . '<strong style="color:#A7F3D0;">' . e($label) . '</strong>'
                        . '</div>'
                        . '<a href="' . e($homeUrl) . '" target="_blank" style="display:flex;align-items:center;justify-content:center;gap:6px;padding:7px 12px;border-radius:10px;font-size:12px;font-weight:700;background:rgba(255,255,255,0.22);border:1px solid rgba(255,255,255,0.32);color:#FFFFFF;text-decoration:none;box-shadow:0 4px 12px rgba(15,23,42,0.2);">'
                        . '🌐 Lihat Website Publik ↗'
                        . '</a>'
                        . '</div>'
                    );
                }
            )
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                HotelStatsOverview::class,
                VisitorTrendChart::class,
                LatestVisitorsTable::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
