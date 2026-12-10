@php
    $currentPath = trim(request()->path(), '/');
    if (str_starts_with($currentPath, 'livewire')) {
        $referer = request()->header('Referer') ?? '';
        $currentPath = trim(parse_url($referer, PHP_URL_PATH) ?? '', '/');
    }

    $isPath = function ($prefix) use ($currentPath) {
        if ($prefix === 'dashboard') {
            return $currentPath === 'dashboard' || $currentPath === '';
        }
        return str_starts_with($currentPath, $prefix);
    };

    $user = auth()->user();
    $isAdminUser = $user && in_array($user->role, ['admin', 'owner'], true);
    $isSupervisorUser = $user && $user->role === 'supervisor';
    $isKasirUser = !$isAdminUser && !$isSupervisorUser;
    $homeRoute = $isAdminUser ? route('dashboard') : ($isSupervisorUser ? route('supervisor.dashboard') : route('pos.index'));
    $roleLabel = match ($user?->role) {
        'admin' => 'Administrator',
        'owner' => 'Owner',
        'supervisor' => 'Supervisor',
        default => 'Kasir',
    };
    $setting = \App\Models\Setting::first();
    $currentShopName = $setting?->shop_name ?? 'Cemara Sore';

    $navLinkClass = function (bool $active): string {
        return $active
            ? 'bg-[#102F15] text-white dark:bg-[#D8CBB7] dark:text-[#0D1A0F] font-medium shadow-2xs'
            : 'text-stone-600 hover:text-stone-900 hover:bg-stone-100/90 dark:text-stone-400 dark:hover:text-stone-100 dark:hover:bg-white/5 font-normal';
    };
@endphp

