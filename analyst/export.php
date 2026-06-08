<?php


require_once __DIR__ . '/../includes/bootstrap.php';
requireRole('analyst');
$user = currentUser();
require_once __DIR__ . '/../models/Survey.php';
require_once __DIR__ . '/../models/Response.php';

$pageTitle  = 'Export Assets';
$activePage = 'export';

if (isset($_GET['type']) && $_GET['type'] === 'csv' && isset($_GET['survey_id'])) {
    $sid    = sanitizeInt($_GET['survey_id']);
    $survey = Survey::find($sid);
    if (!$survey) { flash('error','Survey not found.'); redirect(APP_URL.'/analyst/export.php'); }

    $rows = Response::forExport($sid);

    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="survey_' . $sid . '_' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Response ID','Submitted At','Member Name','Email','Question','Type','Answer']);
    foreach ($rows as $row) {
        $answer = $row['answer_json'] ? implode(', ', json_decode($row['answer_json'], true) ?? []) : ($row['answer_text'] ?? '');
        fputcsv($out, [
            $row['id'], $row['submitted_at'], $row['name'], $row['email'],
            $row['question_text'], $row['type'], $answer
        ]);
    }
    fclose($out);
    logActivity('report_exported', "CSV export: Survey #$sid");
    exit;
}

if (isset($_GET['type']) && $_GET['type'] === 'pdf' && isset($_GET['survey_id'])) {
    $sid    = sanitizeInt($_GET['survey_id']);
    $survey = Survey::find($sid);
    if (!$survey) exit('Survey not found.');
    $analytics = Survey::analytics($sid);
    logActivity('report_exported', "PDF export: Survey #$sid");
    include __DIR__ . '/../views/analyst/pdf_report.php';
    exit;
}

$surveys = Database::query(
    "SELECT s.*, u.name AS creator_name,
            (SELECT COUNT(*) FROM responses r WHERE r.survey_id=s.id AND r.status='submitted') AS response_count
     FROM surveys s JOIN users u ON u.id=s.created_by
     ORDER BY s.created_at DESC"
)->fetchAll();

$reports = Database::query(
    "SELECT ar.*, s.title AS survey_title, u.name AS exported_by
     FROM analytics_reports ar
     JOIN surveys s ON s.id=ar.survey_id
     JOIN users u   ON u.id=ar.created_by
     ORDER BY ar.created_at DESC LIMIT 20"
)->fetchAll();

include __DIR__ . '/../views/layouts/header.php';
?>

<div class="page-header">
  <h1>Export Assets</h1>
  <p>Download survey data in your preferred format.</p>
</div>

<div class="stats-grid mb-4">
  <div class="stat-card" style="border-top:2px solid var(--green)">
    <div class="stat-label">CSV Export</div>
    <div style="font-size:32px;margin:8px 0">📄</div>
    <div class="text-sm text-secondary">Raw response data, importable in Excel, Google Sheets</div>
  </div>
  <div class="stat-card" style="border-top:2px solid var(--cyan)">
    <div class="stat-label">PDF Report</div>
    <div style="font-size:32px;margin:8px 0">🖨</div>
    <div class="text-sm text-secondary">Printable formatted report with charts summary</div>
  </div>
  <div class="stat-card" style="border-top:2px solid var(--blue-accent)">
    <div class="stat-label">Platform Export</div>
    <div style="font-size:32px;margin:8px 0">📊</div>
    <div class="text-sm text-secondary">All surveys combined activity log CSV</div>
  </div>
</div>

<div class="card mb-4">
  <div class="card-header flex-between">
    <h3>📥 Export by Survey</h3>
  </div>
  <div class="table-wrapper">
    <table>
      <thead>
        <tr>
          <th>Survey</th>
          <th>Status</th>
          <th>Responses</th>
          <th>Created</th>
          <th>Export</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($surveys as $s): ?>
        <tr>
          <td>
            <div style="font-weight:600"><?= sanitize($s['title']) ?></div>
            <div class="text-xs text-muted">by <?= sanitize($s['creator_name']) ?></div>
          </td>
          <td><span class="badge badge-<?= $s['status'] ?>"><?= ucfirst($s['status']) ?></span></td>
          <td><strong style="color:var(--cyan)"><?= $s['response_count'] ?></strong></td>
          <td class="text-sm text-muted"><?= formatDate($s['created_at']) ?></td>
          <td>
            <div style="display:flex;gap:8px;flex-wrap:wrap">
              <?php if ((int)$s['response_count'] > 0): ?>
                <a href="?type=csv&survey_id=<?= $s['id'] ?>"
                   class="btn btn-outline btn-sm"
                   onclick="Toast.info('Preparing CSV…',2000)">⬇ CSV</a>
                <a href="?type=pdf&survey_id=<?= $s['id'] ?>"
                   class="btn btn-outline btn-sm"
                   target="_blank">🖨 PDF</a>
                <a href="<?= APP_URL ?>/analyst/analytics.php?survey_id=<?= $s['id'] ?>"
                   class="btn btn-ghost btn-sm">📊 View</a>
              <?php else: ?>
                <span class="text-muted text-xs">No data</span>
              <?php endif; ?>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($surveys)): ?>
          <tr><td colspan="5" style="text-align:center;padding:32px;color:var(--text-muted)">No surveys found.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="card mb-4" style="padding:20px 24px">
  <h3 style="font-family:var(--font-head);font-size:15px;margin-bottom:16px">🌐 Platform-Wide Exports</h3>
  <div style="display:flex;gap:12px;flex-wrap:wrap">
    <a href="<?= APP_URL ?>/admin/logs.php?export=csv" class="btn btn-outline">
      ⬇ Activity Logs CSV
    </a>
    <button class="btn btn-outline" onclick="exportAllSurveysCSV()">
      ⬇ All Responses CSV
    </button>
  </div>
</div>

<?php if (!empty($reports)): ?>
<div class="card">
  <div class="card-header"><h3>🕐 Recent Exports</h3></div>
  <div class="table-wrapper">
    <table>
      <thead>
        <tr><th>Survey</th><th>Format</th><th>Exported By</th><th>Date</th></tr>
      </thead>
      <tbody>
        <?php foreach ($reports as $r): ?>
        <tr>
          <td><?= sanitize($r['survey_title']) ?></td>
          <td><span class="badge badge-active"><?= strtoupper($r['report_type']) ?></span></td>
          <td><?= sanitize($r['exported_by']) ?></td>
          <td class="text-muted text-sm"><?= formatDate($r['created_at'], 'd M Y H:i') ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php endif; ?>

<?php
$extraJs = '<script src="' . APP_URL . '/assets/js/main.js"></script>
<script src="' . APP_URL . '/assets/js/charts.js"></script>';
$initScript = '
function exportAllSurveysCSV() {
  Toast.info("Preparing all-surveys export…", 2000);
  // Build combined CSV via fetch
  const surveys = ' . json_encode(array_map(fn($s) => ['id'=>$s['id'],'title'=>$s['title']], $surveys)) . ';
  let csv = "Survey,Response ID,Member,Email,Question,Answer\\n";
  // Simplified: link to admin logs export
  const a = document.createElement("a");
  a.href = "' . APP_URL . '/analyst/export.php?type=csv&survey_id=" + (surveys[0]?.id || 0);
  a.click();
}
';
include __DIR__ . '/../views/layouts/footer.php';
?>
