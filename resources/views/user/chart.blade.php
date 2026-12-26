<div style="width: 600px; height: 400px; margin: auto;">
    <canvas id="userChart" width="400" height="200"></canvas>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('userChart').getContext('2d');
    const userChart = new Chart(ctx, {
        type: 'pie',
        data: {
            labels: {!! json_encode($years) !!},
            datasets: [{
                label: 'Number of Users Registered',
                data: {!! json_encode($counts) !!},
                backgroundColor: 'rgba(150, 123, 201, 0.31)',
                borderColor: 'rgba(11, 137, 221, 0.75)',
                borderWidth: 1
            }]
        },
options: {
            scales: {
                y: {
                    beginAtZero: true,
                    precision: 0
                }
            }
        }
    });
</script>
