<div class="min-h-screen bg-[#F7F7F5] dark:bg-[#0D1110] transition-colors duration-200">
    @include('livewire.includes.sidebar')

    <div class="main-content-layout flex flex-col min-h-screen">
        @include('livewire.includes.header', ['title' => 'Analisis Bisnis'])

        <main class="p-4 sm:p-6 max-w-[1440px] w-full mx-auto space-y-5 flex-1">

            {{-- TOP PERIOD BAR --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2 text-xs text-stone-500 dark:text-stone-400">
                    <span class="font-medium text-stone-700 dark:text-stone-200">{{ $periodTitle }}</span>
                    <span class="text-stone-300 dark:text-stone-700">&middot;</span>
                    <span>{{ $periodRangeLabel }}</span>
                    <span class="text-stone-300 dark:text-stone-700">&middot;</span>
                    <span class="tabular-nums">{{ number_format($totalTransactions, 0, ',', '.') }} nota dianalisis</span>
                </div>

                <div class="inline-flex items-center self-start sm:self-auto bg-white dark:bg-[#141A18] p-1 rounded-xl border border-stone-200/80 dark:border-white/10 gap-0.5"
                     role="tablist"
                     aria-label="Periode Analisis">
                    @foreach ([
                        '7days' => '7 Hari',
                        'this_month' => 'Bulan Ini',
                        'last_month' => 'Bulan Lalu',
                        'all' => 'Semua',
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

            {{-- ROW 1: 4 EXECUTIVE INSIGHT CARDS --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

                {{-- Jam Tersibuk --}}
                <div class="bg-white dark:bg-[#141A18] rounded-xl p-5 border border-stone-200/80 dark:border-white/10 flex flex-col justify-between gap-2.5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-medium text-stone-500 dark:text-stone-400">Jam Tersibuk</span>
                        <span class="text-[10.5px] font-semibold px-2 py-0.5 rounded-md bg-[#102F15]/[0.07] dark:bg-[#D8CBB7]/15 text-[#102F15] dark:text-[#D8CBB7]">Peak Hour</span>
                    </div>
                    <div class="text-2xl font-semibold tracking-tight text-stone-900 dark:text-stone-100 tabular-nums">
                        {{ $peakHourSummary['slot'] }}
                    </div>
                    <p class="text-xs text-stone-500 dark:text-stone-400 tabular-nums">
                        {{ number_format($peakHourSummary['count'], 0, ',', '.') }} nota &middot; Rp {{ number_format($peakHourSummary['revenue'], 0, ',', '.') }}
                    </p>
                </div>

                {{-- Hari Paling Ramai --}}
                <div class="bg-white dark:bg-[#141A18] rounded-xl p-5 border border-stone-200/80 dark:border-white/10 flex flex-col justify-between gap-2.5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-medium text-stone-500 dark:text-stone-400">Hari Paling Ramai</span>
                        @if($busiestDaySummary['daysObserved'] > 0)
                            <span class="text-[11px] text-stone-400 dark:text-stone-500 tabular-nums">{{ $busiestDaySummary['totalCount'] }} nota</span>
                        @endif
                    </div>
                    <div class="text-2xl font-semibold tracking-tight text-stone-900 dark:text-stone-100">
                        {{ $busiestDaySummary['day'] }}
                    </div>
                    <p class="text-xs text-stone-500 dark:text-stone-400 tabular-nums">
                        Rata-rata Rp {{ number_format($busiestDaySummary['avgRevenue'], 0, ',', '.') }} / hari
                    </p>
                </div>

                {{-- Rata-Rata Struk (AOV) --}}
                <div class="bg-white dark:bg-[#141A18] rounded-xl p-5 border border-stone-200/80 dark:border-white/10 flex flex-col justify-between gap-2.5">
                    <span class="text-xs font-medium text-stone-500 dark:text-stone-400">Rata-Rata Struk (AOV)</span>
                    <div class="text-2xl font-semibold tracking-tight text-emerald-700 dark:text-emerald-400 tabular-nums">
                        Rp {{ number_format($avgOrderValue, 0, ',', '.') }}
                    </div>
                    <p class="text-xs text-stone-500 dark:text-stone-400 tabular-nums">
                        Rata-rata {{ number_format($avgItemsPerOrder, 1, ',', '.') }} porsi per transaksi
                    </p>
                </div>

                {{-- Tipe Pesanan Dominan --}}
                <div class="bg-white dark:bg-[#141A18] rounded-xl p-5 border border-stone-200/80 dark:border-white/10 flex flex-col justify-between gap-2.5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-medium text-stone-500 dark:text-stone-400">Tipe Pesanan Utama</span>
                        <span class="text-[11px] font-semibold text-emerald-700 dark:text-emerald-400 tabular-nums">{{ number_format($dominantOrderType['share'] ?? 0, 1, ',', '.') }}%</span>
                    </div>
                    <div class="text-2xl font-semibold tracking-tight text-stone-900 dark:text-stone-100">
                        {{ $dominantOrderType['label'] ?? '-' }}
                    </div>
                    <p class="text-xs text-stone-500 dark:text-stone-400 tabular-nums">
                        {{ number_format($dominantOrderType['count'] ?? 0, 0, ',', '.') }} nota &middot; Rp {{ number_format($dominantOrderType['revenue'] ?? 0, 0, ',', '.') }}
                    </p>
                </div>

            </div>

            {{-- CHARTS SECTION (Single SPA-Safe Alpine Controller) --}}
            <div x-data="cemaraAnalyticsCharts()" class="space-y-5">

                {{-- ROW 2: PEAK HOURS + WEEKDAY PERFORMANCE --}}
                <div class="grid grid-cols-1 xl:grid-cols-3 gap-4">

                    {{-- Pola Jam Ramai (08:00 - 22:00) --}}
                    <div class="xl:col-span-2 bg-white dark:bg-[#141A18] rounded-xl border border-stone-200/80 dark:border-white/10 p-5 flex flex-col justify-between">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                            <div>
                                <h2 class="text-sm font-semibold text-stone-900 dark:text-stone-100">Pola Jam Ramai</h2>
                                <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">Distribusi penjualan per jam untuk mengatur jadwal shift barista</p>
                            </div>

                            <div class="inline-flex items-center self-start sm:self-auto p-0.5 rounded-lg bg-stone-100 dark:bg-white/[0.05] text-[11px] gap-0.5">
                                <button type="button" wire:click="setHourlyMetric('transactions')"
                                        class="px-2.5 py-1 rounded-md font-medium transition-colors cursor-pointer {{ $hourlyMetric === 'transactions'
                                            ? 'bg-white dark:bg-[#1E2623] text-stone-900 dark:text-white shadow-sm'
                                            : 'text-stone-500 dark:text-stone-400 hover:text-stone-800 dark:hover:text-stone-200' }}">
                                    Jumlah Nota
                                </button>
                                <button type="button" wire:click="setHourlyMetric('revenue')"
                                        class="px-2.5 py-1 rounded-md font-medium transition-colors cursor-pointer {{ $hourlyMetric === 'revenue'
                                            ? 'bg-white dark:bg-[#1E2623] text-stone-900 dark:text-white shadow-sm'
                                            : 'text-stone-500 dark:text-stone-400 hover:text-stone-800 dark:hover:text-stone-200' }}">
                                    Omzet (Rp)
                                </button>
                            </div>
                        </div>

                        <div x-ref="hourlyWrapper"
                             data-payload='@json($hourlyPayload)'
                             class="w-full min-h-[280px]">
                            <div wire:ignore x-ref="hourlyChart" class="w-full"></div>
                        </div>
                    </div>

                    {{-- Performa Hari dalam Seminggu --}}
                    <div class="bg-white dark:bg-[#141A18] rounded-xl border border-stone-200/80 dark:border-white/10 p-5 flex flex-col justify-between">
                        <div class="mb-4">
                            <h2 class="text-sm font-semibold text-stone-900 dark:text-stone-100">Performa per Hari</h2>
                            <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">Rata-rata omzet harian (Weekday vs Weekend)</p>
                        </div>

                        <div x-ref="weekdayWrapper"
                             data-payload='@json($weekdayPayload)'
                             class="w-full min-h-[280px]">
                            <div wire:ignore x-ref="weekdayChart" class="w-full"></div>
                        </div>
                    </div>

                </div>

                {{-- ROW 3: CATEGORY CONTRIBUTION + CUSTOMER BEHAVIOR --}}
                <div class="grid grid-cols-1 xl:grid-cols-3 gap-4">

                    {{-- Kontribusi Kategori --}}
                    <div class="xl:col-span-2 bg-white dark:bg-[#141A18] rounded-xl border border-stone-200/80 dark:border-white/10 p-5 flex flex-col justify-between">
                        <div class="mb-2">
                            <h2 class="text-sm font-semibold text-stone-900 dark:text-stone-100">Kontribusi Kategori</h2>
                            <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">Perbandingan omzet dan profit kotor setiap kategori menu</p>
                        </div>

                        <div x-ref="categoryWrapper"
                             data-payload='@json($categoryPayload)'
                             class="w-full min-h-[250px]">
                            <div wire:ignore x-ref="categoryChart" class="w-full"></div>
                        </div>

                        @if(count($categoryBreakdown) > 0)
                            <div class="pt-3 mt-2 border-t border-stone-100 dark:border-white/[0.06] flex flex-wrap gap-2">
                                @foreach($categoryBreakdown as $cat)
                                    <div class="px-2.5 py-1 rounded-lg bg-stone-50 dark:bg-white/[0.03] border border-stone-200/70 dark:border-white/[0.08] text-[11px] flex items-center gap-1.5">
                                        <span class="font-medium text-stone-700 dark:text-stone-200">{{ $cat['name'] }}</span>
                                        <span class="font-semibold text-[#102F15] dark:text-[#D8CBB7] tabular-nums">{{ number_format($cat['share'], 1, ',', '.') }}%</span>
                                        <span class="text-stone-400 tabular-nums">({{ number_format($cat['qty'], 0, ',', '.') }})</span>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    {{-- Perilaku Pelanggan: Tipe Pesanan & Metode Pembayaran --}}
                    <div class="bg-white dark:bg-[#141A18] rounded-xl border border-stone-200/80 dark:border-white/10 p-5 flex flex-col justify-between gap-5">
                        {{-- Tipe Pesanan --}}
                        <div class="space-y-3">
                            <div>
                                <h2 class="text-sm font-semibold text-stone-900 dark:text-stone-100">Tipe Pesanan</h2>
                                <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">Proporsi cara pelanggan menikmati menu</p>
                            </div>

                            <div class="space-y-3">
                                @foreach($orderTypeList as $idx => $item)
                                    <div class="space-y-1">
                                        <div class="flex items-center justify-between text-xs">
                                            <span class="font-medium text-stone-800 dark:text-stone-200">{{ $item['label'] }}</span>
                                            <span class="tabular-nums text-stone-500 dark:text-stone-400">
                                                <strong class="text-stone-900 dark:text-stone-100">{{ number_format($item['share'], 1, ',', '.') }}%</strong>
                                                &middot; {{ number_format($item['count'], 0, ',', '.') }} nota
                                            </span>
                                        </div>
                                        <div class="w-full h-2 rounded-full bg-stone-100 dark:bg-white/[0.06] overflow-hidden">
                                            <div class="h-full rounded-full transition-all duration-300 {{ $idx === 0 ? 'bg-[#102F15] dark:bg-[#D8CBB7]' : ($idx === 1 ? 'bg-emerald-600 dark:bg-emerald-400/80' : 'bg-amber-600/80 dark:bg-amber-400/75') }}"
                                                 style="width: {{ min(100, $item['share']) }}%"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Metode Pembayaran --}}
                        <div class="pt-4 border-t border-stone-100 dark:border-white/[0.06] space-y-3">
                            <div>
                                <h2 class="text-sm font-semibold text-stone-900 dark:text-stone-100">Metode Pembayaran</h2>
                                <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">Preferensi transaksi non-tunai vs tunai</p>
                            </div>

                            <div class="space-y-3">
                                @foreach($paymentList as $idx => $pm)
                                    <div class="space-y-1">
                                        <div class="flex items-center justify-between text-xs">
                                            <span class="font-medium text-stone-800 dark:text-stone-200">{{ $pm['label'] }}</span>
                                            <span class="tabular-nums text-stone-500 dark:text-stone-400">
                                                <strong class="text-stone-900 dark:text-stone-100">{{ number_format($pm['share'], 1, ',', '.') }}%</strong>
                                                &middot; Rp {{ number_format($pm['revenue'], 0, ',', '.') }}
                                            </span>
                                        </div>
                                        <div class="w-full h-2 rounded-full bg-stone-100 dark:bg-white/[0.06] overflow-hidden">
                                            <div class="h-full rounded-full transition-all duration-300 {{ $idx === 0 ? 'bg-[#102F15] dark:bg-[#D8CBB7]' : ($idx === 1 ? 'bg-emerald-600 dark:bg-emerald-400/80' : 'bg-amber-600/80 dark:bg-amber-400/75') }}"
                                                 style="width: {{ min(100, $pm['share']) }}%"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                </div>

            </div>

            {{-- ROW 4: ACTIONABLE MENU INSIGHTS (TOP PROFIT VS SLOW MOVING) --}}
            <div class="grid grid-cols-1 xl:grid-cols-2 gap-4">

                {{-- Top 5 Menu Penyumbang Profit Terbesar --}}
                <div class="bg-white dark:bg-[#141A18] rounded-xl border border-stone-200/80 dark:border-white/10 overflow-hidden flex flex-col">
                    <div class="px-5 py-3.5 border-b border-stone-200/80 dark:border-white/10 flex items-center justify-between gap-2">
                        <div>
                            <h2 class="text-sm font-semibold text-stone-900 dark:text-stone-100">Menu Paling Cuan</h2>
                            <p class="text-[11px] text-stone-500 dark:text-stone-400 mt-0.5">5 menu penyumbang profit terbesar pada periode ini</p>
                        </div>
                        <a href="{{ route('hpp.index') }}" wire:navigate class="text-xs font-medium text-[#102F15] dark:text-[#D8CBB7] hover:underline shrink-0">
                            Cek HPP
                        </a>
                    </div>

                    <div class="divide-y divide-stone-100 dark:divide-white/5 flex-1">
                        @forelse($topProfitMenus as $index => $menu)
                            <div class="px-5 py-3.5 flex items-center justify-between gap-3 hover:bg-stone-50/80 dark:hover:bg-white/[0.02] transition-colors">
                                <div class="flex items-center gap-3 min-w-0">
                                    <span class="w-6 h-6 rounded-md text-xs font-semibold flex items-center justify-center shrink-0 tabular-nums {{ $index === 0 ? 'bg-[#102F15] text-[#D8CBB7] dark:bg-[#D8CBB7] dark:text-[#0D1A0F]' : 'bg-stone-100 text-stone-600 dark:bg-white/10 dark:text-stone-300' }}">
                                        {{ $index + 1 }}
                                    </span>
                                    <div class="min-w-0">
                                        <p class="text-xs sm:text-[13px] font-medium text-stone-900 dark:text-stone-100 truncate">{{ $menu['name'] }}</p>
                                        <p class="text-[11px] text-stone-500 dark:text-stone-400 truncate tabular-nums">
                                            {{ $menu['category'] }} &middot; {{ number_format($menu['qty'], 0, ',', '.') }} porsi &middot; Margin {{ number_format($menu['margin'], 1, ',', '.') }}%
                                        </p>
                                    </div>
                                </div>
                                <div class="text-right shrink-0">
                                    <p class="text-xs sm:text-[13px] font-semibold text-emerald-700 dark:text-emerald-400 tabular-nums">
                                        +Rp {{ number_format($menu['profit'], 0, ',', '.') }}
                                    </p>
                                    <p class="text-[11px] text-stone-400 tabular-nums">
                                        Omzet Rp {{ number_format($menu['sales'], 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>
                        @empty
                            <div class="px-5 py-12 text-center text-xs text-stone-400">
                                Belum ada data penjualan pada periode ini.
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- 5 Menu Perlu Perhatian / Kandidat Promo --}}
                <div class="bg-white dark:bg-[#141A18] rounded-xl border border-stone-200/80 dark:border-white/10 overflow-hidden flex flex-col">
                    <div class="px-5 py-3.5 border-b border-stone-200/80 dark:border-white/10 flex items-center justify-between gap-2">
                        <div>
                            <h2 class="text-sm font-semibold text-stone-900 dark:text-stone-100">Menu Perlu Perhatian</h2>
                            <p class="text-[11px] text-stone-500 dark:text-stone-400 mt-0.5">Menu aktif paling jarang dipesan — cocok untuk promo bundling</p>
                        </div>
                        <a href="{{ route('stock-management.index') }}" wire:navigate class="text-xs font-medium text-[#102F15] dark:text-[#D8CBB7] hover:underline shrink-0">
                            Semua menu
                        </a>
                    </div>

                    <div class="divide-y divide-stone-100 dark:divide-white/5 flex-1">
                        @forelse($slowMovingMenus as $menu)
                            <div class="px-5 py-3.5 flex items-center justify-between gap-3 hover:bg-stone-50/80 dark:hover:bg-white/[0.02] transition-colors">
                                <div class="min-w-0">
                                    <p class="text-xs sm:text-[13px] font-medium text-stone-900 dark:text-stone-100 truncate">{{ $menu['name'] }}</p>
                                    <p class="text-[11px] text-stone-500 dark:text-stone-400 truncate tabular-nums">
                                        {{ $menu['category'] }} &middot; Harga Rp {{ number_format($menu['price'], 0, ',', '.') }}
                                    </p>
                                </div>
                                <div class="text-right shrink-0 flex items-center gap-2.5">
                                    <div>
                                        <span class="inline-flex px-2 py-0.5 rounded-md text-[11px] font-semibold tabular-nums {{ $menu['qty'] === 0 ? 'bg-rose-50 text-rose-700 dark:bg-rose-950/50 dark:text-rose-300' : 'bg-amber-50 text-amber-700 dark:bg-amber-950/50 dark:text-amber-300' }}">
                                            {{ number_format($menu['qty'], 0, ',', '.') }} porsi
                                        </span>
                                        <p class="text-[11px] text-stone-400 tabular-nums mt-0.5">
                                            Rp {{ number_format($menu['sales'], 0, ',', '.') }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="px-5 py-12 text-center text-xs text-stone-400">
                                Tidak ada menu aktif.
                            </div>
                        @endforelse
                    </div>
                </div>

            </div>
        </main>
    </div>
</div>
