<div class="min-h-screen bg-[#091A0C] text-white font-body selection:bg-[#D8CBB7] selection:text-[#102F15] flex flex-col relative overflow-x-clip">

    {{-- Atmospheric Background & Paper Grain (Identical to Member & Landing Page) --}}
    <div class="fixed inset-0 pointer-events-none z-0">
        <div class="absolute inset-0 bg-gradient-to-b from-[#07150A] via-[#0C2210] to-[#07150A]"></div>
        <div class="absolute -top-32 left-1/2 -translate-x-1/2 w-[720px] h-[420px] bg-[#194320]/35 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-[460px] h-[360px] bg-[#D8CBB7]/[0.06] rounded-full blur-3xl"></div>
        <div class="absolute inset-0 cemara-grain"></div>
    </div>

    {{-- SYMMETRIC LUXURY FLAGSHIP HEADER --}}
    <header class="sticky top-0 z-40 bg-[#091A0C]/85 backdrop-blur-xl border-b border-white/10 py-4">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 grid grid-cols-2 lg:grid-cols-3 items-center">
            <nav class="hidden lg:flex items-center gap-7 text-[10.5px] font-heading font-bold uppercase tracking-[0.22em] text-white/70">
                <a href="{{ route('customer.landing') }}#manifesto" class="hover:text-[#D8CBB7] transition">Cerita</a>
                <a href="{{ route('customer.landing') }}#tasting-salon" class="hover:text-[#D8CBB7] transition">Andalan</a>
                <a href="{{ route('customer.landing') }}#menu-book" class="hover:text-[#D8CBB7] transition">Menu</a>
                <a href="{{ route('customer.landing') }}#sanctuary" class="hover:text-[#D8CBB7] transition">Ruang</a>
            </nav>

            <div class="flex items-center justify-start lg:justify-center">
                <a href="{{ route('customer.landing') }}" class="flex items-center gap-2.5 group">
                    <img src="{{ asset('images/brand/cemara-sore-logo-white.png') }}"
                         alt="{{ $setting->shop_name ?? 'Cemara Sore' }}"
                         class="h-9 sm:h-10 w-auto object-contain group-hover:opacity-90 transition">
                </a>
            </div>

            <div class="flex items-center justify-end gap-3 sm:gap-4">
                <a href="{{ route('customer.landing') }}"
                   class="hidden sm:inline-flex text-[10.5px] font-heading font-bold uppercase tracking-[0.2em] text-white/75 hover:text-[#D8CBB7] transition">
                    Beranda
                </a>
                <a href="{{ route('customer.member') }}"
                   class="px-4 py-2 rounded-full border border-[#D8CBB7]/45 hover:bg-[#D8CBB7] hover:text-[#102F15] text-white font-heading font-bold text-[10px] uppercase tracking-[0.18em] transition">
                    Member
                </a>
            </div>
        </div>
    </header>

    {{-- MAIN CONTENT --}}
    <main class="relative z-10 flex-1 flex flex-col justify-center items-center py-10 sm:py-14 px-4 sm:px-6">
        <div class="w-full max-w-md mx-auto">

            @if($isClaimed && $successData)
                @php
                    $isNewMember = !empty($successData['is_new_customer'])
                        || ($successData['balance_now'] == $successData['points_earned'])
                        || ($successData['customer']->pointHistories()->count() <= 1);
                    $displayName = !empty($successData['customer']->name) && $successData['customer']->name !== 'Pelanggan'
                        ? $successData['customer']->name
                        : 'Kak';
                    $spinCost = \App\Services\LoyaltyService::getSpinCostPoints($setting);
                @endphp

                <div class="text-center mb-6">
                    <span class="inline-flex items-center gap-2 text-[10px] font-heading font-bold uppercase tracking-[0.26em] text-[#D8CBB7] mb-2.5">
                        <span class="w-5 h-px bg-[#D8CBB7]/70"></span>
                        <span>{{ $isNewMember ? 'Selamat Bergabung' : 'Klaim Berhasil' }}</span>
                        <span class="w-5 h-px bg-[#D8CBB7]/70"></span>
                    </span>
                    <h1 class="font-heading font-black text-3xl sm:text-4xl leading-[1.04] tracking-[-0.025em] uppercase">
                        <span class="block text-white">{{ $isNewMember ? 'Resmi Jadi' : 'Poin Berhasil' }}</span>
                        <span class="block text-[#D8CBB7]">{{ $isNewMember ? 'Member Baru.' : 'Ditambahkan.' }}</span>
                    </h1>
                    <p class="text-xs sm:text-sm text-white/70 mt-2.5 leading-relaxed">
                        Halo <strong class="text-white">{{ $displayName }}</strong>, poin dari struk ini sudah masuk ke saldo member kamu.
                    </p>
                </div>

                <div class="rounded-3xl p-6 sm:p-7 bg-[#0D2311]/90 backdrop-blur-xl border border-[#D8CBB7]/25 shadow-elevated space-y-5">
                    <div class="p-5 rounded-2xl bg-[#091A0C] border border-dashed border-[#D8CBB7]/40 text-center">
                        <span class="text-[10px] font-heading font-bold uppercase tracking-[0.2em] text-white/55 block">Poin Masuk</span>
                        <div class="text-4xl font-heading font-black text-[#D8CBB7] tracking-tight mt-1 tabular-nums">
                            +{{ $successData['points_earned'] }} Poin
                        </div>
                        <div class="mt-3.5 pt-3 border-t border-dashed border-white/15 flex justify-between items-center text-xs">
                            <span class="text-white/60">Total Saldo Kamu</span>
                            <span class="font-heading font-black text-white tabular-nums">{{ number_format($successData['balance_now']) }} / {{ $spinCost }} Poin Spin</span>
                        </div>
                    </div>

                    <p class="text-xs text-white/65 leading-relaxed text-center">
                        Kumpulkan {{ $spinCost }} poin untuk putar <strong class="text-[#D8CBB7]">Spin Wheel</strong> berhadiah voucher 100% tanpa zonk.
                    </p>

                    <div class="space-y-2.5 pt-1">
                        <a href="{{ route('customer.member') }}?phone={{ $successData['customer']->phone }}"
                           class="w-full py-3.5 px-6 rounded-full bg-[#D8CBB7] hover:bg-white text-[#102F15] font-heading font-black text-[11px] uppercase tracking-[0.18em] transition flex items-center justify-center gap-2 shadow-glow">
                            <span>Buka Kartu Member &amp; Spin &rarr;</span>
                        </a>
                        <a href="{{ route('customer.landing') }}"
                           class="block text-center py-2 text-xs text-white/55 hover:text-[#D8CBB7] transition">
                            Kembali ke Beranda
                        </a>
                    </div>
                </div>

            @elseif($errorMessage)
                @php
                    $isAlreadyClaimed = str_contains($errorMessage, 'sudah pernah diklaim');
                    $isExpired = str_contains($errorMessage, 'kedaluwarsa');
                @endphp

                <div class="text-center mb-6">
                    <span class="inline-flex items-center gap-2 text-[10px] font-heading font-bold uppercase tracking-[0.26em] text-[#D8CBB7] mb-2.5">
                        <span class="w-5 h-px bg-[#D8CBB7]/70"></span>
                        <span>Status Struk</span>
                        <span class="w-5 h-px bg-[#D8CBB7]/70"></span>
                    </span>
                    <h1 class="font-heading font-black text-3xl leading-[1.04] tracking-[-0.025em] uppercase">
                        @if($isAlreadyClaimed)
                            <span class="text-white">Struk Sudah </span><span class="text-[#D8CBB7]">Diklaim.</span>
                        @elseif($isExpired)
                            <span class="text-white">Waktu Klaim </span><span class="text-[#D8CBB7]">Berakhir.</span>
                        @else
                            <span class="text-white">Struk Tidak </span><span class="text-[#D8CBB7]">Ditemukan.</span>
                        @endif
                    </h1>
                </div>

                <div class="rounded-3xl p-6 sm:p-7 bg-[#0D2311]/90 backdrop-blur-xl border border-[#D8CBB7]/20 shadow-elevated space-y-5">
                    <div class="p-4 rounded-2xl bg-[#091A0C] border border-white/10 text-center space-y-2.5">
                        <p class="text-xs sm:text-sm text-white/80 leading-relaxed">{{ $errorMessage }}</p>
                        @if($transaction)
                            <div class="pt-2.5 border-t border-dashed border-white/15 flex justify-between items-center text-xs">
                                <span class="text-white/50">No. Nota</span>
                                <span class="font-mono font-bold text-[#D8CBB7]">{{ $transaction->invoice_number }}</span>
                            </div>
                        @endif
                    </div>

                    <div class="space-y-2.5">
                        <a href="{{ route('customer.member') }}"
                           class="w-full py-3.5 px-6 rounded-full bg-[#D8CBB7] hover:bg-white text-[#102F15] font-heading font-black text-[11px] uppercase tracking-[0.18em] transition flex items-center justify-center">
                            Cek Saldo Member &rarr;
                        </a>
                        <a href="{{ route('customer.claim') }}"
                           class="block text-center py-2 text-xs text-white/60 hover:text-[#D8CBB7] transition">
                            Coba Kode Struk Lain
                        </a>
                    </div>
                </div>

            @elseif($transaction)
                {{-- READY TO CLAIM FORM --}}
                <div class="text-center mb-6">
                    <span class="inline-flex items-center gap-2 text-[10px] font-heading font-bold uppercase tracking-[0.26em] text-[#D8CBB7] mb-2.5">
                        <span class="w-5 h-px bg-[#D8CBB7]/70"></span>
                        <span>Klaim Poin Struk</span>
                        <span class="w-5 h-px bg-[#D8CBB7]/70"></span>
                    </span>
                    <h1 class="font-heading font-black text-3xl sm:text-4xl leading-[1.04] tracking-[-0.025em] uppercase">
                        <span class="block text-white">Simpan Poin</span>
                        <span class="block text-[#D8CBB7]">Belanja Kamu.</span>
                    </h1>
                    <p class="text-xs sm:text-sm text-white/70 mt-2.5 leading-relaxed">
                        Masukkan nomor WhatsApp &amp; nama panggilan untuk langsung menyimpan poin dari struk ini.
                    </p>
                </div>

                <div class="rounded-3xl p-6 sm:p-7 bg-[#0D2311]/90 backdrop-blur-xl border border-[#D8CBB7]/20 shadow-elevated space-y-5 relative overflow-hidden">
                    <div wire:loading wire:target="submitClaim" class="absolute inset-x-0 top-0 h-1 bg-[#D8CBB7] animate-pulse"></div>

                    {{-- Receipt Summary Box --}}
                    <div class="p-4 rounded-2xl bg-[#091A0C] border border-white/10 space-y-2 text-xs">
                        <div class="flex justify-between items-center pb-2 border-b border-white/10">
                            <span class="text-white/55">No. Nota</span>
                            <span class="font-mono font-bold text-[#D8CBB7]">{{ $transaction->invoice_number }}</span>
                        </div>
                        <div class="flex justify-between items-center pb-2 border-b border-white/10">
                            <span class="text-white/55">Total Belanja</span>
                            <span class="font-bold text-white tabular-nums">Rp {{ number_format($transaction->total, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-center pt-0.5">
                            <span class="text-white/75 font-semibold">Poin Diperoleh</span>
                            <span class="text-sm font-heading font-black text-emerald-300 tabular-nums">+{{ $pointsToClaim }} Poin</span>
                        </div>
                    </div>

                    <form wire:submit.prevent="submitClaim" class="space-y-4">
                        <div x-data="{
                            display: '',
                            formatWa(val) {
                                let digits = String(val ?? '').replace(/\D/g, '').slice(0, 15);
                                this.display = (digits.match(/.{1,4}/g) || []).join('-');
                                $wire.set('phone', digits, false);
                            },
                            init() {
                                let initial = String($wire.phone ?? '').replace(/\D/g, '');
                                if (initial) this.display = (initial.match(/.{1,4}/g) || []).join('-');
                            }
                        }">
                            <label class="block text-[10.5px] font-heading font-bold uppercase tracking-[0.18em] text-[#D8CBB7] mb-2">
                                Nomor WhatsApp
                            </label>
                            <input type="tel" x-model="display" @input="formatWa($event.target.value)"
                                placeholder="0812-3456-7890" inputmode="numeric" autocomplete="tel"
                                class="w-full px-4 py-3.5 text-sm font-mono font-semibold tracking-wider rounded-2xl border border-white/15 bg-[#091A0C]/80 text-white placeholder:text-white/30 focus:outline-none focus:border-[#D8CBB7] focus:ring-4 focus:ring-[#D8CBB7]/15 transition">
                            @error('phone') <span class="text-rose-300 text-xs mt-1.5 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-[10.5px] font-heading font-bold uppercase tracking-[0.18em] text-[#D8CBB7] mb-2">
                                Nama Panggilan
                            </label>
                            <input type="text" wire:model="name" placeholder="Contoh: Raka" autocomplete="name"
                                class="w-full px-4 py-3.5 text-sm font-semibold rounded-2xl border border-white/15 bg-[#091A0C]/80 text-white placeholder:text-white/30 focus:outline-none focus:border-[#D8CBB7] focus:ring-4 focus:ring-[#D8CBB7]/15 transition">
                            @error('name') <span class="text-rose-300 text-xs mt-1.5 block">{{ $message }}</span> @enderror
                        </div>

                        <button type="submit" wire:loading.attr="disabled" wire:target="submitClaim"
                            class="w-full py-3.5 px-6 rounded-full bg-[#D8CBB7] hover:bg-white active:scale-[0.98] text-[#102F15] font-heading font-black text-[11px] uppercase tracking-[0.2em] transition shadow-glow cursor-pointer">
                            <span wire:loading.remove wire:target="submitClaim">Klaim +{{ $pointsToClaim }} Poin &rarr;</span>
                            <span wire:loading wire:target="submitClaim">Memproses...</span>
                        </button>
                    </form>
                </div>

            @else
                {{-- DIRECT VISIT TO /claim (CLEAN QR SCAN INSTRUCTION ONLY, NO MANUAL CODE INPUT) --}}
                <div class="rounded-3xl p-7 sm:p-9 bg-[#0D2311]/90 backdrop-blur-xl border border-[#D8CBB7]/20 shadow-elevated text-center space-y-6">
                    <div class="w-16 h-16 mx-auto rounded-2xl bg-[#14361A] border border-[#D8CBB7]/30 flex items-center justify-center text-[#D8CBB7]">
                        <i class="fas fa-qrcode text-3xl"></i>
                    </div>

                    <div class="space-y-2.5">
                        <span class="inline-flex items-center gap-2 text-[10px] font-heading font-bold uppercase tracking-[0.26em] text-[#D8CBB7]">
                            <span class="w-4 h-px bg-[#D8CBB7]/70"></span>
                            <span>Klaim Poin Struk</span>
                            <span class="w-4 h-px bg-[#D8CBB7]/70"></span>
                        </span>
                        <h1 class="font-heading font-black text-2xl sm:text-3xl leading-[1.06] tracking-[-0.02em] uppercase">
                            <span class="text-white">Scan QR </span>
                            <span class="text-[#D8CBB7]">Struk Belanja.</span>
                        </h1>
                        <p class="text-xs sm:text-sm text-white/70 leading-relaxed max-w-xs mx-auto">
                            Arahkan kamera HP ke <strong class="text-white">QR Code di bagian bawah struk kasir</strong> untuk langsung menyimpan poin ke akun member kamu.
                        </p>
                    </div>

                    <div class="pt-4 border-t border-white/10">
                        <a href="{{ route('customer.member') }}"
                           class="w-full py-3.5 px-6 rounded-full bg-[#D8CBB7] hover:bg-white active:scale-[0.98] text-[#102F15] font-heading font-black text-[11px] uppercase tracking-[0.18em] transition inline-flex items-center justify-center gap-2 shadow-glow">
                            <span>Cek Poin &amp; Spin Wheel &rarr;</span>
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
                <span>KLAIM POIN STRUK</span>
                <span class="opacity-40">&bull;</span>
                <span>PUTAR SPIN WHEEL</span>
                <span class="opacity-40">&bull;</span>
                <span>100% PASTI HADIAH</span>
                <span class="opacity-40">&bull;</span>
            @endfor
        </div>
    </div>
</div>
