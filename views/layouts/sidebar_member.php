<?php if (!defined('APP_NAME')) exit; ?>
<span class="nav-section-title">Main</span>

<a href="<?= APP_URL ?>/member/dashboard.php" class="nav-item <?= ($activePage === 'dashboard') ? 'active' : '' ?>">
  <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
  Dashboard
</a>

<span class="nav-section-title">Surveys</span>

<a href="<?= APP_URL ?>/member/surveys.php" class="nav-item <?= ($activePage === 'surveys') ? 'active' : '' ?>">
  <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
  My Surveys
</a>
