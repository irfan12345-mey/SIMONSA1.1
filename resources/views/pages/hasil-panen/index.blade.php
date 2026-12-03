<x-app-layout>
    <x-slot name="header">
        <div class="sm:flex sm:justify-between sm:items-center">
            <div>
                <h2 class="text-xl md:text-2xl font-bold text-[var(--text-primary)] leading-tight">
                    {{ __('Data Hasil Panen') }}
                </h2>
                <p class="text-sm text-[var(--text-secondary)] mt-0.5">Pantau, cari, dan filter catatan panen tandan buah segar (TBS).</p>
            </div>
            <div class="mt-3 sm:mt-0 flex flex-wrap gap-2">
                <a href="{{ route('hasil-panen.laporan') }}" class="btn bg-[var(--card-bg)] border-[var(--card-border)] hover:border-sawit-400 text-[var(--text-primary)]">
                    <svg class="w-4 h-4 mr-1.5 text-[var(--text-secondary)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Lihat Laporan
                </a>

                @if(auth()->user()->role === 'petugas')
                <a href="{{ route('hasil-panen.create') }}" class="btn bg-sawit-600 hover:bg-sawit-700 text-white">
                    + Catat Hasil Panen
                </a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="px-4 sm:px-6 lg:px-8 py-6 w-full max-w-9xl mx-auto space-y-5">

        @if (session('success'))
            <div x-data="{ show: true }" x-show="show" class="flex items-center justify-between gap-3 px-4 py-3 rounded-xl bg-[#E1EDE6] dark:bg-[#3A6B4C]/20 border border-[#3A6B4C]/30 text-[#285238] dark:text-[#9bc2aa] text-sm">
                <span>{{ session('success') }}</span>
                <button type="button" @click="show = false" class="hover:opacity-75">&times;</button>
            </div>
        @endif

        @if (session('error'))
            <div x-data="{ show: true }" x-show="show" class="flex items-center justify-between gap-3 px-4 py-3 rounded-xl bg-red-600/12 border border-red-500/30 text-red-700 dark:text-red-300 text-sm">
                <span>{{ session('error') }}</span>
                <button type="button" @click="show = false" class="hover:opacity-75">&times;</button>
            </div>
        @endif

        <x-petugas.pemilik-switcher />

        <!-- Area Filter & Pencarian (T-04) -->
        <div class="bg-[var(--card-bg)] shadow-xs rounded-xl border border-[var(--card-border)] p-5">
            <form action="/hasil-panen" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 items-end gap-4">
                <div class="lg:col-span-5">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[var(--text-secondary)] mb-1.5">Cari Kebun / Blok</label>
                    <input type="text" name="search" class="form-input w-full" placeholder="Ketik nama kebun atau kode blok..." value="{{ request('search') }}">
                </div>
                <div class="lg:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[var(--text-secondary)] mb-1.5">Dari Tanggal</label>
                    <input type="date" name="dari_tanggal" class="form-input w-full" value="{{ request('dari_tanggal') }}">
                </div>
                <div class="lg:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[var(--text-secondary)] mb-1.5">Sampai Tanggal</label>
                    <input type="date" name="sampai_tanggal" class="form-input w-full" value="{{ request('sampai_tanggal') }}">
                </div>
                <div class="lg:col-span-3 flex gap-2">
                    <button type="submit" class="btn bg-sawit-600 hover:bg-sawit-700 text-white flex-1">
                        Terapkan Filter
                    </button>
                    <a href="{{ route('hasil-panen.index') }}" class="btn bg-[var(--card-bg)] border-[var(--card-border)] hover:border-sawit-400 text-[var(--text-primary)]">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Grafik Ringkasan Data Hasil Panen -->
        <x-panen-charts-grid
            idPrefix="hasilPanenIndex"
            trendTitle="Grafik Tren Hasil Panen"
            trendSubtitle="Akumulasi berat TBS (Kg) per tanggal berdasarkan filter aktif"
            trendType="bar"
            :trendLabels="$chartTanggalLabels ?? []"
            :trendData="$chartTanggalData ?? []"
            groupTitle="Total Panen per Kebun / Blok"
            groupSubtitle="Perbandingan blok berdasarkan data yang ditampilkan"
            groupType="doughnut"
            :groupLabels="$chartBlokLabels ?? []"
            :groupData="$chartBlokData ?? []"
        />

        <!-- Tabel Data -->
        <div class="bg-[var(--card-bg)] shadow-xs rounded-xl border border-[var(--card-border)]">
            <header class="px-5 py-4 border-b border-[var(--card-border)] flex items-center justify-between">
                <h3 class="text-base font-semibold text-[var(--text-primary)]">Daftar Catatan Panen</h3>
                <span class="text-xs font-medium text-[var(--text-secondary)]">Menampilkan {{ $hasilPanens->count() }} catatan</span>
            </header>

            <div class="p-3">
                <div class="overflow-x-auto">
                    <table class="table-auto w-full text-sm text-left text-[var(--text-secondary)]">
                        <thead class="text-xs uppercase text-[var(--text-secondary)] bg-[#F3F5F2] dark:bg-white/5">
                            <tr>
                                <th class="px-5 py-3 font-semibold">Tanggal</th>
                                <th class="px-5 py-3 font-semibold">Kebun / Blok</th>
                                <th class="px-5 py-3 font-semibold text-right">Berat TBS (Kg)</th>
                                <th class="px-5 py-3 font-semibold">Petugas</th>
                                <th class="px-5 py-3 font-semibold">Keterangan</th>
                                @if(auth()->user()->role === 'petugas')
                                <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[var(--card-border)]">
                            @forelse ($hasilPanens as $item)
                                <tr class="hover:bg-[#F3F5F2]/60 dark:hover:bg-white/5">
                                    <td class="px-5 py-3.5 whitespace-nowrap text-[var(--text-primary)]">{{ \Carbon\Carbon::parse($item->tanggal_panen)->format('d M Y') }}</td>
                                    <td class="px-5 py-3.5 font-medium text-[var(--text-primary)]">
                                        {{ $item->blok->kebun->nama_kebun ?? '-' }} / {{ $item->blok->kode_blok ?? '-' }}
                                        @if($item->blok?->kebun?->pemilik)
                                            <span class="block text-xs font-normal text-[var(--text-secondary)]">Pemilik: {{ $item->blok->kebun->pemilik->nama }}</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3.5 text-right">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-[var(--role-badge-bg)] text-[var(--role-badge-text)] dark:bg-sawit-500/20 dark:text-sawit-200">
                                            {{ number_format($item->berat_tbs_kg, 0, ',', '.') }} Kg
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 text-[var(--text-primary)]">{{ $item->petugas->nama ?? '-' }}</td>
                                    <td class="px-5 py-3.5">{{ $item->keterangan ?? '-' }}</td>

                                    @if(auth()->user()->role === 'petugas')
                                    <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-2">
                                            <a href="{{ route('hasil-panen.edit', $item->id_hasil) }}" class="btn btn-sm bg-[var(--role-badge-bg)] text-[var(--role-badge-text)] dark:bg-sawit-500/20 dark:text-sawit-200 border-[var(--card-border)]">
                                                Edit
                                            </a>
                                            <form action="{{ route('hasil-panen.destroy', $item->id_hasil) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin hapus data ini?')">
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
                                    <td colspan="{{ auth()->user()->role === 'petugas' ? 6 : 5 }}" class="px-5 py-8 text-center text-[var(--text-secondary)]">Tidak ada data yang cocok dengan pencarian Anda.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
