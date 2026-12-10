<div class="min-h-screen bg-[#F7F7F5] dark:bg-[#0D1110] transition-colors duration-200">
    @include('livewire.includes.sidebar')

    <div class="main-content-layout flex flex-col min-h-screen">
        @include('livewire.includes.header', ['title' => 'Bahan Baku & Stok Opname'])

        <main class="p-4 sm:p-6 max-w-[1440px] w-full mx-auto space-y-5 flex-1">

            @include('livewire.includes.flash-toast')

            {{-- ROW 1: KPI METRICS --}}
            <div class="grid grid-cols-2 xl:grid-cols-4 gap-3.5 sm:gap-4">
                <button type="button" wire:click="setStatusFilter('all')"
                        class="text-left bg-white dark:bg-[#141A18] rounded-xl p-4 sm:p-5 border transition-colors cursor-pointer {{ $activeTab === 'stock' && $statusFilter === 'all' ? 'border-[#102F15] dark:border-[#D8CBB7]' : 'border-stone-200/80 dark:border-white/10 hover:border-stone-300 dark:hover:border-white/20' }}">
                    <span class="text-xs font-medium text-stone-500 dark:text-stone-400">Total Bahan Baku</span>
                    <div class="flex items-baseline gap-1.5 mt-2">
                        <span class="text-2xl font-semibold tracking-tight text-stone-900 dark:text-stone-100 tabular-nums">{{ number_format($totalCount, 0, ',', '.') }}</span>
                        <span class="text-xs text-stone-400">item aktif</span>
                    </div>
                </button>

                <div class="bg-white dark:bg-[#141A18] rounded-xl p-4 sm:p-5 border border-stone-200/80 dark:border-white/10">
                    <span class="text-xs font-medium text-stone-500 dark:text-stone-400">Nilai Stok Gudang</span>
                    <div class="text-2xl font-semibold tracking-tight text-emerald-700 dark:text-emerald-400 tabular-nums mt-2 truncate" title="Rp {{ number_format($totalInventoryValue, 0, ',', '.') }}">
                        Rp {{ number_format($totalInventoryValue, 0, ',', '.') }}
                    </div>
                </div>

                <button type="button" wire:click="setStatusFilter('warning')"
                        class="text-left bg-white dark:bg-[#141A18] rounded-xl p-4 sm:p-5 border transition-colors cursor-pointer {{ $activeTab === 'stock' && $statusFilter === 'warning' ? 'border-amber-500 dark:border-amber-400' : ($warningCount > 0 ? 'border-amber-300/80 dark:border-amber-500/40 hover:border-amber-400' : 'border-stone-200/80 dark:border-white/10 hover:border-stone-300 dark:hover:border-white/20') }}">
                    <span class="text-xs font-medium text-stone-500 dark:text-stone-400">Stok Menipis</span>
                    <div class="flex items-baseline gap-1.5 mt-2">
                        <span class="text-2xl font-semibold tracking-tight tabular-nums {{ $warningCount > 0 ? 'text-amber-600 dark:text-amber-400' : 'text-stone-900 dark:text-stone-100' }}">{{ number_format($warningCount, 0, ',', '.') }}</span>
                        <span class="text-xs text-stone-400">perlu restok</span>
                    </div>
                </button>

                <button type="button" wire:click="setStatusFilter('empty')"
                        class="text-left bg-white dark:bg-[#141A18] rounded-xl p-4 sm:p-5 border transition-colors cursor-pointer {{ $activeTab === 'stock' && $statusFilter === 'empty' ? 'border-rose-500 dark:border-rose-400' : ($emptyCount > 0 ? 'border-rose-300/80 dark:border-rose-500/40 hover:border-rose-400' : 'border-stone-200/80 dark:border-white/10 hover:border-stone-300 dark:hover:border-white/20') }}">
                    <span class="text-xs font-medium text-stone-500 dark:text-stone-400">Stok Habis / Minus</span>
                    <div class="flex items-baseline gap-1.5 mt-2">
                        <span class="text-2xl font-semibold tracking-tight tabular-nums {{ $emptyCount > 0 ? 'text-rose-600 dark:text-rose-400' : 'text-stone-900 dark:text-stone-100' }}">{{ number_format($emptyCount, 0, ',', '.') }}</span>
                        <span class="text-xs text-stone-400">segera belanja</span>
                    </div>
                </button>
            </div>

            {{-- MAIN CARD WITH 3 CLEAN TABS --}}
            <div class="bg-white dark:bg-[#141A18] rounded-xl border border-stone-200/80 dark:border-white/10 overflow-hidden">

                {{-- Tab Navigation Bar --}}
                <div class="px-4 sm:px-5 pt-2.5 border-b border-stone-200/80 dark:border-white/10 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                    <div class="flex items-center gap-1 overflow-x-auto" role="tablist">
                        @foreach ([
                            'stock' => ['label' => 'Stok Bahan', 'badge' => $totalCount],
                            'opname' => ['label' => 'Stok Opname', 'badge' => $opnameFilledCount > 0 ? $opnameFilledCount . ' diisi' : null],
                            'mutations' => ['label' => 'Riwayat Mutasi', 'badge' => null],
                        ] as $tabKey => $tabMeta)
                            <button type="button"
                                    wire:click="setTab('{{ $tabKey }}')"
                                    role="tab"
                                    aria-selected="{{ $activeTab === $tabKey ? 'true' : 'false' }}"
                                    class="px-3.5 py-2.5 text-xs sm:text-[13px] font-medium border-b-2 transition-colors whitespace-nowrap inline-flex items-center gap-1.5 cursor-pointer {{ $activeTab === $tabKey
                                        ? 'border-[#102F15] dark:border-[#D8CBB7] text-[#102F15] dark:text-[#D8CBB7] font-semibold'
                                        : 'border-transparent text-stone-500 dark:text-stone-400 hover:text-stone-900 dark:hover:text-stone-100' }}">
                                <span>{{ $tabMeta['label'] }}</span>
                                @if($tabMeta['badge'] !== null)
                                    <span class="px-1.5 py-0.5 rounded-md text-[10px] font-semibold tabular-nums {{ $activeTab === $tabKey ? 'bg-[#102F15]/10 dark:bg-[#D8CBB7]/15 text-[#102F15] dark:text-[#D8CBB7]' : 'bg-stone-100 dark:bg-white/[0.07] text-stone-500 dark:text-stone-400' }}">
                                        {{ $tabMeta['badge'] }}
                                    </span>
                                @endif
                            </button>
                        @endforeach
                    </div>

                    @if($activeTab === 'stock')
                        <div class="pb-2.5 sm:pb-2">
                            <button type="button" wire:click="openCreateModal"
                                    class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-lg bg-[#102F15] hover:bg-[#194320] dark:bg-[#D8CBB7] dark:hover:bg-white text-white dark:text-[#0D1A0F] text-xs font-semibold transition-colors cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
                                <span>Tambah Bahan</span>
                            </button>
                        </div>
                    @endif
                </div>

                {{-- ============================================================= --}}
                {{-- TAB 1: STOK BAHAN BAKU                                        --}}
                {{-- ============================================================= --}}
                @if($activeTab === 'stock')
                    <div class="p-4 sm:px-5 border-b border-stone-200/80 dark:border-white/10 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                        <div class="flex flex-wrap items-center gap-1 p-1 bg-stone-100 dark:bg-white/[0.04] rounded-lg w-fit text-xs">
                            @foreach ([
                                'all' => ['Semua', $totalCount],
                                'safe' => ['Aman', $safeCount],
                                'warning' => ['Menipis', $warningCount],
                                'empty' => ['Habis', $emptyCount],
                            ] as $stKey => [$stLabel, $stCount])
                                <button type="button" wire:click="setStatusFilter('{{ $stKey }}')"
                                        class="px-3 py-1.5 rounded-md font-medium transition-colors cursor-pointer inline-flex items-center gap-1.5 {{ $statusFilter === $stKey ? 'bg-[#102F15] text-white dark:bg-[#D8CBB7] dark:text-[#0D1A0F]' : 'text-stone-600 dark:text-stone-400 hover:text-stone-900 dark:hover:text-stone-100' }}">
                                    <span>{{ $stLabel }}</span>
                                    <span class="text-[10px] opacity-75 tabular-nums">{{ $stCount }}</span>
                                </button>
                            @endforeach
                        </div>

                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                            <select wire:model.live="categoryFilter" aria-label="Filter Kategori Bahan"
                                    class="px-3 py-2 text-xs font-medium rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] text-stone-900 dark:text-stone-100 focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7] cursor-pointer">
                                <option value="">Semua Kategori</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat }}">{{ $cat }}</option>
                                @endforeach
                            </select>

                            <div class="relative w-full sm:w-60">
                                <input type="text" wire:model.live.debounce.300ms="search"
                                       placeholder="Cari bahan atau SKU..."
                                       class="w-full pl-8 pr-3 py-2 text-xs rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-white/[0.03] text-stone-900 dark:text-stone-100 placeholder-stone-400 focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                                <svg class="w-3.5 h-3.5 text-stone-400 absolute left-2.5 top-2.5 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </div>
                        </div>
                    </div>

                    <div tabindex="0" role="region" aria-label="Daftar Stok Bahan Baku" class="admin-table-wrap">
                        <table class="w-full text-left border-collapse min-w-[920px]">
                            <thead class="bg-[#F7F7F5] dark:bg-white/[0.03] text-[11px] uppercase tracking-wider text-stone-500 dark:text-stone-400 font-medium border-b border-stone-200/80 dark:border-white/10">
                                <tr>
                                    <th class="px-5 py-3">Bahan Baku</th>
                                    <th class="px-5 py-3">Kategori</th>
                                    <th class="px-5 py-3 text-right">Stok Saat Ini</th>
                                    <th class="px-5 py-3 text-right">Stok Min.</th>
                                    <th class="px-5 py-3 text-right">Harga Beli Terakhir</th>
                                    <th class="px-5 py-3 text-center">Status</th>
                                    <th class="px-5 py-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-100 dark:divide-white/5 text-xs sm:text-[13px]">
                                @forelse($ingredientsPage as $item)
                                    @php
                                        $stk = (float) $item->stock;
                                        $readable = $this->formatReadableStock($stk, $item->unit);
                                        $status = $item->status_stock;
                                    @endphp
                                    <tr wire:key="ing-{{ $item->id }}" class="hover:bg-stone-50/80 dark:hover:bg-white/[0.02] transition-colors">
                                        <td class="px-5 py-3.5">
                                            <div class="font-medium text-stone-900 dark:text-stone-100">{{ $item->name }}</div>
                                            <div class="text-[11px] text-stone-400 mt-1 flex items-center gap-1.5 flex-wrap">
                                                <span class="font-mono text-stone-500 dark:text-stone-400">{{ $item->sku ?: '-' }}</span>
                                                <span>&middot;</span>
                                                <button type="button"
                                                        wire:click="openLinkMenusModal({{ $item->id }})"
                                                        title="Hubungkan atau atur takaran bahan ini ke banyak menu sekaligus"
                                                        class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded-md font-medium tabular-nums transition-colors cursor-pointer {{ $item->product_ingredients_count > 0
                                                            ? 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100 dark:bg-emerald-500/10 dark:text-emerald-400 dark:hover:bg-emerald-500/20'
                                                            : 'bg-stone-100 text-stone-500 hover:bg-stone-200 hover:text-stone-800 dark:bg-white/[0.06] dark:text-stone-400 dark:hover:bg-white/10 dark:hover:text-stone-200' }}">
                                                    <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                                                    </svg>
                                                    <span>{{ $item->product_ingredients_count > 0 ? $item->product_ingredients_count . ' menu' : 'Hubungkan menu' }}</span>
                                                </button>
                                            </div>
                                        </td>

                                        <td class="px-5 py-3.5 whitespace-nowrap text-stone-600 dark:text-stone-400">
                                            {{ $item->category ?: 'Lainnya' }}
                                        </td>

                                        <td class="px-5 py-3.5 text-right tabular-nums whitespace-nowrap">
                                            <div class="font-semibold {{ $stk <= 0 ? 'text-rose-600 dark:text-rose-400' : 'text-stone-900 dark:text-stone-100' }}">
                                                {{ number_format($stk, fmod($stk, 1) == 0 ? 0 : 1, ',', '.') }} {{ $item->unit }}
                                            </div>
                                            @if($readable)
                                                <div class="text-[11px] text-stone-400">{{ $readable }}</div>
                                            @endif
                                        </td>

                                        <td class="px-5 py-3.5 text-right tabular-nums text-stone-500 dark:text-stone-400 whitespace-nowrap">
                                            {{ number_format((float) $item->min_stock, 0, ',', '.') }} {{ $item->unit }}
                                        </td>

                                        <td class="px-5 py-3.5 text-right tabular-nums whitespace-nowrap">
                                            <div class="font-medium text-stone-900 dark:text-stone-100">
                                                Rp {{ number_format((float) $item->buy_price, 0, ',', '.') }}
                                                <span class="text-stone-400 font-normal">/ {{ rtrim(rtrim(number_format((float) $item->buy_amount, 2, ',', '.'), '0'), ',') }} {{ $item->buy_unit }}</span>
                                            </div>
                                            <div class="text-[11px] text-stone-400">
                                                Rp {{ number_format((float) $item->cost_per_unit, fmod((float) $item->cost_per_unit, 1) == 0 ? 0 : 1, ',', '.') }} / {{ $item->unit }}
                                            </div>
                                        </td>

                                        <td class="px-5 py-3.5 text-center whitespace-nowrap">
                                            @if($status === 'empty')
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[11px] font-medium bg-rose-50 text-rose-700 dark:bg-rose-950/50 dark:text-rose-300">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                                    Habis
                                                </span>
                                            @elseif($status === 'warning')
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[11px] font-medium bg-amber-50 text-amber-700 dark:bg-amber-950/50 dark:text-amber-300">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                                    Menipis
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[11px] font-medium bg-emerald-50 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-300">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                    Aman
                                                </span>
                                            @endif
                                        </td>

                                        <td class="px-5 py-3 text-right whitespace-nowrap">
                                            <div class="inline-flex items-center justify-end gap-1" x-data>
                                                <button type="button" wire:click="openRestockModal({{ $item->id }})"
                                                        title="Restok / Belanja Masuk"
                                                        aria-label="Restok {{ $item->name }}"
                                                        class="w-8 h-8 inline-flex items-center justify-center rounded-lg bg-[#102F15]/10 text-[#102F15] hover:bg-[#102F15] hover:text-white dark:bg-[#D8CBB7]/15 dark:text-[#D8CBB7] dark:hover:bg-[#D8CBB7] dark:hover:text-[#0D1A0F] transition-colors cursor-pointer">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                                    </svg>
                                                </button>
                                                <button type="button" wire:click="openWasteModal({{ $item->id }})"
                                                        title="Catat Waste / Bahan Rusak"
                                                        aria-label="Catat Waste {{ $item->name }}"
                                                        class="w-8 h-8 inline-flex items-center justify-center rounded-lg text-stone-500 dark:text-stone-400 hover:bg-amber-50 hover:text-amber-700 dark:hover:bg-amber-500/15 dark:hover:text-amber-300 transition-colors cursor-pointer">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.85" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                </button>

                                                <span class="w-px h-4 bg-stone-200 dark:bg-white/10 mx-0.5" aria-hidden="true"></span>

                                                <button type="button" wire:click="openEditModal({{ $item->id }})"
                                                        title="Edit Bahan Baku"
                                                        aria-label="Edit {{ $item->name }}"
                                                        class="w-8 h-8 inline-flex items-center justify-center rounded-lg text-stone-500 dark:text-stone-400 hover:bg-stone-100 hover:text-stone-900 dark:hover:bg-white/10 dark:hover:text-white transition-colors cursor-pointer">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" />
                                                    </svg>
                                                </button>
                                                @if(in_array(auth()->user()?->role, ['admin', 'owner'], true))
                                                    <button type="button"
                                                            title="Hapus Bahan Baku"
                                                            aria-label="Hapus {{ $item->name }}"
                                                            @click="window.cemaraConfirm({
                                                                title: 'Hapus Bahan Baku?',
                                                                message: 'Bahan baku ' + @js($item->name) + ' akan dihapus dari daftar stok aktif.',
                                                                confirmText: 'Ya, Hapus',
                                                                cancelText: 'Batal',
                                                                variant: 'danger'
                                                            }).then(ok => { if (ok) $wire.deleteIngredient({{ $item->id }}); })"
                                                            class="w-8 h-8 inline-flex items-center justify-center rounded-lg text-stone-400 dark:text-stone-500 hover:bg-rose-50 hover:text-rose-600 dark:hover:bg-rose-500/15 dark:hover:text-rose-400 transition-colors cursor-pointer">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                                        </svg>
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-6 py-12 text-center">
                                            <p class="text-xs text-stone-400">Belum ada bahan baku yang cocok dengan filter ini.</p>
                                            @if($search || $categoryFilter || $statusFilter !== 'all')
                                                <button type="button" wire:click="resetStockFilters"
                                                        class="mt-2.5 inline-flex items-center px-3 py-1.5 rounded-lg border border-stone-200 dark:border-white/10 text-xs font-medium text-stone-700 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-white/5 transition-colors cursor-pointer">
                                                    Reset Filter
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($ingredientsPage->hasPages())
                        <div class="px-5 py-3.5 border-t border-stone-200/80 dark:border-white/10">
                            {{ $ingredientsPage->links() }}
                        </div>
                    @endif
                @endif

                {{-- ============================================================= --}}
                {{-- TAB 2: STOK OPNAME                                            --}}
                {{-- ============================================================= --}}
                @if($activeTab === 'opname')
                    <div class="p-4 sm:px-5 border-b border-stone-200/80 dark:border-white/10 space-y-3.5 bg-stone-50/50 dark:bg-white/[0.015]">
                        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                            <div>
                                <h2 class="text-sm font-semibold text-stone-900 dark:text-white">Lembar Stok Opname</h2>
                                <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">
                                    Isi kolom <strong>Stok Fisik</strong> hasil timbang/hitung di dapur. Baris yang dikosongkan otomatis dilewati.
                                </p>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                <button type="button" wire:click="fillAllOpnameWithSystem"
                                        class="px-3 py-1.5 rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] hover:bg-stone-100 dark:hover:bg-white/10 text-stone-700 dark:text-stone-200 text-xs font-medium transition-colors cursor-pointer">
                                    {{ ($opnameCategory || $opnameSearch) ? 'Samakan Yang Tampil ke Sistem' : 'Samakan Semua ke Sistem' }}
                                </button>
                                @if($opnameFilledCount > 0)
                                    <button type="button" wire:click="clearOpnameInputs"
                                            class="px-3 py-1.5 rounded-lg text-stone-500 hover:text-stone-900 dark:hover:text-white text-xs font-medium cursor-pointer">
                                        Reset Input
                                    </button>
                                @endif
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-12 gap-2.5 items-center">
                            <div class="md:col-span-3">
                                <select wire:model.live="opnameCategory" aria-label="Filter Kategori Opname"
                                        class="w-full h-9 px-3 text-xs font-medium rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] text-stone-900 dark:text-stone-100 focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7] cursor-pointer">
                                    <option value="">Semua Kategori</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat }}">{{ $cat }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="md:col-span-4 relative">
                                <input type="text" wire:model.live.debounce.250ms="opnameSearch"
                                       placeholder="Cari bahan untuk diopname..."
                                       class="w-full h-9 pl-8 pr-3 text-xs rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] text-stone-900 dark:text-stone-100 placeholder-stone-400 focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                                <svg class="w-3.5 h-3.5 text-stone-400 absolute left-2.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </div>
                            <div class="md:col-span-5">
                                <input type="text" wire:model.live.debounce.300ms="opnameBatchNote"
                                       placeholder="Catatan sesi opname (opsional, misal: Opname Mingguan Shift Sore)"
                                       class="w-full h-9 px-3 text-xs rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] text-stone-900 dark:text-stone-100 placeholder-stone-400 focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                            </div>
                        </div>
                    </div>

                    <div tabindex="0" role="region" aria-label="Tabel Input Stok Opname" class="admin-table-wrap">
                        <table class="w-full text-left border-collapse min-w-[880px]">
                            <thead class="bg-[#F7F7F5] dark:bg-white/[0.03] text-[11px] uppercase tracking-wider text-stone-500 dark:text-stone-400 font-medium border-b border-stone-200/80 dark:border-white/10">
                                <tr>
                                    <th class="px-5 py-3">Bahan Baku</th>
                                    <th class="px-4 py-3 text-right w-36">Stok Sistem</th>
                                    <th class="px-4 py-3 w-48">Stok Fisik (Aktual)</th>
                                    <th class="px-4 py-3 text-right w-36">Selisih</th>
                                    <th class="px-4 py-3 text-right w-32">Nilai Selisih</th>
                                    <th class="px-5 py-3 w-60">Catatan Baris</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-100 dark:divide-white/5 text-xs sm:text-[13px]">
                                @forelse($opnameItems as $item)
                                    @php
                                        $sysStock = (float) $item->stock;
                                        $rawPhys = $opnamePhysical[$item->id] ?? '';
                                        $hasPhys = $rawPhys !== '' && $rawPhys !== null && is_numeric($rawPhys);
                                        $diff = $hasPhys ? round((float) $rawPhys - $sysStock, 2) : null;
                                        $diffRp = $hasPhys ? round($diff * (float) $item->cost_per_unit) : null;
                                    @endphp
                                    <tr wire:key="opn-{{ $item->id }}" class="transition-colors {{ $hasPhys && abs($diff) > 0.001 ? ($diff < 0 ? 'bg-rose-50/40 dark:bg-rose-950/15' : 'bg-emerald-50/40 dark:bg-emerald-950/15') : 'hover:bg-stone-50/70 dark:hover:bg-white/[0.02]' }}">
                                        <td class="px-5 py-3">
                                            <div class="font-medium text-stone-900 dark:text-stone-100">{{ $item->name }}</div>
                                            <div class="text-[11px] text-stone-400 mt-0.5">{{ $item->category ?: 'Lainnya' }} &middot; Rp {{ number_format((float) $item->cost_per_unit, fmod((float) $item->cost_per_unit, 1) == 0 ? 0 : 1, ',', '.') }}/{{ $item->unit }}</div>
                                        </td>

                                        <td class="px-4 py-3 text-right tabular-nums whitespace-nowrap">
                                            <button type="button"
                                                    wire:click="fillSingleOpnameWithSystem({{ $item->id }})"
                                                    title="Klik untuk samakan Stok Fisik dengan Stok Sistem"
                                                    class="px-2 py-1 -mr-2 rounded-md font-medium text-stone-700 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-white/[0.07] hover:text-[#102F15] dark:hover:text-[#D8CBB7] transition-colors cursor-pointer">
                                                {{ number_format($sysStock, fmod($sysStock, 1) == 0 ? 0 : 1, ',', '.') }} {{ $item->unit }}
                                            </button>
                                        </td>

                                        <td class="px-4 py-3">
                                            <div class="relative"
                                                 x-data="{
                                                     id: {{ $item->id }},
                                                     display: '',
                                                     timer: null,
                                                     formatNum(val) {
                                                         if (val === '' || val === null || val === undefined) return '';
                                                         const str = String(val).trim();
                                                         if (str === '' || isNaN(Number(str))) return '';
                                                         const parts = str.split('.');
                                                         const intDigits = parts[0].replace(/\D/g, '');
                                                         if (intDigits === '') return '';
                                                         const intFmt = new Intl.NumberFormat('id-ID').format(parseInt(intDigits, 10));
                                                         return parts.length > 1 && parts[1] !== '' ? intFmt + ',' + parts[1].replace(/\D/g, '').slice(0, 2) : intFmt;
                                                     },
                                                     syncFromServer(force = false) {
                                                         if (!force && document.activeElement === this.$refs.physInput) return;
                                                         const map = $wire.opnamePhysical || {};
                                                         const v = map[this.id];
                                                         const fmt = this.formatNum(v);
                                                         if (this.display !== fmt) {
                                                             this.display = fmt;
                                                         }
                                                     },
                                                     handleInput(val) {
                                                         let s = String(val ?? '').replace(/[^0-9,]/g, '');
                                                         const firstComma = s.indexOf(',');
                                                         if (firstComma !== -1) {
                                                             s = s.slice(0, firstComma + 1) + s.slice(firstComma + 1).replace(/,/g, '');
                                                         }
                                                         if (s === '') {
                                                             this.display = '';
                                                             clearTimeout(this.timer);
                                                             this.timer = setTimeout(() => {
                                                                 $wire.set('opnamePhysical.' + this.id, '');
                                                             }, 200);
                                                             return;
                                                         }
                                                         const hasComma = s.includes(',');
                                                         const [rawInt, rawDec = ''] = s.split(',');
                                                         const intNum = rawInt === '' ? 0 : parseInt(rawInt, 10);
                                                         const intFmt = new Intl.NumberFormat('id-ID').format(intNum);
                                                         const decClean = rawDec.slice(0, 2);
                                                         this.display = hasComma ? intFmt + ',' + decClean : intFmt;
                                                         const normalized = decClean !== '' ? intNum + '.' + decClean : String(intNum);
                                                         clearTimeout(this.timer);
                                                         this.timer = setTimeout(() => {
                                                             $wire.set('opnamePhysical.' + this.id, normalized);
                                                         }, 250);
                                                     },
                                                     flush() {
                                                         clearTimeout(this.timer);
                                                         const s = String(this.display ?? '').replace(/\./g, '').replace(',', '.').trim();
                                                         const next = (s === '' || isNaN(Number(s))) ? '' : String(Number(s));
                                                         const current = ($wire.opnamePhysical || {})[this.id] ?? '';
                                                         if (String(current) !== next) {
                                                             $wire.set('opnamePhysical.' + this.id, next);
                                                         }
                                                         this.display = this.formatNum(next);
                                                     },
                                                     init() {
                                                         this.syncFromServer(true);
                                                         this.$watch('$wire.opnamePhysical', () => this.syncFromServer(false));
                                                     }
                                                 }">
                                                <input type="text"
                                                       x-ref="physInput"
                                                       inputmode="decimal"
                                                       autocomplete="off"
                                                       x-model="display"
                                                       @input="handleInput($event.target.value)"
                                                       @blur="flush()"
                                                       placeholder="Isi stok..."
                                                       class="w-full h-9 pl-3 pr-14 text-xs sm:text-sm font-semibold placeholder:font-normal tabular-nums rounded-lg border bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white placeholder-stone-400 focus:outline-none {{ $hasPhys ? 'border-[#102F15] dark:border-[#D8CBB7]' : 'border-stone-200 dark:border-white/10 focus:border-[#102F15] dark:focus:border-[#D8CBB7]' }}">
                                                <span class="absolute right-2.5 top-1/2 -translate-y-1/2 text-[11px] text-stone-400 pointer-events-none">{{ $item->unit }}</span>
                                            </div>
                                        </td>

                                        <td class="px-4 py-3 text-right tabular-nums whitespace-nowrap font-semibold">
                                            @if(!$hasPhys)
                                                <span class="text-stone-300 dark:text-stone-600 font-normal">—</span>
                                            @elseif(abs($diff) < 0.001)
                                                <span class="text-emerald-700 dark:text-emerald-400 text-xs">Sesuai (0)</span>
                                            @elseif($diff > 0)
                                                <span class="text-emerald-700 dark:text-emerald-400">+{{ number_format($diff, fmod($diff, 1) == 0 ? 0 : 1, ',', '.') }} {{ $item->unit }}</span>
                                            @else
                                                <span class="text-rose-600 dark:text-rose-400">{{ number_format($diff, fmod($diff, 1) == 0 ? 0 : 1, ',', '.') }} {{ $item->unit }}</span>
                                            @endif
                                        </td>

                                        <td class="px-4 py-3 text-right tabular-nums whitespace-nowrap text-xs font-medium">
                                            @if(!$hasPhys || abs($diff) < 0.001)
                                                <span class="text-stone-300 dark:text-stone-600 font-normal">—</span>
                                            @elseif($diffRp > 0)
                                                <span class="text-emerald-700 dark:text-emerald-400">+Rp {{ number_format($diffRp, 0, ',', '.') }}</span>
                                            @else
                                                <span class="text-rose-600 dark:text-rose-400">-Rp {{ number_format(abs($diffRp), 0, ',', '.') }}</span>
                                            @endif
                                        </td>

                                        <td class="px-5 py-3">
                                            <input type="text"
                                                   wire:model.live.debounce.300ms="opnameRowNotes.{{ $item->id }}"
                                                   placeholder="Alasan selisih (opsional)"
                                                   class="w-full h-9 px-3 text-xs rounded-lg border border-stone-200/80 dark:border-white/10 bg-white dark:bg-[#1B2220] text-stone-900 dark:text-stone-100 placeholder-stone-400 focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-12 text-center text-xs text-stone-400">
                                            Tidak ada bahan baku yang cocok dengan filter opname.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Submit Footer for Opname --}}
                    <div class="px-5 py-4 border-t border-stone-200/80 dark:border-white/10 bg-stone-50/70 dark:bg-white/[0.02] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex flex-wrap items-center gap-3 text-xs text-stone-600 dark:text-stone-300 tabular-nums">
                            <span>Diisi: <strong>{{ $opnameFilledCount }} bahan</strong></span>
                            <span class="text-stone-300 dark:text-stone-700">&middot;</span>
                            <span>Berselisih: <strong>{{ $opnameAdjustedCount }} bahan</strong></span>
                            @if($opnameAdjustedCount > 0)
                                <span class="text-stone-300 dark:text-stone-700">&middot;</span>
                                <span>
                                    Dampak Nilai:
                                    <strong class="{{ $opnameNetVarianceRp < 0 ? 'text-rose-600 dark:text-rose-400' : 'text-emerald-700 dark:text-emerald-400' }}">
                                        {{ $opnameNetVarianceRp >= 0 ? '+' : '-' }}Rp {{ number_format(abs($opnameNetVarianceRp), 0, ',', '.') }}
                                    </strong>
                                </span>
                            @endif
                        </div>

                        <button type="button"
                                wire:click="submitOpname"
                                wire:loading.attr="disabled"
                                wire:target="submitOpname"
                                @if($opnameFilledCount === 0) disabled @endif
                                class="px-5 py-2.5 rounded-lg bg-[#102F15] hover:bg-[#194320] dark:bg-[#D8CBB7] dark:hover:bg-white text-white dark:text-[#0D1A0F] text-xs font-semibold transition-colors disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer">
                            <span wire:loading.remove wire:target="submitOpname">Simpan Hasil Opname ({{ $opnameFilledCount }})</span>
                            <span wire:loading wire:target="submitOpname">Menyimpan Opname...</span>
                        </button>
                    </div>

                    {{-- Riwayat Sesi Opname Terakhir --}}
                    @if($recentOpnameSessions->isNotEmpty())
                        <div class="p-4 sm:px-5 border-t border-stone-200/80 dark:border-white/10 space-y-2.5">
                            <h3 class="text-xs font-semibold uppercase tracking-wider text-stone-500 dark:text-stone-400">Riwayat Sesi Opname Terakhir</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-2.5">
                                @foreach($recentOpnameSessions as $sess)
                                    <div class="p-3 rounded-xl border border-stone-200/80 dark:border-white/10 bg-stone-50/50 dark:bg-white/[0.02] flex items-center justify-between gap-3 text-xs">
                                        <div class="min-w-0">
                                            <div class="font-mono font-semibold text-stone-900 dark:text-stone-100 truncate">{{ $sess->reference }}</div>
                                            <div class="text-[11px] text-stone-500 dark:text-stone-400 mt-0.5">
                                                {{ \Carbon\Carbon::parse($sess->session_date)->format('d M Y H:i') }} &middot; {{ $sessionUsers[$sess->user_id] ?? 'Admin' }}
                                            </div>
                                        </div>
                                        <div class="text-right shrink-0 tabular-nums">
                                            <div class="font-semibold text-stone-800 dark:text-stone-200">{{ $sess->items_count }} bahan</div>
                                            <div class="text-[11px] {{ (float) $sess->net_value < 0 ? 'text-rose-600 dark:text-rose-400' : 'text-emerald-700 dark:text-emerald-400' }}">
                                                {{ (float) $sess->net_value >= 0 ? '+' : '-' }}Rp {{ number_format(abs((float) $sess->net_value), 0, ',', '.') }}
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endif

                {{-- ============================================================= --}}
                {{-- TAB 3: RIWAYAT MUTASI (KARTU STOK)                            --}}
                {{-- ============================================================= --}}
                @if($activeTab === 'mutations')
                    <div class="p-4 sm:px-5 border-b border-stone-200/80 dark:border-white/10 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <h2 class="text-sm font-semibold text-stone-900 dark:text-white">Kartu Stok &amp; Audit Mutasi</h2>
                            <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">Rekam jejak otomatis dari Restok, Penjualan POS, Void, Waste, dan Stok Opname</p>
                        </div>

                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                            <select wire:model.live="mutationIngredientFilter" aria-label="Filter Bahan Baku"
                                    class="px-3 py-2 text-xs font-medium rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] text-stone-900 dark:text-stone-100 focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7] cursor-pointer">
                                <option value="">Semua Bahan Baku</option>
                                @foreach($allIngredients as $ing)
                                    <option value="{{ $ing->id }}">{{ $ing->name }}</option>
                                @endforeach
                            </select>

                            <select wire:model.live="mutationTypeFilter" aria-label="Filter Jenis Mutasi"
                                    class="px-3 py-2 text-xs font-medium rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] text-stone-900 dark:text-stone-100 focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7] cursor-pointer">
                                <option value="">Semua Jenis</option>
                                <option value="in_purchase">Belanja / Restok</option>
                                <option value="out_sale">Terjual POS</option>
                                <option value="void_return">Batal / Void</option>
                                <option value="opname">Stok Opname</option>
                                <option value="out_waste">Waste / Rusak</option>
                            </select>
                        </div>
                    </div>

                    <div tabindex="0" role="region" aria-label="Tabel Riwayat Mutasi Stok" class="admin-table-wrap">
                        <table class="w-full text-left border-collapse min-w-[860px]">
                            <thead class="bg-[#F7F7F5] dark:bg-white/[0.03] text-[11px] uppercase tracking-wider text-stone-500 dark:text-stone-400 font-medium border-b border-stone-200/80 dark:border-white/10">
                                <tr>
                                    <th class="px-5 py-3">Waktu</th>
                                    <th class="px-5 py-3">Bahan Baku</th>
                                    <th class="px-5 py-3">Jenis</th>
                                    <th class="px-5 py-3 text-right">Perubahan</th>
                                    <th class="px-5 py-3 text-right">Saldo Stok</th>
                                    <th class="px-5 py-3 text-right">Nilai</th>
                                    <th class="px-5 py-3">Referensi &amp; Catatan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-100 dark:divide-white/5 text-xs sm:text-[13px]">
                                @forelse($mutations as $m)
                                    @php
                                        $unit = $m->ingredient?->unit ?? '';
                                        $amt = (float) $m->amount;
                                        $typeBadge = match ($m->type) {
                                            'in_purchase' => ['Belanja Masuk', 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-300'],
                                            'out_sale' => ['Terjual POS', 'bg-stone-100 text-stone-700 dark:bg-white/10 dark:text-stone-300'],
                                            'void_return' => ['Batal / Void', 'bg-sky-50 text-sky-700 dark:bg-sky-950/50 dark:text-sky-300'],
                                            'opname' => ['Stok Opname', 'bg-amber-50 text-amber-700 dark:bg-amber-950/50 dark:text-amber-300'],
                                            'out_waste' => ['Waste / Rusak', 'bg-rose-50 text-rose-700 dark:bg-rose-950/50 dark:text-rose-300'],
                                            default => [ucfirst($m->type), 'bg-stone-100 text-stone-600 dark:bg-white/10 dark:text-stone-300'],
                                        };
                                    @endphp
                                    <tr wire:key="mut-{{ $m->id }}" class="hover:bg-stone-50/80 dark:hover:bg-white/[0.02] transition-colors">
                                        <td class="px-5 py-3 whitespace-nowrap tabular-nums">
                                            <div class="font-medium text-stone-800 dark:text-stone-200">{{ $m->created_at->format('d M Y') }}</div>
                                            <div class="text-[11px] text-stone-400">{{ $m->created_at->format('H:i') }}</div>
                                        </td>
                                        <td class="px-5 py-3 font-medium text-stone-900 dark:text-stone-100">
                                            {{ $m->ingredient?->name ?? 'Bahan Dihapus' }}
                                        </td>
                                        <td class="px-5 py-3 whitespace-nowrap">
                                            <span class="inline-flex px-2 py-0.5 rounded-md text-[11px] font-medium {{ $typeBadge[1] }}">{{ $typeBadge[0] }}</span>
                                        </td>
                                        <td class="px-5 py-3 text-right font-semibold tabular-nums whitespace-nowrap {{ $amt > 0 ? 'text-emerald-700 dark:text-emerald-400' : ($amt < 0 ? 'text-rose-600 dark:text-rose-400' : 'text-stone-500') }}">
                                            {{ $amt > 0 ? '+' : '' }}{{ number_format($amt, fmod($amt, 1) == 0 ? 0 : 1, ',', '.') }} {{ $unit }}
                                        </td>
                                        <td class="px-5 py-3 text-right tabular-nums whitespace-nowrap text-xs text-stone-500 dark:text-stone-400">
                                            {{ number_format((float) $m->stock_before, fmod((float) $m->stock_before, 1) == 0 ? 0 : 1, ',', '.') }}
                                            &rarr;
                                            <strong class="text-stone-900 dark:text-stone-100">{{ number_format((float) $m->stock_after, fmod((float) $m->stock_after, 1) == 0 ? 0 : 1, ',', '.') }}</strong>
                                        </td>
                                        <td class="px-5 py-3 text-right tabular-nums whitespace-nowrap text-stone-700 dark:text-stone-300">
                                            Rp {{ number_format((float) ($m->cost ?? 0), 0, ',', '.') }}
                                        </td>
                                        <td class="px-5 py-3 text-xs">
                                            <div class="font-mono text-[11px] text-stone-700 dark:text-stone-300">{{ $m->reference ?: '-' }}</div>
                                            <div class="text-[11px] text-stone-500 dark:text-stone-400 truncate max-w-xs" title="{{ $m->notes }}">
                                                {{ $m->notes ?: '-' }}{{ $m->user ? ' · ' . $m->user->name : '' }}
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-6 py-12 text-center text-xs text-stone-400">
                                            Belum ada riwayat mutasi stok.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($mutations->hasPages())
                        <div class="px-5 py-3.5 border-t border-stone-200/80 dark:border-white/10">
                            {{ $mutations->links() }}
                        </div>
                    @endif
                @endif

            </div>
        </main>
    </div>

    {{-- ===================================================================== --}}
    {{-- MODAL 1: TAMBAH / EDIT BAHAN BAKU                                     --}}
    {{-- ===================================================================== --}}
    @if($showFormModal)
        @php
            $formBuyUnits = $this->compatibleBuyUnitsFor($unit);
            $previewUnitCost = app(\App\Services\IngredientService::class)->calculateCostPerUnit(
                is_numeric($buy_price) ? (float) $buy_price : 0,
                is_numeric($buy_amount) ? (float) $buy_amount : 1,
                $buy_unit,
                $unit
            );
            $modalCategories = in_array($category, $categoryOptions, true)
                ? $categoryOptions
                : array_merge([$category], $categoryOptions);
        @endphp
        <div wire:key="form-modal-{{ $editingId ?? 'new' }}"
             class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true" x-data @keydown.window.escape="$wire.closeFormModal()">
            <div class="flex items-center justify-center min-h-screen px-4 py-6">
                <div class="fixed inset-0 bg-stone-950/50 backdrop-blur-[2px]" wire:click="closeFormModal"></div>

                <div class="relative bg-white dark:bg-[#151B19] rounded-2xl max-w-lg w-full border border-stone-200/80 dark:border-white/10 shadow-xl overflow-hidden">
                    <form wire:submit.prevent="saveIngredient">
                        <div class="px-5 sm:px-6 py-4 border-b border-stone-200/80 dark:border-white/10 flex items-center justify-between">
                            <div>
                                <h3 class="text-sm sm:text-base font-semibold text-stone-900 dark:text-white">{{ $isEdit ? 'Edit Bahan Baku' : 'Tambah Bahan Baku' }}</h3>
                                <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">Terhubung otomatis dengan Kalkulator HPP &amp; potongan stok POS</p>
                            </div>
                            <button type="button" wire:click="closeFormModal" class="p-1.5 rounded-lg text-stone-400 hover:text-stone-700 dark:hover:text-stone-200 cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>

                        <div class="p-5 sm:p-6 space-y-4">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                                <div class="sm:col-span-2">
                                    <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Nama Bahan Baku</label>
                                    <input type="text" wire:model="name" placeholder="Contoh: Biji Kopi House Blend, Susu UHT Full Cream"
                                           class="w-full px-3 py-2 text-sm rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                                    @error('name') <span class="text-xs text-rose-600 dark:text-rose-400 mt-1 block">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Kategori</label>
                                    <select wire:model="category"
                                            class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                                        @foreach($modalCategories as $catOpt)
                                            <option value="{{ $catOpt }}">{{ $catOpt }}</option>
                                        @endforeach
                                    </select>
                                    @error('category') <span class="text-xs text-rose-600 dark:text-rose-400 mt-1 block">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Satuan Stok / Resep</label>
                                    <select wire:model.live="unit"
                                            class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                                        <option value="gram">Gram (gr)</option>
                                        <option value="ml">Mililiter (ml)</option>
                                        <option value="pcs">Pcs / Buah</option>
                                        <option value="sachet">Sachet</option>
                                    </select>
                                </div>

                                @if(!$isEdit)
                                    <div>
                                        <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Stok Awal ({{ $unit }})</label>
                                        <input type="number" step="any" min="0" wire:model="stock"
                                               class="w-full px-3 py-2 text-sm font-semibold tabular-nums rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                                        @error('stock') <span class="text-xs text-rose-600 dark:text-rose-400 mt-1 block">{{ $message }}</span> @enderror
                                    </div>
                                @endif

                                <div class="{{ $isEdit ? 'sm:col-span-2' : '' }}">
                                    <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Batas Stok Minimum ({{ $unit }})</label>
                                    <input type="number" step="any" min="0" wire:model="min_stock"
                                           class="w-full px-3 py-2 text-sm font-semibold tabular-nums rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                                    @error('min_stock') <span class="text-xs text-rose-600 dark:text-rose-400 mt-1 block">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            {{-- Harga Beli Supplier --}}
                            <div class="p-3.5 rounded-xl bg-stone-50 dark:bg-white/[0.03] border border-stone-200/80 dark:border-white/10 space-y-2.5">
                                <label class="block text-xs font-semibold text-stone-800 dark:text-stone-200">Harga Beli Supplier (untuk HPP)</label>
                                <div class="flex items-center gap-2">
                                    <div class="relative flex-1"
                                         x-data="{
                                             raw: @entangle('buy_price').live,
                                             display: '',
                                             format(val) {
                                                 let clean = String(val ?? '').replace(/\D/g, '');
                                                 this.display = clean ? new Intl.NumberFormat('id-ID').format(clean) : '';
                                                 this.raw = clean ? parseInt(clean, 10) : 0;
                                             },
                                             init() {
                                                 this.display = this.raw ? new Intl.NumberFormat('id-ID').format(Math.round(this.raw)) : '';
                                                 this.$watch('raw', (v) => {
                                                     let clean = String(Math.round(Number(v) || 0)).replace(/\D/g, '');
                                                     let fmt = clean && Number(clean) > 0 ? new Intl.NumberFormat('id-ID').format(clean) : '';
                                                     if (this.display !== fmt) this.display = fmt;
                                                 });
                                             }
                                         }">
                                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-xs font-medium text-stone-400 pointer-events-none">Rp</span>
                                        <input type="text" inputmode="numeric" x-model="display" @input="format($event.target.value)" placeholder="150.000"
                                               class="w-full pl-9 pr-3 py-2 text-sm font-semibold tabular-nums rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                                    </div>
                                    <span class="text-xs text-stone-400">/</span>
                                    <input type="number" step="any" min="0.01" wire:model.live.debounce.250ms="buy_amount"
                                           class="w-20 px-2.5 py-2 text-sm font-semibold text-center tabular-nums rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                                    <select wire:model.live="buy_unit"
                                            class="w-24 px-2.5 py-2 text-xs font-medium rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                                        @foreach($formBuyUnits as $uKey => $uLabel)
                                            <option value="{{ $uKey }}">{{ $uLabel }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('buy_price') <span class="text-xs text-rose-600 dark:text-rose-400 block">{{ $message }}</span> @enderror
                                @error('buy_amount') <span class="text-xs text-rose-600 dark:text-rose-400 block">{{ $message }}</span> @enderror
                                <div class="flex items-center justify-between text-[11px] text-stone-500 dark:text-stone-400 tabular-nums">
                                    <span>Modal per {{ $unit }}:</span>
                                    <strong class="text-[#102F15] dark:text-[#D8CBB7]">Rp {{ number_format($previewUnitCost, fmod($previewUnitCost, 1) == 0 ? 0 : 1, ',', '.') }} / {{ $unit }}</strong>
                                </div>
                                @if($isEdit)
                                    <p class="text-[11px] text-stone-400">Perubahan harga beli otomatis menyinkronkan HPP menu terkait. Untuk mengubah jumlah stok, gunakan + Restok, Waste, atau Stok Opname.</p>
                                @endif
                            </div>
                        </div>

                        <div class="px-5 sm:px-6 py-3.5 bg-stone-50/70 dark:bg-white/[0.02] border-t border-stone-200/80 dark:border-white/10 flex justify-end gap-2">
                            <button type="button" wire:click="closeFormModal"
                                    class="px-4 py-2 rounded-lg border border-stone-200 dark:border-white/10 text-xs font-medium text-stone-700 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-white/10 cursor-pointer">
                                Batal
                            </button>
                            <button type="submit" wire:loading.attr="disabled" wire:target="saveIngredient"
                                    class="px-4 py-2 rounded-lg bg-[#102F15] hover:bg-[#194320] dark:bg-[#D8CBB7] dark:hover:bg-white text-white dark:text-[#0D1A0F] text-xs font-semibold cursor-pointer disabled:opacity-60">
                                <span wire:loading.remove wire:target="saveIngredient">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Bahan Baku' }}</span>
                                <span wire:loading wire:target="saveIngredient">Menyimpan...</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    {{-- ===================================================================== --}}
    {{-- MODAL 2: RESTOK (BELANJA MASUK)                                       --}}
    {{-- ===================================================================== --}}
    @if($showRestockModal)
        @php
            $svc = app(\App\Services\IngredientService::class);
            $restockUnits = $this->compatibleBuyUnitsFor($restockStockUnit);
            $addedPreview = $svc->convertAmountToStockUnit(is_numeric($restockQty) ? (float) $restockQty : 0, $restockBuyUnit, $restockStockUnit);
            $newStockPreview = $restockCurrentStock + $addedPreview;
            $newCostPreview = $svc->calculateCostPerUnit(
                is_numeric($restockTotalPrice) ? (float) $restockTotalPrice : 0,
                is_numeric($restockQty) ? (float) $restockQty : 1,
                $restockBuyUnit,
                $restockStockUnit
            );
        @endphp
        <div wire:key="restock-modal-{{ $restockIngredientId ?? 0 }}"
             class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true" x-data @keydown.window.escape="$wire.closeRestockModal()">
            <div class="flex items-center justify-center min-h-screen px-4 py-6">
                <div class="fixed inset-0 bg-stone-950/50 backdrop-blur-[2px]" wire:click="closeRestockModal"></div>

                <div class="relative bg-white dark:bg-[#151B19] rounded-2xl max-w-md w-full border border-stone-200/80 dark:border-white/10 shadow-xl overflow-hidden">
                    <form wire:submit.prevent="submitRestock">
                        <div class="px-5 py-4 border-b border-stone-200/80 dark:border-white/10 flex items-center justify-between">
                            <div>
                                <h3 class="text-sm sm:text-base font-semibold text-stone-900 dark:text-white">Catat Restok / Belanja</h3>
                                <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">{{ $restockIngredientName }}</p>
                            </div>
                            <button type="button" wire:click="closeRestockModal" class="p-1.5 rounded-lg text-stone-400 hover:text-stone-700 dark:hover:text-stone-200 cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>

                        <div class="p-5 space-y-4">
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Jumlah Dibeli</label>
                                    <input type="number" step="any" min="0.01" wire:model.live.debounce.250ms="restockQty"
                                           class="w-full px-3 py-2 text-sm font-semibold tabular-nums rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                                    @error('restockQty') <span class="text-xs text-rose-600 dark:text-rose-400 mt-1 block">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Satuan Beli</label>
                                    <select wire:model.live="restockBuyUnit"
                                            class="w-full px-3 py-2 text-sm font-medium rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                                        @foreach($restockUnits as $uKey => $uLabel)
                                            <option value="{{ $uKey }}">{{ $uLabel }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div x-data="{
                                     raw: @entangle('restockTotalPrice').live,
                                     display: '',
                                     format(val) {
                                         let clean = String(val ?? '').replace(/\D/g, '');
                                         this.display = clean ? new Intl.NumberFormat('id-ID').format(clean) : '';
                                         this.raw = clean ? parseInt(clean, 10) : 0;
                                     },
                                     init() {
                                         this.display = this.raw ? new Intl.NumberFormat('id-ID').format(Math.round(this.raw)) : '';
                                         this.$watch('raw', (v) => {
                                             let clean = String(Math.round(Number(v) || 0)).replace(/\D/g, '');
                                             let fmt = clean && Number(clean) > 0 ? new Intl.NumberFormat('id-ID').format(clean) : '';
                                             if (this.display !== fmt) this.display = fmt;
                                         });
                                     }
                                 }">
                                <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Total Harga Nota Belanja</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-xs font-semibold text-stone-400 pointer-events-none">Rp</span>
                                    <input type="text" inputmode="numeric" x-model="display" @input="format($event.target.value)" placeholder="150.000"
                                           class="w-full pl-9 pr-3 py-2 text-sm font-semibold tabular-nums rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                                </div>
                                @error('restockTotalPrice') <span class="text-xs text-rose-600 dark:text-rose-400 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div class="p-3.5 rounded-xl bg-emerald-50/70 dark:bg-emerald-950/25 border border-emerald-200/80 dark:border-emerald-800/50 space-y-1 text-xs tabular-nums">
                                <div class="flex justify-between">
                                    <span class="text-stone-600 dark:text-stone-300">Stok bertambah:</span>
                                    <strong class="text-emerald-700 dark:text-emerald-400">+{{ number_format($addedPreview, 0, ',', '.') }} {{ $restockStockUnit }}</strong>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-stone-600 dark:text-stone-300">Estimasi stok baru:</span>
                                    <strong class="text-stone-900 dark:text-white">{{ number_format($newStockPreview, 0, ',', '.') }} {{ $restockStockUnit }}</strong>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-stone-600 dark:text-stone-300">Modal satuan baru:</span>
                                    <strong class="text-stone-900 dark:text-white">Rp {{ number_format($newCostPreview, fmod($newCostPreview, 1) == 0 ? 0 : 1, ',', '.') }} / {{ $restockStockUnit }}</strong>
                                </div>
                            </div>

                            <label class="flex items-start gap-2.5 cursor-pointer select-none">
                                <input type="checkbox" wire:model="restockSyncHpp" class="mt-0.5 rounded border-stone-300 text-[#102F15] focus:ring-[#102F15]">
                                <span class="text-xs text-stone-600 dark:text-stone-300 leading-snug">
                                    Perbarui Harga Beli Terakhir &amp; otomatis hitung ulang HPP menu yang memakai bahan ini
                                </span>
                            </label>

                            <div>
                                <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Catatan / Nama Supplier (opsional)</label>
                                <input type="text" wire:model="restockNotes" placeholder="Contoh: Belanja Supplier Kopi Brebes"
                                       class="w-full px-3 py-2 text-xs rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                            </div>
                        </div>

                        <div class="px-5 py-3.5 bg-stone-50/70 dark:bg-white/[0.02] border-t border-stone-200/80 dark:border-white/10 flex justify-end gap-2">
                            <button type="button" wire:click="closeRestockModal"
                                    class="px-4 py-2 rounded-lg border border-stone-200 dark:border-white/10 text-xs font-medium text-stone-700 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-white/10 cursor-pointer">
                                Batal
                            </button>
                            <button type="submit" wire:loading.attr="disabled" wire:target="submitRestock"
                                    class="px-4 py-2 rounded-lg bg-[#102F15] hover:bg-[#194320] dark:bg-[#D8CBB7] dark:hover:bg-white text-white dark:text-[#0D1A0F] text-xs font-semibold cursor-pointer disabled:opacity-60">
                                <span wire:loading.remove wire:target="submitRestock">Simpan Restok</span>
                                <span wire:loading wire:target="submitRestock">Menyimpan...</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    {{-- ===================================================================== --}}
    {{-- MODAL 3: CATAT WASTE / BAHAN RUSAK                                    --}}
    {{-- ===================================================================== --}}
    @if($showWasteModal)
        @php
            $wasteLossPreview = (is_numeric($wasteQty) ? (float) $wasteQty : 0) * $wasteCostPerUnit;
        @endphp
        <div wire:key="waste-modal-{{ $wasteIngredientId ?? 0 }}"
             class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true" x-data @keydown.window.escape="$wire.closeWasteModal()">
            <div class="flex items-center justify-center min-h-screen px-4 py-6">
                <div class="fixed inset-0 bg-stone-950/50 backdrop-blur-[2px]" wire:click="closeWasteModal"></div>

                <div class="relative bg-white dark:bg-[#151B19] rounded-2xl max-w-md w-full border border-stone-200/80 dark:border-white/10 shadow-xl overflow-hidden">
                    <form wire:submit.prevent="submitWaste">
                        <div class="px-5 py-4 border-b border-stone-200/80 dark:border-white/10 flex items-center justify-between">
                            <div>
                                <h3 class="text-sm sm:text-base font-semibold text-stone-900 dark:text-white">Catat Waste / Bahan Rusak</h3>
                                <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">{{ $wasteIngredientName }} (Stok: {{ number_format($wasteCurrentStock, 0, ',', '.') }} {{ $wasteStockUnit }})</p>
                            </div>
                            <button type="button" wire:click="closeWasteModal" class="p-1.5 rounded-lg text-stone-400 hover:text-stone-700 dark:hover:text-stone-200 cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>

                        <div class="p-5 space-y-4">
                            <div>
                                <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Jumlah Terbuang ({{ $wasteStockUnit }})</label>
                                <div class="relative">
                                    <input type="number" step="any" min="0.01" wire:model.live.debounce.250ms="wasteQty" placeholder="0"
                                           class="w-full pl-3 pr-14 py-2 text-sm font-semibold tabular-nums rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white focus:outline-none focus:border-rose-500">
                                    <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-stone-400 pointer-events-none">{{ $wasteStockUnit }}</span>
                                </div>
                                @error('wasteQty') <span class="text-xs text-rose-600 dark:text-rose-400 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Alasan</label>
                                <div class="grid grid-cols-2 gap-1.5">
                                    @foreach (['Basi / Kadaluarsa', 'Tumpah / Gagal Buat', 'Rusak / Pecah', 'Tester / QC Barista'] as $reasonOpt)
                                        <button type="button" wire:click="$set('wasteReason', '{{ $reasonOpt }}')"
                                                class="px-2.5 py-2 rounded-lg border text-xs font-medium text-left transition-colors cursor-pointer {{ $wasteReason === $reasonOpt
                                                    ? 'border-rose-500 bg-rose-50 dark:bg-rose-950/30 text-rose-700 dark:text-rose-300 font-semibold'
                                                    : 'border-stone-200 dark:border-white/10 text-stone-600 dark:text-stone-300 hover:bg-stone-50 dark:hover:bg-white/5' }}">
                                            {{ $reasonOpt }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Keterangan Tambahan (opsional)</label>
                                <input type="text" wire:model="wasteCustomNote" placeholder="Contoh: Susu dingin lupa masuk chiller"
                                       class="w-full px-3 py-2 text-xs rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                            </div>

                            @if($wasteLossPreview > 0)
                                <div class="px-3.5 py-2.5 rounded-xl bg-rose-50/80 dark:bg-rose-950/25 border border-rose-200/80 dark:border-rose-800/50 flex items-center justify-between text-xs tabular-nums">
                                    <span class="text-rose-700 dark:text-rose-300">Estimasi nilai kerugian:</span>
                                    <strong class="text-rose-700 dark:text-rose-300">-Rp {{ number_format($wasteLossPreview, 0, ',', '.') }}</strong>
                                </div>
                            @endif
                        </div>

                        <div class="px-5 py-3.5 bg-stone-50/70 dark:bg-white/[0.02] border-t border-stone-200/80 dark:border-white/10 flex justify-end gap-2">
                            <button type="button" wire:click="closeWasteModal"
                                    class="px-4 py-2 rounded-lg border border-stone-200 dark:border-white/10 text-xs font-medium text-stone-700 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-white/10 cursor-pointer">
                                Batal
                            </button>
                            <button type="submit" wire:loading.attr="disabled" wire:target="submitWaste"
                                    class="px-4 py-2 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold cursor-pointer disabled:opacity-60">
                                <span wire:loading.remove wire:target="submitWaste">Kurangi Stok</span>
                                <span wire:loading wire:target="submitWaste">Menyimpan...</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    {{-- ===================================================================== --}}
    {{-- MODAL 4: HUBUNGKAN KE BANYAK MENU (BULK RECIPE LINKER)                --}}
    {{-- ===================================================================== --}}
    @if($showLinkMenusModal)
        <div wire:key="link-menus-modal-{{ $linkIngredientId ?? 0 }}"
             class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true" x-data @keydown.window.escape="$wire.closeLinkMenusModal()">
            <div class="flex items-center justify-center min-h-screen px-4 py-6">
                <div class="fixed inset-0 bg-stone-950/50 backdrop-blur-[2px]" wire:click="closeLinkMenusModal"></div>

                <div class="relative bg-white dark:bg-[#151B19] rounded-2xl max-w-2xl w-full border border-stone-200/80 dark:border-white/10 shadow-xl overflow-hidden flex flex-col max-h-[88vh]">
                    <form wire:submit.prevent="saveLinkMenus" class="flex flex-col max-h-[88vh]">
                        {{-- Modal Header --}}
                        <div class="px-5 sm:px-6 py-4 border-b border-stone-200/80 dark:border-white/10 flex items-center justify-between gap-3 shrink-0">
                            <div class="min-w-0">
                                <h3 class="text-sm sm:text-base font-semibold text-stone-900 dark:text-white truncate">
                                    Hubungkan ke Menu — {{ $linkIngredientName }}
                                </h3>
                                <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5 tabular-nums">
                                    Centang semua menu yang memakai bahan ini &middot; Modal Rp {{ number_format($linkIngredientCostPerUnit, fmod($linkIngredientCostPerUnit, 1) == 0 ? 0 : 1, ',', '.') }} / {{ $linkIngredientUnit }}
                                </p>
                            </div>
                            <button type="button" wire:click="closeLinkMenusModal" class="p-1.5 rounded-lg text-stone-400 hover:text-stone-700 dark:hover:text-stone-200 cursor-pointer shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>

                        {{-- Toolbar: Default Takaran + Filter Menu --}}
                        <div class="px-5 sm:px-6 py-3.5 bg-stone-50/70 dark:bg-white/[0.02] border-b border-stone-200/80 dark:border-white/10 space-y-3 shrink-0">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 p-2.5 rounded-xl bg-white dark:bg-[#1B2220] border border-stone-200/80 dark:border-white/10">
                                <div class="flex items-center gap-2 text-xs">
                                    <span class="font-medium text-stone-600 dark:text-stone-300 whitespace-nowrap">Takaran Default:</span>
                                    <div class="relative w-28">
                                        <input type="number" step="any" min="0.01" wire:model.live="linkDefaultAmount"
                                               class="w-full h-8 pl-2.5 pr-11 text-xs font-semibold tabular-nums rounded-lg border border-stone-200 dark:border-white/10 bg-stone-50 dark:bg-[#141A18] text-stone-900 dark:text-white focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                                        <span class="absolute right-2 top-1/2 -translate-y-1/2 text-[10px] text-stone-400 pointer-events-none">{{ $linkIngredientUnit }}</span>
                                    </div>
                                </div>
                                <button type="button" wire:click="applyDefaultAmountToSelected"
                                        @if($linkSelectedCount === 0) disabled @endif
                                        class="px-3 py-1.5 rounded-lg border border-stone-200 dark:border-white/10 text-stone-700 dark:text-stone-200 hover:bg-stone-100 dark:hover:bg-white/10 text-[11px] font-medium transition-colors cursor-pointer disabled:opacity-40 disabled:cursor-not-allowed">
                                    Terapkan ke {{ $linkSelectedCount }} menu tercentang
                                </button>
                            </div>

                            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                                <select wire:model.live="linkMenuCategory" aria-label="Filter Kategori Menu"
                                        class="h-9 px-3 text-xs font-medium rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] text-stone-900 dark:text-stone-100 focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7] cursor-pointer">
                                    <option value="">Semua Kategori Menu</option>
                                    @foreach($linkProductCategories as $pCat)
                                        <option value="{{ $pCat->id }}">{{ $pCat->name }}</option>
                                    @endforeach
                                </select>

                                <div class="relative flex-1">
                                    <input type="text" wire:model.live.debounce.250ms="linkMenuSearch"
                                           placeholder="Cari nama menu..."
                                           class="w-full h-9 pl-8 pr-3 text-xs rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] text-stone-900 dark:text-stone-100 placeholder-stone-400 focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                                    <svg class="w-3.5 h-3.5 text-stone-400 absolute left-2.5 top-2.5 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                </div>

                                <div class="flex items-center gap-1 shrink-0">
                                    <button type="button" wire:click="selectAllVisibleLinkMenus"
                                            class="h-9 px-2.5 rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] hover:bg-stone-100 dark:hover:bg-white/10 text-[11px] font-medium text-stone-700 dark:text-stone-300 cursor-pointer">
                                        Pilih Semua
                                    </button>
                                    <button type="button" wire:click="clearVisibleLinkMenus"
                                            class="h-9 px-2.5 rounded-lg text-[11px] font-medium text-stone-500 hover:text-stone-900 dark:hover:text-white cursor-pointer">
                                        Lepas
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- Scrollable Checklist of Menus --}}
                        <div class="overflow-y-auto flex-1 divide-y divide-stone-100 dark:divide-white/[0.06]">
                            @forelse($linkProducts as $prod)
                                @php
                                    $isChecked = !empty($linkSelected[$prod->id]);
                                    $rowAmt = $linkAmounts[$prod->id] ?? '';
                                    $rowCost = ($isChecked && is_numeric($rowAmt)) ? round((float) $rowAmt * $linkIngredientCostPerUnit) : 0;
                                @endphp
                                <div wire:key="link-prod-{{ $prod->id }}"
                                     class="px-5 sm:px-6 py-2.5 flex items-center justify-between gap-3 transition-colors {{ $isChecked ? 'bg-emerald-50/40 dark:bg-emerald-950/15' : 'hover:bg-stone-50/70 dark:hover:bg-white/[0.02]' }}">
                                    <button type="button"
                                            wire:click="toggleLinkMenu({{ $prod->id }})"
                                            class="flex items-center gap-3 min-w-0 flex-1 text-left cursor-pointer">
                                        <span class="w-4 h-4 rounded flex items-center justify-center border shrink-0 transition-colors {{ $isChecked
                                            ? 'bg-[#102F15] border-[#102F15] dark:bg-[#D8CBB7] dark:border-[#D8CBB7] text-white dark:text-[#0D1A0F]'
                                            : 'border-stone-300 dark:border-white/20 bg-white dark:bg-[#1B2220]' }}">
                                            @if($isChecked)
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                            @endif
                                        </span>
                                        <div class="min-w-0">
                                            <div class="text-xs sm:text-[13px] font-medium text-stone-900 dark:text-stone-100 truncate">{{ $prod->name }}</div>
                                            <div class="text-[11px] text-stone-400 truncate">
                                                {{ $prod->category?->name ?? 'Tanpa Kategori' }} &middot; Jual Rp {{ number_format((float) $prod->price, 0, ',', '.') }}
                                            </div>
                                        </div>
                                    </button>

                                    @if($isChecked)
                                        <div class="flex items-center gap-2.5 shrink-0">
                                            <div class="relative w-28">
                                                <input type="number" step="any" min="0.01"
                                                       wire:model.live.debounce.250ms="linkAmounts.{{ $prod->id }}"
                                                       aria-label="Takaran {{ $prod->name }}"
                                                       class="w-full h-8 pl-2.5 pr-11 text-xs font-semibold tabular-nums rounded-lg border border-[#102F15]/40 dark:border-[#D8CBB7]/40 bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                                                <span class="absolute right-2 top-1/2 -translate-y-1/2 text-[10px] text-stone-400 pointer-events-none">{{ $linkIngredientUnit }}</span>
                                            </div>
                                            <div class="w-20 text-right tabular-nums text-[11px] font-semibold text-emerald-700 dark:text-emerald-400 hidden sm:block">
                                                Rp {{ number_format($rowCost, 0, ',', '.') }}
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-[11px] text-stone-400 shrink-0">Belum terhubung</span>
                                    @endif
                                </div>
                            @empty
                                <div class="px-6 py-10 text-center text-xs text-stone-400">
                                    Menu tidak ditemukan.
                                </div>
                            @endforelse
                        </div>

                        {{-- Modal Footer --}}
                        <div class="px-5 sm:px-6 py-3.5 bg-stone-50/70 dark:bg-white/[0.02] border-t border-stone-200/80 dark:border-white/10 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 shrink-0">
                            <div class="text-[11px] text-stone-500 dark:text-stone-400">
                                <strong class="text-stone-800 dark:text-stone-200 tabular-nums">{{ $linkSelectedCount }} menu dipilih</strong> &middot; HPP otomatis terhitung ulang, harga jual tetap.
                            </div>
                            <div class="flex items-center justify-end gap-2">
                                <button type="button" wire:click="closeLinkMenusModal"
                                        class="px-4 py-2 rounded-lg border border-stone-200 dark:border-white/10 text-xs font-medium text-stone-700 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-white/10 cursor-pointer">
                                    Batal
                                </button>
                                <button type="submit" wire:loading.attr="disabled" wire:target="saveLinkMenus"
                                        class="px-4 py-2 rounded-lg bg-[#102F15] hover:bg-[#194320] dark:bg-[#D8CBB7] dark:hover:bg-white text-white dark:text-[#0D1A0F] text-xs font-semibold cursor-pointer disabled:opacity-60">
                                    <span wire:loading.remove wire:target="saveLinkMenus">Simpan Tautan ({{ $linkSelectedCount }})</span>
                                    <span wire:loading wire:target="saveLinkMenus">Menyimpan...</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
