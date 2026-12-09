<?php
$active = $active ?? 'dashboard';
$mr_me = trim(($_SESSION['name'] ?? '') . ' ' . ($_SESSION['surname'] ?? '')) ?: 'Your account';
$mr_initials = mb_strtoupper(mb_substr($_SESSION['name'] ?? '', 0, 1) . mb_substr($_SESSION['surname'] ?? '', 0, 1)) ?: 'U';

$mr_nav = [
  'patient' => [
    'label'   => 'Patient',
    'profile' => ['profile.php', $mr_me, $mr_initials, $mr_me],
    'links'   => [
      'dashboard'  => ['label' => 'Dashboard',  'icon' => 'home',   'href' => 'patient-dashboard.php'],
      'family'     => ['label' => 'Family',     'icon' => 'family', 'href' => 'guardian-dashboard.php'],
      'orders'     => ['label' => 'New order', 'icon' => 'plus',  'href' => 'patient-order.php'],
      'history'    => ['label' => 'History',    'icon' => 'checklist', 'href' => 'order-history.php'],
      'notifications' => ['label' => 'Notifications', 'icon' => 'appointment-reminders', 'href' => 'notifications.php'],
      'pharmacies' => ['label' => 'Pharmacies', 'icon' => 'shop',   'href' => 'nearby-pharmacies.php'],
      'payments'   => ['label' => 'Payments',   'icon' => 'wallet',   'href' => 'payments.php'],
    ],
  ],
  'pharmacist' => [
    'label'   => 'Pharmacy',
    'profile' => ['pharmacy-settings.php', $mr_me, $mr_initials, $mr_me],
    'links'   => [
      'dashboard' => ['label' => 'Dashboard', 'icon' => 'home',      'href' => 'pharmacy-dashboard.php'],
      'requests'  => ['label' => 'Orders',    'icon' => 'checklist', 'href' => 'orders.php'],
      'earnings'  => ['label' => 'Earnings',  'icon' => 'cash',      'href' => 'pharmacy-earnings.php'],
    ],
  ],
  'delivery' => [
    'label'   => 'Delivery',
    'profile' => ['delivery-profile.php', $mr_me, $mr_initials, $mr_me],
    'links'   => [
      'dashboard' => ['label' => 'Dashboard',  'icon' => 'home',     'href' => 'delivery-dashboard.php'],
      'earnings'  => ['label' => 'Earnings',   'icon' => 'cash',     'href' => 'delivery-earnings.php'],
    ],
  ],
  'admin' => [
    'label'   => 'System Admin',
    'profile' => ['admin-profile.php', $mr_me, $mr_initials, $mr_me],
    'links'   => [
      'dashboard'  => ['label' => 'Dashboard',  'icon' => 'home',            'href' => 'admin-dashboard.php'],
      'pharmacies' => ['label' => 'Pharmacies', 'icon' => 'shop',            'href' => 'manage-pharmacies.php'],
      'users'      => ['label' => 'Users',      'icon' => 'conference-call', 'href' => 'manage-users.php'],
      'support'    => ['label' => 'Support',    'icon' => 'support',         'href' => 'admin-support.php'],
      'ratings'    => ['label' => 'Ratings',    'icon' => 'star',            'href' => 'admin-ratings.php'],
      'settings'   => ['label' => 'Settings',   'icon' => 'settings',        'href' => 'admin-settings.php'],
    ],
  ],
][$role];
$mr_role_line = ['patient' => 'Patient account', 'pharmacist' => 'Pharmacist', 'delivery' => 'Delivery rider', 'admin' => 'Administrator'][$role];
?>
<aside class="mr-sidebar" aria-label="<?= $mr_nav['label'] ?> navigation">
  <div class="mr-sidebar__top">
    <a class="mr-sidebar__brand" href="<?= $mr_nav['links']['dashboard']['href'] ?>">
      <img src="presentation/assets/images/logo-symbol.png" alt="" width="30" height="30">
      <span>MedReach</span>
    </a>
  </div>
  <button type="button" class="mr-sidebar__toggle" aria-label="Menu" aria-expanded="false" aria-controls="mr-sidebar-menu">
    <?= mr_icon('menu', 'mr-sidebar__toggle-open') ?><?= mr_icon('multiply', 'mr-sidebar__toggle-close') ?>
  </button>
  <div class="mr-sidebar__menu" id="mr-sidebar-menu">
    <div class="mr-sidebar__role">
      <span class="mr-icon-chip"><?= mr_icon(['patient' => 'user', 'pharmacist' => 'pharmacy-shop', 'delivery' => 'scooter', 'admin' => 'shield'][$role]) ?></span>
      <span><strong><?= $mr_nav['label'] ?> portal</strong><span class="mr-muted"><?= $mr_role_line ?></span></span>
    </div>
    <nav class="mr-sidebar__nav" aria-label="Sections">
      <?php foreach ($mr_nav['links'] as $key => $link): ?>
        <a class="mr-sidebar__link<?= $key === $active ? ' is-active' : '' ?>" href="<?= htmlspecialchars($link['href']) ?>"<?= $key === $active ? ' aria-current="page"' : '' ?>>
          <?= mr_icon($link['icon']) ?>
          <span><?= htmlspecialchars($link['label']) ?></span>
        </a>
      <?php endforeach; ?>
    </nav>
    <div class="mr-sidebar__footer">
      <div class="mr-sidebar__help">
        <strong>Need a hand?</strong>
        <span>Questions about an order, a payment or your account.</span>
        <a class="mr-link" href="policies.php#contact">Contact support</a>
      </div>
      <button type="button" class="mr-sidebar__link mr-theme-toggle" data-theme-toggle aria-pressed="false">
        <?= mr_icon('moon', 'mr-theme-toggle__moon') ?><?= mr_icon('sun', 'mr-theme-toggle__sun') ?>
        <span>Dark mode</span>
      </button>
      <?php [$mr_href, $mr_name, $mr_initials] = $mr_nav['profile']; ?>
      <div class="mr-sidebar__user">
        <a href="<?= $mr_href ?>"<?= $active === 'profile' ? ' aria-current="page"' : '' ?>>
          <span class="mr-avatar"><?= htmlspecialchars($mr_initials) ?></span>
          <span><strong><?= htmlspecialchars($mr_name) ?></strong><small><?= $active === 'profile' ? 'Viewing profile' : 'Profile & settings' ?></small></span>
        </a>
        <a class="mr-btn mr-btn--ghost mr-btn--icon" href="sign-out.php" aria-label="Sign out" title="Sign out"><?= mr_icon('export') ?></a>
      </div>
    </div>
  </div>
</aside>
<div class="mr-sidebar-backdrop"></div>
