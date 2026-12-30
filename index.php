<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';
$pdo = db();
$search = trim((string)($_GET['q'] ?? ''));
$category = trim((string)($_GET['category'] ?? ''));
$sql = "SELECT id,title,summary,category,author,published_at,image_url FROM news WHERE status='published'";
$params = [];
if ($category !== '' && in_array($category, categories(), true)) {
    $sql .= " AND category = ?";
    $params[] = $category;
}
if ($search !== '') {
    $sql .= " AND (title LIKE ? OR summary LIKE ? OR content LIKE ?)";
    $like = '%' . $search . '%';
    array_push($params, $like, $like, $like);
}
$sql .= " ORDER BY published_at DESC, id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$articles = $stmt->fetchAll();
$page_title = $category ?: 'Latest News';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div>
    <p class="eyebrow">YOUR DAILY BRIEFING</p>
    <h1>Stories that keep you <span>informed.</span></h1>
    <p>Browse the latest articles across technology, sports, business, education and more.</p>
  </div>
  <div class="hero-orbit" aria-hidden="true">NEWS<br>24/7</div>
</section>
<section class="toolbar">
  <div><h2><?= $category ? e($category) : 'Latest News' ?></h2><p class="muted"><?= count($articles) ?> article(s) found</p></div>
  <form class="search-form" method="get" action="<?= BASE_URL ?>/index.php">
    <?php if ($category): ?><input type="hidden" name="category" value="<?= e($category) ?>"><?php endif; ?>
    <label class="sr-only" for="q">Search news</label>
    <input id="q" name="q" type="search" placeholder="Search headlines..." value="<?= e($search) ?>">
    <button class="btn" type="submit">Search</button>
  </form>
</section>
<?php if ($search || $category): ?><p><a class="text-link" href="<?= BASE_URL ?>/index.php">Clear filters ×</a></p><?php endif; ?>
<section class="news-grid" aria-label="News articles">
<?php foreach ($articles as $article): ?>
  <article class="news-card">
    <?php if ($article['image_url']): ?><img src="<?= e($article['image_url']) ?>" alt="" loading="lazy"><?php else: ?><div class="image-placeholder">GETSKILLED NEWS</div><?php endif; ?>
    <div class="card-body">
      <span class="category"><?= e($article['category']) ?></span>
      <h3><a href="<?= BASE_URL ?>/article.php?id=<?= (int)$article['id'] ?>"><?= e($article['title']) ?></a></h3>
      <p><?= e(excerpt($article['summary'], 150)) ?></p>
      <div class="meta">By <?= e($article['author']) ?> · <?= e(date('d M Y', strtotime($article['published_at']))) ?></div>
      <a class="read-more" href="<?= BASE_URL ?>/article.php?id=<?= (int)$article['id'] ?>">Read story →</a>
    </div>
  </article>
<?php endforeach; ?>
</section>
<?php if (!$articles): ?><div class="empty-state"><h3>No articles found</h3><p>Try another keyword or category.</p></div><?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
