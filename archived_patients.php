<?php
session_start();
include 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    die("Access Denied");
}

// Fetch archived patients with their archived transactions
$query = "
    SELECT ap.*, 
           at.id AS transaction_id, 
           at.total AS transaction_total, 
           at.created_at AS transaction_created_at
    FROM archived_patients ap
    LEFT JOIN archived_transactions at ON at.archived_patient_id = ap.id
    ORDER BY ap.archived_at DESC, at.archived_at DESC
";

$result = mysqli_query($conn, $query);
?>
<?php include 'templates/header.php'; ?>
<?php include 'templates/sidebar.php'; ?>

<h2 class="mb-4">Archived Tests</h2>

<?php if (mysqli_num_rows($result) > 0): ?>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Patient ID</th>
                <th>Patient Code</th>
                <th>Full Name</th>
                <th>Age</th>
                <th>Gender</th>
                <th>Contact</th>
                <th>Region</th>
                <th>Province</th>
                <th>Municipality</th>
                <th>Barangay</th>
                <th>Purok/Sitio</th>
                <th>Archived At</th>
                <th>Transactions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['patient_code']; ?></td>
                    <td><?php echo htmlspecialchars($row['fullname']); ?></td>
                    <td><?php echo $row['age']; ?></td>
                    <td><?php echo $row['gender']; ?></td>
                    <td><?php echo $row['contact']; ?></td>
                    <td><?php echo $row['region']; ?></td>
                    <td><?php echo $row['province']; ?></td>
                    <td><?php echo $row['municipality']; ?></td>
                    <td><?php echo $row['barangay']; ?></td>
                    <td><?php echo $row['purok_sitio']; ?></td>
                    <td><?php echo $row['archived_at']; ?></td>
                    <td>
                        <?php
                        if ($row['transaction_id']) {
                            // Fetch tests for this transaction
                            $tid = $row['transaction_id'];
                            $tests_result = mysqli_query($conn, "
                                SELECT att.*, t.test_name 
                                FROM archived_transaction_tests att
                                JOIN tests t ON t.id = att.test_id
                                WHERE att.archived_transaction_id = $tid
                            ");
                            echo "<ul class='mb-0'>";
                            while ($test = mysqli_fetch_assoc($tests_result)) {
                                echo "<li>{$test['test_name']} - ₱{$test['price']}</li>";
                            }
                            echo "</ul>";
                            echo "<strong>Total:</strong> ₱" . $row['transaction_total'];
                        } else {
                            echo "No transactions";
                        }
                        ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
<?php else: ?>
    <div class="alert alert-info">No archived patients found.</div>
<?php endif; ?>
