<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>403 — Access Denied</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= defined('APP_URL') ? APP_URL : '' ?>/assets/css/style.css">
</head>
<body>
<div class="auth-page" style="flex-direction:column;gap:24px">
  <div style="text-align:center">
    <div style="font-size:80px;line-height:1;margin-bottom:16px">🔒</div>
    <h1 style="font-family:var(--font-head);font-size:32px;margin-bottom:8px;color:var(--danger)">Access Denied</h1>
    <p style="color:var(--text-secondary);font-size:15px;max-width:360px">
      You don't have permission to view this page.
      Please contact your administrator if you believe this is an error.
    </p>
  </div>
  <div style="display:flex;gap:12px;justify-content:center">
    <a href="javascript:history.back()" class="btn btn-outline">← Go Back</a>
    <a href="<?= defined('APP_URL') ? APP_URL : '/' ?>/index.php" class="btn btn-primary">Go to Dashboard</a>
  </div>
</div>
</body>
</html>
