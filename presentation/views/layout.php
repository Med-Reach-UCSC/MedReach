<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="color-scheme" content="light dark">
  <script>
    // Set the theme before first paint so dark mode never flashes white.
    (function () {
      var t = null;
      try { t = localStorage.getItem('mr-theme'); } catch (e) {}
      document.documentElement.dataset.theme = t || (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
    })();
  </script>
  <title><?= !empty($titleCount) ? "($titleCount) " : '' ?><?= $title ?></title>
  <link rel="icon" href="presentation/assets/images/logo-symbol.png">
  <link rel="preload" href="presentation/assets/fonts/figtree-latin-400-normal.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="presentation/assets/css/style.css?v=<?= filemtime(__DIR__ . '/../assets/css/style.css') ?>">
</head>
<body<?= isset($bodyClass) ? " class=\"$bodyClass\"" : "" ?>>
<a class="mr-skip" href="#main">Skip to content</a>
<?php if (!empty($role) && empty($bare)): ?>
<div class="mr-app">
  <?php require __DIR__ . '/partials/sidebar.php'; ?>
  <main id="main" class="mr-main"><?= $content ?></main>
</div>
<?php elseif (!empty($site)): ?>
<?php require __DIR__ . '/partials/nav.php'; ?>
<main id="main"><?= $content ?></main>
<?php require __DIR__ . '/partials/site-footer.php'; ?>
<?php else: ?>
<?= $content ?>
<?php endif; ?>
<?php require __DIR__ . '/partials/modal-error.php'; ?>
<?php require __DIR__ . '/partials/modal-confirm.php'; ?>
<?php if (!empty($charts)): ?>
  <script src="presentation/assets/js/vendor/chart.umd.min.js"></script>
<?php endif; ?>
  <script src="presentation/assets/js/main.js?v=<?= filemtime(__DIR__ . '/../assets/js/main.js') ?>"></script>
</body>
</html>
