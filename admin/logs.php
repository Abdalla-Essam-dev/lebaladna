<?php


require_once __DIR__ . '/../includes/bootstrap.php';
requireRole('admin');

$user = currentUser();

$pageTitle  = 'Activity Logs';
$activePage = 'logs';

$search    = sanitize($_GET['search'] ?? '');
$action    = sanitize($_GET['action'] ?? '');
$dateFrom  = sanitize($_GET['date_from'] ?? '');
$dateTo    = sanitize($_GET['date_to'] ?? '');
$page      = max(1, (int)($_GET['page'] ?? 1));
$perPage   = 20;

$where  = ['1=1'];
$params = [];

if ($search) {
    $where[]  = '(al.description LIKE ? OR u.name LIKE ? OR u.email LIKE ?)';
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if ($action) {
    $where[]  = 'al.action = ?';
    $params[] = $action;
}
if ($dateFrom) {
    $where[]  = 'al.created_at >= ?';
    $params[] = $dateFrom . ' 00:00:00';
}
if ($dateTo) {
    $where[]  = 'al.created_at <= ?';
    $params[] = $dateTo . ' 23:59:59';
}

$whereSql = implode(' AND ', $where);
$offset   = ($page - 1) * $perPage;

$total = Database::query("SELECT COUNT(*) FROM activity_logs al LEFT JOIN users u ON u.id=al.user_id WHERE $whereSql", $params)->fetchColumn();
$logs  = Database::query(
    "SELECT al.*, u.name AS user_name, u.role AS user_role, u.email AS user_email
     FROM activity_logs al
     LEFT JOIN users u ON u.id = al.user_id
     WHERE $whereSql
     ORDER BY al.created_at DESC
     LIMIT $perPage OFFSET $offset",
    $params
)->fetchAll();

$lastPage = (int) ceil($total / $perPage);

// Unique actions for filter dropdown
$actions = Database::query('SELECT DISTINCT action FROM activity_logs ORDER BY action')->fetchAll(PDO::FETCH_COLUMN);

include __DIR__ . '/../views/layouts/header.php';
?>

<div class="page-header flex-between">
  <div>
    <h1>Activity Logs</h1>
    <p><?= number_format($total) ?> log entries recorded</p>
  </div>
  <a href="?export=csv&search=<?= urlencode($search) ?>&action=<?= urlencode($action) ?>&date_from=<?= urlencode($dateFrom) ?>&date_to=<?= urlencode($dateTo) ?>"
     class="btn btn-outline">
    ⬇ Export CSV
  </a>
</div>

<?php
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="activity_logs_' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['ID', 'User', 'Email', 'Role', 'Action', 'Description', 'IP Address', 'Timestamp']);
    foreach ($logs as $l) {
        fputcsv($out, [
            $l['id'], $l['user_name'] ?? 'System', $l['user_email'] ?? '',
            $l['user_role'] ?? '', $l['action'], $l['description'] ?? '',
            $l['ip_address'] ?? '', $l['created_at']
        ]);
    }
    fclose($out);
    exit;
}
?>

<div class="card mb-4" style="padding:16px 20px">
  <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end">
    <div style="flex:1;min-width:180px">
      <label class="form-label">Search</label>
      <input type="text" name="search" class="form-control" placeholder="User, action, description…" value="<?= sanitize($search) ?>">
    </div>
    <div>
      <label class="form-label">Action Type</label>
      <select name="action" class="form-control">
        <option value="">All actions</option>
        <?php foreach ($actions as $a): ?>
          <option value="<?= sanitize($a) ?>" <?= $action===$a?'selected':''?>><?= sanitize(str_replace('_',' ',ucfirst($a))) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label class="form-label">From</label>
      <input type="date" name="date_from" class="form-control" value="<?= sanitize($dateFrom) ?>">
    </div>
    <div>
      <label class="form-label">To</label>
      <input type="date" name="date_to" class="form-control" value="<?= sanitize($dateTo) ?>">
    </div>
    <div style="display:flex;gap:8px">
      <button type="submit" class="btn btn-primary">Filter</button>
      <a href="<?= APP_URL ?>/admin/logs.php" class="btn btn-outline">Reset</a>
    </div>
  </form>
</div>

<div class="card">
  <div class="table-wrapper">
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>User</th>
          <th>Action</th>
          <th>Description</th>
          <th>IP Address</th>
          <th>Time</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($logs)): ?>
          <tr><td colspan="6" style="text-align:center;padding:40px;color:var(--text-muted)">No activity logs found.</td></tr>
        <?php else: ?>
          <?php foreach ($logs as $log):
            $actionColor = match(explode('_', $log['action'])[0]) {
                'survey'   => 'var(--cyan)',
                'user'     => 'var(--green)',
                'report'   => 'var(--blue-accent)',
                'password' => 'var(--warning)',
                default    => 'var(--text-secondary)'
            };
            $actionIcon = match(explode('_', $log['action'])[0]) {
                'survey'   => '📋',
                'user'     => '👤',
                'report'   => '📊',
                'password' => '🔑',
                default    => '•'
            };
          ?>
          <tr>
            <td class="text-muted text-xs"><?= $log['id'] ?></td>
            <td>
              <?php if ($log['user_name']): ?>
                <div style="font-weight:600;font-size:13px"><?= sanitize($log['user_name']) ?></div>
                <div class="text-xs" style="color:var(--text-muted)"><?= sanitize($log['user_email'] ?? '') ?></div>
              <?php else: ?>
                <span class="text-muted">System</span>
              <?php endif; ?>
            </td>
            <td>
              <span style="display:inline-flex;align-items:center;gap:6px;font-size:12px;font-weight:600;color:<?= $actionColor ?>">
                <?= $actionIcon ?>
                <?= sanitize(str_replace('_', ' ', $log['action'])) ?>
              </span>
            </td>
            <td style="color:var(--text-secondary);font-size:13px;max-width:340px">
              <?= sanitize($log['description'] ?: '—') ?>
            </td>
            <td class="text-muted text-xs"><?= sanitize($log['ip_address'] ?: '—') ?></td>
            <td class="text-xs" style="white-space:nowrap;color:var(--text-muted)">
              <span title="<?= $log['created_at'] ?>"><?= timeAgo($log['created_at']) ?></span>
              <div><?= formatDate($log['created_at'], 'd M Y H:i') ?></div>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <?php if ($lastPage > 1): ?>
  <div class="pagination">
    <?php if ($page > 1): ?>
      <a href="?page=<?= $page-1 ?>&search=<?= urlencode($search) ?>&action=<?= urlencode($action) ?>" class="page-btn">‹</a>
    <?php endif; ?>
    <?php for ($p = max(1,$page-2); $p <= min($lastPage,$page+2); $p++): ?>
      <a href="?page=<?= $p ?>&search=<?= urlencode($search) ?>&action=<?= urlencode($action) ?>"
         class="page-btn <?= $p===$page?'active':'' ?>"><?= $p ?></a>
    <?php endfor; ?>
    <?php if ($page < $lastPage): ?>
      <a href="?page=<?= $page+1 ?>&search=<?= urlencode($search) ?>&action=<?= urlencode($action) ?>" class="page-btn">›</a>
    <?php endif; ?>
    <span style="margin-left:auto;font-size:12px;color:var(--text-muted)">
      Page <?= $page ?> of <?= $lastPage ?> &bull; <?= number_format($total) ?> entries
    </span>
  </div>
  <?php endif; ?>
</div>

<?php
$extraJs = '<script src="' . APP_URL . '/assets/js/main.js"></script>';
include __DIR__ . '/../views/layouts/footer.php';
?>
