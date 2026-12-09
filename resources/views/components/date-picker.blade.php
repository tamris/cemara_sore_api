@props([
    'placeholder' => 'Pilih tanggal',
    'label' => 'Pilih tanggal',
])

<div x-data="cemaraDatePicker()"
     x-modelable="value"
     {{ $attributes->merge(['class' => 'relative inline-block']) }}>

    {{-- Trigger Button --}}
    <button type="button"
            x-ref="trigger"
            @click="toggle()"
            :aria-expanded="open"
            aria-haspopup="dialog"
            aria-label="{{ $label }}"
            class="w-full inline-flex items-center justify-between gap-2.5 px-3 py-1.5 text-xs font-medium rounded-lg border transition-colors cursor-pointer select-none bg-white dark:bg-[#1B2220] text-stone-900 dark:text-stone-100 hover:bg-stone-50 dark:hover:bg-white/[0.06]"
            :class="open ? 'border-[#102F15] dark:border-[#D8CBB7] ring-2 ring-[#102F15]/15 dark:ring-[#D8CBB7]/15' : 'border-stone-200 dark:border-white/10'">
        <span class="inline-flex items-center gap-2 min-w-0">
            <svg class="w-3.5 h-3.5 text-stone-400 dark:text-stone-400 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
            </svg>
            <span class="tabular-nums truncate" :class="!value ? 'text-stone-400' : ''" x-text="formattedLabel('{{ $placeholder }}')"></span>
        </span>
        <svg class="w-3.5 h-3.5 text-stone-400 shrink-0 transition-transform duration-150" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
        </svg>
    </button>

    {{-- Teleported Calendar Popover (Never Clipped by Overflow) --}}
    <template x-teleport="body">
        <div x-show="open"
             x-cloak
             x-transition:enter="transition ease-out duration-150"
             x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-100"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             @click.outside="close()"
             @keydown.window.escape="if (open) close()"
             @resize.window="if (open) updatePosition()"
             @scroll.window="if (open) updatePosition()"
             :style="`top: ${posTop}px; left: ${posLeft}px;`"
             role="dialog"
             aria-label="Kalender {{ $label }}"
             class="fixed z-[115] w-[272px] rounded-xl bg-white dark:bg-[#151B19] border border-stone-200/90 dark:border-white/12 shadow-xl shadow-black/15 dark:shadow-black/50 p-3 select-none">

            {{-- Month Navigation --}}
            <div class="flex items-center justify-between gap-2 mb-2.5">
                <button type="button" @click="prevMonth()" aria-label="Bulan sebelumnya"
                        class="p-1.5 rounded-lg text-stone-500 hover:text-stone-900 hover:bg-stone-100 dark:text-stone-400 dark:hover:text-white dark:hover:bg-white/10 transition-colors cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                    </svg>
                </button>

                <span class="text-xs font-semibold text-stone-900 dark:text-white tracking-tight" x-text="monthYearLabel"></span>

                <button type="button" @click="nextMonth()" aria-label="Bulan berikutnya"
                        class="p-1.5 rounded-lg text-stone-500 hover:text-stone-900 hover:bg-stone-100 dark:text-stone-400 dark:hover:text-white dark:hover:bg-white/10 transition-colors cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                    </svg>
                </button>
            </div>

            {{-- Weekday Headers (Mon-Sun) --}}
            <div class="grid grid-cols-7 mb-1 text-center">
                <template x-for="dayName in ['Sn','Sl','Rb','Km','Jm','Sb','Mg']" :key="dayName">
                    <span class="text-[10px] font-semibold text-stone-400 dark:text-stone-500 py-1 uppercase" x-text="dayName"></span>
                </template>
            </div>

            {{-- Days Grid --}}
            <div class="grid grid-cols-7 gap-0.5">
                <template x-for="cell in calendarCells" :key="cell.key">
                    <button type="button"
                            @click="selectDate(cell.iso)"
                            class="h-8 w-full rounded-lg text-xs tabular-nums flex items-center justify-center transition-colors cursor-pointer"
                            :class="{
                                'bg-[#102F15] text-white dark:bg-[#D8CBB7] dark:text-[#0D1A0F] font-semibold': isSelected(cell.iso),
                                'ring-1 ring-[#102F15]/40 dark:ring-[#D8CBB7]/50 text-[#102F15] dark:text-[#D8CBB7] font-semibold hover:bg-[#F4F2EC] dark:hover:bg-white/10': !isSelected(cell.iso) && cell.isToday,
                                'text-stone-800 dark:text-stone-200 hover:bg-[#F4F2EC] dark:hover:bg-white/10 font-medium': !isSelected(cell.iso) && !cell.isToday && cell.inMonth,
                                'text-stone-300 dark:text-stone-600 hover:bg-stone-100/60 dark:hover:bg-white/[0.04]': !isSelected(cell.iso) && !cell.inMonth
                            }"
                            x-text="cell.day">
                    </button>
                </template>
            </div>

            {{-- Footer --}}
            <div class="mt-2.5 pt-2 border-t border-stone-100 dark:border-white/[0.07] flex items-center justify-between">
                <button type="button" @click="selectToday()"
                        class="text-[11px] font-semibold text-[#102F15] dark:text-[#D8CBB7] hover:underline cursor-pointer">
                    Hari Ini
                </button>
                <button type="button" @click="close()"
                        class="text-[11px] font-medium text-stone-400 hover:text-stone-700 dark:hover:text-stone-200 cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>
    </template>
</div>