<div x-data="{
        tipText: '',
        tipTop: 0,
        showTip(el, text) {
            if (window.innerWidth < 1280 || !document.documentElement.classList.contains('sidebar-collapsed')) return;
            const rect = el.getBoundingClientRect();
            this.tipTop = Math.round(rect.top + rect.height / 2);
            this.tipText = text;
        },
        hideTip() {
            this.tipText = '';
        }
     }"
     @cemara-sidebar-toggled.window="hideTip()">

    {{-- Mobile Backdrop --}}
    <div x-show="mobileSidebarOpen"
         x-transition:enter="transition-opacity ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="mobileSidebarOpen = false"
         class="fixed inset-0 z-40 bg-black/45 backdrop-blur-xs xl:hidden"
         style="display: none;">
    </div>

    {{-- Teleported Hover Tooltip for Mini-Rail Mode --}}
    <template x-teleport="body">
        <div x-show="tipText !== ''"
             x-cloak
             :style="`top: ${tipTop}px; left: 4.85rem;`"
             class="fixed -translate-y-1/2 z-[115] pointer-events-none px-2.5 py-1.5 rounded-lg bg-[#161D1A] dark:bg-[#222C28] text-stone-100 text-xs font-medium border border-white/15 shadow-lg whitespace-nowrap"
             x-text="tipText">
        </div>
    </template>

    {{-- Sidebar --}}
    <aside id="sidebar"
           aria-label="Navigasi Utama"
           @mouseleave="hideTip()"
           class="fixed inset-y-0 left-0 z-50 w-[15.5rem] bg-white dark:bg-[#121716] border-r border-stone-200/80 dark:border-white/10 flex flex-col h-screen"
           :class="{ 'mobile-open': mobileSidebarOpen }">

        {{-- Brand Header --}}
        <div class="sidebar-brand flex items-center justify-between h-14 px-4 border-b border-stone-200/80 dark:border-white/10 shrink-0">
            <a href="{{ $homeRoute }}" wire:navigate
               @mouseenter="showTip($el, @js($currentShopName))"
               @mouseleave="hideTip()"
               class="flex items-center gap-2.5 min-w-0 group">
                <div class="w-8 h-8 rounded-lg bg-[#F4F1EA] dark:bg-white/95 p-1 flex items-center justify-center shrink-0 border border-stone-200/80 dark:border-transparent">
                    <img src="{{ asset('images/brand/cemara-sore-icon.png') }}"
                         alt="{{ $currentShopName }}"
                         class="w-full h-full object-contain">
                </div>
                <div class="sidebar-brand-text min-w-0">
                    <span class="text-sm font-semibold text-stone-900 dark:text-stone-100 block leading-tight truncate">{{ $currentShopName }}</span>
                    <span class="text-[10px] text-stone-500 dark:text-stone-400 font-medium block leading-tight mt-0.5">Back Office</span>
                </div>
            </a>

            <button @click="mobileSidebarOpen = false"
                    type="button"
                    aria-label="Tutup Menu"
                    class="xl:hidden text-stone-400 hover:text-stone-700 dark:hover:text-stone-200 p-1.5 rounded-lg hover:bg-stone-100 dark:hover:bg-white/5 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        {{-- Flat Grouped Navigation (1 Click to Everything) --}}
        <nav class="sidebar-nav flex-1 px-3 py-3 space-y-3.5 overflow-y-auto overflow-x-hidden">

            {{-- Group 1: Utama (Admin/Owner: Dashboard; Supervisor: Dashboard Operasional; Kasir: POS) --}}
            <div class="sidebar-group space-y-0.5">
                <p class="sidebar-group-title px-2.5 pb-1 text-[10px] font-semibold uppercase tracking-[0.14em] text-stone-400 dark:text-stone-500">
                    Utama
                </p>

                @if($isAdminUser)
                    <a href="{{ route('dashboard') }}" wire:navigate
                       @click="if(window.innerWidth < 1280) mobileSidebarOpen = false"
                       @mouseenter="showTip($el, 'Dashboard')" @mouseleave="hideTip()"
                       @if($isPath('dashboard')) aria-current="page" @endif
                       aria-label="Dashboard"
                       class="sidebar-link flex items-center gap-2.5 px-2.5 py-[7px] rounded-lg text-[13px] transition-colors {{ $navLinkClass($isPath('dashboard')) }}">
                        <svg class="w-4 h-4 shrink-0 opacity-85" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        <span class="sidebar-label truncate">Dashboard</span>
                    </a>
                @endif

                @if($isSupervisorUser)
                    <a href="{{ route('supervisor.dashboard') }}" wire:navigate
                       @click="if(window.innerWidth < 1280) mobileSidebarOpen = false"
                       @mouseenter="showTip($el, 'Dashboard')" @mouseleave="hideTip()"
                       @if($isPath('supervisor/dashboard')) aria-current="page" @endif
                       aria-label="Dashboard"
                       class="sidebar-link flex items-center gap-2.5 px-2.5 py-[7px] rounded-lg text-[13px] transition-colors {{ $navLinkClass($isPath('supervisor/dashboard')) }}">
                        <svg class="w-4 h-4 shrink-0 opacity-85" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        <span class="sidebar-label truncate">Dashboard</span>
                    </a>
                @endif

                @if($isKasirUser)
                    <a href="{{ route('pos.index') }}" wire:navigate
                       @click="if(window.innerWidth < 1280) mobileSidebarOpen = false"
                       @mouseenter="showTip($el, 'Kasir (POS)')" @mouseleave="hideTip()"
                       @if($isPath('pos')) aria-current="page" @endif
                       aria-label="Kasir (POS)"
                       class="sidebar-link flex items-center gap-2.5 px-2.5 py-[7px] rounded-lg text-[13px] transition-colors {{ $navLinkClass($isPath('pos')) }}">
                        <svg class="w-4 h-4 shrink-0 opacity-85" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                        <span class="sidebar-label truncate">Kasir (POS)</span>
                    </a>
                @endif

                @if(config('app.self_order_enabled') && $isKasirUser)
                    @php
                        $activeOnlineOrdersCount = \App\Models\Transaction::where('order_source', 'self_order')
                            ->where('payment_status', 'paid')
                            ->whereIn('status', ['pending', 'processing', 'ready'])
                            ->count();
                    @endphp
                    <a href="{{ route('online-orders.index') }}" wire:navigate
                       @click="if(window.innerWidth < 1280) mobileSidebarOpen = false"
                       @mouseenter="showTip($el, 'Pesanan Online')" @mouseleave="hideTip()"
                       @if($isPath('online-orders')) aria-current="page" @endif
                       aria-label="Pesanan Online"
                       class="sidebar-link flex items-center justify-between px-2.5 py-[7px] rounded-lg text-[13px] transition-colors relative {{ $navLinkClass($isPath('online-orders')) }}">
                        <span class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 shrink-0 opacity-85" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3"></path></svg>
                            <span class="sidebar-label truncate">Pesanan Online</span>
                        </span>
                        @if($activeOnlineOrdersCount > 0)
                            <span class="sidebar-badge-inline px-1.5 py-0.5 text-[10px] font-semibold text-white bg-rose-600 rounded-full tabular-nums">
                                {{ $activeOnlineOrdersCount }}
                            </span>
                        @endif
                    </a>
                @endif
            </div>

            {{-- Group 2: Katalog & Menu (Admin/Owner) --}}
            @if($isAdminUser)
                <div class="sidebar-group space-y-0.5">
                    <p class="sidebar-group-title px-2.5 pb-1 text-[10px] font-semibold uppercase tracking-[0.14em] text-stone-400 dark:text-stone-500">
                        Katalog
                    </p>

                    <a href="{{ route('products.index') }}" wire:navigate
                       @click="if(window.innerWidth < 1280) mobileSidebarOpen = false"
                       @mouseenter="showTip($el, 'Produk & Menu')" @mouseleave="hideTip()"
                       @if($isPath('products')) aria-current="page" @endif
                       aria-label="Produk & Menu"
                       class="sidebar-link flex items-center gap-2.5 px-2.5 py-[7px] rounded-lg text-[13px] transition-colors {{ $navLinkClass($isPath('products')) }}">
                        <svg class="w-4 h-4 shrink-0 opacity-85" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                        <span class="sidebar-label truncate">Produk & Menu</span>
                    </a>

                    <a href="{{ route('categories.index') }}" wire:navigate
                       @click="if(window.innerWidth < 1280) mobileSidebarOpen = false"
                       @mouseenter="showTip($el, 'Kategori')" @mouseleave="hideTip()"
                       @if($isPath('categories')) aria-current="page" @endif
                       aria-label="Kategori"
                       class="sidebar-link flex items-center gap-2.5 px-2.5 py-[7px] rounded-lg text-[13px] transition-colors {{ $navLinkClass($isPath('categories')) }}">
                        <svg class="w-4 h-4 shrink-0 opacity-85" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                        <span class="sidebar-label truncate">Kategori</span>
                    </a>

                    <a href="{{ route('addons.index') }}" wire:navigate
                       @click="if(window.innerWidth < 1280) mobileSidebarOpen = false"
                       @mouseenter="showTip($el, 'Add-ons')" @mouseleave="hideTip()"
                       @if($isPath('addons')) aria-current="page" @endif
                       aria-label="Add-ons"
                       class="sidebar-link flex items-center gap-2.5 px-2.5 py-[7px] rounded-lg text-[13px] transition-colors {{ $navLinkClass($isPath('addons')) }}">
                        <svg class="w-4 h-4 shrink-0 opacity-85" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"></path></svg>
                        <span class="sidebar-label truncate">Add-ons</span>
                    </a>

                    <a href="{{ route('ingredients.index') }}" wire:navigate
                       @click="if(window.innerWidth < 1280) mobileSidebarOpen = false"
                       @mouseenter="showTip($el, 'Bahan Baku')" @mouseleave="hideTip()"
                       @if($isPath('ingredients')) aria-current="page" @endif
                       aria-label="Bahan Baku"
                       class="sidebar-link flex items-center gap-2.5 px-2.5 py-[7px] rounded-lg text-[13px] transition-colors {{ $navLinkClass($isPath('ingredients')) }}">
                        <svg class="w-4 h-4 shrink-0 opacity-85" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"></path></svg>
                        <span class="sidebar-label truncate">Bahan Baku</span>
                    </a>

                    <a href="{{ route('hpp.index') }}" wire:navigate
                       @click="if(window.innerWidth < 1280) mobileSidebarOpen = false"
                       @mouseenter="showTip($el, 'HPP & Margin')" @mouseleave="hideTip()"
                       @if($isPath('hpp')) aria-current="page" @endif
                       aria-label="HPP & Margin"
                       class="sidebar-link flex items-center gap-2.5 px-2.5 py-[7px] rounded-lg text-[13px] transition-colors {{ $navLinkClass($isPath('hpp')) }}">
                        <svg class="w-4 h-4 shrink-0 opacity-85" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span class="sidebar-label truncate">HPP & Margin</span>
                    </a>
                </div>
            @endif

            {{-- Group 3: Operasional & Laporan --}}
            <div class="sidebar-group space-y-0.5">
                <p class="sidebar-group-title px-2.5 pb-1 text-[10px] font-semibold uppercase tracking-[0.14em] text-stone-400 dark:text-stone-500">
                    Operasional
                </p>

                <a href="{{ route('transactions.index') }}" wire:navigate
                   @click="if(window.innerWidth < 1280) mobileSidebarOpen = false"
                   @mouseenter="showTip($el, 'Transaksi')" @mouseleave="hideTip()"
                   @if($isPath('transactions')) aria-current="page" @endif
                   aria-label="Transaksi"
                   class="sidebar-link flex items-center gap-2.5 px-2.5 py-[7px] rounded-lg text-[13px] transition-colors {{ $navLinkClass($isPath('transactions')) }}">
                    <svg class="w-4 h-4 shrink-0 opacity-85" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    <span class="sidebar-label truncate">Transaksi</span>
                </a>

                <a href="{{ route('shifts.index') }}" wire:navigate
                   @click="if(window.innerWidth < 1280) mobileSidebarOpen = false"
                   @mouseenter="showTip($el, 'Shift Kasir')" @mouseleave="hideTip()"
                   @if($isPath('shifts')) aria-current="page" @endif
                   aria-label="Shift Kasir"
                   class="sidebar-link flex items-center gap-2.5 px-2.5 py-[7px] rounded-lg text-[13px] transition-colors {{ $navLinkClass($isPath('shifts')) }}">
                    <svg class="w-4 h-4 shrink-0 opacity-85" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="sidebar-label truncate">Shift Kasir</span>
                </a>

                @if($isSupervisorUser)
                    <a href="{{ route('ingredients.index') }}" wire:navigate
                       @click="if(window.innerWidth < 1280) mobileSidebarOpen = false"
                       @mouseenter="showTip($el, 'Bahan Baku')" @mouseleave="hideTip()"
                       @if($isPath('ingredients')) aria-current="page" @endif
                       aria-label="Bahan Baku"
                       class="sidebar-link flex items-center gap-2.5 px-2.5 py-[7px] rounded-lg text-[13px] transition-colors {{ $navLinkClass($isPath('ingredients')) }}">
                        <svg class="w-4 h-4 shrink-0 opacity-85" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"></path></svg>
                        <span class="sidebar-label truncate">Bahan Baku</span>
                    </a>
                @endif

                @if($isAdminUser)
                    <a href="{{ route('reports.index') }}" wire:navigate
                       @click="if(window.innerWidth < 1280) mobileSidebarOpen = false"
                       @mouseenter="showTip($el, 'Laporan')" @mouseleave="hideTip()"
                       @if($isPath('reports')) aria-current="page" @endif
                       aria-label="Laporan"
                       class="sidebar-link flex items-center gap-2.5 px-2.5 py-[7px] rounded-lg text-[13px] transition-colors {{ $navLinkClass($isPath('reports')) }}">
                        <svg class="w-4 h-4 shrink-0 opacity-85" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        <span class="sidebar-label truncate">Laporan</span>
                    </a>

                    <a href="{{ route('analytics.index') }}" wire:navigate
                       @click="if(window.innerWidth < 1280) mobileSidebarOpen = false"
                       @mouseenter="showTip($el, 'Analisis')" @mouseleave="hideTip()"
                       @if($isPath('analytics')) aria-current="page" @endif
                       aria-label="Analisis"
                       class="sidebar-link flex items-center gap-2.5 px-2.5 py-[7px] rounded-lg text-[13px] transition-colors {{ $navLinkClass($isPath('analytics')) }}">
                        <svg class="w-4 h-4 shrink-0 opacity-85" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 107.5 7.5h-7.5V6z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0013.5 3v7.5z"></path></svg>
                        <span class="sidebar-label truncate">Analisis</span>
                    </a>

                    <a href="{{ route('stock-management.index') }}" wire:navigate
                       @click="if(window.innerWidth < 1280) mobileSidebarOpen = false"
                       @mouseenter="showTip($el, 'Performa Menu')" @mouseleave="hideTip()"
                       @if($isPath('stock-management')) aria-current="page" @endif
                       aria-label="Performa Menu"
                       class="sidebar-link flex items-center gap-2.5 px-2.5 py-[7px] rounded-lg text-[13px] transition-colors {{ $navLinkClass($isPath('stock-management')) }}">
                        <svg class="w-4 h-4 shrink-0 opacity-85" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"></path></svg>
                        <span class="sidebar-label truncate">Performa Menu</span>
                    </a>
                @endif
            </div>

            {{-- Group 4: Pengaturan (Admin/Owner) --}}
            @if($isAdminUser)
                <div class="sidebar-group space-y-0.5">
                    <p class="sidebar-group-title px-2.5 pb-1 text-[10px] font-semibold uppercase tracking-[0.14em] text-stone-400 dark:text-stone-500">
                        Pengaturan
                    </p>

                    <a href="{{ route('users.index') }}" wire:navigate
                       @click="if(window.innerWidth < 1280) mobileSidebarOpen = false"
                       @mouseenter="showTip($el, 'Pengguna')" @mouseleave="hideTip()"
                       @if($isPath('users')) aria-current="page" @endif
                       aria-label="Pengguna"
                       class="sidebar-link flex items-center gap-2.5 px-2.5 py-[7px] rounded-lg text-[13px] transition-colors {{ $navLinkClass($isPath('users')) }}">
                        <svg class="w-4 h-4 shrink-0 opacity-85" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"></path></svg>
                        <span class="sidebar-label truncate">Pengguna</span>
                    </a>

                    <a href="{{ route('settings.index') }}" wire:navigate
                       @click="if(window.innerWidth < 1280) mobileSidebarOpen = false"
                       @mouseenter="showTip($el, 'Toko & Struk')" @mouseleave="hideTip()"
                       @if($isPath('settings')) aria-current="page" @endif
                       aria-label="Toko & Struk"
                       class="sidebar-link flex items-center gap-2.5 px-2.5 py-[7px] rounded-lg text-[13px] transition-colors {{ $navLinkClass($isPath('settings')) }}">
                        <svg class="w-4 h-4 shrink-0 opacity-85" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        <span class="sidebar-label truncate">Toko & Struk</span>
                    </a>
                </div>
            @endif
        </nav>

        {{-- User Profile --}}
        <div class="sidebar-profile-wrap p-3 border-t border-stone-200/80 dark:border-white/10 shrink-0">
            <div class="sidebar-profile-card flex items-center justify-between gap-2 px-2 py-1.5 rounded-lg bg-stone-50 dark:bg-white/[0.03] border border-stone-200/60 dark:border-white/5">
                <div class="flex items-center gap-2.5 min-w-0"
                     @mouseenter="showTip($el, @js(($user->name ?? 'User') . ' · ' . $roleLabel))"
                     @mouseleave="hideTip()">
                    <div class="w-8 h-8 rounded-lg bg-[#102F15] text-[#D8CBB7] flex items-center justify-center text-xs font-semibold shrink-0">
                        {{ strtoupper(substr($user->name ?? 'A', 0, 1)) }}
                    </div>
                    <div class="sidebar-profile-text min-w-0">
                        <p class="text-xs font-semibold text-stone-900 dark:text-stone-100 truncate">{{ $user->name ?? 'User' }}</p>
                        <p class="text-[11px] text-stone-500 dark:text-stone-400 truncate capitalize">{{ $roleLabel }}</p>
                    </div>
                </div>
                <form id="logout-form" action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="button" onclick="confirmLogout()"
                            @mouseenter="showTip($el, 'Keluar')" @mouseleave="hideTip()"
                            class="p-1.5 text-stone-400 hover:text-rose-600 dark:hover:text-rose-400 rounded-md hover:bg-rose-50 dark:hover:bg-rose-950/30 transition-colors cursor-pointer"
                            aria-label="Keluar">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>
</div>
