<?php


require_once __DIR__ . '/../includes/bootstrap.php';
requireRole('analyst');
$user = currentUser();
require_once __DIR__ . '/../models/Survey.php';
require_once __DIR__ . '/../models/Response.php';

$pageTitle  = 'Detailed Reports';
$activePage = 'analytics';

$surveys = Database::query(
    "SELECT s.*, u.name AS creator_name,
            (SELECT COUNT(*) FROM responses r WHERE r.survey_id=s.id AND r.status='submitted') AS response_count,
            (SELECT COUNT(*) FROM survey_assignments sa WHERE sa.survey_id=s.id) AS assigned_count
     FROM surveys s
     JOIN users u ON u.id=s.created_by
     ORDER BY s.created_at DESC"
)->fetchAll();

$selectedId = sanitizeInt($_GET['survey_id'] ?? ($surveys[0]['id'] ?? 0));
$analytics  = null;
$selected   = null;

if ($selectedId) {
    $selected  = Survey::find($selectedId);
    $analytics = Survey::analytics($selectedId);
}

$statusFilter = sanitize($_GET['status'] ?? '');
$dateFrom     = sanitize($_GET['date_from'] ?? '');
$dateTo       = sanitize($_GET['date_to'] ?? '');

include __DIR__ . '/../views/layouts/header.php';
?>

<div class="page-header flex-between">
  <div>
    <h1>Detailed Reports</h1>
    <p>In-depth response analysis per survey</p>
  </div>
  <?php if ($selectedId): ?>
  <div style="display:flex;gap:10px">
    <a href="<?= APP_URL ?>/analyst/export.php?survey_id=<?= $selectedId ?>&type=csv" class="btn btn-outline">⬇ CSV</a>
    <a href="<?= APP_URL ?>/analyst/export.php?survey_id=<?= $selectedId ?>&type=pdf" class="btn btn-outline">🖨 PDF</a>
  </div>
  <?php endif; ?>
</div>

