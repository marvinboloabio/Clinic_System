<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    die("Access Denied");
}

$filter = $_GET['filter'] ?? 'monthly';
$where = "1";

// Set filter conditions
switch ($filter) {
    case "daily":
        $where = "DATE(at.created_at)=CURDATE()";
        break;
    case "weekly":
        $where = "YEARWEEK(at.created_at,1)=YEARWEEK(CURDATE(),1)";
        break;
    case "monthly":
        $where = "MONTH(at.created_at)=MONTH(CURDATE()) AND YEAR(at.created_at)=YEAR(CURDATE())";
        break;
    case "yearly":
        $where = "YEAR(at.created_at)=YEAR(CURDATE())";
        break;
}

/* ================= MAIN DATA ================= */
$query = mysqli_query($conn, "
SELECT 
    ap.fullname,
    ap.patient_code,
    GROUP_CONCAT(t.test_name SEPARATOR ', ') AS test_name,
    GROUP_CONCAT(t.category SEPARATOR ', ') AS category,
    SUM(COALESCE(att.price,0)) AS price,
    MAX(at.created_at) AS created_at
FROM patients ap
LEFT JOIN transactions at ON ap.id = at.patient_id
LEFT JOIN transaction_tests att ON at.id = att.transaction_id
LEFT JOIN tests t ON att.test_id = t.id
WHERE $where
GROUP BY ap.fullname, ap.patient_code
ORDER BY created_at DESC
");

$rows = [];
$totalIncome = 0;
while ($r = mysqli_fetch_assoc($query)) {
    $rows[] = $r;
    $totalIncome += floatval($r['price']);
}

/* ================= CATEGORY STATS ================= */
$catQ = mysqli_query($conn, "
SELECT t.category, COUNT(*) as total
FROM transaction_tests att
JOIN transactions at ON att.transaction_id=at.id
JOIN tests t ON att.test_id=t.id
WHERE $where
GROUP BY t.category
");
$categories = [];
while ($c = mysqli_fetch_assoc($catQ)) {
    $categories[] = $c;
}

/* ================= BEST TESTS ================= */
$bestQ = mysqli_query($conn, "
SELECT t.test_name, COUNT(*) as total
FROM transaction_tests att
JOIN transactions at ON att.transaction_id=at.id
JOIN tests t ON att.test_id=t.id
WHERE $where
GROUP BY t.test_name
ORDER BY total DESC
LIMIT 5
");
$best = [];
while ($b = mysqli_fetch_assoc($bestQ)) {
    $best[] = $b;
}

/* ================= INCOME CHART ================= */
$chartQ = mysqli_query($conn, "
SELECT DATE(at.created_at) as d, SUM(COALESCE(att.price,0)) as total
FROM transactions at
LEFT JOIN transaction_tests att ON at.id=att.transaction_id
WHERE $where
GROUP BY DATE(at.created_at)
ORDER BY DATE(at.created_at)
");
$dates = [];
$totals = [];
while ($c = mysqli_fetch_assoc($chartQ)) {
    $dates[] = $c['d'];
    $totals[] = $c['total'];
}
?>

<style>
    /* Widen the Code column */
    #wider-code,
    .wider-code {
        width: 150px;
        /* adjust width as needed */
    }

    /* Hide the Last Visit column on screen and print */
    .hide-column {
        display: none;
    }

    /* Optional: make patient table scrollable if too wide */
    #patientTable {
        width: 100%;
        overflow-x: auto;
    }

    .clinic-name{
    font-size:24px;
    font-weight:bold;
}

    @media print {
        body * {
            visibility: hidden;
        }

        #printHeader,
        #printHeader * {
            visibility: visible;
        }

        #patientTable,
        #patientTable * {
            visibility: visible;
        }

        #patientTable {
            position: relative;
            top: 20px;
        }

        .hide-column {
            display: none !important;
        }

        #printHeader {
            display: block !important;
        }

        .printable,
        .printable * {
            visibility: visible;
            /* show only printable content */
        }

        .printable {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }

        .no-print {
            display: none !important;
            /* hide buttons and UI */
        }

        @page {
            margin: 20mm;
        }

        footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
        }
    }
</style>

<?php include 'templates/header.php'; ?>
<?php include 'templates/sidebar.php'; ?>

