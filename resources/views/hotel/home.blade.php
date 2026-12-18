@extends('layouts.hotel')

@section('title', $siteSettings['site_name'] . ' — ' . $siteSettings['site_tagline'])

@section('content')
    {{-- HERO SECTION --}}
    <div class="signature-diagonal-bar w-full"></div>
    <section class="relative overflow-hidden min-h-[82vh] flex items-center">
        <img
            src="{{ asset('images/grandmaster-facade.jpg') }}"
            alt="Fasad Asli Grand Master Hotel Purwodadi"
            class="hero-ken-burns absolute inset-0 w-full h-full object-cover object-center"
        >
        <div class="absolute inset-0" style="background: var(--h-hero-overlay);"></div>
        {{-- Ambient Hospitality Breathing Orbs --}}
        <div class="hero-ambient-orb absolute -top-24 -left-24 w-96 h-96 rounded-none blur-3xl" style="background: radial-gradient(circle, rgba(217,93,36,0.55) 0%, transparent 70%);"></div>
        <div class="hero-ambient-orb absolute -bottom-24 right-10 w-[28rem] h-[28rem] rounded-none blur-3xl" style="animation-delay: -6s; background: radial-gradient(circle, rgba(30,130,60,0.45) 0%, transparent 70%);"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-5 py-20 w-full text-white">
            <div class="max-w-3xl space-y-5">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-none text-xs font-semibold bg-white/15 backdrop-blur-md border border-white/20">
                    <span>★★★★★</span>
                    <span>Destinasi Hotel, MICE & Rekreasi Premium di Purwodadi</span>
                </div>
                <h1 class="font-editorial text-3xl sm:text-5xl font-normal leading-[1.12] tracking-tight">
                    {{ $siteSettings['site_tagline'] }}
                </h1>
                {{-- Smooth Rotating Highlight Phrase --}}
                <div
                    x-data="{
                        phrases: [
                            'Kamar & Suite Berkelas Internasional',
                            'Grand Ballroom Megah Kapasitas 1.000 Tamu',
                            'Lagoon Pool & Family Waterpark Terbaik',
                            'Eksplorasi Imersif Tour 360° & Virtual Reality'
                        ],
                        idx: 0,
                        visible: true,
                        init() {
                            setInterval(() => {
                                this.visible = false;
                                setTimeout(() => {
                                    this.idx = (this.idx + 1) % this.phrases.length;
                                    this.visible = true;
                                }, 420);
                            }, 3600);
                        }
                    }"
                    class="flex items-center gap-2.5 text-sm sm:text-base font-semibold text-amber-200 min-h-[28px]"
                >
                    <span class="w-2 h-2 rounded-none bg-amber-300 animate-pulse shrink-0"></span>
                    <span
                        x-text="phrases[idx]"
                        :class="visible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-1.5'"
                        class="transition-all duration-500 ease-out"
                    ></span>
                </div>
                <p class="text-sm sm:text-base text-white/85 max-w-2xl leading-relaxed">
                    Rasakan pengalaman menginap berkelas internasional, Grand Ballroom berkapasitas 1.000 tamu, sajian kuliner istimewa, Lagoon Waterpark keluarga, serta eksplorasi ruangan melalui <strong>Tour 360° & Virtual Reality</strong>.
                </p>
                <div class="flex flex-wrap items-center gap-3 pt-2">
                    @if(($siteSettings['vis_rooms'] ?? '1') === '1')
                        <a href="#kamar" class="hotel-accent-bg px-6 py-3 rounded-none text-sm font-semibold shadow-lg transition">
                            Jelajahi Kamar & Suite
                        </a>
                    @endif
                    @if(($siteSettings['vis_tour_360'] ?? '1') === '1')
                        <a href="{{ route('hotel.virtual-tour') }}" class="px-6 py-3 rounded-none text-sm font-semibold bg-white/15 hover:bg-white/25 backdrop-blur-md border border-white/25 transition">
                            🌐 Mulai Tour 360° & Street View
                        </a>
                    @endif
                </div>
            </div>

            {{-- QUICK INQUIRY BAR --}}
            @if(($siteSettings['vis_hero_inquiry'] ?? '1') === '1')
                <div
                    x-data="{
                        qCheckIn: '{{ now()->addDay()->toDateString() }}',
                        qCheckOut: '{{ now()->addDays(2)->toDateString() }}',
                        qRoom: '{{ $rooms->first()->name ?? 'Deluxe King Room' }}'
                    }"
                    class="mt-12 p-5 rounded-none hotel-surface shadow-2xl grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end"
                    style="color: var(--h-text);"
                >
                    <div>
                        <label class="block text-xs font-bold uppercase hotel-muted mb-1.5">Tanggal Check-in</label>
                        <input type="date" x-model="qCheckIn" class="w-full px-3.5 py-2.5 rounded-none hotel-surface-alt border-0 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase hotel-muted mb-1.5">Tanggal Check-out</label>
                        <input type="date" x-model="qCheckOut" class="w-full px-3.5 py-2.5 rounded-none hotel-surface-alt border-0 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase hotel-muted mb-1.5">Pilihan Kamar</label>
                        <select x-model="qRoom" class="w-full px-3.5 py-2.5 rounded-none hotel-surface-alt border-0 text-sm">
                            @foreach($rooms as $room)
                                <option value="{{ $room->name }}">{{ $room->name }} ({{ $room->formatted_price }})</option>
                            @endforeach
                        </select>
                    </div>
                    <button
                        type="button"
                        @click="openInquiry('room', qRoom, qCheckIn, qCheckOut)"
                        class="hotel-accent-bg w-full py-3 px-5 rounded-none text-sm font-bold shadow-md transition cursor-pointer"
                    >
                        Cek Ketersediaan & WA
                    </button>
                </div>
            @endif

            {{-- Floating Scroll Indicator --}}
            <div class="mt-8 flex justify-center">
                <a href="#kamar" class="hero-float inline-flex flex-col items-center gap-1 text-xs text-white/75 hover:text-white transition">
                    <span>Jelajahi Lebih Lanjut</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </a>
            </div>
        </div>
    </section>

    {{-- KAMAR & SUITE --}}
    @if(($siteSettings['vis_rooms'] ?? '1') === '1')
    <section id="kamar" class="max-w-7xl mx-auto px-5 pt-20">
        <div class="flex flex-wrap items-end justify-between gap-4 mb-10">
            <div>
                <div class="text-xs font-bold uppercase hotel-accent-text">Akomodasi Mewah</div>
                <h2 class="font-editorial text-2xl sm:text-[28px] font-normal mt-1">Kamar & Suite Pilihan</h2>
            </div>
            <p class="text-sm hotel-muted max-w-md">Setiap kamar dirancang dengan standar kenyamanan tinggi, lengkap dengan sarapan pagi dan akses fasilitas resor.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($rooms as $room)
                <article class="hotel-surface hotel-card-hover rounded-none overflow-hidden flex flex-col group shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
                    <div class="hotel-thumb-wrap h-52">
                        <img src="{{ $room->cover_image }}" alt="{{ $room->name }}" class="hotel-thumb-img w-full h-full object-cover" loading="lazy">
                        <div class="absolute top-3 left-3 px-3 py-1 rounded-none text-xs font-semibold bg-black/55 text-white backdrop-blur-sm">
                            {{ $room->size_sqm }} m² • Maks {{ $room->max_guests }} Tamu
                        </div>
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between gap-4">
                        <div class="space-y-2">
                            <div class="text-xs font-bold uppercase hotel-accent-text">{{ $room->category }}</div>
                            <h3 class="font-editorial text-lg font-normal leading-snug">
                                <a href="{{ route('hotel.room.detail', $room->slug) }}" class="hover:opacity-75">{{ $room->name }}</a>
                            </h3>
                            <p class="text-xs hotel-muted leading-relaxed line-clamp-3">{{ $room->short_description }}</p>
                        </div>
                        <div class="pt-4 border-t space-y-3" style="border-color: var(--h-border);">
                            <div class="flex items-baseline justify-between">
                                <span class="text-xs hotel-muted">Mulai dari / malam</span>
                                <span class="text-base font-bold hotel-accent-text tabular-nums">{{ $room->formatted_price }}</span>
                            </div>
                            <div class="grid grid-cols-2 gap-2">
                                <a href="{{ route('hotel.room.detail', $room->slug) }}" class="text-center py-2 px-3 rounded-none text-xs font-semibold hotel-surface-alt hover:opacity-80 transition">
                                    Detail Kamar
                                </a>
                                <button
                                    type="button"
                                    @click="openInquiry('room', '{{ addslashes($room->name) }}')"
                                    class="hotel-accent-bg py-2 px-3 rounded-none text-xs font-bold transition cursor-pointer"
                                >
                                    Inquiry WA
                                </button>
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
    @endif

    {{-- VIDEO YOUTUBE 1 KOLOM PENUH --}}
    @php
        $youtubeEmbed = \App\Models\SiteSetting::parseYoutubeEmbedUrl($siteSettings['youtube_video_url'] ?? null);
    @endphp
    @if(($siteSettings['vis_youtube_video'] ?? '1') === '1' && $youtubeEmbed)
        <section id="video-profil" class="max-w-7xl mx-auto px-5 pt-20">
            <div class="hotel-surface rounded-none p-6 sm:p-8 space-y-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <div class="text-xs font-bold uppercase hotel-accent-text">Video Showcase Hotel</div>
                        <h2 class="font-editorial text-2xl sm:text-[28px] font-normal mt-1">
                            {{ $siteSettings['youtube_video_title'] ?? 'Pesona Kemewahan Grand Master Hotel Purwodadi' }}
                        </h2>
                    </div>
                    @if(!empty($siteSettings['youtube_video_subtitle']))
                        <p class="text-sm hotel-muted max-w-xl">{{ $siteSettings['youtube_video_subtitle'] }}</p>
                    @endif
                </div>

                <div class="relative w-full aspect-video rounded-none overflow-hidden bg-black shadow-2xl" style="aspect-ratio: 16 / 9;">
                    <iframe
                        src="{{ $youtubeEmbed }}"
                        title="{{ $siteSettings['youtube_video_title'] ?? 'Video Grand Master Hotel Purwodadi' }}"
                        class="w-full h-full border-0"
                        style="width: 100%; height: 100%; aspect-ratio: 16 / 9;"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        allowfullscreen
                        loading="lazy"
                    ></iframe>
                </div>
            </div>
        </section>
    @endif

    {{-- TOUR 360 & STREET VIEW BANNER --}}
    @if(($siteSettings['vis_tour_360'] ?? '1') === '1')
    <section class="max-w-7xl mx-auto px-5 pt-20">
        <div class="hotel-surface rounded-none p-6 sm:p-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
            <div class="lg:col-span-7 space-y-4">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-none text-xs font-bold hotel-surface-alt hotel-accent-text">
                    🌐 Pengalaman Imersif 360° & WebXR
                </div>
                <h2 class="font-editorial text-2xl sm:text-[28px] font-normal leading-tight">
                    Jelajahi Setiap Sudut Hotel Melalui Tour 360° & Virtual Reality
                </h2>
                <p class="text-sm hotel-muted leading-relaxed">
                    Tinjau kemegahan Grand Lobby, Executive Suite, Grand Master Ballroom, hingga Lagoon Pool secara langsung dari layar smartphone, laptop, atau headset VR Anda sebelum berkunjung.
                </p>
                <div class="flex flex-wrap gap-2 pt-1">
                    @foreach($scenes as $scene)
                        <a href="{{ route('hotel.virtual-tour', $scene->slug) }}" class="px-3.5 py-2 rounded-none text-xs font-semibold hotel-surface-alt hover:opacity-80 transition">
                            📍 {{ $scene->title }}
                        </a>
                    @endforeach
                </div>
                <div class="pt-3">
                    <a href="{{ route('hotel.virtual-tour') }}" class="inline-flex items-center gap-2 hotel-accent-bg px-6 py-3 rounded-none text-sm font-bold shadow-md transition">
                        Buka Virtual Tour 360° Sekarang →
                    </a>
                </div>
            </div>
            <div class="lg:col-span-5">
                <a href="{{ route('hotel.virtual-tour') }}" class="block group hotel-thumb-wrap rounded-none aspect-[4/3] shadow-lg">
                    <img src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=1000&q=80" alt="Tour 360 Virtual Reality" class="hotel-thumb-img w-full h-full object-cover" loading="lazy">
                    <div class="absolute inset-0 bg-black/40 group-hover:bg-black/30 transition duration-500 flex flex-col items-center justify-center text-white p-4 text-center">
                        <div class="w-14 h-14 rounded-none bg-white/20 group-hover:scale-110 transition duration-500 backdrop-blur-md flex items-center justify-center text-2xl mb-2">🥽</div>
                        <div class="font-editorial text-lg font-normal">360° Interactive View</div>
                        <div class="text-xs text-white/80 mt-1">Mendukung Gyroscope & Mode VR Headset</div>
                    </div>
                </a>
            </div>
        </div>
    </section>
    @endif

    {{-- BALLROOM, MEETING ROOMS & WEDDING (MICE) --}}
    @if(($siteSettings['vis_mice'] ?? '1') === '1')
    <section id="mice" class="max-w-7xl mx-auto px-5 pt-20">
        <div class="flex flex-wrap items-end justify-between gap-4 mb-10">
            <div>
                <div class="text-xs font-bold uppercase hotel-accent-text">MICE & Pernikahan</div>
                <h2 class="font-editorial text-2xl sm:text-[28px] font-normal mt-1">Ballroom, Meeting & Wedding</h2>
            </div>
            <p class="text-sm hotel-muted max-w-md">Ruang serbaguna megah untuk resepsi pernikahan impian, seminar pemerintahan, dan rapat korporat skala besar.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($miceVenues as $venue)
                <div class="hotel-surface hotel-card-hover group rounded-none overflow-hidden flex flex-col shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
                    <div class="hotel-thumb-wrap h-48 w-full">
                        <img src="{{ $venue->cover_image }}" alt="{{ $venue->name }}" class="hotel-thumb-img h-full w-full object-cover" loading="lazy">
                    </div>
                    <div class="p-6 flex-1 flex flex-col justify-between gap-4">
                        <div class="space-y-2.5">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-bold uppercase hotel-accent-text">{{ strtoupper($venue->type) }}</span>
                                <span class="hotel-muted">Theater: {{ $venue->capacity_theater }} Pax</span>
                            </div>
                            <h3 class="font-editorial text-lg font-normal">{{ $venue->name }}</h3>
                            <p class="text-xs hotel-muted leading-relaxed">{{ strip_tags((string) $venue->description) }}</p>
                            @if(!empty($venue->features))
                                <div class="flex flex-wrap gap-1.5 pt-1">
                                    @foreach(array_slice($venue->features, 0, 3) as $feat)
                                        <span class="px-2.5 py-1 rounded-none text-[11px] font-medium hotel-surface-alt">{{ $feat }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        <div class="pt-4 border-t flex items-center justify-between gap-2" style="border-color: var(--h-border);">
                            <div>
                                <div class="text-[11px] hotel-muted">Mulai dari</div>
                                <div class="text-sm font-bold hotel-accent-text">{{ $venue->formatted_price }}</div>
                            </div>
                            <button
                                type="button"
                                @click="openInquiry('mice', '{{ addslashes($venue->name) }}')"
                                class="hotel-accent-bg px-4 py-2 rounded-none text-xs font-bold cursor-pointer"
                            >
                                Minta Penawaran
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
    @endif

    {{-- DINING & LOUNGE --}}
    @if(($siteSettings['vis_dining'] ?? '1') === '1')
    <section id="dining" class="max-w-7xl mx-auto px-5 pt-20">
        <div class="mb-10">
            <div class="text-xs font-bold uppercase hotel-accent-text">Kuliner Istimewa</div>
            <h2 class="font-editorial text-2xl sm:text-[28px] font-normal mt-1">Dining, Restoran & Lounge</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($diningVenues as $dining)
                <div class="hotel-surface hotel-card-hover group rounded-none overflow-hidden grid grid-cols-1 sm:grid-cols-5 shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
                    <div class="hotel-thumb-wrap sm:col-span-2 h-52 sm:h-full w-full">
                        <img src="{{ $dining->cover_image }}" alt="{{ $dining->name }}" class="hotel-thumb-img h-full w-full object-cover" loading="lazy">
                    </div>
                    <div class="sm:col-span-3 p-6 flex flex-col justify-between gap-4">
                        <div class="space-y-2">
                            <div class="text-xs font-bold hotel-accent-text">{{ $dining->opening_hours }}</div>
                            <h3 class="font-editorial text-lg font-normal">{{ $dining->name }}</h3>
                            <p class="text-xs hotel-muted leading-relaxed">{{ strip_tags((string) $dining->description) }}</p>
                            @if(!empty($dining->signature_menus))
                                <div class="pt-2">
                                    <div class="text-[11px] font-bold uppercase hotel-muted mb-1">Menu Unggulan:</div>
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach($dining->signature_menus as $menu)
                                            <span class="px-2.5 py-1 rounded-none text-[11px] hotel-surface-alt">{{ $menu }}</span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div>
                            <button
                                type="button"
                                @click="openInquiry('dining', 'Reservasi Meja — {{ addslashes($dining->name) }}')"
                                class="hotel-accent-bg px-4 py-2 rounded-none text-xs font-bold cursor-pointer"
                            >
                                Reservasi Meja via WA
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
    @endif

    {{-- FASILITAS HOTEL --}}
    @if(($siteSettings['vis_facilities'] ?? '1') === '1')
    <section id="fasilitas" class="max-w-7xl mx-auto px-5 pt-20">
        <div class="mb-10">
            <div class="text-xs font-bold uppercase hotel-accent-text">Rekreasi & Kebugaran</div>
            <h2 class="font-editorial text-2xl sm:text-[28px] font-normal mt-1">Fasilitas Hotel Lengkap</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($facilities as $facility)
                <div class="hotel-surface hotel-card-hover group rounded-none overflow-hidden shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
                    <div class="hotel-thumb-wrap h-44 w-full">
                        <img src="{{ $facility->cover_image }}" alt="{{ $facility->name }}" class="hotel-thumb-img h-full w-full object-cover" loading="lazy">
                    </div>
                    <div class="p-5 space-y-2">
                        <div class="text-xs font-bold hotel-accent-text">{{ $facility->opening_hours }}</div>
                        <h3 class="font-editorial text-lg font-normal">{{ $facility->name }}</h3>
                        <p class="text-xs hotel-muted leading-relaxed">{{ strip_tags((string) $facility->description) }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
    @endif

    {{-- PROMO & SPECIAL OFFERS --}}
    @if(($siteSettings['vis_promos'] ?? '1') === '1' && $promos->isNotEmpty())
        <section id="promo" class="max-w-7xl mx-auto px-5 pt-20">
            <div class="mb-10">
                <div class="text-xs font-bold uppercase hotel-accent-text">Penawaran Terbatas</div>
                <h2 class="font-editorial text-2xl sm:text-[28px] font-normal mt-1">Promo & Paket Spesial</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($promos as $promo)
                    <div class="hotel-surface hotel-card-hover group rounded-none overflow-hidden flex flex-col sm:flex-row shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
                        <div class="hotel-thumb-wrap sm:w-48 h-48 sm:h-auto shrink-0">
                            <img src="{{ $promo->image_url }}" alt="{{ $promo->title }}" class="hotel-thumb-img w-full h-full object-cover" loading="lazy">
                        </div>
                        <div class="p-6 flex-1 flex flex-col justify-between gap-4">
                            <div class="space-y-2">
                                <span class="inline-block px-3 py-1 rounded-none text-xs font-bold hotel-accent-bg">{{ $promo->badge }}</span>
                                <h3 class="font-editorial text-lg font-normal">{{ $promo->title }}</h3>
                                <p class="text-xs hotel-muted leading-relaxed">{{ strip_tags((string) $promo->description) }}</p>
                                @if($promo->price_label)
                                    <div class="text-sm font-bold hotel-accent-text">{{ $promo->price_label }}</div>
                                @endif
                            </div>
                            <button
                                type="button"
                                @click="openInquiry('promo', 'Klaim Promo — {{ addslashes($promo->title) }}')"
                                class="hotel-accent-bg px-4 py-2.5 rounded-none text-xs font-bold self-start cursor-pointer"
                            >
                                Klaim Promo via WhatsApp
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- GALERI FOTO INTERAKTIF --}}
    @if(($siteSettings['vis_galleries'] ?? '1') === '1')
    <section id="galeri" class="max-w-7xl mx-auto px-5 pt-20" x-data="{ activeCat: 'Semua' }">
        <div class="flex flex-wrap items-end justify-between gap-4 mb-8">
            <div>
                <div class="text-xs font-bold uppercase hotel-accent-text">Dokumentasi Visual</div>
                <h2 class="font-editorial text-2xl sm:text-[28px] font-normal mt-1">Galeri Grand Master</h2>
            </div>
            <div class="flex flex-wrap gap-2">
                @foreach(['Semua', 'Hotel', 'Kamar', 'Ballroom', 'Dining', 'Fasilitas'] as $cat)
                    <button
                        type="button"
                        @click="activeCat = '{{ $cat }}'"
                        :class="activeCat === '{{ $cat }}' ? 'hotel-accent-bg' : 'hotel-surface-alt'"
                        class="px-3.5 py-1.5 rounded-none text-xs font-semibold transition cursor-pointer"
                    >
                        {{ $cat }}
                    </button>
                @endforeach
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
            @foreach($galleries as $item)
                <div
                    x-show="activeCat === 'Semua' || activeCat === '{{ $item->category }}'"
                    x-transition
                    class="hotel-thumb-wrap hotel-card-hover rounded-none aspect-[4/3] group cursor-pointer"
                >
                    <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="hotel-thumb-img w-full h-full object-cover" loading="lazy">
                    <div class="absolute inset-x-0 bottom-0 p-3.5 bg-gradient-to-t from-black/80 via-black/35 to-transparent text-white transition-transform duration-500 group-hover:translate-y-0">
                        <div class="text-xs font-semibold">{{ $item->title }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
    @endif

    {{-- TESTIMONI TAMU --}}
    @if(($siteSettings['vis_testimonials'] ?? '1') === '1')
    <section class="max-w-7xl mx-auto px-5 pt-20">
        <div class="mb-10">
            <div class="text-xs font-bold uppercase hotel-accent-text">Ulasan Terverifikasi</div>
            <h2 class="font-editorial text-2xl sm:text-[28px] font-normal mt-1">Kata Tamu Kami</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($testimonials as $t)
                <div class="hotel-surface rounded-none p-6 space-y-4 shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
                    <div class="text-amber-500 text-sm">{{ str_repeat('★', $t->rating) }}</div>
                    <p class="text-sm hotel-muted leading-relaxed">"{{ $t->comment }}"</p>
                    <div class="pt-3 border-t" style="border-color: var(--h-border);">
                        <div class="font-bold text-sm">{{ $t->guest_name }}</div>
                        <div class="text-xs hotel-muted">{{ $t->guest_origin }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
    @endif

    {{-- PETA LOKASI INTERAKTIF PURWODADI --}}
    @if(($siteSettings['vis_location'] ?? '1') === '1')
    <section id="lokasi" class="max-w-7xl mx-auto px-5 pt-20">
        <div class="hotel-surface rounded-none overflow-hidden grid grid-cols-1 lg:grid-cols-12 shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
            <div class="lg:col-span-5 p-8 flex flex-col justify-between gap-6">
                <div class="space-y-3">
                    <div class="text-xs font-bold uppercase hotel-accent-text">Lokasi Strategis</div>
                    <h2 class="font-editorial text-2xl font-normal">Temukan Kami di Purwodadi</h2>
                    <p class="text-sm hotel-muted leading-relaxed">{{ $siteSettings['hotel_address'] }}</p>
                    <div class="space-y-1.5 text-sm pt-2">
                        <div><strong>Telepon:</strong> {{ $siteSettings['hotel_phone'] }}</div>
                        <div><strong>Email:</strong> {{ $siteSettings['hotel_email'] }}</div>
                        <div><strong>WhatsApp:</strong> +{{ $siteSettings['whatsapp_number'] }}</div>
                    </div>
                </div>
                <button
                    type="button"
                    @click="openInquiry('general', 'Petunjuk Arah & Reservasi')"
                    class="hotel-accent-bg px-5 py-3 rounded-none text-sm font-bold self-start cursor-pointer"
                >
                    Hubungi Concierge via WhatsApp
                </button>
            </div>
            <div class="lg:col-span-7 min-h-[320px]">
                <iframe
                    src="{{ $siteSettings['maps_embed_url'] }}"
                    class="w-full h-full min-h-[320px] border-0"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    title="Peta Lokasi Grand Master Hotel Purwodadi"
                ></iframe>
            </div>
        </div>
    </section>
    @endif
@endsection
