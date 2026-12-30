<?php
$page_title = $page_title ?? 'GetSkilled News';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="GetSkilled News Portal — browse news by category.">
  <title><?= e($page_title) ?> | GetSkilled News</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/styles.css">
  <script defer src="<?= BASE_URL ?>/assets/app.js"></script>
</head>
<body>
<header class="site-header">
  <div class="container header-inner">
    <a class="brand" href="<?= BASE_URL ?>/index.php"><span class="brand-mark">G</span> GetSkilled <span>News</span></a>
    <button class="menu-toggle" id="menu-toggle" aria-expanded="false" aria-controls="main-nav">☰ Menu</button>
    <nav id="main-nav" class="main-nav" aria-label="Main navigation">
      <a href="<?= BASE_URL ?>/index.php">Home</a>
      <?php foreach (categories() as $cat): ?>
        <a href="<?= BASE_URL ?>/index.php?category=<?= urlencode($cat) ?>"><?= e($cat) ?></a>
      <?php endforeach; ?>
      <a href="<?= BASE_URL ?>/admin/login.php">Admin</a>
    </nav>
  </div>
</header>
<main class="container">
