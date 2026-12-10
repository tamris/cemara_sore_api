@php
    $isAdminUser = in_array(auth()->user()->role, ['admin', 'owner'], true);
@endphp

<div class="min-h-screen bg-[#F7F7F5] dark:bg-[#0D1110] transition-colors duration-200">
    @include('livewire.includes.sidebar')

    <div class="main-content-layout flex flex-col min-h-screen">
        @include('livewire.includes.header', ['title' => 'Produk & Menu'])

        <main class="p-4 sm:p-6 max-w-[1440px] w-full mx-auto space-y-5 flex-1">

            @include('livewire.includes.flash-toast')

            <div class="bg-white dark:bg-[#141A18] rounded-xl border border-stone-200/80 dark:border-white/10 overflow-hidden">

                {{-- Toolbar: Filters + Search + Primary CTA --}}
                <div class="p-4 sm:px-5 border-b border-stone-200/80 dark:border-white/10 space-y-3.5">
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                        <div class="flex flex-wrap items-center gap-1 p-1 bg-stone-100 dark:bg-white/[0.04] rounded-lg w-fit text-xs">
                            <button type="button" wire:click="setStatusFilter('all')"
                                    class="px-3 py-1.5 rounded-md font-medium transition-colors cursor-pointer inline-flex items-center gap-1.5 {{ $statusFilter === 'all' ? 'bg-[#102F15] text-white dark:bg-[#D8CBB7] dark:text-[#0D1A0F]' : 'text-stone-600 dark:text-stone-400 hover:text-stone-900 dark:hover:text-stone-100' }}">
                                <span>Semua</span>
                                <span class="text-[10px] opacity-75 tabular-nums">{{ $countAll }}</span>
                            </button>
                            <button type="button" wire:click="setStatusFilter('active')"
                                    class="px-3 py-1.5 rounded-md font-medium transition-colors cursor-pointer inline-flex items-center gap-1.5 {{ $statusFilter === 'active' ? 'bg-[#102F15] text-white dark:bg-[#D8CBB7] dark:text-[#0D1A0F]' : 'text-stone-600 dark:text-stone-400 hover:text-stone-900 dark:hover:text-stone-100' }}">
                                <span>Aktif</span>
                                <span class="text-[10px] opacity-75 tabular-nums">{{ $countActive }}</span>
                            </button>
                            <button type="button" wire:click="setStatusFilter('inactive')"
                                    class="px-3 py-1.5 rounded-md font-medium transition-colors cursor-pointer inline-flex items-center gap-1.5 {{ $statusFilter === 'inactive' ? 'bg-[#102F15] text-white dark:bg-[#D8CBB7] dark:text-[#0D1A0F]' : 'text-stone-600 dark:text-stone-400 hover:text-stone-900 dark:hover:text-stone-100' }}">
                                <span>Non-Aktif</span>
                                <span class="text-[10px] opacity-75 tabular-nums">{{ $countInactive }}</span>
                            </button>
                            <button type="button" wire:click="setStatusFilter('trashed')"
                                    class="px-3 py-1.5 rounded-md font-medium transition-colors cursor-pointer inline-flex items-center gap-1.5 {{ $statusFilter === 'trashed' ? 'bg-rose-700 text-white' : 'text-stone-600 dark:text-stone-400 hover:text-rose-600 dark:hover:text-rose-400' }}">
                                <span>Arsip</span>
                                @if($countTrashed > 0)
                                    <span class="text-[10px] opacity-80 tabular-nums">{{ $countTrashed }}</span>
                                @endif
                            </button>
                        </div>

                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                            <select wire:model.live="categoryFilter" aria-label="Filter Kategori"
                                    class="px-3 py-2 text-xs font-medium rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] text-stone-900 dark:text-stone-100 focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7] cursor-pointer">
                                <option value="">Semua Kategori</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>

                            <select wire:model.live="sortBy" aria-label="Urutkan Menu"
                                    class="px-3 py-2 text-xs font-medium rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] text-stone-900 dark:text-stone-100 focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7] cursor-pointer">
                                <option value="category_name">Kategori &amp; A–Z</option>
                                <option value="latest">Terbaru</option>
                                <option value="name_asc">Nama A–Z</option>
                                <option value="price_asc">Harga Terendah</option>
                                <option value="price_desc">Harga Tertinggi</option>
                            </select>

                            <div class="relative w-full sm:w-56">
                                <input type="text" wire:model.live.debounce.300ms="search"
                                       placeholder="Cari produk atau SKU..."
                                       class="w-full pl-8 pr-3 py-2 text-xs rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-white/[0.03] text-stone-900 dark:text-stone-100 placeholder-stone-400 focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                                <svg class="w-3.5 h-3.5 text-stone-400 absolute left-2.5 top-2.5 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </div>

                            @if($isAdminUser)
                                <button type="button" wire:click="openModal"
                                        class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-lg bg-[#102F15] hover:bg-[#194320] dark:bg-[#D8CBB7] dark:hover:bg-white text-white dark:text-[#0D1A0F] text-xs font-medium transition-colors shrink-0 cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
                                    <span>Tambah Menu</span>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Table --}}
                <div tabindex="0" role="region" aria-label="Daftar Menu Produk" class="admin-table-wrap">
                    <table class="w-full text-left border-collapse min-w-[760px]">
                        <thead class="bg-[#F7F7F5] dark:bg-white/[0.03] text-[11px] uppercase tracking-wider text-stone-500 dark:text-stone-400 font-medium border-b border-stone-200/80 dark:border-white/10">
                            <tr>
                                <th class="px-5 py-3">Produk</th>
                                <th class="px-5 py-3">SKU</th>
                                <th class="px-5 py-3">Kategori</th>
                                <th class="px-5 py-3 text-right">Harga</th>
                                <th class="px-5 py-3 text-center">Status</th>
                                <th class="px-5 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100 dark:divide-white/5 text-xs sm:text-[13px]">
                            @php
                                $catalogTaxCfg = \App\Services\TaxService::getConfig();
                                $showCatalogTaxedPrice = $catalogTaxCfg['enabled'] && $catalogTaxCfg['mode'] === 'include' && $catalogTaxCfg['rate'] > 0;
                            @endphp
                            @forelse($products as $product)
                                <tr class="hover:bg-stone-50/80 dark:hover:bg-white/[0.02] transition-colors {{ $product->trashed() ? 'opacity-65' : '' }}">
                                    <td class="px-5 py-3">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-lg overflow-hidden shrink-0 border border-stone-200/80 dark:border-white/10 {{ $product->image ? 'bg-[#F6F5F1] dark:bg-[#E7E4DC]' : 'bg-[#EFE9DF] dark:bg-[#1E2724]' }} flex items-center justify-center">
                                                @if ($product->image)
                                                    <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-contain p-1 mix-blend-multiply">
                                                @else
                                                    <span class="text-xs font-bold text-[#102F15] dark:text-[#D8CBB7]">{{ $product->initials }}</span>
                                                @endif
                                            </div>
                                            <div class="min-w-0">
                                                <div class="font-medium text-stone-900 dark:text-stone-100 truncate max-w-[220px]">{{ $product->name }}</div>
                                                <div class="text-[11px] text-stone-400 truncate max-w-[240px]">
                                                    {{ Str::limit($product->description, 40) ?: 'HPP Rp ' . number_format($product->harga_beli, 0, ',', '.') }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-5 py-3 whitespace-nowrap">
                                        <span class="text-xs font-mono text-stone-700 dark:text-stone-300">{{ $product->sku }}</span>
                                        @if($product->barcode)
                                            <span class="block text-[10px] font-mono text-stone-400">{{ $product->barcode }}</span>
                                        @endif
                                    </td>

                                    <td class="px-5 py-3 whitespace-nowrap text-stone-600 dark:text-stone-400">
                                        {{ $product->category->name ?? '-' }}
                                    </td>

                                    <td class="px-5 py-3 whitespace-nowrap text-right font-semibold text-stone-900 dark:text-stone-100 tabular-nums">
                                        <div>Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                                        @if($showCatalogTaxedPrice)
                                            <div class="text-[10.5px] font-medium text-emerald-700 dark:text-emerald-400">
                                                Jual: Rp {{ number_format(\App\Services\TaxService::applyDisplayPrice((float) $product->price, $catalogTaxCfg), 0, ',', '.') }}
                                            </div>
                                        @endif
                                    </td>

                                    <td class="px-5 py-3 whitespace-nowrap text-center">
                                        @if($product->trashed())
                                            <span class="inline-flex px-2 py-0.5 rounded-md text-[11px] font-medium bg-rose-50 text-rose-700 dark:bg-rose-950/50 dark:text-rose-300">
                                                Diarsipkan
                                            </span>
                                        @else
                                            <button type="button" wire:click="toggleStatus({{ $product->id }})"
                                                    title="Klik untuk ubah status"
                                                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[11px] font-medium transition-colors cursor-pointer {{ $product->is_active ? 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100 dark:bg-emerald-950/50 dark:text-emerald-300' : 'bg-stone-100 text-stone-500 hover:bg-stone-200 dark:bg-white/5 dark:text-stone-400' }}">
                                                <span class="w-1.5 h-1.5 rounded-full {{ $product->is_active ? 'bg-emerald-500' : 'bg-stone-400' }}"></span>
                                                <span>{{ $product->is_active ? 'Aktif' : 'Non-Aktif' }}</span>
                                            </button>
                                        @endif
                                    </td>

                                    <td class="px-5 py-3 whitespace-nowrap text-right">
                                        <div class="inline-flex items-center gap-1.5">
                                            @if($product->trashed())
                                                <button type="button" onclick="confirmRestore({{ $product->id }}, @js($product->name))"
                                                        class="px-2.5 py-1 rounded-md border border-emerald-200 dark:border-emerald-800/60 text-emerald-700 dark:text-emerald-400 hover:bg-emerald-50 dark:hover:bg-emerald-950/30 text-xs font-medium transition-colors cursor-pointer">
                                                    Pulihkan
                                                </button>
                                                <button type="button" onclick="confirmForceDelete({{ $product->id }}, @js($product->name))"
                                                        class="px-2.5 py-1 rounded-md border border-rose-200 dark:border-rose-800/60 text-rose-700 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/30 text-xs font-medium transition-colors cursor-pointer">
                                                    Hapus Permanen
                                                </button>
                                            @else
                                                <button type="button" wire:click="edit({{ $product->id }})"
                                                        class="px-2.5 py-1 rounded-md border border-stone-200 dark:border-white/10 text-stone-700 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-white/5 text-xs font-medium transition-colors cursor-pointer">
                                                    Edit
                                                </button>
                                                <button type="button" onclick="confirmDelete({{ $product->id }}, @js($product->name))"
                                                        class="px-2.5 py-1 rounded-md border border-stone-200 dark:border-white/10 text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/30 hover:border-rose-200 text-xs font-medium transition-colors cursor-pointer">
                                                    Hapus
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-xs text-stone-400">
                                        {{ $statusFilter === 'trashed' ? 'Arsip kosong.' : 'Tidak ada produk ditemukan.' }}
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
        </main>
    </div>

    {{-- Modal Form Produk --}}
    @if ($showModal)
        <div class="fixed inset-0 z-50 overflow-y-auto" @keydown.window.escape="$wire.closeModal()" role="dialog" aria-modal="true">
            <div class="flex items-center justify-center min-h-screen p-4">
                <div class="fixed inset-0 bg-black/50 backdrop-blur-xs" wire:click="closeModal"></div>

                <div class="relative bg-white dark:bg-[#151B19] rounded-2xl w-full max-w-2xl border border-stone-200 dark:border-white/10 shadow-xl overflow-hidden">
                    <form wire:submit.prevent="save">
                        <div class="px-5 py-4 border-b border-stone-200/80 dark:border-white/10 flex items-center justify-between">
                            <h3 class="text-sm font-semibold text-stone-900 dark:text-stone-100">
                                {{ $isEdit ? 'Edit Menu' : 'Tambah Menu Baru' }}
                            </h3>
                            <button type="button" wire:click="closeModal" aria-label="Tutup"
                                    class="text-stone-400 hover:text-stone-700 dark:hover:text-stone-200 p-1.5 rounded-lg hover:bg-stone-100 dark:hover:bg-white/5 cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>
                        </div>

                        <div class="p-5 space-y-4 max-h-[calc(100vh-180px)] overflow-y-auto">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="sm:col-span-2">
                                    <label for="name" class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Nama Menu <span class="text-rose-500">*</span></label>
                                    <input type="text" id="name" wire:model="name" placeholder="Contoh: Butterscotch Sea Salt"
                                           class="w-full px-3 py-2 text-sm rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-white/[0.03] text-stone-900 dark:text-stone-100 focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                                    @error('name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label for="category_id" class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Kategori <span class="text-rose-500">*</span></label>
                                    <select id="category_id" wire:model.live="category_id"
                                            class="w-full px-3 py-2 text-sm rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] text-stone-900 dark:text-stone-100 focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                                        <option value="">Pilih Kategori</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('category_id') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <div class="flex items-center justify-between mb-1.5">
                                        <label for="sku" class="block text-xs font-medium text-stone-700 dark:text-stone-300">SKU <span class="text-rose-500">*</span></label>
                                        <button type="button" wire:click="regenerateSku" class="text-[11px] font-medium text-[#102F15] dark:text-[#D8CBB7] hover:underline cursor-pointer">
                                            Generate otomatis
                                        </button>
                                    </div>
                                    <input type="text" id="sku" wire:model="sku" placeholder="COF006"
                                           class="w-full px-3 py-2 text-sm font-mono rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-white/[0.03] text-stone-900 dark:text-stone-100 focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                                    @error('sku') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                                </div>

                                {{-- Harga Jual --}}
                                <div x-data="{
                                    rawPrice: @entangle('price').live,
                                    displayPrice: '',
                                    formatPrice(val) {
                                        let clean = String(val).replace(/\D/g, '');
                                        this.displayPrice = clean ? new Intl.NumberFormat('id-ID').format(clean) : '';
                                        this.rawPrice = clean ? parseInt(clean, 10) : '';
                                    },
                                    init() {
                                        if (this.rawPrice && this.rawPrice > 0) this.displayPrice = new Intl.NumberFormat('id-ID').format(this.rawPrice);
                                        this.$watch('rawPrice', (newVal) => {
                                            if (newVal !== undefined && newVal !== null && newVal !== '') {
                                                let clean = String(newVal).replace(/\D/g, '');
                                                let formatted = clean ? new Intl.NumberFormat('id-ID').format(clean) : '';
                                                if (this.displayPrice !== formatted) this.displayPrice = formatted;
                                            } else if (!newVal) {
                                                this.displayPrice = '';
                                            }
                                        });
                                    }
                                }">
                                    <label for="price" class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Harga Jual <span class="text-rose-500">*</span></label>
                                    <div class="relative">
                                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-xs text-stone-400">Rp</span>
                                        <input type="text" id="price" x-model="displayPrice" @input="formatPrice($event.target.value)" placeholder="25.000"
                                               class="w-full pl-9 pr-3 py-2 text-sm font-medium tabular-nums rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-white/[0.03] text-stone-900 dark:text-stone-100 focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                                    </div>
                                    @error('price') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                                </div>

                                {{-- HPP --}}
                                <div x-data="{
                                    rawHpp: @entangle('harga_beli').live,
                                    displayHpp: '',
                                    formatHpp(val) {
                                        let clean = String(val).replace(/\D/g, '');
                                        this.displayHpp = clean ? new Intl.NumberFormat('id-ID').format(clean) : '';
                                        this.rawHpp = clean ? parseInt(clean, 10) : '';
                                    },
                                    init() {
                                        if (this.rawHpp && this.rawHpp > 0) this.displayHpp = new Intl.NumberFormat('id-ID').format(this.rawHpp);
                                        this.$watch('rawHpp', (newVal) => {
                                            if (newVal !== undefined && newVal !== null && newVal !== '') {
                                                let clean = String(newVal).replace(/\D/g, '');
                                                let formatted = clean ? new Intl.NumberFormat('id-ID').format(clean) : '';
                                                if (this.displayHpp !== formatted) this.displayHpp = formatted;
                                            } else if (!newVal) {
                                                this.displayHpp = '';
                                            }
                                        });
                                    }
                                }">
                                    <label for="harga_beli" class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Modal / HPP <span class="text-rose-500">*</span></label>
                                    <div class="relative">
                                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-xs text-stone-400">Rp</span>
                                        <input type="text" id="harga_beli" x-model="displayHpp" @input="formatHpp($event.target.value)" placeholder="11.000"
                                               class="w-full pl-9 pr-3 py-2 text-sm font-medium tabular-nums rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-white/[0.03] text-stone-900 dark:text-stone-100 focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                                    </div>
                                    @error('harga_beli') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                                </div>

                                {{-- Estimasi Margin --}}
                                @php
                                    $pPrice = is_numeric($price) ? (float)$price : 0;
                                    $pHpp = is_numeric($harga_beli) ? (float)$harga_beli : 0;
                                    $pProfit = max(0, $pPrice - $pHpp);
                                    $pMargin = $pPrice > 0 ? ($pProfit / $pPrice) * 100 : 0;
                                @endphp
                                <div class="sm:col-span-2 px-3.5 py-2.5 rounded-lg bg-[#F7F7F5] dark:bg-white/[0.03] border border-stone-200/80 dark:border-white/10 flex items-center justify-between text-xs">
                                    <span class="text-stone-500">Estimasi profit per porsi</span>
                                    <div class="flex items-center gap-3 tabular-nums">
                                        <span class="font-semibold text-emerald-700 dark:text-emerald-400">Rp {{ number_format($pProfit, 0, ',', '.') }}</span>
                                        <span class="font-semibold {{ $pMargin >= 50 ? 'text-emerald-700 dark:text-emerald-400' : ($pMargin >= 35 ? 'text-amber-600' : 'text-rose-600') }}">
                                            {{ number_format($pMargin, 1) }}%
                                        </span>
                                    </div>
                                </div>

                                <div class="sm:col-span-2">
                                    <label for="barcode" class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Barcode (Opsional)</label>
                                    <input type="text" id="barcode" wire:model="barcode" placeholder="Scan atau ketik kode barcode..."
                                           class="w-full px-3 py-2 text-sm font-mono rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-white/[0.03] text-stone-900 dark:text-stone-100 focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                                </div>

                                <div class="sm:col-span-2">
                                    <label for="description" class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Deskripsi Menu</label>
                                    <textarea id="description" wire:model="description" rows="2" placeholder="Deskripsi singkat rasa atau komposisi menu..."
                                              class="w-full px-3 py-2 text-sm rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-white/[0.03] text-stone-900 dark:text-stone-100 focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]"></textarea>
                                </div>

                                <div class="sm:col-span-2">
                                    <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Foto Produk</label>
                                    <div class="flex items-center gap-3">
                                        @if ($image)
                                            <img src="{{ $image->temporaryUrl() }}" class="w-16 h-16 rounded-lg object-contain bg-[#F8F8F8] border border-stone-200 shrink-0 p-0.5">
                                        @elseif($oldImage)
                                            <img src="{{ Storage::url($oldImage) }}" class="w-16 h-16 rounded-lg object-contain bg-[#F8F8F8] border border-stone-200 shrink-0 p-0.5">
                                        @endif
                                        <div class="flex-1 min-w-0">
                                            <input type="file" wire:model="image" accept="image/*"
                                                   class="block w-full text-xs text-stone-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-stone-100 dark:file:bg-white/10 file:text-stone-700 dark:file:text-stone-200 cursor-pointer">
                                            @error('image') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                                            <p class="mt-1 text-[11px] text-stone-400">PNG, JPG, atau WebP (maks. 2MB)</p>
                                        </div>
                                    </div>
                                    <div wire:loading wire:target="image" class="mt-1.5 text-xs text-stone-500">Mengunggah gambar...</div>
                                </div>

                                <div class="sm:col-span-2 pt-1 flex items-center justify-between border-t border-stone-100 dark:border-white/5">
                                    <div>
                                        <span class="text-xs font-medium text-stone-800 dark:text-stone-200 block">Tampilkan di POS & Katalog</span>
                                        <span class="text-[11px] text-stone-400">Nonaktifkan jika stok sedang kosong</span>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" wire:model="is_active" class="sr-only peer">
                                        <div class="w-10 h-5 bg-stone-200 rounded-full peer dark:bg-white/10 peer-checked:after:translate-x-5 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-[#102F15] dark:peer-checked:bg-[#D8CBB7]"></div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="px-5 py-3.5 border-t border-stone-200/80 dark:border-white/10 flex justify-end gap-2">
                            <button type="button" wire:click="closeModal"
                                    class="px-4 py-2 rounded-lg border border-stone-200 dark:border-white/10 text-stone-700 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-white/5 text-xs font-medium cursor-pointer">
                                Batal
                            </button>
                            <button type="submit" wire:loading.attr="disabled"
                                    class="px-4 py-2 rounded-lg bg-[#102F15] hover:bg-[#194320] dark:bg-[#D8CBB7] dark:text-[#0D1A0F] text-white text-xs font-medium min-w-[100px] cursor-pointer disabled:opacity-60">
                                <span wire:loading.remove>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Menu' }}</span>
                                <span wire:loading>Menyimpan...</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>

@push('scripts')
<script>
    async function confirmDelete(id, name) {
        const ok = await window.cemaraConfirm({
            title: 'Arsipkan Menu?',
            message: `Menu "${name}" akan disembunyikan dari POS. Riwayat transaksi tetap aman.`,
            confirmText: 'Arsipkan',
            cancelText: 'Batal',
            variant: 'danger'
        });
        if (ok) @this.call('delete', id);
    }

    async function confirmRestore(id, name) {
        const ok = await window.cemaraConfirm({
            title: 'Pulihkan Menu?',
            message: `Menu "${name}" akan dikembalikan ke daftar aktif.`,
            confirmText: 'Pulihkan',
            cancelText: 'Batal',
            variant: 'primary'
        });
        if (ok) @this.call('restore', id);
    }

    async function confirmForceDelete(id, name) {
        const ok = await window.cemaraConfirm({
            title: 'Hapus Permanen?',
            message: `Menu "${name}" akan dihapus permanen dari database.`,
            confirmText: 'Hapus Permanen',
            cancelText: 'Batal',
            variant: 'danger'
        });
        if (ok) @this.call('forceDelete', id);
    }
</script>
@endpush
