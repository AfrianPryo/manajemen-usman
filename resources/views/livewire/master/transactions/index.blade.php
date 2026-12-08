<div class="w-full max-w-[1500px] mx-auto space-y-5 text-neutral-800 dark:text-neutral-100 px-4 py-4 sm:px-6 font-sans">
    <livewire:page-tour tour="transactions.index" />

    {{-- Flash Notification (toast) --}}
    @if (session()->has('message'))
        <div wire:key="toast-message-{{ md5(session('message')) }}" x-data x-init="$store.toast.push('success', @js(session('message')))"></div>
    @endif
    @if (session()->has('error'))
        <div wire:key="toast-error-{{ md5(session('error')) }}" x-data x-init="$store.toast.push('error', @js(session('error')))"></div>
    @endif

    {{-- ================= HEADER & QUICK ACTIONS ================= --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 bg-white dark:bg-slate-800 p-4 rounded-sm border border-neutral-100 dark:border-slate-700 shadow-sm shadow-black/[0.02]">
        <div class="min-w-0">
            <h1 class="text-sm font-bold tracking-tight text-neutral-900 dark:text-white">Manajemen Transaksi</h1>
            <p class="text-[11px] text-neutral-400 mt-0.5 truncate">
                Catat, kelola, dan pantau seluruh transaksi pemasukan & pengeluaran unit usaha.
            </p>
        </div>

        {{-- Tombol Aksi Cepat: dipaksa satu baris (nowrap), scroll horizontal kalau ruangnya sempit --}}
        <div class="flex flex-nowrap items-center gap-2 overflow-x-auto shrink-0 [-ms-overflow-style:none] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
            {{-- Tombol Kelola Kategori (modul kategori transaksi, menyatu di menu Transaksi) --}}
            <x-tour-replay tour="transactions.index" />
            <button type="button" wire:click="openCategoryModal" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-[11px] font-semibold text-neutral-700 dark:text-neutral-200 bg-white dark:bg-slate-800 border border-neutral-200 dark:border-slate-700 rounded-sm hover:bg-neutral-50 dark:hover:bg-slate-700 transition-all cursor-pointer shadow-sm shadow-black/[0.02] shrink-0 whitespace-nowrap">
                <x-heroicon-o-tag class="w-3.5 h-3.5 text-neutral-500 dark:text-neutral-400" />
                <span>Kelola Kategori</span>
            </button>

            {{-- Tombol Export --}}
            <button type="button" wire:click="exportData" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-[11px] font-semibold text-[#0d3b74] dark:text-sky-300 bg-blue-50 dark:bg-blue-950/40 border border-blue-200 dark:border-blue-800 rounded-sm hover:bg-blue-100 dark:hover:bg-blue-900/40 transition-all cursor-pointer shrink-0 whitespace-nowrap">
                <x-heroicon-o-arrow-down-tray class="w-3.5 h-3.5" stroke-width="2" />
                <span>Export Excel</span>
            </button>

            {{-- Tombol Import Excel --}}
            <button type="button" wire:click="openImportModal" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-[11px] font-semibold text-[#0d3b74] dark:text-sky-300 bg-blue-50 dark:bg-blue-950/40 border border-blue-200 dark:border-blue-800 rounded-sm hover:bg-blue-100 dark:hover:bg-blue-900/40 transition-all cursor-pointer shrink-0 whitespace-nowrap">
                <x-heroicon-o-arrow-up-tray class="w-3.5 h-3.5" stroke-width="2" />
                <span>Import Excel</span>
            </button>

            {{-- Tombol Tambah Transaksi --}}
            <button type="button" wire:click="openCreateModal" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 text-[11px] font-bold text-white bg-blue-900 hover:bg-blue-950 rounded-sm transition-all shadow-sm shadow-blue-900/20 cursor-pointer shrink-0 whitespace-nowrap">
                <x-heroicon-o-plus class="w-3.5 h-3.5" stroke-width="2.5" />
                <span>Tambah Transaksi</span>
            </button>
        </div>
    </div>

    {{-- KPI Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-slate-800 rounded-none border border-neutral-100 dark:border-slate-700 p-4 flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <p class="text-xs text-neutral-400">Total Pemasukan</p>
                <x-heroicon-o-arrow-down stroke-width="1.5" class="w-4 h-4 text-neutral-300 dark:text-neutral-600" />
            </div>
            <p class="mt-2 text-2xl font-bold text-neutral-900 dark:text-white tracking-tight">Rp {{ number_format($totalIncome, 0, ',', '.') }}</p>
            <p class="mt-1 text-[11px] text-neutral-400">Transaksi berstatus selesai</p>
        </div>

        <div class="bg-white dark:bg-slate-800 rounded-none border border-neutral-100 dark:border-slate-700 p-4 flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <p class="text-xs text-neutral-400">Total Pengeluaran</p>
                <x-heroicon-o-arrow-up stroke-width="1.5" class="w-4 h-4 text-neutral-300 dark:text-neutral-600" />
            </div>
            <p class="mt-2 text-2xl font-bold text-neutral-900 dark:text-white tracking-tight">Rp {{ number_format($totalExpense, 0, ',', '.') }}</p>
            <p class="mt-1 text-[11px] text-neutral-400">Biaya & operasional keluar</p>
        </div>

        <div class="bg-white dark:bg-slate-800 rounded-none border border-neutral-100 dark:border-slate-700 p-4 flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <p class="text-xs text-neutral-400">Arus Kas Bersih</p>
                <x-heroicon-o-arrow-trending-up stroke-width="1.5" class="w-4 h-4 text-neutral-300 dark:text-neutral-600" />
            </div>
            <p class="mt-2 text-2xl font-bold tracking-tight {{ $netBalance >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                Rp {{ number_format($netBalance, 0, ',', '.') }}
            </p>
            <p class="mt-1 text-[11px] text-neutral-400">Selisih masuk - keluar</p>
        </div>

        <div class="bg-white dark:bg-slate-800 rounded-none border border-neutral-100 dark:border-slate-700 p-4 flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <p class="text-xs text-neutral-400">Pending / Menunggu</p>
                <x-heroicon-o-clock stroke-width="1.5" class="w-4 h-4 text-neutral-300 dark:text-neutral-600" />
            </div>
            <p class="mt-2 text-2xl font-bold text-neutral-900 dark:text-white tracking-tight">{{ number_format($pendingCount) }}</p>
            <p class="mt-1 text-[11px] text-neutral-400">Membutuhkan konfirmasi</p>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="bg-white dark:bg-slate-800 rounded-sm border border-neutral-100 dark:border-slate-700 p-4 space-y-3 shadow-sm shadow-black/[0.02]">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-3">
            <div class="md:col-span-2 relative">
                <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari No. Referensi atau Deskripsi..."
                    class="w-full pl-9 pr-3 py-2.5 text-xs bg-white dark:bg-slate-900 border border-neutral-200 dark:border-slate-700 text-neutral-800 dark:text-neutral-100 placeholder-neutral-400 rounded-sm focus:outline-none focus:ring-2 focus:ring-blue-500/10 focus:border-blue-400 transition-all">
                <x-heroicon-o-magnifying-glass class="w-4 h-4 text-neutral-400 absolute left-3 top-3" />
            </div>

            <div>
                @if(! empty($lockedUnitId) && $units->count() === 1)
                    <x-locked-field :value="$units->first()->name" class="px-3.5 py-2.5 text-xs font-medium" />
                @else
                <select wire:model.live="unitFilter" class="w-full px-3.5 py-2.5 text-xs font-medium text-neutral-600 dark:text-neutral-300 bg-white dark:bg-slate-900 border border-neutral-200 dark:border-slate-700 rounded-sm focus:outline-none focus:ring-2 focus:ring-blue-500/10 focus:border-blue-400 cursor-pointer">
                    {{-- Placeholder "semua unit" hanya relevan kalau ada lebih dari 1 unit
                         untuk dipilih (konteks Master). Saat $units cuma berisi 1 unit
                         (konteks Unit Admin, lihat Unit\Transactions\Index::render()),
                         placeholder ini otomatis hilang -- dropdown cukup menampilkan
                         nama unit sendiri sebagai satu-satunya opsi. --}}
                    @if($units->count() > 1)
                        <option value="">Semua Unit Usaha</option>
                    @endif
                    @foreach($units as $u)
                        <option value="{{ $u->id }}">{{ $u->name }}</option>
                    @endforeach
                </select>
                @endif
            </div>

            <div>
                <select wire:model.live="typeFilter" class="w-full px-3.5 py-2.5 text-xs font-medium text-neutral-600 dark:text-neutral-300 bg-white dark:bg-slate-900 border border-neutral-200 dark:border-slate-700 rounded-sm focus:outline-none focus:ring-2 focus:ring-blue-500/10 focus:border-blue-400 cursor-pointer">
                    <option value="">Semua Tipe</option>
                    <option value="income">Pemasukan (Income)</option>
                    <option value="expense">Pengeluaran (Expense)</option>
                </select>
            </div>

            <div>
                <select wire:model.live="statusFilter" class="w-full px-3.5 py-2.5 text-xs font-medium text-neutral-600 dark:text-neutral-300 bg-white dark:bg-slate-900 border border-neutral-200 dark:border-slate-700 rounded-sm focus:outline-none focus:ring-2 focus:ring-blue-500/10 focus:border-blue-400 cursor-pointer">
                    <option value="">Semua Status</option>
                    <option value="completed">Selesai (Completed)</option>
                    <option value="pending">Menunggu (Pending)</option>
                    <option value="cancelled">Dibatalkan (Cancelled)</option>
                </select>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-2 border-t border-neutral-100 dark:border-slate-700/60 text-xs">
            {{-- Rentang Tanggal --}}
            <div class="flex flex-wrap items-center gap-3">
                <span class="font-medium text-neutral-400">Rentang Tanggal:</span>
                <input type="date" wire:model.live="startDate" class="px-3 py-1.5 border border-neutral-200 dark:border-slate-700 rounded-sm bg-white dark:bg-slate-900 text-neutral-700 dark:text-neutral-300 focus:outline-none focus:ring-2 focus:ring-blue-500/10 focus:border-blue-400">
                <span class="text-neutral-400">s/d</span>
                <input type="date" wire:model.live="endDate" class="px-3 py-1.5 border border-neutral-200 dark:border-slate-700 rounded-sm bg-white dark:bg-slate-900 text-neutral-700 dark:text-neutral-300 focus:outline-none focus:ring-2 focus:ring-blue-500/10 focus:border-blue-400">
            </div>

            {{-- Reset Filter --}}
            <div class="flex items-center shrink-0">
                <button type="button" wire:click="resetFilters" class="px-3.5 py-2 text-xs font-semibold text-neutral-600 dark:text-neutral-300 bg-neutral-100 dark:bg-slate-700 hover:bg-neutral-200 dark:hover:bg-slate-600 rounded-sm transition-all cursor-pointer">
                    Reset Filter
                </button>
            </div>
        </div>
    </div>

    {{-- Bulk Action Bar --}}
    @if(count($selectedRows) > 0)
        <div class="flex items-center justify-between bg-[#0d3b74] text-white p-3.5 rounded-sm shadow-sm shadow-blue-900/20 text-xs">
            <div class="flex items-center gap-2">
                <span class="font-bold text-sky-300">{{ count($selectedRows) }}</span> item dipilih
            </div>
            <div class="flex items-center gap-2">
                <button type="button" wire:click="bulkUpdateStatus('completed')" class="px-3 py-1.5 bg-blue-500 hover:bg-blue-400 rounded-sm font-semibold transition-colors cursor-pointer">
                    Tandai Selesai
                </button>
                <button type="button" wire:click="bulkUpdateStatus('pending')" class="px-3 py-1.5 bg-white/10 hover:bg-white/20 ring-1 ring-inset ring-white/15 rounded-sm font-semibold transition-colors cursor-pointer">
                    Tandai Menunggu
                </button>
                <button type="button" wire:click="bulkUpdateStatus('cancelled')" class="px-3 py-1.5 bg-white/10 hover:bg-white/20 ring-1 ring-inset ring-white/15 rounded-sm font-semibold transition-colors cursor-pointer">
                    Batalkan
                </button>
                <button type="button" x-on:click.prevent="$store.confirmDialog.open({
                        message: 'Yakin ingin menghapus data terpilih?',
                        confirmText: 'Ya, Hapus',
                        onConfirm: () => $wire.bulkDelete()
                    })" class="px-3 py-1.5 bg-rose-600 hover:bg-rose-500 rounded-sm font-semibold transition-colors cursor-pointer">
                    Hapus
                </button>
            </div>
        </div>
    @endif

    {{-- Transactions Table --}}
    <div class="bg-white dark:bg-slate-800 rounded-sm border border-neutral-100 dark:border-slate-700 overflow-hidden shadow-sm shadow-black/[0.02]">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-neutral-50/70 dark:bg-slate-900/50 text-[11px] font-semibold uppercase tracking-wider text-neutral-400 border-b border-neutral-100 dark:border-slate-700">
                    <tr>
                        <th class="p-4 w-10 text-center">
                            <input type="checkbox" wire:model.live="selectAll" class="rounded-sm border-neutral-300 text-blue-900 focus:ring-blue-500/20 cursor-pointer">
                        </th>
                        <th class="px-5 py-3.5">Tanggal & Ref</th>
                        <th class="px-5 py-3.5">Unit Usaha</th>
                        <th class="px-5 py-3.5">Deskripsi & Kategori</th>
                        <th class="px-5 py-3.5">Metode</th>
                        <th class="px-5 py-3.5 text-center">Status</th>
                        <th class="px-5 py-3.5 text-right">Jumlah</th>
                        <th class="px-5 py-3.5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-100 dark:divide-slate-700">
                    @forelse($transactions as $tr)
                        <tr wire:key="tr-{{ $tr->id }}" class="hover:bg-neutral-50/60 dark:hover:bg-slate-700/30 transition-colors">
                            <td class="p-4 text-center">
                                <input type="checkbox" wire:model.live="selectedRows" value="{{ $tr->id }}" class="rounded-sm border-neutral-300 text-blue-900 focus:ring-blue-500/20 cursor-pointer">
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <div class="font-semibold text-neutral-900 dark:text-white text-xs">
                                    {{ optional($tr->transaction_date)->format('d M Y') ?? '-' }}
                                </div>
                                <div class="text-[11px] font-mono text-neutral-400">
                                    {{ $tr->reference_no ?? '#TX-'.$tr->id }}
                                </div>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap text-xs font-medium text-neutral-700 dark:text-neutral-300">
                                {{ $tr->unit->name ?? '-' }}
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-1.5">
                                    <span class="text-xs font-semibold text-neutral-900 dark:text-white line-clamp-1">
                                        {{ $tr->description }}
                                    </span>
                                    @if(!empty($tr->proof_file))
                                        <span class="inline-flex items-center gap-0.5 text-[9px] font-semibold text-emerald-600 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950/50 px-1.5 py-0.5 rounded-sm border border-emerald-200/60 dark:border-emerald-800 shrink-0" title="Ada Bukti Struk">
                                            <x-heroicon-o-paper-clip class="w-2.5 h-2.5" stroke-width="2" />
                                            Struk
                                        </span>
                                    @endif
                                </div>
                                <div class="text-[11px] text-neutral-400">
                                    {{ $tr->category->name ?? 'Umum' }}
                                </div>
                                @if($tr->items->isNotEmpty())
                                    <div class="mt-1 space-y-0.5">
                                        @foreach($tr->items as $item)
                                            <div class="text-[11px] text-[#0d3b74] dark:text-blue-300">
                                                {{ $item->product_name }} <span class="text-neutral-400">× {{ number_format($item->quantity) }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap text-xs text-neutral-600 dark:text-neutral-300 uppercase font-mono">
                                {{ $tr->payment_method ?? 'TUNAI' }}
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap text-center">
                                @if($tr->status === 'completed')
                                    <span class="px-2.5 py-0.5 text-[10px] font-semibold rounded-sm bg-emerald-50 dark:bg-emerald-950/50 text-emerald-600 dark:text-emerald-400 border border-emerald-200/60 dark:border-emerald-800">Selesai</span>
                                @elseif($tr->status === 'pending')
                                    <span class="px-2.5 py-0.5 text-[10px] font-semibold rounded-sm bg-amber-50 dark:bg-amber-950/50 text-amber-600 dark:text-amber-400 border border-amber-200/60 dark:border-amber-800">Menunggu</span>
                                @else
                                    <span class="px-2.5 py-0.5 text-[10px] font-semibold rounded-sm bg-rose-50 dark:bg-rose-950/50 text-rose-600 dark:text-rose-400 border border-rose-200/60 dark:border-rose-800">Dibatalkan</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap text-right font-bold text-xs {{ $tr->type === 'income' ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                                {{ $tr->type === 'income' ? '+' : '-' }} Rp {{ number_format($tr->amount, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap text-center">
                                <div class="flex items-center justify-center gap-1">
                                    <button type="button" wire:click="openDetail({{ $tr->id }})" class="p-1.5 text-neutral-500 hover:text-neutral-900 dark:hover:text-white hover:bg-neutral-100 dark:hover:bg-slate-700 rounded-sm transition-all cursor-pointer" title="Lihat Detail">
                                        <x-heroicon-o-eye class="w-4 h-4" stroke-width="2" />
                                    </button>
                                    <button type="button" wire:click="editTransaction({{ $tr->id }})" class="p-1.5 text-amber-600 hover:text-amber-800 dark:text-amber-400 hover:bg-amber-50 dark:hover:bg-amber-950/40 rounded-sm transition-all cursor-pointer" title="Edit Transaksi">
                                        <x-heroicon-o-pencil-square class="w-4 h-4" stroke-width="2" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center text-xs text-neutral-400">
                                Tidak ada data transaksi yang sesuai dengan filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Footer Pagination & Per Page Control --}}
        <div class="px-4 py-3 border-t border-neutral-100 dark:border-slate-700 flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-3 text-xs text-neutral-500 dark:text-neutral-400">
                <div class="flex items-center gap-2">
                    <span>Tampilkan</span>
                    <select wire:model.live="perPage" class="py-1.5 px-2 text-xs bg-white dark:bg-slate-900 border border-neutral-200 dark:border-slate-700 rounded-sm focus:outline-none focus:ring-2 focus:ring-blue-500/10 focus:border-blue-400 text-neutral-700 dark:text-neutral-300 font-medium cursor-pointer">
                        <option value="10">10</option>
                        <option value="15">15</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                    </select>
                    <span>data</span>
                </div>

                @if($transactions->total() > 0)
                    <span class="hidden sm:inline-block text-neutral-300 dark:text-slate-700">|</span>
                    <div class="hidden sm:block">
                        Menampilkan <span class="font-semibold text-neutral-700 dark:text-neutral-200">{{ $transactions->firstItem() }}</span> - <span class="font-semibold text-neutral-700 dark:text-neutral-200">{{ $transactions->lastItem() }}</span> dari <span class="font-semibold text-neutral-700 dark:text-neutral-200">{{ $transactions->total() }}</span> total data
                    </div>
                @endif
            </div>

            <div class="w-full md:w-auto flex justify-end">
                {{-- Memanggil custom pagination view --}}
                {{ $transactions->links('components.custom-pagination') }}
            </div>
        </div>
    </div>

    {{-- ================= MODAL TRANSAKSI (TAMBAH & EDIT) ================= --}}
    {{-- Tutorial form (di luar modal agar posisinya tidak terpengaruh scroll/blur modal) --}}
    @if($showCreateModal)
        <livewire:page-tour tour="transactions.form" wire:key="tour-transactions.form" />
    @endif

    @if($showCreateModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-neutral-900/50 backdrop-blur-sm p-4 overflow-y-auto">
            <div class="bg-white dark:bg-slate-800 w-full max-w-2xl rounded-sm border border-neutral-200 dark:border-slate-700 shadow-2xl overflow-hidden my-8 animate-in fade-in zoom-in duration-150">

                {{-- Modal Header --}}
                <div class="p-5 border-b border-neutral-100 dark:border-slate-700 flex items-center justify-between bg-neutral-50/50 dark:bg-slate-900/50">
                    <div>
                        <h3 class="text-lg font-bold text-neutral-900 dark:text-white">
                            {{ $isEditing ? 'Edit Transaksi' : 'Tambah Transaksi Baru' }}
                        </h3>
                        <p class="text-xs text-neutral-400">
                            {{ $isEditing ? 'Perbarui detail data transaksi finansial unit usaha.' : 'Catat transaksi pemasukan atau pengeluaran finansial unit usaha.' }}
                        </p>
                    </div>
                    <button wire:click="closeCreateModal" class="text-neutral-400 hover:text-neutral-600 dark:hover:text-neutral-200 text-2xl font-bold leading-none cursor-pointer">&times;</button>
                </div>

                {{-- Modal Body / Form --}}
                <form wire:submit.prevent="saveTransaction" class="p-6">
                    <x-form-tabs tab1-label="Detail Transaksi" tab2-label="Pembayaran & Bukti" cancel="closeCreateModal">
                    <x-slot:tab1>
                    {{-- Toggle Type: Income / Expense --}}
                    <div>
                        <label class="block text-xs font-medium text-neutral-500 dark:text-neutral-400 mb-2">TIPE TRANSAKSI</label>
                        <div class="grid grid-cols-2 gap-3 p-1 bg-neutral-100 dark:bg-slate-900 rounded-sm">
                            <button type="button" wire:click="$set('form_type', 'income')"
                                    class="py-2.5 text-xs font-bold rounded-sm transition-all flex items-center justify-center gap-2 {{ $form_type === 'income' ? 'bg-blue-900 text-white shadow-sm' : 'text-neutral-500 hover:text-neutral-800 dark:hover:text-neutral-200' }}">
                                <x-heroicon-o-arrow-down class="w-4 h-4" stroke-width="2.5" />
                                Pemasukan (Income)
                            </button>
                            <button type="button" wire:click="$set('form_type', 'expense')"
                                    class="py-2.5 text-xs font-bold rounded-sm transition-all flex items-center justify-center gap-2 {{ $form_type === 'expense' ? 'bg-rose-600 text-white shadow-sm' : 'text-neutral-500 hover:text-neutral-800 dark:hover:text-neutral-200' }}">
                                <x-heroicon-o-arrow-up class="w-4 h-4" stroke-width="2.5" />
                                Pengeluaran (Expense)
                            </button>
                        </div>
                    </div>

                    {{-- Row 1: Unit & Kategori --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-neutral-600 dark:text-neutral-300 mb-1">Unit Usaha <span class="text-red-500">*</span></label>
                            @if(! empty($lockedUnitId) && $units->count() === 1)
                                <x-locked-field :value="$units->first()->name" class="px-3 py-2.5 text-sm" />
                            @else
                            <select wire:model.live="form_unit_id" class="@error('form_unit_id') !border-rose-400 !focus:border-rose-500 !focus:ring-rose-500/10 @enderror w-full px-3 py-2.5 border rounded-sm text-sm bg-white dark:bg-slate-900 border-neutral-200 dark:border-slate-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500/10 focus:border-blue-400 cursor-pointer" aria-invalid="@error('form_unit_id') true @else false @enderror" aria-required="true">
                                @if($units->count() > 1)
                                    <option value="">-- Pilih Unit Usaha --</option>
                                @endif
                                @foreach($units as $u)
                                    <option value="{{ $u->id }}">{{ $u->name }}</option>
                                @endforeach
                            </select>
                            @endif
                            @error('form_unit_id') <x-form-error :message="$message" :field="'form_unit_id'" /> @enderror
                        </div>
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <label class="block text-xs font-medium text-neutral-600 dark:text-neutral-300">Kategori Transaksi <span class="text-red-500">*</span></label>
                                <button type="button" wire:click="openCategoryModal" class="inline-flex items-center gap-0.5 text-[11px] font-semibold text-[#0d3b74] dark:text-blue-400 hover:underline cursor-pointer">
                                    <x-heroicon-o-plus class="w-3 h-3" stroke-width="2.5" />
                                    Tambah Kategori
                                </button>
                            </div>
                            <select wire:key="select-category-{{ $form_unit_id }}-{{ $form_type }}"
                                    wire:model="form_finance_category_id"
                                    class="@error('form_finance_category_id') !border-rose-400 !focus:border-rose-500 !focus:ring-rose-500/10 @enderror w-full px-3 py-2.5 border rounded-sm text-sm bg-white dark:bg-slate-900 border-neutral-200 dark:border-slate-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500/10 focus:border-blue-400 cursor-pointer" aria-invalid="@error('form_finance_category_id') true @else false @enderror" aria-required="true">
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}{{ $cat->scope === 'all' ? ' (Semua Unit)' : '' }}</option>
                                @endforeach
                            </select>
                            @error('form_finance_category_id') <x-form-error :message="$message" :field="'form_finance_category_id'" /> @enderror
                        </div>
                    </div>

                    @if($form_type === 'income')
                        <div class="rounded-sm border border-neutral-200 dark:border-slate-700 p-3.5 space-y-3">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <h4 class="text-xs font-semibold text-neutral-800 dark:text-neutral-100">Produk terjual <span class="font-normal text-neutral-400">(opsional)</span></h4>
                                    <p class="mt-1 text-[11px] text-neutral-500 dark:text-neutral-400">Stok berkurang otomatis setelah transaksi berstatus Selesai.</p>
                                </div>
                                <button type="button" wire:click="addSaleItem" class="inline-flex shrink-0 items-center gap-1 px-2.5 py-1.5 text-[11px] font-semibold text-[#0d3b74] dark:text-blue-300 border border-neutral-200 dark:border-slate-600 rounded-sm hover:bg-neutral-50 dark:hover:bg-slate-700 transition-colors cursor-pointer">
                                    <x-heroicon-o-plus class="w-3.5 h-3.5" stroke-width="2.5" />
                                    Tambah produk
                                </button>
                            </div>

                            @if($products->isEmpty())
                                <p class="text-[11px] text-neutral-500 dark:text-neutral-400">Belum ada produk di Unit Usaha ini. Tambahkan produk melalui halaman Inventaris terlebih dahulu.</p>
                            @endif

                            @foreach($form_sale_items as $index => $item)
                                @php
                                    $saleProduct = $products->firstWhere('id', (int) ($item['product_id'] ?? 0));
                                @endphp
                                <div wire:key="sale-item-{{ $index }}" class="grid grid-cols-1 sm:grid-cols-[minmax(0,1fr)_7rem_auto] gap-2 items-start">
                                    <div>
                                        <select wire:model.live="form_sale_items.{{ $index }}.product_id" class="@error('form_sale_items.' . $index . '.product_id') !border-rose-400 @enderror w-full px-3 py-2 border rounded-sm text-xs bg-white dark:bg-slate-900 border-neutral-200 dark:border-slate-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500/10 focus:border-blue-400 cursor-pointer">
                                            <option value="">Pilih produk</option>
                                            @foreach($products as $product)
                                                <option value="{{ $product->id }}">{{ $product->name }} ({{ $product->code }}) · stok {{ number_format($product->stock) }} {{ $product->unit_type }}</option>
                                            @endforeach
                                        </select>
                                        @if($saleProduct)
                                            <p class="mt-1 text-[10px] text-neutral-400">Harga jual: Rp {{ number_format($saleProduct->selling_price, 0, ',', '.') }} / {{ $saleProduct->unit_type }}</p>
                                        @endif
                                        @error('form_sale_items.' . $index . '.product_id') <x-form-error :message="$message" :field="'form_sale_items'" /> @enderror
                                    </div>
                                    <div>
                                        <input type="number" min="1" step="1" wire:model.live="form_sale_items.{{ $index }}.quantity" placeholder="Jumlah"
                                            class="@error('form_sale_items.' . $index . '.quantity') !border-rose-400 @enderror w-full px-3 py-2 border rounded-sm text-xs bg-white dark:bg-slate-900 border-neutral-200 dark:border-slate-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500/10 focus:border-blue-400">
                                        @error('form_sale_items.' . $index . '.quantity') <x-form-error :message="$message" :field="'form_sale_items'" /> @enderror
                                    </div>
                                    <button type="button" wire:click="removeSaleItem({{ $index }})" class="p-2 text-neutral-400 hover:text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/30 rounded-sm transition-colors cursor-pointer" aria-label="Hapus produk">
                                        <x-heroicon-o-trash class="w-4 h-4" stroke-width="2" />
                                    </button>
                                </div>
                            @endforeach

                            @error('form_sale_items') <x-form-error :message="$message" :field="'form_sale_items'" /> @enderror
                        </div>
                    @endif

                    {{-- Row 2: Nominal & Tanggal --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-neutral-600 dark:text-neutral-300 mb-1">Jumlah Nominal (Rp) <span class="text-red-500">*</span></label>
                            @php
                                $hasSaleItems = collect($form_sale_items)->contains(fn ($item) => filled($item['product_id'] ?? null));
                            @endphp
                            <input type="text" inputmode="decimal" wire:model="form_amount" oninput="onlyDecimal(event)" placeholder="0" @if($hasSaleItems) readonly @endif
                                class="@error('form_amount') !border-rose-400 !focus:border-rose-500 !focus:ring-rose-500/10 @enderror w-full px-3 py-2.5 border rounded-sm text-sm font-semibold {{ $hasSaleItems ? 'bg-neutral-100 dark:bg-slate-800/60 text-neutral-500 dark:text-neutral-400 cursor-not-allowed' : 'bg-white dark:bg-slate-900 dark:text-white' }} border-neutral-200 dark:border-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/10 focus:border-blue-400" aria-invalid="@error('form_amount') true @else false @enderror" aria-required="true">
                            @if($hasSaleItems)
                                <p class="mt-1 text-[10px] text-neutral-400">Dihitung dari harga jual dan jumlah produk.</p>
                            @endif
                            @error('form_amount') <x-form-error :message="$message" :field="'form_amount'" /> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-neutral-600 dark:text-neutral-300 mb-1">Tanggal Transaksi <span class="text-red-500">*</span></label>
                            <input type="date" wire:model="form_transaction_date"
                                class="@error('form_transaction_date') !border-rose-400 !focus:border-rose-500 !focus:ring-rose-500/10 @enderror w-full px-3 py-2.5 border rounded-sm text-sm bg-white dark:bg-slate-900 border-neutral-200 dark:border-slate-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500/10 focus:border-blue-400" aria-invalid="@error('form_transaction_date') true @else false @enderror" aria-required="true">
                            @error('form_transaction_date') <x-form-error :message="$message" :field="'form_transaction_date'" /> @enderror
                        </div>
                    </div>

                    </x-slot:tab1>
                    <x-slot:tab2>
                    {{-- Row 3: Ref No, Payment Method, Status --}}
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-neutral-600 dark:text-neutral-300 mb-1">
                                No. Referensi <span class="text-neutral-400 font-normal">(Otomatis)</span>
                            </label>
                            <input type="text"
                                wire:model="form_reference_no"
                                readonly
                                class="@error('form_reference_no') !border-rose-400 !focus:border-rose-500 !focus:ring-rose-500/10 @enderror w-full px-3 py-2.5 border rounded-sm text-sm bg-neutral-100 dark:bg-slate-800/60 border-neutral-200 dark:border-slate-700 text-neutral-500 dark:text-neutral-400 cursor-not-allowed focus:outline-none"
                                placeholder="Otomatis diset sistem" aria-invalid="@error('form_reference_no') true @else false @enderror">
                            @error('form_reference_no') <x-form-error :message="$message" :field="'form_reference_no'" /> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-neutral-600 dark:text-neutral-300 mb-1">Metode Pembayaran <span class="text-red-500">*</span></label>
                            <select wire:model="form_payment_method" class="@error('form_payment_method') !border-rose-400 !focus:border-rose-500 !focus:ring-rose-500/10 @enderror w-full px-3 py-2.5 border rounded-sm text-sm bg-white dark:bg-slate-900 border-neutral-200 dark:border-slate-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500/10 focus:border-blue-400 cursor-pointer" aria-invalid="@error('form_payment_method') true @else false @enderror" aria-required="true">
                                <option value="cash">Tunai (Cash)</option>
                                <option value="transfer">Transfer Bank</option>
                                <option value="qris">QRIS</option>
                                <option value="card">Kartu Debit/Kredit</option>
                            </select>
                        </div>

                        <div>
                            <label class="flex items-center gap-1 text-xs font-medium text-neutral-600 dark:text-neutral-300 mb-1">
                                Status
                                <x-help-tip text="Hanya transaksi berstatus 'Selesai' yang dihitung ke Total Pemasukan/Pengeluaran dan Arus Kas. 'Menunggu' dan 'Dibatalkan' tidak ikut dihitung sampai statusnya diubah ke Selesai." />
                             <span class="text-red-500">*</span></label>
                            <select wire:model="form_status" class="@error('form_status') !border-rose-400 !focus:border-rose-500 !focus:ring-rose-500/10 @enderror w-full px-3 py-2.5 border rounded-sm text-sm bg-white dark:bg-slate-900 border-neutral-200 dark:border-slate-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500/10 focus:border-blue-400 cursor-pointer" aria-invalid="@error('form_status') true @else false @enderror" aria-required="true">
                                <option value="completed">Selesai (Completed)</option>
                                <option value="pending">Menunggu (Pending)</option>
                                <option value="cancelled">Dibatalkan (Cancelled)</option>
                            </select>
                        </div>
                    </div>

                    {{-- Description --}}
                    <div>
                        <label class="block text-xs font-medium text-neutral-600 dark:text-neutral-300 mb-1">Deskripsi / Catatan</label>
                        <textarea wire:model="form_description" rows="2" placeholder="Masukkan rincian keterangan transaksi..."
                                class="@error('form_description') !border-rose-400 !focus:border-rose-500 !focus:ring-rose-500/10 @enderror w-full px-3 py-2.5 border rounded-sm text-sm bg-white dark:bg-slate-900 border-neutral-200 dark:border-slate-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500/10 focus:border-blue-400" aria-invalid="@error('form_description') true @else false @enderror"></textarea>
                    </div>

                    {{-- Bukti Transaksi --}}
                    <div
                        x-data="{ uploading: false, progress: 0 }"
                        x-on:livewire-upload-start="uploading = true; progress = 0"
                        x-on:livewire-upload-finish="uploading = false"
                        x-on:livewire-upload-cancel="uploading = false"
                        x-on:livewire-upload-error="uploading = false"
                        x-on:livewire-upload-progress="progress = $event.detail.progress"
                    >
                        <div class="flex items-center justify-between mb-1">
                            <label class="block text-xs font-medium text-neutral-600 dark:text-neutral-300">
                                Bukti Transaksi (JPG/PNG/PDF, Max 2MB)
                            </label>
                            @if($isEditing)
                                <span class="text-[10px] text-neutral-400">*Kosongkan jika tidak ingin mengubah</span>
                            @endif
                        </div>

                        <input type="file"
                            wire:model="form_proof_file"
                            accept="image/png, image/jpeg, image/jpg, application/pdf"
                            class="@error('form_proof_file') !border-rose-400 !focus:border-rose-500 !focus:ring-rose-500/10 @enderror w-full text-xs border border-neutral-200 dark:border-slate-700 rounded-sm p-1.5 bg-white dark:bg-slate-900 text-neutral-800 dark:text-neutral-100" aria-invalid="@error('form_proof_file') true @else false @enderror">

                        {{-- Indikator Upload --}}
                        <x-upload-progress label="Mengunggah berkas..." />

                        @error('form_proof_file')
                            <x-form-error :message="$message" :field="'form_proof_file'" />
                        @enderror
                    </div>
                    </x-slot:tab2>
                    <x-slot:submit>
                        <button type="submit" wire:loading.attr="disabled" class="px-4 py-2.5 bg-blue-900 text-white rounded-sm text-sm font-semibold hover:bg-blue-950 transition-colors shadow-sm shadow-blue-900/20 cursor-pointer">
                            <span wire:loading.remove>{{ $isEditing ? 'Perbarui Transaksi' : 'Simpan Transaksi' }}</span>
                            <span wire:loading>{{ $isEditing ? 'Memperbarui...' : 'Menyimpan...' }}</span>
                        </button>
                    </x-slot:submit>
                    </x-form-tabs>

                </form>
            </div>
        </div>
    @endif

    {{-- ================= MODAL KELOLA KATEGORI TRANSAKSI ================= --}}
    @if($showCategoryModal)
        <div class="fixed inset-0 z-[60] overflow-y-auto bg-neutral-900/50 backdrop-blur-sm flex items-center justify-center p-4 animate-in fade-in duration-150">
            <div class="bg-white dark:bg-slate-800 w-full max-w-4xl rounded-sm shadow-2xl border border-neutral-200 dark:border-slate-700 overflow-hidden">

                {{-- Modal Header --}}
                <div class="px-5 py-3 border-b border-neutral-100 dark:border-slate-700 flex items-center justify-between gap-3 bg-neutral-50/50 dark:bg-slate-900/50">
                    <div class="flex items-baseline gap-2 min-w-0">
                        <h3 class="text-sm font-bold text-neutral-900 dark:text-white">Kelola Kategori Transaksi</h3>
                        <p class="hidden sm:block text-[11px] text-neutral-400 truncate">Kategori pemasukan & pengeluaran</p>
                    </div>
                    <button type="button" wire:click="closeCategoryModal" class="text-neutral-400 hover:text-neutral-600 dark:hover:text-neutral-200 cursor-pointer" aria-label="Tutup">
                        <x-heroicon-o-x-mark class="w-5 h-5" stroke-width="2" />
                    </button>
                </div>

                <div class="p-4">
                    {{-- Flash Notifications (toast) --}}
                    @if (session()->has('category_success'))
                        <div wire:key="toast-category-success-{{ md5(session('category_success')) }}" x-data x-init="$store.toast.push('success', @js(session('category_success')))"></div>
                    @endif
                    @if (session()->has('category_error'))
                        <div wire:key="toast-category-error-{{ md5(session('category_error')) }}" x-data x-init="$store.toast.push('error', @js(session('category_error')))"></div>
                    @endif

                    {{-- Layar lebar: form di kiri, tabel di kanan (sejajar, tidak bertumpuk) --}}
                    <div class="grid grid-cols-1 lg:grid-cols-[18rem_minmax(0,1fr)] gap-4 items-start">

                        {{-- Form Input / Edit --}}
                        <form wire:submit="saveCategory" class="p-3 bg-neutral-50/80 dark:bg-slate-900/60 border border-neutral-200/80 dark:border-slate-700/80 rounded-sm space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="flex items-center gap-2 text-xs font-bold text-neutral-800 dark:text-neutral-200">
                                    <span class="w-2 h-2 rounded-sm {{ $isEditingCategory ? 'bg-amber-500' : 'bg-blue-900' }}"></span>
                                    {{ $isEditingCategory ? 'Edit Kategori' : 'Tambah Kategori' }}
                                </span>

                                @if($isEditingCategory)
                                    <button type="button" wire:click="resetCategoryForm" class="inline-flex items-center gap-1 text-[11px] font-medium text-neutral-500 hover:text-neutral-700 dark:text-neutral-400 dark:hover:text-neutral-200 px-2 py-0.5 rounded-sm hover:bg-neutral-200/60 dark:hover:bg-slate-800 transition-colors cursor-pointer">
                                        <x-heroicon-o-x-mark class="w-3 h-3" stroke-width="2" />
                                        Batal
                                    </button>
                                @endif
                            </div>

                            {{-- Nama Kategori --}}
                            <div class="space-y-1">
                                <label class="block text-[11px] font-semibold text-neutral-600 dark:text-neutral-300">Nama Kategori <span class="text-red-500">*</span></label>
                                <input type="text" wire:model="category_name" placeholder="Contoh: Penjualan Produk" class="@error('category_name') !border-rose-400 !focus:border-rose-500 !focus:ring-rose-500/10 @enderror w-full h-9 text-xs rounded-sm border border-neutral-200 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 text-neutral-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500/10 focus:border-blue-400 placeholder:text-neutral-400 dark:placeholder:text-neutral-500 transition-all" aria-invalid="@error('category_name') true @else false @enderror">
                                @error('category_name') <x-form-error :message="$message" :field="'category_name'" /> @enderror
                            </div>

                            {{-- Tipe: Income / Expense --}}
                            <div class="space-y-1">
                                <label class="block text-[11px] font-semibold text-neutral-600 dark:text-neutral-300">Tipe <span class="text-red-500">*</span></label>
                                <div class="grid grid-cols-2 gap-1 p-1 bg-neutral-100 dark:bg-slate-900 rounded-sm">
                                    <button type="button" wire:click="$set('category_type', 'income')"
                                            class="h-7 text-[11px] font-bold rounded-sm transition-all cursor-pointer {{ $category_type === 'income' ? 'bg-blue-900 text-white shadow-sm' : 'text-neutral-500 hover:text-neutral-800 dark:hover:text-neutral-200' }}">
                                        Pemasukan
                                    </button>
                                    <button type="button" wire:click="$set('category_type', 'expense')"
                                            class="h-7 text-[11px] font-bold rounded-sm transition-all cursor-pointer {{ $category_type === 'expense' ? 'bg-rose-600 text-white shadow-sm' : 'text-neutral-500 hover:text-neutral-800 dark:hover:text-neutral-200' }}">
                                        Pengeluaran
                                    </button>
                                </div>
                                @error('category_type') <x-form-error :message="$message" :field="'category_type'" /> @enderror
                            </div>

                            {{--
                                Cakupan Unit Usaha.

                                Master Admin ($units berisi LEBIH dari 1 unit): pilihan "Semua Unit"
                                vs "Unit Tertentu" + daftar checklist unit. Admin Unit ($units cuma
                                berisi unit-nya sendiri, lihat Unit\Transactions\Index::render()):
                                pilihan disembunyikan -- cakupan SUDAH dikunci ke unit sendiri lewat
                                Unit\Transactions\Index::lockCategoryScope(), cukup ditampilkan
                                sebagai kotak read-only.
                            --}}
                            @if($units->count() > 1)
                                <div class="space-y-1">
                                    <label class="block text-[11px] font-semibold text-neutral-600 dark:text-neutral-300">Cakupan Unit Usaha <span class="text-red-500">*</span></label>
                                    <div class="grid grid-cols-2 gap-1 p-1 bg-neutral-100 dark:bg-slate-900 rounded-sm">
                                        <button type="button" wire:click="$set('category_scope', 'all')"
                                                class="h-7 text-[11px] font-bold rounded-sm transition-all cursor-pointer {{ $category_scope === 'all' ? 'bg-blue-900 text-white shadow-sm' : 'text-neutral-500 hover:text-neutral-800 dark:hover:text-neutral-200' }}">
                                            Semua Unit
                                        </button>
                                        <button type="button" wire:click="$set('category_scope', 'specific')"
                                                class="h-7 text-[11px] font-bold rounded-sm transition-all cursor-pointer {{ $category_scope === 'specific' ? 'bg-blue-900 text-white shadow-sm' : 'text-neutral-500 hover:text-neutral-800 dark:hover:text-neutral-200' }}">
                                            Unit Tertentu
                                        </button>
                                    </div>
                                    @error('category_scope') <x-form-error :message="$message" :field="'category_scope'" /> @enderror

                                    @if($category_scope === 'specific')
                                        <div class="max-h-24 overflow-y-auto grid grid-cols-2 gap-x-3 gap-y-1.5 p-2 bg-white dark:bg-slate-800 border border-neutral-200 dark:border-slate-700 rounded-sm">
                                            @foreach($units as $u)
                                                <label class="flex items-center gap-1.5 text-[11px] text-neutral-700 dark:text-neutral-300 cursor-pointer min-w-0">
                                                    <input type="checkbox" wire:model="category_unit_ids" value="{{ $u->id }}" aria-invalid="@error('category_unit_ids') true @else false @enderror" class="rounded-sm border-neutral-300 dark:border-slate-600 text-blue-900 focus:ring-blue-500/20 shrink-0">
                                                    <span class="truncate" title="{{ $u->name }}">{{ $u->name }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                        @error('category_unit_ids') <x-form-error :message="$message" :field="'category_unit_ids'" /> @enderror
                                    @endif
                                </div>
                            @else
                                <div class="space-y-1">
                                    <label class="block text-[11px] font-semibold text-neutral-600 dark:text-neutral-300">Berlaku untuk Unit</label>
                                    <x-locked-field :value="$units->first()->name ?? '-'" class="h-9 px-3 text-xs font-medium" />
                                </div>
                            @endif

                            {{-- Tombol Submit --}}
                            <button type="submit" wire:loading.attr="disabled" class="w-full h-9 inline-flex items-center justify-center gap-1.5 bg-blue-900 hover:bg-blue-950 active:bg-blue-950 text-white text-xs font-semibold rounded-sm transition-all shadow-sm shadow-blue-900/20 cursor-pointer disabled:opacity-50">
                                <span wire:loading.remove wire:target="saveCategory">
                                    {{ $isEditingCategory ? 'Update' : 'Simpan' }}
                                </span>
                                <span wire:loading wire:target="saveCategory" class="inline-flex items-center gap-1.5">
                                    <svg class="animate-spin h-3.5 w-3.5 text-white" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </span>
                            </button>
                        </form>

                        {{-- Tabel List Kategori (tinggi dibatasi ke tinggi layar, baru scroll kalau memang banyak) --}}
                        <div class="border border-neutral-200 dark:border-slate-700 rounded-sm overflow-hidden min-w-0">
                            <div class="max-h-72 lg:max-h-[calc(100vh-12rem)] overflow-y-auto">
                                <table class="w-full text-left text-xs">
                                    <thead class="bg-neutral-50 dark:bg-slate-900 text-neutral-400 uppercase tracking-wider text-[10px] font-semibold sticky top-0 border-b border-neutral-100 dark:border-slate-700">
                                        <tr>
                                            <th class="px-3 py-2">Kategori</th>
                                            <th class="px-3 py-2">Tipe</th>
                                            <th class="px-3 py-2">Cakupan</th>
                                            <th class="px-3 py-2 text-center" title="Jumlah transaksi yang memakai kategori ini">Trx</th>
                                            <th class="px-3 py-2 text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-neutral-100 dark:divide-slate-700">
                                        {{--
                                            Sumber data: kategori yang BERLAKU untuk konteks halaman
                                            ini -- pakai variabel $units yang sudah konsisten di-scope
                                            di seluruh halaman ini (SEMUA unit untuk Master Admin, 1
                                            unit untuk Admin Unit yang sedang membuka halamannya
                                            sendiri), sama seperti pola di Master\Inventory\Index.
                                            Kategori berscope 'all' selalu ikut tampil (berlaku ke
                                            semua unit termasuk unit dalam $units).
                                        --}}
                                        @php
                                            $categoriesTableData = \App\Models\FinanceCategory::with('units')
                                                ->withCount('transactions')
                                                ->where(function ($q) use ($units) {
                                                    $q->where('scope', 'all')
                                                      ->orWhereHas('units', fn ($u) => $u->whereIn('units.id', $units->pluck('id')));
                                                })
                                                ->latest()
                                                ->get();

                                            // Kategori hanya bisa diedit/dihapus dari sini kalau:
                                            // - Master Admin ($units berisi lebih dari 1 unit -> boleh kelola semuanya), ATAU
                                            // - Admin Unit ($units cuma 1 unit) DAN kategori itu scope 'specific'
                                            //   yang SATU-SATUNYA unit terhubung adalah unit ini sendiri (bukan
                                            //   kategori "Semua Unit" atau kategori 'specific' yang dibagi Master
                                            //   Admin ke beberapa unit termasuk unit ini).
                                            $isMasterContext = $units->count() > 1;
                                        @endphp
                                        @forelse($categoriesTableData as $cat)
                                            @php
                                                $catUnitIds = $cat->units->pluck('id')->sort()->values();
                                                $canManage = $isMasterContext || (
                                                    $cat->scope === 'specific'
                                                    && $catUnitIds->count() === 1
                                                    && $catUnitIds->first() === (int) ($units->first()->id ?? null)
                                                );
                                            @endphp
                                            <tr class="hover:bg-neutral-50/60 dark:hover:bg-slate-700/30 transition-colors">
                                                <td class="px-3 py-1.5 font-semibold text-neutral-800 dark:text-neutral-200">
                                                    <span class="block max-w-[11rem] truncate" title="{{ $cat->name }}">{{ $cat->name }}</span>
                                                </td>
                                                <td class="px-3 py-1.5">
                                                    @if($cat->type === 'income')
                                                        <span class="px-1.5 py-0.5 text-[10px] font-semibold rounded-sm bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300">Pemasukan</span>
                                                    @else
                                                        <span class="px-1.5 py-0.5 text-[10px] font-semibold rounded-sm bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-300">Pengeluaran</span>
                                                    @endif
                                                </td>
                                                <td class="px-3 py-1.5 text-neutral-500 dark:text-neutral-400">
                                                    @if($cat->scope === 'all')
                                                        <span class="px-1.5 py-0.5 text-[10px] font-semibold rounded-sm bg-blue-50 dark:bg-blue-950/40 text-[#0d3b74] dark:text-blue-300">Semua Unit</span>
                                                    @else
                                                        <span class="block max-w-[9rem] truncate" title="{{ $cat->units->pluck('name')->join(', ') }}">
                                                            {{ $cat->units->pluck('name')->join(', ') ?: '-' }}
                                                        </span>
                                                    @endif
                                                </td>
                                                <td class="px-3 py-1.5 text-center font-mono text-[11px] text-neutral-500 dark:text-neutral-400">
                                                    {{ $cat->transactions_count }}
                                                </td>
                                                <td class="px-3 py-1.5 text-center whitespace-nowrap">
                                                    @if($canManage)
                                                        <div class="flex items-center justify-center gap-0.5">
                                                            <button type="button" wire:click="editCategory({{ $cat->id }})" class="p-1 text-amber-600 hover:bg-amber-50 dark:hover:bg-amber-950/40 rounded-sm transition-colors cursor-pointer" title="Edit">
                                                                <x-heroicon-o-pencil-square class="w-4 h-4" stroke-width="2" />
                                                            </button>
                                                            <button type="button" x-on:click.prevent="$store.confirmDialog.open({
                                                                    message: 'Apakah Anda yakin ingin menghapus kategori \'{{ $cat->name }}\'?',
                                                                    confirmText: 'Ya, Hapus',
                                                                    onConfirm: () => $wire.deleteCategory({{ $cat->id }})
                                                                })" class="p-1 text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/40 rounded-sm transition-colors cursor-pointer" title="Hapus">
                                                                <x-heroicon-o-trash class="w-4 h-4" stroke-width="2" />
                                                            </button>
                                                        </div>
                                                    @else
                                                        <span class="text-[10px] text-neutral-400 italic">Milik Master</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="px-4 py-6 text-center text-neutral-400 text-xs">Belum ada kategori terdaftar.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Footer --}}
                <div class="px-4 py-2.5 bg-neutral-50/40 dark:bg-slate-900/40 border-t border-neutral-100 dark:border-slate-700 flex justify-end">
                    <button type="button" wire:click="closeCategoryModal" class="px-4 py-1.5 text-xs font-semibold text-neutral-700 dark:text-neutral-300 bg-white dark:bg-slate-800 border border-neutral-200 dark:border-slate-700 rounded-sm hover:bg-neutral-50 dark:hover:bg-slate-700 transition-colors cursor-pointer">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- Detail Modal --}}
    @if($showDetailModal && $selectedTransaction)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-neutral-900/50 backdrop-blur-sm p-4">
            <div class="bg-white dark:bg-slate-800 w-full max-w-lg rounded-sm border border-neutral-200 dark:border-slate-700 shadow-2xl overflow-hidden animate-in fade-in zoom-in duration-150 flex flex-col max-h-[90vh]">

                {{-- Modal Header --}}
                <div class="p-5 border-b border-neutral-100 dark:border-slate-700 flex items-center justify-between shrink-0">
                    <div>
                        <h3 class="text-base font-bold text-neutral-900 dark:text-white">Rincian Transaksi</h3>
                        <p class="text-xs text-neutral-400">{{ $selectedTransaction->reference_no ?? '#TX-'.$selectedTransaction->id }}</p>
                    </div>
                    <button wire:click="closeDetail" class="text-neutral-400 hover:text-neutral-600 dark:hover:text-neutral-200 text-2xl font-bold leading-none cursor-pointer">&times;</button>
                </div>

                {{-- Modal Body --}}
                <div class="p-5 space-y-4 text-xs overflow-y-auto flex-1">
                    <div class="grid grid-cols-2 gap-4 pb-3 border-b border-neutral-100 dark:border-slate-700">
                        <div>
                            <span class="text-neutral-400">Unit Usaha:</span>
                            <p class="font-semibold text-neutral-800 dark:text-neutral-200 mt-0.5">{{ $selectedTransaction->unit->name ?? '-' }}</p>
                        </div>
                        <div>
                            <span class="text-neutral-400">Tanggal:</span>
                            <p class="font-semibold text-neutral-800 dark:text-neutral-200 mt-0.5">{{ optional($selectedTransaction->transaction_date)->format('d F Y') }}</p>
                        </div>
                        <div>
                            <span class="text-neutral-400">Kategori:</span>
                            <p class="font-semibold text-neutral-800 dark:text-neutral-200 mt-0.5">{{ $selectedTransaction->category->name ?? 'Umum' }}</p>
                        </div>
                        <div>
                            <span class="text-neutral-400">Metode Pembayaran:</span>
                            <p class="font-semibold text-neutral-800 dark:text-neutral-200 uppercase mt-0.5">{{ $selectedTransaction->payment_method ?? 'TUNAI' }}</p>
                        </div>
                    </div>

                    @if($selectedTransaction->items->isNotEmpty())
                        <div class="pb-3 border-b border-neutral-100 dark:border-slate-700">
                            <span class="text-neutral-400">Produk terjual:</span>
                            <div class="mt-1.5 space-y-1">
                                @foreach($selectedTransaction->items as $item)
                                    <div class="flex justify-between gap-3 text-neutral-700 dark:text-neutral-300">
                                        <span>{{ $item->product_name }} × {{ number_format($item->quantity) }}</span>
                                        <span class="whitespace-nowrap">Rp {{ number_format($item->unit_price * $item->quantity, 0, ',', '.') }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div>
                        <span class="text-neutral-400">Deskripsi / Catatan:</span>
                        <p class="font-medium text-neutral-800 dark:text-neutral-200 mt-1 bg-neutral-50 dark:bg-slate-900 p-3 rounded-sm border border-neutral-100 dark:border-slate-700">
                            {{ $selectedTransaction->description ?? 'Tidak ada catatan.' }}
                        </p>
                    </div>

                    {{-- Section Bukti Transaksi --}}
                    <div>
                        <span class="text-neutral-400 block mb-1.5">Bukti Transaksi / Struk:</span>

                        @if($selectedTransaction->proof_file)
                            @php
                                $cleanPath = ltrim(str_replace('public/', '', $selectedTransaction->proof_file), '/');
                                $fileUrl = asset('storage/' . $cleanPath);
                                $ext = strtolower(pathinfo($cleanPath, PATHINFO_EXTENSION));
                                $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif']);
                            @endphp

                            <div class="space-y-2">
                                @if($isImage)
                                    <a href="{{ $fileUrl }}" target="_blank" class="block group relative overflow-hidden rounded-sm border border-neutral-200 dark:border-slate-700 bg-neutral-100 dark:bg-slate-900">
                                        <img src="{{ $fileUrl }}" alt="Bukti Transaksi" class="w-full object-contain max-h-44 rounded-sm group-hover:scale-105 transition-transform duration-200">
                                        <div class="absolute inset-0 bg-neutral-900/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white font-medium text-xs gap-1.5">
                                            <x-heroicon-o-eye class="w-4 h-4" stroke-width="2" />
                                            Buka Ukuran Penuh
                                        </div>
                                    </a>
                                @else
                                    <a href="{{ $fileUrl }}" target="_blank" class="inline-flex items-center gap-2 px-3 py-2 text-xs text-[#0d3b74] dark:text-blue-400 bg-blue-50 dark:bg-blue-950/40 border border-blue-200 dark:border-blue-800 rounded-sm font-semibold hover:bg-blue-100 dark:hover:bg-blue-900/40 transition">
                                        <x-heroicon-o-paper-clip class="w-4 h-4" stroke-width="2" />
                                        Unduh Dokumen Lampiran ({{ strtoupper($ext) }})
                                    </a>
                                @endif

                                <div class="flex justify-end">
                                    <button type="button" x-on:click.prevent="$store.confirmDialog.open({
                                            message: 'Apakah Anda yakin ingin menghapus bukti transaksi ini?',
                                            confirmText: 'Ya, Hapus',
                                            onConfirm: () => $wire.deleteProof()
                                        })" class="text-[11px] text-rose-600 hover:text-rose-700 dark:text-rose-400 font-medium cursor-pointer">
                                        Hapus Bukti Ini
                                    </button>
                                </div>
                            </div>
                        @else
                            {{-- Form Upload jika Belum Ada Bukti --}}
                            <div
                                class="p-3 border-2 border-dashed border-neutral-200 dark:border-slate-700 rounded-sm bg-neutral-50/50 dark:bg-slate-900/50 text-center"
                                x-data="{ uploading: false, progress: 0 }"
                                x-on:livewire-upload-start="uploading = true; progress = 0"
                                x-on:livewire-upload-finish="uploading = false"
                                x-on:livewire-upload-cancel="uploading = false"
                                x-on:livewire-upload-error="uploading = false"
                                x-on:livewire-upload-progress="progress = $event.detail.progress"
                            >
                                <input type="file" wire:model="proofFile" id="proofInput" class="@error('proofFile') !border-rose-400 !focus:border-rose-500 !focus:ring-rose-500/10 @enderror hidden" aria-invalid="@error('proofFile') true @else false @enderror">
                                <label for="proofInput" class="cursor-pointer block">
                                    <x-heroicon-o-arrow-up-tray class="w-6 h-6 mx-auto text-neutral-400 mb-1" stroke-width="2" />
                                    <span class="text-neutral-600 dark:text-neutral-300 font-medium">Klik untuk memilih file struk</span>
                                    <span class="block text-[10px] text-neutral-400 mt-0.5">JPG, PNG, WEBP, PDF (Maks. 3MB)</span>
                                </label>

                                @error('proofFile')
                                    <x-form-error :message="$message" :field="'proofFile'" />
                                @enderror

                                <x-upload-progress label="Memproses berkas..." />

                                @if($proofFile)
                                    <div class="mt-3 pt-2 border-t border-neutral-200 dark:border-slate-700 flex items-center justify-between">
                                        <span class="text-[11px] text-neutral-700 dark:text-neutral-300 truncate max-w-[200px]">{{ $proofFile->getClientOriginalName() }}</span>
                                        <button wire:click="uploadProof" wire:loading.attr="disabled" class="px-3 py-1 bg-blue-900 text-white rounded-sm text-[11px] font-semibold hover:bg-blue-950 disabled:opacity-50 cursor-pointer">
                                            Simpan Struk
                                        </button>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>

                    <div class="flex items-center justify-between pt-2">
                        <div>
                            <span class="text-neutral-400">Status:</span>
                            <div class="mt-0.5">
                                <span class="px-2.5 py-0.5 text-[10px] font-semibold rounded-sm uppercase
                                    {{ $selectedTransaction->status === 'completed' ? 'bg-emerald-50 text-emerald-600 dark:bg-emerald-950/50 dark:text-emerald-400' : ($selectedTransaction->status === 'pending' ? 'bg-amber-50 text-amber-600 dark:bg-amber-950/50 dark:text-amber-400' : 'bg-rose-50 text-rose-600 dark:bg-rose-950/50 dark:text-rose-400') }}">
                                    {{ $selectedTransaction->status }}
                                </span>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="text-neutral-400">Nominal:</span>
                            <p class="text-lg font-bold {{ $selectedTransaction->type === 'income' ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                                {{ $selectedTransaction->type === 'income' ? '+' : '-' }} Rp {{ number_format($selectedTransaction->amount, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Modal Footer --}}
                <div class="p-4 bg-neutral-50 dark:bg-slate-900 border-t border-neutral-100 dark:border-slate-700 text-right shrink-0">
                    <button wire:click="closeDetail" class="px-4 py-2 text-xs font-semibold text-neutral-700 dark:text-neutral-300 bg-white dark:bg-slate-800 border border-neutral-200 dark:border-slate-700 rounded-sm hover:bg-neutral-100 dark:hover:bg-slate-700 cursor-pointer">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- Modal Import Excel --}}
    @if($showImportModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-neutral-900/50 backdrop-blur-sm p-4">
            <div class="bg-white dark:bg-slate-800 w-full max-w-md rounded-sm border border-neutral-200 dark:border-slate-700 shadow-2xl overflow-hidden animate-in fade-in zoom-in duration-150">
                <div class="p-5 border-b border-neutral-100 dark:border-slate-700 flex items-center justify-between bg-neutral-50/50 dark:bg-slate-900/50">
                    <h3 class="text-sm font-bold text-neutral-900 dark:text-white">Import Transaksi Massal</h3>
                    <button wire:click="closeImportModal" class="text-neutral-400 hover:text-neutral-600 dark:hover:text-neutral-200 text-2xl font-bold leading-none cursor-pointer">&times;</button>
                </div>

                <form wire:submit.prevent="importExcel" class="p-6 space-y-4">
                    <div class="bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800/50 rounded-sm p-3 text-amber-800 dark:text-amber-300 space-y-1">
                        <p class="text-xs font-bold">Petunjuk Pengisian:</p>
                        <ul class="list-disc list-inside space-y-0.5 text-[11px] text-amber-700 dark:text-amber-400">
                            <li>Unduh template terlebih dahulu untuk format yang sesuai.</li>
                            <li>Gunakan pilihan dropdown yang tersedia pada kolom Excel.</li>
                            <li>Pastikan format tanggal menggunakan <code class="font-bold">YYYY-MM-DD</code>.</li>
                        </ul>
                    </div>

                    <div>
                        <button type="button" wire:click="downloadTemplate" class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-3 text-xs font-semibold text-[#0d3b74] dark:text-sky-300 bg-blue-50 dark:bg-blue-950/40 border border-blue-200 dark:border-blue-800 rounded-sm hover:bg-blue-100 dark:hover:bg-blue-900/40 transition cursor-pointer">
                            <x-heroicon-o-arrow-down-tray class="w-4 h-4" stroke-width="2" />
                            Unduh Template (.XLSX)
                        </button>
                    </div>

                    <div
                        x-data="{ uploading: false, progress: 0 }"
                        x-on:livewire-upload-start="uploading = true; progress = 0"
                        x-on:livewire-upload-finish="uploading = false"
                        x-on:livewire-upload-cancel="uploading = false"
                        x-on:livewire-upload-error="uploading = false"
                        x-on:livewire-upload-progress="progress = $event.detail.progress"
                    >
                        <label class="block text-xs font-medium text-neutral-600 dark:text-neutral-300 mb-1">Unggah Berkas Excel <span class="text-red-500">*</span></label>
                        <input type="file" wire:model="excel_file" accept=".xlsx, .xls" class="@error('excel_file') !border-rose-400 !focus:border-rose-500 !focus:ring-rose-500/10 @enderror w-full text-xs border border-neutral-200 dark:border-slate-700 rounded-sm p-1.5 bg-white dark:bg-slate-900 text-neutral-800 dark:text-neutral-200" aria-invalid="@error('excel_file') true @else false @enderror">

                        <x-upload-progress label="Membaca file..." />
                        @error('excel_file') <x-form-error :message="$message" :field="'excel_file'" /> @enderror
                    </div>

                    <div class="pt-4 flex justify-end gap-2 border-t border-neutral-100 dark:border-slate-700">
                        <button type="button" wire:click="closeImportModal" class="px-4 py-2.5 border border-neutral-200 dark:border-slate-700 rounded-sm text-sm font-semibold hover:bg-neutral-50 dark:hover:bg-slate-700 dark:text-white transition-colors cursor-pointer">Batal</button>
                        <button type="submit" wire:loading.attr="disabled" class="px-4 py-2.5 text-sm font-bold text-white bg-blue-900 hover:bg-blue-950 rounded-sm transition shadow-sm shadow-blue-900/20 flex items-center gap-1.5 cursor-pointer">
                            <span wire:loading.remove wire:target="importExcel">Import Data</span>
                            <span wire:loading wire:target="importExcel">Memproses...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Modal Detail Error Import Excel --}}
    @if($showErrorModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-neutral-900/50 backdrop-blur-sm p-4">
        <div class="bg-white dark:bg-slate-800 rounded-sm max-w-2xl w-full p-6 shadow-2xl border border-neutral-200 dark:border-slate-700">

            {{-- Header Modal --}}
            <div class="flex items-start justify-between border-b border-neutral-100 dark:border-slate-700/80 pb-4 mb-4">
                <div class="flex items-center gap-3">
                    <div class="p-2.5 rounded-sm bg-rose-50 text-rose-600 dark:bg-rose-950/50 dark:text-rose-400 shrink-0">
                        <x-heroicon-o-exclamation-circle class="w-6 h-6" stroke-width="2" />
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-neutral-900 dark:text-white">Import File Dibatalkan</h3>
                        <p class="text-xs text-neutral-500 dark:text-neutral-400">Ditemukan data yang tidak sesuai pada baris dan kolom berikut:</p>
                    </div>
                </div>
                <button type="button" wire:click="$set('showErrorModal', false)" class="text-neutral-400 hover:text-neutral-600 dark:hover:text-white cursor-pointer">
                    <x-heroicon-o-x-mark class="w-5 h-5" stroke-width="2" />
                </button>
            </div>

            {{-- Tabel Rincian Lokasi Error --}}
            <div class="max-h-64 overflow-y-auto border border-neutral-200 dark:border-slate-700 rounded-sm mb-5">
                <table class="w-full text-left border-collapse text-xs">
                    <thead class="bg-neutral-50/70 dark:bg-slate-900/50 text-neutral-400 uppercase tracking-wider font-semibold sticky top-0 z-10 border-b border-neutral-100 dark:border-slate-700">
                        <tr>
                            <th class="p-3 text-center w-20">Baris</th>
                            <th class="p-3">Nama Kolom</th>
                            <th class="p-3">Input Pengguna</th>
                            <th class="p-3">Keterangan Masalah</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100 dark:divide-slate-700/60 bg-white dark:bg-slate-800 text-neutral-700 dark:text-neutral-300">
                        @foreach($importErrors as $err)
                            <tr class="hover:bg-rose-50/40 dark:hover:bg-rose-950/20 transition-colors">
                                <td class="p-3 text-center font-bold text-rose-600 dark:text-rose-400 bg-rose-50/30 dark:bg-rose-950/10">
                                    Baris {{ $err['row'] }}
                                </td>
                                <td class="p-3 font-semibold text-neutral-800 dark:text-neutral-200">
                                    {{ $err['column'] }}
                                </td>
                                <td class="p-3">
                                    <code class="px-2 py-0.5 rounded-sm bg-neutral-100 dark:bg-slate-700 text-neutral-800 dark:text-neutral-200 font-mono text-[11px]">
                                        {{ $err['value'] }}
                                    </code>
                                </td>
                                <td class="p-3 text-rose-600 dark:text-rose-400 font-medium">
                                    {{ $err['messages'] }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Action Buttons --}}
            <div class="flex items-center justify-between pt-2">
                <span class="text-xs text-neutral-400">Total item bermasalah: <strong>{{ count($importErrors) }}</strong></span>
                <button type="button"
                        wire:click="$set('showErrorModal', false)"
                        class="px-4 py-2 text-xs font-semibold text-white bg-blue-900 hover:bg-blue-950 rounded-sm transition-all shadow-sm shadow-blue-900/20 cursor-pointer">
                    Perbaiki File & Coba Lagi
                </button>
            </div>
        </div>
    </div>
    @endif
</div>