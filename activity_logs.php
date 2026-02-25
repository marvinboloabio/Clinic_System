<?php
// activity_logs.php
session_start();
include 'config.php'; // your DB connection file

// Optional: make sure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Fetch all activity logs with user names
$query = "
    SELECT al.id, u.name AS user_name, al.activity, al.created_at
    FROM activity_logs al
    LEFT JOIN users u ON al.user_id = u.id
    ORDER BY al.created_at DESC
";

$result = $conn->query($query);
?>


<?php include 'templates/header.php'; ?>
<?php include 'templates/sidebar.php'; ?>
<h2 class="mb-4">Activity Logs</h2>
<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>#</th>
            <th>User</th>
            <th>Activity</th>
            <th>Timestamp</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['user_name']) ?></td>
                    <td><?= htmlspecialchars($row['activity']) ?></td>
                    <td><?= $row['created_at'] ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="4" class="text-center">No activity logs found.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>