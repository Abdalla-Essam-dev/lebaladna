<?php if (!defined('APP_NAME')) exit; ?>
<span class="nav-section-title">Main</span>

<a href="<?= APP_URL ?>/analyst/dashboard.php" class="nav-item <?= ($activePage === 'dashboard') ? 'active' : '' ?>">
  <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
  Dashboard
</a>

<span class="nav-section-title">Analytics</span>

<a href="<?= APP_URL ?>/analyst/analytics.php" class="nav-item <?= ($activePage === 'analytics') ? 'active' : '' ?>">
  <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
  Detailed Reports
</a>

<a href="<?= APP_URL ?>/analyst/export.php" class="nav-item <?= ($activePage === 'export') ? 'active' : '' ?>">
  <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
  Export Assets
</a>
