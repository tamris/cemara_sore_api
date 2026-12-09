<div class="min-h-screen bg-[#F7F7F5] dark:bg-[#0D1110] transition-colors duration-200">
    @include('livewire.includes.sidebar')

    <div class="main-content-layout flex flex-col min-h-screen">
        @include('livewire.includes.header', ['title' => 'Performa Menu'])

        <main class="p-4 sm:p-6 max-w-[1440px] w-full mx-auto space-y-5 flex-1">

            {{-- KPI Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                <div class="bg-white dark:bg-[#141A18] rounded-xl p-5 border border-stone-200/80 dark:border-white/10 flex flex-col justify-between gap-2.5">
                    <span class="text-xs font-medium text-stone-500 dark:text-stone-400">Terjual ({{ $periodLabel }})</span>
                    <div class="flex items-baseline gap-1.5">
                        <span class="text-2xl font-semibold tracking-tight text-stone-900 dark:text-stone-100 tabular-nums">{{ number_format($totalCupsToday, 0, ',', '.') }}</span>
                        <span class="text-xs text-stone-400">porsi</span>
                    </div>
                    <div class="flex items-center gap-2 text-xs">
                        <span class="font-medium px-1.5 py-0.5 rounded-md tabular-nums {{ $cupsGrowth > 0 ? 'text-emerald-700 bg-emerald-50 dark:text-emerald-400 dark:bg-emerald-950/50' : ($cupsGrowth < 0 ? 'text-rose-700 bg-rose-50 dark:text-rose-400 dark:bg-rose-950/50' : 'text-stone-500 bg-stone-100 dark:bg-white/5') }}">
                            {{ $cupsGrowth > 0 ? '+' . $cupsGrowth : $cupsGrowth }}%
                        </span>
                        <span class="text-stone-400">vs sebelumnya</span>
                    </div>
                </div>

                <div class="bg-white dark:bg-[#141A18] rounded-xl p-5 border border-stone-200/80 dark:border-white/10 flex flex-col justify-between gap-2.5">
                    <span class="text-xs font-medium text-stone-500 dark:text-stone-400">Menu Terlaris</span>
                    <div class="text-lg font-semibold tracking-tight text-stone-900 dark:text-stone-100 truncate" title="{{ $topSellerName }}">
                        {{ $topSellerName }}
                    </div>
                    <div class="text-xs text-stone-500 dark:text-stone-400 tabular-nums">
                        {{ number_format($topSellerQty, 0, ',', '.') }} porsi &middot; {{ $periodLabel }}
                    </div>
                </div>

                <div class="bg-white dark:bg-[#141A18] rounded-xl p-5 border border-stone-200/80 dark:border-white/10 flex flex-col justify-between gap-2.5">
                    <span class="text-xs font-medium text-stone-500 dark:text-stone-400">Varian Terjual</span>
                    <div class="flex items-baseline gap-1.5">
                        <span class="text-2xl font-semibold tracking-tight text-stone-900 dark:text-stone-100 tabular-nums">{{ $uniqueMenuSoldToday }}</span>
                        <span class="text-xs text-stone-400">menu</span>
                    </div>
                    <div class="flex items-center gap-2 text-xs">
                        <span class="font-medium px-1.5 py-0.5 rounded-md tabular-nums {{ $uniqueMenuGrowth > 0 ? 'text-emerald-700 bg-emerald-50 dark:text-emerald-400 dark:bg-emerald-950/50' : ($uniqueMenuGrowth < 0 ? 'text-rose-700 bg-rose-50 dark:text-rose-400 dark:bg-rose-950/50' : 'text-stone-500 bg-stone-100 dark:bg-white/5') }}">
                            {{ $uniqueMenuGrowth > 0 ? '+' . $uniqueMenuGrowth : $uniqueMenuGrowth }}%
                        </span>
                        <span class="text-stone-400">vs sebelumnya</span>
                    </div>
                </div>

                <div class="bg-white dark:bg-[#141A18] rounded-xl p-5 border border-stone-200/80 dark:border-white/10 flex flex-col justify-between gap-2.5">
                    <span class="text-xs font-medium text-stone-500 dark:text-stone-400">Kategori Favorit</span>
                    <div class="text-lg font-semibold tracking-tight text-stone-900 dark:text-stone-100 truncate" title="{{ $topCategoryName }}">
                        {{ $topCategoryName }}
                    </div>
                    <div class="flex items-center gap-2 text-xs">
                        <span class="font-medium px-1.5 py-0.5 rounded-md tabular-nums {{ $categoryGrowth > 0 ? 'text-emerald-700 bg-emerald-50 dark:text-emerald-400 dark:bg-emerald-950/50' : ($categoryGrowth < 0 ? 'text-rose-700 bg-rose-50 dark:text-rose-400 dark:bg-rose-950/50' : 'text-stone-500 bg-stone-100 dark:bg-white/5') }}">
                            {{ $categoryGrowth > 0 ? '+' . $categoryGrowth : $categoryGrowth }}%
                        </span>
                        <span class="text-stone-400 tabular-nums">{{ $topCategoryQty }} porsi</span>
                    </div>
                </div>
            </div>

            {{-- Table Card --}}
            <div class="bg-white dark:bg-[#141A18] rounded-xl border border-stone-200/80 dark:border-white/10 overflow-hidden">
                <div class="p-4 sm:px-5 border-b border-stone-200/80 dark:border-white/10 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h2 id="menu-perf-title" class="text-sm font-semibold text-stone-900 dark:text-stone-100">Penjualan Per Menu</h2>
                        <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">Diurutkan berdasarkan porsi terbanyak</p>
                    </div>

                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                        <select wire:model.live="filterPeriod" aria-label="Filter Periode"
                                class="px-3 py-2 text-xs font-medium rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] text-stone-900 dark:text-stone-100 focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7] cursor-pointer">
                            <option value="today">Hari Ini</option>
                            <option value="yesterday">Kemarin</option>
                            <option value="this_week">Minggu Ini</option>
                            <option value="this_month">Bulan Ini</option>
                            <option value="last_month">Bulan Lalu</option>
                            <option value="all_time">Semua Waktu</option>
                        </select>

                        <select wire:model.live="categoryFilter" aria-label="Filter Kategori"
                                class="px-3 py-2 text-xs font-medium rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] text-stone-900 dark:text-stone-100 focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7] cursor-pointer">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div tabindex="0" role="region" aria-labelledby="menu-perf-title" class="admin-table-wrap">
                    <table class="w-full text-left border-collapse min-w-[740px]">
                        <thead class="bg-[#F7F7F5] dark:bg-white/[0.03] text-[11px] uppercase tracking-wider text-stone-500 dark:text-stone-400 font-medium">
                            <tr>
                                <th class="px-5 py-3 border-b border-stone-200/80 dark:border-white/10">Menu</th>
                                <th class="px-5 py-3 border-b border-stone-200/80 dark:border-white/10">Kategori</th>
                                <th class="px-5 py-3 border-b border-stone-200/80 dark:border-white/10 text-right">Harga</th>
                                <th class="px-5 py-3 border-b border-stone-200/80 dark:border-white/10 text-right">Terjual ({{ $periodLabel }})</th>
                                <th class="px-5 py-3 border-b border-stone-200/80 dark:border-white/10 text-right">Omset</th>
                                <th class="px-5 py-3 border-b border-stone-200/80 dark:border-white/10 text-right">All-Time</th>
                                <th class="px-5 py-3 border-b border-stone-200/80 dark:border-white/10 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100 dark:divide-white/5 text-xs sm:text-[13px]">
                            @forelse($products as $product)
                                @php
                                    $soldToday = $product->sold_period ?? 0;
                                    $revenueToday = $product->revenue_period ?? 0;
                                    $soldAllTime = $product->sold_all_time ?? 0;
                                @endphp
                                <tr class="hover:bg-stone-50/80 dark:hover:bg-white/[0.02] transition-colors">
                                    <td class="px-5 py-3 whitespace-nowrap">
                                        <div class="flex items-center gap-3">
                                            <div class="h-9 w-9 rounded-lg overflow-hidden shrink-0 border border-stone-200/80 dark:border-white/10 {{ $product->image ? 'bg-[#F6F5F1] dark:bg-[#E7E4DC]' : 'bg-[#EFE9DF] dark:bg-[#1E2724]' }} flex items-center justify-center">
                                                @if ($product->image)
                                                    <img class="h-full w-full object-contain p-1 mix-blend-multiply" src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}">
                                                @else
                                                    <span class="text-xs font-bold text-[#102F15] dark:text-[#D8CBB7]">{{ $product->initials }}</span>
                                                @endif
                                            </div>
                                            <div>
                                                <div class="font-medium text-stone-900 dark:text-stone-100">{{ $product->name }}</div>
                                                <div class="text-[11px] font-mono text-stone-400">{{ $product->sku }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-5 py-3 text-stone-500 dark:text-stone-400 whitespace-nowrap">
                                        {{ $product->category->name ?? '-' }}
                                    </td>
                                    <td class="px-5 py-3 text-right font-medium text-stone-800 dark:text-stone-200 tabular-nums whitespace-nowrap">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </td>
                                    <td class="px-5 py-3 text-right whitespace-nowrap tabular-nums">
                                        <span class="inline-flex px-2 py-0.5 rounded-md text-xs font-medium {{ $soldToday > 0 ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-300' : 'bg-stone-100 text-stone-500 dark:bg-white/5 dark:text-stone-400' }}">
                                            {{ number_format($soldToday, 0, ',', '.') }} porsi
                                        </span>
                                    </td>
                                    <td class="px-5 py-3 text-right font-semibold text-stone-900 dark:text-stone-100 tabular-nums whitespace-nowrap">
                                        Rp {{ number_format($revenueToday, 0, ',', '.') }}
                                    </td>
                                    <td class="px-5 py-3 text-right text-stone-500 dark:text-stone-400 tabular-nums whitespace-nowrap">
                                        {{ number_format($soldAllTime, 0, ',', '.') }}
                                    </td>
                                    <td class="px-5 py-3 text-right whitespace-nowrap">
                                        <button type="button" wire:click="openHistoryModal({{ $product->id }})"
                                                class="px-2.5 py-1 rounded-md border border-stone-200 dark:border-white/10 text-stone-700 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-white/5 text-xs font-medium transition-colors cursor-pointer">
                                            Rincian
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-12 text-center text-xs text-stone-400">
                                        Menu tidak ditemukan.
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

    {{-- Detail Modal --}}
    @if($showHistoryModal)
        <div class="fixed inset-0 z-50 overflow-y-auto" @keydown.window.escape="$wire.closeModal()" role="dialog" aria-modal="true">
            <div class="flex items-center justify-center min-h-screen p-4">
                <div class="fixed inset-0 bg-black/50 backdrop-blur-xs" wire:click="closeModal"></div>

                <div class="relative bg-white dark:bg-[#151B19] rounded-2xl w-full max-w-2xl border border-stone-200 dark:border-white/10 shadow-xl overflow-hidden">
                    <div class="px-5 py-4 border-b border-stone-200/80 dark:border-white/10 flex items-center justify-between">
                        <div>
                            <h3 class="text-sm font-semibold text-stone-900 dark:text-stone-100">Rincian Penjualan ({{ $periodLabel }})</h3>
                            <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">{{ $selectedProduct->name ?? '' }}</p>
                        </div>
                        <button type="button" wire:click="closeModal" aria-label="Tutup"
                                class="text-stone-400 hover:text-stone-700 dark:hover:text-stone-200 p-1.5 rounded-lg hover:bg-stone-100 dark:hover:bg-white/5 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>

                    <div class="overflow-y-auto max-h-[380px]">
                        <table class="w-full text-xs text-left border-collapse min-w-[500px]">
                            <thead class="bg-[#F7F7F5] dark:bg-white/[0.03] text-[11px] uppercase tracking-wider text-stone-500 sticky top-0">
                                <tr>
                                    <th class="px-4 py-2.5 border-b border-stone-200/80 dark:border-white/10">Waktu</th>
                                    <th class="px-4 py-2.5 border-b border-stone-200/80 dark:border-white/10">Invoice</th>
                                    <th class="px-4 py-2.5 border-b border-stone-200/80 dark:border-white/10">Pesanan</th>
                                    <th class="px-4 py-2.5 border-b border-stone-200/80 dark:border-white/10 text-right">Qty</th>
                                    <th class="px-4 py-2.5 border-b border-stone-200/80 dark:border-white/10">Catatan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-100 dark:divide-white/5">
                                @forelse($itemHistory as $detail)
                                    <tr class="hover:bg-stone-50/80 dark:hover:bg-white/[0.02]">
                                        <td class="px-4 py-2.5 text-stone-500 font-mono tabular-nums">{{ $detail->created_at->format('H:i') }}</td>
                                        <td class="px-4 py-2.5 font-mono font-medium text-stone-900 dark:text-stone-100">{{ $detail->transaction->invoice_number ?? '-' }}</td>
                                        <td class="px-4 py-2.5 text-stone-600 dark:text-stone-300">
                                            {{ ($detail->transaction->order_type ?? 'dine_in') === 'dine_in' ? ($detail->transaction->table_number ? 'Meja ' . $detail->transaction->table_number : 'Dine In') : ($detail->transaction->customer_name ?: 'Take Away') }}
                                        </td>
                                        <td class="px-4 py-2.5 text-right font-semibold text-stone-900 dark:text-stone-100 tabular-nums">{{ $detail->quantity }}</td>
                                        <td class="px-4 py-2.5 text-stone-500">{{ $detail->notes ?: '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-8 text-center text-stone-400">Belum ada transaksi pada periode ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="px-5 py-3.5 border-t border-stone-200/80 dark:border-white/10 flex justify-end">
                        <button type="button" wire:click="closeModal"
                                class="px-4 py-2 rounded-lg bg-[#102F15] hover:bg-[#194320] dark:bg-[#D8CBB7] dark:text-[#0D1A0F] text-white text-xs font-medium cursor-pointer">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
