@if ($showItemNotesModal && isset($cart[$editingItemIndex]))
    @php
        $categoryName = strtolower($cart[$editingItemIndex]['category_name'] ?? '');
        $isDrink = str_contains($categoryName, 'coffee') || str_contains($categoryName, 'tea') || str_contains($categoryName, 'minuman');

        $modalBasePrice = (float) ($cart[$editingItemIndex]['base_price'] ?? $cart[$editingItemIndex]['price']);
        $modalSelectedAddonsTotal = 0;
        foreach ($availableAddonsForEditing as $ad) {
            if (in_array((int) $ad['id'], $tempSelectedAddonIds)) {
                $modalSelectedAddonsTotal += (float) $ad['price'];
            }
        }
        $modalFinalUnitPrice = $modalBasePrice + $modalSelectedAddonsTotal;
    @endphp

    <div class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true" aria-labelledby="item-notes-title"
         x-data @keydown.window.escape="$wire.closeItemNotesModal()">
        <div class="flex items-center justify-center min-h-screen px-4 py-6">
            <div class="fixed inset-0 bg-stone-950/50 backdrop-blur-[2px] transition-opacity" wire:click="closeItemNotesModal"></div>

            <div class="relative bg-white dark:bg-[#151B19] rounded-2xl text-left overflow-hidden shadow-xl max-w-lg w-full border border-stone-200/80 dark:border-white/10">
                {{-- Header --}}
                <div class="px-5 py-4 border-b border-stone-200/80 dark:border-white/10 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <h3 id="item-notes-title" class="text-base font-semibold text-stone-900 dark:text-white truncate">
                            {{ $cart[$editingItemIndex]['name'] ?? 'Opsi Menu' }}
                        </h3>
                        <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">Pilih add-on, takaran, atau catatan dapur</p>
                    </div>
                    <button type="button" wire:click="closeItemNotesModal" aria-label="Tutup"
                        class="p-1.5 rounded-lg text-stone-400 hover:text-stone-700 dark:hover:text-stone-200 hover:bg-stone-100 dark:hover:bg-white/5 cursor-pointer shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                {{-- Body --}}
                <div class="p-5 space-y-4 max-h-[70vh] overflow-y-auto">
                    {{-- 1. Add-ons --}}
                    @if(!empty($availableAddonsForEditing))
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <label class="block text-xs font-semibold text-stone-700 dark:text-stone-300 uppercase tracking-wider">Tambahan / Add-ons</label>
                                @if(!empty($tempSelectedAddonIds))
                                    <button type="button" wire:click="$set('tempSelectedAddonIds', [])"
                                        class="text-[11px] text-stone-500 hover:text-rose-600 dark:text-stone-400 dark:hover:text-rose-400 font-medium cursor-pointer">
                                        Reset
                                    </button>
                                @endif
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                @foreach($availableAddonsForEditing as $addon)
                                    @php $isSelected = in_array((int) $addon['id'], $tempSelectedAddonIds); @endphp
                                    <button type="button" wire:click="toggleAddonInModal({{ $addon['id'] }})"
                                        class="p-2.5 rounded-xl border text-left transition-all flex items-center justify-between gap-2 cursor-pointer {{ $isSelected ? 'border-[#102F15] dark:border-[#D8CBB7] bg-[#102F15]/[0.05] dark:bg-[#D8CBB7]/[0.08] text-stone-900 dark:text-white' : 'border-stone-200 dark:border-white/10 bg-stone-50/60 dark:bg-white/[0.02] text-stone-700 dark:text-stone-300 hover:border-stone-300 dark:hover:border-white/20' }}">
                                        <div class="flex items-center gap-2 min-w-0">
                                            <span class="w-4 h-4 rounded border flex items-center justify-center shrink-0 {{ $isSelected ? 'bg-[#102F15] dark:bg-[#D8CBB7] border-[#102F15] dark:border-[#D8CBB7] text-white dark:text-[#0D1A0F]' : 'border-stone-300 dark:border-white/20 bg-white dark:bg-transparent' }}">
                                                @if($isSelected)
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                                @endif
                                            </span>
                                            <span class="text-xs font-medium truncate">{{ $addon['name'] }}</span>
                                        </div>
                                        <span class="text-[11px] font-semibold text-stone-600 dark:text-stone-300 tabular-nums shrink-0">
                                            +{{ number_format($addon['price'], 0, ',', '.') }}
                                        </span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- 2. Drink Sugar & Ice Level --}}
                    @if($isDrink)
                        <div>
                            <label class="block text-xs font-semibold text-stone-700 dark:text-stone-300 mb-1.5 uppercase tracking-wider">Sugar Level</label>
                            <div class="grid grid-cols-3 gap-2">
                                @foreach(['Normal', 'Less Sugar', 'No Sugar'] as $sugar)
                                    <button type="button" wire:click="setSugarLevel('{{ $sugar }}')"
                                        class="py-2 px-2 text-xs font-semibold rounded-lg border transition-colors text-center cursor-pointer {{ $tempSugarLevel === $sugar ? 'bg-[#102F15] dark:bg-[#D8CBB7] text-white dark:text-[#0D1A0F] border-[#102F15] dark:border-[#D8CBB7]' : 'bg-white dark:bg-[#1B2220] text-stone-700 dark:text-stone-300 border-stone-200 dark:border-white/10 hover:bg-stone-50 dark:hover:bg-white/5' }}">
                                        {{ $sugar }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-stone-700 dark:text-stone-300 mb-1.5 uppercase tracking-wider">Ice Level</label>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                                @foreach(['Normal', 'Less Ice', 'No Ice', 'Hot'] as $ice)
                                    <button type="button" wire:click="setIceLevel('{{ $ice }}')"
                                        class="py-2 px-2 text-xs font-semibold rounded-lg border transition-colors text-center cursor-pointer {{ $tempIceLevel === $ice ? 'bg-[#102F15] dark:bg-[#D8CBB7] text-white dark:text-[#0D1A0F] border-[#102F15] dark:border-[#D8CBB7]' : 'bg-white dark:bg-[#1B2220] text-stone-700 dark:text-stone-300 border-stone-200 dark:border-white/10 hover:bg-stone-50 dark:hover:bg-white/5' }}">
                                        {{ $ice }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- 3. Free Text Notes --}}
                    <div>
                        <label class="block text-xs font-semibold text-stone-700 dark:text-stone-300 mb-1.5 uppercase tracking-wider">Catatan Dapur / Barista</label>
                        <textarea wire:model="tempItemNotes" rows="2" placeholder="Contoh: Pisahkan saus, es terpisah..."
                            class="w-full px-3 py-2 text-xs sm:text-sm border border-stone-200 dark:border-white/10 rounded-lg bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white placeholder-stone-400 focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]"></textarea>
                    </div>

                    {{-- 4. Unit Price Preview --}}
                    <div class="bg-stone-50 dark:bg-white/[0.03] px-4 py-3 rounded-xl border border-stone-200/80 dark:border-white/10 flex items-center justify-between gap-3">
                        <div>
                            <p class="text-[11px] font-semibold text-stone-500 dark:text-stone-400 uppercase tracking-wider">Harga per Porsi</p>
                            <p class="text-[11px] text-stone-400 dark:text-stone-500 tabular-nums mt-0.5">
                                Menu Rp {{ number_format($modalBasePrice, 0, ',', '.') }}{{ $modalSelectedAddonsTotal > 0 ? ' + Add-on Rp ' . number_format($modalSelectedAddonsTotal, 0, ',', '.') : '' }}
                            </p>
                        </div>
                        <span class="text-lg font-bold text-stone-900 dark:text-white tabular-nums">
                            Rp {{ number_format($modalFinalUnitPrice, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                {{-- Footer --}}
                <div class="px-5 py-3.5 border-t border-stone-200/80 dark:border-white/10 bg-stone-50/60 dark:bg-white/[0.02] flex justify-end gap-2">
                    <button type="button" wire:click="closeItemNotesModal"
                        class="px-4 py-2 text-xs font-medium text-stone-700 dark:text-stone-300 border border-stone-200 dark:border-white/10 rounded-lg hover:bg-stone-100 dark:hover:bg-white/5 transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="button" wire:click="saveItemNotes"
                        class="px-4 py-2 text-xs font-semibold bg-[#102F15] hover:bg-[#194320] dark:bg-[#D8CBB7] dark:hover:bg-white text-white dark:text-[#0D1A0F] rounded-lg transition-colors cursor-pointer">
                        Simpan Opsi
                    </button>
                </div>
            </div>
        </div>
    </div>
@endif
