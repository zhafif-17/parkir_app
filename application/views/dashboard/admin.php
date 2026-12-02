<div class="row g-3 mb-4">
    <div class="col-12 col-md-6 col-lg-3">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="dashboard-stat-title text-muted small">Kendaraan Aktif</div>
                <div class="value text-primary"><?= $active_count ?></div>
                <div class="text-muted small">dari kapasitas <?= $capacity ?></div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6 col-lg-3">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="dashboard-stat-title text-muted small">Sisa Kapasitas</div>
                <div class="value text-success"><?= $remaining_slot ?></div>
                <div class="text-muted small">slot tersedia</div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6 col-lg-3">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="dashboard-stat-title text-muted small">Masuk / Keluar Hari Ini</div>
                <div class="value text-info"><?= $entries_today ?> / <?= $exits_today ?></div>
                <div class="text-muted small">kendaraan</div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6 col-lg-3">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="dashboard-stat-title text-muted small">Pendapatan Hari Ini</div>
                <div class="value text-warning"><?= format_rupiah($revenue_today) ?></div>
                <div class="text-muted small">total transaksi: <?= $total_trans ?></div>
            </div>
        </div>
    </div>
</div>

<div class="card stat-card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="mb-0">Grafik Pendapatan</h6>
            <div class="d-flex gap-2">
                <input type="date" id="chart_from" class="form-control form-control-sm" value="<?= $chart_from ?>">
                <input type="date" id="chart_to" class="form-control form-control-sm" value="<?= $chart_to ?>">
                <button class="btn btn-sm btn-dark" onclick="loadChart()">Terapkan</button>
            </div>
        </div>
        <div id="revenueChart" class="revenue-chart">
            <p id="revenueChartStatus" class="revenue-chart-status mb-0" role="status" aria-live="polite">
                Memuat grafik pendapatan...
            </p>
        </div>
    </div>
</div>

<script>
const revenueChartContainer = document.getElementById('revenueChart');
const revenueChartStatus = document.getElementById('revenueChartStatus');
let revenueChartData = null;

function setRevenueChartStatus(message, isError) {
    revenueChartContainer.replaceChildren();
    revenueChartStatus.textContent = message;
    revenueChartStatus.classList.toggle('text-danger', isError);
    revenueChartContainer.appendChild(revenueChartStatus);
}

function addRevenueChartElement(parent, name, attributes, text) {
    const element = document.createElementNS('http://www.w3.org/2000/svg', name);
    Object.keys(attributes).forEach(function (attribute) {
        element.setAttribute(attribute, attributes[attribute]);
    });
    if (text !== undefined) {
        element.textContent = text;
    }
    parent.appendChild(element);
    return element;
}

