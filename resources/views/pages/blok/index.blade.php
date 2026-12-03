<x-app-layout>
    <x-slot name="header">
        <div class="sm:flex sm:justify-between sm:items-center">
            <div>
                <h2 class="text-xl md:text-2xl font-bold text-[var(--text-primary)] leading-tight">
                    {{ __('Data Blok Kebun') }}
                </h2>
                <p class="text-sm text-[var(--text-secondary)] mt-0.5">
                    @if(auth()->user()->role === 'petugas')
                        Daftar blok pada kebun yang telah disetujui pemilik untuk Anda kelola.
                    @else
                        Daftar blok lahan beserta kode blok dan luas hektare masing-masing kebun.
                    @endif
                </p>
            </div>
            @if(!$isAdmin)
            <div class="mt-3 sm:mt-0">
                <a href="{{ route('blok.create') }}" class="btn bg-sawit-600 hover:bg-sawit-700 text-white">
                    + Tambah Blok
                </a>
            </div>
            @endif
        </div>
    </x-slot>

    <div class="px-4 sm:px-6 lg:px-8 py-6 w-full max-w-9xl mx-auto space-y-5">

        <x-petugas.pemilik-switcher />

        @if (session('success'))
            <div x-data="{ show: true }" x-show="show" class="flex items-center justify-between gap-3 px-4 py-3 rounded-xl bg-[#E1EDE6] dark:bg-[#3A6B4C]/20 border border-[#3A6B4C]/30 text-[#285238] dark:text-[#9bc2aa] text-sm">
                <span>{{ session('success') }}</span>
                <button type="button" @click="show = false" class="hover:opacity-75">&times;</button>
            </div>
        @endif

        <div class="bg-[var(--card-bg)] shadow-xs rounded-xl border border-[var(--card-border)]">
            <header class="px-5 py-4 border-b border-[var(--card-border)] flex items-center justify-between">
                <h3 class="text-base font-semibold text-[var(--text-primary)]">Daftar Blok</h3>
                <span class="text-xs font-medium text-[var(--text-secondary)]">Total: {{ $bloks->count() }} Blok</span>
            </header>

            <div class="p-3">
                <div class="overflow-x-auto">
                    <table class="table-auto w-full text-sm text-left text-[var(--text-secondary)]">
                        <thead class="text-xs uppercase text-[var(--text-secondary)] bg-[#F3F5F2] dark:bg-white/5">
                            <tr>
                                <th class="px-5 py-3 font-semibold">Nama Kebun</th>
                                <th class="px-5 py-3 font-semibold">Kode Blok</th>
                                <th class="px-5 py-3 font-semibold">Nama Blok</th>
                                <th class="px-5 py-3 font-semibold text-right">Luas (Ha)</th>
                                @if(!$isAdmin)
                                <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[var(--card-border)]">
                            @forelse ($bloks as $blok)
                                <tr class="hover:bg-[#F3F5F2]/60 dark:hover:bg-white/5">
                                    <td class="px-5 py-3.5 font-medium text-[var(--text-primary)]">{{ $blok->kebun->nama_kebun ?? '-' }}</td>
                                    <td class="px-5 py-3.5">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-bold bg-[var(--role-badge-bg)] text-[var(--role-badge-text)] dark:bg-sawit-500/20 dark:text-sawit-200 font-mono">
                                            {{ $blok->kode_blok }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 text-[var(--text-primary)]">{{ $blok->nama_blok ?? '-' }}</td>
                                    <td class="px-5 py-3.5 text-right font-medium text-[var(--text-primary)]">
                                        {{ $blok->luas_hektare !== null ? number_format($blok->luas_hektare, 2, ',', '.') . ' Ha' : '-' }}
                                    </td>
                                    @if(!$isAdmin)
                                    <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-2">
                                            <a href="{{ route('blok.edit', $blok->id_blok) }}" class="btn btn-sm bg-[var(--role-badge-bg)] text-[var(--role-badge-text)] dark:bg-sawit-500/20 dark:text-sawit-200 border-[var(--card-border)]">
                                                Edit
                                            </a>
                                            <form action="{{ route('blok.destroy', $blok->id_blok) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin hapus data ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm bg-red-600/10 hover:bg-red-600/20 text-red-700 dark:text-red-400 border-red-500/20">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $isAdmin ? 4 : 5 }}" class="px-5 py-8 text-center text-[var(--text-secondary)]">Belum ada data blok.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
