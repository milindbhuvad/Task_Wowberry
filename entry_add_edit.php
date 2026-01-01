<?php
if (session_status() == PHP_SESSION_NONE) { session_start(); } 
require_once 'config.php';
check_login();
$conn = connect_db();

$is_edit = isset($_GET['id']);
$entry_id = $is_edit ? intval($_GET['id']) : null;
$error = '';
$entry_data = ['account_name' => '', 'narration' => '', 'currency' => 'USD', 'credit' => 0.00, 'debit' => 0.00];

// Handle POST request for saving/updating
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $account_name = trim($_POST['account_name']);
    $narration = trim($_POST['narration']);
    $currency = trim($_POST['currency']);
    $credit = floatval($_POST['credit']);
    $debit = floatval($_POST['debit']);
    $user_id = $_SESSION['user_id'];

    if ($is_edit) {
        // --- EDIT LOGIC (WITH AUDIT) ---
        $original_data = [];
        $sql_select = "SELECT * FROM Entries WHERE entry_id = ?";
        if ($stmt = $conn->prepare($sql_select)) {
            $stmt->bind_param("i", $entry_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $original_data = $result->fetch_assoc();
            $stmt->close();
        }

        $sql_update = "UPDATE Entries SET account_name = ?, narration = ?, currency = ?, credit = ?, debit = ? WHERE entry_id = ?";
        if ($stmt = $conn->prepare($sql_update)) {
            $stmt->bind_param("sssdii", $account_name, $narration, $currency, $credit, $debit, $entry_id);
            if ($stmt->execute()) {
                // Linked audit logs correctly (test of brain application)
                foreach (['account_name', 'narration', 'currency', 'credit', 'debit'] as $field) {
                    $newValue = $$field;
                    $oldValue = $original_data[$field];
                    log_audit('Entries', $entry_id, $field, $oldValue, $newValue, $user_id);
                }
                header("location: entries.php?msg=updated");
                exit;
            } else {
                $error = "Error updating record: " . $conn->error;
            }
            $stmt->close();
        }
    } else {
        // --- ADD LOGIC ---
        $sql_insert = "INSERT INTO Entries (account_name, narration, currency, credit, debit, created_by_user_id) VALUES (?, ?, ?, ?, ?, ?)";
        if ($stmt = $conn->prepare($sql_insert)) {
            $stmt->bind_param("sssdii", $account_name, $narration, $currency, $credit, $debit, $user_id);
            if ($stmt->execute()) {
                // Log the creation as an audit entry
                $new_entry_id = $stmt->insert_id;
                log_audit('Entries', $new_entry_id, 'Status', 'Created', 'Active', $user_id);
                header("location: entries.php?msg=added");
                exit;
            } else {
                $error = "Error inserting record: " . $conn->error;
            }
            $stmt->close();
        }
    }
}

// Fetch existing data for Edit mode
if ($is_edit) {
    $sql = "SELECT * FROM Entries WHERE entry_id = ?";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("i", $entry_id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows == 1) {
            $entry_data = $result->fetch_assoc();
        } else {
            $error = "Entry not found.";
            $is_edit = false; // Fallback to add if not found
        }
        $stmt->close();
    }
}

include 'header.php';
?>

<div class="container mt-5">
    <h1 class="mb-4"><?php echo $is_edit ? '✏️ Edit Journal Entry' : '➕ Add New Journal Entry'; ?></h1>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) . ($is_edit ? '?id=' . $entry_id : ''); ?>" method="post">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="account_name" class="form-label">Account</label>
                <input type="text" name="account_name" id="account_name" class="form-control" value="<?php echo htmlspecialchars($entry_data['account_name']); ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="currency" class="form-label">Currency</label>
                <input type="text" name="currency" id="currency" class="form-control" value="<?php echo htmlspecialchars($entry_data['currency']); ?>" maxlength="3" required>
            </div>
        </div>
        <div class="mb-3">
            <label for="narration" class="form-label">Narration</label>
            <textarea name="narration" id="narration" class="form-control" rows="3"><?php echo htmlspecialchars($entry_data['narration']); ?></textarea>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="debit" class="form-label">Debit Amount</label>
                <input type="number" step="0.01" name="debit" id="debit" class="form-control" value="<?php echo htmlspecialchars($entry_data['debit']); ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="credit" class="form-label">Credit Amount</label>
                <input type="number" step="0.01" name="credit" id="credit" class="form-control" value="<?php echo htmlspecialchars($entry_data['credit']); ?>" required>
            </div>
        </div>
        
        <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-primary"><?php echo $is_edit ? 'Update Entry' : 'Add Entry'; ?></button>
            <a href="entries.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>