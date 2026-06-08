<?php


require_once __DIR__ . '/../includes/bootstrap.php';
requireRole('admin');
$user = currentUser();
require_once __DIR__ . '/../models/Survey.php';

$surveyId = sanitizeInt($_GET['id'] ?? 0);
$survey   = Survey::find($surveyId);

if (!$survey) {
    flash('error', 'Survey not found.');
    redirect(APP_URL . '/admin/surveys.php');
}

$pageTitle  = 'Edit Survey';
$activePage = 'surveys';
$error      = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request token.';
    } else {
        $title        = sanitize($_POST['title'] ?? '');
        $description  = sanitize($_POST['description'] ?? '');
        $status       = in_array($_POST['status']??'draft',['draft','active','closed','scheduled']) ? $_POST['status'] : 'draft';
        $open_date    = !empty($_POST['open_date'])  ? $_POST['open_date']  : null;
        $close_date   = !empty($_POST['close_date']) ? $_POST['close_date'] : null;
        $questionsRaw = $_POST['questions_data'] ?? '[]';

        if (!$title) {
            $error = 'Survey title is required.';
        } else {
            Survey::update($surveyId, [
                'title'       => $title,
                'description' => $description,
                'status'      => $status,
                'open_date'   => $open_date,
                'close_date'  => $close_date,
            ]);

            $questions = json_decode($questionsRaw, true) ?? [];
            Survey::saveQuestions($surveyId, $questions);

            Database::query('DELETE FROM survey_assignments WHERE survey_id=?', [$surveyId]);
            $memberIds = $_POST['member_ids'] ?? [];
            if (!empty($memberIds)) {
                Survey::assignMembers($surveyId, $memberIds, $user['id']);
            }

            logActivity('survey_edited', "Survey updated: {$title} (ID: {$surveyId})");
            flash('success', 'Survey updated successfully!');
            redirect(APP_URL . '/admin/edit_survey.php?id=' . $surveyId);
        }
    }
}

$existingQuestions = Survey::questions($surveyId);

$assignedIds = Database::query(
    'SELECT user_id FROM survey_assignments WHERE survey_id=?', [$surveyId]
)->fetchAll(PDO::FETCH_COLUMN);

$members = Database::query(
    "SELECT id, name, email FROM users WHERE role='member' AND is_active=1 ORDER BY name"
)->fetchAll();

include __DIR__ . '/../views/layouts/header.php';
?>

<div class="page-header flex-between">
  <div>
    <h1>Edit Survey</h1>
    <p><?= sanitize($survey['title']) ?></p>
  </div>
  <div style="display:flex;gap:10px">
    <a href="<?= APP_URL ?>/admin/surveys.php" class="btn btn-outline">← Back</a>
  </div>
</div>

<?php if ($error): ?>
  <div class="alert alert-error"><?= sanitize($error) ?></div>
<?php endif; ?>

