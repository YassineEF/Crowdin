const chart = document.getElementById('sourcesGraph');

new Chart(chart, {
    type: 'pie',
    data: {
        labels: ['Sources', 'Translated Sources'],
        datasets: [{
            data: [sourcesCount - sourcesTranslatedCount, sourcesTranslatedCount],
            backgroundColor: [
                'rgba(255, 99, 132, 0.5)',
                'rgba(54, 162, 235, 0.5)'
            ],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        legend: {
            position: 'top',
        },
    }
});
