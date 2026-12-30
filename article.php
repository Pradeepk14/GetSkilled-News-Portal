<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stmt = db()->prepare("SELECT * FROM news WHERE id=? AND status='published' LIMIT 1");
$stmt->execute([$id ?: 0]);
$article = $stmt->fetch();
if (!$article) { http_response_code(404); $page_title = 'Article not found'; require __DIR__.'/includes/header.php'; echo '<div class="empty-state"><h1>Article not found</h1><a href="'.BASE_URL.'/index.php">Back to home</a></div>'; require __DIR__.'/includes/footer.php'; exit; }
$page_title = $article['title'];
require __DIR__ . '/includes/header.php';
?>
<article class="article-page">
  <a class="text-link" href="<?= BASE_URL ?>/index.php">← Back to news</a>
  <p class="category"><?= e($article['category']) ?></p>
  <h1><?= e($article['title']) ?></h1>
  <p class="article-meta">By <?= e($article['author']) ?> · <?= e(date('d F Y', strtotime($article['published_at']))) ?></p>
  <?php if ($article['image_url']): ?><img class="article-image" src="<?= e($article['image_url']) ?>" alt=""><?php endif; ?>
  <p class="lead"><?= e($article['summary']) ?></p>
  <div class="article-content"><?= nl2br(e($article['content'])) ?></div>
  <?php if ($article['source_url']): ?><p class="source-note">Source: <a href="<?= e($article['source_url']) ?>" target="_blank" rel="noopener noreferrer">Original reference</a></p><?php endif; ?>
</article>
<?php require __DIR__ . '/includes/footer.php'; ?>
