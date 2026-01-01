<?php
if (session_status() == PHP_SESSION_NONE) { session_start(); } 
require_once 'config.php';
check_login();
$conn = connect_db();

// Fetch audit logs, joining with Users table to show who made the change
$sql = "SELECT A.*, U.login_id 
        FROM Audit A 
        LEFT JOIN Users U ON A.changed_by_user_id = U.user_id 
        ORDER BY A.changed_at DESC";
$result = $conn->query($sql);

include 'header.php';
?>

<div class="container mt-5">
    <h1 class="mb-4">🔍 Audit Log</h1>

    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>Time</th>
                <th>User</th>
                <th>Table</th>
                <th>Record ID</th>
                <th>Field</th>
                <th>Old Value</th>
                <th>New Value</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo date('Y-m-d H:i:s', strtotime($row['changed_at'])); ?></td>
                        <td><?php echo htmlspecialchars($row['login_id'] ?? 'System/Unknown'); ?></td>
                        <td><?php echo htmlspecialchars($row['table_name']); ?></td>
                        <td><?php echo $row['record_id']; ?></td>
                        <td><?php echo htmlspecialchars($row['field_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['old_value']); ?></td>
                        <td><?php echo htmlspecialchars($row['new_value']); ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="7" class="text-center">No audit entries found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>