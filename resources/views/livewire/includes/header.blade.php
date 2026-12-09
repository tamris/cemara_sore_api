<header class="sticky top-0 z-30 flex items-center justify-between h-14 px-4 sm:px-6 bg-[#F7F7F5]/90 dark:bg-[#0D1110]/90 backdrop-blur-md border-b border-stone-200/80 dark:border-white/10 transition-colors duration-200">

    {{-- Left: Sidebar Toggle + Clean Page Title --}}
    <div class="flex items-center gap-3 min-w-0">
        <button @click.stop="toggleSidebar()"
                type="button"
                class="text-stone-500 hover:text-stone-900 dark:text-stone-400 dark:hover:text-stone-100 p-1.5 rounded-lg hover:bg-stone-200/60 dark:hover:bg-white/10 transition-colors cursor-pointer flex items-center justify-center"
                title="Buka / Tutup Sidebar (Ctrl + B)"
                aria-label="Toggle Sidebar (Ctrl + B)">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 5.25h16.5a1.5 1.5 0 011.5 1.5v10.5a1.5 1.5 0 01-1.5 1.5H3.75a1.5 1.5 0 01-1.5-1.5V6.75a1.5 1.5 0 011.5-1.5zM9 5.25v13.5" />
            </svg>
        </button>

        <div class="min-w-0">
            <h1 class="text-sm sm:text-[15px] font-semibold text-stone-900 dark:text-stone-100 truncate leading-tight">{{ $title ?? 'Dashboard' }}</h1>
        </div>
    </div>

    {{-- Right: Subtle Thermal Printer Status + Theme Toggle --}}
    <div class="flex items-center gap-2">
        {{-- Thermal Printer Widget (Quiet Neutral when Idle, Emerald when Connected) --}}
        <div x-data="{
                showModal: false,
                btConnected: false,
                btName: '',
                connectionType: '',
                isSupported: false,
                isLoading: false,
                connectingMode: '',
                init() {
                    this.isSupported = window.posBluetooth && window.posBluetooth.isSupported();
                    if (window.posBluetooth) {
                        window.posBluetooth.onStatusChange((connected, name, type) => {
                            this.btConnected = connected;
                            this.btName = name;
                            this.connectionType = type || 'bluetooth';
                        });
                    }
                },
                async connectBt() {
                    this.isLoading = true;
                    this.connectingMode = 'bluetooth';
                    try {
                        await window.posBluetooth.connectBluetooth();
                    } catch (err) {
                        if (err.name !== 'NotFoundError') alert(err.message);
                    } finally {
                        this.isLoading = false;
                        this.connectingMode = '';
                    }
                },
                async connectUsb() {
                    this.isLoading = true;
                    this.connectingMode = 'usb';
                    try {
                        await window.posBluetooth.connectSerial();
                    } catch (err) {
                        if (err.name !== 'NotFoundError') alert(err.message);
                    } finally {
                        this.isLoading = false;
                        this.connectingMode = '';
                    }
                },
                async runTestPrint() {
                    this.isLoading = true;
                    try {
                        await window.posBluetooth.testPrint();
                    } catch (err) {
                        alert('Gagal mencetak test: ' + err.message);
                    } finally {
                        this.isLoading = false;
                    }
                },
                disconnectPrinter() {
                    window.posBluetooth.disconnect();
                }
             }"
             class="inline-flex items-center">

            <button @click="showModal = true"
                    type="button"
                    class="inline-flex items-center gap-2 px-2.5 py-1.5 rounded-lg text-xs font-medium transition-colors cursor-pointer border"
                    :class="btConnected
                        ? 'bg-emerald-50 text-emerald-700 border-emerald-200 hover:bg-emerald-100/70 dark:bg-emerald-950/50 dark:text-emerald-300 dark:border-emerald-800/60'
                        : 'bg-white text-stone-600 border-stone-200/80 hover:text-stone-900 hover:border-stone-300 dark:bg-white/5 dark:text-stone-300 dark:border-white/10 dark:hover:bg-white/10'"
                    title="Koneksi Printer Struk Thermal">
                <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 9V2h12v7"></path>
                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                    <path d="M6 14h12v8H6z"></path>
                </svg>
                <span class="w-1.5 h-1.5 rounded-full shrink-0" :class="btConnected ? 'bg-emerald-500' : 'bg-stone-300 dark:bg-stone-600'"></span>
                <span class="hidden sm:inline" x-text="btConnected ? btName : 'Printer'"></span>
            </button>

            {{-- Thermal Printer Modal --}}
            <template x-teleport="body">
                <div x-show="showModal"
                     x-cloak
                     @keydown.escape.window="showModal = false"
                     class="fixed inset-0 z-50 overflow-y-auto"
                     aria-labelledby="printer-modal-title" role="dialog" aria-modal="true">

                    <div x-show="showModal"
                         x-transition:enter="ease-out duration-200"
                         x-transition:enter-start="opacity-0"
                         x-transition:enter-end="opacity-100"
                         x-transition:leave="ease-in duration-150"
                         x-transition:leave-start="opacity-100"
                         x-transition:leave-end="opacity-0"
                         @click="showModal = false"
                         class="fixed inset-0 bg-black/50 backdrop-blur-xs">
                    </div>

                    <div class="flex min-h-screen items-center justify-center p-4">
                        <div x-show="showModal"
                             x-transition:enter="ease-out duration-200"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             x-transition:leave="ease-in duration-150"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95"
                             class="relative w-full max-w-md rounded-2xl bg-white dark:bg-[#151B19] border border-stone-200 dark:border-white/10 shadow-xl overflow-hidden">

                            <div class="px-5 py-4 border-b border-stone-200/80 dark:border-white/10 flex items-center justify-between">
                                <div>
                                    <h3 id="printer-modal-title" class="text-sm font-semibold text-stone-900 dark:text-stone-100">
                                        Printer Struk Thermal
                                    </h3>
                                    <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">
                                        Hubungkan browser ke printer kasir
                                    </p>
                                </div>
                                <button @click="showModal = false" type="button" aria-label="Tutup"
                                        class="text-stone-400 hover:text-stone-700 dark:hover:text-stone-200 p-1.5 rounded-lg hover:bg-stone-100 dark:hover:bg-white/5 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>
                            </div>

                            <div class="p-5 space-y-4">
                                <template x-if="btConnected">
                                    <div class="space-y-4">
                                        <div class="p-3.5 rounded-xl bg-emerald-50/70 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-800/60 flex items-center justify-between">
                                            <div>
                                                <div class="text-xs font-semibold text-stone-900 dark:text-stone-100" x-text="btName || 'Thermal 58mm'"></div>
                                                <div class="text-[11px] text-emerald-700 dark:text-emerald-400 mt-0.5"
                                                     x-text="connectionType === 'serial' ? 'Terhubung via USB Serial' : 'Terhubung via Bluetooth'"></div>
                                            </div>
                                            <span class="px-2 py-0.5 rounded-md text-[10px] font-semibold bg-emerald-100 dark:bg-emerald-900/60 text-emerald-800 dark:text-emerald-300">
                                                Aktif
                                            </span>
                                        </div>

                                        <div class="grid grid-cols-2 gap-2.5">
                                            <button @click="runTestPrint()" :disabled="isLoading" type="button"
                                                    class="px-4 py-2 rounded-lg bg-[#102F15] hover:bg-[#194320] text-white text-xs font-medium transition-colors disabled:opacity-50 cursor-pointer">
                                                <span x-text="isLoading ? 'Mencetak...' : 'Uji Cetak'"></span>
                                            </button>
                                            <button @click="disconnectPrinter()" type="button"
                                                    class="px-4 py-2 rounded-lg border border-rose-200 dark:border-rose-800/60 text-rose-700 dark:text-rose-300 hover:bg-rose-50 dark:hover:bg-rose-950/30 text-xs font-medium transition-colors cursor-pointer">
                                                Putus Koneksi
                                            </button>
                                        </div>
                                    </div>
                                </template>

                                <template x-if="!btConnected">
                                    <div class="space-y-2.5">
                                        <button @click="connectBt()" :disabled="isLoading" type="button"
                                                class="w-full p-3.5 rounded-xl border border-stone-200 dark:border-white/10 hover:border-[#102F15] dark:hover:border-[#D8CBB7] bg-stone-50/70 dark:bg-white/[0.02] text-left flex items-center justify-between transition-colors cursor-pointer disabled:opacity-60">
                                            <div>
                                                <div class="text-xs font-semibold text-stone-900 dark:text-stone-100"
                                                     x-text="isLoading && connectingMode === 'bluetooth' ? 'Menghubungkan Bluetooth...' : 'Bluetooth Wireless'"></div>
                                                <div class="text-[11px] text-stone-500 dark:text-stone-400 mt-0.5">Untuk tablet Android atau laptop</div>
                                            </div>
                                            <svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path></svg>
                                        </button>

                                        <button @click="connectUsb()" :disabled="isLoading" type="button"
                                                class="w-full p-3.5 rounded-xl border border-stone-200 dark:border-white/10 hover:border-[#102F15] dark:hover:border-[#D8CBB7] bg-stone-50/70 dark:bg-white/[0.02] text-left flex items-center justify-between transition-colors cursor-pointer disabled:opacity-60">
                                            <div>
                                                <div class="text-xs font-semibold text-stone-900 dark:text-stone-100"
                                                     x-text="isLoading && connectingMode === 'usb' ? 'Membuka Port USB...' : 'Kabel USB / Serial'"></div>
                                                <div class="text-[11px] text-stone-500 dark:text-stone-400 mt-0.5">Koneksi langsung untuk PC & laptop</div>
                                            </div>
                                            <svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path></svg>
                                        </button>
                                    </div>
                                </template>

                                <p class="text-[11px] text-stone-500 dark:text-stone-400">
                                    Setelah terhubung, struk otomatis tercetak setiap pembayaran selesai.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        {{-- Theme Toggle --}}
        <button @click="toggleTheme()"
                type="button"
                class="p-1.5 rounded-lg text-stone-500 hover:text-stone-900 hover:bg-stone-200/60 dark:text-stone-400 dark:hover:text-stone-100 dark:hover:bg-white/10 transition-colors cursor-pointer"
                title="Ganti Tema"
                aria-label="Ganti Tema">
            <svg x-show="darkMode" style="display: none;" class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                <path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" fill-rule="evenodd" clip-rule="evenodd"></path>
            </svg>
            <svg x-show="!darkMode" class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path>
            </svg>
        </button>
    </div>
</header>
