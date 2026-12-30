<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';
if (is_admin()) redirect('/admin/dashboard.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $stmt = db()->prepare('SELECT id, username, password_hash FROM admins WHERE username=? LIMIT 1');
    $stmt->execute([$username]);
    $admin = $stmt->fetch();
    if ($admin && password_verify($password, $admin['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = (int)$admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        redirect('/admin/dashboard.php');
    }
    $error = 'Invalid username or password.';
}
$page_title = 'Admin Login';
require __DIR__ . '/../includes/header.php';
?>
<div class="auth-card">
  <p class="eyebrow">EDITOR ACCESS</p><h1>Admin Login</h1>
  <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
  <form method="post">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <label>Username<input name="username" required autocomplete="username"></label>
    <label>Password<input type="password" name="password" required autocomplete="current-password"></label>
    <button class="btn full" type="submit">Sign in</button>
  </form>
  <p class="muted small">First time? Run the one-time admin setup page described in README.md.</p>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