function renderRevenueChart(data) {
    const values = data.values.map(Number);
    if (!Array.isArray(data.labels) || !Array.isArray(data.values)
        || data.labels.length !== values.length
        || values.some(function (value) { return !Number.isFinite(value) || value < 0; })) {
        throw new Error('Format data grafik tidak valid.');
    }

    if (values.length === 0 || Math.max.apply(null, values) === 0) {
        setRevenueChartStatus('Tidak ada pendapatan pada periode ini.', false);
        return;
    }

    const width = Math.max(revenueChartContainer.clientWidth, 320);
    const height = 220;
    const padding = { top: 16, right: 12, bottom: 30, left: 52 };
    const plotWidth = width - padding.left - padding.right;
    const plotHeight = height - padding.top - padding.bottom;
    const maximum = Math.max.apply(null, values);
    const rawStep = maximum / 4;
    const magnitude = Math.pow(10, Math.floor(Math.log10(rawStep)));
    const normalizedStep = rawStep / magnitude;
    const stepSize = (normalizedStep <= 1 ? 1 : normalizedStep <= 2 ? 2 : normalizedStep <= 5 ? 5 : 10) * magnitude;
    const scaleMaximum = stepSize * 4;
    const points = values.map(function (value, index) {
        return {
            x: padding.left + (values.length === 1 ? plotWidth / 2 : index * plotWidth / (values.length - 1)),
            y: padding.top + plotHeight * (1 - value / scaleMaximum),
            value: value,
            label: data.labels[index]
        };
    });
    const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
    svg.setAttribute('viewBox', '0 0 ' + width + ' ' + height);
    svg.setAttribute('role', 'img');
    svg.setAttribute('aria-labelledby', 'revenueChartTitle revenueChartDescription');
    svg.setAttribute('preserveAspectRatio', 'none');

    addRevenueChartElement(svg, 'title', { id: 'revenueChartTitle' }, 'Grafik pendapatan parkir');
    addRevenueChartElement(svg, 'desc', { id: 'revenueChartDescription' }, 'Pendapatan harian berdasarkan rentang tanggal yang dipilih.');

    for (let tick = 0; tick <= 4; tick += 1) {
        const value = scaleMaximum - tick * stepSize;
        const y = padding.top + tick * plotHeight / 4;
        const label = value >= 1000000
            ? (value / 1000000).toLocaleString('id-ID', { maximumFractionDigits: 1 }) + ' jt'
            : value >= 1000
                ? (value / 1000).toLocaleString('id-ID', { maximumFractionDigits: 1 }) + ' rb'
                : value.toLocaleString('id-ID');

        addRevenueChartElement(svg, 'line', {
            x1: padding.left,
            y1: y,
            x2: width - padding.right,
            y2: y,
            stroke: '#e5e9f0',
            'stroke-width': 1
        });
        addRevenueChartElement(svg, 'text', {
            x: padding.left - 8,
            y: y + 4,
            fill: '#5f6e82',
            'font-size': 11,
            'text-anchor': 'end'
        }, label);
    }

    const linePath = points.map(function (point, index) {
        return (index === 0 ? 'M ' : 'L ') + point.x + ' ' + point.y;
    }).join(' ');
    const areaPath = linePath + ' L ' + points[points.length - 1].x + ' ' + (height - padding.bottom)
        + ' L ' + points[0].x + ' ' + (height - padding.bottom) + ' Z';

    addRevenueChartElement(svg, 'path', {
        d: areaPath,
        fill: 'rgba(25,185,156,0.10)'
    });
    addRevenueChartElement(svg, 'path', {
        d: linePath,
        fill: 'none',
        stroke: '#19b99c',
        'stroke-width': 2.5,
        'stroke-linecap': 'round',
        'stroke-linejoin': 'round'
    });

    points.forEach(function (point) {
        const circle = addRevenueChartElement(svg, 'circle', {
            cx: point.x,
            cy: point.y,
            r: 3,
            fill: '#19b99c'
        });
        addRevenueChartElement(circle, 'title', {}, point.label + ': Rp' + point.value.toLocaleString('id-ID'));
    });

    const labelCount = Math.min(points.length, Math.max(2, Math.floor(plotWidth / 64)));
    for (let index = 0; index < labelCount; index += 1) {
        const pointIndex = labelCount === 1
            ? 0
            : Math.round(index * (points.length - 1) / (labelCount - 1));
        const point = points[pointIndex];
        const anchor = labelCount === 1 || index > 0 && index < labelCount - 1
            ? 'middle'
            : index === 0 ? 'start' : 'end';
        addRevenueChartElement(svg, 'text', {
            x: point.x,
            y: height - 8,
            fill: '#5f6e82',
            'font-size': 11,
            'text-anchor': anchor
        }, point.label);
    }

    revenueChartStatus.remove();
    revenueChartContainer.replaceChildren(svg);
}

function loadChart() {
    revenueChartData = null;
    setRevenueChartStatus('Memuat grafik pendapatan...', false);
    const parameters = new URLSearchParams({
        from: document.getElementById('chart_from').value,
        to: document.getElementById('chart_to').value
    });

    fetch('<?= site_url('dashboard/chart_data') ?>?' + parameters.toString())
        .then(function (response) {
            if (!response.ok) {
                throw new Error('Permintaan grafik gagal dengan status ' + response.status + '.');
            }
            return response.json();
        })
        .then(function (data) {
            renderRevenueChart(data);
            revenueChartData = data;
        })
        .catch(function (error) {
            console.error('Gagal memuat grafik pendapatan:', error);
            setRevenueChartStatus('Grafik gagal dimuat. Periksa koneksi lalu coba lagi.', true);
        });
}

window.addEventListener('resize', function () {
    if (revenueChartData) {
        renderRevenueChart(revenueChartData);
    }
});
document.addEventListener('DOMContentLoaded', loadChart);
</script>
