@if ($showSelfOrdersModal)
    <div class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true" aria-labelledby="self-orders-title"
         x-data @keydown.window.escape="$wire.closeSelfOrdersModal()">
        <div class="flex items-center justify-center min-h-screen p-3 sm:p-4">
            <div class="fixed inset-0 bg-stone-950/50 backdrop-blur-[2px]" wire:click="closeSelfOrdersModal"></div>

            <div class="relative bg-white dark:bg-[#151B19] rounded-2xl max-w-3xl w-full border border-stone-200/80 dark:border-white/10 shadow-xl overflow-hidden flex flex-col max-h-[88vh]">
                {{-- Header --}}
                <div class="px-5 py-4 border-b border-stone-200/80 dark:border-white/10 flex items-center justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 id="self-orders-title" class="text-base font-semibold text-stone-900 dark:text-white">Pesanan Online (Self-Order)</h3>
                            <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold tabular-nums bg-amber-50 dark:bg-amber-500/15 text-amber-700 dark:text-amber-300">
                                {{ $selfOrdersCount }} Aktif
                            </span>
                        </div>
                        <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">Pesanan mandiri pelanggan yang sudah lunas via QRIS</p>
                    </div>
                    <button type="button" wire:click="closeSelfOrdersModal" aria-label="Tutup"
                        class="p-1.5 rounded-lg text-stone-400 hover:text-stone-700 dark:hover:text-stone-200 hover:bg-stone-100 dark:hover:bg-white/5 cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                {{-- Filter & Search --}}
                <div class="px-5 py-3 border-b border-stone-200/80 dark:border-white/10 bg-stone-50/50 dark:bg-white/[0.02] flex flex-col sm:flex-row gap-2.5 items-center justify-between">
                    <div class="inline-flex rounded-lg p-1 bg-stone-200/60 dark:bg-white/[0.05] text-xs gap-1 w-full sm:w-auto overflow-x-auto scrollbar-none">
                        @foreach(['active' => 'Aktif', 'processing' => 'Disiapkan', 'ready' => 'Siap', 'completed' => 'Selesai', 'all' => 'Semua'] as $key => $label)
                            <button type="button" wire:click="setSelfOrdersStatusFilter('{{ $key }}')"
                                class="px-2.5 py-1.5 rounded-md font-semibold transition-all whitespace-nowrap cursor-pointer {{ $selfOrdersStatusFilter === $key ? 'bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white shadow-sm' : 'text-stone-600 dark:text-stone-400 hover:text-stone-900 dark:hover:text-white' }}">
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>

                    <div class="relative w-full sm:w-56">
                        <input type="text" wire:model.live.debounce.300ms="selfOrdersSearch"
                            placeholder="Cari meja, nama, invoice..."
                            class="w-full pl-8 pr-3 py-1.5 border border-stone-200 dark:border-white/10 rounded-lg text-xs bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white placeholder-stone-400 focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                        <svg class="w-3.5 h-3.5 text-stone-400 absolute left-2.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                    </div>
                </div>

                {{-- List --}}
                <div class="p-4 overflow-y-auto space-y-3 flex-1 min-h-0">
                    @forelse ($selfOrders as $sOrder)
                        <div class="rounded-xl p-4 space-y-3 bg-white dark:bg-[#141A18] border border-stone-200/80 dark:border-white/10">
                            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-2.5">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-10 h-10 rounded-lg bg-[#102F15] dark:bg-[#D8CBB7] text-white dark:text-[#0D1A0F] flex items-center justify-center font-bold text-xs shrink-0">
                                        {{ $sOrder->order_type === 'dine_in' ? ($sOrder->table_number ? 'M'.$sOrder->table_number : 'DI') : 'TA' }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <h4 class="font-semibold text-stone-900 dark:text-white text-sm">{{ $sOrder->customer_name ?: 'Pelanggan' }}</h4>
                                            <span class="px-2 py-0.5 rounded-md text-[11px] font-medium bg-stone-100 dark:bg-white/[0.07] text-stone-700 dark:text-stone-300">
                                                {{ $sOrder->order_type === 'dine_in' ? 'Meja ' . ($sOrder->table_number ?? '-') : 'Takeaway' }}
                                            </span>
                                            @if($sOrder->status === 'ready')
                                                <span class="px-2 py-0.5 rounded-md text-[10px] font-semibold bg-emerald-50 dark:bg-emerald-500/15 text-emerald-700 dark:text-emerald-300">Siap Diambil</span>
                                            @elseif(in_array($sOrder->status, ['processing', 'pending']))
                                                <span class="px-2 py-0.5 rounded-md text-[10px] font-semibold bg-amber-50 dark:bg-amber-500/15 text-amber-700 dark:text-amber-300">Disiapkan</span>
                                            @elseif($sOrder->status === 'completed')
                                                <span class="px-2 py-0.5 rounded-md text-[10px] font-semibold bg-stone-100 dark:bg-white/10 text-stone-600 dark:text-stone-300">Selesai</span>
                                            @elseif($sOrder->status === 'cancelled')
                                                <span class="px-2 py-0.5 rounded-md text-[10px] font-semibold bg-rose-50 dark:bg-rose-500/15 text-rose-700 dark:text-rose-300">Dibatalkan</span>
                                            @endif
                                        </div>
                                        <div class="flex flex-wrap items-center gap-1.5 text-[11px] text-stone-500 dark:text-stone-400 mt-0.5">
                                            <span class="font-mono">{{ $sOrder->invoice_number }}</span>
                                            <span>&middot;</span>
                                            <span>{{ $sOrder->created_at->format('H:i') }} ({{ $sOrder->created_at->diffForHumans() }})</span>
                                            <span>&middot;</span>
                                            <span class="text-emerald-700 dark:text-emerald-400 font-medium">Lunas QRIS</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="text-left sm:text-right shrink-0">
                                    <p class="text-[11px] text-stone-500 dark:text-stone-400 tabular-nums">{{ $sOrder->details->sum('quantity') }} porsi</p>
                                    <p class="text-base font-bold text-stone-900 dark:text-white tabular-nums">Rp {{ number_format($sOrder->total, 0, ',', '.') }}</p>
                                </div>
                            </div>

                            <div class="bg-stone-50/70 dark:bg-white/[0.02] p-3 rounded-lg border border-stone-100 dark:border-white/[0.06] space-y-2">
                                @foreach ($sOrder->details as $d)
                                    <div class="flex justify-between items-start text-xs gap-2">
                                        <div class="flex-1 min-w-0">
                                            <span class="font-medium text-stone-800 dark:text-stone-200">{{ $d->quantity }}x {{ $d->product->name ?? 'Menu' }}</span>
                                            @if(!empty($d->addons))
                                                <div class="flex flex-wrap gap-1 mt-1">
                                                    @foreach($d->addons as $addon)
                                                        @php $addonName = is_array($addon) ? ($addon['name'] ?? '') : ($addon->name ?? ''); @endphp
                                                        <span class="inline-flex items-center text-[10px] font-medium px-1.5 py-0.5 rounded bg-stone-200/70 dark:bg-white/10 text-stone-700 dark:text-stone-200">+ {{ $addonName }}</span>
                                                    @endforeach
                                                </div>
                                            @endif
                                            @if(!empty($d->notes))
                                                <div class="text-[11px] text-amber-700 dark:text-amber-400 italic mt-0.5">Catatan: {{ $d->notes }}</div>
                                            @endif
                                        </div>
                                        <span class="font-medium text-stone-700 dark:text-stone-300 tabular-nums shrink-0">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</span>
                                    </div>
                                @endforeach
                            </div>

                            <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-stone-100 dark:border-white/[0.06]">
                                <div class="flex items-center gap-1.5">
                                    <button type="button" onclick="printKitchenDirect(@js($sOrder->invoice_number))"
                                        class="px-2.5 py-1.5 border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] hover:bg-stone-50 dark:hover:bg-white/10 text-stone-700 dark:text-stone-200 rounded-lg text-xs font-medium cursor-pointer">
                                        Struk Dapur
                                    </button>
                                    <button type="button" onclick="printStrukDirect(@js($sOrder->invoice_number))"
                                        class="px-2.5 py-1.5 border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] hover:bg-stone-50 dark:hover:bg-white/10 text-stone-700 dark:text-stone-200 rounded-lg text-xs font-medium cursor-pointer">
                                        Cetak Struk
                                    </button>
                                </div>

                                <div class="flex items-center gap-2">
                                    @if(in_array($sOrder->status, ['pending', 'processing']))
                                        <button type="button" wire:click="updateSelfOrderStatus({{ $sOrder->id }}, 'ready')"
                                            class="px-3.5 py-1.5 bg-[#102F15] hover:bg-[#194320] dark:bg-[#D8CBB7] dark:hover:bg-white text-white dark:text-[#0D1A0F] rounded-lg text-xs font-semibold cursor-pointer">
                                            Pesanan Siap
                                        </button>
                                    @elseif($sOrder->status === 'ready')
                                        <button type="button" wire:click="updateSelfOrderStatus({{ $sOrder->id }}, 'completed')"
                                            class="px-3.5 py-1.5 bg-[#102F15] hover:bg-[#194320] dark:bg-[#D8CBB7] dark:hover:bg-white text-white dark:text-[#0D1A0F] rounded-lg text-xs font-semibold cursor-pointer">
                                            Selesaikan
                                        </button>
                                    @endif

                                    @if(!in_array($sOrder->status, ['completed', 'cancelled']))
                                        <button type="button" onclick="confirmCancelSelfOrder({{ $sOrder->id }})"
                                            class="px-2.5 py-1.5 text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-500/10 rounded-lg text-xs font-medium cursor-pointer">
                                            Batalkan
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-12">
                            <p class="text-sm font-medium text-stone-600 dark:text-stone-300">Tidak ada pesanan online</p>
                            <p class="text-xs text-stone-400 dark:text-stone-500 mt-1">Belum ada pesanan pada filter status ini.</p>
                        </div>
                    @endforelse
                </div>

                {{-- Footer --}}
                <div class="px-5 py-3.5 bg-stone-50/60 dark:bg-white/[0.02] border-t border-stone-200/80 dark:border-white/10 flex items-center justify-between text-xs">
                    <p class="text-stone-500 dark:text-stone-400 text-[11px]">Pesanan online yang dibuat pelanggan melalui web/QR meja.</p>
                    <button type="button" wire:click="closeSelfOrdersModal"
                        class="px-4 py-2 border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] hover:bg-stone-50 dark:hover:bg-white/10 text-stone-800 dark:text-stone-200 rounded-lg font-medium cursor-pointer">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
@endif
