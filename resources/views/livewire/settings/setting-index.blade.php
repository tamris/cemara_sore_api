<div class="min-h-screen bg-[#F7F7F5] dark:bg-[#0D1110] transition-colors duration-200">
    @include('livewire.includes.sidebar')

    <div class="main-content-layout flex flex-col min-h-screen">
        @include('livewire.includes.header', [
            'title' => 'Pengaturan Toko',
            'subtitle' => 'Identitas outlet, struk thermal, dan loyalty member',
        ])

        <main class="p-4 sm:p-6 space-y-5 flex-1 max-w-[1600px] w-full mx-auto">

            @include('livewire.includes.flash-toast')

            <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">

                {{-- KOLOM KIRI: FORM PENGATURAN --}}
                <div class="xl:col-span-7 2xl:col-span-8">
                    <div class="bg-white dark:bg-[#141A18] rounded-xl border border-stone-200/80 dark:border-white/10 overflow-hidden transition-colors">

                        <div class="px-5 sm:px-6 py-4 border-b border-stone-200/80 dark:border-white/10">
                            <h2 class="text-sm sm:text-base font-semibold text-stone-900 dark:text-white tracking-tight">Identitas Toko & Format Struk</h2>
                            <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">Setiap perubahan langsung terlihat pada pratinjau struk 58mm di samping.</p>
                        </div>

                        <form wire:submit.prevent="update" class="p-5 sm:p-6 space-y-7">

                            {{-- SECTION 1: LOGO STRUK --}}
                            <section class="space-y-4">
                                <div class="flex items-center justify-between gap-4">
                                    <div>
                                        <h3 class="text-xs font-semibold text-stone-900 dark:text-white uppercase tracking-wider">Logo Struk</h3>
                                        <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">Logo monokrom untuk dicetak di bagian atas struk thermal</p>
                                    </div>
                                    <label class="inline-flex items-center gap-2 cursor-pointer shrink-0" title="Aktifkan/Nonaktifkan cetak logo pada struk">
                                        <span class="text-xs font-medium text-stone-600 dark:text-stone-300 hidden sm:inline">Cetak Logo</span>
                                        <div class="relative inline-flex items-center">
                                            <input type="checkbox" wire:model.live="show_logo_receipt" class="sr-only peer">
                                            <div class="w-11 h-6 bg-stone-300 peer-focus:outline-none rounded-full peer dark:bg-white/20 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white dark:peer-checked:after:bg-[#0D1A0F] after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#102F15] dark:peer-checked:bg-[#D8CBB7]"></div>
                                        </div>
                                    </label>
                                </div>

                                <div class="p-4 rounded-xl border border-stone-200/80 dark:border-white/10 bg-stone-50/60 dark:bg-white/[0.02]">
                                    <div class="flex flex-col sm:flex-row items-center gap-4">
                                        {{-- Thumbnail --}}
                                        <div class="relative w-24 h-24 rounded-xl border border-dashed border-stone-300 dark:border-white/15 bg-white dark:bg-[#1B2220] flex items-center justify-center p-2 overflow-hidden shrink-0">
                                            @if ($new_logo)
                                                <img src="{{ $new_logo->temporaryUrl() }}" alt="Preview Logo Baru" class="w-full h-full object-contain filter grayscale contrast-150">
                                                <span class="absolute top-1 right-1 bg-[#102F15] text-white text-[9px] font-semibold px-1.5 py-0.5 rounded">Baru</span>
                                            @elseif ($shop_logo)
                                                <img src="{{ asset('storage/' . $shop_logo) }}" alt="Logo Saat Ini" class="w-full h-full object-contain filter grayscale contrast-150">
                                            @else
                                                <div class="text-center text-stone-400 dark:text-stone-500">
                                                    <svg class="w-7 h-7 mx-auto stroke-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                    </svg>
                                                    <span class="text-[10px] block mt-1 font-medium">Kosong</span>
                                                </div>
                                            @endif

                                            <div wire:loading wire:target="new_logo" class="absolute inset-0 bg-stone-950/70 flex flex-col items-center justify-center text-white text-[11px] font-medium">
                                                <svg class="animate-spin w-5 h-5 text-white mb-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                </svg>
                                                <span>Mengunggah</span>
                                            </div>
                                        </div>

                                        {{-- Upload Controls --}}
                                        <div class="flex-1 w-full space-y-2.5 text-center sm:text-left">
                                            <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2">
                                                <label for="shop_logo_input"
                                                    class="cursor-pointer inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-[#102F15] hover:bg-[#194320] dark:bg-[#D8CBB7] dark:hover:bg-white text-white dark:text-[#0D1A0F] text-xs font-semibold transition-colors">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                                    </svg>
                                                    <span>{{ ($shop_logo || $new_logo) ? 'Ganti Logo' : 'Upload Logo' }}</span>
                                                </label>
                                                <input id="shop_logo_input" type="file" wire:model="new_logo" accept="image/*" class="sr-only"
                                                    wire:key="logo-input-{{ $new_logo ? 'selected' : ($shop_logo ? 'has-logo' : 'empty') }}">

                                                @if ($new_logo)
                                                    <button type="button" wire:click="cancelNewLogo"
                                                        class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-transparent text-stone-700 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-white/5 text-xs font-medium transition-colors cursor-pointer">
                                                        Batal
                                                    </button>
                                                @elseif ($shop_logo)
                                                    <button type="button" onclick="confirmRemoveLogo()"
                                                        class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg border border-rose-200 dark:border-rose-500/30 bg-white dark:bg-transparent text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-500/10 text-xs font-medium transition-colors cursor-pointer">
                                                        Hapus Logo
                                                    </button>
                                                @endif
                                            </div>

                                            <p class="text-[11px] text-stone-500 dark:text-stone-400 leading-relaxed">
                                                Format PNG, JPG, atau WebP (maks. 5MB). Gunakan logo berlatar transparan atau putih dengan kontras tegas agar hasil cetak thermal tajam.
                                            </p>

                                            @error('new_logo')
                                                <span class="text-rose-600 dark:text-rose-400 text-xs font-medium block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </section>

                            {{-- SECTION 2: INFORMASI OUTLET --}}
                            <section class="space-y-4 pt-6 border-t border-stone-100 dark:border-white/[0.06]">
                                <div>
                                    <h3 class="text-xs font-semibold text-stone-900 dark:text-white uppercase tracking-wider">Informasi Outlet</h3>
                                    <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">Nama, kontak, dan alamat yang tampil di struk & halaman publik</p>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">
                                            Nama Cafe / Outlet <span class="text-rose-500">*</span>
                                        </label>
                                        <input type="text" wire:model.live="shop_name"
                                            class="w-full px-3.5 py-2 text-sm border border-stone-200 dark:border-white/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#102F15]/20 focus:border-[#102F15] dark:focus:border-[#D8CBB7] bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white placeholder-stone-400 transition-colors"
                                            placeholder="Contoh: Cemara Sore">
                                        @error('shop_name') <span class="text-rose-600 dark:text-rose-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                                    </div>

                                    <div>
                                        <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">
                                            Nomor WhatsApp / Telepon
                                        </label>
                                        <input type="text" wire:model.live="phone"
                                            class="w-full px-3.5 py-2 text-sm border border-stone-200 dark:border-white/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#102F15]/20 focus:border-[#102F15] dark:focus:border-[#D8CBB7] bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white placeholder-stone-400 transition-colors"
                                            placeholder="Contoh: 0812-3456-7890">
                                        @error('phone') <span class="text-rose-600 dark:text-rose-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="sm:col-span-2">
                                        <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">
                                            Alamat Outlet
                                        </label>
                                        <textarea wire:model.live="address" rows="2"
                                            class="w-full px-3.5 py-2 text-sm border border-stone-200 dark:border-white/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#102F15]/20 focus:border-[#102F15] dark:focus:border-[#D8CBB7] bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white placeholder-stone-400 transition-colors"
                                            placeholder="Jl. Cemara No. 12, Tegal"></textarea>
                                        @error('address') <span class="text-rose-600 dark:text-rose-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </section>

                            {{-- SECTION 3: WIFI & FOOTER STRUK --}}
                            <section class="space-y-4 pt-6 border-t border-stone-100 dark:border-white/[0.06]">
                                <div>
                                    <h3 class="text-xs font-semibold text-stone-900 dark:text-white uppercase tracking-wider">WiFi & Pesan Bawah Struk</h3>
                                    <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">Dicetak di bagian bawah setiap struk pelanggan</p>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Nama WiFi (SSID)</label>
                                        <input type="text" wire:model.live="wifi_name"
                                            class="w-full px-3.5 py-2 text-sm border border-stone-200 dark:border-white/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#102F15]/20 focus:border-[#102F15] dark:focus:border-[#D8CBB7] bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white placeholder-stone-400 transition-colors"
                                            placeholder="Contoh: CemaraSore_WiFi">
                                        @error('wifi_name') <span class="text-rose-600 dark:text-rose-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                                    </div>

                                    <div>
                                        <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Password WiFi</label>
                                        <input type="text" wire:model.live="wifi_password"
                                            class="w-full px-3.5 py-2 text-sm border border-stone-200 dark:border-white/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#102F15]/20 focus:border-[#102F15] dark:focus:border-[#D8CBB7] bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white placeholder-stone-400 transition-colors"
                                            placeholder="Contoh: cemarasore2026">
                                        @error('wifi_password') <span class="text-rose-600 dark:text-rose-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="sm:col-span-2">
                                        <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Pesan Footer Struk</label>
                                        <input type="text" wire:model.live="receipt_footer"
                                            class="w-full px-3.5 py-2 text-sm border border-stone-200 dark:border-white/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#102F15]/20 focus:border-[#102F15] dark:focus:border-[#D8CBB7] bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white placeholder-stone-400 transition-colors"
                                            placeholder="Contoh: Terima kasih telah singgah di Cemara Sore.">
                                        @error('receipt_footer') <span class="text-rose-600 dark:text-rose-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </section>

                            {{-- SECTION 4: OTOMATISASI CETAK --}}
                            <section class="space-y-4 pt-6 border-t border-stone-100 dark:border-white/[0.06]">
                                <div>
                                    <h3 class="text-xs font-semibold text-stone-900 dark:text-white uppercase tracking-wider">Otomatisasi Cetak</h3>
                                    <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">Langsung cetak struk atau tiket dapur setelah pembayaran selesai di kasir</p>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                                    <div class="p-4 rounded-xl border border-stone-200/80 dark:border-white/10 bg-stone-50/60 dark:bg-white/[0.02] flex items-center justify-between gap-3">
                                        <div>
                                            <span class="block text-xs font-semibold text-stone-900 dark:text-white">Struk Pelanggan</span>
                                            <span class="text-[11px] text-stone-500 dark:text-stone-400">Otomatis cetak bukti bayar</span>
                                        </div>
                                        <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                            <input type="checkbox" wire:model.live="auto_print_receipt" class="sr-only peer">
                                            <div class="w-11 h-6 bg-stone-300 peer-focus:outline-none rounded-full peer dark:bg-white/20 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white dark:peer-checked:after:bg-[#0D1A0F] after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#102F15] dark:peer-checked:bg-[#D8CBB7]"></div>
                                        </label>
                                    </div>

                                    <div class="p-4 rounded-xl border border-stone-200/80 dark:border-white/10 bg-stone-50/60 dark:bg-white/[0.02] flex items-center justify-between gap-3">
                                        <div>
                                            <span class="block text-xs font-semibold text-stone-900 dark:text-white">Tiket Barista &amp; Dapur</span>
                                            <span class="text-[11px] text-stone-500 dark:text-stone-400">Otomatis pisah cetak minuman &amp; makanan</span>
                                        </div>
                                        <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                            <input type="checkbox" wire:model.live="auto_print_kitchen" class="sr-only peer">
                                            <div class="w-11 h-6 bg-stone-300 peer-focus:outline-none rounded-full peer dark:bg-white/20 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white dark:peer-checked:after:bg-[#0D1A0F] after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#102F15] dark:peer-checked:bg-[#D8CBB7]"></div>
                                        </label>
                                    </div>
                                </div>

                                {{-- PERANGKAT & ROUTING 3 PRINTER (KASIR, BARISTA, DAPUR) --}}
                                <div class="space-y-2.5 pt-2">
                                    <div>
                                        <span class="block text-xs font-semibold text-stone-900 dark:text-white">Perangkat &amp; Routing Printer (Hingga 3 Printer)</span>
                                        <span class="text-[11px] text-stone-500 dark:text-stone-400">Atur apakah Barista &amp; Dapur ikut printer kasir (1 printer) atau cetak langsung ke printer LAN/WiFi masing-masing.</span>
                                    </div>

                                    <div class="space-y-2.5">
                                        {{-- Slot 1: Printer Kasir --}}
                                        <div class="p-3.5 rounded-xl border border-stone-200/80 dark:border-white/10 bg-stone-50/60 dark:bg-white/[0.02] space-y-2.5">
                                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                                <div>
                                                    <span class="text-xs font-semibold text-stone-900 dark:text-white">1. Printer Kasir (Struk Customer)</span>
                                                    <span class="block text-[11px] text-stone-500 dark:text-stone-400">Default via Bluetooth / RawBT / Browser Print</span>
                                                </div>
                                                <select wire:model.live="printer_cashier_mode"
                                                    class="px-3 py-1.5 text-xs font-medium rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white cursor-pointer">
                                                    <option value="browser">Bluetooth / RawBT / Browser</option>
                                                    <option value="lan">Printer LAN / WiFi (IP:9100)</option>
                                                </select>
                                            </div>
                                            @if($printer_cashier_mode === 'lan')
                                                <div class="flex flex-wrap items-center gap-2 pt-1">
                                                    <input type="text" wire:model="printer_cashier_ip" placeholder="IP Printer (misal: 192.168.1.200)"
                                                        class="flex-1 min-w-[160px] px-3 py-1.5 text-xs font-mono rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white">
                                                    <input type="number" wire:model="printer_cashier_port" placeholder="9100"
                                                        class="w-20 px-2.5 py-1.5 text-xs font-mono text-center rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white">
                                                    <button type="button" wire:click="testLanPrinter('cashier')"
                                                        class="px-3 py-1.5 rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] hover:bg-stone-100 dark:hover:bg-white/10 text-xs font-semibold text-stone-700 dark:text-stone-200 cursor-pointer">
                                                        Tes Cetak
                                                    </button>
                                                </div>
                                            @endif
                                        </div>

                                        {{-- Slot 2: Printer Barista (Minuman) --}}
                                        <div class="p-3.5 rounded-xl border border-stone-200/80 dark:border-white/10 bg-stone-50/60 dark:bg-white/[0.02] space-y-2.5">
                                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                                <div>
                                                    <span class="text-xs font-semibold text-stone-900 dark:text-white">2. Printer Barista (Minuman)</span>
                                                    <span class="block text-[11px] text-stone-500 dark:text-stone-400">Mencetak item dari kategori bertag Barista</span>
                                                </div>
                                                <select wire:model.live="printer_bar_mode"
                                                    class="px-3 py-1.5 text-xs font-medium rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white cursor-pointer">
                                                    <option value="follow_cashier">Ikut Printer Kasir (1 Printer)</option>
                                                    <option value="lan">Printer LAN / WiFi Terpisah</option>
                                                    <option value="disabled">Nonaktif</option>
                                                </select>
                                            </div>
                                            @if($printer_bar_mode === 'lan')
                                                <div class="flex flex-wrap items-center gap-2 pt-1">
                                                    <input type="text" wire:model="printer_bar_ip" placeholder="IP Printer Barista (misal: 192.168.1.201)"
                                                        class="flex-1 min-w-[160px] px-3 py-1.5 text-xs font-mono rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white">
                                                    <input type="number" wire:model="printer_bar_port" placeholder="9100"
                                                        class="w-20 px-2.5 py-1.5 text-xs font-mono text-center rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white">
                                                    <button type="button" wire:click="testLanPrinter('bar')"
                                                        class="px-3 py-1.5 rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] hover:bg-stone-100 dark:hover:bg-white/10 text-xs font-semibold text-stone-700 dark:text-stone-200 cursor-pointer">
                                                        Tes Cetak
                                                    </button>
                                                </div>
                                            @endif
                                        </div>

                                        {{-- Slot 3: Printer Dapur (Makanan) --}}
                                        <div class="p-3.5 rounded-xl border border-stone-200/80 dark:border-white/10 bg-stone-50/60 dark:bg-white/[0.02] space-y-2.5">
                                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                                <div>
                                                    <span class="text-xs font-semibold text-stone-900 dark:text-white">3. Printer Dapur (Makanan)</span>
                                                    <span class="block text-[11px] text-stone-500 dark:text-stone-400">Mencetak item dari kategori bertag Dapur</span>
                                                </div>
                                                <select wire:model.live="printer_kitchen_mode"
                                                    class="px-3 py-1.5 text-xs font-medium rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white cursor-pointer">
                                                    <option value="follow_cashier">Ikut Printer Kasir (1 Printer)</option>
                                                    <option value="lan">Printer LAN / WiFi Terpisah</option>
                                                    <option value="disabled">Nonaktif</option>
                                                </select>
                                            </div>
                                            @if($printer_kitchen_mode === 'lan')
                                                <div class="flex flex-wrap items-center gap-2 pt-1">
                                                    <input type="text" wire:model="printer_kitchen_ip" placeholder="IP Printer Dapur (misal: 192.168.1.202)"
                                                        class="flex-1 min-w-[160px] px-3 py-1.5 text-xs font-mono rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white">
                                                    <input type="number" wire:model="printer_kitchen_port" placeholder="9100"
                                                        class="w-20 px-2.5 py-1.5 text-xs font-mono text-center rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white">
                                                    <button type="button" wire:click="testLanPrinter('kitchen')"
                                                        class="px-3 py-1.5 rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] hover:bg-stone-100 dark:hover:bg-white/10 text-xs font-semibold text-stone-700 dark:text-stone-200 cursor-pointer">
                                                        Tes Cetak
                                                    </button>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </section>

                            {{-- SECTION 5: PAJAK (TAX) --}}
                            @php
                                $previewRate = max(0, min(100, is_numeric($tax_rate) ? (float) $tax_rate : 0));
                                $previewTaxLabel = trim((string) $tax_name) ?: 'PB1';
                                $previewRateFmt = \App\Services\TaxService::formatRate($previewRate);
                            @endphp
                            <section class="space-y-4 pt-6 border-t border-stone-100 dark:border-white/[0.06]">
                                <div class="flex items-center justify-between gap-4">
                                    <div>
                                        <h3 class="text-xs font-semibold text-stone-900 dark:text-white uppercase tracking-wider">Pajak (Tax)</h3>
                                        <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">Otomatis diterapkan di Kasir POS sesuai tarif dan mode yang dipilih</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                        <input type="checkbox" wire:model.live="tax_enabled" class="sr-only peer">
                                        <div class="w-11 h-6 bg-stone-300 peer-focus:outline-none rounded-full peer dark:bg-white/20 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white dark:peer-checked:after:bg-[#0D1A0F] after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#102F15] dark:peer-checked:bg-[#D8CBB7]"></div>
                                    </label>
                                </div>

                                <div class="space-y-4 p-4 rounded-xl border border-stone-200/80 dark:border-white/10 bg-stone-50/60 dark:bg-white/[0.02] transition-opacity {{ $tax_enabled ? '' : 'opacity-60' }}">
                                    {{-- Nama Pajak & Tarif % --}}
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                                        <div>
                                            <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Label Pajak</label>
                                            <input type="text" wire:model.live="tax_name" maxlength="50"
                                                class="w-full px-3 py-2 text-xs sm:text-sm font-medium border border-stone-200 dark:border-white/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#102F15]/20 focus:border-[#102F15] dark:focus:border-[#D8CBB7] bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white placeholder-stone-400"
                                                placeholder="PB1 / PPN / Pajak Restoran">
                                            @error('tax_name') <span class="text-rose-600 dark:text-rose-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                                        </div>

                                        <div>
                                            <div class="flex items-center justify-between mb-1.5">
                                                <label class="block text-xs font-medium text-stone-700 dark:text-stone-300">Tarif Pajak (%)</label>
                                                <div class="flex items-center gap-1">
                                                    @foreach ([5, 10, 11] as $preset)
                                                        <button type="button" wire:click="setTaxRatePreset({{ $preset }})"
                                                            class="px-1.5 py-0.5 rounded text-[10px] font-semibold tabular-nums transition-colors cursor-pointer {{ (float)$tax_rate === (float)$preset
                                                                ? 'bg-[#102F15] text-white dark:bg-[#D8CBB7] dark:text-[#0D1A0F]'
                                                                : 'bg-stone-200/70 dark:bg-white/10 text-stone-600 dark:text-stone-300 hover:bg-stone-300/70 dark:hover:bg-white/15' }}">
                                                            {{ $preset }}%
                                                        </button>
                                                    @endforeach
                                                </div>
                                            </div>
                                            <div class="relative">
                                                <input type="number" wire:model.live="tax_rate" min="0" max="100" step="0.5"
                                                    class="w-full pl-3 pr-9 py-2 text-xs sm:text-sm font-semibold tabular-nums border border-stone-200 dark:border-white/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#102F15]/20 focus:border-[#102F15] dark:focus:border-[#D8CBB7] bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white"
                                                    placeholder="10">
                                                <span class="absolute inset-y-0 right-0 flex items-center pr-3 text-xs font-semibold text-stone-400 pointer-events-none">%</span>
                                            </div>
                                            @error('tax_rate') <span class="text-rose-600 dark:text-rose-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                                        </div>
                                    </div>

                                    {{-- Mode Perhitungan: Exclude vs Include --}}
                                    <div>
                                        <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-2">Mode Perhitungan Pajak</label>
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                            <button type="button" wire:click="setTaxMode('exclude')"
                                                class="p-3 rounded-xl border text-left transition-colors cursor-pointer {{ $tax_mode === 'exclude'
                                                    ? 'border-[#102F15] dark:border-[#D8CBB7] bg-[#102F15]/[0.05] dark:bg-[#D8CBB7]/10'
                                                    : 'border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] hover:border-stone-300 dark:hover:border-white/20' }}">
                                                <div class="flex items-center justify-between gap-2">
                                                    <span class="text-xs font-semibold text-stone-900 dark:text-white">Tambah di Checkout</span>
                                                    <span class="text-[10px] font-semibold px-1.5 py-0.5 rounded {{ $tax_mode === 'exclude' ? 'bg-[#102F15] text-white dark:bg-[#D8CBB7] dark:text-[#0D1A0F]' : 'bg-stone-100 dark:bg-white/10 text-stone-500 dark:text-stone-400' }}">Exclude</span>
                                                </div>
                                                <p class="text-[11px] text-stone-500 dark:text-stone-400 mt-1 leading-relaxed">
                                                    Harga menu tetap dasar, pajak ditambahkan saat bayar.
                                                </p>
                                            </button>

                                            <button type="button" wire:click="setTaxMode('include')"
                                                class="p-3 rounded-xl border text-left transition-colors cursor-pointer {{ $tax_mode === 'include'
                                                    ? 'border-[#102F15] dark:border-[#D8CBB7] bg-[#102F15]/[0.05] dark:bg-[#D8CBB7]/10'
                                                    : 'border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] hover:border-stone-300 dark:hover:border-white/20' }}">
                                                <div class="flex items-center justify-between gap-2">
                                                    <span class="text-xs font-semibold text-stone-900 dark:text-white">Langsung ke Harga Produk</span>
                                                    <span class="text-[10px] font-semibold px-1.5 py-0.5 rounded {{ $tax_mode === 'include' ? 'bg-[#102F15] text-white dark:bg-[#D8CBB7] dark:text-[#0D1A0F]' : 'bg-stone-100 dark:bg-white/10 text-stone-500 dark:text-stone-400' }}">Include</span>
                                                </div>
                                                <p class="text-[11px] text-stone-500 dark:text-stone-400 mt-1 leading-relaxed">
                                                    Harga di POS &amp; Buku Menu otomatis naik (bulat ke atas Rp 500), harga dasar tetap aman.
                                                </p>
                                            </button>
                                        </div>
                                    </div>

                                    {{-- Toggle Tampilkan Pajak di Struk --}}
                                    <div class="pt-3 border-t border-stone-200/70 dark:border-white/10 flex items-center justify-between gap-3">
                                        <div>
                                            <span class="block text-xs font-semibold text-stone-900 dark:text-white">Tampilkan Pajak di Struk</span>
                                            <span class="text-[11px] text-stone-500 dark:text-stone-400">Cetak rincian {{ $previewTaxLabel }} ({{ $previewRateFmt }}%) di struk pelanggan. Jika dimatikan, pajak tetap tercatat di laporan.</span>
                                        </div>
                                        <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                            <input type="checkbox" wire:model.live="show_tax_receipt" class="sr-only peer">
                                            <div class="w-11 h-6 bg-stone-300 peer-focus:outline-none rounded-full peer dark:bg-white/20 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white dark:peer-checked:after:bg-[#0D1A0F] after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#102F15] dark:peer-checked:bg-[#D8CBB7]"></div>
                                        </label>
                                    </div>
                                </div>
                            </section>

                            {{-- SECTION 6: LOYALTY & SPIN WHEEL MEMBER --}}
                            <section class="space-y-4 pt-6 border-t border-stone-100 dark:border-white/[0.06]">
                                <div class="flex items-center justify-between gap-4">
                                    <div>
                                        <h3 class="text-xs font-semibold text-stone-900 dark:text-white uppercase tracking-wider">Loyalty & Spin Wheel Member</h3>
                                        <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">1 poin flat per transaksi eligible, dikumpulkan untuk putar Spin Wheel berhadiah voucher digital</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                        <input type="checkbox" wire:model.live="point_enabled" class="sr-only peer">
                                        <div class="w-11 h-6 bg-stone-300 peer-focus:outline-none rounded-full peer dark:bg-white/20 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white dark:peer-checked:after:bg-[#0D1A0F] after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#102F15] dark:peer-checked:bg-[#D8CBB7]"></div>
                                    </label>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 p-4 rounded-xl border border-stone-200/80 dark:border-white/10 bg-stone-50/60 dark:bg-white/[0.02]">
                                    {{-- Minimal Belanja (1 Poin Flat) --}}
                                    <div x-data="{
                                        raw: @entangle('point_spend_per_point').live,
                                        display: '',
                                        format(val) {
                                            let clean = String(val ?? '').replace(/\D/g, '');
                                            this.display = clean ? new Intl.NumberFormat('id-ID').format(clean) : '';
                                            this.raw = clean ? parseInt(clean, 10) : 0;
                                        },
                                        init() {
                                            this.display = this.raw ? new Intl.NumberFormat('id-ID').format(this.raw) : '';
                                            this.$watch('raw', (v) => {
                                                let clean = String(v ?? '').replace(/\D/g, '');
                                                let fmt = clean ? new Intl.NumberFormat('id-ID').format(clean) : '';
                                                if (this.display !== fmt) this.display = fmt;
                                            });
                                        }
                                    }">
                                        <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Minimal Belanja (1 Poin)</label>
                                        <div class="relative">
                                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-xs font-semibold text-stone-400 pointer-events-none">Rp</span>
                                            <input type="text" inputmode="numeric" x-model="display" @input="format($event.target.value)"
                                                class="w-full pl-9 pr-3 py-2 text-xs sm:text-sm font-semibold tabular-nums border border-stone-200 dark:border-white/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#102F15]/20 focus:border-[#102F15] dark:focus:border-[#D8CBB7] bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white"
                                                placeholder="25.000">
                                        </div>
                                        <span class="text-[11px] text-stone-500 dark:text-stone-400 mt-1 block tabular-nums">Belanja ≥ Rp {{ number_format($point_spend_per_point ?: 25000, 0, ',', '.') }} = 1 poin</span>
                                    </div>

                                    {{-- Biaya Putar Spin Wheel --}}
                                    <div>
                                        <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Biaya 1x Spin Wheel</label>
                                        <div class="relative">
                                            <input type="number" wire:model.live="spin_cost_points" min="1" step="1"
                                                class="w-full pl-3 pr-12 py-2 text-xs sm:text-sm font-semibold tabular-nums border border-stone-200 dark:border-white/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#102F15]/20 focus:border-[#102F15] dark:focus:border-[#D8CBB7] bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white"
                                                placeholder="10">
                                            <span class="absolute inset-y-0 right-0 flex items-center pr-3 text-xs font-medium text-stone-400 pointer-events-none">poin</span>
                                        </div>
                                        <span class="text-[11px] text-stone-500 dark:text-stone-400 mt-1 block tabular-nums">{{ $spin_cost_points ?: 10 }} poin = 1x putar (100% hadiah)</span>
                                    </div>

                                    {{-- Masa Berlaku Voucher --}}
                                    <div>
                                        <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Masa Berlaku Voucher</label>
                                        <div class="relative">
                                            <input type="number" wire:model.live="voucher_expiry_days" min="1" step="1"
                                                class="w-full pl-3 pr-12 py-2 text-xs sm:text-sm font-semibold tabular-nums border border-stone-200 dark:border-white/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#102F15]/20 focus:border-[#102F15] dark:focus:border-[#D8CBB7] bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white"
                                                placeholder="14">
                                            <span class="absolute inset-y-0 right-0 flex items-center pr-3 text-xs font-medium text-stone-400 pointer-events-none">hari</span>
                                        </div>
                                        <span class="text-[11px] text-stone-500 dark:text-stone-400 mt-1 block tabular-nums">Berlaku {{ $voucher_expiry_days ?: 14 }} hari sejak spin</span>
                                    </div>
                                </div>

                                {{-- Kelola Hadiah Spin Wheel --}}
                                <div class="p-4 rounded-xl border border-stone-200/80 dark:border-white/10 bg-stone-50/60 dark:bg-white/[0.02] space-y-3">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <div>
                                            <span class="block text-xs font-semibold text-stone-900 dark:text-white">Daftar Hadiah Spin Wheel</span>
                                            <span class="text-[11px] text-stone-500 dark:text-stone-400">Semua slot berhadiah (tanpa zonk). Peluang dihitung otomatis dari bobot hadiah aktif.</span>
                                        </div>
                                        <button type="button" wire:click="openPrizeModal"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#102F15] hover:bg-[#194320] dark:bg-[#D8CBB7] dark:hover:bg-white text-white dark:text-[#0D1A0F] text-xs font-semibold transition-colors cursor-pointer">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                            <span>Tambah Hadiah</span>
                                        </button>
                                    </div>

                                    <div class="divide-y divide-stone-200/70 dark:divide-white/[0.06] rounded-lg border border-stone-200/80 dark:border-white/10 bg-white dark:bg-[#141A18] overflow-hidden">
                                        @forelse($spinPrizes as $prize)
                                            @php
                                                $chancePct = ($prize->is_active && $totalActiveWeight > 0)
                                                    ? round(($prize->weight / $totalActiveWeight) * 100, 1)
                                                    : 0;
                                            @endphp
                                            <div class="px-3.5 py-2.5 flex items-center justify-between gap-3 {{ $prize->is_active ? '' : 'opacity-50' }}">
                                                <div class="flex items-center gap-2.5 min-w-0">
                                                    <span class="w-3 h-3 rounded-full shrink-0 border border-black/15" style="background-color: {{ $prize->color }}"></span>
                                                    <div class="min-w-0">
                                                        <div class="text-xs font-semibold text-stone-900 dark:text-white truncate">{{ $prize->name }}</div>
                                                        <div class="text-[11px] text-stone-500 dark:text-stone-400 truncate">
                                                            {{ $prize->type_label }} · {{ $prize->benefit_summary }}
                                                            @if($prize->stock !== null)
                                                                · <span class="{{ $prize->stock === 0 ? 'text-rose-600 dark:text-rose-400 font-semibold' : '' }}">Sisa {{ $prize->stock }}</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="flex items-center gap-2 shrink-0">
                                                    <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold tabular-nums bg-stone-100 dark:bg-white/10 text-stone-700 dark:text-stone-200" title="Bobot: {{ $prize->weight }}">
                                                        {{ $prize->is_active ? number_format($chancePct, 1, ',', '.') . '%' : 'Nonaktif' }}
                                                    </span>

                                                    <button type="button" wire:click="togglePrizeActive({{ $prize->id }})"
                                                        title="{{ $prize->is_active ? 'Nonaktifkan hadiah' : 'Aktifkan hadiah' }}"
                                                        class="p-1.5 rounded-lg border border-stone-200 dark:border-white/10 text-stone-500 hover:text-stone-900 dark:text-stone-400 dark:hover:text-white hover:bg-stone-100 dark:hover:bg-white/10 transition-colors cursor-pointer">
                                                        @if($prize->is_active)
                                                            <svg class="w-3.5 h-3.5 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                                        @else
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                                                        @endif
                                                    </button>

                                                    <button type="button" wire:click="openPrizeModal({{ $prize->id }})" title="Edit hadiah"
                                                        class="p-1.5 rounded-lg border border-stone-200 dark:border-white/10 text-stone-500 hover:text-stone-900 dark:text-stone-400 dark:hover:text-white hover:bg-stone-100 dark:hover:bg-white/10 transition-colors cursor-pointer">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487z"/></svg>
                                                    </button>

                                                    <button type="button" onclick="confirmDeletePrize({{ $prize->id }}, @js($prize->name))" title="Hapus hadiah"
                                                        class="p-1.5 rounded-lg border border-stone-200 dark:border-white/10 text-stone-500 hover:text-rose-600 dark:text-stone-400 dark:hover:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-500/10 transition-colors cursor-pointer">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                                    </button>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="px-4 py-6 text-center text-xs text-stone-400">
                                                Belum ada hadiah Spin Wheel. Klik "Tambah Hadiah" untuk memulai.
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                            </section>

                            {{-- SECTION 6: PAYMENT GATEWAY MIDTRANS (Disembunyikan sementara) --}}
                            @if (false)
                            <section class="space-y-4 pt-6 border-t border-stone-100 dark:border-white/[0.06]">
                                <div class="flex items-center justify-between gap-4">
                                    <div>
                                        <h3 class="text-xs font-semibold text-stone-900 dark:text-white uppercase tracking-wider">Payment Gateway (Midtrans)</h3>
                                        <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">Koneksi pembayaran QRIS & Self-Order dari konfigurasi server</p>
                                    </div>
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[11px] font-semibold shrink-0 {{ $midtransIsProduction ? 'bg-emerald-50 dark:bg-emerald-500/15 text-emerald-700 dark:text-emerald-300' : 'bg-amber-50 dark:bg-amber-500/15 text-amber-700 dark:text-amber-300' }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $midtransIsProduction ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                                        {{ $midtransIsProduction ? 'Production' : 'Sandbox' }}
                                    </span>
                                </div>

                                <div class="p-4 rounded-xl border border-stone-200/80 dark:border-white/10 bg-stone-50/60 dark:bg-white/[0.02] space-y-3.5 text-xs">
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div>
                                            <span class="text-stone-400 dark:text-stone-500 text-[10px] uppercase font-semibold tracking-wider block">Merchant ID</span>
                                            <span class="font-mono font-semibold text-stone-800 dark:text-stone-200 mt-0.5 block">{{ $midtransMerchantId ?: '(Belum diatur)' }}</span>
                                        </div>
                                        <div>
                                            <span class="text-stone-400 dark:text-stone-500 text-[10px] uppercase font-semibold tracking-wider block">Client Key</span>
                                            <span class="font-mono text-stone-800 dark:text-stone-200 mt-0.5 block">{{ $midtransClientKey ? substr($midtransClientKey, 0, 12) . '...' : '(Belum diatur)' }}</span>
                                        </div>
                                    </div>

                                    <div class="pt-3 border-t border-stone-200/70 dark:border-white/[0.06]" x-data="{ copied: false }">
                                        <label for="midtransWebhookInput" class="text-stone-600 dark:text-stone-400 text-[11px] block mb-1.5">
                                            URL Webhook Notification <span class="text-stone-400 dark:text-stone-500">(Midtrans Dashboard &rarr; Settings &rarr; Configuration)</span>
                                        </label>
                                        <div class="flex items-center gap-2">
                                            <input type="text" readonly value="{{ url('/api/midtrans/notification') }}" id="midtransWebhookInput"
                                                class="w-full bg-white dark:bg-[#1B2220] border border-stone-200 dark:border-white/10 rounded-lg px-3 py-1.5 font-mono text-[11px] text-stone-700 dark:text-stone-300 select-all">
                                            <button type="button"
                                                @click="navigator.clipboard.writeText(document.getElementById('midtransWebhookInput').value); copied = true; setTimeout(() => copied = false, 2000)"
                                                class="px-3 py-1.5 rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] hover:bg-stone-100 dark:hover:bg-white/10 text-stone-800 dark:text-stone-200 font-semibold text-xs shrink-0 transition-colors cursor-pointer">
                                                <span x-text="copied ? 'Tersalin!' : 'Salin'"></span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </section>
                            @endif

                            {{-- Submit CTA --}}
                            <div class="pt-5 border-t border-stone-100 dark:border-white/[0.06] flex justify-end">
                                <button type="submit"
                                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-lg bg-[#102F15] hover:bg-[#194320] dark:bg-[#D8CBB7] dark:hover:bg-white text-white dark:text-[#0D1A0F] font-semibold text-xs sm:text-sm transition-colors cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span>Simpan Pengaturan</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- KOLOM KANAN: LIVE PREVIEW STRUK --}}
                <div class="xl:col-span-5 2xl:col-span-4">
                    <div class="xl:sticky xl:top-20 bg-white dark:bg-[#141A18] rounded-xl border border-stone-200/80 dark:border-white/10 overflow-hidden transition-colors">
                        <div class="px-5 py-3.5 border-b border-stone-200/80 dark:border-white/10 flex items-center justify-between">
                            <h3 class="text-xs font-semibold text-stone-900 dark:text-white uppercase tracking-wider">Pratinjau Struk</h3>
                            <span class="text-[11px] bg-stone-100 dark:bg-white/[0.07] text-stone-600 dark:text-stone-300 font-medium px-2 py-0.5 rounded-md">
                                Thermal 58mm
                            </span>
                        </div>

                        <div class="p-5 sm:p-6 bg-[#F2F2EF] dark:bg-[#0D1110] flex justify-center">
                            <div class="receipt-paper w-full max-w-[252px] bg-white shadow-sm rounded-sm px-3.5 py-4 text-stone-950 font-mono select-none border border-stone-200"
                                 style="font-family: 'Consolas', 'Courier Prime', 'Lucida Console', monospace !important;">

                                <style>
                                    .receipt-paper * {
                                        font-family: 'Consolas', 'Courier Prime', 'Lucida Console', monospace !important;
                                        color: #000 !important;
                                        line-height: 1.38;
                                    }
                                    .receipt-paper .divider {
                                        border-bottom: 1px dashed #000;
                                        margin: 7px 0;
                                        width: 100%;
                                    }
                                </style>

                                {{-- 1. HEADER CAFE & LOGO --}}
                                <div class="text-center mb-1.5">
                                    @if ($new_logo || $shop_logo)
                                        <div class="flex justify-center mb-1.5" x-show="$wire.show_logo_receipt">
                                            @if ($new_logo)
                                                <img src="{{ $new_logo->temporaryUrl() }}" alt="Logo Cafe" class="max-h-10 max-w-[130px] object-contain filter grayscale contrast-150">
                                            @elseif ($shop_logo)
                                                <img src="{{ asset('storage/' . $shop_logo) }}" alt="Logo Cafe" class="max-h-10 max-w-[130px] object-contain filter grayscale contrast-150">
                                            @endif
                                        </div>
                                    @endif

                                    <div class="text-[12.5px] font-normal uppercase tracking-wide" x-text="($wire.shop_name || '').trim() || 'CEMARA SORE'">
                                        {{ $shop_name ?: 'CEMARA SORE' }}
                                    </div>
                                    <div class="text-[9.5px] leading-tight mt-0.5"
                                         x-show="($wire.address || '').trim() !== ''"
                                         x-text="$wire.address">{{ $address }}</div>
                                    <div class="text-[9.5px] leading-tight mt-0.5"
                                         x-show="($wire.phone || '').trim() !== ''"
                                         x-text="'Telp: ' + $wire.phone">@if(!empty($phone))Telp: {{ $phone }}@endif</div>
                                </div>

                                <div class="divider"></div>

                                {{-- 1B. NOMOR ANTREAN / ORDER CALLOUT --}}
                                <div class="text-center py-0.5">
                                    <div class="text-[8.5px] tracking-[1.2px] uppercase">NO. ORDER</div>
                                    <div class="text-[20px] font-bold tracking-wider leading-tight">#016</div>
                                </div>

                                <div class="divider"></div>

                                {{-- 2. METADATA --}}
                                <div class="text-[10.5px] space-y-0.5 my-1">
                                    <div class="flex justify-between">
                                        <span>No. Nota</span>
                                        <span class="font-bold">CS-{{ date('ymd') }}-016</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span>Waktu</span>
                                        <span>{{ date('d/m/Y H:i') }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span>Kasir</span>
                                        <span>{{ auth()->user()->name ?? 'Staff' }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span>Pesanan</span>
                                        <span class="font-bold uppercase">DINE IN (MEJA 04)</span>
                                    </div>
                                </div>

                                <div class="divider"></div>

                                {{-- 3. ITEMS --}}
                                @php
                                    $previewCfg = [
                                        'enabled' => (bool) $tax_enabled,
                                        'name' => $previewTaxLabel,
                                        'rate' => $previewRate,
                                        'mode' => $tax_mode,
                                    ];
                                    $previewItem1 = \App\Services\TaxService::applyDisplayPrice(24000, $previewCfg);
                                    $previewAddon1 = 7000;
                                    $previewLine1 = $previewItem1 + $previewAddon1;
                                    $previewItem2 = \App\Services\TaxService::applyDisplayPrice(25000, $previewCfg);
                                    $previewSubtotal = $previewLine1 + $previewItem2;
                                    $receiptPreviewCalc = \App\Services\TaxService::calculate($previewSubtotal, 0, 0, $previewCfg);
                                    $previewTotal = $receiptPreviewCalc['total'];
                                    $previewPaid = $previewTotal <= 60000 ? 60000 : (ceil($previewTotal / 10000) * 10000);
                                    $previewChange = max(0, $previewPaid - $previewTotal);
                                @endphp
                                <div class="space-y-1.5 text-[10.5px] my-1">
                                    <div>
                                        <div class="text-[10.5px]">Es Kopi Susu Cemara</div>
                                        <div class="text-[9.5px] pl-1.5">+ Oat Milk ({{ number_format($previewAddon1, 0, ',', '.') }})</div>
                                        <div class="flex justify-between text-[10px]">
                                            <span>1 x {{ number_format($previewLine1, 0, ',', '.') }}</span>
                                            <span class="font-bold">{{ number_format($previewLine1, 0, ',', '.') }}</span>
                                        </div>
                                        <div class="text-[9px] italic pl-1.5">* Less Sugar | Normal Ice</div>
                                    </div>
                                    <div>
                                        <div class="text-[10.5px]">Butter Croissant</div>
                                        <div class="flex justify-between text-[10px]">
                                            <span>1 x {{ number_format($previewItem2, 0, ',', '.') }}</span>
                                            <span class="font-bold">{{ number_format($previewItem2, 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="divider"></div>

                                {{-- 4. TOTAL --}}
                                <div class="text-[10.5px] space-y-0.5 my-1">
                                    <div class="flex justify-between">
                                        <span>Subtotal</span>
                                        <span>{{ number_format($previewSubtotal, 0, ',', '.') }}</span>
                                    </div>
                                    @if ($tax_enabled && $show_tax_receipt && $receiptPreviewCalc['tax_amount'] > 0)
                                        <div class="flex justify-between">
                                            <span>{{ $tax_mode === 'include' ? 'Termasuk ' : '' }}<span x-text="($wire.tax_name || '').trim() || 'PB1'">{{ $previewTaxLabel }}</span> ({{ $previewRateFmt }}%)</span>
                                            <span>{{ $tax_mode === 'exclude' ? '+' : '' }}{{ number_format($receiptPreviewCalc['tax_amount'], 0, ',', '.') }}</span>
                                        </div>
                                    @endif
                                </div>

                                <div class="flex justify-between text-[13px] font-bold py-1.5 my-1 border-y border-dashed border-black">
                                    <span>TOTAL</span>
                                    <span>Rp {{ number_format($previewTotal, 0, ',', '.') }}</span>
                                </div>

                                <div class="text-[10.5px] space-y-0.5 my-1">
                                    <div class="flex justify-between">
                                        <span>Bayar (TUNAI)</span>
                                        <span>{{ number_format($previewPaid, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="flex justify-between font-bold">
                                        <span>Kembali</span>
                                        <span>{{ number_format($previewChange, 0, ',', '.') }}</span>
                                    </div>
                                </div>

                                {{-- 5. WIFI --}}
                                <div x-show="($wire.wifi_name || '').trim() !== '' || ($wire.wifi_password || '').trim() !== ''">
                                    <div class="divider"></div>
                                    <div class="text-center text-[9.5px] my-1">
                                        <span>WiFi: <strong x-text="($wire.wifi_name || '').trim() || '-'">{{ $wifi_name ?: '-' }}</strong></span>
                                        <span x-show="($wire.wifi_password || '').trim() !== ''"> | Pass: <strong x-text="$wire.wifi_password">{{ $wifi_password }}</strong></span>
                                    </div>
                                </div>

                                <div class="divider"></div>

                                {{-- 6. FOOTER --}}
                                <div class="text-center text-[9.5px] mt-1.5 space-y-1">
                                    <div x-text="($wire.receipt_footer || '').trim() || 'Terima kasih atas kunjungannya!'">{{ $receipt_footer ?: 'Terima kasih atas kunjungannya!' }}</div>
                                    <div class="text-[9px] tracking-tight">-- Have a Good Coffee Day --</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>

    {{-- MODAL TAMBAH / EDIT HADIAH SPIN WHEEL --}}
    @if($showPrizeModal)
        <div class="fixed inset-0 z-50 overflow-y-auto" @keydown.window.escape="$wire.closePrizeModal()" role="dialog" aria-modal="true">
            <div class="flex items-center justify-center min-h-screen p-4">
                <div class="fixed inset-0 bg-black/60 backdrop-blur-[2px]" wire:click="closePrizeModal"></div>

                <div class="relative bg-white dark:bg-[#151B19] rounded-2xl w-full max-w-md border border-stone-200 dark:border-white/10 shadow-2xl overflow-hidden">
                    <div class="px-5 py-4 border-b border-stone-200/80 dark:border-white/10 flex items-center justify-between">
                        <h3 class="text-sm font-semibold text-stone-900 dark:text-white">
                            {{ $editingPrizeId ? 'Edit Hadiah Spin Wheel' : 'Tambah Hadiah Spin Wheel' }}
                        </h3>
                        <button type="button" wire:click="closePrizeModal" class="p-1.5 rounded-lg text-stone-400 hover:text-stone-700 dark:hover:text-stone-200 hover:bg-stone-100 dark:hover:bg-white/5 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <div class="p-5 space-y-4">
                        <div>
                            <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Nama Hadiah <span class="text-rose-500">*</span></label>
                            <input type="text" wire:model="prizeName" placeholder="Contoh: Gratis Americano / Diskon 10%"
                                class="w-full px-3.5 py-2 text-sm border border-stone-200 dark:border-white/10 rounded-lg bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                            @error('prizeName') <span class="text-rose-600 dark:text-rose-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Jenis Hadiah</label>
                            <select wire:model.live="prizeType"
                                class="w-full px-3 py-2 text-xs sm:text-sm border border-stone-200 dark:border-white/10 rounded-lg bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                                <option value="discount_nominal">Potongan Nominal (Rp)</option>
                                <option value="discount_percent">Diskon Persen (%)</option>
                                <option value="free_product">Gratis Menu</option>
                                <option value="merchandise">Hadiah Fisik / Merch</option>
                            </select>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Bobot Peluang</label>
                                <input type="number" wire:model="prizeWeight" min="1" max="1000"
                                    class="w-full px-3 py-2 text-sm font-semibold tabular-nums border border-stone-200 dark:border-white/10 rounded-lg bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                                @error('prizeWeight') <span class="text-rose-600 dark:text-rose-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Kuota Stok (Opsional)</label>
                                <input type="number" wire:model="prizeStock" min="0" max="100000" placeholder="Tanpa batas"
                                    class="w-full px-3 py-2 text-sm font-semibold tabular-nums border border-stone-200 dark:border-white/10 rounded-lg bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white placeholder-stone-400 focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                                @error('prizeStock') <span class="text-rose-600 dark:text-rose-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        @if($prizeType === 'free_product')
                            <div>
                                <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Pilih Menu Gratis <span class="text-rose-500">*</span></label>
                                <select wire:model="prizeProductId"
                                    class="w-full px-3 py-2 text-xs sm:text-sm border border-stone-200 dark:border-white/10 rounded-lg bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                                    <option value="">-- Pilih Menu --</option>
                                    @foreach($menuProducts as $mp)
                                        <option value="{{ $mp->id }}">{{ $mp->name }} (Rp {{ number_format($mp->price, 0, ',', '.') }})</option>
                                    @endforeach
                                </select>
                                @error('prizeProductId') <span class="text-rose-600 dark:text-rose-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        @elseif($prizeType === 'discount_percent')
                            <div>
                                <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Persentase Diskon (%)</label>
                                <input type="number" wire:model="prizeValue" min="1" max="100" step="1"
                                    class="w-full px-3 py-2 text-sm font-semibold tabular-nums border border-stone-200 dark:border-white/10 rounded-lg bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                                @error('prizeValue') <span class="text-rose-600 dark:text-rose-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        @elseif($prizeType === 'discount_nominal')
                            <div>
                                <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Nominal Potongan (Rp)</label>
                                <input type="number" wire:model="prizeValue" min="500" step="500"
                                    class="w-full px-3 py-2 text-sm font-semibold tabular-nums border border-stone-200 dark:border-white/10 rounded-lg bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                                @error('prizeValue') <span class="text-rose-600 dark:text-rose-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        @endif

                        <div>
                            <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Warna Slot Roda</label>
                            <div class="flex items-center gap-2">
                                @foreach(['#102F15', '#D8CBB7', '#194320', '#B89B72', '#24522C', '#8F7048', '#2E4C3B', '#A68356'] as $swatch)
                                    <button type="button" wire:click="$set('prizeColor', '{{ $swatch }}')"
                                        class="w-7 h-7 rounded-full border-2 transition-transform cursor-pointer {{ $prizeColor === $swatch ? 'border-stone-900 dark:border-white scale-110' : 'border-transparent' }}"
                                        style="background-color: {{ $swatch }}"></button>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="px-5 py-3.5 border-t border-stone-200/80 dark:border-white/10 flex justify-end gap-2">
                        <button type="button" wire:click="closePrizeModal"
                            class="px-4 py-2 rounded-lg border border-stone-200 dark:border-white/10 text-xs font-medium text-stone-700 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-white/5 cursor-pointer">
                            Batal
                        </button>
                        <button type="button" wire:click="savePrize"
                            class="px-4 py-2 rounded-lg bg-[#102F15] hover:bg-[#194320] dark:bg-[#D8CBB7] dark:hover:bg-white text-white dark:text-[#0D1A0F] text-xs font-semibold cursor-pointer">
                            Simpan Hadiah
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

@push('scripts')
<script>
    async function confirmRemoveLogo() {
        const ok = await window.cemaraConfirm({
            title: 'Hapus Logo Struk?',
            message: 'File logo akan dihapus dan struk akan dicetak dalam format teks tanpa logo.',
            confirmText: 'Ya, Hapus Logo',
            cancelText: 'Batal',
            variant: 'danger'
        });
        if (ok) @this.call('removeLogo');
    }

    async function confirmDeletePrize(id, name) {
        const ok = await window.cemaraConfirm({
            title: 'Hapus Hadiah Spin Wheel?',
            message: 'Hadiah "' + name + '" akan dihapus dari roda Spin Wheel. Voucher yang sudah dimiliki member tetap berlaku.',
            confirmText: 'Ya, Hapus',
            cancelText: 'Batal',
            variant: 'danger'
        });
        if (ok) @this.call('deletePrize', id);
    }
</script>
@endpush
