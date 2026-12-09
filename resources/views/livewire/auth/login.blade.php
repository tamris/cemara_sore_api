@php
    $currentShopName = \App\Models\Setting::first()?->shop_name ?? 'Cemara Sore';
@endphp

<div class="min-h-screen w-full flex flex-col justify-between p-4 sm:p-6 bg-[#F7F7F5] dark:bg-[#0D1110]"
     x-data="{ showPassword: false }">

    {{-- Minimal Top Bar --}}
    <header class="w-full max-w-md mx-auto flex items-center justify-end py-2">
        <button @click="toggleTheme()"
                type="button"
                class="p-2 rounded-lg text-stone-500 hover:text-stone-900 hover:bg-stone-200/60 dark:text-stone-400 dark:hover:text-stone-100 dark:hover:bg-white/10 transition-colors cursor-pointer"
                title="Ganti Tema"
                aria-label="Ganti Tema">
            <svg x-show="darkMode" style="display: none;" class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                <path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" fill-rule="evenodd" clip-rule="evenodd"></path>
            </svg>
            <svg x-show="!darkMode" class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path>
            </svg>
        </button>
    </header>

    {{-- Focused Centered Login Card --}}
    <main class="w-full max-w-md mx-auto my-auto py-8">
        <div class="bg-white dark:bg-[#141A18] rounded-2xl p-6 sm:p-8 border border-stone-200/80 dark:border-white/10">

            <div class="flex flex-col items-center text-center mb-7">
                <div class="w-12 h-12 rounded-xl bg-[#F4F1EA] dark:bg-white/95 p-2 flex items-center justify-center border border-stone-200/80 dark:border-transparent mb-4">
                    <img src="{{ asset('images/brand/cemara-sore-icon.png') }}"
                         alt="{{ $currentShopName }}"
                         class="w-full h-full object-contain">
                </div>
                <h1 class="text-xl font-semibold text-stone-900 dark:text-stone-100 tracking-tight">
                    Masuk ke {{ $currentShopName }}
                </h1>
                <p class="text-xs text-stone-500 dark:text-stone-400 mt-1">
                    Portal kasir & manajemen back office
                </p>
            </div>

            @if (session()->has('success') || session()->has('status'))
                <div x-data="{ show: true }"
                     x-init="setTimeout(() => show = false, 3200)"
                     x-show="show"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 -translate-y-1"
                     class="mb-5 px-3.5 py-2.5 rounded-xl bg-[#161D1A] dark:bg-[#1F2925] border border-white/10 text-stone-100 text-xs font-medium flex items-center justify-between gap-2.5">
                    <div class="flex items-center gap-2 min-w-0">
                        <span class="w-4 h-4 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center shrink-0">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                        </span>
                        <span class="truncate">{{ session('success') ?? session('status') }}</span>
                    </div>
                    <button type="button" @click="show = false" aria-label="Tutup" class="text-stone-400 hover:text-white cursor-pointer shrink-0">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>
            @endif

            <form wire:submit.prevent="login" class="space-y-4">
                <div>
                    <label for="email" class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">
                        Email
                    </label>
                    <input type="email"
                           id="email"
                           wire:model.defer="email"
                           autocomplete="email"
                           placeholder="nama@cemarasore.com"
                           autofocus
                           class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-stone-200 dark:border-white/10 bg-white dark:bg-white/[0.03] text-stone-900 dark:text-stone-100 placeholder-stone-400 focus:outline-none focus:border-[#102F15] focus:ring-2 focus:ring-[#102F15]/15 dark:focus:border-[#D8CBB7] dark:focus:ring-[#D8CBB7]/15 transition-colors">
                    @error('email')
                        <p class="mt-1.5 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">
                        Kata Sandi
                    </label>
                    <div class="relative">
                        <input :type="showPassword ? 'text' : 'password'"
                               id="password"
                               wire:model.defer="password"
                               autocomplete="current-password"
                               placeholder="••••••••"
                               class="w-full pl-3.5 pr-10 py-2.5 text-sm rounded-xl border border-stone-200 dark:border-white/10 bg-white dark:bg-white/[0.03] text-stone-900 dark:text-stone-100 placeholder-stone-400 focus:outline-none focus:border-[#102F15] focus:ring-2 focus:ring-[#102F15]/15 dark:focus:border-[#D8CBB7] dark:focus:ring-[#D8CBB7]/15 transition-colors">
                        <button type="button"
                                @click="showPassword = !showPassword"
                                class="absolute inset-y-0 right-0 flex items-center pr-3 text-stone-400 hover:text-stone-700 dark:hover:text-stone-200 cursor-pointer"
                                aria-label="Tampilkan atau sembunyikan kata sandi">
                            <svg x-show="!showPassword" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <svg x-show="showPassword" style="display: none;" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"></path>
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-1.5 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-0.5">
                    <label for="remember" class="inline-flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox"
                               id="remember"
                               wire:model="remember"
                               class="w-4 h-4 rounded border-stone-300 dark:border-stone-600 text-[#102F15] focus:ring-[#102F15]/20 cursor-pointer">
                        <span class="text-xs text-stone-600 dark:text-stone-400">Ingat saya di perangkat ini</span>
                    </label>
                </div>

                <button type="submit"
                        wire:loading.attr="disabled"
                        wire:target="login"
                        class="w-full h-11 rounded-xl bg-[#102F15] hover:bg-[#194320] dark:bg-[#D8CBB7] dark:hover:bg-white text-white dark:text-[#0D1A0F] text-sm font-semibold transition-colors disabled:opacity-60 flex items-center justify-center gap-2 cursor-pointer mt-2">
                    <svg wire:loading wire:target="login" class="animate-spin h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                    <span wire:loading.remove wire:target="login">Masuk</span>
                    <span wire:loading wire:target="login">Memverifikasi...</span>
                </button>
            </form>
        </div>
    </main>

    {{-- Minimal Footer --}}
    <footer class="w-full max-w-md mx-auto text-center py-2 text-[11px] text-stone-400 dark:text-stone-500">
        &copy; {{ date('Y') }} {{ $currentShopName }}
    </footer>
</div>
