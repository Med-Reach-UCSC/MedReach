<?php
$mr_id   = mr_valid_delivery_id($_GET['id'] ?? null);
$mr_task = $mr_id ? mr_delivery_task_for_view($mr_id) : null;
if (!$mr_task) {
  mr_error_page(404);
}

$title  = 'Delivery #' . $mr_task['delivery_id'] . ' — MedReach';
$active = 'dashboard';

$mr_csrf   = '<input type="hidden" name="csrf" value="' . mr_csrf_token() . '">';
$mr_hidden = $mr_csrf . '<input type="hidden" name="delivery_id" value="' . (int) $mr_task['delivery_id'] . '">';

$mr_steps    = ['assigned', 'picked_up', 'delivered'];
$mr_step_pos = array_search($mr_task['status'], $mr_steps, true);
$mr_step_pos = $mr_step_pos === false ? -1 : $mr_step_pos;

$mr_status_badge = [
  'assigned'  => 'mr-badge--accent',
  'picked_up' => 'mr-badge--primary',
  'delivered' => 'mr-badge--success',
][$mr_task['status']] ?? 'mr-badge--pill';

$mr_next_label = [
  'assigned'  => 'Mark as Picked Up',
  'picked_up' => 'Mark as Delivered',
][$mr_task['status']] ?? null;

  $mr_checks = [
    'assigned'  => ['At pickup', [
      'Quote order #' . $mr_task['delivery_id'] . ' to the pharmacist',
      'Check the bag is sealed and labelled',
      'Carry change for LKR ' . $mr_task['cod_display'],
    ]],
    'picked_up' => ['At drop-off', [
      'Confirm the recipient\'s name before handover',
      'Collect LKR ' . $mr_task['cod_display'] . ' in cash',
      'Never leave medicine unattended at the door',
    ]],
  ][$mr_task['status']] ?? null;
