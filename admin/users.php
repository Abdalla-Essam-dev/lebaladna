<?php


require_once __DIR__ . '/../includes/bootstrap.php';
requireRole('admin');
$user = currentUser();

$pageTitle  = 'Manage Users';
$activePage = 'users';

if (isset($_GET['toggle'])) {
    $uid = sanitizeInt($_GET['toggle']);
    Database::query('UPDATE users SET is_active = NOT is_active WHERE id=? AND id != ?', [$uid, $user['id']]);
    logActivity('user_toggled', "User #$uid active status toggled");
    flash('success', 'User status updated.');
    redirect(APP_URL . '/admin/users.php');
}

if (isset($_GET['delete'])) {
    $uid = sanitizeInt($_GET['delete']);
    if ($uid !== $user['id']) {
        Database::query('DELETE FROM users WHERE id=?', [$uid]);
        logActivity('user_deleted', "User #$uid deleted");
        flash('success', 'User deleted.');
    }
    redirect(APP_URL . '/admin/users.php');
}


$formError = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf($_POST['csrf_token'] ?? '')) {
    $uid    = sanitizeInt($_POST['user_id'] ?? 0);
    $name   = sanitize($_POST['name'] ?? '');
    $email  = sanitize($_POST['email'] ?? '');
    $role   = in_array($_POST['role']??'member',['admin','member','analyst']) ? $_POST['role'] : 'member';
    $phone  = sanitize($_POST['phone'] ?? '');
    $pwd    = $_POST['password'] ?? '';

    if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $formError = 'Name and valid email are required.';
    } else {
        if ($uid) {
            $sql    = 'UPDATE users SET name=?, email=?, role=?, phone=? WHERE id=?';
            $params = [$name, $email, $role, $phone, $uid];
            if ($pwd && strlen($pwd) >= 8) {
                $sql    = 'UPDATE users SET name=?, email=?, role=?, phone=?, password=? WHERE id=?';
                $params = [$name, $email, $role, $phone, password_hash($pwd, PASSWORD_BCRYPT, ['cost'=>12]), $uid];
            }
            Database::query($sql, $params);
            flash('success', 'User updated.');
        } else {
            if (strlen($pwd) < 8) { $formError = 'Password must be at least 8 characters.'; }
            else {
                $exists = Database::query('SELECT id FROM users WHERE email=?', [$email])->fetch();
                if ($exists) { $formError = 'Email already in use.'; }
                else {
                    Database::query(
                        'INSERT INTO users (name, email, role, phone, password) VALUES (?,?,?,?,?)',
                        [$name, $email, $role, $phone, password_hash($pwd, PASSWORD_BCRYPT, ['cost'=>12])]
                    );
                    flash('success', 'User created.');
                }
            }
        }
        if (!$formError) redirect(APP_URL . '/admin/users.php');
    }
}

$search = sanitize($_GET['search'] ?? '');
$role   = sanitize($_GET['role'] ?? '');

$where  = ['1=1'];
$params = [];
if ($search) { $where[] = '(name LIKE ? OR email LIKE ?)'; $params[] = "%$search%"; $params[] = "%$search%"; }
if ($role)   { $where[] = 'role=?'; $params[] = $role; }

$whereSql = implode(' AND ', $where);
$users = Database::query(
    "SELECT u.*,
            (SELECT COUNT(*) FROM responses r WHERE r.user_id=u.id AND r.status='submitted') AS response_count
     FROM users u WHERE $whereSql ORDER BY u.created_at DESC",
    $params
)->fetchAll();

$editUser = null;
if (isset($_GET['edit'])) {
    $editUser = Database::query('SELECT * FROM users WHERE id=?', [sanitizeInt($_GET['edit'])])->fetch();
}

include __DIR__ . '/../views/layouts/header.php';
?>

<div class="page-header flex-between">
  <div>
    <h1>Manage Users</h1>
    <p><?= count($users) ?> accounts found</p>
  </div>
  <button class="btn btn-primary" onclick="Modal.open('userModal')">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
    New User
  </button>
</div>

<div class="card mb-4" style="padding:16px 20px">
  <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end">
    <div style="flex:1;min-width:200px">
      <label class="form-label">Search</label>
      <input type="text" name="search" class="form-control" placeholder="Name or email…" value="<?= sanitize($search) ?>">
    </div>
    <div>
      <label class="form-label">Role</label>
      <select name="role" class="form-control">
        <option value="">All roles</option>
        <option value="admin"   <?= $role==='admin'   ?'selected':''?>>Admin</option>
        <option value="member"  <?= $role==='member'  ?'selected':''?>>Member</option>
        <option value="analyst" <?= $role==='analyst' ?'selected':''?>>Analyst</option>
      </select>
    </div>
    <div style="display:flex;gap:8px">
      <button type="submit" class="btn btn-primary">Filter</button>
      <a href="<?= APP_URL ?>/admin/users.php" class="btn btn-outline">Reset</a>
    </div>
  </form>
