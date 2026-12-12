@php
    $htmlClasses = [];
    if (($_COOKIE['cemara_dark'] ?? null) === '1') {
        $htmlClasses[] = 'dark';
    }
    if (($_COOKIE['cemara_sidebar_collapsed'] ?? null) === '1') {
        $htmlClasses[] = 'sidebar-collapsed';
    }
@endphp
<!DOCTYPE html>
<html lang="id"@if(!empty($htmlClasses)) class="{{ implode(' ', $htmlClasses) }}"@endif>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? (\App\Models\Setting::first()?->shop_name ?? 'Cemara Sore') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/brand/cemara-sore-icon.png') }}">

    {{-- Google Fonts: Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Tailwind CSS CDN & Cemara Sore Admin Theme Config --}}
    <script src="https://cdn.tailwindcss.com" data-navigate-once></script>
    <script data-navigate-once>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'system-ui', '-apple-system', 'sans-serif'],
                    },
                    colors: {
                        pine: {
                            DEFAULT: '#102F15',
                            hover: '#194320',
                            soft: '#EBF2EC',
                        },
                        sand: {
                            DEFAULT: '#D8CBB7',
                            soft: '#F4F1EA',
                        },
                        slate: {
                            850: '#151f32',
                        }
                    }
                }
            }
        }
    </script>

    {{-- Supporting Libraries --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js" data-navigate-once></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts" data-navigate-once></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11" data-navigate-once></script>
    <script src="{{ asset('js/bluetooth-printer.js') }}" data-navigate-once></script>

    {{-- Early Execution Script: Prevent Theme, Sidebar & Tailwind CDN Navigate Flicker --}}
    <script data-navigate-once>
        (function() {
            function syncRootClasses() {
                try {
                    const isDark = localStorage.getItem('darkMode') === 'true';
                    document.documentElement.classList.toggle('dark', isDark);
                    document.cookie = 'cemara_dark=' + (isDark ? '1' : '0') + '; path=/; max-age=31536000; SameSite=Lax';

                    const collapsed = window.innerWidth >= 1280 && localStorage.getItem('sidebarOpenDesktop') === 'false';
                    if (window.innerWidth >= 1280) {
                        document.documentElement.classList.toggle('sidebar-collapsed', collapsed);
                    }
                    document.cookie = 'cemara_sidebar_collapsed=' + (collapsed ? '1' : '0') + '; path=/; max-age=31536000; SameSite=Lax';
                } catch (e) {}
            }

            syncRootClasses();

            // Guard against Livewire wire:navigate replaceHtmlAttributes() stripping classes from <html> before paint
            if (!window.__cemaraHtmlClassGuard) {
                window.__cemaraHtmlClassGuard = new MutationObserver(() => {
                    try {
                        const isDark = localStorage.getItem('darkMode') === 'true';
                        if (isDark && !document.documentElement.classList.contains('dark')) {
                            document.documentElement.classList.add('dark');
                        }
                        if (window.innerWidth >= 1280) {
                            const collapsed = localStorage.getItem('sidebarOpenDesktop') === 'false';
                            if (collapsed && !document.documentElement.classList.contains('sidebar-collapsed')) {
                                document.documentElement.classList.add('sidebar-collapsed');
                            }
                        }
                    } catch (e) {}
                });
                window.__cemaraHtmlClassGuard.observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
            }

            // Prevent Livewire wire:navigate from stripping Tailwind Play CDN's runtime <style> tag
            function protectTailwindStyleTags() {
                document.head.querySelectorAll('style').forEach((styleEl) => {
                    if (!styleEl.hasAttribute('data-navigate-once') && styleEl.textContent && styleEl.textContent.includes('tailwindcss')) {
                        styleEl.setAttribute('data-navigate-once', '');
                    }
                });
            }

            protectTailwindStyleTags();

            if (!window.__cemaraHeadStyleObserver) {
                window.__cemaraHeadStyleObserver = new MutationObserver(() => {
                    protectTailwindStyleTags();
                });
                window.__cemaraHeadStyleObserver.observe(document.head, { childList: true });
            }

            if (!window.__cemaraNavThemeGuards) {
                window.__cemaraNavThemeGuards = true;

                document.addEventListener('livewire:navigating', () => {
                    document.documentElement.classList.add('navigating');
                    protectTailwindStyleTags();
                    syncRootClasses();
                });

                document.addEventListener('livewire:navigated', () => {
                    syncRootClasses();
                    protectTailwindStyleTags();
                    requestAnimationFrame(() => {
                        requestAnimationFrame(() => {
                            document.documentElement.classList.remove('navigating');
                        });
                    });
                });
            }
        })();
    </script>

    <style data-navigate-once>
        [x-cloak] { display: none !important; }
        html { background-color: #F7F7F5; color: #1c1917; }
        html.dark { background-color: #0D1110; color: #f5f5f4; }
        html.dark body { background-color: #0D1110; color: #f5f5f4; }
        body { font-family: 'Inter', system-ui, -apple-system, sans-serif; }

        /* Pre-compiled critical dark surfaces so frame-0 swaps never flash white before Tailwind CDN scans */
        html.dark .dark\:bg-\[\#0D1110\] { background-color: #0D1110; }
        html.dark .dark\:bg-\[\#141A18\] { background-color: #141A18; }
        html.dark .dark\:bg-\[\#121716\] { background-color: #121716; }
        html.dark .dark\:bg-\[\#1B2220\] { background-color: #1B2220; }
        html.dark .dark\:bg-\[\#151B19\] { background-color: #151B19; }
        html.dark #sidebar { background-color: #121716; }

        /* Suppress color transitions during SPA navigation swaps so theme never cross-fades from light */
        html.navigating *,
        html.navigating *::before,
        html.navigating *::after {
            transition: none !important;
        }

        /* Zero-Flicker Sidebar Layout (Desktop Mini-Rail + Mobile Drawer) */
        @media (max-width: 1279px) {
            #sidebar { transform: translateX(-100%); width: 15.5rem; }
            #sidebar.mobile-open { transform: translateX(0) !important; }
            .main-content-layout { padding-left: 0 !important; }
        }

        @media (min-width: 1280px) {
            #sidebar { transform: translateX(0); width: 15.5rem; }
            .main-content-layout { padding-left: 15.5rem; }

            html.sidebar-collapsed #sidebar {
                transform: translateX(0) !important;
                width: 4.25rem !important;
            }
            html.sidebar-collapsed .main-content-layout {
                padding-left: 4.25rem !important;
            }
            html.sidebar-collapsed #sidebar .sidebar-label,
            html.sidebar-collapsed #sidebar .sidebar-brand-text,
            html.sidebar-collapsed #sidebar .sidebar-profile-text,
            html.sidebar-collapsed #sidebar .sidebar-badge-inline {
                display: none !important;
            }
            html.sidebar-collapsed #sidebar .sidebar-brand {
                justify-content: center;
                padding-left: 0;
                padding-right: 0;
            }
            html.sidebar-collapsed #sidebar .sidebar-nav {
                padding-left: 0.625rem;
                padding-right: 0.625rem;
            }
            html.sidebar-collapsed #sidebar .sidebar-group-title {
                font-size: 0 !important;
                line-height: 0 !important;
                height: 1px;
                padding: 0 !important;
                margin: 0.35rem 0.5rem 0.65rem;
                background-color: rgba(168, 162, 158, 0.28);
            }
            html.dark.sidebar-collapsed #sidebar .sidebar-group-title {
                background-color: rgba(255, 255, 255, 0.08);
            }
            html.sidebar-collapsed #sidebar .sidebar-group:first-child .sidebar-group-title {
                display: none !important;
            }
            html.sidebar-collapsed #sidebar .sidebar-link {
                justify-content: center;
                padding: 0 !important;
                width: 2.5rem;
                height: 2.25rem;
                margin-left: auto;
                margin-right: auto;
            }
            html.sidebar-collapsed #sidebar .sidebar-profile-wrap {
                padding: 0.625rem;
            }
            html.sidebar-collapsed #sidebar .sidebar-profile-card {
                flex-direction: column;
                padding: 0.375rem;
                gap: 0.375rem;
                justify-content: center;
            }
        }

        body.app-ready #sidebar { transition: transform 0.22s cubic-bezier(0.4, 0, 0.2, 1), width 0.22s cubic-bezier(0.4, 0, 0.2, 1); }
        body.app-ready .main-content-layout { transition: padding-left 0.22s cubic-bezier(0.4, 0, 0.2, 1); }

        /* Clean Standard Scrollbars (thin + hover-revealed on sidebar) */
        :root {
            --sb-thumb: rgba(120, 113, 108, 0.35);
            --sb-track: transparent;
        }
        html.dark {
            --sb-thumb: rgba(216, 203, 183, 0.28);
        }

        html, body, main {
            scrollbar-width: thin;
            scrollbar-color: var(--sb-thumb) var(--sb-track);
        }

        #sidebar .sidebar-nav {
            --sidebar-sb-thumb: transparent;
            --sidebar-sb-track: transparent;
            scrollbar-width: thin;
            scrollbar-color: var(--sidebar-sb-thumb) var(--sidebar-sb-track);
            scrollbar-gutter: auto;
        }
        #sidebar:hover .sidebar-nav,
        #sidebar .sidebar-nav:focus-within {
            --sidebar-sb-thumb: rgba(87, 83, 78, 0.52);
        }
        html.dark #sidebar:hover .sidebar-nav,
        html.dark #sidebar .sidebar-nav:focus-within {
            --sidebar-sb-thumb: rgba(216, 203, 183, 0.42);
        }

        @supports not (scrollbar-color: auto) {
            html, body, main, #sidebar .sidebar-nav {
                scrollbar-width: auto;
            }
            ::-webkit-scrollbar { width: 6px; height: 6px; }
            ::-webkit-scrollbar-track { background: transparent; }
            ::-webkit-scrollbar-thumb { background: var(--sb-thumb); border-radius: 9999px; }
            #sidebar .sidebar-nav::-webkit-scrollbar { width: 5px; }
            #sidebar .sidebar-nav::-webkit-scrollbar-track { background: var(--sidebar-sb-track); }
            #sidebar .sidebar-nav::-webkit-scrollbar-thumb { background: var(--sidebar-sb-thumb); border-radius: 9999px; }
        }

        /* Accessible Data Table Scroll Region */
        .admin-table-wrap {
            overflow-x: auto;
            max-inline-size: 100%;
        }

        /* Modal Scroll Containment */
        dialog:modal { overscroll-behavior: contain; }
        dialog::backdrop { overflow: hidden; overscroll-behavior: contain; }

        /* Branded Cemara Sore Select Dropdowns (Progressive Enhancement via CSS base-select) */
        html { color-scheme: light; }
        html.dark { color-scheme: dark; }

        select option {
            background-color: #ffffff;
            color: #1c1917;
        }
        html.dark select option {
            background-color: #151B19;
            color: #e7e5e4;
        }

        @supports (appearance: base-select) {
            html select,
            html select::picker(select) {
                appearance: base-select !important;
            }

            html select {
                display: inline-flex;
                align-items: center;
                gap: 0.5rem;
                line-height: 1.4;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
                transition: border-color 150ms ease, background-color 150ms ease, box-shadow 150ms ease;
            }

            html select.appearance-none::picker-icon {
                display: none;
            }

            html select:not(.appearance-none)::picker-icon {
                color: #78716c;
                margin-left: auto;
                font-size: 0.7rem;
                transition: transform 180ms ease;
            }
            html.dark select:not(.appearance-none)::picker-icon {
                color: #a8a29e;
            }
            html select:not(.appearance-none):open::picker-icon {
                transform: rotate(180deg);
            }

            html select::picker(select) {
                background-color: #ffffff;
                color: #1c1917;
                border: 1px solid rgba(214, 211, 209, 0.9);
                border-radius: 0.75rem;
                padding: 0.3rem;
                margin-top: 0.3rem;
                min-width: anchor-size(width);
                max-height: 18rem;
                box-shadow: 0 12px 28px -6px rgba(16, 47, 21, 0.12), 0 4px 10px -2px rgba(0, 0, 0, 0.05);
                font-family: 'Inter', system-ui, -apple-system, sans-serif;
            }

            html.dark select::picker(select) {
                background-color: #151B19;
                color: #e7e5e4;
                border-color: rgba(255, 255, 255, 0.12);
                box-shadow: 0 18px 38px -6px rgba(0, 0, 0, 0.65), 0 4px 12px -2px rgba(0, 0, 0, 0.35);
            }

            html select option {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 0.75rem;
                padding: 0.45rem 0.65rem;
                border-radius: 0.5rem;
                font-size: 0.8125rem;
                font-weight: 500;
                white-space: nowrap;
                background-color: transparent;
                color: #292524;
                cursor: pointer;
                transition: background-color 120ms ease, color 120ms ease;
            }

            html.dark select option {
                background-color: transparent;
                color: #d6d3d1;
            }

            html select option:hover,
            html select option:focus-visible {
                background-color: #F4F2EC;
                color: #102F15;
                outline: none;
            }

            html.dark select option:hover,
            html.dark select option:focus-visible {
                background-color: rgba(255, 255, 255, 0.07);
                color: #ffffff;
                outline: none;
            }

            html select option:checked {
                background-color: rgba(16, 47, 21, 0.09);
                color: #102F15;
                font-weight: 600;
            }

            html.dark select option:checked {
                background-color: rgba(216, 203, 183, 0.14);
                color: #D8CBB7;
                font-weight: 600;
            }

            html select option::checkmark {
                order: 2;
                margin-left: auto;
                font-size: 0.75rem;
                font-weight: 700;
                color: #102F15;
            }

            html.dark select option::checkmark {
                color: #D8CBB7;
            }
        }

        /* Chat Animations & Markdown */
        #chat-messages { scrollbar-width: thin; scroll-behavior: smooth; }
        @keyframes slideIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
        .animate-slide-in { animation: slideIn 0.22s ease-out; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        .backdrop-fade-in { animation: fadeIn 0.15s ease-out; }
        .markdown-content h1, .markdown-content h2, .markdown-content h3 { font-weight: 600; margin: 0.45rem 0; }
        .markdown-content strong { font-weight: 600; }
        .markdown-content ul { list-style-type: disc; margin-left: 1.2rem; }
        .markdown-content ol { list-style-type: decimal; margin-left: 1.2rem; }
        .markdown-content p { margin-bottom: 0.45rem; }
    </style>

    @livewireStyles
</head>

<body class="bg-[#F7F7F5] text-stone-900 antialiased dark:bg-[#0D1110] dark:text-stone-100"
      x-data="{
          mobileSidebarOpen: false,
          darkMode: localStorage.getItem('darkMode') === 'true',

          toggleTheme() {
              this.darkMode = !this.darkMode;
              localStorage.setItem('darkMode', this.darkMode);
              document.cookie = 'cemara_dark=' + (this.darkMode ? '1' : '0') + '; path=/; max-age=31536000; SameSite=Lax';
              document.documentElement.classList.toggle('dark', this.darkMode);
          },

          toggleSidebar() {
              if (window.innerWidth < 1280) {
                  this.mobileSidebarOpen = !this.mobileSidebarOpen;
              } else {
                  const isCollapsed = document.documentElement.classList.toggle('sidebar-collapsed');
                  localStorage.setItem('sidebarOpenDesktop', !isCollapsed);
                  document.cookie = 'cemara_sidebar_collapsed=' + (isCollapsed ? '1' : '0') + '; path=/; max-age=31536000; SameSite=Lax';
                  window.dispatchEvent(new CustomEvent('cemara-sidebar-toggled', { detail: { collapsed: isCollapsed } }));
              }
          }
      }"
      @keydown.window="if (($event.ctrlKey || $event.metaKey) && !$event.altKey && !$event.shiftKey && $event.key.toLowerCase() === 'b') { $event.preventDefault(); toggleSidebar(); }"
      x-init="
          document.documentElement.classList.toggle('dark', darkMode);
          $watch('darkMode', val => document.documentElement.classList.toggle('dark', val));
          setTimeout(() => { document.body.classList.add('app-ready'); }, 50);
      ">

    <div id="app-layout">
        {{ $slot }}
    </div>

    {{-- AI Assistant (Admin & Owner Only) --}}
    @auth
        @if(in_array(auth()->user()->role, ['admin', 'owner']))
            <livewire:ai-chat />
        @endif
    @endauth

    {{-- Custom Slim Floating Toast (Bottom-Center, Sonner/Linear Style) --}}
    <div x-data="{
            toasts: [],
            add(detail) {
                const type = detail.type || 'info';
                const message = detail.message || '';
                if (!message) return;
                const id = Date.now() + Math.random();
                const duration = type === 'error' ? 4000 : 2500;
                const item = { id, type, message, visible: true, timer: null };
                this.toasts.push(item);
                if (this.toasts.length > 3) {
                    const oldest = this.toasts.shift();
                    if (oldest && oldest.timer) clearTimeout(oldest.timer);
                }
                this.startTimer(item, duration);
            },
            startTimer(item, ms = 2500) {
                if (item.timer) clearTimeout(item.timer);
                item.timer = setTimeout(() => this.remove(item.id), ms);
            },
            pauseTimer(item) {
                if (item.timer) clearTimeout(item.timer);
            },
            remove(id) {
                const idx = this.toasts.findIndex(t => t.id === id);
                if (idx !== -1) {
                    this.toasts[idx].visible = false;
                    setTimeout(() => {
                        this.toasts = this.toasts.filter(t => t.id !== id);
                    }, 180);
                }
            }
         }"
         @cemara-toast.window="add($event.detail)"
         aria-live="polite"
         aria-atomic="true"
         class="fixed bottom-20 md:bottom-6 left-1/2 -translate-x-1/2 z-[110] pointer-events-none flex flex-col-reverse items-center gap-2 w-full max-w-md px-4">
        <template x-for="toast in toasts" :key="toast.id">
            <div x-show="toast.visible"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                 x-transition:leave-end="opacity-0 translate-y-1 scale-95"
                 @mouseenter="pauseTimer(toast)"
                 @mouseleave="startTimer(toast, 1800)"
                 role="status"
                 class="pointer-events-auto inline-flex items-center gap-2.5 pl-3 pr-2.5 py-2 rounded-full bg-[#161D1A]/95 dark:bg-[#1F2925]/95 backdrop-blur-md text-stone-100 border border-white/15 shadow-lg shadow-black/25 max-w-full">
                {{-- Status Icon --}}
                <span class="w-5 h-5 rounded-full flex items-center justify-center shrink-0"
                      :class="{
                          'bg-emerald-500/20 text-emerald-400': toast.type === 'success',
                          'bg-rose-500/20 text-rose-400': toast.type === 'error',
                          'bg-amber-500/20 text-amber-400': toast.type === 'warning',
                          'bg-sky-500/20 text-sky-400': toast.type !== 'success' && toast.type !== 'error' && toast.type !== 'warning'
                      }">
                    <template x-if="toast.type === 'success'">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                    </template>
                    <template x-if="toast.type === 'error'">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                    </template>
                    <template x-if="toast.type === 'warning'">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008v.008H12v-.008z" /></svg>
                    </template>
                    <template x-if="toast.type !== 'success' && toast.type !== 'error' && toast.type !== 'warning'">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" /></svg>
                    </template>
                </span>

                {{-- Message --}}
                <span class="text-xs font-medium leading-snug text-stone-100 truncate max-w-[260px] sm:max-w-[340px]" x-text="toast.message"></span>

                {{-- Dismiss Button --}}
                <button type="button" @click="remove(toast.id)" aria-label="Tutup notifikasi"
                        class="p-1 rounded-full text-stone-400 hover:text-white hover:bg-white/10 transition-colors shrink-0 cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </template>
    </div>

    {{-- Custom Cemara Sore Confirm Dialog (Replaces Default SweetAlert2 Modals) --}}
    <div x-data="{
            open: false,
            title: '',
            message: '',
            confirmText: 'Lanjutkan',
            cancelText: 'Batal',
            variant: 'primary',
            showCancel: true,
            _resolve: null,
            show(opts) {
                this.title = opts.title || 'Konfirmasi';
                this.message = opts.message || '';
                this.confirmText = opts.confirmText || 'Lanjutkan';
                this.cancelText = opts.cancelText || 'Batal';
                this.variant = opts.variant || 'primary';
                this.showCancel = opts.showCancel !== false;
                this._resolve = opts.resolve || null;
                this.open = true;
            },
            close(confirmed) {
                if (!this.open) return;
                this.open = false;
                const res = this._resolve;
                this._resolve = null;
                if (res) res(Boolean(confirmed));
            }
         }"
         @cemara-confirm.window="show($event.detail)"
         @keydown.window.escape="if (open) close(false)"
         x-show="open"
         x-cloak
         style="display: none;"
         role="alertdialog"
         aria-modal="true"
         aria-labelledby="cemara-confirm-title"
         class="fixed inset-0 z-[120] overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4 py-6">
            {{-- Backdrop --}}
            <div x-show="open"
                 x-transition:enter="transition ease-out duration-150"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-120"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @click="close(false)"
                 class="fixed inset-0 bg-stone-950/50 backdrop-blur-[2px]"></div>

            {{-- Dialog Card --}}
            <div x-show="open"
                 x-transition:enter="transition ease-out duration-180"
                 x-transition:enter-start="opacity-0 scale-95 translate-y-1"
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-120"
                 x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                 x-transition:leave-end="opacity-0 scale-95 translate-y-1"
                 class="relative bg-white dark:bg-[#151B19] rounded-2xl max-w-sm w-full border border-stone-200/80 dark:border-white/10 shadow-xl overflow-hidden text-left">
                <div class="p-5 sm:p-6 flex items-start gap-3.5">
                    {{-- Subtle Variant Icon --}}
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0 mt-0.5"
                         :class="{
                             'bg-rose-50 dark:bg-rose-500/15 text-rose-600 dark:text-rose-400': variant === 'danger',
                             'bg-amber-50 dark:bg-amber-500/15 text-amber-600 dark:text-amber-400': variant === 'warning',
                             'bg-[#102F15]/10 dark:bg-[#D8CBB7]/15 text-[#102F15] dark:text-[#D8CBB7]': variant !== 'danger' && variant !== 'warning'
                         }">
                        <template x-if="variant === 'danger'">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                            </svg>
                        </template>
                        <template x-if="variant === 'warning'">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                            </svg>
                        </template>
                        <template x-if="variant !== 'danger' && variant !== 'warning'">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                            </svg>
                        </template>
                    </div>

                    <div class="min-w-0 flex-1">
                        <h3 id="cemara-confirm-title" class="text-sm sm:text-base font-semibold text-stone-900 dark:text-white leading-snug" x-text="title"></h3>
                        <p class="text-xs sm:text-[13px] text-stone-500 dark:text-stone-400 leading-relaxed mt-1" x-text="message"></p>
                    </div>
                </div>

                <div class="px-5 py-3.5 bg-stone-50/70 dark:bg-white/[0.02] border-t border-stone-200/80 dark:border-white/10 flex items-center justify-end gap-2">
                    <template x-if="showCancel">
                        <button type="button" @click="close(false)"
                                class="px-3.5 py-2 rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] hover:bg-stone-100 dark:hover:bg-white/10 text-stone-700 dark:text-stone-300 text-xs font-medium transition-colors cursor-pointer"
                                x-text="cancelText"></button>
                    </template>
                    <button type="button" @click="close(true)"
                            class="px-4 py-2 rounded-lg text-xs font-semibold transition-colors cursor-pointer"
                            :class="{
                                'bg-rose-600 hover:bg-rose-700 text-white': variant === 'danger',
                                'bg-amber-600 hover:bg-amber-700 text-white': variant === 'warning',
                                'bg-[#102F15] hover:bg-[#194320] dark:bg-[#D8CBB7] dark:hover:bg-white text-white dark:text-[#0D1A0F]': variant !== 'danger' && variant !== 'warning'
                            }"
                            x-text="confirmText"></button>
                </div>
            </div>
        </div>
    </div>

    {{-- Reusable Cemara Sore Alpine Date Picker Factory (loaded before Livewire/Alpine) --}}
    <script data-navigate-once>
        window.cemaraDatePicker = function() {
            const monthsLong = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
            const monthsShort = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];

            function pad(n) { return String(n).padStart(2, '0'); }
            function toIso(y, m, d) { return `${y}-${pad(m + 1)}-${pad(d)}`; }
            function parseIso(str) {
                if (!str || typeof str !== 'string') return null;
                const parts = str.split('-').map(Number);
                if (parts.length !== 3 || parts.some(isNaN)) return null;
                return { y: parts[0], m: parts[1] - 1, d: parts[2] };
            }

            const now = new Date();
            const todayIso = toIso(now.getFullYear(), now.getMonth(), now.getDate());

            return {
                value: '',
                open: false,
                viewYear: now.getFullYear(),
                viewMonth: now.getMonth(),
                posTop: 0,
                posLeft: 0,

                init() {
                    this.syncViewToValue();
                    this.$watch('value', () => this.syncViewToValue());
                },

                syncViewToValue() {
                    const parsed = parseIso(this.value);
                    if (parsed) {
                        this.viewYear = parsed.y;
                        this.viewMonth = parsed.m;
                    }
                },

                toggle() {
                    if (this.open) {
                        this.close();
                    } else {
                        this.syncViewToValue();
                        this.updatePosition();
                        this.open = true;
                    }
                },

                close() {
                    this.open = false;
                },

                updatePosition() {
                    const el = this.$refs.trigger;
                    if (!el) return;
                    const rect = el.getBoundingClientRect();
                    const popW = 272;
                    const popH = 315;
                    let left = rect.left;
                    if (left + popW > window.innerWidth - 12) {
                        left = Math.max(12, rect.right - popW);
                    }
                    let top = rect.bottom + 6;
                    if (top + popH > window.innerHeight - 12 && rect.top - popH - 6 > 12) {
                        top = rect.top - popH - 6;
                    }
                    this.posLeft = Math.round(left);
                    this.posTop = Math.round(top);
                },

                prevMonth() {
                    if (this.viewMonth === 0) {
                        this.viewMonth = 11;
                        this.viewYear--;
                    } else {
                        this.viewMonth--;
                    }
                },

                nextMonth() {
                    if (this.viewMonth === 11) {
                        this.viewMonth = 0;
                        this.viewYear++;
                    } else {
                        this.viewMonth++;
                    }
                },

                selectDate(iso) {
                    this.value = iso;
                    this.open = false;
                },

                selectToday() {
                    this.selectDate(todayIso);
                },

                isSelected(iso) {
                    return this.value === iso;
                },

                formattedLabel(placeholder) {
                    const parsed = parseIso(this.value);
                    if (!parsed) return placeholder;
                    return `${pad(parsed.d)} ${monthsShort[parsed.m]} ${parsed.y}`;
                },

                get monthYearLabel() {
                    return `${monthsLong[this.viewMonth]} ${this.viewYear}`;
                },

                get calendarCells() {
                    const first = new Date(this.viewYear, this.viewMonth, 1);
                    const startOffset = (first.getDay() + 6) % 7;
                    const daysInMonth = new Date(this.viewYear, this.viewMonth + 1, 0).getDate();
                    const prevMonthDays = new Date(this.viewYear, this.viewMonth, 0).getDate();
                    const cells = [];

                    for (let i = startOffset - 1; i >= 0; i--) {
                        const d = prevMonthDays - i;
                        const py = this.viewMonth === 0 ? this.viewYear - 1 : this.viewYear;
                        const pm = this.viewMonth === 0 ? 11 : this.viewMonth - 1;
                        const iso = toIso(py, pm, d);
                        cells.push({ key: 'p-' + iso, day: d, iso, inMonth: false, isToday: iso === todayIso });
                    }

                    for (let d = 1; d <= daysInMonth; d++) {
                        const iso = toIso(this.viewYear, this.viewMonth, d);
                        cells.push({ key: 'c-' + iso, day: d, iso, inMonth: true, isToday: iso === todayIso });
                    }

                    const remaining = (7 - (cells.length % 7)) % 7;
                    for (let d = 1; d <= remaining; d++) {
                        const ny = this.viewMonth === 11 ? this.viewYear + 1 : this.viewYear;
                        const nm = this.viewMonth === 11 ? 0 : this.viewMonth + 1;
                        const iso = toIso(ny, nm, d);
                        cells.push({ key: 'n-' + iso, day: d, iso, inMonth: false, isToday: iso === todayIso });
                    }

                    return cells;
                }
            };
        };

        // Reusable Cemara Sore Dashboard Charts Controller (SPA/wire:navigate safe)
        window.cemaraDashboardCharts = function() {
            function formatCompactRupiah(value) {
                const num = Number(value) || 0;
                if (num === 0) return 'Rp 0';
                if (num >= 1_000_000_000) {
                    return 'Rp ' + new Intl.NumberFormat('id-ID', { maximumFractionDigits: 1 }).format(num / 1_000_000_000) + ' M';
                }
                if (num >= 1_000_000) {
                    return 'Rp ' + new Intl.NumberFormat('id-ID', { maximumFractionDigits: 1 }).format(num / 1_000_000) + ' jt';
                }
                if (num >= 1_000) {
                    return 'Rp ' + new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(num / 1_000) + ' rb';
                }
                return 'Rp ' + new Intl.NumberFormat('id-ID').format(num);
            }

            function getTheme(isDark) {
                return {
                    textColor: isDark ? '#a8a29e' : '#78716c',
                    gridColor: isDark ? 'rgba(255,255,255,0.08)' : '#e7e5e4',
                    strokeColor: isDark ? '#141A18' : '#ffffff',
                    totalTextColor: isDark ? '#f5f5f4' : '#1c1917',
                    barColor: isDark ? '#D8CBB7' : '#102F15'
                };
            }

            function getDonutColors(isDark, labels) {
                const map = isDark
                    ? {
                        QRIS: '#D8CBB7',
                        CASH: '#4EA866',
                        TUNAI: '#4EA866',
                        TRANSFER: '#D4A359',
                        DEBIT: '#7FA89B',
                        EWALLET: '#A8A29E'
                    }
                    : {
                        QRIS: '#102F15',
                        CASH: '#3D7A4D',
                        TUNAI: '#3D7A4D',
                        TRANSFER: '#B08D57',
                        DEBIT: '#64748B',
                        EWALLET: '#78716C'
                    };
                const fallback = isDark
                    ? ['#D8CBB7', '#4EA866', '#D4A359', '#7FA89B', '#A8A29E']
                    : ['#102F15', '#3D7A4D', '#B08D57', '#64748B', '#78716C'];

                return (labels || []).map((label, idx) => {
                    const key = String(label || '').toUpperCase().trim();
                    return map[key] || fallback[idx % fallback.length];
                });
            }

            return {
                salesChart: null,
                paymentChart: null,
                salesSig: null,
                paymentSig: null,
                paymentLabels: [],
                themeObserver: null,
                retryTimer: null,
                themeTimer: null,
                resizeTimer: null,
                _navigatingHandler: null,
                _unhookMorph: null,
                destroyed: false,

                init() {
                    this.destroyed = false;
                    this.bootCharts(0);

                    // Watch ONLY actual dark-mode or sidebar-collapse changes (ignore 'navigating' class mutations)
                    let lastDark = document.documentElement.classList.contains('dark');
                    let lastCollapsed = document.documentElement.classList.contains('sidebar-collapsed');
                    this.themeObserver = new MutationObserver(() => {
                        if (this.destroyed || !this.$el.isConnected || document.documentElement.classList.contains('navigating')) return;
                        const nowDark = document.documentElement.classList.contains('dark');
                        const nowCollapsed = document.documentElement.classList.contains('sidebar-collapsed');

                        if (nowDark !== lastDark) {
                            lastDark = nowDark;
                            clearTimeout(this.themeTimer);
                            this.themeTimer = setTimeout(() => {
                                this.updateThemeSmoothly();
                            }, 15);
                        }

                        if (nowCollapsed !== lastCollapsed) {
                            lastCollapsed = nowCollapsed;
                            clearTimeout(this.resizeTimer);
                            this.resizeTimer = setTimeout(() => {
                                window.dispatchEvent(new Event('resize'));
                            }, 220);
                        }
                    });
                    this.themeObserver.observe(document.documentElement, {
                        attributes: true,
                        attributeFilter: ['class']
                    });

                    this._navigatingHandler = () => {
                        this.destroyed = true;
                        clearTimeout(this.retryTimer);
                        clearTimeout(this.themeTimer);
                        clearTimeout(this.resizeTimer);
                        this.destroyCharts();
                    };
                    document.addEventListener('livewire:navigating', this._navigatingHandler);

                    if (window.Livewire && typeof window.Livewire.hook === 'function') {
                        this._unhookMorph = window.Livewire.hook('morph.updated', ({ el }) => {
                            if (!this.destroyed && this.$el.isConnected && (el === this.$el || this.$el.contains(el) || el.contains(this.$el))) {
                                requestAnimationFrame(() => this.renderCharts());
                            }
                        });
                    }
                },

                bootCharts(attempt) {
                    if (this.destroyed || !this.$el || !this.$el.isConnected) return;

                    // Wait until SPA 'navigating' class (transition: none) clears so mount animations play smoothly
                    if (document.documentElement.classList.contains('navigating') && attempt < 15) {
                        this.retryTimer = setTimeout(() => this.bootCharts(attempt + 1), 35);
                        return;
                    }

                    if (typeof window.ApexCharts === 'undefined') {
                        if (attempt === 0 && !document.querySelector('script[src*="apexcharts"]')) {
                            const s = document.createElement('script');
                            s.src = 'https://cdn.jsdelivr.net/npm/apexcharts';
                            s.onload = () => this.bootCharts(attempt + 1);
                            document.head.appendChild(s);
                            return;
                        }
                        if (attempt < 80) {
                            this.retryTimer = setTimeout(() => this.bootCharts(attempt + 1), 60);
                        }
                        return;
                    }

                    const salesEl = this.$refs.salesChart;
                    if (salesEl && salesEl.clientWidth === 0 && attempt < 25) {
                        this.retryTimer = setTimeout(() => this.bootCharts(attempt + 1), 40);
                        return;
                    }

                    requestAnimationFrame(() => {
                        if (!this.destroyed && this.$el && this.$el.isConnected) {
                            this.renderCharts();
                        }
                    });
                },

                destroySalesChart() {
                    if (this.salesChart) {
                        try { this.salesChart.destroy(); } catch (e) {}
                        this.salesChart = null;
                    }
                    this.salesSig = null;
                },

                destroyPaymentChart() {
                    if (this.paymentChart) {
                        try { this.paymentChart.destroy(); } catch (e) {}
                        this.paymentChart = null;
                    }
                    this.paymentSig = null;
                },

                destroyCharts() {
                    this.destroySalesChart();
                    this.destroyPaymentChart();
                },

                renderCharts() {
                    if (this.destroyed || !this.$el || !this.$el.isConnected || typeof window.ApexCharts === 'undefined') return;

                    const salesWrapper = this.$refs.salesWrapper;
                    const salesElement = this.$refs.salesChart;
                    const paymentWrapper = this.$refs.paymentWrapper;
                    const paymentElement = this.$refs.paymentChart;

                    const isDark = document.documentElement.classList.contains('dark');
                    const theme = getTheme(isDark);

                    // 1. Sales Bar Chart
                    if (salesElement && salesWrapper) {
                        const rawLabels = salesWrapper.getAttribute('data-labels') || '[]';
                        const rawValues = salesWrapper.getAttribute('data-values') || '[]';
                        const sig = rawLabels + '|' + rawValues;
                        const isMounted = Boolean(this.salesChart && salesElement.querySelector('.apexcharts-canvas'));

                        if (!isMounted || this.salesSig !== sig) {
                            let labels = [];
                            let data = [];
                            try {
                                labels = JSON.parse(rawLabels);
                                data = JSON.parse(rawValues);
                            } catch (e) {}

                            const salesOptions = {
                                series: [{ name: 'Pendapatan', data: data }],
                                chart: {
                                    type: 'bar',
                                    height: window.innerWidth < 768 ? 240 : 290,
                                    fontFamily: 'Inter, system-ui, sans-serif',
                                    toolbar: { show: false },
                                    zoom: { enabled: false },
                                    background: 'transparent',
                                    animations: { enabled: true, easing: 'easeinout', speed: 300 }
                                },
                                plotOptions: {
                                    bar: { borderRadius: labels.length > 14 ? 4 : 6, columnWidth: labels.length > 14 ? '55%' : '36%' }
                                },
                                colors: [theme.barColor],
                                dataLabels: { enabled: false },
                                xaxis: {
                                    categories: labels,
                                    labels: { style: { colors: theme.textColor, fontSize: '11px', fontWeight: 500 } },
                                    axisBorder: { show: false },
                                    axisTicks: { show: false }
                                },
                                yaxis: {
                                    min: 0,
                                    tickAmount: 5,
                                    forceNiceScale: true,
                                    labels: {
                                        formatter: formatCompactRupiah,
                                        style: { colors: theme.textColor, fontSize: '11px', fontWeight: 500 }
                                    }
                                },
                                grid: {
                                    borderColor: theme.gridColor,
                                    strokeDashArray: 3,
                                    yaxis: { lines: { show: true } },
                                    xaxis: { lines: { show: false } }
                                },
                                tooltip: {
                                    theme: isDark ? 'dark' : 'light',
                                    y: { formatter: (val) => 'Rp ' + new Intl.NumberFormat('id-ID').format(val) }
                                }
                            };

                            this.destroySalesChart();
                            salesElement.innerHTML = '';
                            this.salesChart = new ApexCharts(salesElement, salesOptions);
                            this.salesChart.render();
                            this.salesSig = sig;
                        }
                    }

                    // 2. Payment Method Donut Chart
                    if (paymentElement && paymentWrapper) {
                        const rawStats = paymentWrapper.getAttribute('data-stats') || '[]';
                        let paymentData = [];
                        try {
                            paymentData = JSON.parse(rawStats);
                        } catch (e) {}

                        if (paymentData && paymentData.length > 0) {
                            const isMounted = Boolean(this.paymentChart && paymentElement.querySelector('.apexcharts-canvas'));

                            if (!isMounted || this.paymentSig !== rawStats) {
                                const series = paymentData.map(item => Number(item.count));
                                const labels = paymentData.map(item => String(item.payment_method || '').toUpperCase());
                                this.paymentLabels = labels;

                                const donutOptions = {
                                    series: series,
                                    labels: labels,
                                    chart: {
                                        type: 'donut',
                                        height: 270,
                                        fontFamily: 'Inter, system-ui, sans-serif',
                                        background: 'transparent',
                                        animations: { enabled: true, easing: 'easeinout', speed: 300 }
                                    },
                                    colors: getDonutColors(isDark, labels),
                                    plotOptions: {
                                        pie: {
                                            expandOnClick: false,
                                            donut: {
                                                size: '74%',
                                                labels: {
                                                    show: true,
                                                    name: { show: true, fontSize: '11px', color: theme.textColor },
                                                    value: { show: true, fontSize: '20px', fontWeight: '700', color: theme.totalTextColor },
                                                    total: {
                                                        show: true,
                                                        label: 'Total',
                                                        color: theme.textColor,
                                                        fontSize: '11px',
                                                        formatter: (w) => w.globals.seriesTotals.reduce((a, b) => a + b, 0)
                                                    }
                                                }
                                            }
                                        }
                                    },
                                    dataLabels: { enabled: false },
                                    stroke: { show: true, colors: [theme.strokeColor], width: 2 },
                                    legend: {
                                        position: 'bottom',
                                        fontSize: '11px',
                                        labels: { colors: theme.textColor }
                                    },
                                    tooltip: { theme: isDark ? 'dark' : 'light' }
                                };

                                // Recreate cleanly on period/data switch so donut center Total always recalculates accurately
                                this.destroyPaymentChart();
                                paymentElement.innerHTML = '';
                                this.paymentChart = new ApexCharts(paymentElement, donutOptions);
                                this.paymentChart.render();
                                this.paymentSig = rawStats;
                            }
                        } else {
                            this.destroyPaymentChart();
                            paymentElement.innerHTML = '<div class="flex items-center justify-center h-full text-stone-400 text-xs">Belum ada transaksi pada periode ini</div>';
                            this.paymentSig = 'empty';
                        }
                    }
                },

                updateThemeSmoothly() {
                    if (this.destroyed || !this.$el || !this.$el.isConnected) return;
                    const isDark = document.documentElement.classList.contains('dark');
                    const theme = getTheme(isDark);

                    if (this.salesChart && this.$refs.salesChart?.querySelector('.apexcharts-canvas')) {
                        this.salesChart.updateOptions({
                            colors: [theme.barColor],
                            tooltip: {
                                theme: isDark ? 'dark' : 'light',
                                y: { formatter: (val) => 'Rp ' + new Intl.NumberFormat('id-ID').format(val) }
                            },
                            xaxis: { labels: { style: { colors: theme.textColor, fontSize: '11px', fontWeight: 500 } } },
                            yaxis: {
                                min: 0,
                                tickAmount: 5,
                                forceNiceScale: true,
                                labels: {
                                    formatter: formatCompactRupiah,
                                    style: { colors: theme.textColor, fontSize: '11px', fontWeight: 500 }
                                }
                            },
                            grid: { borderColor: theme.gridColor }
                        }, false, false);
                    }

                    if (this.paymentChart && this.$refs.paymentChart?.querySelector('.apexcharts-canvas')) {
                        this.paymentChart.updateOptions({
                            colors: getDonutColors(isDark, this.paymentLabels),
                            tooltip: { theme: isDark ? 'dark' : 'light' },
                            stroke: { colors: [theme.strokeColor] },
                            legend: { labels: { colors: theme.textColor } },
                            plotOptions: {
                                pie: {
                                    donut: {
                                        labels: {
                                            name: { color: theme.textColor },
                                            value: { color: theme.totalTextColor },
                                            total: { color: theme.textColor }
                                        }
                                    }
                                }
                            }
                        }, false, false);
                    }
                },

                destroy() {
                    this.destroyed = true;
                    clearTimeout(this.retryTimer);
                    clearTimeout(this.themeTimer);
                    clearTimeout(this.resizeTimer);
                    if (this.themeObserver) {
                        this.themeObserver.disconnect();
                        this.themeObserver = null;
                    }
                    if (this._navigatingHandler) {
                        document.removeEventListener('livewire:navigating', this._navigatingHandler);
                        this._navigatingHandler = null;
                    }
                    if (typeof this._unhookMorph === 'function') {
                        this._unhookMorph();
                        this._unhookMorph = null;
                    }
                    this.destroyCharts();
                }
            };
        };

        // Reusable Cemara Sore Analytics Charts Controller (Peak Hours, Weekday, Category)
        window.cemaraAnalyticsCharts = function() {
            function formatCompactRupiah(value) {
                const num = Number(value) || 0;
                if (num === 0) return 'Rp 0';
                if (num >= 1_000_000_000) {
                    return 'Rp ' + new Intl.NumberFormat('id-ID', { maximumFractionDigits: 1 }).format(num / 1_000_000_000) + ' M';
                }
                if (num >= 1_000_000) {
                    return 'Rp ' + new Intl.NumberFormat('id-ID', { maximumFractionDigits: 1 }).format(num / 1_000_000) + ' jt';
                }
                if (num >= 1_000) {
                    return 'Rp ' + new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(num / 1_000) + ' rb';
                }
                return 'Rp ' + new Intl.NumberFormat('id-ID').format(num);
            }

            function getTheme(isDark) {
                return {
                    textColor: isDark ? '#a8a29e' : '#78716c',
                    gridColor: isDark ? 'rgba(255,255,255,0.07)' : '#e7e5e4',
                    peakBar: isDark ? '#D8CBB7' : '#102F15',
                    normalBar: isDark ? 'rgba(216, 203, 183, 0.28)' : 'rgba(16, 47, 21, 0.25)',
                    salesBar: isDark ? '#D8CBB7' : '#102F15',
                    profitBar: isDark ? '#4EA866' : '#3D7A4D',
                };
            }

            return {
                hourlyChart: null,
                weekdayChart: null,
                categoryChart: null,
                hourlySig: null,
                weekdaySig: null,
                categorySig: null,
                themeObserver: null,
                retryTimer: null,
                themeTimer: null,
                resizeTimer: null,
                _navigatingHandler: null,
                _unhookMorph: null,
                destroyed: false,

                init() {
                    this.destroyed = false;
                    this.bootCharts(0);

                    // Watch ONLY actual dark-mode or sidebar-collapse changes (ignore 'navigating' class mutations)
                    let lastDark = document.documentElement.classList.contains('dark');
                    let lastCollapsed = document.documentElement.classList.contains('sidebar-collapsed');
                    this.themeObserver = new MutationObserver(() => {
                        if (this.destroyed || !this.$el.isConnected || document.documentElement.classList.contains('navigating')) return;
                        const nowDark = document.documentElement.classList.contains('dark');
                        const nowCollapsed = document.documentElement.classList.contains('sidebar-collapsed');

                        if (nowDark !== lastDark) {
                            lastDark = nowDark;
                            clearTimeout(this.themeTimer);
                            this.themeTimer = setTimeout(() => {
                                this.hourlySig = null;
                                this.weekdaySig = null;
                                this.categorySig = null;
                                this.renderCharts();
                            }, 20);
                        }

                        if (nowCollapsed !== lastCollapsed) {
                            lastCollapsed = nowCollapsed;
                            clearTimeout(this.resizeTimer);
                            this.resizeTimer = setTimeout(() => {
                                window.dispatchEvent(new Event('resize'));
                            }, 220);
                        }
                    });
                    this.themeObserver.observe(document.documentElement, {
                        attributes: true,
                        attributeFilter: ['class']
                    });

                    this._navigatingHandler = () => {
                        this.destroyed = true;
                        clearTimeout(this.retryTimer);
                        clearTimeout(this.themeTimer);
                        clearTimeout(this.resizeTimer);
                        this.destroyCharts();
                    };
                    document.addEventListener('livewire:navigating', this._navigatingHandler);

                    if (window.Livewire && typeof window.Livewire.hook === 'function') {
                        this._unhookMorph = window.Livewire.hook('morph.updated', ({ el }) => {
                            if (!this.destroyed && this.$el.isConnected && (el === this.$el || this.$el.contains(el) || el.contains(this.$el))) {
                                requestAnimationFrame(() => this.renderCharts());
                            }
                        });
                    }
                },

                bootCharts(attempt) {
                    if (this.destroyed || !this.$el || !this.$el.isConnected) return;

                    // Wait until SPA 'navigating' class (transition: none) clears so mount animations play smoothly
                    if (document.documentElement.classList.contains('navigating') && attempt < 15) {
                        this.retryTimer = setTimeout(() => this.bootCharts(attempt + 1), 35);
                        return;
                    }

                    if (typeof window.ApexCharts === 'undefined') {
                        if (attempt === 0 && !document.querySelector('script[src*="apexcharts"]')) {
                            const s = document.createElement('script');
                            s.src = 'https://cdn.jsdelivr.net/npm/apexcharts';
                            s.onload = () => this.bootCharts(attempt + 1);
                            document.head.appendChild(s);
                            return;
                        }
                        if (attempt < 80) {
                            this.retryTimer = setTimeout(() => this.bootCharts(attempt + 1), 60);
                        }
                        return;
                    }

                    const probe = this.$refs.hourlyChart;
                    if (probe && probe.clientWidth === 0 && attempt < 25) {
                        this.retryTimer = setTimeout(() => this.bootCharts(attempt + 1), 40);
                        return;
                    }

                    requestAnimationFrame(() => {
                        if (!this.destroyed && this.$el && this.$el.isConnected) {
                            this.renderCharts();
                        }
                    });
                },

                destroyOne(key) {
                    if (this[key]) {
                        try { this[key].destroy(); } catch (e) {}
                        this[key] = null;
                    }
                },

                destroyCharts() {
                    this.destroyOne('hourlyChart');
                    this.destroyOne('weekdayChart');
                    this.destroyOne('categoryChart');
                    this.hourlySig = null;
                    this.weekdaySig = null;
                    this.categorySig = null;
                },

                renderCharts() {
                    if (this.destroyed || !this.$el || !this.$el.isConnected || typeof window.ApexCharts === 'undefined') return;

                    const isDark = document.documentElement.classList.contains('dark');
                    const theme = getTheme(isDark);
                    const themeKey = isDark ? 'dark' : 'light';

                    // 1. Peak Hours Bar Chart
                    const hourlyWrap = this.$refs.hourlyWrapper;
                    const hourlyEl = this.$refs.hourlyChart;
                    if (hourlyWrap && hourlyEl) {
                        const raw = hourlyWrap.getAttribute('data-payload') || '{}';
                        const sig = themeKey + '|' + raw;
                        const isMounted = Boolean(this.hourlyChart && hourlyEl.querySelector('.apexcharts-canvas'));

                        if (!isMounted || this.hourlySig !== sig) {
                            let payload = { metric: 'transactions', labels: [], values: [], peakIndex: -1 };
                            try { payload = JSON.parse(raw); } catch (e) {}

                            const hasData = (payload.values || []).some(v => Number(v) > 0);
                            if (hasData) {
                                const isRev = payload.metric === 'revenue';
                                const colors = (payload.labels || []).map((_, idx) =>
                                    idx === payload.peakIndex ? theme.peakBar : theme.normalBar
                                );

                                const opts = {
                                    series: [{ name: isRev ? 'Omzet' : 'Transaksi', data: payload.values }],
                                    chart: {
                                        type: 'bar',
                                        height: 280,
                                        fontFamily: 'Inter, system-ui, sans-serif',
                                        toolbar: { show: false },
                                        zoom: { enabled: false },
                                        background: 'transparent',
                                        animations: { enabled: true, easing: 'easeinout', speed: 260 }
                                    },
                                    plotOptions: {
                                        bar: {
                                            distributed: true,
                                            borderRadius: 6,
                                            borderRadiusApplication: 'end',
                                            columnWidth: '58%'
                                        }
                                    },
                                    colors: colors,
                                    legend: { show: false },
                                    dataLabels: { enabled: false },
                                    xaxis: {
                                        categories: payload.labels,
                                        labels: { style: { colors: theme.textColor, fontSize: '11px', fontWeight: 500 } },
                                        axisBorder: { show: false },
                                        axisTicks: { show: false }
                                    },
                                    yaxis: {
                                        min: 0,
                                        forceNiceScale: true,
                                        labels: {
                                            formatter: (v) => isRev ? formatCompactRupiah(v) : String(Math.round(Number(v) || 0)),
                                            style: { colors: theme.textColor, fontSize: '11px', fontWeight: 500 }
                                        }
                                    },
                                    grid: {
                                        borderColor: theme.gridColor,
                                        strokeDashArray: 3,
                                        yaxis: { lines: { show: true } },
                                        xaxis: { lines: { show: false } }
                                    },
                                    tooltip: {
                                        theme: themeKey,
                                        y: {
                                            formatter: (val) => isRev
                                                ? 'Rp ' + new Intl.NumberFormat('id-ID').format(val)
                                                : new Intl.NumberFormat('id-ID').format(val) + ' nota'
                                        }
                                    }
                                };

                                this.destroyOne('hourlyChart');
                                hourlyEl.innerHTML = '';
                                this.hourlyChart = new ApexCharts(hourlyEl, opts);
                                this.hourlyChart.render();
                            } else {
                                this.destroyOne('hourlyChart');
                                hourlyEl.innerHTML = '<div class="flex items-center justify-center h-[280px] text-stone-400 text-xs">Belum ada transaksi pada periode ini</div>';
                            }
                            this.hourlySig = sig;
                        }
                    }

                    // 2. Weekday Performance Bar Chart
                    const weekdayWrap = this.$refs.weekdayWrapper;
                    const weekdayEl = this.$refs.weekdayChart;
                    if (weekdayWrap && weekdayEl) {
                        const raw = weekdayWrap.getAttribute('data-payload') || '{}';
                        const sig = themeKey + '|' + raw;
                        const isMounted = Boolean(this.weekdayChart && weekdayEl.querySelector('.apexcharts-canvas'));

                        if (!isMounted || this.weekdaySig !== sig) {
                            let payload = { labels: [], values: [], counts: [], busiestIndex: -1 };
                            try { payload = JSON.parse(raw); } catch (e) {}

                            const hasData = (payload.values || []).some(v => Number(v) > 0);
                            if (hasData) {
                                const colors = (payload.labels || []).map((_, idx) =>
                                    idx === payload.busiestIndex ? theme.peakBar : theme.normalBar
                                );

                                const opts = {
                                    series: [{ name: 'Rata-rata Omzet / Hari', data: payload.values }],
                                    chart: {
                                        type: 'bar',
                                        height: 280,
                                        fontFamily: 'Inter, system-ui, sans-serif',
                                        toolbar: { show: false },
                                        zoom: { enabled: false },
                                        background: 'transparent',
                                        animations: { enabled: true, easing: 'easeinout', speed: 260 }
                                    },
                                    plotOptions: {
                                        bar: {
                                            distributed: true,
                                            borderRadius: 6,
                                            borderRadiusApplication: 'end',
                                            columnWidth: '50%'
                                        }
                                    },
                                    colors: colors,
                                    legend: { show: false },
                                    dataLabels: { enabled: false },
                                    xaxis: {
                                        categories: payload.labels,
                                        labels: { style: { colors: theme.textColor, fontSize: '11px', fontWeight: 500 } },
                                        axisBorder: { show: false },
                                        axisTicks: { show: false }
                                    },
                                    yaxis: {
                                        min: 0,
                                        tickAmount: 4,
                                        forceNiceScale: true,
                                        labels: {
                                            formatter: formatCompactRupiah,
                                            style: { colors: theme.textColor, fontSize: '11px', fontWeight: 500 }
                                        }
                                    },
                                    grid: {
                                        borderColor: theme.gridColor,
                                        strokeDashArray: 3,
                                        yaxis: { lines: { show: true } },
                                        xaxis: { lines: { show: false } }
                                    },
                                    tooltip: {
                                        theme: themeKey,
                                        y: {
                                            formatter: (val, ctx) => {
                                                const cnt = (payload.counts || [])[ctx.dataPointIndex] || 0;
                                                return 'Rp ' + new Intl.NumberFormat('id-ID').format(val) + ' / hari (' + cnt + ' nota)';
                                            }
                                        }
                                    }
                                };

                                this.destroyOne('weekdayChart');
                                weekdayEl.innerHTML = '';
                                this.weekdayChart = new ApexCharts(weekdayEl, opts);
                                this.weekdayChart.render();
                            } else {
                                this.destroyOne('weekdayChart');
                                weekdayEl.innerHTML = '<div class="flex items-center justify-center h-[280px] text-stone-400 text-xs">Belum ada data harian</div>';
                            }
                            this.weekdaySig = sig;
                        }
                    }

                    // 3. Category Contribution Horizontal Bar Chart (Omzet vs Profit)
                    const catWrap = this.$refs.categoryWrapper;
                    const catEl = this.$refs.categoryChart;
                    if (catWrap && catEl) {
                        const raw = catWrap.getAttribute('data-payload') || '{}';
                        const sig = themeKey + '|' + raw;
                        const isMounted = Boolean(this.categoryChart && catEl.querySelector('.apexcharts-canvas'));

                        if (!isMounted || this.categorySig !== sig) {
                            let payload = { labels: [], sales: [], profits: [] };
                            try { payload = JSON.parse(raw); } catch (e) {}

                            if ((payload.labels || []).length > 0) {
                                const dynamicHeight = Math.max(250, payload.labels.length * 52);
                                const opts = {
                                    series: [
                                        { name: 'Omzet', data: payload.sales },
                                        { name: 'Profit', data: payload.profits }
                                    ],
                                    chart: {
                                        type: 'bar',
                                        height: dynamicHeight,
                                        fontFamily: 'Inter, system-ui, sans-serif',
                                        toolbar: { show: false },
                                        background: 'transparent',
                                        animations: { enabled: true, easing: 'easeinout', speed: 260 }
                                    },
                                    plotOptions: {
                                        bar: {
                                            horizontal: true,
                                            borderRadius: 5,
                                            borderRadiusApplication: 'end',
                                            barHeight: '62%'
                                        }
                                    },
                                    colors: [theme.salesBar, theme.profitBar],
                                    dataLabels: { enabled: false },
                                    xaxis: {
                                        categories: payload.labels,
                                        labels: {
                                            formatter: formatCompactRupiah,
                                            style: { colors: theme.textColor, fontSize: '11px', fontWeight: 500 }
                                        },
                                        axisBorder: { show: false },
                                        axisTicks: { show: false }
                                    },
                                    yaxis: {
                                        labels: {
                                            maxWidth: 150,
                                            style: { colors: theme.textColor, fontSize: '11.5px', fontWeight: 500 }
                                        }
                                    },
                                    grid: {
                                        borderColor: theme.gridColor,
                                        strokeDashArray: 3,
                                        xaxis: { lines: { show: true } },
                                        yaxis: { lines: { show: false } }
                                    },
                                    legend: {
                                        position: 'top',
                                        horizontalAlign: 'right',
                                        fontSize: '11px',
                                        labels: { colors: theme.textColor }
                                    },
                                    tooltip: {
                                        theme: themeKey,
                                        y: {
                                            formatter: (val) => 'Rp ' + new Intl.NumberFormat('id-ID').format(val)
                                        }
                                    }
                                };

                                this.destroyOne('categoryChart');
                                catEl.innerHTML = '';
                                this.categoryChart = new ApexCharts(catEl, opts);
                                this.categoryChart.render();
                            } else {
                                this.destroyOne('categoryChart');
                                catEl.innerHTML = '<div class="flex items-center justify-center h-[250px] text-stone-400 text-xs">Belum ada penjualan kategori</div>';
                            }
                            this.categorySig = sig;
                        }
                    }
                },

                destroy() {
                    this.destroyed = true;
                    clearTimeout(this.retryTimer);
                    clearTimeout(this.themeTimer);
                    clearTimeout(this.resizeTimer);
                    if (this.themeObserver) {
                        this.themeObserver.disconnect();
                        this.themeObserver = null;
                    }
                    if (this._navigatingHandler) {
                        document.removeEventListener('livewire:navigating', this._navigatingHandler);
                        this._navigatingHandler = null;
                    }
                    if (typeof this._unhookMorph === 'function') {
                        this._unhookMorph();
                        this._unhookMorph = null;
                    }
                    this.destroyCharts();
                }
            };
        };

        // SPA-safe Supervisor Stock & Operational Dashboard Charts (4 Stock-Focused Charts)
        window.cemaraSupervisorCharts = function() {
            return {
                catChart: null,
                stockChart: null,
                topUsedChart: null,
                mutChart: null,
                _themeObserver: null,
                _unhookMorph: null,
                _lastPayloadSig: '',
                _retryTimer: null,
                _renderAttempts: 0,

                readPayload() {
                    const el = this.$refs.supData;
                    if (!el) return null;
                    try { return JSON.parse(el.textContent || '{}'); } catch (e) { return null; }
                },

                destroyCharts() {
                    if (this._retryTimer) {
                        clearTimeout(this._retryTimer);
                        this._retryTimer = null;
                    }
                    for (const key of ['catChart', 'stockChart', 'topUsedChart', 'mutChart']) {
                        if (this[key]) {
                            try { this[key].destroy(); } catch (e) {}
                            this[key] = null;
                        }
                    }
                },

                renderAll() {
                    if (typeof ApexCharts === 'undefined') {
                        if (this._renderAttempts < 25) {
                            this._renderAttempts++;
                            this._retryTimer = setTimeout(() => this.renderAll(), 120);
                        }
                        return;
                    }
                    this._renderAttempts = 0;

                    const data = this.readPayload();
                    const catEl = this.$refs.supCatChart;
                    const stkEl = this.$refs.supStockChart;
                    const topEl = this.$refs.supTopUsedChart;
                    const mutEl = this.$refs.supMutChart;
                    if (!data || !catEl || !stkEl || !topEl || !mutEl) return;

                    this.destroyCharts();
                    catEl.innerHTML = '';
                    stkEl.innerHTML = '';
                    topEl.innerHTML = '';
                    mutEl.innerHTML = '';

                    const isDark = document.documentElement.classList.contains('dark');
                    const textColor = isDark ? '#a8a29e' : '#78716c';
                    const gridColor = isDark ? 'rgba(255,255,255,0.06)' : 'rgba(28,25,23,0.07)';
                    const safeColor = isDark ? '#4EA866' : '#102F15';
                    const warnColor = isDark ? '#D4A359' : '#D97706';
                    const emptyColor = '#E11D48';
                    const accentColor = isDark ? '#D8CBB7' : '#102F15';

                    // 1. Kesehatan Stok per Kategori (Stacked Horizontal Bar)
                    const catData = data.categories || { labels: [], safe: [], warning: [], empty: [] };
                    this.catChart = new ApexCharts(catEl, {
                        series: [
                            { name: 'Aman', data: catData.safe || [] },
                            { name: 'Menipis', data: catData.warning || [] },
                            { name: 'Habis', data: catData.empty || [] }
                        ],
                        chart: {
                            type: 'bar',
                            height: 255,
                            stacked: true,
                            toolbar: { show: false },
                            fontFamily: 'Inter, system-ui, sans-serif',
                            background: 'transparent',
                            animations: { enabled: true, speed: 350 }
                        },
                        plotOptions: {
                            bar: { horizontal: true, borderRadius: 4, barHeight: '56%' }
                        },
                        colors: [safeColor, warnColor, emptyColor],
                        dataLabels: { enabled: false },
                        xaxis: {
                            categories: catData.labels || [],
                            axisBorder: { show: false },
                            axisTicks: { show: false },
                            labels: { style: { colors: textColor, fontSize: '11px' }, formatter: (v) => Math.round(v) }
                        },
                        yaxis: {
                            labels: { style: { colors: textColor, fontSize: '11px' } }
                        },
                        grid: { borderColor: gridColor, strokeDashArray: 3, yaxis: { lines: { show: false } } },
                        legend: {
                            position: 'top',
                            horizontalAlign: 'right',
                            fontSize: '11px',
                            labels: { colors: textColor },
                            markers: { width: 8, height: 8, radius: 99 }
                        },
                        tooltip: {
                            theme: isDark ? 'dark' : 'light',
                            y: { formatter: (val) => val + ' bahan' }
                        }
                    });
                    this.catChart.render();

                    // 2. Status Stok Bahan (Donut)
                    const healthSeries = data.stockHealth || [0, 0, 0];
                    const totalStockItems = healthSeries.reduce((a, b) => a + b, 0);

                    this.stockChart = new ApexCharts(stkEl, {
                        series: totalStockItems > 0 ? healthSeries : [1],
                        labels: totalStockItems > 0 ? ['Aman', 'Menipis', 'Habis'] : ['Belum ada bahan'],
                        chart: {
                            type: 'donut',
                            height: 255,
                            fontFamily: 'Inter, system-ui, sans-serif',
                            background: 'transparent',
                            animations: { enabled: true, speed: 350 }
                        },
                        colors: totalStockItems > 0
                            ? [safeColor, warnColor, emptyColor]
                            : [isDark ? '#27272a' : '#e7e5e4'],
                        stroke: { width: 2, colors: [isDark ? '#141A18' : '#ffffff'] },
                        dataLabels: { enabled: false },
                        plotOptions: {
                            pie: {
                                donut: {
                                    size: '72%',
                                    labels: {
                                        show: true,
                                        name: { show: true, fontSize: '11px', color: textColor },
                                        value: {
                                            show: true,
                                            fontSize: '20px',
                                            fontWeight: 600,
                                            color: isDark ? '#f5f5f4' : '#1c1917',
                                            formatter: (val) => val
                                        },
                                        total: {
                                            show: true,
                                            label: 'Total Bahan',
                                            fontSize: '11px',
                                            color: textColor,
                                            formatter: () => String(totalStockItems)
                                        }
                                    }
                                }
                            }
                        },
                        legend: {
                            position: 'bottom',
                            fontSize: '11px',
                            labels: { colors: textColor },
                            markers: { width: 8, height: 8, radius: 99 }
                        },
                        tooltip: {
                            theme: isDark ? 'dark' : 'light',
                            y: { formatter: (val) => val + ' bahan' }
                        }
                    });
                    this.stockChart.render();

                    // 3. Top 7 Bahan Paling Sering Terpakai (Horizontal Bar dengan label qty langsung di batang)
                    const topData = data.topUsed || { mode: 'usage', labels: [], counts: [], details: [], badges: [] };
                    const topMax = Math.max(1, ...(topData.counts || [0]));
                    this.topUsedChart = new ApexCharts(topEl, {
                        series: [{
                            name: topData.mode === 'usage' ? 'Frekuensi Terpakai' : 'Jumlah Resep Menu',
                            data: topData.counts || []
                        }],
                        chart: {
                            type: 'bar',
                            height: 245,
                            toolbar: { show: false },
                            fontFamily: 'Inter, system-ui, sans-serif',
                            background: 'transparent',
                            animations: { enabled: true, speed: 350 }
                        },
                        plotOptions: {
                            bar: {
                                horizontal: true,
                                borderRadius: 5,
                                barHeight: '58%',
                                dataLabels: { position: 'center' }
                            }
                        },
                        colors: [accentColor],
                        dataLabels: {
                            enabled: true,
                            style: {
                                fontSize: '11px',
                                fontWeight: 600,
                                colors: [isDark ? '#0D1A0F' : '#ffffff']
                            },
                            formatter: (val, { dataPointIndex }) => (topData.badges || [])[dataPointIndex] || (val + 'x')
                        },
                        xaxis: {
                            categories: topData.labels || [],
                            min: 0,
                            max: topMax,
                            tickAmount: Math.min(topMax, 5),
                            axisBorder: { show: false },
                            axisTicks: { show: false },
                            labels: {
                                style: { colors: textColor, fontSize: '11px' },
                                formatter: (v) => {
                                    const n = Math.round(v);
                                    if (Math.abs(v - n) > 0.01) return '';
                                    return topData.mode === 'usage' ? (n + 'x') : String(n);
                                }
                            }
                        },
                        yaxis: {
                            labels: { style: { colors: textColor, fontSize: '11px' } }
                        },
                        grid: { borderColor: gridColor, strokeDashArray: 3, yaxis: { lines: { show: false } } },
                        tooltip: {
                            theme: isDark ? 'dark' : 'light',
                            y: {
                                formatter: (val, { dataPointIndex }) => {
                                    const suffix = topData.mode === 'usage' ? 'x terpakai' : ' menu';
                                    const detail = (topData.details || [])[dataPointIndex] || '';
                                    return val + suffix + (detail ? ' — ' + detail : '');
                                }
                            }
                        }
                    });
                    this.topUsedChart.render();

                    // 4. Aktivitas Mutasi Stok 7 Hari Terakhir (Stacked Column)
                    const mutData = data.mutations || { labels: [], restock: [], usage: [], adjust: [] };
                    this.mutChart = new ApexCharts(mutEl, {
                        series: [
                            { name: 'Restok', data: mutData.restock || [] },
                            { name: 'POS / Void', data: mutData.usage || [] },
                            { name: 'Opname / Waste', data: mutData.adjust || [] }
                        ],
                        chart: {
                            type: 'bar',
                            height: 245,
                            stacked: true,
                            toolbar: { show: false },
                            fontFamily: 'Inter, system-ui, sans-serif',
                            background: 'transparent',
                            animations: { enabled: true, speed: 350 }
                        },
                        plotOptions: {
                            bar: { borderRadius: 5, columnWidth: '46%' }
                        },
                        colors: [safeColor, isDark ? '#D8CBB7' : '#78716c', warnColor],
                        dataLabels: { enabled: false },
                        xaxis: {
                            categories: mutData.labels || [],
                            axisBorder: { show: false },
                            axisTicks: { show: false },
                            labels: { style: { colors: textColor, fontSize: '11px' } }
                        },
                        yaxis: {
                            min: 0,
                            forceNiceScale: true,
                            labels: { style: { colors: textColor, fontSize: '11px' }, formatter: (v) => Math.round(v) }
                        },
                        grid: { borderColor: gridColor, strokeDashArray: 3, xaxis: { lines: { show: false } } },
                        legend: {
                            position: 'top',
                            horizontalAlign: 'right',
                            fontSize: '11px',
                            labels: { colors: textColor },
                            markers: { width: 8, height: 8, radius: 99 }
                        },
                        tooltip: {
                            theme: isDark ? 'dark' : 'light',
                            y: { formatter: (val) => val + ' mutasi' }
                        }
                    });
                    this.mutChart.render();
                },

                init() {
                    this.$nextTick(() => {
                        this._lastPayloadSig = this.$refs.supData ? (this.$refs.supData.textContent || '') : '';
                        this.renderAll();
                    });

                    if (typeof Livewire !== 'undefined' && typeof Livewire.hook === 'function') {
                        this._unhookMorph = Livewire.hook('morph.updated', () => {
                            this.$nextTick(() => {
                                const sig = this.$refs.supData ? (this.$refs.supData.textContent || '') : '';
                                if (sig && sig !== this._lastPayloadSig) {
                                    this._lastPayloadSig = sig;
                                    this.renderAll();
                                }
                            });
                        });
                    }

                    let lastDark = document.documentElement.classList.contains('dark');
                    this._themeObserver = new MutationObserver(() => {
                        const nowDark = document.documentElement.classList.contains('dark');
                        if (nowDark !== lastDark) {
                            lastDark = nowDark;
                            this.renderAll();
                        }
                    });
                    this._themeObserver.observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
                },

                destroy() {
                    if (this._themeObserver) {
                        this._themeObserver.disconnect();
                        this._themeObserver = null;
                    }
                    if (typeof this._unhookMorph === 'function') {
                        this._unhookMorph();
                        this._unhookMorph = null;
                    }
                    this.destroyCharts();
                }
            };
        };
    </script>

    @livewireScripts
    @stack('scripts')

    <script data-navigate-once>
        // --- AI CHATBOT HELPERS ---
        function toggleChat() {
            Livewire.dispatch('toggleChat');
            const icon = document.getElementById('chat-icon');
            if (icon) {
                icon.style.transform = 'rotate(360deg)';
                setTimeout(() => { icon.style.transform = 'rotate(0deg)'; }, 200);
            }
        }

        function scrollToBottom() {
            const chatMessages = document.getElementById('chat-messages');
            if (chatMessages) {
                setTimeout(() => {
                    chatMessages.scrollTo({ top: chatMessages.scrollHeight, behavior: 'smooth' });
                }, 50);
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            if (!document.getElementById('chat-toggle-btn')) return;

            scrollToBottom();
            Livewire.on('scroll-to-bottom', () => scrollToBottom());
            Livewire.on('start-typing-animation', (event) => simulateTypingAnimation(event.message));
        });

        function simulateTypingAnimation(message) {
            const messagesContainer = document.getElementById('messages-container');
            const typingIndicator = document.getElementById('typing-indicator');
            if (!messagesContainer) return;
            if (typingIndicator) typingIndicator.remove();

            const messageElement = document.createElement('div');
            messageElement.className = 'flex justify-start message-item';
            messageElement.innerHTML = `
                <div class="max-w-[85%]">
                    <div class="bg-white dark:bg-[#171E1C] border border-stone-200 dark:border-white/10 rounded-2xl rounded-tl-sm px-4 py-3 typing-message">
                        <div class="text-sm markdown-content typing-text text-stone-800 dark:text-stone-200"></div>
                    </div>
                </div>
            `;
            messagesContainer.appendChild(messageElement);
            scrollToBottom();

            const typingText = messageElement.querySelector('.typing-text');
            let index = 0;
            function typeCharacter() {
                if (index < message.length) {
                    typingText.innerHTML = marked.parse(message.substring(0, index + 1));
                    index++;
                    scrollToBottom();
                    setTimeout(typeCharacter, 10);
                } else {
                    typingText.innerHTML = marked.parse(message);
                    setTimeout(() => {
                        Livewire.dispatch('add-bot-message-from-js', { message: message });
                    }, 400);
                }
            }
            setTimeout(typeCharacter, 300);
        }

        Livewire.hook('morph.updated', () => { scrollToBottom(); });

        // Global Custom Toast Helper & Livewire Listener
        window.showCemaraToast = function(type, message) {
            window.dispatchEvent(new CustomEvent('cemara-toast', {
                detail: { type: type || 'info', message: message || '' }
            }));
        };

        document.addEventListener('livewire:init', () => {
            if (window.__cemaraToastBound) return;
            window.__cemaraToastBound = true;
            Livewire.on('show-toast', (event) => {
                const data = Array.isArray(event) ? event[0] : event;
                window.showCemaraToast(data.type, data.message);
            });
        });

        // Global Custom Confirm Dialog Helper
        window.cemaraConfirm = function(options = {}) {
            return new Promise((resolve) => {
                window.dispatchEvent(new CustomEvent('cemara-confirm', {
                    detail: { ...options, resolve }
                }));
            });
        };

        // Global Logout Confirmation
        async function confirmLogout() {
            const ok = await window.cemaraConfirm({
                title: 'Keluar dari sistem?',
                message: 'Sesi akun Anda saat ini akan diakhiri dan diarahkan ke halaman login.',
                confirmText: 'Ya, Keluar',
                cancelText: 'Batal',
                variant: 'primary'
            });
            if (!ok) return;

            const form = document.getElementById('logout-form');
            if (form) {
                form.submit();
            } else {
                const dynamicForm = document.createElement('form');
                dynamicForm.method = 'POST';
                dynamicForm.action = "{{ route('logout') }}";
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = "{{ csrf_token() }}";
                dynamicForm.appendChild(csrfInput);
                document.body.appendChild(dynamicForm);
                dynamicForm.submit();
            }
        }

        // Sync Theme & Sidebar State on Livewire SPA Navigation
        document.addEventListener('livewire:navigated', function() {
            document.documentElement.classList.toggle('dark', localStorage.getItem('darkMode') === 'true');
            if (window.innerWidth >= 1280) {
                document.documentElement.classList.toggle('sidebar-collapsed', localStorage.getItem('sidebarOpenDesktop') === 'false');
            }
        });
    </script>
</body>
</html>
