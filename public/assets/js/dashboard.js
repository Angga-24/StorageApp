document.addEventListener('DOMContentLoaded', function () {

    var el = document.querySelector('#chart-7days');
    if (!el || typeof ApexCharts === 'undefined') {
        return;
    }

    var labels = JSON.parse(el.dataset.labels || '[]');
    var masuk = JSON.parse(el.dataset.masuk || '[]');
    var keluar = JSON.parse(el.dataset.keluar || '[]');

    var options = {
        chart: {
            type: 'area',
            height: 220,
            toolbar: { show: false }
        },
        series: [
            { name: 'Barang Masuk', data: masuk },
            { name: 'Barang Keluar', data: keluar }
        ],
        xaxis: {
            categories: labels
        },
        stroke: {
            curve: 'smooth'
        },
        dataLabels: {
            enabled: false
        },
        legend: {
            position: 'top'
        }
    };

    new ApexCharts(el, options).render();
});
