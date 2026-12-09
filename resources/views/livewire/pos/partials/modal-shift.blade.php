{{-- MODAL: BUKA SHIFT KASIR --}}
@if ($showStartShiftModal)
    <div class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true" aria-labelledby="start-shift-title"
         x-data @keydown.window.escape="$wire.closeStartShiftModal()">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="fixed inset-0 bg-stone-950/50 backdrop-blur-[2px]"></div>

            <div class="relative bg-white dark:bg-[#151B19] rounded-2xl max-w-md w-full shadow-xl border border-stone-200/80 dark:border-white/10 overflow-hidden">
                <div class="px-5 py-4 border-b border-stone-200/80 dark:border-white/10 flex items-center justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 id="start-shift-title" class="text-base font-semibold text-stone-900 dark:text-white">Buka Shift Kasir</h3>
                            @if(in_array(auth()->user()?->role, ['kasir', 'cashier']))
                                <span class="text-[10px] font-semibold px-1.5 py-0.5 bg-amber-50 dark:bg-amber-500/15 text-amber-700 dark:text-amber-300 rounded">Wajib</span>
                            @endif
                        </div>
                        <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">
                            Kasir: <span class="font-medium text-stone-700 dark:text-stone-200">{{ auth()->user()->name }}</span>
                        </p>
                    </div>
                    <button type="button" wire:click="closeStartShiftModal" aria-label="Tutup"
                        class="p-1.5 text-stone-400 hover:text-stone-700 dark:hover:text-stone-200 rounded-lg hover:bg-stone-100 dark:hover:bg-white/5 cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="p-5 space-y-4">
                    @if(in_array(auth()->user()?->role, ['kasir', 'cashier']))
                        <div class="p-3 rounded-xl bg-amber-50/90 dark:bg-amber-950/30 border border-amber-200/80 dark:border-amber-800/50 text-amber-800 dark:text-amber-300 text-xs">
                            Buka shift terlebih dahulu untuk mencatat modal kas awal di laci sebelum melayani transaksi.
                        </div>
                    @endif

                    <div>
                        <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">
                            Modal Kas Awal di Laci (Rp)
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-sm font-medium text-stone-400 pointer-events-none">Rp</span>
                            <input type="text" wire:model.live="formattedStartingCash" placeholder="0" autofocus
                                class="w-full pl-11 pr-4 py-2.5 text-lg font-bold tabular-nums border border-stone-200 dark:border-white/10 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#102F15]/20 focus:border-[#102F15] dark:focus:border-[#D8CBB7] bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white">
                        </div>
                        <p class="text-[11px] text-stone-400 dark:text-stone-500 mt-1.5">Uang kembalian fisik yang disiapkan saat memulai shift.</p>
                    </div>

                    <div>
                        <span class="text-[11px] font-medium text-stone-500 dark:text-stone-400 block mb-1.5">Pilihan Cepat</span>
                        <div class="grid grid-cols-4 gap-2">
                            @foreach([50000 => '50 Rb', 100000 => '100 Rb', 200000 => '200 Rb', 500000 => '500 Rb'] as $val => $label)
                                <button type="button" wire:click="setStartingCashPreset({{ $val }})"
                                    class="py-1.5 px-2 bg-stone-50 dark:bg-white/[0.04] hover:bg-stone-100 dark:hover:bg-white/10 border border-stone-200/80 dark:border-white/10 text-xs font-semibold tabular-nums rounded-lg transition-colors text-stone-700 dark:text-stone-200 cursor-pointer">
                                    {{ $label }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="px-5 py-3.5 bg-stone-50/60 dark:bg-white/[0.02] border-t border-stone-200/80 dark:border-white/10 flex justify-end gap-2">
                    <button type="button" wire:click="closeStartShiftModal"
                        class="px-4 py-2 border border-stone-200 dark:border-white/10 text-stone-700 dark:text-stone-300 rounded-lg text-xs font-medium hover:bg-stone-100 dark:hover:bg-white/5 transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="button" wire:click="startShift"
                        class="px-5 py-2 bg-[#102F15] hover:bg-[#194320] dark:bg-[#D8CBB7] dark:hover:bg-white text-white dark:text-[#0D1A0F] rounded-lg text-xs font-semibold transition-colors cursor-pointer">
                        Mulai Shift
                    </button>
                </div>
            </div>
        </div>
    </div>
@endif

{{-- MODAL: TUTUP SHIFT & REKAP KASIR --}}
@if ($showEndShiftModal && $activeShift)
    <div class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true" aria-labelledby="end-shift-title"
         x-data @keydown.window.escape="$wire.closeEndShiftModal()">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="fixed inset-0 bg-stone-950/50 backdrop-blur-[2px]" wire:click="closeEndShiftModal"></div>

            <div class="relative bg-white dark:bg-[#151B19] rounded-2xl max-w-lg w-full shadow-xl border border-stone-200/80 dark:border-white/10 overflow-hidden">
                <div class="px-5 py-4 border-b border-stone-200/80 dark:border-white/10 flex items-center justify-between gap-3">
                    <div>
                        <h3 id="end-shift-title" class="text-base font-semibold text-stone-900 dark:text-white">Tutup Shift & Rekonsiliasi</h3>
                        <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5 font-mono">
                            #SFT-{{ str_pad($activeShift->id, 5, '0', STR_PAD_LEFT) }} &middot; {{ $activeShift->user->name ?? auth()->user()->name }}
                        </p>
                    </div>
                    <button type="button" wire:click="closeEndShiftModal" aria-label="Tutup"
                        class="p-1.5 text-stone-400 hover:text-stone-700 dark:hover:text-stone-200 rounded-lg hover:bg-stone-100 dark:hover:bg-white/5 cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="p-5 space-y-4 max-h-[75vh] overflow-y-auto">
                    {{-- Rekap Sistem --}}
                    <div class="bg-stone-50 dark:bg-white/[0.03] border border-stone-200/80 dark:border-white/10 rounded-xl p-4 space-y-2 text-xs">
                        <div class="flex justify-between text-stone-600 dark:text-stone-400">
                            <span>Modal Kas Awal</span>
                            <span class="font-semibold text-stone-900 dark:text-white tabular-nums">Rp {{ number_format($activeShift->starting_cash, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-stone-600 dark:text-stone-400">
                            <span>Penjualan Tunai</span>
                            <span class="font-semibold text-emerald-700 dark:text-emerald-400 tabular-nums">+ Rp {{ number_format($activeShift->cash_sales, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between pt-2 border-t border-stone-200/80 dark:border-white/10 font-semibold text-stone-900 dark:text-white text-sm">
                            <span>Kas Diharapkan di Laci</span>
                            <span class="tabular-nums">Rp {{ number_format($activeShift->expected_cash, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-stone-500 dark:text-stone-400 pt-1 text-[11px]">
                            <span>Penjualan Non-Tunai (QRIS & Transfer)</span>
                            <span class="tabular-nums">Rp {{ number_format($activeShift->qris_sales + $activeShift->transfer_sales, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    {{-- Input Uang Fisik Aktual --}}
                    <div>
                        <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Uang Fisik Aktual di Laci (Rp)</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-sm font-medium text-stone-400 pointer-events-none">Rp</span>
                            <input type="text" wire:model.live="formattedActualCash" placeholder="0" autofocus
                                class="w-full pl-11 pr-4 py-2.5 text-lg font-bold tabular-nums border border-stone-200 dark:border-white/10 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#102F15]/20 focus:border-[#102F15] dark:focus:border-[#D8CBB7] bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white">
                        </div>
                    </div>

                    {{-- Selisih Real-time --}}
                    <div class="px-4 py-3 rounded-xl border text-xs flex items-center justify-between {{ $shiftDifference == 0 ? 'bg-emerald-50/90 dark:bg-emerald-950/30 border-emerald-200/80 dark:border-emerald-800/50 text-emerald-800 dark:text-emerald-300' : ($shiftDifference < 0 ? 'bg-rose-50/90 dark:bg-rose-950/30 border-rose-200/80 dark:border-rose-800/50 text-rose-800 dark:text-rose-300' : 'bg-amber-50/90 dark:bg-amber-950/30 border-amber-200/80 dark:border-amber-800/50 text-amber-800 dark:text-amber-300') }}">
                        <span class="font-semibold uppercase tracking-wider">Selisih Kas</span>
                        <span class="text-sm font-bold tabular-nums">
                            @if ($shiftDifference == 0)
                                Pas (Rp 0)
                            @elseif ($shiftDifference < 0)
                                Kurang -Rp {{ number_format(abs($shiftDifference), 0, ',', '.') }}
                            @else
                                Lebih +Rp {{ number_format($shiftDifference, 0, ',', '.') }}
                            @endif
                        </span>
                    </div>

                    {{-- Catatan --}}
                    <div>
                        <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Catatan Shift (Opsional)</label>
                        <textarea wire:model="shiftNotes" rows="2" placeholder="Contoh: Uang receh aman, kas sesuai..."
                            class="w-full px-3 py-2 text-xs sm:text-sm border border-stone-200 dark:border-white/10 rounded-lg focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7] bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white placeholder-stone-400"></textarea>
                    </div>
                </div>

                <div class="px-5 py-3.5 bg-stone-50/60 dark:bg-white/[0.02] border-t border-stone-200/80 dark:border-white/10 flex justify-end gap-2">
                    <button type="button" wire:click="closeEndShiftModal"
                        class="px-4 py-2 border border-stone-200 dark:border-white/10 text-stone-700 dark:text-stone-300 rounded-lg text-xs font-medium hover:bg-stone-100 dark:hover:bg-white/5 transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="button" wire:click="endShift"
                        class="px-5 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-lg text-xs font-semibold transition-colors cursor-pointer">
                        Tutup Shift
                    </button>
                </div>
            </div>
        </div>
    </div>
@endif
