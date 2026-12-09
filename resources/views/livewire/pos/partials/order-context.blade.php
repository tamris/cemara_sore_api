@php $ctx = $contextKey ?? 'desktop'; @endphp

<div class="space-y-2.5">
    {{-- Order Type Segmented Control --}}
    <div class="grid grid-cols-3 gap-1 p-1 rounded-lg bg-stone-100 dark:bg-white/[0.05] border border-stone-200/60 dark:border-white/[0.06]">
        <button type="button" wire:click="setOrderType('dine_in')"
            class="py-1.5 px-2 rounded-md text-xs font-semibold transition-all flex items-center justify-center gap-1.5 cursor-pointer {{ $orderType === 'dine_in' ? 'bg-[#102F15] dark:bg-[#D8CBB7] text-white dark:text-[#0D1A0F] shadow-sm' : 'text-stone-600 dark:text-stone-400 hover:text-stone-900 dark:hover:text-white' }}">
            <span>Dine In</span>
        </button>
        <button type="button" wire:click="setOrderType('take_away')"
            class="py-1.5 px-2 rounded-md text-xs font-semibold transition-all flex items-center justify-center gap-1.5 cursor-pointer {{ $orderType === 'take_away' ? 'bg-[#102F15] dark:bg-[#D8CBB7] text-white dark:text-[#0D1A0F] shadow-sm' : 'text-stone-600 dark:text-stone-400 hover:text-stone-900 dark:hover:text-white' }}">
            <span>Take Away</span>
        </button>
        <button type="button" wire:click="setOrderType('delivery')"
            class="py-1.5 px-2 rounded-md text-xs font-semibold transition-all flex items-center justify-center gap-1.5 cursor-pointer {{ $orderType === 'delivery' ? 'bg-[#102F15] dark:bg-[#D8CBB7] text-white dark:text-[#0D1A0F] shadow-sm' : 'text-stone-600 dark:text-stone-400 hover:text-stone-900 dark:hover:text-white' }}">
            <span>Delivery</span>
        </button>
    </div>

    {{-- Table Selector (Dine In Only) --}}
    @if($orderType === 'dine_in')
        <div class="flex items-center gap-2" wire:key="input-container-table-{{ $ctx }}">
            <div class="relative flex-1">
                <select wire:model.live="selectedTable" aria-label="Pilih Meja"
                    class="appearance-none w-full pl-3 pr-8 py-1.5 text-xs font-medium border border-stone-200 dark:border-white/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#102F15]/20 focus:border-[#102F15] dark:focus:border-[#D8CBB7] bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white cursor-pointer">
                    <option value="">-- Pilih Meja --</option>
                    @for ($i = 1; $i <= 20; $i++)
                        @php
                            $tableVal = sprintf('%02d', $i);
                            $tableAltVal = (string) $i;
                            $isOccupied = in_array($tableVal, $occupiedTables ?? []) || in_array($tableAltVal, $occupiedTables ?? []);
                            $isCurrentBillTable = ($currentOpenBillId && ($tableNumber === $tableVal || $tableNumber === $tableAltVal));
                        @endphp
                        <option value="{{ $tableVal }}">
                            Meja {{ $tableVal }}@if($isCurrentBillTable) (Bill Ini)@elseif($isOccupied) (Terisi)@endif
                        </option>
                    @endfor
                    <option value="custom">Ketik Nomor Meja Manual...</option>
                </select>
                <svg class="w-3.5 h-3.5 text-stone-400 pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                </svg>
            </div>

            @if($isCustomTable)
                <input type="text" wire:model.live="customTableNumber" placeholder="Misal: VIP 01" autofocus
                    class="w-28 px-2.5 py-1.5 text-xs font-medium border border-stone-200 dark:border-white/10 rounded-lg focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7] bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white">
            @endif
        </div>
    @endif

    {{-- Customer / Member Selector (De-duplicated) --}}
    <div class="relative" wire:key="member-selector-{{ $ctx }}">
        @if($memberFound || $customerId)
            <div class="flex items-center justify-between gap-2 px-3 py-1.5 rounded-lg bg-[#102F15]/[0.05] dark:bg-[#D8CBB7]/[0.08] border border-[#102F15]/15 dark:border-[#D8CBB7]/20 text-xs">
                <div class="flex items-center gap-2 min-w-0">
                    <span class="w-5 h-5 rounded-full bg-[#102F15] dark:bg-[#D8CBB7] text-white dark:text-[#0D1A0F] flex items-center justify-center text-[10px] font-bold shrink-0">
                        {{ strtoupper(substr($customerName ?: 'M', 0, 1)) }}
                    </span>
                    <span class="font-semibold text-stone-900 dark:text-white truncate">{{ $customerName }}</span>
                    <span class="text-[11px] font-semibold tabular-nums px-1.5 py-0.5 rounded bg-white dark:bg-white/10 text-[#102F15] dark:text-[#D8CBB7] shrink-0">
                        {{ $customerPointsBalance }} pt
                    </span>
                </div>
                <button type="button" wire:click="clearCustomer"
                    class="p-1 text-stone-400 hover:text-rose-600 dark:hover:text-rose-400 transition-colors cursor-pointer shrink-0"
                    title="Lepas Member" aria-label="Lepas Member">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        @else
            <div class="grid grid-cols-2 gap-2">
                <input type="text" wire:model.live.debounce.300ms="customerPhone" placeholder="No. WA / Member"
                    class="w-full px-2.5 py-1.5 text-xs border border-stone-200 dark:border-white/10 rounded-lg focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7] bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white placeholder-stone-400">
                <input type="text" wire:model.live="customerName" placeholder="Nama Pelanggan"
                    class="w-full px-2.5 py-1.5 text-xs border border-stone-200 dark:border-white/10 rounded-lg focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7] bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white placeholder-stone-400">
            </div>

            @if($showCustomerDropdown && count($customerSearchResults) > 0)
                <div class="absolute left-0 right-0 top-full mt-1 bg-white dark:bg-[#151B19] border border-stone-200 dark:border-white/10 rounded-xl shadow-lg z-40 overflow-hidden divide-y divide-stone-100 dark:divide-white/[0.06]">
                    <div class="px-3 py-1.5 bg-stone-50 dark:bg-white/[0.03] text-[10px] font-semibold text-stone-500 dark:text-stone-400 uppercase tracking-wider">Member Ditemukan</div>
                    @foreach($customerSearchResults as $res)
                        <button type="button" wire:click="selectCustomer({{ $res['id'] }})"
                            class="w-full text-left px-3 py-2 hover:bg-stone-50 dark:hover:bg-white/[0.04] flex items-center justify-between transition-colors cursor-pointer">
                            <div class="min-w-0">
                                <p class="text-xs font-semibold text-stone-900 dark:text-white truncate">{{ $res['name'] }}</p>
                                <p class="text-[11px] text-stone-500 dark:text-stone-400 font-mono">{{ $res['phone'] }}</p>
                            </div>
                            <span class="text-[11px] font-semibold tabular-nums px-2 py-0.5 rounded-md bg-amber-50 dark:bg-amber-500/15 text-amber-700 dark:text-amber-300 shrink-0">
                                {{ $res['points_balance'] }} pt
                            </span>
                        </button>
                    @endforeach
                </div>
            @endif
        @endif
    </div>
</div>
