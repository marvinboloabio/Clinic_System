<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id'])){
    die("Access Denied");
}

// DELETE ITEM
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    mysqli_query($conn,"DELETE FROM inventory_items WHERE id=$id");
    header("Location: inventory.php");
    exit();
}

$items = mysqli_query($conn,"SELECT * FROM inventory_items ORDER BY item_name ASC");
?>

<?php include 'templates/header.php'; ?>
<?php include 'templates/sidebar.php'; ?>

<h2 class="mb-4">Inventory Management</h2>

<a href="add_item.php" class="btn btn-primary mb-3">
➕ Add New Item
</a>

<table class="table table-bordered table-striped">
<tr>
<th>Item</th>
<th>Category</th>
<th>Stock</th>
<th>Unit</th>
<th>Status</th>
<th>Actions</th>
</tr>

<?php while($row = mysqli_fetch_assoc($items)): ?>

<tr>

<td><?= htmlspecialchars($row['item_name']) ?></td>
<td><?= $row['category'] ?></td>
<td><b><?= $row['stock'] ?></b></td>
<td><?= $row['unit'] ?></td>

<td>
<?php if($row['stock'] <= $row['reorder_level']): ?>
<span class="badge bg-danger">LOW STOCK</span>
<?php else: ?>
<span class="badge bg-success">OK</span>
<?php endif; ?>
</td>

<td>

<a href="add_item.php?id=<?= $row['id'] ?>" 
class="btn btn-warning btn-sm">
Edit
</a>

<a href="stock_in.php?id=<?= $row['id'] ?>" 
class="btn btn-success btn-sm">
Stock In
</a>

<!--<a href="?delete=<?= $row['id'] ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete item?')">
Delete
</a>-->

</td>

</tr>

<?php endwhile; ?>
</table>

<?php include 'templates/footer.php'; ?>
