<?php
session_start();
require_once __DIR__ . '/log_activity.php';

if (isset($_SESSION['user_id'])) {
    logActivity($_SESSION['user_id'], 'logout', "User logged out");
}

// Clear JWT Cookie
setcookie('jwt', '', time() - 3600, '/');

session_unset();
session_destroy();
header("Location: /index.php");
exit;
?>
