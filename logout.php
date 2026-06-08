<?php
session_start();


if (isset($_SESSION['user_id'])) {
    require_once __DIR__ . '/config/database.php';
    try {
        $exists = Database::query(
            'SELECT id FROM users WHERE id = ?', 
            [$_SESSION['user_id']]
        )->fetch();
        if ($exists) {
            require_once __DIR__ . '/includes/functions.php';
            logActivity('user_logout', 'User logged out');
        }
    } catch (Exception $e) {

    }
}

session_destroy();
header('Location: http://localhost/lebaladna/login.php');
exit;
?>