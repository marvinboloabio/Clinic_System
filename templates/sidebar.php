<div class="col-md-2 bg-dark text-white min-vh-100 p-3 sidebar" id="sidebar">

<h4>Menu</h4>
<hr>

<a href="dashboard.php" class="text-white d-block mb-2 menu-link">
<i class="bi bi-speedometer2"></i> Dashboard
</a>

<a href="patients.php" class="text-white d-block mb-2 menu-link">
<i class="bi bi-person-plus"></i> Patients
</a>

<a href="test.php" class="text-white d-block mb-2 menu-link">
<i class="bi bi-heart-pulse"></i> Laboratory Tests
</a>
<a href="inventory.php" class="text-white d-block mb-2 menu-link">
<i class="bi bi-archive"></i> Inventory
</a>



<?php if(isset($_SESSION['role']) && strtolower(trim($_SESSION['role'])) === 'admin'): ?>
<a href="manage_users.php" class="text-white d-block mb-2 menu-link">
<i class="bi bi-people"></i> Manage Users
</a>
<a href="backup.php" class="text-white d-block mb-2 menu-link">
<i class="bi bi-database"></i> Backup
</a>
<a href="activity_logs.php" class="text-white d-block mb-2 menu-link">
    <i class="bi bi-clock-history"></i> Activity Logs
</a>

<a href="archived_patients.php" class="text-white d-block mb-2 menu-link">
    <i class="bi bi-trash"></i> Archived Tests
</a>

<a href="archived_reports_pro.php" class="text-white d-block mb-2 menu-link">
    <i class="bi bi-trash"></i>Reports
</a>

<?php endif; ?>


<a href="logout.php" class="text-danger d-block mt-4 menu-link">
<i class="bi bi-box-arrow-right"></i> Logout
</a>


</div>

<!-- CONTENT -->
<div class="col-md-10 p-4">
