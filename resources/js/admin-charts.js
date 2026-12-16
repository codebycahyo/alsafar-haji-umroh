import {
    ArcElement,
    BarController,
    BarElement,
    CategoryScale,
    Chart,
    DoughnutController,
    Legend,
    LinearScale,
    Tooltip,
} from 'chart.js';

Chart.register(
    ArcElement,
    BarController,
    BarElement,
    CategoryScale,
    DoughnutController,
    Legend,
    LinearScale,
    Tooltip,
);

export function initAdminCharts() {
    const rootStyle = getComputedStyle(document.documentElement);
    const token = (name, fallback) => rootStyle.getPropertyValue(name).trim() || fallback;

    const blue500 = token('--blue-500', '#2F6BFF');
    const blue400 = token('--blue-400', '#5B8DFF');
    const ok = token('--ok', '#15803D');
    const warn = token('--warn', '#B45309');
    const bad = token('--bad', '#B91C1C');
    const border = token('--border', '#EAEAF0');
    const muted = token('--muted', '#6B6B76');
    const ink = token('--ink', '#151518');

    document.querySelectorAll('canvas[data-admin-chart]').forEach((canvas) => {
        if (canvas.dataset.initialized === 'true') {
            return;
        }

        let payload = {};
        try {
            payload = JSON.parse(canvas.dataset.chartPayload || '{}');
        } catch {
            return;
        }

        const kind = canvas.dataset.adminChart;

        if (kind === 'bar') {
            new Chart(canvas, {
                type: 'bar',
                data: {
                    labels: payload.labels || [],
                    datasets: [
                        {
                            label: payload.datasetLabel || 'Pemasukan (Rp)',
                            data: payload.values || [],
                            backgroundColor: blue500,
                            hoverBackgroundColor: blue400,
                            borderRadius: 8,
                            maxBarThickness: 44,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label(ctx) {
                                    const val = Number(ctx.parsed.y || 0);
                                    return 'Rp ' + Math.round(val).toLocaleString('id-ID');
                                },
                            },
                        },
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { color: muted, font: { family: 'Plus Jakarta Sans', size: 11 } },
                        },
                        y: {
                            beginAtZero: true,
                            grid: { color: border },
                            ticks: {
                                color: muted,
                                font: { family: 'Plus Jakarta Sans', size: 11 },
                                callback(value) {
                                    const num = Number(value);
                                    if (num >= 1_000_000) {
                                        return 'Rp ' + (num / 1_000_000).toFixed(0) + ' jt';
                                    }
                                    return 'Rp ' + num.toLocaleString('id-ID');
                                },
                            },
                        },
                    },
                },
            });
        } else if (kind === 'doughnut') {
            const paletteMap = {
                Lunas: ok,
                Cicilan: blue500,
                'Menunggu DP': warn,
                Batal: bad,
            };
            const labels = payload.labels || [];
            const colors = labels.map((lbl) => paletteMap[lbl] || blue400);

            new Chart(canvas, {
                type: 'doughnut',
                data: {
                    labels,
                    datasets: [
                        {
                            data: payload.values || [],
                            backgroundColor: colors,
                            borderColor: '#FFFFFF',
                            borderWidth: 2,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '64%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: ink,
                                usePointStyle: true,
                                padding: 16,
                                font: { family: 'Plus Jakarta Sans', size: 12, weight: '600' },
                            },
                        },
                    },
                },
            });
        }

        canvas.dataset.initialized = 'true';
    });
}
