<?php
if (session_status() == PHP_SESSION_NONE) { session_start(); } 

// Clear session variables
$_SESSION = array();

// Expire authorization cookies
setcookie('login_id', '', time() - 3600, "/");
setcookie('user_id', '', time() - 3600, "/");

// Destroy the session
session_destroy();

// Redirect to login page
header("location: index.php");
exit;
?>