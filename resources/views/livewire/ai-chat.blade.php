<div>
    @if(auth()->check() && in_array(auth()->user()->role, ['admin', 'owner'], true))

    {{-- Chat Modal Window --}}
    <div id="chat-modal"
         class="fixed bottom-20 right-4 sm:right-6 w-[92vw] sm:w-[400px] h-[520px] bg-white dark:bg-[#141A18] rounded-2xl shadow-xl border border-stone-200 dark:border-white/10 z-50 flex flex-col transition-all duration-200 ease-out {{ $isOpen ? 'scale-100 opacity-100' : 'scale-95 opacity-0 pointer-events-none' }}"
         style="transform-origin: bottom right;">

        {{-- Modal Header --}}
        <div class="bg-[#102F15] text-white px-4 py-3.5 rounded-t-2xl flex items-center justify-between">
            <div>
                <h3 class="font-semibold text-sm text-white">
                    {{ \App\Models\Setting::first()?->shop_name ?? 'Cemara Sore' }} Assistant
                </h3>
                <p class="text-[11px] text-[#D8CBB7]/80">Ringkasan penjualan & operasional</p>
            </div>
            <button onclick="toggleChat()" type="button" aria-label="Tutup"
                    class="text-white/70 hover:text-white p-1.5 rounded-lg hover:bg-white/10 transition-colors cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        {{-- Chat Body --}}
        <div class="flex-1 p-4 overflow-y-auto bg-[#F7F7F5] dark:bg-[#0D1110]" id="chat-messages">
            <div class="space-y-3" id="messages-container">
                @foreach ($messages as $index => $message)
                    <div class="flex {{ $message['type'] === 'user' ? 'justify-end' : 'justify-start' }} message-item animate-slide-in">
                        <div class="max-w-[85%] {{ $message['type'] === 'user'
                                ? 'bg-[#102F15] text-white rounded-2xl rounded-tr-sm'
                                : 'bg-white dark:bg-[#171E1C] border border-stone-200/80 dark:border-white/10 text-stone-800 dark:text-stone-100 rounded-2xl rounded-tl-sm'
                            }} px-3.5 py-2.5">
                            @if ($message['type'] === 'bot')
                                <div class="text-xs sm:text-[13px] markdown-content dark:text-stone-200 leading-relaxed">
                                    {!! \Illuminate\Support\Str::markdown($message['content']) !!}
                                </div>
                            @else
                                <p class="text-xs sm:text-[13px] whitespace-pre-line leading-relaxed">{{ $message['content'] }}</p>
                            @endif
                            <p class="text-[10px] {{ $message['type'] === 'user' ? 'text-[#D8CBB7]/75' : 'text-stone-400' }} mt-1 text-right">
                                {{ $message['time'] }}
                            </p>
                        </div>
                    </div>
                @endforeach

                @if ($isTyping)
                    <div class="flex justify-start message-item animate-slide-in" id="typing-indicator">
                        <div class="bg-white dark:bg-[#171E1C] border border-stone-200/80 dark:border-white/10 rounded-2xl rounded-tl-sm px-3.5 py-2.5 typing-bubble">
                            <div class="flex space-x-1 typing-dots items-center h-4">
                                <div class="w-1.5 h-1.5 bg-stone-400 rounded-full animate-bounce"></div>
                                <div class="w-1.5 h-1.5 bg-stone-400 rounded-full animate-bounce [animation-delay:0.2s]"></div>
                                <div class="w-1.5 h-1.5 bg-stone-400 rounded-full animate-bounce [animation-delay:0.4s]"></div>
                            </div>
                        </div>
                    </div>
                @endif

                @if (count($messages) <= 2 && !$isLoading)
                    <div class="pt-2 space-y-2">
                        <p class="text-[10px] font-semibold uppercase tracking-wider text-stone-400">Pertanyaan Cepat</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-1.5">
                            <button type="button" wire:click="sendQuickPrompt('Bagaimana ringkasan penjualan cafe hari ini?')"
                                    class="text-left px-3 py-2 rounded-xl bg-white dark:bg-[#171E1C] hover:border-[#102F15] dark:hover:border-[#D8CBB7] border border-stone-200 dark:border-white/10 text-stone-700 dark:text-stone-300 text-xs transition-colors cursor-pointer">
                                Ringkasan omset hari ini
                            </button>
                            <button type="button" wire:click="sendQuickPrompt('Apa saja menu cafe yang paling laris terjual?')"
                                    class="text-left px-3 py-2 rounded-xl bg-white dark:bg-[#171E1C] hover:border-[#102F15] dark:hover:border-[#D8CBB7] border border-stone-200 dark:border-white/10 text-stone-700 dark:text-stone-300 text-xs transition-colors cursor-pointer">
                                Menu paling laris
                            </button>
                            <button type="button" wire:click="sendQuickPrompt('Bagaimana rekap shift kasir dan kas laci saat ini?')"
                                    class="text-left px-3 py-2 rounded-xl bg-white dark:bg-[#171E1C] hover:border-[#102F15] dark:hover:border-[#D8CBB7] border border-stone-200 dark:border-white/10 text-stone-700 dark:text-stone-300 text-xs transition-colors cursor-pointer">
                                Rekap shift & kas laci
                            </button>
                            <button type="button" wire:click="sendQuickPrompt('Berapa total profit bersih dan margin keuntungan cafe hari ini?')"
                                    class="text-left px-3 py-2 rounded-xl bg-white dark:bg-[#171E1C] hover:border-[#102F15] dark:hover:border-[#D8CBB7] border border-stone-200 dark:border-white/10 text-stone-700 dark:text-stone-300 text-xs transition-colors cursor-pointer">
                                Profit bersih & margin
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- Input Form --}}
        <div class="p-3 border-t border-stone-200/80 dark:border-white/10 bg-white dark:bg-[#141A18] rounded-b-2xl">
            <form wire:submit.prevent="sendMessage" class="flex gap-2" id="chat-form">
                <input type="text"
                       wire:model="message"
                       placeholder="Tanyakan omset, menu laris, shift..."
                       autocomplete="off"
                       class="flex-1 border border-stone-200 dark:border-white/10 bg-[#F7F7F5] dark:bg-white/[0.03] text-stone-900 dark:text-stone-100 rounded-xl px-3 py-2 text-xs sm:text-sm focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7] placeholder-stone-400"
                       {{ $isLoading ? 'disabled' : '' }}
                       id="chat-input">

                <button type="submit"
                        class="bg-[#102F15] hover:bg-[#194320] dark:bg-[#D8CBB7] dark:text-[#0D1A0F] text-white rounded-xl px-3.5 flex items-center justify-center transition-colors disabled:opacity-50 cursor-pointer"
                        {{ $isLoading ? 'disabled' : '' }} id="send-button" aria-label="Kirim">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"></path></svg>
                </button>
            </form>
        </div>
    </div>

    @if ($isOpen)
        <div class="fixed inset-0 bg-black/25 dark:bg-black/60 z-40 backdrop-fade-in"
             onclick="toggleChat()"
             id="chat-backdrop">
        </div>
    @endif
    @endif
</div>
