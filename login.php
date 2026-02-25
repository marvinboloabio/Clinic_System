<?php
session_start();
include 'config.php';

if(isset($_POST['login'])){

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($conn,"SELECT * FROM users WHERE username='$username'");

if(mysqli_num_rows($query) > 0){

$user = mysqli_fetch_assoc($query);

if(password_verify($password, $user['password'])){

$_SESSION['user_id'] = $user['id'];
$_SESSION['name'] = $user['name'];
$_SESSION['role'] = $user['role'];

header("Location: dashboard.php");
exit();

}else{
$error = "Invalid password!";
}

}else{
$error = "User not found!";
}

}
?>

<!DOCTYPE html>
<html>
<head>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="icon" type="image/jpg" href="logo/logo.jpg">

<style>

body{
height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:linear-gradient(135deg,#4f46e5,#06b6d4);
}

.login-card{
width:380px;
padding:35px;
border-radius:20px;
background:white;
box-shadow:0 20px 40px rgba(0,0,0,.2);
}

</style>

</head>
<body>

<div class="login-card">

<h3 class="mb-4 text-center">Clinic Management System</h3>

<?php if(isset($error)): ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<form method="POST">

<input name="username" class="form-control mb-3" placeholder="Username" required>

<input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

<button name="login" class="btn btn-primary w-100">
Login
</button>

</form>

</div>

</body>
</html>
