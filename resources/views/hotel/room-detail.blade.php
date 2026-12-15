@extends('layouts.hotel')

@section('title', $room->name . ' — ' . $siteSettings['site_name'])

@section('content')
    <section class="max-w-6xl mx-auto px-5 pt-10 pb-16 space-y-10">
        <a href="{{ route('hotel.home') }}#kamar" class="inline-flex items-center gap-2 text-xs font-semibold hotel-muted hover:opacity-80">
            ← Kembali ke Daftar Kamar
        </a>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-7 space-y-4">
                <div class="hotel-thumb-wrap group rounded-[24px] aspect-[16/10] shadow-lg">
                    <img src="{{ $room->cover_image }}" alt="{{ $room->name }}" class="hotel-thumb-img w-full h-full object-cover">
                </div>
                @if($room->virtualTourScene)
                    <div class="hotel-surface rounded-2xl p-4 flex items-center justify-between gap-4">
                        <div class="text-xs">
                            <div class="font-bold">Tersedia Tour 360° & VR untuk kamar ini</div>
                            <div class="hotel-muted">Lihat interior ruangan secara interaktif 360 derajat.</div>
                        </div>
                        <a href="{{ route('hotel.virtual-tour', $room->virtualTourScene->slug) }}" class="hotel-accent-bg px-4 py-2 rounded-xl text-xs font-bold shrink-0">
                            🌐 Buka Tour 360°
                        </a>
                    </div>
                @endif
            </div>

            <div class="lg:col-span-5 hotel-surface rounded-[24px] p-6 sm:p-8 space-y-5 shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
                <div>
                    <div class="text-xs font-bold uppercase hotel-accent-text">{{ $room->category }}</div>
                    <h1 class="font-editorial text-3xl sm:text-4xl font-bold mt-1">{{ $room->name }}</h1>
                </div>

                <div class="flex items-baseline justify-between py-4 border-y" style="border-color: var(--h-border);">
                    <span class="text-xs hotel-muted">Tarif per malam</span>
                    <span class="text-2xl font-bold hotel-accent-text tabular-nums">{{ $room->formatted_price }}</span>
                </div>

                <div class="grid grid-cols-3 gap-3 text-center text-xs">
                    <div class="hotel-surface-alt rounded-xl p-3">
                        <div class="hotel-muted">Luas</div>
                        <div class="font-bold mt-0.5">{{ $room->size_sqm }} m²</div>
                    </div>
                    <div class="hotel-surface-alt rounded-xl p-3">
                        <div class="hotel-muted">Kapasitas</div>
                        <div class="font-bold mt-0.5">{{ $room->max_guests }} Tamu</div>
                    </div>
                    <div class="hotel-surface-alt rounded-xl p-3">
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
                                <span class="px-3 py-1.5 rounded-xl text-xs font-medium hotel-surface-alt">✓ {{ $amenity }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif

                <button
                    type="button"
                    @click="openInquiry('room', '{{ addslashes($room->name) }}')"
                    class="w-full hotel-accent-bg py-3.5 px-6 rounded-xl text-sm font-bold shadow-md transition cursor-pointer"
                >
                    Reservasi Kamar Ini via WhatsApp →
                </button>
            </div>
        </div>
    </section>
@endsection
