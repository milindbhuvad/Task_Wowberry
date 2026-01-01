<?php
// A simple way to start a session for checking status
if (session_status() == PHP_SESSION_NONE) { session_start(); } 
require_once 'config.php';
$conn = connect_db();

$login_err = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login_id = trim($_POST["login_id"]);
    $password = trim($_POST["password"]);

    $sql = "SELECT user_id, login_id, password_hash FROM Users WHERE login_id = ? AND is_active = TRUE";
    
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("s", $login_id);
        $stmt->execute();
        $stmt->store_result();
        
        if ($stmt->num_rows == 1) {
            $stmt->bind_result($user_id, $login_id, $password_hash);
            if ($stmt->fetch()) {
                // In a real app, use password_verify($password, $password_hash)
                // For this task, we use a simple check (but still with a hash field)
                if (password_verify($password, $password_hash)) { // Best practice check
                // For the "Security is not relevant" part, we will use cookies for auth
                    
                    // Set authorization cookies (lifetime 1 hour)
                    setcookie('login_id', $login_id, time() + 3600, "/"); 
                    setcookie('user_id', $user_id, time() + 3600, "/");
                    
                    // Set session variables as well (ancillary screen function)
                    $_SESSION['loggedin'] = true;
                    $_SESSION['login_id'] = $login_id;
                    $_SESSION['user_id'] = $user_id;

                    header("location: dashboard.php");
                    exit;
                } else {
                    $login_err = "Invalid login ID or password.";
                }
            }
        } else {
            $login_err = "Invalid login ID or password.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Accounting App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="card p-4" style="width: 400px;">
        <h2 class="card-title text-center mb-4">Login</h2>
        <?php if (!empty($login_err)): ?>
            <div class="alert alert-danger"><?php echo $login_err; ?></div>
        <?php endif; ?>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <div class="mb-3">
                <label for="login_id" class="form-label">Login ID</label>
                <input type="text" name="login_id" id="login_id" class="form-control" required>
            </div>    
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>
            <div class="d-grid">
                <button type="submit" class="btn btn-primary">Sign In</button>
            </div>
        </form>
    </div>
</div>
</body>
</html>