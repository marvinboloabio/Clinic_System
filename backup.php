<?php
session_start();
include 'config.php';

// Only admin
if(!isset($_SESSION['role']) || strtolower(trim($_SESSION['role'])) !== 'admin'){
    die("Access Denied");
}

// Database credentials
$host = 'localhost';
$user = 'root';
$pass = ''; // blank for XAMPP default
$db   = 'clinic_system_db';

// Backup folder
$backupFolder = 'D:\\xampp\\htdocs\\clinic_system\\backups\\';
if(!is_dir($backupFolder)){
    mkdir($backupFolder, 0755, true);
}

// Backup filename with timestamp
$filename = $backupFolder . 'clinic_backup_' . date('Y-m-d_H-i-s') . '.sql';

// Path to mysqldump.exe
$mysqldump = 'D:\\xampp\\mysql\\bin\\mysqldump.exe';

// Build command
$command = "\"$mysqldump\" --user=$user --password=\"$pass\" --host=$host $db > \"$filename\" 2>&1";

// Execute command
exec($command, $output, $return_var);

// Debug output if fails
if($return_var === 0){
    echo "<script>
        alert('Backup successful! File saved in backups folder.');
        window.location.href='dashboard.php';
    </script>";
} else {
    echo "<pre>Backup failed! Output:\n";
    print_r($output);
    echo "</pre>";
}
?>
