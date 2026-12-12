<?php
$title  = 'Delivery Dashboard — MedReach';
$active = 'dashboard';
$charts = true;

$mr_available = mr_delivery_available_tasks();
$mr_mine      = mr_delivery_my_tasks();
$titleCount   = count($mr_available);
$mr_cash      = array_sum(array_column($mr_mine, 'cod_amount'));
$mr_csrf      = '<input type="hidden" name="csrf" value="' . mr_csrf_token() . '">';

$mr_mine_badge = [
  'assigned'  => 'mr-badge--accent',
  'picked_up' => 'mr-badge--primary',
];
?>
      <header class="mr-dash-header">
        <div>
          <h1>Welcome back, <?= htmlspecialchars($_SESSION['name'] ?? '') ?></h1>
          <p class="mr-eyebrow"><?= count($mr_mine) ?> active in your manifest &middot; <?= count($mr_available) ?> waiting to be accepted</p>
        </div>
      </header>

      <?php if ($flash): ?>
        <span hidden data-flash-toast="<?= htmlspecialchars($flash['text']) ?>" data-flash-error="<?= $flash['type'] === 'error' ? 'true' : 'false' ?>"></span>
      <?php endif; ?>

      <div class="mr-stat-grid-3">
        <section class="mr-card mr-mini-stat">
          <div>
            <span class="mr-eyebrow">Available tasks</span>
            <strong><?= count($mr_available) ?></strong>
          </div>
          <span class="mr-icon-badge mr-icon-badge--info mr-icon-badge--lg">
            <?= mr_icon('delivery') ?>
          </span>
        </section>

        <section class="mr-card mr-mini-stat">
          <div>
            <span class="mr-eyebrow">My active tasks</span>
            <strong><?= count($mr_mine) ?></strong>
          </div>
          <span class="mr-icon-badge mr-icon-badge--success mr-icon-badge--lg">
            <?= mr_icon('checklist') ?>
          </span>
        </section>

        <section class="mr-card mr-mini-stat mr-mini-stat--accent">
          <div>
            <span class="mr-eyebrow">Cash to Collect</span>
            <strong>LKR <?= number_format($mr_cash, 2) ?></strong>
          </div>
          <span class="mr-icon-badge mr-icon-badge--accent mr-icon-badge--lg">
            <?= mr_icon('cash') ?>
          </span>
        </section>
      </div>

      <div class="mr-bento mr-bento--delivery">

          <section class="mr-b-1 mr-card mr-dash-card">
            <div class="mr-dash-card__head">
              <h2>Available deliveries</h2>
              <span class="mr-badge mr-badge--pill mr-badge--case-normal">Total: <?= count($mr_available) ?></span>
            </div>

            <div class="mr-pay-table-wrap">
              <table class="mr-pay-table">
                <thead>
                  <tr>
                    <th>Pharmacy</th>
                    <th>City</th>
                    <th>Drop-off address</th>
                    <th>Payment</th>
                    <th class="mr-pay-table__amount">To collect</th>
                    <th class="mr-pay-table__amount">Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($mr_available as $t): ?>
                  <tr>
                    <td><strong><?= htmlspecialchars($t['pharmacy_name']) ?></strong></td>
                    <td><?= htmlspecialchars($t['pharmacy_city']) ?></td>
                    <td class="mr-wrap"><?= htmlspecialchars($t['dropoff_address']) ?></td>
                    <td><span class="mr-badge mr-badge--case-normal <?= (float) $t['cod_amount'] > 0 ? 'mr-badge--accent' : 'mr-badge--success' ?>"><?= (float) $t['cod_amount'] > 0 ? 'Cash on delivery' : 'Paid by card' ?></span></td>
                    <td class="mr-pay-table__amount"><?= (float) $t['cod_amount'] > 0 ? 'LKR ' . $t['cod_display'] : 'Nothing' ?></td>
                    <td class="mr-pay-table__amount">
                      <form method="post" action="delivery-dashboard.php">
                        <?= $mr_csrf ?>
                        <input type="hidden" name="delivery_id" value="<?= (int) $t['delivery_id'] ?>">
                        <button type="submit" name="action" value="accept" class="mr-btn mr-btn--primary mr-btn--sm">Accept</button>
                      </form>
                    </td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>

            <p class="mr-roster-empty"<?= $mr_available ? ' hidden' : '' ?>><img class="mr-empty-art" src="presentation/assets/images/scenes/medicine-bag.webp" width="256" height="256" alt="">No deliveries waiting right now. New ones appear here when a pharmacy marks an order ready.</p>
          </section>

          <section class="mr-b-2 mr-card mr-dash-card">
            <div class="mr-dash-card__head">
              <h2>My deliveries</h2>
              <span class="mr-badge mr-badge--pill mr-badge--case-normal">Total: <?= count($mr_mine) ?></span>
              <a href="delivery-earnings.php">Completed deliveries</a>
            </div>

            <div class="mr-pay-table-wrap">
              <table class="mr-pay-table">
                <thead>
                  <tr>
                    <th>Pharmacy</th>
                    <th>Drop-off address</th>
                    <th>Payment</th>
                    <th class="mr-pay-table__amount">To collect</th>
                    <th>Status</th>
                    <th class="mr-pay-table__amount">Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($mr_mine as $t): $mr_badge = $mr_mine_badge[$t['status']] ?? 'mr-badge--pill'; ?>
                  <tr>
                    <td><strong><?= htmlspecialchars($t['pharmacy_name']) ?></strong></td>
                    <td class="mr-wrap"><?= htmlspecialchars($t['dropoff_address']) ?></td>
                    <td><span class="mr-badge mr-badge--case-normal <?= (float) $t['cod_amount'] > 0 ? 'mr-badge--accent' : 'mr-badge--success' ?>"><?= (float) $t['cod_amount'] > 0 ? 'Cash on delivery' : 'Paid by card' ?></span></td>
                    <td class="mr-pay-table__amount"><?= (float) $t['cod_amount'] > 0 ? 'LKR ' . $t['cod_display'] : 'Nothing' ?></td>
                    <td><span class="mr-badge <?= $mr_badge ?>"><span class="mr-badge__dot"></span><?= $t['status_label'] ?></span></td>
                    <td class="mr-pay-table__amount">
                      <a class="mr-btn mr-btn--light mr-btn--sm" href="delivery-details.php?id=<?= (int) $t['delivery_id'] ?>">View</a>
                    </td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>

            <p class="mr-roster-empty"<?= $mr_mine ? ' hidden' : '' ?>>You have no active deliveries. Accept one from the list above.</p>
          </section>



          <section class="mr-b-3 mr-card mr-courier-card mr-payment-card">
            <img class="mr-card-art" src="presentation/assets/images/scenes/helmet.webp" width="320" height="320" alt="">
            <span class="mr-payment-card__label">
              <?= mr_icon('checklist') ?>
              How it works
            </span>
            <h2>Accept, pick up, deliver</h2>
            <p>Accept a task to add it to your manifest. Open it to mark it picked up and, once handed over with cash collected, delivered. You can still release a task back to the pool before you pick it up.</p>
          </section>

          <section class="mr-b-4 mr-card mr-dash-card">
            <div class="mr-dash-card__head">
              <h2>Your tasks</h2>
            </div>
            <?php $mr_by = array_count_values(array_column($mr_mine, 'status')) + ['assigned' => 0, 'picked_up' => 0]; ?>
            <canvas id="mr-rider-status-chart" height="160" role="img" data-chart="doughnut"
              data-labels="Waiting to accept|Assigned to you|Picked up"
              data-values="<?= count($mr_available) ?>,<?= $mr_by['assigned'] ?>,<?= $mr_by['picked_up'] ?>"
              aria-label="Tasks: <?= count($mr_available) ?> waiting, <?= $mr_by['assigned'] ?> assigned, <?= $mr_by['picked_up'] ?> picked up"></canvas>
            <?php foreach ([['Waiting to accept', count($mr_available), 'primary'], ['Assigned to you', $mr_by['assigned'], 'cyan'], ['Picked up', $mr_by['picked_up'], 'violet']] as [$mr_label, $mr_n, $mr_dot]): ?>
            <div class="mr-spend-row">
              <span class="mr-spend-row__label"><i class="mr-spend-dot mr-spend-dot--<?= $mr_dot ?>"></i><?= $mr_label ?></span>
              <strong><?= $mr_n ?></strong>
            </div>
            <?php endforeach; ?>
            <div class="mr-profile-details">
              <div class="mr-profile-details__item">
                <span class="mr-eyebrow">Assigned</span>
                <strong>Accepted, not yet picked up</strong>
              </div>
              <div class="mr-profile-details__item">
                <span class="mr-eyebrow">Picked up</span>
                <strong>On the way to drop-off</strong>
              </div>
              <div class="mr-profile-details__item">
                <span class="mr-eyebrow">Delivered</span>
                <strong>Cash collected, task complete</strong>
              </div>
            </div>
          </section>

      </div>
    
  
