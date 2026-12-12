<div class="min-h-screen bg-[#091A0C] text-white font-body selection:bg-[#D8CBB7] selection:text-[#102F15] flex flex-col relative overflow-x-clip">

    {{-- Atmospheric Background & Paper Grain (Matching Landing Page Hero) --}}
    <div class="fixed inset-0 pointer-events-none z-0">
        <div class="absolute inset-0 bg-gradient-to-b from-[#07150A] via-[#0C2210] to-[#07150A]"></div>
        <div class="absolute -top-32 left-1/2 -translate-x-1/2 w-[720px] h-[420px] bg-[#194320]/35 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-[460px] h-[360px] bg-[#D8CBB7]/[0.06] rounded-full blur-3xl"></div>
        <div class="absolute inset-0 cemara-grain"></div>
    </div>

    {{-- SYMMETRIC LUXURY FLAGSHIP HEADER (IDENTICAL TO LANDING PAGE) --}}
    <header class="sticky top-0 z-40 bg-[#091A0C]/85 backdrop-blur-xl border-b border-white/10 py-4">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 grid grid-cols-2 lg:grid-cols-3 items-center">
            {{-- Left Navigation (Desktop) --}}
            <nav class="hidden lg:flex items-center gap-7 text-[10.5px] font-heading font-bold uppercase tracking-[0.22em] text-white/70">
                <a href="{{ route('customer.landing') }}#manifesto" class="hover:text-[#D8CBB7] transition">Cerita</a>
                <a href="{{ route('customer.landing') }}#tasting-salon" class="hover:text-[#D8CBB7] transition">Andalan</a>
                <a href="{{ route('customer.landing') }}#menu-book" class="hover:text-[#D8CBB7] transition">Menu</a>
                <a href="{{ route('customer.landing') }}#sanctuary" class="hover:text-[#D8CBB7] transition">Ruang</a>
            </nav>

            {{-- Center Official White Brand Lockup --}}
            <div class="flex items-center justify-start lg:justify-center">
                <a href="{{ route('customer.landing') }}" class="flex items-center gap-2.5 group">
                    <img src="{{ asset('images/brand/cemara-sore-logo-white.png') }}"
                         alt="{{ $setting->shop_name ?? 'Cemara Sore' }}"
                         class="h-9 sm:h-10 w-auto object-contain group-hover:opacity-90 transition">
                </a>
            </div>

            {{-- Right Actions --}}
            <div class="flex items-center justify-end gap-3 sm:gap-4">
                <a href="{{ route('customer.landing') }}"
                   class="hidden sm:inline-flex text-[10.5px] font-heading font-bold uppercase tracking-[0.2em] text-white/75 hover:text-[#D8CBB7] transition">
                    Beranda
                </a>
                @if($customer)
                    <button type="button" wire:click="switchAccount"
                        class="px-4 py-2 rounded-full border border-[#D8CBB7]/45 hover:bg-[#D8CBB7] hover:text-[#102F15] text-white font-heading font-bold text-[10px] uppercase tracking-[0.18em] transition cursor-pointer">
                        Ganti Nomor
                    </button>
                @else
                    <a href="{{ route('customer.landing') }}#visit"
                       class="px-4 py-2 rounded-full border border-[#D8CBB7]/45 hover:bg-[#D8CBB7] hover:text-[#102F15] text-white font-heading font-bold text-[10px] uppercase tracking-[0.18em] transition">
                        Lokasi
                    </a>
                @endif
            </div>
        </div>
    </header>

    {{-- MAIN CONTENT --}}
    <main class="relative z-10 flex-1 flex flex-col justify-center items-center py-10 sm:py-14 px-4 sm:px-6 lg:px-10">
        <div class="w-full max-w-md sm:max-w-xl lg:max-w-6xl mx-auto">

            @if($customer)
                @php
                    $pointsBalance = (int) $customer->points_balance;
                    $canSpin = $pointsBalance >= $spinCost && $prizes->count() > 0 && ($setting->point_enabled ?? true);
                    $pointsNeeded = max(0, $spinCost - $pointsBalance);
                    $filledStamps = min($spinCost, $pointsBalance);
                    $displayStampSlots = min(10, max(1, $spinCost));
                    $filledVisualSlots = $spinCost > 0 ? (int) min($displayStampSlots, floor(($filledStamps / $spinCost) * $displayStampSlots)) : 0;
                @endphp

                {{-- EDITORIAL MASTHEAD --}}
                <div class="mb-7 sm:mb-9">
                    <span class="inline-flex items-center gap-2.5 text-[10px] font-heading font-bold uppercase tracking-[0.26em] text-[#D8CBB7] mb-2">
                        <span class="w-5 h-px bg-[#D8CBB7]/70"></span>
                        <span>{{ $setting->shop_name ?? 'Cemara Sore' }} &mdash; Member</span>
                    </span>
                    <h1 class="font-heading font-black text-3xl sm:text-4xl lg:text-[2.6rem] leading-[1.04] tracking-[-0.025em] uppercase">
                        <span class="text-white">Halo,</span>
                        <span class="text-[#D8CBB7]"> {{ $customer->name }}.</span>
                    </h1>
                </div>

                {{-- 2-COLUMN LAYOUT --}}
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">

                    {{-- LEFT COLUMN: DIGITAL MEMBER CARD + SIMPLE GUIDE --}}
                    <div class="lg:col-span-5 space-y-5">
                        <div class="relative rounded-3xl p-6 sm:p-7 bg-gradient-to-br from-[#133819] via-[#102F15] to-[#0A1E0D] border border-[#D8CBB7]/30 shadow-elevated overflow-hidden">
                            <div class="absolute -top-14 -right-14 w-48 h-48 bg-[#D8CBB7]/15 rounded-full blur-2xl pointer-events-none"></div>
                            <div class="absolute -bottom-16 -left-16 w-48 h-48 bg-[#2A6037]/25 rounded-full blur-2xl pointer-events-none"></div>

                            {{-- Card Top --}}
                            <div class="flex items-center justify-between gap-3 relative z-10 mb-6">
                                <img src="{{ asset('images/brand/cemara-sore-logo-white.png') }}" alt="Cemara Sore" class="h-8 w-auto object-contain">
                                <span class="px-3 py-1 rounded-full bg-[#091A0C]/60 border border-[#D8CBB7]/25 text-[10px] font-heading font-bold uppercase tracking-[0.14em] text-[#D8CBB7] shrink-0">
                                    {{ $activeVoucherCount }} Voucher
                                </span>
                            </div>

                            {{-- Points Balance + 10-Stamp Visual --}}
                            <div class="my-4 relative z-10">
                                <span class="text-[10px] font-heading font-bold uppercase tracking-[0.2em] text-white/60 block">Poin Terkumpul</span>
                                <div class="flex items-baseline gap-2.5 mt-1 mb-4">
                                    <span class="text-5xl font-heading font-black text-[#D8CBB7] tracking-tight tabular-nums">{{ number_format($pointsBalance) }}</span>
                                    <span class="text-[11px] font-heading font-bold uppercase tracking-[0.16em] text-white/75">/ {{ $spinCost }} Poin Spin</span>
                                </div>

                                <div class="grid grid-cols-5 gap-2">
                                    @for($slot = 1; $slot <= $displayStampSlots; $slot++)
                                        @php $isFilled = $slot <= $filledVisualSlots; @endphp
                                        <div class="h-8 rounded-xl flex items-center justify-center transition-all {{ $isFilled ? 'bg-[#D8CBB7] text-[#102F15]' : 'bg-white/[0.04] border border-dashed border-[#D8CBB7]/30 text-white/35' }}">
                                            @if($isFilled)
                                                <img src="{{ asset('images/brand/cemara-sore-icon.png') }}" alt="Cemara" class="w-4 h-4 object-contain">
                                            @else
                                                <span class="text-[10px] font-heading font-bold tabular-nums">{{ $slot }}</span>
                                            @endif
                                        </div>
                                    @endfor
                                </div>

                                <p class="text-xs text-white/80 mt-3 leading-relaxed">
                                    @if($pointsNeeded === 0)
                                        Poin kamu sudah penuh — tekan <strong class="text-[#D8CBB7]">SPIN</strong> untuk ambil hadiahmu.
                                    @else
                                        Kurang <strong class="text-[#D8CBB7]">{{ $pointsNeeded }} poin lagi</strong> buat putar Spin Wheel.
                                    @endif
                                </p>
                            </div>

                            {{-- Card Footer --}}
                            <div class="pt-4 border-t border-white/10 flex items-end justify-between gap-3 relative z-10">
                                <div class="truncate">
                                    <span class="text-[9.5px] font-heading font-bold uppercase tracking-[0.18em] text-white/50 block">Nama</span>
                                    <span class="text-sm font-heading font-bold uppercase tracking-[0.08em] text-white block truncate mt-0.5">{{ $customer->name }}</span>
                                </div>
                                <div class="text-right shrink-0">
                                    <span class="text-[9.5px] font-heading font-bold uppercase tracking-[0.18em] text-white/50 block">WhatsApp</span>
                                    <span class="text-xs font-mono font-bold text-[#D8CBB7] tracking-wider block mt-0.5">{{ $customer->phone }}</span>
                                </div>
                            </div>
                        </div>

                        {{-- Cara Main Ringkas --}}
                        <div class="rounded-2xl p-5 bg-[#0D2311]/85 backdrop-blur-md border border-white/10 space-y-2.5">
                            <div class="text-[10px] font-heading font-bold uppercase tracking-[0.2em] text-[#D8CBB7]">
                                Cara Kumpulin &amp; Pakai Hadiah
                            </div>
                            <ul class="space-y-2 text-xs text-white/75 leading-relaxed">
                                <li class="flex items-start gap-2.5">
                                    <span class="w-5 h-5 rounded-full bg-[#D8CBB7]/15 border border-[#D8CBB7]/40 text-[#D8CBB7] text-[10px] font-heading font-black flex items-center justify-center shrink-0 mt-0.5">1</span>
                                    <span>Jajan min. <strong class="text-white">Rp {{ number_format($minSpend, 0, ',', '.') }}</strong> dapat <strong class="text-[#D8CBB7]">+1 Poin</strong> lewat kasir atau scan QR struk.</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <span class="w-5 h-5 rounded-full bg-[#D8CBB7]/15 border border-[#D8CBB7]/40 text-[#D8CBB7] text-[10px] font-heading font-black flex items-center justify-center shrink-0 mt-0.5">2</span>
                                    <span>Setiap <strong class="text-white">{{ $spinCost }} Poin</strong> bisa langsung putar <strong class="text-[#D8CBB7]">Spin Wheel</strong> — pasti dapat voucher.</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <span class="w-5 h-5 rounded-full bg-[#D8CBB7]/15 border border-[#D8CBB7]/40 text-[#D8CBB7] text-[10px] font-heading font-black flex items-center justify-center shrink-0 mt-0.5">3</span>
                                    <span>Tunjukkan kode di tab <strong class="text-white">Voucher</strong> ke kasir saat mampir lagi.</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    {{-- RIGHT COLUMN: TABS (SPIN WHEEL | VOUCHER | RIWAYAT) --}}
                    <div class="lg:col-span-7 rounded-3xl bg-[#0D2311]/90 backdrop-blur-md border border-white/10 shadow-elevated overflow-hidden flex flex-col">
                        {{-- Clean 3-Column Tab Bar (No Scrollbar) --}}
                        <div class="px-3 sm:px-6 pt-3 border-b border-white/10 grid grid-cols-3 gap-1">
                            <button type="button" wire:click="$set('activeTab', 'spin')"
                                class="py-3 px-1 text-center text-[10px] sm:text-[11px] font-heading font-bold uppercase tracking-[0.12em] sm:tracking-[0.16em] border-b-2 transition whitespace-nowrap cursor-pointer {{ $activeTab === 'spin' ? 'border-[#D8CBB7] text-[#D8CBB7]' : 'border-transparent text-white/55 hover:text-white' }}">
                                Spin Wheel
                            </button>
                            <button type="button" wire:click="$set('activeTab', 'vouchers')"
                                class="py-3 px-1 text-center text-[10px] sm:text-[11px] font-heading font-bold uppercase tracking-[0.12em] sm:tracking-[0.16em] border-b-2 transition whitespace-nowrap flex items-center justify-center gap-1.5 cursor-pointer {{ $activeTab === 'vouchers' ? 'border-[#D8CBB7] text-[#D8CBB7]' : 'border-transparent text-white/55 hover:text-white' }}">
                                <span>Voucher</span>
                                @if($activeVoucherCount > 0)
                                    <span class="px-1.5 py-0.5 rounded-full text-[9.5px] font-black bg-[#D8CBB7] text-[#102F15] leading-none">{{ $activeVoucherCount }}</span>
                                @endif
                            </button>
                            <button type="button" wire:click="$set('activeTab', 'history')"
                                class="py-3 px-1 text-center text-[10px] sm:text-[11px] font-heading font-bold uppercase tracking-[0.12em] sm:tracking-[0.16em] border-b-2 transition whitespace-nowrap cursor-pointer {{ $activeTab === 'history' ? 'border-[#D8CBB7] text-[#D8CBB7]' : 'border-transparent text-white/55 hover:text-white' }}">
                                Riwayat
                            </button>
                        </div>

                        {{-- TAB 1: SPIN WHEEL --}}
                        @if($activeTab === 'spin')
                            <div class="p-6 sm:p-8"
                                 x-data="{
                                     spinning: false,
                                     rotation: 0,
                                     wonModal: false,
                                     wonData: null,
                                     errorMsg: '',
                                     codeModal: false,
                                     codeInput: '',
                                     codeError: '',
                                     verifyingCode: false,
                                     expiresAtTs: {{ $spinSessionExpiresAt ? (int) $spinSessionExpiresAt : 'null' }},
                                     remainingSec: 0,
                                     timerId: null,
                                     init() {
                                         this.tickTimer();
                                         this.timerId = setInterval(() => this.tickTimer(), 1000);
                                     },
                                     destroy() {
                                         if (this.timerId) clearInterval(this.timerId);
                                     },
                                     tickTimer() {
                                         if (!this.expiresAtTs) {
                                             this.remainingSec = 0;
                                             return;
                                         }
                                         const diff = Math.floor(this.expiresAtTs - (Date.now() / 1000));
                                         if (diff <= 0) {
                                             this.remainingSec = 0;
                                             this.expiresAtTs = null;
                                         } else {
                                             this.remainingSec = diff;
                                         }
                                     },
                                     formatRemaining() {
                                         const m = Math.floor(this.remainingSec / 60);
                                         const s = this.remainingSec % 60;
                                         return String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
                                     },
                                     openCodeModal() {
                                         this.codeInput = '';
                                         this.codeError = '';
                                         this.codeModal = true;
                                         this.$nextTick(() => this.$refs.spinCodeField?.focus());
                                     },
                                     async submitSpinCode() {
                                         if (this.verifyingCode) return;
                                         const digits = String(this.codeInput || '').replace(/\D/g, '');
                                         if (digits.length !== 6) {
                                             this.codeError = 'Masukkan 6 digit kode spin dari kasir.';
                                             return;
                                         }
                                         this.verifyingCode = true;
                                         this.codeError = '';
                                         try {
                                             const res = await $wire.unlockSpinSession(digits);
                                             if (!res || !res.success) {
                                                 this.codeError = (res && res.message) ? res.message : 'Kode tidak valid.';
                                                 this.verifyingCode = false;
                                                 return;
                                             }
                                             this.expiresAtTs = res.expiresAtTs;
                                             this.tickTimer();
                                             this.codeModal = false;
                                             this.codeInput = '';
                                             this.verifyingCode = false;
                                             // Langsung putar roda begitu sesi berhasil dibuka
                                             this.startSpin();
                                         } catch (e) {
                                             this.codeError = 'Gangguan jaringan. Coba lagi.';
                                             this.verifyingCode = false;
                                         }
                                     },
                                     async startSpin() {
                                         if (this.spinning) return;
                                         this.errorMsg = '';
                                         this.tickTimer();
                                         if (this.remainingSec <= 0) {
                                             this.openCodeModal();
                                             return;
                                         }
                                         this.spinning = true;
                                         try {
                                             const res = await $wire.spin();
                                             if (!res || !res.success) {
                                                 this.spinning = false;
                                                 if (res && res.requiresCode) {
                                                     this.expiresAtTs = null;
                                                     this.remainingSec = 0;
                                                     this.openCodeModal();
                                                     this.codeError = res.message || 'Sesi spin berakhir. Minta kode baru ke kasir.';
                                                     return;
                                                 }
                                                 this.errorMsg = (res && res.message) ? res.message : 'Gagal memutar roda. Coba lagi.';
                                                 return;
                                             }
                                             const slices = Math.max(1, res.totalSlices || 1);
                                             const sliceAngle = 360 / slices;
                                             const targetCenter = (res.prizeIndex * sliceAngle) + (sliceAngle / 2);
                                             const normalizedCurrent = this.rotation % 360;
                                             const desiredMod = (360 - targetCenter) % 360;
                                             const delta = (desiredMod - normalizedCurrent + 360) % 360;
                                             this.rotation = this.rotation + (360 * 6) + delta;

                                             setTimeout(() => {
                                                 this.spinning = false;
                                                 this.wonData = res;
                                                 this.wonModal = true;
                                             }, 4600);
                                         } catch (e) {
                                             this.errorMsg = 'Terjadi gangguan jaringan. Silakan coba lagi.';
                                             this.spinning = false;
                                         }
                                     }
                                 }">

                                @if($prizes->count() > 0)
                                    @php
                                        $sliceCount = $prizes->count();
                                        $sliceAngle = 360 / $sliceCount;
                                        $cx = 160; $cy = 160; $r = 148;
                                    @endphp

                                    <div class="flex flex-col items-center">
                                        {{-- Session Status Indicator --}}
                                        <div class="mb-4">
                                            <div x-show="remainingSec > 0" x-cloak
                                                 class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-500/15 border border-emerald-400/35 text-emerald-200 text-[11px] font-semibold">
                                                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                                <span>Sesi Spin Aktif</span>
                                                <span class="font-mono font-bold text-white tabular-nums" x-text="formatRemaining()"></span>
                                            </div>
                                            @if($canSpin)
                                                <div x-show="remainingSec <= 0"
                                                     class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-white/[0.05] border border-[#D8CBB7]/25 text-[#D8CBB7]/90 text-[11px] font-medium">
                                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                                    <span>Minta kode 6 digit ke kasir untuk memutar</span>
                                                </div>
                                            @endif
                                        </div>

                                        <div class="relative w-[290px] h-[290px] sm:w-[330px] sm:h-[330px] flex items-center justify-center">
                                            <div class="absolute inset-4 rounded-full bg-[#D8CBB7]/10 blur-xl pointer-events-none"></div>

                                            {{-- Top Pointer --}}
                                            <div class="absolute -top-2.5 left-1/2 -translate-x-1/2 z-20 drop-shadow-lg">
                                                <svg width="28" height="32" viewBox="0 0 28 32" fill="none">
                                                    <path d="M14 30L2 6C2 3.79 3.79 2 6 2H22C24.21 2 26 3.79 26 6L14 30Z" fill="#D8CBB7" stroke="#091A0C" stroke-width="2.5"/>
                                                </svg>
                                            </div>

                                            {{-- Rotating SVG Wheel --}}
                                            <svg viewBox="0 0 320 320" class="w-full h-full drop-shadow-2xl relative z-10"
                                                 :style="'transform: rotate(' + rotation + 'deg); transition: transform 4.5s cubic-bezier(0.15, 0.72, 0.12, 0.99);'">
                                                <circle cx="160" cy="160" r="156" fill="#091A0C" stroke="#D8CBB7" stroke-width="5"/>

                                                @foreach($prizes as $idx => $prize)
                                                    @php
                                                        $startDeg = ($idx * $sliceAngle) - 90;
                                                        $endDeg = (($idx + 1) * $sliceAngle) - 90;
                                                        $startRad = deg2rad($startDeg);
                                                        $endRad = deg2rad($endDeg);
                                                        $x1 = $cx + $r * cos($startRad);
                                                        $y1 = $cy + $r * sin($startRad);
                                                        $x2 = $cx + $r * cos($endRad);
                                                        $y2 = $cy + $r * sin($endRad);
                                                        $largeArc = $sliceAngle > 180 ? 1 : 0;

                                                        $midDeg = $startDeg + ($sliceAngle / 2);
                                                        $midRad = deg2rad($midDeg);
                                                        $tx = $cx + ($r * 0.62) * cos($midRad);
                                                        $ty = $cy + ($r * 0.62) * sin($midRad);

                                                        $hex = ltrim($prize->color ?: '#102F15', '#');
                                                        $isLightSlice = in_array(strtoupper($hex), ['D8CBB7', 'F4F1EA', 'E7DEC8', 'D6C7B2'], true);
                                                        $textColor = $isLightSlice ? '#102F15' : '#FFFFFF';
                                                        $cleanWheelName = str_replace(['Potongan Rp ', 'Gratis '], ['Rp ', 'Free '], $prize->name);
                                                        $shortLabel = \Illuminate\Support\Str::limit($cleanWheelName, 17, '');
                                                    @endphp
                                                    @if($sliceCount === 1)
                                                        <circle cx="160" cy="160" r="148" fill="{{ $prize->color ?: '#102F15' }}"/>
                                                    @else
                                                        <path d="M {{ $cx }} {{ $cy }} L {{ round($x1, 2) }} {{ round($y1, 2) }} A {{ $r }} {{ $r }} 0 {{ $largeArc }} 1 {{ round($x2, 2) }} {{ round($y2, 2) }} Z"
                                                              fill="{{ $prize->color ?: '#102F15' }}" stroke="#091A0C" stroke-width="1.8"/>
                                                    @endif
                                                    <text x="{{ round($tx, 2) }}" y="{{ round($ty, 2) }}"
                                                          fill="{{ $textColor }}"
                                                          font-size="10"
                                                          font-weight="700"
                                                          text-anchor="middle"
                                                          dominant-baseline="middle"
                                                          transform="rotate({{ round($midDeg, 2) }}, {{ round($tx, 2) }}, {{ round($ty, 2) }})">
                                                        {{ $shortLabel }}
                                                    </text>
                                                @endforeach
                                            </svg>

                                            {{-- Clickable Center SPIN Hub Button --}}
                                            <button type="button"
                                                    @click="startSpin()"
                                                    :disabled="spinning || {{ $canSpin ? 'false' : 'true' }}"
                                                    aria-label="Putar Spin Wheel"
                                                    class="absolute z-20 w-[72px] h-[72px] sm:w-[78px] sm:h-[78px] rounded-full border-[4px] border-[#091A0C] flex flex-col items-center justify-center transition-all duration-200 {{ $canSpin ? 'bg-[#D8CBB7] hover:bg-white hover:scale-105 active:scale-95 text-[#102F15] shadow-[0_0_24px_rgba(216,203,183,0.45)] cursor-pointer' : 'bg-[#1C3821] text-white/50 cursor-not-allowed' }} disabled:hover:scale-100">
                                                <span x-show="!spinning" class="font-heading font-black text-xs sm:text-[13px] tracking-[0.14em] leading-none">SPIN</span>
                                                <span x-show="!spinning" class="text-[9px] font-bold tracking-wider opacity-75 mt-0.5 leading-none">{{ $spinCost }} PT</span>
                                                <svg x-show="spinning" x-cloak class="animate-spin h-5 w-5 text-[#102F15]" fill="none" viewBox="0 0 24 24">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                                                </svg>
                                            </button>
                                        </div>

                                        <div x-show="errorMsg" x-cloak class="mt-4 w-full max-w-sm px-4 py-2.5 rounded-xl bg-rose-500/15 border border-rose-400/30 text-rose-200 text-xs font-medium text-center" x-text="errorMsg"></div>
                                        @if($spinError)
                                            <div class="mt-4 w-full max-w-sm px-4 py-2.5 rounded-xl bg-rose-500/15 border border-rose-400/30 text-rose-200 text-xs font-medium text-center">{{ $spinError }}</div>
                                        @endif

                                        <p class="text-[11px] text-white/55 text-center mt-5">
                                            @if(!($setting->point_enabled ?? true))
                                                <span class="text-amber-300 font-semibold">Program Loyalty &amp; Spin Wheel sedang dinonaktifkan sementara oleh kafe.</span>
                                            @elseif($canSpin)
                                                Tekan <strong class="text-[#D8CBB7]">SPIN</strong> di tengah roda &middot; 100% pasti dapat hadiah voucher ({{ \App\Services\LoyaltyService::getVoucherExpiryDays($setting) }} hari)
                                            @else
                                                Butuh <strong class="text-[#D8CBB7]">{{ $pointsNeeded }} poin lagi</strong> buat putar roda &middot; 100% pasti dapat hadiah
                                            @endif
                                        </p>
                                    </div>

                                    {{-- PRIZE REVEAL MODAL (Teleported to body so it covers full screen cleanly) --}}
                                    <template x-teleport="body">
                                        <div x-show="wonModal" x-cloak
                                             @keydown.window.escape="wonModal = false"
                                             class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/75 backdrop-blur-sm">
                                            <div @click.outside="wonModal = false"
                                                 class="bg-[#0F2713] text-white rounded-3xl max-w-sm w-full p-6 sm:p-7 text-center shadow-2xl border border-[#D8CBB7]/30 space-y-5">
                                                <div class="w-16 h-16 mx-auto rounded-2xl bg-[#D8CBB7] p-3 flex items-center justify-center shadow-glow">
                                                    <img src="{{ asset('images/brand/cemara-sore-icon.png') }}" alt="Cemara Sore" class="w-full h-full object-contain">
                                                </div>
                                                <div>
                                                    <span class="text-[10px] font-heading font-bold uppercase tracking-[0.24em] text-[#D8CBB7]">Selamat! Kamu Dapat</span>
                                                    <h3 class="text-xl font-heading font-black uppercase tracking-tight text-white mt-1.5" x-text="wonData?.prizeName"></h3>
                                                </div>

                                                <div class="p-4 rounded-2xl bg-[#091A0C] border border-dashed border-[#D8CBB7]/45">
                                                    <span class="text-[10px] font-heading uppercase tracking-[0.2em] text-white/50 font-bold block">Kode Voucher</span>
                                                    <div class="text-2xl font-mono font-black tracking-widest text-[#D8CBB7] mt-1" x-text="wonData?.voucherCode"></div>
                                                    <span class="text-[11px] text-white/60 block mt-1">Berlaku s/d <strong class="text-white" x-text="wonData?.expiresAt"></strong></span>
                                                </div>

                                                <div class="flex gap-2.5 pt-1">
                                                    <button type="button" @click="wonModal = false; $wire.set('activeTab', 'vouchers')"
                                                        class="flex-1 py-3 px-4 rounded-full bg-[#D8CBB7] hover:bg-white text-[#102F15] font-heading font-black text-[10.5px] uppercase tracking-[0.16em] cursor-pointer transition">
                                                        Lihat Voucher
                                                    </button>
                                                    <button type="button" @click="wonModal = false"
                                                        class="py-3 px-5 rounded-full border border-white/20 text-white/80 hover:bg-white/10 font-heading font-bold text-[10.5px] uppercase tracking-[0.16em] cursor-pointer transition">
                                                        Tutup
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </template>

                                    {{-- 6-DIGIT CASHIER SPIN CODE MODAL --}}
                                    <template x-teleport="body">
                                        <div x-show="codeModal" x-cloak
                                             @keydown.window.escape="codeModal = false"
                                             class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/75 backdrop-blur-sm">
                                            <div @click.outside="codeModal = false"
                                                 class="bg-[#0F2713] text-white rounded-3xl max-w-sm w-full p-6 sm:p-7 text-center shadow-2xl border border-[#D8CBB7]/30 space-y-5">
                                                <div class="w-12 h-12 mx-auto rounded-2xl bg-[#D8CBB7]/15 border border-[#D8CBB7]/30 flex items-center justify-center text-[#D8CBB7]">
                                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <rect x="3" y="11" width="18" height="11" rx="2"/>
                                                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                                    </svg>
                                                </div>
                                                <div>
                                                    <span class="text-[10px] font-heading font-bold uppercase tracking-[0.22em] text-[#D8CBB7]">Verifikasi Kasir</span>
                                                    <h3 class="text-lg font-heading font-black uppercase tracking-tight text-white mt-1">Masukkan Kode Spin</h3>
                                                    <p class="text-xs text-white/65 mt-1.5 leading-relaxed">
                                                        Minta <strong class="text-[#D8CBB7]">kode 6 digit</strong> ke kasir. Setelah terbuka, sesi spin aktif selama <strong class="text-white">5 menit</strong>.
                                                    </p>
                                                </div>

                                                <form @submit.prevent="submitSpinCode()" class="space-y-3.5">
                                                    <input type="text"
                                                           x-ref="spinCodeField"
                                                           x-model="codeInput"
                                                           @input="codeInput = codeInput.replace(/\D/g, '').slice(0, 6)"
                                                           inputmode="numeric"
                                                           autocomplete="one-time-code"
                                                           maxlength="6"
                                                           placeholder="000000"
                                                           class="w-full px-4 py-3.5 rounded-2xl bg-[#091A0C] border border-[#D8CBB7]/40 text-center font-mono font-black text-2xl tracking-[0.35em] text-[#D8CBB7] placeholder:text-white/20 focus:outline-none focus:border-[#D8CBB7]">

                                                    <div x-show="codeError" x-cloak class="px-3.5 py-2 rounded-xl bg-rose-500/15 border border-rose-400/30 text-rose-200 text-xs font-medium" x-text="codeError"></div>

                                                    <div class="flex gap-2.5 pt-1">
                                                        <button type="button" @click="codeModal = false"
                                                                class="py-3 px-4 rounded-full border border-white/20 text-white/80 hover:bg-white/10 font-heading font-bold text-[10.5px] uppercase tracking-[0.16em] cursor-pointer transition">
                                                            Batal
                                                        </button>
                                                        <button type="submit" :disabled="verifyingCode"
                                                                class="flex-1 py-3 px-4 rounded-full bg-[#D8CBB7] hover:bg-white text-[#102F15] font-heading font-black text-[10.5px] uppercase tracking-[0.16em] cursor-pointer transition disabled:opacity-60">
                                                            <span x-show="!verifyingCode">Buka &amp; Putar</span>
                                                            <span x-show="verifyingCode" x-cloak>Memverifikasi...</span>
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </template>
                                @else
                                    <div class="py-14 text-center text-xs text-white/50">
                                        Hadiah Spin Wheel sedang disiapkan oleh kafe.
                                    </div>
                                @endif
                            </div>

                        {{-- TAB 2: VOUCHER SAYA --}}
                        @elseif($activeTab === 'vouchers')
                            <div class="p-4 sm:p-6 space-y-2.5 max-h-[440px] overflow-y-auto">
                                @forelse($vouchers as $v)
                                    @php $effStatus = $v->effective_status; @endphp
                                    <div class="rounded-2xl border px-4 py-3.5 transition {{ $effStatus === 'active' ? 'border-[#D8CBB7]/30 bg-[#123117]/80' : 'border-white/10 bg-white/[0.03] opacity-55' }}">
                                        <div class="flex items-center justify-between gap-3">
                                            <div class="min-w-0 flex-1">
                                                <div class="flex items-center gap-2 flex-nowrap">
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[9px] font-heading font-bold uppercase tracking-[0.14em] shrink-0 {{ $effStatus === 'active' ? 'bg-[#D8CBB7] text-[#102F15]' : ($effStatus === 'used' ? 'bg-white/10 text-white/70' : 'bg-rose-500/20 text-rose-300') }}">
                                                        {{ $effStatus === 'active' ? 'Aktif' : ($effStatus === 'used' ? 'Terpakai' : 'Expired') }}
                                                    </span>
                                                    <span class="text-[11px] text-white/55 tabular-nums whitespace-nowrap truncate">
                                                        @if($effStatus === 'active')
                                                            s/d {{ $v->expires_at?->format('d M Y') ?? '-' }}
                                                        @elseif($effStatus === 'used')
                                                            {{ $v->used_at?->format('d M Y, H:i') }}
                                                        @else
                                                            {{ $v->expires_at?->format('d M Y') }}
                                                        @endif
                                                    </span>
                                                </div>
                                                <h4 class="text-sm font-heading font-bold text-white mt-1.5 truncate">{{ $v->title }}</h4>
                                            </div>

                                            @if($effStatus === 'active')
                                                <button type="button"
                                                    x-data="{ copied: false }"
                                                    @click="navigator.clipboard?.writeText('{{ $v->code }}'); copied = true; setTimeout(() => copied = false, 1400);"
                                                    title="Klik untuk salin kode"
                                                    class="w-[104px] py-2 rounded-xl bg-[#091A0C] hover:bg-[#061208] border border-dashed border-[#D8CBB7]/50 font-mono font-black text-xs tracking-widest text-[#D8CBB7] text-center transition shrink-0 cursor-pointer">
                                                    <span x-show="!copied">{{ $v->code }}</span>
                                                    <span x-show="copied" x-cloak class="text-emerald-300 text-[11px] font-sans font-bold tracking-normal">Tersalin!</span>
                                                </button>
                                            @else
                                                <div class="w-[104px] py-2 rounded-xl bg-[#091A0C]/60 border border-dashed border-white/15 font-mono font-bold text-xs tracking-widest text-white/45 text-center shrink-0">
                                                    {{ $v->code }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @empty
                                    <div class="py-14 text-center text-white/50 text-xs space-y-2">
                                        <div class="text-sm font-heading font-bold uppercase tracking-[0.14em] text-white/75">Belum Ada Voucher</div>
                                        <p>Kumpulkan {{ $spinCost }} poin lalu putar Spin Wheel untuk mendapatkan voucher hadiah.</p>
                                    </div>
                                @endforelse
                            </div>

                        {{-- TAB 3: RIWAYAT POIN --}}
                        @else
                            <div class="p-5 sm:p-7">
                                @if(count($histories) > 0)
                                    <div class="divide-y divide-white/10 max-h-[420px] overflow-y-auto pr-1">
                                        @foreach($histories as $h)
                                            <div class="py-3.5 flex justify-between items-center text-xs sm:text-sm first:pt-0 last:pb-0">
                                                <div class="pr-3">
                                                    <p class="font-semibold text-white">{{ $h->description ?: ($h->type === 'earn' ? 'Poin Belanja Masuk' : 'Penukaran Spin Wheel') }}</p>
                                                    <p class="text-[11px] text-white/50 mt-0.5 flex items-center gap-1.5">
                                                        <span>{{ $h->created_at->format('d M Y, H:i') }}</span>
                                                        @if($h->transaction)
                                                            <span class="text-white/25">&middot;</span>
                                                            <span class="font-mono text-[10px] text-[#D8CBB7]/80">{{ $h->transaction->invoice_number }}</span>
                                                        @endif
                                                    </p>
                                                </div>
                                                <div class="text-right shrink-0">
                                                    <span class="font-heading font-black text-sm block tabular-nums {{ $h->points > 0 ? 'text-emerald-300' : 'text-[#D8CBB7]' }}">
                                                        {{ $h->points > 0 ? '+' . $h->points : $h->points }} Poin
                                                    </span>
                                                    <span class="text-[10px] text-white/45 block">Saldo: {{ $h->balance_after }} pt</span>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="py-14 text-center text-white/50 text-xs">
                                        Belum ada riwayat poin untuk nomor ini.
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>

            @else
                {{-- SIMPLE CLEAN CENTERED ENTRY (WARM COPYWRITING + AUTO-FORMATTED WHATSAPP INPUT) --}}
                <div class="max-w-md mx-auto">
                    <div class="text-center mb-7">
                        <span class="inline-flex items-center gap-2.5 text-[10px] font-heading font-bold uppercase tracking-[0.26em] text-[#D8CBB7] mb-3">
                            <span class="w-5 h-px bg-[#D8CBB7]/70"></span>
                            <span>Cemara Sore &mdash; Loyalty Club</span>
                            <span class="w-5 h-px bg-[#D8CBB7]/70"></span>
                        </span>
                        <h1 class="font-heading font-black text-3xl sm:text-4xl leading-[1.04] tracking-[-0.025em] uppercase">
                            <span class="block text-white">Singgah Lagi,</span>
                            <span class="block text-[#D8CBB7]">Pastikan kamu dapet hadiah lagi.</span>
                        </h1>
                        <p class="text-xs sm:text-sm text-white/70 mt-3 leading-relaxed">
                            Masukkan nomor WhatsApp yang kamu gunakan saat belanja atau klaim struk untuk cek poin &amp; putar Spin Wheel.
                        </p>
                    </div>

                    <div class="rounded-3xl p-6 sm:p-8 bg-[#0D2311]/90 backdrop-blur-xl border border-[#D8CBB7]/20 shadow-elevated space-y-5 relative overflow-hidden">
                        <div wire:loading wire:target="checkPoints" class="absolute inset-x-0 top-0 h-1 bg-[#D8CBB7] animate-pulse"></div>

                        <form wire:submit.prevent="checkPoints" class="space-y-4">
                            <div x-data="{
                                display: '',
                                formatWa(val) {
                                    let digits = String(val ?? '').replace(/\D/g, '').slice(0, 15);
                                    let parts = digits.match(/.{1,4}/g) || [];
                                    this.display = parts.join('-');
                                    $wire.set('phone', digits, false);
                                },
                                init() {
                                    let initial = String($wire.phone ?? '').replace(/\D/g, '');
                                    if (initial) {
                                        this.display = (initial.match(/.{1,4}/g) || []).join('-');
                                    }
                                }
                            }">
                                <label class="block text-[10.5px] font-heading font-bold uppercase tracking-[0.18em] text-[#D8CBB7] mb-2">
                                    Nomor WhatsApp
                                </label>
                                <input type="tel"
                                    x-model="display"
                                    @input="formatWa($event.target.value)"
                                    placeholder="0812-3456-7890"
                                    inputmode="numeric"
                                    autocomplete="tel"
                                    class="w-full px-4 py-3.5 text-sm font-mono font-semibold tracking-wider rounded-2xl border border-white/15 bg-[#091A0C]/80 text-white placeholder:text-white/30 focus:outline-none focus:border-[#D8CBB7] focus:ring-4 focus:ring-[#D8CBB7]/15 transition">
                                @error('phone') <span class="text-rose-300 text-xs mt-1.5 block">{{ $message }}</span> @enderror
                            </div>

                            <button type="submit" wire:loading.attr="disabled" wire:target="checkPoints"
                                class="w-full py-3.5 px-6 rounded-full bg-[#D8CBB7] hover:bg-white active:scale-[0.98] text-[#102F15] font-heading font-black text-[11px] uppercase tracking-[0.2em] transition shadow-glow cursor-pointer">
                                <span wire:loading.remove wire:target="checkPoints">Lanjut &rarr;</span>
                                <span wire:loading wire:target="checkPoints">Memeriksa...</span>
                            </button>
                        </form>

                        {{-- Jika nomor belum terdaftar: wajib belanja dulu (via kasir atau scan QR struk) --}}
                        @if($searched && !$customer)
                            <div class="pt-5 border-t border-white/10 space-y-3.5">
                                <div class="p-4 rounded-2xl bg-[#14361A]/80 border border-[#D8CBB7]/25 space-y-1.5 text-left">
                                    <div class="text-xs font-heading font-bold uppercase tracking-[0.14em] text-[#D8CBB7]">
                                        Nomor Belum Terdaftar
                                    </div>
                                    <p class="text-xs text-white/80 leading-relaxed">
                                        Untuk jadi member, lakukan transaksi di <strong class="text-white">{{ $setting->shop_name ?? 'Cemara Sore' }}</strong> (min. Rp {{ number_format($minSpend, 0, ',', '.') }}) lalu sebutkan nomor WhatsApp kamu ke kasir atau <strong class="text-[#D8CBB7]">scan QR di bagian bawah struk</strong>.
                                    </p>
                                </div>

                                <a href="{{ route('customer.claim') }}"
                                    class="w-full py-3 px-6 rounded-full border border-[#D8CBB7]/50 hover:bg-[#D8CBB7] hover:text-[#102F15] text-[#D8CBB7] font-heading font-bold text-[10.5px] uppercase tracking-[0.18em] transition flex items-center justify-center gap-2">
                                    <span>Cara Klaim QR Struk &rarr;</span>
                                </a>
                            </div>
                        @endif
                    </div>

                    {{-- 3 Simple Highlight Chips --}}
                    <div class="mt-5 grid grid-cols-3 gap-2.5 text-center">
                        <div class="p-3 rounded-2xl bg-[#0D2311]/70 border border-white/10">
                            <div class="text-sm font-heading font-black text-[#D8CBB7]">+1 Poin</div>
                            <div class="text-[10px] text-white/55 mt-0.5">Tiap Jajan</div>
                        </div>
                        <div class="p-3 rounded-2xl bg-[#0D2311]/70 border border-white/10">
                            <div class="text-sm font-heading font-black text-[#D8CBB7]">{{ $spinCost }} Poin</div>
                            <div class="text-[10px] text-white/55 mt-0.5">1x Putar Spin</div>
                        </div>
                        <div class="p-3 rounded-2xl bg-[#0D2311]/70 border border-white/10">
                            <div class="text-sm font-heading font-black text-[#D8CBB7]">100%</div>
                            <div class="text-[10px] text-white/55 mt-0.5">Pasti Hadiah</div>
                        </div>
                    </div>

                    <div class="mt-5 text-center">
                        <a href="{{ route('customer.claim') }}" class="text-xs text-white/60 hover:text-[#D8CBB7] transition">
                            Punya struk hari ini? <span class="underline underline-offset-4 text-[#D8CBB7]">Klaim poin di sini</span>
                        </a>
                    </div>
                </div>
            @endif

        </div>
    </main>

    {{-- WARM SAND MARQUEE STRIP --}}
    <div class="relative z-10 bg-[#D8CBB7] text-[#102F15] py-2.5 overflow-hidden border-t border-[#102F15]/10">
        <div class="cemara-marquee-track font-heading font-black text-[10px] uppercase tracking-[0.26em] flex items-center gap-8">
            @for($i = 0; $i < 8; $i++)
                <span>CEMARA SORE LOYALTY</span>
                <span class="opacity-40">&bull;</span>
                <span>KUMPULKAN POIN</span>
                <span class="opacity-40">&bull;</span>
                <span>PUTAR SPIN WHEEL</span>
                <span class="opacity-40">&bull;</span>
                <span>100% PASTI HADIAH</span>
                <span class="opacity-40">&bull;</span>
            @endfor
        </div>
    </div>
</div>
