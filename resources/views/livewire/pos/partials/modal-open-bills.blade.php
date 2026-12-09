@if ($showOpenBillsModal)
    <div class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true" aria-labelledby="open-bills-title"
         x-data @keydown.window.escape="$wire.closeOpenBillsModal()">
        <div class="flex items-center justify-center min-h-screen p-3 sm:p-4">
            <div class="fixed inset-0 bg-stone-950/50 backdrop-blur-[2px]" wire:click="closeOpenBillsModal"></div>

            <div class="relative bg-white dark:bg-[#151B19] rounded-2xl max-w-2xl w-full border border-stone-200/80 dark:border-white/10 shadow-xl overflow-hidden flex flex-col max-h-[86vh]">
                {{-- Header --}}
                <div class="px-5 py-4 border-b border-stone-200/80 dark:border-white/10 flex items-center justify-between gap-3">
                    <div>
                        <h3 id="open-bills-title" class="text-base font-semibold text-stone-900 dark:text-white">Daftar Bill Aktif</h3>
                        <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">Pesanan meja yang belum diselesaikan pembayarannya</p>
                    </div>
                    <button type="button" wire:click="closeOpenBillsModal" aria-label="Tutup"
                        class="p-1.5 rounded-lg text-stone-400 hover:text-stone-700 dark:hover:text-stone-200 hover:bg-stone-100 dark:hover:bg-white/5 cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                {{-- Search --}}
                <div class="px-5 py-3 border-b border-stone-200/80 dark:border-white/10 bg-stone-50/50 dark:bg-white/[0.02]">
                    <div class="relative">
                        <input type="text" wire:model.live.debounce.300ms="openBillsSearch"
                            placeholder="Cari nomor meja, nama pelanggan, atau invoice..."
                            class="w-full pl-9 pr-4 py-2 border border-stone-200 dark:border-white/10 rounded-lg text-xs bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white placeholder-stone-400 focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                        <svg class="w-4 h-4 text-stone-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                    </div>
                </div>

                {{-- List --}}
                <div class="p-4 overflow-y-auto space-y-3 flex-1 min-h-0">
                    @forelse ($openBills as $bill)
                        @php $isCurrentlyEditing = ($currentOpenBillId === $bill->id); @endphp
                        <div class="rounded-xl p-4 space-y-3 transition-colors {{ $isCurrentlyEditing ? 'bg-[#102F15]/[0.04] dark:bg-[#D8CBB7]/[0.07] border border-[#102F15] dark:border-[#D8CBB7]' : 'bg-white dark:bg-[#141A18] border border-stone-200/80 dark:border-white/10 hover:border-stone-300 dark:hover:border-white/20' }}">
                            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-2.5">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-10 h-10 rounded-lg flex items-center justify-center font-bold text-xs shrink-0 {{ $isCurrentlyEditing ? 'bg-[#102F15] dark:bg-[#D8CBB7] text-white dark:text-[#0D1A0F]' : 'bg-stone-100 dark:bg-white/[0.07] text-stone-800 dark:text-stone-200' }}">
                                        {{ $bill->order_type === 'dine_in' ? ($bill->table_number ?: 'DI') : 'TA' }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <h4 class="font-semibold text-stone-900 dark:text-white text-sm">
                                                {{ $bill->table_number ? 'Meja ' . $bill->table_number : ($bill->customer_name ?: 'Dine In') }}
                                            </h4>
                                            @if($bill->customer_name && $bill->table_number)
                                                <span class="text-xs text-stone-500 dark:text-stone-400">({{ $bill->customer_name }})</span>
                                            @endif
                                            @if($isCurrentlyEditing)
                                                <span class="px-2 py-0.5 rounded-md text-[10px] font-semibold bg-[#102F15] dark:bg-[#D8CBB7] text-white dark:text-[#0D1A0F]">
                                                    Dibuka di Keranjang
                                                </span>
                                            @else
                                                <span class="px-2 py-0.5 rounded-md text-[10px] font-semibold bg-amber-50 dark:bg-amber-500/15 text-amber-700 dark:text-amber-300">
                                                    Belum Lunas
                                                </span>
                                            @endif
                                        </div>
                                        <div class="flex flex-wrap items-center gap-1.5 text-[11px] text-stone-500 dark:text-stone-400 mt-0.5">
                                            <span class="font-mono">{{ $bill->invoice_number }}</span>
                                            <span>&middot;</span>
                                            <span>{{ $bill->created_at->format('H:i') }} ({{ $bill->created_at->diffForHumans() }})</span>
                                            <span>&middot;</span>
                                            <span>{{ $bill->user->name ?? 'Kasir' }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="text-left sm:text-right shrink-0">
                                    <p class="text-[11px] text-stone-500 dark:text-stone-400 tabular-nums">{{ $bill->details->sum('quantity') }} porsi</p>
                                    <p class="text-base font-bold text-stone-900 dark:text-white tabular-nums">Rp {{ number_format($bill->total, 0, ',', '.') }}</p>
                                </div>
                            </div>

                            {{-- Menu Summary Chips --}}
                            <div class="flex flex-wrap items-center gap-1.5">
                                @foreach ($bill->details->take(6) as $d)
                                    <span class="inline-flex items-center gap-1 bg-stone-100 dark:bg-white/[0.06] text-stone-700 dark:text-stone-200 px-2 py-0.5 rounded-md text-[11px] font-medium">
                                        <strong class="font-semibold tabular-nums">{{ $d->quantity }}x</strong>
                                        <span>{{ $d->product->name ?? 'Item' }}</span>
                                    </span>
                                @endforeach
                                @if($bill->details->count() > 6)
                                    <span class="text-[11px] text-stone-400 font-medium px-1">+{{ $bill->details->count() - 6 }} lainnya</span>
                                @endif
                            </div>

                            {{-- Actions --}}
                            <div class="flex flex-wrap items-center justify-end gap-2 pt-2.5 border-t border-stone-100 dark:border-white/[0.06]">
                                <button type="button" onclick="printKitchenDirect(@js($bill->invoice_number))"
                                    class="px-3 py-1.5 border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] hover:bg-stone-50 dark:hover:bg-white/10 text-stone-700 dark:text-stone-200 rounded-lg text-xs font-medium transition-colors cursor-pointer">
                                    Cetak Dapur
                                </button>
                                <button type="button" onclick="printStrukDirect(@js($bill->invoice_number))"
                                    class="px-3 py-1.5 border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] hover:bg-stone-50 dark:hover:bg-white/10 text-stone-700 dark:text-stone-200 rounded-lg text-xs font-medium transition-colors cursor-pointer">
                                    Cetak Tagihan
                                </button>
                                <button type="button" wire:click="resumeOpenBill({{ $bill->id }})"
                                    class="px-3.5 py-1.5 bg-[#102F15] hover:bg-[#194320] dark:bg-[#D8CBB7] dark:hover:bg-white text-white dark:text-[#0D1A0F] rounded-lg text-xs font-semibold transition-colors cursor-pointer">
                                    Buka &amp; Bayar
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-12">
                            <p class="text-sm font-medium text-stone-600 dark:text-stone-300">Tidak ada bill aktif</p>
                            <p class="text-xs text-stone-400 dark:text-stone-500 mt-1">Semua pesanan meja sudah diselesaikan.</p>
                        </div>
                    @endforelse
                </div>

                {{-- Footer --}}
                <div class="px-5 py-3.5 bg-stone-50/60 dark:bg-white/[0.02] border-t border-stone-200/80 dark:border-white/10 flex items-center justify-between text-xs">
                    <p class="text-stone-500 dark:text-stone-400 text-[11px] tabular-nums">{{ count($openBills) }} bill belum lunas</p>
                    <button type="button" wire:click="closeOpenBillsModal"
                        class="px-4 py-2 border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] hover:bg-stone-50 dark:hover:bg-white/10 text-stone-800 dark:text-stone-200 rounded-lg font-medium transition-colors cursor-pointer">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
@endif
