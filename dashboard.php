<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

include 'config.php';

// Get user role
$user_id = $_SESSION['user_id'];
$res = mysqli_query($conn, "SELECT role FROM users WHERE id=$user_id");
$user = mysqli_fetch_assoc($res);

// Case-insensitive check for admin
$isAdmin = (strtolower($user['role']) === 'admin');
?>

<?php include 'templates/header.php'; ?>
<?php include 'templates/sidebar.php'; ?>

<h2 class="mb-4">Dashboard</h2>

<div class="row">

    <div class="col-md-6 col-lg-4">
        <div class="card stat-card p-3">
            <h5>Total Patients</h5>
            <h2 id="totalPatients">0</h2>
        </div>
    </div>

    <div class="col-md-6 col-lg-4">
        <div class="card stat-card p-3">
            <h5>Total Tests</h5>
            <h2 id="totalTests">0</h2>
        </div>
    </div>

    <?php if($isAdmin): ?>
    <div class="col-md-6 col-lg-4">
        <div class="card stat-card p-3">
            <h5>Revenue</h5>
            <h2 id="revenue">₱0</h2>
        </div>
    </div>
    <?php endif; ?>

</div>

<!-- Chart -->
<div class="card mt-4 p-4 stat-card">
    <canvas id="myChart" style="width:100%; height:400px;"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const totalPatientsEl = document.getElementById('totalPatients');
const totalTestsEl = document.getElementById('totalTests');
const revenueEl = document.getElementById('revenue'); // may be null for staff
const ctx = document.getElementById('myChart').getContext('2d');
let myChart;

async function fetchDashboardData(){
    try {
        const res = await fetch('dashboard_data.php');
        const data = await res.json();

        // Update cards
        totalPatientsEl.textContent = data.totalPatients;
        totalTestsEl.textContent = data.totalTests;
        if(revenueEl && data.revenue !== undefined) revenueEl.textContent = '₱' + Number(data.revenue).toLocaleString();

        // Chart datasets
        const datasets = [
            {
                type: 'bar',
                label: 'Patients',
                data: data.patientsData,
                backgroundColor: 'rgba(54, 162, 235, 0.6)',
                yAxisID: 'y'
            }
        ];

        <?php if($isAdmin): ?>
        datasets.push({
            type: 'line',
            label: 'Revenue',
            data: data.revenueData,
            borderColor: 'rgba(75, 192, 192, 1)',
            backgroundColor: 'rgba(75, 192, 192, 0.2)',
            tension: 0.3,
            fill: true,
            yAxisID: 'y1'
        });
        <?php endif; ?>

        if(myChart){
            myChart.data.labels = data.labels;
            myChart.data.datasets = datasets;
            myChart.update();
        } else {
            myChart = new Chart(ctx, {
                data: { labels: data.labels, datasets: datasets },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { position: 'top' },
                        title: { display: true, text: 'Clinic Dashboard (Last 7 Days)' }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: { display: true, text: 'Patients' }
                        },
                        y1: {
                            beginAtZero: true,
                            position: 'right',
                            title: { display: true, text: 'Revenue (₱)' },
                            grid: { drawOnChartArea: false }
                        }
                    }
                }
            });
        }

    } catch(err){
        console.error('Error fetching dashboard data', err);
    }
}

fetchDashboardData();
setInterval(fetchDashboardData, 15000);
</script>

<?php include 'templates/footer.php'; ?>
