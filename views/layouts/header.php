<?php

if (!defined('APP_NAME')) exit;
$user      = currentUser();
$initials  = strtoupper(implode('', array_map(fn($w) => $w[0], explode(' ', $user['name']))));
$initials  = substr($initials, 0, 2);
$csrfField = csrfField();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= sanitize($pageTitle ?? 'Dashboard') ?> — <?= APP_NAME ?></title>
  <meta name="description" content="Lebaladna Survey Helper — Digital survey management platform">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
  <?= $extraCss ?? '' ?>
</head>
<body>
<div class="app-wrapper">

  <aside class="sidebar" id="mainSidebar">
    <div class="sidebar-logo">
      <div class="logo-icon">⚡</div>
      LEBALADNA
    </div>

    <nav class="sidebar-nav">
      <?php include __DIR__ . '/sidebar_' . ($user['role'] ?? 'member') . '.php'; ?>
    </nav>

    <div class="sidebar-footer">
      <div class="sidebar-user">
        <div class="avatar"><?= $initials ?></div>
        <div class="user-info">
          <div class="user-name"><?= sanitize($user['name']) ?></div>
          <div class="user-role"><?= sanitize($user['role']) ?></div>
        </div>
      </div>
      <a href="<?= APP_URL ?>/logout.php" class="btn-logout">
        <span>⬡</span> Logout
      </a>
    </div>
  </aside>

  <main class="main-content">
    <header class="topbar">
      <button class="hamburger" id="hamburger" aria-label="Toggle sidebar">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
      </button>

      <div class="topbar-title"><?= sanitize($pageTitle ?? 'Dashboard') ?></div>

      <div class="topbar-search">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
        <input type="text" id="globalSearch" placeholder="Search…" autocomplete="off">
      </div>

      <div style="display:flex;align-items:center;gap:10px">
        <?php $flash = flash('global'); if ($flash): ?>
        <?php endif; ?>
        <div class="avatar" style="width:34px;height:34px;font-size:12px;cursor:default" title="<?= sanitize($user['name']) ?>"><?= $initials ?></div>
      </div>
    </header>

    <div class="page-body">

      <?php foreach (['success','error','info','warning'] as $type):
        $msg = flash($type);
        if ($msg): ?>
        <div class="alert alert-<?= $type ?>" data-flash="1">
          <?= htmlspecialchars($msg['message'], ENT_QUOTES, 'UTF-8') ?>
        </div>
      <?php endif; endforeach; ?>
