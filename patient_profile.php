<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if(!isset($_GET['id'])){
    die("Patient not found.");
}

$id = intval($_GET['id']);

$query = $conn->prepare("SELECT * FROM patients WHERE id = ?");
$query->bind_param("i",$id);
$query->execute();

$result = $query->get_result();
$patient = $result->fetch_assoc();

if(!$patient){
    die("Patient does not exist.");
}

// AUTO AGE
$birthday = new DateTime($patient['birthday']);
$today = new DateTime();
$age = $today->diff($birthday)->y;
?>

<?php include 'templates/header.php'; ?>
<?php include 'templates/sidebar.php'; ?>

<div class="container mt-4">

<div class="card shadow-lg border-0">
<div class="card-body">

<h2 class="mb-4">
Patient Profile
</h2>

<div class="row">

<div class="col-md-6">

<h5>Personal Information</h5>
<hr>

<p><strong>Patient Code:</strong> <?= $patient['patient_code'] ?></p>
<p><strong>Name:</strong> <?= $patient['lastname'] ?>, <?= $patient['firstname'] ?></p>
<p><strong>Gender:</strong> <?= $patient['gender'] ?></p>
<p><strong>Birthday:</strong> <?= date("F d, Y", strtotime($patient['birthday'])) ?></p>
<p><strong>Age:</strong> <?= $age ?></p>
<p><strong>Contact:</strong> <?= $patient['contact'] ?></p>
<p><strong>Address:</strong> <?= $patient['address'] ?></p>

</div>

<div class="col-md-6">

<h5>Quick Actions</h5>
<hr>

<a href="#" class="btn btn-success w-100 mb-2">
Add Test Result
</a>

<a href="#" class="btn btn-primary w-100 mb-2">
Add Payment
</a>

<a href="#" onclick="window.print()" class="btn btn-dark w-100">
Print Record
</a>

</div>

</div>
</div>
</div>

</div>

<?php include 'templates/footer.php'; ?>
