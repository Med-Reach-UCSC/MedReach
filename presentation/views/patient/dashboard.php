<?php
$title = 'Dashboard — MedReach';
$active = 'dashboard';
$charts = true;
?>
      <header class="mr-dash-header">
        <h1>Welcome back, <?= htmlspecialchars($_SESSION['name'] ?? '') ?></h1>

        <div class="mr-dash-header__actions">
          <div class="mr-dash-stats">
            <div class="mr-dash-stat">
              <strong class="mr-dash-stat__value mr-dash-stat__value--active">2</strong>
              <span>Active</span>
            </div>
            <div class="mr-dash-stat">
              <strong class="mr-dash-stat__value mr-dash-stat__value--pending">1</strong>
              <span>Pending</span>
            </div>
            <div class="mr-dash-stat">
              <strong class="mr-dash-stat__value mr-dash-stat__value--delivered">12</strong>
              <span>Delivered</span>
            </div>
          </div>

          <a class="mr-notif-btn mr-notif-btn--header" href="notifications.php" aria-label="Notifications">
            <?= mr_icon('appointment-reminders') ?>
            <span class="mr-notif-btn__dot" aria-hidden="true"></span>
          </a>
        </div>
      </header>

      <div class="mr-bento mr-bento--patient">

          <section class="mr-b-1 mr-card mr-dash-card">
            <div class="mr-dash-card__head">
              <h2>Active orders</h2>
              <a href="order-history.php">View all</a>
            </div>

            <article class="mr-order">
              <div class="mr-order__head">
                <div class="mr-order__id">
                  <span class="mr-rx-thumb" role="img" aria-label="Prescription photo"></span>
                  <div>
                    <span class="mr-eyebrow">#ORD-8924</span>
                    <strong>CityHealth Pharmacy</strong>
                  </div>
                </div>
                <div class="mr-order__tags">
                  <span class="mr-badge mr-badge--pill">6 items</span>
                  <span class="mr-badge mr-badge--info">1.9 km</span>
                  <a class="mr-btn mr-btn--primary mr-btn--sm" href="track-order-status.php"><?= mr_icon('delivery') ?>Track order</a>
                </div>
              </div>

              <ol class="mr-order-progress">
                <li class="is-done"><span></span>Received</li>
                <li class="is-current"><span></span>Preparing</li>
                <li><span></span>Out for delivery</li>
              </ol>
            </article>

            <a class="mr-order-row" href="pharmacy-responses.php">
              <span class="mr-icon-badge mr-icon-badge--accent">
                <?= mr_icon('clipboard') ?>
              </span>
              <span class="mr-order-row__info">
                <span class="mr-eyebrow">#ORD-8925</span>
                <span>MediCare Plus</span>
              </span>
              <span class="mr-badge mr-badge--accent mr-badge--case-normal">Quote received, waiting for you</span>
              <span class="mr-btn mr-btn--ghost mr-btn--sm">Review quote</span>
            </a>

            <a class="mr-order-row" href="order-history.php">
              <span class="mr-icon-badge mr-icon-badge--info">
                <?= mr_icon('broadcasting') ?>
              </span>
              <span class="mr-order-row__info">
                <span class="mr-eyebrow">#ORD-8926</span>
                <span>GreenCross Rx</span>
              </span>
              <span class="mr-badge mr-badge--info mr-badge--case-normal">Sent to pharmacies, no reply yet</span>
              <span class="mr-btn mr-btn--ghost mr-btn--sm">View request</span>
            </a>
          </section>

          <?php $mr_refills = [
            ['date' => date('Y-m-d', strtotime('+5 days')), 'name' => 'Lisinopril 10mg', 'for' => null, 'pharmacy' => 'CityHealth Pharmacy', 'order' => 'ORD-7392', 'qty' => 30, 'per_day' => 1],
            ['date' => date('Y-m-d', strtotime('+8 days')), 'name' => 'Atorvastatin 20mg', 'for' => null, 'pharmacy' => 'MediCare Plus', 'order' => 'ORD-7391', 'qty' => 90, 'per_day' => 1],
            ['date' => date('Y-m-d', strtotime('+11 days')), 'name' => 'Metformin 500mg', 'for' => 'Amma', 'pharmacy' => 'CityHealth Pharmacy', 'order' => 'ORD-7392', 'qty' => 60, 'per_day' => 2],
          ]; $mr_area = "mr-b-2"; require __DIR__ . '/../partials/refill-calendar.php'; ?>

          <section class="mr-b-3 mr-card mr-dash-card">
            <div class="mr-dash-card__head">
              <h2>Spending per month</h2>
              <a href="payments.php">Payments</a>
            </div>
            <canvas id="mr-patient-spend-chart" height="160" role="img" data-chart="bar" data-prefix="LKR "
              data-labels="Jul|Aug|Sep|Oct|Nov|Dec" data-values="3200,4100,2650,4520,11250,0"
              aria-label="Spending per month: Jul LKR 3,200, Aug LKR 4,100, Sep LKR 2,650, Oct LKR 4,520, Nov LKR 11,250, Dec LKR 0"></canvas>
            <div class="mr-dash-card__head mr-dash-card__head--split">
              <h2>Recent activity</h2>
            </div>
            <ul class="mr-activity">
              <li>
                <span class="mr-icon-badge mr-icon-badge--success">
                  <?= mr_icon('checkmark') ?>
                </span>
                <span class="mr-activity__info">
                  <span>Order #ORD-8890 delivered</span>
                  <span class="mr-eyebrow">14 Nov 2026, 2:30 PM</span>
                </span>
              </li>
              <li>
                <span class="mr-icon-badge mr-icon-badge--info">
                  <?= mr_icon('upload') ?>
                </span>
                <span class="mr-activity__info">
                  <span>You uploaded a prescription for Amma</span>
                  <span class="mr-eyebrow">13 Nov 2026, 9:15 AM</span>
                </span>
              </li>
              <li>
                <span class="mr-icon-badge mr-icon-badge--info">
                  <?= mr_icon('checkmark') ?>
                </span>
                <span class="mr-activity__info">
                  <span>CityHealth Pharmacy sent a quote for LKR 1,170.00</span>
                  <span class="mr-eyebrow">12 Nov 2026, 6:40 PM</span>
                </span>
              </li>
              <li>
                <span class="mr-icon-badge mr-icon-badge--success">
                  <?= mr_icon('checkmark') ?>
                </span>
                <span class="mr-activity__info">
                  <span>Payment of LKR 4,520.00 received in cash</span>
                  <span class="mr-eyebrow">24 Oct 2026, 5:05 PM</span>
                </span>
              </li>
            </ul>
          </section>



          <section class="mr-b-4 mr-card mr-upload-card">
            <img class="mr-upload-card__art" src="presentation/assets/images/scenes/medicine-bag.webp" width="320" height="320" alt="">
            <h2>Have a new prescription?</h2>
            <p>Take a photo or upload a PDF. Nearby pharmacies reply with a price.</p>
            <a class="mr-btn mr-btn--primary mr-upload-card__btn" href="patient-order.php">Upload prescription</a>
          </section>

          <section class="mr-b-5 mr-card mr-dash-card">
            <div class="mr-dash-card__head">
              <h2>Nearest pharmacies</h2>
            <a href="nearby-pharmacies.php">See all</a>
            </div>
            <div class="mr-pharmacy-row">
              <div>
                <strong>CityHealth Pharmacy</strong>
                <span class="mr-eyebrow">1.9 km away</span>
              </div>
              <span class="mr-badge mr-badge--success">Open</span>
            </div>
            <div class="mr-pharmacy-row">
              <div>
                <strong>MediCare Plus</strong>
                <span class="mr-eyebrow">4.0 km away</span>
              </div>
              <span class="mr-badge mr-badge--success">Open</span>
            </div>
            <div class="mr-pharmacy-row">
              <div>
                <strong class="mr-pharmacy-row__muted">GreenCross Pharmacy</strong>
                <span class="mr-eyebrow">5.0 km away</span>
              </div>
              <span class="mr-badge mr-badge--pill">Closed</span>
            </div>
          </section>

          <section class="mr-b-6 mr-card mr-dash-card">
            <h2>Quick actions</h2>
            <div class="mr-quick-actions">
              <a class="mr-btn mr-btn--ghost" href="order-history.php">
                <?= mr_icon('redo') ?>
                Reorder from history
              </a>
              <a class="mr-btn mr-btn--ghost" href="guardian-dashboard.php">
                <?= mr_icon('family') ?>
                Family dashboard
              </a>
              <a class="mr-btn mr-btn--ghost" href="payments.php">
                <?= mr_icon('wallet') ?>
                Payments and receipts
              </a>
            </div>
          </section>

          <section class="mr-b-7 mr-card mr-help-card">
            <img class="mr-card-art" src="presentation/assets/images/scenes/handset.webp" width="320" height="320" alt="">
            <div>
              <strong>Need help?</strong>
              <p>Tell us if an order looks wrong or a delivery is late.</p>
            </div>
            <button type="button" class="mr-btn mr-btn--ghost mr-btn--sm" data-modal-open="mr-support-modal">Contact support</button>
          </section>

      </div>
    
  

  <?php require __DIR__ . '/../partials/modal-support.php'; ?>
