{{-- Search + Quick Horizontal Category Pills --}}
<div class="bg-white dark:bg-[#141A18] rounded-xl p-3 border border-stone-200/80 dark:border-white/10 space-y-2.5 shrink-0 transition-colors">
    <div class="relative">
        <input type="text" wire:model.live="search"
            wire:keydown.enter.prevent="scanBarcode"
            id="searchInput"
            placeholder="Cari menu atau scan barcode... (tekan /)"
            class="w-full pl-9 pr-9 py-2 text-xs sm:text-sm border border-stone-200 dark:border-white/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#102F15]/20 focus:border-[#102F15] dark:focus:border-[#D8CBB7] bg-stone-50/70 dark:bg-[#1B2220] text-stone-900 dark:text-white placeholder-stone-400 transition-colors"
            autocomplete="off">
        <svg class="w-4 h-4 text-stone-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
        </svg>
        @if(!empty($search))
            <button type="button" wire:click="clearSearch"
                class="absolute right-2.5 top-1/2 -translate-y-1/2 p-1 text-stone-400 hover:text-stone-700 dark:hover:text-stone-200 rounded cursor-pointer"
                title="Hapus pencarian" aria-label="Hapus pencarian">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        @endif
    </div>

    {{-- Horizontal Category Filter Pills (1-Tap Fast Access) --}}
    <div class="flex items-center gap-1.5 overflow-x-auto pb-0.5 scrollbar-none">
        <button type="button" wire:click="selectCategory('')"
            style="touch-action: manipulation;"
            class="px-3 py-1.5 rounded-lg text-xs font-medium whitespace-nowrap transition-colors cursor-pointer shrink-0 {{ $selectedCategory === '' ? 'bg-[#102F15] dark:bg-[#D8CBB7] text-white dark:text-[#0D1A0F] font-semibold' : 'bg-stone-100 dark:bg-white/[0.05] text-stone-600 dark:text-stone-300 hover:bg-stone-200/70 dark:hover:bg-white/10' }}">
            Semua <span class="opacity-75 tabular-nums">({{ $categories->sum('products_count') }})</span>
        </button>

        @foreach ($categories as $category)
            <button type="button" wire:click="selectCategory({{ $category->id }})"
                style="touch-action: manipulation;"
                class="px-3 py-1.5 rounded-lg text-xs font-medium whitespace-nowrap transition-colors cursor-pointer shrink-0 {{ (string)$selectedCategory === (string)$category->id ? 'bg-[#102F15] dark:bg-[#D8CBB7] text-white dark:text-[#0D1A0F] font-semibold' : 'bg-stone-100 dark:bg-white/[0.05] text-stone-600 dark:text-stone-300 hover:bg-stone-200/70 dark:hover:bg-white/10' }}">
                {{ $category->name }} <span class="opacity-75 tabular-nums">({{ $category->products_count }})</span>
            </button>
        @endforeach
    </div>
</div>

{{-- Scrollable Product Grid --}}
@php
    $posTaxCfg = [
        'enabled' => (bool) $taxEnabled,
        'name' => $taxName,
        'rate' => (float) $tax,
        'mode' => $taxMode,
    ];