?>
      <header class="mr-dash-header">
        <div>
          <div class="mr-track-title">
            <h1>Delivery task #<?= $mr_task['delivery_id'] ?></h1>
            <span class="mr-badge <?= $mr_status_badge ?> mr-badge--case-normal">
              <?= mr_icon('delivery') ?>
              <?= $mr_task['status_label'] ?>
            </span>
          </div>
          <div class="mr-order__tags">
            <span class="mr-badge mr-badge--pill mr-badge--case-normal">
              <?= mr_icon('shop') ?>
              <?= htmlspecialchars($mr_task['pharmacy_name']) ?>
            </span>
            <span class="mr-badge mr-badge--pill mr-badge--case-normal">
              <?= mr_icon('hospital-3') ?>
              <?= htmlspecialchars($mr_task['pharmacy_city']) ?>
            </span>
            <span class="mr-badge mr-badge--pill mr-badge--case-normal">
              <?= mr_icon('cash') ?>
              Cash on delivery
            </span>
          </div>
        </div>

        <div class="mr-dash-header__actions">
          <a href="delivery-dashboard.php" class="mr-btn mr-btn--light mr-btn--sm">Back to dashboard</a>
        </div>
      </header>

      <?php if ($flash): ?>
        <span hidden data-flash-toast="<?= htmlspecialchars($flash['text']) ?>" data-flash-error="<?= $flash['type'] === 'error' ? 'true' : 'false' ?>"></span>
      <?php endif; ?>

      <div class="mr-dash-content">
        <div class="mr-dash-col">

          <div class="mr-card-pair">
          <section class="mr-card mr-tracking-card">
            <div class="mr-tracking-card__head">
              <h2>Delivery progress</h2>
            </div>

            <ol class="mr-timeline">
              <?php foreach ($mr_steps as $mr_i => $mr_step): ?>
              <li class="mr-timeline__step<?= $mr_i < $mr_step_pos ? '' : ($mr_i === $mr_step_pos ? ' mr-timeline__step--active' : ' mr-timeline__step--pending') ?>">
                <strong><?= $mr_step === 'delivered' ? 'Delivered, handed over to the patient' : MR_DELIVERY_STATUS_LABELS[$mr_step] ?></strong>
                <?php if ($mr_step === 'assigned'): ?>
                  <small><?= htmlspecialchars($mr_task['pharmacy_name']) ?>, <?= htmlspecialchars($mr_task['pharmacy_city']) ?></small>
                <?php else: ?>
                  <small><?= htmlspecialchars($mr_task['dropoff_address']) ?></small>
                <?php endif; ?>
              </li>
              <?php endforeach; ?>
            </ol>
          </section>
          <div class="mr-dash-col">
          <section class="mr-card mr-dash-card">
            <div class="mr-dash-card__head">
              <h2>
                <?= mr_icon('cash', 'mr-heading-icon') ?>
                Payment to collect
              </h2>
              <span class="mr-eyebrow">COD</span>
            </div>

            <div class="mr-order-lines__summary">
              <div class="mr-order-lines__row mr-order-lines__row--total">
                <span>Total to collect</span>
                <i class="mr-order-lines__rule"></i>
                <strong>LKR <?= $mr_task['cod_display'] ?></strong>
              </div>
            </div>
          </section>

          <section class="mr-card mr-dash-card">
            <div class="mr-dash-card__head">
              <h2>
                <?= mr_icon('box', 'mr-heading-icon') ?>
                Drop-off details
              </h2>
            </div>
            <table class="mr-pay-table mr-detail-table">
              <tbody>
                <tr><th scope="row">Pick up from</th><td><?= htmlspecialchars($mr_task['pharmacy_name']) ?>, <?= htmlspecialchars($mr_task['pharmacy_address']) ?></td></tr>
                <tr><th scope="row">Deliver to</th><td><?= htmlspecialchars($mr_task['dropoff_address']) ?></td></tr>
                <tr><th scope="row">Who pays</th><td>The patient, at the door</td></tr>
                <tr><th scope="row">Payment method</th><td><?= (float) $mr_task['cod_amount'] > 0 ? 'Cash on delivery' : 'Paid by card in the app' ?></td></tr>
                <tr><th scope="row">Amount to collect</th><td><strong>LKR <?= $mr_task['cod_display'] ?></strong></td></tr>
              </tbody>
            </table>
          </section>
          </div>
          </div>

          <?php if ($mr_checks): ?>
          <section class="mr-card mr-dash-card">
            <div class="mr-dash-card__head">
              <h2>
                <?= mr_icon('checklist', 'mr-heading-icon') ?>
                <?= $mr_checks[0] ?>
              </h2>
              <span class="mr-eyebrow" data-check-count>0/<?= count($mr_checks[1]) ?></span>
            </div>
            <ul class="mr-task-checks" data-task-checks="delivery-<?= $mr_task['delivery_id'] ?>-<?= $mr_task['status'] ?>">
              <?php foreach ($mr_checks[1] as $mr_check): ?>
              <li>
                <label>
                  <input type="checkbox">
                  <span><?= htmlspecialchars($mr_check) ?></span>
                </label>
              </li>
              <?php endforeach; ?>
            </ul>
          </section>
          <?php endif; ?>

        </div>

        <div class="mr-dash-col">

          <section class="mr-card mr-courier-card mr-payment-card">
            <span class="mr-payment-card__label">
              <?= mr_icon('delivery') ?>
              <?= $mr_task['status_label'] ?>
            </span>
            <h2>LKR <?= $mr_task['cod_display'] ?></h2>
            <p>
              <?php if ($mr_task['status'] === 'delivered'): ?>
                Delivered. The order was handed over to the patient and payment is settled.
              <?php else: ?>
                Confirm each step as you go. Only mark it delivered once the package is handed over and payment is collected.
              <?php endif; ?>
            </p>
          </section>

          <?php if ($mr_next_label): ?>
          <form method="post" action="delivery-details.php?id=<?= $mr_task['delivery_id'] ?>">
            <?= $mr_hidden ?>
            <button type="submit" name="action" value="advance" class="mr-btn mr-btn--primary mr-btn--block"<?= $mr_checks ? ' data-checks-gate="delivery-' . $mr_task['delivery_id'] . '-' . $mr_task['status'] . '"' : '' ?>>
              <?= mr_icon('checkmark') ?>
              <?= $mr_next_label ?>
            </button>
          </form>
          <?php if ($mr_checks): ?>
          <p class="mr-muted mr-small">Tick every item in "<?= $mr_checks[0] ?>" to continue.</p>
          <?php endif; ?>
          <?php endif; ?>

          <?php if ($mr_task['status'] === 'assigned'): ?>
          <form method="post" action="delivery-details.php?id=<?= $mr_task['delivery_id'] ?>">
            <?= $mr_hidden ?>
            <button type="submit" name="action" value="release" class="mr-btn mr-btn--danger-outline mr-btn--block"
              data-confirm="Release this task?"
              data-confirm-text="It goes back to the available list for any rider to accept. You can't undo this."
              data-confirm-label="Release task">
              Release task
            </button>
          </form>
          <?php endif; ?>

          <section class="mr-card mr-dash-card">
            <div class="mr-dash-card__head">
              <h2>
                <?= mr_icon('marker', 'mr-heading-icon') ?>
                Trip
              </h2>
            </div>
            <dl class="mr-modal__list">
              <div>
                <dt>Requested</dt>
                <dd><?= date('j M, g:i A', strtotime($mr_task['created_at'])) ?></dd>
              </div>
              <?php if ($mr_task['status'] !== 'delivered'): ?>
              <div>
                <dt>Time open</dt>
                <dd data-elapsed-since="<?= strtotime($mr_task['created_at']) ?>">—</dd>
              </div>
              <?php endif; ?>
            </dl>
            <?php if ($mr_task['status'] !== 'delivered'): ?>
            <?php
              $mr_dest = $mr_task['status'] === 'assigned'
                ? $mr_task['pharmacy_name'] . ', ' . $mr_task['pharmacy_address']
                : $mr_task['dropoff_address'];
            ?>
            <a class="mr-btn mr-btn--light mr-btn--block"
               href="https://www.openstreetmap.org/search?query=<?= urlencode($mr_dest) ?>"
               target="_blank" rel="noopener">
              <?= mr_icon('route') ?>
              Directions to <?= $mr_task['status'] === 'assigned' ? 'pharmacy' : 'drop-off' ?>
            </a>
            <?php endif; ?>
            <?php if (!empty($mr_task['pharmacy_phone']) && $mr_task['status'] !== 'delivered'): ?>
            <a class="mr-btn mr-btn--light mr-btn--block" href="tel:<?= preg_replace('/[^0-9+]/', '', $mr_task['pharmacy_phone']) ?>">
              <?= mr_icon('phone') ?>
              Call pharmacy
            </a>
            <?php endif; ?>
          </section>


        </div>
      </div>
    
  
  