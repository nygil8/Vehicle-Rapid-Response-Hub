const ctx1 = document.getElementById('monthlyRequestsChart').getContext('2d');

const monthlyRequestsChart = new Chart(ctx1, {
    type: 'bar',
    data: {
        labels: ['Kattappana', 'Nedumkandam', 'Vettikuzhikavala', 'Erattayar', 'Thookkupalam'],
        datasets: [
            {
                label: 'January Requests',
                data: [150, 120, 130, 90, 100],
                backgroundColor: 'rgba(255, 99, 132, 0.5)',
            },
            {
                label: 'February Requests',
                data: [180, 140, 160, 110, 120],
                backgroundColor: 'rgba(54, 162, 235, 0.5)',
            },
            {
                label: 'March Requests',
                data: [200, 160, 180, 130, 150],
                backgroundColor: 'rgba(75, 192, 192, 0.5)',
            }
        ]
    },
    options: {
        scales: {
            x: {
                beginAtZero: true,
            },
            y: {
                beginAtZero: true,
                title: {
                    display: true,
                    text: 'Number of Requests'
                }
            }
        }
    }
});
const ctx2 = document.getElementById('monthlyFeedbackChart').getContext('2d');

const monthlyFeedbackChart = new Chart(ctx2, {
    type: 'line',
    data: {
        labels: ['Kattappana', 'Nedumkandam', 'Vettikuzhikavala', 'Erattayar', 'Thookkupalam'],
        datasets: [
            {
                label: 'Reviews',
                data: [80, 70, 90, 60, 65],
                borderColor: 'rgba(255, 99, 132, 1)',
                fill: false,
            },
            {
                label: 'Feedback',
                data: [60, 55, 75, 50, 55],
                borderColor: 'rgba(54, 162, 235, 1)',
                fill: false,
            }
        ]
    },
    options: {
        scales: {
            x: {
                beginAtZero: true,
            },
            y: {
                beginAtZero: true,
                title: {
                    display: true,
                    text: 'Count of Reviews/Feedback'
                }
            }
        }
    }
});