@endphp
<div class="flex-1 overflow-y-auto pr-0.5 pb-6 min-h-0">
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-2.5 sm:gap-3">
        @forelse($products as $product)
            @php
                $inCartQty = $this->getCartQuantity($product->id);
                $isActive = (bool) $product->is_active;
                $displayPrice = \App\Services\TaxService::applyDisplayPrice((float) $product->price, $posTaxCfg);
            @endphp
            <button type="button"
                wire:key="product-{{ $isActive ? 'active' : 'inactive' }}-{{ $product->id }}"
                wire:click="addToCart({{ $product->id }})"
                style="touch-action: manipulation; -webkit-tap-highlight-color: transparent;"
                class="text-left rounded-xl p-2.5 border transition-all flex flex-col justify-between h-full relative overflow-hidden select-none {{ $isActive ? ($inCartQty > 0 ? 'bg-white dark:bg-[#141A18] border-[#102F15] dark:border-[#D8CBB7] ring-1 ring-[#102F15]/20 dark:ring-[#D8CBB7]/30 cursor-pointer active:scale-[0.98]' : 'bg-white dark:bg-[#141A18] border-stone-200/80 dark:border-white/10 hover:border-stone-300 dark:hover:border-white/20 cursor-pointer active:scale-[0.98]') : 'bg-stone-100/80 dark:bg-white/[0.02] border-dashed border-stone-300 dark:border-white/10 opacity-55 grayscale cursor-not-allowed' }}">

                {{-- Badge: In-Cart Qty or Habis --}}
                @if($isActive && $inCartQty > 0)
                    <span class="absolute top-2 right-2 z-10 bg-[#102F15] dark:bg-[#D8CBB7] text-white dark:text-[#0D1A0F] text-[10px] font-bold tabular-nums px-1.5 py-0.5 rounded-md shadow-sm">
                        {{ $inCartQty }}x
                    </span>
                @elseif(!$isActive)
                    <span class="absolute top-2 right-2 z-10 bg-stone-800/90 text-white text-[9px] font-semibold px-1.5 py-0.5 rounded uppercase tracking-wider">
                        Habis
                    </span>
                @endif

                <div class="w-full">
                    {{-- Image / Monogram Frame --}}
                    <div class="w-full aspect-[4/3] rounded-lg mb-2 overflow-hidden border flex items-center justify-center pointer-events-none {{ $product->image ? 'bg-[#F6F5F1] dark:bg-[#E7E4DC] border-stone-200/70 dark:border-white/10' : 'bg-[#F2EFE8] dark:bg-white/[0.04] border-stone-200/50 dark:border-white/[0.06]' }}">
                        @if ($product->image)
                            <img src="{{ Storage::url($product->image) }}"
                                alt="{{ $product->name }}"
                                loading="lazy"
                                class="w-full h-full object-contain p-2 mix-blend-multiply">
                        @else
                            <span class="text-lg sm:text-xl font-bold tracking-tight text-[#102F15]/75 dark:text-[#D8CBB7]/80">
                                {{ $product->initials }}
                            </span>
                        @endif
                    </div>

                    {{-- Menu Name --}}
                    <h3 class="font-semibold text-xs sm:text-[13px] line-clamp-2 leading-snug {{ $isActive ? 'text-stone-900 dark:text-white' : 'text-stone-500 dark:text-stone-400 line-through' }}">
                        {{ $product->name }}
                    </h3>
                </div>

                {{-- Price Row (Always Visible Across All Screen Sizes) --}}
                <div class="w-full flex items-center justify-between pt-2 mt-2 border-t border-stone-100 dark:border-white/[0.06]">
                    <span class="font-bold text-xs sm:text-[13px] tabular-nums {{ $isActive ? 'text-[#102F15] dark:text-[#D8CBB7]' : 'text-stone-400 dark:text-stone-500' }}">
                        Rp {{ number_format($displayPrice, 0, ',', '.') }}
                    </span>
                    @if($isActive)
                        <span class="w-6 h-6 rounded-md flex items-center justify-center {{ $inCartQty > 0 ? 'bg-[#102F15] dark:bg-[#D8CBB7] text-white dark:text-[#0D1A0F]' : 'bg-stone-100 dark:bg-white/[0.07] text-stone-600 dark:text-stone-300' }}">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                        </span>
                    @endif
                </div>
            </button>
        @empty
            <div class="col-span-full py-16 text-center bg-white dark:bg-[#141A18] rounded-xl border border-stone-200/80 dark:border-white/10">
                <p class="text-stone-600 dark:text-stone-300 font-medium text-sm">Menu tidak ditemukan</p>
                <p class="text-stone-400 dark:text-stone-500 text-xs mt-1">Coba kata kunci lain atau pilih kategori Semua</p>
            </div>
        @endforelse
    </div>
</div>
