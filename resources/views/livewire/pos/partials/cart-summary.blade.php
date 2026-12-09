@php
    $totalCartQty = array_sum(array_column($cart, 'quantity'));
    $formattedTaxRate = \App\Services\TaxService::formatRate((float) $tax);
@endphp

<div class="space-y-2.5" x-data="{ showDiscount: {{ $discount > 0 ? 'true' : 'false' }} }">
    @if($currentOpenBillId)
        <div class="px-3 py-2 bg-amber-50/90 dark:bg-amber-950/30 border border-amber-200/80 dark:border-amber-800/50 rounded-lg flex items-center justify-between gap-2 text-xs">
            <span class="text-amber-800 dark:text-amber-300 font-semibold truncate">
                Edit Bill: {{ $tableNumber ? 'Meja '.$tableNumber : ($customerName ?: $currentOpenBillInvoice) }}
            </span>
            <button type="button" wire:click="resetTransaction"
                class="text-[11px] text-amber-800 hover:text-amber-950 dark:text-amber-300 font-semibold underline shrink-0 cursor-pointer">
                Batal
            </button>
        </div>
    @endif

    {{-- Collapsible Discount (Pajak otomatis mengikuti Pengaturan Toko) --}}
    <div class="flex items-center justify-between gap-2">
        <button type="button" @click="showDiscount = !showDiscount"
            class="text-[11px] font-medium text-stone-500 hover:text-stone-900 dark:text-stone-400 dark:hover:text-white flex items-center gap-1.5 transition-colors cursor-pointer">
            <svg class="w-3.5 h-3.5 transition-transform duration-150" :class="showDiscount ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
            </svg>
            <span x-text="showDiscount ? 'Tutup Diskon' : 'Tambah Diskon'"></span>
            @if($discount > 0)
                <span class="text-[10px] bg-stone-100 dark:bg-white/10 text-stone-700 dark:text-stone-200 font-semibold px-1.5 py-0.5 rounded tabular-nums">
                    Disc {{ $discount }}%
                </span>
            @endif
        </button>

        @if($taxEnabled && $tax > 0)
            <span class="text-[10px] font-medium px-1.5 py-0.5 rounded bg-stone-100 dark:bg-white/[0.07] text-stone-500 dark:text-stone-400 tabular-nums">
                {{ $taxName }} {{ $formattedTaxRate }}% ({{ $taxMode === 'include' ? 'Incl.' : 'Excl.' }})
            </span>
        @endif
    </div>

    <div x-show="showDiscount" x-cloak style="display: none;">
        <div class="bg-stone-50 dark:bg-white/[0.03] p-2.5 rounded-lg border border-stone-200/80 dark:border-white/10">
            <label class="block text-[10px] font-semibold text-stone-500 dark:text-stone-400 uppercase tracking-wider mb-1">Diskon (%)</label>
            <input type="number" min="0" max="100" wire:model.live="discount"
                class="w-full px-2.5 py-1.5 text-xs font-semibold tabular-nums border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white rounded-md focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]"
                placeholder="0">
        </div>
    </div>

    {{-- Line Totals --}}
    <div class="space-y-1 pt-2 border-t border-stone-200/80 dark:border-white/10">
        <div class="flex justify-between text-xs text-stone-500 dark:text-stone-400">
            <span>Subtotal ({{ $totalCartQty }} porsi)</span>
            <span class="font-medium text-stone-800 dark:text-stone-200 tabular-nums">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
        </div>

        @if ($discount > 0)
            <div class="flex justify-between text-xs text-rose-600 dark:text-rose-400 font-medium">
                <span>Diskon ({{ $discount }}%)</span>
                <span class="tabular-nums">- Rp {{ number_format(round(($subtotal * $discount) / 100), 0, ',', '.') }}</span>
            </div>
        @endif

        @if ($pointsDiscountAmount > 0)
            <div class="flex justify-between text-xs text-amber-700 dark:text-amber-400 font-medium">
                <span>Tukar Poin ({{ $pointsToRedeem }} pt)</span>
                <span class="tabular-nums">- Rp {{ number_format($pointsDiscountAmount, 0, ',', '.') }}</span>
            </div>
        @endif

        @if ($taxEnabled && $taxAmount > 0)
            <div class="flex justify-between text-xs text-stone-500 dark:text-stone-400 font-medium">
                <span>{{ $taxMode === 'include' ? 'Termasuk ' : '' }}{{ $taxName }} ({{ $formattedTaxRate }}%)</span>
                <span class="tabular-nums">{{ $taxMode === 'exclude' ? '+ ' : '' }}Rp {{ number_format($taxAmount, 0, ',', '.') }}</span>
            </div>
        @endif

        <div class="flex justify-between items-baseline pt-2 border-t border-dashed border-stone-200 dark:border-white/10">
            <span class="text-xs font-semibold text-stone-700 dark:text-stone-300 uppercase tracking-wider">Total Bayar</span>
            <span class="text-lg font-bold text-stone-900 dark:text-white tabular-nums tracking-tight">Rp {{ number_format($total, 0, ',', '.') }}</span>
        </div>

        @if ($pointsToEarn > 0)
            <div class="flex items-center justify-between text-[11px] text-emerald-700 dark:text-emerald-400">
                <span>Estimasi poin</span>
                <span class="font-semibold tabular-nums">+{{ $pointsToEarn }} poin</span>
            </div>
        @endif
    </div>

    {{-- Action Buttons --}}
    @if ($orderType === 'dine_in')
        <div class="grid grid-cols-2 gap-2 pt-1">
            <button type="button" wire:click="saveOpenBill"
                class="py-2.5 px-3 rounded-lg border border-stone-200 dark:border-white/15 bg-white dark:bg-[#1B2220] hover:bg-stone-50 dark:hover:bg-white/10 text-stone-800 dark:text-stone-200 font-semibold text-xs sm:text-sm transition-colors flex items-center justify-center gap-1.5 cursor-pointer"
                title="Simpan pesanan meja untuk dibayar nanti">
                <span class="truncate">{{ $currentOpenBillId ? 'Update Bill' : 'Simpan Bill' }}</span>
            </button>

            <button type="button" wire:click="openPaymentModal"
                class="py-2.5 px-3 rounded-lg bg-[#102F15] hover:bg-[#194320] dark:bg-[#D8CBB7] dark:hover:bg-white text-white dark:text-[#0D1A0F] font-semibold text-xs sm:text-sm transition-colors flex items-center justify-center gap-1.5 cursor-pointer">
                <span class="truncate">Bayar</span>
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                </svg>
            </button>
        </div>
    @else
        <div class="pt-1">
            <button type="button" wire:click="openPaymentModal"
                class="w-full py-2.5 px-4 rounded-lg bg-[#102F15] hover:bg-[#194320] dark:bg-[#D8CBB7] dark:hover:bg-white text-white dark:text-[#0D1A0F] font-semibold text-xs sm:text-sm transition-colors flex items-center justify-center gap-2 cursor-pointer">
                <span>Proses Bayar</span>
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                </svg>
            </button>
        </div>
    @endif
</div>
