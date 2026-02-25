<?php
session_start();
include 'config.php';

// Admin or staff access
if (!isset($_SESSION['user_id'])) {
    die("Access Denied");
}

if(isset($_GET['archived'])){
    echo "<script>alert('Patient archived successfully');</script>";
}

if (isset($_POST['delete_id']) && isset($_POST['password'])) {

    $id = intval($_POST['delete_id']);
    $entered_password = $_POST['password'];
    $uid = $_SESSION['user_id'];

    /* ===============================
       VERIFY USER PASSWORD
    =============================== */
    $stmt = $conn->prepare("SELECT password FROM users WHERE id=?");
    $stmt->bind_param("i", $uid);
    $stmt->execute();
    $res = $stmt->get_result();
    $user = $res->fetch_assoc();
    $stmt->close();

    if (!$user || !password_verify($entered_password, $user['password'])) {
        die("Incorrect password. Patient was NOT archived.");
    }

    /* ===============================
       FETCH PATIENT
    =============================== */
    $stmt = $conn->prepare("SELECT * FROM patients WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $patient = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$patient) {
        die("Patient not found!");
    }

    $patient_name = $patient['fullname'];
    $patient_code = $patient['patient_code'];

    /* ===============================
       ARCHIVE PATIENT
    =============================== */
    $stmt = $conn->prepare("INSERT INTO archived_patients 
        (uid, patient_code, fullname, age, birthdate, gender, region, province, municipality, barangay, purok_sitio, contact, created_at, archived_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");

    $stmt->bind_param(
        "ississsssssss",
        $patient['uid'],
        $patient['patient_code'],
        $patient['fullname'],
        $patient['age'],
        $patient['birthdate'],
        $patient['gender'],
        $patient['region'],
        $patient['province'],
        $patient['municipality'],
        $patient['barangay'],
        $patient['purok_sitio'],
        $patient['contact'],
        $patient['created_at']
    );

    $stmt->execute();
    $archived_patient_id = $stmt->insert_id;
    $stmt->close();

    /* ===============================
       ARCHIVE TRANSACTIONS
    =============================== */
    $stmt = $conn->prepare("SELECT * FROM transactions WHERE patient_id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $transactions = $stmt->get_result();
    $stmt->close();

    while ($t = $transactions->fetch_assoc()) {

        $stmt = $conn->prepare("INSERT INTO archived_transactions
            (archived_patient_id,total,created_by,created_at,archived_at)
            VALUES(?,?,?,?,NOW())");

        $stmt->bind_param(
            "idis",
            $archived_patient_id,
            $t['total'],
            $t['created_by'],
            $t['created_at']
        );
        $stmt->execute();
        $archived_transaction_id = $stmt->insert_id;
        $stmt->close();


        /* ===============================
           ARCHIVE TRANSACTION TESTS
        =============================== */
        $stmt = $conn->prepare("SELECT * FROM transaction_tests WHERE transaction_id=?");
        $stmt->bind_param("i", $t['id']);
        $stmt->execute();
        $tests = $stmt->get_result();
        $stmt->close();

        while ($tt = $tests->fetch_assoc()) {
            $stmt = $conn->prepare("INSERT INTO archived_transaction_tests
                (archived_transaction_id,test_id,price)
                VALUES(?,?,?)");

            $stmt->bind_param(
                "iid",
                $archived_transaction_id,
                $tt['test_id'],
                $tt['price']
            );
            $stmt->execute();
            $stmt->close();
        }
    }

    /* ===============================
       DELETE ORIGINAL DATA
    =============================== */

    $stmt = $conn->prepare("DELETE tt FROM transaction_tests tt
        JOIN transactions t ON tt.transaction_id=t.id
        WHERE t.patient_id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    $stmt = $conn->prepare("DELETE FROM transactions WHERE patient_id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    $stmt = $conn->prepare("DELETE FROM patients WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();


    /* ===============================
       LOG ACTIVITY
    =============================== */
    $activity = "Archived patient: $patient_name (Code: $patient_code)";
    $stmt = $conn->prepare("INSERT INTO activity_logs(user_id,activity,created_at) VALUES(?,?,NOW())");
    $stmt->bind_param("is", $uid, $activity);
    $stmt->execute();
    $stmt->close();


    /* ===============================
       REDIRECT SUCCESS
    =============================== */
    header("Location: patients.php?archived=success");
    exit();
}

// Pagination & Search setup
$limit = 10; // patients per page
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// Search filter
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : "";

// Count total patients for pagination
$count_sql = "SELECT COUNT(*) as total FROM patients WHERE fullname LIKE '%$search%'";
$count_result = mysqli_query($conn, $count_sql);
$total_patients = mysqli_fetch_assoc($count_result)['total'];
$total_pages = ceil($total_patients / $limit);

// Fetch patients for current page
$sql = "SELECT * FROM patients WHERE fullname LIKE '%$search%' ORDER BY created_at DESC LIMIT $limit OFFSET $offset";
$patients = mysqli_query($conn, $sql);
?>

<?php include 'templates/header.php'; ?>
<?php include 'templates/sidebar.php'; ?>

<h2>Patients</h2>

<!-- Message -->
<?php if (isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
    <div class="alert alert-success">Patient deleted successfully.</div>
<?php endif; ?>

<!-- Search Form -->
<form method="GET" class="row mb-3 g-2 align-items-center">
    <div class="col-md-6 d-flex">
        <input type="text" name="search" class="form-control me-2" placeholder="Search by name" value="<?= htmlspecialchars($search) ?>">
        <button type="submit" class="btn btn-primary me-2">Search</button>
        <a href="patients.php" class="btn btn-secondary">Reset</a>
    </div>
</form>

<a href="patients_add.php" class="btn btn-success mb-3">Add Patient</a>

<!-- Patients Table -->
<table class="table table-bordered table-striped">
    <tr>
        <th>Patient Code</th>
        <th>Full Name</th>
        <th>Gender</th>
        <th>Contact</th>
        <th>Last Transaction</th>
        <th>Actions</th>
    </tr>

    <?php while ($p = mysqli_fetch_assoc($patients)): ?>
        <tr>
            <td><?= $p['patient_code'] ?></td>
            <td><?= htmlspecialchars($p['fullname']) ?></td>
            <td><?= $p['gender'] ?></td>
            <td><?= htmlspecialchars($p['contact']) ?></td>

            <!-- Last transaction total -->
            <td>
                <?php
                $last_tx = mysqli_fetch_assoc(mysqli_query($conn, "SELECT total FROM transactions WHERE patient_id={$p['id']} ORDER BY id DESC LIMIT 1"));
                echo $last_tx ? "₱" . number_format($last_tx['total'], 2) : '-';
                ?>
            </td>

            <td>
                <!--<a href="patients_add.php?patient_id=<?= $p['id'] ?>" class="btn btn-success btn-sm">Edit</a>-->
                <a href="#" class="btn btn-danger btn-sm" onclick="return confirmDelete(<?= $p['id'] ?>)">Archive</a>
                <a href="patients_view.php?id=<?= $p['id'] ?>" target="_blank" class="btn btn-info btn-sm">View Tests</a>
            </td>
        </tr>
    <?php endwhile; ?>
</table>

<!-- Pagination Links -->
<nav>
    <ul class="pagination">
        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                <a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>"><?= $i ?></a>
            </li>
        <?php endfor; ?>
    </ul>
</nav>

<?php include 'templates/footer.php'; ?>

<!-- Delete confirmation code script -->
<script>
    function confirmDelete(id) {
        const password = prompt("Enter your password to confirm deletion:");
        if (password === null) return false; // cancelled

        // send via POST using form (secure method)
        const form = document.createElement("form");
        form.method = "POST";
        form.action = "";

        const idInput = document.createElement("input");
        idInput.type = "hidden";
        idInput.name = "delete_id";
        idInput.value = id;

        const passInput = document.createElement("input");
        passInput.type = "hidden";
        passInput.name = "password";
        passInput.value = password;

        form.appendChild(idInput);
        form.appendChild(passInput);
        document.body.appendChild(form);
        form.submit();
    }
</script>