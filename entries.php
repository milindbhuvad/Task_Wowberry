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
    log_audit('Entries', $delete_id, 'is_deleted', 'FALSE', 'TRUE', $user_id);
    
    // Perform soft delete
    $sql = "UPDATE Entries SET is_deleted = TRUE WHERE entry_id = ?";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("i", $delete_id);
        $stmt->execute();
        $stmt->close();
        header("location: entries.php?msg=deleted");
        exit;
    }
}

// Fetch all active entries
$sql = "SELECT E.*, U.login_id FROM Entries E JOIN Users U ON E.created_by_user_id = U.user_id WHERE E.is_deleted = FALSE ORDER BY E.created_at DESC";
$result = $conn->query($sql);

include 'header.php';
?>

<div class="container mt-5">
    <h1 class="mb-4">📒 Journal Entries</h1>
    <a href="entry_add_edit.php" class="btn btn-success mb-3">➕ Add New Entry</a>
    
    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success">Entry successfully <?php echo htmlspecialchars($_GET['msg']); ?>.</div>
    <?php endif; ?>

    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>Account</th>
                <th>Narration</th>
                <th>Debit</th>
                <th>Credit</th>
                <th>Date</th>
                <th>Created By</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['entry_id']; ?></td>
                        <td><?php echo htmlspecialchars($row['account_name']); ?></td>
                        <td><?php echo substr(htmlspecialchars($row['narration']), 0, 50) . '...'; ?></td>
                        <td class="text-end">$<?php echo number_format($row['debit'], 2); ?></td>
                        <td class="text-end">$<?php echo number_format($row['credit'], 2); ?></td>
                        <td><?php echo date('Y-m-d', strtotime($row['created_at'])); ?></td>
                        <td><?php echo htmlspecialchars($row['login_id']); ?></td>
                        <td>
                            <a href="entry_add_edit.php?id=<?php echo $row['entry_id']; ?>" class="btn btn-sm btn-info me-2">Edit</a>
                            <a href="entries.php?delete_id=<?php echo $row['entry_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this entry? (Soft Delete)');">Delete</a>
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