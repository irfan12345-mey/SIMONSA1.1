<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-lg md:text-xl font-bold text-[var(--text-primary)] leading-tight">
                {{ __('Dashboard Admin') }}
            </h2>
            <span class="text-xs text-[var(--text-secondary)]">SIMONSA &bull; Panel Kendali</span>
        </div>
    </x-slot>

    <div class="px-4 sm:px-6 lg:px-8 py-6 w-full max-w-9xl mx-auto space-y-7">

        {{-- ===== BANNER ===== --}}
        <x-dashboard.welcome-banner subtitle="Pantau seluruh pengguna, kebun kelapa sawit, blok panen, dan rekapitulasi produktivitas dalam satu panel.">
            <x-slot name="actions">
                <a href="{{ route('admin.pengguna.index') }}" class="btn bg-white/12 hover:bg-white/22 text-white border border-white/20 backdrop-blur-sm">
                    Kelola Pengguna
                </a>
                <a href="{{ route('hasil-panen.laporan') }}" class="btn bg-sawit-600 hover:bg-sawit-700 text-white shadow-sm">
                    Laporan Panen
                </a>
            </x-slot>
        </x-dashboard.welcome-banner>

        {{-- ===== STAT CARDS ===== --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

            {{-- Total Pengguna --}}
            <div class="relative overflow-hidden bg-[var(--card-bg)] rounded-xl p-5 border border-[var(--card-border)] shadow-xs hover:shadow-md transition-shadow duration-200">
                <div class="absolute -top-3 -right-3 w-20 h-20 rounded-full opacity-[0.07]" style="background:#356F78;"></div>
                <div class="flex items-start justify-between mb-4">
                    <div class="w-11 h-11 rounded-xl flex items-center justify-center" style="background:#DFECEE; color:#224E55;">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full" style="background:#DFECEE; color:#224E55;">Akun</span>
                </div>
                <div class="text-3xl font-black text-[var(--text-primary)]">{{ $totalPengguna }}</div>
                <div class="text-xs font-semibold uppercase tracking-wider text-[var(--text-secondary)] mt-1">Total Pengguna</div>
                <div class="mt-3 h-1 rounded-full" style="background:#DFECEE;">
                    <div class="h-full rounded-full" style="background:#356F78; width:100%;"></div>
                </div>
            </div>

            {{-- Total Kebun --}}
            <div class="relative overflow-hidden bg-[var(--card-bg)] rounded-xl p-5 border border-[var(--card-border)] shadow-xs hover:shadow-md transition-shadow duration-200">
                <div class="absolute -top-3 -right-3 w-20 h-20 rounded-full opacity-[0.07]" style="background:#C88228;"></div>
                <div class="flex items-start justify-between mb-4">
                    <div class="w-11 h-11 rounded-xl flex items-center justify-center" style="background:#F7EBD9; color:#9A5F14;">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full" style="background:#F7EBD9; color:#9A5F14;">Kebun</span>
                </div>
                <div class="text-3xl font-black text-[var(--text-primary)]">{{ $totalKebun }}</div>
                <div class="text-xs font-semibold uppercase tracking-wider text-[var(--text-secondary)] mt-1">Total Kebun</div>
                <div class="mt-3 h-1 rounded-full" style="background:#F7EBD9;">
                    <div class="h-full rounded-full" style="background:#C88228; width:100%;"></div>
                </div>
            </div>

            {{-- Total Blok --}}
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
                <div class="text-3xl font-black text-[var(--text-primary)]">{{ $totalBlok }}</div>
                <div class="text-xs font-semibold uppercase tracking-wider text-[var(--text-secondary)] mt-1">Total Blok</div>
                <div class="mt-3 h-1 rounded-full" style="background:#E1EDE6;">
                    <div class="h-full rounded-full" style="background:#3A6B4C; width:100%;"></div>
                </div>
            </div>

            {{-- Total Panen --}}
            <div class="relative overflow-hidden bg-[var(--card-bg)] rounded-xl p-5 border border-[var(--card-border)] shadow-xs hover:shadow-md transition-shadow duration-200">
                <div class="absolute -top-3 -right-3 w-20 h-20 rounded-full bg-sawit-500/8"></div>
                <div class="flex items-start justify-between mb-4">
                    <div class="w-11 h-11 rounded-xl bg-sawit-100 flex items-center justify-center text-sawit-700">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3" />
                        </svg>
                    </div>
                    <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-sawit-100 text-sawit-700">TBS</span>
                </div>
                <div class="text-3xl font-black text-sawit-700">{{ number_format($totalPanen, 0, ',', '.') }}</div>
                <div class="text-xs font-semibold uppercase tracking-wider text-[var(--text-secondary)] mt-1">Total Panen (Kg)</div>
                <div class="mt-3 h-1 rounded-full bg-sawit-100">
                    <div class="h-full rounded-full bg-sawit-600" style="width:100%;"></div>
                </div>
            </div>
        </div>

        {{-- ===== GRAFIK ===== --}}
        <div class="grid grid-cols-12 gap-6">
            {{-- Bar Chart --}}
            <div class="col-span-full xl:col-span-8 bg-[var(--card-bg)] rounded-xl border border-[var(--card-border)] shadow-xs overflow-hidden">
                <header class="px-5 py-4 border-b border-[var(--card-border)] flex items-center justify-between bg-gradient-to-r from-[var(--card-bg)] to-[#DFECEE]/30">
                    <div>
                        <h3 class="font-bold text-[var(--text-primary)]">Statistik Catatan Panen (6 Bulan Terakhir)</h3>
                        <p class="text-xs text-[var(--text-secondary)] mt-0.5">Total berat TBS seluruh kebun berdasarkan bulan panen</p>
                    </div>
                    <span class="text-xs font-bold px-3 py-1 rounded-full bg-[var(--role-badge-bg)] text-[var(--role-badge-text)]">{{ $totalCatatan }} Catatan</span>
                </header>
                <div class="p-5">
                    <div class="h-72 w-full">
                        <canvas id="adminPanenChart"
                                data-labels="{{ json_encode($labels ?? []) }}"
                                data-panen="{{ json_encode($dataPanen ?? []) }}">
                        </canvas>
                    </div>
                </div>
            </div>

            {{-- Doughnut --}}
            <div class="col-span-full xl:col-span-4 bg-[var(--card-bg)] rounded-xl border border-[var(--card-border)] shadow-xs overflow-hidden flex flex-col">
                <header class="px-5 py-4 border-b border-[var(--card-border)] bg-gradient-to-r from-[var(--card-bg)] to-[#F7EBD9]/30">
                    <h3 class="font-bold text-[var(--text-primary)]">Komposisi Pengguna</h3>
                    <p class="text-xs text-[var(--text-secondary)] mt-0.5">Distribusi berdasarkan peran</p>
                </header>
                <div class="p-5 flex-1 flex flex-col justify-between gap-4">
                    <div class="h-44 flex items-center justify-center">
                        <canvas id="adminRoleChart"
                                data-admin="{{ $komposisiPengguna['admin'] ?? 0 }}"
                                data-pemilik="{{ $komposisiPengguna['pemilik'] ?? 0 }}"
                                data-petugas="{{ $komposisiPengguna['petugas'] ?? 0 }}">
                        </canvas>
                    </div>
                    <div class="space-y-2.5 pt-3 border-t border-[var(--card-border)]">
                        <div class="flex items-center justify-between text-sm">
                            <span class="flex items-center gap-2.5 text-[var(--text-secondary)]">
                                <span class="w-3 h-3 rounded-sm" style="background:#356F78;"></span>
                                Administrator
                            </span>
                            <span class="font-bold text-[var(--text-primary)]">{{ $komposisiPengguna['admin'] ?? 0 }}</span>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="flex items-center gap-2.5 text-[var(--text-secondary)]">
                                <span class="w-3 h-3 rounded-sm" style="background:#C88228;"></span>
                                Pemilik Kebun
                            </span>
                            <span class="font-bold text-[var(--text-primary)]">{{ $komposisiPengguna['pemilik'] ?? 0 }}</span>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="flex items-center gap-2.5 text-[var(--text-secondary)]">
                                <span class="w-3 h-3 rounded-sm" style="background:#3A6B4C;"></span>
                                Petugas Kebun
                            </span>
                            <span class="font-bold text-[var(--text-primary)]">{{ $komposisiPengguna['petugas'] ?? 0 }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ===== TABEL CATATAN TERBARU ===== --}}
        <div class="bg-[var(--card-bg)] rounded-xl border border-[var(--card-border)] shadow-xs overflow-hidden">
            <header class="px-5 py-4 border-b border-[var(--card-border)] flex items-center justify-between bg-gradient-to-r from-[var(--card-bg)] to-[#E1EDE6]/25">
                <div>
                    <h3 class="font-bold text-[var(--text-primary)]">Catatan Panen Terbaru</h3>
                    <p class="text-xs text-[var(--text-secondary)] mt-0.5">Aktivitas input panen terakhir di semua kebun</p>
                </div>
                <a href="{{ route('hasil-panen.index') }}"
                   class="inline-flex items-center gap-1 text-sm font-semibold text-sawit-700 hover:text-sawit-800 dark:text-sawit-400 dark:hover:text-sawit-300 hover:underline underline-offset-2 transition-colors">
                    Lihat Semua
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </header>
            <div class="overflow-x-auto">
                <table class="table-auto w-full text-sm text-left text-[var(--text-secondary)]">
                    <thead class="text-xs uppercase text-[var(--text-secondary)] bg-[#F3F5F2] dark:bg-white/5">
                        <tr>
                            <th class="px-5 py-3 text-xs font-bold uppercase tracking-wider text-[var(--text-secondary)]">Tanggal</th>
                            <th class="px-5 py-3 text-xs font-bold uppercase tracking-wider text-[var(--text-secondary)]">Kebun / Blok</th>
                            <th class="px-5 py-3 text-xs font-bold uppercase tracking-wider text-[var(--text-secondary)]">Petugas</th>
                            <th class="px-5 py-3 text-xs font-bold uppercase tracking-wider text-[var(--text-secondary)] text-right">Berat TBS (Kg)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--card-border)]">
                        @forelse ($catatanTerbaru ?? [] as $item)
                            <tr class="hover:bg-[#F3F5F2]/70 transition-colors duration-100">
                                <td class="px-5 py-3.5 whitespace-nowrap text-[var(--text-primary)]">
                                    {{ \Carbon\Carbon::parse($item->tanggal_panen)->format('d M Y') }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="font-semibold text-[var(--text-primary)]">{{ $item->blok->kebun->nama_kebun ?? '-' }}</div>
                                    <div class="text-xs text-[var(--text-secondary)]">Blok {{ $item->blok->kode_blok ?? '-' }}</div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex items-center gap-1.5 text-[var(--text-secondary)]">
                                        <span class="w-6 h-6 rounded-full bg-[#DFECEE] text-[#224E55] flex items-center justify-center text-[10px] font-bold">
                                            {{ strtoupper(substr($item->petugas->nama ?? 'P', 0, 1)) }}
                                        </span>
                                        {{ $item->petugas->nama ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-sawit-100 text-sawit-700">
                                        {{ number_format($item->berat_tbs_kg, 0, ',', '.') }} Kg
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-10 text-center">
                                    <div class="flex flex-col items-center gap-2 text-[var(--text-secondary)]">
                                        <svg class="w-10 h-10 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                        </svg>
                                        <span class="text-sm">Belum ada catatan panen yang masuk.</span>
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
            const rootStyles = getComputedStyle(document.body);
            const primaryColor = rootStyles.getPropertyValue('--color-sawit-500').trim() || '#356F78';
            const primaryBorder = rootStyles.getPropertyValue('--color-sawit-700').trim() || '#224E55';

            const panenCanvas = document.getElementById('adminPanenChart');
            if (panenCanvas && typeof Chart !== 'undefined') {
                const ctx = panenCanvas.getContext('2d');
                const labels = JSON.parse(panenCanvas.dataset.labels || '[]');
                const dataPanen = JSON.parse(panenCanvas.dataset.panen || '[]');
                const grad = ctx.createLinearGradient(0, 0, 0, 280);
                grad.addColorStop(0, primaryColor + 'cc');
                grad.addColorStop(1, primaryColor + '33');

                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: labels.length > 0 ? labels : ['Belum ada data'],
                        datasets: [{
                            label: 'Total Panen (Kg)',
                            data: dataPanen.length > 0 ? dataPanen : [0],
                            backgroundColor: grad,
                            borderColor: primaryBorder,
                            borderWidth: 0,
                            borderRadius: 8,
                            borderSkipped: false,
                            maxBarThickness: 44
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    label: (c) => ' ' + new Intl.NumberFormat('id-ID').format(c.parsed.y) + ' Kg'
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: { color: 'rgba(94,110,100,0.12)' },
                                ticks: { color: '#5E6E64', font: { size: 11 } }
                            },
                            x: {
                                grid: { display: false },
                                ticks: { color: '#5E6E64', font: { size: 11 } }
                            }
                        }
                    }
                });
            }

            const roleCanvas = document.getElementById('adminRoleChart');
            if (roleCanvas && typeof Chart !== 'undefined') {
                const adminCount   = Number(roleCanvas.dataset.admin || 0);
                const pemilikCount = Number(roleCanvas.dataset.pemilik || 0);
                const petugasCount = Number(roleCanvas.dataset.petugas || 0);

                new Chart(roleCanvas.getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels: ['Admin', 'Pemilik Kebun', 'Petugas Kebun'],
                        datasets: [{
                            data: [adminCount, pemilikCount, petugasCount],
                            backgroundColor: ['#356F78', '#C88228', '#3A6B4C'],
                            borderWidth: 3,
                            borderColor: getComputedStyle(document.documentElement).getPropertyValue('--card-bg') || '#FAFBF9',
                            hoverOffset: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '70%',
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    label: (c) => ' ' + c.label + ': ' + c.parsed + ' orang'
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>
</x-app-layout>
