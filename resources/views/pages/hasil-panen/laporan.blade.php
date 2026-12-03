<x-app-layout>
    <x-slot name="header">
        <div class="sm:flex sm:justify-between sm:items-center">
            <div>
                <h2 class="text-xl md:text-2xl font-bold text-[var(--text-primary)] leading-tight">
                    {{ __('Laporan Hasil Panen') }}
                </h2>
                <p class="text-sm text-[var(--text-secondary)] mt-0.5">Rekapitulasi bulanan hasil panen TBS siap cetak.</p>
            </div>
            <div class="mt-3 sm:mt-0">
                <a href="{{ route('hasil-panen.index') }}" class="btn bg-[var(--card-bg)] border-[var(--card-border)] hover:border-sawit-400 text-[var(--text-primary)]">
                    ⬅ Data Hasil Panen
                </a>
            </div>
        </div>
    </x-slot>

    <div class="px-4 sm:px-6 lg:px-8 py-6 w-full max-w-9xl mx-auto space-y-5">

        <div class="no-print print:hidden">
            <x-petugas.pemilik-switcher />
        </div>

        <!-- Form Filter Laporan -->
        <div class="bg-[var(--card-bg)] shadow-xs rounded-xl border border-[var(--card-border)] p-5 no-print print:hidden">
            <form action="{{ route('hasil-panen.laporan') }}" method="GET" class="flex flex-wrap items-end gap-4">
                <div class="w-full sm:w-48">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[var(--text-secondary)] mb-1.5">Bulan</label>
                    <select name="bulan" class="form-select w-full">
                        @foreach(range(1, 12) as $m)
                            <option value="{{ sprintf('%02d', $m) }}" {{ $bulan == sprintf('%02d', $m) ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="w-full sm:w-32">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[var(--text-secondary)] mb-1.5">Tahun</label>
                    <input type="number" name="tahun" value="{{ $tahun }}" class="form-input w-full">
                </div>
                <div>
                    <button type="submit" class="btn bg-sawit-600 hover:bg-sawit-700 text-white">
                        Tampilkan
                    </button>
                </div>
                <div class="sm:ml-auto">
                    <button type="button" onclick="window.print()" class="btn text-white hover:opacity-90" style="background-color: var(--role-sidebar-bg);">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                        </svg>
                        Cetak Laporan
                    </button>
                </div>
            </form>
        </div>

        <!-- Grafik Ringkasan Laporan Bulanan -->
        @if(($chartTanggalData ?? collect())->isNotEmpty())
        <x-panen-charts-grid
            idPrefix="laporanPanen"
            trendTitle="Grafik Harian Panen Periode Ini"
            trendSubtitle="Total berat TBS (Kg) per tanggal panen"
            trendType="line"
            :trendLabels="$chartTanggalLabels ?? []"
            :trendData="$chartTanggalData ?? []"
            groupTitle="Kontribusi per Kebun / Blok"
            groupSubtitle="Proporsi hasil panen pada bulan terpilih"
            groupType="doughnut"
            :groupLabels="$chartBlokLabels ?? []"
            :groupData="$chartBlokData ?? []"
        />
        @endif

        <!-- Area Laporan -->
        <div class="bg-[var(--card-bg)] shadow-xs rounded-xl border border-[var(--card-border)] p-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-5 mb-6 border-b border-[var(--card-border)]">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo SIMONSA" class="w-10 h-10 object-contain" />
                    <div>
                        <h3 class="text-lg md:text-xl font-bold text-[var(--text-primary)]">Laporan Hasil Panen Kelapa Sawit (SIMONSA)</h3>
                        <p class="text-sm text-[var(--text-secondary)]">
                            Periode: {{ \Carbon\Carbon::create()->month((int)$bulan)->translatedFormat('F') }} {{ $tahun }}
                            @if(!empty($activePemilik))
                                &bull; Pemilik Kebun: <strong class="text-[var(--text-primary)]">{{ $activePemilik->nama }}</strong>
                            @endif
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-4 text-sm">
                    <div class="px-3 py-2 rounded-lg bg-[#F3F5F2] dark:bg-white/5 border border-[var(--card-border)]">
                        <span class="text-xs text-[var(--text-secondary)] block">Jumlah Catatan</span>
                        <span class="font-bold text-[var(--text-primary)]">{{ $laporans->count() }}</span>
                    </div>
                    <div class="px-3 py-2 rounded-lg bg-[var(--role-badge-bg)] dark:bg-sawit-500/20 border border-[var(--card-border)]">
                        <span class="text-xs text-[var(--role-badge-text)] dark:text-sawit-300 block">Total Berat TBS</span>
                        <span class="font-bold text-[var(--role-badge-text)] dark:text-sawit-200">{{ number_format($totalBerat, 0, ',', '.') }} Kg</span>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-[var(--text-secondary)] border-collapse border border-[var(--card-border)]">
                    <thead class="text-xs text-[var(--text-primary)] uppercase bg-[#F3F5F2] dark:bg-white/5">
                        <tr>
                            <th class="px-4 py-3 border border-[var(--card-border)] w-12 text-center">No</th>
                            <th class="px-4 py-3 border border-[var(--card-border)]">Tanggal</th>
                            <th class="px-4 py-3 border border-[var(--card-border)]">Kebun / Blok</th>
                            <th class="px-4 py-3 border border-[var(--card-border)]">Petugas</th>
                            <th class="px-4 py-3 border border-[var(--card-border)] text-right">Berat (Kg)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($laporans as $index => $item)
                            <tr class="bg-[var(--card-bg)] hover:bg-[#F3F5F2]/60 dark:hover:bg-white/5">
                                <td class="px-4 py-3 border border-[var(--card-border)] text-center">{{ $index + 1 }}</td>
                                <td class="px-4 py-3 border border-[var(--card-border)] whitespace-nowrap text-[var(--text-primary)]">{{ \Carbon\Carbon::parse($item->tanggal_panen)->format('d/m/Y') }}</td>
                                <td class="px-4 py-3 border border-[var(--card-border)] font-medium text-[var(--text-primary)]">{{ $item->blok->kebun->nama_kebun ?? '-' }} / {{ $item->blok->kode_blok ?? '-' }}</td>
                                <td class="px-4 py-3 border border-[var(--card-border)]">{{ $item->petugas->nama ?? '-' }}</td>
                                <td class="px-4 py-3 border border-[var(--card-border)] text-right font-semibold text-sawit-700 dark:text-sawit-300">{{ number_format($item->berat_tbs_kg, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center border border-[var(--card-border)] text-[var(--text-secondary)]">Tidak ada data panen pada periode ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="bg-[#F3F5F2] dark:bg-white/5 font-bold text-[var(--text-primary)]">
                            <td colspan="4" class="px-4 py-3.5 text-right border border-[var(--card-border)]">Total Keseluruhan</td>
                            <td class="px-4 py-3.5 text-right text-sawit-700 dark:text-sawit-300 border border-[var(--card-border)]">{{ number_format($totalBerat, 0, ',', '.') }} Kg</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <!-- CSS Khusus untuk Print -->
    <style>
        @media print {
            #sidebar, nav, header, .no-print { display: none !important; }
            body { background: white !important; color: #111827 !important; }
            main { margin: 0 !important; padding: 0 !important; }
        }
    </style>
</x-app-layout>
