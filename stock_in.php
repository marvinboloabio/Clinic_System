<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id'])){
    die("Access Denied");
}

$id = intval($_GET['id']);
$item = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM inventory_items WHERE id=$id"));

if(isset($_POST['add_stock'])){

    $qty = intval($_POST['qty']);
    $user_id = $_SESSION['user_id']; // current logged-in user

    // Update stock
    mysqli_query($conn,"
        UPDATE inventory_items
        SET stock = stock + $qty
        WHERE id=$id
    ");

    // Add inventory log
    mysqli_query($conn,"
        INSERT INTO inventory_logs(item_id,qty,type,note)
        VALUES($id,$qty,'IN','Restocked')
    ");

    // Get item info for activity log
    $item_row = mysqli_fetch_assoc(mysqli_query($conn,"SELECT item_name FROM inventory_items WHERE id=$id"));
    $item_name = $item_row['item_name'] ?? "Unknown Item";

    // Log activity
    $activity = "Restocked inventory item: $item_name by $qty units";
    mysqli_query($conn, "INSERT INTO activity_logs (user_id, activity, created_at) VALUES ($user_id, '$activity', NOW())");

    header("Location: inventory.php");
    exit();
}
?>

<?php include 'templates/header.php'; ?>
<?php include 'templates/sidebar.php'; ?>

<h2>Stock In — <?= $item['item_name'] ?></h2>

<div class="card p-4">
<form method="POST">

<label>Add Quantity</label>

<input type="number"
name="qty"
class="form-control mb-3"
required>

<button class="btn btn-success"
name="add_stock">
Add Stock
</button>

</form>
</div>

<?php include 'templates/footer.php'; ?>
