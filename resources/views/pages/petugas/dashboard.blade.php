<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-lg md:text-xl font-bold text-[var(--text-primary)] leading-tight">
                {{ __('Dashboard Petugas Kebun') }}
            </h2>
            <span class="text-xs text-[var(--text-secondary)]">SIMONSA &bull; Pencatatan Lapangan</span>
        </div>
    </x-slot>

    <div class="px-4 sm:px-6 lg:px-8 py-6 w-full max-w-9xl mx-auto space-y-7">

        {{-- ===== BANNER ===== --}}
        <x-dashboard.welcome-banner subtitle="Catat hasil panen TBS harian secara akurat sesuai kebun yang Anda kelola.">
            <x-slot name="actions">
                <a href="{{ route('kebun.index') }}" class="btn bg-white/12 hover:bg-white/22 text-white border border-white/20 backdrop-blur-sm">
                    Data Kebun
                </a>
                <a href="{{ route('hasil-panen.index') }}" class="btn bg-white/12 hover:bg-white/22 text-white border border-white/20 backdrop-blur-sm">
                    Semua Catatan
                </a>
                <a href="{{ route('hasil-panen.create') }}" class="btn bg-sawit-600 hover:bg-sawit-700 text-white shadow-sm">
                    + Catat Panen Baru
                </a>
            </x-slot>
        </x-dashboard.welcome-banner>

        {{-- ===== QUICK ACTIONS ===== --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
            @php
            $quickActions = [
                ['href' => route('hasil-panen.create'), 'label' => 'Catat Panen Baru', 'sub' => 'Input hasil panen TBS',  'color' => '#3A6B4C', 'bgLight' => '#E1EDE6', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 4v16m8-8H4"/>'],
                ['href' => route('hasil-panen.index'),  'label' => 'Semua Catatan',    'sub' => 'Riwayat input saya',     'color' => '#356F78', 'bgLight' => '#DFECEE', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>'],
                ['href' => route('kebun.index'),        'label' => 'Data Kebun',       'sub' => 'Penempatan & blok',      'color' => '#C88228', 'bgLight' => '#F7EBD9', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>'],
            ];
            @endphp
            @foreach($quickActions as $qa)
            <a href="{{ $qa['href'] }}"
               class="group relative overflow-hidden bg-[var(--card-bg)] border border-[var(--card-border)] rounded-xl p-4 flex items-center gap-3 shadow-xs hover:shadow-md transition-all duration-200 hover:-translate-y-0.5">
                <div class="absolute left-0 top-0 bottom-0 w-1 rounded-l-xl" style="background:{{ $qa['color'] }};"></div>
                <div class="w-10 h-10 rounded-lg flex items-center justify-center shrink-0 ml-1" style="background:{{ $qa['bgLight'] }}; color:{{ $qa['color'] }};">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $qa['icon'] !!}</svg>
                </div>
                <div class="min-w-0">
                    <div class="text-sm font-semibold text-[var(--text-primary)] truncate">{{ $qa['label'] }}</div>
                    <div class="text-[11px] text-[var(--text-secondary)] truncate">{{ $qa['sub'] }}</div>
                </div>
                <svg class="w-4 h-4 text-[var(--text-secondary)] ml-auto shrink-0 opacity-0 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
            @endforeach
        </div>

        {{-- ===== STATUS PENEMPATAN KEBUN PETUGAS ===== --}}
        @if(($approvedPemiliks ?? collect())->isEmpty())
            <div class="bg-[#F7EBD9]/75 dark:bg-amber-600/12 border border-[#C88228]/35 rounded-xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-xs">
                <div>
                    <h3 class="text-sm font-bold text-[#9A5F14] dark:text-amber-300">
                        @if(($pengajuanMenunggu ?? collect())->isNotEmpty())
                            Menunggu Persetujuan Pemilik Kebun ({{ $pengajuanMenunggu->count() }} pengajuan)
                        @else
                            Anda Belum Terhubung dengan Pemilik Kebun
                        @endif
                    </h3>
                    <p class="text-xs text-[var(--text-secondary)] mt-1">
                        @if(($pengajuanMenunggu ?? collect())->isNotEmpty())
                            Pengajuan bekerja Anda sedang menunggu konfirmasi dari pemilik kebun. Anda dapat mulai menginput hasil panen setelah pengajuan diterima.
                        @else
                            Silakan buka menu <strong>Data Kebun</strong> untuk memilih pemilik kebun tempat Anda bekerja agar dapat menginput data hasil panen.
                        @endif
                    </p>
                </div>
                <a href="{{ route('kebun.index') }}" class="btn btn-sm bg-sawit-600 hover:bg-sawit-700 text-white shrink-0">
                    Buka Data Kebun &rarr;
                </a>
            </div>
        @else
            <x-petugas.pemilik-switcher />

            @if(($kebunDikelola ?? collect())->isNotEmpty())
                <div class="bg-[var(--card-bg)] shadow-xs rounded-xl px-4 py-3 border border-[var(--card-border)] flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-sm">
                    <div class="text-[var(--text-secondary)] flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-sawit-600 shrink-0"></span>
                        <span>
                            <span class="font-semibold text-sawit-700 dark:text-sawit-300">Kebun Aktif:</span>
                            <span class="ml-1 text-[var(--text-primary)]">
                                {{ $kebunDikelola->map(fn($k) => $k->nama_kebun . ' (' . ($k->pemilik->nama ?? '-') . ')')->implode(', ') }}
                            </span>
                        </span>
                    </div>
                    <a href="{{ route('kebun.index') }}" class="text-xs font-semibold text-sawit-700 dark:text-sawit-300 hover:underline shrink-0">
                        Kelola Penempatan &rarr;
                    </a>
                </div>
            @endif
        @endif

        {{-- ===== RINGKASAN PETUGAS ===== --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="relative overflow-hidden bg-[var(--card-bg)] rounded-xl p-5 border border-[var(--card-border)] shadow-xs hover:shadow-md transition-shadow duration-200">
                <div class="absolute -top-3 -right-3 w-20 h-20 rounded-full opacity-[0.07]" style="background:#3A6B4C;"></div>
                <div class="flex items-start justify-between mb-4">
                    <div class="w-11 h-11 rounded-xl flex items-center justify-center" style="background:#E1EDE6; color:#285238;">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3" />
                        </svg>
                    </div>
                    <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full" style="background:#E1EDE6; color:#285238;">TBS</span>
                </div>
                <p class="text-3xl font-black text-[var(--text-primary)]">{{ number_format($totalPanenSaya, 0, ',', '.') }}</p>
                <h3 class="text-xs font-semibold uppercase tracking-wider text-[var(--text-secondary)] mt-1">Total TBS Saya (Kg)</h3>
                <p class="text-[11px] text-[var(--text-secondary)] mt-0.5">Akumulasi berat TBS yang Anda catat</p>
                <div class="mt-3 h-1 rounded-full" style="background:#E1EDE6;">
                    <div class="h-full rounded-full" style="background:#3A6B4C; width:100%;"></div>
                </div>
            </div>

            <div class="relative overflow-hidden bg-[var(--card-bg)] rounded-xl p-5 border border-[var(--card-border)] shadow-xs hover:shadow-md transition-shadow duration-200">
                <div class="absolute -top-3 -right-3 w-20 h-20 rounded-full opacity-[0.07]" style="background:#356F78;"></div>
                <div class="flex items-start justify-between mb-4">
                    <div class="w-11 h-11 rounded-xl flex items-center justify-center" style="background:#DFECEE; color:#224E55;">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                    <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full" style="background:#DFECEE; color:#224E55;">Transaksi</span>
                </div>
                <p class="text-3xl font-black text-[var(--text-primary)]">{{ $totalCatatanSaya }}</p>
                <h3 class="text-xs font-semibold uppercase tracking-wider text-[var(--text-secondary)] mt-1">Total Catatan Saya</h3>
                <p class="text-[11px] text-[var(--text-secondary)] mt-0.5">Jumlah transaksi pencatatan panen</p>
                <div class="mt-3 h-1 rounded-full" style="background:#DFECEE;">
                    <div class="h-full rounded-full" style="background:#356F78; width:100%;"></div>
                </div>
            </div>
        </div>

        {{-- ===== GRAFIK HASIL PANEN PETUGAS ===== --}}
        <x-panen-charts-grid
            idPrefix="petugasDash"
            trendTitle="Grafik Input Panen Saya (6 Bulan Terakhir)"
            trendSubtitle="Total berat TBS (Kg) yang Anda catat per bulan"
            trendType="bar"
            :trendLabels="$labels ?? []"
            :trendData="$dataPanen ?? []"
            groupTitle="Distribusi Panen per Kebun / Blok"
            groupSubtitle="Proporsi berat panen yang telah Anda input"
            groupType="doughnut"
            :groupLabels="$blokChartLabels ?? []"
            :groupData="$blokChartData ?? []"
        />

        {{-- ===== 5 CATATAN TERAKHIR ===== --}}
        <div class="bg-[var(--card-bg)] shadow-xs rounded-xl border border-[var(--card-border)] overflow-hidden">
            <header class="px-5 py-4 border-b border-[var(--card-border)] flex flex-wrap justify-between items-center gap-3 bg-gradient-to-r from-[var(--card-bg)] to-[#E1EDE6]/25">
                <div>
                    <h3 class="text-base font-bold text-[var(--text-primary)]">5 Catatan Terakhir Saya</h3>
                    <p class="text-xs text-[var(--text-secondary)] mt-0.5">Riwayat input hasil panen terbaru</p>
                </div>
                <a href="{{ route('hasil-panen.create') }}" class="btn btn-sm bg-sawit-600 hover:bg-sawit-700 text-white">
                    + Catat Panen Baru
                </a>
            </header>

            <div class="overflow-x-auto">
                <table class="table-auto w-full text-sm text-left text-[var(--text-secondary)]">
                    <thead class="text-xs uppercase text-[var(--text-secondary)] bg-[#F3F5F2] dark:bg-white/5 border-b border-[var(--card-border)]">
                        <tr>
                            <th class="px-5 py-3 font-bold">Tanggal</th>
                            <th class="px-5 py-3 font-bold">Kebun / Blok</th>
                            <th class="px-5 py-3 font-bold text-right">Berat (Kg)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--card-border)]">
                        @forelse($catatanTerakhir as $catatan)
                            <tr class="hover:bg-[#F3F5F2]/70 dark:hover:bg-white/5 transition-colors duration-100">
                                <td class="px-5 py-3.5 whitespace-nowrap text-[var(--text-primary)]">
                                    {{ \Carbon\Carbon::parse($catatan->tanggal_panen)->format('d M Y') }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="font-semibold text-[var(--text-primary)]">{{ $catatan->blok->kebun->nama_kebun ?? '-' }}</div>
                                    <div class="text-xs text-[var(--text-secondary)]">Blok {{ $catatan->blok->kode_blok ?? '-' }}</div>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-[var(--role-badge-bg)] text-[var(--role-badge-text)] dark:bg-sawit-500/20 dark:text-sawit-200">
                                        {{ number_format($catatan->berat_tbs_kg, 0, ',', '.') }} Kg
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-5 py-10 text-center">
                                    <div class="flex flex-col items-center gap-2 text-[var(--text-secondary)]">
                                        <svg class="w-10 h-10 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                        </svg>
                                        <span class="text-sm">Belum ada catatan panen.</span>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>
