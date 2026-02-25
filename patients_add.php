<?php
session_start();
include 'config.php';

// Admin or staff access
if (!isset($_SESSION['user_id'])) {
    die("Access Denied");
}

// Define municipalities and barangays
$municipalities = [
    "Koronadal City" => ["Zone 1", "Zone 2", "Zone 3", "Zone 4", "Zone 5", "Zone 6"],
    "Polomolok" => ["Poblacion", "Cawayan", "Kablon", "Bulok", "Nico", "T'boli"],
    "Santo Niño" => ["Barangay 1", "Barangay 2", "Barangay 3"],
    "Tantangan" => ["Barangay A", "Barangay B", "Barangay C"],
    "Surallah" => ["Barangay East", "Barangay West", "Barangay North", "Barangay South"]
];

// Fetch tests grouped by category
$tests_query = mysqli_query($conn, "SELECT * FROM tests ORDER BY category ASC, test_name ASC");
$categorized_tests = [];
while ($row = mysqli_fetch_assoc($tests_query)) {
    $categorized_tests[$row['category']][] = $row;
}

// Determine if this is EDIT mode
$edit_mode = false;
$patient_id = isset($_GET['patient_id']) ? intval($_GET['patient_id']) : 0;
$patient = [
    'fullname' => '',
    'age' => '',
    'birthdate' => '',
    'gender' => '',
    'region' => 'Region XII',
    'province' => 'South Cotabato',
    'municipality' => '',
    'barangay' => '',
    'purok_sitio' => '',
    'contact' => ''
];
$selected_tests = [];

if ($patient_id > 0) {
    $edit_mode = true;
    $patient = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM patients WHERE id=$patient_id"));

    // Get previous selected tests
    $last_transaction = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM transactions WHERE patient_id=$patient_id ORDER BY id DESC LIMIT 1"));
    if ($last_transaction) {
        $transaction_id = $last_transaction['id'];
        $test_result = mysqli_query($conn, "SELECT test_id FROM transaction_tests WHERE transaction_id=$transaction_id");
        while ($row = mysqli_fetch_assoc($test_result)) {
            $selected_tests[] = $row['test_id'];
        }
    }
}

