<?php


require_once __DIR__ . '/../includes/bootstrap.php';
requireRole('member');
$user = currentUser();
require_once __DIR__ . '/../models/Survey.php';

$user = currentUser(); 

$pageTitle  = 'My Dashboard';
$activePage = 'dashboard';

$surveys = Survey::assignedTo($user['id']);

$totalAssigned  = count($surveys);
$totalSubmitted = count(array_filter($surveys, fn($s) => $s['response_status'] === 'submitted'));
$totalPending   = count(array_filter($surveys, fn($s) => $s['response_status'] !== 'submitted' && $s['status'] === 'active'));

include __DIR__ . '/../views/layouts/header.php';
?>

<div class="page-header">
  <h1>Welcome, <?= sanitize(explode(' ', $user['name'])[0]) ?> 👋</h1>
  <p>Here are your assigned surveys. Fill them out before their deadlines.</p>
</div>

<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-label">Assigned Surveys</div>
    <div class="stat-value"><?= $totalAssigned ?></div>
    <div class="stat-change neutral">Total assigned to you</div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Completed</div>
    <div class="stat-value" style="color:var(--green)"><?= $totalSubmitted ?></div>
    <div class="stat-change up">✓ Submitted</div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Pending</div>
    <div class="stat-value" style="color:var(--warning)"><?= $totalPending ?></div>
    <div class="stat-change neutral">Awaiting your response</div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Completion Rate</div>
    <div class="stat-value"><?= $totalAssigned ? round($totalSubmitted / $totalAssigned * 100) : 0 ?>%</div>
    <div class="stat-change up">Overall progress</div>
  </div>
</div>

<?php if ($totalAssigned > 0): ?>
<div class="card mb-4" style="padding:20px 24px">
  <div style="display:flex;justify-content:space-between;margin-bottom:10px;font-size:13px">
    <span style="font-weight:600">Overall Completion</span>
    <span style="color:var(--cyan)"><?= $totalSubmitted ?> / <?= $totalAssigned ?> surveys</span>
  </div>
  <div class="progress-bar">
    <div class="progress-fill" style="width:<?= $totalAssigned ? round($totalSubmitted/$totalAssigned*100) : 0 ?>%"></div>
  </div>
</div>
<?php endif; ?>

<div class="page-header flex-between" style="margin-bottom:16px">
  <h2 style="font-family:var(--font-head);font-size:18px">Assigned Surveys</h2>
  <a href="<?= APP_URL ?>/member/surveys.php" class="btn btn-ghost btn-sm">View all →</a>
</div>

<?php if (empty($surveys)): ?>
<div class="empty-state">
  <div class="empty-icon">📭</div>
  <h3>No surveys assigned yet</h3>
  <p>You have no surveys assigned. Check back later or contact your administrator.</p>
</div>
<?php else: ?>
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:18px">
  <?php foreach ($surveys as $s):
    $isSubmitted = $s['response_status'] === 'submitted';
    $isDraft     = $s['response_status'] === 'draft';
    $isActive    = $s['status'] === 'active';
  ?>
  <div class="survey-card" style="<?= $isSubmitted ? 'border-color:rgba(0,230,118,0.25)' : ($isActive ? '' : 'opacity:0.7') ?>">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:10px">
      <?php if ($isSubmitted): ?>
        <span class="badge badge-active">✓ Completed</span>
      <?php elseif ($isDraft): ?>
        <span class="badge badge-scheduled">◷ In Progress</span>
      <?php elseif ($isActive): ?>
        <span class="badge badge-active">● Active</span>
      <?php else: ?>
        <span class="badge badge-closed">Closed</span>
      <?php endif; ?>
      <?php if ($s['close_date']): ?>
        <span class="text-xs text-muted">Closes <?= formatDate($s['close_date']) ?></span>
      <?php endif; ?>
    </div>

    <div class="survey-card-title"><?= sanitize($s['title']) ?></div>
    <div class="survey-card-desc"><?= sanitize($s['description'] ?: 'No description.') ?></div>

    <div class="survey-card-meta">
      <span>📅 Assigned <?= formatDate($s['assigned_at']) ?></span>
    </div>

    <?php if ($isSubmitted): ?>
      <div class="btn btn-outline w-100 btn-sm" style="justify-content:center;pointer-events:none;color:var(--green);border-color:rgba(0,230,118,0.3)">
        ✓ Response Submitted
      </div>
    <?php elseif ($isActive): ?>
      <a href="<?= APP_URL ?>/member/fill_survey.php?id=<?= $s['id'] ?>"
         class="btn btn-primary w-100" style="justify-content:center">
        <?= $isDraft ? '▶ Continue Survey' : '▶ Start Survey' ?>
      </a>
    <?php else: ?>
      <div class="btn btn-outline w-100 btn-sm" style="justify-content:center;pointer-events:none;opacity:0.5">
        Survey Closed
      </div>
    <?php endif; ?>
  </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<?php
$extraJs = '<script src="' . APP_URL . '/assets/js/main.js"></script>';
include __DIR__ . '/../views/layouts/footer.php';
?>
