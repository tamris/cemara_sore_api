<div>
    @if ($paginator->hasPages())
        <nav role="navigation" aria-label="Pagination Navigation" class="flex items-center justify-between">
            {{-- Mobile --}}
            <div class="flex justify-between flex-1 sm:hidden">
                <span>
                    @if ($paginator->onFirstPage())
                        <span class="relative inline-flex items-center px-3.5 py-2 text-xs font-medium text-stone-400 dark:text-stone-600 bg-stone-100 dark:bg-white/[0.03] border border-stone-200 dark:border-white/10 cursor-not-allowed leading-5 rounded-lg">
                            Sebelumnya
                        </span>
                    @else
                        <button type="button" wire:click="previousPage('{{ $paginator->getPageName() }}')" wire:loading.attr="disabled"
                            class="relative inline-flex items-center px-3.5 py-2 text-xs font-medium text-stone-700 dark:text-stone-200 bg-white dark:bg-[#1B2220] border border-stone-200 dark:border-white/10 leading-5 rounded-lg hover:bg-stone-50 dark:hover:bg-white/10 focus:outline-none transition-colors cursor-pointer">
                            Sebelumnya
                        </button>
                    @endif
                </span>

                <span>
                    @if ($paginator->hasMorePages())
                        <button type="button" wire:click="nextPage('{{ $paginator->getPageName() }}')" wire:loading.attr="disabled"
                            class="relative inline-flex items-center px-3.5 py-2 ml-3 text-xs font-medium text-stone-700 dark:text-stone-200 bg-white dark:bg-[#1B2220] border border-stone-200 dark:border-white/10 leading-5 rounded-lg hover:bg-stone-50 dark:hover:bg-white/10 focus:outline-none transition-colors cursor-pointer">
                            Selanjutnya
                        </button>
                    @else
                        <span class="relative inline-flex items-center px-3.5 py-2 ml-3 text-xs font-medium text-stone-400 dark:text-stone-600 bg-stone-100 dark:bg-white/[0.03] border border-stone-200 dark:border-white/10 cursor-not-allowed leading-5 rounded-lg">
                            Selanjutnya
                        </span>
                    @endif
                </span>
            </div>

            {{-- Desktop --}}
            <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between gap-4">
                <div>
                    <p class="text-xs text-stone-500 dark:text-stone-400 leading-5 tabular-nums">
                        Menampilkan
                        <span class="font-semibold text-stone-900 dark:text-white">{{ $paginator->firstItem() ?? 0 }}</span>
                        sampai
                        <span class="font-semibold text-stone-900 dark:text-white">{{ $paginator->lastItem() ?? 0 }}</span>
                        dari
                        <span class="font-semibold text-stone-900 dark:text-white">{{ $paginator->total() }}</span>
                        data
                    </p>
                </div>

                <div>
                    <span class="relative z-0 inline-flex rounded-lg border border-stone-200 dark:border-white/10 overflow-hidden bg-white dark:bg-[#1B2220]">
                        {{-- Previous --}}
                        <span>
                            @if ($paginator->onFirstPage())
                                <span aria-disabled="true" aria-label="Previous">
                                    <span class="relative inline-flex items-center px-2.5 py-2 text-xs font-medium text-stone-300 dark:text-stone-600 bg-stone-50/70 dark:bg-white/[0.02] cursor-not-allowed leading-5 h-full" aria-hidden="true">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    </span>
                                </span>
                            @else
                                <button type="button" wire:click="previousPage('{{ $paginator->getPageName() }}')" wire:loading.attr="disabled"
                                    class="relative inline-flex items-center px-2.5 py-2 text-xs font-medium text-stone-600 dark:text-stone-300 leading-5 hover:bg-stone-100 dark:hover:bg-white/10 hover:text-stone-900 dark:hover:text-white focus:z-10 focus:outline-none transition-colors h-full cursor-pointer" aria-label="Previous">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                            @endif
                        </span>

                        {{-- Page Numbers --}}
                        @foreach ($elements as $element)
                            @if (is_string($element))
                                <span aria-disabled="true">
                                    <span class="relative inline-flex items-center px-3 py-2 text-xs font-medium text-stone-400 dark:text-stone-500 bg-stone-50/70 dark:bg-white/[0.02] cursor-default leading-5 border-l border-stone-200 dark:border-white/10">{{ $element }}</span>
                                </span>
                            @endif

                            @if (is_array($element))
                                @foreach ($element as $page => $url)
                                    <span wire:key="paginator-{{ $paginator->getPageName() }}-page{{ $page }}">
                                        @if ($page == $paginator->currentPage())
                                            <span aria-current="page">
                                                <span class="relative inline-flex items-center px-3.5 py-2 text-xs font-semibold tabular-nums text-white bg-[#102F15] dark:bg-[#D8CBB7] dark:text-[#0D1A0F] cursor-default leading-5 border-l border-stone-200 dark:border-white/10">{{ $page }}</span>
                                            </span>
                                        @else
                                            <button type="button" wire:click="gotoPage({{ $page }}, '{{ $paginator->getPageName() }}')"
                                                class="relative inline-flex items-center px-3.5 py-2 text-xs font-medium tabular-nums text-stone-700 dark:text-stone-300 leading-5 hover:bg-stone-100 dark:hover:bg-white/10 hover:text-stone-900 dark:hover:text-white border-l border-stone-200 dark:border-white/10 focus:z-10 focus:outline-none transition-colors cursor-pointer"
                                                aria-label="Go to page {{ $page }}">
                                                {{ $page }}
                                            </button>
                                        @endif
                                    </span>
                                @endforeach
                            @endif
                        @endforeach

                        {{-- Next --}}
                        <span>
                            @if ($paginator->hasMorePages())
                                <button type="button" wire:click="nextPage('{{ $paginator->getPageName() }}')" wire:loading.attr="disabled"
                                    class="relative inline-flex items-center px-2.5 py-2 text-xs font-medium text-stone-600 dark:text-stone-300 leading-5 hover:bg-stone-100 dark:hover:bg-white/10 hover:text-stone-900 dark:hover:text-white border-l border-stone-200 dark:border-white/10 focus:z-10 focus:outline-none transition-colors h-full cursor-pointer" aria-label="Next">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                            @else
                                <span aria-disabled="true" aria-label="Next">
                                    <span class="relative inline-flex items-center px-2.5 py-2 text-xs font-medium text-stone-300 dark:text-stone-600 bg-stone-50/70 dark:bg-white/[0.02] cursor-not-allowed leading-5 border-l border-stone-200 dark:border-white/10 h-full" aria-hidden="true">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    </span>
                                </span>
                            @endif
                        </span>
                    </span>
                </div>
            </div>
        </nav>
    @endif
</div>
