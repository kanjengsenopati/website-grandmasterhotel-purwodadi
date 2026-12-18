@extends('layouts.hotel')

@section('title', 'Tour 360° & Street View — ' . $siteSettings['site_name'])

@push('head')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.css"/>
    <script src="https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.js"></script>
    <style>
        .pnlm-container {
            background: #11161b !important;
        }
        /* Google Street View Floor Chevron Arrow Hotspot */
        .sv-chevron-hotspot {
            width: 52px;
            height: 52px;
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.92);
            border: 3px solid #D95D24;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.45), 0 0 0 6px rgba(217, 93, 36, 0.28);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transform: perspective(260px) rotateX(48deg);
            transition: transform 250ms ease, background-color 250ms ease, box-shadow 250ms ease;
        }
        .sv-chevron-hotspot:hover {
            background: #D95D24;
            transform: perspective(260px) rotateX(38deg) scale(1.14);
            box-shadow: 0 14px 30px rgba(0, 0, 0, 0.55), 0 0 0 10px rgba(217, 93, 36, 0.35);
        }
        .sv-chevron-hotspot svg {
            width: 26px;
            height: 26px;
            color: #1F262C;
            transition: color 250ms ease;
        }
        .sv-chevron-hotspot:hover svg {
            color: #FFFFFF;
        }
        .sv-chevron-label {
            position: absolute;
            bottom: 58px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(17, 22, 27, 0.88);
            color: #FFFFFF;
            padding: 5px 12px;
            border-radius: 9999px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
            border: 1px solid rgba(255, 255, 255, 0.18);
            pointer-events: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.35);
        }
    </style>
@endpush

