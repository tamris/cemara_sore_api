<div class="min-h-screen bg-[#F7F7F5] dark:bg-[#0D1110] transition-colors duration-200">
    {{-- 1. Sidebar --}}
    @include('livewire.includes.sidebar')

    {{-- 2. Main Content Wrapper --}}
    <div class="main-content-layout flex flex-col min-h-screen">

        {{-- Header --}}
        @include('livewire.includes.header', [
            'title' => 'Pengguna',
            'subtitle' => 'Kelola akun administrator dan staf kasir',
        ])

        {{-- Content --}}
        <main class="p-4 sm:p-6 space-y-5 flex-1 max-w-[1600px] w-full mx-auto">

            @include('livewire.includes.flash-toast')

            {{-- Main Card --}}
            <div class="bg-white dark:bg-[#141A18] rounded-xl border border-stone-200/80 dark:border-white/10 transition-colors overflow-hidden">

                {{-- Card Header & Toolbar --}}
                <div class="p-4 sm:p-5 border-b border-stone-200/80 dark:border-white/10 space-y-4">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3.5">
                        <div>
                            <h2 class="text-sm sm:text-base font-semibold text-stone-900 dark:text-white tracking-tight">Daftar Pengguna & Kasir</h2>
                            <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">Kelola akun login, PIN aplikasi, dan izin akses sistem</p>
                        </div>

                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                            {{-- Filter Role --}}
                            <div class="relative w-full sm:w-44">
                                <select wire:model.live="roleFilter"
                                    aria-label="Filter Jabatan"
                                    class="appearance-none w-full pl-3.5 pr-9 py-2 text-xs sm:text-sm font-medium border border-stone-200 dark:border-white/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#102F15]/20 focus:border-[#102F15] dark:focus:border-[#D8CBB7] bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white cursor-pointer transition-colors">
                                    <option value="">Semua Jabatan</option>
                                    <option value="admin">Administrator</option>
                                    <option value="supervisor">Supervisor</option>
                                    <option value="kasir">Kasir (Staf)</option>
                                </select>
                                <svg class="w-4 h-4 text-stone-400 pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>

                            {{-- Search Input --}}
                            <div class="relative w-full sm:w-56">
                                <input type="text" wire:model.live.debounce.300ms="search"
                                    placeholder="Cari nama atau email..."
                                    class="w-full pl-9 pr-3.5 py-2 text-xs sm:text-sm border border-stone-200 dark:border-white/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#102F15]/20 focus:border-[#102F15] dark:focus:border-[#D8CBB7] bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white placeholder-stone-400 dark:placeholder-stone-500 transition-colors">
                                <svg class="w-4 h-4 text-stone-400 dark:text-stone-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>

                            {{-- Primary CTA --}}
                            <button type="button" wire:click="openModal"
                                class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-lg bg-[#102F15] hover:bg-[#194320] dark:bg-[#D8CBB7] dark:hover:bg-white text-white dark:text-[#0D1A0F] font-semibold text-xs sm:text-sm transition-colors cursor-pointer shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                                </svg>
                                <span>Tambah Pengguna</span>
                            </button>
                        </div>
                    </div>

                    {{-- Segmented Status Tabs --}}
                    <div class="inline-flex items-center gap-1 p-1 rounded-lg bg-stone-100/90 dark:bg-white/[0.05] overflow-x-auto max-w-full scrollbar-none">
                        <button type="button" wire:click="setStatusFilter('all')"
                            class="px-3 py-1.5 rounded-md text-xs font-medium transition-all flex items-center gap-1.5 whitespace-nowrap cursor-pointer {{ $statusFilter === 'all' ? 'bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white shadow-xs' : 'text-stone-600 dark:text-stone-400 hover:text-stone-900 dark:hover:text-white' }}">
                            <span>Semua</span>
                            <span class="tabular-nums text-[11px] font-semibold px-1.5 py-0.2 rounded {{ $statusFilter === 'all' ? 'bg-stone-100 dark:bg-white/10 text-stone-700 dark:text-stone-200' : 'text-stone-400 dark:text-stone-500' }}">{{ $countAll }}</span>
                        </button>

                        <button type="button" wire:click="setStatusFilter('active')"
                            class="px-3 py-1.5 rounded-md text-xs font-medium transition-all flex items-center gap-1.5 whitespace-nowrap cursor-pointer {{ $statusFilter === 'active' ? 'bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white shadow-xs' : 'text-stone-600 dark:text-stone-400 hover:text-stone-900 dark:hover:text-white' }}">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            <span>Aktif</span>
                            <span class="tabular-nums text-[11px] font-semibold px-1.5 py-0.2 rounded {{ $statusFilter === 'active' ? 'bg-emerald-50 dark:bg-emerald-500/15 text-emerald-700 dark:text-emerald-300' : 'text-stone-400 dark:text-stone-500' }}">{{ $countActive }}</span>
                        </button>

                        <button type="button" wire:click="setStatusFilter('inactive')"
                            class="px-3 py-1.5 rounded-md text-xs font-medium transition-all flex items-center gap-1.5 whitespace-nowrap cursor-pointer {{ $statusFilter === 'inactive' ? 'bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white shadow-xs' : 'text-stone-600 dark:text-stone-400 hover:text-stone-900 dark:hover:text-white' }}">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                            <span>Non-Aktif</span>
                            <span class="tabular-nums text-[11px] font-semibold px-1.5 py-0.2 rounded {{ $statusFilter === 'inactive' ? 'bg-amber-50 dark:bg-amber-500/15 text-amber-700 dark:text-amber-300' : 'text-stone-400 dark:text-stone-500' }}">{{ $countInactive }}</span>
                        </button>

                        <button type="button" wire:click="setStatusFilter('trashed')"
                            class="px-3 py-1.5 rounded-md text-xs font-medium transition-all flex items-center gap-1.5 whitespace-nowrap cursor-pointer {{ $statusFilter === 'trashed' ? 'bg-white dark:bg-[#1B2220] text-rose-700 dark:text-rose-300 shadow-xs' : 'text-stone-600 dark:text-stone-400 hover:text-rose-600 dark:hover:text-rose-400' }}">
                            <span>Arsip</span>
                            @if($countTrashed > 0)
                                <span class="tabular-nums text-[11px] font-semibold px-1.5 py-0.2 rounded {{ $statusFilter === 'trashed' ? 'bg-rose-50 dark:bg-rose-500/15 text-rose-700 dark:text-rose-300' : 'bg-rose-50 dark:bg-rose-500/10 text-rose-600 dark:text-rose-400' }}">{{ $countTrashed }}</span>
                            @endif
                        </button>
                    </div>
                </div>

                {{-- Table Responsive Area --}}
                <div class="admin-table-wrap scrollbar-thin" tabindex="0" role="region" aria-label="Daftar Pengguna">
                    <table class="w-full text-left border-collapse min-w-[720px]">
                        <thead class="bg-stone-50/80 dark:bg-white/[0.02] text-[11px] uppercase tracking-wider text-stone-500 dark:text-stone-400 font-semibold border-b border-stone-200/80 dark:border-white/10">
                            <tr>
                                <th class="px-5 py-3">Pengguna</th>
                                <th class="px-4 py-3">Email Login</th>
                                <th class="px-4 py-3">Jabatan</th>
                                <th class="px-4 py-3 text-center">Status Akses</th>
                                <th class="px-4 py-3">Terdaftar</th>
                                <th class="px-5 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100 dark:divide-white/[0.06] text-xs sm:text-sm">
                            @forelse($users as $user)
                            <tr class="hover:bg-stone-50/70 dark:hover:bg-white/[0.02] transition-colors {{ $user->trashed() ? 'opacity-70 bg-rose-50/20 dark:bg-rose-950/10' : '' }}">
                                {{-- Nama --}}
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-[#102F15]/10 dark:bg-[#D8CBB7]/15 text-[#102F15] dark:text-[#D8CBB7] flex items-center justify-center font-semibold text-xs shrink-0">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                        <div class="flex items-center gap-1.5 min-w-0">
                                            <span class="font-medium text-stone-900 dark:text-white">{{ $user->name }}</span>
                                            @if(auth()->id() === $user->id)
                                                <span class="text-[10px] px-1.5 py-0.5 rounded-md bg-stone-100 dark:bg-white/10 text-stone-600 dark:text-stone-300 font-semibold">Anda</span>
                                            @endif
                                            @if($user->trashed())
                                                <span class="text-[10px] px-1.5 py-0.5 rounded-md bg-rose-50 dark:bg-rose-500/15 text-rose-700 dark:text-rose-300 font-semibold">Arsip</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                {{-- Email --}}
                                <td class="px-4 py-3.5 whitespace-nowrap text-stone-600 dark:text-stone-300 font-mono text-xs">
                                    {{ $user->email }}
                                </td>

                                {{-- Jabatan --}}
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    @if(in_array($user->role, ['admin', 'owner'], true))
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-[#102F15]/10 dark:bg-[#D8CBB7]/15 text-[#102F15] dark:text-[#D8CBB7]">
                                            {{ $user->role === 'owner' ? 'Owner' : 'Administrator' }}
                                        </span>
                                    @elseif($user->role === 'supervisor')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-amber-50 dark:bg-amber-500/15 text-amber-700 dark:text-amber-300">
                                            Supervisor
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-medium bg-stone-100 dark:bg-white/[0.07] text-stone-700 dark:text-stone-300">
                                            Kasir
                                        </span>
                                    @endif
                                </td>

                                {{-- Status Akses Toggle --}}
                                <td class="px-4 py-3.5 whitespace-nowrap text-center">
                                    @if($user->trashed())
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-medium bg-rose-50 dark:bg-rose-500/15 text-rose-700 dark:text-rose-300">
                                            Diarsipkan
                                        </span>
                                    @else
                                        <button type="button" wire:click="toggleStatus({{ $user->id }})"
                                            @if(auth()->id() === $user->id) disabled title="Akun yang sedang login tidak dapat dinonaktifkan" @else title="Klik untuk ubah status login" @endif
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[11px] font-semibold transition-colors border {{ auth()->id() === $user->id ? 'cursor-not-allowed opacity-75' : 'cursor-pointer' }} {{ $user->is_active ? 'bg-emerald-50/80 text-emerald-700 border-emerald-200/80 dark:bg-emerald-500/10 dark:text-emerald-300 dark:border-emerald-500/20 hover:bg-emerald-100/70 dark:hover:bg-emerald-500/20' : 'bg-stone-100 text-stone-500 border-stone-200 dark:bg-white/[0.05] dark:text-stone-400 dark:border-white/10 hover:bg-stone-200/70 dark:hover:bg-white/10' }}">
                                            <span class="w-1.5 h-1.5 rounded-full {{ $user->is_active ? 'bg-emerald-500' : 'bg-stone-400' }}"></span>
                                            <span>{{ $user->is_active ? 'Aktif' : 'Non-Aktif' }}</span>
                                        </button>
                                    @endif
                                </td>

                                {{-- Terdaftar --}}
                                <td class="px-4 py-3.5 whitespace-nowrap text-stone-500 dark:text-stone-400 tabular-nums text-xs">
                                    {{ $user->created_at->format('d M Y') }}
                                </td>

                                {{-- Aksi --}}
                                <td class="px-5 py-3.5 whitespace-nowrap text-right">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        @if($user->trashed())
                                            <button type="button" onclick="confirmRestoreUser({{ $user->id }}, @js($user->name))"
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg border border-emerald-200 dark:border-emerald-500/30 text-xs font-medium text-emerald-700 dark:text-emerald-300 bg-white dark:bg-transparent hover:bg-emerald-50 dark:hover:bg-emerald-500/10 transition-colors cursor-pointer">
                                                Pulihkan
                                            </button>

                                            <button type="button" onclick="confirmForceDeleteUser({{ $user->id }}, @js($user->name))"
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg border border-rose-200 dark:border-rose-500/30 text-xs font-medium text-rose-700 dark:text-rose-400 bg-white dark:bg-transparent hover:bg-rose-50 dark:hover:bg-rose-500/10 transition-colors cursor-pointer">
                                                Hapus Permanen
                                            </button>
                                        @else
                                            <button type="button" wire:click="edit({{ $user->id }})"
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg border border-stone-200 dark:border-white/10 text-xs font-medium text-stone-700 dark:text-stone-200 bg-white dark:bg-white/[0.03] hover:bg-stone-50 dark:hover:bg-white/[0.08] transition-colors cursor-pointer">
                                                Edit
                                            </button>

                                            @if(auth()->id() !== $user->id)
                                                <button type="button" onclick="confirmDeleteUser({{ $user->id }}, @js($user->name))"
                                                    class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg border border-stone-200 dark:border-white/10 text-xs font-medium text-rose-600 dark:text-rose-400 bg-white dark:bg-white/[0.03] hover:bg-rose-50 dark:hover:bg-rose-500/10 hover:border-rose-200 dark:hover:border-rose-500/30 transition-colors cursor-pointer"
                                                    title="Arsipkan Pengguna">
                                                    Arsipkan
                                                </button>
                                            @endif
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-14 text-center">
                                    <p class="text-stone-500 dark:text-stone-400 font-medium text-sm">
                                        @if($statusFilter === 'trashed')
                                            Tidak ada akun pengguna yang diarsipkan.
                                        @else
                                            Tidak ada pengguna yang sesuai dengan filter.
                                        @endif
                                    </p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if($users->hasPages())
                <div class="px-5 py-3.5 border-t border-stone-200/80 dark:border-white/10">
                    {{ $users->links() }}
                </div>
                @endif
            </div>
        </main>
    </div>

    {{-- Modal Form --}}
    @if($isOpen)
    <div class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true" aria-labelledby="user-modal-title"
         x-data @keydown.window.escape="$wire.closeModal()">
        <div class="flex items-center justify-center min-h-screen px-4 py-6">
            {{-- Backdrop --}}
            <div class="fixed inset-0 bg-stone-950/50 backdrop-blur-[2px] transition-opacity" wire:click="closeModal"></div>

            {{-- Modal Content --}}
            <div class="relative bg-white dark:bg-[#151B19] rounded-2xl text-left overflow-hidden shadow-xl max-w-lg w-full border border-stone-200/80 dark:border-white/10">
                <form wire:submit.prevent="{{ $isEdit ? 'update' : 'store' }}">
                    {{-- Modal Header --}}
                    <div class="px-5 sm:px-6 py-4 border-b border-stone-200/80 dark:border-white/10 flex items-center justify-between">
                        <div>
                            <h3 id="user-modal-title" class="text-base font-semibold text-stone-900 dark:text-white">
                                {{ $isEdit ? 'Ubah Data Pengguna' : 'Tambah Pengguna Baru' }}
                            </h3>
                            <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">Atur kredensial login dan peran staf</p>
                        </div>
                        <button type="button" wire:click="closeModal" aria-label="Tutup"
                            class="p-1.5 rounded-lg text-stone-400 hover:text-stone-700 dark:hover:text-stone-200 hover:bg-stone-100 dark:hover:bg-white/5 transition-colors cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    {{-- Modal Body --}}
                    <div class="p-5 sm:p-6 space-y-4">
                        {{-- Nama --}}
                        <div>
                            <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Nama Lengkap <span class="text-rose-500">*</span></label>
                            <input type="text" wire:model="name"
                                class="block w-full px-3.5 py-2 text-sm border border-stone-200 dark:border-white/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#102F15]/20 focus:border-[#102F15] dark:focus:border-[#D8CBB7] bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white placeholder-stone-400"
                                placeholder="Contoh: Raka Pratama">
                            @error('name') <span class="text-rose-600 dark:text-rose-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        {{-- Email --}}
                        <div>
                            <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Email Login <span class="text-rose-500">*</span></label>
                            <input type="email" wire:model="email"
                                class="block w-full px-3.5 py-2 text-sm border border-stone-200 dark:border-white/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#102F15]/20 focus:border-[#102F15] dark:focus:border-[#D8CBB7] bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white placeholder-stone-400"
                                placeholder="kasir@cemarasore.com">
                            @error('email') <span class="text-rose-600 dark:text-rose-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        {{-- Password & PIN Grid --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div>
                                <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Password {{ $isEdit ? '(Opsional)' : '*' }}</label>
                                <input type="password" wire:model="password"
                                    placeholder="{{ $isEdit ? 'Kosongkan jika tetap' : 'Min. 6 karakter' }}"
                                    class="block w-full px-3.5 py-2 text-sm border border-stone-200 dark:border-white/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#102F15]/20 focus:border-[#102F15] dark:focus:border-[#D8CBB7] bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white placeholder-stone-400">
                                @error('password') <span class="text-rose-600 dark:text-rose-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <div class="flex items-center justify-between mb-1.5">
                                    <label class="block text-xs font-medium text-stone-700 dark:text-stone-300">PIN Aplikasi <span class="text-rose-500">*</span></label>
                                    <button type="button" wire:click="generateRandomPin"
                                        class="text-[11px] text-[#102F15] dark:text-[#D8CBB7] hover:underline font-semibold cursor-pointer">Acak PIN</button>
                                </div>
                                <input type="text" wire:model="pin" maxlength="6" placeholder="6 digit angka"
                                    class="block w-full px-3.5 py-2 text-sm font-mono tracking-widest border border-stone-200 dark:border-white/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#102F15]/20 focus:border-[#102F15] dark:focus:border-[#D8CBB7] bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white placeholder-stone-400">
                                @error('pin') <span class="text-rose-600 dark:text-rose-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        {{-- Role --}}
                        <div>
                            <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Jabatan</label>
                            <div class="relative">
                                <select wire:model.live="role"
                                    class="appearance-none block w-full pl-3.5 pr-9 py-2 text-sm font-medium border border-stone-200 dark:border-white/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#102F15]/20 focus:border-[#102F15] dark:focus:border-[#D8CBB7] bg-white dark:bg-[#1B2220] text-stone-900 dark:text-white cursor-pointer">
                                    <option value="kasir">Kasir (Staf)</option>
                                    <option value="supervisor">Supervisor (Operasional Outlet)</option>
                                    <option value="admin">Administrator (Pemilik)</option>
                                </select>
                                <svg class="w-4 h-4 text-stone-400 pointer-events-none absolute right-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                            <p class="text-[11px] text-stone-500 dark:text-stone-400 mt-1.5">
                                @if($role === 'supervisor')
                                    Akses Transaksi (Void hari ini saja), Shift Kasir, dan Bahan Baku &amp; Stok Opname. Tanpa POS &amp; Laporan Keuangan.
                                @elseif($role === 'admin')
                                    Akses penuh Dashboard, Katalog, HPP, Laporan Keuangan, Analisis, dan Pengaturan.
                                @else
                                    Akses Kasir (POS), Transaksi shift sendiri, dan Shift Saya.
                                @endif
                            </p>
                            @error('role') <span class="text-rose-600 dark:text-rose-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        {{-- Status Akun (is_active) --}}
                        <div class="bg-stone-50 dark:bg-white/[0.03] p-3.5 rounded-xl border border-stone-200/80 dark:border-white/10 flex items-center justify-between gap-4">
                            <div>
                                <span class="text-xs font-semibold text-stone-800 dark:text-stone-200 block">Izin Akses Login</span>
                                <span class="text-[11px] text-stone-500 dark:text-stone-400">Aktifkan agar akun dapat masuk ke sistem POS</span>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                <input type="checkbox" wire:model="is_active" class="sr-only peer">
                                <div class="w-11 h-6 bg-stone-300 peer-focus:outline-none rounded-full peer dark:bg-white/20 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white dark:peer-checked:after:bg-[#0D1A0F] after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#102F15] dark:peer-checked:bg-[#D8CBB7]"></div>
                            </label>
                        </div>
                    </div>

                    {{-- Modal Footer --}}
                    <div class="px-5 sm:px-6 py-3.5 border-t border-stone-200/80 dark:border-white/10 bg-stone-50/60 dark:bg-white/[0.02] flex justify-end gap-2">
                        <button type="button" wire:click="closeModal"
                            class="px-4 py-2 border border-stone-200 dark:border-white/10 rounded-lg text-stone-700 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-white/5 transition-colors font-medium text-xs cursor-pointer">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-4 py-2 bg-[#102F15] hover:bg-[#194320] dark:bg-[#D8CBB7] dark:hover:bg-white text-white dark:text-[#0D1A0F] rounded-lg transition-colors font-semibold text-xs cursor-pointer">
                            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pengguna' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
</div>

@push('scripts')
<script>
    async function confirmDeleteUser(userId, userName) {
        const ok = await window.cemaraConfirm({
            title: 'Arsipkan Pengguna?',
            message: `Akun "${userName}" akan dibekukan dan diarsipkan. Seluruh data transaksi & riwayat shift tetap aman tersimpan.`,
            confirmText: 'Ya, Arsipkan',
            cancelText: 'Batal',
            variant: 'danger'
        });
        if (ok) @this.call('delete', userId);
    }

    async function confirmRestoreUser(userId, userName) {
        const ok = await window.cemaraConfirm({
            title: 'Pulihkan Pengguna?',
            message: `Akun "${userName}" akan dikembalikan ke daftar pengguna aktif.`,
            confirmText: 'Ya, Pulihkan',
            cancelText: 'Batal',
            variant: 'primary'
        });
        if (ok) @this.call('restore', userId);
    }

    async function confirmForceDeleteUser(userId, userName) {
        const ok = await window.cemaraConfirm({
            title: 'Hapus Permanen?',
            message: `Akun "${userName}" akan dihapus selamanya. Pastikan akun ini belum pernah mencatat transaksi atau shift.`,
            confirmText: 'Hapus Permanen',
            cancelText: 'Batal',
            variant: 'danger'
        });
        if (ok) @this.call('forceDelete', userId);
    }
</script>
@endpush
