<div class="min-h-screen grid grid-cols-1 lg:grid-cols-2">
    {{-- KOLOM KIRI (50%): Visual Showcase Fasad Asli Grand Master Hotel --}}
    <div class="hidden lg:flex relative overflow-hidden flex-col justify-between p-12 text-white">
        <img
            src="{{ asset('images/grandmaster-facade.jpg') }}"
            alt="Fasad Grand Master Hotel Purwodadi"
            class="hero-ken-burns absolute inset-0 w-full h-full object-cover"
        >
        <div class="absolute inset-0" style="background: linear-gradient(135deg, rgba(24, 30, 36, 0.88) 0%, rgba(31, 38, 44, 0.65) 55%, rgba(24, 30, 36, 0.86) 100%);"></div>
        <div class="signature-diagonal-bar absolute top-0 inset-x-0 z-20"></div>

        {{-- Brand Top --}}
        <div class="relative z-10 flex items-center gap-3.5">
            <div class="w-12 h-12 rounded-full bg-[#D95D24] text-white flex items-center justify-center font-editorial font-bold text-2xl shadow-lg">
                GM
            </div>
            <div>
                <div class="font-editorial font-bold text-2xl leading-none tracking-tight">GRAND MASTER</div>
                <div class="text-xs text-white/75 mt-1">Hotel Purwodadi • Management Portal</div>
            </div>
        </div>

        {{-- Center / Bottom Highlight --}}
        <div class="relative z-10 space-y-5 max-w-lg">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-white/15 backdrop-blur-md border border-white/20">
                <span>★★★★★</span>
                <span>Sistem Manajemen Konten & Reservasi Hotel</span>
            </div>
            <h1 class="font-editorial text-4xl xl:text-5xl font-bold leading-tight">
                Kemewahan Elegan di Jantung Kota Purwodadi
            </h1>
            <p class="text-sm text-white/80 leading-relaxed">
                Kelola katalog Kamar & Suite, jadwal Ballroom & Wedding, tampilan tema dinamis publik, Street View 360°, serta seluruh permintaan reservasi WhatsApp dalam satu panel terpadu.
            </p>
            <div class="flex flex-wrap gap-2 pt-2">
                <span class="px-3 py-1.5 rounded-xl text-xs font-medium bg-white/12 backdrop-blur-sm border border-white/15">🎨 4 Dynamic Themes</span>
                <span class="px-3 py-1.5 rounded-xl text-xs font-medium bg-white/12 backdrop-blur-sm border border-white/15">🗺️ Street View 360°</span>
                <span class="px-3 py-1.5 rounded-xl text-xs font-medium bg-white/12 backdrop-blur-sm border border-white/15">💬 WhatsApp Leads</span>
            </div>
        </div>

        <div class="relative z-10 text-xs text-white/60">
            &copy; {{ date('Y') }} Grand Master Hotel Purwodadi. Portal Internal Manajemen.
        </div>
    </div>

    {{-- KOLOM KANAN (50%): Form Login Warm Ivory & Terracotta (Pixel-Perfect) --}}
    <div class="flex flex-col justify-between bg-[#FAF7EE] px-6 py-8 sm:px-12 lg:px-16">
        {{-- Top Bar --}}
        <div class="flex items-center justify-between gap-4">
            <div class="flex lg:hidden items-center gap-2.5">
                <div class="w-9 h-9 rounded-full bg-[#D95D24] text-white flex items-center justify-center font-editorial font-bold text-lg">GM</div>
                <div class="font-editorial font-bold text-lg leading-none">GRAND MASTER</div>
            </div>
            <a href="{{ route('hotel.home') }}" class="ml-auto inline-flex items-center gap-1.5 text-xs font-semibold text-[#4B5560] hover:text-[#D95D24] transition">
                ← Kembali ke Website Utama
            </a>
        </div>

        {{-- Login Card --}}
        <div class="my-auto py-8 w-full max-w-md mx-auto">
            <div class="bg-white rounded-[24px] p-7 sm:p-9 shadow-[0_12px_40px_rgb(31,38,44,0.07)] border border-[#1F262C]/10 space-y-6">
                <div class="space-y-1.5">
                    <div class="text-xs font-bold uppercase text-[#D95D24]">Portal Admin Hotel</div>
                    <h2 class="font-editorial text-3xl font-bold text-[#1F262C]">Selamat Datang Kembali</h2>
                    <p class="text-xs text-[#4B5560]">Masuk menggunakan akun staf atau manajemen untuk mengelola website hotel.</p>
                </div>

                <form wire:submit="authenticate" class="space-y-4" x-data="{ showPassword: false }">
                    {{-- Email --}}
                    <div class="space-y-1.5">
                        <label for="login-email" class="block text-xs font-semibold text-[#1F262C]">
                            Alamat Email <span class="text-[#D95D24]">*</span>
                        </label>
                        <input
                            id="login-email"
                            type="email"
                            wire:model="data.email"
                            autocomplete="email"
                            required
                            placeholder="admin@grandmasterpurwodadi.com"
                            class="w-full h-11 px-3.5 rounded-xl bg-[#FAF7EE] border border-[#1F262C]/15 text-sm text-[#1F262C] placeholder:text-[#4B5560]/60 focus:bg-white focus:border-[#D95D24] focus:ring-2 focus:ring-[#D95D24]/20 focus:outline-none transition"
                        >
                        @error('data.email')
                            <p class="text-xs text-red-600 font-medium mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="space-y-1.5">
                        <label for="login-password" class="block text-xs font-semibold text-[#1F262C]">
                            Kata Sandi <span class="text-[#D95D24]">*</span>
                        </label>
                        <div class="relative">
                            <input
                                id="login-password"
                                :type="showPassword ? 'text' : 'password'"
                                wire:model="data.password"
                                autocomplete="current-password"
                                required
                                placeholder="Masukkan kata sandi Anda"
                                class="w-full h-11 pl-3.5 pr-11 rounded-xl bg-[#FAF7EE] border border-[#1F262C]/15 text-sm text-[#1F262C] placeholder:text-[#4B5560]/60 focus:bg-white focus:border-[#D95D24] focus:ring-2 focus:ring-[#D95D24]/20 focus:outline-none transition"
                            >
                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                class="absolute inset-y-0 right-0 px-3.5 flex items-center text-[#4B5560] hover:text-[#1F262C] transition cursor-pointer"
                                :aria-label="showPassword ? 'Sembunyikan sandi' : 'Tampilkan sandi'"
                            >
                                <svg x-show="!showPassword" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                <svg x-show="showPassword" style="display:none;" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                </svg>
                            </button>
                        </div>
                        @error('data.password')
                            <p class="text-xs text-red-600 font-medium mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Remember Me --}}
                    <div class="flex items-center justify-between pt-0.5">
                        <label class="inline-flex items-center gap-2 text-xs font-medium text-[#4B5560] cursor-pointer select-none">
                            <input
                                type="checkbox"
                                wire:model="data.remember"
                                class="w-4 h-4 rounded border-[#1F262C]/25 text-[#D95D24] accent-[#D95D24] focus:ring-[#D95D24]/30"
                            >
                            <span>Ingat saya di perangkat ini</span>
                        </label>
                    </div>

                    {{-- Submit Button --}}
                    <button
                        type="submit"
                        wire:loading.attr="disabled"
                        class="w-full h-12 rounded-xl bg-[#D95D24] hover:bg-[#BD4B18] text-white text-sm font-bold shadow-[0_8px_20px_-6px_rgba(217,93,36,0.5)] transition flex items-center justify-center gap-2 cursor-pointer disabled:opacity-60"
                    >
                        <span wire:loading.remove wire:target="authenticate">Masuk ke Admin Panel →</span>
                        <span wire:loading wire:target="authenticate">Memverifikasi...</span>
                    </button>
                </form>
            </div>
        </div>

        {{-- Footer Note --}}
        <div class="text-center text-xs text-[#4B5560]">
            Butuh bantuan akses? Hubungi Tim IT Grand Master Hotel Purwodadi.
        </div>
    </div>
</div>
