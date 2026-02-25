<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id'])){
    die("Access Denied");
}

/* =============================
   VALIDATE ID
============================= */
if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    die("Invalid patient ID");
}

$id = intval($_GET['id']);

/* =============================
   GET PATIENT
============================= */
$stmt = $conn->prepare("SELECT * FROM patients WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    die("Patient not found");
}

$patient = $result->fetch_assoc();

/* =============================
   GET LATEST TRANSACTION
============================= */
$stmt = $conn->prepare("
SELECT * FROM transactions
WHERE patient_id=?
ORDER BY created_at DESC
LIMIT 1
");
$stmt->bind_param("i",$id);
$stmt->execute();
$transaction = $stmt->get_result()->fetch_assoc();

$total = 0;
$tests = null;

if($transaction){
    $stmt = $conn->prepare("
    SELECT t.test_name, tt.price
    FROM transaction_tests tt
    JOIN tests t ON tt.test_id=t.id
    WHERE tt.transaction_id=?
    ");
    $stmt->bind_param("i",$transaction['id']);
    $stmt->execute();
    $tests = $stmt->get_result();
}


$authorized = " "; // default blank line

if(!empty($patient['uid'])){
    $uid = (int)$patient['uid'];
    $stmt = $conn->prepare("SELECT name FROM users WHERE id = ?");
    if($stmt){
        $stmt->bind_param("i", $uid);
        $stmt->execute();
        $result = $stmt->get_result();
        if($result && $result->num_rows > 0){
            $u = $result->fetch_assoc();
            $authorized = htmlspecialchars($u['name']);
        }
        $stmt->close();
    }
}


?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Patient Form</title>
<link rel="icon" type="image/jpg" href="logo/logo.jpg">

<style>
body{
    font-family: Arial;
    background:#f4f6f9;
}

.paper{
    width:210mm;
    min-height:297mm;
    margin:auto;
    background:white;
    padding:25px;
    border:1px solid #ddd;
}

.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    border-bottom:3px solid #000;
    padding-bottom:12px;
}

.clinic-info{
    display:flex;
    align-items:center;
    gap:15px;
}

.logo{
    width:70px;
    height:70px;
    object-fit:contain;
}

.clinic-name{
    font-size:24px;
    font-weight:bold;
}

.section-title{
    background:#e9ecef;
    padding:6px;
    margin-top:15px;
    font-weight:bold;
}

.grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:8px;
}

.field{
    border:1px solid #ccc;
    padding:6px;
    min-height:45px;
}

label{
    font-size:12px;
    color:gray;
}

.value{
    font-weight:bold;
}

.print-btn{
    margin:20px auto;
    display:block;
    padding:10px 25px;
    background:#007bff;
    color:white;
    border:none;
    cursor:pointer;
}

@media print{
.print-btn{display:none;}
body{background:white;}
.paper{border:none;}
}
</style>
</head>

<body>

<button class="print-btn" onclick="window.print()">Print Patient Form</button>

<div class="paper">

<!-- HEADER -->
<div class="header">
<div class="clinic-info">
<img src="assets/logo.jpg" class="logo">

<div>
<div class="clinic-name">HEALTH HUB LABORATORY</div>
<small>
Allah Valley Drive, Matinong Bldg. Pob. Surallah, So. Cot. | 0947-3719-824
</small>
</div>
</div>

<div>
<b>Patient Code:</b> <?= htmlspecialchars($patient['patient_code']) ?><br>
<b>Date:</b> <?= date('m/d/Y') ?>
</div>
</div>

<!-- GENERAL INFO -->
<div class="section-title">PATIENT GENERAL INFORMATION</div>

<div class="grid">

<div class="field">
<label>Full Name</label>
<div class="value"><?= htmlspecialchars($patient['fullname']) ?></div>
</div>

<div class="field">
<label>Birthday</label>
<div class="value"><?= htmlspecialchars($patient['birthdate']) ?></div>
</div>

<div class="field">
<label>Age</label>
<div class="value"><?= htmlspecialchars($patient['age']) ?></div>
</div>

<div class="field">
<label>Gender</label>
<div class="value"><?= htmlspecialchars($patient['gender']) ?></div>
</div>

<div class="field" style="grid-column:span 4;">
<label>Address</label>
<div class="value">
<?= htmlspecialchars(implode(", ", array_filter([
$patient['purok_sitio'],
$patient['barangay'],
$patient['municipality'],
$patient['province'],
$patient['region']
]))) ?>
</div>
</div>

<div class="field">
<label>Contact</label>
<div class="value"><?= htmlspecialchars($patient['contact']) ?></div>
</div>

</div>

<!-- TESTS -->
<div class="section-title">LABORATORY TESTS</div>

<table width="100%" border="1" cellspacing="0" cellpadding="6">
<tr>
<th>Test Name</th>
<th>Price</th>
</tr>

<?php if($tests && $tests->num_rows>0): ?>
<?php while($t=$tests->fetch_assoc()):
$total += $t['price']; ?>
<tr>
<td><?= htmlspecialchars($t['test_name']) ?></td>
<td>₱<?= number_format($t['price'],2) ?></td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr><td colspan="2" align="center">No tests found</td></tr>
<?php endif; ?>

<tr>
<td align="right"><b>Total</b></td>
<td><b>₱<?= number_format($total,2) ?></b></td>
</tr>
</table>

<!-- SIGNATURE -->
<div style="margin-top:60px; display:flex; justify-content:space-between;">

<div style="text-align:center;">
<div style="width:220px;border-bottom:1px solid black;margin:auto;"></div>
Patient Signature
</div>

<div style="text-align:center;">
<div style="width:220px;border-bottom:1px solid black;margin:auto;font-weight:bold;">
<?= $authorized ?>
</div>
Prepared By:
</div>

</div>

</div>
</body>
</html>
