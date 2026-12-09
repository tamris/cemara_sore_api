<div class="min-h-screen bg-[#F7F7F5] dark:bg-[#0D1110] transition-colors duration-200">
    @include('livewire.includes.sidebar')

    <div class="main-content-layout flex flex-col min-h-screen">
        @include('livewire.includes.header', ['title' => $isAdmin ? 'Shift Kasir' : 'Shift Saya'])

        <main class="p-4 sm:p-6 max-w-[1440px] w-full mx-auto space-y-5 flex-1">

            @if (!$isAdmin)
                {{-- CASHIER VIEW --}}
                @if ($activeShift)
                    <div class="bg-white dark:bg-[#141A18] rounded-xl border border-stone-200/80 dark:border-white/10 p-5 space-y-4">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-stone-100 dark:border-white/5">
                            <div>
                                <div class="flex items-center gap-2">
                                    <h2 class="text-sm font-semibold text-stone-900 dark:text-stone-100">Shift Aktif</h2>
                                    <span class="px-2 py-0.5 rounded-md text-[11px] font-medium bg-emerald-50 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-300">Berjalan</span>
                                    <span class="font-mono text-xs text-stone-400">#SFT-{{ str_pad($activeShift->id, 5, '0', STR_PAD_LEFT) }}</span>
                                </div>
                                <p class="text-xs text-stone-500 mt-0.5">
                                    Dimulai {{ $activeShift->start_time ? $activeShift->start_time->translatedFormat('d M Y, H:i') : '-' }} WIB
                                </p>
                            </div>

                            <div class="flex items-center gap-2">
                                <a href="{{ route('print.shift', $activeShift->id) }}" target="_blank"
                                   class="px-3 py-1.5 rounded-lg border border-stone-200 dark:border-white/10 text-stone-700 dark:text-stone-200 hover:bg-stone-100 dark:hover:bg-white/5 text-xs font-medium">
                                    Ringkasan
                                </a>
                                <button type="button" wire:click="openEndShiftModal"
                                        class="px-3.5 py-1.5 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-medium cursor-pointer">
                                    Tutup Shift
                                </button>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3.5">
                            <div class="p-4 rounded-xl bg-[#F7F7F5] dark:bg-white/[0.03] border border-stone-200/60 dark:border-white/5">
                                <span class="text-xs text-stone-500">Modal Kas Awal</span>
                                <div class="text-xl font-semibold text-stone-900 dark:text-stone-100 tabular-nums mt-1">Rp {{ number_format($activeShift->starting_cash, 0, ',', '.') }}</div>
                            </div>
                            <div class="p-4 rounded-xl bg-[#F7F7F5] dark:bg-white/[0.03] border border-stone-200/60 dark:border-white/5">
                                <span class="text-xs text-stone-500">Penjualan Tunai</span>
                                <div class="text-xl font-semibold text-emerald-700 dark:text-emerald-400 tabular-nums mt-1">Rp {{ number_format($activeShift->cash_sales, 0, ',', '.') }}</div>
                            </div>
                            <div class="p-4 rounded-xl bg-[#F7F7F5] dark:bg-white/[0.03] border border-stone-200/60 dark:border-white/5">
                                <span class="text-xs text-stone-500">Non-Tunai (QRIS/Transfer)</span>
                                <div class="text-xl font-semibold text-stone-900 dark:text-stone-100 tabular-nums mt-1">Rp {{ number_format($activeShift->qris_sales + $activeShift->transfer_sales, 0, ',', '.') }}</div>
                            </div>
                            <div class="p-4 rounded-xl bg-[#EBF2EC] dark:bg-[#102F15]/40 border border-[#102F15]/15 dark:border-[#D8CBB7]/15">
                                <span class="text-xs text-[#102F15] dark:text-[#D8CBB7]">Kas Diharapkan di Laci</span>
                                <div class="text-xl font-semibold text-[#102F15] dark:text-white tabular-nums mt-1">Rp {{ number_format($activeShift->expected_cash, 0, ',', '.') }}</div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="bg-white dark:bg-[#141A18] rounded-xl border border-stone-200/80 dark:border-white/10 p-8 text-center">
                        <h3 class="text-sm font-semibold text-stone-900 dark:text-stone-100">Belum Ada Shift Aktif</h3>
                        <p class="text-xs text-stone-500 mt-1 max-w-sm mx-auto">Buka shift dan masukkan modal kas awal untuk mulai menerima transaksi di kasir.</p>
                        <button type="button" wire:click="openStartShiftModal"
                                class="mt-4 px-4 py-2 rounded-lg bg-[#102F15] hover:bg-[#194320] dark:bg-[#D8CBB7] dark:text-[#0D1A0F] text-white text-xs font-medium cursor-pointer">
                            Buka Shift Baru
                        </button>
                    </div>
                @endif

                {{-- Cashier History Table --}}
                <div class="bg-white dark:bg-[#141A18] rounded-xl border border-stone-200/80 dark:border-white/10 overflow-hidden">
                    <div class="px-5 py-3.5 border-b border-stone-200/80 dark:border-white/10">
                        <h3 class="text-sm font-semibold text-stone-900 dark:text-stone-100">Riwayat Shift Saya</h3>
                    </div>
                    <div tabindex="0" role="region" aria-label="Riwayat Shift Saya" class="admin-table-wrap">
                        <table class="w-full text-left border-collapse min-w-[780px]">
                            <thead class="bg-[#F7F7F5] dark:bg-white/[0.03] text-[11px] uppercase tracking-wider text-stone-500 font-medium border-b border-stone-200/80 dark:border-white/10">
                                <tr>
                                    <th class="px-5 py-3">Shift</th>
                                    <th class="px-5 py-3">Waktu</th>
                                    <th class="px-5 py-3 text-right">Modal</th>
                                    <th class="px-5 py-3 text-right">Tunai</th>
                                    <th class="px-5 py-3 text-right">Non-Tunai</th>
                                    <th class="px-5 py-3 text-right">Omset</th>
                                    <th class="px-5 py-3 text-right">Selisih</th>
                                    <th class="px-5 py-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-100 dark:divide-white/5 text-xs sm:text-[13px]">
                                @forelse ($shifts as $shift)
                                    <tr class="hover:bg-stone-50/80 dark:hover:bg-white/[0.02]">
                                        <td class="px-5 py-3.5 whitespace-nowrap">
                                            <span class="font-mono font-semibold text-stone-900 dark:text-stone-100 block">#SFT-{{ str_pad($shift->id, 5, '0', STR_PAD_LEFT) }}</span>
                                            <span class="inline-flex px-1.5 py-0.5 rounded text-[10px] font-medium mt-0.5 {{ $shift->status === 'open' ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-300' : 'bg-stone-100 text-stone-500 dark:bg-white/5 dark:text-stone-400' }}">
                                                {{ $shift->status === 'open' ? 'Aktif' : 'Ditutup' }}
                                            </span>
                                        </td>
                                        <td class="px-5 py-3.5 whitespace-nowrap">
                                            <span class="font-medium text-stone-800 dark:text-stone-200 block">{{ $shift->start_time ? $shift->start_time->format('d M Y') : '-' }}</span>
                                            <span class="text-[11px] text-stone-400 tabular-nums">{{ $shift->start_time?->format('H:i') }} &ndash; {{ $shift->end_time ? $shift->end_time->format('H:i') : 'Aktif' }}</span>
                                        </td>
                                        <td class="px-5 py-3.5 text-right tabular-nums text-stone-600 dark:text-stone-300">Rp {{ number_format($shift->starting_cash, 0, ',', '.') }}</td>
                                        <td class="px-5 py-3.5 text-right tabular-nums text-emerald-700 dark:text-emerald-400 font-medium">Rp {{ number_format($shift->cash_sales, 0, ',', '.') }}</td>
                                        <td class="px-5 py-3.5 text-right tabular-nums text-stone-600 dark:text-stone-300">Rp {{ number_format($shift->qris_sales + $shift->transfer_sales, 0, ',', '.') }}</td>
                                        <td class="px-5 py-3.5 text-right tabular-nums font-semibold text-stone-900 dark:text-stone-100">
                                            Rp {{ number_format($shift->total_sales, 0, ',', '.') }}
                                            <span class="block text-[11px] font-normal text-stone-400">{{ $shift->total_transactions }} nota</span>
                                        </td>
                                        <td class="px-5 py-3.5 text-right tabular-nums whitespace-nowrap">
                                            @if ($shift->status === 'closed')
                                                @php $diff = (float) $shift->difference; @endphp
                                                <span class="px-2 py-0.5 rounded-md text-[11px] font-medium {{ $diff == 0 ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-300' : ($diff < 0 ? 'bg-rose-50 text-rose-700 dark:bg-rose-950/50 dark:text-rose-300' : 'bg-amber-50 text-amber-700 dark:bg-amber-950/50 dark:text-amber-300') }}">
                                                    {{ $diff == 0 ? 'Pas' : ($diff < 0 ? '-Rp ' . number_format(abs($diff), 0, ',', '.') : '+Rp ' . number_format($diff, 0, ',', '.')) }}
                                                </span>
                                            @else
                                                <span class="text-xs text-stone-400">-</span>
                                            @endif
                                        </td>
                                        <td class="px-5 py-3.5 text-right">
                                            <button type="button" wire:click="openDetailModal({{ $shift->id }})"
                                                    class="px-2.5 py-1 rounded-md border border-stone-200 dark:border-white/10 text-stone-700 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-white/5 text-xs font-medium cursor-pointer">
                                                Detail
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="8" class="px-6 py-12 text-center text-xs text-stone-400">Belum ada riwayat shift.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if ($shifts->hasPages())
                        <div class="px-5 py-3.5 border-t border-stone-200/80 dark:border-white/10">{{ $shifts->links() }}</div>
                    @endif
                </div>

            @else
                {{-- ADMIN VIEW --}}
                <div class="bg-white dark:bg-[#141A18] rounded-xl border border-stone-200/80 dark:border-white/10 p-4 space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2.5">
                        <div class="flex flex-wrap items-center gap-1 p-1 bg-stone-100 dark:bg-white/[0.04] rounded-lg w-fit text-xs">
                            @foreach(['today' => 'Hari Ini', 'yesterday' => 'Kemarin', 'this_week' => 'Minggu Ini', 'this_month' => 'Bulan Ini', 'last_month' => 'Bulan Lalu'] as $key => $label)
                                <button type="button" wire:click="setQuickDate('{{ $key }}')"
                                        class="px-3 py-1.5 rounded-md font-medium transition-colors cursor-pointer {{ $activeQuickDate === $key ? 'bg-[#102F15] text-white dark:bg-[#D8CBB7] dark:text-[#0D1A0F]' : 'text-stone-600 dark:text-stone-400 hover:text-stone-900 dark:hover:text-stone-100' }}">
                                    {{ $label }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2.5">
                        <x-date-picker wire:model.live="dateFrom" label="Dari Tanggal" class="w-full" />
                        <x-date-picker wire:model.live="dateTo" label="Sampai Tanggal" class="w-full" />
                        <select wire:model.live="selectedUserId" aria-label="Filter Kasir"
                                class="px-3 py-2 text-xs font-medium rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] text-stone-900 dark:text-stone-100 cursor-pointer">
                            <option value="">Semua Kasir</option>
                            @foreach ($cashiers as $cashier)
                                <option value="{{ $cashier->id }}">{{ $cashier->name }}</option>
                            @endforeach
                        </select>
                        <select wire:model.live="selectedStatus" aria-label="Filter Status Shift"
                                class="px-3 py-2 text-xs font-medium rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] text-stone-900 dark:text-stone-100 cursor-pointer">
                            <option value="">Semua Status</option>
                            <option value="open">Aktif</option>
                            <option value="closed">Ditutup</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                    <div class="bg-white dark:bg-[#141A18] rounded-xl p-5 border border-stone-200/80 dark:border-white/10">
                        <span class="text-xs font-medium text-stone-500">Total Shift</span>
                        <div class="text-2xl font-semibold text-stone-900 dark:text-stone-100 tabular-nums mt-2">{{ number_format($totalShifts, 0, ',', '.') }}</div>
                    </div>
                    <div class="bg-white dark:bg-[#141A18] rounded-xl p-5 border border-stone-200/80 dark:border-white/10">
                        <span class="text-xs font-medium text-stone-500">Penjualan Tunai</span>
                        <div class="text-2xl font-semibold text-emerald-700 dark:text-emerald-400 tabular-nums mt-2">Rp {{ number_format($totalCashSales, 0, ',', '.') }}</div>
                    </div>
                    <div class="bg-white dark:bg-[#141A18] rounded-xl p-5 border border-stone-200/80 dark:border-white/10">
                        <span class="text-xs font-medium text-stone-500">Non-Tunai</span>
                        <div class="text-2xl font-semibold text-stone-900 dark:text-stone-100 tabular-nums mt-2">Rp {{ number_format($totalNonCashSales, 0, ',', '.') }}</div>
                    </div>
                    <div class="bg-white dark:bg-[#141A18] rounded-xl p-5 border border-stone-200/80 dark:border-white/10">
                        <span class="text-xs font-medium text-stone-500">Akumulasi Selisih</span>
                        <div class="text-2xl font-semibold tabular-nums mt-2 {{ $totalDifference == 0 ? 'text-emerald-700 dark:text-emerald-400' : ($totalDifference < 0 ? 'text-rose-600 dark:text-rose-400' : 'text-amber-600 dark:text-amber-400') }}">
                            {{ $totalDifference < 0 ? '-Rp ' . number_format(abs($totalDifference), 0, ',', '.') : ($totalDifference > 0 ? '+Rp ' . number_format($totalDifference, 0, ',', '.') : 'Rp 0') }}
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-[#141A18] rounded-xl border border-stone-200/80 dark:border-white/10 overflow-hidden">
                    <div class="px-5 py-3.5 border-b border-stone-200/80 dark:border-white/10">
                        <h3 class="text-sm font-semibold text-stone-900 dark:text-stone-100">Riwayat Shift & Rekap Kasir</h3>
                    </div>

                    <div tabindex="0" role="region" aria-label="Riwayat Shift Kasir" class="admin-table-wrap">
                        <table class="w-full text-left border-collapse min-w-[880px]">
                            <thead class="bg-[#F7F7F5] dark:bg-white/[0.03] text-[11px] uppercase tracking-wider text-stone-500 font-medium border-b border-stone-200/80 dark:border-white/10">
                                <tr>
                                    <th class="px-5 py-3">Shift</th>
                                    <th class="px-5 py-3">Kasir</th>
                                    <th class="px-5 py-3">Waktu</th>
                                    <th class="px-5 py-3 text-right">Modal</th>
                                    <th class="px-5 py-3 text-right">Tunai</th>
                                    <th class="px-5 py-3 text-right">Non-Tunai</th>
                                    <th class="px-5 py-3 text-right">Total Omset</th>
                                    <th class="px-5 py-3 text-right">Selisih Kas</th>
                                    <th class="px-5 py-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-100 dark:divide-white/5 text-xs sm:text-[13px]">
                                @forelse ($shifts as $shift)
                                    <tr class="hover:bg-stone-50/80 dark:hover:bg-white/[0.02]">
                                        <td class="px-5 py-3.5 whitespace-nowrap">
                                            <span class="font-mono font-semibold text-stone-900 dark:text-stone-100 block">#SFT-{{ str_pad($shift->id, 5, '0', STR_PAD_LEFT) }}</span>
                                            <span class="inline-flex px-1.5 py-0.5 rounded text-[10px] font-medium mt-0.5 {{ $shift->status === 'open' ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-300' : 'bg-stone-100 text-stone-500 dark:bg-white/5 dark:text-stone-400' }}">
                                                {{ $shift->status === 'open' ? 'Aktif' : 'Ditutup' }}
                                            </span>
                                        </td>
                                        <td class="px-5 py-3.5 font-medium text-stone-800 dark:text-stone-200 whitespace-nowrap">
                                            {{ $shift->user->name ?? '-' }}
                                        </td>
                                        <td class="px-5 py-3.5 whitespace-nowrap">
                                            <span class="font-medium text-stone-800 dark:text-stone-200 block">{{ $shift->start_time ? $shift->start_time->format('d M Y') : '-' }}</span>
                                            <span class="text-[11px] text-stone-400 tabular-nums">{{ $shift->start_time?->format('H:i') }} &ndash; {{ $shift->end_time ? $shift->end_time->format('H:i') : 'Aktif' }}</span>
                                        </td>
                                        <td class="px-5 py-3.5 text-right tabular-nums text-stone-600 dark:text-stone-300">Rp {{ number_format($shift->starting_cash, 0, ',', '.') }}</td>
                                        <td class="px-5 py-3.5 text-right tabular-nums text-emerald-700 dark:text-emerald-400 font-medium">Rp {{ number_format($shift->cash_sales, 0, ',', '.') }}</td>
                                        <td class="px-5 py-3.5 text-right tabular-nums text-stone-600 dark:text-stone-300">Rp {{ number_format($shift->qris_sales + $shift->transfer_sales, 0, ',', '.') }}</td>
                                        <td class="px-5 py-3.5 text-right tabular-nums font-semibold text-stone-900 dark:text-stone-100">
                                            Rp {{ number_format($shift->total_sales, 0, ',', '.') }}
                                            <span class="block text-[11px] font-normal text-stone-400">{{ $shift->total_transactions }} nota</span>
                                        </td>
                                        <td class="px-5 py-3.5 text-right tabular-nums whitespace-nowrap">
                                            @if ($shift->status === 'closed')
                                                @php $diff = (float) $shift->difference; @endphp
                                                <div class="text-[11px] text-stone-400">Fisik Rp {{ number_format($shift->actual_cash, 0, ',', '.') }}</div>
                                                <span class="inline-flex px-2 py-0.5 rounded-md text-[11px] font-medium mt-0.5 {{ $diff == 0 ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-300' : ($diff < 0 ? 'bg-rose-50 text-rose-700 dark:bg-rose-950/50 dark:text-rose-300' : 'bg-amber-50 text-amber-700 dark:bg-amber-950/50 dark:text-amber-300') }}">
                                                    {{ $diff == 0 ? 'Pas' : ($diff < 0 ? '-Rp ' . number_format(abs($diff), 0, ',', '.') : '+Rp ' . number_format($diff, 0, ',', '.')) }}
                                                </span>
                                            @else
                                                <span class="text-xs text-stone-400">Berjalan</span>
                                            @endif
                                        </td>
                                        <td class="px-5 py-3.5 text-right">
                                            <button type="button" wire:click="openDetailModal({{ $shift->id }})"
                                                    class="px-2.5 py-1 rounded-md border border-stone-200 dark:border-white/10 text-stone-700 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-white/5 text-xs font-medium cursor-pointer">
                                                Detail
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="9" class="px-6 py-12 text-center text-xs text-stone-400">Belum ada riwayat shift pada periode ini.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if ($shifts->hasPages())
                        <div class="px-5 py-3.5 border-t border-stone-200/80 dark:border-white/10">{{ $shifts->links() }}</div>
                    @endif
                </div>
            @endif
        </main>
    </div>

    {{-- Modal Buka Shift --}}
    @if ($showStartShiftModal)
        <div class="fixed inset-0 z-50 overflow-y-auto" @keydown.window.escape="$wire.closeStartShiftModal()" role="dialog" aria-modal="true">
            <div class="flex items-center justify-center min-h-screen p-4">
                <div class="fixed inset-0 bg-black/50 backdrop-blur-xs" wire:click="closeStartShiftModal"></div>
                <div class="relative bg-white dark:bg-[#151B19] rounded-2xl w-full max-w-md border border-stone-200 dark:border-white/10 shadow-xl overflow-hidden">
                    <div class="px-5 py-4 border-b border-stone-200/80 dark:border-white/10 flex items-center justify-between">
                        <div>
                            <h3 class="text-sm font-semibold text-stone-900 dark:text-stone-100">Buka Shift Kasir</h3>
                            <p class="text-xs text-stone-500 mt-0.5">{{ auth()->user()->name }}</p>
                        </div>
                        <button type="button" wire:click="closeStartShiftModal" aria-label="Tutup" class="text-stone-400 hover:text-stone-700 p-1.5 rounded-lg cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>
                    <div class="p-5 space-y-4">
                        <div>
                            <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Modal Kas Awal di Laci</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-sm text-stone-400">Rp</span>
                                <input type="text" wire:model.live="formattedStartingCash" placeholder="0" autofocus
                                       class="w-full pl-10 pr-4 py-2.5 text-lg font-semibold tabular-nums rounded-xl border border-stone-200 dark:border-white/10 bg-white dark:bg-white/[0.03] text-stone-900 dark:text-stone-100 focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                            </div>
                        </div>
                        <div class="grid grid-cols-4 gap-2">
                            @foreach([50000 => '50 Rb', 100000 => '100 Rb', 200000 => '200 Rb', 500000 => '500 Rb'] as $amt => $lbl)
                                <button type="button" wire:click="setStartingCashPreset({{ $amt }})"
                                        class="py-1.5 rounded-lg border border-stone-200 dark:border-white/10 hover:border-[#102F15] text-xs font-medium text-stone-700 dark:text-stone-200 cursor-pointer">
                                    {{ $lbl }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                    <div class="px-5 py-3.5 border-t border-stone-200/80 dark:border-white/10 flex justify-end gap-2">
                        <button type="button" wire:click="closeStartShiftModal" class="px-4 py-2 rounded-lg border border-stone-200 dark:border-white/10 text-xs font-medium text-stone-700 dark:text-stone-300 cursor-pointer">Batal</button>
                        <button type="button" wire:click="startShift" class="px-4 py-2 rounded-lg bg-[#102F15] hover:bg-[#194320] dark:bg-[#D8CBB7] dark:text-[#0D1A0F] text-white text-xs font-medium cursor-pointer">Mulai Shift</button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Modal Tutup Shift --}}
    @if ($showEndShiftModal && $activeShift)
        <div class="fixed inset-0 z-50 overflow-y-auto" @keydown.window.escape="$wire.closeEndShiftModal()" role="dialog" aria-modal="true">
            <div class="flex items-center justify-center min-h-screen p-4">
                <div class="fixed inset-0 bg-black/50 backdrop-blur-xs" wire:click="closeEndShiftModal"></div>
                <div class="relative bg-white dark:bg-[#151B19] rounded-2xl w-full max-w-lg border border-stone-200 dark:border-white/10 shadow-xl overflow-hidden">
                    <div class="px-5 py-4 border-b border-stone-200/80 dark:border-white/10 flex items-center justify-between">
                        <div>
                            <h3 class="text-sm font-semibold text-stone-900 dark:text-stone-100">Tutup Shift & Rekonsiliasi</h3>
                            <p class="text-xs text-stone-500 mt-0.5">#SFT-{{ str_pad($activeShift->id, 5, '0', STR_PAD_LEFT) }} &middot; {{ $activeShift->user->name ?? auth()->user()->name }}</p>
                        </div>
                        <button type="button" wire:click="closeEndShiftModal" aria-label="Tutup" class="text-stone-400 hover:text-stone-700 p-1.5 rounded-lg cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>

                    <div class="p-5 space-y-4 max-h-[75vh] overflow-y-auto">
                        <div class="p-4 rounded-xl bg-[#F7F7F5] dark:bg-white/[0.03] border border-stone-200/80 dark:border-white/10 space-y-1.5 text-xs tabular-nums">
                            <div class="flex justify-between text-stone-500"><span>Modal Awal</span><span class="font-medium text-stone-900 dark:text-stone-100">Rp {{ number_format($activeShift->starting_cash, 0, ',', '.') }}</span></div>
                            <div class="flex justify-between text-stone-500"><span>Penjualan Tunai</span><span class="font-medium text-emerald-700 dark:text-emerald-400">+Rp {{ number_format($activeShift->cash_sales, 0, ',', '.') }}</span></div>
                            <div class="flex justify-between pt-2 border-t border-stone-200/80 dark:border-white/10 font-semibold text-sm text-stone-900 dark:text-stone-100">
                                <span>Kas Diharapkan</span>
                                <span>Rp {{ number_format($activeShift->expected_cash, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-stone-400 pt-1 text-[11px]"><span>Non-Tunai (QRIS & Transfer)</span><span>Rp {{ number_format($activeShift->qris_sales + $activeShift->transfer_sales, 0, ',', '.') }}</span></div>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Uang Fisik Aktual di Laci</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-sm text-stone-400">Rp</span>
                                <input type="text" wire:model.live="formattedActualCash" placeholder="0" autofocus
                                       class="w-full pl-10 pr-4 py-2.5 text-lg font-semibold tabular-nums rounded-xl border border-stone-200 dark:border-white/10 bg-white dark:bg-white/[0.03] text-stone-900 dark:text-stone-100 focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                            </div>
                        </div>

                        <div class="p-3 rounded-xl border text-xs flex items-center justify-between tabular-nums {{ $shiftDifference == 0 ? 'bg-emerald-50 dark:bg-emerald-950/30 border-emerald-200 dark:border-emerald-800/60 text-emerald-800 dark:text-emerald-300' : ($shiftDifference < 0 ? 'bg-rose-50 dark:bg-rose-950/30 border-rose-200 dark:border-rose-800/60 text-rose-800 dark:text-rose-300' : 'bg-amber-50 dark:bg-amber-950/30 border-amber-200 dark:border-amber-800/60 text-amber-800 dark:text-amber-300') }}">
                            <span class="font-medium">Selisih Kas</span>
                            <span class="font-semibold">
                                {{ $shiftDifference == 0 ? 'Pas (Rp 0)' : ($shiftDifference < 0 ? 'Kurang Rp ' . number_format(abs($shiftDifference), 0, ',', '.') : 'Lebih Rp ' . number_format($shiftDifference, 0, ',', '.')) }}
                            </span>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Catatan (Opsional)</label>
                            <textarea wire:model="shiftNotes" rows="2" placeholder="Catatan penutupan shift..."
                                      class="w-full px-3 py-2 text-xs rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-white/[0.03] text-stone-900 dark:text-stone-100 focus:outline-none focus:border-[#102F15]"></textarea>
                        </div>
                    </div>

                    <div class="px-5 py-3.5 border-t border-stone-200/80 dark:border-white/10 flex justify-end gap-2">
                        <button type="button" wire:click="closeEndShiftModal" class="px-4 py-2 rounded-lg border border-stone-200 dark:border-white/10 text-xs font-medium text-stone-700 dark:text-stone-300 cursor-pointer">Batal</button>
                        <button type="button" wire:click="endShift" class="px-4 py-2 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-medium cursor-pointer">Tutup Shift</button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Modal Detail Shift --}}
    @if ($showDetailModal && $selectedShift)
        <div class="fixed inset-0 z-50 overflow-y-auto" @keydown.window.escape="$wire.closeDetailModal()" role="dialog" aria-modal="true">
            <div class="flex items-center justify-center min-h-screen p-4">
                <div class="fixed inset-0 bg-black/50 backdrop-blur-xs" wire:click="closeDetailModal"></div>
                <div class="relative bg-white dark:bg-[#151B19] rounded-2xl w-full max-w-xl border border-stone-200 dark:border-white/10 shadow-xl overflow-hidden">
                    <div class="px-5 py-4 border-b border-stone-200/80 dark:border-white/10 flex items-center justify-between">
                        <div>
                            <h3 class="text-sm font-semibold text-stone-900 dark:text-stone-100 font-mono">#SFT-{{ str_pad($selectedShift->id, 5, '0', STR_PAD_LEFT) }}</h3>
                            <p class="text-xs text-stone-500 mt-0.5">Kasir: {{ $selectedShift->user->name ?? '-' }}</p>
                        </div>
                        <button type="button" wire:click="closeDetailModal" aria-label="Tutup" class="text-stone-400 hover:text-stone-700 p-1.5 rounded-lg cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>

                    <div class="p-5 space-y-4 max-h-[70vh] overflow-y-auto">
                        <div class="grid grid-cols-3 gap-3 p-3.5 rounded-xl bg-[#F7F7F5] dark:bg-white/[0.03] border border-stone-200/80 dark:border-white/10 text-xs">
                            <div>
                                <span class="text-stone-400 block">Buka</span>
                                <span class="font-medium text-stone-900 dark:text-stone-100 tabular-nums">{{ $selectedShift->start_time ? $selectedShift->start_time->format('d/m H:i') : '-' }}</span>
                            </div>
                            <div>
                                <span class="text-stone-400 block">Tutup</span>
                                <span class="font-medium text-stone-900 dark:text-stone-100 tabular-nums">{{ $selectedShift->end_time ? $selectedShift->end_time->format('d/m H:i') : 'Aktif' }}</span>
                            </div>
                            <div>
                                <span class="text-stone-400 block">Transaksi</span>
                                <span class="font-medium text-stone-900 dark:text-stone-100 tabular-nums">{{ $selectedShift->total_transactions }} nota</span>
                            </div>
                        </div>

                        <div class="p-4 rounded-xl border border-stone-200/80 dark:border-white/10 space-y-1.5 text-xs tabular-nums">
                            <div class="flex justify-between text-stone-500"><span>Modal Awal</span><span class="font-medium text-stone-900 dark:text-stone-100">Rp {{ number_format($selectedShift->starting_cash, 0, ',', '.') }}</span></div>
                            <div class="flex justify-between text-stone-500"><span>Penjualan Tunai</span><span class="font-medium text-emerald-700 dark:text-emerald-400">+Rp {{ number_format($selectedShift->cash_sales, 0, ',', '.') }}</span></div>
                            <div class="flex justify-between pt-2 border-t border-stone-100 dark:border-white/5 font-semibold text-stone-900 dark:text-stone-100">
                                <span>Kas Diharapkan</span><span>Rp {{ number_format($selectedShift->expected_cash, 0, ',', '.') }}</span>
                            </div>
                            @if ($selectedShift->status === 'closed')
                                @php $diff = (float) $selectedShift->difference; @endphp
                                <div class="flex justify-between text-stone-600 dark:text-stone-300"><span>Fisik Dihitung</span><span class="font-medium">Rp {{ number_format($selectedShift->actual_cash ?? 0, 0, ',', '.') }}</span></div>
                                <div class="flex justify-between pt-2 border-t border-stone-100 dark:border-white/5 font-semibold">
                                    <span>Selisih</span>
                                    <span class="{{ $diff == 0 ? 'text-emerald-700 dark:text-emerald-400' : ($diff < 0 ? 'text-rose-600' : 'text-amber-600') }}">
                                        {{ $diff == 0 ? 'Pas (Rp 0)' : ($diff < 0 ? 'Kurang Rp ' . number_format(abs($diff), 0, ',', '.') : 'Lebih Rp ' . number_format($diff, 0, ',', '.')) }}
                                    </span>
                                </div>
                            @endif
                        </div>

                        <div class="grid grid-cols-2 gap-3 text-xs tabular-nums">
                            <div class="p-3.5 rounded-xl bg-[#F7F7F5] dark:bg-white/[0.03] border border-stone-200/80 dark:border-white/10">
                                <span class="text-stone-400 block">QRIS</span>
                                <span class="text-sm font-semibold text-stone-900 dark:text-stone-100 mt-0.5 block">Rp {{ number_format($selectedShift->qris_sales, 0, ',', '.') }}</span>
                            </div>
                            <div class="p-3.5 rounded-xl bg-[#F7F7F5] dark:bg-white/[0.03] border border-stone-200/80 dark:border-white/10">
                                <span class="text-stone-400 block">Transfer</span>
                                <span class="text-sm font-semibold text-stone-900 dark:text-stone-100 mt-0.5 block">Rp {{ number_format($selectedShift->transfer_sales, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        @php
                            $cancelledTrx = $selectedShift->transactions()->where('status', 'cancelled')->get();
                        @endphp
                        @if($cancelledTrx->count() > 0)
                            <div class="p-3.5 rounded-xl bg-rose-50 dark:bg-rose-950/30 border border-rose-200 dark:border-rose-800/60 text-xs space-y-1.5">
                                <div class="flex justify-between font-semibold text-rose-700 dark:text-rose-300 tabular-nums">
                                    <span>Transaksi Void ({{ $cancelledTrx->count() }})</span>
                                    <span>Rp {{ number_format($cancelledTrx->sum('total'), 0, ',', '.') }}</span>
                                </div>
                                <div class="divide-y divide-rose-200/60 dark:divide-rose-800/40 pt-1 text-[11px]">
                                    @foreach($cancelledTrx as $cTrx)
                                        <div class="py-1 flex justify-between gap-2">
                                            <span class="truncate"><strong class="font-mono">{{ $cTrx->invoice_number }}</strong> &middot; {{ $cTrx->cancelled_reason ?: 'Void' }}</span>
                                            <span class="tabular-nums shrink-0">Rp {{ number_format($cTrx->total, 0, ',', '.') }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if (!empty($selectedShift->notes))
                            <div class="p-3.5 rounded-xl bg-[#F7F7F5] dark:bg-white/[0.03] border border-stone-200/80 dark:border-white/10 text-xs text-stone-600 dark:text-stone-300">
                                <span class="font-medium text-stone-900 dark:text-stone-100 block mb-0.5">Catatan Shift</span>
                                {{ $selectedShift->notes }}
                            </div>
                        @endif
                    </div>

                    <div class="px-5 py-3.5 border-t border-stone-200/80 dark:border-white/10 flex items-center justify-between">
                        <a href="{{ route('print.shift', $selectedShift->id) }}" target="_blank"
                           class="px-3.5 py-2 rounded-lg bg-[#102F15] hover:bg-[#194320] dark:bg-[#D8CBB7] dark:text-[#0D1A0F] text-white text-xs font-medium">
                            Cetak Rekap
                        </a>
                        <button type="button" wire:click="closeDetailModal"
                                class="px-4 py-2 rounded-lg border border-stone-200 dark:border-white/10 text-stone-700 dark:text-stone-300 text-xs font-medium cursor-pointer">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
