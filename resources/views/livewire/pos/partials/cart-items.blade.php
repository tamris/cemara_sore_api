@forelse($cart as $index => $item)
    <div wire:key="cart-item-{{ $index }}-{{ $item['id'] }}"
         class="p-3 bg-stone-50/70 dark:bg-white/[0.03] rounded-xl border border-stone-200/70 dark:border-white/[0.07] space-y-2 transition-colors">

        {{-- Item Title & Stepper --}}
        <div class="flex items-start justify-between gap-2">
            <div class="flex-1 min-w-0">
                <p class="font-semibold text-stone-900 dark:text-white text-xs sm:text-[13px] line-clamp-1 leading-snug">{{ $item['name'] }}</p>
                <p class="text-[11px] text-stone-500 dark:text-stone-400 font-medium tabular-nums mt-0.5">
                    Rp {{ number_format($item['price'], 0, ',', '.') }}
                </p>

                @if(!empty($item['addons']))
                    <div class="flex flex-wrap gap-1 mt-1.5">
                        @foreach($item['addons'] as $addon)
                            <span class="inline-flex items-center text-[10px] font-medium px-1.5 py-0.5 rounded bg-[#102F15]/[0.07] dark:bg-[#D8CBB7]/15 text-[#102F15] dark:text-[#D8CBB7] tabular-nums">
                                + {{ $addon['name'] }} ({{ number_format($addon['price'], 0, ',', '.') }})
                            </span>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Quantity Stepper & Remove --}}
            <div class="flex items-center gap-1 shrink-0">
                <button type="button" wire:click="updateQuantity({{ $index }}, 'decrease')"
                    style="touch-action: manipulation;"
                    aria-label="Kurangi jumlah"
                    class="w-7 h-7 flex items-center justify-center bg-white dark:bg-[#1B2220] border border-stone-200 dark:border-white/10 hover:bg-stone-100 dark:hover:bg-white/10 rounded-lg text-stone-700 dark:text-stone-200 transition-colors cursor-pointer">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 12H4" /></svg>
                </button>

                <span class="w-6 text-center font-semibold text-xs sm:text-sm tabular-nums text-stone-900 dark:text-white">{{ $item['quantity'] }}</span>

                <button type="button" wire:click="updateQuantity({{ $index }}, 'increase')"
                    style="touch-action: manipulation;"
                    aria-label="Tambah jumlah"
                    class="w-7 h-7 flex items-center justify-center bg-white dark:bg-[#1B2220] border border-stone-200 dark:border-white/10 hover:bg-stone-100 dark:hover:bg-white/10 rounded-lg text-stone-700 dark:text-stone-200 transition-colors cursor-pointer">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                </button>

                <button type="button" wire:click="removeFromCart({{ $index }})"
                    style="touch-action: manipulation;"
                    class="p-1 text-stone-400 hover:text-rose-600 dark:hover:text-rose-400 transition-colors ml-0.5 cursor-pointer"
                    title="Hapus item" aria-label="Hapus item">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                </button>
            </div>
        </div>

        {{-- Notes Trigger & Line Subtotal --}}
        <div class="flex items-center justify-between gap-2 pt-2 border-t border-stone-200/60 dark:border-white/[0.06]">
            <div class="min-w-0">
                @if(!empty($item['notes']))
                    <button type="button" wire:click="openItemNotesModal({{ $index }})"
                        class="text-[11px] font-medium text-[#102F15] dark:text-[#D8CBB7] bg-white dark:bg-white/[0.06] border border-stone-200 dark:border-white/10 px-2 py-0.5 rounded-md hover:border-[#102F15]/40 max-w-[160px] sm:max-w-[185px] truncate flex items-center gap-1 cursor-pointer"
                        title="Ubah catatan & opsi">
                        <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" /></svg>
                        <span class="truncate">{{ $item['notes'] }}</span>
                    </button>
                @elseif(!empty($item['addons']))
                    <button type="button" wire:click="openItemNotesModal({{ $index }})"
                        class="text-[11px] font-medium text-[#102F15] dark:text-[#D8CBB7] hover:underline flex items-center gap-1 cursor-pointer"
                        title="Ubah add-on & opsi">
                        <span>{{ count($item['addons']) }} Add-on &middot; Ubah</span>
                    </button>
                @else
                    <button type="button" wire:click="openItemNotesModal({{ $index }})"
                        class="text-[11px] text-stone-400 hover:text-stone-700 dark:text-stone-500 dark:hover:text-stone-200 font-medium flex items-center gap-1 cursor-pointer transition-colors">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" /></svg>
                        <span>Opsi / Catatan</span>
                    </button>
                @endif
            </div>

            <span class="font-semibold text-stone-900 dark:text-white text-xs sm:text-[13px] tabular-nums shrink-0">
                Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
            </span>
        </div>
    </div>
@empty
    <div class="text-center py-12 px-4 flex flex-col items-center justify-center">
        <div class="w-11 h-11 rounded-xl bg-stone-100 dark:bg-white/[0.05] text-stone-400 dark:text-stone-500 flex items-center justify-center mb-3">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z" />
            </svg>
        </div>
        <p class="text-stone-700 dark:text-stone-300 text-xs sm:text-sm font-semibold">Keranjang Kosong</p>
        <p class="text-stone-400 dark:text-stone-500 text-[11px] mt-0.5">Tap menu di sebelah kiri untuk menambahkan pesanan</p>
    </div>
@endforelse
