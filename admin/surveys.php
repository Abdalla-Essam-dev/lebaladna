<?php


require_once __DIR__ . '/../includes/bootstrap.php';
requireRole('admin');
$user = currentUser();
require_once __DIR__ . '/../models/Survey.php';

$pageTitle  = 'Manage Surveys';
$activePage = 'surveys';

if (isset($_GET['toggle'], $_GET['status'])) {
    $sid    = sanitizeInt($_GET['toggle']);
    $status = in_array($_GET['status'], ['active','closed','draft','scheduled']) ? $_GET['status'] : 'draft';
    Database::query('UPDATE surveys SET status=? WHERE id=?', [$status, $sid]);
    logActivity('survey_status_changed', "Survey #$sid status changed to $status");
    flash('success', 'Survey status updated.');
    redirect(APP_URL . '/admin/surveys.php');
}

if (isset($_GET['delete'])) {
    $sid = sanitizeInt($_GET['delete']);
    Survey::delete($sid);
    logActivity('survey_deleted', "Survey #$sid deleted");
    flash('success', 'Survey deleted.');
    redirect(APP_URL . '/admin/surveys.php');
}

if (isset($_GET['duplicate'])) {
    $sid   = sanitizeInt($_GET['duplicate']);
    $newId = Survey::duplicate($sid, $user['id']);
    logActivity('survey_duplicated', "Survey #$sid duplicated as #$newId");
    flash('success', 'Survey duplicated as draft.');
    redirect(APP_URL . '/admin/surveys.php');
}

$filters = [
    'status' => $_GET['status'] ?? '',
    'search' => sanitize($_GET['search'] ?? ''),
];
$page   = max(1, (int)($_GET['page'] ?? 1));
$result = Survey::all($filters, $page, 12);
$surveys = $result['data'];

include __DIR__ . '/../views/layouts/header.php';
?>

<div class="page-header flex-between">
  <div>
    <h1>Surveys</h1>
    <p><?= $result['total'] ?> surveys found</p>
  </div>
  <a href="<?= APP_URL ?>/admin/create_survey.php" class="btn btn-primary">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
    New Survey
  </a>
</div>

<div class="card mb-4" style="padding:16px 20px">
  <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end">
    <div style="flex:1;min-width:200px">
      <label class="form-label">Search</label>
      <input type="text" name="search" class="form-control" placeholder="Search title…" value="<?= sanitize($filters['search']) ?>">
    </div>
    <div style="min-width:160px">
      <label class="form-label">Status</label>
      <select name="status" class="form-control">
        <option value="">All statuses</option>
        <?php foreach (['active','draft','closed','scheduled'] as $s): ?>
          <option value="<?= $s ?>" <?= $filters['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div style="display:flex;gap:8px">
      <button type="submit" class="btn btn-primary">Filter</button>
      <a href="<?= APP_URL ?>/admin/surveys.php" class="btn btn-outline">Reset</a>
    </div>
  </form>
</div>

<?php if (empty($surveys)): ?>
  <div class="empty-state">
    <div class="empty-icon">📋</div>
    <h3>No surveys found</h3>
    <p>Create your first survey to get started.</p>
    <a href="<?= APP_URL ?>/admin/create_survey.php" class="btn btn-primary mt-3">Create Survey</a>
  </div>
<?php else: ?>

<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:18px;margin-bottom:24px">
  <?php foreach ($surveys as $s): ?>
  <div class="survey-card">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:10px">
      <?php echo '<script>document.currentScript.insertAdjacentHTML("beforebegin","<span class=\"badge badge-' . $s['status'] . '\">' . ucfirst($s['status']) . '</span>");</script>'; ?>
      <span class="text-muted text-xs">#<?= $s['id'] ?></span>
    </div>

    <div class="survey-card-title"><?= sanitize($s['title']) ?></div>
    <div class="survey-card-desc"><?= sanitize($s['description'] ?: 'No description provided.') ?></div>

    <div class="survey-card-meta">
      <span>👤 <?= sanitize($s['creator_name']) ?></span>
      <span>💬 <?= (int)$s['response_count'] ?> responses</span>
      <?php if ($s['close_date']): ?>
        <span>📅 Closes <?= formatDate($s['close_date']) ?></span>
      <?php endif; ?>
    </div>

    <div class="survey-card-actions">
      <a href="<?= APP_URL ?>/admin/edit_survey.php?id=<?= $s['id'] ?>" class="btn btn-outline btn-sm">Edit</a>
      <a href="<?= APP_URL ?>/admin/surveys.php?toggle=<?= $s['id'] ?>&status=<?= $s['status']==='active'?'closed':'active' ?>" class="btn btn-ghost btn-sm">
        <?= $s['status']==='active' ? '⏸ Close' : '▶ Open' ?>
      </a>
      <a href="<?= APP_URL ?>/admin/surveys.php?duplicate=<?= $s['id'] ?>" class="btn btn-ghost btn-sm" title="Duplicate">⧉</a>
      <a href="<?= APP_URL ?>/admin/surveys.php?delete=<?= $s['id'] ?>" class="btn btn-ghost btn-sm" style="color:var(--danger)"
         data-confirm-delete="Delete '<?= sanitize($s['title']) ?>'? This cannot be undone.">🗑</a>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<?php if ($result['last_page'] > 1): ?>
<div class="card">
  <div class="pagination">
    <?php for ($p = 1; $p <= $result['last_page']; $p++): ?>
      <a href="?page=<?= $p ?>&status=<?= urlencode($filters['status']) ?>&search=<?= urlencode($filters['search']) ?>"
         class="page-btn <?= $p === $result['page'] ? 'active' : '' ?>"><?= $p ?></a>
    <?php endfor; ?>
  </div>
</div>
<?php endif; ?>

<?php endif; ?>

<?php
$extraJs = '<script src="' . APP_URL . '/assets/js/main.js"></script>';
include __DIR__ . '/../views/layouts/footer.php';
?>
