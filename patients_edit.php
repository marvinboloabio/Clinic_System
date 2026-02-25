<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id'])){
    die("Access Denied");
}

if(!isset($_GET['id'])){
    die("No patient selected.");
}

$id = $_GET['id'];

// Fetch patient info
$patient_query = mysqli_query($conn,"SELECT * FROM patients WHERE id=$id");
$patient = mysqli_fetch_assoc($patient_query);

// Handle Save Edit
if(isset($_POST['save'])){
    $fullname = mysqli_real_escape_string($conn,$_POST['fullname']);
    $gender = $_POST['gender'];
    $contact = mysqli_real_escape_string($conn,$_POST['contact']);
    $region = $_POST['region'];
$province = $_POST['province'];
$municipality = $_POST['municipality'];
$barangay = $_POST['barangay'];
$purok_sitio = mysqli_real_escape_string($conn,$_POST['purok_sitio']);

   mysqli_query($conn,"INSERT INTO patients (patient_code, fullname, age, birthdate, gender, region, province, municipality, barangay, purok_sitio, contact, created_at)
VALUES ('$patient_code','$fullname','$age','$birthdate','$gender','$region','$province','$municipality','$barangay','$purok_sitio','$contact',NOW())");

    header("Location: patients.php");
    exit();
}
?>

<?php include 'templates/header.php'; ?>
<?php include 'templates/sidebar.php'; ?>

<h2>Edit Patient</h2>

<div class="card p-4">
<form method="POST" class="row g-3">
    <div class="col-md-4">
        <input type="text" name="fullname" class="form-control" value="<?= htmlspecialchars($patient['fullname']) ?>" required>
    </div>
    <div class="col-md-2">
        <select name="gender" class="form-control" required>
            <option value="Male" <?= $patient['gender']=='Male'?'selected':'' ?>>Male</option>
            <option value="Female" <?= $patient['gender']=='Female'?'selected':'' ?>>Female</option>
        </select>
    </div>
    <div class="col-md-3">
        <input type="text" name="contact" class="form-control" value="<?= htmlspecialchars($patient['contact']) ?>">
    </div>
    <div class="col-md-2">
        <button type="submit" name="save" class="btn btn-success w-100">Save Changes</button>
    </div>
</form>
</div>

<?php include 'templates/footer.php'; ?>
