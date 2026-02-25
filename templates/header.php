<!DOCTYPE html>
<html>
<head>
<title>HEALTH HUB LABORATORY & MEDICAL CLINIC</title>

<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" type="image/jpg" href="logo/logo.jpg">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

body{
overflow-x:hidden;
background:#f4f6fb;
}

/* Sidebar animation */
.sidebar{
width:250px;
transition:.3s;
}

.sidebar.collapsed{
margin-left:-250px;
}

/* Hover effect */
.menu-link{
padding:10px;
border-radius:8px;
transition:.2s;
}

.menu-link:hover{
background:#0d6efd;
padding-left:18px;
}

/* Dashboard cards */
.stat-card{
border:none;
border-radius:16px;
box-shadow:0 10px 25px rgba(0,0,0,.05);
}

</style>

</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-dark px-3">

<button class="btn btn-outline-light" id="toggleSidebar">
<i class="bi bi-list"></i>
</button>

<span class="navbar-brand ms-2">🔥 Health Hub Laboratory & Medical Clinic</span>

<div class="text-white">
<?= $_SESSION['name'] ?>
</div>

</nav>

<div class="container-fluid">
<div class="row">
