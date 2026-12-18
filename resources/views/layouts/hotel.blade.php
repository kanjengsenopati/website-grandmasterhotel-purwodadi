@php
    $siteLogoPath = $siteSettings['site_logo'] ?? null;
    $siteLogoUrl = (! empty($siteLogoPath) && \Illuminate\Support\Facades\Storage::disk('public')->exists($siteLogoPath))
        ? \Illuminate\Support\Facades\Storage::disk('public')->url($siteLogoPath)
        : null;
    $showBrandText = ! $siteLogoUrl || (($siteSettings['show_brand_text_with_logo'] ?? '1') === '1');
@endphp
<!DOCTYPE html>
<html lang="id" data-hotel-theme="{{ $siteSettings['active_theme'] ?? 'quiet-luxury' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @if($siteLogoUrl)
        <link rel="icon" href="{{ $siteLogoUrl }}">
    @endif
    @if(($siteSettings['allow_search_indexing'] ?? '0') !== '1')
        <meta name="robots" content="noindex, nofollow, noarchive">
    @endif
    <title>@yield('title', $siteSettings['site_name'] ?? 'Grand Master Hotel Purwodadi')</title>
    <meta name="description" content="@yield('meta_description', $siteSettings['site_tagline'] ?? 'Hotel premium high-class terbaik di Purwodadi dengan kamar mewah, Grand Ballroom, Dining, Waterpark, dan Tour 360° VR.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body
    x-data="{
        mobileMenu: false,
        inquiryOpen: false,
        inquiryType: 'room',
        referenceName: '',
        checkIn: '{{ now()->addDay()->toDateString() }}',
        checkOut: '{{ now()->addDays(2)->toDateString() }}',
        guestsCount: 2,
        roomOptions: @js(collect($navRooms ?? [])->map(fn ($r) => [...$r, 'selected' => false, 'qty' => 1])->values()),
        openInquiry(type, ref = '', checkIn = null, checkOut = null) {
            this.inquiryType = type || 'general';
            this.referenceName = ref || '';
            if (checkIn) this.checkIn = checkIn;
            if (checkOut) this.checkOut = checkOut;
            const target = (ref || '').toLowerCase();
            this.roomOptions.forEach(r => {
                const match = target && r.name.toLowerCase() === target;
                r.selected = match;
                r.qty = 1;
            });
            this.inquiryOpen = true;
        },
        nightsCount() {
            const start = new Date(this.checkIn);
            const end = new Date(this.checkOut);
            if (isNaN(start) || isNaN(end) || end <= start) return 1;
            return Math.max(1, Math.round((end - start) / 86400000));
        },
        selectedRooms() {
            return this.roomOptions.filter(r => r.selected);
        },
        totalPerNight() {
            return this.selectedRooms().reduce((sum, r) => sum + (r.price * r.qty), 0);
        },
        estimatedTotal() {
            return this.totalPerNight() * this.nightsCount();
        },
        formatRp(n) {
            return 'Rp ' + Number(n || 0).toLocaleString('id-ID');
        },
        computedReference() {
            const picked = this.selectedRooms();
            const roomText = picked.map(r => `${r.qty}× ${r.name} (${this.formatRp(r.price)}/mlm)`).join(', ');
            const estText = picked.length ? ` • ${this.nightsCount()} malam • Est. ${this.formatRp(this.estimatedTotal())}` : '';
            if (this.inquiryType !== 'room' && this.referenceName) {
                return roomText ? `${this.referenceName} + Kamar: ${roomText}${estText}` : this.referenceName;
            }
            return roomText ? `${roomText}${estText}` : (this.referenceName || 'Reservasi Kamar');
        }
    }"
    x-effect="document.querySelectorAll('iframe').forEach(el => el.style.display = inquiryOpen ? 'none' : '')"
    class="antialiased selection:bg-amber-600/20"