</div>

<?php if ($formError): ?>
  <div class="alert alert-error"><?= sanitize($formError) ?></div>
<?php endif; ?>

<div class="card">
  <div class="table-wrapper">
    <table>
      <thead>
        <tr>
          <th>User</th>
          <th>Role</th>
          <th>Phone</th>
          <th>Responses</th>
          <th>Last Login</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($users as $u): ?>
        <tr>
          <td>
            <div style="display:flex;align-items:center;gap:10px">
              <div class="avatar" style="width:36px;height:36px;font-size:12px">
                <?= strtoupper(substr($u['name'],0,1)) ?>
              </div>
              <div>
                <div style="font-weight:600"><?= sanitize($u['name']) ?></div>
                <div class="text-muted text-xs"><?= sanitize($u['email']) ?></div>
              </div>
            </div>
          </td>
          <td><span class="badge badge-<?= $u['role'] ?>"><?= ucfirst($u['role']) ?></span></td>
          <td><?= sanitize($u['phone'] ?: '—') ?></td>
          <td><?= (int)$u['response_count'] ?></td>
          <td><?= $u['last_login'] ? formatDate($u['last_login'],'d M Y H:i') : 'Never' ?></td>
          <td>
            <?php if ($u['is_active']): ?>
              <span class="badge badge-active">Active</span>
            <?php else: ?>
              <span class="badge badge-closed">Inactive</span>
            <?php endif; ?>
          </td>
          <td>
            <div style="display:flex;gap:6px">
              <a href="?edit=<?= $u['id'] ?>" class="btn btn-ghost btn-sm" onclick="Modal.open('userModal');return false;"
                 data-user='<?= json_encode(['id'=>$u['id'],'name'=>$u['name'],'email'=>$u['email'],'role'=>$u['role'],'phone'=>$u['phone']??'']) ?>'>Edit</a>
              <?php if ($u['id'] !== $user['id']): ?>
                <a href="?toggle=<?= $u['id'] ?>" class="btn btn-ghost btn-sm"><?= $u['is_active']?'Disable':'Enable' ?></a>
                <a href="?delete=<?= $u['id'] ?>" class="btn btn-ghost btn-sm" style="color:var(--danger)"
                   data-confirm-delete="Delete user '<?= sanitize($u['name']) ?>'?">🗑</a>
              <?php endif; ?>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($users)): ?>
          <tr><td colspan="7" style="text-align:center;color:var(--text-muted);padding:32px">No users found.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal-overlay" id="userModal" style="display:none">
  <div class="modal">
    <div class="modal-header">
      <h3 id="modalTitle">New User</h3>
      <button class="modal-close" onclick="Modal.close('userModal')">×</button>
    </div>
    <form method="POST" id="userForm">
      <div class="modal-body">
        <?= csrfField() ?>
        <input type="hidden" name="user_id" id="modalUserId" value="0">
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Full Name <span class="required">*</span></label>
            <input type="text" name="name" id="modalName" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" id="modalPhone" class="form-control">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Email <span class="required">*</span></label>
          <input type="email" name="email" id="modalEmail" class="form-control" required>
        </div>
        <div class="form-group">
          <label class="form-label">Role</label>
          <select name="role" id="modalRole" class="form-control">
            <option value="member">Member</option>
            <option value="analyst">Data Analyst</option>
            <option value="admin">Admin</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Password <span id="pwdHint" style="font-weight:400;color:var(--text-muted)">(leave blank to keep current)</span></label>
          <input type="password" name="password" id="modalPwd" class="form-control" placeholder="Min 8 characters">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline" onclick="Modal.close('userModal')">Cancel</button>
        <button type="submit" class="btn btn-primary">Save User</button>
      </div>
    </form>
  </div>
</div>

<?php
$extraJs = '<script src="' . APP_URL . '/assets/js/main.js"></script>';
$initScript = '
// Edit buttons fill modal
document.querySelectorAll("[data-user]").forEach(btn => {
  btn.addEventListener("click", function(e) {
    e.preventDefault();
    const u = JSON.parse(this.dataset.user);
    document.getElementById("modalTitle").textContent = "Edit User";
    document.getElementById("modalUserId").value = u.id;
    document.getElementById("modalName").value   = u.name;
    document.getElementById("modalEmail").value  = u.email;
    document.getElementById("modalRole").value   = u.role;
    document.getElementById("modalPhone").value  = u.phone || "";
    document.getElementById("pwdHint").style.display = "";
    Modal.open("userModal");
  });
});

// New user button
document.querySelector("[onclick=\"Modal.open(\'userModal\')\"]")?.addEventListener("click", function() {
  document.getElementById("modalTitle").textContent = "New User";
  document.getElementById("modalUserId").value = 0;
  document.getElementById("userForm").reset();
  document.getElementById("pwdHint").style.display = "none";
});
';
include __DIR__ . '/../views/layouts/footer.php';
?>
