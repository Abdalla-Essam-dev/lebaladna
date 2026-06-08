<?php


require_once __DIR__ . '/../includes/bootstrap.php';
requireRole('member');
$user = currentUser();
require_once __DIR__ . '/../models/Survey.php';

$pageTitle  = 'My Surveys';
$activePage = 'surveys';

$surveys     = Survey::assignedTo($user['id']);
$filterStatus = sanitize($_GET['status'] ?? '');
$search       = sanitize($_GET['search'] ?? '');

if ($filterStatus || $search) {
    $surveys = array_filter($surveys, function($s) use ($filterStatus, $search) {
        $matchStatus = !$filterStatus || $s['status'] === $filterStatus ||
            ($filterStatus === 'submitted' && $s['response_status'] === 'submitted') ||
            ($filterStatus === 'pending'   && $s['response_status'] !== 'submitted' && $s['status'] === 'active');
        $matchSearch = !$search || stripos($s['title'], $search) !== false || stripos($s['description'], $search) !== false;
        return $matchStatus && $matchSearch;
    });
}

include __DIR__ . '/../views/layouts/header.php';
?>

<div class="page-header">
  <h1>My Surveys</h1>
  <p>All surveys assigned to you.</p>
</div>

<div class="card mb-4" style="padding:16px 20px">
  <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end">
    <div style="flex:1;min-width:180px">
      <label class="form-label">Search</label>
      <input type="text" name="search" class="form-control" placeholder="Search surveys…" value="<?= sanitize($search) ?>">
    </div>
    <div>
      <label class="form-label">Filter</label>
      <select name="status" class="form-control">
        <option value="">All</option>
        <option value="pending"   <?= $filterStatus==='pending'  ?'selected':''?>>Pending</option>
        <option value="submitted" <?= $filterStatus==='submitted'?'selected':''?>>Completed</option>
        <option value="closed"    <?= $filterStatus==='closed'   ?'selected':''?>>Closed</option>
      </select>
    </div>
    <div style="display:flex;gap:8px">
      <button type="submit" class="btn btn-primary">Filter</button>
      <a href="<?= APP_URL ?>/member/surveys.php" class="btn btn-outline">Reset</a>
    </div>
  </form>
</div>

<div class="card">
  <div class="table-wrapper">
    <table>
      <thead>
        <tr>
          <th>Survey</th>
          <th>Assigned</th>
          <th>Closes</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($surveys)): ?>
          <tr><td colspan="5" style="text-align:center;padding:40px;color:var(--text-muted)">No surveys found.</td></tr>
        <?php else: ?>
          <?php foreach ($surveys as $s):
            $isSubmitted = $s['response_status'] === 'submitted';
            $isDraft     = $s['response_status'] === 'draft';
            $isActive    = $s['status'] === 'active';
          ?>
          <tr>
            <td>
              <div style="font-weight:600"><?= sanitize($s['title']) ?></div>
              <div class="text-xs text-muted"><?= sanitize(mb_substr($s['description'] ?: '', 0, 80)) ?>…</div>
            </td>
            <td class="text-sm text-muted"><?= formatDate($s['assigned_at']) ?></td>
            <td class="text-sm text-muted"><?= $s['close_date'] ? formatDate($s['close_date']) : '—' ?></td>
            <td>
              <?php if ($isSubmitted): ?>
                <span class="badge badge-active">✓ Completed</span>
              <?php elseif ($isDraft && $isActive): ?>
                <span class="badge badge-scheduled">◷ In Progress</span>
              <?php elseif ($isActive): ?>
                <span class="badge badge-active">● Pending</span>
              <?php else: ?>
                <span class="badge badge-closed">Closed</span>
              <?php endif; ?>
            </td>
            <td>
              <?php if ($isSubmitted): ?>
                <span class="btn btn-ghost btn-sm" style="pointer-events:none;color:var(--green)">✓ Done</span>
              <?php elseif ($isActive): ?>
                <a href="<?= APP_URL ?>/member/fill_survey.php?id=<?= $s['id'] ?>" class="btn btn-primary btn-sm">
                  <?= $isDraft ? '▶ Continue' : '▶ Start' ?>
                </a>
              <?php else: ?>
                <span class="text-muted text-sm">—</span>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php
$extraJs = '<script src="' . APP_URL . '/assets/js/main.js"></script>';
include __DIR__ . '/../views/layouts/footer.php';
?>
