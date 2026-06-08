<?php if (!defined('APP_NAME')) exit; ?>
<span class="nav-section-title">Main</span>

<a href="<?= APP_URL ?>/admin/dashboard.php" class="nav-item <?= ($activePage === 'dashboard') ? 'active' : '' ?>">
  <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
  Dashboard
</a>

<span class="nav-section-title">Surveys</span>

<a href="<?= APP_URL ?>/admin/surveys.php" class="nav-item <?= ($activePage === 'surveys') ? 'active' : '' ?>">
  <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><line x1="10" y1="9" x2="8" y2="9"/></svg>
  All Surveys
</a>

<a href="<?= APP_URL ?>/admin/create_survey.php" class="nav-item <?= ($activePage === 'create_survey') ? 'active' : '' ?>">
  <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
  Create Survey
</a>

<span class="nav-section-title">Users</span>

<a href="<?= APP_URL ?>/admin/users.php" class="nav-item <?= ($activePage === 'users') ? 'active' : '' ?>">
  <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
  Manage Users
</a>

<span class="nav-section-title">System</span>

<a href="<?= APP_URL ?>/admin/logs.php" class="nav-item <?= ($activePage === 'logs') ? 'active' : '' ?>">
  <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
  Activity Logs
</a>
