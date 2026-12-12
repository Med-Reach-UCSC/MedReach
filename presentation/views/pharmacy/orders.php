<?php
$title = 'Orders — MedReach';
$active = 'requests';

$mr_new_requests = array_values(array_filter(mr_pharmacy_requests(), fn (array $r) => !$r['is_quoted']));
?>
      <header class="mr-dash-header">
        <div>
          <h1>Orders</h1>
          <p class="mr-eyebrow">Orders you have accepted, by stage</p>
        </div>

        <div class="mr-dash-header__actions">
          <div class="mr-dash-stats">
            <div class="mr-dash-stat">
              <strong class="mr-dash-stat__value mr-dash-stat__value--active">12</strong>
              <span>Orders today</span>
            </div>
            <div class="mr-dash-stat">
              <strong class="mr-dash-stat__value mr-dash-stat__value--delivered">98%</strong>
              <span>Fulfillment</span>
            </div>
          </div>
        </div>
      </header>

      <div class="mr-auth-tabs" role="tablist" aria-label="Order stage">
        <button type="button" class="mr-auth-tabs__btn" role="tab" aria-selected="false" data-stage-tab="new">New</button>
        <button type="button" class="mr-auth-tabs__btn is-active" role="tab" aria-selected="true" data-stage-tab="preparing">Preparing</button>
        <button type="button" class="mr-auth-tabs__btn" role="tab" aria-selected="false" data-stage-tab="ready">Ready</button>
        <button type="button" class="mr-auth-tabs__btn" role="tab" aria-selected="false" data-stage-tab="completed">Completed</button>
      </div>

      <div class="mr-dash-content">
        <div class="mr-dash-col">

          <section class="mr-card mr-dash-card">
            <div class="mr-dash-card__head">
              <h2 data-stage-title>Preparing</h2>
              <span class="mr-eyebrow" data-stage-count>2 orders</span>
            </div>

            <div class="mr-dash-col" data-stage-list>

              <?php foreach ($mr_new_requests as $mr_r): ?>
              <article class="mr-order" data-stage="new" hidden>
                <div class="mr-order__head">
                  <div class="mr-order__id">
                    <span class="mr-avatar"><?= htmlspecialchars(mb_strtoupper(mb_substr($mr_r['patient_first_name'], 0, 2))) ?></span>
                    <div>
                      <strong><?= htmlspecialchars($mr_r['patient_first_name']) ?></strong>
                      <span class="mr-eyebrow">Prescription #<?= $mr_r['prescription_id'] ?></span>
                    </div>
                  </div>
                  <div class="mr-order__tags">
                    <span class="mr-eyebrow mr-eyebrow--accent"><?= date('j M, g:i A', strtotime($mr_r['created_at'])) ?></span>
                    <a class="mr-btn mr-btn--primary mr-btn--sm" href="prescription-request.php?id=<?= $mr_r['prescription_id'] ?>">Review request</a>
                  </div>
                </div>
              </article>
              <?php endforeach; ?>

              <article class="mr-order" data-stage="ready" hidden>
                <div class="mr-order__head">
                  <div class="mr-order__id">
                    <span class="mr-avatar">SW</span>
                    <div>
                      <strong>Sachini Wijesinghe</strong>
                      <span class="mr-eyebrow">ID: #ORD-9918</span>
                    </div>
                  </div>
                  <div class="mr-order__tags">
                    <span class="mr-eyebrow">2 items</span>
                    <span class="mr-badge mr-badge--info mr-badge--case-normal">Awaiting courier</span>
                  </div>
                </div>
              </article>

              <article class="mr-order" data-stage="completed" hidden>
                <div class="mr-order__head">
                  <div class="mr-order__id">
                    <span class="mr-avatar">RD</span>
                    <div>
                      <strong>Ruwan Dissanayake</strong>
                      <span class="mr-eyebrow">ID: #ORD-9902</span>
                    </div>
                  </div>
                  <div class="mr-order__tags">
                    <span class="mr-eyebrow">Today, 09:10 AM</span>
                    <span class="mr-badge mr-badge--success mr-badge--case-normal">Delivered</span>
                  </div>
                </div>
              </article>

              <article class="mr-order" data-stage="completed" hidden>
                <div class="mr-order__head">
                  <div class="mr-order__id">
                    <span class="mr-avatar">TW</span>
                    <div>
                      <strong>Tharindu Wickramasinghe</strong>
                      <span class="mr-eyebrow">ID: #ORD-9897</span>
                    </div>
                  </div>
                  <div class="mr-order__tags">
                    <span class="mr-eyebrow">Yesterday, 4:40 PM</span>
                    <span class="mr-badge mr-badge--danger mr-badge--case-normal">Cancelled by patient</span>
                  </div>
                </div>
              </article>

              <article class="mr-order" data-stage="completed" hidden>
                <div class="mr-order__head">
                  <div class="mr-order__id">
                    <span class="mr-avatar">MG</span>
                    <div>
                      <strong>Malini Gunasekara</strong>
                      <span class="mr-eyebrow">ID: #ORD-9890</span>
                    </div>
                  </div>
                  <div class="mr-order__tags">
                    <span class="mr-eyebrow">Yesterday, 11:15 AM</span>
                    <span class="mr-badge mr-badge--danger mr-badge--case-normal">Declined by you</span>
                  </div>
                </div>
              </article>

              <p class="mr-resp-grid__empty" data-stage-empty hidden>No orders in this stage.</p>

              <article class="mr-order" data-stage="preparing">
                <div class="mr-order__head">
                  <div class="mr-order__id">
                    <span class="mr-avatar">NF</span>
                    <div>
                      <strong>Nimali Fernando</strong>
                      <span class="mr-eyebrow">ID: #ORD-9921</span>
                    </div>
                  </div>
                  <div class="mr-order__tags">
                    <span class="mr-eyebrow mr-eyebrow--accent">Due in 45m</span>
                    <span class="mr-badge mr-badge--pill mr-badge--case-normal">Delivery: Standard</span>
                  </div>
                </div>

                <div class="mr-order-row">
                  <span class="mr-icon-badge mr-icon-badge--accent">
                    <?= mr_icon('pill') ?>
                  </span>
                  <div class="mr-order-row__info">
                    <strong>Amoxicillin 500mg</strong>
                    <span class="mr-eyebrow">Capsules &middot; Qty: 21 &middot; Take 1 cap 3x daily</span>
                  </div>
                  <button type="button" class="mr-btn mr-btn--muted mr-btn--sm" data-once="Prepared">Mark prepared</button>
                </div>

                <div class="mr-order-row">
                  <span class="mr-icon-badge mr-icon-badge--success">
                    <?= mr_icon('checkmark') ?>
                  </span>
                  <div class="mr-order-row__info">
                    <strong>Fluticasone Propionate</strong>
                    <span class="mr-eyebrow">Nasal Spray &middot; Qty: 1 &middot; 2 sprays per nostril</span>
                  </div>
                  <span class="mr-badge mr-badge--success mr-badge--case-normal">Prepared</span>
                </div>

                <ol class="mr-order-progress">
                  <li class="is-done"><span></span>Accepted</li>
                  <li class="is-current"><span></span>Preparing</li>
                  <li><span></span>With courier</li>
                </ol>

                <div class="mr-request-card__actions">
                  <button type="button" class="mr-btn mr-btn--muted mr-btn--sm" data-modal-open="mr-hold-modal" data-subject="#ORD-9921">Hold issue</button>
                  <button type="button" class="mr-btn mr-btn--primary mr-btn--sm" data-stage-move="ready" data-toast="#ORD-9921 is ready — a courier will be assigned.">Complete preparation</button>
                </div>
              </article>

              <article class="mr-order" data-stage="preparing">
                <div class="mr-order__head">
                  <div class="mr-order__id">
                    <span class="mr-avatar">KP</span>
                    <div>
                      <strong>Kasun Perera</strong>
                      <span class="mr-eyebrow">ID: #ORD-9924</span>
                    </div>
                  </div>
                  <div class="mr-order__tags">
                    <span class="mr-eyebrow">3 items</span>
                    <span class="mr-badge mr-badge--info mr-badge--case-normal">Courier wait</span>
                    <button type="button" class="mr-btn mr-btn--primary mr-btn--sm" data-once="Preparing" data-toast="Started preparing #ORD-9924.">Start preparing</button>
                  </div>
                </div>
              </article>

            </div>
          </section>

        </div>

        <div class="mr-dash-col">

          <section class="mr-card mr-courier-card">
            <div class="mr-courier-card__top">
              <div class="mr-courier-card__profile">
                <span class="mr-avatar mr-courier-card__avatar">KP</span>
                <div>
                  <span class="mr-courier-card__label">Next rider pickup</span>
                  <strong class="mr-courier-card__name">Kasun P.</strong>
                  <span class="mr-courier-card__rating">Collecting #ORD-9918</span>
                </div>
              </div>
              <div class="mr-courier-card__eta">
                <span>11:00 AM</span>
                <small>est. pickup</small>
              </div>
            </div>

            <div class="mr-courier-card__actions">
              <button type="button" class="mr-btn mr-btn--light" data-modal-open="mr-schedule-modal">All pickups today</button>
            </div>
          </section>

          <section class="mr-card mr-dash-card">
            <div class="mr-dash-card__head">
              <h2>Operational pulse</h2>
            </div>
            <div class="mr-pharmacy-row">
              <span>Daily volume</span>
              <strong>142 / 180 orders</strong>
            </div>
            <div class="mr-pharmacy-row">
              <span>Accuracy rate</span>
              <strong>92% &middot; last 7 days</strong>
            </div>
          </section>

          <section class="mr-card mr-dash-card">
            <h2>Before the rider collects</h2>
            <ul class="mr-auth-features">
              <li><?= mr_icon('checkmark') ?> Check each item against the approved quote</li>
              <li><?= mr_icon('checkmark') ?> Seal the bag and write the order ID on it</li>
              <li><?= mr_icon('checkmark') ?> Note any substitution on the bag label</li>
            </ul>
          </section>

        </div>
      </div>
    
  

  <div class="mr-modal" id="mr-hold-modal">
    <div class="mr-modal__backdrop" data-modal-close></div>
    <div class="mr-modal__card mr-card">
      <div class="mr-modal__head">
        <h2>Hold <span data-subject-slot="order"></span></h2>
        <button type="button" class="mr-modal__close" data-modal-close aria-label="Close">
          <?= mr_icon('multiply') ?>
        </button>
      </div>

      <form class="mr-auth-form mr-modal__form" data-toast="Order on hold — the patient has been notified.">
        <label class="mr-field">
          <span>Issue</span>
          <div class="mr-field__input">
            <select required>
              <option value="" disabled selected>Select…</option>
              <option>Prescription unclear</option>
              <option>Dosage needs confirmation</option>
              <option>Item can't be filled today</option>
              <option>Other</option>
            </select>
          </div>
        </label>
        <label class="mr-field">
          <span>Note to patient</span>
          <textarea rows="3" placeholder="Explain what's needed to continue…"></textarea>
        </label>

        <div class="mr-modal__actions">
          <button type="button" class="mr-btn mr-btn--ghost mr-btn--sm" data-modal-close>Cancel</button>
          <button type="submit" class="mr-btn mr-btn--primary mr-btn--sm">Put on hold</button>
        </div>
      </form>
    </div>
  </div>

  <div class="mr-modal" id="mr-schedule-modal">
    <div class="mr-modal__backdrop" data-modal-close></div>
    <div class="mr-modal__card mr-card">
      <div class="mr-modal__head">
        <h2>Rider pickups today</h2>
        <button type="button" class="mr-modal__close" data-modal-close aria-label="Close">
          <?= mr_icon('multiply') ?>
        </button>
      </div>

      <dl class="mr-modal__list">
        <div><dt>11:00 AM, Kasun P.</dt><dd>#ORD-9918</dd></div>
        <div><dt>1:30 PM, Ruwan K.</dt><dd>#ORD-9921</dd></div>
        <div><dt>4:00 PM, not assigned yet</dt><dd>#ORD-9924</dd></div>
      </dl>

      <div class="mr-modal__actions">
        <button type="button" class="mr-btn mr-btn--primary mr-btn--sm" data-modal-close>Close</button>
      </div>
    </div>
  </div>
