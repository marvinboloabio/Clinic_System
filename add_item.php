<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    die("Access Denied");
}

$id = null;
$editMode = false;
$item = [
    'item_name' => '',
    'category' => '',
    'stock' => '',
    'unit' => '',
    'reorder_level' => 10
];

/* =========================
   GET CATEGORIES
========================= */
$categories = [];
$sql = "SELECT DISTINCT category FROM tests ORDER BY category ASC";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $categories[] = $row['category'];
    }
}

/* =========================
   CHECK EDIT MODE
========================= */
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $editMode = true;

    $res = $conn->query("SELECT * FROM inventory_items WHERE id=$id");
    if ($res->num_rows > 0) {
        $item = $res->fetch_assoc();
    } else {
        die("Item not found");
    }
}

/* =========================
   SAVE OR UPDATE
========================= */
if (isset($_POST['save'])) {

    $name = mysqli_real_escape_string($conn, $_POST['item_name']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $stock = intval($_POST['stock']);
    $unit = mysqli_real_escape_string($conn, $_POST['unit']);
    $reorder = intval($_POST['reorder_level']);
    $user_id = $_SESSION['user_id']; // current logged-in user

    if (isset($_POST['id']) && $_POST['id'] != '') {

        $id = intval($_POST['id']);
        $user_id = $_SESSION['user_id'];

        // GET OLD DATA
        $old = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM inventory_items WHERE id=$id"));

        // UPDATE QUERY
        mysqli_query($conn, "
        UPDATE inventory_items SET
        item_name='$name',
        category='$category',
        stock=$stock,
        unit='$unit',
        reorder_level=$reorder
        WHERE id=$id
    ");

        // CHECK CHANGES
        $changes = [];

        if ($old['item_name'] != $name)
            $changes[] = "Name: '{$old['item_name']}' → '$name'";

        if ($old['category'] != $category)
            $changes[] = "Category: '{$old['category']}' → '$category'";

        if ($old['stock'] != $stock)
            $changes[] = "Stock: {$old['stock']} → $stock";

        if ($old['unit'] != $unit)
            $changes[] = "Unit: '{$old['unit']}' → '$unit'";

        if ($old['reorder_level'] != $reorder)
            $changes[] = "Reorder Level: {$old['reorder_level']} → $reorder";

        // BUILD ACTIVITY MESSAGE
        if (!empty($changes)) {

            $activity = "Updated item '{$old['item_name']}': " . implode(", ", $changes);

            $stmt = $conn->prepare("INSERT INTO activity_logs (user_id, activity, created_at) VALUES (?, ?, NOW())");
            $stmt->bind_param("is", $user_id, $activity);
            $stmt->execute();
        }
    } else {
        // INSERT
        mysqli_query($conn, "
            INSERT INTO inventory_items
            (item_name,category,stock,unit,reorder_level)
            VALUES
            ('$name','$category',$stock,'$unit',$reorder)
        ");

        $new_id = mysqli_insert_id($conn);

        // Log activity
        $activity = "Added new inventory item: $name (ID: $new_id)";
        mysqli_query($conn, "INSERT INTO activity_logs (user_id, activity, created_at) VALUES ($user_id, '$activity', NOW())");
    }

    header("Location: inventory.php");
    exit();
}
?>

<?php include 'templates/header.php'; ?>
<?php include 'templates/sidebar.php'; ?>

<h2><?= $editMode ? "Edit" : "Add" ?> Inventory Item</h2>

<div class="card p-4">
    <form method="POST" class="row g-3">

        <input type="hidden" name="id" value="<?= $id ?>">

        <div class="col-md-6">
            <input type="text" name="item_name"
                class="form-control"
                placeholder="Item Name"
                value="<?= htmlspecialchars($item['item_name']) ?>"
                required>
        </div>

        <div class="col-md-6">
            <select name="category" class="form-control" required>
                <option value="">Select Category</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= htmlspecialchars($cat) ?>"
                        <?= $item['category'] == $cat ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-4">
            <input type="number" name="stock"
                class="form-control"
                placeholder="Initial Stock"
                value="<?= $item['stock'] ?>"
                required>
        </div>

        <div class="col-md-4">
            <input type="text" name="unit"
                class="form-control"
                placeholder="Unit (pcs, box, ml)"
                value="<?= htmlspecialchars($item['unit']) ?>">
        </div>

        <div class="col-md-4">
            <input type="number" name="reorder_level"
                class="form-control"
                value="<?= $item['reorder_level'] ?>">
        </div>

        <div class="col-md-3">
            <button class="btn btn-primary w-100" name="save">
                <?= $editMode ? "Update Item" : "Save Item" ?>
            </button>
        </div>

    </form>
</div>

<?php include 'templates/footer.php'; ?>