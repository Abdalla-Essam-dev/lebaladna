<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — Lebaladna Survey Helper</title>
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

    <h1 class="auth-title">Welcome back</h1>
    <p class="auth-subtitle">Sign in to your account to continue</p>

    <?php if ($error): ?>
      <div class="alert alert-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <form method="POST" action="" id="loginForm">
      <?= csrfField() ?>

      <div class="form-group">
        <label class="form-label" for="email">Email address <span class="required">*</span></label>
        <input
          type="email" id="email" name="email" class="form-control"
          placeholder="you@lebaladna.org"
          value="<?= isset($_POST['email']) ? sanitize($_POST['email']) : '' ?>"
          autocomplete="email" required
        >
      </div>

      <div class="form-group">
        <label class="form-label" for="password">
          Password <span class="required">*</span>
          <a href="<?= APP_URL ?>/forgot-password.php" style="float:right;font-weight:400;font-size:12px">Forgot password?</a>
        </label>
        <div style="position:relative">
          <input
            type="password" id="password" name="password" class="form-control"
            placeholder="••••••••"
            autocomplete="current-password" required
          >
          <button type="button" id="togglePwd" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--text-muted);cursor:pointer;font-size:16px">👁</button>
        </div>
      </div>

      <button type="submit" class="btn btn-primary w-100 btn-lg" style="margin-top:8px">
        Sign In
      </button>
    </form>

    <div class="auth-footer">
      Don't have an account? <a href="<?= APP_URL ?>/register.php">Register here</a>
    </div>
    <div class="auth-footer" style="margin-top:10px">
      <a href="<?= APP_URL ?>/home.php" style="color:var(--text-muted);font-size:12px">← Back to Homepage</a>
    </div>

    <!-- Demo credentials -->
    <div style="margin-top:24px;padding:16px;background:var(--bg-elevated);border-radius:var(--radius-md);font-size:12px;color:var(--text-muted);line-height:1.8">
      <strong style="color:var(--cyan);display:block;margin-bottom:6px">Demo Credentials (password: <code style="color:var(--green)">password</code>)</strong>
      <div>🔑 Admin: <code>admin@lebaladna.org</code></div>
      <div>📊 Analyst: <code>analyst@lebaladna.org</code></div>
      <div>👤 Member: <code>ahmed@lebaladna.org</code></div>
    </div>

  </div>
</div>

<script>
document.getElementById('togglePwd').addEventListener('click', function(){
  const pwd = document.getElementById('password');
  pwd.type = pwd.type === 'password' ? 'text' : 'password';
  this.textContent = pwd.type === 'password' ? '👁' : '🙈';
});
</script>
</body>
</html>
