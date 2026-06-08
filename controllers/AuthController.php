<?php


require_once __DIR__ . '/../includes/bootstrap.php';

class AuthController {

    public static function login(): void {
        if (isLoggedIn()) {
            self::redirectByRole();
        }

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
                $error = 'Invalid request. Please try again.';
            } else {
                $email    = sanitize($_POST['email'] ?? '');
                $password = $_POST['password'] ?? '';

                if (!$email || !$password) {
                    $error = 'Please fill in all fields.';
                } else {
                    $stmt = Database::query(
                        'SELECT * FROM users WHERE email = ? AND is_active = 1 LIMIT 1',
                        [$email]
                    );
                    $user = $stmt->fetch();

                    if ($user && password_verify($password, $user['password'])) {
                        session_regenerate_id(true);
                        $_SESSION['user_id']   = $user['id'];
                        $_SESSION['user_role'] = $user['role'];
                        $_SESSION['user_name'] = $user['name'];

                        Database::query(
                            'UPDATE users SET last_login = NOW() WHERE id = ?',
                            [$user['id']]
                        );

                        logActivity('user_login', 'User logged in: ' . $user['email']);
                        self::redirectByRole();
                    } else {
                        $error = 'Invalid email or password.';
                        sleep(1);
                    }
                }
            }
        }

        include __DIR__ . '/../views/auth/login.php';
    }

    public static function register(): void {
        if (isLoggedIn()) self::redirectByRole();

        $error   = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
                $error = 'Invalid request.';
            } else {
                $name     = sanitize($_POST['name'] ?? '');
                $email    = sanitize($_POST['email'] ?? '');
                $phone    = sanitize($_POST['phone'] ?? '');
                $password = $_POST['password'] ?? '';
                $confirm  = $_POST['confirm_password'] ?? '';
                $role     = sanitize($_POST['role'] ?? 'member');

                if (!in_array($role, ['member', 'analyst', 'admin'], true)) $role = 'member';

                $errors = [];
                if (strlen($name) < 2)              $errors[] = 'Name must be at least 2 characters.';
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email address.';
                if (strlen($password) < 8)          $errors[] = 'Password must be at least 8 characters.';
                if ($password !== $confirm)          $errors[] = 'Passwords do not match.';

                if (!$errors) {
                    $exists = Database::query('SELECT id FROM users WHERE email = ?', [$email])->fetch();
                    if ($exists) {
                        $errors[] = 'Email already registered.';
                    } else {
                        $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
                        Database::query(
                            'INSERT INTO users (name, email, phone, password, role) VALUES (?,?,?,?,?)',
                            [$name, $email, $phone, $hash, $role]
                        );
                        logActivity('user_registered', "New user registered: $email");
                        $success = 'Account created! You can now log in.';
                    }
                } else {
                    $error = implode('<br>', $errors);
                }
            }
        }

        include __DIR__ . '/../views/auth/register.php';
    }

    public static function forgotPassword(): void {
        $error   = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
                $error = 'Invalid request.';
            } else {
                $email = sanitize($_POST['email'] ?? '');
                $user  = Database::query('SELECT id FROM users WHERE email = ? LIMIT 1', [$email])->fetch();

                if ($user) {
                    $token   = bin2hex(random_bytes(32));
                    $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
                    Database::query(
                        'INSERT INTO password_resets (user_id, token, expires_at) VALUES (?,?,?)',
                        [$user['id'], $token, $expires]
                    );
                    
                    $success = 'If this email exists, a reset link has been sent.';
                    logActivity('password_reset_requested', "Reset requested for: $email");
                } else {
                    $success = 'If this email exists, a reset link has been sent.';
                }
            }
        }

        include __DIR__ . '/../views/auth/forgot_password.php';
    }

    public static function logout(): void {
        logActivity('user_logout', 'User logged out');
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
        redirect(APP_URL . '/login.php');
    }

    private static function redirectByRole(): void {
        $role = $_SESSION['user_role'] ?? userRole();
        match ($role) {
            'admin'   => redirect(APP_URL . '/admin/dashboard.php'),
            'analyst' => redirect(APP_URL . '/analyst/dashboard.php'),
            default   => redirect(APP_URL . '/member/dashboard.php'),
        };
    }
}