@section('content')
    @php
        $publicScenes = $scenes->filter(fn ($s) => $s->category !== 'Kamar & Suite')->values();
        $roomScenes = $scenes->filter(fn ($s) => $s->category === 'Kamar & Suite')->values();
        $initialTab = ($activeScene && $activeScene->category === 'Kamar & Suite') ? 'rooms' : 'public';
    @endphp

    <section class="max-w-7xl mx-auto px-5 pt-8 pb-16 space-y-5" x-data="{ tourTab: '{{ $initialTab }}' }">
        {{-- Header & Controls --}}
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <div class="text-xs font-bold uppercase hotel-accent-text">Google Street View Experience • Wide Angle 360°</div>
                <h1 class="font-editorial text-2xl sm:text-3xl font-normal mt-1">Virtual Tour & Street View Hotel</h1>
                <p class="text-sm hotel-muted mt-1">Jelajahi kompleks Grand Master Hotel Purwodadi dari Gerbang Masuk hingga Lobby, Restoran, Ballroom, dan Waterpark dengan panah lantai interaktif.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" id="btn-autorotate" onclick="toggleAutoRotate()" class="px-3.5 py-2.5 rounded-none text-xs font-semibold hotel-surface hover:opacity-80 transition cursor-pointer">
                    ⏸ Hentikan Putar
                </button>
                <button type="button" @click="openInquiry('general', 'Jadwal Survey Lokasi / Reservasi dari Tour 360° & Street View')" class="hotel-accent-bg px-5 py-2.5 rounded-none text-xs font-bold shadow-sm cursor-pointer">
                    Reservasi via WhatsApp
                </button>
            </div>
        </div>

        {{-- 2 Tab Switcher: Area Publik (Street View) vs Interior Kamar --}}
        <div class="flex flex-wrap items-center gap-2">
            <button
                type="button"
                @click="tourTab = 'public'; switchScene('{{ $publicScenes->first()->slug ?? 'main-gate' }}')"
                :class="tourTab === 'public' ? 'hotel-accent-bg shadow-sm' : 'hotel-surface'"
                class="px-5 py-2.5 rounded-none text-xs font-bold transition cursor-pointer"
            >
                🗺️ Area Publik — Street View ({{ $publicScenes->count() }} Titik)
            </button>
            <button
                type="button"
                @click="tourTab = 'rooms'; switchScene('{{ $roomScenes->first()->slug ?? 'executive-suite' }}')"
                :class="tourTab === 'rooms' ? 'hotel-accent-bg shadow-sm' : 'hotel-surface'"
                class="px-5 py-2.5 rounded-none text-xs font-bold transition cursor-pointer"
            >
                🛏️ Interior Kamar & Suite ({{ $roomScenes->count() }} Titik)
            </button>
        </div>

        {{-- Street View 360° & Synced Stereo VR Container --}}
        @if($activeScene)
            <div class="hotel-surface rounded-none overflow-hidden shadow-xl">
                <div id="vr-wrapper" class="relative bg-[#11161b]" style="height: 580px; min-height: 580px;">
                    <div id="panorama-main" class="w-full h-full" style="height: 580px; min-height: 580px;"></div>

                    {{-- Top-Left Street View Location Pill --}}
                    <div class="absolute top-4 left-4 z-20 bg-black/65 backdrop-blur-md text-white px-4 py-2 rounded-none border border-white/15 max-w-xs">
                        <div id="hud-category" class="text-[10px] font-bold uppercase text-amber-300">{{ $activeScene->category }}</div>
                        <div id="hud-title" class="text-sm font-bold leading-tight">{{ $activeScene->title }}</div>
                    </div>

                    {{-- Bottom-Left Interactive Street View Mini-Map --}}
                    <div x-show="tourTab === 'public'" class="hidden sm:block absolute bottom-4 left-4 z-20 bg-black/75 backdrop-blur-md rounded-none p-3 border border-white/20 text-white w-64 shadow-2xl">
                        <div class="flex items-center justify-between text-[10px] font-bold uppercase text-white/75 mb-1.5">
                            <span>Denah Street View</span>
                            <span class="text-emerald-400">● Live Compass</span>
                        </div>
                        <svg viewBox="0 0 240 120" class="w-full h-28 rounded-none bg-[#182028] border border-white/10">
                            {{-- Jalur Street View --}}
                            <path d="M24 95 L72 95 L120 65 L172 35 M120 65 L172 92 M120 65 L212 65 M172 35 L212 65" stroke="rgba(255,255,255,0.28)" stroke-width="2.5" fill="none" stroke-dasharray="4 3"/>

                            {{-- Radar Arah Pandang Aktif --}}
                            <g id="minimap-radar" transform="translate(24, 95) rotate(0)">
                                <path d="M0 0 L-12 -24 A26 26 0 0 1 12 -24 Z" fill="rgba(217, 93, 36, 0.45)"/>
                            </g>

                            {{-- 6 Pin Lokasi Publik --}}
                            <g onclick="switchScene('main-gate')" class="cursor-pointer">
                                <circle id="pin-main-gate" cx="24" cy="95" r="6" fill="#D95D24" stroke="#fff" stroke-width="2"/>
                                <text x="24" y="112" text-anchor="middle" fill="#cbd5e1" font-size="8">Gerbang</text>
                            </g>
                            <g onclick="switchScene('parking-dropoff')" class="cursor-pointer">
                                <circle id="pin-parking-dropoff" cx="72" cy="95" r="5" fill="#64748b" stroke="#fff" stroke-width="1.5"/>
                                <text x="72" y="112" text-anchor="middle" fill="#cbd5e1" font-size="8">Parkir</text>
                            </g>
                            <g onclick="switchScene('grand-lobby')" class="cursor-pointer">
                                <circle id="pin-grand-lobby" cx="120" cy="65" r="5" fill="#64748b" stroke="#fff" stroke-width="1.5"/>
                                <text x="120" y="54" text-anchor="middle" fill="#cbd5e1" font-size="8">Lobby</text>
                            </g>
                            <g onclick="switchScene('master-dining')" class="cursor-pointer">
                                <circle id="pin-master-dining" cx="172" cy="35" r="5" fill="#64748b" stroke="#fff" stroke-width="1.5"/>
                                <text x="172" y="23" text-anchor="middle" fill="#cbd5e1" font-size="8">Restoran</text>
                            </g>
                            <g onclick="switchScene('grand-ballroom')" class="cursor-pointer">
                                <circle id="pin-grand-ballroom" cx="172" cy="92" r="5" fill="#64748b" stroke="#fff" stroke-width="1.5"/>
                                <text x="172" y="109" text-anchor="middle" fill="#cbd5e1" font-size="8">Ballroom</text>
                            </g>
                            <g onclick="switchScene('lagoon-pool')" class="cursor-pointer">
                                <circle id="pin-lagoon-pool" cx="212" cy="65" r="5" fill="#64748b" stroke="#fff" stroke-width="1.5"/>
                                <text x="212" y="54" text-anchor="middle" fill="#cbd5e1" font-size="8">Pool</text>
                            </g>
                        </svg>
                    </div>

                    {{-- Bottom-Right Zoom & Fullscreen HUD --}}
                    <div class="absolute bottom-4 right-4 z-20 flex items-center gap-1.5 bg-black/60 backdrop-blur-md p-1.5 rounded-none border border-white/15 text-white">
                        <button type="button" onclick="zoomPanorama(-12)" class="px-2.5 py-1.5 rounded-none hover:bg-white/15 text-xs font-bold cursor-pointer" title="Perbesar">+</button>
                        <button type="button" onclick="zoomPanorama(12)" class="px-2.5 py-1.5 rounded-none hover:bg-white/15 text-xs font-bold cursor-pointer" title="Perkecil">−</button>
                        <button type="button" onclick="toggleFullscreenViewer()" class="px-2.5 py-1.5 rounded-none hover:bg-white/15 text-xs font-semibold cursor-pointer" title="Layar Penuh">⛶</button>
                    </div>
                </div>

                {{-- Active Scene Info Bar --}}
                <div class="p-5 flex flex-wrap items-center justify-between gap-4 border-t" style="border-color: var(--h-border);">
                    <div>
                        <div id="scene-category" class="text-xs font-bold uppercase hotel-accent-text">{{ $activeScene->category }}</div>
                        <h2 id="scene-title" class="font-editorial text-xl font-normal">{{ $activeScene->title }}</h2>
                        <p id="scene-desc" class="text-xs hotel-muted mt-0.5">{{ strip_tags((string) $activeScene->description) }}</p>
                    </div>
                    <span class="text-xs hotel-muted">Klik Panah Lantai atau Pin Denah untuk berjalan antar area</span>
                </div>

                {{-- Thumbnail Strip: Area Publik --}}
                <div x-show="tourTab === 'public'" class="px-5 pb-5 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
                    @foreach($publicScenes as $scene)
                        <button
                            type="button"
                            id="thumb-{{ $scene->slug }}"
                            onclick="switchScene('{{ $scene->slug }}')"
                            class="scene-thumb group hotel-thumb-wrap rounded-none text-left border-2 transition cursor-pointer {{ $activeScene->slug === $scene->slug ? 'border-[#D95D24]' : 'border-transparent' }}"
                        >
                            <div class="h-20 w-full overflow-hidden">
                                <img src="{{ $scene->panorama_url }}" alt="{{ $scene->title }}" class="hotel-thumb-img w-full h-full object-cover" loading="lazy">
                            </div>
                            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/25 to-transparent flex flex-col justify-end p-2 text-white">
                                <div class="text-[11px] font-semibold leading-tight truncate">{{ $scene->title }}</div>
                            </div>
                        </button>
                    @endforeach
                </div>

                {{-- Thumbnail Strip: Interior Kamar --}}
                <div x-show="tourTab === 'rooms'" style="display:none;" class="px-5 pb-5 grid grid-cols-2 sm:grid-cols-4 gap-3">
                    @foreach($roomScenes as $scene)
                        <button
                            type="button"
                            id="thumb-{{ $scene->slug }}"
                            onclick="switchScene('{{ $scene->slug }}')"
                            class="scene-thumb group hotel-thumb-wrap rounded-none text-left border-2 transition cursor-pointer {{ $activeScene->slug === $scene->slug ? 'border-[#D95D24]' : 'border-transparent' }}"
                        >
                            <div class="h-24 w-full overflow-hidden">
                                <img src="{{ $scene->panorama_url }}" alt="{{ $scene->title }}" class="hotel-thumb-img w-full h-full object-cover" loading="lazy">
                            </div>
                            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/25 to-transparent flex flex-col justify-end p-2.5 text-white">
                                <div class="text-[11px] font-semibold leading-tight truncate">{{ $scene->title }}</div>
                                <div class="text-[10px] text-white/75">{{ $scene->category }}</div>
                            </div>
                        </button>
                    @endforeach
                </div>
            </div>
        @endif
    </section>
