<?php
session_start();
include 'functions.php';

//////////////////////////////////////
// ROLE ACCESS (ADMIN + STAFF ONLY)
//////////////////////////////////////

if(!isset($_SESSION['role'])){
    header("Location: login.php");
    exit();
}

$role = strtolower(trim($_SESSION['role']));

if($role !== 'admin' && $role !== 'staff'){
    header("Location: dashboard.php");
    exit();
}

//////////////////////////////////////
// ADD TEST (ADMIN + STAFF)
//////////////////////////////////////

if(isset($_POST['add'])){
    addTest($_POST['test_name'], $_POST['category'], $_POST['price']);
    header("Location: test.php");
    exit();
}

//////////////////////////////////////
// EDIT TEST (ADMIN + STAFF)
//////////////////////////////////////

if(isset($_POST['edit'])){
    updateTest($_POST['id'], $_POST['test_name'], $_POST['category'], $_POST['price']);
    header("Location: test.php");
    exit();
}

//////////////////////////////////////
// DELETE TEST (ADMIN ONLY 🔥)
//////////////////////////////////////

if(isset($_GET['delete'])){

    if($role !== 'admin'){
        header("Location: test.php?error=unauthorized");
        exit();
    }

    deleteTest($_GET['delete']);
    header("Location: test.php?msg=deleted");
    exit();
}

//////////////////////////////////////
// FILTER + SEARCH
//////////////////////////////////////

$search = isset($_GET['search']) ? trim($_GET['search']) : "";
$categoryFilter = isset($_GET['category']) ? trim($_GET['category']) : "";

$query = "SELECT * FROM tests WHERE 1=1";

if($search != ""){
    $searchSafe = mysqli_real_escape_string($conn,$search);
    $query .= " AND test_name LIKE '%$searchSafe%'";
}

if($categoryFilter != ""){
    $catSafe = mysqli_real_escape_string($conn,$categoryFilter);
    $query .= " AND category='$catSafe'";
}

$query .= " ORDER BY category ASC, category ASC";

$tests = mysqli_query($conn,$query);

$categories = [
    "Hematology",
    "Serology",
    "Chemistry",
    "Clinical Microscopy",
    "Others"
];
?>

<?php include 'templates/header.php'; ?>
<?php include 'templates/sidebar.php'; ?>

<h2 class="mb-4">Laboratory Tests</h2>

<!-- ALERTS -->
<?php if(isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
<div class="alert alert-success">
    Test deleted successfully.
</div>
<?php endif; ?>

<?php if(isset($_GET['error'])): ?>
<div class="alert alert-danger">
    Unauthorized action detected.
</div>
<?php endif; ?>


<!-- ADD TEST -->
<form method="POST" class="row g-3 mb-4">

    <div class="col-md-4">
        <input type="text" name="test_name" class="form-control" placeholder="Test Name" required>
    </div>

    <div class="col-md-3">
        <select name="category" class="form-control" required>
            <option value="">Select Category</option>
            <?php foreach($categories as $cat): ?>
                <option><?= $cat ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="col-md-3">
        <input type="number" name="price" class="form-control" placeholder="Price" step="0.01" required>
    </div>

    <div class="col-md-2">
        <button name="add" class="btn btn-primary w-100">
            Add Test
        </button>
    </div>

</form>


<!-- FILTER + SEARCH -->
<form method="GET" class="row mb-3 g-2">

    <div class="col-md-4">
        <input 
            type="text" 
            name="search"
            value="<?= htmlspecialchars($search) ?>"
            placeholder="Search test..."
            class="form-control">
    </div>

    <div class="col-md-3">
        <select name="category" class="form-control">
            <option value="">All Categories</option>
            <?php foreach($categories as $cat): ?>
                <option 
                    value="<?= $cat ?>"
                    <?= ($categoryFilter == $cat) ? 'selected' : '' ?>>
                    <?= $cat ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="col-md-2">
        <button class="btn btn-success w-100">
            Filter
        </button>
    </div>

    <div class="col-md-2">
        <a href="test.php" class="btn btn-secondary w-100">
            Reset
        </a>
    </div>

</form>


<!-- SCROLLABLE TABLE -->
<div style="
    max-height:420px;
    overflow-y:auto;
    border:1px solid #ddd;
">

<table class="table table-bordered table-hover mb-0">

<thead style="
    position:sticky;
    top:0;
    background:#343a40;
    color:white;
    z-index:10;
">
<tr>
<th>Test</th>
<th>Category</th>
<th>Price</th>
<th width="180">Actions</th>
</tr>
</thead>

<tbody>

<?php if(mysqli_num_rows($tests) > 0): ?>
<?php while($t = mysqli_fetch_assoc($tests)): ?>
<tr>

<form method="POST">

<td>
    <input type="hidden" name="id" value="<?= $t['id'] ?>">
    <input type="text" 
           name="test_name" 
           value="<?= htmlspecialchars($t['test_name']) ?>" 
           class="form-control" required>
</td>

<td>
<select name="category" class="form-control">
<?php foreach($categories as $cat):
    $selected = ($t['category'] == $cat) ? 'selected' : '';
?>
<option <?= $selected ?>><?= $cat ?></option>
<?php endforeach; ?>
</select>
</td>

<td>
    <input type="number" 
           step="0.01"
           name="price"
           value="<?= $t['price'] ?>"
           class="form-control" required>
</td>

<td>
    <button type="submit" name="edit" class="btn btn-success btn-sm">
        Save
    </button>

    <!-- DELETE BUTTON (ADMIN ONLY) -->
    <?php if($role === 'admin'): ?>
        <a href="?delete=<?= $t['id'] ?>"
           class="btn btn-danger btn-sm"
           onclick="return confirm('Delete this test?')">
           Delete
        </a>
    <?php endif; ?>

</td>

</form>

</tr>
<?php endwhile; ?>
<?php else: ?>

<tr>
<td colspan="4" class="text-center">
No tests found.
</td>
</tr>

<?php endif; ?>

</tbody>
</table>

</div>

<?php include 'templates/footer.php'; ?>
