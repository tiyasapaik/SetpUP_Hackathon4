<?php
require_once 'config/config.php';

// Track logout activity if user is logged in
if (isLoggedIn()) {
    trackActivity($_SESSION['user_id'], null, 'logout', 0, ['ip' => $_SERVER['REMOTE_ADDR']]);
}

// Clear all session data
session_unset();
session_destroy();

// Clear remember me cookie if it exists
if (isset($_COOKIE['remember_token'])) {
    setcookie('remember_token', '', time() - 3600, '/', '', true, true);
}

// Redirect to home page
redirect('/?logged_out=1');
?>