@endsection

@push('scripts')
@if($activeScene)
@php
    $scenesPayload = $scenes->mapWithKeys(function ($s) use ($scenes) {
        $manualHotspots = collect($s->hotspots ?? [])->filter(fn ($h) => is_array($h) && ! empty($h['target_slug']));

        // Plug & Play Auto-Link: jika admin tidak mengisi hotspot manual, otomatis hubungkan ke scene sebelum & sesudahnya
        if ($manualHotspots->isEmpty()) {
            $sameGroup = $scenes->where('category', $s->category)->values();
            $idx = $sameGroup->search(fn ($item) => $item->id === $s->id);
            $auto = collect();
            if ($idx !== false && $idx + 1 < $sameGroup->count()) {
                $next = $sameGroup[$idx + 1];
                $auto->push([
                    'pitch' => -14,
                    'yaw' => (float) $s->initial_yaw,
                    'text' => 'Maju ke ' . $next->title,
                    'target_slug' => $next->slug,
                ]);
            }
            if ($idx !== false && $idx - 1 >= 0) {
                $prev = $sameGroup[$idx - 1];
                $auto->push([
                    'pitch' => -14,
                    'yaw' => (float) ($s->initial_yaw + 180),
                    'text' => 'Kembali ke ' . $prev->title,
                    'target_slug' => $prev->slug,
                ]);
            }
            $hotspots = $auto->values()->all();
        } else {
            $hotspots = $manualHotspots->map(fn ($h) => [
                'pitch' => (float) ($h['pitch'] ?? -14),
                'yaw' => (float) ($h['yaw'] ?? 0),
                'text' => $h['text'] ?? 'Maju ke Area Berikutnya',
                'target_slug' => $h['target_slug'] ?? null,
            ])->values()->all();
        }

        return [
            $s->slug => [
                'title' => $s->title,
                'category' => $s->category,
                'description' => strip_tags((string) $s->description),
                'type' => 'equirectangular',
                'panorama' => $s->panorama_url,
                'yaw' => (float) $s->initial_yaw,
                'pitch' => (float) $s->initial_pitch,
                'hfov' => 118,
                'minHfov' => 65,
                'maxHfov' => 125,
                'rawHotSpots' => $hotspots,
            ],
        ];
    });
