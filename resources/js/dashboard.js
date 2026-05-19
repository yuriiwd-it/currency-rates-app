import Chart from 'chart.js/auto';

let chart = null;

const currencySelect = document.getElementById('currencySelect');
const periodSelect = document.getElementById('periodSelect');
const chartCanvas = document.getElementById('ratesChart');

async function fetchJson(url) {
    const response = await fetch(url);

    if (!response.ok) {
        throw new Error(`HTTP error: ${response.status}`);
    }

    return response.json();
}

async function loadCurrencies() {
    const currencies = await fetchJson('/api/currencies');

    currencySelect.innerHTML = '';

    currencies.forEach((currency) => {
        const option = document.createElement('option');

        option.value = currency.id;
        option.textContent = currency.code;

        currencySelect.appendChild(option);
    });

    if (currencies.length > 0) {
        currencySelect.selectedIndex = 0;

        await loadChart();
    }
}

async function loadChart() {
    try {
        const currencyId = currencySelect.value;
        const days = periodSelect.value;

        chartCanvas.style.opacity = '0.5';

        const data = await fetchJson(
            `/api/exchange-rates?currency_id=${currencyId}&days=${days}`
        );

        const labels = data.map((item) =>
            new Date(item.rate_date).toLocaleDateString()
        );

        const rates = data.map((item) => Number(item.rate));

        if (chart) {
            chart.destroy();
        }

        chart = new Chart(chartCanvas, {
            type: 'line',
            data: {
                labels,
                datasets: [
                    {
                        label: 'Exchange Rate',
                        data: rates,
                        borderWidth: 2,
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        fill: true,
                        tension: 0.4,
                        pointRadius: 3,
                        pointHoverRadius: 5,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
            },
        });
    } catch (error) {
        console.error('Failed to load chart:', error);

        alert('Failed to load exchange rates.');
    } finally {
        chartCanvas.style.opacity = '1';
    }
}

currencySelect.addEventListener('change', loadChart);
periodSelect.addEventListener('change', loadChart);

loadCurrencies();