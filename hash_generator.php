<?php
// Define the password you want to hash
$password = 'test@123';

// Use password_hash() with the default algorithm (Bcrypt, currently)
// PASSWORD_DEFAULT ensures the best, most current algorithm is used.
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

echo "<h2>Password Hashing Utility</h2>";
echo "<p>Original Password: <strong>" . htmlspecialchars($password) . "</strong></p>";
echo "<p>Generated Hash (for database):</p>";
echo "<pre><code>" . htmlspecialchars($hashed_password) . "</code></pre>";

// Verification Test: Should always output 'Password Verified!'
if (password_verify($password, $hashed_password)) {
    echo "<div style='color: green; font-weight: bold;'>Verification Test: Password Verified! (The hash works correctly)</div>";
} else {
    echo "<div style='color: red; font-weight: bold;'>Verification Test: Verification Failed!</div>";
}
?>