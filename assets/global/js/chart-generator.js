// chart-manager.js

const ApexChartsInstances = {};

/**
 * FORMAT HELPER (optional but useful)
 */
function formatValue(value, format) {
    switch (format) {
        case 'currency':
            return `₱${Number(value).toLocaleString('en-PH')}`;
        case 'percent':
            return `${value}%`;
        case 'number':
        default:
            return value;
    }
}

/**
 * MAIN CHART RENDERER
 */
function createChart({
    elementId,
    type = 'bar', // bar | line | pie
    categories = [],
    series = [],
    title = '',
    height = 350
}) {
    const el = document.querySelector(`#${elementId}`);
    if (!el) return;

    // destroy existing chart if exists
    if (ApexChartsInstances[elementId]) {
        ApexChartsInstances[elementId].destroy();
    }

    let options = {
        chart: {
            type: type,
            height: height,
            toolbar: { show: false }
        },
        title: {
            text: title,
            align: 'left'
        },
        series: series,
        dataLabels: {
            enabled: type === 'pie'
        },
        labels: categories,
        legend: {
            position: 'bottom'
        }
    };

    // BAR / LINE specific config
    if (type === 'bar' || type === 'line') {
        options = {
            ...options,
            xaxis: {
                categories: categories
            },
            tooltip: {
                y: {
                    formatter: function(value, { seriesIndex, w }) {
                        const format = w.config.series[seriesIndex].format;
                        return formatValue(value, format);
                    }
                }
            },
            stroke: {
                curve: type === 'line' ? 'smooth' : 'straight'
            }
        };
    }

    // PIE specific config
    if (type === 'pie') {
        options = {
            ...options,
            labels: categories
        };
    }

    const chart = new ApexCharts(el, options);
    chart.render();

    ApexChartsInstances[elementId] = chart;

    return chart;
}