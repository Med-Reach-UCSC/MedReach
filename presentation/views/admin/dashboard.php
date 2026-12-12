<?php
$title = 'System Admin dashboard — MedReach';
$charts = true;
$active = 'dashboard';
$mr_stats = mr_admin_stats();
$mr_t = $mr_stats['totals'];
$mr_deliveries = array_sum($mr_stats['deliveries']);
$mr_city_max = max($mr_stats['cities'] ?: [1]);
?>
      <header class="mr-dash-header">
        <div>
          <h1>Welcome back, <?= htmlspecialchars($_SESSION['name'] ?? '') ?></h1>
          <p class="mr-eyebrow">Figures update each time this page loads.</p>
        </div>

        <div class="mr-dash-header__actions">
          <div class="mr-dash-stats">
            <div class="mr-dash-stat">
              <strong class="mr-dash-stat__value mr-dash-stat__value--active"><?= number_format($mr_t['prescriptions_pending']) ?></strong>
              <span>Open prescriptions</span>
            </div>
            <div class="mr-dash-stat">
              <strong class="mr-dash-stat__value mr-dash-stat__value--delivered"><?= $mr_stats['median'] === null ? '—' : $mr_stats['median'] . ' min' ?></strong>
              <span>Median reply time</span>
            </div>
          </div>
          <button type="button" class="mr-btn mr-btn--ghost mr-btn--sm" data-export-csv="mr-admin-report" data-export-name="medreach-report.csv">
            <?= mr_icon('export') ?>
            Export report (CSV)
          </button>
          <button type="button" class="mr-btn mr-btn--ghost mr-btn--sm" onclick="window.print()">
            <?= mr_icon('print') ?>
            Print / PDF
          </button>
        </div>
      </header>

      <table id="mr-admin-report" hidden>
        <tr><th>Metric</th><th>Value</th></tr>
        <tr><td>Open prescriptions</td><td><?= (int) $mr_t['prescriptions_pending'] ?></td></tr>
        <tr><td>Prescriptions received</td><td><?= (int) $mr_t['prescriptions'] ?></td></tr>
        <tr><td>Pharmacy quotes sent</td><td><?= (int) $mr_t['quotes'] ?></td></tr>
        <tr><td>Active pharmacies</td><td><?= (int) $mr_t['pharmacies'] ?></td></tr>
        <tr><td>Pharmacies waiting for approval</td><td><?= (int) $mr_t['pharmacies_pending'] ?></td></tr>
        <tr><td>Accounts waiting for approval</td><td><?= (int) $mr_t['users_pending'] ?></td></tr>
        <tr><td>Deliveries completed</td><td><?= (int) $mr_t['delivered'] ?></td></tr>
        <tr><td>Cash collected (LKR)</td><td><?= number_format((float) $mr_t['cash_collected'], 2, '.', '') ?></td></tr>
        <tr><td>Open support tickets</td><td><?= (int) $mr_t['tickets_open'] ?></td></tr>
        <?php foreach ($mr_stats['months'] as $mr_m => $mr_n): ?>
        <tr><td>Prescriptions in <?= date('M Y', strtotime("$mr_m-01")) ?></td><td><?= (int) $mr_n ?></td></tr>
        <?php endforeach; ?>
      </table>

      <div class="mr-stat-grid-3">
        <a class="mr-card mr-mini-stat mr-mini-stat--accent" href="manage-pharmacies.php">
          <div>
            <span class="mr-eyebrow">Waiting for approval</span>
            <strong><?= number_format($mr_t['pharmacies_pending'] + $mr_t['users_pending']) ?></strong>
            <span class="mr-eyebrow"><?= $mr_t['pharmacies_pending'] ?> pharmacies, <?= $mr_t['users_pending'] ?> accounts</span>
          </div>
          <span class="mr-icon-badge mr-icon-badge--accent mr-icon-badge--lg">
            <?= mr_icon('checklist') ?>
          </span>
        </a>

        <section class="mr-card mr-mini-stat">
          <div>
            <span class="mr-eyebrow">Prescriptions received</span>
            <strong><?= number_format($mr_t['prescriptions']) ?></strong>
            <span class="mr-eyebrow"><?= number_format($mr_t['quotes']) ?> pharmacy quotes sent</span>
          </div>
          <span class="mr-icon-badge mr-icon-badge--info mr-icon-badge--lg">
            <?= mr_icon('pill') ?>
          </span>
        </section>

        <section class="mr-card mr-mini-stat">
          <div>
            <span class="mr-eyebrow">Active pharmacies</span>
            <strong><?= number_format($mr_t['pharmacies']) ?></strong>
            <span class="mr-eyebrow">in <?= $mr_t['cities'] ?> <?= (int) $mr_t['cities'] === 1 ? 'city' : 'cities' ?></span>
          </div>
          <span class="mr-icon-badge mr-icon-badge--success mr-icon-badge--lg">
            <?= mr_icon('pharmacy-shop') ?>
          </span>
        </section>
      </div>

      <div class="mr-bento mr-bento--admin">

          <section class="mr-b-1 mr-card mr-dash-card">
            <div class="mr-dash-card__head">
              <h2>Prescriptions per month</h2>
              <button type="button" class="mr-link-btn mr-small" data-export-png="mr-network-chart" data-export-name="prescriptions-per-month.png">Download image</button>
            </div>
            <p class="mr-eyebrow">Last 6 months</p>
            <canvas id="mr-network-chart" height="160" role="img"
              data-labels="<?= implode('|', array_map(fn ($m) => date('M', strtotime("$m-01")), array_keys($mr_stats['months']))) ?>"
              data-values="<?= implode(',', $mr_stats['months']) ?>"
              aria-label="Prescriptions per month: <?= htmlspecialchars(implode(', ', array_map(fn ($m, $n) => date('M', strtotime("$m-01")) . " $n", array_keys($mr_stats['months']), $mr_stats['months']))) ?>"></canvas>
          </section>

          <section class="mr-b-2 mr-card mr-dash-card">
            <div class="mr-dash-card__head">
              <h2>Deliveries by status</h2>
              <button type="button" class="mr-link-btn mr-small" data-export-png="mr-delivery-status-chart" data-export-name="deliveries-by-status.png">Download image</button>
            </div>
            <p class="mr-eyebrow"><?= number_format($mr_deliveries) ?> total</p>
            <canvas id="mr-delivery-status-chart" height="160" role="img" data-chart="doughnut"
              data-labels="Waiting for a rider|Rider assigned|On the way|Delivered"
              data-colors="--mr-color-accent,--mr-color-violet,--mr-color-primary,--mr-color-success"
              data-values="<?= implode(',', [$mr_stats['deliveries']['available'], $mr_stats['deliveries']['assigned'], $mr_stats['deliveries']['picked_up'], $mr_stats['deliveries']['delivered']]) ?>"
              aria-label="Deliveries by status"></canvas>
            <?php foreach (['available' => ['Waiting for a rider', 'accent'], 'assigned' => ['Rider assigned', 'violet'], 'picked_up' => ['On the way', 'primary'], 'delivered' => ['Delivered', 'success']] as $mr_key => [$mr_label, $mr_tone]):
              $mr_n = $mr_stats['deliveries'][$mr_key];
              $mr_pct = $mr_deliveries ? round($mr_n / $mr_deliveries * 100) : 0; ?>
            <div class="mr-med-stats__row">
              <div class="mr-med-stats__label">
                <span><?= $mr_label ?></span>
                <strong><?= $mr_n ?> <span class="mr-muted">(<?= $mr_pct ?>%)</span></strong>
              </div>
              <div class="mr-med-stats__bar"><div class="mr-med-stats__fill" style="width: <?= $mr_pct ?>%; background-color: var(--mr-color-<?= $mr_tone ?>);"></div></div>
            </div>
            <?php endforeach; ?>
            <dl class="mr-modal__list">
              <div><dt>Cash collected on delivered orders</dt><dd>LKR <?= number_format($mr_t['cash_collected'], 2) ?></dd></div>
            </dl>
          </section>



          <section class="mr-b-3 mr-card mr-dash-card">
            <div class="mr-dash-card__head">
              <h2>Active users</h2>
              <a href="manage-users.php">Manage</a>
            </div>
            <dl class="mr-modal__list">
              <?php foreach (['patient' => 'Patients and guardians', 'pharmacist' => 'Pharmacists', 'delivery' => 'Riders', 'admin' => 'System admins'] as $mr_key => $mr_label): ?>
              <div><dt><?= $mr_label ?></dt><dd><?= number_format($mr_stats['roles'][$mr_key]) ?></dd></div>
              <?php endforeach; ?>
            </dl>
          </section>

          <section class="mr-b-4 mr-card mr-dash-card">
            <div class="mr-dash-card__head">
              <h2>Pharmacies by city</h2>
              <a href="manage-pharmacies.php">View all</a>
            </div>
            <?php if (!$mr_stats['cities']): ?>
              <p class="mr-dash-card__lede">No active pharmacies yet. Approved pharmacies appear here.</p>
            <?php endif; ?>
            <?php foreach ($mr_stats['cities'] as $mr_city => $mr_n): ?>
            <div class="mr-med-stats__row">
              <div class="mr-med-stats__label">
                <span><?= htmlspecialchars($mr_city) ?></span>
                <strong><?= $mr_n ?></strong>
              </div>
              <div class="mr-med-stats__bar"><div class="mr-med-stats__fill" style="width: <?= round($mr_n / $mr_city_max * 100) ?>%;"></div></div>
            </div>
            <?php endforeach; ?>
          </section>

          <section class="mr-b-5 mr-card mr-help-card">
            <img class="mr-card-art" src="presentation/assets/images/scenes/handset.webp" width="320" height="320" alt="">
            <div>
              <strong><?= $mr_t['tickets_open'] ?> open support <?= (int) $mr_t['tickets_open'] === 1 ? 'ticket' : 'tickets' ?></strong>
              <p>Questions from patients, pharmacies and riders that still need a reply.</p>
            </div>
            <a class="mr-btn mr-btn--ghost mr-btn--sm" href="admin-support.php">Open inbox</a>
          </section>

      </div>
    
  
