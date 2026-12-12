<div class="min-h-screen bg-[#F7F7F5] dark:bg-[#0D1110] transition-colors duration-200">
    @include('livewire.includes.sidebar')

    <div class="main-content-layout flex flex-col min-h-screen">
        @include('livewire.includes.header', [
            'title' => 'HPP & Margin',
            'subtitle' => 'Pantau modal resep, margin menu, dan simulasi penetapan harga',
        ])

        <main class="p-4 sm:p-6 space-y-5 flex-1 max-w-[1600px] w-full mx-auto">

            {{-- KPI SUMMARY CARDS --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                {{-- 1. Rata-Rata Margin --}}
                <div class="bg-white dark:bg-[#141A18] p-5 rounded-xl border border-stone-200/80 dark:border-white/10 transition-colors">
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <span class="text-xs font-medium text-stone-500 dark:text-stone-400">Rata-Rata Margin</span>
                        <span class="text-[11px] font-semibold px-2 py-0.5 rounded-md {{ $avgMargin >= 50 ? 'bg-emerald-50 dark:bg-emerald-500/15 text-emerald-700 dark:text-emerald-300' : 'bg-amber-50 dark:bg-amber-500/15 text-amber-700 dark:text-amber-300' }}">
                            {{ $avgMargin >= 50 ? 'Sehat' : 'Perlu Pantau' }}
                        </span>
                    </div>
                    <p class="text-2xl font-bold text-stone-900 dark:text-white tabular-nums tracking-tight">{{ number_format($avgMargin, 1) }}%</p>
                    <p class="text-[11px] text-stone-400 dark:text-stone-500 mt-1">Persentase margin rata-rata menu</p>
                </div>

                {{-- 2. Rata-Rata Profit / Porsi --}}
                <div class="bg-white dark:bg-[#141A18] p-5 rounded-xl border border-stone-200/80 dark:border-white/10 transition-colors">
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <span class="text-xs font-medium text-stone-500 dark:text-stone-400">Rata-Rata Profit</span>
                        <span class="text-[11px] font-medium px-2 py-0.5 rounded-md bg-stone-100 dark:bg-white/[0.07] text-stone-600 dark:text-stone-300">Per Porsi</span>
                    </div>
                    <p class="text-2xl font-bold text-stone-900 dark:text-white tabular-nums tracking-tight truncate">Rp {{ number_format($avgProfitPerItem, 0, ',', '.') }}</p>
                    <p class="text-[11px] text-stone-400 dark:text-stone-500 mt-1">Keuntungan kotor rata-rata per item</p>
                </div>

                {{-- 3. Rata-Rata Food Cost --}}
                <div class="bg-white dark:bg-[#141A18] p-5 rounded-xl border border-stone-200/80 dark:border-white/10 transition-colors">
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <span class="text-xs font-medium text-stone-500 dark:text-stone-400">Rata-Rata Food Cost</span>
                        <span class="text-[11px] font-semibold px-2 py-0.5 rounded-md {{ $avgFoodCost <= 35 ? 'bg-emerald-50 dark:bg-emerald-500/15 text-emerald-700 dark:text-emerald-300' : 'bg-amber-50 dark:bg-amber-500/15 text-amber-700 dark:text-amber-300' }}">
                            {{ $avgFoodCost <= 35 ? 'Ideal (<= 35%)' : 'Tinggi (> 35%)' }}
                        </span>
                    </div>
                    <p class="text-2xl font-bold text-stone-900 dark:text-white tabular-nums tracking-tight">{{ number_format($avgFoodCost, 1) }}%</p>
                    <p class="text-[11px] text-stone-400 dark:text-stone-500 mt-1">Rasio modal bahan terhadap harga jual</p>
                </div>

                {{-- 4. Margin Kritis --}}
                <div class="bg-white dark:bg-[#141A18] p-5 rounded-xl border border-stone-200/80 dark:border-white/10 transition-colors">
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <span class="text-xs font-medium text-stone-500 dark:text-stone-400">Margin Tipis (&lt; 35%)</span>
                        <span class="text-[11px] font-semibold px-2 py-0.5 rounded-md {{ $lowMarginCount > 0 ? 'bg-rose-50 dark:bg-rose-500/15 text-rose-700 dark:text-rose-300' : 'bg-emerald-50 dark:bg-emerald-500/15 text-emerald-700 dark:text-emerald-300' }}">
                            {{ $lowMarginCount > 0 ? 'Perlu Review' : 'Semua Aman' }}
                        </span>
                    </div>
                    <p class="text-2xl font-bold {{ $lowMarginCount > 0 ? 'text-rose-600 dark:text-rose-400' : 'text-stone-900 dark:text-white' }} tabular-nums tracking-tight">
                        {{ $lowMarginCount }} <span class="text-sm font-medium text-stone-500 dark:text-stone-400">menu</span>
                    </p>
                    <p class="text-[11px] text-stone-400 dark:text-stone-500 mt-1">Menu yang perlu evaluasi harga/resep</p>
                </div>
            </div>

            {{-- TOP CONTROL BAR --}}
            <div class="bg-white dark:bg-[#141A18] rounded-xl border border-stone-200/80 dark:border-white/10 transition-colors p-4 sm:p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-3.5">
                <div>
                    <h2 class="text-sm sm:text-base font-semibold text-stone-900 dark:text-white tracking-tight">
                        {{ $showCalculator ? 'Kalkulator Resep & Simulasi HPP' : 'Daftar HPP & Margin Menu' }}
                    </h2>
                    <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">
                        {{ $showCalculator ? 'Hitung modal bahan, alokasi overhead, dan simulasi harga jual optimal' : 'Bandingkan modal bahan, harga jual, dan margin per menu' }}
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                    @if(!$showCalculator)
                        {{-- Filter Kategori --}}
                        <div class="relative w-full sm:w-52">
                            <select wire:model.live="categoryFilter" aria-label="Filter Kategori"
                                class="appearance-none w-full pl-3.5 pr-9 py-2 text-xs sm:text-sm font-medium border border-stone-200 dark:border-white/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#102F15]/20 focus:border-[#102F15] dark:focus:border-[#D8CBB7] bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white cursor-pointer">
                                <option value="">Semua Kategori</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                            <svg class="w-4 h-4 text-stone-400 pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>

                        {{-- Search Input --}}
                        <div class="relative w-full sm:w-56">
                            <input type="text" wire:model.live.debounce.300ms="search"
                                placeholder="Cari menu atau SKU..."
                                class="w-full pl-9 pr-3.5 py-2 text-xs sm:text-sm border border-stone-200 dark:border-white/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#102F15]/20 focus:border-[#102F15] dark:focus:border-[#D8CBB7] bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white placeholder-stone-400">
                            <svg class="w-4 h-4 text-stone-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                    @endif

                    <button type="button" wire:click="toggleCalculator"
                        class="inline-flex items-center justify-center gap-1.5 px-4 py-2 text-xs sm:text-sm font-semibold rounded-lg transition-colors cursor-pointer shrink-0 {{ $showCalculator ? 'border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] text-stone-800 dark:text-stone-200 hover:bg-stone-50 dark:hover:bg-white/5' : 'bg-[#102F15] hover:bg-[#194320] dark:bg-[#D8CBB7] dark:hover:bg-white text-white dark:text-[#0D1A0F]' }}">
                        @if($showCalculator)
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                            <span>Kembali ke Daftar</span>
                        @else
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                            <span>Kalkulator HPP</span>
                        @endif
                    </button>
                </div>
            </div>

            @if(!$showCalculator)
            {{-- TABLE SECTION --}}
            <div class="bg-white dark:bg-[#141A18] rounded-xl border border-stone-200/80 dark:border-white/10 transition-colors overflow-hidden">
                <div class="admin-table-wrap scrollbar-thin" tabindex="0" role="region" aria-label="Daftar HPP Menu">
                    <table class="w-full text-left border-collapse min-w-[760px]">
                        <thead class="bg-stone-50/80 dark:bg-white/[0.02] text-[11px] uppercase tracking-wider text-stone-500 dark:text-stone-400 font-semibold border-b border-stone-200/80 dark:border-white/10">
                            <tr>
                                <th class="px-5 py-3">Menu</th>
                                <th class="px-4 py-3">Kategori</th>
                                <th class="px-4 py-3 text-right">Modal (HPP)</th>
                                <th class="px-4 py-3 text-right">Harga Jual</th>
                                <th class="px-4 py-3 text-right">Profit / Porsi</th>
                                <th class="px-4 py-3 text-center">Margin</th>
                                <th class="px-5 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100 dark:divide-white/[0.06] text-xs sm:text-sm">
                            @forelse($products as $product)
                                @php
                                    $hpp = (float) $product->harga_beli;
                                    $jual = (float) $product->price;
                                    $profit = max(0, $jual - $hpp);
                                    $margin = $jual > 0 ? ($profit / $jual) * 100 : 0;
                                @endphp
                                <tr class="hover:bg-stone-50/70 dark:hover:bg-white/[0.02] transition-colors">
                                    <td class="px-5 py-3.5 whitespace-nowrap">
                                        <div class="flex items-center gap-3">
                                            <div class="shrink-0 h-10 w-10 rounded-lg overflow-hidden border border-stone-200/80 dark:border-white/10 {{ $product->image ? 'bg-[#F6F5F1] dark:bg-[#E7E4DC]' : 'bg-[#F2EFE8] dark:bg-white/[0.04]' }} flex items-center justify-center">
                                                @if ($product->image)
                                                    <img class="h-full w-full object-contain p-1 mix-blend-multiply" src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}">
                                                @else
                                                    <span class="text-xs font-bold tracking-tight text-[#102F15] dark:text-[#D8CBB7]">{{ $product->initials }}</span>
                                                @endif
                                            </div>
                                            <div class="min-w-0">
                                                <div class="font-medium text-stone-900 dark:text-white truncate max-w-[200px] sm:max-w-none">{{ $product->name }}</div>
                                                <div class="text-[11px] font-mono text-stone-400 dark:text-stone-500">{{ $product->sku }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3.5 whitespace-nowrap text-stone-600 dark:text-stone-300 text-xs">
                                        {{ $product->category->name ?? '-' }}
                                    </td>
                                    <td class="px-4 py-3.5 whitespace-nowrap text-right font-medium text-stone-700 dark:text-stone-300 tabular-nums">
                                        Rp {{ number_format($hpp, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3.5 whitespace-nowrap text-right font-semibold text-stone-900 dark:text-white tabular-nums">
                                        Rp {{ number_format($jual, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3.5 whitespace-nowrap text-right font-semibold text-emerald-700 dark:text-emerald-400 tabular-nums">
                                        +Rp {{ number_format($profit, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3.5 whitespace-nowrap text-center">
                                        @if($margin >= 50)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold tabular-nums bg-emerald-50 dark:bg-emerald-500/15 text-emerald-700 dark:text-emerald-300">
                                                {{ number_format($margin, 1) }}%
                                            </span>
                                        @elseif($margin >= 35)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold tabular-nums bg-amber-50 dark:bg-amber-500/15 text-amber-700 dark:text-amber-300">
                                                {{ number_format($margin, 1) }}%
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold tabular-nums bg-rose-50 dark:bg-rose-500/15 text-rose-700 dark:text-rose-300">
                                                {{ number_format($margin, 1) }}%
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3.5 whitespace-nowrap text-right">
                                        <button type="button" wire:click="editProductInCalculator({{ $product->id }})"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-white/[0.03] text-stone-800 dark:text-stone-200 hover:bg-stone-50 dark:hover:bg-white/[0.08] text-xs font-medium transition-colors cursor-pointer">
                                            Hitung HPP
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-14 text-center">
                                        <p class="text-stone-500 dark:text-stone-400 font-medium text-sm">Menu tidak ditemukan.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($products->hasPages())
                <div class="px-5 py-3.5 border-t border-stone-200/80 dark:border-white/10">
                    {{ $products->links() }}
                </div>
                @endif
            </div>
            @else
            {{-- CALCULATOR VIEW --}}
            <div class="w-full space-y-5">

                {{-- CARD 1: INPUT DATA PRODUK & KOMPONEN BAHAN BAKU --}}
                <div class="bg-white dark:bg-[#141A18] rounded-xl border border-stone-200/80 dark:border-white/10 p-5 sm:p-6 transition-colors space-y-6">

                    {{-- Form Header: Pilih Menu & Nama Produk --}}
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
                        <div class="lg:col-span-5" x-data="{
                            open: false,
                            search: '',
                            products: @js($allProducts->map(fn($p) => ['id' => (string)$p->id, 'name' => $p->name])),
                            selectedId: @entangle('selected_product_id').live,
                            get selectedName() {
                                if (!this.selectedId) return '-- Pilih Menu Cafe --';
                                let item = this.products.find(p => p.id == this.selectedId);
                                return item ? item.name : '-- Pilih Menu Cafe --';
                            },
                            get filteredProducts() {
                                if (!this.search) return this.products;
                                return this.products.filter(p => p.name.toLowerCase().includes(this.search.toLowerCase()));
                            },
                            select(id) {
                                this.selectedId = id;
                                this.open = false;
                                this.search = '';
                            }
                        }" @click.outside="open = false">
                            <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Pilih Dari Daftar Menu</label>

                            <div class="relative">
                                <button type="button" @click="open = !open; if(open) $nextTick(() => $refs.searchInput.focus())"
                                    class="w-full px-3.5 py-2 text-sm text-left border border-stone-200 dark:border-white/10 rounded-lg bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-[#102F15]/20 flex items-center justify-between cursor-pointer">
                                    <span class="truncate font-medium" :class="!selectedId ? 'text-stone-400 dark:text-stone-500' : ''" x-text="selectedName"></span>
                                    <svg class="w-4 h-4 text-stone-400 ml-2 shrink-0 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>

                                <div x-show="open" x-transition.origin.top.duration.150ms
                                    class="absolute left-0 right-0 top-full mt-1.5 z-40 bg-white dark:bg-[#151B19] rounded-xl border border-stone-200 dark:border-white/10 shadow-lg overflow-hidden" style="display: none;">
                                    <div class="p-2 border-b border-stone-100 dark:border-white/[0.06] bg-stone-50/70 dark:bg-white/[0.02]">
                                        <div class="relative">
                                            <svg class="w-4 h-4 text-stone-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                            </svg>
                                            <input type="text" x-model="search" x-ref="searchInput" @keydown.escape="open = false"
                                                placeholder="Cari nama menu..."
                                                class="w-full pl-9 pr-3 py-1.5 text-xs bg-white dark:bg-[#1B2220] border border-stone-200 dark:border-white/10 rounded-lg text-stone-900 dark:text-white focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                                        </div>
                                    </div>

                                    <div class="max-h-60 overflow-y-auto divide-y divide-stone-100 dark:divide-white/[0.05]">
                                        <div @click="select('')" class="px-3.5 py-2 text-xs font-medium text-stone-500 dark:text-stone-400 hover:bg-stone-50 dark:hover:bg-white/[0.04] cursor-pointer flex items-center justify-between">
                                            <span>-- Pilih Menu Cafe --</span>
                                            <template x-if="!selectedId">
                                                <svg class="w-4 h-4 text-[#102F15] dark:text-[#D8CBB7]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                            </template>
                                        </div>

                                        <template x-for="p in filteredProducts" :key="p.id">
                                            <div @click="select(p.id)" class="px-3.5 py-2 text-xs text-stone-800 dark:text-stone-200 hover:bg-stone-50 dark:hover:bg-white/[0.04] cursor-pointer flex items-center justify-between"
                                                :class="selectedId == p.id ? 'bg-[#102F15]/5 dark:bg-[#D8CBB7]/10 text-[#102F15] dark:text-[#D8CBB7] font-semibold' : 'font-medium'">
                                                <span x-text="p.name"></span>
                                                <template x-if="selectedId == p.id">
                                                    <svg class="w-4 h-4 text-[#102F15] dark:text-[#D8CBB7]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                                </template>
                                            </div>
                                        </template>

                                        <div x-show="filteredProducts.length === 0" class="px-4 py-5 text-xs text-center text-stone-400">
                                            Menu tidak ditemukan.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="lg:col-span-7">
                            <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Nama Produk / Menu</label>
                            <div class="flex flex-col sm:flex-row gap-2.5">
                                <input type="text" wire:model="nama_produk"
                                    placeholder="Contoh: Es Kopi Susu Cemara, Butter Croissant"
                                    class="flex-1 px-3.5 py-2 text-sm border border-stone-200 dark:border-white/10 rounded-lg bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-[#102F15]/20 focus:border-[#102F15] dark:focus:border-[#D8CBB7] font-medium">

                                <button type="button" wire:click="analyzeWithAI" wire:loading.attr="disabled" wire:target="analyzeWithAI"
                                    class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-[#102F15] hover:bg-[#194320] dark:bg-[#D8CBB7] dark:hover:bg-white text-white dark:text-[#0D1A0F] font-semibold text-xs sm:text-sm transition-colors disabled:opacity-70 disabled:cursor-not-allowed cursor-pointer shrink-0">
                                    <span wire:loading.remove wire:target="analyzeWithAI" class="inline-flex items-center gap-1.5">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                        </svg>
                                        <span>Estimasi Resep AI</span>
                                    </span>
                                    <span wire:loading.flex wire:target="analyzeWithAI" class="items-center gap-2">
                                        <svg class="animate-spin h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        <span>Menganalisis...</span>
                                    </span>
                                </button>
                            </div>
                            @error('nama_produk') <span class="text-rose-600 dark:text-rose-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    {{-- List Biaya Bahan Baku --}}
                    <div class="space-y-3">
                        <div>
                            <h3 class="text-sm font-semibold text-stone-900 dark:text-white">Komponen Bahan Baku</h3>
                            <p class="text-xs text-stone-500 dark:text-stone-400">Rincian takaran per porsi dan harga beli bahan dari supplier</p>
                        </div>

                        @php
                            $masterCatalogJson = isset($masterIngredients)
                                ? $masterIngredients->map(fn ($m) => [
                                    'id' => $m->id,
                                    'name' => $m->name,
                                    'category' => $m->category ?: 'Lainnya',
                                    'stock_label' => number_format((float) $m->stock, fmod((float) $m->stock, 1) == 0 ? 0 : 1, ',', '.') . ' ' . $m->unit,
                                    'price_label' => 'Rp ' . number_format((float) $m->buy_price, 0, ',', '.') . '/' . rtrim(rtrim(number_format((float) ($m->buy_amount ?: 1), 2, ',', '.'), '0'), ',') . ' ' . $m->buy_unit,
                                ])->values()->all()
                                : [];
                        @endphp
                        <div class="rounded-xl border border-stone-200/80 dark:border-white/10 bg-stone-50/50 dark:bg-white/[0.02]"
                             x-data="{ masterList: @js($masterCatalogJson) }">
                            <div class="hidden md:grid grid-cols-12 gap-3 px-4 py-2.5 text-[11px] font-semibold text-stone-500 dark:text-stone-400 uppercase tracking-wider border-b border-stone-200/80 dark:border-white/10 bg-stone-100/70 dark:bg-white/[0.03] rounded-t-xl">
                                <div class="col-span-3">Nama Bahan</div>
                                <div class="col-span-3">Takaran / Porsi</div>
                                <div class="col-span-4">Harga Beli Supplier</div>
                                <div class="col-span-2 text-right pr-8">Modal</div>
                            </div>

                            <div class="divide-y divide-stone-200/70 dark:divide-white/[0.06]">
                                @foreach($bahan_baku as $index => $bahan)
                                @php
                                    $rowEval = \App\Services\HppUnitService::evaluate(
                                        $bahan['satuan_takaran'] ?? 'gram',
                                        $bahan['satuan_beli'] ?? 'kg'
                                    );
                                    $unitWarning = $rowEval['warning'];
                                @endphp
                                <div wire:key="ingredient-row-{{ $index }}"
                                     class="p-3.5 sm:px-4 grid grid-cols-1 md:grid-cols-12 gap-3 items-center relative transition-colors {{ $unitWarning ? 'bg-amber-50/60 dark:bg-amber-950/20' : '' }}"
                                     x-data="{
                                         rowIdx: {{ $index }},
                                         isFocused: false,
                                         syncTimer: null,
                                         lastSynced: null,
                                         displayVal: '',
                                         formatNum(val) {
                                             let clean = String(val ?? '').replace(/\D/g, '');
                                             return clean ? new Intl.NumberFormat('id-ID').format(parseInt(clean, 10)) : '';
                                         },
                                         parseNum(val) {
                                             let clean = String(val ?? '').replace(/\D/g, '');
                                             return clean ? parseInt(clean, 10) : '';
                                         },
                                         onInput(val) {
                                             this.displayVal = this.formatNum(val);
                                             const num = this.parseNum(val);
                                             clearTimeout(this.syncTimer);
                                             this.syncTimer = setTimeout(() => {
                                                 if (num !== this.lastSynced) {
                                                     this.lastSynced = num;
                                                     $wire.set('bahan_baku.' + this.rowIdx + '.harga_beli', num);
                                                 }
                                             }, 400);
                                         },
                                         flush() {
                                             clearTimeout(this.syncTimer);
                                             const num = this.parseNum(this.displayVal);
                                             if (num !== this.lastSynced) {
                                                 this.lastSynced = num;
                                                 $wire.set('bahan_baku.' + this.rowIdx + '.harga_beli', num);
                                             }
                                         },
                                         init() {
                                             const initVal = $wire.get('bahan_baku.' + this.rowIdx + '.harga_beli');
                                             this.lastSynced = (initVal !== '' && initVal !== null && initVal !== undefined && Number(initVal) > 0) ? Math.round(Number(initVal)) : '';
                                             this.displayVal = this.lastSynced !== '' ? this.formatNum(this.lastSynced) : '';

                                             this.$watch(() => $wire.bahan_baku?.[this.rowIdx]?.harga_beli, (serverVal) => {
                                                 if (this.isFocused) return;
                                                 const normalized = (serverVal !== '' && serverVal !== null && serverVal !== undefined && Number(serverVal) > 0) ? Math.round(Number(serverVal)) : '';
                                                 if (normalized !== this.lastSynced) {
                                                     this.lastSynced = normalized;
                                                     this.displayVal = normalized !== '' ? this.formatNum(normalized) : '';
                                                 }
                                             });
                                         }
                                     }">

                                    {{-- Nama Bahan (Single-Line Precision Combobox terhubung ke Master Stok) --}}
                                    <div class="md:col-span-3 pr-8 md:pr-0"
                                         x-data="{
                                             open: false,
                                             q: @entangle('bahan_baku.' . $index . '.nama'),
                                             get filtered() {
                                                 const needle = String(this.q || '').trim().toLowerCase();
                                                 if (!needle) return this.masterList.slice(0, 14);
                                                 return this.masterList.filter(m =>
                                                     m.name.toLowerCase().includes(needle) ||
                                                     m.category.toLowerCase().includes(needle)
                                                 ).slice(0, 14);
                                             },
                                             pick(item) {
                                                 this.q = item.name;
                                                 this.open = false;
                                                 $wire.selectMasterIngredient({{ $index }}, item.id);
                                             }
                                         }"
                                         @click.outside="open = false">
                                        <label class="block md:hidden text-[11px] font-medium text-stone-500 dark:text-stone-400 mb-1">Nama Bahan</label>
                                        <div class="relative">
                                            <input type="text"
                                                x-model="q"
                                                @focus="open = true"
                                                @input="open = true"
                                                @keydown.escape="open = false"
                                                placeholder="Ketik / pilih bahan stok..."
                                                class="w-full h-[38px] pl-3 {{ !empty($bahan['ingredient_id']) ? 'pr-11' : 'pr-8' }} text-xs sm:text-sm border border-stone-200 dark:border-white/10 rounded-lg bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white placeholder-stone-400 focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">

                                            <div class="absolute inset-y-0 right-1.5 flex items-center gap-1">
                                                @if(!empty($bahan['ingredient_id']))
                                                    <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0" title="Terhubung ke Master Stok Bahan Baku"></span>
                                                @endif
                                                <button type="button"
                                                    @click="open = !open"
                                                    tabindex="-1"
                                                    title="Pilih dari Master Bahan Baku"
                                                    aria-label="Pilih dari Master Bahan Baku"
                                                    class="p-1 rounded text-stone-400 hover:text-stone-700 dark:hover:text-stone-200 transition-colors cursor-pointer">
                                                    <svg class="w-3.5 h-3.5 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                                    </svg>
                                                </button>
                                            </div>

                                            <div x-show="open && masterList.length > 0"
                                                 x-transition.origin.top.duration.120ms
                                                 x-cloak
                                                 class="absolute left-0 top-full mt-1.5 w-full min-w-[260px] z-40 bg-white dark:bg-[#151B19] rounded-xl border border-stone-200 dark:border-white/10 shadow-xl overflow-hidden">
                                                <div class="px-3 py-1.5 text-[10px] font-semibold uppercase tracking-wider text-stone-400 bg-stone-50/80 dark:bg-white/[0.03] border-b border-stone-100 dark:border-white/[0.06] flex items-center justify-between">
                                                    <span>Master Bahan Baku</span>
                                                    <span class="normal-case font-normal text-stone-400">Klik untuk isi otomatis</span>
                                                </div>
                                                <div class="max-h-52 overflow-y-auto divide-y divide-stone-100 dark:divide-white/[0.05]">
                                                    <template x-for="item in filtered" :key="item.id">
                                                        <button type="button"
                                                            @mousedown.prevent="pick(item)"
                                                            class="w-full px-3 py-2 text-left hover:bg-stone-50 dark:hover:bg-white/[0.05] transition-colors flex items-center justify-between gap-2 cursor-pointer">
                                                            <div class="min-w-0">
                                                                <div class="text-xs font-medium text-stone-900 dark:text-stone-100 truncate" x-text="item.name"></div>
                                                                <div class="text-[10px] text-stone-400 truncate" x-text="item.category + ' · ' + item.price_label"></div>
                                                            </div>
                                                            <span class="text-[10px] font-medium px-1.5 py-0.5 rounded bg-stone-100 dark:bg-white/[0.07] text-stone-600 dark:text-stone-300 tabular-nums shrink-0" x-text="item.stock_label"></span>
                                                        </button>
                                                    </template>
                                                    <div x-show="filtered.length === 0" class="px-3 py-2.5 text-[11px] text-stone-400">
                                                        Bahan baru — akan otomatis masuk Master Stok saat resep disimpan.
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Takaran Resep --}}
                                    <div class="md:col-span-3">
                                        <label class="block md:hidden text-[11px] font-medium text-stone-500 dark:text-stone-400 mb-1">Takaran / Porsi</label>
                                        <div class="flex items-center gap-1.5">
                                            <input type="number" step="any" wire:model.live.debounce.400ms="bahan_baku.{{ $index }}.takaran" wire:change="calculateSubtotal({{ $index }})"
                                                placeholder="0"
                                                class="w-5/12 h-[38px] px-2.5 text-xs sm:text-sm font-semibold tabular-nums border border-stone-200 dark:border-white/10 rounded-lg bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                                            <div class="relative w-7/12">
                                                <select wire:model.live="bahan_baku.{{ $index }}.satuan_takaran"
                                                    class="appearance-none w-full h-[38px] px-2.5 pr-7 text-xs sm:text-sm font-medium border rounded-lg bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white cursor-pointer focus:outline-none {{ $unitWarning ? 'border-amber-400 dark:border-amber-500/70' : 'border-stone-200 dark:border-white/10 focus:border-[#102F15] dark:focus:border-[#D8CBB7]' }}">
                                                    <option value="gram">Gram (gr)</option>
                                                    <option value="ml">Mililiter (ml)</option>
                                                    <option value="pcs">Pcs / Butir</option>
                                                    <option value="sachet">Sachet</option>
                                                </select>
                                                <svg class="w-3.5 h-3.5 text-stone-400 pointer-events-none absolute right-2 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" /></svg>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Harga Beli Supplier --}}
                                    <div class="md:col-span-4">
                                        <label class="block md:hidden text-[11px] font-medium text-stone-500 dark:text-stone-400 mb-1">Harga Beli Supplier</label>
                                        <div class="flex items-center gap-1.5">
                                            <div class="relative flex-1 min-w-0">
                                                <span class="absolute inset-y-0 left-0 flex items-center pl-2.5 text-[11px] font-medium text-stone-400 pointer-events-none">Rp</span>
                                                <input type="text"
                                                    inputmode="numeric"
                                                    x-model="displayVal"
                                                    @focus="isFocused = true"
                                                    @input="onInput($event.target.value)"
                                                    @blur="isFocused = false; flush()"
                                                    @keydown.enter.prevent="flush(); $event.target.blur()"
                                                    placeholder="0"
                                                    class="w-full h-[38px] pl-8 pr-2 text-xs sm:text-sm font-semibold tabular-nums border border-stone-200 dark:border-white/10 rounded-lg bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                                            </div>
                                            <span class="text-xs text-stone-400 shrink-0">/</span>
                                            <input type="number" step="any" wire:model.live.debounce.400ms="bahan_baku.{{ $index }}.jumlah_beli" wire:change="calculateSubtotal({{ $index }})"
                                                placeholder="1"
                                                class="w-[4.5rem] h-[38px] shrink-0 px-2 text-xs sm:text-sm font-semibold text-center tabular-nums border border-stone-200 dark:border-white/10 rounded-lg bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                                            <div class="relative w-[5.5rem] shrink-0">
                                                <select wire:model.live="bahan_baku.{{ $index }}.satuan_beli"
                                                    class="appearance-none w-full h-[38px] px-2.5 pr-7 text-xs sm:text-sm font-medium border rounded-lg bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white cursor-pointer focus:outline-none {{ $unitWarning ? 'border-amber-400 dark:border-amber-500/70' : 'border-stone-200 dark:border-white/10 focus:border-[#102F15] dark:focus:border-[#D8CBB7]' }}">
                                                    <option value="kg">Kg</option>
                                                    <option value="gram">Gram</option>
                                                    <option value="liter">Liter</option>
                                                    <option value="ml">Ml</option>
                                                    <option value="pcs">Pcs</option>
                                                    <option value="sachet">Sachet</option>
                                                    @if(in_array($bahan['satuan_beli'] ?? '', ['pack', 'botol', 'kaleng', 'dus'], true))
                                                        <option value="{{ $bahan['satuan_beli'] }}">{{ ucfirst($bahan['satuan_beli']) }}</option>
                                                    @endif
                                                </select>
                                                <svg class="w-3.5 h-3.5 text-stone-400 pointer-events-none absolute right-2 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" /></svg>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Modal per Porsi --}}
                                    <div class="md:col-span-2 flex md:block items-center justify-between md:text-right md:pr-8 pt-2 md:pt-0 border-t md:border-t-0 border-stone-200/70 dark:border-white/[0.06]">
                                        <span class="block md:hidden text-xs font-medium text-stone-500">Modal Bahan</span>
                                        <div>
                                            @if($unitWarning)
                                                <div class="text-xs font-semibold text-amber-700 dark:text-amber-400">Satuan tidak cocok</div>
                                                <span class="text-[10px] text-amber-600/80 dark:text-amber-400/70 hidden md:inline">perlu disesuaikan</span>
                                            @else
                                                <div class="text-sm font-bold text-stone-900 dark:text-white tabular-nums">Rp {{ number_format((float) ($bahan['subtotal'] ?? 0), 0, ',', '.') }}</div>
                                                <span class="text-[10px] text-stone-400 hidden md:inline">per porsi</span>
                                            @endif
                                        </div>
                                    </div>

                                    {{-- Tombol Hapus --}}
                                    <button type="button" wire:click="removeIngredientRow({{ $index }})"
                                        class="absolute right-3 top-3.5 md:top-[1.2rem] p-1.5 text-stone-400 hover:text-rose-600 dark:hover:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-500/10 rounded-lg transition-colors cursor-pointer"
                                        title="Hapus Bahan" aria-label="Hapus Bahan">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>

                                    {{-- Inline Unit Mismatch Warning + 1-Click Fix --}}
                                    @if($unitWarning)
                                        <div class="md:col-span-12 flex flex-col sm:flex-row sm:items-center justify-between gap-2 px-3 py-2 rounded-lg bg-amber-100/80 dark:bg-amber-500/10 border border-amber-300/80 dark:border-amber-500/30 text-amber-900 dark:text-amber-200">
                                            <div class="flex items-start sm:items-center gap-2 text-[11px] leading-relaxed">
                                                <svg class="w-4 h-4 text-amber-600 dark:text-amber-400 shrink-0 mt-0.5 sm:mt-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                                                </svg>
                                                <span>{{ $unitWarning['message'] }}</span>
                                            </div>
                                            <button type="button" wire:click="fixIngredientUnit({{ $index }})"
                                                class="px-2.5 py-1 rounded-md bg-amber-700 hover:bg-amber-800 dark:bg-amber-400 dark:hover:bg-amber-300 text-white dark:text-stone-950 text-[11px] font-semibold transition-colors whitespace-nowrap self-start sm:self-auto shrink-0 cursor-pointer">
                                                {{ $unitWarning['fix_label'] }}
                                            </button>
                                        </div>
                                    @endif
                                </div>
                                @endforeach
                            </div>

                            @if(count($bahan_baku) == 0)
                            <div class="p-8 text-center text-stone-500 dark:text-stone-400 text-xs sm:text-sm">
                                Belum ada bahan baku. Tambahkan secara manual atau gunakan Estimasi Resep AI.
                            </div>
                            @endif

                            <div class="p-3 bg-white dark:bg-[#141A18] border-t border-stone-200/80 dark:border-white/10 rounded-b-xl">
                                <button type="button" wire:click="addIngredientRow"
                                    class="w-full py-2 border border-dashed border-stone-300 dark:border-white/15 rounded-lg text-stone-700 dark:text-stone-300 font-semibold text-xs hover:bg-stone-50 dark:hover:bg-white/[0.03] hover:border-[#102F15] dark:hover:border-[#D8CBB7] transition-colors inline-flex justify-center items-center gap-1.5 cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                    </svg>
                                    <span>Tambah Bahan Baku</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- CARD 1.5: ALOKASI BIAYA TETAP / OVERHEAD --}}
                @php $calc = $this->hppCalculation; @endphp
                <div class="bg-white dark:bg-[#141A18] rounded-xl border border-stone-200/80 dark:border-white/10 p-5 sm:p-6 transition-colors" x-data="{ expanded: true }">
                    <div class="flex items-center justify-between gap-3 cursor-pointer" @click="expanded = !expanded">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="text-sm sm:text-base font-semibold text-stone-900 dark:text-white tracking-tight">Alokasi Biaya Tetap / Overhead</h2>
                                @if($mode_alokasi_ops === 'rincian' && ($calc['totalBiayaTetapBulanan'] ?? 0) > 0)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-semibold tabular-nums bg-stone-100 dark:bg-white/[0.07] text-stone-700 dark:text-stone-200">
                                        Rp {{ number_format($calc['totalBiayaTetapBulanan'], 0, ',', '.') }} / bln
                                    </span>
                                @endif
                            </div>
                            <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">Bagi beban operasional bulanan (sewa, gaji, listrik) ke harga modal per porsi</p>
                        </div>
                        <button type="button" aria-label="Buka atau tutup alokasi overhead"
                            class="p-2 text-stone-400 hover:text-stone-700 dark:hover:text-stone-200 bg-stone-100 dark:bg-white/[0.06] rounded-lg transition-colors cursor-pointer shrink-0">
                            <svg class="w-4 h-4 transition-transform duration-200" :class="expanded ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                    </div>

                    <div x-show="expanded" x-collapse class="mt-5 space-y-4">
                        {{-- Mode Alokasi --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <button type="button" wire:click="setModeAlokasi('rincian')"
                                class="p-3.5 rounded-xl border text-left transition-all flex items-center gap-3 cursor-pointer {{ $mode_alokasi_ops === 'rincian' ? 'border-[#102F15] dark:border-[#D8CBB7] bg-[#102F15]/[0.04] dark:bg-[#D8CBB7]/[0.06]' : 'border-stone-200 dark:border-white/10 bg-stone-50/50 dark:bg-white/[0.02] hover:border-stone-300 dark:hover:border-white/20' }}">
                                <div class="w-4 h-4 rounded-full border-2 flex items-center justify-center shrink-0 {{ $mode_alokasi_ops === 'rincian' ? 'border-[#102F15] dark:border-[#D8CBB7] bg-[#102F15] dark:bg-[#D8CBB7]' : 'border-stone-300 dark:border-white/20' }}">
                                    @if($mode_alokasi_ops === 'rincian') <div class="w-1.5 h-1.5 rounded-full bg-white dark:bg-[#0D1A0F]"></div> @endif
                                </div>
                                <div>
                                    <div class="text-xs font-semibold text-stone-900 dark:text-white">Bagi Rata Penjualan Cafe</div>
                                    <div class="text-[11px] text-stone-500 dark:text-stone-400">Total beban bulanan dibagi estimasi total porsi terjual</div>
                                </div>
                            </button>

                            <button type="button" wire:click="setModeAlokasi('manual')"
                                class="p-3.5 rounded-xl border text-left transition-all flex items-center gap-3 cursor-pointer {{ $mode_alokasi_ops === 'manual' ? 'border-[#102F15] dark:border-[#D8CBB7] bg-[#102F15]/[0.04] dark:bg-[#D8CBB7]/[0.06]' : 'border-stone-200 dark:border-white/10 bg-stone-50/50 dark:bg-white/[0.02] hover:border-stone-300 dark:hover:border-white/20' }}">
                                <div class="w-4 h-4 rounded-full border-2 flex items-center justify-center shrink-0 {{ $mode_alokasi_ops === 'manual' ? 'border-[#102F15] dark:border-[#D8CBB7] bg-[#102F15] dark:bg-[#D8CBB7]' : 'border-stone-300 dark:border-white/20' }}">
                                    @if($mode_alokasi_ops === 'manual') <div class="w-1.5 h-1.5 rounded-full bg-white dark:bg-[#0D1A0F]"></div> @endif
                                </div>
                                <div>
                                    <div class="text-xs font-semibold text-stone-900 dark:text-white">Input Manual per Porsi</div>
                                    <div class="text-[11px] text-stone-500 dark:text-stone-400">Tentukan langsung nominal overhead per cup/porsi</div>
                                </div>
                            </button>
                        </div>

                        @if($mode_alokasi_ops === 'rincian')
                            {{-- Estimasi Total Penjualan --}}
                            <div class="p-4 bg-stone-50/70 dark:bg-white/[0.02] rounded-xl border border-stone-200/80 dark:border-white/10 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div>
                                    <label class="block text-xs font-semibold text-stone-900 dark:text-white">Estimasi Total Penjualan Seluruh Menu / Bulan</label>
                                    <p class="text-[11px] text-stone-500 dark:text-stone-400 mt-0.5">Perkiraan akumulasi seluruh cup/porsi terjual dalam sebulan (misal: 3.000 cup).</p>
                                </div>
                                <div class="relative w-full sm:w-44 shrink-0">
                                    <input type="number" wire:model.live.debounce.300ms="target_penjualan_bulanan" placeholder="3000" min="1"
                                        class="w-full pl-3 pr-14 py-2 text-sm font-semibold tabular-nums border border-stone-200 dark:border-white/10 rounded-lg bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                                    <span class="absolute right-3 top-1/2 -translate-y-1/2 text-[11px] font-medium text-stone-400 pointer-events-none">porsi</span>
                                </div>
                            </div>

                            {{-- List Komponen Biaya Tetap --}}
                            <div class="rounded-xl border border-stone-200/80 dark:border-white/10 overflow-hidden bg-stone-50/50 dark:bg-white/[0.02]">
                                <div class="flex items-center justify-between px-4 py-2.5 bg-stone-100/70 dark:bg-white/[0.03] border-b border-stone-200/80 dark:border-white/10 text-[11px] font-semibold text-stone-500 dark:text-stone-400 uppercase tracking-wider">
                                    <div class="w-7/12">Nama Beban Operasional</div>
                                    <div class="w-5/12 text-right pr-9">Nominal / Bulan</div>
                                </div>

                                <div class="divide-y divide-stone-200/70 dark:divide-white/[0.06]">
                                    @foreach($biaya_tetap_items as $bIndex => $bItem)
                                    <div class="p-3 sm:px-4 flex items-center gap-3"
                                         x-data="{
                                             rawVal: @entangle('biaya_tetap_items.' . $bIndex . '.nominal').live,
                                             displayVal: '',
                                             formatRupiah(val) {
                                                 let clean = String(val).replace(/\D/g, '');
                                                 this.displayVal = clean ? new Intl.NumberFormat('id-ID').format(clean) : '';
                                                 this.rawVal = clean ? parseInt(clean, 10) : 0;
                                             },
                                             init() {
                                                 if (this.rawVal && this.rawVal > 0) {
                                                     this.displayVal = new Intl.NumberFormat('id-ID').format(this.rawVal);
                                                 }
                                                 this.$watch('rawVal', (newVal) => {
                                                     if (newVal !== undefined && newVal !== null) {
                                                         let clean = String(newVal).replace(/\D/g, '');
                                                         let formatted = clean ? new Intl.NumberFormat('id-ID').format(clean) : '';
                                                         if (this.displayVal !== formatted) {
                                                             this.displayVal = formatted;
                                                         }
                                                     }
                                                 });
                                             }
                                         }">
                                        <div class="w-7/12">
                                            <input type="text" wire:model.live="biaya_tetap_items.{{ $bIndex }}.nama"
                                                placeholder="Contoh: Sewa Tempat, Gaji Barista, Listrik"
                                                class="w-full px-3 py-2 text-xs sm:text-sm border border-stone-200 dark:border-white/10 rounded-lg bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                                        </div>

                                        <div class="w-5/12 flex items-center gap-2">
                                            <div class="relative flex-1">
                                                <span class="absolute inset-y-0 left-0 flex items-center pl-2.5 text-xs font-medium text-stone-400 pointer-events-none">Rp</span>
                                                <input type="text" x-model="displayVal" @input="formatRupiah($event.target.value)" placeholder="0"
                                                    class="w-full pl-8 pr-3 py-2 text-xs sm:text-sm font-semibold text-right tabular-nums border border-stone-200 dark:border-white/10 rounded-lg bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                                            </div>
                                            <button type="button" wire:click="removeBiayaTetapItem({{ $bIndex }})"
                                                class="p-2 text-stone-400 hover:text-rose-600 dark:hover:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-500/10 rounded-lg transition-colors shrink-0 cursor-pointer"
                                                title="Hapus Biaya" aria-label="Hapus Biaya">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                                            </button>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>

                                <div class="p-3 bg-white dark:bg-[#141A18] border-t border-stone-200/80 dark:border-white/10 flex flex-col sm:flex-row items-center justify-between gap-2.5">
                                    <button type="button" wire:click="addBiayaTetapItem"
                                        class="w-full sm:w-auto px-3.5 py-2 border border-stone-200 dark:border-white/10 rounded-lg text-stone-700 dark:text-stone-200 font-semibold text-xs hover:bg-stone-50 dark:hover:bg-white/5 transition-colors inline-flex items-center justify-center gap-1.5 cursor-pointer">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
                                        <span>Tambah Beban</span>
                                    </button>

                                    <button type="button" wire:click="resetBiayaTetapPreset"
                                        class="text-xs font-medium text-stone-500 hover:text-stone-900 dark:text-stone-400 dark:hover:text-white transition-colors inline-flex items-center gap-1.5 cursor-pointer">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg>
                                        <span>Muat Preset Standar</span>
                                    </button>
                                </div>
                            </div>

                            {{-- Summary Alokasi Overhead --}}
                            <div class="p-4 bg-[#102F15]/[0.04] dark:bg-[#D8CBB7]/[0.06] rounded-xl border border-[#102F15]/15 dark:border-[#D8CBB7]/20 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                <div>
                                    <span class="text-xs font-semibold text-stone-900 dark:text-white block">Alokasi Overhead per Porsi</span>
                                    <span class="text-[11px] text-stone-500 dark:text-stone-400 tabular-nums">
                                        Rp {{ number_format($calc['totalBiayaTetapBulanan'] ?? 0, 0, ',', '.') }} &divide; {{ number_format($calc['targetUnits'] ?? 3000, 0, ',', '.') }} porsi/bulan
                                    </span>
                                </div>
                                <div class="text-left sm:text-right">
                                    <span class="text-lg font-bold text-[#102F15] dark:text-[#D8CBB7] tabular-nums">+Rp {{ number_format($calc['biayaTetap'] ?? 0, 0, ',', '.') }}</span>
                                    <span class="text-xs text-stone-500 dark:text-stone-400">/ porsi</span>
                                </div>
                            </div>
                        @else
                            {{-- Manual Input per Porsi (Ringkas 1 baris: Toggle Rp / % + Input + Hasil) --}}
                            <div wire:key="manual-op-box-{{ $selected_product_id }}"
                                 class="p-3.5 sm:px-4 bg-stone-50/70 dark:bg-white/[0.02] rounded-xl border border-stone-200/80 dark:border-white/10 flex flex-col sm:flex-row sm:items-center gap-3">

                                {{-- Toggle Rp | % --}}
                                <div class="inline-flex items-center p-0.5 rounded-lg bg-stone-200/70 dark:bg-white/[0.06] text-xs self-start sm:self-auto shrink-0">
                                    <button type="button" wire:click="setManualAlokasiType('nominal')"
                                        class="px-3 py-1.5 rounded-md font-semibold transition-colors cursor-pointer {{ $manual_alokasi_type === 'nominal'
                                            ? 'bg-white dark:bg-[#1B2220] text-[#102F15] dark:text-[#D8CBB7] shadow-sm'
                                            : 'text-stone-500 dark:text-stone-400 hover:text-stone-800 dark:hover:text-stone-200' }}">
                                        Rp
                                    </button>
                                    <button type="button" wire:click="setManualAlokasiType('percent')"
                                        class="px-3 py-1.5 rounded-md font-semibold transition-colors cursor-pointer {{ $manual_alokasi_type === 'percent'
                                            ? 'bg-white dark:bg-[#1B2220] text-[#102F15] dark:text-[#D8CBB7] shadow-sm'
                                            : 'text-stone-500 dark:text-stone-400 hover:text-stone-800 dark:hover:text-stone-200' }}">
                                        %
                                    </button>
                                </div>

                                @if($manual_alokasi_type === 'percent')
                                    <div class="relative w-full sm:w-36 shrink-0">
                                        <input type="number" step="0.5" min="0" max="500"
                                            wire:model.live.debounce.350ms="manual_alokasi_persen"
                                            placeholder="10"
                                            class="w-full h-[38px] pl-3.5 pr-8 text-sm font-semibold tabular-nums border border-stone-200 dark:border-white/10 rounded-lg bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7] [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                                        <span class="absolute inset-y-0 right-0 flex items-center pr-3 text-xs font-semibold text-stone-400 pointer-events-none">%</span>
                                    </div>
                                @else
                                    <div class="relative w-full sm:w-52 shrink-0"
                                         x-data="{
                                            isFocused: false,
                                            syncTimer: null,
                                            lastSynced: null,
                                            displayOp: '',
                                            formatNum(val) {
                                                let clean = String(val ?? '').replace(/\D/g, '');
                                                return clean ? new Intl.NumberFormat('id-ID').format(parseInt(clean, 10)) : '';
                                            },
                                            parseNum(val) {
                                                let clean = String(val ?? '').replace(/\D/g, '');
                                                return clean ? parseInt(clean, 10) : '';
                                            },
                                            onInput(val) {
                                                this.displayOp = this.formatNum(val);
                                                const num = this.parseNum(val);
                                                clearTimeout(this.syncTimer);
                                                this.syncTimer = setTimeout(() => {
                                                    if (num !== this.lastSynced) {
                                                        this.lastSynced = num;
                                                        $wire.set('alokasi_biaya_tetap', num);
                                                    }
                                                }, 400);
                                            },
                                            flush() {
                                                clearTimeout(this.syncTimer);
                                                const num = this.parseNum(this.displayOp);
                                                if (num !== this.lastSynced) {
                                                    this.lastSynced = num;
                                                    $wire.set('alokasi_biaya_tetap', num);
                                                }
                                            },
                                            init() {
                                                const initVal = $wire.get('alokasi_biaya_tetap');
                                                this.lastSynced = (initVal !== '' && initVal !== null && initVal !== undefined && Number(initVal) > 0) ? Math.round(Number(initVal)) : '';
                                                this.displayOp = this.lastSynced !== '' ? this.formatNum(this.lastSynced) : '';
                                                this.$watch(() => $wire.alokasi_biaya_tetap, (serverVal) => {
                                                    if (this.isFocused) return;
                                                    const normalized = (serverVal !== '' && serverVal !== null && serverVal !== undefined && Number(serverVal) > 0) ? Math.round(Number(serverVal)) : '';
                                                    if (normalized !== this.lastSynced) {
                                                        this.lastSynced = normalized;
                                                        this.displayOp = normalized !== '' ? this.formatNum(normalized) : '';
                                                    }
                                                });
                                            }
                                         }">
                                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-xs font-medium text-stone-400 pointer-events-none">Rp</span>
                                        <input type="text" inputmode="numeric" x-model="displayOp"
                                            @focus="isFocused = true"
                                            @input="onInput($event.target.value)"
                                            @blur="isFocused = false; flush()"
                                            @keydown.enter.prevent="flush(); $event.target.blur()"
                                            placeholder="0"
                                            class="w-full h-[38px] pl-9 pr-3 text-sm font-semibold tabular-nums border border-stone-200 dark:border-white/10 rounded-lg bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                                    </div>
                                @endif

                                <div class="sm:ml-auto text-xs text-stone-500 dark:text-stone-400 tabular-nums shrink-0">
                                    <strong class="text-[#102F15] dark:text-[#D8CBB7]">+Rp {{ number_format($calc['biayaTetap'] ?? 0, 0, ',', '.') }}</strong> / porsi
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- CARD 2: RINCIAN HPP & SENSITIVITAS --}}
                <div class="bg-white dark:bg-[#141A18] rounded-xl border border-stone-200/80 dark:border-white/10 p-5 sm:p-6 transition-colors">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                        {{-- Rincian HPP --}}
                        <div class="lg:col-span-5 space-y-3">
                            <h3 class="text-xs font-semibold text-stone-900 dark:text-white uppercase tracking-wider">Ringkasan HPP per Porsi</h3>

                            <div class="p-4 bg-stone-50/70 dark:bg-white/[0.02] rounded-xl border border-stone-200/80 dark:border-white/10 space-y-2.5">
                                <div class="flex justify-between items-center py-1.5">
                                    <span class="text-xs font-medium text-stone-600 dark:text-stone-300">Total Bahan Baku</span>
                                    <span class="text-sm font-semibold text-stone-900 dark:text-white tabular-nums">
                                        Rp {{ number_format($calc['totalVariable'], 0, ',', '.') }}
                                    </span>
                                </div>

                                <div class="flex justify-between items-center py-1.5 border-t border-stone-200/60 dark:border-white/[0.06]">
                                    <div>
                                        <span class="text-xs font-medium text-stone-600 dark:text-stone-300 block">Biaya Operasional</span>
                                        <span class="text-[11px] text-stone-400">
                                            {{ $mode_alokasi_ops === 'rincian' ? 'dari rincian beban tetap' : 'alokasi manual' }}
                                        </span>
                                    </div>
                                    <span class="text-sm font-semibold text-stone-700 dark:text-stone-200 tabular-nums">
                                        +Rp {{ number_format($calc['biayaTetap'] ?? 0, 0, ',', '.') }}
                                    </span>
                                </div>

                                <div class="pt-3 mt-1 border-t border-stone-200 dark:border-white/10 flex items-center justify-between">
                                    <div>
                                        <span class="text-xs font-semibold text-stone-900 dark:text-white block">Total HPP</span>
                                        <span class="text-[11px] text-stone-400">Modal bersih per porsi</span>
                                    </div>
                                    <span class="text-xl font-bold text-[#102F15] dark:text-[#D8CBB7] tabular-nums tracking-tight">
                                        Rp {{ number_format($calc['totalHpp'], 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        {{-- Analisis Sensitivitas --}}
                        <div class="lg:col-span-7 space-y-3">
                            <h3 class="text-xs font-semibold text-stone-900 dark:text-white uppercase tracking-wider">Simulasi Kenaikan Harga Bahan</h3>

                            <div class="p-4 bg-stone-50/70 dark:bg-white/[0.02] rounded-xl border border-stone-200/80 dark:border-white/10 space-y-4">
                                <div class="space-y-2">
                                    <div class="flex flex-wrap items-center justify-between gap-1 text-xs">
                                        <span class="font-medium text-stone-700 dark:text-stone-300">
                                            Simulasi kenaikan bahan baku: <span class="font-bold text-[#102F15] dark:text-[#D8CBB7] tabular-nums">+{{ $kenaikan_persen }}%</span>
                                        </span>
                                        <span class="font-semibold text-stone-900 dark:text-white tabular-nums">
                                            HPP Baru: Rp {{ number_format($calc['simulatedHpp'], 0, ',', '.') }}
                                        </span>
                                    </div>
                                    <input type="range" wire:model.live="kenaikan_persen" min="0" max="100"
                                        class="w-full h-1.5 bg-stone-200 dark:bg-white/10 rounded-lg appearance-none cursor-pointer accent-[#102F15] dark:accent-[#D8CBB7]">
                                    <div class="flex justify-between text-[10px] font-medium text-stone-400 tabular-nums">
                                        <span>0%</span>
                                        <span>50%</span>
                                        <span>100%</span>
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                                    <div class="bg-white dark:bg-[#141A18] p-3 rounded-lg border border-stone-200/80 dark:border-white/10">
                                        <div class="text-[10px] font-medium text-stone-500 dark:text-stone-400 uppercase">HPP Awal</div>
                                        <div class="text-xs sm:text-sm font-bold text-stone-900 dark:text-white tabular-nums mt-0.5 truncate">Rp {{ number_format($calc['totalHpp'], 0, ',', '.') }}</div>
                                    </div>
                                    <div class="bg-white dark:bg-[#141A18] p-3 rounded-lg border border-stone-200/80 dark:border-white/10">
                                        <div class="text-[10px] font-medium text-stone-500 dark:text-stone-400 uppercase">HPP Baru</div>
                                        <div class="text-xs sm:text-sm font-bold text-stone-900 dark:text-white tabular-nums mt-0.5 truncate">Rp {{ number_format($calc['simulatedHpp'], 0, ',', '.') }}</div>
                                    </div>
                                    <div class="bg-white dark:bg-[#141A18] p-3 rounded-lg border border-stone-200/80 dark:border-white/10">
                                        <div class="text-[10px] font-medium text-stone-500 dark:text-stone-400 uppercase">Jual Min.</div>
                                        <div class="text-xs sm:text-sm font-bold text-amber-700 dark:text-amber-400 tabular-nums mt-0.5 truncate">Rp {{ number_format($calc['simulatedHpp'] * 1.1, 0, ',', '.') }}</div>
                                    </div>
                                    <div class="bg-white dark:bg-[#141A18] p-3 rounded-lg border border-stone-200/80 dark:border-white/10">
                                        <div class="text-[10px] font-medium text-stone-500 dark:text-stone-400 uppercase">Margin Baru</div>
                                        <div class="text-xs sm:text-sm font-bold text-emerald-700 dark:text-emerald-400 tabular-nums mt-0.5">
                                            {{ $calc['simulatedHpp'] > 0 ? number_format(max(0, (($price ?? 0) - $calc['simulatedHpp']) / ($price ?: 1) * 100), 1) : 0 }}%
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- CARD 3: REKOMENDASI STRATEGI HARGA JUAL --}}
                @php $tiers = $this->pricingTiers; @endphp
                @if(!empty($tiers))
                <div class="bg-white dark:bg-[#141A18] rounded-xl border border-stone-200/80 dark:border-white/10 p-5 sm:p-6 transition-colors" x-data="{ expanded: true }">
                    <div class="flex items-center justify-between gap-3 cursor-pointer" @click="expanded = !expanded">
                        <div>
                            <h2 class="text-sm sm:text-base font-semibold text-stone-900 dark:text-white tracking-tight">Rekomendasi Harga Jual</h2>
                            <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">Pilihan strategi harga untuk <span class="font-semibold text-stone-700 dark:text-stone-200">{{ $nama_produk ?: 'Menu Baru' }}</span></p>
                        </div>
                        <button type="button" aria-label="Buka atau tutup rekomendasi harga"
                            class="p-2 text-stone-400 hover:text-stone-700 dark:hover:text-stone-200 bg-stone-100 dark:bg-white/[0.06] rounded-lg transition-colors cursor-pointer shrink-0">
                            <svg class="w-4 h-4 transition-transform duration-200" :class="expanded ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                    </div>

                    <div x-show="expanded" x-collapse class="mt-5 grid grid-cols-1 lg:grid-cols-3 gap-3.5">
                        @php
                            $tierMeta = [
                                'kompetitif' => [
                                    'label' => 'Kompetitif',
                                    'desc' => 'Harga bersaing untuk menarik volume penjualan tinggi dengan margin tetap aman.',
                                ],
                                'standar' => [
                                    'label' => 'Standar (Rekomendasi)',
                                    'desc' => 'Keseimbangan ideal antara daya beli pelanggan dan keuntungan per porsi.',
                                ],
                                'premium' => [
                                    'label' => 'Premium',
                                    'desc' => 'Memaksimalkan margin keuntungan untuk menu signature atau bahan spesial.',
                                ],
                            ];
                        @endphp

                        @foreach($tierMeta as $tierKey => $meta)
                            @if(isset($tiers[$tierKey]))
                            <button type="button" wire:click="selectTier('{{ $tierKey }}')"
                                class="text-left p-4 rounded-xl border transition-all cursor-pointer flex flex-col justify-between gap-4 {{ $selected_tier === $tierKey ? 'border-[#102F15] dark:border-[#D8CBB7] bg-[#102F15]/[0.04] dark:bg-[#D8CBB7]/[0.07] ring-1 ring-[#102F15]/20 dark:ring-[#D8CBB7]/30' : 'border-stone-200/80 dark:border-white/10 bg-stone-50/50 dark:bg-white/[0.02] hover:border-stone-300 dark:hover:border-white/20' }}">
                                <div class="space-y-2">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-md {{ $selected_tier === $tierKey ? 'bg-[#102F15] dark:bg-[#D8CBB7] text-white dark:text-[#0D1A0F]' : 'bg-stone-200/70 dark:bg-white/10 text-stone-700 dark:text-stone-200' }}">
                                            {{ $meta['label'] }}
                                        </span>
                                        <div class="w-4 h-4 rounded-full border-2 flex items-center justify-center shrink-0 {{ $selected_tier === $tierKey ? 'border-[#102F15] dark:border-[#D8CBB7] bg-[#102F15] dark:bg-[#D8CBB7]' : 'border-stone-300 dark:border-white/20' }}">
                                            @if($selected_tier === $tierKey)
                                                <div class="w-1.5 h-1.5 rounded-full bg-white dark:bg-[#0D1A0F]"></div>
                                            @endif
                                        </div>
                                    </div>
                                    <p class="text-xs text-stone-500 dark:text-stone-400 leading-relaxed">{{ $meta['desc'] }}</p>
                                </div>

                                <div class="pt-3 border-t border-stone-200/70 dark:border-white/[0.06] space-y-1">
                                    <div class="text-xl font-bold text-stone-900 dark:text-white tabular-nums">
                                        Rp {{ number_format($tiers[$tierKey]['harga'], 0, ',', '.') }}
                                    </div>
                                    <div class="flex items-center justify-between text-xs tabular-nums">
                                        <span class="text-emerald-700 dark:text-emerald-400 font-semibold">+Rp {{ number_format($tiers[$tierKey]['profit'], 0, ',', '.') }}</span>
                                        <span class="text-stone-500 dark:text-stone-400 font-medium">Margin {{ number_format($tiers[$tierKey]['margin'], 1) }}%</span>
                                    </div>
                                </div>
                            </button>
                            @endif
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- CARD 4: TARGET & PROYEKSI PENJUALAN --}}
                <div class="bg-white dark:bg-[#141A18] rounded-xl border border-stone-200/80 dark:border-white/10 p-5 sm:p-6 transition-colors" x-data="{ expanded: false }">
                    <div class="flex items-center justify-between gap-3 cursor-pointer" @click="expanded = !expanded">
                        <div>
                            <h2 class="text-sm sm:text-base font-semibold text-stone-900 dark:text-white tracking-tight">Target & Proyeksi Penjualan</h2>
                            <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">Simulasi volume penjualan harian dan bulanan untuk mencapai target laba bersih menu</p>
                        </div>
                        <button type="button" aria-label="Buka atau tutup target proyeksi"
                            class="p-2 text-stone-400 hover:text-stone-700 dark:hover:text-stone-200 bg-stone-100 dark:bg-white/[0.06] rounded-lg transition-colors cursor-pointer shrink-0">
                            <svg class="w-4 h-4 transition-transform duration-200" :class="expanded ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                    </div>

                    <div x-show="expanded" x-cloak style="display: none;" x-collapse class="mt-5 space-y-5">
                        @php $proj = $this->salesProjection; @endphp

                        {{-- Input Parameters --}}
                        <div class="p-4 bg-stone-50/70 dark:bg-white/[0.02] rounded-xl border border-stone-200/80 dark:border-white/10">
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">

                                {{-- Input 1: Target Laba Bersih / Bulan --}}
                                <div x-data="{
                                    rawProfit: @entangle('target_laba_bulanan').live,
                                    displayProfit: '',
                                    formatProfit(val) {
                                        let clean = String(val).replace(/\D/g, '');
                                        this.displayProfit = clean ? new Intl.NumberFormat('id-ID').format(clean) : '';
                                        this.rawProfit = clean ? parseInt(clean, 10) : 0;
                                    },
                                    init() {
                                        if (this.rawProfit && this.rawProfit > 0) {
                                            this.displayProfit = new Intl.NumberFormat('id-ID').format(this.rawProfit);
                                        }
                                        this.$watch('rawProfit', (newVal) => {
                                            if (newVal !== undefined && newVal !== null) {
                                                let clean = String(newVal).replace(/\D/g, '');
                                                let formatted = clean ? new Intl.NumberFormat('id-ID').format(clean) : '';
                                                if (this.displayProfit !== formatted) {
                                                    this.displayProfit = formatted;
                                                }
                                            }
                                        });
                                    }
                                }">
                                    <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Target Laba / Bulan</label>
                                    <div class="relative">
                                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-xs font-medium text-stone-400 pointer-events-none">Rp</span>
                                        <input type="text" x-model="displayProfit" @input="formatProfit($event.target.value)" placeholder="0"
                                            class="w-full pl-9 pr-3 py-2 text-sm font-semibold tabular-nums border border-stone-200 dark:border-white/10 rounded-lg bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                                    </div>
                                </div>

                                {{-- Input 2: Harga Jual Pilihan --}}
                                <div x-data="{
                                    rawPrice: @entangle('price').live,
                                    displayPrice: '',
                                    formatPrice(val) {
                                        let clean = String(val).replace(/\D/g, '');
                                        this.displayPrice = clean ? new Intl.NumberFormat('id-ID').format(clean) : '';
                                        this.rawPrice = clean ? parseInt(clean, 10) : 0;
                                    },
                                    init() {
                                        if (this.rawPrice && this.rawPrice > 0) {
                                            this.displayPrice = new Intl.NumberFormat('id-ID').format(this.rawPrice);
                                        }
                                        this.$watch('rawPrice', (newVal) => {
                                            if (newVal !== undefined && newVal !== null) {
                                                let clean = String(newVal).replace(/\D/g, '');
                                                let formatted = clean ? new Intl.NumberFormat('id-ID').format(clean) : '';
                                                if (this.displayPrice !== formatted) {
                                                    this.displayPrice = formatted;
                                                }
                                            }
                                        });
                                    }
                                }">
                                    <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Harga Jual Pilihan</label>
                                    <div class="relative">
                                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-xs font-medium text-stone-400 pointer-events-none">Rp</span>
                                        <input type="text" x-model="displayPrice" @input="formatPrice($event.target.value)" placeholder="0"
                                            class="w-full pl-9 pr-3 py-2 text-sm font-semibold tabular-nums border border-stone-200 dark:border-white/10 rounded-lg bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                                    </div>
                                </div>

                                {{-- Input 3: Biaya Operasional per Porsi --}}
                                @if($mode_alokasi_ops === 'rincian')
                                <div wire:key="op-cost-rincian-{{ $proj['opCostPerUnit'] }}">
                                    <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Biaya Ops (Otomatis)</label>
                                    <div class="relative">
                                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-xs font-medium text-stone-400 pointer-events-none">Rp</span>
                                        <input type="text"
                                            wire:key="input-op-cost-val-{{ $proj['opCostPerUnit'] }}"
                                            value="{{ number_format($proj['opCostPerUnit'] ?? 0, 0, ',', '.') }}"
                                            readonly
                                            class="w-full pl-9 pr-3 py-2 text-sm font-semibold tabular-nums border border-stone-200 dark:border-white/10 rounded-lg bg-stone-100 dark:bg-white/[0.04] text-stone-600 dark:text-stone-400 cursor-not-allowed">
                                    </div>
                                </div>
                                @else
                                <div wire:key="proj-op-cost-manual-{{ $selected_product_id }}"
                                     x-data="{
                                        rawOp: @entangle('alokasi_biaya_tetap').live,
                                        displayOp: '',
                                        formatOp(val) {
                                            let clean = String(val).replace(/\D/g, '');
                                            this.displayOp = clean ? new Intl.NumberFormat('id-ID').format(clean) : '';
                                            this.rawOp = clean ? parseInt(clean, 10) : 0;
                                        },
                                        init() {
                                            if (this.rawOp && this.rawOp > 0) {
                                                this.displayOp = new Intl.NumberFormat('id-ID').format(this.rawOp);
                                            }
                                            this.$watch('rawOp', (newVal) => {
                                                if (newVal !== undefined && newVal !== null) {
                                                    let clean = String(newVal).replace(/\D/g, '');
                                                    let formatted = clean ? new Intl.NumberFormat('id-ID').format(clean) : '';
                                                    if (this.displayOp !== formatted) {
                                                        this.displayOp = formatted;
                                                    }
                                                }
                                            });
                                        }
                                     }">
                                    <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Biaya Ops / Porsi</label>
                                    <div class="relative">
                                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-xs font-medium text-stone-400 pointer-events-none">Rp</span>
                                        <input type="text" x-model="displayOp" @input="formatOp($event.target.value)" placeholder="0"
                                            class="w-full pl-9 pr-3 py-2 text-sm font-semibold tabular-nums border border-stone-200 dark:border-white/10 rounded-lg bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                                    </div>
                                </div>
                                @endif

                                {{-- Input 4: Hari Buka / Bulan --}}
                                <div>
                                    <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Hari Buka / Bulan</label>
                                    <div class="relative">
                                        <select wire:model.live="hari_operasional_sebulan"
                                            class="appearance-none w-full pl-3.5 pr-9 py-2 text-sm font-medium border border-stone-200 dark:border-white/10 rounded-lg bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white cursor-pointer focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                                            <option value="30">30 Hari (Setiap Hari)</option>
                                            <option value="26">26 Hari (Libur 1x/Mgg)</option>
                                            <option value="24">24 Hari (Libur Weekend)</option>
                                            <option value="20">20 Hari (Hari Kerja)</option>
                                        </select>
                                        <svg class="w-4 h-4 text-stone-400 pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Projection Result Cards (Clean Cohesive Grid) --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3.5">
                            <div class="p-4 rounded-xl border border-stone-200/80 dark:border-white/10 bg-stone-50/50 dark:bg-white/[0.02]">
                                <span class="text-[11px] font-semibold text-stone-500 dark:text-stone-400 uppercase tracking-wider">Target Jual / Hari</span>
                                <div class="text-2xl font-bold text-stone-900 dark:text-white tabular-nums mt-1.5">
                                    {{ number_format($proj['targetUnitsDay'], 0, ',', '.') }} <span class="text-sm font-medium text-stone-500 dark:text-stone-400">porsi</span>
                                </div>
                                <p class="text-[11px] text-stone-400 dark:text-stone-500 mt-1">Berdasarkan {{ $proj['days'] }} hari operasional</p>
                            </div>

                            <div class="p-4 rounded-xl border border-stone-200/80 dark:border-white/10 bg-stone-50/50 dark:bg-white/[0.02]">
                                <span class="text-[11px] font-semibold text-stone-500 dark:text-stone-400 uppercase tracking-wider">Total Jual / Bulan</span>
                                <div class="text-2xl font-bold text-stone-900 dark:text-white tabular-nums mt-1.5">
                                    {{ number_format($proj['totalUnitsMonth'], 0, ',', '.') }} <span class="text-sm font-medium text-stone-500 dark:text-stone-400">porsi</span>
                                </div>
                                <p class="text-[11px] text-stone-400 dark:text-stone-500 mt-1">Volume penjualan target per bulan</p>
                            </div>

                            <div class="p-4 rounded-xl border border-stone-200/80 dark:border-white/10 bg-stone-50/50 dark:bg-white/[0.02]">
                                <span class="text-[11px] font-semibold text-stone-500 dark:text-stone-400 uppercase tracking-wider">Potensi Omzet / Bulan</span>
                                <div class="text-2xl font-bold text-stone-900 dark:text-white tabular-nums mt-1.5 truncate">
                                    Rp {{ number_format($proj['potensiOmzet'], 0, ',', '.') }}
                                </div>
                                <p class="text-[11px] text-stone-400 dark:text-stone-500 mt-1">Estimasi pendapatan kotor bulanan</p>
                            </div>

                            <div class="p-4 rounded-xl border border-stone-200/80 dark:border-white/10 bg-stone-50/50 dark:bg-white/[0.02]">
                                <span class="text-[11px] font-semibold text-stone-500 dark:text-stone-400 uppercase tracking-wider">Biaya Bahan / Bulan</span>
                                <div class="text-2xl font-bold text-stone-900 dark:text-white tabular-nums mt-1.5 truncate">
                                    Rp {{ number_format($proj['totalBiayaProduksi'], 0, ',', '.') }}
                                </div>
                                <p class="text-[11px] text-stone-400 dark:text-stone-500 mt-1 tabular-nums">Bahan Rp {{ number_format($proj['variableCost'], 0, ',', '.') }} / porsi</p>
                            </div>

                            <div class="p-4 rounded-xl border border-stone-200/80 dark:border-white/10 bg-stone-50/50 dark:bg-white/[0.02]">
                                <span class="text-[11px] font-semibold text-stone-500 dark:text-stone-400 uppercase tracking-wider">Biaya Operasional / Bulan</span>
                                <div class="text-2xl font-bold text-stone-900 dark:text-white tabular-nums mt-1.5 truncate">
                                    Rp {{ number_format($proj['totalBiayaTetap'], 0, ',', '.') }}
                                </div>
                                <p class="text-[11px] text-stone-400 dark:text-stone-500 mt-1 tabular-nums">
                                    @if($proj['opCostPerUnit'] > 0)
                                        {{ number_format($proj['totalUnitsMonth'], 0, ',', '.') }} porsi &times; Rp {{ number_format($proj['opCostPerUnit'], 0, ',', '.') }}
                                    @else
                                        Belum ada biaya ops per porsi
                                    @endif
                                </p>
                            </div>

                            <div class="p-4 rounded-xl border border-[#102F15]/20 dark:border-[#D8CBB7]/25 bg-[#102F15]/[0.04] dark:bg-[#D8CBB7]/[0.06]">
                                <span class="text-[11px] font-semibold text-[#102F15] dark:text-[#D8CBB7] uppercase tracking-wider">Proyeksi Laba Bersih / Bulan</span>
                                <div class="text-2xl font-bold text-[#102F15] dark:text-[#D8CBB7] tabular-nums mt-1.5 truncate">
                                    Rp {{ number_format($proj['proyeksiLabaBersih'], 0, ',', '.') }}
                                </div>
                                <p class="text-[11px] text-stone-500 dark:text-stone-400 mt-1">Estimasi laba bersih setelah bahan & ops</p>
                            </div>
                        </div>

                        @if(($proj['unitMargin'] ?? 0) <= 0)
                        <div class="p-3.5 bg-amber-50/90 dark:bg-amber-950/30 border border-amber-200/80 dark:border-amber-800/50 rounded-xl text-xs text-amber-800 dark:text-amber-300 flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            <span>Harga jual saat ini lebih kecil atau sama dengan modal HPP. Naikkan harga jual atau pilih rekomendasi harga di atas.</span>
                        </div>
                        @endif
                    </div>
                </div>

                {{-- SAVE ACTION BAR --}}
                <div class="bg-white dark:bg-[#141A18] rounded-xl border border-stone-200/80 dark:border-white/10 p-4 sm:p-5 flex flex-col sm:flex-row items-center justify-between gap-3 transition-colors">
                    <p class="text-xs text-stone-500 dark:text-stone-400">
                        Simpan resep dan terapkan HPP ke produk yang dipilih.
                    </p>
                    <button type="button" wire:click="saveCalculation" wire:loading.attr="disabled" wire:target="saveCalculation"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-lg bg-[#102F15] hover:bg-[#194320] dark:bg-[#D8CBB7] dark:hover:bg-white text-white dark:text-[#0D1A0F] font-semibold text-xs sm:text-sm transition-colors disabled:opacity-70 disabled:cursor-not-allowed cursor-pointer">
                        <span wire:loading.remove wire:target="saveCalculation" class="inline-flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Simpan Resep & Tetapkan HPP</span>
                        </span>
                        <span wire:loading.flex wire:target="saveCalculation" class="items-center gap-2">
                            <svg class="animate-spin h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span>Menyimpan...</span>
                        </span>
                    </button>
                </div>
            </div>
            @endif
        </main>
    </div>

    {{-- MODAL QUICK EDIT HPP & HARGA JUAL --}}
    @if($showEditModal && $editingProduct)
    <div class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true" aria-labelledby="hpp-modal-title"
         x-data @keydown.window.escape="$wire.closeModal()">
        <div class="flex items-center justify-center min-h-screen px-4 py-6">
            <div class="fixed inset-0 bg-stone-950/50 backdrop-blur-[2px] transition-opacity" wire:click="closeModal"></div>

            <div class="relative bg-white dark:bg-[#151B19] rounded-2xl text-left overflow-hidden shadow-xl max-w-md w-full border border-stone-200/80 dark:border-white/10">
                <div class="px-5 py-4 border-b border-stone-200/80 dark:border-white/10 flex items-center justify-between">
                    <div>
                        <h3 id="hpp-modal-title" class="text-base font-semibold text-stone-900 dark:text-white">Ubah Modal & Harga Jual</h3>
                        <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">{{ $editingProduct->name }}</p>
                    </div>
                    <button type="button" wire:click="closeModal" aria-label="Tutup"
                        class="p-1.5 rounded-lg text-stone-400 hover:text-stone-700 dark:hover:text-stone-200 hover:bg-stone-100 dark:hover:bg-white/5 cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                @php
                    $calcHpp = is_numeric($harga_beli) ? (float)$harga_beli : 0;
                    $calcPrice = is_numeric($price) ? (float)$price : 0;
                    $calcProfit = max(0, $calcPrice - $calcHpp);
                    $calcMargin = $calcPrice > 0 ? ($calcProfit / $calcPrice) * 100 : 0;
                @endphp

                <form wire:submit.prevent="updateHpp" class="p-5 space-y-4">
                    {{-- Input HPP --}}
                    <div x-data="{
                        rawHpp: @entangle('harga_beli').live,
                        displayHpp: '',
                        formatHpp(val) {
                            let clean = String(val).replace(/\D/g, '');
                            this.displayHpp = clean ? new Intl.NumberFormat('id-ID').format(clean) : '';
                            this.rawHpp = clean ? parseInt(clean, 10) : 0;
                        },
                        init() {
                            if (this.rawHpp && this.rawHpp > 0) {
                                this.displayHpp = new Intl.NumberFormat('id-ID').format(this.rawHpp);
                            }
                            this.$watch('rawHpp', (newVal) => {
                                if (newVal !== undefined && newVal !== null) {
                                    let clean = String(newVal).replace(/\D/g, '');
                                    let formatted = clean ? new Intl.NumberFormat('id-ID').format(clean) : '';
                                    if (this.displayHpp !== formatted) {
                                        this.displayHpp = formatted;
                                    }
                                }
                            });
                        }
                    }">
                        <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Harga Modal / HPP (Rp)</label>
                        <input type="text" x-model="displayHpp" @input="formatHpp($event.target.value)"
                            class="w-full px-3.5 py-2 text-sm font-semibold tabular-nums border border-stone-200 dark:border-white/10 rounded-lg bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]"
                            placeholder="0">
                        @error('harga_beli') <span class="text-rose-600 dark:text-rose-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    {{-- Input Harga Jual --}}
                    <div x-data="{
                        rawPrice: @entangle('price').live,
                        displayPrice: '',
                        formatPrice(val) {
                            let clean = String(val).replace(/\D/g, '');
                            this.displayPrice = clean ? new Intl.NumberFormat('id-ID').format(clean) : '';
                            this.rawPrice = clean ? parseInt(clean, 10) : 0;
                        },
                        init() {
                            if (this.rawPrice && this.rawPrice > 0) {
                                this.displayPrice = new Intl.NumberFormat('id-ID').format(this.rawPrice);
                            }
                            this.$watch('rawPrice', (newVal) => {
                                if (newVal !== undefined && newVal !== null) {
                                    let clean = String(newVal).replace(/\D/g, '');
                                    let formatted = clean ? new Intl.NumberFormat('id-ID').format(clean) : '';
                                    if (this.displayPrice !== formatted) {
                                        this.displayPrice = formatted;
                                    }
                                }
                            });
                        }
                    }">
                        <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Harga Jual Kasir (Rp)</label>
                        <input type="text" x-model="displayPrice" @input="formatPrice($event.target.value)"
                            class="w-full px-3.5 py-2 text-sm font-semibold tabular-nums border border-stone-200 dark:border-white/10 rounded-lg bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]"
                            placeholder="0">
                        @error('price') <span class="text-rose-600 dark:text-rose-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    {{-- Margin Preview --}}
                    <div class="bg-stone-50 dark:bg-white/[0.03] p-3.5 rounded-xl border border-stone-200/80 dark:border-white/10 space-y-1.5">
                        <div class="flex justify-between text-xs">
                            <span class="text-stone-500 dark:text-stone-400">Estimasi Profit / Porsi</span>
                            <span class="font-semibold text-emerald-700 dark:text-emerald-400 tabular-nums">Rp {{ number_format($calcProfit, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-xs">
                            <span class="text-stone-500 dark:text-stone-400">Estimasi Margin</span>
                            <span class="font-semibold tabular-nums {{ $calcMargin >= 50 ? 'text-emerald-700 dark:text-emerald-400' : ($calcMargin >= 35 ? 'text-amber-700 dark:text-amber-400' : 'text-rose-600 dark:text-rose-400') }}">{{ number_format($calcMargin, 1) }}%</span>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-stone-200/80 dark:border-white/10 flex justify-end gap-2">
                        <button type="button" wire:click="closeModal"
                            class="px-4 py-2 text-xs font-medium border border-stone-200 dark:border-white/10 text-stone-700 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-white/5 rounded-lg transition-colors cursor-pointer">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-4 py-2 text-xs font-semibold bg-[#102F15] hover:bg-[#194320] dark:bg-[#D8CBB7] dark:hover:bg-white text-white dark:text-[#0D1A0F] rounded-lg transition-colors cursor-pointer">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
</div>
