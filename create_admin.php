<?php
include 'config.php';

$hashed = password_hash("admin123", PASSWORD_DEFAULT);

mysqli_query($conn, "
INSERT INTO users(name,username,password,role)
VALUES(
'System Admin',
'admin',
'$hashed',
'Admin'
)
");

echo "ADMIN CREATED SUCCESS!";
?>
