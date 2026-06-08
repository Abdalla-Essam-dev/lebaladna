<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register — Lebaladna Survey Helper</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
</head>
<body>
<div class="auth-page">
  <div class="auth-card" style="max-width:500px">

    <div class="auth-logo">
      <div class="auth-logo-icon">⚡</div>
      <span class="auth-logo-text">LEBALADNA</span>
    </div>

    <h1 class="auth-title">Create account</h1>
    <p class="auth-subtitle">Join the Lebaladna survey platform</p>

    <?php if ($error):   ?>
      <div class="alert alert-error"><?= $error ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
      <div class="alert alert-success"><?= sanitize($success) ?> <a href="<?= APP_URL ?>/login.php">Login →</a></div>
    <?php endif; ?>

    <?php if (!$success): ?>
    <form method="POST" action="">
      <?= csrfField() ?>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Full Name <span class="required">*</span></label>
          <input type="text" name="name" class="form-control" placeholder="Ahmed Hassan" value="<?= sanitize($_POST['name'] ?? '') ?>" required>
        </div>
        <div class="form-group">
          <label class="form-label">Phone</label>
          <input type="tel" name="phone" class="form-control" placeholder="+20…" value="<?= sanitize($_POST['phone'] ?? '') ?>">
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Email address <span class="required">*</span></label>
        <input type="email" name="email" class="form-control" placeholder="you@example.com" value="<?= sanitize($_POST['email'] ?? '') ?>" required>
      </div>

      <div class="form-group">
        <label class="form-label">Role</label>
        <select name="role" class="form-control">
          <option value="member"  <?= (($_POST['role']??'member')==='member')  ? 'selected' : '' ?>>Member</option>
          <option value="analyst" <?= (($_POST['role']??'')==='analyst') ? 'selected' : '' ?>>Data Analyst</option>
          <option value="admin"   <?= (($_POST['role']??'')==='admin')   ? 'selected' : '' ?>>Admin</option>
        </select>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Password <span class="required">*</span></label>
          <input type="password" name="password" class="form-control" placeholder="Min 8 chars" required>
        </div>
        <div class="form-group">
          <label class="form-label">Confirm Password <span class="required">*</span></label>
          <input type="password" name="confirm_password" class="form-control" placeholder="••••••••" required>
        </div>
      </div>

      <button type="submit" class="btn btn-primary w-100" style="margin-top:4px">Create Account</button>
    </form>
    <?php endif; ?>

    <div class="auth-footer">
      Already have an account? <a href="<?= APP_URL ?>/login.php">Sign in</a>
    </div>
    <div class="auth-footer" style="margin-top:10px">
      <a href="<?= APP_URL ?>/home.php" style="color:var(--text-muted);font-size:12px">← Back to Homepage</a>
    </div>
  </div>
</div>
</body>
</html>