<form method="POST" id="surveyForm" onsubmit="return validateSurveyForm()">
  <?= csrfField() ?>
  <input type="hidden" name="questions_data" id="questionsData">

  <div style="display:grid;grid-template-columns:1fr 340px;gap:20px">
    <div>
      <div class="card mb-4">
        <div class="card-header"><h3>📝 Survey Details</h3></div>
        <div class="card-body">
          <div class="form-group">
            <label class="form-label">Survey Title <span class="required">*</span></label>
            <input type="text" id="surveyTitle" name="title" class="form-control"
              value="<?= sanitize($survey['title']) ?>" required>
          </div>
          <div class="form-group">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3"><?= sanitize($survey['description']) ?></textarea>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label class="form-label">Open Date</label>
              <input type="datetime-local" name="open_date" class="form-control"
                value="<?= $survey['open_date'] ? date('Y-m-d\TH:i', strtotime($survey['open_date'])) : '' ?>">
            </div>
            <div class="form-group">
              <label class="form-label">Close Date</label>
              <input type="datetime-local" name="close_date" class="form-control"
                value="<?= $survey['close_date'] ? date('Y-m-d\TH:i', strtotime($survey['close_date'])) : '' ?>">
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Status</label>
            <select name="status" class="form-control">
              <?php foreach (['draft','active','closed','scheduled'] as $s): ?>
                <option value="<?= $s ?>" <?= $survey['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-header flex-between">
          <h3>❓ Questions</h3>
          <span class="badge badge-draft" id="qCount"><?= count($existingQuestions) ?> questions</span>
        </div>
        <div class="card-body">
          <div id="questionsContainer"></div>
          <div style="margin-top:16px;padding-top:16px;border-top:1px solid var(--border)">
            <p class="text-secondary text-sm" style="margin-bottom:12px">Add question type:</p>
            <div style="display:flex;flex-wrap:wrap;gap:8px">
              <button type="button" class="btn btn-outline btn-sm" onclick="SurveyBuilder.add('text')">✏️ Short Text</button>
              <button type="button" class="btn btn-outline btn-sm" onclick="SurveyBuilder.add('paragraph')">📄 Paragraph</button>
              <button type="button" class="btn btn-outline btn-sm" onclick="SurveyBuilder.add('multiple_choice')">🔘 Multiple Choice</button>
              <button type="button" class="btn btn-outline btn-sm" onclick="SurveyBuilder.add('checkbox')">☑️ Checkbox</button>
              <button type="button" class="btn btn-outline btn-sm" onclick="SurveyBuilder.add('dropdown')">▾ Dropdown</button>
              <button type="button" class="btn btn-outline btn-sm" onclick="SurveyBuilder.add('number')">🔢 Number</button>
              <button type="button" class="btn btn-outline btn-sm" onclick="SurveyBuilder.add('date')">📅 Date</button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div>
      <div class="card mb-4">
        <div class="card-header"><h3>👥 Assign Members</h3></div>
        <div class="card-body">
          <div style="max-height:260px;overflow-y:auto">
            <?php foreach ($members as $m): ?>
            <label class="check-item" style="display:flex;padding:8px 0;border-bottom:1px solid var(--border)">
              <input type="checkbox" name="member_ids[]" value="<?= $m['id'] ?>"
                <?= in_array($m['id'], $assignedIds) ? 'checked' : '' ?>>
              <div>
                <div style="font-size:13px;font-weight:600"><?= sanitize($m['name']) ?></div>
                <div style="font-size:11px;color:var(--text-muted)"><?= sanitize($m['email']) ?></div>
              </div>
            </label>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-body">
          <button type="submit" class="btn btn-primary w-100 btn-lg">💾 Save Changes</button>
          <a href="<?= APP_URL ?>/admin/surveys.php" class="btn btn-outline w-100 mt-2">Cancel</a>
          <hr style="border-color:var(--border);margin:16px 0">
          <a href="<?= APP_URL ?>/admin/surveys.php?delete=<?= $surveyId ?>"
             class="btn btn-outline w-100" style="color:var(--danger);border-color:var(--danger)"
             data-confirm-delete="Delete this survey? All responses will be lost.">🗑 Delete Survey</a>
        </div>
      </div>
    </div>
  </div>
</form>

<?php
$extraJs = '
<script src="' . APP_URL . '/assets/js/main.js"></script>
<script src="' . APP_URL . '/assets/js/survey-builder.js"></script>';

$jsQuestions = json_encode(array_map(function($q) {
    return [
        'question_text' => $q['question_text'],
        'type'          => $q['type'],
        'is_required'   => (bool)$q['is_required'],
        'options'       => $q['options'] ? json_decode($q['options'], true) : [],
    ];
}, $existingQuestions));

$initScript = '
SurveyBuilder.load(' . $jsQuestions . ');

const origRender = SurveyBuilder.render.bind(SurveyBuilder);
SurveyBuilder.render = function() {
  origRender();
  const el = document.getElementById("qCount");
  if (el) el.textContent = SurveyBuilder.questions.length + " question" + (SurveyBuilder.questions.length !== 1 ? "s" : "");
};
';

include __DIR__ . '/../views/layouts/footer.php';
?>
