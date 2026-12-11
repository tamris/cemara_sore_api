@if ($showPaymentModal)
    <div class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true" aria-labelledby="payment-modal-title"
         x-data @keydown.window.escape="$wire.closePaymentModal()">
        <div class="flex items-center justify-center min-h-screen px-4 py-6">
            <div class="fixed inset-0 bg-stone-950/50 backdrop-blur-[2px] transition-opacity" wire:click="closePaymentModal"></div>

            <div class="relative bg-white dark:bg-[#151B19] rounded-2xl text-left overflow-hidden shadow-xl max-w-xl w-full border border-stone-200/80 dark:border-white/10">
                <form wire:submit.prevent="processPayment">
                    {{-- Header --}}
                    <div class="px-5 sm:px-6 py-4 border-b border-stone-200/80 dark:border-white/10 flex items-center justify-between gap-3">
                        <div>
                            <h3 id="payment-modal-title" class="text-base font-semibold text-stone-900 dark:text-white">Pembayaran</h3>
                            <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">
                                {{ $orderType === 'dine_in' ? 'Dine In' : ($orderType === 'take_away' ? 'Take Away' : 'Delivery') }}{{ $orderType === 'dine_in' ? ($tableNumber ? ' · Meja '.$tableNumber : '') : ($customerName ? ' · '.$customerName : '') }}
                            </p>
                        </div>
                        <button type="button" wire:click="closePaymentModal" aria-label="Tutup"
                            class="p-1.5 rounded-lg text-stone-400 hover:text-stone-700 dark:hover:text-stone-200 hover:bg-stone-100 dark:hover:bg-white/5 cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <div class="p-5 sm:p-6 space-y-4 max-h-[75vh] overflow-y-auto">
                        {{-- Member / Loyalty Status --}}
                        @if($memberFound || $customerId)
                            <div class="p-3.5 bg-stone-50 dark:bg-white/[0.03] border border-stone-200/80 dark:border-white/10 rounded-xl flex items-center justify-between gap-3">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <div class="w-9 h-9 rounded-full bg-[#102F15] dark:bg-[#D8CBB7] text-white dark:text-[#0D1A0F] flex items-center justify-center font-bold text-xs shrink-0">
                                        {{ strtoupper(substr($customerName ?: 'M', 0, 1)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-1.5">
                                            <span class="text-xs font-semibold text-stone-900 dark:text-white truncate">{{ $customerName }}</span>
                                            <span class="text-[11px] text-stone-500 dark:text-stone-400 font-mono">({{ $customerPhone }})</span>
                                        </div>
                                        <p class="text-[11px] text-emerald-700 dark:text-emerald-400 font-medium mt-0.5 tabular-nums">
                                            Saldo {{ $customerPointsBalance }} poin
                                            @if($pointsToEarn > 0)
                                                <span class="text-stone-400 dark:text-stone-500 font-normal">&middot; +{{ $pointsToEarn }} poin dari nota ini</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="px-3.5 py-2.5 bg-stone-50 dark:bg-white/[0.02] border border-stone-200/80 dark:border-white/10 rounded-xl flex items-center justify-between gap-2 text-xs">
                                <span class="text-stone-500 dark:text-stone-400 font-medium">Pelanggan Tamu</span>
                                @if($pointsToEarn > 0)
                                    <span class="text-[11px] font-semibold text-emerald-700 dark:text-emerald-400 tabular-nums">
                                        Klaim +{{ $pointsToEarn }} poin di struk
                                    </span>
                                @endif
                            </div>
                        @endif

                        {{-- Redeem Voucher Digital (Spin Wheel) --}}
                        <div class="p-3.5 bg-stone-50 dark:bg-white/[0.03] border border-stone-200/80 dark:border-white/10 rounded-xl space-y-2.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[11px] font-semibold uppercase tracking-wider text-stone-600 dark:text-stone-300">Voucher Member (Spin Wheel)</span>
                                @if(!empty($appliedVoucherCode))
                                    <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-emerald-100 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-300">Terverifikasi</span>
                                @endif
                            </div>

                            @if(!empty($appliedVoucherCode))
                                <div class="flex items-center justify-between gap-2 p-2.5 rounded-lg bg-emerald-50/80 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-500/30">
                                    <div class="min-w-0">
                                        <div class="text-xs font-bold text-emerald-900 dark:text-emerald-200 truncate">
                                            <span class="font-mono">{{ $appliedVoucherCode }}</span> &middot; {{ $appliedVoucherTitle }}
                                        </div>
                                        <div class="text-[11px] text-emerald-700 dark:text-emerald-400">
                                            Milik: {{ $appliedVoucherOwner }}
                                            @if($voucherDiscountAmount > 0)
                                                &middot; Potongan Rp {{ number_format($voucherDiscountAmount, 0, ',', '.') }}
                                            @endif
                                        </div>
                                    </div>
                                    <button type="button" wire:click="removeVoucher"
                                        class="px-2.5 py-1 rounded-md text-[11px] font-semibold text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-500/10 cursor-pointer shrink-0">
                                        Hapus
                                    </button>
                                </div>
                            @else
                                <div class="flex gap-2">
                                    <input type="text" wire:model="voucherCodeInput"
                                        wire:keydown.enter.prevent="applyVoucher"
                                        placeholder="Masukkan kode (misal: VCR-7K2M)"
                                        class="flex-1 px-3 py-2 text-xs font-mono uppercase border border-stone-200 dark:border-white/10 rounded-lg bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white placeholder-stone-400 focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                                    <button type="button" wire:click="applyVoucher"
                                        class="px-3.5 py-2 rounded-lg bg-[#102F15] hover:bg-[#194320] dark:bg-[#D8CBB7] dark:hover:bg-white text-white dark:text-[#0D1A0F] text-xs font-semibold transition-colors cursor-pointer shrink-0">
                                        Pakai
                                    </button>
                                </div>

                                @if(!empty($customerActiveVouchers))
                                    <div class="flex flex-wrap gap-1.5 pt-0.5">
                                        @foreach($customerActiveVouchers as $av)
                                            <button type="button" wire:click="applyVoucher('{{ $av['code'] }}')"
                                                class="px-2.5 py-1 rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] hover:border-[#102F15] dark:hover:border-[#D8CBB7] text-[11px] text-stone-700 dark:text-stone-200 transition cursor-pointer">
                                                <span class="font-mono font-bold text-[#102F15] dark:text-[#D8CBB7]">{{ $av['code'] }}</span>
                                                <span class="text-stone-500 dark:text-stone-400"> · {{ $av['title'] }}</span>
                                            </button>
                                        @endforeach
                                    </div>
                                @endif

                                @if(!empty($voucherError))
                                    <p class="text-[11px] font-medium text-rose-600 dark:text-rose-400">{{ $voucherError }}</p>
                                @endif
                            @endif
                        </div>

                        {{-- Total Tagihan --}}
                        <div class="bg-[#102F15]/[0.04] dark:bg-[#D8CBB7]/[0.06] p-4 rounded-xl text-center border border-[#102F15]/15 dark:border-[#D8CBB7]/20">
                            <p class="text-[11px] text-stone-500 dark:text-stone-400 font-semibold uppercase tracking-wider">Total Tagihan</p>
                            <p class="text-3xl font-bold text-stone-900 dark:text-white tabular-nums tracking-tight mt-0.5">
                                Rp {{ number_format($total, 0, ',', '.') }}
                            </p>
                            @if($taxEnabled && $taxAmount > 0)
                                <p class="text-[11px] text-stone-500 dark:text-stone-400 mt-1 tabular-nums">
                                    {{ $taxMode === 'include' ? 'Sudah termasuk' : 'Termasuk' }} {{ $taxName }} {{ \App\Services\TaxService::formatRate((float) $tax) }}% ({{ $taxMode === 'exclude' ? '+' : '' }}Rp {{ number_format($taxAmount, 0, ',', '.') }})
                                </p>
                            @endif
                            @if($voucherDiscountAmount > 0)
                                <p class="text-[11px] font-semibold text-emerald-700 dark:text-emerald-400 mt-1 tabular-nums">
                                    Hemat Rp {{ number_format($voucherDiscountAmount, 0, ',', '.') }} dari voucher {{ $appliedVoucherCode }}
                                </p>
                            @endif
                        </div>

                        {{-- Metode Pembayaran --}}
                        <div>
                            <label class="block text-xs font-semibold text-stone-700 dark:text-stone-300 mb-2 uppercase tracking-wider">Metode Pembayaran</label>
                            <div class="grid grid-cols-3 gap-2.5">
                                <button type="button" wire:click="setPaymentMethod('cash')"
                                    class="p-2.5 border rounded-xl text-center transition-colors font-semibold text-xs flex flex-col items-center gap-1.5 cursor-pointer {{ $paymentMethod === 'cash' ? 'border-[#102F15] dark:border-[#D8CBB7] bg-[#102F15] dark:bg-[#D8CBB7] text-white dark:text-[#0D1A0F]' : 'border-stone-200 dark:border-white/10 text-stone-700 dark:text-stone-300 bg-white dark:bg-[#1B2220] hover:bg-stone-50 dark:hover:bg-white/5' }}">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                    <span>Tunai</span>
                                </button>

                                <button type="button" wire:click="setPaymentMethod('qris')"
                                    class="p-2.5 border rounded-xl text-center transition-colors font-semibold text-xs flex flex-col items-center gap-1.5 cursor-pointer {{ $paymentMethod === 'qris' ? 'border-[#102F15] dark:border-[#D8CBB7] bg-[#102F15] dark:bg-[#D8CBB7] text-white dark:text-[#0D1A0F]' : 'border-stone-200 dark:border-white/10 text-stone-700 dark:text-stone-300 bg-white dark:bg-[#1B2220] hover:bg-stone-50 dark:hover:bg-white/5' }}">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5zM13.5 13.5h2.25v2.25H13.5V13.5zm3.75 0h3v3h-3v-3zm0 3.75h3v3h-3v-3zm-3.75 0h2.25v3H13.5v-3z" /></svg>
                                    <span>QRIS</span>
                                </button>

                                <button type="button" wire:click="setPaymentMethod('transfer')"
                                    class="p-2.5 border rounded-xl text-center transition-colors font-semibold text-xs flex flex-col items-center gap-1.5 cursor-pointer {{ $paymentMethod === 'transfer' ? 'border-[#102F15] dark:border-[#D8CBB7] bg-[#102F15] dark:bg-[#D8CBB7] text-white dark:text-[#0D1A0F]' : 'border-stone-200 dark:border-white/10 text-stone-700 dark:text-stone-300 bg-white dark:bg-[#1B2220] hover:bg-stone-50 dark:hover:bg-white/5' }}">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.5m-15 0V21m0 0h18" /></svg>
                                    <span>Transfer</span>
                                </button>
                            </div>
                        </div>

                        @if($paymentMethod === 'cash')
                            {{-- Cash Paid Input & Presets --}}
                            <div class="space-y-3">
                                <div>
                                    <label for="paidInput" class="block text-xs font-semibold text-stone-700 dark:text-stone-300 mb-1.5 uppercase tracking-wider">Uang Diterima (Rp)</label>
                                    <input type="number" wire:model.live="paid" id="paidInput" autofocus
                                        class="block w-full px-3.5 py-2.5 text-lg font-bold tabular-nums border border-stone-200 dark:border-white/10 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#102F15]/20 focus:border-[#102F15] dark:focus:border-[#D8CBB7] bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white"
                                        placeholder="0">
                                </div>

                                <div>
                                    <span class="block text-[11px] font-medium text-stone-500 dark:text-stone-400 mb-1.5">Pecahan Cepat</span>
                                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                                        <button type="button" wire:click="setExactPaid"
                                            class="px-2.5 py-2 text-xs font-semibold border rounded-lg transition-colors cursor-pointer {{ (float)$paid === (float)$total && $total > 0 ? 'border-[#102F15] dark:border-[#D8CBB7] bg-[#102F15]/[0.06] dark:bg-[#D8CBB7]/15 text-[#102F15] dark:text-[#D8CBB7]' : 'border-stone-200 dark:border-white/10 bg-stone-50 dark:bg-white/[0.03] text-stone-700 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-white/[0.07]' }}">
                                            Uang Pas
                                        </button>
                                        @foreach ([20000, 50000, 100000, 150000, 200000, 300000, 500000] as $amount)
                                            @if($amount >= $total)
                                                <button type="button" wire:click="setPaidAmount({{ $amount }})"
                                                    class="px-2.5 py-2 text-xs font-medium tabular-nums border rounded-lg transition-colors cursor-pointer {{ (float)$paid === (float)$amount ? 'border-[#102F15] dark:border-[#D8CBB7] bg-[#102F15]/[0.06] dark:bg-[#D8CBB7]/15 text-[#102F15] dark:text-[#D8CBB7] font-semibold' : 'border-stone-200 dark:border-white/10 bg-stone-50 dark:bg-white/[0.03] text-stone-700 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-white/[0.07]' }}">
                                                    Rp {{ number_format($amount, 0, ',', '.') }}
                                                </button>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>

                                @if ($change > 0)
                                    <div class="bg-emerald-50/90 dark:bg-emerald-950/30 px-4 py-3 rounded-xl border border-emerald-200/80 dark:border-emerald-800/50 flex justify-between items-center">
                                        <span class="text-xs text-emerald-800 dark:text-emerald-300 font-semibold uppercase tracking-wider">Kembalian</span>
                                        <span class="text-xl font-bold text-emerald-800 dark:text-emerald-300 tabular-nums">Rp {{ number_format($change, 0, ',', '.') }}</span>
                                    </div>
                                @elseif($paid > 0 && $paid < $total)
                                    <div class="bg-rose-50/90 dark:bg-rose-950/30 px-4 py-3 rounded-xl border border-rose-200/80 dark:border-rose-800/50 flex justify-between items-center">
                                        <span class="text-xs text-rose-700 dark:text-rose-400 font-semibold">Uang Kurang</span>
                                        <span class="text-base font-bold text-rose-700 dark:text-rose-400 tabular-nums">- Rp {{ number_format($total - $paid, 0, ',', '.') }}</span>
                                    </div>
                                @endif
                            </div>
                        @else
                            <div class="bg-stone-50 dark:bg-white/[0.03] p-4 rounded-xl border border-stone-200/80 dark:border-white/10 text-center space-y-1">
                                <p class="text-xs font-semibold text-stone-800 dark:text-stone-200">
                                    Pembayaran Non-Tunai ({{ strtoupper($paymentMethod) }})
                                </p>
                                <p class="text-xs text-stone-500 dark:text-stone-400 tabular-nums">
                                    Nominal otomatis sesuai tagihan sebesar <strong class="text-stone-900 dark:text-white">Rp {{ number_format($total, 0, ',', '.') }}</strong>.
                                </p>
                            </div>
                        @endif
                    </div>

                    {{-- Footer --}}
                    <div class="px-5 sm:px-6 py-3.5 border-t border-stone-200/80 dark:border-white/10 bg-stone-50/60 dark:bg-white/[0.02] flex justify-end gap-2">
                        <button type="button" wire:click="closePaymentModal"
                            class="px-4 py-2 border border-stone-200 dark:border-white/10 rounded-lg text-stone-700 dark:text-stone-300 font-medium text-xs hover:bg-stone-100 dark:hover:bg-white/5 transition-colors cursor-pointer">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-5 py-2 bg-[#102F15] hover:bg-[#194320] dark:bg-[#D8CBB7] dark:hover:bg-white text-white dark:text-[#0D1A0F] rounded-lg font-semibold text-xs transition-colors disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer"
                            {{ $paid < $total ? 'disabled' : '' }}>
                            Selesaikan Transaksi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif
