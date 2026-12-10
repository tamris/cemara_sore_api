<div class="min-h-screen bg-[#F7F7F5] dark:bg-[#0D1110] transition-colors duration-200">
    @include('livewire.includes.sidebar')

    <div class="main-content-layout flex flex-col min-h-screen">
        @include('livewire.includes.header', ['title' => 'Analisis Stok'])

        <main class="p-4 sm:p-6 max-w-[1440px] w-full mx-auto space-y-5 flex-1"
              x-data="window.cemaraSupervisorCharts()">

            @include('livewire.includes.flash-toast')

            <script type="application/json" x-ref="supData">@json($chartPayload)</script>

            {{-- SUB-HEADER: PERIODE & SWITCHER --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="text-xs text-stone-500 dark:text-stone-400">
                    <span class="font-medium text-stone-700 dark:text-stone-300">Ringkasan {{ $periodLabel }}</span>
                </div>

                <div class="inline-flex items-center gap-1 p-1 rounded-lg bg-stone-200/70 dark:bg-white/[0.05] w-fit text-xs">
                    @foreach ([
                        '7d' => '7 Hari',
                        '14d' => '14 Hari',
                        'month' => 'Bulan Ini',
                    ] as $pKey => $pLabel)
                        <button type="button" wire:click="setPeriod('{{ $pKey }}')"
                                class="px-3 py-1 rounded-md font-medium transition-colors cursor-pointer {{ $period === $pKey
                                    ? 'bg-white dark:bg-[#D8CBB7] text-[#102F15] dark:text-[#0D1A0F] shadow-sm font-semibold'
                                    : 'text-stone-600 dark:text-stone-400 hover:text-stone-900 dark:hover:text-stone-100' }}">
                            {{ $pLabel }}
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- ROW 1: 4 STOCK ANALYTICS KPI CARDS --}}
            <div class="grid grid-cols-2 xl:grid-cols-4 gap-3.5 sm:gap-4">
                <a href="{{ route('ingredients.index') }}" wire:navigate
                   class="bg-white dark:bg-[#141A18] rounded-xl p-4 sm:p-5 border border-stone-200/80 dark:border-white/10 hover:border-stone-300 dark:hover:border-white/20 transition-colors">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-medium text-stone-500 dark:text-stone-400">Kesehatan Stok</span>
                        <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold tabular-nums {{ $healthRate >= 85 ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300' : 'bg-amber-50 text-amber-700 dark:bg-amber-500/15 dark:text-amber-300' }}">
                            {{ $safeCount }}/{{ $totalIngredients }} aman
                        </span>
                    </div>
                    <div class="text-2xl font-semibold tracking-tight text-stone-900 dark:text-stone-100 tabular-nums mt-2">
                        {{ number_format($healthRate, 1, ',', '.') }}%
                    </div>
                </a>

                <a href="{{ route('ingredients.index') }}" wire:navigate
                   class="bg-white dark:bg-[#141A18] rounded-xl p-4 sm:p-5 border transition-colors {{ ($emptyCount + $warningCount) > 0 ? 'border-amber-300/80 dark:border-amber-500/40 hover:border-amber-400' : 'border-stone-200/80 dark:border-white/10 hover:border-stone-300 dark:hover:border-white/20' }}">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-medium text-stone-500 dark:text-stone-400">Perlu Restok</span>
                        @if($emptyCount > 0)
                            <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-rose-50 text-rose-700 dark:bg-rose-500/15 dark:text-rose-300">{{ $emptyCount }} habis</span>
                        @elseif($warningCount > 0)
                            <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-amber-50 text-amber-700 dark:bg-amber-500/15 dark:text-amber-300">Menipis</span>
                        @else
                            <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-emerald-50 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300">Terkendali</span>
                        @endif
                    </div>
                    <div class="flex items-baseline gap-1.5 mt-2">
                        <span class="text-2xl font-semibold tracking-tight tabular-nums {{ $emptyCount > 0 ? 'text-rose-600 dark:text-rose-400' : ($warningCount > 0 ? 'text-amber-600 dark:text-amber-400' : 'text-emerald-700 dark:text-emerald-400') }}">
                            {{ number_format($emptyCount + $warningCount, 0, ',', '.') }}
                        </span>
                        <span class="text-xs text-stone-400">bahan kritis</span>
                    </div>
                </a>

                <a href="{{ route('ingredients.index') }}" wire:navigate
                   class="bg-white dark:bg-[#141A18] rounded-xl p-4 sm:p-5 border border-stone-200/80 dark:border-white/10 hover:border-stone-300 dark:hover:border-white/20 transition-colors">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-medium text-stone-500 dark:text-stone-400">Pemakaian POS</span>
                        <span class="text-[11px] text-emerald-700 dark:text-emerald-400 font-medium tabular-nums">+{{ $periodRestockCount }} restok</span>
                    </div>
                    <div class="flex items-baseline gap-1.5 mt-2">
                        <span class="text-2xl font-semibold tracking-tight text-stone-900 dark:text-stone-100 tabular-nums">{{ number_format($periodUsageCount, 0, ',', '.') }}</span>
                        <span class="text-xs text-stone-400">potongan stok</span>
                    </div>
                </a>

                <a href="{{ route('ingredients.index') }}" wire:navigate
                   class="bg-white dark:bg-[#141A18] rounded-xl p-4 sm:p-5 border border-stone-200/80 dark:border-white/10 hover:border-stone-300 dark:hover:border-white/20 transition-colors">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-medium text-stone-500 dark:text-stone-400">Waste &amp; Selisih Opname</span>
                        <span class="text-[11px] text-stone-400 truncate">
                            {{ $lastOpname ? \Carbon\Carbon::parse($lastOpname->session_date)->locale('id')->diffForHumans() : 'Belum opname' }}
                        </span>
                    </div>
                    <div class="flex items-baseline gap-1.5 mt-2">
                        <span class="text-2xl font-semibold tracking-tight tabular-nums {{ ($periodWasteCount + $periodOpnameVarianceCount) > 0 ? 'text-rose-600 dark:text-rose-400' : 'text-stone-900 dark:text-stone-100' }}">
                            {{ number_format($periodWasteCount + $periodOpnameVarianceCount, 0, ',', '.') }}
                        </span>
                        <span class="text-xs text-stone-400 tabular-nums">{{ $periodWasteCount }} waste &middot; {{ $periodOpnameVarianceCount }} opname</span>
                    </div>
                </a>
            </div>

            {{-- ROW 2: TREN AKTIVITAS MUTASI STOK + STATUS STOK BAHAN (DONUT) --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
                <div class="lg:col-span-7 bg-white dark:bg-[#141A18] rounded-xl border border-stone-200/80 dark:border-white/10 p-5">
                    <div class="mb-2">
                        <h3 class="text-sm font-semibold text-stone-900 dark:text-white">Tren Pergerakan Stok</h3>
                        <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">Frekuensi Restok, Pemakaian POS/Void, dan Opname/Waste ({{ $periodLabel }})</p>
                    </div>
                    <div wire:ignore x-ref="supMutChart" class="min-h-[255px]"></div>
                </div>

                <div class="lg:col-span-5 bg-white dark:bg-[#141A18] rounded-xl border border-stone-200/80 dark:border-white/10 p-5">
                    <div class="mb-2">
                        <h3 class="text-sm font-semibold text-stone-900 dark:text-white">Proporsi Status Stok</h3>
                        <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">Ketersediaan seluruh bahan baku gudang saat ini</p>
                    </div>
                    <div wire:ignore x-ref="supStockChart" class="min-h-[255px] flex items-center justify-center"></div>
                </div>
            </div>

            {{-- ROW 3: KESEHATAN STOK PER KATEGORI + TOP BAHAN FAST-MOVING --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
                <div class="lg:col-span-6 bg-white dark:bg-[#141A18] rounded-xl border border-stone-200/80 dark:border-white/10 p-5">
                    <div class="mb-2">
                        <h3 class="text-sm font-semibold text-stone-900 dark:text-white">Kesehatan Stok per Kategori</h3>
                        <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">Perbandingan bahan aman, menipis, dan habis di tiap rak</p>
                    </div>
                    <div wire:ignore x-ref="supCatChart" class="min-h-[250px]"></div>
                </div>

                <div class="lg:col-span-6 bg-white dark:bg-[#141A18] rounded-xl border border-stone-200/80 dark:border-white/10 p-5">
                    <div class="mb-2">
                        <h3 class="text-sm font-semibold text-stone-900 dark:text-white">
                            {{ $topUsedMode === 'usage' ? 'Bahan Fast-Moving (Paling Terpakai)' : 'Bahan Inti (Paling Banyak di Resep)' }}
                        </h3>
                        <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">
                            {{ $topUsedMode === 'usage' ? 'Top 7 bahan dengan pemakaian tertinggi dalam ' . $periodLabel : 'Top 7 bahan yang paling banyak digunakan pada menu' }}
                        </p>
                    </div>
                    <div wire:ignore x-ref="supTopUsedChart" class="min-h-[250px]"></div>
                </div>
            </div>

            {{-- ROW 4: PRIORITAS RESTOK & ESTIMASI KETAHANAN + MUTASI TERBARU --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
                <div class="lg:col-span-7 bg-white dark:bg-[#141A18] rounded-xl border border-stone-200/80 dark:border-white/10 overflow-hidden">
                    <div class="px-5 py-4 border-b border-stone-200/80 dark:border-white/10 flex items-center justify-between gap-3">
                        <div>
                            <h3 class="text-sm font-semibold text-stone-900 dark:text-white">Prioritas Restok &amp; Estimasi Ketahanan</h3>
                            <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">Perkiraan sisa hari dihitung dari rata-rata pemakaian {{ $periodLabel }}</p>
                        </div>
                        <a href="{{ route('ingredients.index') }}" wire:navigate
                           class="text-xs font-medium text-[#102F15] dark:text-[#D8CBB7] hover:underline shrink-0">
                            Kelola stok &rarr;
                        </a>
                    </div>

                    <div class="divide-y divide-stone-100 dark:divide-white/[0.06]">
                        @forelse($priorityIngredients as $ing)
                            @php
                                $stk = (float) $ing->stock;
                                $min = max(1.0, (float) $ing->min_stock);
                                $pct = $stk <= 0 ? 0 : min(100, round(($stk / ($min * 2)) * 100));
                                $status = $ing->status_stock;
                                $readable = $this->formatReadableStock($stk, $ing->unit);
                                $barColor = $status === 'empty'
                                    ? 'bg-rose-500'
                                    : ($status === 'warning' ? 'bg-amber-500' : 'bg-emerald-500');
                            @endphp
                            <div class="px-5 py-3 flex items-center justify-between gap-4 hover:bg-stone-50/70 dark:hover:bg-white/[0.02] transition-colors">
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="text-xs sm:text-[13px] font-medium text-stone-900 dark:text-stone-100 truncate">{{ $ing->name }}</span>
                                        @if($status === 'empty')
                                            <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-rose-50 text-rose-700 dark:bg-rose-500/15 dark:text-rose-300 shrink-0">Habis</span>
                                        @elseif($status === 'warning')
                                            <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-amber-50 text-amber-700 dark:bg-amber-500/15 dark:text-amber-300 shrink-0">Menipis</span>
                                        @endif
                                        @if($ing->est_days_left !== null)
                                            <span class="px-1.5 py-0.5 rounded text-[10px] font-medium tabular-nums {{ $ing->est_days_left <= 3 ? 'bg-rose-50 text-rose-700 dark:bg-rose-500/15 dark:text-rose-300' : 'bg-stone-100 text-stone-600 dark:bg-white/[0.07] dark:text-stone-300' }}">
                                                ~{{ $ing->est_days_left }} hari lagi
                                            </span>
                                        @endif
                                    </div>
                                    <div class="mt-1.5 flex items-center gap-2.5">
                                        <div class="flex-1 h-1.5 rounded-full bg-stone-100 dark:bg-white/[0.07] overflow-hidden max-w-[160px]">
                                            <div class="h-full rounded-full {{ $barColor }}" style="width: {{ $pct }}%"></div>
                                        </div>
                                        <span class="text-[11px] text-stone-400 truncate">
                                            {{ $ing->category ?: 'Lainnya' }} &middot; Min {{ number_format((float) $ing->min_stock, 0, ',', '.') }} {{ $ing->unit }}
                                            @if($ing->avg_daily_usage > 0)
                                                &middot; ~{{ number_format($ing->avg_daily_usage, fmod($ing->avg_daily_usage, 1) == 0 ? 0 : 1, ',', '.') }} {{ $ing->unit }}/hari
                                            @endif
                                        </span>
                                    </div>
                                </div>

                                <div class="text-right tabular-nums shrink-0">
                                    <div class="text-xs sm:text-[13px] font-semibold {{ $stk <= 0 ? 'text-rose-600 dark:text-rose-400' : ($status === 'warning' ? 'text-amber-600 dark:text-amber-400' : 'text-stone-900 dark:text-stone-100') }}">
                                        {{ number_format($stk, fmod($stk, 1) == 0 ? 0 : 1, ',', '.') }} {{ $ing->unit }}
                                    </div>
                                    @if($readable)
                                        <div class="text-[10px] text-stone-400">{{ $readable }}</div>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="px-5 py-10 text-center text-xs text-stone-400">
                                Belum ada master bahan baku.
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="lg:col-span-5 bg-white dark:bg-[#141A18] rounded-xl border border-stone-200/80 dark:border-white/10 overflow-hidden">
                    <div class="px-5 py-4 border-b border-stone-200/80 dark:border-white/10 flex items-center justify-between">
                        <div>
                            <h3 class="text-sm font-semibold text-stone-900 dark:text-white">Mutasi Stok Terbaru</h3>
                            <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">Restok, penjualan POS, waste &amp; opname</p>
                        </div>
                        <a href="{{ route('ingredients.index') }}" wire:navigate class="text-xs font-medium text-[#102F15] dark:text-[#D8CBB7] hover:underline">
                            Riwayat &rarr;
                        </a>
                    </div>

                    <div class="divide-y divide-stone-100 dark:divide-white/[0.06]">
                        @forelse($recentMutations as $m)
                            @php
                                $amt = (float) $m->amount;
                                $unit = $m->ingredient?->unit ?? '';
                                $label = match ($m->type) {
                                    'in_purchase' => 'Restok',
                                    'out_sale' => 'POS',
                                    'void_return' => 'Void',
                                    'opname' => 'Opname',
                                    'out_waste' => 'Waste',
                                    default => ucfirst($m->type),
                                };
                            @endphp
                            <div class="px-5 py-3 flex items-center justify-between gap-3 text-xs">
                                <div class="min-w-0">
                                    <div class="font-medium text-stone-900 dark:text-stone-100 truncate">
                                        {{ $m->ingredient?->name ?? 'Bahan Dihapus' }}
                                    </div>
                                    <div class="text-[11px] text-stone-400 truncate mt-0.5">
                                        {{ $label }} &middot; {{ $m->created_at->format('d M H:i') }}{{ $m->user ? ' · ' . $m->user->name : '' }}
                                    </div>
                                </div>
                                <div class="text-right font-semibold tabular-nums whitespace-nowrap shrink-0 {{ $amt > 0 ? 'text-emerald-700 dark:text-emerald-400' : ($amt < 0 ? 'text-rose-600 dark:text-rose-400' : 'text-stone-500') }}">
                                    {{ $amt > 0 ? '+' : '' }}{{ number_format($amt, fmod($amt, 1) == 0 ? 0 : 1, ',', '.') }} {{ $unit }}
                                </div>
                            </div>
                        @empty
                            <div class="px-5 py-8 text-center text-xs text-stone-400">
                                Belum ada mutasi stok tercatat.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

        </main>
    </div>
</div>
