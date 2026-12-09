<div x-data="{ scrolled: false }"
     @scroll.window="scrolled = (window.scrollY > 40)"
     class="min-h-screen bg-[#F6F2EB] text-[#102F15] font-body selection:bg-[#102F15] selection:text-[#D8CBB7] {{ $selfOrderEnabled ? 'pb-24 sm:pb-0' : '' }} overflow-x-clip">

    {{-- ========================================================================= --}}
    {{-- 1. DINE-IN TABLE BAR (ONLY SHOWN WHEN CUSTOMER SCANS TABLE QR)            --}}
    {{-- ========================================================================= --}}
    @if($selfOrderEnabled && !empty($tableNumber))
        <div class="bg-[#0A0A0A] text-white py-2.5 px-4 sticky top-0 z-50 border-b border-[#D8CBB7]/20">
            <div class="max-w-7xl mx-auto flex items-center justify-between gap-3 text-[11px] sm:text-xs">
                <div class="flex items-center gap-2.5 truncate">
                    <span class="w-2 h-2 rounded-full bg-[#D8CBB7] animate-pulse shrink-0"></span>
                    <span class="truncate text-[#D8CBB7] tracking-wide">
                        TABLE SERVICE ACTIVE &mdash; <strong class="text-white font-heading uppercase">MEJA {{ $tableNumber }}</strong>
                    </span>
                </div>
                <a href="{{ route('customer.order', ['table' => $tableNumber]) }}"
                   class="px-4 py-1.5 rounded-full bg-[#D8CBB7] hover:bg-white text-[#102F15] font-heading font-black text-[10px] uppercase tracking-[0.16em] transition shrink-0 flex items-center gap-1.5">
                    <span>Order Now</span>
                    <i class="fas fa-arrow-right text-[9px]"></i>
                </a>
            </div>
        </div>
    @endif

    {{-- ========================================================================= --}}
    {{-- 2. SYMMETRIC LUXURY FLAGSHIP HEADER (TRANSPARENT -> FROSTED PINE)         --}}
    {{-- ========================================================================= --}}
    <header :class="scrolled
                ? 'bg-[#102F15]/95 backdrop-blur-xl border-[#D8CBB7]/15 shadow-elevated py-3'
                : 'bg-transparent border-white/15 py-5'"
            class="fixed {{ ($selfOrderEnabled && !empty($tableNumber)) ? 'top-[40px]' : 'top-0' }} inset-x-0 z-40 border-b transition-all duration-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 grid grid-cols-2 lg:grid-cols-3 items-center">

            {{-- Left Navigation (Desktop) --}}
            <nav class="hidden lg:flex items-center gap-7 text-[10.5px] font-heading font-bold uppercase tracking-[0.22em] text-white/75">
                <a href="#manifesto" class="hover:text-[#D8CBB7] transition">Cerita</a>
                <a href="#tasting-salon" class="hover:text-[#D8CBB7] transition">Andalan</a>
                <a href="#menu-book" class="hover:text-[#D8CBB7] transition">Menu</a>
                <a href="#sanctuary" class="hover:text-[#D8CBB7] transition">Ruang</a>
            </nav>

            {{-- Center Official Brand Lockup --}}
            <div class="flex items-center justify-start lg:justify-center">
                <a href="{{ route('customer.landing') }}" class="flex items-center gap-2.5 group">
                    @if(!empty($setting->shop_logo))
                        <div class="w-9 h-9 rounded-lg bg-white/95 p-1 flex items-center justify-center overflow-hidden">
                            <img src="{{ asset('storage/' . $setting->shop_logo) }}"
                                 alt="{{ $setting->shop_name ?? 'Cemara Sore' }}"
                                 class="w-full h-full object-contain">
                        </div>
                        <span class="font-heading font-black text-sm sm:text-base tracking-[0.18em] uppercase text-white">
                            {{ $setting->shop_name ?? 'CEMARA SORE' }}
                        </span>
                    @else
                        <img src="{{ asset('images/brand/cemara-sore-logo-white.png') }}"
                             alt="Cemara Sore"
                             class="h-10 sm:h-11 w-auto object-contain group-hover:opacity-90 transition">
                    @endif
                </a>
            </div>

            {{-- Right Concierge Actions --}}
            <div class="flex items-center justify-end gap-3 sm:gap-5">
                @if($selfOrderEnabled)
                    <a href="{{ route('customer.member') }}"
                       class="hidden sm:inline-flex items-center gap-1.5 text-[10.5px] font-heading font-bold uppercase tracking-[0.2em] text-white/80 hover:text-[#D8CBB7] transition">
                        <span>Member</span>
                    </a>
                    <a href="#visit"
                       class="hidden md:inline-flex text-[10.5px] font-heading font-bold uppercase tracking-[0.2em] text-white/80 hover:text-[#D8CBB7] transition">
                        Lokasi
                    </a>
                    <a href="{{ route('customer.order', array_filter(['table' => $tableNumber])) }}"
                       class="px-5 py-2.5 rounded-full bg-[#D8CBB7] hover:bg-white active:scale-95 text-[#102F15] font-heading font-black text-[10.5px] uppercase tracking-[0.18em] transition flex items-center gap-2">
                        <span>Order</span>
                        <i class="fas fa-arrow-right text-[9px]"></i>
                    </a>
                @else
                    <a href="#visit"
                       class="hidden md:inline-flex text-[10.5px] font-heading font-bold uppercase tracking-[0.2em] text-white/80 hover:text-[#D8CBB7] transition">
                        Lokasi
                    </a>
                    <a href="{{ route('customer.member') }}"
                       class="px-5 py-2 rounded-full border border-[#D8CBB7]/45 hover:bg-[#D8CBB7] hover:text-[#102F15] active:scale-95 text-white font-heading font-bold text-[10.5px] uppercase tracking-[0.18em] transition flex items-center gap-2">
                        <span>Member</span>
                    </a>
                @endif
            </div>

        </div>
    </header>

    {{-- ========================================================================= --}}
    {{-- 3. FULL-VIEWPORT CINEMATIC ARCHITECTURAL HERO                             --}}
    {{-- ========================================================================= --}}
    <section id="hero" class="relative min-h-[94svh] flex flex-col justify-between bg-[#091A0C] text-white overflow-hidden">
        {{-- Full-Bleed Architectural Coffee House Photograph --}}
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1442512595331-e89e73853f31?auto=format&fit=crop&w=1920&q=85"
                 alt="Cemara Sore Specialty Coffee Sanctuary"
                 class="w-full h-full object-cover object-center scale-[1.03] opacity-65">
            {{-- Deep Pine & Obsidian Atmospheric Color Grading --}}
            <div class="absolute inset-0 bg-gradient-to-b from-[#07150A]/85 via-[#102F15]/55 to-[#07150A]/95"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-[#07150A]/80 via-transparent to-[#07150A]/50"></div>
        </div>

        {{-- Subtle Grain Overlay --}}
        <div class="absolute inset-0 cemara-grain pointer-events-none z-[1]"></div>

        {{-- Bottom-Anchored Magazine Display Masthead + Floating Concierge Card --}}
        <div class="relative z-10 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-10 pt-32 sm:pt-40 pb-14 sm:pb-20 mt-auto">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-end">

                {{-- Left: Oversized Architectural Masthead --}}
                <div class="lg:col-span-8 space-y-6">
                    <span class="inline-flex items-center gap-2.5 text-[10.5px] font-heading font-bold uppercase tracking-[0.26em] text-[#D8CBB7] reveal-up">
                        <span class="w-6 h-px bg-[#D8CBB7]/70"></span>
                        <span>Cemara Sore &mdash; Coffee House</span>
                    </span>

                    <h1 class="font-heading font-black text-[2.75rem] sm:text-6xl lg:text-[5rem] leading-[0.98] tracking-[-0.03em] uppercase reveal-up delay-100">
                        <span class="block text-white">Kopi yang Pas</span>
                        <span class="block text-[#D8CBB7]">Untuk Sore</span>
                        <span class="block text-white">Yang Panjang.</span>
                    </h1>

                    <p class="text-sm sm:text-base text-white/80 font-body leading-relaxed max-w-lg reveal-up delay-200">
                        {{ $selfOrderEnabled
                            ? 'Seduhan bersih, ruang yang teduh, dan waktu yang tidak perlu diburu-buru. Pilih meja favoritmu, lalu pesan langsung dari sini.'
                            : 'Seduhan bersih, ruang yang teduh, dan waktu yang tidak perlu diburu-buru. Mampir sebentar atau duduk santai sampai malam.' }}
                    </p>

                    <div class="pt-2 flex flex-wrap items-center gap-3.5 reveal-up delay-300">
                        @if($selfOrderEnabled)
                            <a href="{{ route('customer.order', array_filter(['table' => $tableNumber])) }}"
                               class="px-8 py-4 rounded-full bg-[#D8CBB7] hover:bg-white active:scale-95 text-[#102F15] font-heading font-black text-xs uppercase tracking-[0.2em] shadow-2xl transition-all flex items-center gap-3 group">
                                <span>Start Self-Order</span>
                                <i class="fas fa-arrow-right text-[10px] group-hover:translate-x-1 transition-transform"></i>
                            </a>
                            <a href="#menu-book"
                               class="px-7 py-4 rounded-full border border-white/30 hover:border-[#D8CBB7] hover:bg-white/10 text-white font-heading font-bold text-xs uppercase tracking-[0.2em] backdrop-blur-xs transition">
                                Lihat Menu
                            </a>
                        @else
                            <a href="#menu-book"
                               class="px-8 py-4 rounded-full bg-[#D8CBB7] hover:bg-white active:scale-95 text-[#102F15] font-heading font-black text-xs uppercase tracking-[0.2em] shadow-2xl transition-all flex items-center gap-3 group">
                                <span>Lihat Menu</span>
                                <i class="fas fa-arrow-down text-[10px] group-hover:translate-y-0.5 transition-transform"></i>
                            </a>
                            <a href="#visit"
                               class="px-7 py-4 rounded-full border border-white/30 hover:border-[#D8CBB7] hover:bg-white/10 text-white font-heading font-bold text-xs uppercase tracking-[0.2em] backdrop-blur-xs transition">
                                Lokasi Kami
                            </a>
                        @endif
                    </div>
                </div>

                {{-- Right: Luxury Floating Concierge Metric Box --}}
                <div class="lg:col-span-4 reveal-scale delay-300">
                    <div class="bg-[#0B1E0E]/85 backdrop-blur-xl border border-[#D8CBB7]/25 rounded-2xl p-5 sm:p-6 space-y-5 shadow-2xl">
                        <div class="flex items-center justify-between gap-3 border-b border-white/10 pb-4">
                            <div>
                                <span class="text-[9.5px] font-heading font-bold uppercase tracking-[0.22em] text-[#D8CBB7]/85 block">Di Balik Bar</span>
                                <span class="font-heading font-black text-base text-white uppercase tracking-[0.06em] mt-0.5 block">
                                    {{ $setting->shop_name ?? 'Cemara Sore' }}
                                </span>
                            </div>
                            <div class="w-10 h-10 rounded-xl bg-[#F6F2EB] p-1.5 flex items-center justify-center shrink-0 shadow-xs">
                                <img src="{{ asset('images/brand/cemara-sore-icon.png') }}" alt="Cemara Sore" class="w-full h-full object-contain">
                            </div>
                        </div>

                        <div class="grid grid-cols-3 divide-x divide-white/10 text-center">
                            <div class="pr-2">
                                <span class="font-heading font-black text-xl sm:text-2xl text-[#D8CBB7] leading-none block">{{ $soldFormatted }}</span>
                                <span class="text-[9px] font-heading font-semibold uppercase tracking-[0.12em] text-white/60 block mt-1.5 whitespace-nowrap">Gelas Tersaji</span>
                            </div>
                            <div class="px-2">
                                <span class="font-heading font-black text-xl sm:text-2xl text-white leading-none block">4.9</span>
                                <span class="text-[9px] font-heading font-semibold uppercase tracking-[0.12em] text-white/60 block mt-1.5 whitespace-nowrap">Ulasan Tamu</span>
                            </div>
                            <div class="pl-2">
                                @if($selfOrderEnabled)
                                    <span class="font-heading font-black text-xl sm:text-2xl text-white leading-none block">QR</span>
                                    <span class="text-[9px] font-heading font-semibold uppercase tracking-[0.12em] text-white/60 block mt-1.5 whitespace-nowrap">Pesan Meja</span>
                                @else
                                    <span class="font-heading font-black text-xl sm:text-2xl text-white leading-none block">100%</span>
                                    <span class="text-[9px] font-heading font-semibold uppercase tracking-[0.12em] text-white/60 block mt-1.5 whitespace-nowrap">Biji Pilihan</span>
                                @endif
                            </div>
                        </div>

                        <a href="#tasting-salon"
                           class="w-full py-3 px-4 rounded-xl bg-white/[0.06] hover:bg-white/[0.12] border border-[#D8CBB7]/20 text-[10px] font-heading font-bold uppercase tracking-[0.18em] text-[#D8CBB7] flex items-center justify-between transition group">
                            <span>Cek Menu Andalan Barista</span>
                            <i class="fas fa-arrow-down text-[9px] group-hover:translate-y-0.5 transition-transform"></i>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- ========================================================================= --}}
    {{-- 4. INFINITE EDITORIAL MARQUEE STRIP (#D8CBB7 TEXTURED SAND)               --}}
    {{-- ========================================================================= --}}
    <div class="w-full bg-[#D8CBB7] text-[#102F15] cemara-grain border-y border-[#102F15]/15 py-4 overflow-hidden select-none">
        <div class="cemara-marquee-track items-center font-heading font-black text-[11px] sm:text-xs uppercase tracking-[0.28em]">
            @for($half = 0; $half < 2; $half++)
                <div class="flex items-center shrink-0" @if($half === 1) aria-hidden="true" @endif>
                    @for($repeat = 0; $repeat < 3; $repeat++)
                        <div class="flex items-center gap-10 pr-10 shrink-0 whitespace-nowrap">
                            <span>CEMARA SORE</span>
                            <span class="opacity-40">&diams;</span>
                            <span>ESPRESSO BAR</span>
                            <span class="opacity-40">&diams;</span>
                            <span>SEDUH SEGAR</span>
                            <span class="opacity-40">&diams;</span>
                            <span>RUANG TEDUH</span>
                            <span class="opacity-40">&diams;</span>
                            <span>KOPI &amp; OBROLAN</span>
                            <span class="opacity-40">&diams;</span>
                            <span>{{ $selfOrderEnabled ? 'PESAN DARI MEJA' : 'BUKA SETIAP HARI' }}</span>
                            <span class="opacity-40">&diams;</span>
                        </div>
                    @endfor
                </div>
            @endfor
        </div>
    </div>

    {{-- ========================================================================= --}}
    {{-- 5. BRAND MANIFESTO & ASYMMETRIC ARCHITECTURAL GALLERY (#F6F2EB)           --}}
    {{-- ========================================================================= --}}
    <section id="manifesto" class="scroll-mt-16 sm:scroll-mt-20 py-20 sm:py-28 lg:py-32 bg-[#F6F2EB]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 space-y-16 sm:space-y-24">

            {{-- Manifesto Editorial Statement --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start reveal-on-scroll">
                <div class="lg:col-span-3">
                    <span class="text-[10.5px] font-heading font-black uppercase tracking-[0.26em] text-[#777777] block">
                        01 / Cerita Kami
                    </span>
                    <div class="w-10 h-px bg-[#102F15]/30 mt-3"></div>
                </div>
                <div class="lg:col-span-9">
                    <h2 class="font-heading font-light text-2xl sm:text-4xl lg:text-[2.75rem] text-[#102F15] leading-[1.24] tracking-[-0.02em]">
                        Ada jam-jam di sore hari ketika kepala cuma butuh <strong class="font-black">kopi yang benar</strong>, duduk tenang, dan suasana yang tidak berisik. Dari sanalah <strong class="font-black">Cemara Sore</strong> dimulai.
                    </h2>
                </div>
            </div>

            {{-- Asymmetric Architectural Triptych --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">

                {{-- Left: Tall Editorial Portrait --}}
                <div class="lg:col-span-5 reveal-on-scroll-left">
                    <div class="group space-y-3">
                        <div class="aspect-[3/4] rounded-2xl overflow-hidden bg-[#D8CBB7]/40 border border-[#102F15]/10">
                            <img src="https://images.unsplash.com/photo-1497935586351-b67a49e012bf?auto=format&fit=crop&w=1000&q=85"
                                 alt="Seduhan Kopi di Cemara Sore"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-1000">
                        </div>
                        <div class="flex items-center justify-between text-[10px] font-heading font-bold uppercase tracking-[0.2em] text-[#777777] pt-1">
                            <span>01 &mdash; Dari Meja Bar</span>
                            <span>House Blend &amp; Single Origin</span>
                        </div>
                    </div>
                </div>

                {{-- Right: Landscape Architecture + 3-Column Craft Ledger --}}
                <div class="lg:col-span-7 space-y-10 lg:pt-12 reveal-on-scroll-right">
                    <div class="group space-y-3">
                        <div class="aspect-[16/10] rounded-2xl overflow-hidden bg-[#D8CBB7]/40 border border-[#102F15]/10">
                            <img src="https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=1400&q=85"
                                 alt="Interior Cemara Sore"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-1000">
                        </div>
                        <div class="flex items-center justify-between text-[10px] font-heading font-bold uppercase tracking-[0.2em] text-[#777777] pt-1">
                            <span>02 &mdash; Sudut Favorit</span>
                            <span>Cahaya Sore</span>
                        </div>
                    </div>

                    {{-- Precision Craft Pillars --}}
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 pt-6 border-t border-[#102F15]/15">
                        <div class="space-y-2">
                            <span class="font-heading font-black text-xs tracking-[0.18em] text-[#102F15] block">I. BIJI KOPI JUJUR</span>
                            <p class="text-xs text-[#777777] leading-relaxed">
                                Biji kopi dengan rasa yang bersih—tidak pahit gosong, enak diminum hitam polos maupun dicampur susu.
                            </p>
                        </div>
                        <div class="space-y-2">
                            <span class="font-heading font-black text-xs tracking-[0.18em] text-[#102F15] block">II. SEDUH LANGSUNG</span>
                            <p class="text-xs text-[#777777] leading-relaxed">
                                Espresso, manual brew, sampai non-kopi baru dibuat saat dipesan supaya rasanya pas sampai tegukan terakhir.
                            </p>
                        </div>
                        <div class="space-y-2">
                            <span class="font-heading font-black text-xs tracking-[0.18em] text-[#102F15] block">III. BIKIN BETAH</span>
                            <p class="text-xs text-[#777777] leading-relaxed">
                                {{ $selfOrderEnabled
                                    ? 'Jarak meja lega, suasana tenang, dan kamu bisa pesan langsung dari kursi tanpa perlu antre.'
                                    : 'Cahaya hangat, jarak meja yang lega, dan udara teduh. Enak buat kerja sendiri atau ngobrol lama.' }}
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- ========================================================================= --}}
    {{-- 6. THE TASTING SALON (DARK PINE #102F15 ASYMMETRIC SIGNATURE SHOWCASE)    --}}
    {{-- ========================================================================= --}}
    @if($signatures->count() > 0)
        @php
            $leadSig = $signatures->first();
            $otherSigs = $signatures->slice(1, 3);
        @endphp
        <section id="tasting-salon" class="scroll-mt-16 sm:scroll-mt-20 py-20 sm:py-28 lg:py-32 bg-[#102F15] text-white cemara-grain relative overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 space-y-14 sm:space-y-20 relative z-10">

                {{-- Section Header --}}
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 pb-8 border-b border-[#D8CBB7]/20 reveal-on-scroll">
                    <div>
                        <span class="text-[10.5px] font-heading font-bold uppercase tracking-[0.26em] text-[#D8CBB7] block">
                            02 / Menu Andalan
                        </span>
                        <h2 class="font-heading font-black text-3xl sm:text-5xl uppercase tracking-[-0.02em] text-white mt-2">
                            Pilihan Dari Bar.
                        </h2>
                    </div>
                    <p class="text-xs sm:text-sm text-[#D8CBB7]/80 max-w-sm leading-relaxed">
                        Menu yang paling sering dipesan ulang—pas buat kamu yang baru pertama kali mampir ke Cemara Sore.
                    </p>
                </div>

                {{-- Lead Signature #01 (Full-Width Asymmetric Spotlight) --}}
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center reveal-on-scroll">
                    <div class="lg:col-span-7">
                        <div class="aspect-[4/3] sm:aspect-[16/11] rounded-2xl overflow-hidden {{ !empty($leadSig->image) ? 'bg-[#F8F8F8]' : 'bg-[#091E0C]' }} border border-[#D8CBB7]/20 relative group cursor-pointer"
                             wire:click="openQuickView({{ $leadSig->id }})">
                            @if(!empty($leadSig->image))
                                <img src="{{ asset('storage/' . $leadSig->image) }}"
                                     alt="{{ $leadSig->name }}"
                                     class="w-full h-full object-contain p-2 sm:p-4 group-hover:scale-105 transition-transform duration-1000">
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center bg-[#091E0C] relative select-none">
                                    <div class="absolute inset-4 rounded-xl border border-[#D8CBB7]/15 pointer-events-none"></div>
                                    <span class="font-heading font-black text-6xl sm:text-7xl tracking-[0.12em] text-[#D8CBB7]/80">
                                        {{ $leadSig->initials }}
                                    </span>
                                </div>
                            @endif
                            <div class="absolute top-4 left-4 px-3.5 py-1.5 rounded-full bg-[#091E0C]/85 backdrop-blur-md border border-[#D8CBB7]/35 text-[#D8CBB7] text-[10px] font-heading font-bold uppercase tracking-[0.2em]">
                                No. 01 &bull; {{ $leadSig->badge_label ?? 'Favorit' }}
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-5 space-y-5">
                        <span class="font-heading font-black text-6xl sm:text-7xl text-[#D8CBB7]/20 leading-none block select-none">01</span>
                        <div class="space-y-2 -mt-6">
                            <span class="text-[10.5px] font-heading font-bold uppercase tracking-[0.24em] text-[#D8CBB7] block">
                                {{ $leadSig->category?->name ?? 'Menu Andalan' }}
                            </span>
                            <h3 class="font-heading font-black text-2xl sm:text-4xl text-white uppercase tracking-tight cursor-pointer hover:text-[#D8CBB7] transition"
                                wire:click="openQuickView({{ $leadSig->id }})">
                                {{ $leadSig->name }}
                            </h3>
                            <p class="text-xs sm:text-sm text-white/75 leading-relaxed pt-1">
                                {{ !empty($leadSig->description) ? $leadSig->description : ($leadSig->category?->description ?? 'Menu andalan bar Cemara Sore dengan rasa yang seimbang dan tekstur lembut.') }}
                            </p>
                        </div>

                        <div class="pt-4 border-t border-[#D8CBB7]/20 flex items-center justify-between gap-4">
                            <div>
                                <span class="text-[9.5px] font-heading uppercase tracking-[0.2em] text-[#D8CBB7]/70 block">Harga</span>
                                <span class="font-heading font-black text-2xl text-white">
                                    Rp {{ number_format(\App\Services\TaxService::applyDisplayPrice((float) $leadSig->price, $taxConfig), 0, ',', '.') }}
                                </span>
                            </div>
                            @if($selfOrderEnabled)
                                <a href="{{ route('customer.order', array_filter(['table' => $tableNumber, 'select' => $leadSig->id])) }}"
                                   class="px-6 py-3.5 rounded-full bg-[#D8CBB7] hover:bg-white active:scale-95 text-[#102F15] font-heading font-black text-[11px] uppercase tracking-[0.18em] transition flex items-center gap-2">
                                    <span>Pesan Menu Ini</span>
                                    <i class="fas fa-arrow-right text-[9px]"></i>
                                </a>
                            @else
                                <button type="button"
                                        wire:click="openQuickView({{ $leadSig->id }})"
                                        class="px-6 py-3.5 rounded-full bg-[#D8CBB7] hover:bg-white active:scale-95 text-[#102F15] font-heading font-black text-[11px] uppercase tracking-[0.18em] transition flex items-center gap-2">
                                    <span>Detail Menu</span>
                                    <i class="fas fa-arrow-right text-[9px]"></i>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Remaining Signatures (#02 - #04) in Luxury Portrait Gallery --}}
                @if($otherSigs->isNotEmpty())
                    <div class="grid grid-cols-1 {{ $otherSigs->count() === 1 ? 'md:grid-cols-1 max-w-md' : ($otherSigs->count() === 2 ? 'md:grid-cols-2' : 'md:grid-cols-3') }} gap-6 sm:gap-8 pt-6 border-t border-[#D8CBB7]/15">
                        @foreach($otherSigs as $sig)
                            @php $num = str_pad($loop->iteration + 1, 2, '0', STR_PAD_LEFT); @endphp
                            <div wire:key="sig-salon-{{ $sig->id }}"
                                 class="group flex flex-col justify-between space-y-4 reveal-on-scroll stagger-{{ $loop->iteration }}">
                                <div class="space-y-4">
                                    <div class="flex items-center justify-between text-[10px] font-heading font-bold uppercase tracking-[0.22em] text-[#D8CBB7]/75">
                                        <span>No. {{ $num }}</span>
                                        <span>{{ $sig->badge_label ?? 'Favorit' }}</span>
                                    </div>

                                    <div class="aspect-[3/4] rounded-2xl overflow-hidden {{ !empty($sig->image) ? 'bg-[#F8F8F8]' : 'bg-[#091E0C]' }} border border-[#D8CBB7]/20 relative cursor-pointer"
                                         wire:click="openQuickView({{ $sig->id }})">
                                        @if(!empty($sig->image))
                                            <img src="{{ asset('storage/' . $sig->image) }}"
                                                 alt="{{ $sig->name }}"
                                                 class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-1000">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center bg-[#091E0C] relative select-none">
                                                <div class="absolute inset-3 rounded-xl border border-[#D8CBB7]/15 pointer-events-none"></div>
                                                <span class="font-heading font-black text-5xl tracking-[0.12em] text-[#D8CBB7]/80 group-hover:scale-105 transition-transform duration-700">
                                                    {{ $sig->initials }}
                                                </span>
                                            </div>
                                        @endif

                                        <div class="absolute bottom-3 right-3 px-3.5 py-1.5 rounded-full bg-[#091E0C]/85 backdrop-blur-md border border-[#D8CBB7]/25 text-white font-heading font-bold text-xs">
                                            Rp {{ number_format(\App\Services\TaxService::applyDisplayPrice((float) $sig->price, $taxConfig), 0, ',', '.') }}
                                        </div>
                                    </div>

                                    <div>
                                        <span class="text-[9.5px] font-heading font-bold uppercase tracking-[0.2em] text-[#D8CBB7]/70 block">
                                            {{ $sig->category?->name }}
                                        </span>
                                        <h3 class="font-heading font-extrabold text-lg text-white mt-1 cursor-pointer group-hover:text-[#D8CBB7] transition line-clamp-1"
                                            wire:click="openQuickView({{ $sig->id }})">
                                            {{ $sig->name }}
                                        </h3>
                                        <p class="text-xs text-white/65 line-clamp-2 mt-1 leading-relaxed">
                                            {{ !empty($sig->description) ? $sig->description : ($sig->category?->description ?? 'Menu segar buatan tim bar Cemara Sore.') }}
                                        </p>
                                    </div>
                                </div>

                                <div class="pt-3 border-t border-[#D8CBB7]/15 flex items-center justify-between">
                                    <button type="button"
                                            wire:click="openQuickView({{ $sig->id }})"
                                            class="text-[10.5px] font-heading font-bold uppercase tracking-[0.18em] text-[#D8CBB7]/80 hover:text-white transition flex items-center gap-1.5">
                                        <span>Lihat Detail</span>
                                        @if(!$selfOrderEnabled)
                                            <i class="fas fa-arrow-right text-[9px]"></i>
                                        @endif
                                    </button>
                                    @if($selfOrderEnabled)
                                        <a href="{{ route('customer.order', array_filter(['table' => $tableNumber, 'select' => $sig->id])) }}"
                                           class="px-4 py-2 rounded-full border border-[#D8CBB7]/40 hover:bg-[#D8CBB7] hover:text-[#102F15] text-white font-heading font-bold text-[10.5px] uppercase tracking-[0.16em] transition">
                                            Pesan +
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

            </div>
        </section>
    @endif

    {{-- ========================================================================= --}}
    {{-- 7. THE MENU BOOK — SWISS FINE-DINING INTERACTIVE LEDGER (#FFFFFF)         --}}
    {{-- ========================================================================= --}}
    <main id="menu-book"
          x-on:menu-collapsed.window="document.getElementById('menu-book')?.scrollIntoView({ behavior: 'smooth', block: 'start' })"
          class="scroll-mt-16 sm:scroll-mt-20 py-20 sm:py-28 lg:py-32 bg-white border-b border-[#102F15]/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 space-y-10">

            {{-- Editorial Menu Header + Minimalist Underline Search --}}
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 reveal-on-scroll">
                <div>
                    <span class="text-[10.5px] font-heading font-black uppercase tracking-[0.26em] text-[#777777] block">
                        03 / Daftar Menu
                    </span>
                    <h2 class="font-heading font-black text-3xl sm:text-5xl text-[#102F15] uppercase tracking-[-0.02em] mt-2">
                        Buku Menu.
                    </h2>
                </div>

                {{-- Minimalist Architectural Bottom-Border Search --}}
                <div class="w-full md:w-80 relative">
                    <i class="fas fa-search absolute left-0 top-1/2 -translate-y-1/2 text-[#777777] text-xs"></i>
                    <input type="text"
                           wire:model.live.debounce.300ms="search"
                           placeholder="Cari kopi, teh, atau camilan..."
                           class="w-full pl-7 pr-8 py-3 bg-transparent border-b-2 border-[#102F15]/20 focus:border-[#102F15] text-xs sm:text-sm font-medium text-[#102F15] placeholder-[#777777] focus:outline-none transition">
                    @if(!empty($search))
                        <button type="button" wire:click="$set('search', '')" class="absolute right-0 top-1/2 -translate-y-1/2 text-[#777777] hover:text-[#102F15]">
                            <i class="fas fa-times text-xs"></i>
                        </button>
                    @endif
                </div>
            </div>

            {{-- Sticky Underlined Architectural Category Tabs --}}
            <div class="sticky top-[62px] sm:top-[68px] z-30 bg-white/95 backdrop-blur-md border-y border-[#102F15]/12 -mx-4 px-4 sm:mx-0 sm:px-0">
                <div class="flex items-center gap-6 sm:gap-8 overflow-x-auto no-scrollbar">
                    <button type="button"
                            wire:click="selectCategory('all')"
                            class="py-4 text-[11px] font-heading font-black uppercase tracking-[0.18em] whitespace-nowrap border-b-2 transition-all flex items-center gap-2 {{ $selectedCategory === 'all' ? 'border-[#102F15] text-[#102F15]' : 'border-transparent text-[#777777] hover:text-[#102F15]' }}">
                        <span>Semua</span>
                        <span class="text-[10px] font-normal opacity-60">({{ $totalActiveProducts }})</span>
                    </button>

                    @foreach($categories as $cat)
                        <button type="button"
                                wire:click="selectCategory({{ $cat->id }})"
                                class="py-4 text-[11px] font-heading font-black uppercase tracking-[0.18em] whitespace-nowrap border-b-2 transition-all flex items-center gap-2 {{ $selectedCategory == $cat->id ? 'border-[#102F15] text-[#102F15]' : 'border-transparent text-[#777777] hover:text-[#102F15]' }}">
                            <span>{{ $cat->name }}</span>
                            <span class="text-[10px] font-normal opacity-60">({{ $cat->products_count }})</span>
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Fine-Dining 2-Column Menu Ledger --}}
            <div wire:loading.class="opacity-45" wire:target="selectCategory,search" class="transition-opacity duration-200">
            @if($visibleProducts->isEmpty())
                <div wire:key="ledger-empty-{{ $selectedCategory }}-{{ md5(strtolower(trim($search))) }}"
                     class="reveal-on-scroll py-16 text-center bg-[#F6F2EB] rounded-2xl border border-[#102F15]/10">
                    <i class="fas fa-mug-hot text-3xl text-[#102F15]/30 mb-3 block"></i>
                    <h3 class="font-heading font-black text-sm uppercase tracking-[0.18em] text-[#102F15]">Menu Tidak Ditemukan</h3>
                    <p class="text-xs text-[#777777] mt-1">Coba kata kunci atau kategori lainnya.</p>
                </div>
            @else
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-12 gap-y-2">
                    @foreach($visibleProducts as $product)
                        @php
                            $staggerIdx = $loop->index >= $initialMenuLimit
                                ? ($loop->index - $initialMenuLimit)
                                : $loop->index;
                            $staggerDelay = min($staggerIdx * 55, 330);
                        @endphp
                        <div wire:key="ledger-prod-{{ $selectedCategory }}-{{ md5(strtolower(trim($search))) }}-{{ $product->id }}"
                             class="reveal-on-scroll"
                             style="transition-delay: {{ $staggerDelay }}ms;">
                            <div class="group py-5 border-b border-[#102F15]/10 flex items-center gap-4 sm:gap-5 hover:bg-[#F6F2EB]/80 hover:-translate-y-0.5 -mx-3 px-3 rounded-xl transition-all duration-300 ease-out cursor-pointer"
                                 wire:click="openQuickView({{ $product->id }})">

                                {{-- Crisp Square Photo Frame --}}
                                <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-xl {{ !empty($product->image) ? 'bg-[#F8F8F8]' : 'bg-[#EFE9DF]' }} overflow-hidden shrink-0 border border-[#102F15]/8 group-hover:border-[#102F15]/25 group-hover:shadow-sm transition-all duration-300 relative">
                                    @if(!empty($product->image))
                                        <img src="{{ asset('storage/' . $product->image) }}"
                                             alt="{{ $product->name }}"
                                             class="w-full h-full object-contain p-1 group-hover:scale-110 transition-transform duration-500 ease-out">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center bg-[#EFE9DF] relative select-none">
                                            <div class="absolute inset-1.5 rounded-lg border border-[#102F15]/10 pointer-events-none"></div>
                                            <span class="font-heading font-black text-xl sm:text-2xl tracking-[0.08em] text-[#102F15]/80 group-hover:scale-105 group-hover:text-[#102F15] transition-all duration-500">
                                                {{ $product->initials }}
                                            </span>
                                        </div>
                                    @endif
                                </div>

                                {{-- Editorial Menu Entry --}}
                                <div class="flex-1 min-w-0">
                                    <span class="text-[9.5px] font-heading font-bold uppercase tracking-[0.2em] text-[#777777] block">
                                        {{ $product->category?->name }}
                                    </span>

                                    <div class="flex items-baseline gap-1 mt-0.5">
                                        <h3 class="font-heading font-extrabold text-sm sm:text-base text-[#102F15] truncate group-hover:translate-x-0.5 transition-transform duration-300"
                                            title="{{ $product->name }}">
                                            {{ $product->name }}
                                        </h3>
                                        <span class="menu-leader hidden sm:block"></span>
                                        <span class="font-heading font-black text-sm sm:text-base text-[#102F15] shrink-0 ml-auto sm:ml-0">
                                            Rp {{ number_format(\App\Services\TaxService::applyDisplayPrice((float) $product->price, $taxConfig), 0, ',', '.') }}
                                        </span>
                                    </div>

                                    <p class="text-xs text-[#777777] line-clamp-2 mt-1 leading-relaxed">
                                        {{ !empty($product->description) ? $product->description : ($product->category?->description ?? 'Menu segar buatan tim bar Cemara Sore.') }}
                                    </p>
                                </div>

                                {{-- Minimalist Circular Action Button --}}
                                @if($selfOrderEnabled)
                                    <a href="{{ route('customer.order', array_filter(['table' => $tableNumber, 'select' => $product->id])) }}"
                                       wire:click.stop
                                       title="Pesan {{ $product->name }}"
                                       class="w-10 h-10 rounded-full border border-[#102F15]/25 group-hover:border-[#102F15] bg-white group-hover:bg-[#102F15] text-[#102F15] group-hover:text-[#D8CBB7] active:scale-95 flex items-center justify-center shrink-0 transition-all duration-300">
                                        <i class="fas fa-plus text-xs"></i>
                                    </a>
                                @else
                                    <button type="button"
                                            wire:click.stop="openQuickView({{ $product->id }})"
                                            title="Detail {{ $product->name }}"
                                            class="w-9 h-9 rounded-full border border-[#102F15]/20 group-hover:border-[#102F15] bg-white group-hover:bg-[#102F15] text-[#102F15] group-hover:text-[#D8CBB7] active:scale-95 flex items-center justify-center shrink-0 transition-all duration-300">
                                        <svg class="w-3.5 h-3.5 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform duration-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M7 17L17 7"></path>
                                            <path d="M8 7h9v9"></path>
                                        </svg>
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                @if($canToggleMenu)
                    {{-- Progressive Disclosure Expand / Collapse Control --}}
                    <div wire:loading.class="opacity-60 pointer-events-none"
                         wire:target="expandMenu,collapseMenu"
                         class="pt-10 flex flex-col items-center gap-3 transition-opacity duration-200">
                        <p class="text-[11px] font-heading font-semibold uppercase tracking-[0.18em] text-[#777777]">
                            Menampilkan {{ $visibleProducts->count() }} dari {{ $totalFilteredProducts }} menu
                        </p>

                        @if(!$showAllMenu)
                            <button type="button"
                                    wire:key="btn-expand-menu"
                                    wire:click="expandMenu"
                                    class="px-8 py-3.5 rounded-full border border-[#102F15]/25 hover:border-[#102F15] hover:bg-[#102F15] text-[#102F15] hover:text-[#D8CBB7] active:scale-95 font-heading font-black text-[11px] uppercase tracking-[0.18em] transition-all duration-300 inline-flex items-center gap-2.5 group">
                                <span>Tampilkan {{ $remainingMenuCount }} Menu Lainnya</span>
                                <svg class="w-3.5 h-3.5 group-hover:translate-y-0.5 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M6 9l6 6 6-6"></path>
                                </svg>
                            </button>
                        @else
                            <button type="button"
                                    wire:key="btn-collapse-menu"
                                    wire:click="collapseMenu"
                                    class="px-8 py-3.5 rounded-full border border-[#102F15]/20 hover:border-[#102F15] hover:bg-[#F6F2EB] text-[#102F15] active:scale-95 font-heading font-bold text-[11px] uppercase tracking-[0.18em] transition-all duration-300 inline-flex items-center gap-2.5 group">
                                <span>Ringkas Daftar Menu</span>
                                <svg class="w-3.5 h-3.5 group-hover:-translate-y-0.5 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M18 15l-6-6-6 6"></path>
                                </svg>
                            </button>
                        @endif
                    </div>
                @endif

                @if($selfOrderEnabled)
                    {{-- Bottom Full Menu CTA --}}
                    <div class="pt-8 flex justify-center">
                        <a href="{{ route('customer.order', array_filter(['table' => $tableNumber])) }}"
                           class="px-9 py-4 rounded-full bg-[#102F15] hover:bg-[#1B4622] active:scale-95 text-white font-heading font-black text-xs uppercase tracking-[0.2em] shadow-elevated transition flex items-center gap-3">
                            <span>Buka Halaman Self-Order Lengkap</span>
                            <i class="fas fa-arrow-right text-[10px] text-[#D8CBB7]"></i>
                        </a>
                    </div>
                @endif
            @endif
            </div>

        </div>
    </main>

    {{-- ========================================================================= --}}
    {{-- 8. FULL-BLEED ARCHITECTURAL SPLIT: SANCTUARY INDEX + BLACK MEMBER CLUB    --}}
    {{-- ========================================================================= --}}
    <section id="sanctuary" class="scroll-mt-16 sm:scroll-mt-20 grid grid-cols-1 lg:grid-cols-2">

        {{-- Left Half: Warm Textured Sand (#D8CBB7) — The Space Index --}}
        <div class="bg-[#D8CBB7] text-[#102F15] cemara-grain px-6 sm:px-12 lg:px-16 py-20 sm:py-24 flex flex-col justify-between">
            <div class="max-w-xl mx-auto lg:ml-auto lg:mr-0 w-full space-y-10 relative z-10">
                <div>
                    <span class="text-[10.5px] font-heading font-black uppercase tracking-[0.26em] text-[#102F15]/65 block">
                        04 / Ruang &amp; Fasilitas
                    </span>
                    <h2 class="font-heading font-black text-3xl sm:text-4xl uppercase tracking-[-0.02em] mt-2">
                        Datang, Duduk, Santai.
                    </h2>
                </div>

                <div class="divide-y divide-[#102F15]/15 border-y border-[#102F15]/15">
                    <div class="py-5 flex items-start justify-between gap-4 group">
                        <div class="space-y-1">
                            <span class="text-[10px] font-heading font-black tracking-[0.2em] text-[#102F15]/55">01</span>
                            <h3 class="font-heading font-extrabold text-base uppercase tracking-wide">Meja Kerja &amp; WiFi Kencang</h3>
                            <p class="text-xs text-[#102F15]/80 leading-relaxed">Stopkontak gampang dijangkau dan koneksi stabil buat kamu yang bawa laptop atau lagi kejar tenggat.</p>
                        </div>
                        <i class="fas fa-wifi text-sm text-[#102F15]/60 pt-1"></i>
                    </div>

                    <div class="py-5 flex items-start justify-between gap-4 group">
                        <div class="space-y-1">
                            <span class="text-[10px] font-heading font-black tracking-[0.2em] text-[#102F15]/55">02</span>
                            <h3 class="font-heading font-extrabold text-base uppercase tracking-wide">Indoor Sejuk &amp; Outdoor Teduh</h3>
                            <p class="text-xs text-[#102F15]/80 leading-relaxed">Mau dingin ber-AC di dalam atau kena angin sore di luar, tinggal pilih sudut yang paling cocok.</p>
                        </div>
                        <i class="fas fa-tree text-sm text-[#102F15]/60 pt-1"></i>
                    </div>

                    <div class="py-5 flex items-start justify-between gap-4 group">
                        <div class="space-y-1">
                            <span class="text-[10px] font-heading font-black tracking-[0.2em] text-[#102F15]/55">03</span>
                            <h3 class="font-heading font-extrabold text-base uppercase tracking-wide">Musholla &amp; Toilet Terawat</h3>
                            <p class="text-xs text-[#102F15]/80 leading-relaxed">Bersih, wangi, dan nyaman—jadi kamu nggak perlu buru-buru pulang kalau waktu ibadah tiba.</p>
                        </div>
                        <i class="fas fa-mosque text-sm text-[#102F15]/60 pt-1"></i>
                    </div>

                    <div class="py-5 flex items-start justify-between gap-4 group">
                        <div class="space-y-1">
                            <span class="text-[10px] font-heading font-black tracking-[0.2em] text-[#102F15]/55">04</span>
                            @if($selfOrderEnabled)
                                <h3 class="font-heading font-extrabold text-base uppercase tracking-wide">Pesan Langsung Dari Meja</h3>
                                <p class="text-xs text-[#102F15]/80 leading-relaxed">Scan QR di meja dan bayar lewat QRIS—tinggal duduk, pesanan segar langsung kami antar.</p>
                            @else
                                <h3 class="font-heading font-extrabold text-base uppercase tracking-wide">Ngobrol Langsung di Bar</h3>
                                <p class="text-xs text-[#102F15]/80 leading-relaxed">Bingung pilih menu? Bilang saja ke barista suka kopi yang creamy, bold, atau segar—biar kami bantu pilihkan.</p>
                            @endif
                        </div>
                        <i class="fas {{ $selfOrderEnabled ? 'fa-qrcode' : 'fa-mug-hot' }} text-sm text-[#102F15]/60 pt-1"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Half: Deep Obsidian Black (#0A0A0A) — Cemara Sore Privilege Card --}}
        <div class="bg-[#0A0A0A] text-white px-6 sm:px-12 lg:px-16 py-20 sm:py-24 flex flex-col justify-center relative overflow-hidden">
            <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-[#102F15]/50 rounded-full blur-3xl pointer-events-none"></div>

            <div class="max-w-xl mx-auto lg:mr-auto lg:ml-0 w-full space-y-8 relative z-10">
                <div>
                    <span class="text-[10.5px] font-heading font-bold uppercase tracking-[0.26em] text-[#D8CBB7] block">
                        05 / Member Cemara Sore
                    </span>
                    <h2 class="font-heading font-black text-3xl sm:text-4xl uppercase tracking-[-0.02em] mt-2">
                        Kumpulkan Poinnya.
                    </h2>
                    <p class="text-xs sm:text-sm text-[#999999] mt-3 leading-relaxed">
                        Tiap kali jajan di Cemara Sore, poin otomatis masuk lewat nomor WhatsApp atau struk belanja. Nanti bisa langsung dipakai buat potongan.
                    </p>
                </div>

                {{-- Luxury Matte Pine & Sand Foil Digital Card Mockup --}}
                <div class="relative rounded-2xl bg-gradient-to-br from-[#163C1C] via-[#102F15] to-[#08190B] border border-[#D8CBB7]/30 p-6 sm:p-8 shadow-2xl overflow-hidden group">
                    <div class="absolute -top-16 -right-16 w-48 h-48 bg-[#D8CBB7]/12 rounded-full blur-2xl pointer-events-none"></div>
                    <div class="flex items-start justify-between gap-4">
                        <img src="{{ asset('images/brand/cemara-sore-logo-white.png') }}" alt="Cemara Sore" class="h-10 w-auto object-contain">
                        <span class="text-[9.5px] font-heading font-bold uppercase tracking-[0.24em] text-[#D8CBB7] px-3 py-1 rounded-full border border-[#D8CBB7]/30">
                            Member
                        </span>
                    </div>
                    <div class="mt-10 flex items-end justify-between gap-4">
                        <div>
                            <span class="text-[9px] font-heading uppercase tracking-[0.22em] text-[#D8CBB7]/65 block">Kartu Member Digital</span>
                            <span class="font-heading font-bold text-sm sm:text-base tracking-[0.12em] text-white uppercase mt-1 block">
                                Tukar Poin Jadi Potongan
                            </span>
                        </div>
                        <div class="w-10 h-7 rounded-md bg-gradient-to-br from-[#EFE6D7] via-[#D8CBB7] to-[#A9987F] opacity-90"></div>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ route('customer.member') }}"
                       class="px-7 py-3.5 rounded-full bg-[#D8CBB7] hover:bg-white text-[#102F15] font-heading font-black text-[11px] uppercase tracking-[0.18em] transition flex items-center gap-2">
                        <span>Cek Poin Saya</span>
                        <i class="fas fa-arrow-right text-[9px]"></i>
                    </a>
                    <a href="{{ route('customer.claim') }}"
                       class="px-6 py-3.5 rounded-full border border-white/20 hover:border-[#D8CBB7] text-white font-heading font-bold text-[11px] uppercase tracking-[0.18em] transition">
                        Klaim Struk
                    </a>
                </div>
            </div>
        </div>

    </section>

    {{-- ========================================================================= --}}
    {{-- 9. EDITORIAL GUEST JOURNAL (MINIMALIST MAGAZINE PULL-QUOTES)              --}}
    {{-- ========================================================================= --}}
    <section class="py-20 sm:py-24 bg-[#F6F2EB] border-b border-[#102F15]/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 space-y-12">

            <div class="flex items-end justify-between gap-4 reveal-on-scroll">
                <div>
                    <span class="text-[10.5px] font-heading font-black uppercase tracking-[0.26em] text-[#777777] block">
                        06 / Kata Mereka
                    </span>
                    <h2 class="font-heading font-black text-2xl sm:text-4xl text-[#102F15] uppercase tracking-tight mt-2">
                        Yang Sering Mereka Bilang.
                    </h2>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-[#102F15]/15 border-y border-[#102F15]/15">
                <blockquote class="py-8 md:py-10 md:pr-8 flex flex-col justify-between space-y-6 reveal-on-scroll stagger-1">
                    <p class="font-heading font-normal text-base sm:text-lg text-[#102F15] leading-relaxed">
                        &ldquo;Akhirnya nemu tempat ngopi yang nggak berisik dan kopinya beneran enak. Datang jam tiga sore, tahu-tahu udah malam.&rdquo;
                    </p>
                    <footer class="text-[10.5px] font-heading font-bold uppercase tracking-[0.2em] text-[#777777]">
                        Raka M. &mdash; Pelanggan Tetap
                    </footer>
                </blockquote>

                <blockquote class="py-8 md:py-10 md:px-8 flex flex-col justify-between space-y-6 reveal-on-scroll stagger-2">
                    <p class="font-heading font-normal text-base sm:text-lg text-[#102F15] leading-relaxed">
                        &ldquo;{{ $selfOrderEnabled
                            ? 'Signature latte-nya seimbang, manisnya nggak nutupin rasa kopi. Pesan dari meja juga cepet banget.'
                            : 'Signature latte-nya seimbang banget, manisnya nggak nutupin rasa kopi. Baristanya juga enak diajak ngobrol.' }}&rdquo;
                    </p>
                    <footer class="text-[10.5px] font-heading font-bold uppercase tracking-[0.2em] text-[#777777]">
                        Nadia P. &mdash; Penikmat Kopi
                    </footer>
                </blockquote>

                <blockquote class="py-8 md:py-10 md:pl-8 flex flex-col justify-between space-y-6 reveal-on-scroll stagger-3">
                    <p class="font-heading font-normal text-base sm:text-lg text-[#102F15] leading-relaxed">
                        &ldquo;Paling suka duduk di area luar pas jam empat sore. Adem, bersih, mushollanya juga rapi banget.&rdquo;
                    </p>
                    <footer class="text-[10.5px] font-heading font-bold uppercase tracking-[0.2em] text-[#777777]">
                        Bagas W. &mdash; Kerja Dari Kafe
                    </footer>
                </blockquote>
            </div>

        </div>
    </section>

    {{-- ========================================================================= --}}
    {{-- 10. VISIT BAND & CLEAN OBSIDIAN FOOTER                                    --}}
    {{-- ========================================================================= --}}
    @php
        $waRaw = !empty($setting->phone) ? $setting->phone : '082135675628';
        $waDigits = preg_replace('/\D/', '', $waRaw);
        $waFormatted = preg_match('/^0\d{10,12}$/', $waDigits)
            ? substr($waDigits, 0, 4) . '-' . substr($waDigits, 4, 4) . '-' . substr($waDigits, 8)
            : $waRaw;
        $waLink = 'https://wa.me/' . preg_replace('/^0/', '62', $waDigits);
        $igUrl = 'https://www.instagram.com/cemarasore/';
        $emailAddress = 'cemarasore@gmail.com';
    @endphp
    <footer id="visit" class="scroll-mt-16 sm:scroll-mt-20 bg-[#0A0A0A] text-white">
        {{-- Top Location Band --}}
        <div class="bg-[#102F15] cemara-grain border-b border-[#D8CBB7]/15">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 py-14 sm:py-20 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center relative z-10">
                <div class="lg:col-span-8 space-y-3">
                    <span class="text-[10.5px] font-heading font-bold uppercase tracking-[0.26em] text-[#D8CBB7] block">
                        07 / Lokasi
                    </span>
                    <h2 class="font-heading font-black text-3xl sm:text-5xl uppercase tracking-[-0.02em] leading-[1.04]">
                        Sampai Ketemu <span class="text-[#D8CBB7]">Sore Ini.</span>
                    </h2>
                    <p class="text-xs sm:text-sm text-white/80 max-w-xl leading-relaxed pt-1">
                        {{ $setting->address ?? 'Atur alamat lengkap Cemara Sore melalui menu Pengaturan Toko.' }}
                    </p>
                    <p class="text-xs font-heading font-semibold uppercase tracking-[0.16em] text-[#D8CBB7]/85 pt-1">
                        Setiap Hari &bull; 08:00 &mdash; 22:00 WIB
                    </p>
                </div>

                <div class="lg:col-span-4 flex flex-col sm:flex-row lg:justify-end gap-3">
                    @if($selfOrderEnabled)
                        <a href="{{ route('customer.order', array_filter(['table' => $tableNumber])) }}"
                           class="px-7 py-4 rounded-full bg-[#D8CBB7] hover:bg-white text-[#102F15] font-heading font-black text-xs uppercase tracking-[0.18em] text-center transition">
                            Pesan Sekarang
                        </a>
                    @endif
                    <a href="https://maps.google.com/?q={{ urlencode($setting->address ?? 'Cemara Sore') }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="px-7 py-4 rounded-full {{ $selfOrderEnabled ? 'border border-[#D8CBB7]/35 hover:border-white text-white font-bold' : 'bg-[#D8CBB7] hover:bg-white text-[#102F15] font-black' }} font-heading text-xs uppercase tracking-[0.18em] text-center transition inline-flex items-center justify-center gap-2">
                        <i class="fas fa-location-dot text-xs"></i>
                        <span>Buka Google Maps</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- Compact Editorial Footer (Zero Redundancy) --}}
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 py-12 sm:py-14 space-y-10">
            <div class="flex flex-col md:flex-row md:items-start justify-between gap-10">
                {{-- Brand Lockup --}}
                <div class="space-y-3.5 max-w-xs">
                    <img src="{{ asset('images/brand/cemara-sore-logo-white.png') }}"
                         alt="{{ $setting->shop_name ?? 'Cemara Sore' }}"
                         class="h-12 w-auto object-contain">
                    <p class="text-xs text-[#888888] leading-relaxed">
                        Ruang teduh untuk kopi yang jujur dan obrolan yang tidak perlu terburu-buru.
                    </p>
                </div>

                {{-- Single Clean Contact List (WA, IG, Gmail) --}}
                <div class="space-y-3">
                    <span class="text-[10px] font-heading font-black uppercase tracking-[0.24em] text-[#D8CBB7] block">Kontak</span>
                    <div class="flex flex-col gap-2.5 text-xs">
                        <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-3 text-white/85 hover:text-[#D8CBB7] transition group">
                            <span class="w-8 h-8 rounded-full bg-white/[0.06] border border-[#D8CBB7]/20 group-hover:bg-[#D8CBB7] group-hover:border-[#D8CBB7] text-[#D8CBB7] group-hover:text-[#102F15] flex items-center justify-center shrink-0 transition">
                                <i class="fab fa-whatsapp text-sm"></i>
                            </span>
                            <span class="tracking-wide">{{ $waFormatted }}</span>
                        </a>
                        <a href="{{ $igUrl }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-3 text-white/85 hover:text-[#D8CBB7] transition group">
                            <span class="w-8 h-8 rounded-full bg-white/[0.06] border border-[#D8CBB7]/20 group-hover:bg-[#D8CBB7] group-hover:border-[#D8CBB7] text-[#D8CBB7] group-hover:text-[#102F15] flex items-center justify-center shrink-0 transition">
                                <i class="fab fa-instagram text-sm"></i>
                            </span>
                            <span class="tracking-wide">@cemarasore</span>
                        </a>
                        <a href="mailto:{{ $emailAddress }}"
                           class="inline-flex items-center gap-3 text-white/85 hover:text-[#D8CBB7] transition group">
                            <span class="w-8 h-8 rounded-full bg-white/[0.06] border border-[#D8CBB7]/20 group-hover:bg-[#D8CBB7] group-hover:border-[#D8CBB7] text-[#D8CBB7] group-hover:text-[#102F15] flex items-center justify-center shrink-0 transition">
                                <i class="fas fa-envelope text-xs"></i>
                            </span>
                            <span class="tracking-wide">{{ $emailAddress }}</span>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Clean Bottom Bar --}}
            <div class="pt-7 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-4 text-[10.5px] font-heading uppercase tracking-[0.18em] text-[#777777]">
                <p>&copy; {{ date('Y') }} {{ $setting->shop_name ?? 'Cemara Sore' }}. All Rights Reserved.</p>
                <div class="flex flex-wrap items-center justify-center gap-5 text-[10.5px] font-bold">
                    <a href="#manifesto" class="hover:text-white transition">Cerita</a>
                    <a href="#tasting-salon" class="hover:text-white transition">Andalan</a>
                    <a href="#menu-book" class="hover:text-white transition">Menu</a>
                    <a href="{{ route('customer.member') }}" class="hover:text-[#D8CBB7] transition">Cek Poin</a>
                </div>
            </div>
        </div>
    </footer>

    {{-- ========================================================================= --}}
    {{-- 11. MOBILE FLOATING ORDER BAR (ONLY WHEN SELF-ORDER IS ENABLED)           --}}
    {{-- ========================================================================= --}}
    @if($selfOrderEnabled)
        <div class="sm:hidden fixed bottom-4 left-4 right-4 z-40">
            <div class="bg-[#0A0A0A]/95 backdrop-blur-xl text-white p-2.5 pl-5 rounded-full shadow-2xl border border-[#D8CBB7]/30 flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <span class="text-[9px] text-[#D8CBB7] font-heading font-bold uppercase tracking-[0.22em] block">
                        {{ !empty($tableNumber) ? 'Meja ' . $tableNumber : ($setting->shop_name ?? 'CEMARA SORE') }}
                    </span>
                    <span class="text-xs font-heading font-bold text-white truncate block">Pesan Dari Meja</span>
                </div>
                <a href="{{ route('customer.order', array_filter(['table' => $tableNumber])) }}"
                   class="px-5 py-2.5 rounded-full bg-[#D8CBB7] hover:bg-white text-[#102F15] font-heading font-black text-[10.5px] uppercase tracking-[0.16em] active:scale-95 transition shrink-0 flex items-center gap-1.5">
                    <span>Pesan</span>
                    <i class="fas fa-arrow-right text-[9px]"></i>
                </a>
            </div>
        </div>
    @endif

    {{-- ========================================================================= --}}
    {{-- 12. EDITORIAL QUICK VIEW MODAL (LIVEWIRE)                                 --}}
    {{-- ========================================================================= --}}
    @if($showQuickView && $previewProduct)
        <div class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-0 sm:p-4"
             @keydown.window.escape="$wire.closeQuickView()">

            {{-- Backdrop --}}
            <div class="fixed inset-0 bg-black/75 backdrop-blur-sm transition-opacity cursor-pointer"
                 wire:click="closeQuickView"
                 title="Klik di luar untuk menutup"></div>

            {{-- Modal Card --}}
            <div class="bg-[#F6F2EB] w-full max-w-md rounded-t-3xl sm:rounded-2xl p-6 sm:p-7 shadow-2xl border border-[#102F15]/15 relative max-h-[90vh] overflow-y-auto z-10 animate-pop"
                 wire:click.stop
                 onclick="event.stopPropagation()">

                <div class="w-12 h-1 bg-[#102F15]/20 rounded-full mx-auto mb-5 sm:hidden cursor-pointer"
                     wire:click="closeQuickView"></div>

                <div class="w-full aspect-[4/3] rounded-xl {{ !empty($previewProduct->image) ? 'bg-[#F8F8F8]' : 'bg-[#EAE3D7]' }} overflow-hidden relative mb-5 border border-[#102F15]/10">
                    @if(!empty($previewProduct->image))
                        <img src="{{ asset('storage/' . $previewProduct->image) }}"
                             alt="{{ $previewProduct->name }}"
                             class="w-full h-full object-contain p-2">
                    @else
                        <div class="w-full h-full flex flex-col items-center justify-center gap-2 bg-[#EFE9DF] relative select-none">
                            <div class="absolute inset-3 rounded-lg border border-[#102F15]/10 pointer-events-none"></div>
                            <span class="font-heading font-black text-5xl sm:text-6xl tracking-[0.1em] text-[#102F15]/80">
                                {{ $previewProduct->initials }}
                            </span>
                            <span class="text-[9.5px] font-heading font-bold uppercase tracking-[0.22em] text-[#102F15]/45">
                                Cemara Sore
                            </span>
                        </div>
                    @endif
                    <div class="absolute top-3 left-3 bg-[#102F15] text-[#D8CBB7] text-[9.5px] font-heading font-bold px-3.5 py-1 rounded-full uppercase tracking-[0.18em]">
                        {{ $previewProduct->category?->name ?? 'Menu' }}
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h3 class="font-heading font-black text-xl text-[#102F15] uppercase tracking-tight">
                                {{ $previewProduct->name }}
                            </h3>
                            <span class="text-[10px] font-heading font-bold uppercase tracking-[0.2em] text-[#777777] block mt-0.5">
                                {{ $previewProduct->category?->name }}
                            </span>
                        </div>
                        <span class="font-heading font-black text-lg text-[#102F15] shrink-0">
                            Rp {{ number_format(\App\Services\TaxService::applyDisplayPrice((float) $previewProduct->price, $taxConfig), 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="pt-3 border-t border-[#102F15]/12">
                        <span class="text-[9.5px] font-heading font-bold uppercase tracking-[0.22em] text-[#777777] block mb-1.5">
                            Tentang Menu Ini
                        </span>
                        <p class="text-xs text-[#777777] leading-relaxed">
                            {{ !empty($previewProduct->description) ? $previewProduct->description : ($previewProduct->category?->description ?? 'Menu segar buatan tim bar Cemara Sore.') }}
                        </p>
                    </div>

                    <div class="pt-4 border-t border-[#102F15]/12 flex items-center gap-3">
                        <button type="button"
                                wire:click="closeQuickView"
                                class="{{ $selfOrderEnabled ? 'w-1/3' : 'w-full' }} py-3.5 rounded-full border border-[#102F15]/25 text-[#102F15] hover:bg-white font-heading font-bold text-[11px] uppercase tracking-[0.16em] transition">
                            Tutup
                        </button>
                        @if($selfOrderEnabled)
                            <a href="{{ route('customer.order', array_filter(['table' => $tableNumber, 'select' => $previewProduct->id])) }}"
                               class="w-2/3 py-3.5 rounded-full bg-[#102F15] hover:bg-[#1B4622] active:scale-95 text-white font-heading font-black text-[11px] uppercase tracking-[0.18em] transition flex items-center justify-center gap-2">
                                <span>Pesan Menu Ini</span>
                                <i class="fas fa-arrow-right text-[9px] text-[#D8CBB7]"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif

</div>
