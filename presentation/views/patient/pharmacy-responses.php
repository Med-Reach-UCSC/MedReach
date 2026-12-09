<?php
$title = 'Prescription RX-1042 — MedReach';
$bodyClass = 'mr-page mr-page-responses';
$active = 'orders';
?>
      <header class="mr-dash-header">
        <h1>Prescription RX-1042</h1>

        <div class="mr-dash-header__actions">
          <span class="mr-badge mr-badge--primary mr-badge--case-normal">Broadcasting</span>
          <span class="mr-badge mr-badge--pill mr-badge--case-normal">
            <?= mr_icon('clock') ?>
            Auto-forwards in 08:42
          </span>

          <a class="mr-notif-btn mr-notif-btn--header" href="notifications.php" aria-label="Notifications">
            <?= mr_icon('appointment-reminders') ?>
            <span class="mr-notif-btn__dot" aria-hidden="true"></span>
          </a>
        </div>
      </header>

      <div class="mr-dash-content">
        <div class="mr-dash-col">

          <section class="mr-card mr-dash-card">
            <div class="mr-dash-card__head">
              <h2>
                <?= mr_icon('document', 'mr-heading-icon') ?>
                Original prescription
              </h2>
              <span class="mr-eyebrow">Uploaded Aug 9, 2026</span>
            </div>

            <div class="mr-resp-rx">
              <span class="mr-resp-rx__thumb">
                <?= mr_icon('image') ?><span class="mr-visually-hidden">Prescription scan</span>
              </span>
              <div class="mr-resp-rx__body">
                <p class="mr-resp-rx__meta">For: Myself (Nimal Perera) · <a class="mr-link" href="order-history.php">View file</a></p>
                <p class="mr-resp-rx__meta">Items the pharmacies read from your prescription:</p>
                <ul class="mr-resp-rx__items">
                  <li><strong>Lisinopril 10mg</strong><span>× 30</span></li>
                  <li><strong>Atorvastatin 20mg</strong><span>× 60</span></li>
                </ul>
              </div>
            </div>
          </section>

          <div class="mr-resp-filters" role="group" aria-label="Filter items by status">
            <span class="mr-resp-filters__label">Show only:</span>
            <button type="button" class="mr-resp-filters__btn mr-resp-filters__btn--available" data-filter="available">In stock</button>
            <button type="button" class="mr-resp-filters__btn mr-resp-filters__btn--unavailable" data-filter="unavailable">Not available</button>
            <button type="button" class="mr-resp-filters__btn mr-resp-filters__btn--suggestion" data-filter="suggestion">Suggested substitutes</button>
          </div>

          <div class="mr-resp-grid">

            <section class="mr-card mr-dash-card" data-status="available" data-decision-scope>
              <div class="mr-dash-card__head">
                <div>
                  <h2>Lisinopril 10mg</h2>
                  <span class="mr-badge mr-badge--pill mr-badge--case-normal">Qty: 30</span>
                </div>
                <div class="mr-resp-price">
                  <strong class="mr-price">LKR 1,450</strong>
                  <span class="mr-badge mr-badge--success mr-badge--case-normal" data-decision-badge>Available</span>
                </div>
              </div>

              <p class="mr-resp-meta">
                <?= mr_icon('shop') ?>
                Healthguard Pharmacy
                <span class="mr-resp-meta__dot" aria-hidden="true"></span>
                1.2 km
                <span class="mr-resp-meta__dot" aria-hidden="true"></span>
                Has 1 of your 2 items
              </p>

              <div class="mr-resp-actions">
                <button type="button" class="mr-btn mr-btn--ghost" data-decision="decline" data-decision-toast="Declined — this item will be sent to the next-closest pharmacy.">Decline</button>
                <button type="button" class="mr-btn mr-btn--primary" data-decision="accept" data-decision-toast="Accepted — Lisinopril added to your order.">Accept</button>
              </div>
            </section>

            <section class="mr-card mr-dash-card" data-status="suggestion" data-decision-scope>
              <div class="mr-dash-card__head">
                <div>
                  <h2 class="mr-swap-demo__old">Atorvastatin 20mg</h2>
                  <span class="mr-badge mr-badge--pill mr-badge--case-normal">Qty: 60</span>
                </div>
                <div class="mr-resp-price">
                  <strong class="mr-price mr-price--was">LKR 2,800</strong>
                  <span class="mr-badge mr-badge--success mr-badge--case-normal">−LKR 420</span>
                  <strong class="mr-price">LKR 2,380</strong>
                </div>
              </div>

              <p class="mr-resp-meta">
                <?= mr_icon('shop') ?>
                GreenCross Pharmacy
                <span class="mr-resp-meta__dot" aria-hidden="true"></span>
                2.4 km
                <span class="mr-resp-meta__dot" aria-hidden="true"></span>
                Has 1 of your 2 items
              </p>

              <div class="mr-resp-suggestion">
                <div class="mr-resp-suggestion__label">
                  <?= mr_icon('idea') ?>
                  Suggested alternative
                </div>
                <div class="mr-resp-suggestion__name">Atorva 20mg</div>
                <p>Related medicine: Atorvastatin 20mg (same active ingredient)</p>
                <p>"Pharmacist note: the requested brand isn't available this week. Atorva is the equivalent generic at a lower price."</p>
                <span class="mr-badge mr-badge--accent mr-badge--case-normal" data-decision-badge>Awaiting your approval</span>
              </div>

              <div class="mr-resp-actions">
                <button type="button" class="mr-btn mr-btn--ghost" data-decision="decline" data-decision-label="Substitute rejected" data-decision-toast="Substitute rejected — the original item will be forwarded to another pharmacy.">Reject</button>
                <button type="button" class="mr-btn mr-btn--primary" data-decision="accept" data-decision-label="Substitute approved" data-decision-toast="Substitute approved — GreenCross Pharmacy has been notified.">Approve</button>
              </div>
            </section>

            <p class="mr-resp-grid__empty" hidden>No items match this filter.</p>

          </div>

        </div>

        <div class="mr-dash-col">

          <section class="mr-resp-summary">
            <h2>Request summary</h2>
            <div class="mr-resp-summary__row">
              <span>Items</span>
              <i class="mr-resp-summary__rule"></i>
              <strong>2</strong>
            </div>
            <div class="mr-resp-summary__row">
              <span>Est. Total</span>
              <i class="mr-resp-summary__rule"></i>
              <strong>LKR 3,830</strong>
            </div>
            <a href="finalize-order.php" class="mr-btn mr-btn--primary mr-btn--block">
              Confirm all accepted
              <?= mr_icon('checkmark') ?>
            </a>
          </section>

          <section class="mr-card mr-dash-card">
            <h2>
              <?= mr_icon('link', 'mr-heading-icon') ?>
              Auto-forwarding logic
            </h2>
            <p class="mr-dash-card__lede">Declined or timed-out items automatically forward to the next nearest eligible pharmacy to ensure fulfillment.</p>

            <div class="mr-resp-forward">
              <div class="mr-resp-forward__node">
                <span class="mr-resp-forward__icon">
                  <?= mr_icon('shop') ?>
                </span>
                <small>Healthguard (1.2 km)</small>
              </div>
              <div class="mr-resp-forward__track">
                <span class="mr-resp-forward__clock">
                  <?= mr_icon('clock') ?>
                </span>
              </div>
              <div class="mr-resp-forward__node mr-resp-forward__node--next">
                <span class="mr-resp-forward__icon">
                  <?= mr_icon('shop') ?>
                </span>
                <small>GreenCross (2.4 km)</small>
              </div>
            </div>
          </section>

          <section class="mr-card mr-mini-stat">
            <div>
              <span class="mr-eyebrow">Est. Delivery</span>
              <strong>45 min</strong>
            </div>
            <span class="mr-icon-badge mr-icon-badge--info mr-icon-badge--lg">
              <?= mr_icon('delivery') ?>
            </span>
          </section>

        </div>
      </div>
    
  
