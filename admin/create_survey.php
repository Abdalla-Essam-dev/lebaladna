<?php


require_once __DIR__ . '/../includes/bootstrap.php';
requireRole('admin');
$user = currentUser();
require_once __DIR__ . '/../models/Survey.php';

$pageTitle  = 'Create Survey';
$activePage = 'create_survey';
$error      = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request token.';
    } else {
        $title       = sanitize($_POST['title'] ?? '');
        $description = sanitize($_POST['description'] ?? '');
        $status      = in_array($_POST['status']??'draft', ['draft','active','scheduled']) ? $_POST['status'] : 'draft';
        $open_date   = !empty($_POST['open_date'])  ? $_POST['open_date']  : null;
        $close_date  = !empty($_POST['close_date']) ? $_POST['close_date'] : null;
        $questionsRaw = $_POST['questions_data'] ?? '[]';

        if (!$title) {
            $error = 'Survey title is required.';
        } else {
            $questions = json_decode($questionsRaw, true) ?? [];

            $surveyId = Survey::create([
                'title'       => $title,
                'description' => $description,
                'status'      => $status,
                'created_by'  => $user['id'],
                'open_date'   => $open_date,
                'close_date'  => $close_date,
            ]);

            if (!empty($questions)) {
                Survey::saveQuestions($surveyId, $questions);
            }


            $memberIds = $_POST['member_ids'] ?? [];
            if (!empty($memberIds)) {
                Survey::assignMembers($surveyId, $memberIds, $user['id']);
            }

            logActivity('survey_created', "Survey created: $title (ID: $surveyId)");
            flash('success', 'Survey created successfully!');
            redirect(APP_URL . '/admin/edit_survey.php?id=' . $surveyId);
        }
    }
}

// Load all members for assignment
$members = Database::query("SELECT id, name, email FROM users WHERE role='member' AND is_active=1 ORDER BY name")->fetchAll();

include __DIR__ . '/../views/layouts/header.php';
?>

<div class="page-header">
  <h1>Create New Survey</h1>
  <p>Build your survey form and assign it to members.</p>
</div>

<?php if ($error): ?>
  <div class="alert alert-error"><?= sanitize($error) ?></div>
<?php endif; ?>

<form method="POST" id="surveyForm" onsubmit="return validateSurveyForm()">
  <?= csrfField() ?>
  <input type="hidden" name="questions_data" id="questionsData">

  <div class="card-grid" style="grid-template-columns:1fr 340px;gap:20px">


    <div>
      <div class="card mb-4">
        <div class="card-header"><h3>📝 Survey Details</h3></div>
        <div class="card-body">
          <div class="form-group">
            <label class="form-label">Survey Title <span class="required">*</span></label>
            <input type="text" id="surveyTitle" name="title" class="form-control" placeholder="e.g. Community Needs Assessment 2025" required>
          </div>
          <div class="form-group">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3" placeholder="What is this survey about?"></textarea>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label class="form-label">Open Date</label>
              <input type="datetime-local" name="open_date" class="form-control">
            </div>
            <div class="form-group">
              <label class="form-label">Close Date</label>
              <input type="datetime-local" name="close_date" class="form-control">
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Status</label>
            <select name="status" class="form-control">
              <option value="draft">Draft (not visible to members)</option>
              <option value="active">Active (open for responses)</option>
              <option value="scheduled">Scheduled (opens on date above)</option>
            </select>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-header flex-between">
          <h3>❓ Questions</h3>
          <span class="badge badge-draft" id="qCount">0 questions</span>
        </div>
        <div class="card-body">
          <div id="questionsContainer"></div>

          <!-- Add Question Buttons -->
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
          <p class="text-secondary text-sm" style="margin-bottom:12px">Select members who will receive this survey.</p>
          <div style="max-height:260px;overflow-y:auto">
            <?php foreach ($members as $m): ?>
            <label class="check-item" style="display:flex;padding:8px 0;border-bottom:1px solid var(--border)">
              <input type="checkbox" name="member_ids[]" value="<?= $m['id'] ?>">
              <div>
                <div style="font-size:13px;font-weight:600"><?= sanitize($m['name']) ?></div>
                <div style="font-size:11px;color:var(--text-muted)"><?= sanitize($m['email']) ?></div>
              </div>
            </label>
            <?php endforeach; ?>
            <?php if (empty($members)): ?>
              <p class="text-muted text-sm">No members found.</p>
            <?php endif; ?>
          </div>
          <button type="button" class="btn btn-ghost btn-sm mt-2" id="selectAllMembers">Select All</button>
        </div>
      </div>

      <div class="card">
        <div class="card-body">
          <button type="submit" class="btn btn-primary w-100 btn-lg">
            💾 Save Survey
          </button>
          <a href="<?= APP_URL ?>/admin/surveys.php" class="btn btn-outline w-100 mt-2">Cancel</a>
        </div>
      </div>
    </div>
  </div>
</form>

<?php
$extraJs = '
<script src="' . APP_URL . '/assets/js/main.js"></script>
<script src="' . APP_URL . '/assets/js/survey-builder.js"></script>';

$initScript = '
SurveyBuilder.render();

// Update question count badge
const origRender = SurveyBuilder.render.bind(SurveyBuilder);
SurveyBuilder.render = function() {
  origRender();
  const el = document.getElementById("qCount");
  if (el) el.textContent = SurveyBuilder.questions.length + " question" + (SurveyBuilder.questions.length !== 1 ? "s" : "");
};
SurveyBuilder.render();

// Select all members
document.getElementById("selectAllMembers")?.addEventListener("click", function() {
  const boxes = document.querySelectorAll("input[name=\"member_ids[]\"]");
  const allChecked = [...boxes].every(b => b.checked);
  boxes.forEach(b => b.checked = !allChecked);
  this.textContent = allChecked ? "Select All" : "Deselect All";
});
';

include __DIR__ . '/../views/layouts/footer.php';
?>
