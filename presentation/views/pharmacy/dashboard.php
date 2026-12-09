<?php
$title = 'Pharmacist Dashboard — MedReach';
$charts = true;
$active = 'dashboard';

$mr_requests = mr_pharmacy_requests();
$titleCount  = count($mr_requests) - count(array_filter(array_column($mr_requests, 'is_quoted')));
$mr_csrf     = '<input type="hidden" name="csrf" value="' . mr_csrf_token() . '">';
?>
      <header class="mr-dash-header">
        <div>
          <h1>Welcome back, <?= htmlspecialchars($_SESSION['name'] ?? '') ?></h1>
          <p class="mr-eyebrow">Showing requests from patients near you</p>
        </div>

        <div class="mr-dash-header__actions">
          <div class="mr-dash-stats">
            <div class="mr-dash-stat">
              <strong class="mr-dash-stat__value mr-dash-stat__value--active"><?= count($mr_requests) ?></strong>
              <span>Pending requests</span>
            </div>
            <div class="mr-dash-stat">
              <strong class="mr-dash-stat__value mr-dash-stat__value--delivered"><?= count(array_filter(array_column($mr_requests, 'is_quoted'))) ?></strong>
              <span>Quoted by you</span>
            </div>
          </div>

          <label class="mr-switch" title="Accepting orders" data-duty-toggle data-on-text="You're accepting new prescription requests." data-off-text="Paused — new requests skip your pharmacy until you switch back on.">
            <input type="checkbox" aria-label="Accepting orders" checked>
            <span class="mr-switch__track"></span>
          </label>
        </div>
      </header>

      <?php if ($flash): ?>
        <span hidden data-flash-toast="<?= htmlspecialchars($flash['text']) ?>" data-flash-error="<?= $flash['type'] === 'error' ? 'true' : 'false' ?>"></span>
      <?php endif; ?>

      <div class="mr-bento mr-bento--pharmacy">

          <section class="mr-b-1 mr-card mr-dash-card">
            <div class="mr-dash-card__head">
              <h2>Incoming requests</h2>
              <span class="mr-badge mr-badge--accent"><?= count(array_filter($mr_requests, fn ($r) => !$r['is_quoted'])) ?> waiting</span>
            </div>

            <?php
              $mr_queue = $mr_requests;
              usort($mr_queue, fn ($a, $b) => [$a['is_quoted'], strtotime($b['created_at'])] <=> [$b['is_quoted'], strtotime($a['created_at'])]);
              $mr_wait_n = count(array_filter($mr_queue, fn ($r) => !$r['is_quoted']));
            ?>
            <div class="mr-queue-toolbar" data-queue-toolbar="mr-request-queue">
              <label class="mr-pharm-search">
                <?= mr_icon('search') ?>
                <input type="search" placeholder="Search by number, patient or note" aria-label="Search requests" data-queue-search>
              </label>
              <div class="mr-queue-filters" role="group" aria-label="Filter requests">
                <button type="button" class="is-active" data-queue-filter="waiting">Needs quote <span><?= $mr_wait_n ?></span></button>
                <button type="button" data-queue-filter="quoted">Quote sent <span><?= count($mr_queue) - $mr_wait_n ?></span></button>
                <button type="button" data-queue-filter="">All requests <span><?= count($mr_queue) ?></span></button>
              </div>
            </div>

            <ul class="mr-queue mr-scroll" id="mr-request-queue">
              <?php foreach ($mr_queue as $mr_r): ?>
              <li class="mr-queue__row" data-status="<?= $mr_r['is_quoted'] ? 'quoted' : 'waiting' ?>" data-search="<?= htmlspecialchars(mb_strtolower('#' . $mr_r['prescription_id'] . ' ' . $mr_r['patient_first_name'] . ' ' . $mr_r['note'])) ?>">
                <span class="mr-icon-badge mr-icon-badge--<?= $mr_r['is_quoted'] ? 'success' : 'accent' ?>">
                  <?= mr_icon($mr_r['is_quoted'] ? 'checkmark' : 'pill') ?>
                </span>
                <div class="mr-queue__main">
                  <a class="mr-queue__title" href="prescription-request.php?id=<?= $mr_r['prescription_id'] ?>">Prescription #<?= $mr_r['prescription_id'] ?></a>
                  <span class="mr-queue__meta"><?= htmlspecialchars($mr_r['patient_first_name']) ?> &middot; <?= date('j M Y, g:i A', strtotime($mr_r['created_at'])) ?></span>
                  <?php if ($mr_r['note']): ?><span class="mr-queue__meta"><?= htmlspecialchars($mr_r['note']) ?></span><?php endif; ?>
                </div>
                <span class="mr-queue__end">
                  <?php if ($mr_r['is_quoted']): ?>
                  <span class="mr-badge mr-badge--success mr-badge--case-normal">Quoted LKR <?= $mr_r['quoted_total_fmt'] ?></span>
                  <a class="mr-icon-btn" href="prescription-request.php?id=<?= $mr_r['prescription_id'] ?>" title="View quote" aria-label="View quote for prescription #<?= $mr_r['prescription_id'] ?>"><?= mr_icon('visible') ?></a>
                  <?php else: ?>
                  <span class="mr-badge mr-badge--accent mr-badge--case-normal">Needs quote</span>
                  <a class="mr-icon-btn mr-icon-btn--primary" href="prescription-request.php?id=<?= $mr_r['prescription_id'] ?>" title="Write a quote" aria-label="Write a quote for prescription #<?= $mr_r['prescription_id'] ?>"><?= mr_icon('edit') ?></a>
                  <?php endif; ?>
                </span>
              </li>
              <?php endforeach; ?>
            </ul>
            <p class="mr-muted mr-queue__none" data-queue-none hidden>No requests match.</p>

            <p class="mr-resp-grid__empty" data-request-empty<?= $mr_requests ? ' hidden' : '' ?>>
              <img class="mr-empty-art" src="presentation/assets/images/scenes/prescription-slip.webp" width="256" height="256" alt="">
              No pending requests right now. New prescriptions from patients nearby appear here.
            </p>
          </section>

          <section class="mr-b-2 mr-card mr-dash-card">
            <div class="mr-dash-card__head">
              <h2>Orders in progress</h2>
              <a href="orders.php">View all</a>
            </div>

            <article class="mr-order">
              <div class="mr-order__head">
                <div class="mr-order__id">
                  <span class="mr-icon-badge mr-icon-badge--info">
                    <?= mr_icon('delivery') ?>
                  </span>
                  <div>
                    <span class="mr-eyebrow">#ORD-9921</span>
                    <strong>Salbutamol Inhaler &times;2</strong>
                  </div>
                </div>
                <div class="mr-order__tags">
                  <span class="mr-badge mr-badge--info">Colombo 05</span>
                  <span class="mr-badge mr-badge--pill mr-badge--case-normal">ETA 15 min</span>
                </div>
              </div>

              <ol class="mr-order-progress">
                <li class="is-done"><span></span>Accepted</li>
                <li class="is-done"><span></span>Prepared</li>
                <li class="is-current"><span></span>With courier</li>
              </ol>
            </article>

            <article class="mr-order">
              <div class="mr-order__head">
                <div class="mr-order__id">
                  <span class="mr-icon-badge mr-icon-badge--accent">
                    <?= mr_icon('pill') ?>
                  </span>
                  <div>
                    <span class="mr-eyebrow">#ORD-9925</span>
                    <strong>Metformin 500mg, Atorvastatin 20mg</strong>
                  </div>
                </div>
                <div class="mr-order__tags">
                  <span class="mr-badge mr-badge--pill mr-badge--case-normal">Self-pickup</span>
                  <span class="mr-badge mr-badge--accent mr-badge--case-normal">Preparing</span>
                </div>
              </div>

              <ol class="mr-order-progress">
                <li class="is-done"><span></span>Accepted</li>
                <li class="is-current"><span></span>Prepared</li>
                <li><span></span>With courier</li>
              </ol>
            </article>
          </section>



          <section class="mr-b-3 mr-card mr-dash-card">
            <div class="mr-dash-card__head">
              <h2>Today's earnings</h2>
              <span class="mr-eyebrow">LKR 26,500.00</span>
            </div>
            <canvas id="mr-earnings-chart" height="180" role="img" aria-label="Hourly earnings for today"></canvas>
          </section>

          <section class="mr-b-4 mr-card mr-dash-card">
            <div class="mr-dash-card__head">
              <h2>Today at a glance</h2>
            </div>
            <div class="mr-pharmacy-row">
              <span>Completed</span>
              <strong>24</strong>
            </div>
            <div class="mr-pharmacy-row">
              <span>Avg. prep time</span>
              <strong>4.2m</strong>
            </div>
            <div class="mr-pharmacy-row">
              <span>Courier rating</span>
              <strong>
                4.9
                <?= mr_icon('star', 'mr-i--sm mr-star-on') ?>
              </strong>
            </div>
          </section>

          <section class="mr-b-5 mr-card mr-dash-card">
            <div class="mr-dash-card__head">
              <h2>Substitution requests</h2>
              <span class="mr-badge mr-badge--info">1 pending</span>
            </div>
            <p>Patient or guardian approves your suggested swap with a single tap — no substitution ships until then.</p>
            <div class="mr-swap-demo">
              <span class="mr-swap-demo__old">Panadol 500mg</span>
              <span class="mr-swap-demo__new">Paracetamol (Generic) <em>Awaiting approval</em></span>
            </div>
            <div class="mr-request-card__actions">
              <button type="button" class="mr-btn mr-btn--ghost mr-btn--sm" data-modal-open="mr-sub-edit-modal">Edit</button>
              <button type="button" class="mr-btn mr-btn--danger-outline mr-btn--sm" data-modal-open="mr-sub-withdraw-modal">Withdraw</button>
            </div>
          </section>

          <?php
            $mr_quoted  = array_filter($mr_requests, fn ($r) => $r['is_quoted']);
            $mr_waiting = array_filter($mr_requests, fn ($r) => !$r['is_quoted']);
            $mr_oldest  = $mr_waiting ? min(array_map(fn ($r) => strtotime($r['created_at']), $mr_waiting)) : null;
            $mr_avg     = $mr_quoted ? array_sum(array_column($mr_quoted, 'quoted_total')) / count($mr_quoted) : 0;
          ?>
          <section class="mr-b-6 mr-card mr-dash-card">
            <div class="mr-dash-card__head">
              <h2>Your quotes</h2>
              <span class="mr-eyebrow">Open requests</span>
            </div>
            <dl class="mr-modal__list">
              <div><dt>Answered</dt><dd><?= count($mr_quoted) ?> of <?= count($mr_requests) ?></dd></div>
              <div><dt>Waiting for your reply</dt><dd><?= count($mr_waiting) ?></dd></div>
              <div><dt>Average quote</dt><dd>LKR <?= number_format($mr_avg, 2) ?></dd></div>
              <div><dt>Oldest unanswered</dt><dd><?= $mr_oldest ? date('j M, g:i A', $mr_oldest) : 'None' ?></dd></div>
            </dl>
          </section>



      </div>
    
  
  <div class="mr-modal" id="mr-sub-edit-modal">
    <div class="mr-modal__backdrop" data-modal-close></div>
    <div class="mr-modal__card mr-card">
      <div class="mr-modal__head">
        <h2>Edit suggestion</h2>
        <button type="button" class="mr-modal__close" data-modal-close aria-label="Close">
          <?= mr_icon('multiply') ?>
        </button>
      </div>

      <p class="mr-modal__text">Replacing Panadol 500mg. The patient sees the updated suggestion and approves it again.</p>

      <form class="mr-auth-form mr-auth-form--grid mr-modal__form" data-toast="Suggestion updated — waiting for the patient's approval.">
        <label class="mr-field">
          <span>Brand name</span>
          <div class="mr-field__input">
            <input type="text" value="Paracetamol (Generic)" required>
          </div>
        </label>
        <label class="mr-field">
          <span>New price</span>
          <div class="mr-price-field mr-price-field--block">
            <span class="mr-price-field__prefix">LKR</span>
            <input type="text" inputmode="decimal" value="120.00">
          </div>
        </label>
        <label class="mr-field mr-field--span2">
          <span>Pharmacist note</span>
          <textarea rows="2" placeholder="Why this is a suitable alternative…">Same active ingredient and strength.</textarea>
        </label>

        <div class="mr-modal__actions mr-field--span2">
          <button type="button" class="mr-btn mr-btn--ghost mr-btn--sm" data-modal-close>Cancel</button>
          <button type="submit" class="mr-btn mr-btn--primary mr-btn--sm">Save</button>
        </div>
      </form>
    </div>
  </div>

  <div class="mr-modal" id="mr-sub-withdraw-modal">
    <div class="mr-modal__backdrop" data-modal-close></div>
    <div class="mr-modal__card mr-card">
      <div class="mr-modal__head">
        <h2>Withdraw suggestion?</h2>
        <button type="button" class="mr-modal__close" data-modal-close aria-label="Close">
          <?= mr_icon('multiply') ?>
        </button>
      </div>

      <p class="mr-modal__text">The patient will no longer see this swap. Panadol 500mg goes back to needing a price or a new suggestion.</p>

      <div class="mr-modal__actions">
        <button type="button" class="mr-btn mr-btn--ghost mr-btn--sm" data-modal-close>Cancel</button>
        <button type="button" class="mr-btn mr-btn--danger-outline mr-btn--sm" data-modal-close data-toast="Suggestion withdrawn.">Withdraw</button>
      </div>
    </div>
  </div>
