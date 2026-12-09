@php
    $isAdminUser = in_array(auth()->user()->role, ['admin', 'owner'], true);
@endphp

<div class="min-h-screen bg-[#F7F7F5] dark:bg-[#0D1110] transition-colors duration-200">
    @include('livewire.includes.sidebar')

    <div class="main-content-layout flex flex-col min-h-screen">
        @include('livewire.includes.header', ['title' => 'Add-ons & Topping'])

        <main class="p-4 sm:p-6 max-w-[1440px] w-full mx-auto space-y-5 flex-1">

            @include('livewire.includes.flash-toast')

            <div class="bg-white dark:bg-[#141A18] rounded-xl border border-stone-200/80 dark:border-white/10 overflow-hidden">

                {{-- Toolbar --}}
                <div class="p-4 sm:px-5 border-b border-stone-200/80 dark:border-white/10 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-1 p-1 bg-stone-100 dark:bg-white/[0.04] rounded-lg w-fit text-xs">
                        <button type="button" wire:click="setStatusFilter('all')"
                                class="px-3 py-1.5 rounded-md font-medium transition-colors cursor-pointer inline-flex items-center gap-1.5 {{ $statusFilter === 'all' ? 'bg-[#102F15] text-white dark:bg-[#D8CBB7] dark:text-[#0D1A0F]' : 'text-stone-600 dark:text-stone-400 hover:text-stone-900 dark:hover:text-stone-100' }}">
                            <span>Semua</span>
                            <span class="text-[10px] opacity-75 tabular-nums">{{ $counts['all'] }}</span>
                        </button>
                        <button type="button" wire:click="setStatusFilter('active')"
                                class="px-3 py-1.5 rounded-md font-medium transition-colors cursor-pointer inline-flex items-center gap-1.5 {{ $statusFilter === 'active' ? 'bg-[#102F15] text-white dark:bg-[#D8CBB7] dark:text-[#0D1A0F]' : 'text-stone-600 dark:text-stone-400 hover:text-stone-900 dark:hover:text-stone-100' }}">
                            <span>Aktif</span>
                            <span class="text-[10px] opacity-75 tabular-nums">{{ $counts['active'] }}</span>
                        </button>
                        <button type="button" wire:click="setStatusFilter('inactive')"
                                class="px-3 py-1.5 rounded-md font-medium transition-colors cursor-pointer inline-flex items-center gap-1.5 {{ $statusFilter === 'inactive' ? 'bg-[#102F15] text-white dark:bg-[#D8CBB7] dark:text-[#0D1A0F]' : 'text-stone-600 dark:text-stone-400 hover:text-stone-900 dark:hover:text-stone-100' }}">
                            <span>Non-Aktif</span>
                            <span class="text-[10px] opacity-75 tabular-nums">{{ $counts['inactive'] }}</span>
                        </button>
                        <button type="button" wire:click="setStatusFilter('trashed')"
                                class="px-3 py-1.5 rounded-md font-medium transition-colors cursor-pointer inline-flex items-center gap-1.5 {{ $statusFilter === 'trashed' ? 'bg-rose-700 text-white' : 'text-stone-600 dark:text-stone-400 hover:text-rose-600 dark:hover:text-rose-400' }}">
                            <span>Arsip</span>
                            @if($counts['trashed'] > 0)
                                <span class="text-[10px] opacity-80 tabular-nums">{{ $counts['trashed'] }}</span>
                            @endif
                        </button>
                    </div>

                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                        <select wire:model.live="categoryFilter" aria-label="Filter Kategori"
                                class="px-3 py-2 text-xs font-medium rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-[#1B2220] text-stone-900 dark:text-stone-100 focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7] cursor-pointer">
                            <option value="">Semua Kategori</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>

                        <div class="relative w-full sm:w-52">
                            <input type="text" wire:model.live.debounce.300ms="search"
                                   placeholder="Cari add-on..."
                                   class="w-full pl-8 pr-3 py-2 text-xs rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-white/[0.03] text-stone-900 dark:text-stone-100 placeholder-stone-400 focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                            <svg class="w-3.5 h-3.5 text-stone-400 absolute left-2.5 top-2.5 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>

                        @if($isAdminUser)
                            <button type="button" wire:click="openModal"
                                    class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-lg bg-[#102F15] hover:bg-[#194320] dark:bg-[#D8CBB7] dark:hover:bg-white text-white dark:text-[#0D1A0F] text-xs font-medium transition-colors shrink-0 cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
                                <span>Tambah Add-on</span>
                            </button>
                        @endif
                    </div>
                </div>

                {{-- Table --}}
                <div tabindex="0" role="region" aria-label="Daftar Add-on" class="admin-table-wrap">
                    <table class="w-full text-left border-collapse min-w-[740px]">
                        <thead class="bg-[#F7F7F5] dark:bg-white/[0.03] text-[11px] uppercase tracking-wider text-stone-500 dark:text-stone-400 font-medium border-b border-stone-200/80 dark:border-white/10">
                            <tr>
                                <th class="px-5 py-3">Add-on</th>
                                <th class="px-5 py-3">Kategori Tertaut</th>
                                <th class="px-5 py-3 text-right">Harga Jual</th>
                                <th class="px-5 py-3 text-right">HPP</th>
                                <th class="px-5 py-3 text-center">Status</th>
                                <th class="px-5 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100 dark:divide-white/5 text-xs sm:text-[13px]">
                            @forelse ($addons as $addon)
                                @php
                                    $profitNominal = $addon->price - $addon->harga_beli;
                                    $profitPercent = $addon->price > 0 ? round(($profitNominal / $addon->price) * 100) : 0;
                                @endphp
                                <tr class="hover:bg-stone-50/80 dark:hover:bg-white/[0.02] transition-colors {{ $addon->trashed() ? 'opacity-65' : '' }}">
                                    <td class="px-5 py-3.5 whitespace-nowrap">
                                        <div class="font-medium text-stone-900 dark:text-stone-100">{{ $addon->name }}</div>
                                        <div class="text-[11px] text-stone-400 tabular-nums">
                                            Margin Rp {{ number_format($profitNominal, 0, ',', '.') }} ({{ $profitPercent }}%)
                                        </div>
                                    </td>

                                    <td class="px-5 py-3.5">
                                        @if($addon->categories->count() > 0)
                                            <div class="flex flex-wrap gap-1 max-w-xs">
                                                @foreach($addon->categories as $cat)
                                                    <span class="px-2 py-0.5 rounded-md text-[11px] bg-stone-100 dark:bg-white/5 text-stone-600 dark:text-stone-300">
                                                        {{ $cat->name }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @else
                                            <span class="text-stone-400 text-xs">Semua kategori</span>
                                        @endif
                                    </td>

                                    <td class="px-5 py-3.5 text-right font-semibold text-stone-900 dark:text-stone-100 tabular-nums whitespace-nowrap">
                                        +Rp {{ number_format($addon->price, 0, ',', '.') }}
                                    </td>

                                    <td class="px-5 py-3.5 text-right text-stone-500 dark:text-stone-400 tabular-nums whitespace-nowrap">
                                        Rp {{ number_format($addon->harga_beli, 0, ',', '.') }}
                                    </td>

                                    <td class="px-5 py-3.5 whitespace-nowrap text-center">
                                        @if($addon->trashed())
                                            <span class="inline-flex px-2 py-0.5 rounded-md text-[11px] font-medium bg-rose-50 text-rose-700 dark:bg-rose-950/50 dark:text-rose-300">Diarsipkan</span>
                                        @else
                                            <button type="button" wire:click="toggleStatus({{ $addon->id }})"
                                                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[11px] font-medium transition-colors cursor-pointer {{ $addon->is_active ? 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100 dark:bg-emerald-950/50 dark:text-emerald-300' : 'bg-stone-100 text-stone-500 hover:bg-stone-200 dark:bg-white/5 dark:text-stone-400' }}">
                                                <span class="w-1.5 h-1.5 rounded-full {{ $addon->is_active ? 'bg-emerald-500' : 'bg-stone-400' }}"></span>
                                                <span>{{ $addon->is_active ? 'Aktif' : 'Non-Aktif' }}</span>
                                            </button>
                                        @endif
                                    </td>

                                    <td class="px-5 py-3.5 whitespace-nowrap text-right">
                                        @if($isAdminUser)
                                            <div class="inline-flex items-center gap-1.5">
                                                @if($addon->trashed())
                                                    <button type="button" onclick="confirmRestoreAddon({{ $addon->id }}, @js($addon->name))"
                                                            class="px-2.5 py-1 rounded-md border border-emerald-200 dark:border-emerald-800/60 text-emerald-700 dark:text-emerald-400 hover:bg-emerald-50 dark:hover:bg-emerald-950/30 text-xs font-medium cursor-pointer">
                                                        Pulihkan
                                                    </button>
                                                    <button type="button" onclick="confirmForceDeleteAddon({{ $addon->id }}, @js($addon->name))"
                                                            class="px-2.5 py-1 rounded-md border border-rose-200 dark:border-rose-800/60 text-rose-700 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/30 text-xs font-medium cursor-pointer">
                                                        Hapus Permanen
                                                    </button>
                                                @else
                                                    <button type="button" wire:click="edit({{ $addon->id }})"
                                                            class="px-2.5 py-1 rounded-md border border-stone-200 dark:border-white/10 text-stone-700 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-white/5 text-xs font-medium cursor-pointer">
                                                        Edit
                                                    </button>
                                                    <button type="button" onclick="confirmDeleteAddon({{ $addon->id }}, @js($addon->name))"
                                                            class="px-2.5 py-1 rounded-md border border-stone-200 dark:border-white/10 text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/30 hover:border-rose-200 text-xs font-medium cursor-pointer">
                                                        Hapus
                                                    </button>
                                                @endif
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-xs text-stone-400">
                                        Tidak ada data add-on ditemukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($addons->hasPages())
                    <div class="px-5 py-3.5 border-t border-stone-200/80 dark:border-white/10">
                        {{ $addons->links() }}
                    </div>
                @endif
            </div>
        </main>
    </div>

    {{-- Modal Form Add-on --}}
    @if ($showModal)
        <div class="fixed inset-0 z-50 overflow-y-auto" @keydown.window.escape="$wire.closeModal()" role="dialog" aria-modal="true">
            <div class="flex items-center justify-center min-h-screen p-4">
                <div class="fixed inset-0 bg-black/50 backdrop-blur-xs" wire:click="closeModal"></div>

                <div class="relative bg-white dark:bg-[#151B19] rounded-2xl w-full max-w-lg border border-stone-200 dark:border-white/10 shadow-xl overflow-hidden">
                    <form wire:submit.prevent="{{ $isEdit ? 'update' : 'store' }}">
                        <div class="px-5 py-4 border-b border-stone-200/80 dark:border-white/10 flex items-center justify-between">
                            <h3 class="text-sm font-semibold text-stone-900 dark:text-stone-100">
                                {{ $isEdit ? 'Edit Add-on' : 'Tambah Add-on Baru' }}
                            </h3>
                            <button type="button" wire:click="closeModal" aria-label="Tutup"
                                    class="text-stone-400 hover:text-stone-700 dark:hover:text-stone-200 p-1.5 rounded-lg hover:bg-stone-100 dark:hover:bg-white/5 cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>
                        </div>

                        <div class="p-5 space-y-4">
                            <div>
                                <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Nama Add-on <span class="text-rose-500">*</span></label>
                                <input type="text" wire:model="name" placeholder="Contoh: Extra Shot, Oat Milk"
                                       class="w-full px-3 py-2 text-sm rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-white/[0.03] text-stone-900 dark:text-stone-100 focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                                @error('name') <span class="text-rose-600 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Harga Jual <span class="text-rose-500">*</span></label>
                                    <div class="relative">
                                        <span class="absolute left-3 top-2 text-xs text-stone-400">Rp</span>
                                        <input type="text" wire:model.live="formattedPrice" placeholder="0"
                                               class="w-full pl-9 pr-3 py-2 text-sm font-medium tabular-nums rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-white/[0.03] text-stone-900 dark:text-stone-100 focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                                    </div>
                                    @error('price') <span class="text-rose-600 text-xs mt-1 block">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Modal / HPP <span class="text-rose-500">*</span></label>
                                    <div class="relative">
                                        <span class="absolute left-3 top-2 text-xs text-stone-400">Rp</span>
                                        <input type="text" wire:model.live="formattedHargaBeli" placeholder="0"
                                               class="w-full pl-9 pr-3 py-2 text-sm font-medium tabular-nums rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-white/[0.03] text-stone-900 dark:text-stone-100 focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                                    </div>
                                    @error('harga_beli') <span class="text-rose-600 text-xs mt-1 block">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            @php
                                $estProfit = $price - $harga_beli;
                                $estMargin = $price > 0 ? round(($estProfit / $price) * 100) : 0;
                            @endphp
                            <div class="px-3.5 py-2.5 rounded-lg bg-[#F7F7F5] dark:bg-white/[0.03] border border-stone-200/80 dark:border-white/10 flex items-center justify-between text-xs tabular-nums">
                                <span class="text-stone-500">Estimasi profit</span>
                                <span class="font-semibold {{ $estProfit >= 0 ? 'text-emerald-700 dark:text-emerald-400' : 'text-rose-600' }}">
                                    Rp {{ number_format($estProfit, 0, ',', '.') }} ({{ $estMargin }}%)
                                </span>
                            </div>

                            <div>
                                <div class="flex items-center justify-between mb-1.5">
                                    <label class="block text-xs font-medium text-stone-700 dark:text-stone-300">Tautkan Kategori</label>
                                    <div class="space-x-2 text-[11px]">
                                        <button type="button" wire:click="selectAllCategories" class="text-[#102F15] dark:text-[#D8CBB7] hover:underline font-medium cursor-pointer">Pilih semua</button>
                                        <span class="text-stone-300">|</span>
                                        <button type="button" wire:click="clearAllCategories" class="text-stone-400 hover:underline cursor-pointer">Kosongkan</button>
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-1.5 max-h-36 overflow-y-auto p-2 rounded-lg border border-stone-200 dark:border-white/10 bg-[#F7F7F5] dark:bg-white/[0.02]">
                                    @foreach($categories as $cat)
                                        <label class="flex items-center gap-2 text-xs p-1.5 rounded-md hover:bg-white dark:hover:bg-white/5 cursor-pointer">
                                            <input type="checkbox" wire:model="selectedCategories" value="{{ $cat->id }}"
                                                   class="rounded border-stone-300 dark:border-stone-600 text-[#102F15] focus:ring-[#102F15]/20">
                                            <span class="text-stone-700 dark:text-stone-300 truncate">{{ $cat->name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                <p class="text-[11px] text-stone-400 mt-1">Kosongkan agar berlaku untuk semua kategori.</p>
                            </div>

                            <label class="flex items-center gap-2.5 cursor-pointer select-none pt-1">
                                <input type="checkbox" id="is_active_modal" wire:model="is_active"
                                       class="w-4 h-4 rounded border-stone-300 dark:border-stone-600 text-[#102F15] focus:ring-[#102F15]/20">
                                <span class="text-xs font-medium text-stone-700 dark:text-stone-300">Aktifkan add-on di POS</span>
                            </label>
                        </div>

                        <div class="px-5 py-3.5 border-t border-stone-200/80 dark:border-white/10 flex justify-end gap-2">
                            <button type="button" wire:click="closeModal"
                                    class="px-4 py-2 rounded-lg border border-stone-200 dark:border-white/10 text-stone-700 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-white/5 text-xs font-medium cursor-pointer">
                                Batal
                            </button>
                            <button type="submit" wire:loading.attr="disabled"
                                    class="px-4 py-2 rounded-lg bg-[#102F15] hover:bg-[#194320] dark:bg-[#D8CBB7] dark:text-[#0D1A0F] text-white text-xs font-medium min-w-[100px] cursor-pointer disabled:opacity-60">
                                <span wire:loading.remove>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}</span>
                                <span wire:loading>Menyimpan...</span>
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
    async function confirmDeleteAddon(id, name) {
        const ok = await window.cemaraConfirm({
            title: 'Arsipkan Add-on?',
            message: `Add-on "${name}" akan dipindahkan ke Arsip.`,
            confirmText: 'Arsipkan',
            cancelText: 'Batal',
            variant: 'danger'
        });
        if (ok) @this.call('delete', id);
    }

    async function confirmRestoreAddon(id, name) {
        const ok = await window.cemaraConfirm({
            title: 'Pulihkan Add-on?',
            message: `Add-on "${name}" akan dikembalikan ke daftar aktif.`,
            confirmText: 'Pulihkan',
            cancelText: 'Batal',
            variant: 'primary'
        });
        if (ok) @this.call('restore', id);
    }

    async function confirmForceDeleteAddon(id, name) {
        const ok = await window.cemaraConfirm({
            title: 'Hapus Permanen?',
            message: `Add-on "${name}" akan dihapus permanen dari database.`,
            confirmText: 'Hapus Permanen',
            cancelText: 'Batal',
            variant: 'danger'
        });
        if (ok) @this.call('forceDelete', id);
    }
</script>
@endpush