// HANDLE SAVE (Add or Edit)
if (isset($_POST['save'])) {
    $uid = $_SESSION['user_id'];
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $age = intval($_POST['age']);
    $birthdate = $_POST['birthdate'];
    $gender = $_POST['gender'];
    $region = $_POST['region'];
    $province = $_POST['province'];
    $municipality = $_POST['municipality'];
    $barangay = $_POST['barangay'];
    $purok_sitio = mysqli_real_escape_string($conn, $_POST['purok_sitio']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);

    if ($edit_mode) {
        // Update patient
        mysqli_query($conn, "UPDATE patients SET 
            fullname='$fullname',
            age=$age,
            birthdate='$birthdate',
            gender='$gender',
            region='$region',
            province='$province',
            municipality='$municipality',
            barangay='$barangay',
            purok_sitio='$purok_sitio',
            contact='$contact'
            WHERE id=$patient_id
        ");

        // Log activity
        $activity = "Edited patient: $fullname (ID: $patient_id)";
        mysqli_query($conn, "INSERT INTO activity_logs (user_id, activity, created_at) VALUES ('$uid', '$activity', NOW())");

        // Delete previous transaction & tests
        $last_transaction = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM transactions WHERE patient_id=$patient_id ORDER BY id DESC LIMIT 1"));
        if ($last_transaction) {
            $tid = $last_transaction['id'];
            mysqli_query($conn, "DELETE FROM transaction_tests WHERE transaction_id=$tid");
            mysqli_query($conn, "DELETE FROM transactions WHERE id=$tid");

            // Log deletion of previous transaction
            $activity = "Deleted previous transaction (ID: $tid) for patient: $fullname";
            mysqli_query($conn, "INSERT INTO activity_logs (user_id, activity, created_at) VALUES ('$uid', '$activity', NOW())");
        }
    } else {
    // Add new patient
    $patient_code = "P-" . str_pad(rand(0, 99999), 5, '0', STR_PAD_LEFT);

    mysqli_query($conn, "INSERT INTO patients 
        (uid, patient_code, fullname, age, birthdate, gender, region, province, municipality, barangay, purok_sitio, contact, created_at)
        VALUES 
        ('$uid','$patient_code','$fullname','$age','$birthdate','$gender','$region','$province','$municipality','$barangay','$purok_sitio','$contact',NOW())
    ");

    $patient_id = mysqli_insert_id($conn);

    // Start activity message
    $activity = "Added new patient: $fullname (Code: $patient_code)";
}

// ================= SAVE TESTS + TRANSACTION =================
if (isset($_POST['tests']) && !empty($_POST['tests'])) {

    mysqli_query($conn, "INSERT INTO transactions (patient_id, total, created_by) VALUES ($patient_id, 0, $uid)");
    $transaction_id = mysqli_insert_id($conn);

    $total = 0;
    $test_list = [];

    foreach ($_POST['tests'] as $test_id) {
        $test_id = intval($test_id);

        $test_row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT test_name, price FROM tests WHERE id=$test_id"));
        $price = $test_row['price'];
        $test_name = $test_row['test_name'];

        $total += $price;
        $test_list[] = $test_name;

        mysqli_query($conn, "INSERT INTO transaction_tests (transaction_id, test_id, price) VALUES ($transaction_id, $test_id, $price)");
    }

    mysqli_query($conn, "UPDATE transactions SET total=$total WHERE id=$transaction_id");

    // Append transaction info to activity log
    $activity .= "| Tests: " . implode(", ", $test_list) . " | Total: $total";
}

// ================= SAVE FINAL ACTIVITY LOG =================
$activity_safe = mysqli_real_escape_string($conn, $activity);

mysqli_query($conn,"
    INSERT INTO activity_logs (user_id, activity, created_at)
    VALUES ('$uid', '$activity_safe', NOW())
");

    header("Location: patient_tests.php?patient_id=$patient_id");
    exit();
}
?>

<?php include 'templates/header.php'; ?>
<?php include 'templates/sidebar.php'; ?>

<h2 class="mb-3"><?= $edit_mode ? 'Edit Patient' : 'Add Patient' ?></h2>

<div class="card p-4 shadow-sm">
    <form method="POST" class="row g-3">

        <!-- Patient Info -->
        <div class="col-md-4">
            <input type="text" name="fullname" class="form-control" placeholder="Full Name" value="<?= htmlspecialchars($patient['fullname']) ?>" required>
        </div>

        <div class="col-md-3">
            <input type="date" name="birthdate" id="birthdate" class="form-control" value="<?= htmlspecialchars($patient['birthdate']) ?>" required>
        </div>

        <div class="col-md-2">
            <input type="number" name="age" id="age" class="form-control" placeholder="Age" value="<?= htmlspecialchars($patient['age']) ?>" required readonly>
        </div>

        <div class="col-md-3">
            <select name="gender" class="form-control" required>
                <option value="">Select Gender</option>
                <option <?= $patient['gender'] == 'Male' ? 'selected' : '' ?>>Male</option>
                <option <?= $patient['gender'] == 'Female' ? 'selected' : '' ?>>Female</option>
            </select>
        </div>

        <!-- Address -->
        <div class="col-md-3">
            <input type="text" name="region" class="form-control" value="<?= htmlspecialchars($patient['region']) ?>" readonly>
        </div>

        <div class="col-md-3">
            <input type="text" name="province" class="form-control" value="<?= htmlspecialchars($patient['province']) ?>" readonly>
        </div>

        <div class="col-md-3">
            <select id="municipality" name="municipality" class="form-control" required>
                <option value="">Select Municipality</option>
                <?php foreach ($municipalities as $mun => $brgys): ?>
                    <option value="<?= $mun ?>" <?= $patient['municipality'] == $mun ? 'selected' : '' ?>><?= $mun ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-3">
            <select id="barangay" name="barangay" class="form-control" required>
                <option value="">Select Barangay</option>
            </select>
        </div>

        <div class="col-md-6">
            <input type="text" name="purok_sitio" class="form-control" placeholder="Purok/Sitio" value="<?= htmlspecialchars($patient['purok_sitio']) ?>">
        </div>

        <div class="col-md-4">
            <input type="text" name="contact" class="form-control" placeholder="Contact" value="<?= htmlspecialchars($patient['contact']) ?>">
        </div>

        <!-- Categorized Tests -->
        <div class="col-md-12 mt-4">
            <label class="mb-2"><strong>Select Laboratory Tests:</strong></label>

            <?php foreach ($categorized_tests as $category => $tests): ?>
                <div class="card mb-3 border-0 shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <?= htmlspecialchars($category) ?>
                    </div>

                    <div class="card-body">
                        <div class="row">
                            <?php foreach ($tests as $t): ?>
                                <div class="col-md-3">
                                    <div class="form-check mb-2">
                                        <input
                                            class="form-check-input"
                                            type="checkbox"
                                            name="tests[]"
                                            value="<?= $t['id'] ?>"
                                            id="test<?= $t['id'] ?>"
                                            <?= in_array($t['id'], $selected_tests) ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="test<?= $t['id'] ?>">
                                            <?= htmlspecialchars($t['test_name']) ?>
                                        </label>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="col-md-3 mt-3">
            <button type="submit" name="save" class="btn btn-success w-100">
                <?= $edit_mode ? 'Update Patient' : 'Save Patient' ?>
            </button>
        </div>

    </form>
</div>

<script>
    // Barangay dynamic dropdown
    const municipalities = <?php echo json_encode($municipalities); ?>;
    document.getElementById('municipality').addEventListener('change', function() {
        const selectedMun = this.value;
        const barangaySelect = document.getElementById('barangay');
        barangaySelect.innerHTML = '<option value="">Select Barangay</option>';
        if (selectedMun && municipalities[selectedMun]) {
            municipalities[selectedMun].forEach(brgy => {
                const opt = document.createElement('option');
                opt.value = brgy;
                opt.text = brgy;
                if (brgy == "<?= addslashes($patient['barangay']) ?>") opt.selected = true;
                barangaySelect.add(opt);
            });
        }
    });

    // AUTO AGE
    document.getElementById('birthdate').addEventListener('change', function() {
        const birthDate = new Date(this.value);
        const diff = Date.now() - birthDate.getTime();
        const ageDate = new Date(diff);
        document.getElementById('age').value = Math.abs(ageDate.getUTCFullYear() - 1970);
    });

    // Trigger change to populate barangay on page load
    document.getElementById('municipality').dispatchEvent(new Event('change'));
</script>

<?php include 'templates/footer.php'; ?>