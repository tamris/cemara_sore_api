@php
    $totalCartQty = array_sum(array_column($cart, 'quantity'));
    $orderTypeLabel = $orderType === 'dine_in' ? 'Dine In' : ($orderType === 'take_away' ? 'Take Away' : 'Delivery');
@endphp

<div class="min-h-screen bg-[#F7F7F5] dark:bg-[#0D1110] pb-20 md:pb-0 transition-colors duration-200"
     @if(config('app.self_order_enabled') && !in_array(auth()->user()->role, ['admin', 'owner'], true)) wire:poll.4s="checkNewOnlineOrders" @endif>
    @include('livewire.includes.sidebar')

    <div class="main-content-layout flex flex-col min-h-screen">
        @include('livewire.includes.header', [
            'title' => 'Kasir POS',
            'subtitle' => 'Pemesanan & transaksi kasir',
        ])

        <main class="p-3 sm:p-4 space-y-3 flex-1 flex flex-col min-h-0 max-w-[1680px] w-full mx-auto">

            {{-- LIVE REAL-TIME SELF-ORDER NOTIFICATION BANNER (Kasir Only) --}}
            @if(config('app.self_order_enabled') && !in_array(auth()->user()->role, ['admin', 'owner'], true) && $newOnlineOrderAlert)
                <div class="bg-[#102F15] dark:bg-[#193A1E] text-white px-4 py-3 rounded-xl border border-emerald-500/30 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 shrink-0">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-9 h-9 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 text-[#D8CBB7]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-[#D8CBB7] text-[#0D1A0F] uppercase tracking-wider">Pesanan Online Baru</span>
                                <span class="text-xs font-mono text-white/80">{{ $newOnlineOrderAlert['invoice'] }}</span>
                            </div>
                            <p class="text-xs sm:text-sm font-semibold mt-0.5 truncate">
                                {{ $newOnlineOrderAlert['customer_name'] }}
                                <span class="text-[#D8CBB7]">&middot; {{ !empty($newOnlineOrderAlert['table_number']) ? 'Meja '.$newOnlineOrderAlert['table_number'] : 'Takeaway' }}</span>
                                <span class="text-white/75 font-normal text-xs ml-1 tabular-nums">({{ $newOnlineOrderAlert['items_count'] }} item &middot; Rp {{ number_format($newOnlineOrderAlert['total'], 0, ',', '.') }})</span>
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 self-end sm:self-center shrink-0">
                        <a href="{{ route('online-orders.index') }}" wire:navigate
                           class="px-3.5 py-1.5 rounded-lg bg-white hover:bg-stone-100 text-[#102F15] text-xs font-semibold transition-colors">
                            Buka Pesanan
                        </a>
                        <button type="button" wire:click="dismissOnlineOrderAlert" aria-label="Tutup Notifikasi"
                                class="p-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-white transition-colors cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
            @endif

            {{-- 1. SLIM SHIFT & UTILITY STRIP --}}
            <div class="bg-white dark:bg-[#141A18] rounded-xl px-3.5 py-2.5 border border-stone-200/80 dark:border-white/10 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 shrink-0 transition-colors">
                {{-- Shift Info --}}
                <div class="flex flex-wrap items-center gap-x-2.5 gap-y-1 text-xs min-w-0">
                    @if ($activeShift)
                        <span class="inline-flex items-center gap-1.5 font-semibold text-stone-900 dark:text-white">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                            <span>Shift #SFT-{{ str_pad($activeShift->id, 5, '0', STR_PAD_LEFT) }}</span>
                        </span>
                        <span class="text-stone-300 dark:text-white/20">&middot;</span>
                        <span class="text-stone-500 dark:text-stone-400">
                            Buka <strong class="text-stone-800 dark:text-stone-200 tabular-nums">{{ $activeShift->start_time ? $activeShift->start_time->format('H:i') : '-' }}</strong>
                        </span>
                        <span class="text-stone-300 dark:text-white/20 hidden lg:inline">&middot;</span>
                        <span class="text-stone-500 dark:text-stone-400 hidden lg:inline">
                            Modal <strong class="text-stone-800 dark:text-stone-200 tabular-nums">Rp {{ number_format($activeShift->starting_cash, 0, ',', '.') }}</strong>
                        </span>
                        <span class="text-stone-300 dark:text-white/20 hidden md:inline">&middot;</span>
                        <span class="text-stone-500 dark:text-stone-400 hidden md:inline">
                            Kas Laci <strong class="text-emerald-700 dark:text-emerald-400 tabular-nums">Rp {{ number_format($activeShift->expected_cash, 0, ',', '.') }}</strong>
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md bg-amber-50 dark:bg-amber-500/15 text-amber-800 dark:text-amber-300 font-semibold">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                            <span>Shift Belum Dibuka</span>
                        </span>
                        <span class="text-stone-500 dark:text-stone-400 hidden sm:inline">Buka shift untuk mencatat modal kas awal di laci.</span>
                    @endif
                </div>

                {{-- Utility Actions --}}
                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <button type="button" wire:click="openSpinCodeModal"
                        class="px-3 py-1.5 rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] hover:bg-stone-50 dark:hover:bg-white/10 text-stone-800 dark:text-stone-200 text-xs font-semibold transition-colors inline-flex items-center gap-1.5 cursor-pointer"
                        title="Generate kode 6 digit sesi Spin Wheel member">
                        <svg class="w-3.5 h-3.5 text-[#102F15] dark:text-[#D8CBB7]" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <rect x="3" y="11" width="18" height="11" rx="2"/>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                        <span>Kode Spin</span>
                    </button>

                    <button type="button" wire:click="openOpenBillsModal"
                        class="px-3 py-1.5 rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] hover:bg-stone-50 dark:hover:bg-white/10 text-stone-800 dark:text-stone-200 text-xs font-semibold transition-colors inline-flex items-center gap-1.5 cursor-pointer"
                        title="Lihat daftar pesanan meja yang belum dibayar">
                        <svg class="w-3.5 h-3.5 text-stone-500 dark:text-stone-400" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 3.75V16.5L12 14.25 7.5 16.5V3.75m9 0H7.5m9 0h1.5A2.25 2.25 0 0120.25 6v12a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18V6A2.25 2.25 0 016 3.75h1.5" />
                        </svg>
                        <span>Bill Aktif</span>
                        @if($openBillsCount > 0)
                            <span class="px-1.5 py-0.5 text-[10px] font-bold leading-none rounded bg-[#102F15] dark:bg-[#D8CBB7] text-white dark:text-[#0D1A0F] tabular-nums">
                                {{ $openBillsCount }}
                            </span>
                        @endif
                    </button>

                    <button type="button" wire:click="openAvailabilityModal"
                        class="px-3 py-1.5 rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] hover:bg-stone-50 dark:hover:bg-white/10 text-stone-800 dark:text-stone-200 text-xs font-semibold transition-colors inline-flex items-center gap-1.5 cursor-pointer"
                        title="Nonaktifkan menu atau kategori yang habis (Item 86)">
                        <svg class="w-3.5 h-3.5 text-stone-500 dark:text-stone-400" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75" />
                        </svg>
                        <span>Item 86</span>
                    </button>

                    @if ($activeShift)
                        <button type="button" wire:click="openEndShiftModal"
                            class="px-3 py-1.5 rounded-lg border border-rose-200 dark:border-rose-500/30 bg-white dark:bg-transparent hover:bg-rose-50 dark:hover:bg-rose-500/10 text-rose-600 dark:text-rose-400 text-xs font-semibold transition-colors inline-flex items-center gap-1.5 cursor-pointer">
                            <span>Tutup Shift</span>
                        </button>
                    @else
                        <button type="button" wire:click="openStartShiftModal"
                            class="px-3.5 py-1.5 rounded-lg bg-[#102F15] hover:bg-[#194320] dark:bg-[#D8CBB7] dark:hover:bg-white text-white dark:text-[#0D1A0F] text-xs font-semibold transition-colors inline-flex items-center gap-1.5 cursor-pointer">
                            <span>Buka Shift</span>
                        </button>
                    @endif
                </div>
            </div>

            {{-- 2. MAIN WORKSPACE: MENU CATALOG (LEFT) & ORDER PANEL (RIGHT) --}}
            <div class="grid grid-cols-1 md:grid-cols-12 gap-3.5 lg:gap-4 items-start flex-1 min-h-0">

                {{-- LEFT COLUMN: SEARCH, CATEGORY PILLS & PRODUCT GRID --}}
                <div class="md:col-span-7 xl:col-span-8 flex flex-col md:h-[calc(100vh-8.75rem)] space-y-3 min-h-0">
                    @include('livewire.pos.partials.product-grid')
                </div>

                {{-- RIGHT COLUMN: DESKTOP ORDER & CART PANEL --}}
                <aside class="hidden md:flex md:col-span-5 xl:col-span-4 bg-white dark:bg-[#141A18] rounded-xl border border-stone-200/80 dark:border-white/10 flex-col md:h-[calc(100vh-8.75rem)] overflow-hidden transition-colors">
                    {{-- Cart Header + Order Context --}}
                    <div class="p-3.5 border-b border-stone-200/80 dark:border-white/10 space-y-3 shrink-0">
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2 min-w-0">
                                <h2 class="text-sm font-semibold text-stone-900 dark:text-white tracking-tight">Pesanan</h2>
                                @if($totalCartQty > 0)
                                    <span class="px-1.5 py-0.5 rounded bg-stone-100 dark:bg-white/10 text-stone-700 dark:text-stone-200 text-[11px] font-semibold tabular-nums">
                                        {{ $totalCartQty }} porsi
                                    </span>
                                @endif
                            </div>

                            @if(count($cart) > 0)
                                <button type="button" onclick="confirmResetCart()"
                                    class="text-xs font-medium text-stone-400 hover:text-rose-600 dark:hover:text-rose-400 transition-colors cursor-pointer">
                                    Kosongkan
                                </button>
                            @endif
                        </div>

                        @include('livewire.pos.partials.order-context', ['contextKey' => 'desktop'])
                    </div>

                    {{-- Scrollable Cart Items --}}
                    <div class="flex-1 overflow-y-auto p-3 space-y-2 min-h-0">
                        @include('livewire.pos.partials.cart-items')
                    </div>

                    {{-- Summary & Checkout CTA --}}
                    @if (!empty($cart))
                        <div class="p-3.5 border-t border-stone-200/80 dark:border-white/10 bg-stone-50/50 dark:bg-white/[0.02] shrink-0">
                            @include('livewire.pos.partials.cart-summary')
                        </div>
                    @endif
                </aside>
            </div>
        </main>
    </div>

    {{-- MOBILE FLOATING CART BAR --}}
    @if (count($cart) > 0)
        <div class="md:hidden fixed bottom-0 left-0 right-0 z-30 bg-white/95 dark:bg-[#141A18]/95 backdrop-blur-sm border-t border-stone-200 dark:border-white/10 px-4 py-3 flex items-center justify-between gap-3">
            <div class="min-w-0">
                <p class="text-[11px] text-stone-500 dark:text-stone-400 font-medium tabular-nums">
                    {{ $totalCartQty }} porsi &middot; {{ $orderTypeLabel }}
                </p>
                <p class="text-base font-bold text-stone-900 dark:text-white tabular-nums">
                    Rp {{ number_format($total, 0, ',', '.') }}
                </p>
            </div>
            <button type="button" wire:click="openMobileCart"
                class="px-4 py-2.5 rounded-lg bg-[#102F15] hover:bg-[#194320] dark:bg-[#D8CBB7] dark:hover:bg-white text-white dark:text-[#0D1A0F] font-semibold text-xs inline-flex items-center gap-1.5 cursor-pointer shrink-0">
                <span>Lihat Pesanan</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 15.75l7.5-7.5 7.5 7.5" />
                </svg>
            </button>
        </div>
    @endif

    {{-- MOBILE CART BOTTOM SHEET --}}
    @if ($showMobileCart)
        <div class="md:hidden fixed inset-0 z-50 flex flex-col justify-end" role="dialog" aria-modal="true" aria-label="Keranjang Pesanan"
             x-data @keydown.window.escape="$wire.closeMobileCart()">
            <div class="fixed inset-0 bg-stone-950/50 backdrop-blur-[2px]" wire:click="closeMobileCart"></div>

            <div class="relative bg-white dark:bg-[#151B19] rounded-t-2xl max-h-[90vh] flex flex-col overflow-hidden border-t border-stone-200 dark:border-white/10">
                <div class="p-4 border-b border-stone-200/80 dark:border-white/10 space-y-3 shrink-0">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <h3 class="text-sm font-semibold text-stone-900 dark:text-white">Pesanan</h3>
                            @if($totalCartQty > 0)
                                <span class="px-1.5 py-0.5 rounded bg-stone-100 dark:bg-white/10 text-stone-700 dark:text-stone-200 text-[11px] font-semibold tabular-nums">
                                    {{ $totalCartQty }} porsi
                                </span>
                            @endif
                        </div>

                        <div class="flex items-center gap-3">
                            @if(count($cart) > 0)
                                <button type="button" onclick="confirmResetCart()"
                                    class="text-xs font-medium text-rose-600 dark:text-rose-400 cursor-pointer">
                                    Kosongkan
                                </button>
                            @endif
                            <button type="button" wire:click="closeMobileCart" aria-label="Tutup Keranjang"
                                class="p-1 text-stone-400 hover:text-stone-700 dark:hover:text-stone-200 rounded-lg cursor-pointer">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    @include('livewire.pos.partials.order-context', ['contextKey' => 'mobile'])
                </div>

                <div class="flex-1 overflow-y-auto p-3.5 space-y-2 min-h-0">
                    @include('livewire.pos.partials.cart-items')
                </div>

                @if (!empty($cart))
                    <div class="p-4 border-t border-stone-200/80 dark:border-white/10 bg-stone-50/60 dark:bg-white/[0.02] shrink-0">
                        @include('livewire.pos.partials.cart-summary')
                    </div>
                @endif
            </div>
        </div>
    @endif

    {{-- MODALS --}}
    @include('livewire.pos.partials.modal-item-notes')
    @include('livewire.pos.partials.modal-payment')
    @include('livewire.pos.partials.modal-success')
    @include('livewire.pos.partials.modal-shift')
    @include('livewire.pos.partials.modal-availability')
    @include('livewire.pos.partials.modal-open-bills')
    @include('livewire.pos.partials.modal-self-orders')
    @include('livewire.pos.partials.modal-spin-code')
</div>

@push('scripts')
<script>
    if (!window.__cemaraPosKeydownBound) {
        window.__cemaraPosKeydownBound = true;
        document.addEventListener('keydown', function (e) {
            if (e.ctrlKey || e.metaKey || e.altKey) return;

            const searchInput = document.getElementById('searchInput');
            const activeTag = document.activeElement ? document.activeElement.tagName : '';
            const isEditable = activeTag === 'INPUT' || activeTag === 'TEXTAREA' || activeTag === 'SELECT' || (document.activeElement && document.activeElement.isContentEditable);
            const hasOpenModal = Boolean(document.querySelector('[role="dialog"]'));

            if (e.key === 'F9') {
                e.preventDefault();
                if (!hasOpenModal) {
                    @this.call('openPaymentModal');
                }
                return;
            }

            if (hasOpenModal || !searchInput) return;

            if (e.key === '/' && !isEditable) {
                e.preventDefault();
                searchInput.focus();
                return;
            }

            if (e.key.length === 1 && !isEditable && document.activeElement !== searchInput) {
                searchInput.focus();
            }
        });
    }

    function initCemaraPosListeners() {
        if (window.__cemaraPosLivewireBound || typeof Livewire === 'undefined') return;
        window.__cemaraPosLivewireBound = true;

        Livewire.on('open-print-shift-tab', (event) => {
            const data = Array.isArray(event) ? event[0] : event;
            if (data && data.url) {
                window.open(data.url, '_blank');
            }
        });

        Livewire.on('transaction-completed', async (event) => {
            const data = Array.isArray(event) ? event[0] : event;
            const invoice = data.invoice || data.invoice_number || data;
            const autoPrintReceipt = data.autoPrintReceipt !== undefined ? Boolean(data.autoPrintReceipt) : true;
            const autoPrintKitchen = Boolean(data.autoPrintKitchen);

            if (invoice && window.posBluetooth && window.posBluetooth.isConnected) {
                try {
                    if (autoPrintReceipt) {
                        await window.posBluetooth.printInvoice(invoice);
                    }
                    if (autoPrintKitchen) {
                        if (autoPrintReceipt) {
                            await new Promise(r => setTimeout(r, 600));
                        }
                        await window.posBluetooth.printKitchen(invoice);
                    }
                } catch (err) {
                    console.warn('Auto print error:', err);
                }
            }
        });

        Livewire.on('print-kitchen-ticket', async (event) => {
            const data = Array.isArray(event) ? event[0] : event;
            const invoice = data && (data.invoice || data.invoice_number) ? (data.invoice || data.invoice_number) : data;
            if (invoice && window.posBluetooth && window.posBluetooth.isConnected) {
                try {
                    await window.posBluetooth.printKitchen(invoice);
                } catch (err) {
                    console.warn('Auto print kitchen ticket error:', err);
                }
            }
        });
    }

    document.addEventListener('DOMContentLoaded', initCemaraPosListeners);
    document.addEventListener('livewire:navigated', initCemaraPosListeners);

    async function printStrukDirect(invoice) {
        if (!invoice) return;

        if (window.posBluetooth && window.posBluetooth.isConnected) {
            try {
                await window.posBluetooth.printInvoice(invoice);
                return;
            } catch (err) {
                console.warn('Bluetooth/USB print gagal, beralih ke fallback...', err);
            }
        }

        const isAndroid = /Android/i.test(navigator.userAgent);
        if (isAndroid) {
            fetch('/rawbt-struk/' + invoice)
                .then(res => res.json())
                .then(data => {
                    if (data.rawbt) {
                        window.location.href = "rawbt:base64," + data.rawbt + "#Intent;scheme=rawbt;package=ru.a402d.rawbtprinter;end;";
                    } else {
                        window.open('/print-struk/' + invoice, '_blank');
                    }
                })
                .catch(() => window.open('/print-struk/' + invoice, '_blank'));
            return;
        }

        window.open('/print-struk/' + invoice, '_blank');
    }

    async function printKitchenDirect(invoice) {
        if (!invoice) return;

        if (window.posBluetooth && window.posBluetooth.isConnected) {
            try {
                await window.posBluetooth.printKitchen(invoice);
                return;
            } catch (err) {
                console.warn('Bluetooth/USB print tiket dapur gagal, beralih ke fallback...', err);
            }
        }

        const isAndroid = /Android/i.test(navigator.userAgent);
        if (isAndroid) {
            fetch('/rawbt-kitchen/' + invoice)
                .then(res => res.json())
                .then(data => {
                    if (data.rawbt) {
                        window.location.href = "rawbt:base64," + data.rawbt + "#Intent;scheme=rawbt;package=ru.a402d.rawbtprinter;end;";
                    } else {
                        window.open('/print-kitchen/' + invoice, '_blank');
                    }
                })
                .catch(() => window.open('/print-kitchen/' + invoice, '_blank'));
            return;
        }

        window.open('/print-kitchen/' + invoice, '_blank');
    }

    async function confirmResetCart() {
        const ok = await window.cemaraConfirm({
            title: 'Kosongkan Keranjang?',
            message: 'Semua item pesanan saat ini akan dibatalkan.',
            confirmText: 'Ya, Kosongkan',
            cancelText: 'Batal',
            variant: 'danger'
        });
        if (ok) @this.call('resetTransaction');
    }

    async function confirmCancelSelfOrder(orderId) {
        const ok = await window.cemaraConfirm({
            title: 'Batalkan Pesanan Online?',
            message: 'Status pesanan ini akan diubah menjadi dibatalkan.',
            confirmText: 'Ya, Batalkan',
            cancelText: 'Kembali',
            variant: 'danger'
        });
        if (ok) @this.call('updateSelfOrderStatus', orderId, 'cancelled');
    }

    if (!window.__cemaraPosAudioBound) {
        window.__cemaraPosAudioBound = true;
        let audioUnlockedPos = false;
        function unlockAudioPos() {
            if (!audioUnlockedPos) {
                audioUnlockedPos = true;
                try {
                    const ctx = new (window.AudioContext || window.webkitAudioContext)();
                    if (ctx.state === 'suspended') {
                        ctx.resume();
                    }
                } catch (e) {}
            }
        }
        document.addEventListener('click', unlockAudioPos, { once: true });
        document.addEventListener('touchstart', unlockAudioPos, { once: true });

        window.addEventListener('play-online-order-sound', () => {
            try {
                const ctx = new (window.AudioContext || window.webkitAudioContext)();
                if (ctx.state === 'suspended') {
                    ctx.resume();
                }

                const osc1 = ctx.createOscillator();
                const gain1 = ctx.createGain();
                osc1.type = 'sine';
                osc1.frequency.setValueAtTime(880, ctx.currentTime);
                gain1.gain.setValueAtTime(0.35, ctx.currentTime);
                gain1.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.45);
                osc1.connect(gain1);
                gain1.connect(ctx.destination);
                osc1.start(ctx.currentTime);
                osc1.stop(ctx.currentTime + 0.45);

                const osc2 = ctx.createOscillator();
                const gain2 = ctx.createGain();
                osc2.type = 'sine';
                osc2.frequency.setValueAtTime(1174.66, ctx.currentTime + 0.16);
                gain2.gain.setValueAtTime(0.4, ctx.currentTime + 0.16);
                gain2.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.85);
                osc2.connect(gain2);
                gain2.connect(ctx.destination);
                osc2.start(ctx.currentTime + 0.16);
                osc2.stop(ctx.currentTime + 0.85);
            } catch (e) {
                console.log('Audio chime note:', e);
            }
        });
    }
</script>
@endpush
