<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-lg md:text-xl font-bold text-[var(--text-primary)] leading-tight">
                {{ __('Dashboard Pemilik Kebun') }}
            </h2>
            <span class="text-xs text-[var(--text-secondary)]">SIMONSA &bull; Monitoring Kebun</span>
        </div>
    </x-slot>

    <div class="px-4 sm:px-6 lg:px-8 py-6 w-full max-w-9xl mx-auto space-y-7">

        {{-- ===== BANNER ===== --}}
        <x-dashboard.welcome-banner subtitle="Pantau produktivitas panen TBS, performa blok kebun, dan verifikasi petugas panen Anda.">
            <x-slot name="actions">
                <a href="{{ route('kebun.index') }}" class="btn bg-white/12 hover:bg-white/22 text-white border border-white/20 backdrop-blur-sm">
                    Data Kebun
                </a>
                <a href="{{ route('pemilik.petugas.index') }}" class="btn bg-white/12 hover:bg-white/22 text-white border border-white/20 backdrop-blur-sm">
                    Petugas Kebun
                </a>
                <a href="{{ route('hasil-panen.laporan') }}" class="btn bg-sawit-600 hover:bg-sawit-700 text-white shadow-sm">
                    Lihat Laporan
                </a>
            </x-slot>
        </x-dashboard.welcome-banner>

        {{-- ===== PENGAJUAN PETUGAS PENDING ===== --}}
        @if(($pendingPetugas ?? collect())->isNotEmpty())
        <div class="bg-[#F7EBD9]/80 dark:bg-sawit-500/12 border border-sawit-500/40 rounded-xl p-5 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-sawit-600/15 text-[#9A5F14] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-[#9A5F14] dark:text-sawit-300">
                            {{ $pendingPetugas->count() }} Pengajuan Petugas Panen Menunggu Persetujuan Anda
                        </h3>
                        <p class="text-xs text-[var(--text-secondary)] mt-0.5">Terima pekerja yang benar bekerja di kebun Anda agar mereka dapat menginput data panen.</p>
                    </div>
                </div>
                <a href="{{ route('pemilik.petugas.index') }}" class="btn btn-sm bg-sawit-600 hover:bg-sawit-700 text-white shrink-0">
                    Kelola Semua Petugas &rarr;
                </a>
            </div>
            <div class="divide-y divide-sawit-500/20">
                @foreach($pendingPetugas->take(3) as $req)
                    <div class="py-2.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-sm">
                        <div>
                            <span class="font-semibold text-[var(--text-primary)]">{{ $req->petugas->nama ?? '-' }}</span>
                            <span class="text-xs text-[var(--text-secondary)]">({{ '@' . ($req->petugas->username ?? '-') }})</span>
                            <span class="text-xs text-[var(--text-secondary)] ml-2">&bull; Target: {{ $req->kebun->nama_kebun ?? 'Semua Kebun Anda' }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <form action="{{ route('pemilik.petugas.approve', $req->id_petugas_kebun) }}" method="POST" class="inline-block">
                                @csrf
                                @method('PATCH')
                                @if($req->id_kebun)
                                    <input type="hidden" name="id_kebun" value="{{ $req->id_kebun }}">
                                @endif
                                <button type="submit" class="btn btn-sm bg-sawit-600 hover:bg-sawit-700 text-white">Terima</button>
                            </form>
                            <form action="{{ route('pemilik.petugas.reject', $req->id_petugas_kebun) }}" method="POST" class="inline-block">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm bg-red-600/10 hover:bg-red-600/20 text-red-700 dark:text-red-300">Tolak</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- ===== STAT CARDS ===== --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div class="relative overflow-hidden bg-[var(--card-bg)] rounded-xl p-5 border border-[var(--card-border)] shadow-xs hover:shadow-md transition-shadow duration-200">
                <div class="absolute -top-3 -right-3 w-20 h-20 rounded-full opacity-[0.07]" style="background:#C88228;"></div>
                <div class="flex items-start justify-between mb-4">
                    <div class="w-11 h-11 rounded-xl flex items-center justify-center" style="background:#F7EBD9; color:#9A5F14;">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3" />
                        </svg>
                    </div>
                    <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full" style="background:#F7EBD9; color:#9A5F14;">TBS</span>
                </div>
                <p class="text-3xl font-black text-sawit-700 dark:text-sawit-300">{{ number_format($totalPanen, 0, ',', '.') }}</p>
                <h3 class="text-xs font-semibold uppercase tracking-wider text-[var(--text-secondary)] mt-1">Total Panen (Kg)</h3>
                <p class="text-[11px] text-[var(--text-secondary)] mt-0.5">Akumulasi TBS seluruh kebun Anda</p>
                <div class="mt-3 h-1 rounded-full" style="background:#F7EBD9;">
                    <div class="h-full rounded-full" style="background:#C88228; width:100%;"></div>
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
                    <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full" style="background:#DFECEE; color:#224E55;">Catatan</span>
                </div>
                <p class="text-3xl font-black text-[var(--text-primary)]">{{ $totalCatatan }}</p>
                <h3 class="text-xs font-semibold uppercase tracking-wider text-[var(--text-secondary)] mt-1">Total Catatan</h3>
                <p class="text-[11px] text-[var(--text-secondary)] mt-0.5">Laporan panen tercatat</p>
                <div class="mt-3 h-1 rounded-full" style="background:#DFECEE;">
                    <div class="h-full rounded-full" style="background:#356F78; width:100%;"></div>
                </div>
            </div>

            <div class="relative overflow-hidden bg-[var(--card-bg)] rounded-xl p-5 border border-[var(--card-border)] shadow-xs hover:shadow-md transition-shadow duration-200">
                <div class="absolute -top-3 -right-3 w-20 h-20 rounded-full opacity-[0.07]" style="background:#3A6B4C;"></div>
                <div class="flex items-start justify-between mb-4">
                    <div class="w-11 h-11 rounded-xl flex items-center justify-center" style="background:#E1EDE6; color:#285238;">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                        </svg>
                    </div>
                    <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full" style="background:#E1EDE6; color:#285238;">Blok</span>
                </div>
                <p class="text-3xl font-black text-[var(--text-primary)]">{{ $totalBlok }}</p>
                <h3 class="text-xs font-semibold uppercase tracking-wider text-[var(--text-secondary)] mt-1">Total Blok</h3>
                <p class="text-[11px] text-[var(--text-secondary)] mt-0.5">Blok produktif milik Anda</p>
                <div class="mt-3 h-1 rounded-full" style="background:#E1EDE6;">
                    <div class="h-full rounded-full" style="background:#3A6B4C; width:100%;"></div>
                </div>
            </div>
        </div>

        {{-- ===== GRAFIK PRODUKTIVITAS & DISTRIBUSI ===== --}}
        <div class="grid grid-cols-12 gap-6">
            <div class="col-span-full xl:col-span-8 bg-[var(--card-bg)] shadow-xs rounded-xl border border-[var(--card-border)] overflow-hidden">
                <header class="px-5 py-4 border-b border-[var(--card-border)] flex items-center justify-between bg-gradient-to-r from-[var(--card-bg)] to-[#F7EBD9]/30">
                    <div>
                        <h3 class="text-base font-bold text-[var(--text-primary)]">Grafik Produktivitas Panen (6 Bulan Terakhir)</h3>
                        <p class="text-xs text-[var(--text-secondary)] mt-0.5">Tren berat panen TBS dalam kilogram per bulan</p>
                    </div>
                </header>
                <div class="p-5">
                    <div class="h-80 w-full">
                        <canvas id="produktivitasChart"
                                data-labels="{{ json_encode($labels) }}"
                                data-panen="{{ json_encode($dataPanen) }}">
                        </canvas>
                    </div>
                </div>
            </div>

            <div class="col-span-full xl:col-span-4 bg-[var(--card-bg)] shadow-xs rounded-xl border border-[var(--card-border)] overflow-hidden flex flex-col">
                <header class="px-5 py-4 border-b border-[var(--card-border)] bg-gradient-to-r from-[var(--card-bg)] to-[#E1EDE6]/25">
                    <h3 class="text-base font-bold text-[var(--text-primary)]">Distribusi Panen per Kebun</h3>
                    <p class="text-xs text-[var(--text-secondary)] mt-0.5">Kontribusi total hasil panen tiap kebun</p>
                </header>
                <div class="p-5 flex-1 flex flex-col justify-center">
                    @if(($kebunChartData ?? collect())->isNotEmpty())
                        <div class="h-72 w-full">
                            <canvas id="pemilikKebunChart"
                                    data-labels="{{ json_encode($kebunChartLabels ?? []) }}"
                                    data-panen="{{ json_encode($kebunChartData ?? []) }}">
                            </canvas>
                        </div>
                    @else
                        <div class="h-64 flex flex-col items-center justify-center gap-2 text-sm text-[var(--text-secondary)] border-2 border-dashed border-[var(--card-border)] rounded-xl">
                            <svg class="w-8 h-8 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/>
                            </svg>
                            <span>Belum ada data panen per kebun.</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- ===== GRAFIK BATANG PERBANDINGAN ANTAR BLOK ===== --}}
        @if(($blokChartData ?? collect())->isNotEmpty())
        <div class="bg-[var(--card-bg)] shadow-xs rounded-xl border border-[var(--card-border)] overflow-hidden">
            <header class="px-5 py-4 border-b border-[var(--card-border)] bg-gradient-to-r from-[var(--card-bg)] to-[#F7EBD9]/25">
                <h3 class="text-base font-bold text-[var(--text-primary)]">Grafik Perbandingan Hasil Panen per Blok</h3>
                <p class="text-xs text-[var(--text-secondary)] mt-0.5">Visualisasi blok dengan produktivitas tertinggi (Kg)</p>
            </header>
            <div class="p-5">
                <div class="h-64 w-full">
                    <canvas id="pemilikBlokChart"
                            data-labels="{{ json_encode($blokChartLabels ?? []) }}"
                            data-panen="{{ json_encode($blokChartData ?? []) }}">
                    </canvas>
                </div>
            </div>
        </div>
        @endif

        {{-- ===== TABEL PERBANDINGAN ANTAR BLOK ===== --}}
        <div class="bg-[var(--card-bg)] shadow-xs rounded-xl border border-[var(--card-border)] overflow-hidden">
            <header class="px-5 py-4 border-b border-[var(--card-border)] flex items-center justify-between bg-gradient-to-r from-[var(--card-bg)] to-[#F7EBD9]/25">
                <div>
                    <h3 class="text-base font-bold text-[var(--text-primary)]">Perbandingan Hasil Panen Antar Blok</h3>
                    <p class="text-xs text-[var(--text-secondary)] mt-0.5">Peringkat produktivitas blok dari yang tertinggi</p>
                </div>
                <a href="{{ route('blok.index') }}" class="inline-flex items-center gap-1 text-sm font-semibold text-sawit-700 dark:text-sawit-300 hover:underline">
                    Kelola Blok
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </header>

            <div class="overflow-x-auto">
                <table class="table-auto w-full text-sm text-left text-[var(--text-secondary)]">
                    <thead class="text-xs uppercase text-[var(--text-secondary)] bg-[#F3F5F2] dark:bg-white/5 border-b border-[var(--card-border)]">
                        <tr>
                            <th class="px-5 py-3 font-bold">Peringkat</th>
                            <th class="px-5 py-3 font-bold">Kebun / Blok</th>
                            <th class="px-5 py-3 font-bold">Kontribusi</th>
                            <th class="px-5 py-3 font-bold text-right">Total Panen (Kg)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--card-border)]">
                        @forelse ($perbandinganBlok as $index => $item)
                            @php
                                $persen = $totalPanen > 0 ? round(($item->total_panen / $totalPanen) * 100, 1) : 0;
                                $badgeRank = match($index) {
                                    0 => 'bg-[#F7EBD9] text-[#9A5F14] dark:bg-sawit-500/20 dark:text-sawit-300',
                                    1 => 'bg-[#E1EDE6] text-[#285238] dark:bg-[#3A6B4C]/20 dark:text-[#9bc2aa]',
                                    2 => 'bg-[#DFECEE] text-[#224E55] dark:bg-[#356F78]/20 dark:text-[#92bec5]',
                                    default => 'bg-[#F3F5F2] dark:bg-white/10 text-[var(--text-secondary)]',
                                };
                            @endphp
                            <tr class="hover:bg-[#F3F5F2]/70 dark:hover:bg-white/5 transition-colors duration-100">
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-full text-xs font-bold {{ $badgeRank }}">
                                        #{{ $index + 1 }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 font-semibold text-[var(--text-primary)]">
                                    {{ $item->blok->kebun->nama_kebun ?? '-' }} &mdash; Blok {{ $item->blok->kode_blok }}
                                </td>
                                <td class="px-5 py-3.5 min-w-[160px]">
                                    <div class="flex items-center gap-2">
                                        <div class="flex-1 h-2 bg-[#DCE2DA] dark:bg-white/10 rounded-full overflow-hidden">
                                            <div class="h-full bg-sawit-600 rounded-full" style="width: {{ min($persen, 100) }}%"></div>
                                        </div>
                                        <span class="text-xs font-semibold text-[var(--text-secondary)] w-10 text-right">{{ $persen }}%</span>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 text-right font-bold text-sawit-700 dark:text-sawit-300">
                                    {{ number_format($item->total_panen, 0, ',', '.') }} Kg
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-10 text-center">
                                    <div class="flex flex-col items-center gap-2 text-[var(--text-secondary)]">
                                        <svg class="w-10 h-10 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                        </svg>
                                        <span class="text-sm">Belum ada data panen untuk dibandingkan.</span>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof Chart === 'undefined') return;

            const rootStyles = getComputedStyle(document.body);
            const primaryColor = rootStyles.getPropertyValue('--color-sawit-500').trim() || '#C88228';
            const primaryBorder = rootStyles.getPropertyValue('--color-sawit-700').trim() || '#9A5F14';
            const palette = [primaryColor, '#3A6B4C', '#356F78', '#9A5F14', '#5E6E64', '#285238', '#224E55', '#5E4B26'];
            const formatKg = (v) => new Intl.NumberFormat('id-ID').format(v) + ' Kg';

            const canvas = document.getElementById('produktivitasChart');
            if (canvas) {
                const ctx = canvas.getContext('2d');
                const labels = JSON.parse(canvas.dataset.labels || '[]');
                const dataPanen = JSON.parse(canvas.dataset.panen || '[]');
                const grad = ctx.createLinearGradient(0, 0, 0, 300);
                grad.addColorStop(0, primaryColor + '33');
                grad.addColorStop(1, primaryColor + '05');

                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: labels.length > 0 ? labels : ['Belum ada data'],
                        datasets: [{
                            label: 'Total Panen (Kg)',
                            data: dataPanen.length > 0 ? dataPanen : [0],
                            borderColor: primaryColor,
                            backgroundColor: grad,
                            pointBackgroundColor: primaryBorder,
                            pointRadius: 4,
                            pointHoverRadius: 6,
                            borderWidth: 2.5,
                            tension: 0.35,
                            fill: true
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: { label: (c) => ' ' + formatKg(c.parsed.y ?? 0) }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: { color: 'rgba(94, 110, 100, 0.14)' },
                                ticks: { color: '#5E6E64' }
                            },
                            x: {
                                grid: { display: false },
                                ticks: { color: '#5E6E64' }
                            }
                        }
                    }
                });
            }

            const kebunCanvas = document.getElementById('pemilikKebunChart');
            if (kebunCanvas) {
                const labels = JSON.parse(kebunCanvas.dataset.labels || '[]');
                const values = JSON.parse(kebunCanvas.dataset.panen || '[]');

                new Chart(kebunCanvas.getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels: labels,
                        datasets: [{
                            data: values,
                            backgroundColor: labels.map((_, i) => palette[i % palette.length]),
                            borderWidth: 2,
                            borderColor: getComputedStyle(document.documentElement).getPropertyValue('--card-bg') || '#FAFBF9',
                            hoverOffset: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '66%',
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: { color: '#5E6E64', boxWidth: 10, padding: 12, font: { size: 11 } }
                            },
                            tooltip: {
                                callbacks: { label: (c) => ' ' + c.label + ': ' + formatKg(c.parsed ?? 0) }
                            }
                        }
                    }
                });
            }

            const blokCanvas = document.getElementById('pemilikBlokChart');
            if (blokCanvas) {
                const labels = JSON.parse(blokCanvas.dataset.labels || '[]');
                const values = JSON.parse(blokCanvas.dataset.panen || '[]');

                new Chart(blokCanvas.getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Total Panen (Kg)',
                            data: values,
                            backgroundColor: primaryColor + 'dc',
                            borderColor: primaryBorder,
                            borderWidth: 0,
                            borderRadius: 8,
                            maxBarThickness: 42
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: { label: (c) => ' ' + formatKg(c.parsed.y ?? 0) }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: { color: 'rgba(94, 110, 100, 0.14)' },
                                ticks: { color: '#5E6E64' }
                            },
                            x: {
                                grid: { display: false },
                                ticks: { color: '#5E6E64' }
                            }
                        }
                    }
                });
            }
        });
    </script>
</x-app-layout>
