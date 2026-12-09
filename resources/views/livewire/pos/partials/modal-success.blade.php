@if ($showSuccessModal)
    <div class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true" aria-labelledby="success-modal-title"
         x-data @keydown.window.escape="$wire.closeSuccessModal()">
        <div class="flex items-center justify-center min-h-screen px-4 py-6">
            <div wire:click="closeSuccessModal" class="fixed inset-0 bg-stone-950/50 backdrop-blur-[2px] cursor-pointer" title="Klik untuk menutup"></div>

            <div class="relative bg-white dark:bg-[#151B19] rounded-2xl text-left overflow-hidden shadow-xl max-w-md w-full p-6 border border-stone-200/80 dark:border-white/10">
                <button wire:click="closeSuccessModal" type="button" aria-label="Tutup"
                    class="absolute top-4 right-4 text-stone-400 hover:text-stone-700 dark:hover:text-stone-200 p-1.5 rounded-lg hover:bg-stone-100 dark:hover:bg-white/5 transition-colors cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <div class="text-center">
                    <div class="w-12 h-12 bg-emerald-50 dark:bg-emerald-500/15 text-emerald-700 dark:text-emerald-400 rounded-full flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                    </div>
                    <h3 id="success-modal-title" class="text-lg font-semibold text-stone-900 dark:text-white">Transaksi Selesai</h3>
                    <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5 mb-4">Pesanan telah berhasil dicatat</p>

                    <div class="bg-stone-50 dark:bg-white/[0.03] p-4 rounded-xl mb-5 border border-stone-200/80 dark:border-white/10 text-left">
                        <div class="flex justify-between items-center border-b border-stone-200/80 dark:border-white/10 pb-2 mb-2.5">
                            <span class="text-xs text-stone-500 dark:text-stone-400">Invoice</span>
                            <span class="text-xs font-mono font-semibold text-stone-900 dark:text-white">{{ $lastInvoice }}</span>
                        </div>
                        @if($lastTransaction)
                            <div class="text-xs space-y-1.5 text-stone-600 dark:text-stone-300">
                                <div class="flex justify-between">
                                    <span>Tipe Pesanan</span>
                                    <span class="font-semibold text-stone-900 dark:text-white uppercase">{{ $lastTransaction->order_type === 'dine_in' ? 'Dine In' : ($lastTransaction->order_type === 'take_away' ? 'Take Away' : 'Delivery') }}</span>
                                </div>
                                @if($lastTransaction->order_type === 'dine_in' && $lastTransaction->table_number)
                                    <div class="flex justify-between">
                                        <span>Meja</span>
                                        <span class="font-semibold text-stone-900 dark:text-white">{{ $lastTransaction->table_number }}</span>
                                    </div>
                                @endif
                                @if($lastTransaction->customer_name)
                                    <div class="flex justify-between">
                                        <span>Pelanggan</span>
                                        <span class="font-semibold text-stone-900 dark:text-white">{{ $lastTransaction->customer_name }}</span>
                                    </div>
                                @endif
                                <div class="flex justify-between border-t border-stone-200/80 dark:border-white/10 pt-2 mt-2">
                                    <span class="font-semibold text-stone-900 dark:text-white">Total</span>
                                    <span class="font-bold text-stone-900 dark:text-white tabular-nums">Rp {{ number_format($lastTransaction->total, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span>Bayar</span>
                                    <span class="tabular-nums">Rp {{ number_format($lastTransaction->paid, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between text-emerald-700 dark:text-emerald-400 font-semibold">
                                    <span>Kembali</span>
                                    <span class="tabular-nums">Rp {{ number_format($lastTransaction->change, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                        <button type="button" wire:click="closeSuccessModal"
                            class="w-full py-2.5 px-3 rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] hover:bg-stone-50 dark:hover:bg-white/10 text-stone-800 dark:text-stone-200 font-semibold text-xs transition-colors cursor-pointer">
                            Transaksi Baru
                        </button>
                        <button type="button" onclick="printStrukDirect(@js($lastInvoice))"
                            class="w-full py-2.5 px-3 rounded-lg bg-[#102F15] hover:bg-[#194320] dark:bg-[#D8CBB7] dark:hover:bg-white text-white dark:text-[#0D1A0F] font-semibold text-xs flex justify-center items-center gap-1.5 transition-colors cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H7v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                            </svg>
                            <span>Cetak Struk</span>
                        </button>
                        <button type="button" onclick="printKitchenDirect(@js($lastInvoice))"
                            class="w-full py-2.5 px-3 rounded-lg border border-stone-200 dark:border-white/10 bg-stone-100 dark:bg-white/[0.06] hover:bg-stone-200/70 dark:hover:bg-white/10 text-stone-800 dark:text-stone-200 font-semibold text-xs flex justify-center items-center gap-1.5 transition-colors cursor-pointer"
                            title="Cetak tiket khusus barista/dapur">
                            <span>Tiket Dapur</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif
