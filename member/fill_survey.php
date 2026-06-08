<?php


require_once __DIR__ . '/../includes/bootstrap.php';
requireRole('member');
$user = currentUser();
require_once __DIR__ . '/../models/Survey.php';
require_once __DIR__ . '/../models/Response.php';

$surveyId = sanitizeInt($_GET['id'] ?? 0);
$survey   = Survey::find($surveyId);


if (!$survey) {
    flash('error', 'Survey not found.');
    redirect(APP_URL . '/member/surveys.php');
}

$isAssigned = Database::query(
    'SELECT id FROM survey_assignments WHERE survey_id=? AND user_id=?',
    [$surveyId, $user['id']]
)->fetch();

if (!$isAssigned) {
    flash('error', 'You are not assigned to this survey.');
    redirect(APP_URL . '/member/surveys.php');
}

if ($survey['status'] !== 'active') {
    flash('error', 'This survey is not currently active.');
    redirect(APP_URL . '/member/surveys.php');
}

$questions = Survey::questions($surveyId);
$response  = Response::getOrCreate($surveyId, $user['id']);

if ($response['status'] === 'submitted') {
    flash('info', 'You have already submitted this survey.');
    redirect(APP_URL . '/member/surveys.php');
}

$existingAnswers = [];
if ($response['id']) {
    $ans = Response::answers($response['id']);
    foreach ($ans as $a) {
        $existingAnswers[$a['question_id']] = $a['answer_json']
            ? json_decode($a['answer_json'], true)
            : $a['answer_text'];
    }
}

$pageTitle  = sanitize($survey['title']);
$activePage = 'surveys';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        echo json_encode(['success' => false, 'error' => 'Invalid token']);
        exit;
    }

    $answers = $_POST['answers'] ?? [];

    $cleanAnswers = [];
    foreach ($answers as $qid => $val) {
        $qid = (int) $qid;
        if (is_array($val)) {
            $cleanAnswers[$qid] = array_map('strip_tags', $val);
        } else {
            $cleanAnswers[$qid] = strip_tags(trim($val));
        }
    }

    Response::saveAnswers($response['id'], $cleanAnswers);

    if ($_POST['action'] === 'submit') {
        $missing = [];
        foreach ($questions as $q) {
            if ($q['is_required']) {
                $val = $cleanAnswers[$q['id']] ?? '';
                if (empty($val) || (is_array($val) && count($val) === 0)) {
                    $missing[] = $q['question_text'];
                }
            }
        }
        if ($missing) {
            echo json_encode(['success' => false, 'error' => 'Please answer all required questions.', 'missing' => $missing]);
            exit;
        }
        Response::submit($response['id']);
        logActivity('survey_submitted', "Survey '{$survey['title']}' submitted by {$user['name']}");
        echo json_encode(['success' => true, 'redirect' => APP_URL . '/member/surveys.php?submitted=1']);
    } else {
        echo json_encode(['success' => true, 'message' => 'Draft saved.']);
    }
    exit;
}

include __DIR__ . '/../views/layouts/header.php';
?>

<div class="page-header flex-between">
  <div>
    <h1><?= sanitize($survey['title']) ?></h1>
    <p><?= sanitize($survey['description'] ?: '') ?></p>
  </div>
  <a href="<?= APP_URL ?>/member/surveys.php" class="btn btn-outline btn-sm">← Back</a>
</div>

<div class="card mb-4" style="padding:20px 24px">
  <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:10px">
    <span style="font-weight:600">Progress</span>
    <span id="progressText" style="color:var(--cyan)">Question 1 of <?= count($questions) ?></span>
  </div>
  <div class="progress-bar">
    <div class="progress-fill" id="progressFill" style="width:0%"></div>
  </div>
</div>

<div id="surveyWizard">
  <?php if (empty($questions)): ?>
    <div class="empty-state">
      <div class="empty-icon">📭</div>
      <h3>No questions</h3>
      <p>This survey has no questions yet.</p>
    </div>
  <?php else: ?>

  <?php foreach ($questions as $i => $q):
    $options = $q['options'] ? json_decode($q['options'], true) : [];
    $existing = $existingAnswers[$q['id']] ?? null;
  ?>
  <div class="card mb-3 question-step" id="qStep-<?= $i ?>" style="<?= $i > 0 ? 'display:none' : '' ?>">
    <div class="card-header">
      <div style="display:flex;align-items:center;gap:12px">
        <span class="question-number"><?= $i + 1 ?></span>
        <div>
          <h3 style="font-size:15px;font-weight:600">
            <?= sanitize($q['question_text']) ?>
            <?php if ($q['is_required']): ?>
              <span class="required" title="Required">*</span>
            <?php endif; ?>
          </h3>
          <span class="text-xs text-muted"><?= str_replace('_', ' ', ucfirst($q['type'])) ?></span>
        </div>
      </div>
    </div>
    <div class="card-body">

      <?php if ($q['type'] === 'text'): ?>
        <input type="text" class="form-control q-answer"
          data-qid="<?= $q['id'] ?>"
          placeholder="Your answer…"
          value="<?= sanitize($existing ?? '') ?>"
          <?= $q['is_required'] ? 'required' : '' ?>>

      <?php elseif ($q['type'] === 'paragraph'): ?>
        <textarea class="form-control q-answer" rows="5"
          data-qid="<?= $q['id'] ?>"
          placeholder="Write your answer here…"
          <?= $q['is_required'] ? 'required' : '' ?>><?= sanitize($existing ?? '') ?></textarea>

      <?php elseif ($q['type'] === 'number'): ?>
        <input type="number" class="form-control q-answer"
          data-qid="<?= $q['id'] ?>"
          placeholder="Enter a number"
          value="<?= sanitize($existing ?? '') ?>"
          <?= $q['is_required'] ? 'required' : '' ?>>

      <?php elseif ($q['type'] === 'date'): ?>
        <input type="date" class="form-control q-answer"
          data-qid="<?= $q['id'] ?>"
          value="<?= sanitize($existing ?? '') ?>"
          <?= $q['is_required'] ? 'required' : '' ?>>

      <?php elseif ($q['type'] === 'multiple_choice'): ?>
        <div class="check-group" style="flex-direction:column">
          <?php foreach ($options as $opt): ?>
          <label class="check-item" style="padding:10px 14px;background:var(--bg-elevated);border-radius:var(--radius-sm);border:1px solid var(--border);width:100%">
            <input type="radio" name="radio_<?= $q['id'] ?>" class="q-answer" data-qid="<?= $q['id'] ?>"
              value="<?= sanitize($opt) ?>"
              <?= ($existing === $opt) ? 'checked' : '' ?>
              <?= $q['is_required'] ? 'required' : '' ?>>
            <?= sanitize($opt) ?>
          </label>
          <?php endforeach; ?>
        </div>

      <?php elseif ($q['type'] === 'checkbox'): ?>
        <div class="check-group" style="flex-direction:column">
          <?php foreach ($options as $opt): ?>
          <label class="check-item" style="padding:10px 14px;background:var(--bg-elevated);border-radius:var(--radius-sm);border:1px solid var(--border);width:100%">
            <input type="checkbox" class="q-checkbox" data-qid="<?= $q['id'] ?>"
              value="<?= sanitize($opt) ?>"
              <?= (is_array($existing) && in_array($opt, $existing)) ? 'checked' : '' ?>>
            <?= sanitize($opt) ?>
          </label>
          <?php endforeach; ?>
        </div>

      <?php elseif ($q['type'] === 'dropdown'): ?>
        <select class="form-control q-answer" data-qid="<?= $q['id'] ?>" <?= $q['is_required'] ? 'required' : '' ?>>
          <option value="">Select an option…</option>
          <?php foreach ($options as $opt): ?>
          <option value="<?= sanitize($opt) ?>" <?= ($existing === $opt)?'selected':'' ?>><?= sanitize($opt) ?></option>
          <?php endforeach; ?>
        </select>
      <?php endif; ?>

    </div>
  </div>
  <?php endforeach; ?>

  <div style="display:flex;justify-content:space-between;align-items:center;margin-top:24px">
    <button type="button" class="btn btn-outline" id="prevBtn" style="display:none" onclick="Wizard.prev()">
      ← Previous
    </button>
    <div style="display:flex;gap:10px;margin-left:auto">
      <button type="button" class="btn btn-ghost" id="saveDraftBtn" onclick="Wizard.saveDraft()">
        💾 Save Draft
      </button>
      <button type="button" class="btn btn-primary" id="nextBtn" onclick="Wizard.next()">
        Next →
      </button>
      <button type="button" class="btn btn-success" id="submitBtn" style="display:none" onclick="Wizard.submit()">
        ✓ Submit Survey
      </button>
    </div>
  </div>

  <?php endif; ?>
</div>

<?php
$extraJs = '<script src="' . APP_URL . '/assets/js/main.js"></script>';
$initScript = '
const CSRF_TOKEN   = ' . json_encode(csrfToken()) . ';
const TOTAL_Q      = ' . count($questions) . ';
const SAVE_URL     = location.href;
const DRAFT_KEY    = "lebaladna_draft_survey_' . $surveyId . '_user_' . $user['id'] . '";

