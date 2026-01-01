<?php
// Set up database connection constants
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root'); // Change to your DB user
define('DB_PASSWORD', ''); // Change to your DB password
define('DB_NAME', 'task_wowberry');

// Global connection variable
$conn = null;

/**
 * Establishes a connection to the database.
 * @return mysqli|null The database connection object or null on failure.
 */
function connect_db() {
    global $conn;
    if ($conn) return $conn;

    $conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    return $conn;
}

/**
 * Starts a secure session (for simple login handling).
 */
function start_session() {
    // Check if the cookie is set for "authorization" (simplified cookie auth)
    if (isset($_COOKIE['login_id']) && isset($_COOKIE['user_id'])) {
        // Set session variables from cookie for easy access
        $_SESSION['loggedin'] = true;
        $_SESSION['login_id'] = $_COOKIE['login_id'];
        $_SESSION['user_id'] = $_COOKIE['user_id'];
    }
}

/**
 * Checks if the user is logged in. If not, redirects to the login page.
 */
function check_login() {
    start_session();
    if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
        header("location: index.php");
        exit;
    }
}

/**
 * Helper function to log changes to the Audit table.
 * @param string $tableName The table being audited.
 * @param int $recordId The ID of the record changed.
 * @param string $fieldName The field that was modified.
 * @param mixed $oldValue The original value.
 * @param mixed $newValue The new value.
 * @param int $userId The ID of the user who made the change.
 */
function log_audit($tableName, $recordId, $fieldName, $oldValue, $newValue, $userId) {
    if ($oldValue == $newValue) return; // Only log actual changes

    $conn = connect_db();
    $sql = "INSERT INTO Audit (table_name, record_id, field_name, old_value, new_value, changed_by_user_id)
            VALUES (?, ?, ?, ?, ?, ?)";
    
    // Prepare the statement to prevent SQL injection
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("sisssi", $tableName, $recordId, $fieldName, $oldValue, $newValue, $userId);
        $stmt->execute();
        $stmt->close();
    }
}
?>