<div class="content-wrapper" style="height: calc(100vh - 80px); overflow-y: auto; padding: 20px;">
    <h2 class="my-3">Analytics Dashboard</h2>

    <!-- Filters -->
    <div class="mb-3">
        <a href="?filter=daily" class="btn btn-outline-primary <?= $filter == 'daily' ? 'active' : '' ?>">Daily</a>
        <a href="?filter=weekly" class="btn btn-outline-primary <?= $filter == 'weekly' ? 'active' : '' ?>">Weekly</a>
        <a href="?filter=monthly" class="btn btn-outline-primary <?= $filter == 'monthly' ? 'active' : '' ?>">Monthly</a>
        <a href="?filter=yearly" class="btn btn-outline-primary <?= $filter == 'yearly' ? 'active' : '' ?>">Yearly</a>

        <button onclick="window.print()" class="btn btn-dark no-print">Print</button>
    </div>
    <div class="printable">
        <!-- Header for printing -->
        <div id="printHeader" class="d-none">
            <div style="display: flex; align-items: center; margin-bottom: 20px;">
                <!-- Logo -->
                <div style="margin-right: 15px;">
                    <img src="assets/logo.jpg" alt="Hospital Logo" style="max-height:80px;">
                </div>

                <!-- Hospital name and filter info -->
                <div>
                    <div class="clinic-name">HEALTH HUB LABORATORY</div>
                    <small>
                        Allah Valley Drive, Matinong Bldg. Pob. Surallah, So. Cot. | 0947-3719-824
                    </small>
                </div>
            </div>
            <hr>
        </div>
        <!-- Summary Cards -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card p-3 shadow-sm">
                    <h6>Total Records</h6>
                    <h3><?= count($rows) ?></h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3 shadow-sm">
                    <h6>Total Income</h6>
                    <h3>₱<?= number_format($totalIncome, 2) ?></h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3 shadow-sm">
                    <h6>Unique Patients</h6>
                    <h3><?= count(array_unique(array_column($rows, 'patient_code'))) ?></h3>
                </div>
            </div>
        </div>

        <!-- Income Trend Chart -->
        <div class="card p-3 mb-4">
            <h5>Income Trend</h5>
            <canvas id="incomeChart" style="height:300px;"></canvas>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            new Chart(document.getElementById('incomeChart'), {
                type: 'line',
                data: {
                    labels: <?= json_encode($dates) ?>,
                    datasets: [{
                        label: 'Income',
                        data: <?= json_encode($totals) ?>,
                        fill: true,
                        borderColor: 'rgba(54, 162, 235, 1)',
                        backgroundColor: 'rgba(54, 162, 235, 0.2)',
                        tension: 0.2
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: true
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        </script>

        <!-- Category Stats -->
        <!-- Tests per Category -->
        <div class="card p-3 mb-4">
            <h5>Tests per Category</h5>
            <button class="btn btn-sm btn-secondary mb-2" onclick="printTable('categoryTable','<?= ucfirst($filter) ?>')">Print</button>
            <table id="categoryTable" class="table table-bordered table-striped">
                <tr>
                    <th>Category</th>
                    <th>Total Tests</th>
                </tr>
                <?php foreach ($categories as $c): ?>
                    <tr>
                        <td><?= htmlspecialchars($c['category']) ?></td>
                        <td><?= $c['total'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>

        <!-- Top 5 Most Requested Tests -->
        <div class="card p-3 mb-4">
            <h5>Top 5 Most Requested Tests</h5>
            <button class="btn btn-sm btn-secondary mb-2" onclick="printTable('bestTable','<?= ucfirst($filter) ?>')">Print</button>
            <table id="bestTable" class="table table-striped">
                <tr>
                    <th>Test</th>
                    <th>Times Requested</th>
                </tr>
                <?php foreach ($best as $b): ?>
                    <tr>
                        <td><?= htmlspecialchars($b['test_name']) ?></td>
                        <td><?= $b['total'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>

        <!-- Detailed Patient Report -->
        <div class="card p-3 mb-5">
            <h5>Patient Report</h5>
            <button class="btn btn-sm btn-secondary mb-2 no-print"
                onclick="printTable('patientTable','<?= ucfirst($filter) ?>')">
                Print
            </button>
            <table id="patientTable" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Patient</th>
                        <th class="wider-code">Code</th>
                        <th>Tests</th>
                        <th>Categories</th>
                        <th>Total Spent</th>
                        <th class="hide-column">Last Visit</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $r): ?>
                        <tr>
                            <td><?= htmlspecialchars($r['fullname']) ?></td>
                            <td class="wider-code"><?= htmlspecialchars($r['patient_code']) ?></td>
                            <td><?= htmlspecialchars($r['test_name']) ?></td>
                            <td><?= htmlspecialchars($r['category']) ?></td>
                            <td>₱<?= number_format($r['price'], 2) ?></td>
                            <td class="hide-column"><?= $r['created_at'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include 'templates/footer.php'; ?>

<script>
    // Function to print a specific table with header and filter info
    function printTable(tableId, filterName = '') {
        const table = document.getElementById(tableId);
        const newWin = window.open('', '_blank');

        // Optional: you can replace this with your real logo URL
        const logoUrl = 'logo.png';

        // Determine the filter label
        const filterLabel = filterName ? `Report Filter: ${filterName}` : '';

        newWin.document.write('<html><head><title>Print Report</title>');
        newWin.document.write('<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">');
        newWin.document.write(`
        <style>
            body { font-family: Arial, sans-serif; padding: 20px; }
            table { width: 100%; border-collapse: collapse; margin-top: 15px; }
            th, td { padding: 8px; text-align: left; border: 1px solid #000; }
            .header { display: flex; align-items: center; justify-content: space-between; }
            .header img { max-height: 60px; }
            .header h2 { margin: 0; }
            .filter-label { margin-top: 5px; font-size: 0.9rem; }
        </style>
    `);
        newWin.document.write('</head><body>');

        // Header with logo and title
        newWin.document.write(`
        <div class="header">
            <img src="${logoUrl}" alt="Logo">
            <h2>Hospital Report</h2>
        </div>
        <div class="filter-label">${filterLabel}</div>
    `);

        // Table content
        newWin.document.write(table.outerHTML);

        newWin.document.write('</body></html>');
        newWin.document.close();
        newWin.focus();
        newWin.print();
        newWin.close();
    }
</script>