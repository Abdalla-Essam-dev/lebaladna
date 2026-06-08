

const SurveyBuilder = {
  questions: [],
  counter:   0,

  TYPES: {
    text:            { label: 'Short Text',       icon: '✏️',  hasOptions: false },
    paragraph:       { label: 'Long Text',        icon: '📄',  hasOptions: false },
    multiple_choice: { label: 'Multiple Choice',  icon: '🔘',  hasOptions: true  },
    checkbox:        { label: 'Checkbox',          icon: '☑️',  hasOptions: true  },
    dropdown:        { label: 'Dropdown',          icon: '▾',   hasOptions: true  },
    number:          { label: 'Number',            icon: '🔢',  hasOptions: false },
    date:            { label: 'Date',              icon: '📅',  hasOptions: false },
  },

  add(type = 'text') {
    const id = ++this.counter;
    const q  = { id, type, question_text: '', is_required: false, options: ['Option 1', 'Option 2'] };
    this.questions.push(q);
    this.render();
    const newItem = document.getElementById(`qitem-${id}`);
    if (newItem) {
      newItem.scrollIntoView({ behavior: 'smooth', block: 'center' });
      newItem.querySelector('.q-text')?.focus();
    }
  },

  remove(id) {
    this.questions = this.questions.filter(q => q.id !== id);
    this.render();
  },

  update(id, field, value) {
    const q = this.questions.find(q => q.id === id);
    if (q) q[field] = value;
    if (field === 'type') this.render(); // re-render to show/hide options
  },

  addOption(id) {
    const q = this.questions.find(q => q.id === id);
    if (q) {
      q.options = q.options || [];
      q.options.push(`Option ${q.options.length + 1}`);
      this.render();
    }
  },

  removeOption(id, idx) {
    const q = this.questions.find(q => q.id === id);
    if (q && q.options.length > 1) {
      q.options.splice(idx, 1);
      this.render();
    }
  },

  updateOption(id, idx, value) {
    const q = this.questions.find(q => q.id === id);
    if (q) q.options[idx] = value;
  },

  render() {
    const container = document.getElementById('questionsContainer');
    if (!container) return;

    if (this.questions.length === 0) {
      container.innerHTML = `
        <div class="empty-state" style="padding:40px 20px">
          <div class="empty-icon">📋</div>
          <h3>No questions yet</h3>
          <p>Use the buttons below to add your first question.</p>
        </div>`;
      this.updateHiddenInput();
      return;
    }

    container.innerHTML = this.questions.map((q, i) => this.renderQuestion(q, i)).join('');
    this.updateHiddenInput();
    this.initDragDrop();
  },

  renderQuestion(q, index) {
    const typeInfo    = this.TYPES[q.type] || this.TYPES.text;
    const hasOptions  = typeInfo.hasOptions;
    const typeOptions = Object.entries(this.TYPES)
      .map(([val, t]) => `<option value="${val}" ${val === q.type ? 'selected' : ''}>${t.icon} ${t.label}</option>`)
      .join('');

    const optionsHtml = hasOptions ? `
      <div class="form-group mt-3">
        <label class="form-label">Answer Options</label>
        <div id="options-${q.id}">
          ${(q.options || []).map((opt, idx) => `
            <div class="flex gap-2 mb-2" style="align-items:center">
              <input type="text" class="form-control" style="flex:1"
                value="${this.escHtml(opt)}"
                placeholder="Option ${idx + 1}"
                oninput="SurveyBuilder.updateOption(${q.id}, ${idx}, this.value)"
              >
              <button type="button" class="btn btn-ghost btn-icon" onclick="SurveyBuilder.removeOption(${q.id},${idx})" title="Remove option" style="color:var(--danger)">✕</button>
            </div>`).join('')}
        </div>
        <button type="button" class="btn btn-ghost btn-sm mt-1" onclick="SurveyBuilder.addOption(${q.id})">
          + Add Option
        </button>
      </div>` : '';

    return `
      <div class="question-item" id="qitem-${q.id}" draggable="true" data-qid="${q.id}">
        <div class="question-header">
          <span class="question-drag-handle">⠿</span>
          <span class="question-number">${index + 1}</span>
          <select class="form-control" style="width:auto;flex-shrink:0;font-size:13px"
            onchange="SurveyBuilder.update(${q.id},'type',this.value)">
            ${typeOptions}
          </select>
          <div class="question-actions">
            <label style="display:flex;align-items:center;gap:6px;font-size:12px;color:var(--text-secondary);cursor:pointer">
              <input type="checkbox" ${q.is_required ? 'checked' : ''}
                onchange="SurveyBuilder.update(${q.id},'is_required',this.checked)"
                style="accent-color:var(--cyan)"> Required
            </label>
            <button type="button" class="btn btn-ghost btn-icon" onclick="SurveyBuilder.remove(${q.id})" title="Delete question" style="color:var(--danger)">🗑</button>
          </div>
        </div>
        <div class="form-group mb-0">
          <input type="text" class="form-control q-text"
            placeholder="Question text…"
            value="${this.escHtml(q.question_text)}"
            oninput="SurveyBuilder.update(${q.id},'question_text',this.value)"
          >
        </div>
        ${optionsHtml}
      </div>`;
  },

  updateHiddenInput() {
    const input = document.getElementById('questionsData');
    if (input) input.value = JSON.stringify(this.questions);
  },

  load(questions) {
    this.questions = questions.map((q, i) => ({
      id:            ++this.counter,
      type:          q.type,
      question_text: q.question_text,
      is_required:   !!q.is_required,
      options:       q.options ? (typeof q.options === 'string' ? JSON.parse(q.options) : q.options) : [],
    }));
    this.render();
  },

  initDragDrop() {
    const container = document.getElementById('questionsContainer');
    if (!container) return;

    let dragging = null;

    container.querySelectorAll('[draggable="true"]').forEach(item => {
      item.addEventListener('dragstart', e => {
        dragging = item;
        item.classList.add('dragging');
        e.dataTransfer.effectAllowed = 'move';
      });

      item.addEventListener('dragend', () => {
        item.classList.remove('dragging');
        container.querySelectorAll('.drag-over').forEach(el => el.classList.remove('drag-over'));
        const newOrder = [...container.querySelectorAll('[data-qid]')].map(el => parseInt(el.dataset.qid));
        this.questions.sort((a, b) => newOrder.indexOf(a.id) - newOrder.indexOf(b.id));
        this.updateHiddenInput();
        dragging = null;
      });

      item.addEventListener('dragover', e => {
        e.preventDefault();
        if (item !== dragging) item.classList.add('drag-over');
      });

      item.addEventListener('dragleave', () => item.classList.remove('drag-over'));

      item.addEventListener('drop', e => {
        e.preventDefault();
        item.classList.remove('drag-over');
        if (dragging && item !== dragging) {
          const rect = item.getBoundingClientRect();
          const after = e.clientY > rect.top + rect.height / 2;
          container.insertBefore(dragging, after ? item.nextSibling : item);
        }
      });
    });
  },

  escHtml(str) {
    return String(str ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
  },
};

function validateSurveyForm() {
  const title = document.getElementById('surveyTitle')?.value?.trim();
  if (!title) { Toast.error('Survey title is required.'); return false; }

  if (SurveyBuilder.questions.length === 0) {
    Toast.error('Add at least one question before saving.');
    return false;
  }

  for (const q of SurveyBuilder.questions) {
    if (!q.question_text.trim()) {
      Toast.error('All questions must have text.');
      return false;
    }
  }

  SurveyBuilder.updateHiddenInput();
  return true;
}