@endphp
<script>
    const rawScenes = @json($scenesPayload);
    const initialSceneSlug = @json($activeScene->slug);
    const pinCoords = {
        'main-gate': [24, 95],
        'parking-dropoff': [72, 95],
        'grand-lobby': [120, 65],
        'master-dining': [172, 35],
        'grand-ballroom': [172, 92],
        'lagoon-pool': [212, 65],
    };

    let autoRotateOn = true;

    // Build Street View Chevron Hotspots with Step-Forward Zoom Transition
    const pannellumScenes = {};
    Object.entries(rawScenes).forEach(([slug, data]) => {
        pannellumScenes[slug] = {
            ...data,
            hotSpots: (data.rawHotSpots || []).map((h) => ({
                pitch: h.pitch,
                yaw: h.yaw,
                cssClass: 'sv-chevron-hotspot',
                createTooltipFunc: (div) => {
                    div.innerHTML = `
                        <div class="sv-chevron-label">${h.text}</div>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 15l7-7 7 7"/>
                        </svg>
                    `;
                },
                clickHandlerFunc: () => {
                    if (h.target_slug) {
                        stepForwardTo(h.target_slug, h.yaw);
                    }
                }
            }))
        };
    });

    const mainViewer = pannellum.viewer('panorama-main', {
        default: {
            firstScene: initialSceneSlug,
            sceneFadeDuration: 650,
            autoLoad: true,
            autoRotate: -1.5,
            compass: true,
            showControls: false
        },
        scenes: pannellumScenes
    });

    function stepForwardTo(targetSlug, targetYaw) {
        mainViewer.lookAt(mainViewer.getPitch(), targetYaw, 82, 380);
        setTimeout(() => {
            mainViewer.loadScene(targetSlug);
        }, 320);
    }

    function switchScene(slug) {
        if (pannellumScenes[slug]) {
            mainViewer.loadScene(slug);
        }
    }

    mainViewer.on('scenechange', (sceneId) => {
        updateSceneMeta(sceneId);
    });

    function updateSceneMeta(slug) {
        const meta = rawScenes[slug];
        if (!meta) return;
        document.getElementById('scene-category').textContent = meta.category;
        document.getElementById('scene-title').textContent = meta.title;
        document.getElementById('scene-desc').textContent = meta.description || '';
        document.getElementById('hud-category').textContent = meta.category;
        document.getElementById('hud-title').textContent = meta.title;

        document.querySelectorAll('.scene-thumb').forEach((el) => {
            el.classList.remove('border-[#D95D24]');
            el.classList.add('border-transparent');
        });
        const activeThumb = document.getElementById('thumb-' + slug);
        if (activeThumb) {
            activeThumb.classList.remove('border-transparent');
            activeThumb.classList.add('border-[#D95D24]');
        }

        Object.keys(pinCoords).forEach((pSlug) => {
            const pin = document.getElementById('pin-' + pSlug);
            if (!pin) return;
            if (pSlug === slug) {
                pin.setAttribute('fill', '#D95D24');
                pin.setAttribute('r', '6');
            } else {
                pin.setAttribute('fill', '#64748b');
                pin.setAttribute('r', '5');
            }
        });
    }

    // Live Mini-Map Compass Cone Sync
    setInterval(() => {
        const slug = mainViewer.getScene();
        const coords = pinCoords[slug];
        const radar = document.getElementById('minimap-radar');
        if (coords && radar) {
            const yaw = mainViewer.getYaw() || 0;
            radar.setAttribute('transform', `translate(${coords[0]}, ${coords[1]}) rotate(${yaw})`);
        }
    }, 80);

    function toggleAutoRotate() {
        autoRotateOn = !autoRotateOn;
        const btn = document.getElementById('btn-autorotate');
        if (autoRotateOn) {
            mainViewer.startAutoRotate(-1.5);
            btn.textContent = '⏸ Hentikan Putar';
        } else {
            mainViewer.stopAutoRotate();
            btn.textContent = '▶ Putar Otomatis';
        }
    }

    function zoomPanorama(delta) {
        mainViewer.setHfov(mainViewer.getHfov() + delta);
    }

    function toggleFullscreenViewer() {
        const wrapper = document.getElementById('vr-wrapper');
        if (!document.fullscreenElement) {
            wrapper.requestFullscreen?.().catch(() => {});
        } else {
            document.exitFullscreen?.().catch(() => {});
        }
    }
</script>
@endif
@endpush