>
    {{-- Sticky Glassmorphism Navbar --}}
    <header class="sticky top-0 z-40 backdrop-blur-md border-b transition-colors" style="background-color: var(--h-nav-bg); border-color: var(--h-border);">
        <div class="max-w-7xl mx-auto px-5 h-[72px] flex items-center justify-between gap-6">
            <a href="{{ route('hotel.home') }}" class="flex items-center gap-3 shrink-0">
                @if($siteLogoUrl)
                    <img src="{{ $siteLogoUrl }}" alt="{{ $siteSettings['site_name'] ?? 'Grand Master Hotel Purwodadi' }}" class="h-11 sm:h-12 w-auto max-w-[220px] object-contain shrink-0">
                @else
                    <div class="w-10 h-10 rounded-none hotel-accent-bg flex items-center justify-center font-editorial font-bold text-lg shrink-0 shadow-sm">
                        GM
                    </div>
                @endif
                @if($showBrandText)
                    <div class="shrink-0">
                        <div class="font-editorial font-medium text-lg tracking-tight leading-none whitespace-nowrap">GRAND MASTER</div>
                        <div class="text-xs hotel-muted tracking-tight mt-0.5 whitespace-nowrap">Hotel Purwodadi</div>
                    </div>
                @endif
            </a>

            <nav
                class="hidden lg:flex items-center justify-end gap-2 xl:gap-3 text-[13.5px] font-medium hotel-muted ml-auto"
                x-data="{
                    activeSection: '{{ request()->routeIs('hotel.virtual-tour') ? 'tour-360' : (request()->routeIs('hotel.room.detail') ? 'kamar' : '') }}',
                    init() {
                        @if(request()->routeIs('hotel.home'))
                            const ids = ['kamar', 'video-profil', 'mice', 'dining', 'fasilitas', 'promo', 'lokasi'];
                            const onScroll = () => {
                                const scrollY = window.scrollY + 140;
                                let current = '';
                                for (const id of ids) {
                                    const el = document.getElementById(id);
                                    if (el && el.offsetTop <= scrollY) current = id;
                                }
                                this.activeSection = current;
                            };
                            window.addEventListener('scroll', onScroll, { passive: true });
                            onScroll();
                        @endif
                    }
                }"
            >
                @if(($siteSettings['vis_rooms'] ?? '1') === '1')
                    <a href="{{ route('hotel.home') }}#kamar" @click="activeSection = 'kamar'" :class="{ 'is-active': activeSection === 'kamar' }" class="hotel-nav-link">Kamar &amp; Suite</a>
                @endif
                @if(($siteSettings['vis_youtube_video'] ?? '1') === '1' && \App\Models\SiteSetting::parseYoutubeEmbedUrl($siteSettings['youtube_video_url'] ?? null))
                    <a href="{{ route('hotel.home') }}#video-profil" @click="activeSection = 'video-profil'" :class="{ 'is-active': activeSection === 'video-profil' }" class="hotel-nav-link">Video Profil</a>
                @endif
                @if(($siteSettings['vis_mice'] ?? '1') === '1')
                    <a href="{{ route('hotel.home') }}#mice" @click="activeSection = 'mice'" :class="{ 'is-active': activeSection === 'mice' }" class="hotel-nav-link">Ballroom &amp; MICE</a>
                @endif
                @if(($siteSettings['vis_dining'] ?? '1') === '1')
                    <a href="{{ route('hotel.home') }}#dining" @click="activeSection = 'dining'" :class="{ 'is-active': activeSection === 'dining' }" class="hotel-nav-link">Dining</a>
                @endif
                @if(($siteSettings['vis_facilities'] ?? '1') === '1')
                    <a href="{{ route('hotel.home') }}#fasilitas" @click="activeSection = 'fasilitas'" :class="{ 'is-active': activeSection === 'fasilitas' }" class="hotel-nav-link">Fasilitas</a>
                @endif
                @if(($siteSettings['vis_promos'] ?? '1') === '1')
                    <a href="{{ route('hotel.home') }}#promo" @click="activeSection = 'promo'" :class="{ 'is-active': activeSection === 'promo' }" class="hotel-nav-link">Promo</a>
                @endif
                @if(($siteSettings['vis_tour_360'] ?? '1') === '1')
                    <a href="{{ route('hotel.virtual-tour') }}" :class="{ 'is-active': activeSection === 'tour-360' }" class="hotel-nav-link {{ request()->routeIs('hotel.virtual-tour') ? 'is-active' : '' }}">Tour 360°</a>
                @endif
                @if(($siteSettings['vis_location'] ?? '1') === '1')
                    <a href="{{ route('hotel.home') }}#lokasi" @click="activeSection = 'lokasi'" :class="{ 'is-active': activeSection === 'lokasi' }" class="hotel-nav-link">Lokasi</a>
                @endif
            </nav>

            <button
                type="button"
                @click="mobileMenu = !mobileMenu"
                class="lg:hidden p-2.5 rounded-none hotel-surface shrink-0"
                aria-label="Menu"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>

        {{-- Mobile Nav --}}
        <div x-show="mobileMenu" x-transition class="lg:hidden border-t px-5 py-4 space-y-2.5 text-sm font-medium" style="background-color: var(--h-surface); border-color: var(--h-border);">
            @if(($siteSettings['vis_rooms'] ?? '1') === '1')<a href="{{ route('hotel.home') }}#kamar" @click="mobileMenu=false" class="block py-1.5">Kamar & Suite</a>@endif
            @if(($siteSettings['vis_mice'] ?? '1') === '1')<a href="{{ route('hotel.home') }}#mice" @click="mobileMenu=false" class="block py-1.5">Ballroom & MICE</a>@endif
            @if(($siteSettings['vis_dining'] ?? '1') === '1')<a href="{{ route('hotel.home') }}#dining" @click="mobileMenu=false" class="block py-1.5">Dining & Lounge</a>@endif
            @if(($siteSettings['vis_facilities'] ?? '1') === '1')<a href="{{ route('hotel.home') }}#fasilitas" @click="mobileMenu=false" class="block py-1.5">Fasilitas Hotel</a>@endif
            @if(($siteSettings['vis_promos'] ?? '1') === '1')<a href="{{ route('hotel.home') }}#promo" @click="mobileMenu=false" class="block py-1.5">Promo & Penawaran</a>@endif
            @if(($siteSettings['vis_tour_360'] ?? '1') === '1')<a href="{{ route('hotel.virtual-tour') }}" @click="mobileMenu=false" class="block py-1.5 hotel-accent-text font-semibold">Tour 360° & Street View</a>@endif
            @if(($siteSettings['vis_location'] ?? '1') === '1')<a href="{{ route('hotel.home') }}#lokasi" @click="mobileMenu=false" class="block py-1.5">Lokasi & Kontak</a>@endif
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    {{-- Premium & Prominent Footer (Deep Charcoal Luxury) --}}
    <footer class="mt-24 bg-[#161C22] text-slate-200 relative overflow-hidden" style="background-color: #161C22; color: #E2E8F0;">
        <div class="signature-diagonal-bar w-full"></div>

        <div class="max-w-7xl mx-auto px-5 py-16 grid grid-cols-1 md:grid-cols-12 gap-10">
            {{-- Brand & Social Media --}}
            <div class="md:col-span-5 space-y-5">
                <div class="flex items-center gap-3.5">
                    @if($siteLogoUrl)
                        <div class="rounded-none bg-white/95 px-3 py-1.5 shadow-lg shrink-0 inline-flex items-center">
                            <img src="{{ $siteLogoUrl }}" alt="{{ $siteSettings['site_name'] ?? 'Grand Master Hotel Purwodadi' }}" class="h-12 sm:h-14 w-auto max-w-[240px] object-contain">
                        </div>
                    @else
                        <div class="w-12 h-12 rounded-none hotel-accent-bg flex items-center justify-center font-editorial font-bold text-2xl shadow-lg shrink-0">
                            GM
                        </div>
                    @endif
                    @if($showBrandText)
                        <div>
                            <div class="font-editorial text-xl font-normal text-white leading-none">{{ $siteSettings['site_name'] }}</div>
                            <div class="text-xs text-amber-300/90 mt-1">★★★★★ Destinasi Premium Purwodadi</div>
                        </div>
                    @endif
                </div>

                <p class="text-sm text-slate-300 max-w-md leading-relaxed">
                    {{ $siteSettings['site_tagline'] }}. Menghadirkan standar keramahtamahan kelas atas, akomodasi mewah, Grand Ballroom, kuliner istimewa, dan rekreasi keluarga terbaik di Kabupaten Grobogan.
                </p>

                {{-- Social Media Glass Pills --}}
                @php
                    $socials = array_filter([
                        'Instagram' => $siteSettings['instagram_url'] ?? null,
                        'Facebook' => $siteSettings['facebook_url'] ?? null,
                        'TikTok' => $siteSettings['tiktok_url'] ?? null,
                        'YouTube' => $siteSettings['youtube_url'] ?? null,
                    ]);
                @endphp
                @if(!empty($socials))
                    <div class="pt-1">
                        <div class="text-[11px] font-bold uppercase text-slate-400 mb-2.5">Ikuti Kami di Media Sosial</div>
                        <div class="flex flex-wrap items-center gap-2.5">
                            @if(!empty($siteSettings['instagram_url']))
                                <a href="{{ $siteSettings['instagram_url'] }}" target="_blank" rel="noopener" aria-label="Instagram" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-none bg-white/8 hover:bg-white/15 border border-white/12 text-xs font-semibold text-white transition">
                                    <svg class="w-4 h-4 text-amber-300" fill="currentColor" viewBox="0 0 24 24"><path d="M7.75 2h8.5A5.75 5.75 0 0 1 22 7.75v8.5A5.75 5.75 0 0 1 16.25 22h-8.5A5.75 5.75 0 0 1 2 16.25v-8.5A5.75 5.75 0 0 1 7.75 2zm0 1.8A3.95 3.95 0 0 0 3.8 7.75v8.5a3.95 3.95 0 0 0 3.95 3.95h8.5a3.95 3.95 0 0 0 3.95-3.95v-8.5a3.95 3.95 0 0 0-3.95-3.95h-8.5zm9.35 1.45a1.15 1.15 0 1 1 0 2.3 1.15 1.15 0 0 1 0-2.3zM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10zm0 1.8a3.2 3.2 0 1 0 0 6.4 3.2 3.2 0 0 0 0-6.4z"/></svg>
                                    <span>Instagram</span>
                                </a>
                            @endif
                            @if(!empty($siteSettings['facebook_url']))
                                <a href="{{ $siteSettings['facebook_url'] }}" target="_blank" rel="noopener" aria-label="Facebook" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-none bg-white/8 hover:bg-white/15 border border-white/12 text-xs font-semibold text-white transition">
                                    <svg class="w-4 h-4 text-sky-400" fill="currentColor" viewBox="0 0 24 24"><path d="M13.5 22v-8h2.7l.4-3H13.5V9.1c0-.87.24-1.46 1.5-1.46h1.6V4.95c-.28-.04-1.24-.12-2.36-.12-2.33 0-3.94 1.42-3.94 4.04V11H7.7v3h2.6v8h3.2z"/></svg>
                                    <span>Facebook</span>
                                </a>
                            @endif
                            @if(!empty($siteSettings['tiktok_url']))
                                <a href="{{ $siteSettings['tiktok_url'] }}" target="_blank" rel="noopener" aria-label="TikTok" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-none bg-white/8 hover:bg-white/15 border border-white/12 text-xs font-semibold text-white transition">
                                    <svg class="w-4 h-4 text-rose-400" fill="currentColor" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1v-3.5a6.37 6.37 0 0 0-.79-.05A6.34 6.34 0 0 0 3.15 15a6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.34-6.34V8.87a8.16 8.16 0 0 0 4.76 1.52v-3.4a4.85 4.85 0 0 1-1-.3z"/></svg>
                                    <span>TikTok</span>
                                </a>
                            @endif
                            @if(!empty($siteSettings['youtube_url']))
                                <a href="{{ $siteSettings['youtube_url'] }}" target="_blank" rel="noopener" aria-label="YouTube" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-none bg-white/8 hover:bg-white/15 border border-white/12 text-xs font-semibold text-white transition">
                                    <svg class="w-4 h-4 text-red-500" fill="currentColor" viewBox="0 0 24 24"><path d="M23.5 6.2a3.01 3.01 0 0 0-2.12-2.13C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.38.57A3.01 3.01 0 0 0 .5 6.2 31.6 31.6 0 0 0 0 12a31.6 31.6 0 0 0 .5 5.8 3.01 3.01 0 0 0 2.12 2.13c1.88.57 9.38.57 9.38.57s7.5 0 9.38-.57a3.01 3.01 0 0 0 2.12-2.13A31.6 31.6 0 0 0 24 12a31.6 31.6 0 0 0-.5-5.8zM9.6 15.6V8.4l6.2 3.6-6.2 3.6z"/></svg>
                                    <span>YouTube</span>
                                </a>
                            @endif
                        </div>
                    </div>
                @endif
            </div>

            {{-- Navigasi Cepat --}}
            <div class="md:col-span-3 space-y-3 text-sm">
                <div class="font-bold text-white uppercase text-xs tracking-wide">Eksplorasi Hotel</div>
                <ul class="space-y-2.5 text-slate-300">
                    @if(($siteSettings['vis_rooms'] ?? '1') === '1')<li><a href="{{ route('hotel.home') }}#kamar" class="hover:text-white transition">→ Kamar &amp; Suite</a></li>@endif
                    @if(($siteSettings['vis_youtube_video'] ?? '1') === '1' && \App\Models\SiteSetting::parseYoutubeEmbedUrl($siteSettings['youtube_video_url'] ?? null))<li><a href="{{ route('hotel.home') }}#video-profil" class="hover:text-white transition">→ Video Profil Hotel</a></li>@endif
                    @if(($siteSettings['vis_mice'] ?? '1') === '1')<li><a href="{{ route('hotel.home') }}#mice" class="hover:text-white transition">→ Ballroom &amp; Wedding</a></li>@endif
                    @if(($siteSettings['vis_dining'] ?? '1') === '1')<li><a href="{{ route('hotel.home') }}#dining" class="hover:text-white transition">→ Dining &amp; Lounge</a></li>@endif
                    @if(($siteSettings['vis_facilities'] ?? '1') === '1')<li><a href="{{ route('hotel.home') }}#fasilitas" class="hover:text-white transition">→ Fasilitas &amp; Waterpark</a></li>@endif
                    @if(($siteSettings['vis_tour_360'] ?? '1') === '1')<li><a href="{{ route('hotel.virtual-tour') }}" class="text-amber-300 font-semibold hover:text-amber-200 transition">→ Tour 360° &amp; Street View</a></li>@endif
                </ul>
            </div>

            {{-- Kontak & CTA --}}
            <div class="md:col-span-4 space-y-4 text-sm">
                <div class="font-bold text-white uppercase text-xs tracking-wide">Alamat &amp; Reservasi</div>
                <div class="p-4 rounded-none bg-white/5 border border-white/10 space-y-2.5 text-xs text-slate-300">
                    <p class="leading-relaxed text-slate-200">📍 {{ $siteSettings['hotel_address'] }}</p>
                    <div>📞 Telp: <strong class="text-white">{{ $siteSettings['hotel_phone'] }}</strong></div>
                    <div>✉️ Email: <strong class="text-white">{{ $siteSettings['hotel_email'] }}</strong></div>
                    <div>💬 WhatsApp: <strong class="text-emerald-400">+{{ $siteSettings['whatsapp_number'] }}</strong></div>
                    <div class="pt-2">
                        <button
                            type="button"
                            @click="openInquiry('room', 'Reservasi dari Footer')"
                            class="w-full hotel-accent-bg py-2.5 px-4 rounded-none text-xs font-bold shadow-md transition cursor-pointer"
                        >
                            Reservasi Cepat via WhatsApp →
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="border-t border-white/10 py-5 px-5">
            <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 items-center gap-3 text-xs text-slate-400">
                <div>&copy; {{ date('Y') }} {{ $siteSettings['site_name'] }}. Seluruh hak cipta dilindungi.</div>
                <div class="md:text-center">
                    <a href="https://wa.me/6281225129109" target="_blank" rel="noopener noreferrer" class="hover:text-white transition">
                        Web Design by <strong class="text-slate-200 font-semibold">SENOPATI</strong>
                    </a>
                </div>
                <div class="md:text-right">
                    <a href="/admin" class="inline-block px-3 py-1 rounded-none bg-white/5 hover:bg-white/10 text-slate-300 transition">Portal Manajemen Admin →</a>
                </div>
            </div>
        </div>
    </footer>

    {{-- Floating WhatsApp CTA --}}
    @if(($siteSettings['vis_floating_wa'] ?? '1') === '1')
        <button
            type="button"
            @click="openInquiry('general', 'Pertanyaan Umum')"
            class="fixed bottom-6 right-6 z-40 flex items-center gap-2.5 px-5 py-3.5 rounded-none bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold shadow-2xl transition cursor-pointer"
        >
            <span>💬</span>
            <span class="hidden sm:inline">Chat WhatsApp</span>
        </button>
    @endif

    {{-- Global Inquiry Modal --}}
    <div
        x-show="inquiryOpen"
        x-transition.opacity
        class="fixed inset-0 flex items-center justify-center p-3 sm:p-4 bg-black/70"
        style="display: none; z-index: 9999;"
    >
        <div
            @click.away="inquiryOpen = false"
            class="hotel-surface no-scrollbar rounded-none max-w-4xl w-full p-4 sm:p-5 shadow-2xl space-y-3 max-h-[96vh] overflow-y-auto"
        >
            {{-- Header 1 Baris Ringkas (Sesuai Petunjuk Kotak Biru) --}}
            <div class="flex items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2.5">
                    <span class="px-2.5 py-0.5 rounded-none text-[10px] font-bold uppercase hotel-surface-alt hotel-accent-text">Permintaan Reservasi</span>
                    <h3 class="font-editorial text-lg sm:text-xl font-medium leading-none">Hubungi Tim Reservasi</h3>
                </div>
                <button type="button" @click="inquiryOpen = false" class="p-1.5 rounded-none hotel-surface-alt text-xs font-bold cursor-pointer shrink-0">✕</button>
            </div>

            <form method="POST" action="{{ route('hotel.inquiry.store') }}" class="space-y-2.5 text-sm">
                @csrf
                <input type="hidden" name="inquiry_type" x-model="inquiryType">
                <input type="hidden" name="reference_name" :value="computedReference()">

                {{-- Layanan Non-Kamar (MICE / Dining / Promo) jika dibuka dari section tersebut --}}
                <div x-show="inquiryType !== 'room' && referenceName" class="px-3 py-1.5 rounded-none hotel-surface-alt flex items-center justify-between gap-2 text-xs">
                    <div>
                        <span class="font-bold uppercase hotel-accent-text text-[10px] mr-1.5">Layanan Dipilih:</span>
                        <strong x-text="referenceName"></strong>
                    </div>
                </div>

                {{-- Multi-Select Checkbox Jenis Kamar 2 Kolom (Tanpa Scrollbar) --}}
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-semibold hotel-muted">
                            Pilih Jenis Kamar (Bisa Lebih Dari 1)
                        </label>
                        <span class="text-[11px] font-bold hotel-accent-text" x-text="selectedRooms().length + ' jenis dipilih'"></span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                        <template x-for="room in roomOptions" :key="room.id">
                            <div
                                :class="room.selected ? 'border-amber-600 bg-amber-50/40 dark:bg-amber-950/15' : 'border-transparent hotel-surface-alt'"
                                class="rounded-none px-3 py-2 border-2 transition flex items-center justify-between gap-2"
                            >
                                <label class="flex items-center gap-2 cursor-pointer flex-1 min-w-0">
                                    <input
                                        type="checkbox"
                                        x-model="room.selected"
                                        class="w-4 h-4 rounded accent-[#D95D24] cursor-pointer shrink-0"
                                    >
                                    <div class="min-w-0">
                                        <div class="font-bold text-xs leading-tight truncate" x-text="room.name"></div>
                                        <div class="text-[11px] hotel-muted truncate">
                                            <span x-text="`${room.size_sqm} m² • ${room.max_guests} Tamu`"></span>
                                            <span class="mx-1">•</span>
                                            <strong class="hotel-accent-text tabular-nums" x-text="formatRp(room.price) + '/mlm'"></strong>
                                        </div>
                                    </div>
                                </label>

                                {{-- Stepper Jumlah Unit --}}
                                <div x-show="room.selected" class="flex items-center gap-1 shrink-0">
                                    <button
                                        type="button"
                                        @click="room.qty = Math.max(1, room.qty - 1)"
                                        class="w-6 h-6 rounded-none hotel-surface text-xs font-bold flex items-center justify-center cursor-pointer"
                                    >−</button>
                                    <span class="w-4 text-center text-xs font-bold tabular-nums" x-text="room.qty"></span>
                                    <button
                                        type="button"
                                        @click="room.qty = Math.min(20, room.qty + 1)"
                                        class="w-6 h-6 rounded-none hotel-surface text-xs font-bold flex items-center justify-center cursor-pointer"
                                    >+</button>
                                </div>
                            </div>
                        </template>
                    </div>

                    {{-- Ringkasan Estimasi Total Otomatis --}}
                    <div x-show="selectedRooms().length > 0" class="px-3.5 py-2 rounded-none hotel-surface-alt flex items-center justify-between gap-3 text-xs border" style="border-color: var(--h-border);">
                        <div>
                            <span class="font-semibold">Estimasi Total (<span x-text="nightsCount()"></span> malam)</span>
                            <span class="text-[11px] hotel-muted ml-2" x-text="'• ' + formatRp(totalPerNight()) + ' / malam'"></span>
                        </div>
                        <div class="text-sm sm:text-base font-bold hotel-accent-text tabular-nums" x-text="formatRp(estimatedTotal())"></div>
                    </div>
                </div>

                {{-- Form Data Tamu 2 Baris Ringkas (3 Kolom × 2 Baris, Tanpa Scroll) --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                    <div>
                        <label class="block text-[11px] font-semibold hotel-muted mb-1">Nama Lengkap *</label>
                        <input type="text" name="guest_name" placeholder="Contoh: Budi Santoso" class="w-full px-3 py-2 rounded-none hotel-surface-alt border-0 text-xs" required>
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold hotel-muted mb-1">Nomor WhatsApp *</label>
                        <input type="text" name="guest_phone" placeholder="0812xxxxxxxx" class="w-full px-3 py-2 rounded-none hotel-surface-alt border-0 text-xs" required>
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold hotel-muted mb-1">Catatan Tambahan (Opsional)</label>
                        <input type="text" name="notes" placeholder="Permintaan khusus / detail acara..." class="w-full px-3 py-2 rounded-none hotel-surface-alt border-0 text-xs">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                    <div>
                        <label class="block text-[11px] font-semibold hotel-muted mb-1">Check-in</label>
                        <input type="date" name="check_in" x-model="checkIn" class="w-full px-3 py-2 rounded-none hotel-surface-alt border-0 text-xs">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold hotel-muted mb-1">Check-out</label>
                        <input type="date" name="check_out" x-model="checkOut" class="w-full px-3 py-2 rounded-none hotel-surface-alt border-0 text-xs">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold hotel-muted mb-1">Jumlah Tamu</label>
                        <input type="number" name="guests_count" x-model="guestsCount" min="1" class="w-full px-3 py-2 rounded-none hotel-surface-alt border-0 text-xs">
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2.5 pt-1">
                    <button type="button" @click="inquiryOpen = false" class="px-4 py-2 rounded-none text-xs font-semibold hotel-surface-alt cursor-pointer">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-none text-xs font-bold bg-emerald-600 hover:bg-emerald-700 text-white shadow-sm cursor-pointer">
                        Simpan &amp; Lanjut ke WhatsApp →
                    </button>
                </div>
            </form>
        </div>
    </div>

    @stack('scripts')

    {{-- Hybrid Anti-Bot Visitor Beacon (Hanya browser nyata yang mengeksekusi JS & memiliki layar valid) --}}
    <script>
        (function () {
            if (navigator.webdriver) return;
            var sendBeacon = function () {
                try {
                    var tokenEl = document.querySelector('meta[name="csrf-token"]');
                    if (!tokenEl) return;
                    var sw = window.screen ? (window.screen.width || 0) : 0;
                    var sh = window.screen ? (window.screen.height || 0) : 0;
                    if (sw < 100 || sh < 100) return;
                    fetch('{{ route('hotel.track-visit') }}', {
                        method: 'POST',
                        credentials: 'same-origin',
                        keepalive: true,
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': tokenEl.getAttribute('content') || '',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({
                            path: window.location.pathname || '/',
                            sw: sw,
                            sh: sh
                        })
                    }).catch(function () {});
                } catch (e) {}
            };
            if (typeof window.requestIdleCallback === 'function') {
                window.requestIdleCallback(sendBeacon, { timeout: 1500 });
            } else {
                window.setTimeout(sendBeacon, 350);
            }
        })();
    </script>
</body>
</html>
