<?php


require_once __DIR__ . '/../config/database.php';

// ── Security Helpers ─────────────────────────────────────────
function sanitize(string $input): string {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

function sanitizeInt($val): int {
    return (int) filter_var($val, FILTER_SANITIZE_NUMBER_INT);
}

function csrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrf(string $token): bool {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function csrfField(): string {
    return '<input type="hidden" name="csrf_token" value="' . csrfToken() . '">';
}

// ── Session / Auth Helpers ────────────────────────────────────
function isLoggedIn(): bool {
    return isset($_SESSION['user_id']);
}

function currentUser(): ?array {
    if (!isLoggedIn()) return null;
    static $user = null;
    if ($user === null) {
        $stmt = Database::query('SELECT * FROM users WHERE id = ? AND is_active = 1', [$_SESSION['user_id']]);
        $user = $stmt->fetch() ?: null;
    }
    return $user;
}

function userRole(): ?string {
    $u = currentUser();
    return $u['role'] ?? null;
}

function requireAuth(): void {
    if (!isLoggedIn()) {
        header('Location: ' . APP_URL . '/login.php');
        exit;
    }
}

function requireRole(string ...$roles): void {
    requireAuth();
    if (!in_array(userRole(), $roles, true)) {
        http_response_code(403);
        include __DIR__ . '/../views/403.php';
        exit;
    }
}

// ── Activity Log ──────────────────────────────────────────────
function logActivity(string $action, string $description = '', ?int $userId = null): void {
    $uid = $userId ?? ($_SESSION['user_id'] ?? null);
    $ip  = $_SERVER['REMOTE_ADDR'] ?? '';
    Database::query(
        'INSERT INTO activity_logs (user_id, action, description, ip_address) VALUES (?,?,?,?)',
        [$uid, $action, $description, $ip]
    );
}

// ── Response Helpers ──────────────────────────────────────────
function jsonResponse(mixed $data, int $status = 200): void {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function redirect(string $url): void {
    header('Location: ' . $url);
    exit;
}

// ── Flash Messages ────────────────────────────────────────────
function flash(string $key, string $message = '', string $type = 'info'): ?array {
    if ($message !== '') {
        $_SESSION['flash'][$key] = ['message' => $message, 'type' => $type];
        return null;
    }
    $msg = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $msg;
}

// ── Date Helpers ──────────────────────────────────────────────
function formatDate(?string $date, string $format = 'd M Y'): string {
    if (!$date) return '—';
    return date($format, strtotime($date));
}

function timeAgo(string $datetime): string {
    $diff = time() - strtotime($datetime);
    if ($diff < 60)     return $diff . 's ago';
    if ($diff < 3600)   return floor($diff / 60) . 'm ago';
    if ($diff < 86400)  return floor($diff / 3600) . 'h ago';
    return floor($diff / 86400) . 'd ago';
}

// ── Pagination ────────────────────────────────────────────────
function paginate(string $table, array $where = [], int $page = 1, int $perPage = 10): array {
    $page    = max(1, $page);
    $offset  = ($page - 1) * $perPage;
    $whereSql = '';
    $params   = [];

    if ($where) {
        $clauses  = array_map(fn($k) => "$k = ?", array_keys($where));
        $whereSql = ' WHERE ' . implode(' AND ', $clauses);
        $params   = array_values($where);
    }

    $total = Database::query("SELECT COUNT(*) FROM $table$whereSql", $params)->fetchColumn();
    $rows  = Database::query("SELECT * FROM $table$whereSql LIMIT $perPage OFFSET $offset", $params)->fetchAll();

    return [
        'data'       => $rows,
        'total'      => (int) $total,
        'page'       => $page,
        'per_page'   => $perPage,
        'last_page'  => (int) ceil($total / $perPage),
    ];
}
