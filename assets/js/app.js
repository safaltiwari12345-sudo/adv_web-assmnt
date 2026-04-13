document.addEventListener('DOMContentLoaded', () => {
    initialiseNavigation();
    initialiseTableFilters();
    initialiseBarCharts();
    initialisePrintButtons();
});

function initialiseNavigation() {
    const toggle = document.querySelector('.nav-toggle');
    const navigation = document.querySelector('.primary-nav');

    if (!toggle || !navigation) {
        return;
    }

    toggle.addEventListener('click', () => {
        const isOpen = navigation.classList.toggle('is-open');
        toggle.setAttribute('aria-expanded', String(isOpen));
    });
}

function initialiseTableFilters() {
    const filterInputs = document.querySelectorAll('[data-filter-target]');

    filterInputs.forEach((input) => {
        input.addEventListener('input', (event) => {
            const targetSelector = event.currentTarget.dataset.filterTarget;
            const table = document.querySelector(targetSelector);

            if (!table) {
                return;
            }

            const query = event.currentTarget.value.trim().toLowerCase();
            const rows = table.querySelectorAll('tbody tr');

            rows.forEach((row) => {
                const haystack = (row.dataset.search || row.textContent).toLowerCase();
                row.hidden = query !== '' && !haystack.includes(query);
            });
        });
    });
}

function initialiseBarCharts() {
    const charts = document.querySelectorAll('[data-bar-chart]');

    charts.forEach((chart) => {
        const raw = chart.dataset.barChart;

        if (!raw) {
            chart.textContent = 'No chart data provided.';
            return;
        }

        let items;

        try {
            items = JSON.parse(raw);
        } catch (error) {
            chart.textContent = 'Chart data could not be loaded.';
            return;
        }

        if (!Array.isArray(items) || items.length === 0) {
            chart.textContent = 'No data available for this chart.';
            return;
        }

        const maxValue = Math.max(...items.map((item) => Number(item.value) || 0), 1);
        const prefix = chart.dataset.chartPrefix || '';
        const decimals = Number(chart.dataset.chartDecimals || 0);

        chart.innerHTML = '';

        items.forEach((item) => {
            const value = Number(item.value) || 0;
            const wrapper = document.createElement('div');
            wrapper.className = 'chart-card__bar';

            const meta = document.createElement('div');
            meta.className = 'chart-card__meta';

            const label = document.createElement('span');
            label.textContent = item.label ?? 'Unknown';

            const amount = document.createElement('span');
            amount.textContent = `${prefix}${value.toFixed(decimals)}`;

            meta.append(label, amount);

            const track = document.createElement('div');
            track.className = 'chart-card__track';

            const fill = document.createElement('span');
            fill.className = 'chart-card__fill';
            fill.style.width = `${(value / maxValue) * 100}%`;

            track.append(fill);
            wrapper.append(meta, track);
            chart.append(wrapper);
        });
    });
}

function initialisePrintButtons() {
    document.querySelectorAll('[data-print-page]').forEach((button) => {
        button.addEventListener('click', () => {
            window.print();
        });
    });
}
