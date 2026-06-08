<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Report — <?= sanitize($survey['title']) ?></title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: Arial, sans-serif; color: #1a1a2e; background: #fff; padding: 32px; font-size: 13px; }
    h1   { font-size: 22px; font-weight: 800; margin-bottom: 6px; color: #0d1117; }
    h2   { font-size: 16px; font-weight: 700; margin: 24px 0 12px; color: #0d1117; }
    h3   { font-size: 14px; font-weight: 700; margin-bottom: 8px; }
    p    { color: #555; line-height: 1.6; margin-bottom: 8px; }
    .header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 28px; padding-bottom: 20px; border-bottom: 2px solid #00d4e8; }
    .logo   { font-size: 20px; font-weight: 800; color: #00d4e8; }
    .meta   { font-size: 12px; color: #888; }
    .stats  { display: grid; grid-template-columns: repeat(4,1fr); gap: 16px; margin-bottom: 24px; }
    .stat   { background: #f8f9fa; border-radius: 8px; padding: 14px; text-align: center; border-top: 3px solid #00d4e8; }
    .stat-val  { font-size: 26px; font-weight: 800; color: #0d1117; }
    .stat-lbl  { font-size: 11px; color: #888; margin-top: 4px; text-transform: uppercase; letter-spacing: 0.05em; }
    table  { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
    th, td { border: 1px solid #e0e0e0; padding: 9px 12px; text-align: left; }
    th     { background: #f5f5f5; font-weight: 700; font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em; }
    tr:nth-child(even) td { background: #fafafa; }
    .q-block  { background: #f8f9fa; border-radius: 8px; padding: 16px; margin-bottom: 16px; border-left: 4px solid #00d4e8; }
    .q-num    { display: inline-block; background: #00d4e8; color: #fff; width: 22px; height: 22px; border-radius: 50%; text-align: center; line-height: 22px; font-size: 11px; font-weight: 700; margin-right: 8px; }
    .q-title  { font-weight: 700; font-size: 14px; }
    .bar-row  { margin: 8px 0; }
    .bar-label { font-size: 12px; margin-bottom: 3px; display: flex; justify-content: space-between; }
    .bar-bg   { background: #e0e0e0; height: 8px; border-radius: 4px; }
    .bar-fill { background: #00d4e8; height: 8px; border-radius: 4px; }
    .badge    { display: inline-block; padding: 3px 10px; border-radius: 99px; font-size: 11px; font-weight: 700; }
    .badge-active  { background: #e0fef0; color: #00a854; }
    .badge-closed  { background: #fdecea; color: #d32f2f; }
    .badge-draft   { background: #f5f5f5; color: #666; }
    .footer { margin-top: 40px; padding-top: 16px; border-top: 1px solid #e0e0e0; font-size: 11px; color: #aaa; display: flex; justify-content: space-between; }
    @media print {
      body { padding: 16px; }
      .no-print { display: none; }
    }
  </style>
</head>
<body>

<div class="no-print" style="margin-bottom:24px;display:flex;gap:12px">
  <button onclick="window.print()" style="background:#00d4e8;color:#fff;border:none;padding:10px 24px;border-radius:6px;font-weight:700;cursor:pointer;font-size:14px">
    🖨 Print / Save PDF
  </button>
  <button onclick="window.close()" style="background:#f5f5f5;color:#333;border:none;padding:10px 20px;border-radius:6px;cursor:pointer;font-size:14px">
    Close
  </button>
</div>

<div class="header">
  <div>
    <div class="logo">⚡ LEBALADNA</div>
    <div class="meta">Survey Analytics Report</div>
  </div>
  <div style="text-align:right">
    <div style="font-weight:700;font-size:15px"><?= sanitize($survey['title']) ?></div>
    <div class="meta">Generated: <?= date('d M Y H:i') ?></div>
    <div class="meta">By: <?= sanitize($user['name']) ?></div>
  </div>
</div>

<h2>Survey Overview</h2>
<table>
  <tr><th width="200">Title</th><td><?= sanitize($survey['title']) ?></td></tr>
  <tr><th>Description</th><td><?= sanitize($survey['description'] ?: '—') ?></td></tr>
  <tr><th>Status</th><td><span class="badge badge-<?= $survey['status'] ?>"><?= ucfirst($survey['status']) ?></span></td></tr>
  <tr><th>Open Date</th><td><?= $survey['open_date'] ? formatDate($survey['open_date'],'d M Y H:i') : '—' ?></td></tr>
  <tr><th>Close Date</th><td><?= $survey['close_date'] ? formatDate($survey['close_date'],'d M Y H:i') : '—' ?></td></tr>
  <tr><th>Total Questions</th><td><?= count($analytics['questions']) ?></td></tr>
</table>

<?php
$assigned    = (int)Database::query('SELECT COUNT(*) FROM survey_assignments WHERE survey_id=?', [$sid])->fetchColumn();
$submitted   = $analytics['total_responses'];
$completion  = $assigned > 0 ? round($submitted/$assigned*100) : 0;
?>
<div class="stats">
  <div class="stat"><div class="stat-val"><?= $submitted ?></div><div class="stat-lbl">Responses</div></div>
  <div class="stat"><div class="stat-val"><?= $assigned ?></div><div class="stat-lbl">Assigned</div></div>
  <div class="stat"><div class="stat-val"><?= $completion ?>%</div><div class="stat-lbl">Completion</div></div>
  <div class="stat"><div class="stat-val"><?= $assigned - $submitted ?></div><div class="stat-lbl">Pending</div></div>
</div>

<h2>Question-by-Question Analysis</h2>

<?php foreach ($analytics['questions'] as $qi => $qData):
  $q      = $qData['question'];
  $counts = $qData['counts'];
  $total  = $qData['total_answers'];
  $isChoice = in_array($q['type'], ['multiple_choice','checkbox','dropdown']);
?>
<div class="q-block">
  <div class="q-title">
    <span class="q-num"><?= $qi + 1 ?></span>
    <?= sanitize($q['question_text']) ?>
    <?php if ($q['is_required']): ?><span style="color:#d32f2f;margin-left:4px">*</span><?php endif; ?>
  </div>
  <div style="font-size:11px;color:#888;margin:4px 0 12px 30px"><?= str_replace('_',' ',ucfirst($q['type'])) ?> &bull; <?= $total ?> answers</div>

  <?php if ($isChoice && !empty($counts)):
    arsort($counts);
    $grandTotal = array_sum($counts);
    foreach ($counts as $opt => $cnt):
      $pct = $grandTotal > 0 ? round($cnt/$grandTotal*100) : 0;
  ?>
  <div class="bar-row" style="margin-left:30px">
    <div class="bar-label">
      <span><?= sanitize($opt) ?></span>
      <span style="font-weight:700"><?= $cnt ?> (<?= $pct ?>%)</span>
    </div>
    <div class="bar-bg"><div class="bar-fill" style="width:<?= $pct ?>%"></div></div>
  </div>
  <?php endforeach;
  elseif (!empty($counts)): ?>
    <table style="margin-left:30px;width:calc(100% - 30px)">
      <thead><tr><th>Answer</th><th>Count</th></tr></thead>
      <tbody>
        <?php foreach (array_slice($counts, 0, 10, true) as $ans => $cnt): ?>
        <tr><td><?= sanitize($ans) ?></td><td><?= $cnt ?></td></tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php else: ?>
    <p style="margin-left:30px;color:#aaa;font-size:12px">No answers recorded.</p>
  <?php endif; ?>
</div>
<?php endforeach; ?>

<div class="footer">
  <span>Lebaladna Survey Helper v1.0 — Confidential</span>
  <span>Report generated on <?= date('d M Y H:i') ?></span>
</div>

</body>
</html>
