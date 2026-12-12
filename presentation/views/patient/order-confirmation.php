<?php
$title = 'Order Confirmed — MedReach';
$bodyClass = 'mr-page mr-page-confirm';
$active = 'orders';
?>
      <section class="mr-confirm-hero">
        <span class="mr-icon-badge mr-icon-badge--success mr-icon-badge--lg">
          <?= mr_icon('checkmark') ?>
        </span>
        <h1>Order confirmed</h1>
        <p>Your prescription is being processed. We've sent a confirmation email with all the details.</p>
      </section>

      <div class="mr-dash-content">
        <div class="mr-dash-col">

          <section class="mr-card mr-confirm-ref">
            <div>
              <span class="mr-eyebrow">Order reference</span>
              <strong class="mr-confirm-ref__value">#ORD-8472</strong>
            </div>
            <div class="mr-confirm-ref__eta">
              <span class="mr-eyebrow">Estimated arrival</span>
              <strong>Today, 2:00 PM – 4:00 PM</strong>
            </div>
          </section>

          <section class="mr-card mr-dash-card">
            <div class="mr-dash-card__head">
              <h2>
                <?= mr_icon('delivery', 'mr-heading-icon') ?>
                Delivery method confirmed
              </h2>
            </div>

            <div class="mr-confirm-methods">
              <div class="mr-confirm-method is-selected">
                <?= mr_icon('speed') ?>
                <div>
                  <strong>Express delivery</strong>
                  <small>To 12 Galle Road, Colombo 03</small>
                </div>
              </div>
              <div class="mr-confirm-method">
                <?= mr_icon('shop') ?>
                <div>
                  <strong>Pharmacy pickup</strong>
                  <small>Not selected for this order</small>
                </div>
              </div>
            </div>
          </section>

          <section class="mr-card mr-dash-card">
            <div class="mr-dash-card__head">
              <h2>
                <?= mr_icon('pill', 'mr-heading-icon') ?>
                Prescription summary
              </h2>
              <span class="mr-eyebrow">2 Items</span>
            </div>

            <div class="mr-order-lines">
              <div class="mr-order-lines__items">
                <div class="mr-order-lines__row">
                  <span>Amoxicillin 500mg <small>Capsules · 30 Day Supply</small></span>
                  <i class="mr-order-lines__rule"></i>
                  <strong>LKR 1,250.00</strong>
                </div>
                <div class="mr-order-lines__row">
                  <span>Albuterol Sulfate Inhaler <small>90mcg · 1 Unit</small></span>
                  <i class="mr-order-lines__rule"></i>
                  <strong>LKR 2,480.00</strong>
                </div>
              </div>
              <div class="mr-order-lines__summary">
                <div class="mr-order-lines__row">
                  <span>Subtotal</span>
                  <i class="mr-order-lines__rule"></i>
                  <strong>LKR 3,730.00</strong>
                </div>
                <div class="mr-order-lines__row mr-order-lines__row--success">
                  <span>Delivery fee</span>
                  <i class="mr-order-lines__rule"></i>
                  <strong>Free</strong>
                </div>
                <div class="mr-order-lines__row mr-order-lines__row--total">
                  <span>Total (cash)</span>
                  <i class="mr-order-lines__rule"></i>
                  <strong>LKR 3,730.00</strong>
                </div>
              </div>
            </div>
          </section>

        </div>

        <div class="mr-dash-col">

          <section class="mr-card mr-courier-card mr-payment-card">
            <span class="mr-payment-card__label">
              <?= mr_icon('cash') ?>
              Payment status
            </span>
            <h2>Cash on delivery</h2>
            <p>Your payment method is confirmed. Please prepare exact change if possible for our delivery partner to ensure a smooth handoff.</p>
            <div class="mr-payment-card__due">
              <span>Amount due</span>
              <strong>LKR 3,730.00</strong>
            </div>
          </section>

          <div class="mr-confirm-actions">
            <a href="track-order-status.php" class="mr-btn mr-btn--primary mr-btn--block">
              <?= mr_icon('delivery') ?>
              Track order
            </a>
            <a href="patient-dashboard.php" class="mr-btn mr-btn--light mr-btn--block">Return to dashboard</a>
          </div>

          <section class="mr-card mr-help-card">
            <span class="mr-icon-badge mr-icon-badge--info">
              <?= mr_icon('help') ?>
            </span>
            <div>
              <strong>Need assistance?</strong>
              <p>Contact support about this order.</p>
            </div>
            <button type="button" class="mr-btn mr-btn--ghost mr-btn--sm" data-modal-open="mr-support-modal">Contact support</button>
          </section>

        </div>
      </div>
    
  

  <?php require __DIR__ . '/../partials/modal-support.php'; ?>
