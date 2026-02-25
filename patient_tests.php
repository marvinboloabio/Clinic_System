<?php
session_start();
include 'config.php';

// Check user session
if (!isset($_SESSION['user_id'])) {
    die("Access Denied");
}

if (!isset($_GET['patient_id'])) {
    die("Patient ID is required");
}

$patient_id = intval($_GET['patient_id']);

// --- Get patient info ---
$stmt = $conn->prepare("SELECT * FROM patients WHERE id = ?");
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$patient = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$patient) {
    die("Patient not found");
}

// --- Get latest transaction ---
$stmt = $conn->prepare("SELECT * FROM transactions WHERE patient_id = ? ORDER BY id DESC LIMIT 1");
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$transaction = $stmt->get_result()->fetch_assoc();
$stmt->close();

$tests = [];
$remaining_stock = []; // Updated stock after decrement

if ($transaction) {
    $transaction_id = $transaction['id'];

    // --- Fetch tests grouped by category ---
    $stmt = $conn->prepare("
        SELECT t.category, t.test_name, tt.price 
        FROM transaction_tests tt
        JOIN tests t ON t.id = tt.test_id
        WHERE tt.transaction_id = ?
        ORDER BY t.category ASC, t.test_name ASC
    ");
    $stmt->bind_param("i", $transaction_id);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $tests[$row['category']][] = $row;
    }
    $stmt->close();

    // --- Pre-fetch inventory per category ---
    $inventory = [];
    $inv_result = mysqli_query($conn, "SELECT * FROM inventory_items ORDER BY id ASC");
    while ($inv_row = mysqli_fetch_assoc($inv_result)) {
        $inventory[$inv_row['category']][] = $inv_row;
    }

    // --- Decrement stock per test ---
    foreach ($tests as $category => $category_tests) {
        foreach ($category_tests as $test) {
            if (!empty($inventory[$category])) {
                // Find the first item with stock > 0
                foreach ($inventory[$category] as &$inv_item) {
                    if ($inv_item['stock'] > 0) {
                        $inv_item['stock'] -= 1;

                        // Update DB immediately
                        $stmt = $conn->prepare("UPDATE inventory_items SET stock = ? WHERE id = ?");
                        $stmt->bind_param("ii", $inv_item['stock'], $inv_item['id']);
                        $stmt->execute();
                        $stmt->close();

                        break; // Decrement only once per test
                    }
                }
            }
        }
    }

    // --- Prepare remaining stock for display ---
    $remaining_stock = $inventory;
}

?>

<?php include 'templates/header.php'; ?>
<?php include 'templates/sidebar.php'; ?>

<h2 class="mb-3">Patient Tests</h2>

<div class="card p-4 shadow-sm">
    <h4>Patient: <?= htmlspecialchars($patient['fullname']) ?></h4>
    <h5>Patient Code: <?= htmlspecialchars($patient['patient_code']) ?></h5>
    <hr>

    <h5>Selected Tests:</h5>
    <?php if (!empty($tests)): ?>
        <?php foreach ($tests as $category => $category_tests): ?>
            <div class="mb-3">
                <h6 class="text-primary"><?= htmlspecialchars($category) ?></h6>
                <ul class="list-group mb-2">
                    <?php foreach ($category_tests as $t): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <?= htmlspecialchars($t['test_name']) ?>
                            <span>₱<?= number_format($t['price'], 2) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No tests selected.</p>
    <?php endif; ?>

    <hr>
    <h5>Remaining Stock:</h5>
    <?php if (!empty($remaining_stock)): ?>
        <?php foreach ($remaining_stock as $category => $items): ?>
            <div class="mb-3">
                <h6 class="text-primary"><?= htmlspecialchars($category) ?></h6>
                <ul class="list-group">
                    <?php foreach ($items as $item): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <?= htmlspecialchars($item['item_name']) ?>
                            <span><?= intval($item['stock']) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No stock information available.</p>
    <?php endif; ?>
</div>

<?php include 'templates/footer.php'; ?>
