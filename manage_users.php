<?php
session_start();
include 'config.php';

// Admin-only
if(!isset($_SESSION['role']) || strtolower(trim($_SESSION['role'])) !== 'admin'){
    die("Access Denied");
}

// Add User
if(isset($_POST['add'])){
    $name = mysqli_real_escape_string($conn,$_POST['name']);
    $username = mysqli_real_escape_string($conn,$_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = strtolower(trim($_POST['role']));
    mysqli_query($conn,"INSERT INTO users (name,username,password,role) VALUES ('$name','$username','$password','$role')");
    header("Location: manage_users.php");
    exit();
}

// Edit User
if(isset($_POST['edit'])){
    $id = $_POST['id'];
    $name = mysqli_real_escape_string($conn,$_POST['name']);
    $username = mysqli_real_escape_string($conn,$_POST['username']);
    $role = strtolower(trim($_POST['role']));
    mysqli_query($conn,"UPDATE users SET name='$name', username='$username', role='$role' WHERE id=$id");
    header("Location: manage_users.php");
    exit();
}

// Delete User
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    if($id != $_SESSION['user_id']){
        mysqli_query($conn,"DELETE FROM users WHERE id=$id");
    }
    header("Location: manage_users.php");
    exit();
}

// Fetch Users
$users = mysqli_query($conn,"SELECT * FROM users ORDER BY id DESC");
?>

<?php include 'templates/header.php'; ?>
<?php include 'templates/sidebar.php'; ?>

<h2 class="mb-4">Manage Users</h2>

<!-- Add User Form -->
<form method="POST" class="row g-3 mb-4">
    <div class="col-md-3">
        <input name="name" class="form-control" placeholder="Full Name" required>
    </div>
    <div class="col-md-2">
        <input name="username" class="form-control" placeholder="Username" required>
    </div>
    <div class="col-md-2">
        <input type="password" name="password" class="form-control" placeholder="Password" required>
    </div>
    <div class="col-md-2">
        <select name="role" class="form-control" required>
            <option value="admin">Admin</option>
            <option value="staff">Staff</option>
        </select>
    </div>
    <div class="col-md-2">
        <button name="add" class="btn btn-primary w-100">Add User</button>
    </div>
</form>

<!-- Users Table -->
<table class="table table-bordered table-striped">
<tr>
<th>Name</th>
<th>Username</th>
<th>Role</th>
<th>Actions</th>
</tr>

<?php while($u = mysqli_fetch_assoc($users)): ?>
<tr>
<form method="POST" class="row g-0">
    <td>
        <input type="hidden" name="id" value="<?= $u['id'] ?>">
        <input type="text" name="name" value="<?= htmlspecialchars($u['name']) ?>" class="form-control" required>
    </td>
    <td>
        <input type="text" name="username" value="<?= htmlspecialchars($u['username']) ?>" class="form-control" required>
    </td>
    <td>
        <select name="role" class="form-control">
            <option value="admin" <?= $u['role']=='admin'?'selected':'' ?>>Admin</option>
            <option value="staff" <?= $u['role']=='staff'?'selected':'' ?>>Staff</option>
        </select>
    </td>
    <td>
        <?php if($u['id'] != $_SESSION['user_id']): ?>
        <button type="submit" name="edit" class="btn btn-success btn-sm">Save</button>
        <a href="?delete=<?= $u['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this user?')">Delete</a>
        <?php else: ?>
        <span class="text-muted">Current User</span>
        <?php endif; ?>
    </td>
</form>
</tr>
<?php endwhile; ?>
</table>

<?php include 'templates/footer.php'; ?>
