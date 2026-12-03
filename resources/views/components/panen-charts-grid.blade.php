@props([
    'idPrefix' => 'panen',
    'trendTitle' => 'Grafik Tren Hasil Panen',
    'trendSubtitle' => 'Total berat TBS (Kg)',
    'trendType' => 'line',
    'trendLabels' => [],
    'trendData' => [],
    'groupTitle' => 'Distribusi per Kebun / Blok',
    'groupSubtitle' => 'Perbandingan kontribusi berat panen (Kg)',
    'groupType' => 'doughnut',
    'groupLabels' => [],
    'groupData' => [],
])

@php
    $hasTrend = collect($trendData)->count() > 0;
    $hasGroup = collect($groupData)->count() > 0;
    $trendCanvasId = $idPrefix . 'TrendChart';
    $groupCanvasId = $idPrefix . 'GroupChart';
@endphp

<div class="grid grid-cols-12 gap-6">
    <!-- Grafik Tren -->
    <div class="col-span-full xl:col-span-8 bg-[var(--card-bg)] shadow-xs rounded-xl border border-[var(--card-border)] overflow-hidden">
        <header class="px-5 py-4 border-b border-[var(--card-border)] flex items-center justify-between bg-gradient-to-r from-[var(--card-bg)] to-black/[0.03] dark:to-white/[0.05]">
            <div>
                <h3 class="text-base font-bold text-[var(--text-primary)]">{{ $trendTitle }}</h3>
                <p class="text-xs text-[var(--text-secondary)] mt-0.5">{{ $trendSubtitle }}</p>
            </div>
        </header>
        <div class="p-5">
            @if($hasTrend)
                <div class="h-72 w-full">
                    <canvas id="{{ $trendCanvasId }}"
                            data-type="{{ $trendType }}"
                            data-labels="{{ json_encode($trendLabels) }}"
                            data-values="{{ json_encode($trendData) }}">
                    </canvas>
                </div>
            @else
                <div class="h-56 flex flex-col items-center justify-center text-center border-2 border-dashed border-[var(--card-border)] rounded-xl p-6">
                    <svg class="w-10 h-10 text-[var(--text-secondary)] opacity-50 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z" />
                    </svg>
                    <p class="text-sm font-medium text-[var(--text-secondary)]">Belum ada data panen untuk ditampilkan pada grafik.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Grafik Distribusi / Perbandingan -->
    <div class="col-span-full xl:col-span-4 bg-[var(--card-bg)] shadow-xs rounded-xl border border-[var(--card-border)] overflow-hidden flex flex-col">
        <header class="px-5 py-4 border-b border-[var(--card-border)] bg-gradient-to-r from-[var(--card-bg)] to-black/[0.03] dark:to-white/[0.05]">
            <h3 class="text-base font-bold text-[var(--text-primary)]">{{ $groupTitle }}</h3>
            <p class="text-xs text-[var(--text-secondary)] mt-0.5">{{ $groupSubtitle }}</p>
        </header>
        <div class="p-5 flex-1 flex flex-col justify-center">
            @if($hasGroup)
                <div class="h-72 w-full">
                    <canvas id="{{ $groupCanvasId }}"
                            data-type="{{ $groupType }}"
                            data-labels="{{ json_encode($groupLabels) }}"
                            data-values="{{ json_encode($groupData) }}">
                    </canvas>
                </div>
            @else
                <div class="h-56 flex flex-col items-center justify-center text-center border-2 border-dashed border-[var(--card-border)] rounded-xl p-6">
                    <svg class="w-10 h-10 text-[var(--text-secondary)] opacity-50 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" />
                    </svg>
                    <p class="text-sm font-medium text-[var(--text-secondary)]">Belum ada perbandingan blok/kebun.</p>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof Chart === 'undefined') return;

        const rootStyles = getComputedStyle(document.body);
        const primaryColor = rootStyles.getPropertyValue('--color-sawit-500').trim() || '#C88228';
        const primaryBorder = rootStyles.getPropertyValue('--color-sawit-700').trim() || '#9A5F14';
        const tickColor = rootStyles.getPropertyValue('--text-secondary').trim() || '#5E6E64';

        // Palet harmonis sesuai tema SIMONSA (Palm Gold, Palm Sage, Slate Teal, Olive, Moss)
        const palette = [
            primaryColor, '#C88228', '#3A6B4C', '#356F78',
            '#9A5F14', '#5E6E64', '#285238', '#224E55'
        ];

        const formatKg = (value) => new Intl.NumberFormat('id-ID').format(value) + ' Kg';

        const trendCanvas = document.getElementById('{{ $trendCanvasId }}');
        if (trendCanvas) {
            const labels = JSON.parse(trendCanvas.dataset.labels || '[]');
            const values = JSON.parse(trendCanvas.dataset.values || '[]');
            const type = trendCanvas.dataset.type || 'line';

            const ctx = trendCanvas.getContext('2d');
            let fillStyle = primaryColor;
            if (type === 'line') {
                const grad = ctx.createLinearGradient(0, 0, 0, 280);
                grad.addColorStop(0, primaryColor + '33');
                grad.addColorStop(1, primaryColor + '05');
                fillStyle = grad;
            }

            new Chart(ctx, {
                type: type,
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Berat TBS (Kg)',
                        data: values,
                        borderColor: primaryColor,
                        backgroundColor: type === 'bar' ? primaryColor + 'dd' : fillStyle,
                        pointBackgroundColor: primaryBorder,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        borderWidth: type === 'bar' ? 1 : 2.5,
                        borderRadius: type === 'bar' ? 6 : 0,
                        maxBarThickness: 42,
                        tension: 0.35,
                        fill: type === 'line'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: (ctx) => ' ' + formatKg(ctx.parsed.y ?? 0)
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(94, 110, 100, 0.14)' },
                            ticks: {
                                color: tickColor,
                                callback: (v) => new Intl.NumberFormat('id-ID').format(v)
                            }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { color: tickColor }
                        }
                    }
                }
            });
        }

        const groupCanvas = document.getElementById('{{ $groupCanvasId }}');
        if (groupCanvas) {
            const labels = JSON.parse(groupCanvas.dataset.labels || '[]');
            const values = JSON.parse(groupCanvas.dataset.values || '[]');
            const type = groupCanvas.dataset.type || 'doughnut';
            const colors = labels.map((_, i) => palette[i % palette.length]);

            const isDoughnut = type === 'doughnut' || type === 'pie';
            new Chart(groupCanvas.getContext('2d'), {
                type: isDoughnut ? type : 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Total Panen (Kg)',
                        data: values,
                        backgroundColor: colors,
                        borderWidth: 0,
                        borderRadius: isDoughnut ? 0 : 6,
                        maxBarThickness: 28
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    indexAxis: type === 'horizontalBar' ? 'y' : 'x',
                    cutout: isDoughnut ? '62%' : undefined,
                    plugins: {
                        legend: {
                            display: isDoughnut,
                            position: 'bottom',
                            labels: {
                                color: tickColor,
                                boxWidth: 10,
                                padding: 12,
                                font: { size: 11 }
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: (ctx) => {
                                    const val = isDoughnut ? ctx.parsed : (type === 'horizontalBar' ? ctx.parsed.x : ctx.parsed.y);
                                    return ' ' + ctx.label + ': ' + formatKg(val ?? 0);
                                }
                            }
                        }
                    },
                    scales: isDoughnut ? {} : {
                        x: {
                            beginAtZero: true,
                            grid: { color: 'rgba(94, 110, 100, 0.14)' },
                            ticks: { color: tickColor }
                        },
                        y: {
                            grid: { display: false },
                            ticks: { color: tickColor }
                        }
                    }
                }
            });
        }
    });
</script>
