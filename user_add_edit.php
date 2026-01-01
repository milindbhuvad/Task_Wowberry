<?php
if (session_status() == PHP_SESSION_NONE) { session_start(); } 
require_once 'config.php';
check_login();
$conn = connect_db();

$is_edit = isset($_GET['id']);
$user_id = $is_edit ? intval($_GET['id']) : null;
$error = '';
$entry_data = ['login_id' => '', 'full_name' => '', 'password' => ''];

// Handle POST request for saving/updating
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if(isset($_POST['login_id'])){ $login_id = trim($_POST['login_id']); }
    $full_name = trim($_POST['full_name']);
    if(isset($_POST['password'])) {
        $password = trim($_POST['password']);
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    }
    // $user_id = $_SESSION['user_id'];

    if ($is_edit) {
        // --- EDIT LOGIC (WITH AUDIT) ---
        $original_data = [];
        $sql_select = "SELECT * FROM Users WHERE user_id = ?";
        if ($stmt = $conn->prepare($sql_select)) {
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $original_data = $result->fetch_assoc();
            $stmt->close();
        }

        $sql_update = "UPDATE Users SET full_name = ? WHERE user_id = ?";
        if ($stmt = $conn->prepare($sql_update)) {
            $stmt->bind_param("si", $full_name, $user_id);
            if ($stmt->execute()) {
                // Linked audit logs correctly (test of brain application)
                foreach (['full_name'] as $field) {
                    $newValue = $$field;
                    $oldValue = $original_data[$field];
                    log_audit('Users', $user_id, $field, $oldValue, $newValue, $user_id);
                }
                header("location: users.php?msg=updated");
                exit;
            } else {
                $error = "Error updating record: " . $conn->error;
            }
            $stmt->close();
        }
    } else {
        // --- ADD LOGIC ---
        $sql_check = "SELECT user_id FROM users WHERE login_id = ?";
        $check_stmt = $conn->prepare($sql_check);
        $check_stmt->bind_param("s", $login_id);
        $check_stmt->execute();
        $check_stmt->store_result();
        if ($check_stmt->num_rows > 0) {
            // Duplicate found, set error and prevent insertion
            $error = "Error: The Login ID **'{$login_id}'** is already taken. Please choose a different one.";
            // IMPORTANT: Repopulate entry_data for the form to retain user input
            $entry_data = ['login_id' => $login_id, 'full_name' => $full_name, 'password' => $password]; 
        } else {
            $sql_insert = "INSERT INTO users (login_id, full_name, password_hash) VALUES (?, ?, ?)";
            if ($stmt = $conn->prepare($sql_insert)) {
                $stmt->bind_param("sss", $login_id, $full_name, $hashed_password);
                if ($stmt->execute()) {
                    // Log the creation as an audit entry
                    $new_entry_id = $stmt->insert_id;
                    log_audit('Users', $new_entry_id, 'Status', 'Created', 'Active', $user_id);
                    header("location: users.php?msg=added");
                    exit;
                } else {
                    $error = "Error inserting record: " . $conn->error;
                }
                $stmt->close();
            }
        }
    }
}

// Fetch existing data for Edit mode
if ($is_edit) {
    $sql = "SELECT * FROM Users WHERE user_id = ?";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows == 1) {
            $entry_data = $result->fetch_assoc();
        } else {
            $error = "User not found.";
            $is_edit = false; // Fallback to add if not found
        }
        $stmt->close();
    }
}

include 'header.php';
?>

<div class="container mt-5">
    <h1 class="mb-4"><?php echo $is_edit ? '✏️ Edit User' : '➕ Add New User'; ?></h1>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) . ($is_edit ? '?id=' . $user_id : ''); ?>" method="post">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="login_id" class="form-label">Login ID</label>
                <input type="text" name="login_id" id="login_id" class="form-control" value="<?php echo htmlspecialchars($entry_data['login_id']); ?>" <?php if ($is_edit) echo 'readonly'; ?> required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="full_name" class="form-label">Full Name</label>
                <input type="text" name="full_name" id="full_name" class="form-control" value="<?php echo htmlspecialchars($entry_data['full_name']); ?>" required>
            </div>
            <?php if (isset($entry_data['password'])): ?>
            <div class="col-md-6 mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="text" name="password" id="password" class="form-control" value="<?php echo htmlspecialchars($entry_data['password']); ?>" required>
            </div>
            <?php endif; ?>
        </div>
        
        <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-primary"><?php echo $is_edit ? 'Update User' : 'Add User'; ?></button>
            <a href="users.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>