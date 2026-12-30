<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$article = ['title'=>'','summary'=>'','content'=>'','category'=>'Technology','author'=>($_SESSION['admin_username'] ?? 'Admin'),'image_url'=>'','source_url'=>'','status'=>'draft','published_at'=>date('Y-m-d H:i:s')];
if ($id) {
    $stmt = db()->prepare('SELECT * FROM news WHERE id=?');
    $stmt->execute([$id]);
    $found = $stmt->fetch();
    if (!$found) { http_response_code(404); exit('Article not found'); }
    $article = $found;
}
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    foreach (['title','summary','content','category','author','image_url','source_url','status','published_at'] as $key) {
        $article[$key] = trim((string)($_POST[$key] ?? ''));
    }
    if ($article['title'] === '') $errors[] = 'Title is required.';
    if ($article['summary'] === '') $errors[] = 'Summary is required.';
    if ($article['content'] === '') $errors[] = 'Article content is required.';
    if (!in_array($article['category'], categories(), true)) $errors[] = 'Choose a valid category.';
    if (!in_array($article['status'], ['draft','published'], true)) $errors[] = 'Choose a valid status.';
    foreach (['image_url','source_url'] as $urlField) {
        if ($article[$urlField] !== '' && !filter_var($article[$urlField], FILTER_VALIDATE_URL)) $errors[] = ucfirst(str_replace('_',' ',$urlField)) . ' must be a valid URL.';
    }
    $date = date_create($article['published_at']);
    if (!$date) $errors[] = 'Enter a valid publication date and time.';
    if (!$errors) {
        $values = [$article['title'],$article['summary'],$article['content'],$article['category'],$article['author'],$article['image_url'] ?: null,$article['source_url'] ?: null,$article['status'],$date->format('Y-m-d H:i:s')];
        if ($id) {
            $values[] = $id;
            $stmt = db()->prepare('UPDATE news SET title=?,summary=?,content=?,category=?,author=?,image_url=?,source_url=?,status=?,published_at=? WHERE id=?');
        } else {
            $stmt = db()->prepare('INSERT INTO news (title,summary,content,category,author,image_url,source_url,status,published_at) VALUES (?,?,?,?,?,?,?,?,?)');
        }
        $stmt->execute($values);
        $_SESSION['flash'] = $id ? 'Article updated.' : 'Article added.';
        redirect('/admin/dashboard.php');
    }
}
$page_title = $id ? 'Edit News' : 'Add News';
require __DIR__ . '/../includes/header.php';
?>
<div class="form-page">
  <a class="text-link" href="<?= BASE_URL ?>/admin/dashboard.php">← Dashboard</a>
  <h1><?= $id ? 'Edit Article' : 'Add New Article' ?></h1>
  <?php foreach ($errors as $error): ?><div class="alert error"><?= e($error) ?></div><?php endforeach; ?>
  <form method="post" class="editor-form">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <label>News Title<input name="title" maxlength="255" required value="<?= e($article['title']) ?>"></label>
    <label>Short Summary<textarea name="summary" rows="3" required><?= e($article['summary']) ?></textarea></label>
    <label>Full Article Content<textarea name="content" rows="12" required><?= e($article['content']) ?></textarea></label>
    <div class="form-row">
      <label>Category<select name="category"><?php foreach (categories() as $cat): ?><option <?= $article['category']===$cat?'selected':'' ?>><?= e($cat) ?></option><?php endforeach; ?></select></label>
      <label>Author<input name="author" maxlength="120" required value="<?= e($article['author']) ?>"></label>
    </div>
    <label>Image URL (optional)<input type="url" name="image_url" value="<?= e($article['image_url']) ?>" placeholder="https://example.com/image.jpg"></label>
    <label>Source URL (optional)<input type="url" name="source_url" value="<?= e($article['source_url']) ?>" placeholder="https://source.example/article"></label>
    <div class="form-row">
      <label>Status<select name="status"><option value="draft" <?= $article['status']==='draft'?'selected':'' ?>>Draft</option><option value="published" <?= $article['status']==='published'?'selected':'' ?>>Published</option></select></label>
      <label>Publish date & time<input type="datetime-local" name="published_at" value="<?= e(date('Y-m-d\TH:i', strtotime($article['published_at']))) ?>" required></label>
    </div>
    <div class="admin-actions"><button class="btn" type="submit">Save Article</button><a class="btn btn-light" href="<?= BASE_URL ?>/admin/dashboard.php">Cancel</a></div>
  </form>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
