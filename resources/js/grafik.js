import { Chart, registerables } from 'chart.js';
import { warnaAktif } from './theme';
import { zoomAktif } from './zoom';

Chart.register(...registerables);

function bacaData(id) {
    const el = document.getElementById(id);
    return el ? JSON.parse(el.textContent) : null;
}

function siapkanKanvas(id) {
    const canvas = document.getElementById(id);
    if (canvas) {
        Chart.getChart(canvas)?.destroy();
    }
    return canvas;
}

function gayaTooltip(p, tambahan = {}) {
    const { callbacks = {}, ...sisa } = tambahan;

    return {
        backgroundColor: p.tooltip,
        titleColor: p.teksKuat,
        bodyColor: p.teksKuat,
        borderColor: p.grid,
        borderWidth: 1,
        padding: 10,
        cornerRadius: 8,
        displayColors: true,
        ...sisa,
        callbacks: {
            labelColor: (ctx) => {
                const dasar = ctx.dataset.backgroundColor;
                const warna = Array.isArray(dasar) ? dasar[ctx.dataIndex] : dasar;
                return { backgroundColor: warna, borderColor: warna, borderWidth: 0 };
            },
            ...callbacks,
        },
    };
}

function bangunBatang(p) {
    const data = bacaData('data-barang');
    const canvas = siapkanKanvas('chart-barang');
    if (!data || !canvas) return;

    new Chart(canvas, {
        type: 'bar',
        data: {
            labels: data.labels,
            datasets: [
                { label: 'Masuk', data: data.masuk, backgroundColor: p.masuk, borderRadius: 4, barPercentage: 0.6 },
                { label: 'Keluar', data: data.keluar, backgroundColor: p.keluar, borderRadius: 4, barPercentage: 0.6 },
            ],
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            devicePixelRatio: window.devicePixelRatio * zoomAktif(),
            maintainAspectRatio: false,
            interaction: { mode: 'index', axis: 'y', intersect: false },
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { padding: 18, boxWidth: 10, boxHeight: 10, usePointStyle: true },
                },
                tooltip: gayaTooltip(p),
            },
            scales: {
                x: { grid: { color: p.grid }, beginAtZero: true },
                y: { grid: { display: false } },
            },
        },
    });
}

function bangunTren(p) {
    const data = bacaData('data-tren');
    const canvas = siapkanKanvas('chart-tren');
    if (!data || !canvas) return;

    new Chart(canvas, {
        type: 'line',
        data: {
            labels: data.labels,
            datasets: [
                {
                    label: 'Masuk', data: data.masuk,
                    borderColor: p.masuk, backgroundColor: p.masuk,
                    borderWidth: 2, tension: 0.35, pointRadius: 3, pointHoverRadius: 6,
                },
                {
                    label: 'Keluar', data: data.keluar,
                    borderColor: p.keluar, backgroundColor: p.keluar,
                    borderWidth: 2, tension: 0.35, pointRadius: 3, pointHoverRadius: 6,
                },
            ],
        },
        options: {
            responsive: true,
            devicePixelRatio: window.devicePixelRatio * zoomAktif(),
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { padding: 18, boxWidth: 10, boxHeight: 10, usePointStyle: true },
                },
                tooltip: gayaTooltip(p),
            },
            scales: {
                y: { beginAtZero: true, grid: { color: p.grid } },
                x: { grid: { display: false } },
            },
        },
    });
}

function bangunDonut(p) {
    const data = bacaData('data-donut');
    const canvas = siapkanKanvas('chart-donut');
    if (!data || !canvas || data.labels.length === 0) return;

    const warna = data.labels.map((label, i) =>
        label === 'Lainnya' ? p.netral : p.donut[i % p.donut.length]
    );

    new Chart(canvas, {
        type: 'doughnut',
        data: {
            labels: data.labels,
            datasets: [{
                data: data.nilai,
                backgroundColor: warna,
                borderColor: p.latar,
                borderWidth: 2,
                hoverOffset: 8,
            }],
        },
        options: {
            responsive: true,
            devicePixelRatio: window.devicePixelRatio * zoomAktif(),
            maintainAspectRatio: false,
            cutout: '62%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { padding: 18, boxWidth: 10, boxHeight: 10, usePointStyle: true },
                },
                tooltip: gayaTooltip(p, {
                    callbacks: {
                        label: (c) => {
                            const total = c.dataset.data.reduce((a, b) => a + b, 0);
                            const persen = Math.round((c.raw / total) * 100);
                            return ` ${c.label}: ${c.raw} (${persen}%)`;
                        },
                    },
                }),
            },
        },
    });
}

function bangunSemua() {
    const p = warnaAktif();

    Chart.defaults.color = p.teks;
    Chart.defaults.borderColor = p.grid;
    Chart.defaults.font.family = "'Instrument Sans', system-ui, sans-serif";

    bangunBatang(p);
    bangunTren(p);
    bangunDonut(p);
}

document.addEventListener('DOMContentLoaded', bangunSemua);
document.addEventListener('livewire:navigated', bangunSemua);
window.addEventListener('tema-berubah', bangunSemua);
window.addEventListener('zoom-berubah', bangunSemua);