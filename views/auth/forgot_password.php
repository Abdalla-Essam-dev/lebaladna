<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Forgot Password — Lebaladna</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
</head>
<body>
<div class="auth-page">
  <div class="auth-card">
    <div class="auth-logo">
      <div class="auth-logo-icon">⚡</div>
      <span class="auth-logo-text">LEBALADNA</span>
    </div>
    <h1 class="auth-title">Reset password</h1>
    <p class="auth-subtitle">Enter your email to receive a reset link</p>

    <?php if ($error):   ?><div class="alert alert-error"><?= sanitize($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?= sanitize($success) ?></div><?php endif; ?>

    <?php if (!$success): ?>
    <form method="POST" action="">
      <?= csrfField() ?>
      <div class="form-group">
        <label class="form-label">Email address <span class="required">*</span></label>
        <input type="email" name="email" class="form-control" placeholder="you@lebaladna.org" required>
      </div>
      <button type="submit" class="btn btn-primary w-100">Send Reset Link</button>
    </form>
    <?php endif; ?>

    <div class="auth-footer"><a href="<?= APP_URL ?>/login.php">← Back to login</a></div>
  </div>
</div>
</body>
</html>
