<div class="min-h-screen bg-[#F7F7F5] dark:bg-[#0D1110] transition-colors duration-200">
    @include('livewire.includes.sidebar')

    <div class="main-content-layout flex flex-col min-h-screen">
        @include('livewire.includes.header', ['title' => 'Transaksi'])

        <main class="p-4 sm:p-6 max-w-[1440px] w-full mx-auto space-y-5 flex-1">

            {{-- KPI Cards --}}
            @if($isAdmin)
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                    <div class="bg-white dark:bg-[#141A18] rounded-xl p-5 border border-stone-200/80 dark:border-white/10 flex flex-col justify-between gap-2.5">
                        <span class="text-xs font-medium text-stone-500 dark:text-stone-400">Pendapatan Hari Ini</span>
                        <div class="text-2xl font-semibold tracking-tight text-stone-900 dark:text-stone-100 tabular-nums">
                            Rp {{ number_format($todayOmset, 0, ',', '.') }}
                        </div>
                        <div class="flex items-center gap-2 text-xs">
                            <span class="font-medium px-1.5 py-0.5 rounded-md tabular-nums {{ $todayOmsetGrowth > 0 ? 'text-emerald-700 bg-emerald-50 dark:text-emerald-400 dark:bg-emerald-950/50' : ($todayOmsetGrowth < 0 ? 'text-rose-700 bg-rose-50 dark:text-rose-400 dark:bg-rose-950/50' : 'text-stone-500 bg-stone-100 dark:bg-white/5') }}">
                                {{ $todayOmsetGrowth > 0 ? '+' . $todayOmsetGrowth : $todayOmsetGrowth }}%
                            </span>
                            <span class="text-stone-400">vs kemarin</span>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-[#141A18] rounded-xl p-5 border border-stone-200/80 dark:border-white/10 flex flex-col justify-between gap-2.5">
                        <span class="text-xs font-medium text-stone-500 dark:text-stone-400">Total (Filter)</span>
                        <div class="text-2xl font-semibold tracking-tight text-stone-900 dark:text-stone-100 tabular-nums">
                            Rp {{ number_format($filteredTotal, 0, ',', '.') }}
                        </div>
                        <div class="flex items-center gap-2 text-xs">
                            <span class="font-medium px-1.5 py-0.5 rounded-md tabular-nums {{ $revenueGrowth > 0 ? 'text-emerald-700 bg-emerald-50 dark:text-emerald-400 dark:bg-emerald-950/50' : ($revenueGrowth < 0 ? 'text-rose-700 bg-rose-50 dark:text-rose-400 dark:bg-rose-950/50' : 'text-stone-500 bg-stone-100 dark:bg-white/5') }}">
                                {{ $revenueGrowth > 0 ? '+' . $revenueGrowth : $revenueGrowth }}%
                            </span>
                            <span class="text-stone-400">vs periode lalu</span>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-[#141A18] rounded-xl p-5 border border-stone-200/80 dark:border-white/10 flex flex-col justify-between gap-2.5">
                        <span class="text-xs font-medium text-stone-500 dark:text-stone-400">Jumlah Nota</span>
                        <div class="flex items-baseline gap-1.5">
                            <span class="text-2xl font-semibold tracking-tight text-stone-900 dark:text-stone-100 tabular-nums">{{ number_format($filteredCount, 0, ',', '.') }}</span>
                            <span class="text-xs text-stone-400">struk</span>
                        </div>
                        <div class="flex items-center gap-2 text-xs">
                            <span class="font-medium px-1.5 py-0.5 rounded-md tabular-nums {{ $countGrowth > 0 ? 'text-emerald-700 bg-emerald-50 dark:text-emerald-400 dark:bg-emerald-950/50' : ($countGrowth < 0 ? 'text-rose-700 bg-rose-50 dark:text-rose-400 dark:bg-rose-950/50' : 'text-stone-500 bg-stone-100 dark:bg-white/5') }}">
                                {{ $countGrowth > 0 ? '+' . $countGrowth : $countGrowth }}%
                            </span>
                            <span class="text-stone-400">vs periode lalu</span>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-[#141A18] rounded-xl p-5 border border-stone-200/80 dark:border-white/10 flex flex-col justify-between gap-2.5">
                        <span class="text-xs font-medium text-stone-500 dark:text-stone-400">Rata-rata / Struk</span>
                        <div class="text-2xl font-semibold tracking-tight text-stone-900 dark:text-stone-100 tabular-nums">
                            Rp {{ number_format($averageTransaction, 0, ',', '.') }}
                        </div>
                        <div class="flex items-center gap-2 text-xs">
                            <span class="font-medium px-1.5 py-0.5 rounded-md tabular-nums {{ $averageGrowth > 0 ? 'text-emerald-700 bg-emerald-50 dark:text-emerald-400 dark:bg-emerald-950/50' : ($averageGrowth < 0 ? 'text-rose-700 bg-rose-50 dark:text-rose-400 dark:bg-rose-950/50' : 'text-stone-500 bg-stone-100 dark:bg-white/5') }}">
                                {{ $averageGrowth > 0 ? '+' . $averageGrowth : $averageGrowth }}%
                            </span>
                            <span class="text-stone-400">vs periode lalu</span>
                        </div>
                    </div>
                </div>
            @else
                @php
                    $isTodayFilter = ($dateFrom === today()->format('Y-m-d') && $dateTo === today()->format('Y-m-d'));
                @endphp
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-white dark:bg-[#141A18] rounded-xl p-5 border border-stone-200/80 dark:border-white/10 flex flex-col justify-between gap-2">
                        <span class="text-xs font-medium text-stone-500 dark:text-stone-400">{{ $isTodayFilter ? 'Transaksi Selesai Hari Ini' : 'Transaksi Selesai' }}</span>
                        <div class="text-2xl font-semibold tracking-tight text-stone-900 dark:text-stone-100 tabular-nums">
                            Rp {{ number_format($filteredTotal, 0, ',', '.') }}
                        </div>
                        <div class="flex items-center justify-between text-xs text-stone-400 pt-1">
                            <span class="text-emerald-700 dark:text-emerald-400 font-medium tabular-nums">{{ number_format($filteredCount, 0, ',', '.') }} struk berhasil</span>
                            <span>{{ $isTodayFilter ? now()->format('d M Y') : \Carbon\Carbon::parse($dateFrom)->format('d/m') . ' – ' . \Carbon\Carbon::parse($dateTo)->format('d/m/Y') }}</span>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-[#141A18] rounded-xl p-5 border border-stone-200/80 dark:border-white/10 flex flex-col justify-between gap-2">
                        <span class="text-xs font-medium text-stone-500 dark:text-stone-400">{{ $isTodayFilter ? 'Dibatalkan Hari Ini' : 'Transaksi Dibatalkan' }}</span>
                        <div class="text-2xl font-semibold tracking-tight text-stone-900 dark:text-stone-100 tabular-nums">
                            Rp {{ number_format($cancelledTotal, 0, ',', '.') }}
                        </div>
                        <div class="flex items-center justify-between text-xs text-stone-400 pt-1">
                            <span class="text-rose-600 dark:text-rose-400 font-medium tabular-nums">{{ number_format($cancelledCount, 0, ',', '.') }} struk void</span>
                            <span>{{ $isTodayFilter ? now()->format('d M Y') : \Carbon\Carbon::parse($dateFrom)->format('d/m') . ' – ' . \Carbon\Carbon::parse($dateTo)->format('d/m/Y') }}</span>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Table & Filter Card --}}
            <div class="bg-white dark:bg-[#141A18] rounded-xl border border-stone-200/80 dark:border-white/10 overflow-hidden">
                @php
                    $isTodayActive = ($dateFrom === today()->format('Y-m-d') && $dateTo === today()->format('Y-m-d'));
                    $isThisMonthActive = ($dateFrom === now()->startOfMonth()->format('Y-m-d') && $dateTo === now()->endOfMonth()->format('Y-m-d'));
                @endphp

                <div class="p-4 sm:px-5 border-b border-stone-200/80 dark:border-white/10 space-y-3">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                        <div class="flex items-center gap-1 p-1 bg-stone-100 dark:bg-white/[0.04] rounded-lg w-fit text-xs">
                            <button type="button" wire:click="setFilterToday"
                                    class="px-3 py-1.5 rounded-md font-medium transition-colors cursor-pointer {{ $isTodayActive ? 'bg-[#102F15] text-white dark:bg-[#D8CBB7] dark:text-[#0D1A0F]' : 'text-stone-600 dark:text-stone-400 hover:text-stone-900 dark:hover:text-stone-100' }}">
                                Hari Ini
                            </button>
                            <button type="button" wire:click="setFilterThisMonth"
                                    class="px-3 py-1.5 rounded-md font-medium transition-colors cursor-pointer {{ $isThisMonthActive ? 'bg-[#102F15] text-white dark:bg-[#D8CBB7] dark:text-[#0D1A0F]' : 'text-stone-600 dark:text-stone-400 hover:text-stone-900 dark:hover:text-stone-100' }}">
                                Bulan Ini
                            </button>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <x-date-picker wire:model.live="dateFrom" label="Dari Tanggal" class="w-36" />
                            <span class="text-xs text-stone-400">&ndash;</span>
                            <x-date-picker wire:model.live="dateTo" label="Sampai Tanggal" class="w-36" />
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-2">
                        <div class="relative flex-1">
                            <input type="text" wire:model.live.debounce.300ms="search"
                                   placeholder="Cari invoice atau kasir..."
                                   class="w-full pl-8 pr-3 py-2 text-xs rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-white/[0.03] text-stone-900 dark:text-stone-100 placeholder-stone-400 focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                            <svg class="w-3.5 h-3.5 text-stone-400 absolute left-2.5 top-2.5 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>

                        <select wire:model.live="paymentMethodFilter" aria-label="Filter Metode Pembayaran"
                                class="px-3 py-2 text-xs font-medium rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] text-stone-900 dark:text-stone-100 cursor-pointer">
                            <option value="">Semua Metode</option>
                            <option value="cash">Tunai</option>
                            <option value="qris">QRIS</option>
                            <option value="transfer">Transfer Bank</option>
                        </select>

                        <select wire:model.live="statusFilter" aria-label="Filter Status"
                                class="px-3 py-2 text-xs font-medium rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] text-stone-900 dark:text-stone-100 cursor-pointer">
                            <option value="">Semua Status</option>
                            <option value="completed">Selesai</option>
                            <option value="pending">Open Bill</option>
                            <option value="cancelled">Dibatalkan</option>
                        </select>
                    </div>
                </div>

                <div tabindex="0" role="region" aria-label="Riwayat Transaksi" class="admin-table-wrap">
                    <table class="w-full text-left border-collapse min-w-[740px]">
                        <thead class="bg-[#F7F7F5] dark:bg-white/[0.03] text-[11px] uppercase tracking-wider text-stone-500 dark:text-stone-400 font-medium border-b border-stone-200/80 dark:border-white/10">
                            <tr>
                                <th class="px-5 py-3">Invoice</th>
                                <th class="px-5 py-3">Waktu</th>
                                <th class="px-5 py-3">Kasir</th>
                                <th class="px-5 py-3">Pesanan</th>
                                <th class="px-5 py-3 text-right">Total</th>
                                <th class="px-5 py-3 text-center">Pembayaran & Status</th>
                                <th class="px-5 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100 dark:divide-white/5 text-xs sm:text-[13px]">
                            @forelse($transactions as $transaction)
                                <tr class="hover:bg-stone-50/80 dark:hover:bg-white/[0.02] transition-colors {{ $transaction->status === 'cancelled' ? 'opacity-65' : '' }}">
                                    <td class="px-5 py-3.5 font-mono font-semibold text-stone-900 dark:text-stone-100 whitespace-nowrap">
                                        {{ $transaction->invoice_number }}
                                    </td>
                                    <td class="px-5 py-3.5 whitespace-nowrap">
                                        <span class="font-medium text-stone-800 dark:text-stone-200">{{ $transaction->created_at->format('d M Y') }}</span>
                                        <span class="text-stone-400 ml-1 tabular-nums">{{ $transaction->created_at->format('H:i') }}</span>
                                    </td>
                                    <td class="px-5 py-3.5 text-stone-600 dark:text-stone-300 whitespace-nowrap">
                                        @if($transaction->order_source === 'self_order')
                                            <span class="inline-flex px-2 py-0.5 rounded-md text-[11px] font-medium bg-[#EBF2EC] text-[#102F15] dark:bg-[#D8CBB7]/15 dark:text-[#D8CBB7]">Self-Order</span>
                                        @else
                                            {{ $transaction->user?->name ?? 'Kasir' }}
                                        @endif
                                    </td>
                                    <td class="px-5 py-3.5 whitespace-nowrap">
                                        <span class="font-medium text-stone-800 dark:text-stone-200">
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
                                    <td class="px-5 py-3.5 text-right font-semibold tabular-nums whitespace-nowrap {{ $transaction->status === 'cancelled' ? 'line-through text-stone-400 font-normal' : 'text-stone-900 dark:text-stone-100' }}">
                                        Rp {{ number_format($transaction->total, 0, ',', '.') }}
                                    </td>
                                    <td class="px-5 py-3.5 text-center whitespace-nowrap">
                                        <div class="inline-flex items-center gap-1.5">
                                            <span class="px-2 py-0.5 rounded-md text-[11px] font-medium bg-stone-100 text-stone-600 dark:bg-white/10 dark:text-stone-300">
                                                {{ $transaction->payment_method === 'cash' ? 'Tunai' : strtoupper($transaction->payment_method) }}
                                            </span>
                                            @if($transaction->status === 'cancelled')
                                                <span class="px-2 py-0.5 rounded-md text-[11px] font-medium bg-rose-50 text-rose-700 dark:bg-rose-950/50 dark:text-rose-300" title="{{ $transaction->cancelled_reason }}">Void</span>
                                            @elseif($transaction->status === 'pending')
                                                <span class="px-2 py-0.5 rounded-md text-[11px] font-medium bg-amber-50 text-amber-700 dark:bg-amber-950/50 dark:text-amber-300">Open Bill</span>
                                            @else
                                                <span class="px-2 py-0.5 rounded-md text-[11px] font-medium bg-emerald-50 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-300">Selesai</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                        @php
                                            $canCancelRow = false;
                                            if ($transaction->status === 'completed') {
                                                if ($isAdmin) {
                                                    $canCancelRow = true;
                                                } elseif (!empty($isSupervisor)) {
                                                    $canCancelRow = $transaction->created_at && $transaction->created_at->isToday();
                                                } elseif ($transaction->user_id === auth()->id() && $transaction->shift && $transaction->shift->status === 'open') {
                                                    $canCancelRow = true;
                                                }
                                            }
                                        @endphp
                                        <div class="inline-flex items-center gap-1.5">
                                            <button type="button" wire:click="viewDetail({{ $transaction->id }})"
                                                    class="px-2.5 py-1 rounded-md border border-stone-200 dark:border-white/10 text-stone-700 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-white/5 text-xs font-medium cursor-pointer">
                                                Detail
                                            </button>
                                            @if($canCancelRow)
                                                <button type="button" wire:click="openCancelModal({{ $transaction->id }})"
                                                        class="px-2.5 py-1 rounded-md border border-stone-200 dark:border-white/10 text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/30 hover:border-rose-200 text-xs font-medium cursor-pointer">
                                                    Void
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-12 text-center text-xs text-stone-400">
                                        Tidak ada transaksi ditemukan.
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

    {{-- Detail Modal --}}
    @if ($showDetailModal && $selectedTransaction)
        <div class="fixed inset-0 z-[100] overflow-y-auto" @keydown.window.escape="$wire.closeDetailModal()" role="dialog" aria-modal="true">
            <div class="flex items-center justify-center min-h-screen p-4">
                <div class="fixed inset-0 bg-black/50 backdrop-blur-xs" wire:click="closeDetailModal"></div>

                <div class="relative bg-white dark:bg-[#151B19] rounded-2xl w-full max-w-lg border border-stone-200 dark:border-white/10 shadow-xl overflow-hidden">
                    <div class="px-5 py-4 border-b border-stone-200/80 dark:border-white/10 flex items-center justify-between">
                        <div>
                            <h3 class="text-sm font-semibold text-stone-900 dark:text-stone-100 font-mono">{{ $selectedTransaction->invoice_number }}</h3>
                            <p class="text-xs text-stone-500 mt-0.5">{{ $selectedTransaction->created_at->format('d M Y, H:i') }} WIB</p>
                        </div>
                        <button type="button" wire:click="closeDetailModal" aria-label="Tutup"
                                class="text-stone-400 hover:text-stone-700 dark:hover:text-stone-200 p-1.5 rounded-lg hover:bg-stone-100 dark:hover:bg-white/5 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>

                    <div class="p-5 space-y-4 max-h-[70vh] overflow-y-auto">
                        @if($selectedTransaction->status === 'cancelled')
                            <div class="p-3.5 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800/60 text-xs space-y-1">
                                <p class="font-semibold text-rose-700 dark:text-rose-300">Transaksi Dibatalkan (Void)</p>
                                <p class="text-stone-600 dark:text-stone-300">
                                    Oleh {{ $selectedTransaction->cancelledBy->name ?? 'Kasir' }} &middot; {{ $selectedTransaction->cancelled_at ? $selectedTransaction->cancelled_at->format('d/m/Y H:i') : '-' }}
                                </p>
                                <p class="text-rose-700 dark:text-rose-300">Alasan: {{ $selectedTransaction->cancelled_reason ?: '-' }}</p>
                            </div>
                        @endif

                        <div class="grid grid-cols-2 gap-3 text-xs">
                            <div>
                                <span class="text-stone-400 block">Kasir / Sumber</span>
                                <span class="font-medium text-stone-900 dark:text-stone-100">
                                    {{ $selectedTransaction->order_source === 'self_order' ? 'Self-Order' : ($selectedTransaction->user?->name ?? 'Kasir') }}
                                </span>
                            </div>
                            <div>
                                <span class="text-stone-400 block">Pesanan</span>
                                <span class="font-medium text-stone-900 dark:text-stone-100">
                                    {{ ($selectedTransaction->order_type ?? 'dine_in') === 'dine_in' ? ($selectedTransaction->table_number ? 'Dine In · Meja ' . $selectedTransaction->table_number : 'Dine In') : (($selectedTransaction->order_type ?? '') === 'take_away' ? 'Take Away' : 'Delivery') . ($selectedTransaction->customer_name ? ' · ' . $selectedTransaction->customer_name : '') }}
                                </span>
                            </div>
                            <div>
                                <span class="text-stone-400 block">Metode Bayar</span>
                                <span class="font-medium text-stone-900 dark:text-stone-100">
                                    {{ $selectedTransaction->payment_method === 'cash' ? 'Tunai' : ($selectedTransaction->payment_method === 'transfer' ? 'Transfer Bank' : 'QRIS') }}
                                </span>
                            </div>
                        </div>

                        <div class="border border-stone-200/80 dark:border-white/10 rounded-xl overflow-hidden">
                            <div class="divide-y divide-stone-100 dark:divide-white/5 max-h-48 overflow-y-auto">
                                @foreach($selectedTransaction->details as $detail)
                                    <div class="px-4 py-2.5 flex justify-between items-start gap-2 text-xs">
                                        <div>
                                            <p class="font-medium text-stone-900 dark:text-stone-100">{{ $detail->product->name ?? 'Menu' }}</p>
                                            @if(!empty($detail->addons))
                                                <p class="text-[11px] text-stone-500 mt-0.5">
                                                    @foreach($detail->addons as $addon)+ {{ $addon['name'] }} @endforeach
                                                </p>
                                            @endif
                                            @if($detail->notes)
                                                <p class="text-[11px] text-stone-400 italic">{{ $detail->notes }}</p>
                                            @endif
                                            <p class="text-[11px] text-stone-400 tabular-nums">{{ $detail->quantity }} &times; Rp {{ number_format($detail->price, 0, ',', '.') }}</p>
                                        </div>
                                        <span class="font-semibold text-stone-900 dark:text-stone-100 tabular-nums shrink-0">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="p-4 rounded-xl bg-[#F7F7F5] dark:bg-white/[0.03] border border-stone-200/80 dark:border-white/10 space-y-1.5 text-xs tabular-nums">
                            <div class="flex justify-between text-stone-500">
                                <span>Subtotal</span>
                                <span class="text-stone-900 dark:text-stone-100 font-medium">Rp {{ number_format($selectedTransaction->subtotal, 0, ',', '.') }}</span>
                            </div>
                            @if ($selectedTransaction->discount > 0)
                                @php
                                    $txDiscountNominal = ($selectedTransaction->discount <= 100 && $selectedTransaction->subtotal > 0)
                                        ? round(($selectedTransaction->subtotal * $selectedTransaction->discount) / 100)
                                        : (float) $selectedTransaction->discount;
                                @endphp
                                <div class="flex justify-between text-rose-600 dark:text-rose-400">
                                    <span>Diskon</span>
                                    <span>-Rp {{ number_format($txDiscountNominal, 0, ',', '.') }}</span>
                                </div>
                            @endif
                            @if ($selectedTransaction->points_discount_amount > 0)
                                <div class="flex justify-between text-amber-700 dark:text-amber-400">
                                    <span>Tukar Poin ({{ $selectedTransaction->points_redeemed }} pt)</span>
                                    <span>-Rp {{ number_format($selectedTransaction->points_discount_amount, 0, ',', '.') }}</span>
                                </div>
                            @endif
                            @if ($selectedTransaction->tax > 0)
                                @php
                                    $txTaxNominal = ($selectedTransaction->tax <= 100 && (float) ($selectedTransaction->tax_rate ?? 0) <= 0 && $selectedTransaction->subtotal > 0)
                                        ? round(($selectedTransaction->subtotal * $selectedTransaction->tax) / 100)
                                        : (float) $selectedTransaction->tax;
                                    $txTaxName = $selectedTransaction->tax_name ?: 'Pajak';
                                    $txTaxRateSuffix = (float) ($selectedTransaction->tax_rate ?? 0) > 0
                                        ? ' (' . \App\Services\TaxService::formatRate((float) $selectedTransaction->tax_rate) . '%)'
                                        : '';
                                    $txTaxIsInclude = ($selectedTransaction->tax_mode ?? 'exclude') === 'include';
                                @endphp
                                <div class="flex justify-between text-stone-500">
                                    <span>{{ $txTaxIsInclude ? 'Termasuk ' : '' }}{{ $txTaxName }}{{ $txTaxRateSuffix }}</span>
                                    <span>{{ $txTaxIsInclude ? '' : '+' }}Rp {{ number_format($txTaxNominal, 0, ',', '.') }}</span>
                                </div>
                            @endif
                            <div class="flex justify-between pt-2 border-t border-stone-200/80 dark:border-white/10 text-sm font-semibold text-stone-900 dark:text-stone-100">
                                <span>Total</span>
                                <span class="{{ $selectedTransaction->status === 'cancelled' ? 'line-through text-stone-400' : '' }}">Rp {{ number_format($selectedTransaction->total, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-stone-500">
                                <span>Dibayar</span>
                                <span>Rp {{ number_format($selectedTransaction->paid, 0, ',', '.') }}</span>
                            </div>
                            @if ($selectedTransaction->change > 0)
                                <div class="flex justify-between text-emerald-700 dark:text-emerald-400 font-medium">
                                    <span>Kembalian</span>
                                    <span>Rp {{ number_format($selectedTransaction->change, 0, ',', '.') }}</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="px-5 py-3.5 border-t border-stone-200/80 dark:border-white/10 flex flex-wrap items-center justify-between gap-2">
                        @php
                            $canCancelModal = false;
                            if ($selectedTransaction->status === 'completed') {
                                if ($isAdmin) {
                                    $canCancelModal = true;
                                } elseif (!empty($isSupervisor)) {
                                    $canCancelModal = $selectedTransaction->created_at && $selectedTransaction->created_at->isToday();
                                } elseif ($selectedTransaction->user_id === auth()->id() && $selectedTransaction->shift && $selectedTransaction->shift->status === 'open') {
                                    $canCancelModal = true;
                                }
                            }
                        @endphp
                        <div>
                            @if($canCancelModal)
                                <button type="button" wire:click="openCancelModal({{ $selectedTransaction->id }})"
                                        class="px-3 py-1.5 rounded-lg border border-rose-200 dark:border-rose-800/60 text-rose-700 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/30 text-xs font-medium cursor-pointer">
                                    Batalkan (Void)
                                </button>
                            @endif
                        </div>

                        <div class="flex items-center gap-2">
                            @if($selectedTransaction->status !== 'cancelled')
                                <button type="button" onclick="printKitchenDirect('{{ $selectedTransaction->invoice_number }}')"
                                        class="px-3 py-1.5 rounded-lg border border-stone-200 dark:border-white/10 text-stone-700 dark:text-stone-200 hover:bg-stone-100 dark:hover:bg-white/5 text-xs font-medium cursor-pointer">
                                    Tiket Dapur
                                </button>
                                <button type="button" onclick="printStrukDirect('{{ $selectedTransaction->invoice_number }}')"
                                        class="px-3.5 py-1.5 rounded-lg bg-[#102F15] hover:bg-[#194320] dark:bg-[#D8CBB7] dark:text-[#0D1A0F] text-white text-xs font-medium cursor-pointer">
                                    Cetak Struk
                                </button>
                            @endif
                            <button type="button" wire:click="closeDetailModal"
                                    class="px-3.5 py-1.5 rounded-lg border border-stone-200 dark:border-white/10 text-stone-600 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-white/5 text-xs font-medium cursor-pointer">
                                Tutup
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Void / Cancel Modal --}}
    @if ($showCancelModal)
        <div class="fixed inset-0 z-[100] overflow-y-auto" @keydown.window.escape="$wire.closeCancelModal()" role="dialog" aria-modal="true">
            <div class="flex items-center justify-center min-h-screen p-4">
                <div class="fixed inset-0 bg-black/50 backdrop-blur-xs" wire:click="closeCancelModal"></div>

                <div class="relative bg-white dark:bg-[#151B19] rounded-2xl w-full max-w-md border border-stone-200 dark:border-white/10 shadow-xl overflow-hidden">
                    <div class="px-5 py-4 border-b border-stone-200/80 dark:border-white/10 flex items-center justify-between">
                        <div>
                            <h3 class="text-sm font-semibold text-stone-900 dark:text-stone-100">Batalkan Transaksi (Void)</h3>
                            <p class="text-xs text-rose-600 dark:text-rose-400 font-mono mt-0.5">{{ $cancelTransactionInvoice }} &middot; Rp {{ number_format($cancelTransactionTotal, 0, ',', '.') }}</p>
                        </div>
                        <button type="button" wire:click="closeCancelModal" aria-label="Tutup"
                                class="text-stone-400 hover:text-stone-700 dark:hover:text-stone-200 p-1.5 rounded-lg hover:bg-stone-100 dark:hover:bg-white/5 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>

                    <div class="p-5 space-y-4">
                        <p class="text-xs text-amber-800 dark:text-amber-300 bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800/60 p-3 rounded-lg">
                            Pembatalan otomatis mengurangi omset & kas shift aktif dan tercatat di log audit.
                        </p>

                        <div>
                            <label for="cancelReasonPreset" class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Alasan Pembatalan</label>
                            <select id="cancelReasonPreset" wire:model.live="cancelReasonPreset"
                                    class="w-full px-3 py-2 text-sm rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] text-stone-900 dark:text-stone-100 focus:outline-none focus:border-rose-500">
                                <option value="Pelanggan Membatalkan Pesanan">Pelanggan Membatalkan Pesanan</option>
                                <option value="Salah Input Menu / Varian">Salah Input Menu / Varian</option>
                                <option value="Salah Metode Pembayaran">Salah Metode Pembayaran</option>
                                <option value="Pesanan Ganda (Double Order)">Pesanan Ganda (Double Order)</option>
                                <option value="Lainnya">Alasan Lainnya (Tulis Catatan)</option>
                            </select>
                        </div>

                        <div>
                            <label for="cancelReasonNotes" class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">
                                Catatan {{ $cancelReasonPreset === 'Lainnya' ? '(Wajib)' : '(Opsional)' }}
                            </label>
                            <textarea id="cancelReasonNotes" wire:model="cancelReasonNotes" rows="2"
                                      placeholder="Tulis keterangan singkat..."
                                      class="w-full px-3 py-2 text-sm rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-white/[0.03] text-stone-900 dark:text-stone-100 focus:outline-none focus:border-rose-500"></textarea>
                        </div>
                    </div>

                    <div class="px-5 py-3.5 border-t border-stone-200/80 dark:border-white/10 flex justify-end gap-2">
                        <button type="button" wire:click="closeCancelModal"
                                class="px-4 py-2 rounded-lg border border-stone-200 dark:border-white/10 text-stone-700 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-white/5 text-xs font-medium cursor-pointer">
                            Batal
                        </button>
                        <button type="button" wire:click="confirmCancelTransaction"
                                class="px-4 py-2 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-medium cursor-pointer">
                            Konfirmasi Void
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @push('scripts')
    <script>
        async function printStrukDirect(invoice) {
            if (!invoice) return;
            if (window.posBluetooth && window.posBluetooth.isConnected) {
                try { await window.posBluetooth.printInvoice(invoice); return; } catch (err) {}
            }
            if (/Android/i.test(navigator.userAgent)) {
                fetch('/rawbt-struk/' + invoice)
                    .then(res => res.json())
                    .then(data => {
                        if (data.rawbt) window.location.href = "rawbt:base64," + data.rawbt + "#Intent;scheme=rawbt;package=ru.a402d.rawbtprinter;end;";
                        else window.open('/print-struk/' + invoice, '_blank');
                    })
                    .catch(() => window.open('/print-struk/' + invoice, '_blank'));
                return;
            }
            window.open('/print-struk/' + invoice, '_blank');
        }

        async function printKitchenDirect(invoice) {
            if (!invoice) return;
            if (window.posBluetooth && window.posBluetooth.isConnected) {
                try { await window.posBluetooth.printKitchen(invoice); return; } catch (err) {}
            }
            if (/Android/i.test(navigator.userAgent)) {
                fetch('/rawbt-kitchen/' + invoice)
                    .then(res => res.json())
                    .then(data => {
                        if (data.rawbt) window.location.href = "rawbt:base64," + data.rawbt + "#Intent;scheme=rawbt;package=ru.a402d.rawbtprinter;end;";
                        else window.open('/print-kitchen/' + invoice, '_blank');
                    })
                    .catch(() => window.open('/print-kitchen/' + invoice, '_blank'));
                return;
            }
            window.open('/print-kitchen/' + invoice, '_blank');
        }
    </script>
    @endpush
</div>