<div style="display:grid;grid-template-columns:280px 1fr;gap:20px;align-items:start">

  <div class="card" style="position:sticky;top:80px">
    <div class="card-header"><h3>📋 Surveys</h3></div>
    <div style="max-height:560px;overflow-y:auto">
      <?php foreach ($surveys as $s): ?>
      <a href="?survey_id=<?= $s['id'] ?>"
         style="display:block;padding:12px 16px;border-bottom:1px solid var(--border);
                background:<?= $s['id']==$selectedId?'var(--bg-hover)':'transparent' ?>;
                border-left:3px solid <?= $s['id']==$selectedId?'var(--cyan)':'transparent' ?>;
                text-decoration:none;transition:all 0.2s">
        <div style="font-size:13px;font-weight:600;color:var(--text-primary);margin-bottom:4px">
          <?= sanitize(mb_substr($s['title'],0,36)) ?>
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center">
          <span class="badge badge-<?= $s['status'] ?>" style="font-size:10px"><?= $s['status'] ?></span>
          <span style="font-size:11px;color:var(--cyan)"><?= $s['response_count'] ?> resp.</span>
        </div>
      </a>
      <?php endforeach; ?>
      <?php if (empty($surveys)): ?>
        <div class="empty-state" style="padding:30px 16px"><p>No surveys yet.</p></div>
      <?php endif; ?>
    </div>
  </div>

  <div>
    <?php if (!$selected || !$analytics): ?>
      <div class="empty-state">
        <div class="empty-icon">📊</div>
        <h3>Select a survey</h3>
        <p>Choose a survey from the left to see its analytics.</p>
      </div>
    <?php else: ?>

    <div class="card mb-4" style="padding:20px 24px">
      <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:12px">
        <div>
          <h2 style="font-family:var(--font-head);font-size:20px;margin-bottom:6px"><?= sanitize($selected['title']) ?></h2>
          <p class="text-secondary text-sm"><?= sanitize($selected['description'] ?: 'No description.') ?></p>
        </div>
        <span class="badge badge-<?= $selected['status'] ?>"><?= ucfirst($selected['status']) ?></span>
      </div>
      <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-top:20px">
        <?php
          $assigned = (int)Database::query('SELECT COUNT(*) FROM survey_assignments WHERE survey_id=?', [$selectedId])->fetchColumn();
          $submitted = $analytics['total_responses'];
          $completion = $assigned > 0 ? round($submitted/$assigned*100) : 0;
        ?>
        <div style="text-align:center">
          <div style="font-family:var(--font-head);font-size:28px;font-weight:800;color:var(--cyan)"><?= $submitted ?></div>
          <div class="text-xs text-muted">Total Responses</div>
        </div>
        <div style="text-align:center">
          <div style="font-family:var(--font-head);font-size:28px;font-weight:800;color:var(--green)"><?= $completion ?>%</div>
          <div class="text-xs text-muted">Completion Rate</div>
        </div>
        <div style="text-align:center">
          <div style="font-family:var(--font-head);font-size:28px;font-weight:800"><?= $assigned ?></div>
          <div class="text-xs text-muted">Assigned Members</div>
        </div>
        <div style="text-align:center">
          <div style="font-family:var(--font-head);font-size:28px;font-weight:800"><?= count($analytics['questions']) ?></div>
          <div class="text-xs text-muted">Questions</div>
        </div>
      </div>
      <div style="margin-top:16px">
        <div class="progress-bar">
          <div class="progress-fill" style="width:<?= $completion ?>%"></div>
        </div>
      </div>
    </div>

    <?php if (empty($analytics['questions'])): ?>
      <div class="empty-state">
        <div class="empty-icon">📭</div>
        <h3>No responses yet</h3>
        <p>There are no submitted responses for this survey.</p>
      </div>
    <?php else: ?>

    <?php foreach ($analytics['questions'] as $qi => $qData):
      $q       = $qData['question'];
      $counts  = $qData['counts'];
      $total   = $qData['total_answers'];
      $isChoice = in_array($q['type'], ['multiple_choice','checkbox','dropdown']);
      $chartId  = 'chart_q_' . $q['id'];
    ?>

    <div class="card mb-4" id="printable-<?= $selectedId ?>">
      <div class="card-header flex-between">
        <div style="display:flex;align-items:center;gap:10px">
          <span class="question-number"><?= $qi + 1 ?></span>
          <div>
            <h3 style="font-size:14px;font-weight:600"><?= sanitize($q['question_text']) ?></h3>
            <span class="text-xs text-muted"><?= str_replace('_',' ',ucfirst($q['type'])) ?> &bull; <?= $total ?> answers</span>
          </div>
        </div>
        <div style="display:flex;gap:6px">
          <?php if ($isChoice && !empty($counts)): ?>
            <button class="btn btn-ghost btn-sm" onclick="toggleChartType('<?= $chartId ?>')">Switch Chart</button>
          <?php endif; ?>
        </div>
      </div>
      <div class="card-body">
        <?php if ($isChoice && !empty($counts)): ?>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;align-items:center">
          <div>
            <canvas id="<?= $chartId ?>" style="max-height:220px"></canvas>
          </div>
          <div>
            <?php
              arsort($counts);
              $grandTotal = array_sum($counts);
              foreach ($counts as $option => $count):
                $pct = $grandTotal > 0 ? round($count/$grandTotal*100) : 0;
            ?>
            <div style="margin-bottom:12px">
              <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:5px">
                <span><?= sanitize($option) ?></span>
                <span style="color:var(--cyan);font-weight:600"><?= $count ?> (<?= $pct ?>%)</span>
              </div>
              <div class="progress-bar" style="height:6px">
                <div class="progress-fill" style="width:<?= $pct ?>%"></div>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
        <?php elseif (!empty($counts)): ?>
          <div style="max-height:200px;overflow-y:auto">
            <?php foreach (array_slice($counts, 0, 20, true) as $ans => $cnt): ?>
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border);font-size:13px">
              <span><?= sanitize($ans) ?></span>
              <span class="text-muted"><?= $cnt ?>×</span>
            </div>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <p class="text-muted text-sm">No answers recorded for this question.</p>
        <?php endif; ?>
      </div>
    </div>

    <?php if ($isChoice && !empty($counts)): ?>
    <script>
    document.addEventListener("DOMContentLoaded", function() {
      const labels = <?= json_encode(array_keys($counts)) ?>;
      const data   = <?= json_encode(array_values($counts)) ?>;
      Charts.doughnut("<?= $chartId ?>", labels, data);
      document.getElementById("<?= $chartId ?>").dataset.type  = "doughnut";
      document.getElementById("<?= $chartId ?>").dataset.labels = JSON.stringify(labels);
      document.getElementById("<?= $chartId ?>").dataset.data   = JSON.stringify(data);
    });
    </script>
    <?php endif; ?>

    <?php endforeach; ?>
    <?php endif; ?>

    <?php endif; ?>
  </div>
</div>

<?php
$extraJs = '
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="' . APP_URL . '/assets/js/main.js"></script>
<script src="' . APP_URL . '/assets/js/charts.js"></script>';

$initScript = '
function toggleChartType(chartId) {
  const canvas = document.getElementById(chartId);
  if (!canvas) return;
  const labels = JSON.parse(canvas.dataset.labels || "[]");
  const data   = JSON.parse(canvas.dataset.data   || "[]");
  const type   = canvas.dataset.type;
  Charts.destroy(chartId);
  if (type === "doughnut") {
    Charts.bar(chartId, labels, data, "Responses");
    canvas.dataset.type = "bar";
  } else {
    Charts.doughnut(chartId, labels, data);
    canvas.dataset.type = "doughnut";
  }
}
';

include __DIR__ . '/../views/layouts/footer.php';
?>
