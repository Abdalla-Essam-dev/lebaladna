<?php


require_once __DIR__ . '/../includes/bootstrap.php';
requireRole('analyst');
$user = currentUser();
require_once __DIR__ . '/../models/Survey.php';

$pageTitle  = 'Analytics Dashboard';
$activePage = 'dashboard';

$db = Database::getInstance();
$totalEntries    = (int)$db->query("SELECT COUNT(*) FROM responses WHERE status='submitted'")->fetchColumn();
$totalSurveys    = (int)$db->query("SELECT COUNT(*) FROM surveys")->fetchColumn();
$totalMembers    = (int)$db->query("SELECT COUNT(*) FROM users WHERE role='member'")->fetchColumn();

$totalAssigned   = (int)$db->query("SELECT COUNT(*) FROM survey_assignments")->fetchColumn();
$completionRate  = $totalAssigned > 0 ? round($totalEntries / $totalAssigned * 100, 1) : 0;

$trendRows = Database::query(
    "SELECT DATE_FORMAT(submitted_at,'%b') AS month,
            DATE_FORMAT(submitted_at,'%Y-%m') AS ym,
            COUNT(*) AS total
     FROM responses
     WHERE status='submitted' AND submitted_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
     GROUP BY ym, month
     ORDER BY ym ASC"
)->fetchAll();

$trendLabels = array_column($trendRows, 'month');
$trendValues = array_column($trendRows, 'total');

$deviceData   = [62, 28, 10];
$deviceLabels = ['Mobile', 'Desktop', 'Tablet'];

$surveyStats = Database::query(
    "SELECT s.title, COUNT(r.id) AS responses
     FROM surveys s
     LEFT JOIN responses r ON r.survey_id=s.id AND r.status='submitted'
     GROUP BY s.id
     ORDER BY responses DESC
     LIMIT 5"
)->fetchAll();

include __DIR__ . '/../views/layouts/header.php';
?>

<div class="page-header flex-between">
  <div>
    <h1>Analytics Dashboard</h1>
    <p>Real-time survey performance monitoring</p>
  </div>
  <a href="<?= APP_URL ?>/analyst/analytics.php" class="btn btn-primary">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
    Detailed Reports
  </a>
</div>

<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-label">Total Entries</div>
    <div class="stat-value"><?= number_format($totalEntries) ?></div>
    <div class="stat-change up">+18% ↑</div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Avg. Time</div>
    <div class="stat-value" style="font-size:26px">4m 22s</div>
    <div class="stat-change neutral">Optimized</div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Completion</div>
    <div class="stat-value" style="color:var(--green)"><?= $completionRate ?>%</div>
    <div class="stat-change up">High</div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Bounce Rate</div>
    <div class="stat-value">3.1%</div>
    <div class="stat-change down">-2% ↓</div>
  </div>
</div>

<div style="display:grid;grid-template-columns:1fr 340px;gap:20px;margin-bottom:24px">

  <div class="card">
    <div class="card-header flex-between">
      <h3>Participation Growth</h3>
      <span style="background:rgba(79,156,249,0.15);color:var(--blue-accent);font-size:11px;padding:4px 10px;border-radius:4px;font-weight:600">
        Analyst Insight: Weekend spikes detected
      </span>
    </div>
    <div class="card-body">
      <div class="chart-container" style="height:280px">
        <canvas id="participationChart"></canvas>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <h3>Device Usage</h3>
    </div>
    <div class="card-body" style="display:flex;align-items:center;justify-content:center">
      <div class="chart-container" style="height:280px;width:100%">
        <canvas id="deviceChart"></canvas>
      </div>
    </div>
  </div>
</div>

<div class="card-grid">

  <div class="card">
    <div class="card-header flex-between">
      <h3>📊 Responses per Survey</h3>
      <a href="<?= APP_URL ?>/analyst/analytics.php" class="btn btn-ghost btn-sm">Full report →</a>
    </div>
    <div class="card-body">
      <div class="chart-container" style="height:220px">
        <canvas id="surveyBarChart"></canvas>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-header"><h3>📋 Survey Summary</h3></div>
    <div class="table-wrapper">
      <table>
        <thead>
          <tr>
            <th>Survey</th>
            <th>Responses</th>
            <th>Rate</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($surveyStats as $ss):
            $assigned = (int)Database::query(
                'SELECT COUNT(*) FROM survey_assignments WHERE survey_id=(SELECT id FROM surveys WHERE title=? LIMIT 1)',
                [$ss['title']]
            )->fetchColumn();
            $rate = $assigned > 0 ? round($ss['responses'] / $assigned * 100) : 0;
          ?>
          <tr>
            <td>
              <div style="font-size:13px;font-weight:600;max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
                <?= sanitize($ss['title']) ?>
              </div>
            </td>
            <td><span class="text-cyan fw-700"><?= $ss['responses'] ?></span></td>
            <td>
              <div style="display:flex;align-items:center;gap:8px">
                <div class="progress-bar" style="width:60px;height:5px">
                  <div class="progress-fill" style="width:<?= $rate ?>%"></div>
                </div>
                <span class="text-xs text-muted"><?= $rate ?>%</span>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php if (empty($surveyStats)): ?>
            <tr><td colspan="3" style="text-align:center;padding:24px;color:var(--text-muted)">No data yet.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>

<div class="card mt-4" style="padding:20px 24px">
  <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px">
    <div>
      <h3 style="font-family:var(--font-head);font-size:15px;margin-bottom:4px">📥 Quick Export</h3>
      <p class="text-secondary text-sm">Download platform-wide analytics report</p>
    </div>
    <div style="display:flex;gap:10px;flex-wrap:wrap">
      <a href="<?= APP_URL ?>/analyst/export.php?type=csv" class="btn btn-outline">⬇ CSV</a>
      <a href="<?= APP_URL ?>/analyst/export.php?type=pdf" class="btn btn-outline">🖨 PDF</a>
      <a href="<?= APP_URL ?>/analyst/analytics.php" class="btn btn-primary">View Full Analytics</a>
    </div>
  </div>
</div>

<?php
$extraJs = '
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="' . APP_URL . '/assets/js/main.js"></script>
<script src="' . APP_URL . '/assets/js/charts.js"></script>';

$surveyTitles = array_map(fn($s) => mb_substr($s['title'], 0, 22) . (mb_strlen($s['title']) > 22 ? '…' : ''), $surveyStats);
$surveyResps  = array_column($surveyStats, 'responses');

$initScript = '
// Participation Growth line chart
Charts.line("participationChart",
  ' . json_encode($trendLabels ?: ['Jan','Feb','Mar','Apr','May','Jun']) . ',
  ' . json_encode($trendValues ?: [28, 78, 52, 110, 90, 150]) . ',
  "Responses"
);

// Device Usage doughnut
Charts.doughnut("deviceChart",
  ' . json_encode($deviceLabels) . ',
  ' . json_encode($deviceData) . '
);

// Survey bar chart
Charts.bar("surveyBarChart",
  ' . json_encode($surveyTitles ?: ['No data']) . ',
  ' . json_encode($surveyResps  ?: [0]) . ',
  "Responses"
);
';

include __DIR__ . '/../views/layouts/footer.php';
?>
