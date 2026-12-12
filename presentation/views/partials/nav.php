<?php $mr_here = basename(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '.php'); ?>
<header class="mr-nav">
  <div class="mr-container mr-nav__inner">
    <a class="mr-sidebar__brand mr-nav__logo" href="index.php" aria-label="MedReach home"><img src="presentation/assets/images/logo-symbol.png" alt="" width="30" height="30"><span>MedReach</span></a>
    <button type="button" class="mr-nav__toggle" aria-label="Menu" aria-expanded="false" aria-controls="mr-nav-menu">
      <?= mr_icon('menu', 'mr-nav__open') ?><?= mr_icon('multiply', 'mr-nav__close') ?>
    </button>
    <div class="mr-nav__menu" id="mr-nav-menu">
      <nav class="mr-nav__links" aria-label="Main">
        <?php foreach (['how-it-works' => 'How it works', 'for-pharmacies' => 'For pharmacies', 'policies' => 'Help & policies'] as $mr_href => $mr_label): ?>
          <a href="<?= $mr_href ?>.php"<?= $mr_here === $mr_href ? ' aria-current="page"' : '' ?>><?= htmlspecialchars($mr_label) ?></a>
        <?php endforeach; ?>
      </nav>
      <div class="mr-nav__actions">
        <button type="button" class="mr-btn mr-btn--ghost mr-btn--icon mr-theme-toggle" data-theme-toggle aria-label="Dark mode" aria-pressed="false">
          <?= mr_icon('moon', 'mr-theme-toggle__moon') ?><?= mr_icon('sun', 'mr-theme-toggle__sun') ?>
        </button>
        <?php if ($mr_home = mr_signed_in_home()): ?>
          <a class="mr-btn mr-btn--ghost" href="sign-out.php">Sign out</a>
          <a class="mr-btn mr-btn--primary" href="<?= $mr_home ?>">Open dashboard</a>
        <?php else: ?>
          <a class="mr-btn mr-btn--ghost" href="sign-in.php">Sign in</a>
          <a class="mr-btn mr-btn--primary" href="sign-up.php">Create account</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</header>
