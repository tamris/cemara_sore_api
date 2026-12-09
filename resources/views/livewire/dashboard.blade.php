<div class="min-h-screen bg-[#F7F7F5] dark:bg-[#0D1110] transition-colors duration-200">
    @include('livewire.includes.sidebar')

    <div class="main-content-layout flex flex-col min-h-screen">
        @include('livewire.includes.header', ['title' => 'Dashboard'])

        <main class="p-4 sm:p-6 max-w-[1440px] w-full mx-auto space-y-5 flex-1">

            {{-- TOP PERIOD BAR --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="flex items-center gap-2 text-xs text-stone-500 dark:text-stone-400">
                    <span class="font-medium text-stone-700 dark:text-stone-200">{{ $periodTitle }}</span>
                    <span class="text-stone-300 dark:text-stone-700">&middot;</span>
                    <span>{{ $periodRangeLabel }}</span>
                </div>

                <div class="inline-flex items-center self-start sm:self-auto bg-white dark:bg-[#141A18] p-1 rounded-xl border border-stone-200/80 dark:border-white/10 gap-0.5"
                     role="tablist"
                     aria-label="Periode Dashboard">
                    @foreach ([
                        'today' => 'Hari Ini',
                        '7days' => '7 Hari',
                        'month' => 'Bulan Ini',
                    ] as $key => $label)
                        <button type="button"
                                wire:click="setPeriod('{{ $key }}')"
                                role="tab"
                                aria-selected="{{ $period === $key ? 'true' : 'false' }}"
                                class="px-3 py-1.5 rounded-lg text-xs font-medium transition-colors cursor-pointer {{ $period === $key
                                    ? 'bg-[#102F15] text-white dark:bg-[#D8CBB7] dark:text-[#0D1A0F] shadow-sm'
                                    : 'text-stone-600 dark:text-stone-400 hover:text-stone-900 dark:hover:text-stone-100 hover:bg-stone-100/70 dark:hover:bg-white/5' }}">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- ROW 1: KPI METRICS --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

                {{-- Omset / Pendapatan --}}
                <div class="bg-white dark:bg-[#141A18] rounded-xl p-5 border border-stone-200/80 dark:border-white/10 flex flex-col justify-between gap-3">
                    <span class="text-xs font-medium text-stone-500 dark:text-stone-400">
                        {{ $period === 'today' ? 'Pendapatan Hari Ini' : ($period === '7days' ? 'Omset 7 Hari' : 'Omset Bulan Ini') }}
                    </span>
                    <div class="text-2xl font-semibold tracking-tight text-stone-900 dark:text-stone-100 tabular-nums">
                        Rp {{ number_format($todayRevenue, 0, ',', '.') }}
                    </div>
                    <div class="flex items-center gap-2 text-xs">
                        @if ($revenueGrowth > 0)
                            <span class="font-medium text-emerald-700 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950/50 px-1.5 py-0.5 rounded-md tabular-nums">+{{ $revenueGrowth }}%</span>
                        @elseif ($revenueGrowth < 0)
                            <span class="font-medium text-rose-700 dark:text-rose-400 bg-rose-50 dark:bg-rose-950/50 px-1.5 py-0.5 rounded-md tabular-nums">{{ $revenueGrowth }}%</span>
                        @else
                            <span class="font-medium text-stone-500 bg-stone-100 dark:bg-white/5 px-1.5 py-0.5 rounded-md tabular-nums">0%</span>
                        @endif
                        <span class="text-stone-400 dark:text-stone-500 truncate">{{ $comparisonLabel }}</span>
                    </div>
                </div>

                {{-- Profit Bersih --}}
                <div class="bg-white dark:bg-[#141A18] rounded-xl p-5 border border-stone-200/80 dark:border-white/10 flex flex-col justify-between gap-3">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-medium text-stone-500 dark:text-stone-400">Profit Bersih</span>
                        @if ($todayRevenue > 0)
                            <span class="text-[11px] font-medium text-emerald-700 dark:text-emerald-400 tabular-nums">Margin {{ number_format($profitMargin, 1, ',', '.') }}%</span>
                        @endif
                    </div>
                    <div class="text-2xl font-semibold tracking-tight text-emerald-700 dark:text-emerald-400 tabular-nums">
                        Rp {{ number_format($todayProfit, 0, ',', '.') }}
                    </div>
                    <div class="flex items-center gap-2 text-xs">
                        @if ($profitGrowth > 0)
                            <span class="font-medium text-emerald-700 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950/50 px-1.5 py-0.5 rounded-md tabular-nums">+{{ $profitGrowth }}%</span>
                        @elseif ($profitGrowth < 0)
                            <span class="font-medium text-rose-700 dark:text-rose-400 bg-rose-50 dark:bg-rose-950/50 px-1.5 py-0.5 rounded-md tabular-nums">{{ $profitGrowth }}%</span>
                        @else
                            <span class="font-medium text-stone-500 bg-stone-100 dark:bg-white/5 px-1.5 py-0.5 rounded-md tabular-nums">0%</span>
                        @endif
                        <span class="text-stone-400 dark:text-stone-500 truncate">{{ $comparisonLabel }}</span>
                    </div>
                </div>

                {{-- Transaksi --}}
                <div class="bg-white dark:bg-[#141A18] rounded-xl p-5 border border-stone-200/80 dark:border-white/10 flex flex-col justify-between gap-3">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-medium text-stone-500 dark:text-stone-400">
                            {{ $period === 'today' ? 'Transaksi Hari Ini' : 'Total Transaksi' }}
                        </span>
                        @if ($todayTransactions > 0)
                            <span class="text-[11px] text-stone-400 dark:text-stone-500 tabular-nums">Avg Rp {{ number_format($avgOrderValue, 0, ',', '.') }}</span>
                        @endif
                    </div>
                    <div class="flex items-baseline gap-1.5">
                        <span class="text-2xl font-semibold tracking-tight text-stone-900 dark:text-stone-100 tabular-nums">
                            {{ number_format($todayTransactions, 0, ',', '.') }}
                        </span>
                        <span class="text-xs text-stone-400">nota</span>
                    </div>
                    <div class="flex items-center gap-2 text-xs">
                        @if ($transactionsGrowth > 0)
                            <span class="font-medium text-emerald-700 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950/50 px-1.5 py-0.5 rounded-md tabular-nums">+{{ $transactionsGrowth }}%</span>
                        @elseif ($transactionsGrowth < 0)
                            <span class="font-medium text-rose-700 dark:text-rose-400 bg-rose-50 dark:bg-rose-950/50 px-1.5 py-0.5 rounded-md tabular-nums">{{ $transactionsGrowth }}%</span>
                        @else
                            <span class="font-medium text-stone-500 bg-stone-100 dark:bg-white/5 px-1.5 py-0.5 rounded-md tabular-nums">0%</span>
                        @endif
                        <span class="text-stone-400 dark:text-stone-500 truncate">{{ $comparisonLabel }}</span>
                    </div>
                </div>

                {{-- Item Terjual --}}
                <div class="bg-white dark:bg-[#141A18] rounded-xl p-5 border border-stone-200/80 dark:border-white/10 flex flex-col justify-between gap-3">
                    <span class="text-xs font-medium text-stone-500 dark:text-stone-400">Item Terjual</span>
                    <div class="flex items-baseline gap-1.5">
                        <span class="text-2xl font-semibold tracking-tight text-stone-900 dark:text-stone-100 tabular-nums">
                            {{ number_format($todayItemsSold, 0, ',', '.') }}
                        </span>
                        <span class="text-xs text-stone-400">porsi</span>
                    </div>
                    <div class="flex items-center gap-2 text-xs">
                        @if ($itemsSoldGrowth > 0)
                            <span class="font-medium text-emerald-700 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950/50 px-1.5 py-0.5 rounded-md tabular-nums">+{{ $itemsSoldGrowth }}%</span>
                        @elseif ($itemsSoldGrowth < 0)
                            <span class="font-medium text-rose-700 dark:text-rose-400 bg-rose-50 dark:bg-rose-950/50 px-1.5 py-0.5 rounded-md tabular-nums">{{ $itemsSoldGrowth }}%</span>
                        @else
                            <span class="font-medium text-stone-500 bg-stone-100 dark:bg-white/5 px-1.5 py-0.5 rounded-md tabular-nums">0%</span>
                        @endif
                        <span class="text-stone-400 dark:text-stone-500 truncate">{{ $comparisonLabel }}</span>
                    </div>
                </div>

            </div>

            {{-- ROW 2: CHARTS --}}
            <div x-data="cemaraDashboardCharts()" class="grid grid-cols-1 xl:grid-cols-3 gap-4">
                {{-- Tren Penjualan --}}
                <div class="xl:col-span-2 bg-white dark:bg-[#141A18] rounded-xl border border-stone-200/80 dark:border-white/10 p-5 flex flex-col justify-between">
                    <div class="mb-4">
                        <h2 class="text-sm font-semibold text-stone-900 dark:text-stone-100">Tren Penjualan</h2>
                        <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">{{ $chartSubtitle }}</p>
                    </div>

                    <div id="salesChartWrapper"
                         x-ref="salesWrapper"
                         data-labels='@json($chartLabels)'
                         data-values='@json($chartData)'
                         class="w-full h-[260px] sm:h-[300px]">
                        <div wire:ignore id="salesChart" x-ref="salesChart" class="w-full h-full"></div>
                    </div>
                </div>

                {{-- Metode Pembayaran --}}
                <div class="bg-white dark:bg-[#141A18] rounded-xl border border-stone-200/80 dark:border-white/10 p-5 flex flex-col justify-between">
                    <div class="mb-4">
                        <h2 class="text-sm font-semibold text-stone-900 dark:text-stone-100">Metode Pembayaran</h2>
                        <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">{{ $paymentSubtitle }}</p>
                    </div>

                    <div id="paymentChartWrapper"
                         x-ref="paymentWrapper"
                         data-stats='@json($paymentMethodStats)'
                         class="w-full flex justify-center h-[260px] sm:h-[300px] items-center">
                        <div wire:ignore id="paymentChart" x-ref="paymentChart" class="w-full flex justify-center h-full items-center"></div>
                    </div>
                </div>
            </div>

            {{-- ROW 3: RECENT TRANSACTIONS & TOP PRODUCTS --}}
            <div class="grid grid-cols-1 xl:grid-cols-2 gap-4">

                {{-- Transaksi Terbaru --}}
                <div class="bg-white dark:bg-[#141A18] rounded-xl border border-stone-200/80 dark:border-white/10 overflow-hidden flex flex-col">
                    <div class="px-5 py-3.5 border-b border-stone-200/80 dark:border-white/10 flex justify-between items-center">
                        <h2 class="text-sm font-semibold text-stone-900 dark:text-stone-100">Transaksi Terbaru</h2>
                        <a href="{{ route('transactions.index') }}" wire:navigate class="text-xs font-medium text-[#102F15] dark:text-[#D8CBB7] hover:underline">
                            Lihat semua
                        </a>
                    </div>

                    <div class="divide-y divide-stone-100 dark:divide-white/5 flex-1">
                        @forelse ($recentTransactions ?? [] as $transaction)
                            <div class="px-5 py-3.5 flex items-center justify-between gap-3 hover:bg-stone-50/80 dark:hover:bg-white/[0.02] transition-colors">
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-2">
                                        <span class="font-mono font-semibold text-xs sm:text-[13px] text-stone-900 dark:text-stone-100 truncate">
                                            {{ $transaction->invoice_number }}
                                        </span>
                                        <span class="text-[11px] text-stone-400 shrink-0">{{ $transaction->created_at->diffForHumans() }}</span>
                                    </div>
                                    <p class="text-xs text-stone-500 dark:text-stone-400 truncate mt-0.5">
                                        {{ $transaction->user?->name ?? ($transaction->order_source === 'self_order' ? 'Self-Order' : 'Kasir') }}
                                        &middot;
                                        {{ ($transaction->order_type ?? 'dine_in') === 'dine_in' ? ($transaction->table_number ? 'Meja ' . $transaction->table_number : 'Dine In') : (($transaction->order_type ?? '') === 'take_away' ? 'Bawa Pulang' : 'Delivery') }}
                                    </p>
                                </div>
                                <div class="text-right shrink-0">
                                    <p class="text-xs sm:text-[13px] font-semibold text-stone-900 dark:text-stone-100 tabular-nums">
                                        Rp {{ number_format($transaction->total, 0, ',', '.') }}
                                    </p>
                                    <span class="inline-block text-[10px] font-medium px-2 py-0.5 rounded-md mt-0.5
                                        {{ $transaction->payment_method === 'qris'
                                            ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-300'
                                            : ($transaction->payment_method === 'transfer'
                                                ? 'bg-amber-50 text-amber-700 dark:bg-amber-950/50 dark:text-amber-300'
                                                : 'bg-stone-100 text-stone-600 dark:bg-white/10 dark:text-stone-300') }}">
                                        {{ $transaction->payment_method === 'cash' ? 'Tunai' : strtoupper($transaction->payment_method) }}
                                    </span>
                                </div>
                            </div>
                        @empty
                            <div class="px-5 py-12 text-center text-xs text-stone-400">
                                Belum ada transaksi hari ini.
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- Produk Terlaris --}}
                <div class="bg-white dark:bg-[#141A18] rounded-xl border border-stone-200/80 dark:border-white/10 overflow-hidden flex flex-col">
                    <div class="px-5 py-3.5 border-b border-stone-200/80 dark:border-white/10 flex justify-between items-center">
                        <div class="flex items-center gap-2">
                            <h2 class="text-sm font-semibold text-stone-900 dark:text-stone-100">Produk Terlaris</h2>
                            <span class="text-[11px] text-stone-400 dark:text-stone-500">&middot; {{ $topProductsSubtitle }}</span>
                        </div>
                        <a href="{{ route('stock-management.index') }}" wire:navigate class="text-xs font-medium text-[#102F15] dark:text-[#D8CBB7] hover:underline">
                            Detail performa
                        </a>
                    </div>

                    <div class="divide-y divide-stone-100 dark:divide-white/5 flex-1">
                        @forelse ($topProducts ?? [] as $index => $product)
                            <div class="px-5 py-3.5 flex items-center gap-3 hover:bg-stone-50/80 dark:hover:bg-white/[0.02] transition-colors">
                                <span class="w-6 h-6 rounded-md text-xs font-semibold flex items-center justify-center shrink-0 tabular-nums
                                    {{ $index === 0 ? 'bg-[#102F15] text-[#D8CBB7] dark:bg-[#D8CBB7] dark:text-[#0D1A0F]' : 'bg-stone-100 text-stone-600 dark:bg-white/10 dark:text-stone-300' }}">
                                    {{ $index + 1 }}
                                </span>
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs sm:text-[13px] font-medium text-stone-900 dark:text-stone-100 truncate">{{ $product->name }}</p>
                                    <p class="text-[11px] text-stone-500 dark:text-stone-400 truncate">{{ $product->category->name ?? '-' }}</p>
                                </div>
                                <div class="text-right shrink-0">
                                    <span class="text-xs sm:text-[13px] font-semibold text-stone-900 dark:text-stone-100 tabular-nums">{{ number_format($product->total_sold, 0, ',', '.') }}</span>
                                    <span class="text-[11px] text-stone-400 ml-0.5">porsi</span>
                                </div>
                            </div>
                        @empty
                            <div class="px-5 py-12 text-center text-xs text-stone-400">
                                Belum ada data penjualan.
                            </div>
                        @endforelse
                    </div>
                </div>

            </div>
        </main>
    </div>
</div>
