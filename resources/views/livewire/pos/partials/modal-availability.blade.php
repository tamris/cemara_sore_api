@if ($showAvailabilityModal)
    <div class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true" aria-labelledby="availability-modal-title"
         x-data @keydown.window.escape="$wire.closeAvailabilityModal()">
        <div class="flex items-center justify-center min-h-screen p-3 sm:p-4">
            <div class="fixed inset-0 bg-stone-950/50 backdrop-blur-[2px]" wire:click="closeAvailabilityModal"></div>

            <div class="relative bg-white dark:bg-[#151B19] rounded-2xl max-w-2xl w-full shadow-xl border border-stone-200/80 dark:border-white/10 overflow-hidden flex flex-col max-h-[88vh]">
                {{-- Header --}}
                <div class="px-5 py-4 border-b border-stone-200/80 dark:border-white/10 flex items-center justify-between gap-3">
                    <div>
                        <h3 id="availability-modal-title" class="text-base font-semibold text-stone-900 dark:text-white">Ketersediaan Menu (Item 86)</h3>
                        <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">Nonaktifkan menu atau kategori yang sedang habis secara instan</p>
                    </div>
                    <button type="button" wire:click="closeAvailabilityModal" aria-label="Tutup"
                        class="p-1.5 text-stone-400 hover:text-stone-700 dark:hover:text-stone-200 rounded-lg hover:bg-stone-100 dark:hover:bg-white/5 cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                {{-- Tabs + Filters --}}
                <div class="px-5 py-3 border-b border-stone-200/80 dark:border-white/10 bg-stone-50/50 dark:bg-white/[0.02] space-y-3">
                    <div class="inline-flex items-center gap-1 p-1 rounded-lg bg-stone-200/60 dark:bg-white/[0.05]">
                        <button type="button" wire:click="setAvailabilityTab('products')"
                            class="px-3 py-1.5 rounded-md text-xs font-semibold transition-all flex items-center gap-1.5 cursor-pointer {{ $availabilityTab === 'products' ? 'bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white shadow-sm' : 'text-stone-600 dark:text-stone-400 hover:text-stone-900 dark:hover:text-white' }}">
                            <span>Menu Produk</span>
                            <span class="tabular-nums text-[11px] opacity-75">({{ count($availabilityProducts) }})</span>
                        </button>
                        <button type="button" wire:click="setAvailabilityTab('categories')"
                            class="px-3 py-1.5 rounded-md text-xs font-semibold transition-all flex items-center gap-1.5 cursor-pointer {{ $availabilityTab === 'categories' ? 'bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white shadow-sm' : 'text-stone-600 dark:text-stone-400 hover:text-stone-900 dark:hover:text-white' }}">
                            <span>Kategori</span>
                            <span class="tabular-nums text-[11px] opacity-75">({{ count($allCategories) }})</span>
                        </button>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-2">
                        <div class="relative flex-1">
                            <input type="text" wire:model.live.debounce.250ms="availabilitySearch"
                                placeholder="Cari nama menu atau SKU..."
                                class="w-full pl-8 pr-3 py-1.5 text-xs border border-stone-200 dark:border-white/10 rounded-lg focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7] bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white placeholder-stone-400">
                            <svg class="w-3.5 h-3.5 text-stone-400 absolute left-2.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>

                        @if($availabilityTab === 'products')
                            <div class="relative w-full sm:w-44">
                                <select wire:model.live="availabilityCategoryFilter" aria-label="Filter Kategori"
                                    class="appearance-none w-full pl-3 pr-8 py-1.5 text-xs border border-stone-200 dark:border-white/10 rounded-lg focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7] bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white cursor-pointer">
                                    <option value="">Semua Kategori</option>
                                    @foreach ($allCategories as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                                <svg class="w-3.5 h-3.5 text-stone-400 pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- List --}}
                <div class="flex-1 overflow-y-auto p-4 space-y-2 min-h-[240px]">
                    @if($availabilityTab === 'products')
                        @forelse($availabilityProducts as $prod)
                            <div class="flex items-center justify-between gap-3 p-3 rounded-xl border transition-colors {{ $prod->is_active ? 'bg-white dark:bg-[#141A18] border-stone-200/80 dark:border-white/10' : 'bg-stone-50 dark:bg-white/[0.02] border-dashed border-stone-300 dark:border-white/10' }}">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-10 h-10 rounded-lg overflow-hidden shrink-0 flex items-center justify-center border border-stone-200/80 dark:border-white/10 {{ $prod->image ? 'bg-[#F6F5F1] dark:bg-[#E7E4DC]' : 'bg-[#F2EFE8] dark:bg-white/[0.04]' }}">
                                        @if($prod->image)
                                            <img src="{{ Storage::url($prod->image) }}" alt="{{ $prod->name }}" class="w-full h-full object-contain p-1 mix-blend-multiply">
                                        @else
                                            <span class="text-xs font-bold text-[#102F15] dark:text-[#D8CBB7]">{{ $prod->initials }}</span>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <h4 class="text-xs sm:text-sm font-semibold truncate {{ $prod->is_active ? 'text-stone-900 dark:text-white' : 'line-through text-stone-400 dark:text-stone-500' }}">
                                            {{ $prod->name }}
                                        </h4>
                                        <div class="flex items-center gap-2 text-[11px] text-stone-500 dark:text-stone-400 mt-0.5">
                                            <span>{{ $prod->category->name ?? '-' }}</span>
                                            <span>&middot;</span>
                                            <span class="font-medium tabular-nums">Rp {{ number_format(\App\Services\TaxService::applyDisplayPrice((float) $prod->price, ['enabled' => (bool) $taxEnabled, 'name' => $taxName, 'rate' => (float) $tax, 'mode' => $taxMode]), 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center gap-2.5 shrink-0">
                                    <span class="text-[11px] font-semibold {{ $prod->is_active ? 'text-emerald-700 dark:text-emerald-400' : 'text-amber-700 dark:text-amber-400' }}">
                                        {{ $prod->is_active ? 'Tersedia' : 'Habis' }}
                                    </span>
                                    <button type="button" wire:click="toggleProductAvailability({{ $prod->id }})"
                                        aria-label="Ubah status {{ $prod->name }}"
                                        class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 {{ $prod->is_active ? 'bg-[#102F15] dark:bg-[#D8CBB7]' : 'bg-stone-300 dark:bg-white/20' }}">
                                        <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full shadow-sm transition duration-200 {{ $prod->is_active ? 'translate-x-5 bg-white dark:bg-[#0D1A0F]' : 'translate-x-0 bg-white' }}"></span>
                                    </button>
                                </div>
                            </div>
                        @empty
                            <p class="text-center py-10 text-stone-400 text-xs">Tidak ada menu ditemukan.</p>
                        @endforelse
                    @else
                        @forelse($allCategories as $cat)
                            <div class="flex items-center justify-between gap-3 p-3 rounded-xl border transition-colors {{ $cat->is_active ? 'bg-white dark:bg-[#141A18] border-stone-200/80 dark:border-white/10' : 'bg-stone-50 dark:bg-white/[0.02] border-dashed border-stone-300 dark:border-white/10' }}">
                                <div class="min-w-0">
                                    <h4 class="text-xs sm:text-sm font-semibold truncate {{ $cat->is_active ? 'text-stone-900 dark:text-white' : 'line-through text-stone-400 dark:text-stone-500' }}">
                                        {{ $cat->name }}
                                    </h4>
                                    <p class="text-[11px] text-stone-500 dark:text-stone-400 mt-0.5 tabular-nums">{{ $cat->products_count }} menu terkait</p>
                                </div>

                                <div class="flex items-center gap-2.5 shrink-0">
                                    <span class="text-[11px] font-semibold {{ $cat->is_active ? 'text-emerald-700 dark:text-emerald-400' : 'text-amber-700 dark:text-amber-400' }}">
                                        {{ $cat->is_active ? 'Aktif' : 'Disembunyikan' }}
                                    </span>
                                    <button type="button" wire:click="toggleCategoryAvailability({{ $cat->id }})"
                                        aria-label="Ubah status kategori {{ $cat->name }}"
                                        class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 {{ $cat->is_active ? 'bg-[#102F15] dark:bg-[#D8CBB7]' : 'bg-stone-300 dark:bg-white/20' }}">
                                        <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full shadow-sm transition duration-200 {{ $cat->is_active ? 'translate-x-5 bg-white dark:bg-[#0D1A0F]' : 'translate-x-0 bg-white' }}"></span>
                                    </button>
                                </div>
                            </div>
                        @empty
                            <p class="text-center py-10 text-stone-400 text-xs">Tidak ada kategori ditemukan.</p>
                        @endforelse
                    @endif
                </div>

                {{-- Footer --}}
                <div class="px-5 py-3.5 bg-stone-50/60 dark:bg-white/[0.02] border-t border-stone-200/80 dark:border-white/10 flex items-center justify-between text-xs">
                    <p class="text-stone-500 dark:text-stone-400 text-[11px]">Perubahan langsung diterapkan ke kasir.</p>
                    <button type="button" wire:click="closeAvailabilityModal"
                        class="px-4 py-2 bg-[#102F15] hover:bg-[#194320] dark:bg-[#D8CBB7] dark:hover:bg-white text-white dark:text-[#0D1A0F] rounded-lg font-semibold transition-colors cursor-pointer">
                        Selesai
                    </button>
                </div>
            </div>
        </div>
    </div>
@endif
