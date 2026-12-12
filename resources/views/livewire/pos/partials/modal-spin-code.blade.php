@if($showSpinCodeModal)
    @php $spinCost = \App\Services\LoyaltyService::getSpinCostPoints(); @endphp
    <div role="dialog" aria-modal="true" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
        <div class="bg-white dark:bg-[#141A18] rounded-2xl w-full max-w-md border border-stone-200 dark:border-white/10 shadow-2xl overflow-hidden">
            {{-- Header --}}
            <div class="px-5 py-4 border-b border-stone-200/80 dark:border-white/10 flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-[#102F15] dark:bg-[#D8CBB7]/15 text-white dark:text-[#D8CBB7] flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <rect x="3" y="11" width="18" height="11" rx="2"/>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-stone-900 dark:text-white">Kode Sesi Spin Wheel</h3>
                        <p class="text-[11px] text-stone-500 dark:text-stone-400">Aktif 5 menit &middot; Terikat ke member yang dipilih</p>
                    </div>
                </div>
                <button type="button" wire:click="closeSpinCodeModal"
                        class="p-1.5 rounded-lg text-stone-400 hover:text-stone-700 dark:hover:text-white hover:bg-stone-100 dark:hover:bg-white/10 transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Body --}}
            <div class="p-5 space-y-4">
                @if(!$selectedSpinMember)
                    <div>
                        <label class="block text-xs font-semibold text-stone-700 dark:text-stone-300 mb-1.5">Cari Member (Nama / No. WhatsApp)</label>
                        <input type="text"
                               wire:model.live.debounce.250ms="spinMemberSearch"
                               placeholder="Ketik nama atau 08xxx..."
                               autofocus
                               class="w-full px-3.5 py-2.5 rounded-xl border border-stone-200 dark:border-white/10 bg-stone-50 dark:bg-[#0D1110] text-sm text-stone-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-[#102F15]/25 dark:focus:ring-[#D8CBB7]/30">
                    </div>

                    @if(!empty($spinMemberResults))
                        <div class="divide-y divide-stone-100 dark:divide-white/10 rounded-xl border border-stone-200 dark:border-white/10 overflow-hidden max-h-60 overflow-y-auto">
                            @foreach($spinMemberResults as $m)
                                <button type="button" wire:click="selectSpinMember({{ $m['id'] }})"
                                        class="w-full px-3.5 py-2.5 text-left hover:bg-stone-50 dark:hover:bg-white/5 flex items-center justify-between gap-3 transition cursor-pointer">
                                    <div class="min-w-0">
                                        <div class="text-sm font-semibold text-stone-900 dark:text-white truncate">{{ $m['name'] }}</div>
                                        <div class="text-xs text-stone-500 dark:text-stone-400 font-mono">{{ $m['phone'] }}</div>
                                    </div>
                                    <span class="px-2.5 py-1 rounded-lg text-xs font-bold tabular-nums shrink-0 {{ $m['points_balance'] >= $spinCost ? 'bg-emerald-50 dark:bg-emerald-500/15 text-emerald-700 dark:text-emerald-300' : 'bg-stone-100 dark:bg-white/10 text-stone-500 dark:text-stone-400' }}">
                                        {{ $m['points_balance'] }} Poin
                                    </span>
                                </button>
                            @endforeach
                        </div>
                    @elseif(mb_strlen(trim((string) $spinMemberSearch)) >= 2)
                        <div class="text-center py-6 text-xs text-stone-500 dark:text-stone-400">
                            Member tidak ditemukan.
                        </div>
                    @endif
                @else
                    {{-- Selected Member Card --}}
                    <div class="p-3.5 rounded-xl bg-stone-50 dark:bg-[#0D1110] border border-stone-200 dark:border-white/10 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <div class="text-sm font-bold text-stone-900 dark:text-white truncate">{{ $selectedSpinMember['name'] }}</div>
                            <div class="text-xs text-stone-500 dark:text-stone-400 font-mono mt-0.5">{{ $selectedSpinMember['phone'] }}</div>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="px-2.5 py-1 rounded-lg text-xs font-bold tabular-nums {{ $selectedSpinMember['points_balance'] >= $spinCost ? 'bg-emerald-50 dark:bg-emerald-500/15 text-emerald-700 dark:text-emerald-300' : 'bg-rose-50 dark:bg-rose-500/15 text-rose-700 dark:text-rose-300' }}">
                                {{ $selectedSpinMember['points_balance'] }} Poin
                            </span>
                            <button type="button" wire:click="clearSpinMember" class="block ml-auto mt-1 text-[11px] text-stone-500 hover:text-stone-800 dark:hover:text-white underline cursor-pointer">
                                Ganti Member
                            </button>
                        </div>
                    </div>

                    @if($spinCodeModalError)
                        <div class="px-3.5 py-2.5 rounded-xl bg-rose-50 dark:bg-rose-500/15 border border-rose-200 dark:border-rose-500/30 text-rose-700 dark:text-rose-300 text-xs font-medium">
                            {{ $spinCodeModalError }}
                        </div>
                    @endif

                    @if($generatedSpinCode && $generatedSpinExpiresAtTs)
                        <div class="p-5 rounded-2xl bg-[#102F15] dark:bg-[#091A0C] border border-[#D8CBB7]/30 text-center space-y-2.5"
                             x-data="{
                                 expiresAtTs: {{ (int) $generatedSpinExpiresAtTs }},
                                 remaining: 0,
                                 timer: null,
                                 init() {
                                     this.tick();
                                     this.timer = setInterval(() => this.tick(), 1000);
                                 },
                                 destroy() {
                                     if (this.timer) clearInterval(this.timer);
                                 },
                                 tick() {
                                     this.remaining = Math.max(0, Math.floor(this.expiresAtTs - (Date.now() / 1000)));
                                 },
                                 formatted() {
                                     const m = Math.floor(this.remaining / 60);
                                     const s = this.remaining % 60;
                                     return String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
                                 }
                             }">
                            <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#D8CBB7]">Sebutkan Kode Ini ke Customer</span>
                            <div class="text-4xl font-mono font-black tracking-[0.22em] text-white select-all">
                                {{ substr($generatedSpinCode, 0, 3) }} {{ substr($generatedSpinCode, 3, 3) }}
                            </div>
                            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold"
                                 :class="remaining > 0 ? 'bg-emerald-500/20 text-emerald-300' : 'bg-rose-500/20 text-rose-300'">
                                <span x-show="remaining > 0">Berlaku <strong class="font-mono tabular-nums" x-text="formatted()"></strong></span>
                                <span x-show="remaining <= 0" x-cloak>Kode Kedaluwarsa</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <button type="button" wire:click="generateCustomerSpinCode"
                                    class="flex-1 py-2.5 px-4 rounded-xl bg-[#102F15] hover:bg-[#194420] dark:bg-[#D8CBB7] dark:hover:bg-white text-white dark:text-[#0D1A0F] text-xs font-bold transition cursor-pointer">
                                Buat Kode Baru
                            </button>
                            <button type="button" wire:click="revokeCustomerSpinCode"
                                    class="py-2.5 px-4 rounded-xl border border-rose-200 dark:border-rose-500/30 text-rose-600 dark:text-rose-300 hover:bg-rose-50 dark:hover:bg-rose-500/10 text-xs font-semibold transition cursor-pointer">
                                Batalkan Sesi
                            </button>
                        </div>
                    @else
                        <button type="button"
                                wire:click="generateCustomerSpinCode"
                                @disabled($selectedSpinMember['points_balance'] < $spinCost)
                                class="w-full py-3 px-4 rounded-xl bg-[#102F15] hover:bg-[#194420] dark:bg-[#D8CBB7] dark:hover:bg-white text-white dark:text-[#0D1A0F] text-xs font-bold transition cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                            @if($selectedSpinMember['points_balance'] >= $spinCost)
                                Generate Kode Spin (Aktif 5 Menit)
                            @else
                                Poin Belum Cukup (Min. {{ $spinCost }} Poin)
                            @endif
                        </button>
                    @endif
                @endif
            </div>
        </div>
    </div>
@endif
