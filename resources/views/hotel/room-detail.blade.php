@extends('layouts.hotel')

@section('title', $room->name . ' — ' . $siteSettings['site_name'])

@section('content')
    <section class="max-w-6xl mx-auto px-5 pt-10 pb-16 space-y-10">
        <a href="{{ route('hotel.home') }}#kamar" class="inline-flex items-center gap-2 text-xs font-semibold hotel-muted hover:opacity-80">
            ← Kembali ke Daftar Kamar
        </a>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            @php
                $galleryImages = $room->gallery_images;
            @endphp
            <div
                class="lg:col-span-7 space-y-4"
                x-data="{
                    images: @js($galleryImages),
                    activeIndex: 0,
                    lightboxOpen: false,
                    prev() {
                        this.activeIndex = (this.activeIndex - 1 + this.images.length) % this.images.length;
                    },
                    next() {
                        this.activeIndex = (this.activeIndex + 1) % this.images.length;
                    }
                }"
                @keydown.escape.window="lightboxOpen = false"
            >
                <div class="hotel-thumb-wrap group relative rounded-none aspect-[16/10] shadow-lg overflow-hidden">
                    <img
                        :src="images[activeIndex]"
                        alt="{{ $room->name }}"
                        @click="lightboxOpen = true"
                        class="hotel-thumb-img w-full h-full object-cover cursor-zoom-in"
                    >

                    @if(count($galleryImages) > 1)
                        <button
                            type="button"
                            @click.stop="prev()"
                            aria-label="Foto sebelumnya"
                            class="absolute left-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-none bg-black/55 hover:bg-black/75 text-white flex items-center justify-center text-lg font-bold shadow-md transition cursor-pointer"
                        >‹</button>
                        <button
                            type="button"
                            @click.stop="next()"
                            aria-label="Foto berikutnya"
                            class="absolute right-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-none bg-black/55 hover:bg-black/75 text-white flex items-center justify-center text-lg font-bold shadow-md transition cursor-pointer"
                        >›</button>
                        <div class="absolute bottom-3 right-3 px-3 py-1 rounded-none bg-black/65 backdrop-blur-sm text-white text-xs font-semibold tabular-nums">
                            <span x-text="(activeIndex + 1) + ' / ' + images.length"></span>
                        </div>
                    @endif
                </div>

                @if(count($galleryImages) > 1)
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        @foreach($galleryImages as $idx => $imgUrl)
                            <button
                                type="button"
                                @click="activeIndex = {{ $idx }}"
                                :class="activeIndex === {{ $idx }} ? 'ring-2 ring-amber-500 opacity-100' : 'opacity-70 hover:opacity-100'"
                                class="rounded-none overflow-hidden aspect-[16/10] transition cursor-pointer focus:outline-none shadow-sm"
                            >
                                <img
                                    src="{{ $imgUrl }}"
                                    alt="{{ $room->name }} - Foto {{ $idx + 1 }}"
                                    class="w-full h-full object-cover"
                                    loading="lazy"
                                >
                            </button>
                        @endforeach
                    </div>
                @endif

                {{-- Lightbox Preview Layar Penuh --}}
                <div
                    x-show="lightboxOpen"
                    x-transition.opacity
                    @click="lightboxOpen = false"
                    class="fixed inset-0 z-50 bg-black/90 flex items-center justify-center p-4"
                    style="display: none;"
                >
                    <button
                        type="button"
                        @click="lightboxOpen = false"
                        class="absolute top-4 right-4 w-10 h-10 rounded-none bg-white/15 hover:bg-white/25 text-white text-lg font-bold flex items-center justify-center cursor-pointer"
                    >✕</button>
                    @if(count($galleryImages) > 1)
                        <button
                            type="button"
                            @click.stop="prev()"
                            class="absolute left-4 top-1/2 -translate-y-1/2 w-11 h-11 rounded-none bg-white/15 hover:bg-white/25 text-white text-2xl font-bold flex items-center justify-center cursor-pointer"
                        >‹</button>
                        <button
                            type="button"
                            @click.stop="next()"
                            class="absolute right-4 top-1/2 -translate-y-1/2 w-11 h-11 rounded-none bg-white/15 hover:bg-white/25 text-white text-2xl font-bold flex items-center justify-center cursor-pointer"
                        >›</button>
                    @endif
                    <img
                        :src="images[activeIndex]"
                        alt="{{ $room->name }}"
                        @click.stop
                        class="max-w-full max-h-[88vh] rounded-none object-contain shadow-2xl"
                    >
                </div>

                @if($room->virtualTourScene)
                    <div class="hotel-surface rounded-none p-4 flex items-center justify-between gap-4">
                        <div class="text-xs">
                            <div class="font-bold">Tersedia Tour 360° & VR untuk kamar ini</div>
                            <div class="hotel-muted">Lihat interior ruangan secara interaktif 360 derajat.</div>
                        </div>
                        <a href="{{ route('hotel.virtual-tour', $room->virtualTourScene->slug) }}" class="hotel-accent-bg px-4 py-2 rounded-none text-xs font-bold shrink-0">
                            🌐 Buka Tour 360°
                        </a>
                    </div>
                @endif
            </div>

            <div class="lg:col-span-5 hotel-surface rounded-none p-6 sm:p-8 space-y-5 shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
                <div>
                    <div class="text-xs font-bold uppercase hotel-accent-text">{{ $room->category }}</div>
                    <h1 class="font-editorial text-2xl sm:text-3xl font-normal mt-1">{{ $room->name }}</h1>
                </div>

                <div class="flex items-baseline justify-between py-4 border-y" style="border-color: var(--h-border);">
                    <span class="text-xs hotel-muted">Tarif per malam</span>
                    <span class="text-2xl font-bold hotel-accent-text tabular-nums">{{ $room->formatted_price }}</span>
                </div>

                <div class="grid grid-cols-3 gap-3 text-center text-xs">
                    <div class="hotel-surface-alt rounded-none p-3">
                        <div class="hotel-muted">Luas</div>
                        <div class="font-bold mt-0.5">{{ $room->size_sqm }} m²</div>
                    </div>
                    <div class="hotel-surface-alt rounded-none p-3">
                        <div class="hotel-muted">Kapasitas</div>
                        <div class="font-bold mt-0.5">{{ $room->max_guests }} Tamu</div>
                    </div>
                    <div class="hotel-surface-alt rounded-none p-3">
                        <div class="hotel-muted">Kasur</div>
                        <div class="font-bold mt-0.5 truncate" title="{{ $room->bed_type }}">{{ $room->bed_type }}</div>
                    </div>
                </div>

                <div class="text-sm hotel-muted leading-relaxed prose prose-sm max-w-none">{!! $room->description !!}</div>

                @if(!empty($room->amenities))
                    <div>
                        <div class="text-xs font-bold uppercase hotel-muted mb-2">Fasilitas Kamar</div>
                        <div class="flex flex-wrap gap-2">
                            @foreach($room->amenities as $amenity)
                                <span class="px-3 py-1.5 rounded-none text-xs font-medium hotel-surface-alt">✓ {{ $amenity }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif

                <button
                    type="button"
                    @click="openInquiry('room', '{{ addslashes($room->name) }}')"
                    class="w-full hotel-accent-bg py-3.5 px-6 rounded-none text-sm font-bold shadow-md transition cursor-pointer"
                >
                    Reservasi Kamar Ini via WhatsApp →
                </button>
            </div>
        </div>
    </section>
@endsection
