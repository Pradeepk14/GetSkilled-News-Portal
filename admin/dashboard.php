<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = filter_input(INPUT_POST, 'delete_id', FILTER_VALIDATE_INT);
    if ($id) {
        $stmt = db()->prepare('DELETE FROM news WHERE id=?');
        $stmt->execute([$id]);
        $_SESSION['flash'] = 'Article deleted.';
    }
    redirect('/admin/dashboard.php');
}
$articles = db()->query('SELECT id,title,category,status,published_at FROM news ORDER BY id DESC')->fetchAll();
$flash = $_SESSION['flash'] ?? ''; unset($_SESSION['flash']);
$page_title = 'Admin Dashboard';
require __DIR__ . '/../includes/header.php';
?>
<section class="admin-heading">
  <div><p class="eyebrow">CONTENT MANAGEMENT</p><h1>News Dashboard</h1><p class="muted">Welcome, <?= e($_SESSION['admin_username'] ?? 'Admin') ?></p></div>
  <div class="admin-actions"><a class="btn" href="<?= BASE_URL ?>/admin/edit.php">+ Add News</a><a class="btn btn-light" href="<?= BASE_URL ?>/admin/logout.php">Logout</a></div>
</section>
<?php if ($flash): ?><div class="alert success"><?= e($flash) ?></div><?php endif; ?>
<div class="table-wrap"><table><thead><tr><th>Title</th><th>Category</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($articles as $a): ?><tr>
<td><?= e($a['title']) ?></td><td><?= e($a['category']) ?></td><td><span class="status"><?= e($a['status']) ?></span></td><td><?= e(date('d M Y', strtotime($a['published_at']))) ?></td>
<td class="actions"><a href="<?= BASE_URL ?>/admin/edit.php?id=<?= (int)$a['id'] ?>">Edit</a>
<form method="post" onsubmit="return confirm('Delete this article?')"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="delete_id" value="<?= (int)$a['id'] ?>"><button class="danger-link" type="submit">Delete</button></form></td>
</tr><?php endforeach; ?>
</tbody></table></div>
<?php if (!$articles): ?><div class="empty-state">No articles yet. Add your first news story.</div><?php endif; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
