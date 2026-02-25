<?php
session_start();
include 'config.php'; // database connection

// CHECK ROLE
if($_SESSION['role'] != 'admin'){
    
    // redirect agad pag hindi admin
    header("Location: dashboard.php");
    exit();
}

// CHECK ID
if(isset($_GET['id'])){

    $id = intval($_GET['id']);

    $sql = "DELETE FROM patients WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if($stmt->execute()){
        header("Location: patients.php?msg=deleted");
        exit();
    }
}
?>
