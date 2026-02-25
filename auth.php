<?php

session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: /clinic_system/login.php");
    exit();
}
?>
