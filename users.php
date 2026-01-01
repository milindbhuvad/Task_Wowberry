<?php
if (session_status() == PHP_SESSION_NONE) { session_start(); } 
require_once 'config.php';
check_login();
$conn = connect_db();

$user_id = $_SESSION['user_id'];

// --- Soft Deletion Logic ---
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);

    // Log the action first
    log_audit('Users', $delete_id, 'is_active', 1, 0, $user_id);
   
    // Perform soft delete
    $sql = "UPDATE Users SET is_active = 0 WHERE user_id = ?";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("i", $delete_id);
        $stmt->execute();
        $stmt->close();
        header("location: users.php?msg=deleted");
        exit;
    }
}

// Fetch all active entries
$sql = "SELECT * FROM Users WHERE is_active = 1 ORDER BY user_id ASC";
$result = $conn->query($sql);

include 'header.php';
?>

<div class="container mt-5">
    <h1 class="mb-4">📒 Users List</h1>
    <a href="user_add_edit.php" class="btn btn-success mb-3">➕ Add New User</a>
    
    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success">User successfully <?php echo htmlspecialchars($_GET['msg']); ?>.</div>
    <?php endif; ?>

    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>Login ID</th>
                <th>Full Name</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['user_id']; ?></td>
                        <td><?php echo htmlspecialchars($row['login_id']); ?></td>
                        <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                        <td><?php echo date('Y-m-d', strtotime($row['created_at'])); ?></td>
                        <td>
                            <a href="user_add_edit.php?id=<?php echo $row['user_id']; ?>" class="btn btn-sm btn-info me-2">Edit</a>
                            <a href="users.php?delete_id=<?php echo $row['user_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this user? (Soft Delete)');">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="8" class="text-center">No active entries found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>