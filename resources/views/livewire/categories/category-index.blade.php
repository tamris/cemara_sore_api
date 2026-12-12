@php
    $isAdminUser = in_array(auth()->user()->role, ['admin', 'owner'], true);
@endphp

<div class="min-h-screen bg-[#F7F7F5] dark:bg-[#0D1110] transition-colors duration-200">
    @include('livewire.includes.sidebar')

    <div class="main-content-layout flex flex-col min-h-screen">
        @include('livewire.includes.header', ['title' => 'Kategori'])

        <main class="p-4 sm:p-6 max-w-[1440px] w-full mx-auto space-y-5 flex-1">

            @include('livewire.includes.flash-toast')

            <div class="bg-white dark:bg-[#141A18] rounded-xl border border-stone-200/80 dark:border-white/10 overflow-hidden">

                {{-- Toolbar --}}
                <div class="p-4 sm:px-5 border-b border-stone-200/80 dark:border-white/10 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-1 p-1 bg-stone-100 dark:bg-white/[0.04] rounded-lg w-fit text-xs">
                        <button type="button" wire:click="setStatusFilter('all')"
                                class="px-3 py-1.5 rounded-md font-medium transition-colors cursor-pointer inline-flex items-center gap-1.5 {{ $statusFilter === 'all' ? 'bg-[#102F15] text-white dark:bg-[#D8CBB7] dark:text-[#0D1A0F]' : 'text-stone-600 dark:text-stone-400 hover:text-stone-900 dark:hover:text-stone-100' }}">
                            <span>Semua</span>
                            <span class="text-[10px] opacity-75 tabular-nums">{{ $countAll }}</span>
                        </button>
                        <button type="button" wire:click="setStatusFilter('active')"
                                class="px-3 py-1.5 rounded-md font-medium transition-colors cursor-pointer inline-flex items-center gap-1.5 {{ $statusFilter === 'active' ? 'bg-[#102F15] text-white dark:bg-[#D8CBB7] dark:text-[#0D1A0F]' : 'text-stone-600 dark:text-stone-400 hover:text-stone-900 dark:hover:text-stone-100' }}">
                            <span>Aktif</span>
                            <span class="text-[10px] opacity-75 tabular-nums">{{ $countActive }}</span>
                        </button>
                        <button type="button" wire:click="setStatusFilter('inactive')"
                                class="px-3 py-1.5 rounded-md font-medium transition-colors cursor-pointer inline-flex items-center gap-1.5 {{ $statusFilter === 'inactive' ? 'bg-[#102F15] text-white dark:bg-[#D8CBB7] dark:text-[#0D1A0F]' : 'text-stone-600 dark:text-stone-400 hover:text-stone-900 dark:hover:text-stone-100' }}">
                            <span>Non-Aktif</span>
                            <span class="text-[10px] opacity-75 tabular-nums">{{ $countInactive }}</span>
                        </button>
                        <button type="button" wire:click="setStatusFilter('trashed')"
                                class="px-3 py-1.5 rounded-md font-medium transition-colors cursor-pointer inline-flex items-center gap-1.5 {{ $statusFilter === 'trashed' ? 'bg-rose-700 text-white' : 'text-stone-600 dark:text-stone-400 hover:text-rose-600 dark:hover:text-rose-400' }}">
                            <span>Arsip</span>
                            @if($countTrashed > 0)
                                <span class="text-[10px] opacity-80 tabular-nums">{{ $countTrashed }}</span>
                            @endif
                        </button>
                    </div>

                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                        <div class="relative w-full sm:w-56">
                            <input type="text" wire:model.live.debounce.300ms="search"
                                   placeholder="Cari kategori..."
                                   class="w-full pl-8 pr-3 py-2 text-xs rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-white/[0.03] text-stone-900 dark:text-stone-100 placeholder-stone-400 focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                            <svg class="w-3.5 h-3.5 text-stone-400 absolute left-2.5 top-2.5 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>

                        @if($isAdminUser)
                            <button type="button" wire:click="openModal"
                                    class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-lg bg-[#102F15] hover:bg-[#194320] dark:bg-[#D8CBB7] dark:hover:bg-white text-white dark:text-[#0D1A0F] text-xs font-medium transition-colors shrink-0 cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
                                <span>Tambah Kategori</span>
                            </button>
                        @endif
                    </div>
                </div>

                {{-- Table --}}
                <div tabindex="0" role="region" aria-label="Daftar Kategori" class="admin-table-wrap">
                    <table class="w-full text-left border-collapse min-w-[620px]">
                        <thead class="bg-[#F7F7F5] dark:bg-white/[0.03] text-[11px] uppercase tracking-wider text-stone-500 dark:text-stone-400 font-medium border-b border-stone-200/80 dark:border-white/10">
                            <tr>
                                <th class="px-5 py-3 w-14">No</th>
                                <th class="px-5 py-3">Nama Kategori</th>
                                <th class="px-5 py-3">Tujuan Cetak</th>
                                <th class="px-5 py-3">Deskripsi</th>
                                <th class="px-5 py-3 text-right">Jumlah Menu</th>
                                <th class="px-5 py-3 text-center">Status</th>
                                <th class="px-5 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100 dark:divide-white/5 text-xs sm:text-[13px]">
                            @forelse($categories as $index => $category)
                                <tr class="hover:bg-stone-50/80 dark:hover:bg-white/[0.02] transition-colors {{ $category->trashed() ? 'opacity-65' : '' }}">
                                    <td class="px-5 py-3.5 text-stone-400 font-mono tabular-nums">{{ $categories->firstItem() + $index }}</td>
                                    <td class="px-5 py-3.5 font-medium text-stone-900 dark:text-stone-100 whitespace-nowrap">{{ $category->name }}</td>
                                    <td class="px-5 py-3.5 whitespace-nowrap">
                                        @if(($category->station ?? 'bar') === 'kitchen')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[11px] font-medium bg-amber-50 text-amber-800 dark:bg-amber-500/15 dark:text-amber-300">
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                                <span>Dapur</span>
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[11px] font-medium bg-[#102F15]/[0.07] text-[#102F15] dark:bg-[#D8CBB7]/15 dark:text-[#D8CBB7]">
                                                <span class="w-1.5 h-1.5 rounded-full bg-[#102F15] dark:bg-[#D8CBB7]"></span>
                                                <span>Barista</span>
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3.5 text-stone-500 dark:text-stone-400">
                                        <div class="truncate max-w-[280px]">{{ $category->description ?: '-' }}</div>
                                    </td>
                                    <td class="px-5 py-3.5 text-right whitespace-nowrap tabular-nums text-stone-700 dark:text-stone-300">
                                        {{ $category->products_count }} menu
                                    </td>
                                    <td class="px-5 py-3.5 whitespace-nowrap text-center">
                                        @if($category->trashed())
                                            <span class="inline-flex px-2 py-0.5 rounded-md text-[11px] font-medium bg-rose-50 text-rose-700 dark:bg-rose-950/50 dark:text-rose-300">Diarsipkan</span>
                                        @else
                                            <button type="button" wire:click="toggleStatus({{ $category->id }})"
                                                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[11px] font-medium transition-colors cursor-pointer {{ $category->is_active ? 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100 dark:bg-emerald-950/50 dark:text-emerald-300' : 'bg-stone-100 text-stone-500 hover:bg-stone-200 dark:bg-white/5 dark:text-stone-400' }}">
                                                <span class="w-1.5 h-1.5 rounded-full {{ $category->is_active ? 'bg-emerald-500' : 'bg-stone-400' }}"></span>
                                                <span>{{ $category->is_active ? 'Aktif' : 'Non-Aktif' }}</span>
                                            </button>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3.5 whitespace-nowrap text-right">
                                        <div class="inline-flex items-center gap-1.5">
                                            @if($category->trashed())
                                                <button type="button" onclick="confirmRestoreCategory({{ $category->id }}, @js($category->name))"
                                                        class="px-2.5 py-1 rounded-md border border-emerald-200 dark:border-emerald-800/60 text-emerald-700 dark:text-emerald-400 hover:bg-emerald-50 dark:hover:bg-emerald-950/30 text-xs font-medium cursor-pointer">
                                                    Pulihkan
                                                </button>
                                                <button type="button" onclick="confirmForceDeleteCategory({{ $category->id }}, @js($category->name))"
                                                        class="px-2.5 py-1 rounded-md border border-rose-200 dark:border-rose-800/60 text-rose-700 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/30 text-xs font-medium cursor-pointer">
                                                    Hapus Permanen
                                                </button>
                                            @else
                                                <button type="button" wire:click="edit({{ $category->id }})"
                                                        class="px-2.5 py-1 rounded-md border border-stone-200 dark:border-white/10 text-stone-700 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-white/5 text-xs font-medium cursor-pointer">
                                                    Edit
                                                </button>
                                                <button type="button" onclick="confirmDeleteCategory({{ $category->id }}, @js($category->name), {{ $category->products_count }})"
                                                        class="px-2.5 py-1 rounded-md border border-stone-200 dark:border-white/10 text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/30 hover:border-rose-200 text-xs font-medium cursor-pointer">
                                                    Hapus
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-12 text-center text-xs text-stone-400">
                                        {{ $statusFilter === 'trashed' ? 'Arsip kosong.' : 'Tidak ada kategori ditemukan.' }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($categories->hasPages())
                    <div class="px-5 py-3.5 border-t border-stone-200/80 dark:border-white/10">
                        {{ $categories->links() }}
                    </div>
                @endif
            </div>
        </main>
    </div>

    {{-- Modal Form Kategori --}}
    @if ($showModal)
        <div class="fixed inset-0 z-50 overflow-y-auto" @keydown.window.escape="$wire.closeModal()" role="dialog" aria-modal="true">
            <div class="flex items-center justify-center min-h-screen p-4">
                <div class="fixed inset-0 bg-black/50 backdrop-blur-xs" wire:click="closeModal"></div>

                <div class="relative bg-white dark:bg-[#151B19] rounded-2xl w-full max-w-md border border-stone-200 dark:border-white/10 shadow-xl overflow-hidden">
                    <form wire:submit.prevent="save">
                        <div class="px-5 py-4 border-b border-stone-200/80 dark:border-white/10 flex items-center justify-between">
                            <h3 class="text-sm font-semibold text-stone-900 dark:text-stone-100">
                                {{ $isEdit ? 'Edit Kategori' : 'Tambah Kategori Baru' }}
                            </h3>
                            <button type="button" wire:click="closeModal" aria-label="Tutup"
                                    class="text-stone-400 hover:text-stone-700 dark:hover:text-stone-200 p-1.5 rounded-lg hover:bg-stone-100 dark:hover:bg-white/5 cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>
                        </div>

                        <div class="p-5 space-y-4">
                            <div>
                                <label for="name" class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Nama Kategori <span class="text-rose-500">*</span></label>
                                <input type="text" id="name" wire:model="name" placeholder="Contoh: Espresso & Coffee"
                                       class="w-full px-3 py-2 text-sm rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-white/[0.03] text-stone-900 dark:text-stone-100 focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]">
                                @error('name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Tujuan Cetak Tiket <span class="text-rose-500">*</span></label>
                                <div class="grid grid-cols-2 gap-2.5">
                                    <button type="button" wire:click="$set('station', 'bar')"
                                            class="p-3 rounded-xl border text-left transition-colors cursor-pointer {{ $station === 'bar'
                                                ? 'border-[#102F15] dark:border-[#D8CBB7] bg-[#102F15]/[0.05] dark:bg-[#D8CBB7]/10'
                                                : 'border-stone-200 dark:border-white/10 bg-white dark:bg-white/[0.02] hover:border-stone-300 dark:hover:border-white/20' }}">
                                        <div class="text-xs font-semibold text-stone-900 dark:text-white">Barista</div>
                                        <div class="text-[11px] text-stone-500 dark:text-stone-400 mt-0.5">Minuman / Bar</div>
                                    </button>
                                    <button type="button" wire:click="$set('station', 'kitchen')"
                                            class="p-3 rounded-xl border text-left transition-colors cursor-pointer {{ $station === 'kitchen'
                                                ? 'border-[#102F15] dark:border-[#D8CBB7] bg-[#102F15]/[0.05] dark:bg-[#D8CBB7]/10'
                                                : 'border-stone-200 dark:border-white/10 bg-white dark:bg-white/[0.02] hover:border-stone-300 dark:hover:border-white/20' }}">
                                        <div class="text-xs font-semibold text-stone-900 dark:text-white">Dapur</div>
                                        <div class="text-[11px] text-stone-500 dark:text-stone-400 mt-0.5">Makanan / Kitchen</div>
                                    </button>
                                </div>
                            </div>

                            <div>
                                <label for="description" class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">Deskripsi (Opsional)</label>
                                <textarea id="description" wire:model="description" rows="3" placeholder="Penjelasan singkat kategori..."
                                          class="w-full px-3 py-2 text-sm rounded-lg border border-stone-200 dark:border-white/10 bg-white dark:bg-white/[0.03] text-stone-900 dark:text-stone-100 focus:outline-none focus:border-[#102F15] dark:focus:border-[#D8CBB7]"></textarea>
                            </div>

                            <label class="flex items-center gap-2.5 cursor-pointer select-none pt-1">
                                <input type="checkbox" wire:model="is_active"
                                       class="w-4 h-4 rounded border-stone-300 dark:border-stone-600 text-[#102F15] focus:ring-[#102F15]/20 cursor-pointer">
                                <span class="text-xs font-medium text-stone-700 dark:text-stone-300">Aktifkan di POS & katalog</span>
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
    async function confirmDeleteCategory(id, name, productsCount) {
        if (productsCount > 0) {
            await window.cemaraConfirm({
                title: 'Tidak Dapat Mengarsipkan',
                message: `Kategori "${name}" masih memiliki ${productsCount} menu aktif. Pindahkan atau nonaktifkan menunya terlebih dahulu.`,
                confirmText: 'Mengerti',
                showCancel: false,
                variant: 'warning'
            });
            return;
        }
        const ok = await window.cemaraConfirm({
            title: 'Arsipkan Kategori?',
            message: `Kategori "${name}" akan dipindahkan ke Arsip.`,
            confirmText: 'Arsipkan',
            cancelText: 'Batal',
            variant: 'danger'
        });
        if (ok) @this.call('delete', id);
    }

    async function confirmRestoreCategory(id, name) {
        const ok = await window.cemaraConfirm({
            title: 'Pulihkan Kategori?',
            message: `Kategori "${name}" akan dipulihkan ke daftar aktif.`,
            confirmText: 'Pulihkan',
            cancelText: 'Batal',
            variant: 'primary'
        });
        if (ok) @this.call('restore', id);
    }

    async function confirmForceDeleteCategory(id, name) {
        const ok = await window.cemaraConfirm({
            title: 'Hapus Permanen?',
            message: `Kategori "${name}" akan dihapus permanen dari database.`,
            confirmText: 'Hapus Permanen',
            cancelText: 'Batal',
            variant: 'danger'
        });
        if (ok) @this.call('forceDelete', id);
    }
</script>
@endpush
