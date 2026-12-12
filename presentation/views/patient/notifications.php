<?php
$title = 'Notifications — MedReach';
$bodyClass = 'mr-page mr-page-notifications';
$active = 'notifications';
?>
      <header class="mr-dash-header">
        <h1>Notifications</h1>

        <div class="mr-dash-header__actions">
          <button type="button" class="mr-btn mr-btn--ghost mr-btn--sm" id="mr-notif-mark-all">
            <?= mr_icon('checkmark') ?>
            Mark all as read
          </button>
        </div>
      </header>

      <div class="mr-dash-content">
        <div class="mr-dash-col">

          <section class="mr-card mr-notif-list mr-scroll">
            <div class="mr-notif-list__section">
              <span class="mr-eyebrow">Today</span>
            </div>

            <a class="mr-notif-item is-unread" data-status="success" data-read="false" href="track-order-status.php">
              <span class="mr-icon-badge mr-icon-badge--success">
                <?= mr_icon('checkmark') ?>
              </span>
              <span class="mr-notif-item__info">
                <span class="mr-notif-item__title">City Health Pharmacy accepted your order #ORD-8924</span>
              </span>
              <span class="mr-notif-item__time">09:42 AM</span>
              <span class="mr-notif-item__dot" aria-hidden="true"></span>
            </a>

            <a class="mr-notif-item is-unread" data-status="info" data-read="false" href="track-order-status.php">
              <span class="mr-icon-badge mr-icon-badge--info">
                <?= mr_icon('delivery') ?>
              </span>
              <span class="mr-notif-item__info">
                <span class="mr-notif-item__title">Courier assigned. Order #ORD-8924 is out for delivery.</span>
              </span>
              <span class="mr-notif-item__time">08:15 AM</span>
              <span class="mr-notif-item__dot" aria-hidden="true"></span>
            </a>

            <a class="mr-notif-item" data-status="accent" data-read="true" href="pharmacy-responses.php">
              <span class="mr-icon-badge mr-icon-badge--accent">
                <?= mr_icon('pill') ?>
              </span>
              <span class="mr-notif-item__info">
                <span class="mr-notif-item__title">Substitution suggested for Order #ORD-8920 (Aspirin 81mg)</span>
              </span>
              <span class="mr-notif-item__time">07:30 AM</span>
            </a>

            <div class="mr-notif-list__section">
              <span class="mr-eyebrow">Earlier</span>
            </div>

            <a class="mr-notif-item" data-status="success" data-read="true" href="order-history.php">
              <span class="mr-icon-badge mr-icon-badge--success">
                <?= mr_icon('box') ?>
              </span>
              <span class="mr-notif-item__info">
                <span class="mr-notif-item__title">Order #ORD-8890 delivered — rate CityHealth Pharmacy</span>
              </span>
              <span class="mr-notif-item__time">Yesterday</span>
            </a>

            <a class="mr-notif-item" data-status="danger" data-read="true" href="track-order-status.php">
              <span class="mr-icon-badge mr-icon-badge--danger">
                <?= mr_icon('redo') ?>
              </span>
              <span class="mr-notif-item__info">
                <span class="mr-notif-item__title">Order #ORD-8915 declined by Sunrise Pharmacy — forwarded to MediCare Plus</span>
              </span>
              <span class="mr-notif-item__time">Yesterday</span>
            </a>

            <a class="mr-notif-item" data-status="muted" data-read="true" href="order-history.php">
              <span class="mr-icon-badge mr-icon-badge--muted">
                <?= mr_icon('document') ?>
              </span>
              <span class="mr-notif-item__info">
                <span class="mr-notif-item__title">Your monthly order summary is ready to view.</span>
              </span>
              <span class="mr-notif-item__time">Oct 24</span>
            </a>
          </section>

        </div>

        <div class="mr-dash-col">

          <section class="mr-card mr-dash-card">
            <div class="mr-dash-card__head">
              <h2>Notification preferences</h2>
            </div>

            <div class="mr-pharmacy-row">
              <strong>Order updates</strong>
              <label class="mr-switch">
                <input type="checkbox" aria-label="Order updates" checked>
                <span class="mr-switch__track"></span>
              </label>
            </div>
            <div class="mr-pharmacy-row">
              <strong>Delivery Tracking</strong>
              <label class="mr-switch">
                <input type="checkbox" aria-label="Delivery Tracking" checked>
                <span class="mr-switch__track"></span>
              </label>
            </div>
            <div class="mr-pharmacy-row">
              <strong>System alerts</strong>
              <label class="mr-switch">
                <input type="checkbox" aria-label="System alerts">
                <span class="mr-switch__track"></span>
              </label>
            </div>
          </section>

          <section class="mr-card mr-upload-card">
            <img class="mr-upload-card__art" src="presentation/assets/images/scenes/medicine-bag.webp" width="320" height="320" alt="">
            <h2>No new alerts</h2>
            <p>You're all caught up for now.</p>
          </section>

        </div>
      </div>
    
  
