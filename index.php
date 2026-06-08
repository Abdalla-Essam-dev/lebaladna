<?php


require_once __DIR__ . '/includes/bootstrap.php';

if (isLoggedIn()) {
    $role = $_SESSION['user_role'] ?? 'member';
    match ($role) {
        'admin'   => header('Location: ' . APP_URL . '/admin/dashboard.php'),
        'analyst' => header('Location: ' . APP_URL . '/analyst/dashboard.php'),
        default   => header('Location: ' . APP_URL . '/member/dashboard.php'),
    };
} else {
    header('Location: ' . APP_URL . '/login.php');
}
exit;
