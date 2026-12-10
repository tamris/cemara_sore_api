<div class="min-h-screen bg-[#F7F7F5] dark:bg-[#0D1110] transition-colors duration-200">
    @include('livewire.includes.sidebar')

    <div class="main-content-layout flex flex-col min-h-screen">
        @include('livewire.includes.header', ['title' => 'Laporan Penjualan'])

        <main class="p-4 sm:p-6 max-w-[1440px] w-full mx-auto space-y-5 flex-1">

            {{-- Compact Unified Filter Bar --}}
            <div class="bg-white dark:bg-[#141A18] rounded-xl border border-stone-200/80 dark:border-white/10 p-3.5 sm:p-4 flex flex-col xl:flex-row xl:items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-1 p-1 bg-stone-100 dark:bg-white/[0.04] rounded-lg w-fit">
                    @foreach([
                        'today' => 'Hari Ini',
                        'yesterday' => 'Kemarin',
                        'this_week' => 'Minggu Ini',
                        'this_month' => 'Bulan Ini',
                        'last_month' => 'Bulan Lalu',
                    ] as $key => $label)
                        <button type="button"
                                wire:click="setQuickDate('{{ $key }}')"
                                class="px-3 py-1.5 text-xs font-medium rounded-md transition-colors cursor-pointer {{ $activeQuickDate === $key ? 'bg-[#102F15] text-white dark:bg-[#D8CBB7] dark:text-[#0D1A0F]' : 'text-stone-600 dark:text-stone-400 hover:text-stone-900 dark:hover:text-stone-100' }}">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <x-date-picker wire:model.live="dateFrom" label="Dari Tanggal" class="w-36" />
                    <span class="text-xs text-stone-400">&ndash;</span>
                    <x-date-picker wire:model.live="dateTo" label="Sampai Tanggal" class="w-36" />

                    <button type="button"
                            wire:click="exportExcel"
                            wire:loading.attr="disabled"
                            wire:target="exportExcel"
                            class="inline-flex items-center justify-center gap-1.5 px-3.5 py-1.5 min-w-[132px] rounded-lg bg-[#102F15] hover:bg-[#194320] dark:bg-[#D8CBB7] dark:hover:bg-white text-white dark:text-[#0D1A0F] text-xs font-medium transition-all cursor-pointer disabled:opacity-75 disabled:cursor-wait sm:ml-1">
                        <span wire:loading.remove wire:target="exportExcel" class="inline-flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"></path></svg>
                            <span>Ekspor Excel</span>
                        </span>
                        <span wire:loading.flex wire:target="exportExcel" class="items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 animate-spin shrink-0" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3.5"></circle>
                                <path class="opacity-85" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span>Menyiapkan...</span>
                        </span>
                    </button>
                </div>
            </div>

            {{-- KPI Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                <div class="bg-white dark:bg-[#141A18] rounded-xl p-5 border border-stone-200/80 dark:border-white/10 flex flex-col justify-between gap-2.5">
                    <span class="text-xs font-medium text-stone-500 dark:text-stone-400">Omset Kotor</span>
                    <div class="text-2xl font-semibold tracking-tight text-stone-900 dark:text-stone-100 tabular-nums">
                        Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                    </div>
                    <div class="flex items-center gap-2 text-xs">
                        <span class="font-medium px-1.5 py-0.5 rounded-md tabular-nums {{ $revenueGrowth > 0 ? 'text-emerald-700 bg-emerald-50 dark:text-emerald-400 dark:bg-emerald-950/50' : ($revenueGrowth < 0 ? 'text-rose-700 bg-rose-50 dark:text-rose-400 dark:bg-rose-950/50' : 'text-stone-500 bg-stone-100 dark:bg-white/5') }}">
                            {{ $revenueGrowth > 0 ? '+' . $revenueGrowth : $revenueGrowth }}%
                        </span>
                        <span class="text-stone-400">vs periode lalu</span>
                    </div>
                </div>

                <div class="bg-white dark:bg-[#141A18] rounded-xl p-5 border border-stone-200/80 dark:border-white/10 flex flex-col justify-between gap-2.5">
                    <span class="text-xs font-medium text-stone-500 dark:text-stone-400">Profit Bersih</span>
                    <div class="text-2xl font-semibold tracking-tight text-emerald-700 dark:text-emerald-400 tabular-nums">
                        Rp {{ number_format($totalProfit, 0, ',', '.') }}
                    </div>
                    <div class="flex items-center gap-2 text-xs">
                        <span class="font-medium px-1.5 py-0.5 rounded-md tabular-nums {{ $profitGrowth > 0 ? 'text-emerald-700 bg-emerald-50 dark:text-emerald-400 dark:bg-emerald-950/50' : ($profitGrowth < 0 ? 'text-rose-700 bg-rose-50 dark:text-rose-400 dark:bg-rose-950/50' : 'text-stone-500 bg-stone-100 dark:bg-white/5') }}">
                            {{ $profitGrowth > 0 ? '+' . $profitGrowth : $profitGrowth }}%
                        </span>
                        <span class="text-stone-400">vs periode lalu</span>
                    </div>
                </div>

                <div class="bg-white dark:bg-[#141A18] rounded-xl p-5 border border-stone-200/80 dark:border-white/10 flex flex-col justify-between gap-2.5">
                    <span class="text-xs font-medium text-stone-500 dark:text-stone-400">Total Transaksi</span>
                    <div class="flex items-baseline gap-1.5">
                        <span class="text-2xl font-semibold tracking-tight text-stone-900 dark:text-stone-100 tabular-nums">{{ number_format($totalTransactions, 0, ',', '.') }}</span>
                        <span class="text-xs text-stone-400">nota</span>
                    </div>
                    <div class="flex items-center gap-2 text-xs">
                        <span class="font-medium px-1.5 py-0.5 rounded-md tabular-nums {{ $transactionsGrowth > 0 ? 'text-emerald-700 bg-emerald-50 dark:text-emerald-400 dark:bg-emerald-950/50' : ($transactionsGrowth < 0 ? 'text-rose-700 bg-rose-50 dark:text-rose-400 dark:bg-rose-950/50' : 'text-stone-500 bg-stone-100 dark:bg-white/5') }}">
                            {{ $transactionsGrowth > 0 ? '+' . $transactionsGrowth : $transactionsGrowth }}%
                        </span>
                        <span class="text-stone-400">vs periode lalu</span>
                    </div>
                </div>

                <div class="bg-white dark:bg-[#141A18] rounded-xl p-5 border border-stone-200/80 dark:border-white/10 flex flex-col justify-between gap-2.5">
                    <span class="text-xs font-medium text-stone-500 dark:text-stone-400">Margin Keuntungan</span>
                    <div class="text-2xl font-semibold tracking-tight text-stone-900 dark:text-stone-100 tabular-nums">
                        {{ $profitMargin }}%
                    </div>
                    <div class="flex items-center gap-2 text-xs">
                        <span class="font-medium px-1.5 py-0.5 rounded-md tabular-nums {{ $marginGrowth > 0 ? 'text-emerald-700 bg-emerald-50 dark:text-emerald-400 dark:bg-emerald-950/50' : ($marginGrowth < 0 ? 'text-rose-700 bg-rose-50 dark:text-rose-400 dark:bg-rose-950/50' : 'text-stone-500 bg-stone-100 dark:bg-white/5') }}">
                            {{ $marginGrowth > 0 ? '+' . $marginGrowth : $marginGrowth }}%
                        </span>
                        <span class="text-stone-400">vs periode lalu</span>
                    </div>
                </div>
            </div>

            {{-- Sales Table --}}
            <div class="bg-white dark:bg-[#141A18] rounded-xl border border-stone-200/80 dark:border-white/10 overflow-hidden">
                <div class="px-5 py-3.5 border-b border-stone-200/80 dark:border-white/10 flex items-center justify-between">
                    <h2 id="report-table-title" class="text-sm font-semibold text-stone-900 dark:text-stone-100">Ringkasan Transaksi</h2>
                    <span class="text-xs text-stone-400 tabular-nums">{{ $transactions->total() }} nota</span>
                </div>

                <div tabindex="0" role="region" aria-labelledby="report-table-title" class="admin-table-wrap">
                    <table class="w-full text-left border-collapse min-w-[740px]">
                        <thead class="bg-[#F7F7F5] dark:bg-white/[0.03] text-[11px] uppercase tracking-wider text-stone-500 dark:text-stone-400 font-medium">
                            <tr>
                                <th class="px-5 py-3 border-b border-stone-200/80 dark:border-white/10">Invoice</th>
                                <th class="px-5 py-3 border-b border-stone-200/80 dark:border-white/10">Waktu</th>
                                <th class="px-5 py-3 border-b border-stone-200/80 dark:border-white/10">Kasir</th>
                                <th class="px-5 py-3 border-b border-stone-200/80 dark:border-white/10">Pesanan</th>
                                <th class="px-5 py-3 border-b border-stone-200/80 dark:border-white/10 text-right">Profit</th>
                                <th class="px-5 py-3 border-b border-stone-200/80 dark:border-white/10 text-right">Total</th>
                                <th class="px-5 py-3 border-b border-stone-200/80 dark:border-white/10 text-right">Metode</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100 dark:divide-white/5 text-xs sm:text-[13px]">
                            @forelse($transactions as $transaction)
                                <tr class="hover:bg-stone-50/80 dark:hover:bg-white/[0.02] transition-colors">
                                    <td class="px-5 py-3.5 font-mono font-semibold text-stone-900 dark:text-stone-100">
                                        {{ $transaction->invoice_number }}
                                    </td>
                                    <td class="px-5 py-3.5 whitespace-nowrap">
                                        <span class="text-stone-800 dark:text-stone-200 font-medium">{{ $transaction->created_at->format('d M Y') }}</span>
                                        <span class="text-stone-400 ml-1 tabular-nums">{{ $transaction->created_at->format('H:i') }}</span>
                                    </td>
                                    <td class="px-5 py-3.5 text-stone-600 dark:text-stone-300">
                                        {{ $transaction->user->name ?? 'Admin' }}
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <span class="text-stone-800 dark:text-stone-200 font-medium">
                                            {{ ($transaction->order_type ?? 'dine_in') === 'dine_in' ? 'Dine In' : (($transaction->order_type ?? '') === 'take_away' ? 'Take Away' : 'Delivery') }}
                                        </span>
                                        <span class="text-stone-400 text-xs block">
                                            @if(($transaction->order_type ?? 'dine_in') === 'dine_in')
                                                {{ $transaction->table_number ? 'Meja ' . $transaction->table_number : '-' }}
                                            @else
                                                {{ $transaction->customer_name ?: '-' }}
                                            @endif
                                        </span>
                                    </td>
                                    @php
                                        $txTaxDeduct = ($transaction->tax_mode === 'include') ? (float) ($transaction->tax ?? 0) : 0;
                                        $txNetProfit = max(0, (float) $transaction->details->sum('profit') - (float) ($transaction->discount ?? 0) - (float) ($transaction->points_discount_amount ?? 0) - $txTaxDeduct);
                                    @endphp
                                    <td class="px-5 py-3.5 font-medium text-emerald-700 dark:text-emerald-400 text-right tabular-nums whitespace-nowrap">
                                        +Rp {{ number_format($txNetProfit, 0, ',', '.') }}
                                    </td>
                                    <td class="px-5 py-3.5 font-semibold text-stone-900 dark:text-stone-100 text-right tabular-nums whitespace-nowrap">
                                        Rp {{ number_format($transaction->total, 0, ',', '.') }}
                                    </td>
                                    <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                        <span class="inline-flex px-2 py-0.5 rounded-md text-[11px] font-medium
                                            {{ $transaction->payment_method === 'qris'
                                                ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-300'
                                                : ($transaction->payment_method === 'transfer'
                                                    ? 'bg-amber-50 text-amber-700 dark:bg-amber-950/50 dark:text-amber-300'
                                                    : 'bg-stone-100 text-stone-600 dark:bg-white/10 dark:text-stone-300') }}">
                                            {{ $transaction->payment_method === 'cash' ? 'Tunai' : strtoupper($transaction->payment_method) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-12 text-center text-xs text-stone-400">
                                        Tidak ada transaksi pada periode ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($transactions->hasPages())
                    <div class="px-5 py-3.5 border-t border-stone-200/80 dark:border-white/10">
                        {{ $transactions->links() }}
                    </div>
                @endif
            </div>
        </main>
    </div>
</div>
