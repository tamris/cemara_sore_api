<div class="min-h-screen bg-[#F7F7F5] dark:bg-[#0D1110] transition-colors duration-200">
    @include('livewire.includes.sidebar')

    <div class="main-content-layout flex flex-col min-h-screen">
        @include('livewire.includes.header', ['title' => 'Cetak Barcode'])

        <main class="p-4 sm:p-6 max-w-[1440px] w-full mx-auto flex-1">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

                {{-- Left: Search & Add --}}
                <div class="lg:col-span-4 bg-white dark:bg-[#141A18] rounded-xl border border-stone-200/80 dark:border-white/10 p-5 space-y-4">
                    <div>
                        <h2 class="text-sm font-semibold text-stone-900 dark:text-stone-100">Tambah ke Antrian</h2>
                        <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">Cari nama menu atau scan barcode</p>
                    </div>

                    <div class="relative">
                        <input type="text" wire:model.live.debounce.300ms="search"
                               placeholder="Ketik nama menu / SKU..."
                               class="w-full pl-9 pr-9 py-2.5 text-sm rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-white/[0.03] text-stone-900 dark:text-stone-100 placeholder-stone-400 focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                        <svg class="w-4 h-4 text-stone-400 absolute left-3 top-3 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>

                        <div wire:loading wire:target="search" class="absolute right-3 top-3">
                            <svg class="animate-spin h-4 w-4 text-stone-400" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                            </svg>
                        </div>

                        @if(!empty($searchResults) && strlen($search) > 1)
                            <div class="absolute z-20 w-full mt-1.5 bg-white dark:bg-[#19201E] border border-stone-200 dark:border-white/10 rounded-xl shadow-lg max-h-72 overflow-y-auto divide-y divide-stone-100 dark:divide-white/5">
                                @foreach($searchResults as $result)
                                    <button type="button" wire:click="addToQueue({{ $result->id }})"
                                            class="w-full text-left px-3.5 py-2.5 hover:bg-stone-50 dark:hover:bg-white/5 flex items-center justify-between gap-2 transition-colors cursor-pointer">
                                        <div class="min-w-0">
                                            <p class="text-xs font-medium text-stone-900 dark:text-stone-100 truncate">{{ $result->name }}</p>
                                            <p class="text-[11px] font-mono text-stone-400">{{ $result->barcode ?? $result->sku ?? '-' }}</p>
                                        </div>
                                        <span class="text-xs font-medium text-stone-600 dark:text-stone-300 tabular-nums shrink-0">
                                            Rp {{ number_format($result->price, 0, ',', '.') }}
                                        </span>
                                    </button>
                                @endforeach
                            </div>
                        @elseif(strlen($search) > 1 && empty($searchResults))
                            <div class="absolute z-20 w-full mt-1.5 bg-white dark:bg-[#19201E] border border-stone-200 dark:border-white/10 rounded-xl shadow-lg p-4 text-center text-xs text-stone-400">
                                Produk tidak ditemukan.
                            </div>
                        @endif
                    </div>

                    <p class="text-[11px] text-stone-500 dark:text-stone-400 leading-relaxed pt-2 border-t border-stone-100 dark:border-white/5">
                        Mendukung kertas label 108mm (A6) maupun A4. Atur margin printer ke <strong class="text-stone-700 dark:text-stone-300">None</strong> saat mencetak.
                    </p>
                </div>

                {{-- Right: Print Queue --}}
                <div class="lg:col-span-8 bg-white dark:bg-[#141A18] rounded-xl border border-stone-200/80 dark:border-white/10 flex flex-col min-h-[460px] overflow-hidden">
                    <div class="px-5 py-4 border-b border-stone-200/80 dark:border-white/10 flex items-center justify-between">
                        <div>
                            <h2 class="text-sm font-semibold text-stone-900 dark:text-stone-100">Antrian Cetak</h2>
                            <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5 tabular-nums">{{ count($printQueue) }} produk dipilih</p>
                        </div>

                        @if(count($printQueue) > 0)
                            <button type="button" wire:click="$set('printQueue', [])"
                                    class="text-xs font-medium text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/30 px-2.5 py-1.5 rounded-lg transition-colors cursor-pointer">
                                Kosongkan
                            </button>
                        @endif
                    </div>

                    <div class="flex-1 admin-table-wrap">
                        <table class="w-full text-left border-collapse min-w-[520px]">
                            <thead class="bg-[#F7F7F5] dark:bg-white/[0.03] text-[11px] uppercase tracking-wider text-stone-500 dark:text-stone-400 font-medium border-b border-stone-200/80 dark:border-white/10">
                                <tr>
                                    <th class="px-5 py-3">Produk</th>
                                    <th class="px-5 py-3 text-right">Harga</th>
                                    <th class="px-5 py-3 text-center">Jumlah Label</th>
                                    <th class="px-5 py-3 text-right">Hapus</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-100 dark:divide-white/5 text-xs sm:text-[13px]">
                                @forelse($printQueue as $index => $item)
                                    <tr class="hover:bg-stone-50/80 dark:hover:bg-white/[0.02]">
                                        <td class="px-5 py-3.5">
                                            <p class="font-medium text-stone-900 dark:text-stone-100">{{ $item['name'] }}</p>
                                            <span class="text-[11px] font-mono text-stone-400">{{ $item['barcode'] }}</span>
                                        </td>
                                        <td class="px-5 py-3.5 text-right text-stone-600 dark:text-stone-300 tabular-nums">
                                            Rp {{ number_format($item['price'], 0, ',', '.') }}
                                        </td>
                                        <td class="px-5 py-3.5">
                                            <div class="inline-flex items-center border border-stone-200 dark:border-white/10 rounded-lg overflow-hidden mx-auto">
                                                <button type="button" wire:click="updateQuantity({{ $index }}, {{ max(1, $item['quantity'] - 1) }})"
                                                        class="px-2.5 py-1 text-stone-600 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-white/5 cursor-pointer">&minus;</button>
                                                <input type="number" min="1"
                                                       wire:change="updateQuantity({{ $index }}, $event.target.value)"
                                                       value="{{ $item['quantity'] }}"
                                                       class="w-12 text-center border-x border-stone-200 dark:border-white/10 text-xs font-semibold tabular-nums bg-transparent text-stone-900 dark:text-stone-100 py-1 focus:outline-none">
                                                <button type="button" wire:click="updateQuantity({{ $index }}, {{ $item['quantity'] + 1 }})"
                                                        class="px-2.5 py-1 text-stone-600 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-white/5 cursor-pointer">+</button>
                                            </div>
                                        </td>
                                        <td class="px-5 py-3.5 text-right">
                                            <button type="button" wire:click="removeFromQueue({{ $index }})"
                                                    class="p-1.5 text-stone-400 hover:text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/30 rounded-lg transition-colors cursor-pointer"
                                                    title="Hapus" aria-label="Hapus">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-20 text-center text-xs text-stone-400">
                                            Belum ada produk di antrian cetak. Cari produk di sebelah kiri.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="px-5 py-4 border-t border-stone-200/80 dark:border-white/10 bg-[#F7F7F5]/70 dark:bg-white/[0.02] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="text-xs text-stone-500 dark:text-stone-400 tabular-nums">
                            Total label: <strong class="text-stone-900 dark:text-stone-100">{{ count($printQueue) > 0 ? array_sum(array_column($printQueue, 'quantity')) : 0 }}</strong> pcs
                        </div>

                        @if(count($printQueue) > 0)
                            <form action="{{ route('barcodes.print') }}" method="POST" target="_blank" class="flex items-center gap-4">
                                @csrf
                                <input type="hidden" name="products" value="{{ json_encode($printQueue) }}">

                                <label for="show_price" class="inline-flex items-center gap-2 text-xs font-medium text-stone-700 dark:text-stone-300 cursor-pointer select-none">
                                    <input id="show_price" name="show_price" type="checkbox" value="1"
                                           class="w-4 h-4 rounded border-stone-300 dark:border-stone-600 text-[#102F15] focus:ring-[#102F15]/20">
                                    <span>Tampilkan Harga</span>
                                </label>

                                <button type="submit"
                                        class="px-5 py-2 rounded-lg bg-[#102F15] hover:bg-[#194320] dark:bg-[#D8CBB7] dark:hover:bg-white text-white dark:text-[#0D1A0F] text-xs font-medium transition-colors cursor-pointer">
                                    Cetak Sekarang
                                </button>
                            </form>
                        @else
                            <button type="button" disabled
                                    class="px-5 py-2 rounded-lg bg-stone-200 dark:bg-white/10 text-stone-400 text-xs font-medium cursor-not-allowed">
                                Cetak Sekarang
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
