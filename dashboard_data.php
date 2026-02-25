<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id'])){
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

// Get user role
$user_id = $_SESSION['user_id'];
$res = mysqli_query($conn, "SELECT role FROM users WHERE id=$user_id");
$user = mysqli_fetch_assoc($res);
$isAdmin = (strtolower($user['role']) === 'admin'); // Case-insensitive check

// Prepare last 7 days
$labels = [];
$patientsData = [];
$revenueData = [];

for($i=6; $i>=0; $i--){
    $date = date('Y-m-d', strtotime("-$i days"));
    $labels[] = date('M d', strtotime($date));

    // Patients count per day
    $pRes = mysqli_query($conn, "SELECT COUNT(*) AS total FROM patients WHERE DATE(created_at)='$date'");
    $patientsData[] = intval(mysqli_fetch_assoc($pRes)['total']);

    // Revenue per day (only admin)
    if($isAdmin){
        $rRes = mysqli_query($conn, "
            SELECT SUM(tt.price) AS total
            FROM transaction_tests tt
            JOIN transactions t ON tt.transaction_id = t.id
            WHERE DATE(t.created_at)='$date'
        ");
        $revenueData[] = floatval(mysqli_fetch_assoc($rRes)['total'] ?? 0);
    }
}

// Totals
$totalPatientsRes = mysqli_query($conn, "SELECT COUNT(*) AS total FROM patients");
$totalPatients = intval(mysqli_fetch_assoc($totalPatientsRes)['total']);

$totalTestsRes = mysqli_query($conn, "SELECT COUNT(*) AS total FROM transactions");
$totalTests = intval(mysqli_fetch_assoc($totalTestsRes)['total']);

$data = [
    'totalPatients' => $totalPatients,
    'totalTests' => $totalTests,
    'labels' => $labels,
    'patientsData' => $patientsData
];

// Include revenue only for admin
if($isAdmin){
    $revenueRes = mysqli_query($conn, "
        SELECT SUM(tt.price) AS total
        FROM transaction_tests tt
        JOIN transactions t ON tt.transaction_id = t.id
    ");
    $data['revenue'] = floatval(mysqli_fetch_assoc($revenueRes)['total'] ?? 0);
    $data['revenueData'] = $revenueData;
}

header('Content-Type: application/json');
echo json_encode($data);
