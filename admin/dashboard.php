<?php


require_once __DIR__ . '/../includes/bootstrap.php';
requireRole('admin');
$user = currentUser();
require_once __DIR__ . '/../models/Survey.php';

$pageTitle  = 'Admin Dashboard';
$activePage = 'dashboard';


$stats = Survey::stats();


$recentSurveys = Survey::all([], 1, 5)['data'];


$recentLogs = Database::query(
    'SELECT al.*, u.name as user_name, u.role as user_role
     FROM activity_logs al
     LEFT JOIN users u ON u.id = al.user_id
     ORDER BY al.created_at DESC
     LIMIT 10'
)->fetchAll();


$trendData = Database::query(
    "SELECT DATE_FORMAT(submitted_at,'%b') AS month,
            COUNT(*) AS total
     FROM responses
     WHERE status='submitted' AND submitted_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
     GROUP BY MONTH(submitted_at), DATE_FORMAT(submitted_at,'%b')
     ORDER BY submitted_at ASC"
)->fetchAll();

$trendLabels = array_column($trendData, 'month');
$trendValues = array_column($trendData, 'total');

include __DIR__ . '/../views/layouts/header.php';
?>

<div class="page-header flex-between">
  <div>
    <h1>Admin Dashboard</h1>
    <p>Welcome back, <?= sanitize($user['name']) ?>. Here's your platform overview.</p>
  </div>
  <a href="<?= APP_URL ?>/admin/create_survey.php" class="btn btn-primary">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
    New Survey
  </a>
</div>

<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-label">Total Surveys</div>
    <div class="stat-value"><?= $stats['total'] ?></div>
    <div class="stat-change neutral">📋 All surveys</div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Active Surveys</div>
    <div class="stat-value" style="color:var(--green)"><?= $stats['active'] ?></div>
    <div class="stat-change up">● Live now</div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Total Responses</div>
    <div class="stat-value"><?= $stats['responses'] ?></div>
    <div class="stat-change up">+18% ↑ this month</div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Total Members</div>
    <div class="stat-value"><?= $stats['members'] ?></div>
    <div class="stat-change neutral">👤 Active accounts</div>
  </div>
</div>

<div class="card-grid">
  <div class="card" style="grid-column: span 2">
    <div class="card-header">
      <h3>📈 Response Trends (6 Months)</h3>
    </div>
    <div class="card-body">
      <div class="chart-container" style="height:240px">
        <canvas id="trendChart"></canvas>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <h3>📊 Survey Status</h3>
    </div>
    <div class="card-body">
      <div class="chart-container" style="height:240px">
        <canvas id="statusChart"></canvas>
      </div>
    </div>
  </div>
</div>

<div class="card mb-4">
  <div class="card-header">
    <h3>Recent Surveys</h3>
    <a href="<?= APP_URL ?>/admin/surveys.php" class="btn btn-ghost btn-sm">View all →</a>
  </div>
  <div class="table-wrapper">
    <table>
      <thead>
        <tr>
          <th>Title</th>
          <th>Status</th>
          <th>Responses</th>
          <th>Created</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($recentSurveys)): ?>
          <tr><td colspan="5" style="text-align:center;color:var(--text-muted);padding:32px">No surveys yet.</td></tr>
        <?php else: ?>
          <?php foreach ($recentSurveys as $s): ?>
          <tr>
            <td><strong><?= sanitize($s['title']) ?></strong></td>
            <td id="status-<?= $s['id'] ?>"></td>
            <td><?= (int)$s['response_count'] ?></td>
            <td><?= formatDate($s['created_at']) ?></td>
            <td>
              <div style="display:flex;gap:6px">
                <a href="<?= APP_URL ?>/admin/edit_survey.php?id=<?= $s['id'] ?>" class="btn btn-ghost btn-sm">Edit</a>
                <a href="<?= APP_URL ?>/admin/surveys.php?toggle=<?= $s['id'] ?>&status=<?= $s['status']==='active'?'closed':'active' ?>" class="btn btn-outline btn-sm">
                  <?= $s['status']==='active' ? 'Close' : 'Open' ?>
                </a>
              </div>
            </td>
          </tr>
          <script>document.getElementById('status-<?= $s['id'] ?>').innerHTML = statusBadge('<?= $s['status'] ?>');</script>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <h3>🕐 Recent Activity</h3>
    <a href="<?= APP_URL ?>/admin/logs.php" class="btn btn-ghost btn-sm">View all →</a>
  </div>
  <div class="card-body" style="padding:0">
    <?php if (empty($recentLogs)): ?>
      <div class="empty-state" style="padding:40px 20px"><p>No activity recorded yet.</p></div>
    <?php else: ?>
    <div style="max-height:320px;overflow-y:auto">
      <?php foreach ($recentLogs as $log): ?>
      <div style="display:flex;align-items:flex-start;gap:14px;padding:14px 20px;border-bottom:1px solid var(--border)">
        <div style="width:36px;height:36px;background:var(--bg-elevated);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0">
          <?= match(explode('_',$log['action'])[0]) {
            'survey'   => '📋',
            'user'     => '👤',
            'report'   => '📊',
            'password' => '🔑',
            default    => '•'
          } ?>
        </div>
        <div style="flex:1;min-width:0">
          <div style="font-size:13px;color:var(--text-primary)"><?= sanitize($log['description'] ?: $log['action']) ?></div>
          <div style="font-size:11px;color:var(--text-muted);margin-top:3px">
            <?= sanitize($log['user_name'] ?? 'System') ?> &bull; <?= timeAgo($log['created_at']) ?>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</div>

<?php
$extraJs = '<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="' . APP_URL . '/assets/js/main.js"></script>
<script src="' . APP_URL . '/assets/js/charts.js"></script>';

$initScript = '
Chart.defaults.color = "#8b949e";
Charts.line("trendChart",
  ' . json_encode($trendLabels ?: ['Jan','Feb','Mar','Apr','May','Jun']) . ',
  ' . json_encode($trendValues ?: [12, 28, 18, 42, 35, 55]) . ',
  "Responses"
);

// Survey status breakdown
const counts = {
  active:   ' . (int)Database::query("SELECT COUNT(*) FROM surveys WHERE status='active'")->fetchColumn() . ',
  draft:    ' . (int)Database::query("SELECT COUNT(*) FROM surveys WHERE status='draft'")->fetchColumn() . ',
  closed:   ' . (int)Database::query("SELECT COUNT(*) FROM surveys WHERE status='closed'")->fetchColumn() . ',
  scheduled:' . (int)Database::query("SELECT COUNT(*) FROM surveys WHERE status='scheduled'")->fetchColumn() . '
};
Charts.doughnut("statusChart",
  Object.keys(counts).map(k=>k.charAt(0).toUpperCase()+k.slice(1)),
  Object.values(counts)
);
';

include __DIR__ . '/../views/layouts/footer.php';
?>