const Wizard = {
  current: 0,

  collectAnswers() {
    const answers = {};
    // text/textarea/number/date/select
    document.querySelectorAll(".q-answer").forEach(el => {
      const qid = el.dataset.qid;
      if (el.type === "radio") {
        if (el.checked) answers[qid] = el.value;
      } else {
        answers[qid] = el.value;
      }
    });
    // checkboxes (multi)
    const cbGroups = {};
    document.querySelectorAll(".q-checkbox").forEach(el => {
      const qid = el.dataset.qid;
      if (!cbGroups[qid]) cbGroups[qid] = [];
      if (el.checked) cbGroups[qid].push(el.value);
    });
    Object.assign(answers, cbGroups);
    return answers;
  },

  updateProgress() {
    const pct = Math.round(((this.current + 1) / TOTAL_Q) * 100);
    document.getElementById("progressFill").style.width = pct + "%";
    document.getElementById("progressText").textContent = "Question " + (this.current + 1) + " of " + TOTAL_Q;
    document.getElementById("prevBtn").style.display   = this.current > 0 ? "" : "none";
    document.getElementById("nextBtn").style.display   = this.current < TOTAL_Q - 1 ? "" : "none";
    document.getElementById("submitBtn").style.display = this.current === TOTAL_Q - 1 ? "" : "none";
  },

  showStep(n) {
    document.querySelectorAll(".question-step").forEach((el,i) => {
      el.style.display = i === n ? "" : "none";
    });
    this.current = n;
    this.updateProgress();
    window.scrollTo({top:0, behavior:"smooth"});
  },

  next() {
    if (this.current < TOTAL_Q - 1) {
      this.autoSave();
      this.showStep(this.current + 1);
    }
  },

  prev() {
    if (this.current > 0) this.showStep(this.current - 1);
  },

  async autoSave() {
    // Save to localStorage as draft backup
    const answers = this.collectAnswers();
    localStorage.setItem(DRAFT_KEY, JSON.stringify(answers));
  },

  async saveDraft() {
    const btn = document.getElementById("saveDraftBtn");
    btn.disabled = true;
    btn.textContent = "Saving…";

    const answers = this.collectAnswers();
    const fd = new FormData();
    fd.append("csrf_token", CSRF_TOKEN);
    fd.append("action", "draft");
    Object.entries(answers).forEach(([k, v]) => {
      if (Array.isArray(v)) v.forEach(val => fd.append("answers[" + k + "][]", val));
      else fd.append("answers[" + k + "]", v);
    });

    try {
      const res  = await fetch(SAVE_URL, { method: "POST", body: fd });
      const data = await res.json();
      if (data.success) Toast.success("Draft saved successfully!");
      else Toast.error(data.error || "Save failed.");
    } catch(e) { Toast.error("Network error."); }

    btn.disabled = false;
    btn.textContent = "💾 Save Draft";
  },

  async submit() {
    const answers = this.collectAnswers();
    const btn     = document.getElementById("submitBtn");
    btn.disabled  = true;
    btn.textContent = "Submitting…";

    const fd = new FormData();
    fd.append("csrf_token", CSRF_TOKEN);
    fd.append("action", "submit");
    Object.entries(answers).forEach(([k, v]) => {
      if (Array.isArray(v)) v.forEach(val => fd.append("answers[" + k + "][]", val));
      else fd.append("answers[" + k + "]", v);
    });

    try {
      const res  = await fetch(SAVE_URL, { method: "POST", body: fd });
      const data = await res.json();
      if (data.success) {
        localStorage.removeItem(DRAFT_KEY);
        Toast.success("Survey submitted! Redirecting…");
        setTimeout(() => window.location.href = data.redirect, 1500);
      } else {
        Toast.error(data.error || "Submission failed.");
        btn.disabled = false;
        btn.textContent = "✓ Submit Survey";
      }
    } catch(e) {
      Toast.error("Network error. Please try again.");
      btn.disabled = false;
      btn.textContent = "✓ Submit Survey";
    }
  },
};

// Init
Wizard.showStep(0);

// Restore localStorage draft on load
const localDraft = localStorage.getItem(DRAFT_KEY);
if (localDraft) {
  try {
    const saved = JSON.parse(localDraft);
    // Just notify, answers pre-filled from server-side PHP
    Toast.info("Draft loaded from local backup.", 3000);
  } catch(e) {}
}

// Auto-save every 30 seconds
setInterval(() => Wizard.autoSave(), 30000);
';

include __DIR__ . '/../views/layouts/footer.php';
?>
